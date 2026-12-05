import React from "react";
import { BrowserRouter as Router, Routes, Route, Navigate, useLocation } from "react-router-dom";
import Header from "./components/Header";
import Footer from "./components/Footer";
import FloatingSocial from "./components/FloatingSocial";
import Home from "./pages/Home";
import AboutUs from "./pages/AboutUs";
import ContactUs from "./pages/ContactUs";
import FAQPage from "./pages/FAQPage";
import PrivacyPolicy from "./pages/PrivacyPolicy";
import PackagePage from "./components/PackagePage";

function ScrollToTop() {
  const { pathname } = useLocation();
  React.useEffect(() => {
    window.scrollTo(0, 0);
  }, [pathname]);
  return null;
}

export default function App() {
  return (
    <Router>
      <ScrollToTop />
      <div className="app-layout" style={{ minHeight: "100vh", display: "flex", flexDirection: "column" }}>
        <Header />
        <main style={{ flex: 1 }}>
          <Routes>
            {/* Home routes */}
            <Route path="/" element={<Home />} />
            <Route path="/Home" element={<Home />} />
            <Route path="/index.php" element={<Home />} />

            {/* Static pages */}
            <Route path="/about-us" element={<AboutUs />} />
            <Route path="/about-us.php" element={<AboutUs />} />
            <Route path="/contact-us" element={<ContactUs />} />
            <Route path="/contact-us.php" element={<ContactUs />} />
            <Route path="/FAQ" element={<FAQPage />} />
            <Route path="/faq" element={<FAQPage />} />
            <Route path="/FAQ.php" element={<FAQPage />} />
            <Route path="/PrivacyPolicy" element={<PrivacyPolicy />} />
            <Route path="/PrivacyPolicy.php" element={<PrivacyPolicy />} />
            <Route path="/privacy-policy" element={<PrivacyPolicy />} />

            {/* Specific Package routes (with and without .php) */}
            <Route path="/manali-chandratal" element={<PackagePage packageSlug="manali-chandratal" />} />
            <Route path="/manali-chandratal.php" element={<PackagePage packageSlug="manali-chandratal" />} />

            <Route path="/winter-spiti" element={<PackagePage packageSlug="winter-spiti" />} />
            <Route path="/spiti-valley" element={<PackagePage packageSlug="winter-spiti" />} />
            <Route path="/7n-6d-winter-spiti" element={<PackagePage packageSlug="winter-spiti" />} />
            <Route path="/winter-spiti-4x4" element={<PackagePage packageSlug="winter-spiti-4x4" />} />
            <Route path="/winter-spiti-4x4-expedition" element={<PackagePage packageSlug="winter-spiti-4x4" />} />

            <Route path="/manali-kasol-circuit" element={<PackagePage packageSlug="manali-kasol-circuit" />} />
            <Route path="/manali-kasol-circuit.php" element={<PackagePage packageSlug="manali-kasol-circuit" />} />

            <Route path="/shimla-manali-expedition" element={<PackagePage packageSlug="shimla-manali-expedition" />} />
            <Route path="/shimla-manali-expedition.php" element={<PackagePage packageSlug="shimla-manali-expedition" />} />

            <Route path="/zanskar-valley-gonbo-rangjon" element={<PackagePage packageSlug="zanskar-valley-gonbo-rangjon" />} />
            <Route path="/zanskar-valley-gonbo-rangjon.php" element={<PackagePage packageSlug="zanskar-valley-gonbo-rangjon" />} />

            <Route path="/Manali-Jispa" element={<PackagePage packageSlug="Manali-Jispa" />} />
            <Route path="/manali-jispa" element={<PackagePage packageSlug="Manali-Jispa" />} />
            <Route path="/Manali-Jispa.php" element={<PackagePage packageSlug="Manali-Jispa" />} />

            <Route path="/Manali-Weekend-Getaway" element={<PackagePage packageSlug="Manali-Weekend-Getaway" />} />
            <Route path="/manali-weekend-getaway" element={<PackagePage packageSlug="Manali-Weekend-Getaway" />} />
            <Route path="/Manali-Weekend-Getaway.php" element={<PackagePage packageSlug="Manali-Weekend-Getaway" />} />

            <Route path="/zankar-manali-kasol" element={<PackagePage packageSlug="zankar-manali-kasol" />} />
            <Route path="/zankar-manali-kasol.php" element={<PackagePage packageSlug="zankar-manali-kasol" />} />

            <Route path="/manali-gumbo-Rangan" element={<PackagePage packageSlug="manali-gumbo-Rangan" />} />
            <Route path="/manali-gumbo-rangan" element={<PackagePage packageSlug="manali-gumbo-Rangan" />} />
            <Route path="/manali-gumbokRangan" element={<PackagePage packageSlug="manali-gumbo-Rangan" />} />
            <Route path="/manali-gumbo-Rangan.php" element={<PackagePage packageSlug="manali-gumbo-Rangan" />} />

            {/* Dynamic slug route */}
            <Route path="/:slug" element={<PackagePage />} />

            {/* Fallback */}
            <Route path="*" element={<Navigate to="/" replace />} />
          </Routes>
        </main>
        <Footer />
        <FloatingSocial />
      </div>
    </Router>
  );
}
