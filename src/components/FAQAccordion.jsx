import React, { useState } from "react";
import { Link } from "react-router-dom";
import { faqs as defaultFaqs } from "../data/faqs";
import { WHATSAPP_PHONE } from "../data/packages";

export default function FAQAccordion({
  items = defaultFaqs,
  title = "Frequently Asked Questions",
  subtitle = "Got Questions? We've Got You Covered"
}) {
  const [openIndex, setOpenIndex] = useState(0);

  const toggle = (index) => {
    setOpenIndex(openIndex === index ? -1 : index);
  };

  // Highlight the last word of the title for visual emphasis
  const words = title.trim().split(" ");
  const lastWord = words.length > 1 ? words.pop() : "";
  const leadingTitle = words.join(" ");

  return (
    <section className="bb-faq-section">
      <style>{`
        .bb-faq-section {
          position: relative;
          padding: 84px 24px;
          background: radial-gradient(circle at 12% 18%, rgba(253, 180, 3, 0.08) 0%, transparent 45%),
                      radial-gradient(circle at 88% 82%, rgba(200, 74, 5, 0.06) 0%, transparent 45%),
                      #faf9f6;
          font-family: 'Inter', system-ui, -apple-system, sans-serif;
          overflow: clip;
        }
        .bb-faq-container {
          max-width: 1220px;
          margin: 0 auto;
          display: grid;
          grid-template-columns: 0.9fr 1.35fr;
          gap: 52px;
          align-items: start;
        }

        /* Left Intro + Support Column */
        .bb-faq-left {
          position: sticky;
          top: 110px;
        }
        .bb-faq-pill {
          display: inline-flex;
          align-items: center;
          gap: 8px;
          background: rgba(253, 180, 3, 0.16);
          border: 1px solid rgba(253, 180, 3, 0.45);
          color: #9a4005;
          font-size: 0.72rem;
          font-weight: 800;
          letter-spacing: 1.6px;
          text-transform: uppercase;
          padding: 7px 14px;
          border-radius: 999px;
          margin-bottom: 18px;
        }
        .bb-faq-pill-dot {
          width: 7px;
          height: 7px;
          border-radius: 50%;
          background: #fdb403;
          box-shadow: 0 0 0 3px rgba(253, 180, 3, 0.25);
        }
        .bb-faq-heading {
          font-size: clamp(2rem, 3.6vw, 2.75rem);
          font-weight: 800;
          line-height: 1.15;
          color: #0f172a;
          letter-spacing: -0.02em;
          margin: 0 0 16px;
        }
        .bb-faq-heading span {
          color: #c84a05;
          position: relative;
          display: inline-block;
        }
        .bb-faq-heading span::after {
          content: "";
          position: absolute;
          left: 0;
          bottom: 2px;
          width: 100%;
          height: 6px;
          background: rgba(253, 180, 3, 0.45);
          border-radius: 4px;
          z-index: -1;
        }
        .bb-faq-lead {
          color: #4b5563;
          font-size: 0.98rem;
          line-height: 1.7;
          margin: 0 0 28px;
        }

        /* Dark Help Card */
        .bb-faq-help-card {
          position: relative;
          background: linear-gradient(145deg, #111111 0%, #1d1d1f 100%);
          border: 1.5px solid #2b2b2e;
          border-radius: 24px;
          padding: 26px;
          color: #ffffff;
          box-shadow: 0 20px 40px rgba(10, 10, 10, 0.14);
          overflow: hidden;
        }
        .bb-faq-help-card::before {
          content: "";
          position: absolute;
          top: -40px;
          right: -40px;
          width: 130px;
          height: 130px;
          border-radius: 50%;
          background: radial-gradient(circle, rgba(253, 180, 3, 0.22) 0%, transparent 70%);
          pointer-events: none;
        }
        .bb-faq-help-top {
          display: flex;
          align-items: center;
          gap: 14px;
          margin-bottom: 14px;
        }
        .bb-faq-help-avatar {
          width: 46px;
          height: 46px;
          border-radius: 14px;
          background: rgba(253, 180, 3, 0.15);
          border: 1px solid rgba(253, 180, 3, 0.4);
          color: #fdb403;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 1.25rem;
          flex-shrink: 0;
        }
        .bb-faq-help-top h4 {
          margin: 0;
          font-size: 1.05rem;
          font-weight: 700;
          color: #ffffff;
        }
        .bb-faq-help-top p {
          margin: 3px 0 0;
          font-size: 0.8rem;
          color: #9ca3af;
        }
        .bb-faq-help-desc {
          font-size: 0.88rem;
          color: #d1d5db;
          line-height: 1.6;
          margin: 0 0 18px;
        }
        .bb-faq-help-actions {
          display: flex;
          align-items: center;
          gap: 10px;
          flex-wrap: wrap;
        }
        .bb-faq-wa-btn {
          display: inline-flex;
          align-items: center;
          gap: 8px;
          background: #fdb403;
          color: #0a0a0a;
          font-size: 0.86rem;
          font-weight: 800;
          padding: 11px 18px;
          border-radius: 999px;
          text-decoration: none;
          transition: transform 0.2s ease, background 0.2s ease;
        }
        .bb-faq-wa-btn:hover {
          background: #f5aa00;
          transform: translateY(-2px);
        }
        .bb-faq-all-link {
          display: inline-flex;
          align-items: center;
          gap: 6px;
          color: #e5e7eb;
          font-size: 0.84rem;
          font-weight: 600;
          padding: 10px 14px;
          border-radius: 999px;
          border: 1px solid rgba(255, 255, 255, 0.16);
          text-decoration: none;
          transition: all 0.2s ease;
        }
        .bb-faq-all-link:hover {
          border-color: #fdb403;
          color: #fdb403;
        }

        /* Right Accordion Column */
        .bb-faq-list {
          display: flex;
          flex-direction: column;
          gap: 16px;
        }
        .bb-faq-card {
          position: relative;
          background: #ffffff;
          border: 1.5px solid #e7e5e4;
          border-radius: 20px;
          transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1);
          box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        }
        .bb-faq-card:hover {
          border-color: #fcd34d;
          transform: translateY(-2px);
          box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
        }
        .bb-faq-card.active {
          border-color: #fdb403;
          background: linear-gradient(180deg, #ffffff 0%, #fffdf5 100%);
          box-shadow: 0 16px 36px rgba(253, 180, 3, 0.16);
          transform: translateY(-2px);
        }
        .bb-faq-trigger {
          width: 100%;
          padding: 20px 22px;
          background: transparent;
          border: none;
          display: flex;
          align-items: center;
          gap: 16px;
          text-align: left;
          cursor: pointer;
          font-family: inherit;
        }
        .bb-faq-num {
          width: 36px;
          height: 36px;
          border-radius: 11px;
          background: #f5f5f4;
          color: #57534e;
          font-size: 0.8rem;
          font-weight: 800;
          display: flex;
          align-items: center;
          justify-content: center;
          flex-shrink: 0;
          transition: all 0.25s ease;
        }
        .bb-faq-card.active .bb-faq-num {
          background: #fdb403;
          color: #0a0a0a;
          box-shadow: 0 6px 14px rgba(253, 180, 3, 0.35);
        }
        .bb-faq-q-text {
          flex: 1;
          font-size: 1.04rem;
          font-weight: 700;
          color: #111827;
          line-height: 1.4;
          transition: color 0.2s ease;
        }
        .bb-faq-card.active .bb-faq-q-text {
          color: #0a0a0a;
        }
        .bb-faq-toggle-icon {
          width: 34px;
          height: 34px;
          border-radius: 50%;
          background: #f3f4f6;
          color: #374151;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 0.85rem;
          flex-shrink: 0;
          transition: all 0.3s ease;
        }
        .bb-faq-card.active .bb-faq-toggle-icon {
          background: #0a0a0a;
          color: #fdb403;
          transform: rotate(45deg);
        }

        /* Smooth grid-row expand animation */
        .bb-faq-panel {
          display: grid;
          grid-template-rows: 0fr;
          transition: grid-template-rows 0.32s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .bb-faq-card.active .bb-faq-panel {
          grid-template-rows: 1fr;
        }
        .bb-faq-panel-inner {
          overflow: hidden;
        }
        .bb-faq-answer-box {
          padding: 0 22px 22px 74px;
          color: #4b5563;
          font-size: 0.95rem;
          line-height: 1.72;
        }
        .bb-faq-answer-divider {
          height: 1px;
          background: linear-gradient(90deg, rgba(253, 180, 3, 0.45), rgba(229, 231, 235, 0.4));
          margin-bottom: 14px;
        }

        @media (max-width: 960px) {
          .bb-faq-container {
            grid-template-columns: 1fr;
            gap: 32px;
          }
          .bb-faq-left {
            position: static;
            text-align: center;
          }
          .bb-faq-help-card {
            text-align: left;
          }
        }
        @media (max-width: 600px) {
          .bb-faq-section {
            padding: 56px 16px;
          }
          .bb-faq-trigger {
            padding: 16px;
            gap: 12px;
          }
          .bb-faq-num {
            width: 30px;
            height: 30px;
            font-size: 0.72rem;
            border-radius: 9px;
          }
          .bb-faq-q-text {
            font-size: 0.95rem;
          }
          .bb-faq-answer-box {
            padding: 0 16px 18px 58px;
            font-size: 0.9rem;
          }
        }
      `}</style>

      <div className="bb-faq-container">
        {/* Left Sticky Header + Support Card */}
        <div className="bb-faq-left">
          <div className="bb-faq-pill">
            <span className="bb-faq-pill-dot"></span>
            <span>{subtitle}</span>
          </div>
          <h2 className="bb-faq-heading">
            {leadingTitle} {lastWord && <span>{lastWord}</span>}
          </h2>
          <p className="bb-faq-lead">
            Planning your next Himalayan expedition? Here are quick, honest answers about stays, solo safety, itinerary flexibility, and gear.
          </p>

          <div className="bb-faq-help-card">
            <div className="bb-faq-help-top">
              <div className="bb-faq-help-avatar">
                <i className="fa-solid fa-compass"></i>
              </div>
              <div>
                <h4>Still have questions?</h4>
                <p>Talk directly to our Trip Coordinators</p>
              </div>
            </div>
            <p className="bb-faq-help-desc">
              Need custom dates, group pricing, or packing advice? Ping us anytime and get an instant response.
            </p>
            <div className="bb-faq-help-actions">
              <a
                href={`https://api.whatsapp.com/send/?phone=${WHATSAPP_PHONE}&text=Hi%20Backpacker%20Bunny,%20I%20have%20a%20question%20about%20a%20trip!`}
                target="_blank"
                rel="noopener noreferrer"
                className="bb-faq-wa-btn"
              >
                <i className="fab fa-whatsapp"></i>
                <span>Chat on WhatsApp</span>
              </a>
              <Link to="/FAQ" className="bb-faq-all-link">
                <span>All FAQs</span>
                <i className="fas fa-arrow-right"></i>
              </Link>
            </div>
          </div>
        </div>

        {/* Right Numbered Accordion List */}
        <div className="bb-faq-list">
          {items.map((item, index) => {
            const isOpen = openIndex === index;
            const numLabel = String(index + 1).padStart(2, "0");

            return (
              <div
                key={index}
                className={`bb-faq-card ${isOpen ? "active" : ""}`}
              >
                <button
                  type="button"
                  className="bb-faq-trigger"
                  aria-expanded={isOpen}
                  onClick={() => toggle(index)}
                >
                  <span className="bb-faq-num">{numLabel}</span>
                  <span className="bb-faq-q-text">{item.question}</span>
                  <span className="bb-faq-toggle-icon">
                    <i className="fas fa-plus"></i>
                  </span>
                </button>

                <div className="bb-faq-panel">
                  <div className="bb-faq-panel-inner">
                    <div className="bb-faq-answer-box">
                      <div className="bb-faq-answer-divider" />
                      {item.answer}
                    </div>
                  </div>
                </div>
              </div>
            );
          })}
        </div>
      </div>
    </section>
  );
}
