import React from "react";
import { Link } from "react-router-dom";
import { WHATSAPP_PHONE } from "../data/packages";

export default function CTASection({ onBookClick }) {
  return (
    <section className="cta-section">
      <style>{`
        .cta-section {
          max-width: 1250px;
          margin: 70px auto 90px;
          padding: 0 24px;
        }
        .cta-card {
          background: linear-gradient(135deg, #0a0a0a 0%, #1f1f1f 100%);
          border: 2px solid #fdb403;
          border-radius: 32px;
          padding: 60px 40px;
          text-align: center;
          position: relative;
          overflow: hidden;
          box-shadow: 0 25px 50px rgba(0, 0, 0, 0.35);
        }
        .cta-badge {
          display: inline-block;
          background: rgba(253, 180, 3, 0.15);
          color: #fdb403;
          padding: 6px 16px;
          border-radius: 40px;
          font-size: 0.8rem;
          font-weight: 700;
          letter-spacing: 1.5px;
          text-transform: uppercase;
          margin-bottom: 18px;
        }
        .cta-heading {
          font-size: clamp(2rem, 4vw, 3rem);
          font-weight: 800;
          color: #ffffff;
          max-width: 800px;
          margin: 0 auto 16px;
          line-height: 1.2;
        }
        .cta-heading span {
          color: #fdb403;
        }
        .cta-text {
          font-size: 1.05rem;
          color: #d1d5db;
          max-width: 600px;
          margin: 0 auto 32px;
          line-height: 1.6;
        }
        .cta-actions {
          display: flex;
          justify-content: center;
          gap: 16px;
          flex-wrap: wrap;
        }
        .cta-btn-primary {
          background: #fdb403;
          color: #0a0a0a;
          padding: 14px 32px;
          border-radius: 40px;
          font-weight: 700;
          font-size: 1rem;
          display: inline-flex;
          align-items: center;
          gap: 8px;
          cursor: pointer;
          transition: all 0.2s;
        }
        .cta-btn-primary:hover {
          background: #e5a302;
          transform: translateY(-2px);
        }
        .cta-btn-secondary {
          background: rgba(255, 255, 255, 0.1);
          color: #ffffff;
          border: 1px solid rgba(255, 255, 255, 0.2);
          padding: 14px 28px;
          border-radius: 40px;
          font-weight: 700;
          font-size: 1rem;
          display: inline-flex;
          align-items: center;
          gap: 8px;
          text-decoration: none;
          transition: all 0.2s;
        }
        .cta-btn-secondary:hover {
          background: rgba(255, 255, 255, 0.2);
        }
      `}</style>

      <div className="cta-card">
        <span className="cta-badge">Ready for Adventure?</span>
        <h2 className="cta-heading">
          Stop Dreaming. Start <span>Backpacking.</span>
        </h2>
        <p className="cta-text">
          Join hundreds of like-minded explorers on unforgettable Himalayan road trips.
          Book your slot now or talk with our travel specialists today.
        </p>
        <div className="cta-actions">
          <button
            className="cta-btn-primary"
            onClick={() => onBookClick && onBookClick("General Himalayan Expedition")}
          >
            <span>Plan My Journey</span>
            <i className="fas fa-arrow-right"></i>
          </button>
          <a
            href={`https://api.whatsapp.com/send/?phone=${WHATSAPP_PHONE}&text=Hi%20Backpacker%20Bunny,%20I%20want%20to%20plan%20a%20trip!`}
            target="_blank"
            rel="noopener noreferrer"
            className="cta-btn-secondary"
          >
            <i className="fab fa-whatsapp"></i>
            <span>Chat on WhatsApp</span>
          </a>
        </div>
      </div>
    </section>
  );
}
