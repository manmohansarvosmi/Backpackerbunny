import React from "react";
import { Link } from "react-router-dom";

export const offerDestinations = [
  // Row 1
  {
    name: "Manali",
    image: "/images/Manali_City-300x195.jpg",
    link: "/manali-chandratal"
  },
  {
    name: "Kasol",
    image: "/images/download.jpg",
    link: "/manali-kasol-circuit"
  },
  {
    name: "Jibhi",
    image: "/images/Himalayn_National_Park_01-300x169.jpg",
    link: "/contact-us"
  },
  {
    name: "Tirthan Valley",
    image: "/images/images.jpg",
    link: "/contact-us"
  },
  {
    name: "Shimla",
    image: "/images/The-ridge-1-300x169.webp",
    link: "/shimla-manali-expedition"
  },
  {
    name: "Spiti Valley",
    image: "/images/1550217293_shutterstock_1129297934.jpg.jpg",
    link: "/contact-us"
  },
  {
    name: "Leh",
    image: "/images/india-ladakh38-sh-659568745614b-300x300.webp",
    link: "/zanskar-valley-gonbo-rangjon"
  },
  // Row 2
  {
    name: "Chandratal",
    image: "/images/5576e0260ba1fe672a660f847909de50.gif",
    link: "/manali-chandratal"
  },
  {
    name: "Shangarh",
    image: "/images/43de47e5-145d-4b28-bea0-31faa617ae22-300x225.avif",
    link: "/contact-us"
  },
  {
    name: "Dharamshala",
    image: "/images/Dharamshala-India.jpg",
    link: "/contact-us"
  },
  {
    name: "Dalhousie",
    image: "/images/525127276-300x163.jpg",
    link: "/shimla-manali-expedition"
  },
  {
    name: "Jispa",
    image: "/images/jispa-1000x530.webp",
    link: "/Manali-Jispa"
  },
  {
    name: "Chitkul",
    image: "/images/00253666-839c-48a1-a94d-3609f75a3e05.jpg",
    link: "/contact-us"
  },
  {
    name: "McLeod Ganj",
    image: "/images/mcleodganj-triund-kangra-himachal-pradesh-2-attr-hero.jpg",
    link: "/contact-us"
  }
];

export default function OffersGrid({ onSelectDestination }) {
  return (
    <section className="offers-isolated">
      <style>{`
        .offers-isolated {
          max-width: 1300px;
          margin: 60px auto 40px;
          padding: 0 24px;
          font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        .offers-isolated .offer-container {
          width: 100%;
        }
        .offers-isolated .offer-top {
          margin-bottom: 30px;
        }
        .offers-isolated .offer-top small {
          letter-spacing: 4px;
          font-size: 11px;
          color: #9aa0a6;
          display: inline-block;
          font-weight: 700;
          text-transform: uppercase;
        }
        .offers-isolated .offer-top h2 {
          font-size: 32px;
          margin: 8px 0 0;
          font-weight: 700;
          color: #222;
        }
        .offers-isolated .offer-slider {
          display: grid;
          grid-template-columns: repeat(7, 1fr);
          gap: 25px;
        }
        .offers-isolated .offer-card {
          background: #fff;
          border-radius: 16px;
          overflow: hidden;
          box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
          text-align: center;
          transition: transform 0.25s ease, box-shadow 0.25s ease;
          display: block;
          text-decoration: none;
          color: inherit;
        }
        .offers-isolated .offer-card:hover {
          transform: translateY(-6px);
          box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }
        .offers-isolated .offer-card img {
          width: 100%;
          height: 120px;
          object-fit: cover;
          display: block;
          transition: transform 0.3s ease;
        }
        .offers-isolated .offer-card:hover img {
          transform: scale(1.05);
        }
        .offers-isolated .offer-card h4 {
          margin: 12px 0 14px;
          font-size: 14px;
          font-weight: 600;
          color: #222;
        }
        @media (max-width: 1100px) {
          .offers-isolated .offer-slider {
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
          }
        }
        @media (max-width: 768px) {
          .offers-isolated {
            padding: 30px 16px;
          }
          .offers-isolated .offer-slider {
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
          }
          .offers-isolated .offer-card img {
            height: 90px;
          }
          .offers-isolated .offer-top h2 {
            font-size: 26px;
          }
        }
        @media (max-width: 520px) {
          .offers-isolated .offer-slider {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
          }
          .offers-isolated .offer-card img {
            height: 85px;
          }
          .offers-isolated .offer-card h4 {
            font-size: 13px;
            margin: 10px 0;
          }
        }
      `}</style>

      <div className="offer-container">
        <div className="offer-top">
          <small>TAKE A LOOK</small>
          <h2>Here’s What We Offering</h2>
        </div>

        <div className="offer-slider">
          {offerDestinations.map((dest, idx) => (
            <Link
              key={idx}
              to={dest.link}
              className="offer-card"
              onClick={() => onSelectDestination && onSelectDestination(dest.name)}
            >
              <img src={dest.image} alt={dest.name} loading="lazy" />
              <h4>{dest.name}</h4>
            </Link>
          ))}
        </div>
      </div>
    </section>
  );
}
