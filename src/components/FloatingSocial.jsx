import React from "react";
import { WHATSAPP_PHONE } from "../data/packages";

export default function FloatingSocial() {
  return (
    <>
      <style>{`
        .floating-social-widget {
          position: fixed;
          bottom: 24px;
          right: 24px;
          display: flex;
          flex-direction: column;
          gap: 14px;
          z-index: 99999;
        }
        .floating-social-widget a {
          display: flex;
          align-items: center;
          justify-content: center;
          width: 56px;
          height: 56px;
          border-radius: 50%;
          text-decoration: none;
          transition: all 0.25s cubic-bezier(0.3, 0, 0, 1.3);
          box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
        }
        .floating-social-widget a i {
          font-size: 28px;
          color: #ffffff !important;
        }
        .floating-social-widget .whatsapp-btn {
          background: #25d366;
        }
        .floating-social-widget .instagram-btn {
          background: radial-gradient(
            circle at 30% 107%,
            #fdf497 0%,
            #fdf497 5%,
            #fd5949 45%,
            #d6249f 60%,
            #285aeb 90%
          );
        }
        .floating-social-widget a:hover {
          transform: scale(1.12) translateY(-3px);
          box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35);
        }
        @media (max-width: 480px) {
          .floating-social-widget {
            bottom: 18px;
            right: 18px;
            gap: 10px;
          }
          .floating-social-widget a {
            width: 48px;
            height: 48px;
          }
          .floating-social-widget a i {
            font-size: 24px;
          }
        }
      `}</style>

      <div className="floating-social-widget">
        <a
          href={`https://api.whatsapp.com/send/?phone=${WHATSAPP_PHONE}&text=Hi%20Backpacker%20Bunny,%20I'm%20interested%20in%20a%20Himalayan%20trip!`}
          target="_blank"
          rel="noopener noreferrer"
          className="whatsapp-btn"
          aria-label="WhatsApp Us"
        >
          <i className="fab fa-whatsapp"></i>
        </a>
        <a
          href="https://www.instagram.com/backpackerbunnny/"
          target="_blank"
          rel="noopener noreferrer"
          className="instagram-btn"
          aria-label="Instagram"
        >
          <i className="fab fa-instagram"></i>
        </a>
      </div>
    </>
  );
}
