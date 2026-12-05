import React, { useState, useEffect } from "react";
import { useParams, Link } from "react-router-dom";
import { packages, WHATSAPP_PHONE } from "../data/packages";
import PackageSlider from "./PackageSlider";
import ReelsSection from "./ReelsSection";
import ReviewsMarquee from "./ReviewsMarquee";
import FAQAccordion from "./FAQAccordion";
import CTASection from "./CTASection";
import PopupForm from "./PopupForm";

export default function PackagePage({ packageSlug }) {
  const params = useParams();
  const slug = packageSlug || params.slug;

  // Find matching package by slug or id
  const pkg =
    packages.find(
      (p) =>
        p.slug.toLowerCase() === (slug || "").toLowerCase() ||
        p.id.toLowerCase() === (slug || "").toLowerCase()
    ) || packages[0];

  const [activeSlide, setActiveSlide] = useState(0);
  const [modalOpen, setModalOpen] = useState(false);

  // Auto slide hero images
  useEffect(() => {
    window.scrollTo(0, 0);
    const interval = setInterval(() => {
      setActiveSlide((prev) => (prev + 1) % pkg.slides.length);
    }, 4500);
    return () => clearInterval(interval);
  }, [pkg]);

  return (
    <div className="package-page-root">
      <style>{`
        .package-page-root {
          font-family: 'Inter', system-ui, -apple-system, sans-serif;
          color: #1a1a2e;
          background: #f8f9fc;
        }
        /* Hero slider */
        .hero-slider {
          position: relative;
          height: 80vh;
          min-height: 520px;
          overflow: hidden;
          color: #fff;
          display: flex;
          align-items: center;
        }
        .hero-slide {
          position: absolute;
          inset: 0;
          background-size: cover;
          background-position: center;
          opacity: 0;
          transition: opacity 1.2s ease-in-out;
          filter: brightness(0.7);
        }
        .hero-slide.active {
          opacity: 1;
        }
        .hero-overlay {
          position: absolute;
          inset: 0;
          background: linear-gradient(135deg, rgba(10, 10, 10, 0.85) 0%, rgba(10, 10, 10, 0.4) 100%);
          z-index: 1;
        }
        .hero-content {
          position: relative;
          z-index: 2;
          max-width: 1200px;
          margin: 0 auto;
          padding: 0 32px;
          width: 100%;
        }
        .hero-badge {
          display: inline-block;
          background: #fdb403;
          color: #0a0a0a;
          font-weight: 800;
          font-size: 0.8rem;
          padding: 6px 16px;
          border-radius: 40px;
          margin-bottom: 18px;
          text-transform: uppercase;
          letter-spacing: 1px;
        }
        .hero-content h1 {
          font-size: clamp(2.2rem, 5vw, 3.8rem);
          font-weight: 800;
          line-height: 1.15;
          max-width: 850px;
          margin-bottom: 16px;
        }
        .hero-content h1 span.highlight {
          color: #fdb403;
        }
        .hero-content p {
          font-size: 1.1rem;
          color: #e5e7eb;
          max-width: 700px;
          line-height: 1.6;
          margin-bottom: 24px;
        }
        .hero-price-tag {
          font-size: 1.2rem;
          margin-bottom: 24px;
          display: flex;
          align-items: center;
          gap: 10px;
          flex-wrap: wrap;
        }
        .hero-price-tag .amount {
          font-size: 2.2rem;
          font-weight: 800;
          color: #fdb403;
        }
        .hero-cta-btn {
          background: #fdb403;
          color: #0a0a0a;
          border: none;
          padding: 14px 34px;
          border-radius: 40px;
          font-weight: 800;
          font-size: 1rem;
          display: inline-flex;
          align-items: center;
          gap: 10px;
          cursor: pointer;
          transition: all 0.2s;
          box-shadow: 0 8px 24px rgba(253, 180, 3, 0.4);
        }
        .hero-cta-btn:hover {
          background: #e5a302;
          transform: translateY(-2px);
        }
        /* Layout */
        .package-container {
          max-width: 1300px;
          margin: 60px auto;
          padding: 0 24px;
          display: grid;
          grid-template-columns: 2fr 1fr;
          gap: 40px;
          align-items: start;
        }
        @media (max-width: 960px) {
          .package-container {
            grid-template-columns: 1fr;
          }
        }
        /* Left Column Content */
        .left-col {
          display: flex;
          flex-direction: column;
          gap: 32px;
        }
        .package-header-box h2 {
          font-size: 2.2rem;
          font-weight: 800;
          color: #111827;
          line-height: 1.25;
        }
        .package-header-box .accent {
          color: #c84a05;
        }
        .package-desc-text {
          font-size: 1.05rem;
          color: #4b5563;
          line-height: 1.7;
          margin-top: 12px;
        }
        .tags-row {
          display: flex;
          flex-wrap: wrap;
          gap: 10px;
          margin-top: 16px;
        }
        .tag-pill {
          background: #ffffff;
          border: 1px solid #e5e7eb;
          padding: 8px 16px;
          border-radius: 40px;
          font-size: 0.85rem;
          font-weight: 600;
          color: #374151;
          display: flex;
          align-items: center;
          gap: 8px;
        }
        .tag-pill i {
          color: #fdb403;
        }
        /* Content Card Boxes */
        .content-box {
          background: #ffffff;
          border-radius: 24px;
          padding: 32px;
          border: 1px solid #eef2f6;
          box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
        }
        .content-box h3 {
          font-size: 1.35rem;
          font-weight: 800;
          color: #111827;
          display: flex;
          align-items: center;
          gap: 12px;
          margin-bottom: 20px;
          border-bottom: 2px solid #f3f4f6;
          padding-bottom: 14px;
        }
        .content-box h3 i {
          color: #c84a05;
        }
        /* Inclusions */
        .inclusions-list {
          list-style: none;
          display: flex;
          flex-direction: column;
          gap: 14px;
        }
        .inclusions-list li {
          display: flex;
          align-items: flex-start;
          gap: 12px;
          font-size: 0.95rem;
          color: #374151;
          line-height: 1.5;
        }
        .inclusions-list li i {
          color: #16a34a;
          margin-top: 4px;
          font-size: 1rem;
          flex-shrink: 0;
        }
        /* Itinerary Timeline */
        .timeline {
          position: relative;
          padding-left: 28px;
          border-left: 2px dashed #fdb403;
          margin-left: 12px;
          display: flex;
          flex-direction: column;
          gap: 28px;
        }
        .timeline-item {
          position: relative;
        }
        .timeline-dot {
          position: absolute;
          left: -37px;
          top: 4px;
          width: 16px;
          height: 16px;
          border-radius: 50%;
          background: #fdb403;
          border: 3px solid #ffffff;
          box-shadow: 0 0 0 2px #fdb403;
        }
        .timeline-content h4 {
          font-size: 1.15rem;
          font-weight: 800;
          color: #111827;
        }
        .day-badge {
          display: inline-block;
          background: #fef3c7;
          color: #92400e;
          padding: 4px 10px;
          border-radius: 6px;
          font-size: 0.75rem;
          font-weight: 700;
          margin: 6px 0 8px;
        }
        .timeline-content p {
          color: #4b5563;
          font-size: 0.95rem;
          line-height: 1.6;
        }
        /* Highlights Grid */
        .highlights-grid {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 14px;
        }
        @media (max-width: 600px) {
          .highlights-grid {
            grid-template-columns: 1fr;
          }
        }
        .highlight-item {
          display: flex;
          align-items: center;
          gap: 10px;
          background: #f9fafb;
          border: 1px solid #f3f4f6;
          padding: 12px 16px;
          border-radius: 12px;
          font-size: 0.9rem;
          font-weight: 600;
          color: #1f2937;
        }
        .highlight-item i {
          color: #fdb403;
        }
        /* Tips */
        .tips-list {
          list-style: none;
          display: flex;
          flex-direction: column;
          gap: 12px;
        }
        .tips-list li {
          display: flex;
          align-items: flex-start;
          gap: 10px;
          font-size: 0.95rem;
          color: #374151;
        }
        .tips-list li i {
          color: #f59e0b;
          margin-top: 4px;
          flex-shrink: 0;
        }
        /* Right Sticky Card */
        .right-col {
          position: sticky;
          top: 104px;
        }
        .booking-card {
          background: #ffffff;
          border-radius: 24px;
          border: 2px solid #fdb403;
          box-shadow: 0 16px 36px rgba(0, 0, 0, 0.08);
          overflow: hidden;
        }
        .booking-header {
          background: #0a0a0a;
          color: #ffffff;
          padding: 24px;
          text-align: center;
        }
        .booking-header h4 {
          font-size: 1.3rem;
          font-weight: 800;
          color: #fdb403;
        }
        .booking-stars {
          color: #fbbf24;
          font-size: 0.85rem;
          margin-top: 6px;
          display: flex;
          justify-content: center;
          gap: 4px;
        }
        .booking-body {
          padding: 24px;
        }
        .booking-price-box {
          text-align: center;
          padding-bottom: 20px;
          border-bottom: 1px solid #f3f4f6;
          margin-bottom: 20px;
        }
        .card-price-main {
          font-size: 2.2rem;
          font-weight: 800;
          color: #c84a05;
        }
        .card-price-orig {
          font-size: 0.95rem;
          color: #9ca3af;
          text-decoration: line-through;
          margin-left: 8px;
        }
        .save-badge {
          display: inline-block;
          background: #10b981;
          color: #fff;
          font-size: 0.75rem;
          font-weight: 700;
          padding: 3px 10px;
          border-radius: 20px;
          margin-top: 6px;
        }
        .info-rows {
          display: flex;
          flex-direction: column;
          gap: 12px;
          margin-bottom: 24px;
        }
        .info-row {
          display: flex;
          align-items: center;
          gap: 12px;
          font-size: 0.9rem;
          color: #4b5563;
        }
        .info-row i {
          width: 20px;
          color: #c84a05;
          text-align: center;
        }
        .book-cta-btn {
          width: 100%;
          background: #fdb403;
          color: #0a0a0a;
          border: none;
          padding: 14px;
          border-radius: 40px;
          font-weight: 800;
          font-size: 1rem;
          display: flex;
          align-items: center;
          justify-content: center;
          gap: 8px;
          cursor: pointer;
          transition: all 0.2s;
        }
        .book-cta-btn:hover {
          background: #e5a302;
          transform: translateY(-2px);
        }
        .whatsapp-cta-btn {
          width: 100%;
          background: #25d366;
          color: #ffffff;
          padding: 12px;
          border-radius: 40px;
          font-weight: 700;
          font-size: 0.95rem;
          display: flex;
          align-items: center;
          justify-content: center;
          gap: 8px;
          margin-top: 10px;
          text-decoration: none;
          transition: all 0.2s;
        }
        .whatsapp-cta-btn:hover {
          opacity: 0.9;
        }
        .secure-note {
          text-align: center;
          font-size: 0.75rem;
          color: #9ca3af;
          margin-top: 16px;
        }
      `}</style>

      {/* Hero Section */}
      <div className="hero-slider">
        {pkg.slides.map((slide, index) => (
          <div
            key={index}
            className={`hero-slide ${activeSlide === index ? "active" : ""}`}
            style={{ backgroundImage: `url(${slide})` }}
          ></div>
        ))}
        <div className="hero-overlay"></div>
        <div className="hero-content">
          <span className="hero-badge">{pkg.badge}</span>
          <h1>
            {pkg.title.split(" ").slice(0, 3).join(" ")}{" "}
            <span className="highlight">
              {pkg.title.split(" ").slice(3).join(" ")}
            </span>
          </h1>
          <p>{pkg.tagline} · High-altitude adventure & scenic riverside vibes.</p>
          <div className="hero-price-tag">
            <span>Starting Price:</span>
            <span className="amount">{pkg.price}</span>
            <span style={{ fontSize: "0.9rem", color: "#d1d5db" }}>/ per person</span>
          </div>
          <button className="hero-cta-btn" onClick={() => setModalOpen(true)}>
            <span>Get In Touch / Book Now</span>
            <i className="fa-solid fa-arrow-right"></i>
          </button>
        </div>
      </div>

      {/* Package Layout */}
      <div className="package-container">
        {/* Left column */}
        <div className="left-col">
          <div className="package-header-box">
            <h2>
              {pkg.title}{" "}
              <span className="accent">({pkg.duration})</span>
            </h2>
            <p className="package-desc-text">
              Route: <strong>{pkg.tagline}</strong>. A curated expedition offering the ideal balance between high-altitude thrills, stunning Himalayan photography, and relaxing riverside stays.
            </p>

            <div className="tags-row">
              {pkg.tags.map((t, idx) => (
                <div key={idx} className="tag-pill">
                  <i className="fa-solid fa-certificate"></i>
                  <span>{t}</span>
                </div>
              ))}
            </div>
          </div>

          {/* Inclusions */}
          <div className="content-box">
            <h3>
              <i className="fa-solid fa-box-open"></i> Package Inclusions
            </h3>
            <ul className="inclusions-list">
              {pkg.inclusions.map((inc, i) => (
                <li key={i}>
                  <i className="fa-solid fa-check-circle"></i>
                  <div>
                    <strong>{inc.title}:</strong> {inc.desc}
                  </div>
                </li>
              ))}
            </ul>
          </div>

          {/* Itinerary */}
          <div className="content-box">
            <h3>
              <i className="fa-solid fa-map-location-dot"></i> Detailed Day-by-Day Itinerary
            </h3>
            <div className="timeline">
              {pkg.itinerary.map((it, idx) => (
                <div key={idx} className="timeline-item">
                  <div className="timeline-dot"></div>
                  <div className="timeline-content">
                    <h4>{it.title}</h4>
                    <div className="day-badge">{it.badge}</div>
                    <p>{it.desc}</p>
                  </div>
                </div>
              ))}
            </div>
          </div>

          {/* Highlights */}
          {pkg.highlights.length > 0 && (
            <div className="content-box">
              <h3>
                <i className="fa-solid fa-star"></i> Trip Highlights
              </h3>
              <div className="highlights-grid">
                {pkg.highlights.map((h, i) => (
                  <div key={i} className="highlight-item">
                    <i className="fa-solid fa-mountain"></i>
                    <span>{h}</span>
                  </div>
                ))}
              </div>
            </div>
          )}

          {/* Pro Tips */}
          {pkg.tips.length > 0 && (
            <div className="content-box">
              <h3>
                <i className="fa-solid fa-lightbulb"></i> Backpacker Bunny Pro-Tips
              </h3>
              <ul className="tips-list">
                {pkg.tips.map((tip, i) => (
                  <li key={i}>
                    <i className="fa-solid fa-circle-check"></i>
                    <span>{tip}</span>
                  </li>
                ))}
              </ul>
            </div>
          )}
        </div>

        {/* Right Sticky Card */}
        <div className="right-col">
          <div className="booking-card">
            <div className="booking-header">
              <h4>Book This Expedition</h4>
              <div className="booking-stars">
                {[...Array(5)].map((_, i) => (
                  <i key={i} className="fas fa-star"></i>
                ))}
                <span style={{ color: "#d1d5db", marginLeft: "6px", fontSize: "0.8rem" }}>
                  (5.0 Rating)
                </span>
              </div>
            </div>

            <div className="booking-body">
              <div className="booking-price-box">
                <div>
                  <span className="card-price-main">{pkg.price}</span>
                  {pkg.originalPrice && (
                    <span className="card-price-orig">{pkg.originalPrice}</span>
                  )}
                </div>
                <div className="save-badge">{pkg.save || "Flat 20% Off"}</div>
              </div>

              <div className="info-rows">
                <div className="info-row">
                  <i className="fa-solid fa-clock"></i>
                  <span><strong>Duration:</strong> {pkg.duration}</span>
                </div>
                <div className="info-row">
                  <i className="fa-solid fa-route"></i>
                  <span><strong>Pickup:</strong> Delhi (AC Volvo / TT)</span>
                </div>
                <div className="info-row">
                  <i className="fa-solid fa-hotel"></i>
                  <span><strong>Stay:</strong> 3-Star Hotels / Swiss Tents</span>
                </div>
                <div className="info-row">
                  <i className="fa-solid fa-utensils"></i>
                  <span><strong>Meals:</strong> Breakfast & Dinner (MAP)</span>
                </div>
                <div className="info-row">
                  <i className="fa-solid fa-shield-halved"></i>
                  <span><strong>Safety:</strong> Group Leader & First Aid</span>
                </div>
              </div>

              <button className="book-cta-btn" onClick={() => setModalOpen(true)}>
                <span>Instant Inquiry & Slot Booking</span>
                <i className="fa-solid fa-arrow-right"></i>
              </button>

              <a
                href={`https://api.whatsapp.com/send/?phone=${WHATSAPP_PHONE}&text=Hi%20Backpacker%20Bunny,%20I'm%20interested%20in%20booking%20${encodeURIComponent(
                  pkg.title
                )}`}
                target="_blank"
                rel="noopener noreferrer"
                className="whatsapp-cta-btn"
              >
                <i className="fab fa-whatsapp"></i>
                <span>Chat on WhatsApp</span>
              </a>

              <div className="secure-note">
                <i className="fa-solid fa-lock"></i> 100% Verified · Zero Hidden Charges
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Package Slider for other journeys */}
      <PackageSlider onBookClick={(title) => setModalOpen(true)} />

      {/* Reels */}
      <ReelsSection />

      {/* Reviews */}
      <ReviewsMarquee />

      {/* FAQs */}
      <FAQAccordion />

      {/* CTA */}
      <CTASection onBookClick={(title) => setModalOpen(true)} />

      {/* Popup Form Modal */}
      <PopupForm
        isOpen={modalOpen}
        onClose={() => setModalOpen(false)}
        defaultDestination={pkg.title}
      />
    </div>
  );
}
