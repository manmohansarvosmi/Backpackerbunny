import React, { useState } from "react";
import PackageSlider from "../components/PackageSlider";
import OffersGrid from "../components/OffersGrid";
import TrendingCarousel from "../components/TrendingCarousel";
import WhyChooseUs from "../components/WhyChooseUs";
import ReelsSection from "../components/ReelsSection";
import ReviewsMarquee from "../components/ReviewsMarquee";
import FAQAccordion from "../components/FAQAccordion";
import CTASection from "../components/CTASection";
import PopupForm from "../components/PopupForm";

export default function Home() {
  const [modalOpen, setModalOpen] = useState(false);
  const [selectedDestination, setSelectedDestination] = useState("");

  const handleOpenModal = (destination = "") => {
    setSelectedDestination(destination);
    setModalOpen(true);
  };

  return (
    <div className="home-page">
      <style>{`
        /* Hero Video */
        .vimeo-hero-container {
          position: relative;
          width: 100%;
          min-height: 380px;
          max-height: 48rem;
          overflow: hidden;
          background-color: #000;
        }
        .vimeo-iframe-wrap {
          position: relative;
          width: 100%;
          height: auto;
          overflow: hidden;
          pointer-events: none;
        }
        .vimeo-iframe-wrap iframe {
          display: block;
          width: 100%;
          height: 100%;
          min-height: 550px;
          aspect-ratio: 16 / 9;
          border: none;
        }
        @media (max-width: 768px) {
          .vimeo-iframe-wrap iframe {
            min-height: 320px;
          }
        }

        /* Escape to Manali Isolated Banner (from index.php) */
        .manali-banner-isolated {
          max-width: 1200px;
          margin: 50px auto 30px;
          height: 300px;
          border-radius: 20px;
          overflow: hidden;
          position: relative;
          background: url("/images/Escape-to-Manali-adventure.png") center/cover no-repeat;
          box-sizing: border-box;
          box-shadow: 0 14px 30px rgba(0, 0, 0, 0.12);
        }
        .manali-banner-isolated * {
          box-sizing: border-box;
        }
        .manali-banner-isolated .banner-overlay {
          position: absolute;
          inset: 0;
          background: linear-gradient(
            to right,
            rgba(0, 0, 0, 0.1) 30%,
            rgba(0, 0, 0, 0.8)
          );
          display: flex;
          align-items: center;
          justify-content: flex-end;
          padding: 30px 40px;
        }
        .manali-banner-isolated .banner-content {
          color: #fff;
          text-align: right;
          max-width: 500px;
        }
        .manali-banner-isolated .small-text {
          font-size: 13px;
          letter-spacing: 3px;
          margin-bottom: 5px;
          font-weight: 700;
          color: #fdb403;
        }
        .manali-banner-isolated .banner-content h1 {
          font-size: clamp(48px, 6vw, 80px);
          font-weight: 900;
          color: #fbbf24;
          margin: 0;
          line-height: 1;
          letter-spacing: 2px;
        }
        .manali-banner-isolated .divider {
          display: flex;
          align-items: center;
          justify-content: flex-end;
          gap: 12px;
          margin: 10px 0;
        }
        .manali-banner-isolated .divider span {
          width: 60px;
          height: 2px;
          background: #fff;
          display: inline-block;
        }
        .manali-banner-isolated .divider img {
          width: 22px;
          filter: invert(1);
        }
        .manali-banner-isolated .sub-text {
          font-size: 13px;
          letter-spacing: 2.5px;
          margin-bottom: 5px;
          font-weight: 600;
          color: #e5e7eb;
        }
        .manali-banner-isolated .banner-content h2 {
          font-size: clamp(24px, 3.5vw, 36px);
          font-family: cursive, sans-serif;
          margin: 0;
          color: #ffffff;
        }
        @media (max-width: 768px) {
          .manali-banner-isolated {
            height: 240px;
            margin: 30px 16px;
            border-radius: 16px;
          }
          .manali-banner-isolated .banner-overlay {
            padding: 20px;
          }
          .manali-banner-isolated .banner-content {
            max-width: 80%;
          }
          .manali-banner-isolated .divider span {
            width: 35px;
          }
        }
      `}</style>

      {/* 1. Vimeo Hero Video Section */}
      <div className="vimeo-hero-container">
        <div className="vimeo-iframe-wrap">
          <iframe
            src="https://player.vimeo.com/video/1212596081?background=1&autoplay=1&loop=1&muted=1&controls=0&title=0&byline=0&portrait=0&dnt=1"
            title="Backpacker Bunny Hero Video"
            allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media; web-share"
            allowFullScreen
          />
        </div>
      </div>

      {/* 2. Handpicked Packages Horizontal Slider */}
      <PackageSlider onBookClick={(title) => handleOpenModal(title)} />

      {/* 3. TAKE A LOOK - Here’s What We Offering (Exact 14 Cards Grid) */}
      <OffersGrid onSelectDestination={(title) => handleOpenModal(title)} />

      {/* 4. Trending Destinations Carousel Slider */}
      <TrendingCarousel />

      {/* 5. Escape to Manali Banner Section (from index.php) */}
      <div
        className="manali-banner-isolated"
        onClick={() => handleOpenModal("Manali Special")}
        style={{ cursor: "pointer" }}
      >
        <div className="banner-overlay">
          <div className="banner-content">
            <p className="small-text">ESCAPE TO</p>
            <h1>MANALI</h1>
            <div className="divider">
              <span></span>
              <img
                src="https://cdn-icons-png.flaticon.com/512/684/684908.png"
                alt="mountain"
              />
              <span></span>
            </div>
            <p className="sub-text">WHERE MOUNTAINS MEET</p>
            <h2>Adventure</h2>
          </div>
        </div>
      </div>

      {/* 7. Why Choose Us (5 Circle Icons) + 3D Himalayan Hero Gallery */}
      <WhyChooseUs onBookClick={(title) => handleOpenModal(title)} />

      {/* 8. Vibe with Us - Reels Section (with authentic videos) */}
      <ReelsSection />

      {/* 9. Traveler Reviews Infinite Dual Marquee */}
      <ReviewsMarquee />

      {/* 10. FAQ Section */}
      <FAQAccordion />

      {/* 11. Call To Action Section */}
      <CTASection onBookClick={(title) => handleOpenModal(title)} />

      {/* 12. Popup Form Modal */}
      <PopupForm
        isOpen={modalOpen}
        onClose={() => setModalOpen(false)}
        defaultDestination={selectedDestination}
      />
    </div>
  );
}
