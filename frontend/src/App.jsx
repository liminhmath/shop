import { useEffect, useState } from "react";
import { HashRouter, Navigate, Route, Routes } from "react-router-dom";

import Layout from "./components/Layout.jsx";
import ProductModal from "./components/ProductModal.jsx";
import useProduct from "./hooks/useProduct.js";

import HomePage from "./Pages/Home.jsx";
import PhoneProducts from "./Pages/PhoneProducts.jsx";
import ComputerProducts from "./Pages/ComputerProducts.jsx";
import WatchProducts from "./Pages/Watchproducts.jsx";
import SingleProduct from "./Pages/SingleProduct.jsx";
import AboutUs from "./Pages/AboutUs.jsx";
import Contact from "./Pages/Contact.jsx";

export default function App() {
  const { banners, categories, loading, products, settings } = useProduct();

  const [cartItems, setCartItems] = useState([]);
  const [isDarkMode, setIsDarkMode] = useState(() => {
    const savedTheme = localStorage.getItem("e4shop-theme");

    if (savedTheme) {
      return savedTheme === "dark";
    }

    return window.matchMedia?.("(prefers-color-scheme: dark)").matches ?? false;
  });
  const [quickViewProduct, setQuickViewProduct] = useState(null);

  useEffect(() => {
    const theme = isDarkMode ? "dark" : "light";

    localStorage.setItem("e4shop-theme", theme);
    document.documentElement.dataset.theme = theme;
    document.documentElement.style.colorScheme = theme;
  }, [isDarkMode]);

  function handleAddToCart(product) {
    setCartItems((currentItems) => {
      const existingItem = currentItems.find((item) => item.id === product.id);

      if (existingItem) {
        return currentItems.map((item) =>
          item.id === product.id
            ? { ...item, quantity: item.quantity + 1 }
            : item
        );
      }

      return [...currentItems, { ...product, quantity: 1 }];
    });
  }

  function handleRemoveFromCart(productId) {
    setCartItems((currentItems) =>
      currentItems.filter((item) => item.id !== productId)
    );
  }

  function handleIncreaseQuantity(productId) {
    setCartItems((currentItems) =>
      currentItems.map((item) =>
        item.id === productId
          ? { ...item, quantity: item.quantity + 1 }
          : item
      )
    );
  }

  function handleDecreaseQuantity(productId) {
    setCartItems((currentItems) =>
      currentItems
        .map((item) =>
          item.id === productId
            ? { ...item, quantity: item.quantity - 1 }
            : item
        )
        .filter((item) => item.quantity > 0)
    );
  }

  const pageProps = {
    isDarkMode,
    banners,
    categories,
    loading,
    products,
    onAddToCart: handleAddToCart,
    onQuickView: setQuickViewProduct,
  };

  return (
    <HashRouter>
      <div className={`theme-root ${isDarkMode ? "theme-dark" : "theme-light"}`}>
        <Layout
          cartItems={cartItems}
          headerSettings={settings?.header}
          isDarkMode={isDarkMode}
          onDecreaseQuantity={handleDecreaseQuantity}
          onIncreaseQuantity={handleIncreaseQuantity}
          onRemoveFromCart={handleRemoveFromCart}
          onToggleTheme={() => setIsDarkMode((current) => !current)}
        >
          <Routes>
            <Route path="/" element={<HomePage {...pageProps} />} />
            <Route path="/phone" element={<PhoneProducts {...pageProps} />} />
            <Route
              path="/computer"
              element={<ComputerProducts {...pageProps} />}
            />
            <Route path="/watch" element={<WatchProducts {...pageProps} />} />
            <Route path="/about" element={<AboutUs {...pageProps} />} />
            <Route path="/contact" element={<Contact {...pageProps} />} />

            <Route
              path="/product/:productId"
              element={<SingleProduct {...pageProps} />}
            />

            <Route path="*" element={<Navigate to="/" replace />} />
          </Routes>
        </Layout>

        {quickViewProduct && (
          <ProductModal
            product={quickViewProduct}
            onAddToCart={handleAddToCart}
            onClose={() => setQuickViewProduct(null)}
          />
        )}
      </div>
    </HashRouter>
  );
}
