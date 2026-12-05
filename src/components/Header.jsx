import React, { useState, useEffect } from "react";
import { Link, useLocation } from "react-router-dom";
import { PHONE_PRIMARY } from "../data/packages";

export const signatureJourneys = [
  {
    name: "Manali & Chandratal",
    tag: "Moon Lake",
    icon: "fas fa-moon",
    link: "/manali-chandratal"
  },
  {
    name: "Winter Spiti (7N-6D)",
    tag: "Kalpa · Kaza · Chitkul",
    icon: "fas fa-snowflake",
    link: "/winter-spiti"
  },
  {
    name: "Winter Spiti 4×4 Expedition",
    tag: "4×4 Snow SUV",
    icon: "fas fa-truck-monster",
    link: "/winter-spiti-4x4"
  },
  {
    name: "Manali-Kasol Circuit",
    tag: "Parvati valley",
    icon: "fas fa-leaf",
    link: "/manali-kasol-circuit"
  },
  {
    name: "Shimla & Manali Expedition",
    tag: "Heritage + adv",
    icon: "fas fa-landmark",
    link: "/shimla-manali-expedition"
  },
  {
    name: "Zanskar & Gumbok Rangan",
    tag: "Remote Zanskar",
    icon: "fas fa-mountain-city",
    link: "/zanskar-valley-gonbo-rangjon"
  },
  {
    name: "Manali Jispa",
    tag: "Bhaga River",
    icon: "fa-brands fa-yelp",
    link: "/Manali-Jispa"
  },
  {
    name: "Manali Weekend Getaway",
    tag: "Naggar Castle",
    icon: "fa-brands fa-phoenix-framework",
    link: "/Manali-Weekend-Getaway"
  },
  {
    name: "Zanskar Backpacking",
    tag: "Zanskar + Kasol",
    icon: "fas fa-mountain",
    link: "/zankar-manali-kasol"
  },
  {
    name: "Manali Gumbok Rangan",
    tag: "Gonbo + Kasol",
    icon: "fas fa-campground",
    link: "/manali-gumbo-Rangan"
  }
];

