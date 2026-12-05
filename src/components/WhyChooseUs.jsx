import React, { useState, useEffect } from "react";

export const galleryImages = [
  { src: "/images/f31e44_893b508fdf834941a7479e7c3804678cmv2.avif", alt: "Himalayan Peak" },
  { src: "/images/6e08h3dc2hm7gkxbliscs6ilw03g_dest_wiki_6702.avif", alt: "Mountain View" },
  { src: "/images/43de47e5-145d-4b28-bea0-31faa617ae22-scaled.avif", alt: "Snow Landscape" },
  { src: "/images/tirthan-valley.jpg", alt: "Tirthan Valley" },
  { src: "/images/The-ridge-1.webp", alt: "The Ridge" },
  { src: "/images/123118052.avif", alt: "Himalayan Range" },
  { src: "/images/525127276.jpg", alt: "Mountain Peaks" }
];

export default function WhyChooseUs({ onBookClick }) {
  const [currentIndex, setCurrentIndex] = useState(0);

  const prev = () => {
    setCurrentIndex((prev) => (prev === 0 ? galleryImages.length - 1 : prev - 1));
  };

  const next = () => {
    setCurrentIndex((prev) => (prev + 1) % galleryImages.length);
  };

  useEffect(() => {
    const timer = setInterval(() => {
      next();
    }, 4000);
    return () => clearInterval(timer);
  }, []);

  return (
    <div className="himalayan-core-widget">
      <style>{`
        .himalayan-core-widget {
          font-family: "Inter", sans-serif;
          width: 100%;
          display: block;
          line-height: 1.5;
        }
        .himalayan-travel-section {
          background: #f49d04;
          padding: 60px 20px 40px;
          text-align: center;
          color: black;
          width: 100%;
        }
        .himalayan-travel-subtitle {
          letter-spacing: 3px;
          font-size: 12px;
          font-weight: 700;
          margin-bottom: 8px;
          text-transform: uppercase;
        }
        .himalayan-travel-title {
          font-size: clamp(28px, 4vw, 40px);
          font-weight: 700;
          margin-bottom: 40px;
        }
        .himalayan-travel-icons {
          display: flex;
          justify-content: center;
          gap: 50px;
          flex-wrap: wrap;
          margin-bottom: 35px;
        }
        .himalayan-travel-item {
          width: 120px;
          transition: transform 0.3s;
        }
        .himalayan-travel-item:hover {
          transform: translateY(-5px);
        }
        .himalayan-icon-circle {
          width: 70px;
          height: 70px;
          border: 2px solid #000;
          border-radius: 50%;
          display: flex;
          align-items: center;
          justify-content: center;
          margin: 0 auto 12px;
          font-size: 26px;
          color: #000;
        }
        .himalayan-travel-label {
          font-size: 11px;
          letter-spacing: 1.5px;
          font-weight: 700;
          line-height: 1.5;
        }
        .himalayan-travel-btn {
          display: inline-block;
          background: #0a0a0a;
          color: #fff;
          padding: 14px 34px;
          text-decoration: none;
          font-weight: 700;
          letter-spacing: 1.5px;
          font-size: 13px;
          border-radius: 40px;
          transition: 0.3s;
          cursor: pointer;
          border: none;
        }
        .himalayan-travel-btn:hover {
          background: #222;
          transform: scale(1.03);
        }
        .himalayan-hero-gallery {
          background: #f49d04;
          padding: 20px 20px 80px;
          overflow: hidden;
          width: 100%;
        }
        .himalayan-hero-wrapper {
          position: relative;
          max-width: 900px;
          margin: auto;
          height: 360px;
          display: flex;
          align-items: center;
          justify-content: center;
        }
        .himalayan-hero-nav {
          position: absolute;
          top: 50%;
          transform: translateY(-50%);
          width: 44px;
          height: 44px;
          border-radius: 50%;
          border: none;
          background: white;
          box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
          cursor: pointer;
          font-size: 24px;
          z-index: 20;
          transition: 0.2s;
          display: flex;
          align-items: center;
          justify-content: center;
        }
        .himalayan-hero-nav.left {
          left: 10px;
        }
        .himalayan-hero-nav.right {
          right: 10px;
        }
        .himalayan-hero-track {
          position: relative;
          width: 100%;
          height: 100%;
          display: flex;
          align-items: center;
          justify-content: center;
        }
        .himalayan-hero-item {
          position: absolute;
          width: 60%;
          height: 100%;
          object-fit: cover;
          border-radius: 18px;
          transition: all 0.6s cubic-bezier(0.2, 0.9, 0.4, 1.1);
          box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
        }
        .himalayan-hero-item.center {
          transform: scale(1);
          opacity: 1;
          z-index: 10;
        }
        .himalayan-hero-item.left {
          transform: translateX(-55%) scale(0.8);
          opacity: 0.6;
          z-index: 5;
        }
        .himalayan-hero-item.right {
          transform: translateX(55%) scale(0.8);
          opacity: 0.6;
          z-index: 5;
        }
        .himalayan-hero-item.hide {
          opacity: 0;
          transform: scale(0.5);
          pointer-events: none;
        }
        @media (max-width: 768px) {
          .himalayan-hero-wrapper {
            height: 280px;
          }
          .himalayan-hero-item {
            width: 80%;
          }
        }
      `}</style>

      {/* WHY CHOOSE US SECTION */}
      <section className="himalayan-travel-section">
        <div className="himalayan-travel-subtitle">WHY CHOOSE US</div>
        <div className="himalayan-travel-title">Experience Travel Like Never Before</div>
        <div className="himalayan-travel-icons">
          <div className="himalayan-travel-item">
            <div className="himalayan-icon-circle">
              <i className="fa-solid fa-car-side"></i>
            </div>
            <div className="himalayan-travel-label">PREMIUM<br />TRANSPORTATION</div>
          </div>
          <div className="himalayan-travel-item">
            <div className="himalayan-icon-circle">
              <i className="fa-solid fa-bed"></i>
            </div>
            <div className="himalayan-travel-label">COMFORTABLE<br />STAY</div>
          </div>
          <div className="himalayan-travel-item">
            <div className="himalayan-icon-circle">
              <i className="fa-solid fa-user-tie"></i>
            </div>
            <div className="himalayan-travel-label">PROFESSIONAL<br />TOUR GUIDES</div>
          </div>
          <div className="himalayan-travel-item">
            <div className="himalayan-icon-circle">
              <i className="fa-solid fa-camera-retro"></i>
            </div>
            <div className="himalayan-travel-label">SIGHTSEEING &<br />PHOTOGRAPHY</div>
          </div>
          <div className="himalayan-travel-item">
            <div className="himalayan-icon-circle">
              <i className="fa-solid fa-utensils"></i>
            </div>
            <div className="himalayan-travel-label">MEALS INCLUDED</div>
          </div>
        </div>

        <button className="himalayan-travel-btn" onClick={() => onBookClick && onBookClick("Why Choose Us Trip")}>
          BOOK YOUR TRIP NOW
        </button>
      </section>

      {/* 3D CAROUSEL GALLERY */}
      <section className="himalayan-hero-gallery">
        <div className="himalayan-hero-wrapper">
          <button className="himalayan-hero-nav left" onClick={prev} aria-label="Previous">
            ‹
          </button>
          <button className="himalayan-hero-nav right" onClick={next} aria-label="Next">
            ›
          </button>
          <div className="himalayan-hero-track">
            {galleryImages.map((img, idx) => {
              const leftIdx = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
              const rightIdx = (currentIndex + 1) % galleryImages.length;

              let positionClass = "hide";
              if (idx === currentIndex) positionClass = "center";
              else if (idx === leftIdx) positionClass = "left";
              else if (idx === rightIdx) positionClass = "right";

              return (
                <img
                  key={idx}
                  src={img.src}
                  alt={img.alt}
                  className={`himalayan-hero-item ${positionClass}`}
                  loading="lazy"
                />
              );
            })}
          </div>
        </div>
      </section>
    </div>
  );
}
