import { fallbackProducts } from "../data/product";


const API_URL =
  import.meta.env.VITE_PRODUCTS_API_URL ||
  (import.meta.env.DEV ? "http://localhost:8080" : "") + "/api/products.php";

function getCategory(title = "", sourceCategory = "") {
  const text = `${title} ${sourceCategory}`.toLowerCase();

  if (
    text.includes("phone") ||
    text.includes("iphone") ||
    text.includes("smartphone")
  ) {
    return "phone";
  }

  if (
    text.includes("laptop") ||
    text.includes("computer") ||
    text.includes("macbook") ||
    text.includes("desktop")
  ) {
    return "computer";
  }

  if (text.includes("watch")) {
    return "watch";
  }

  return sourceCategory || "other";
}

function slugify(value = "") {
  return value
    .toString()
    .trim()
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, "-")
    .replace(/^-+|-+$/g, "");
}

function unwrapProducts(data) {
  if (Array.isArray(data)) {
    return data;
  }

  if (Array.isArray(data?.products)) {
    return data.products;
  }

  if (Array.isArray(data?.data)) {
    return data.data;
  }

  if (Array.isArray(data?.data?.products)) {
    return data.data.products;
  }

  return [];
}

function normalizeApiProduct(product) {
  const price = Math.round(Number(product.price || 0));
  const discount = Number(product.discountPercentage || product.discount || 0);
  const oldPrice =
    Number(product.oldPrice || product.old_price) ||
    (discount > 0 ? Math.round(price / (1 - discount / 100)) : price);
  const title = product.title || product.name || "Untitled product";
  const categoryName = product.category_name || product.category || "";
  const image = product.image_url || product.thumbnail || product.image;
  const images = product.images?.length ? product.images : [image].filter(Boolean);

  return {
    id: product.id,
    name: title,
    category: getCategory(title, categoryName),
    categoryId: product.category_id !== null ? Number(product.category_id || 0) : null,
    categorySlug: slugify(categoryName),
    brand: product.brand || categoryName || "Store Brand",
    price,
    oldPrice,
    image,
    images,
    description: product.description || "Product details are coming soon.",
    qty: Number(product.qty || 0),
    colors: ["#111827", "#64748b", "#d97706"],
  };
}

export async function fetchProducts() {
  try {
    const response = await fetch(API_URL);

    if (!response.ok) {
      throw new Error(`Product API failed with status ${response.status}`);
    }

    const data = await response.json();
    const products = unwrapProducts(data);

    if (!Array.isArray(products) || products.length === 0) {
      return fallbackProducts;
    }

    return [...products.map(normalizeApiProduct), ...fallbackProducts];
  } catch (error) {
    console.warn("Using local products because API fetch failed:", error);
    return fallbackProducts;
  }
}