export default function Header() {
  const [drawerOpen, setDrawerOpen] = useState(false);
  const [expSubmenuOpen, setExpSubmenuOpen] = useState(false);
  const location = useLocation();

  // Close drawer on route change
  useEffect(() => {
    setDrawerOpen(false);
    setExpSubmenuOpen(false);
  }, [location.pathname]);

  // Lock body scroll when mobile drawer is open
  useEffect(() => {
    if (drawerOpen) {
      document.body.style.overflow = "hidden";
    } else {
      document.body.style.overflow = "";
    }
  }, [drawerOpen]);

  return (
    <>
      <div className="top-accent">
        🐰 Flat 20% OFF 🎉 Book Manali now & save big. Hurry! ⏳
      </div>

      <header className="site-header">
        <style>{`
          .top-accent {
            background: #fdb403;
            color: #0a0a0a;
            font-size: 0.8rem;
            font-weight: 800;
            text-align: center;
            padding: 8px 16px;
            letter-spacing: 0.5px;
          }
          .site-header {
            width: 100%;
            background: #0a0a0a;
            backdrop-filter: blur(8px);
            border-bottom: 2px solid #fdb403;
            position: sticky;
            top: 0;
            z-index: 1200;
          }
          .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 84px;
            width: 100%;
          }
          .brand-logo {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
          }
          .brand-logo img {
            height: 52px;
            width: auto;
            display: block;
            border-radius: 10px;
            transition: transform 0.2s ease;
          }
          .brand-logo:hover img {
            transform: scale(1.04);
          }
          .logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
          }
          .logo-main {
            font-size: 1.45rem;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: #fdb403;
          }
          .logo-sub {
            font-size: 0.65rem;
            color: #d1d5db;
            letter-spacing: 1.5px;
            font-weight: 600;
          }
          .desktop-nav {
            display: flex;
            align-items: center;
            gap: 24px;
          }
          .nav-item {
            color: #ffffff;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            padding: 8px 12px;
            transition: color 0.2s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            background: transparent;
            border: none;
            cursor: pointer;
            font-family: inherit;
          }
          .nav-item:hover, .nav-item.active {
            color: #fdb403;
          }
          .mega-menu {
            position: relative;
          }
          .mega-panel {
            position: absolute;
            top: 100%;
            left: -180px;
            width: 740px;
            background: #111111;
            border: 1px solid #2a2a2a;
            border-top: 3px solid #fdb403;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.75);
            padding: 26px 30px 28px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.25s ease;
            z-index: 1000;
          }
          .mega-menu:hover .mega-panel {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
          }
          .panel-head {
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #fdb403;
            margin-bottom: 20px;
            border-left: 3px solid #fdb403;
            padding-left: 14px;
            line-height: 1;
          }
          .trip-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px 24px;
          }
          .trip-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 10px 14px;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.2s ease;
            color: #ffffff;
          }
          .trip-link:hover {
            background: #1f1f1f;
            transform: translateX(6px);
          }
          .trip-link:hover .trip-name {
            color: #fdb403;
          }
          .trip-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            background: #2a2a2a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fdb403;
            font-size: 1.1rem;
            transition: background 0.2s;
          }
          .trip-link:hover .trip-icon {
            background: #333333;
          }
          .trip-info {
            flex: 1;
            min-width: 0;
          }
          .trip-name {
            font-weight: 700;
            color: #ffffff;
            font-size: 0.9rem;
            margin-bottom: 4px;
            line-height: 1.25;
            transition: color 0.2s;
          }
          .trip-tag {
            font-size: 0.62rem;
            font-weight: 700;
            color: #0a0a0a;
            background: #fdb403;
            display: inline-block;
            padding: 2px 10px;
            border-radius: 30px;
            letter-spacing: 0.3px;
          }
          .mobile-actions {
            display: flex;
            align-items: center;
            gap: 14px;
          }
          .phone-cta {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #fdb403;
            color: #0a0a0a;
            padding: 10px 22px;
            border-radius: 40px;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.2s ease;
          }
          .phone-cta:hover {
            background: #e5a302;
            transform: scale(1.02);
          }
          .mobile-toggle {
            display: none;
            background: #2a2a2a;
            border: none;
            font-size: 22px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #fdb403;
          }
          @media (max-width: 960px) {
            .desktop-nav { display: none; }
            .mobile-toggle { display: flex; }
            .phone-cta { display: none; }
            .header-container { height: 72px; padding: 0 20px; }
            .logo-main { font-size: 1.15rem; }
          }
          /* Drawer */
          .drawer-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            z-index: 1300;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
          }
          .drawer-overlay.active {
            opacity: 1;
            visibility: visible;
          }
          .drawer {
            position: fixed;
            top: 0;
            left: -100%;
            width: min(86%, 360px);
            height: 100%;
            background: #121212;
            box-shadow: 12px 0 40px rgba(0, 0, 0, 0.6);
            z-index: 1400;
            transition: left 0.35s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
          }
          .drawer.open {
            left: 0;
          }
          .drawer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 20px;
            border-bottom: 1px solid #222;
          }
          .drawer-logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
          }
          .drawer-logo-img {
            height: 40px;
            border-radius: 8px;
          }
          .drawer-logo-text {
            color: #fdb403;
            font-weight: 800;
            font-size: 1.1rem;
          }
          .close-drawer {
            background: none;
            border: none;
            color: #aaa;
            font-size: 22px;
            cursor: pointer;
          }
          .drawer-nav {
            padding: 16px 0;
            flex: 1;
          }
          .drawer-item {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            font-size: 1rem;
            font-weight: 600;
            color: #ffffff;
            text-decoration: none;
            border-bottom: 1px solid #222;
          }
          .drawer-item i:first-child {
            width: 26px;
            color: #fdb403;
          }
          .drawer-item span {
            flex: 1;
            margin-left: 10px;
          }
          .drawer-submenu {
            display: none;
            background: #1a1a1a;
          }
          .drawer-submenu.open {
            display: block;
          }
          .drawer-subitem {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px 12px 48px;
            font-size: 0.88rem;
            color: #ddddd0;
            text-decoration: none;
            border-bottom: 1px solid #222;
            transition: all 0.2s;
          }
          .drawer-subitem:hover {
            color: #fdb403;
            background: #222;
          }
          .drawer-subitem i {
            color: #fdb403;
            width: 22px;
            text-align: center;
          }
          .drawer-phone {
            margin: 16px 20px 24px;
          }
          .drawer-phone a {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: #fdb403;
            color: #0a0a0a;
            padding: 12px;
            border-radius: 40px;
            font-weight: 700;
            text-decoration: none;
          }
        `}</style>

        <div className="header-container">
          {/* Logo */}
          <Link to="/" className="brand-logo">
            <img src="/BBLogo-Photoroom.png" alt="Backpacker Bunny" />
            <div className="logo-text">
              <span className="logo-main">BACKPACKER BUNNY</span>
              <span className="logo-sub">✦ YOU PACK IT, WE BACK IT ✦</span>
            </div>
          </Link>

          {/* Desktop Navigation */}
          <nav className="desktop-nav">
            <Link
              to="/"
              className={`nav-item ${location.pathname === "/" ? "active" : ""}`}
            >
              Home
            </Link>

            {/* Expeditions Mega Menu */}
            <div className="mega-menu">
              <button className="nav-item">
                Expeditions <i className="fas fa-chevron-down" style={{ fontSize: "0.75rem" }}></i>
              </button>
              <div className="mega-panel">
                <div className="panel-head">SIGNATURE JOURNEYS</div>
                <div className="trip-grid">
                  {signatureJourneys.map((item, idx) => (
                    <Link key={idx} to={item.link} className="trip-link">
                      <div className="trip-icon">
                        <i className={item.icon}></i>
                      </div>
                      <div className="trip-info">
                        <div className="trip-name">{item.name}</div>
                        <span className="trip-tag">{item.tag}</span>
                      </div>
                    </Link>
                  ))}
                </div>
              </div>
            </div>

            <Link
              to="/about-us"
              className={`nav-item ${location.pathname === "/about-us" ? "active" : ""}`}
            >
              About
            </Link>
            <Link
              to="/FAQ"
              className={`nav-item ${location.pathname === "/FAQ" ? "active" : ""}`}
            >
              FAQ
            </Link>
            <Link
              to="/contact-us"
              className={`nav-item ${location.pathname === "/contact-us" ? "active" : ""}`}
            >
              Contact
            </Link>
          </nav>

          {/* Right Mobile / Phone Actions */}
          <div className="mobile-actions">
            <a href={`tel:${PHONE_PRIMARY}`} className="phone-cta">
              <i className="fa-solid fa-phone"></i>
              {PHONE_PRIMARY}
            </a>
            <button
              className="mobile-toggle"
              onClick={() => setDrawerOpen(true)}
              aria-label="Open menu"
            >
              <i className="fas fa-bars"></i>
            </button>
          </div>
        </div>
      </header>

      {/* Drawer Overlay */}
      <div
        className={`drawer-overlay ${drawerOpen ? "active" : ""}`}
        onClick={() => setDrawerOpen(false)}
      ></div>

      {/* Slide-out Drawer */}
      <div className={`drawer ${drawerOpen ? "open" : ""}`}>
        <div className="drawer-header">
          <div className="drawer-logo-area">
            <img src="/BBLogo-Photoroom.png" alt="Logo" className="drawer-logo-img" />
            <span className="drawer-logo-text">BACKPACKER BUNNY</span>
          </div>
          <button className="close-drawer" onClick={() => setDrawerOpen(false)}>
            <i className="fas fa-times"></i>
          </button>
        </div>

        <nav className="drawer-nav">
          <Link to="/" className="drawer-item" onClick={() => setDrawerOpen(false)}>
            <i className="fas fa-home"></i>
            <span>Home</span>
          </Link>

          <div>
            <div
              className="drawer-item"
              style={{ cursor: "pointer" }}
              onClick={() => setExpSubmenuOpen(!expSubmenuOpen)}
            >
              <i className="fas fa-mountain"></i>
              <span>Expeditions</span>
              <i
                className="fas fa-chevron-down"
                style={{
                  transform: expSubmenuOpen ? "rotate(180deg)" : "rotate(0deg)",
                  transition: "transform 0.2s"
                }}
              ></i>
            </div>
            <div className={`drawer-submenu ${expSubmenuOpen ? "open" : ""}`}>
              {signatureJourneys.map((item, idx) => (
                <Link
                  key={idx}
                  to={item.link}
                  className="drawer-subitem"
                  onClick={() => setDrawerOpen(false)}
                >
                  <i className={item.icon}></i>
                  <span>{item.name}</span>
                </Link>
              ))}
            </div>
          </div>

          <Link to="/about-us" className="drawer-item" onClick={() => setDrawerOpen(false)}>
            <i className="fas fa-users"></i>
            <span>About Us</span>
          </Link>
          <Link to="/FAQ" className="drawer-item" onClick={() => setDrawerOpen(false)}>
            <i className="fas fa-question-circle"></i>
            <span>FAQ</span>
          </Link>
          <Link to="/contact-us" className="drawer-item" onClick={() => setDrawerOpen(false)}>
            <i className="fas fa-envelope"></i>
            <span>Contact Us</span>
          </Link>
        </nav>

        <div className="drawer-phone">
          <a href={`tel:${PHONE_PRIMARY}`}>
            <i className="fa-solid fa-phone"></i>
            <span>Call: {PHONE_PRIMARY}</span>
          </a>
        </div>
      </div>
    </>
  );
}
