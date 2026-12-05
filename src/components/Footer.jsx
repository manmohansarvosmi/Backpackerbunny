import React from "react";
import { Link } from "react-router-dom";
import { PHONE_PRIMARY, PHONE_SECONDARY, WHATSAPP_PHONE } from "../data/packages";

export default function Footer() {
  return (
    <footer className="travel-footer">
      <style>{`
        .travel-footer {
          background: #0e0e0e;
          color: #fff;
          padding: 60px 24px 20px;
          font-family: 'Inter', system-ui, -apple-system, sans-serif;
          width: 100%;
          border-top: 2px solid #2a2a2a;
        }
        .footer-top {
          max-width: 1200px;
          margin: 0 auto;
          display: grid;
          grid-template-columns: repeat(4, 1fr);
          gap: 40px;
        }
        .footer-col h4 {
          margin-bottom: 15px;
          position: relative;
          font-size: 18px;
          font-weight: 600;
          letter-spacing: -0.2px;
          text-align: left;
        }
        .footer-col h4:before {
          content: "";
          width: 3px;
          height: 18px;
          background: #fdb403;
          position: absolute;
          left: -10px;
          top: 3px;
          border-radius: 2px;
        }
        .footer-col ul {
          list-style: none;
          padding: 0;
          margin: 0;
        }
        .footer-col li {
          margin: 10px 0;
          color: #bbb;
          cursor: pointer;
          transition: 0.2s ease;
          font-size: 14px;
          line-height: 1.45;
          text-align: left;
        }
        .footer-col li:hover {
          color: #fdb403;
          transform: translateX(5px);
        }
        .travel-footer hr {
          border: none;
          border-top: 1px solid #2a2a2a;
          margin: 40px 0;
        }
        .footer-center {
          text-align: center;
          max-width: 900px;
          margin: 0 auto;
        }
        .footer-logo {
          max-width: 180px;
          height: auto;
          margin-bottom: 12px;
        }
        .footer-center p {
          color: #bbb;
          font-size: 15px;
          line-height: 1.5;
          margin-bottom: 16px;
        }
        .footer-contact {
          display: flex;
          justify-content: center;
          gap: 32px;
          margin-top: 12px;
          flex-wrap: wrap;
          color: #ccc;
          font-size: 14px;
        }
        .footer-bottom {
          max-width: 1000px;
          margin: 0 auto;
          display: flex;
          justify-content: space-between;
          align-items: center;
          gap: 40px;
          flex-wrap: wrap;
        }
        .google-box h4 {
          margin-bottom: 12px;
          position: relative;
          font-size: 16px;
          font-weight: 600;
          text-align: left;
        }
        .rating-card {
          background: #ffffff;
          color: #1e2a2a;
          padding: 12px 20px;
          border-radius: 16px;
          display: flex;
          align-items: center;
          gap: 14px;
          box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
          transition: transform 0.2s;
          text-align: left;
        }
        .rating-card .g {
          font-size: 28px;
          font-weight: 800;
          color: #4285F4;
          background: #f0f0f0;
          width: 44px;
          height: 44px;
          display: flex;
          align-items: center;
          justify-content: center;
          border-radius: 12px;
        }
        .rating-card b {
          font-size: 15px;
          display: block;
        }
        .rating-card p {
          font-size: 12px;
          margin-top: 4px;
          color: #4a5a5a;
        }
        .social-icons {
          display: flex;
          gap: 16px;
          flex-wrap: wrap;
        }
        .social-icons a {
          width: 44px;
          height: 44px;
          background: #2a2a2a;
          color: #ffffff;
          display: flex;
          align-items: center;
          justify-content: center;
          border-radius: 50%;
          text-decoration: none;
          font-size: 18px;
          transition: 0.25s;
        }
        .social-icons a:hover {
          background: #fdb403;
          color: #0e0e0e;
          transform: scale(1.08);
        }
        .copyright {
          text-align: center;
          margin-top: 48px;
          color: #888;
          font-size: 13px;
          line-height: 1.6;
          border-top: 1px solid #222;
          padding-top: 24px;
        }
        .copyright a {
          color: #fdb403;
          text-decoration: none;
        }
        @media (max-width: 900px) {
          .footer-top {
            grid-template-columns: repeat(2, 1fr);
            gap: 32px;
          }
          .footer-bottom {
            flex-direction: column;
            text-align: center;
          }
        }
        @media (max-width: 600px) {
          .footer-contact {
            flex-direction: column;
            align-items: center;
            gap: 10px;
          }
        }
      `}</style>

      <div className="footer-top">
        <div className="footer-col">
          <h4>Himachal Trips</h4>
          <ul>
            <li><Link to="/manali-chandratal">Manali</Link></li>
            <li><Link to="/manali-kasol-circuit">Kasol</Link></li>
            <li><Link to="/Manali-Jispa">Jispa</Link></li>
            <li><Link to="/shimla-manali-expedition">Shimla</Link></li>
            <li><Link to="/Manali-Weekend-Getaway">Naggar & Kullu</Link></li>
          </ul>
        </div>

        <div className="footer-col">
          <h4>Adventure Circuits</h4>
          <ul>
            <li><Link to="/winter-spiti">Winter Spiti (7N-6D)</Link></li>
            <li><Link to="/winter-spiti-4x4">Winter Spiti 4×4</Link></li>
            <li><Link to="/manali-chandratal">Chandratal Lake</Link></li>
            <li><Link to="/Manali-Jispa">Baralacha Pass</Link></li>
            <li><Link to="/zanskar-valley-gonbo-rangjon">Zanskar Valley</Link></li>
            <li><Link to="/zankar-manali-kasol">Drang Drung Glacier</Link></li>
            <li><Link to="/manali-gumbo-Rangan">Gonbo Rangjon</Link></li>
          </ul>
        </div>

        <div className="footer-col">
          <h4>Offbeat Highlights</h4>
          <ul>
            <li>Parvati Valley Riverside</li>
            <li>Atal Tunnel Drives</li>
            <li>High-Altitude Stargazing</li>
            <li>Cliffside Monasteries</li>
            <li>White Water Rafting</li>
          </ul>
        </div>

        <div className="footer-col">
          <h4>Quick Links</h4>
          <ul>
            <li><Link to="/about-us">About Us</Link></li>
            <li><Link to="/contact-us">Contact Us</Link></li>
            <li><Link to="/FAQ">FAQ</Link></li>
            <li><Link to="/PrivacyPolicy">Privacy Policy</Link></li>
            <li><Link to="/contact-us">Book Custom Trip</Link></li>
          </ul>
        </div>
      </div>

      <hr />

      <div className="footer-center">
        <img src="/BBLogo-Photoroom.png" alt="Backpacker Bunny" className="footer-logo" />
        <p>Manali, Himachal Pradesh, India – Your Gateway to Himalayan Adventures</p>
        <div className="footer-contact">
          <span><i className="fas fa-envelope"></i> backpackerbunny18@gmail.com</span>
          <span><i className="fas fa-envelope"></i> contact@backpackerbunny.com</span>
          <span><i className="fas fa-phone"></i> {PHONE_SECONDARY} / {PHONE_PRIMARY}</span>
          <span><i className="fas fa-location-dot"></i> RP Colony Tansen Road Gwalior- 474003 (M.P)</span>
        </div>
      </div>

      <hr />

      <div className="footer-bottom">
        <div className="google-box">
          <h4>Find Us On Google</h4>
          <div className="rating-card">
            <div className="g">G</div>
            <div>
              <b>5.0 ⭐⭐⭐⭐⭐</b>
              <p>Trusted by 100+ Travelers</p>
            </div>
          </div>
        </div>

        <div className="social-icons">
          <a href="https://www.facebook.com/share/18UuFLrEdi/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
            <i className="fab fa-facebook-f"></i>
          </a>
          <a href="https://www.instagram.com/backpackerbunnny/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
            <i className="fab fa-instagram"></i>
          </a>
          <a href={`https://api.whatsapp.com/send/?phone=${WHATSAPP_PHONE}&text=Hi%20Backpacker%20Bunny`} target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
            <i className="fab fa-whatsapp"></i>
          </a>
          <a href="https://www.youtube.com/@Siiddharrth" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
            <i className="fab fa-youtube"></i>
          </a>
        </div>
      </div>

      <div className="copyright">
        <p>© 2026 Backpacker Bunny. All Rights Reserved.</p>
        <p>
          Made with ❤️ by{" "}
          <span style={{ color: "#fdb403", fontWeight: 600 }}>
            Helixion Innovation LLP
          </span>
        </p>
      </div>
    </footer>
  );
}
