import React, { useState } from "react";
import { Link } from "react-router-dom";
import PopupForm from "../components/PopupForm";
import ReviewsMarquee from "../components/ReviewsMarquee";

export default function AboutUs() {
  const [modalOpen, setModalOpen] = useState(false);

  const values = [
    {
      num: "01",
      icon: "fa-solid fa-mountain-sun",
      title: "Authentic Experiences",
      desc: "We go beyond tourist traps into remote high-altitude valleys, hidden waterfalls, and secret camps."
    },
    {
      num: "02",
      icon: "fa-solid fa-leaf",
      title: "Eco-Conscious Travel",
      desc: "We strictly follow Leave-No-Trace principles, promote local homestays, and minimize environmental impact."
    },
    {
      num: "03",
      icon: "fa-solid fa-users",
      title: "Community First",
      desc: "40%+ of our travelers travel solo. Our group trips are inclusive, super welcoming, and safe for women."
    },
    {
      num: "04",
      icon: "fa-solid fa-shield-heart",
      title: "24/7 Trip Support",
      desc: "Pre-vetted boutique hotels, luxury Swiss tents, certified mountain drivers, and round-the-clock coordination."
    }
  ];

  const team = [
    {
      name: "Rahul Mehra",
      role: "Co-Founder & Lead Explorer",
      img: "/images/beas-river-manali-header-manali-tourism.jpg-300x200.jpg",
      badge: "50+ Offbeat Trails",
      bio: "Mountain junkie, certified trek leader, and believer in slow travel. Rahul has explored over 50 offbeat trails."
    },
    {
      name: "Priya Sharma",
      role: "Co-Founder & Experience Curator",
      img: "/images/triund-300x200.webp",
      badge: "Hospitality & Culture",
      bio: "With a background in hospitality, Priya designs itineraries that blend culture, comfort, and adventure perfectly."
    },
    {
      name: "Vikram Negi",
      role: "Senior Trip Guide",
      img: "/images/Spiti_River_Kaza_Himachal_Jun18_D72_7232-300x200.jpg",
      badge: "12+ Years Guiding",
      bio: "Local expert from Himachal, Vikram has been guiding treks for 12 years. He knows every hidden waterfall and meadow."
    }
  ];

  const milestones = [
    {
      year: "2018",
      tag: "The First Spark",
      text: "First backpacking trip to Kasol with 8 strangers → became friends forever."
    },
    {
      year: "2020",
      tag: "Growing Tribe",
      text: "Launched as a registered travel community with 500+ members."
    },
    {
      year: "2022",
      tag: "High-Altitude Frontier",
      text: "Expanded to Ladakh, Spiti, and offbeat Himalayan circuits."
    },
    {
      year: "2025",
      tag: "Awarded Excellence",
      text: "Recognized as \"Best Adventure Startup\" by Himalayan Travel Awards."
    }
  ];

  return (
    <div className="bb-about-page">
      <style>{`
        .bb-about-page {
          background: #ffffff;
          font-family: 'Inter', system-ui, -apple-system, sans-serif;
          color: #111827;
          overflow-x: clip;
        }

        /* 1. Hero Section */
        .bb-about-hero {
          position: relative;
          width: 100%;
          min-height: 500px;
          padding: 90px 24px 110px;
          background: #0a0a0a;
          display: flex;
          align-items: center;
          justify-content: center;
          text-align: center;
          overflow: hidden;
        }
        .bb-about-hero-bg {
          position: absolute;
          inset: 0;
          width: 100%;
          height: 100%;
          object-fit: cover;
          opacity: 0.36;
          transform: scale(1.03);
        }
        .bb-about-hero-overlay {
          position: absolute;
          inset: 0;
          background: radial-gradient(circle at 50% 30%, rgba(253, 180, 3, 0.16) 0%, transparent 55%),
                      linear-gradient(180deg, rgba(10, 10, 10, 0.55) 0%, rgba(10, 10, 10, 0.92) 100%);
        }
        .bb-about-hero-content {
          position: relative;
          z-index: 2;
          max-width: 820px;
          margin: 0 auto;
        }
        .bb-about-badge {
          display: inline-flex;
          align-items: center;
          gap: 8px;
          background: rgba(253, 180, 3, 0.15);
          border: 1px solid rgba(253, 180, 3, 0.5);
          color: #fdb403;
          padding: 7px 18px;
          border-radius: 999px;
          font-size: 0.78rem;
          font-weight: 800;
          letter-spacing: 2px;
          text-transform: uppercase;
          margin-bottom: 22px;
        }
        .bb-about-hero h1 {
          font-size: clamp(2.5rem, 6vw, 4.4rem);
          font-weight: 800;
          color: #ffffff;
          line-height: 1.1;
          letter-spacing: -0.02em;
          margin: 0 0 18px;
        }
        .bb-about-hero h1 span {
          color: #fdb403;
        }
        .bb-about-hero p {
          font-size: clamp(1rem, 2vw, 1.18rem);
          color: #e5e7eb;
          max-width: 650px;
          margin: 0 auto;
          line-height: 1.7;
        }

        /* Floating Metrics Bar */
        .bb-about-metrics-wrap {
          max-width: 1120px;
          margin: -54px auto 0;
          padding: 0 24px;
          position: relative;
          z-index: 5;
        }
        .bb-about-metrics {
          background: #ffffff;
          border: 1px solid #eceae4;
          border-radius: 24px;
          padding: 28px 32px;
          display: grid;
          grid-template-columns: repeat(4, 1fr);
          gap: 20px;
          box-shadow: 0 20px 45px rgba(10, 10, 10, 0.08);
        }
        .bb-metric-item {
          text-align: center;
          position: relative;
        }
        .bb-metric-item:not(:last-child)::after {
          content: "";
          position: absolute;
          right: -10px;
          top: 15%;
          height: 70%;
          width: 1px;
          background: #f0eee8;
        }
        .bb-metric-val {
          font-size: clamp(1.6rem, 3vw, 2.2rem);
          font-weight: 800;
          color: #0a0a0a;
          line-height: 1.2;
        }
        .bb-metric-val span {
          color: #fdb403;
        }
        .bb-metric-lbl {
          font-size: 0.82rem;
          font-weight: 600;
          color: #6b7280;
          margin-top: 4px;
          letter-spacing: 0.3px;
        }

        /* 2. Story Section */
        .bb-story-section {
          max-width: 1220px;
          margin: 0 auto;
          padding: 86px 24px;
        }
        .bb-story-grid {
          display: grid;
          grid-template-columns: 1.1fr 1fr;
          gap: 64px;
          align-items: center;
        }
        .bb-eyebrow {
          display: inline-block;
          font-size: 0.75rem;
          font-weight: 800;
          letter-spacing: 2px;
          text-transform: uppercase;
          color: #c84a05;
          margin-bottom: 12px;
        }
        .bb-story-text h2 {
          font-size: clamp(1.9rem, 3.4vw, 2.6rem);
          font-weight: 800;
          color: #0f172a;
          line-height: 1.18;
          margin: 0 0 22px;
          letter-spacing: -0.02em;
        }
        .bb-story-text h2 span {
          color: #c84a05;
        }
        .bb-story-text p {
          font-size: 1.02rem;
          color: #4b5563;
          line-height: 1.8;
          margin: 0 0 18px;
        }
        .bb-story-highlights {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 14px;
          margin-top: 26px;
        }
        .bb-highlight-chip {
          display: flex;
          align-items: center;
          gap: 12px;
          background: #faf8f3;
          border: 1px solid #f0ece1;
          padding: 12px 16px;
          border-radius: 14px;
          font-size: 0.88rem;
          font-weight: 700;
          color: #1f2937;
        }
        .bb-highlight-chip i {
          color: #fdb403;
          background: #0a0a0a;
          width: 30px;
          height: 30px;
          border-radius: 8px;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 0.82rem;
          flex-shrink: 0;
        }

        /* Photo Collage */
        .bb-story-visual {
          position: relative;
        }
        .bb-story-main-img {
          border-radius: 28px;
          overflow: hidden;
          box-shadow: 0 24px 48px rgba(0, 0, 0, 0.14);
          border: 6px solid #ffffff;
        }
        .bb-story-main-img img {
          width: 100%;
          height: 410px;
          object-fit: cover;
          display: block;
        }
        .bb-story-float-card {
          position: absolute;
          bottom: -24px;
          left: -24px;
          background: #0a0a0a;
          color: #ffffff;
          padding: 18px 22px;
          border-radius: 20px;
          border: 2px solid #fdb403;
          box-shadow: 0 16px 32px rgba(0, 0, 0, 0.25);
          display: flex;
          align-items: center;
          gap: 14px;
          max-width: 270px;
        }
        .bb-float-icon {
          width: 44px;
          height: 44px;
          border-radius: 12px;
          background: #fdb403;
          color: #0a0a0a;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 1.2rem;
          flex-shrink: 0;
        }
        .bb-float-text strong {
          display: block;
          font-size: 0.98rem;
          font-weight: 800;
          color: #ffffff;
        }
        .bb-float-text span {
          font-size: 0.78rem;
          color: #d1d5db;
        }

        /* 3. Core Values Section */
        .bb-values-section {
          background: #faf9f5;
          padding: 84px 24px;
          border-top: 1px solid #f0ede5;
          border-bottom: 1px solid #f0ede5;
        }
        .bb-section-head {
          text-align: center;
          max-width: 680px;
          margin: 0 auto 52px;
        }
        .bb-section-head h2 {
          font-size: clamp(1.9rem, 3.5vw, 2.5rem);
          font-weight: 800;
          color: #0f172a;
          margin: 0 0 12px;
          letter-spacing: -0.02em;
        }
        .bb-section-head p {
          color: #64748b;
          font-size: 1rem;
          line-height: 1.65;
          margin: 0;
        }
        .bb-values-grid {
          max-width: 1220px;
          margin: 0 auto;
          display: grid;
          grid-template-columns: repeat(4, 1fr);
          gap: 24px;
        }
        .bb-value-card {
          position: relative;
          background: #ffffff;
          border: 1.5px solid #ece9e0;
          border-radius: 24px;
          padding: 32px 24px;
          text-align: left;
          transition: all 0.28s ease;
          overflow: hidden;
        }
        .bb-value-card::before {
          content: "";
          position: absolute;
          top: 0;
          left: 0;
          right: 0;
          height: 4px;
          background: #fdb403;
          transform: scaleX(0);
          transform-origin: left;
          transition: transform 0.3s ease;
        }
        .bb-value-card:hover {
          transform: translateY(-6px);
          border-color: #fdb403;
          box-shadow: 0 18px 36px rgba(253, 180, 3, 0.14);
        }
        .bb-value-card:hover::before {
          transform: scaleX(1);
        }
        .bb-value-top {
          display: flex;
          align-items: center;
          justify-content: space-between;
          margin-bottom: 22px;
        }
        .bb-value-icon-box {
          width: 54px;
          height: 54px;
          border-radius: 16px;
          background: rgba(253, 180, 3, 0.16);
          color: #c84a05;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 1.4rem;
          transition: all 0.25s ease;
        }
        .bb-value-card:hover .bb-value-icon-box {
          background: #0a0a0a;
          color: #fdb403;
        }
        .bb-value-num {
          font-size: 0.85rem;
          font-weight: 800;
          color: #d6d3cb;
          letter-spacing: 1px;
        }
        .bb-value-card h3 {
          font-size: 1.18rem;
          font-weight: 800;
          color: #111827;
          margin: 0 0 10px;
        }
        .bb-value-card p {
          color: #6b7280;
          font-size: 0.92rem;
          line-height: 1.65;
          margin: 0;
        }

        /* 4. Team Section */
        .bb-team-section {
          max-width: 1220px;
          margin: 0 auto;
          padding: 86px 24px;
        }
        .bb-team-grid {
          display: grid;
          grid-template-columns: repeat(3, 1fr);
          gap: 30px;
        }
        .bb-team-card {
          background: #ffffff;
          border: 1.5px solid #ece9e0;
          border-radius: 26px;
          padding: 32px 26px;
          text-align: center;
          transition: all 0.28s ease;
          box-shadow: 0 8px 24px rgba(0, 0, 0, 0.03);
        }
        .bb-team-card:hover {
          transform: translateY(-6px);
          border-color: #fdb403;
          box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
        }
        .bb-member-avatar-wrap {
          position: relative;
          width: 150px;
          height: 150px;
          margin: 0 auto 20px;
        }
        .bb-member-avatar-wrap img {
          width: 100%;
          height: 100%;
          border-radius: 50%;
          object-fit: cover;
          border: 4px solid #fdb403;
          padding: 3px;
          background: #ffffff;
        }
        .bb-member-tag {
          display: inline-block;
          background: #0a0a0a;
          color: #fdb403;
          font-size: 0.72rem;
          font-weight: 700;
          padding: 4px 12px;
          border-radius: 999px;
          margin-bottom: 12px;
          letter-spacing: 0.5px;
        }
        .bb-team-card h4 {
          font-size: 1.35rem;
          font-weight: 800;
          color: #111827;
          margin: 0 0 4px;
        }
        .bb-member-role {
          color: #c84a05;
          font-weight: 700;
          font-size: 0.88rem;
          margin-bottom: 14px;
        }
        .bb-member-bio {
          font-size: 0.9rem;
          color: #57534e;
          line-height: 1.65;
        }

        /* 5. Dark Luxury Milestones Section */
        .bb-milestone-section {
          background: #0a0a0a;
          padding: 84px 24px;
          color: #ffffff;
          position: relative;
          overflow: hidden;
        }
        .bb-milestone-section::before {
          content: "";
          position: absolute;
          top: -120px;
          left: 50%;
          transform: translateX(-50%);
          width: 600px;
          height: 260px;
          background: radial-gradient(circle, rgba(253, 180, 3, 0.14) 0%, transparent 70%);
          pointer-events: none;
        }
        .bb-milestone-inner {
          max-width: 1220px;
          margin: 0 auto;
          position: relative;
          z-index: 2;
        }
        .bb-milestone-inner .bb-section-head h2 {
          color: #ffffff;
        }
        .bb-milestone-inner .bb-section-head p {
          color: #9ca3af;
        }
        .bb-timeline-grid {
          display: grid;
          grid-template-columns: repeat(4, 1fr);
          gap: 24px;
          position: relative;
        }
        .bb-milestone-card {
          background: #141416;
          border: 1px solid #27272a;
          border-radius: 22px;
          padding: 28px 24px;
          transition: all 0.28s ease;
          position: relative;
        }
        .bb-milestone-card:hover {
          border-color: #fdb403;
          transform: translateY(-5px);
          background: #1a1a1d;
        }
        .bb-year-pill {
          display: inline-block;
          background: #fdb403;
          color: #0a0a0a;
          font-size: 1.2rem;
          font-weight: 800;
          padding: 6px 16px;
          border-radius: 999px;
          margin-bottom: 14px;
        }
        .bb-milestone-tag {
          font-size: 0.78rem;
          font-weight: 700;
          text-transform: uppercase;
          letter-spacing: 1.2px;
          color: #fdb403;
          margin-bottom: 8px;
        }
        .bb-milestone-text {
          font-size: 0.94rem;
          color: #d1d5db;
          line-height: 1.65;
        }

        /* 6. Quote Banner */
        .bb-quote-wrap {
          max-width: 960px;
          margin: 72px auto 20px;
          padding: 0 24px;
        }
        .bb-quote-card {
          background: linear-gradient(135deg, #fffcf2 0%, #ffffff 100%);
          border: 1.5px solid #fde68a;
          border-radius: 28px;
          padding: 42px 36px;
          text-align: center;
          box-shadow: 0 12px 32px rgba(253, 180, 3, 0.1);
        }
        .bb-quote-icon {
          width: 52px;
          height: 52px;
          border-radius: 50%;
          background: rgba(253, 180, 3, 0.2);
          color: #c84a05;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          font-size: 1.3rem;
          margin-bottom: 18px;
        }
        .bb-quote-text {
          font-size: clamp(1.1rem, 2.2vw, 1.38rem);
          font-style: italic;
          font-weight: 600;
          color: #1e293b;
          line-height: 1.65;
          max-width: 760px;
          margin: 0 auto 14px;
        }
        .bb-quote-author {
          font-size: 0.9rem;
          font-weight: 700;
          color: #c84a05;
        }

        /* 7. Final CTA */
        .bb-about-cta-wrap {
          max-width: 1220px;
          margin: 30px auto 80px;
          padding: 0 24px;
        }
        .bb-about-cta {
          background: linear-gradient(135deg, #f49d04 0%, #fdb403 100%);
          border-radius: 32px;
          padding: 60px 36px;
          text-align: center;
          color: #0a0a0a;
          box-shadow: 0 20px 45px rgba(244, 157, 4, 0.28);
          position: relative;
          overflow: hidden;
        }
        .bb-about-cta h3 {
          font-size: clamp(1.8rem, 4vw, 2.6rem);
          font-weight: 800;
          margin: 0 0 14px;
          letter-spacing: -0.02em;
        }
        .bb-about-cta p {
          max-width: 600px;
          margin: 0 auto 30px;
          font-size: 1.05rem;
          line-height: 1.65;
          color: #1f1f1f;
          font-weight: 500;
        }
        .bb-cta-actions {
          display: flex;
          justify-content: center;
          gap: 14px;
          flex-wrap: wrap;
        }
        .bb-cta-btn-dark {
          display: inline-flex;
          align-items: center;
          gap: 10px;
          background: #0a0a0a;
          color: #ffffff;
          padding: 14px 32px;
          border-radius: 999px;
          font-weight: 800;
          font-size: 0.96rem;
          border: none;
          cursor: pointer;
          text-decoration: none;
          transition: all 0.2s ease;
        }
        .bb-cta-btn-dark:hover {
          background: #222222;
          transform: translateY(-3px);
        }
        .bb-cta-btn-outline {
          display: inline-flex;
          align-items: center;
          gap: 10px;
          background: rgba(255, 255, 255, 0.9);
          color: #0a0a0a;
          padding: 14px 28px;
          border-radius: 999px;
          font-weight: 800;
          font-size: 0.96rem;
          text-decoration: none;
          transition: all 0.2s ease;
        }
        .bb-cta-btn-outline:hover {
          background: #ffffff;
          transform: translateY(-3px);
        }

        /* Responsive */
        @media (max-width: 1024px) {
          .bb-values-grid,
          .bb-timeline-grid {
            grid-template-columns: repeat(2, 1fr);
          }
        }
        @media (max-width: 900px) {
          .bb-about-metrics {
            grid-template-columns: repeat(2, 1fr);
          }
          .bb-metric-item::after {
            display: none;
          }
          .bb-story-grid,
          .bb-team-grid {
            grid-template-columns: 1fr;
          }
          .bb-story-float-card {
            left: 16px;
            bottom: 16px;
          }
        }
        @media (max-width: 600px) {
          .bb-values-grid,
          .bb-timeline-grid,
          .bb-story-highlights {
            grid-template-columns: 1fr;
          }
          .bb-story-main-img img {
            height: 300px;
          }
          .bb-about-metrics {
            padding: 22px 16px;
          }
        }
      `}</style>

      {/* 1. Hero Banner */}
      <div className="bb-about-hero">
        <img
          className="bb-about-hero-bg"
          src="/images/p03k3zzq.jpg"
          alt="Himalayan Adventure Background"
        />
        <div className="bb-about-hero-overlay" />
        <div className="bb-about-hero-content">
          <span className="bb-about-badge">✦ EST. 2018 · HIMALAYAN TRIBE ✦</span>
          <h1>
            Beyond the <span>Horizon</span>
          </h1>
          <p>
            We curate soulful, high-adrenaline Himalayan road trips for dreamers,
            wanderers, and spontaneous travelers.
          </p>
        </div>
      </div>

      {/* Floating Metrics Strip */}
      <div className="bb-about-metrics-wrap">
        <div className="bb-about-metrics">
          <div className="bb-metric-item">
            <div className="bb-metric-val">1,000<span>+</span></div>
            <div className="bb-metric-lbl">Happy Travelers</div>
          </div>
          <div className="bb-metric-item">
            <div className="bb-metric-val">15<span>+</span></div>
            <div className="bb-metric-lbl">Himalayan Circuits</div>
          </div>
          <div className="bb-metric-item">
            <div className="bb-metric-val">40<span>%+</span></div>
            <div className="bb-metric-lbl">Solo Explorers</div>
          </div>
          <div className="bb-metric-item">
            <div className="bb-metric-val">5.0 <span>★</span></div>
            <div className="bb-metric-lbl">Google Rating</div>
          </div>
        </div>
      </div>

      {/* 2. Story Section */}
      <section className="bb-story-section">
        <div className="bb-story-grid">
          <div className="bb-story-text">
            <span className="bb-eyebrow">Our Origin & Mission</span>
            <h2>
              Our Story: Born from <span>Wanderlust</span>
            </h2>
            <p>
              Backpacker Bunny was born out of a simple obsession: experiencing the raw majesty of the Himalayas without corporate tourism stiffness. We believe the true spirit of travel lies in winding mountain passes, riverside bonfires under starlit skies, and shared laughs with fellow explorers who started as strangers and ended as lifelong friends.
            </p>
            <p>
              From the azure serenity of Chandratal to the mystical monolithic heights of Gonbo Rangjon in Zanskar, we design itineraries that balance authentic offbeat adventure with comfort, verified safety, and transparent pricing.
            </p>

            <div className="bb-story-highlights">
              <div className="bb-highlight-chip">
                <i className="fa-solid fa-route"></i>
                <span>Handcrafted Offbeat Routes</span>
              </div>
              <div className="bb-highlight-chip">
                <i className="fa-solid fa-fire"></i>
                <span>Bonfires & Acoustic Nights</span>
              </div>
              <div className="bb-highlight-chip">
                <i className="fa-solid fa-shield-halved"></i>
                <span>Women & Solo Friendly</span>
              </div>
              <div className="bb-highlight-chip">
                <i className="fa-solid fa-tag"></i>
                <span>Zero Hidden Charges</span>
              </div>
            </div>
          </div>

          <div className="bb-story-visual">
            <div className="bb-story-main-img">
              <img src="/22.jpg" alt="Backpacker Bunny Travelers" />
            </div>
            <div className="bb-story-float-card">
              <div className="bb-float-icon">
                <i className="fa-solid fa-compass"></i>
              </div>
              <div className="bb-float-text">
                <strong>You Pack It, We Back It</strong>
                <span>Trusted Himalayan Crew Since 2018</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* 3. Values Section */}
      <section className="bb-values-section">
        <div className="bb-section-head">
          <span className="bb-eyebrow">Why Travel With Us</span>
          <h2>More Than Just a Travel Agency</h2>
          <p>
            Every expedition is built around authentic connections, mountain safety, and sustainable exploration.
          </p>
        </div>

        <div className="bb-values-grid">
          {values.map((val) => (
            <div className="bb-value-card" key={val.num}>
              <div className="bb-value-top">
                <div className="bb-value-icon-box">
                  <i className={val.icon}></i>
                </div>
                <span className="bb-value-num">{val.num}</span>
              </div>
              <h3>{val.title}</h3>
              <p>{val.desc}</p>
            </div>
          ))}
        </div>
      </section>

      {/* 4. Team Section */}
      <section className="bb-team-section">
        <div className="bb-section-head">
          <span className="bb-eyebrow">Meet The Crew</span>
          <h2>The Faces Behind the Magic</h2>
          <p>A small team with a massive love for the Himalayas and beyond.</p>
        </div>

        <div className="bb-team-grid">
          {team.map((member) => (
            <div className="bb-team-card" key={member.name}>
              <div className="bb-member-avatar-wrap">
                <img src={member.img} alt={member.name} />
              </div>
              <span className="bb-member-tag">{member.badge}</span>
              <h4>{member.name}</h4>
              <div className="bb-member-role">{member.role}</div>
              <div className="bb-member-bio">{member.bio}</div>
            </div>
          ))}
        </div>
      </section>

      {/* 5. Journey Milestones (Dark Luxury Theme) */}
      <section className="bb-milestone-section">
        <div className="bb-milestone-inner">
          <div className="bb-section-head">
            <span className="bb-eyebrow" style={{ color: "#fdb403" }}>
              Our Timeline
            </span>
            <h2>Our Journey So Far</h2>
            <p>From an 8-person Kasol trip to an award-winning Himalayan travel community.</p>
          </div>

          <div className="bb-timeline-grid">
            {milestones.map((item) => (
              <div className="bb-milestone-card" key={item.year}>
                <div className="bb-year-pill">{item.year}</div>
                <div className="bb-milestone-tag">{item.tag}</div>
                <div className="bb-milestone-text">{item.text}</div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* 6. Traveler Quote */}
      <div className="bb-quote-wrap">
        <div className="bb-quote-card">
          <div className="bb-quote-icon">
            <i className="fa-solid fa-quote-left"></i>
          </div>
          <p className="bb-quote-text">
            "Travel is the only thing you buy that makes you richer. And with Backpacker Bunny, every penny feels like an investment in joy."
          </p>
          <div className="bb-quote-author">
            — Anjali, regular traveler (9 trips & counting)
          </div>
        </div>
      </div>

      {/* 7. Traveler Reviews Marquee */}
      <ReviewsMarquee />

      {/* 8. Final Gold CTA Banner */}
      <div className="bb-about-cta-wrap">
        <div className="bb-about-cta">
          <h3>Ready to write your own story?</h3>
          <p>
            Join a community that travels with heart. Whether you're a solo adventurer or a group of friends, we've got the perfect escape waiting.
          </p>
          <div className="bb-cta-actions">
            <button className="bb-cta-btn-dark" onClick={() => setModalOpen(true)}>
              <span>Plan Custom Trip</span>
              <i className="fa-solid fa-paper-plane"></i>
            </button>
            <Link to="/shimla-manali-expedition" className="bb-cta-btn-outline">
              <span>Explore Our Trips</span>
              <i className="fa-solid fa-arrow-right"></i>
            </Link>
          </div>
        </div>
      </div>

      <PopupForm
        isOpen={modalOpen}
        onClose={() => setModalOpen(false)}
        defaultDestination="Custom Expedition"
      />
    </div>
  );
}
