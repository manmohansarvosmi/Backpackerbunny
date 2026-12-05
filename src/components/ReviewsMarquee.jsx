import React from "react";
import { reviews } from "../data/reviews";

export default function ReviewsMarquee() {
  const row1 = reviews;
  const row2 = [...reviews].reverse();

  return (
    <section className="reviews-section">
      <style>{`
        .reviews-section {
          width: 100%;
          background: #111827;
          color: #fff;
          padding: 80px 0;
          overflow: hidden;
        }
        .reviews-header {
          max-width: 1200px;
          margin: 0 auto 40px;
          padding: 0 24px;
          text-align: center;
        }
        .reviews-tag {
          font-size: 0.8rem;
          font-weight: 700;
          color: #fdb403;
          letter-spacing: 2px;
          text-transform: uppercase;
        }
        .reviews-title {
          font-size: 2.2rem;
          font-weight: 800;
          margin-top: 6px;
        }
        .marquee-container {
          display: flex;
          flex-direction: column;
          gap: 24px;
        }
        .review-card {
          width: 360px;
          background: #1f2937;
          border: 1px solid #374151;
          border-radius: 20px;
          padding: 24px;
          margin: 0 12px;
          display: flex;
          flex-direction: column;
          box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        .review-user {
          display: flex;
          align-items: center;
          gap: 12px;
          margin-bottom: 12px;
        }
        .review-avatar {
          width: 44px;
          height: 44px;
          border-radius: 50%;
          object-fit: cover;
          border: 2px solid #fdb403;
        }
        .user-name {
          font-weight: 700;
          font-size: 0.95rem;
          color: #ffffff;
        }
        .user-trip {
          font-size: 0.75rem;
          color: #fdb403;
        }
        .review-stars {
          color: #fdb403;
          font-size: 0.85rem;
          margin-bottom: 10px;
          display: flex;
          gap: 3px;
        }
        .review-text {
          font-size: 0.85rem;
          color: #d1d5db;
          line-height: 1.6;
        }
      `}</style>

      <div className="reviews-header">
        <span className="reviews-tag">Traveler Experiences</span>
        <h2 className="reviews-title">Loved by 1000+ Backpacker Bunnies</h2>
      </div>

      <div className="marquee-container">
        {/* Row 1 Left Scroll */}
        <div className="animate-scroll-left">
          {[...row1, ...row1, ...row1].map((r, idx) => (
            <div key={`r1-${idx}`} className="review-card">
              <div className="review-user">
                <img src={r.avatar} alt={r.name} className="review-avatar" />
                <div>
                  <div className="user-name">{r.name}</div>
                  <div className="user-trip">{r.trip}</div>
                </div>
              </div>
              <div className="review-stars">
                {[...Array(r.rating)].map((_, i) => (
                  <i key={i} className="fas fa-star"></i>
                ))}
              </div>
              <p className="review-text">"{r.text}"</p>
            </div>
          ))}
        </div>

        {/* Row 2 Right Scroll */}
        <div className="animate-scroll-right">
          {[...row2, ...row2, ...row2].map((r, idx) => (
            <div key={`r2-${idx}`} className="review-card">
              <div className="review-user">
                <img src={r.avatar} alt={r.name} className="review-avatar" />
                <div>
                  <div className="user-name">{r.name}</div>
                  <div className="user-trip">{r.trip}</div>
                </div>
              </div>
              <div className="review-stars">
                {[...Array(r.rating)].map((_, i) => (
                  <i key={i} className="fas fa-star"></i>
                ))}
              </div>
              <p className="review-text">"{r.text}"</p>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
