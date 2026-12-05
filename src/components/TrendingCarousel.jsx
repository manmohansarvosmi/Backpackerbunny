import React, { useRef } from "react";
import { Link } from "react-router-dom";

export const trendingCards = [
  {
    title: "Winter Spiti (7N-6D)",
    price: "Offer ₹19,999",
    image: "/images/winter-spiti-key-monastery.jpg",
    link: "/winter-spiti"
  },
  {
    title: "Winter Spiti 4×4 Expedition",
    price: "Starting ₹24,999",
    image: "/images/winter-spiti-chicham-bridge.jpg",
    link: "/winter-spiti-4x4"
  },
  {
    title: "Chandratal",
    price: "Starting ₹9,999",
    image: "/images/p03k3zzq.jpg",
    link: "/manali-chandratal"
  },
  {
    title: "Manali-Kasol",
    price: "Starting ₹6,999",
    image: "/images/6e08h3dc2hm7gkxbliscs6ilw03g_dest_wiki_6702.avif",
    link: "/manali-kasol-circuit"
  },
  {
    title: "Zanskar Valley & Gonbo Rangjon",
    price: "Starting ₹9,999",
    image: "/images/e16637fb-7aeb-4d68-92a4-4953f6204df1.png",
    link: "/zanskar-valley-gonbo-rangjon"
  },
  {
    title: "Shimla & Manali",
    price: "Starting ₹8,999",
    image: "/images/2359a441-snow-covered-dalhousie.jpg",
    link: "/shimla-manali-expedition"
  },
  {
    title: "Manali - Jispa High Altitude Adventure",
    price: "Starting ₹14,999",
    image: "/11.jpg",
    link: "/Manali-Jispa"
  },
  {
    title: "Manali 2N-3D Weekend Getaway",
    price: "Starting ₹6,999",
    image: "/22.jpg",
    link: "/Manali-Weekend-Getaway"
  }
];

export default function TrendingCarousel() {
  const scrollRef = useRef(null);

  const scroll = (direction) => {
    if (scrollRef.current) {
      const cardWidth = 300;
      scrollRef.current.scrollBy({
        left: direction === "left" ? -cardWidth : cardWidth,
        behavior: "smooth"
      });
    }
  };

  return (
    <section className="trending-isolated-section">
      <style>{`
        .trending-isolated-section {
          max-width: 1300px;
          margin: 40px auto 60px;
          padding: 0 24px;
          font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        .trending-header {
          display: flex;
          justify-content: space-between;
          align-items: center;
          margin-bottom: 20px;
          flex-wrap: wrap;
          gap: 12px;
        }
        .trending-header h2 {
          font-size: 30px;
          font-weight: 700;
          color: #1e2a3e;
          letter-spacing: -0.3px;
          margin: 0;
        }
        .nav-btns {
          display: flex;
          gap: 12px;
        }
        .nav-btns button {
          width: 42px;
          height: 42px;
          border: none;
          background: white;
          box-shadow: 0 6px 14px rgba(0, 0, 0, 0.1);
          border-radius: 50%;
          cursor: pointer;
          font-size: 24px;
          font-weight: 600;
          color: #1e2a3e;
          transition: all 0.2s ease;
          display: inline-flex;
          align-items: center;
          justify-content: center;
        }
        .nav-btns button:hover {
          background: #1e2a3e;
          color: white;
          transform: scale(1.03);
        }
        .trending-container {
          display: flex;
          gap: 20px;
          overflow-x: auto;
          scroll-behavior: smooth;
          padding: 16px 0 28px;
          scrollbar-width: none;
          -ms-overflow-style: none;
        }
        .trending-container::-webkit-scrollbar {
          display: none;
        }
        .trend-card-item {
          flex: 0 0 280px;
          height: 340px;
          border-radius: 24px;
          overflow: hidden;
          position: relative;
          cursor: pointer;
          transition: transform 0.25s ease, box-shadow 0.25s ease;
          background: #fff;
          text-decoration: none;
          color: #fff;
          display: block;
          box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        .trend-card-item:hover {
          transform: translateY(-6px);
          box-shadow: 0 20px 30px rgba(0, 0, 0, 0.25);
        }
        .trend-card-item img {
          width: 100%;
          height: 100%;
          object-fit: cover;
          display: block;
          transition: transform 0.5s ease;
        }
        .trend-card-item:hover img {
          transform: scale(1.08);
        }
        .trend-overlay {
          position: absolute;
          bottom: 0;
          left: 0;
          right: 0;
          padding: 24px 16px 20px;
          background: linear-gradient(
            to top,
            rgba(0, 0, 0, 0.88) 0%,
            rgba(0, 0, 0, 0.5) 60%,
            transparent 100%
          );
          text-align: center;
        }
        .trend-overlay h4 {
          margin: 0;
          font-size: 1.25rem;
          font-weight: 700;
          letter-spacing: -0.2px;
          text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
          color: #ffffff;
        }
        .trend-overlay span {
          display: inline-block;
          margin-top: 8px;
          background: rgba(255, 255, 255, 0.25);
          backdrop-filter: blur(4px);
          padding: 6px 14px;
          border-radius: 40px;
          font-size: 0.8rem;
          font-weight: 600;
          color: #ffffff;
        }
        @media (max-width: 768px) {
          .trend-card-item {
            flex: 0 0 240px;
            height: 300px;
          }
          .trending-header h2 {
            font-size: 24px;
          }
        }
      `}</style>

      <div className="trending-header">
        <h2>Trending Destinations</h2>
        <div className="nav-btns">
          <button onClick={() => scroll("left")} aria-label="Previous">‹</button>
          <button onClick={() => scroll("right")} aria-label="Next">›</button>
        </div>
      </div>

      <div className="trending-container" ref={scrollRef}>
        {trendingCards.map((card, idx) => (
          <Link key={idx} to={card.link} className="trend-card-item">
            <img src={card.image} alt={card.title} loading="lazy" />
            <div className="trend-overlay">
              <h4>{card.title}</h4>
              <span>{card.price}</span>
            </div>
          </Link>
        ))}
      </div>
    </section>
  );
}
