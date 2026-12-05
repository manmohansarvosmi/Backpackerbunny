import React, { useRef } from "react";
import { Link } from "react-router-dom";
import { packages } from "../data/packages";

export default function PackageSlider({ onBookClick }) {
  const sliderRef = useRef(null);

  const scroll = (direction) => {
    if (sliderRef.current) {
      const cardWidth = 340;
      sliderRef.current.scrollBy({
        left: direction === "left" ? -cardWidth : cardWidth,
        behavior: "smooth"
      });
    }
  };

  return (
    <section className="packages-section">
      <style>{`
        .packages-section {
          max-width: 1350px;
          margin: 60px auto;
          padding: 0 24px;
        }
        .section-header {
          display: flex;
          align-items: flex-end;
          justify-content: space-between;
          margin-bottom: 32px;
          flex-wrap: wrap;
          gap: 16px;
        }
        .section-tag {
          font-size: 0.8rem;
          font-weight: 700;
          color: #c84a05;
          letter-spacing: 2px;
          text-transform: uppercase;
        }
        .section-title {
          font-size: 2.2rem;
          font-weight: 800;
          color: #111827;
          margin-top: 6px;
        }
        .slider-controls {
          display: flex;
          gap: 10px;
        }
        .slider-btn {
          width: 44px;
          height: 44px;
          border-radius: 50%;
          background: #f3f4f6;
          border: 1px solid #e5e7eb;
          color: #111827;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 16px;
          cursor: pointer;
          transition: all 0.2s;
        }
        .slider-btn:hover {
          background: #fdb403;
          color: #000;
          border-color: #fdb403;
        }
        .packages-slider {
          display: flex;
          gap: 24px;
          overflow-x: auto;
          scroll-snap-type: x mandatory;
          padding-bottom: 20px;
          scrollbar-width: thin;
          scrollbar-color: #fdb403 #f3f4f6;
        }
        .package-card {
          flex: 0 0 320px;
          scroll-snap-align: start;
          background: #ffffff;
          border-radius: 20px;
          overflow: hidden;
          box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
          border: 1px solid #f0f0f0;
          transition: transform 0.25s, box-shadow 0.25s;
          display: flex;
          flex-direction: column;
        }
        .package-card:hover {
          transform: translateY(-6px);
          box-shadow: 0 18px 35px rgba(0, 0, 0, 0.1);
        }
        .card-img-wrap {
          position: relative;
          height: 200px;
          overflow: hidden;
        }
        .card-img-wrap img {
          width: 100%;
          height: 100%;
          object-fit: cover;
          transition: transform 0.4s;
        }
        .package-card:hover .card-img-wrap img {
          transform: scale(1.08);
        }
        .card-badge {
          position: absolute;
          top: 14px;
          left: 14px;
          background: #fdb403;
          color: #000;
          font-size: 0.75rem;
          font-weight: 700;
          padding: 4px 12px;
          border-radius: 40px;
          box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .card-duration {
          position: absolute;
          bottom: 12px;
          right: 12px;
          background: rgba(0, 0, 0, 0.75);
          backdrop-filter: blur(4px);
          color: #fff;
          font-size: 0.75rem;
          font-weight: 600;
          padding: 4px 10px;
          border-radius: 20px;
        }
        .card-body {
          padding: 20px;
          display: flex;
          flex-direction: column;
          flex: 1;
        }
        .card-title {
          font-size: 1.15rem;
          font-weight: 700;
          color: #111827;
          margin-bottom: 8px;
          line-height: 1.35;
        }
        .card-route {
          font-size: 0.8rem;
          color: #6b7280;
          margin-bottom: 16px;
          display: flex;
          align-items: center;
          gap: 6px;
        }
        .card-price-row {
          margin-top: auto;
          display: flex;
          align-items: center;
          justify-content: space-between;
          padding-top: 14px;
          border-top: 1px solid #f3f4f6;
        }
        .price-col {
          display: flex;
          flex-direction: column;
        }
        .price-val {
          font-size: 1.35rem;
          font-weight: 800;
          color: #c84a05;
        }
        .price-orig {
          font-size: 0.8rem;
          color: #9ca3af;
          text-decoration: line-through;
        }
        .card-actions {
          display: flex;
          gap: 8px;
        }
        .btn-view {
          padding: 8px 14px;
          border-radius: 30px;
          font-size: 0.8rem;
          font-weight: 700;
          background: #f3f4f6;
          color: #111827;
          text-decoration: none;
          transition: 0.2s;
        }
        .btn-view:hover {
          background: #e5e7eb;
        }
        .btn-book {
          padding: 8px 14px;
          border-radius: 30px;
          font-size: 0.8rem;
          font-weight: 700;
          background: #fdb403;
          color: #000;
          cursor: pointer;
          transition: 0.2s;
        }
        .btn-book:hover {
          background: #e5a302;
        }
      `}</style>

      <div className="section-header">
        <div>
          <span className="section-tag">Signature Journeys</span>
          <h2 className="section-title">Handpicked Himalayan Expeditions</h2>
        </div>
        <div className="slider-controls">
          <button className="slider-btn" onClick={() => scroll("left")} aria-label="Previous">
            <i className="fas fa-arrow-left"></i>
          </button>
          <button className="slider-btn" onClick={() => scroll("right")} aria-label="Next">
            <i className="fas fa-arrow-right"></i>
          </button>
        </div>
      </div>

      <div className="packages-slider" ref={sliderRef}>
        {packages.map((pkg) => (
          <div key={pkg.id} className="package-card">
            <div className="card-img-wrap">
              <img src={pkg.cardImage} alt={pkg.title} />
              <span className="card-badge">{pkg.badge}</span>
              <span className="card-duration">
                <i className="fa-solid fa-clock"></i> {pkg.duration}
              </span>
            </div>

            <div className="card-body">
              <h3 className="card-title">{pkg.title}</h3>
              <p className="card-route">
                <i className="fa-solid fa-map-pin" style={{ color: "#c84a05" }}></i>
                {pkg.tagline}
              </p>

              <div className="card-price-row">
                <div className="price-col">
                  <span className="price-val">{pkg.price}</span>
                  {pkg.originalPrice && (
                    <span className="price-orig">{pkg.originalPrice}</span>
                  )}
                </div>
                <div className="card-actions">
                  <Link to={`/${pkg.slug}`} className="btn-view">
                    Details
                  </Link>
                  <button
                    className="btn-book"
                    onClick={() => onBookClick && onBookClick(pkg.title)}
                  >
                    Book
                  </button>
                </div>
              </div>
            </div>
          </div>
        ))}
      </div>
    </section>
  );
}
