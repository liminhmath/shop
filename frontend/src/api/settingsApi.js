const API_URL =
  import.meta.env.VITE_SETTINGS_API_URL ||
  (import.meta.env.DEV ? "http://localhost:8080" : "") + "/api/settings.php";

const fallbackSettings = {
  header: {
    background_color: "",
    text_color: "",
    logo_url: "",
  },
  footer: {
    logo_url: "",
    rows: [],
  },
};

export async function fetchSettings() {
  try {
    const response = await fetch(API_URL);

    if (!response.ok) {
      throw new Error(`Settings API failed with status ${response.status}`);
    }

    const data = await response.json();

    return data?.data || fallbackSettings;
  } catch (error) {
    console.warn("Using local settings because API fetch failed:", error);
    return fallbackSettings;
  }
}
