import React from "react";
import { Link } from "react-router-dom";

export default function PrivacyPolicy() {
  return (
    <div className="policy-page">
      <style>{`
        .policy-page {
          background: #fafcfb;
          padding: 60px 24px 80px;
        }
        .privacy-container {
          max-width: 960px;
          margin: 0 auto;
          background: #ffffff;
          border-radius: 32px;
          box-shadow: 0 12px 32px rgba(0, 0, 0, 0.04);
          padding: 48px;
          border: 1px solid #eef2f0;
        }
        .policy-header {
          margin-bottom: 32px;
          border-left: 4px solid #fdb403;
          padding-left: 18px;
        }
        .policy-header h1 {
          font-size: 2.2rem;
          font-weight: 800;
          color: #111827;
          display: flex;
          align-items: center;
          gap: 12px;
        }
        .policy-header h1 i {
          color: #fdb403;
        }
        .effective-badge {
          display: inline-flex;
          align-items: center;
          gap: 8px;
          background: #fef3c7;
          color: #92400e;
          padding: 6px 14px;
          border-radius: 40px;
          font-size: 0.85rem;
          font-weight: 600;
          margin-top: 12px;
        }
        .policy-section {
          margin-bottom: 32px;
        }
        .policy-section h2 {
          font-size: 1.35rem;
          font-weight: 800;
          color: #111827;
          margin-bottom: 12px;
          display: flex;
          align-items: center;
          gap: 10px;
        }
        .policy-section h2 i {
          color: #c84a05;
          font-size: 1.1rem;
        }
        .policy-section p {
          color: #4b5563;
          font-size: 0.95rem;
          line-height: 1.7;
          margin-bottom: 12px;
        }
        .policy-section ul {
          padding-left: 20px;
          color: #4b5563;
          font-size: 0.95rem;
          line-height: 1.7;
        }
        .policy-section li {
          margin-bottom: 8px;
        }
      `}</style>

      <div className="privacy-container">
        <div className="policy-header">
          <h1>
            <i className="fa-solid fa-shield-halved"></i> Privacy Policy & Terms
          </h1>
          <div className="effective-badge">
            <i className="fa-solid fa-calendar-check"></i> Last Updated: January 2026
          </div>
        </div>

        <div className="policy-section">
          <h2><i className="fa-solid fa-circle-info"></i> 1. Introduction</h2>
          <p>
            Welcome to Backpacker Bunny ("we," "our," or "us"). We value your privacy and are committed to protecting the personal information you share with us while browsing our website, booking expeditions, or requesting trip quotes.
          </p>
        </div>

        <div className="policy-section">
          <h2><i className="fa-solid fa-database"></i> 2. Information We Collect</h2>
          <p>When you fill out inquiry forms or book expeditions, we may collect:</p>
          <ul>
            <li>Contact details: Full Name, Phone / WhatsApp number, Email address</li>
            <li>Travel preferences: Desired destination, departure dates, number of persons</li>
            <li>Government IDs (only when required for inner-line mountain permits and hotel check-in)</li>
          </ul>
        </div>

        <div className="policy-section">
          <h2><i className="fa-solid fa-lock"></i> 3. How We Use Your Data</h2>
          <p>
            Your information is used strictly to coordinate your trip, issue permits, communicate itinerary updates via WhatsApp or email, and ensure traveler safety. We do <strong>not</strong> sell, rent, or trade your personal data to any third-party advertisers.
          </p>
        </div>

        <div className="policy-section">
          <h2><i className="fa-solid fa-handshake"></i> 4. Booking & Cancellation Terms</h2>
          <ul>
            <li>Cancellations 15+ days before departure: 70% refund or 100% trip credit for a future date.</li>
            <li>Cancellations 7–14 days before departure: 50% refund or 75% trip credit.</li>
            <li>Cancellations under 7 days before departure: No monetary refund due to advance reservations for Volvo and hotels.</li>
            <li>Acts of God / Landslides: If roads are blocked due to weather or natural circumstances, our team coordinates the safest alternative route or reschedule.</li>
          </ul>
        </div>

        <div className="policy-section">
          <h2><i className="fa-solid fa-headset"></i> 5. Contact Us</h2>
          <p>
            If you have any questions about this Privacy Policy or our booking conditions, feel free to reach us at:
          </p>
          <p>
            <strong>Backpacker Bunny</strong><br />
            Email: <a href="mailto:backpackerbunny18@gmail.com" style={{ color: "#c84a05" }}>backpackerbunny18@gmail.com</a><br />
            Phone: +91 81782 71951 / +91 62669 69194<br />
            Address: RP Colony Tansen Road, Gwalior – 474003 (M.P)
          </p>
        </div>
      </div>
    </div>
  );
}
