import { fallbackSlides } from "../data/banners";

const API_URL =
  import.meta.env.VITE_BANNERS_API_URL ||
  (import.meta.env.DEV ? "http://localhost:8080" : "") + "/api/banners.php";

function unwrapBanners(data) {
  if (Array.isArray(data)) {
    return data;
  }

  if (Array.isArray(data?.banners)) {
    return data.banners;
  }

  if (Array.isArray(data?.data)) {
    return data.data;
  }

  if (Array.isArray(data?.data?.banners)) {
    return data.data.banners;
  }

  return [];
}

function normalizeBanner(banner, index) {
  const fallback = fallbackSlides[index % fallbackSlides.length];

  return {
    ...fallback,
    id: banner.id ?? index,
    src: banner.image_url || banner.image || fallback.src,
    alt: banner.alt || fallback.alt,
  };
}

export async function fetchBanners() {
  try {
    const response = await fetch(API_URL);

    if (!response.ok) {
      throw new Error(`Banner API failed with status ${response.status}`);
    }

    const data = await response.json();
    const banners = unwrapBanners(data).map(normalizeBanner);

    return banners.length > 0 ? banners : fallbackSlides;
  } catch (error) {
    console.warn("Using local banners because API fetch failed:", error);
    return fallbackSlides;
  }
}
