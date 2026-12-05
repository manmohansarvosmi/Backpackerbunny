import React from "react";
import { Link } from "react-router-dom";

export const circleDestinations = [
  { name: "Manali", img: "/images/beas-river-manali-header-manali-tourism.jpg-300x200.jpg", link: "/manali-chandratal" },
  { name: "Kasol", img: "/images/f31e44_893b508fdf834941a7479e7c3804678cmv2-300x200.avif", link: "/manali-kasol-circuit" },
  { name: "Jibhi", img: "/images/Himalayn_National_Park_01-300x169.jpg", link: "/contact-us" },
  { name: "Tirthan Valley", img: "/images/tirthan-valley-min-300x200.avif", link: "/contact-us" },
  { name: "Shimla", img: "/images/531957519Ridge_Main-300x200.jpg", link: "/shimla-manali-expedition" },
  { name: "Spiti Valley", img: "/images/Spiti_River_Kaza_Himachal_Jun18_D72_7232-300x200.jpg", link: "/contact-us" },
  { name: "Leh", img: "/images/Tracing_the_History_of_Leh_Uttarakhand_to_Leh_Bike_Route_via_Manali-300x300.webp", link: "/zanskar-valley-gonbo-rangjon" },
  { name: "Chandratal", img: "/images/view-of-chandertaal-from-300x186.jpg", link: "/manali-chandratal" },
  { name: "Shangarh", img: "/images/Himalayn_National_Park_01-300x169.jpg", link: "/contact-us" },
  { name: "Dharamshala", img: "/images/Dharamshalas-HPCA-Stadium.-1-300x169.webp", link: "/contact-us" },
  { name: "Dalhousie", img: "/images/2359a441-snow-covered-dalhousie-300x225.jpg", link: "/shimla-manali-expedition" },
  { name: "McLeod Ganj", img: "/images/mcleodganj-triund-kangra-himachal-pradesh-2-attr-hero.jpg", link: "/contact-us" },
  { name: "Chitkul", img: "/images/Bridge_over_the_Baspa_River-300x201.jpg", link: "/contact-us" },
  { name: "Sangla", img: "/images/Bridge_over_the_Baspa_River-300x201.jpg", link: "/contact-us" },
  { name: "Jispa", img: "/images/sarchu-hero-300x185.jpg", link: "/Manali-Jispa" },
  { name: "Sarchu", img: "/images/sarchu-hero-300x185.jpg", link: "/contact-us" }
];

export default function TrendingCircles() {
  return (
    <div className="trending-isolated">
      <style>{`
        .trending-isolated {
          max-width: 1300px;
          margin: 40px auto;
          padding: 0 30px;
          font-family: Inter, sans-serif;
          width: 100%;
        }
        .trending-isolated small {
          letter-spacing: 4px;
          color: #9aa0a6;
          font-size: 12px;
          display: inline-block;
          font-weight: 700;
          text-transform: uppercase;
        }
        .trending-isolated h2 {
          font-size: 30px;
          margin: 10px 0 35px;
          font-weight: 700;
          color: #111827;
        }
        .trending-wrapper {
          overflow-x: auto;
          overflow-y: hidden;
          position: relative;
          padding-bottom: 25px;
          scrollbar-color: #f7c948 #e8e8e8;
          scrollbar-width: thin;
        }
        .trending-wrapper::-webkit-scrollbar {
          height: 10px;
          background: #e8e8e8;
          border-radius: 20px;
        }
        .trending-wrapper::-webkit-scrollbar-thumb {
          background: #f7c948;
          border-radius: 20px;
          border: 2px solid #e8e8e8;
        }
        .trending-wrapper::-webkit-scrollbar-thumb:hover {
          background: #e6b33a;
        }
        .trending-row-circles {
          display: grid;
          grid-auto-flow: column;
          grid-template-rows: repeat(2, auto);
          gap: 15px 40px;
          width: max-content;
        }
        .destination-circle {
          text-align: center;
          text-decoration: none;
          color: inherit;
          display: block;
        }
        .destination-circle img {
          width: 90px;
          height: 90px;
          border-radius: 50%;
          object-fit: cover;
          object-position: center;
          background: #f2f2f2;
          display: block;
          margin: 0 auto;
          transition: transform 0.25s ease, box-shadow 0.25s ease;
          box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        .destination-circle:hover img {
          transform: scale(1.08);
          box-shadow: 0 8px 18px rgba(253, 180, 3, 0.4);
        }
        .destination-circle p {
          margin-top: 8px;
          font-size: 13px;
          font-weight: 600;
          color: #374151;
        }
        @media (max-width: 600px) {
          .trending-row-circles {
            gap: 12px 28px;
          }
          .destination-circle img {
            width: 72px;
            height: 72px;
          }
          .destination-circle p {
            font-size: 12px;
          }
        }
      `}</style>

      <small>ONLY FOR YOU</small>
      <h2>Trending Destinations</h2>
      <div className="trending-wrapper">
        <div className="trending-row-circles">
          {circleDestinations.map((dest, idx) => (
            <Link key={idx} to={dest.link} className="destination-circle">
              <img src={dest.img} alt={dest.name} loading="lazy" />
              <p>{dest.name}</p>
            </Link>
          ))}
        </div>
      </div>
    </div>
  );
}
