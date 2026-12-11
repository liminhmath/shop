import { categories as fallbackCategories } from "../data/product";

const API_URL =
  import.meta.env.VITE_CATEGORIES_API_URL ||
  (import.meta.env.DEV ? "http://localhost:8080" : "") + "/api/categories.php";

const SUPPORTED_CATEGORY_IDS = ["phone", "computer", "watch"];

function slugify(value = "") {
  return value
    .toString()
    .trim()
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, "-")
    .replace(/^-+|-+$/g, "");
}

function unwrapCategories(data) {
  if (Array.isArray(data)) {
    return data;
  }

  if (Array.isArray(data?.categories)) {
    return data.categories;
  }

  if (Array.isArray(data?.data)) {
    return data.data;
  }

  if (Array.isArray(data?.data?.categories)) {
    return data.data.categories;
  }

  return [];
}

function normalizeCategory(category) {
  const id = slugify(category.slug || category.name || category.id);

  return {
    id,
    backendId: Number(category.id || 0),
    name: category.name || id,
    image: category.image_url || category.image,
    description: category.description || `${category.name || id} products`,
    parentId: category.parent_id !== null ? Number(category.parent_id || 0) : null,
    productCount: Number(category.product_count || 0),
    children: [],
  };
}

function getDisplayCategories(categories) {
  const normalizedCategories = categories.map(normalizeCategory);
  const parents = normalizedCategories.filter((category) =>
    SUPPORTED_CATEGORY_IDS.includes(category.id),
  );

  const parentsWithChildren = parents.map((parent) => ({
    ...parent,
    children: normalizedCategories
      .filter((category) => category.parentId === parent.backendId)
      .sort((a, b) => a.name.localeCompare(b.name)),
  }));

  return SUPPORTED_CATEGORY_IDS
    .map((id) => parentsWithChildren.find((category) => category.id === id))
    .filter(Boolean);
}

export async function fetchCategories() {
  try {
    const response = await fetch(API_URL);

    if (!response.ok) {
      throw new Error(`Category API failed with status ${response.status}`);
    }

    const data = await response.json();
    const categories = getDisplayCategories(unwrapCategories(data));

    return categories.length > 0 ? categories : fallbackCategories;
  } catch (error) {
    console.warn("Using local categories because API fetch failed:", error);
    return fallbackCategories;
  }
}
