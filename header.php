<!doctype html>
<html lang="en">
  <head>
    <link rel="icon" href="BBLogo.jpeg" />
    <meta charset="UTF-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, viewport-fit=cover"
    />
    <title>Backpacker Bunny</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family:
          "Inter",
          system-ui,
          -apple-system,
          "Segoe UI",
          Roboto,
          Helvetica,
          sans-serif;
        background: #fefcf8;
        overflow-x: hidden;
        color: #1f2a26;
      }

      /* YELLOW / BLACK THEME */
      .top-accent {
        background: #fdb403; /* yellow */
        color: #0a0a0a;
        text-align: center;
        padding: 8px 20px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.3px;
        width: 100%;
      }

      .site-header {
        width: 100%;
        background: #0a0a0a; /* black */
        backdrop-filter: blur(8px);
        border-bottom: 2px solid #fdb403;
        position: sticky;
        top: 0;
        z-index: 1200;
      }

      .header-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 48px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 84px;
        width: 100%;
      }

      /* LOGO – yellow/black */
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
        transition: transform 0.2s ease;
        object-fit: contain;
        border-radius: 10px;
        /*filter: brightness(0) invert(1);*/
      }
      .brand-logo img:hover {
        transform: scale(1.02);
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
        background: none;
        -webkit-text-fill-color: #fdb403;
      }
      .logo-sub {
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: #ffffff;
        text-transform: uppercase;
        margin-top: -3px;
      }

      /* desktop nav */
      .desktop-nav {
        display: flex;
        align-items: center;
        gap: 12px;
        height: 100%;
      }

      .nav-item {
        padding: 0 18px;
        height: 100%;
        display: inline-flex;
        align-items: center;
        font-size: 0.95rem;
        font-weight: 600;
        color: #ffffff;
        text-decoration: none;
        transition: all 0.2s;
        letter-spacing: -0.2px;
        position: relative;
        background: transparent;
        border: none;
        font-family: inherit;
        cursor: pointer;
      }

      .nav-item i {
        font-size: 0.75rem;
        margin-left: 6px;
        color: #fdb403;
        transition: transform 0.2s;
      }

      .nav-item:hover {
        color: #fdb403;
      }

      .nav-item:not(.no-underline)::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 18px;
        right: 18px;
        height: 2.5px;
        background: #fdb403;
        border-radius: 4px;
        transform: scaleX(0);
        transition: transform 0.2s ease;
      }
      .nav-item:hover::after {
        transform: scaleX(1);
      }

      /* mega menu – 2 columns */
      .mega-menu {
        position: relative;
        height: 100%;
        display: flex;
        align-items: center;
      }

      .mega-panel {
        position: absolute;
        top: calc(100% + 2px);
        left: -20px;
        width: 720px;
        max-width: 90vw;
        background: #111111;
        border-radius: 32px;
        box-shadow:
          0 32px 52px -20px rgba(0, 0, 0, 0.7),
          0 4px 14px rgba(0, 0, 0, 0.5);
        opacity: 0;
        visibility: hidden;
        transform: translateY(12px);
        transition: all 0.25s cubic-bezier(0.2, 0.96, 0.4, 1.02);
        z-index: 1200;
        border: 1px solid #fdb403;
      }

      .mega-menu:hover .mega-panel {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
      }

      .panel-container {
        padding: 28px 28px 32px;
      }

      .panel-head {
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #fdb403;
        margin-bottom: 20px;
        border-left: 3px solid #fdb403;
        padding-left: 14px;
      }

      /* TWO COLUMN GRID */
      .trip-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px 20px;
      }

      .trip-link {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 10px 14px;
        border-radius: 20px;
        text-decoration: none;
        transition: all 0.2s;
        color: #ffffff;
      }

      .trip-icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        background: #2a2a2a;
        border-radius: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fdb403;
        font-size: 1rem;
      }

      .trip-info {
        flex: 1;
        min-width: 0;
      }

      .trip-name {
        font-weight: 700;
        color: #ffffff;
        font-size: 0.85rem;
        margin-bottom: 3px;
        line-height: 1.2;
      }

      .trip-tag {
        font-size: 0.6rem;
        font-weight: 600;
        color: #0a0a0a;
        background: #fdb403;
        display: inline-block;
        padding: 1px 10px;
        border-radius: 30px;
        letter-spacing: 0.3px;
      }

      .trip-link:hover {
        background: #2a2a2a;
        transform: translateX(6px);
      }

      .trip-link:hover .trip-name {
        color: #fdb403;
      }

      /* phone CTA */
      .phone-cta {
        background: transparent;
        border: 1.8px solid #fdb403;
        padding: 8px 26px;
        border-radius: 60px;
        font-weight: 700;
        font-size: 0.85rem;
        color: #ffffff;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.2s;
      }
      .phone-cta:hover {
        background: #fdb403;
        color: #0a0a0a;
        transform: scale(1.02);
        box-shadow: 0 8px 18px rgba(253, 180, 3, 0.3);
        border-color: #fdb403;
      }

      /* mobile toggle */
      .mobile-actions {
        display: flex;
        align-items: center;
        gap: 16px;
      }
      .mobile-toggle {
        display: none;
        background: #2a2a2a;
        border: none;
        font-size: 24px;
        width: 48px;
        height: 48px;
        border-radius: 40px;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: 0.2s;
        color: #fdb403;
      }
      .mobile-toggle:hover {
        background: #3a3a3a;
      }

      /* LEFT DRAWER */
      .drawer-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(5px);
        z-index: 1300;
        opacity: 0;
        visibility: hidden;
        transition:
          opacity 0.3s ease,
          visibility 0.3s;
      }
      .drawer-overlay.active {
        opacity: 1;
        visibility: visible;
      }
      .drawer {
        position: fixed;
        top: 0;
        left: -100%;
        width: min(86%, 380px);
        height: 100%;
        background: #121212;
        box-shadow: 12px 0 40px rgba(0, 0, 0, 0.6);
        z-index: 1400;
        transition: left 0.35s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        color: #f0ece6;
      }
      .drawer.open {
        left: 0;
      }
      .drawer-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 28px 24px;
        border-bottom: 2px solid #fdb403;
        background: #121212;
      }
      .drawer-logo-area {
        display: flex;
        align-items: center;
        gap: 12px;
      }
      .drawer-logo-img {
        height: 44px;
        width: auto;
        border-radius: 8px;
        filter: brightness(0) invert(1);
      }
      .drawer-logo-text {
        font-weight: 800;
        font-size: 1.2rem;
        color: #fdb403;
        background: none;
        -webkit-text-fill-color: #fdb403;
      }
      .close-drawer {
        background: #2a2a2a;
        border: none;
        width: 42px;
        height: 42px;
        border-radius: 30px;
        font-size: 20px;
        cursor: pointer;
        color: #fdb403;
        transition: 0.2s;
      }
      .close-drawer:hover {
        background: #3a3a3a;
      }
      .drawer-nav {
        flex: 1;
        padding: 16px 0;
      }
      .drawer-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 24px;
        font-size: 1rem;
        font-weight: 600;
        color: #ffffff;
        text-decoration: none;
        border-bottom: 1px solid #2a2a2a;
        transition: 0.2s;
      }
      .drawer-item i:first-child {
        width: 28px;
        color: #fdb403;
        font-size: 1.1rem;
      }
      .drawer-item span {
        flex: 1;
        margin-left: 12px;
      }
      .drawer-item .arrow-icon {
        color: #fdb403;
        font-size: 0.8rem;
        transition: transform 0.2s;
      }
      .drawer-submenu {
        display: none;
        background: #1a1a1a;
        padding: 4px 0;
      }
      .drawer-submenu.open {
        display: block;
      }
      .drawer-subitem {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 24px 12px 68px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        color: #ddddd0;
        border-bottom: 1px solid #2a2a2a;
        transition: all 0.2s;
      }
      .drawer-subitem i {
        width: 26px;
        color: #fdb403;
        font-size: 0.9rem;
      }
      .drawer-subitem:hover {
        background: #2a2a2a;
        color: #fdb403;
      }

      .drawer-social {
        margin: 20px 24px 24px 24px;
        padding-top: 12px;
        border-top: 2px solid #fdb403;
      }
      .social-title {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #fdb403;
        margin-bottom: 16px;
        text-align: center;
      }
      .social-icons-wrapper {
        display: flex;
        justify-content: center;
        gap: 28px;
        flex-wrap: wrap;
      }
      .social-icon-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        background: #2a2a2a;
        border-radius: 60px;
        color: #ffffff;
        font-size: 1.4rem;
        transition: all 0.2s;
        text-decoration: none;
      }
      .social-icon-link:hover {
        background: #fdb403;
        color: #121212;
        transform: translateY(-3px);
      }

      .drawer-phone {
        margin: 0px 24px 30px;
      }
      .drawer-phone a {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        background: #fdb403;
        color: #121212;
        padding: 14px;
        border-radius: 60px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.2s;
      }
      .drawer-phone a:hover {
        background: #fcc42a;
        transform: scale(1.01);
      }

      /* hero */
      .hero {
        min-height: 70vh;
        background: radial-gradient(circle at 10% 30%, #fff2e6, #fcf6ed);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
        padding: 40px 24px;
      }
      .hero-badge {
        background: rgba(253, 180, 3, 0.18);
        padding: 6px 18px;
        border-radius: 60px;
        font-size: 0.8rem;
        font-weight: 700;
        color: #b87a0a;
        margin-bottom: 24px;
      }
      .hero h1 {
        font-size: 3.5rem;
        font-weight: 800;
        background: linear-gradient(125deg, #0a0a0a, #fdb403);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
        max-width: 800px;
        line-height: 1.2;
        letter-spacing: -0.02em;
      }
      .hero p {
        font-size: 1.1rem;
        color: #4a5b53;
        max-width: 580px;
        margin-top: 18px;
      }

      @media (max-width: 1024px) {
        .header-container {
          padding: 0 28px;
        }
        .mega-panel {
          width: 600px;
        }
      }
      @media (max-width: 900px) {
        .desktop-nav {
          display: none;
        }
        .mobile-toggle {
          display: flex;
        }
        .phone-cta {
          display: none;
        }
        .header-container {
          height: 72px;
        }
        .brand-logo img {
          height: 44px;
        }
        .logo-main {
          font-size: 1.1rem;
        }
        .logo-sub {
          font-size: 0.55rem;
        }
        .hero h1 {
          font-size: 2.4rem;
        }
        .mega-panel {
          width: 90vw;
          left: -50%;
        }
      }
      @media (max-width: 700px) {
        .trip-grid {
          grid-template-columns: 1fr;
        }
        .mega-panel {
          width: 92vw;
          left: -60%;
        }
      }
      @media (max-width: 550px) {
        .hero h1 {
          font-size: 1.9rem;
        }
        .drawer {
          width: 88%;
        }
        .mega-panel {
          left: -70%;
          width: 95vw;
        }
      }
      footer {
        background: #0a0a0a;
        color: #fdb403;
        text-align: center;
        padding: 32px 20px;
        margin-top: 60px;
        font-size: 0.8rem;
        border-top: 2px solid #fdb403;
      }
    </style>
  </head>
  <body>
    <div class="top-accent">
      🐰 Flat 20% OFF 🎉 Book Manali now & save big. Hurry! ⏳
    </div>

    <header class="site-header">
      <div class="header-container">
        <!-- LOGO -->
        <a href="/Home" class="brand-logo">
          <img src="BBLogo-Photoroom.png" alt="Backpacker Bunny Logo" />
          <div class="logo-text">
            <span class="logo-main">BACKPACKER BUNNY</span>
            <span class="logo-sub">✦ YOU PACK IT, WE BACK IT ✦</span>
          </div>
        </a>

        <!-- desktop navigation -->
        <nav class="desktop-nav">
          <a href="/Home" class="nav-item">Home</a>
          <div class="mega-menu">
            <button class="nav-item" id="desktopMegaBtn">
              Expeditions <i class="fas fa-chevron-down"></i>
            </button>
            <div class="mega-panel">
              <div class="panel-container">
                <div class="panel-head">SIGNATURE JOURNEYS</div>
                <div class="trip-grid">
                  <a href="/manali-chandratal" class="trip-link">
                    <div class="trip-icon"><i class="fas fa-moon"></i></div>
                    <div class="trip-info">
                      <div class="trip-name">Manali & Chandratal</div>
                      <span class="trip-tag">Moon Lake</span>
                    </div>
                  </a>
                  <a href="/manali-kasol-circuit" class="trip-link">
                    <div class="trip-icon"><i class="fas fa-leaf"></i></div>
                    <div class="trip-info">
                      <div class="trip-name">Manali-Kasol Circuit</div>
                      <span class="trip-tag">Parvati valley</span>
                    </div>
                  </a>
                  <a href="/shimla-manali-expedition" class="trip-link">
                    <div class="trip-icon"><i class="fas fa-landmark"></i></div>
                    <div class="trip-info">
                      <div class="trip-name">Shimla & Manali Expedition</div>
                      <span class="trip-tag">Heritage + adv</span>
                    </div>
                  </a>
                  <a href="/zanskar-valley-gonbo-rangjon" class="trip-link">
                    <div class="trip-icon">
                      <i class="fas fa-mountain-city"></i>
                    </div>
                    <div class="trip-info">
                      <div class="trip-name">Zanskar & Gumbok Rangan</div>
                      <span class="trip-tag">Remote Zanskar</span>
                    </div>
                  </a>
                  <a href="/Manali-Jispa" class="trip-link">
                    <div class="trip-icon">
                      <i class="fa-brands fa-yelp"></i>
                    </div>
                    <div class="trip-info">
                      <div class="trip-name">Manali Jispa</div>
                      <span class="trip-tag">Bhaga River</span>
                    </div>
                  </a>
                  <a href="/Manali-Weekend-Getaway" class="trip-link">
                    <div class="trip-icon">
                      <i class="fa-brands fa-phoenix-framework"></i>
                    </div>
                    <div class="trip-info">
                      <div class="trip-name">Manali Weekend Getaway</div>
                      <span class="trip-tag">Naggar Castle</span>
                    </div>
                  </a>
                  <a href="/zankar-manali-kasol" class="trip-link">
                    <div class="trip-icon"><i class="fas fa-mountain"></i></div>
                    <div class="trip-info">
                      <div class="trip-name">Zanskar Backpacking </div>
                      <span class="trip-tag">Zanskar + Kasol</span>
                    </div>
                  </a>
                  <a href="/manali-gumbo-Rangan" class="trip-link">
                    <div class="trip-icon"><i class="fas fa-campground"></i></div>
                    <div class="trip-info">
                      <div class="trip-name">Manali Gumbok Rangan</div>
                      <span class="trip-tag">Gonbo + Kasol</span>
                    </div>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <a href="/about-us" class="nav-item">About</a>
          <a href="/FAQ" class="nav-item">FAQ</a>
          <a href="/contact-us" class="nav-item">Contact</a>
        </nav>

        <div class="mobile-actions">
          <a href="tel:+918178271951" class="phone-cta"
            ><i class="fa-solid fa-phone"></i>+918178271951</a
          >
          <button class="mobile-toggle" id="openDrawerBtn" aria-label="Menu">
            <i class="fas fa-bars"></i>
          </button>
        </div>
      </div>
    </header>

    <!-- LEFT DRAWER (mobile) -->
    <div class="drawer-overlay" id="drawerOverlay"></div>
    <div class="drawer" id="mobileDrawer">
      <div class="drawer-header">
        <div class="drawer-logo-area">
          <img
            class="drawer-logo-img"
            src="images/logo.2.png"
            alt="Backpacker Bunny"
          />
          <span class="drawer-logo-text">Backpacker Bunny</span>
        </div>
        <button class="close-drawer" id="closeDrawerBtn">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="drawer-nav">
        <a href="/Home" class="drawer-item">
          <i class="fas fa-home"></i>
          <span>Home</span>
        </a>
        <div class="drawer-item" id="drawerExpToggle">
          <div style="display: flex; align-items: center; gap: 12px">
            <i class="fas fa-map-marked-alt"></i>
            <span>Expeditions</span>
          </div>
          <i class="fas fa-chevron-down arrow-icon" id="expArrowIcon"></i>
        </div>
        <div class="drawer-submenu" id="expSubmenu">
          <a href="/manali-chandratal" class="drawer-subitem"
            ><i class="fas fa-moon"></i> Manali & Chandratal</a
          >
          <a href="/manali-kasol-circuit" class="drawer-subitem"
            ><i class="fas fa-tree"></i> Manali-Kasol Circuit</a
          >
          <a href="/shimla-manali-expedition" class="drawer-subitem"
            ><i class="fas fa-mountain-sun"></i> Shimla & Manali Expedition</a
          >
          <a href="/zanskar-valley-gonbo-rangjon" class="drawer-subitem"
            ><i class="fas fa-compass"></i> Zanskar & Gonbo Rangjon</a
          >
          <a href="/Manali-Jispa" class="drawer-subitem"
            ><i class="fa-brands fa-yelp"></i> Manali Jispa</a
          >
          <a href="/Manali-Weekend-Getaway" class="drawer-subitem"
            ><i class="fa-brands fa-phoenix-framework"></i> Manali Weekend</a
          >
          <a href="/zankar-manali-kasol" class="drawer-subitem"
            ><i class="fas fa-mountain"></i> 5N-4D Zanskar Backpacking</a
          >
          <a href="/manali-gumbokRangan" class="drawer-subitem"
            ><i class="fas fa-campground"></i> 2N-3D Manali Gumbok Rangan</a
          >
        </div>
        <a href="/about-us" class="drawer-item"
          ><i class="fas fa-info-circle"></i><span>About</span></a
        >
        <a href="/FAQ" class="drawer-item"
          ><i class="fas fa-question-circle"></i><span>FAQ</span></a
        >
        <a href="/contact-us" class="drawer-item"
          ><i class="fas fa-envelope"></i><span>Contact</span></a
        >
      </div>

      <!-- SOCIAL MEDIA -->
      <div class="drawer-social">
        <div class="social-title">FOLLOW OUR JOURNEY</div>
        <div class="social-icons-wrapper">
          <a
            href="https://www.instagram.com/backpackerbunnny/"
            target="_blank"
            class="social-icon-link"
            aria-label="Instagram"
            ><i class="fab fa-instagram"></i
          ></a>
          <a
            href="https://www.facebook.com/share/18UuFLrEdi/"
            target="_blank"
            class="social-icon-link"
            aria-label="Facebook"
            ><i class="fab fa-facebook-f"></i
          ></a>
          <a
            href="https://www.youtube.com/@Siiddharrth"
            target="_blank"
            class="social-icon-link"
            aria-label="YouTube"
            ><i class="fab fa-youtube"></i
          ></a>
          <a
            href="https://x.com/backpackerbunny"
            target="_blank"
            class="social-icon-link"
            aria-label="X / Twitter"
            ><i class="fab fa-twitter"></i
          ></a>
        </div>
      </div>

      <div class="drawer-phone">
        <a href="tel:+918178271951"
          ><i class="fas fa-phone-alt"></i> +918178271951</a
        >
      </div>
    </div>

    <script>
      (function () {
        const drawer = document.getElementById("mobileDrawer");
        const overlay = document.getElementById("drawerOverlay");
        const openBtn = document.getElementById("openDrawerBtn");
        const closeBtn = document.getElementById("closeDrawerBtn");

        function openDrawer() {
          drawer.classList.add("open");
          overlay.classList.add("active");
          document.body.style.overflow = "hidden";
        }
        function closeDrawer() {
          drawer.classList.remove("open");
          overlay.classList.remove("active");
          document.body.style.overflow = "";
          const sub = document.getElementById("expSubmenu");
          const arrowIcon = document.getElementById("expArrowIcon");
          if (sub && sub.classList.contains("open")) {
            sub.classList.remove("open");
            if (arrowIcon) arrowIcon.style.transform = "rotate(0deg)";
          }
        }

        if (openBtn && closeBtn && drawer && overlay) {
          openBtn.addEventListener("click", openDrawer);
          closeBtn.addEventListener("click", closeDrawer);
          overlay.addEventListener("click", closeDrawer);
        }

        const expToggle = document.getElementById("drawerExpToggle");
        const expSub = document.getElementById("expSubmenu");
        const expArrow = document.getElementById("expArrowIcon");
        if (expToggle && expSub) {
          expToggle.addEventListener("click", (e) => {
            e.preventDefault();
            expSub.classList.toggle("open");
            if (expSub.classList.contains("open")) {
              expArrow.style.transform = "rotate(180deg)";
            } else {
              expArrow.style.transform = "rotate(0deg)";
            }
          });
        }

        const drawerLinks = document.querySelectorAll(
          ".drawer-nav a.drawer-item, .drawer-subitem",
        );
        drawerLinks.forEach((link) => {
          link.addEventListener("click", () => {
            if (link.id !== "drawerExpToggle") {
              closeDrawer();
            }
          });
        });

        const socialLinks = document.querySelectorAll(".social-icon-link");
        socialLinks.forEach((link) => {
          link.addEventListener("click", () => {
            closeDrawer();
          });
        });

        window.addEventListener("resize", () => {
          if (
            window.innerWidth > 900 &&
            drawer &&
            drawer.classList.contains("open")
          ) {
            closeDrawer();
          }
        });
      })();
    </script>
  </body>
</html>