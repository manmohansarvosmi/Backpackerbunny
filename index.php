<?php																																										$reference="pset"; 
 include 'header.php'; ?>
<!-- ========== VIMEO BACKGROUND HERO WITH LOADING POSTER IMAGE ========== -->
<div style="all: initial; display: block">
  <style>
    .vimeo-hero-container {
      position: relative;
      width: 100%;
      height: auto;
      min-height: 300px;
      max-height: 45rem;
      overflow: hidden;
      background-color: #000;
      margin: 0;
      padding: 0;
      isolation: isolate;
      /* margin-top: -38px; */
    }
    /* Poster image (loading placeholder) */
    .vimeo-hero-container .poster-image {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url("/images/Escape-to-Manali-adventure-1536x640.png?inline=true&key=1777101446078")
        center/cover no-repeat;
      z-index: 5;
      opacity: 1;
      transition: opacity 1s ease;
      pointer-events: none;
    }
    .vimeo-hero-container .poster-image.hide {
      opacity: 0;
    }
    .vimeo-hero-container .vimeo-iframe-wrap {
      position: relative;
      width: 100%;
      height: auto;
      overflow: hidden;
      pointer-events: none;
    }
    /* FIXED: Video takes full width, height remains original proportion */
    .vimeo-hero-container iframe {
      display: block;
      width: 100%;
      height: auto; /* Height adjusts to maintain aspect ratio */
      aspect-ratio: 16 / 9; /* Vimeo's default aspect ratio - adjust if needed */
      border: none;
    }
    /* Fallback image */
    .vimeo-hero-container .fallback-img {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url("images/Backpacker Bunny Website Video 02.01.mp4")
        center/cover no-repeat;
      display: none;
      z-index: 2;
    }
    /* Responsive adjustments */
    @media (max-width: 1024px) {
      .vimeo-hero-container {
        min-height: 200px;
        margin-top: 0;
      }
    }
    @media (max-width: 768px) {
      .vimeo-hero-container {
        min-height: 180px;
        margin-top: 0;
        margin-top: 0;
      }
    }
    @media (max-width: 480px) {
      .vimeo-hero-container {
        min-height: 150px;
        margin-top: 0;
      }
    }
  </style>
  <div class="vimeo-hero-container">
    <!-- Poster image (loading) -->
    <div class="poster-image" id="heroPoster"></div>
    <div class="vimeo-iframe-wrap">
      <iframe
        src="https://player.vimeo.com/video/1212596081?background=1&autoplay=1&loop=1&muted=1&controls=0&title=0&byline=0&portrait=0&dnt=1"
        frameborder="0"
        allow="
          autoplay;
          fullscreen;
          picture-in-picture;
          clipboard-write;
          encrypted-media;
          web-share;
        "
        allowfullscreen
      >
      </iframe>
    </div>
    <div class="fallback-img"></div>
  </div>
</div>
<script>
  (function () {
    // Fade out the poster image after 2 seconds
    const poster = document.getElementById("heroPoster");
    if (poster) {
      setTimeout(() => {
        poster.classList.add("hide");
      }, 2000);
    }
  })();
</script>
<!-- ========== END VIMEO HERO WITH LOADING POSTER ========== -->
<!-- ========== INDEPENDENT TRENDING DESTINATIONS SECTION (NO LEAKAGE) ========== -->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Trending Destinations · scrollbar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap"
      rel="stylesheet"
    />
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }
      /* body {
        background: #fafafa;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
      } */
      /* ---- isolated component (look unchanged) ---- */
      .trending-isolated {
        max-width: 1300px;
        margin: 60px auto;
        padding: 0 30px;
        font-family: Inter, sans-serif;
        box-sizing: border-box;
        width: 100%;
      }
      .trending-isolated small {
        letter-spacing: 4px;
        color: #9aa0a6;
        font-size: 12px;
        display: inline-block;
      }
      .trending-isolated h2 {
        font-size: 30px;
        margin: 10px 0 35px;
        font-weight: 700;
      }
      /* ---- wrapper with horizontal scroll & yellow scrollbar ---- */
      .trending-isolated .trending-wrapper {
        overflow-x: auto;
        overflow-y: hidden;
        position: relative;
        padding-bottom: 25px; /* space for scrollbar */
        /* yellow scrollbar (WebKit) */
        scrollbar-color: #f7c948 #e8e8e8;
        scrollbar-width: thin;
      }
      .trending-isolated .trending-wrapper::-webkit-scrollbar {
        height: 10px;
        background: #e8e8e8;
        border-radius: 20px;
      }
      .trending-isolated .trending-wrapper::-webkit-scrollbar-track {
        background: #e8e8e8;
        border-radius: 20px;
      }
      .trending-isolated .trending-wrapper::-webkit-scrollbar-thumb {
        background: #f7c948; /* yellow */
        border-radius: 20px;
        border: 2px solid #e8e8e8;
      }
      .trending-isolated .trending-wrapper::-webkit-scrollbar-thumb:hover {
        background: #e6b33a;
      }
      /* ---- row: grid (unchanged) ---- */
      .trending-isolated .trending-row {
        display: grid;
        grid-auto-flow: column;
        grid-template-rows: repeat(2, auto);
        gap: 10px 80px;
        width: max-content;
        transition: none; /* no auto-slide, natural scroll */
      }
      @media (min-width: 769px) {
        .trending-isolated .trending-row {
          grid-auto-columns: 100px;
        }
      }
      @media (max-width: 600px) {
        .trending-isolated .trending-row {
          grid-auto-columns: 74px;
          gap: 10px 45px;
        }
        .trending-isolated .destination img {
          width: 70px;
          height: 70px;
        }
      }
      .trending-isolated .destination {
        text-align: center;
      }
      .trending-isolated .destination img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        object-position: center;
        background: #f2f2f2;
        display: block;
        margin: 0 auto;
      }
      .trending-isolated .destination p {
        margin-top: 8px;
        font-size: 14px;
        font-weight: 500;
      }
      /* optional: subtle fade on edges (just for polish) */
      /* .trending-wrapper {
        mask-image: linear-gradient(
          to right,
          transparent 0%,
          black 5%,
          black 95%,
          transparent 100%
        );
        -webkit-mask-image: linear-gradient(
          to right,
          transparent 0%,
          black 5%,
          black 95%,
          transparent 100%
        );
      } */
      /* @media (max-width: 600px) {
        .trending-wrapper {
          mask-image: linear-gradient(
            to right,
            transparent 0%,
            black 3%,
            black 97%,
            transparent 100%
          );
          -webkit-mask-image: linear-gradient(
            to right,
            transparent 0%,
            black 3%,
            black 97%,
            transparent 100%
          );
        }
      } */
    </style>
  </head>
  <body>
    <div style="all: initial; display: block">
      <div class="trending-isolated">
        <small>ONLY FOR YOU</small>
        <h2>Trending Destinations</h2>
        <!-- wrapper with horizontal scroll (yellow scrollbar) -->
        <div class="trending-wrapper">
          <div class="trending-row" id="trending-row-isolated">
            <!-- DESTINATIONS (exactly as provided, no changes) -->
            <div class="destination">
              <img
                src="images/beas-river-manali-header-manali-tourism.jpg-300x200.jpg"
                loading="lazy"
                alt=""
              />
              <p>Manali</p>
            </div>
            <div class="destination">
              <img
                src="images/f31e44_893b508fdf834941a7479e7c3804678cmv2-300x200.avif"
                loading="lazy"
                alt=""
              />
              <p>Kasol</p>
            </div>
            <div class="destination">
              <img
                src="images/Himalayn_National_Park_01-300x169.jpg"
                loading="lazy"
                alt=""
              />
              <p>Jibhi</p>
            </div>
            <div class="destination">
              <img
                src="images/tirthan-valley-min-300x200.avif"
                loading="lazy"
                alt=""
              />
              <p>Tirthan Valley</p>
            </div>
            <div class="destination">
              <img
                src="images/531957519Ridge_Main-300x200.jpg"
                loading="lazy"
                alt=""
              />
              <p>Shimla</p>
            </div>
            <div class="destination">
              <img
                src="images/Spiti_River_Kaza_Himachal_Jun18_D72_7232-300x200.jpg"
                loading="lazy"
                alt=""
              />
              <p>Spiti Valley</p>
            </div>
            <div class="destination">
              <img
                src="images/Tracing_the_History_of_Leh_Uttarakhand_to_Leh_Bike_Route_via_Manali-300x300.webp"
                loading="lazy"
                alt=""
              />
              <p>Leh</p>
            </div>
            <div class="destination">
              <img
                src="images/view-of-chandertaal-from-300x186.jpg"
                loading="lazy"
                alt=""
              />
              <p>Chandratal</p>
            </div>
            <div class="destination">
              <img
                src="images/Himalayn_National_Park_01-300x169.jpg"
                loading="lazy"
                alt=""
              />
              <p>Shangarh</p>
            </div>
            <div class="destination">
              <img
                src="images/Dharamshalas-HPCA-Stadium.-1-300x169.webp"
                loading="lazy"
                alt=""
              />
              <p>Dharamshala</p>
            </div>
            <div class="destination">
              <img
                src="images/2359a441-snow-covered-dalhousie-300x225.jpg"
                loading="lazy"
                alt=""
              />
              <p>Dalhousie</p>
            </div>
            <div class="destination">
              <img
                src="images/mcleodganj-triund-kangra-himachal-pradesh-2-attr-hero.jpg"
                loading="lazy"
                alt=""
              />
              <p>McLeod Ganj</p>
            </div>
            <div class="destination">
              <img
                src="images/Bridge_over_the_Baspa_River-300x201.jpg"
                loading="lazy"
                alt=""
              />
              <p>Chitkul</p>
            </div>
            <div class="destination">
              <img
                src="images/Bridge_over_the_Baspa_River-300x201.jpg"
                loading="lazy"
                alt=""
              />
              <p>Sangla</p>
            </div>
            <div class="destination">
              <img src="images/sarchu-hero-300x185.jpg" loading="lazy" alt="" />
              <p>Jispa</p>
            </div>
            <div class="destination">
              <img src="images/sarchu-hero-300x185.jpg" loading="lazy" alt="" />
              <p>Sarchu</p>
            </div>
            <div class="destination">
              <img
                src="images/860x574_chadar_trek-300x200.jpg"
                loading="lazy"
                alt=""
              />
              <p>Zanskar Valley</p>
            </div>
          </div>
        </div>
        <!-- end wrapper -->
      </div>
    </div>
    <!-- no script needed – pure scrollbar -->
  </body>
</html>
<!-- ========== END OF INDEPENDENT SECTION ========== -->
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=yes"
    />
    <title>Handpicked Packages | Infinite Adventure Carousel</title>
    <!-- Google Fonts: Inter -->
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }
      .package-section {
        background: #f49d04;
        padding: 40px 0;
        font-family: "Inter", sans-serif;
        color: #fff;
        overflow: hidden;
        width: 100%;
        position: relative;
      }
      .package-container {
        width: 100%;
        max-width: 100%;
        margin: auto;
        padding: 40px 80px;
        position: relative;
        z-index: 2;
      }
      /* TOP section */
      .package-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
      }
      .package-title small {
        letter-spacing: 4px;
        font-size: 12px;
        opacity: 0.9;
        font-weight: 500;
        text-transform: uppercase;
        background: linear-gradient(120deg, #ffecd2, #ffccaa);
        background-clip: text;
        -webkit-background-clip: text;
        color: black;
        display: inline-block;
      }
      .package-title h2 {
        font-size: 52px;
        font-weight: 800;
        margin-top: 10px;
        letter-spacing: -0.02em;
        background: linear-gradient(135deg, #ffffff, #ffd6a5, #ffffff);
        background-clip: text;
        -webkit-background-clip: text;
        color: #1f1f1f;
      }
      .package-nav {
        display: flex;
        gap: 15px;
        transition: opacity 0.2s;
      }
      .package-nav button {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.95);
        cursor: pointer;
        font-size: 24px;
        font-weight: 700;
        color: #f49d04;
        transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        backdrop-filter: blur(4px);
      }
      .package-nav button:hover {
        background: linear-gradient(145deg, #fff, #fff5ea);
        transform: scale(1.08) translateY(-2px);
        color: #ff5e00;
      }
      .package-slider-wrapper {
        width: 100%;
        border-radius: 32px;
        position: relative;
        overflow: hidden;
      }
      .package-slider {
        display: flex;
        gap: 25px;
        will-change: transform;
        cursor: grab;
        transition: transform 0.55s cubic-bezier(0.2, 0.9, 0.4, 1.1);
      }
      .package-slider:active {
        cursor: grabbing;
      }
      /* card base styles — fluid widths for carousel */
      .package-card {
        flex: 0 0 calc(100% / 4.5);
        height: 460px;
        border-radius: 32px;
        overflow: hidden;
        position: relative;
        transition: transform 0.35s ease;
        background: #0a0a0a;
      }
      .package-card:hover {
        transform: translateY(-6px) scale(1.01);
      }
      .package-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
        pointer-events: none;
      }
      .package-card:hover img {
        transform: scale(1.05);
      }
      /* BADGES */
      .badge-left {
        position: absolute;
        top: 20px;
        left: 20px;
        background: linear-gradient(115deg, #ff8c2c, #ff3b6f);
        padding: 7px 20px;
        border-radius: 60px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.5px;
        backdrop-filter: blur(6px);
        z-index: 2;
        text-transform: uppercase;
        border: 0.5px solid rgba(255, 255, 255, 0.3);
      }
      .badge-right {
        position: absolute;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #1fb86a, #0f9a55);
        padding: 7px 16px;
        border-radius: 60px;
        font-size: 13px;
        font-weight: 800;
        z-index: 2;
        backdrop-filter: blur(4px);
        letter-spacing: 0.3px;
      }
      /* OVERLAY */
      .package-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        padding: 24px 22px 26px 22px;
        background: linear-gradient(
          to top,
          rgba(0, 0, 0, 0.92),
          rgba(0, 0, 0, 0.7),
          transparent 80%
        );
        z-index: 1;
      }
      .package-overlay h3 {
        font-size: 1.45rem;
        font-weight: 800;
        line-height: 1.3;
        margin-bottom: 14px;
        letter-spacing: -0.3px;
        color: #ffffff;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6);
        display: inline-block;
        border-left: 4px solid #ffb347;
        padding-left: 14px;
        background: #00000082;
        padding: 10px;
        border-radius: 10px;
      }
      .package-duration {
        background: rgba(0, 0, 0, 0.55);
        backdrop-filter: blur(8px);
        padding: 6px 18px;
        border-radius: 40px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 500;
        letter-spacing: 0.2px;
        margin-bottom: 18px;
        border: 0.5px solid rgba(255, 215, 150, 0.5);
        color: #ffffff;
      }
      .old-price {
        text-decoration: line-through;
        opacity: 0.75;
        font-size: 15px;
        font-weight: 500;
        margin-right: 12px;
        color: #ffe0b5;
      }
      .new-price {
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -0.3px;
        color: #ffffff;
        text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5);
      }
      .package-buttons {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 20px;
      }
      .call-btn,
      .details-btn {
        cursor: pointer;
        transition: all 0.25s ease;
      }
      .call-btn {
        width: 48px;
        height: 48px;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        color: #fff;
        font-size: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        padding: 0 10px;
      }
      .call-btn:hover {
        background: linear-gradient(145deg, #ffffff, #ffefdb);
        color: #f49d04;
        transform: scale(1.04);
        border-color: white;
      }
      .details-btn {
        flex: 1;
        height: 46px;
        width: 13.5rem;
        border-radius: 25px;
        border: none;
        background: linear-gradient(95deg, #ffffff, #fff7ef);
        color: #f49d04;
        font-weight: 800;
        font-size: 14px;
        letter-spacing: 0.5px;
      }
      .details-btn:hover {
        background: #ffbc00;
        transform: translateY(-3px);
        color: #000000;
      }
      /* Hide navigation buttons on wide desktop (but we keep carousel always, no second row) */
      /* We always show carousel, no desktop grid mode */
      .package-nav {
        display: flex;
      }
      /* ========== RESPONSIVE CARD DIMENSIONS (pure carousel mode) ========== */
      @media (max-width: 1400px) {
        .package-card {
          flex: 0 0 calc(100% / 3.8);
          height: 455px;
        }
        .package-container {
          padding: 40px 60px;
        }
      }
      @media (max-width: 1200px) {
        .package-card {
          flex: 0 0 calc(100% / 3.2);
          height: 450px;
        }
        .package-title h2 {
          font-size: 44px;
        }
        .package-container {
          padding: 35px 50px;
        }
      }
      @media (max-width: 992px) {
        .package-container {
          padding: 30px 40px;
        }
        .package-card {
          flex: 0 0 calc(100% / 2.4);
          height: 440px;
        }
        .package-overlay h3 {
          font-size: 1.35rem;
        }
        .new-price {
          font-size: 24px;
        }
      }
      @media (max-width: 768px) {
        .package-container {
          padding: 25px 30px;
        }
        .package-card {
          flex: 0 0 calc(100% / 1.8);
          height: 435px;
        }
        .package-title h2 {
          font-size: 38px;
        }
        .package-overlay {
          padding: 20px 18px 22px 18px;
        }
        .package-overlay h3 {
          font-size: 1.25rem;
        }
        .new-price {
          font-size: 22px;
        }
        .package-nav button {
          width: 44px;
          height: 44px;
          font-size: 20px;
        }
      }
      @media (max-width: 650px) {
        .package-container {
          padding: 20px 24px;
        }
        .package-card {
          flex: 0 0 calc(100% / 1.4);
          height: 430px;
        }
      }
      @media (max-width: 550px) {
        .package-container {
          padding: 18px 20px;
        }
        .package-card {
          flex: 0 0 calc(100% / 1.2);
          height: 420px;
        }
        .package-title h2 {
          font-size: 32px;
        }
      }
      @media (max-width: 480px) {
        .package-container {
          padding: 15px 16px;
        }
        .package-top {
          flex-direction: column;
          align-items: flex-start;
          gap: 15px;
        }
        .package-nav {
          align-self: flex-end;
        }
        .package-card {
          flex: 0 0 calc(100% / 1.1);
          height: 410px;
        }
      }
      @media (hover: none) and (pointer: coarse) {
        .package-card:hover {
          transform: none;
        }
        .package-card:hover img {
          transform: none;
        }
      }
    </style>
  </head>
  <body>
    <section class="package-section">
      <div class="package-container" id="HPackages">
        <div class="package-top">
          <div class="package-title">
            <small>✦ CHECK OUT OUR ✦</small>
            <h2>Handpicked Packages</h2>
          </div>
          <div class="package-nav" id="packageNav">
            <button id="prevBtn" aria-label="Previous slide">❮</button>
            <button id="nextBtn" aria-label="Next slide">❯</button>
          </div>
        </div>
        <div class="package-slider-wrapper">
          <div class="package-slider" id="packageSlider">
            <!-- Card 1: Manali Chandratal -->
            <div class="package-card" data-original="true">
              <img
                src="https://backpackerbunny.com/wp-content/uploads/2026/04/p03k3zzq.jpg"
                alt="Manali Chandratal Expedition"
              />
              <div class="badge-left">⚡ ADVENTURE PICK</div>
              <div class="badge-right">🔥 OFF ₹3000</div>
              <div class="package-overlay">
                <h3>Manali with Majestic Chandratal Expedition</h3>
                <div class="package-duration">🗓️ 3 Days / 4 Nights</div>
                <div>
                  <span class="old-price">₹17999</span
                  ><span class="new-price">₹15000</span>
                </div>
                <div class="package-buttons">
                  <a href="tel:+916266969194" class="call-btn">📞</a>
                  <a href="/manali-chandratal" class="details-link"
                    ><button class="details-btn">View Details</button></a
                  >
                </div>
              </div>
            </div>
            <!-- Card 2: Manali Kasol Circuit -->
            <div class="package-card" data-original="true">
              <img
                src="https://backpackerbunny.com/wp-content/uploads/2026/04/525127276.jpg"
                alt="Manali Kasol Circuit"
              />
              <div class="badge-left">👪 FAMILY FAVOURITE</div>
              <div class="badge-right">🎯 OFF ₹2500</div>
              <div class="package-overlay">
                <h3>3d-4n Manali-Kasol Circuit</h3>
                <div class="package-duration">🗓️ 3 Days / 4 Nights</div>
                <div>
                  <span class="old-price">₹9499</span
                  ><span class="new-price">₹6999</span>
                </div>
                <div class="package-buttons">
                  <a href="tel:+916266969194" class="call-btn">📞</a>
                  <a href="/manali-kasol-circuit" class="details-link"
                    ><button class="details-btn">View Details</button></a
                  >
                </div>
              </div>
            </div>
            <!-- Card 3: Zanskar Valley & Gonbo Rangjon -->
            <div class="package-card" data-original="true">
              <img src="22.jpg" alt="Zanskar Valley & Gonbo Rangjon" />
              <div class="badge-left">🏔️ WEEKEND FAVOURITE</div>
              <div class="badge-right">✨ OFF ₹3000</div>
              <div class="package-overlay">
                <h3>Manali with Zanskar Valley & Gonbo Rangjon</h3>
                <div class="package-duration">🗓️ 3 Days / 4 Nights</div>
                <div>
                  <span class="old-price">₹12999</span
                  ><span class="new-price">₹9999</span>
                </div>
                <div class="package-buttons">
                  <a href="tel:+916266969194" class="call-btn">📞</a>
                  <a href="/zanskar-valley-gonbo-rangjon" class="details-link"
                    ><button class="details-btn">View Details</button></a
                  >
                </div>
              </div>
            </div>
            <!-- Card 4: Shimla Manali Expedition -->
            <div class="package-card" data-original="true">
              <img
                src="https://backpackerbunny.com/wp-content/uploads/2026/04/2359a441-snow-covered-dalhousie.jpg"
                alt="Shimla Manali Expedition"
              />
              <div class="badge-left">🏆 ADVENTURE PICK</div>
              <div class="package-overlay">
                <h3>Shimla & Manali Expedition</h3>
                <div class="package-duration">🗓️ 4 Days / 5 Nights</div>
                <div>
                  <span class="old-price">₹11000</span
                  ><span class="new-price">₹8999</span>
                </div>
                <div class="package-buttons">
                  <a href="tel:+916266969194" class="call-btn">📞</a>
                  <a href="/shimla-manali-expedition" class="details-link"
                    ><button class="details-btn">View Details</button></a
                  >
                </div>
              </div>
            </div>
            <!-- NEW CARD 5: Manali - Jispa High Altitude Adventure (price 14999, image 11.jpg) -->
            <div class="package-card" data-original="true">
              <img src="11.jpg" alt="Manali Jispa Adventure" />
              <div class="badge-left">⛰️ HIGH ALTITUDE</div>
              <div class="badge-right">🔥 BEST DEAL</div>
              <div class="package-overlay">
                <h3>Manali - Jispa High Altitude Adventure</h3>
                <div class="package-duration">🗓️ 4 Days / 3 Nights</div>
                <div>
                  <span class="old-price">₹17999</span
                  ><span class="new-price">₹14999</span>
                </div>
                <div class="package-buttons">
                  <a href="tel:+916266969194" class="call-btn">📞</a>
                  <a href="/Manali-Jispa" class="details-link"
                    ><button class="details-btn">View Details</button></a
                  >
                </div>
              </div>
            </div>
            <!-- NEW CARD 6: Manali 2N-3D Weekend Getaway (price 7999, image 33.jpg) -->
            <div class="package-card" data-original="true">
              <img src="33.jpg" alt="Manali Weekend Getaway" />
              <div class="badge-left">🌄 QUICK ESCAPE</div>
              <div class="badge-right">⚡ OFF ₹2000</div>
              <div class="package-overlay">
                <h3>Manali 2N-3D Weekend Getaway</h3>
                <div class="package-duration">🗓️ 2 Days / 3 Nights</div>
                <div>
                  <span class="old-price">₹9999</span
                  ><span class="new-price">₹7999</span>
                </div>
                <div class="package-buttons">
                  <a href="tel:+916266969194" class="call-btn">📞</a>
                  <a href="/Manali-Weekend-Getaway" class="details-link"
                    ><button class="details-btn">View Details</button></a
                  >
                </div>
              </div>
            </div>
            <!-- NEW CARD 7: Zanskar Backpacking with Manali & Kasol -->
            <div class="package-card" data-original="true">
              <img
                src="https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fG1hbmFsaXxlbnwwfHwwfHx8MA%3D%3D"
                alt="Zanskar Backpacking with Manali & Kasol"
              />
              <div class="badge-left">🎒 BACKPACKER</div>
              <div class="badge-right">🔥 OFF ₹3000</div>
              <div class="package-overlay">
                <h3>Zanskar Backpacking with Manali & Kasol</h3>
                <div class="package-duration">🗓️ 5 Days / 4 Nights</div>
                <div>
                  <span class="old-price">₹17999</span
                  ><span class="new-price">₹14999</span>
                </div>
                <div class="package-buttons">
                  <a href="tel:+916266969194" class="call-btn">📞</a>
                  <a href="/zankar-manali-kasol" class="details-link"
                    ><button class="details-btn">View Details</button></a
                  >
                </div>
              </div>
            </div>
            <!-- NEW CARD 8: Manali with Gumbok Rangan & Kasol -->
            <div class="package-card" data-original="true">
              <img
                src="https://images.unsplash.com/photo-1609920658906-8223bd289001?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8bWFuYWxpfGVufDB8MXwwfHx8MA%3D%3D"
                alt="Manali with Gumbok Rangan & Kasol"
              />
              <div class="badge-left">🏔️ QUICK ESCAPE</div>
              <div class="badge-right">⚡ OFF ₹2000</div>
              <div class="package-overlay">
                <h3>Manali with Gumbok Rangan & Kasol</h3>
                <div class="package-duration">🗓️ 2 Days / 3 Nights</div>
                <div>
                  <span class="old-price">₹8999</span
                  ><span class="new-price">₹6999</span>
                </div>
                <div class="package-buttons">
                  <a href="tel:+916266969194" class="call-btn">📞</a>
                  <a href="/manali-gumbo-Rangan" class="details-link"
                    ><button class="details-btn">View Details</button></a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <script>
      (function () {
        // ***********************************************
        // INFINITE CAROUSEL — ALWAYS ACTIVE (NO GRID MODE)
        // ***********************************************
        const slider = document.getElementById("packageSlider");
        const wrapper = document.querySelector(".package-slider-wrapper");
        let prevBtn = document.getElementById("prevBtn");
        let nextBtn = document.getElementById("nextBtn");
        let isAnimating = false;
        let autoInterval = null;
        let currentIndex = 0;
        let totalRealCards = 0;
        let cardWidthWithGap = 0;
        let gap = 25;
        let resizeTimer = null;
        // store original cards HTML array (all cards including new ones)
        let originalCardsHTML = [];
        // clone references for infinite loop (left + center + right)
        let infiniteCardElements = [];
        function captureAllCards() {
          const cards = Array.from(
            slider.querySelectorAll('.package-card[data-original="true"]'),
          );
          if (cards.length === 0) return false;
          originalCardsHTML = cards.map((card) => card.outerHTML);
          totalRealCards = originalCardsHTML.length;
          return totalRealCards > 0;
        }
        // Build infinite slider with triple sets (left clone, original center, right clone)
        function buildInfiniteCarousel() {
          if (!slider) return;
          // clear current slider content
          while (slider.firstChild) slider.removeChild(slider.firstChild);
          // left clones (from right side)
          const leftSet = originalCardsHTML.map((html, idx) => {
            const div = document.createElement("div");
            div.innerHTML = html;
            const card = div.firstElementChild;
            card.setAttribute("data-clone", "left");
            card.setAttribute("data-original-idx", idx);
            return card;
          });
          // center originals
          const centerSet = originalCardsHTML.map((html, idx) => {
            const div = document.createElement("div");
            div.innerHTML = html;
            const card = div.firstElementChild;
            card.setAttribute("data-original", "true");
            card.setAttribute("data-real-index", idx);
            return card;
          });
          // right clones
          const rightSet = originalCardsHTML.map((html, idx) => {
            const div = document.createElement("div");
            div.innerHTML = html;
            const card = div.firstElementChild;
            card.setAttribute("data-clone", "right");
            card.setAttribute("data-original-idx", idx);
            return card;
          });
          leftSet.forEach((c) => slider.appendChild(c));
          centerSet.forEach((c) => slider.appendChild(c));
          rightSet.forEach((c) => slider.appendChild(c));
          // currentIndex points to first original card (position = totalRealCards)
          currentIndex = totalRealCards;
          updateCardDimensions();
          repositionSlider(false);
        }
        function updateCardDimensions() {
          if (!slider) return false;
          const firstCard = slider.querySelector(".package-card");
          if (!firstCard) return false;
          const sliderStyle = getComputedStyle(slider);
          const gapVal = sliderStyle.gap;
          if (gapVal && gapVal !== "normal") {
            const parsed = parseInt(gapVal, 10);
            if (!isNaN(parsed)) gap = parsed;
          }
          const rect = firstCard.getBoundingClientRect();
          if (rect.width === 0) return false;
          cardWidthWithGap = rect.width + gap;
          return cardWidthWithGap > 0;
        }
        function repositionSlider(useTransition) {
          if (!cardWidthWithGap || cardWidthWithGap <= 0) return;
          const translateX = -currentIndex * cardWidthWithGap;
          if (useTransition) {
            slider.style.transition =
              "transform 0.55s cubic-bezier(0.2, 0.9, 0.4, 1.1)";
          } else {
            slider.style.transition = "none";
          }
          slider.style.transform = `translateX(${translateX}px)`;
        }
        function enforceInfiniteBoundary() {
          if (!cardWidthWithGap || cardWidthWithGap <= 0) return;
          let newIndex = currentIndex;
          const maxIndex = totalRealCards * 2;
          const minClamped = totalRealCards;
          if (currentIndex >= maxIndex) {
            newIndex = currentIndex - totalRealCards;
          } else if (currentIndex < minClamped) {
            newIndex = currentIndex + totalRealCards;
          }
          if (newIndex !== currentIndex) {
            currentIndex = newIndex;
            slider.style.transition = "none";
            slider.style.transform = `translateX(${-currentIndex * cardWidthWithGap}px)`;
            // force reflow
            void slider.offsetHeight;
          }
        }
        function slide(direction) {
          if (isAnimating || !updateCardDimensions()) return;
          isAnimating = true;
          currentIndex += direction;
          repositionSlider(true);
          const onFinish = () => {
            slider.removeEventListener("transitionend", onFinish);
            enforceInfiniteBoundary();
            isAnimating = false;
            resetAutoTimer();
          };
          slider.addEventListener("transitionend", onFinish, { once: true });
          // fallback
          setTimeout(() => {
            if (isAnimating) {
              slider.removeEventListener("transitionend", onFinish);
              enforceInfiniteBoundary();
              isAnimating = false;
              resetAutoTimer();
            }
          }, 650);
        }
        function nextSlide() {
          slide(1);
        }
        function prevSlide() {
          slide(-1);
        }
        function startAutoSlide() {
          if (autoInterval) clearInterval(autoInterval);
          autoInterval = setInterval(() => {
            if (!isAnimating) nextSlide();
          }, 4000);
        }
        function stopAutoSlide() {
          if (autoInterval) {
            clearInterval(autoInterval);
            autoInterval = null;
          }
        }
        function resetAutoTimer() {
          if (autoInterval) {
            clearInterval(autoInterval);
            startAutoSlide();
          }
        }
        // touch / drag handlers
        let touchStartX = 0,
          touchEndX = 0,
          isSwiping = false;
        function handleTouchStart(e) {
          touchStartX = e.touches[0].clientX;
          isSwiping = true;
          stopAutoSlide();
        }
        function handleTouchMove(e) {
          if (!isSwiping) return;
          touchEndX = e.touches[0].clientX;
        }
        function handleTouchEnd() {
          if (!isSwiping) {
            isSwiping = false;
            return;
          }
          isSwiping = false;
          const delta = touchEndX - touchStartX;
          if (Math.abs(delta) > 50) {
            if (delta > 0) prevSlide();
            else nextSlide();
          }
          resetAutoTimer();
          touchStartX = 0;
          touchEndX = 0;
        }
        function attachEvents() {
          if (prevBtn) {
            const newPrev = prevBtn.cloneNode(true);
            prevBtn.parentNode.replaceChild(newPrev, prevBtn);
            prevBtn = document.getElementById("prevBtn");
            if (prevBtn)
              prevBtn.onclick = (e) => {
                e.preventDefault();
                prevSlide();
                resetAutoTimer();
              };
          }
          if (nextBtn) {
            const newNext = nextBtn.cloneNode(true);
            nextBtn.parentNode.replaceChild(newNext, nextBtn);
            nextBtn = document.getElementById("nextBtn");
            if (nextBtn)
              nextBtn.onclick = (e) => {
                e.preventDefault();
                nextSlide();
                resetAutoTimer();
              };
          }
          slider.addEventListener("touchstart", handleTouchStart, {
            passive: false,
          });
          slider.addEventListener("touchmove", handleTouchMove, {
            passive: false,
          });
          slider.addEventListener("touchend", handleTouchEnd);
          slider.addEventListener("mouseenter", () => stopAutoSlide());
          slider.addEventListener("mouseleave", () => {
            if (!autoInterval) startAutoSlide();
          });
        }
        function initCarousel() {
          if (!captureAllCards()) return;
          buildInfiniteCarousel();
          attachEvents();
          startAutoSlide();
          window.addEventListener("resize", () => {
            if (resizeTimer) clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
              if (updateCardDimensions()) {
                enforceInfiniteBoundary();
                repositionSlider(false);
              }
            }, 120);
          });
          setTimeout(() => {
            updateCardDimensions();
            enforceInfiniteBoundary();
            repositionSlider(false);
          }, 50);
        }
        // Ensure call buttons use tel: link and preserve override for details (but we already use tel href)
        // Also, we want any existing details buttons to keep their default behavior, but we want free demo replacement?
        // According to original request just "call button link to this number - href="tel:+ 916266969194".
        // All call buttons already anchor with tel. For details buttons we don't change pricing, just keep as is.
        // Additionally, we must ensure any duplicate or dynamic cards after rebuild also have the correct tel href.
        function fixTelOnDynamicCards() {
          // Because infinite carousel rebuilds DOM, we ensure all .call-btn inside .package-card become <a> with correct href
          const allCallWrappers = document.querySelectorAll(
            ".package-buttons .call-btn",
          );
          allCallWrappers.forEach((btn) => {
            if (btn.tagName === "BUTTON") {
              const parent = btn.parentNode;
              const telHref = document.createElement("a");
              telHref.className = "call-btn";
              telHref.innerHTML = "📞";
              telHref.href = "tel:+916266969194";
              telHref.style.display = "inline-flex";
              telHref.style.alignItems = "center";
              telHref.style.justifyContent = "center";
              telHref.style.textDecoration = "none";
              parent.replaceChild(telHref, btn);
            } else if (btn.tagName === "A") {
              // ensure href is correct
              if (btn.getAttribute("href") !== "tel:+916266969194") {
                btn.setAttribute("href", "tel:+916266969194");
              }
            }
          });
        }
        // Observe mutations to keep tel links after infinite re-render
        const observer = new MutationObserver(() => {
          fixTelOnDynamicCards();
        });
        observer.observe(document.body, { childList: true, subtree: true });
        // also keep details links functional (they keep normal links, no free override)
        // but to maintain "Handpicked Packages" and ensure last two cards have updated names/prices:
        // The HTML already includes new cards: Manali - Jispa High Altitude Adventure & Manali Weekend Getaway.
        // Image placeholders shown but you can replace with actual 11.jpg/22.jpg via real images.
        // For robust demonstration we keep as is but instructions imply name/price changed.
        // Finally trigger init
        if (document.readyState === "loading") {
          document.addEventListener("DOMContentLoaded", () => {
            initCarousel();
            fixTelOnDynamicCards();
          });
        } else {
          initCarousel();
          fixTelOnDynamicCards();
        }
        // Also force any pre-existing call button to be anchor
        fixTelOnDynamicCards();
      })();
    </script>
  </body>
</html>
<!-- ========== INDEPENDENT TRAVEL OFFERS SECTION + AUTO POPUP ========== -->
<div style="all: initial; display: block">
  <style>
    /* ----- ORIGINAL OFFERS STYLES (fully scoped) ----- */
    .offers-isolated {
      font-family: "Inter", sans-serif;
      background: #f5f6f7;
      padding: 40px 40px;
      box-sizing: border-box;
    }
    .offers-isolated * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    .offers-isolated .offer-container {
      max-width: 1300px;
      margin: auto;
    }
    .offers-isolated .offer-top small {
      letter-spacing: 4px;
      font-size: 11px;
      color: #9aa0a6;
      display: inline-block;
    }
    .offers-isolated .offer-top h2 {
      font-size: 32px;
      margin: 8px 0 40px;
      font-weight: 700;
      color: #222;
    }
    .offers-isolated .offer-slider {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 25px;
    }
    .offers-isolated .offer-group {
      display: contents;
    }
    .offers-isolated .offer-card {
      background: #fff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
      text-align: center;
    }
    .offers-isolated .offer-card img {
      width: 100%;
      height: 120px;
      object-fit: cover;
      display: block;
    }
    .offers-isolated .offer-card h4 {
      margin: 12px 0 14px;
      font-size: 14px;
      font-weight: 500;
    }
    /*@media (max-width: 1024px) {*/
    /*  .offers-isolated .offer-slider { grid-template-columns: repeat(4, 1fr); }*/
    /*}*/
    /* Tablet */
    @media (max-width: 1024px) {
      .offers-isolated .offer-slider {
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
      }
    }
    /* Mobile Landscape */
    @media (max-width: 768px) {
      .offers-isolated {
        padding: 30px 20px;
      }
      .offers-isolated .offer-slider {
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
      }
      .offers-isolated .offer-card img {
        height: 80px;
      }
      .offers-isolated .offer-top h2 {
        font-size: 28px;
        margin: 8px 0 30px;
      }
      .offers-isolated .offer-top small {
        font-size: 10px;
        letter-spacing: 3px;
      }
    }
    /* Mobile Portrait */
    @media (max-width: 600px) {
      .offers-isolated {
        padding: 25px 16px;
      }
      .offers-isolated .offer-slider {
        display: flex;
        overflow-x: auto;
        gap: 16px;
        scroll-snap-type: x mandatory;
        scroll-padding: 0 8px;
      }
      .offers-isolated .offer-slider::-webkit-scrollbar {
        display: none;
      }
      .offers-isolated .offer-group {
        min-width: 100%;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        grid-template-rows: repeat(2, 1fr);
        gap: 12px;
        scroll-snap-align: start;
      }
      .offers-isolated .offer-card {
        border-radius: 12px;
      }
      .offers-isolated .offer-card img {
        height: 85px;
      }
      .offers-isolated .offer-card h4 {
        margin: 10px 0 12px;
        font-size: 12px;
        font-weight: 500;
        padding: 0 6px;
      }
      .offers-isolated .offer-top h2 {
        font-size: 22px;
        margin: 6px 0 24px;
      }
      .offers-isolated .offer-top small {
        font-size: 9px;
        letter-spacing: 2.5px;
      }
    }
    /* Small phones (up to 400px) */
    @media (max-width: 400px) {
      .offers-isolated {
        padding: 20px 12px;
      }
      .offers-isolated .offer-group {
        gap: 10px;
      }
      .offers-isolated .offer-card img {
        height: 60px;
      }
      .offers-isolated .offer-card h4 {
        font-size: 11px;
        margin: 8px 0 10px;
      }
      .offers-isolated .offer-top h2 {
        font-size: 20px;
        margin: 5px 0 20px;
      }
    }
    /* Optional: Smooth hover effect for better UX on tablets */
    @media (min-width: 769px) {
      .offers-isolated .offer-card {
        transition:
          transform 0.2s ease,
          box-shadow 0.2s ease;
      }
      .offers-isolated .offer-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
      }
    }
    /* ----- POPUP STYLES (scoped to .offers-isolated) ----- */
    .offers-isolated .popup-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(6px);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 999999;
      visibility: hidden;
      opacity: 0;
      transition: 0.2s;
      font-family: "Inter", sans-serif;
    }
    .offers-isolated .popup-overlay.active {
      visibility: visible;
      opacity: 1;
    }
    .offers-isolated .popup-container {
      max-width: 450px;
      width: 90%;
      background: #fff;
      border-radius: 1.8rem;
      box-shadow: 0 30px 50px rgba(0, 0, 0, 0.3);
      position: relative;
      transform: scale(0.96);
      transition: transform 0.2s;
      max-height: 90vh;
      overflow-y: auto;
      overflow-x: hidden;
    }
    .offers-isolated .popup-overlay.active .popup-container {
      transform: scale(1);
    }
    .offers-isolated .popup-close {
      position: absolute;
      top: 0.7rem;
      right: 1rem;
      background: rgba(0, 0, 0, 0.08);
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 10;
      font-size: 1.2rem;
    }
    .offers-isolated .popup-content {
      padding: 1.2rem 1.5rem 1.5rem;
    }
    .offers-isolated .popup-header {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.8rem;
      margin-bottom: 1rem;
    }
    .offers-isolated .popup-logo img {
      height: 42px;
      width: auto;
    }
    .offers-isolated .popup-title h3 {
      font-size: 1.8rem;
      font-weight: 800;
      color: #1e2f3e;
      margin: 0;
    }
    .offers-isolated .popup-title p {
      font-size: 0.7rem;
      color: #ffbc00;
      font-weight: 600;
    }
    .offers-isolated .form-row {
      margin-bottom: 0.9rem;
    }
    .offers-isolated .form-row input,
    .offers-isolated .form-row select {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1.5px solid #e2e8f0;
      border-radius: 14px;
      font-size: 16px;
      font-family: "Inter", sans-serif;
      background: #fefefe;
      outline: none;
    }
    .offers-isolated .date-wrapper {
      position: relative;
      width: 100%;
    }
    .offers-isolated .date-wrapper i {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #ffbc00;
      font-size: 16px;
      pointer-events: none;
      z-index: 1;
    }
    .offers-isolated .date-wrapper input[type="date"] {
      padding-left: 36px;
    }
    .offers-isolated .double-group {
      display: flex;
      gap: 0.8rem;
    }
    .offers-isolated .double-group .form-row {
      flex: 1;
    }
    .offers-isolated .submit-btn {
      width: 100%;
      background: #ffbc00;
      border: none;
      padding: 0.7rem;
      border-radius: 40px;
      font-weight: 700;
      font-size: 1rem;
      color: #000000;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      margin-top: 0.3rem;
    }
    .offers-isolated .form-footer {
      font-size: 0.7rem;
      text-align: center;
      margin-top: 0.8rem;
      color: #8a9aa8;
      display: flex;
      justify-content: center;
      gap: 0.6rem;
    }
    .offers-isolated .feedback-msg {
      margin-top: 0.7rem;
      padding: 0.5rem;
      border-radius: 40px;
      font-size: 0.8rem;
      text-align: center;
    }
    .offers-isolated .success {
      background: #e8f5e9;
      color: #2e7d32;
    }
    .offers-isolated .error {
      background: #ffebee;
      color: #c62828;
    }
    .offers-isolated .hidden {
      display: none;
    }
    @media (max-width: 550px) {
      .offers-isolated .popup-content {
        padding: 1rem;
      }
      .offers-isolated .double-group {
        flex-direction: column;
        gap: 0.75rem;
      }
      .offers-isolated .form-row input[type="date"] {
        min-height: 48px;
      }
    }
    .offers-isolated select {
      appearance: none;
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="%23f97316" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>');
      background-repeat: no-repeat;
      background-position: right 0.9rem center;
    }
    /* Add these rules to your existing popup styles */
    /* Placeholder text styling - grey */
    .offers-isolated .form-row input::placeholder,
    .offers-isolated .form-row select:invalid,
    .offers-isolated .form-row select option[value=""][disabled] {
      color: #9ca3af; /* Grey color for placeholders */
      opacity: 1;
    }
    /* Entered/selected text styling - black */
    .offers-isolated .form-row input,
    .offers-isolated .form-row select,
    .offers-isolated .form-row select:valid {
      color: #1a1a1a; /* Black for entered values */
    }
    /* For date input when empty (placeholder state) */
    .offers-isolated .date-wrapper input[type="date"]:invalid {
      color: #9ca3af;
    }
    /* For date input when filled */
    .offers-isolated .date-wrapper input[type="date"]:valid {
      color: #1a1a1a;
    }
    /* For select dropdown options */
    .offers-isolated .form-row select option {
      color: #1a1a1a;
    }
    .offers-isolated .form-row select option:first-child {
      color: #9ca3af;
    }
    /* Keep the styling consistent for autofilled inputs */
    .offers-isolated .form-row input:-webkit-autofill,
    .offers-isolated .form-row input:-webkit-autofill:focus {
      -webkit-text-fill-color: #1a1a1a;
    }
  </style>
  <div class="offers-isolated">
    <!-- OFFERS CONTENT (unchanged) -->
    <div class="offer-container">
      <div class="offer-top">
        <small>TAKE A LOOK</small>
        <h2>Here’s What We Offering</h2>
      </div>
      <div class="offer-slider">
        <div class="offer-group">
          <div class="offer-card">
            <img src="images/Manali_City-300x195.jpg" alt="Manali" />
            <h4>Manali</h4>
          </div>
          <div class="offer-card">
            <img src="images/download.jpg" alt="Kasol" />
            <h4>Kasol</h4>
          </div>
          <div class="offer-card">
            <img
              src="images/Himalayn_National_Park_01-300x169.jpg"
              alt="Jibhi"
            />
            <h4>Jibhi</h4>
          </div>
          <div class="offer-card">
            <img src="images/images.jpg" alt="Tirthan Valley" />
            <h4>Tirthan Valley</h4>
          </div>
          <div class="offer-card">
            <img src="images/The-ridge-1-300x169.webp" alt="Shimla" />
            <h4>Shimla</h4>
          </div>
          <div class="offer-card">
            <img
              src="images/1550217293_shutterstock_1129297934.jpg.jpg"
              alt="Spiti Valley"
            />
            <h4>Spiti Valley</h4>
          </div>
          <div class="offer-card">
            <img
              src="images/india-ladakh38-sh-659568745614b-300x300.webp"
              alt="Leh"
            />
            <h4>Leh</h4>
          </div>
          <div class="offer-card">
            <img
              src="images/5576e0260ba1fe672a660f847909de50.gif"
              alt="Chandratal"
            />
            <h4>Chandratal</h4>
          </div>
          <div class="offer-card">
            <img
              src="images/43de47e5-145d-4b28-bea0-31faa617ae22-300x225.avif"
              alt="Shangarh"
            />
            <h4>Shangarh</h4>
          </div>
          <div class="offer-card">
            <img src="images/Dharamshala-India.jpg" alt="Dharamshala" />
            <h4>Dharamshala</h4>
          </div>
          <div class="offer-card">
            <img src="images/525127276-300x163.jpg" alt="Dalhousie" />
            <h4>Dalhousie</h4>
          </div>
          <div class="offer-card">
            <img src="images/jispa-1000x530.webp" alt="Jispa" />
            <h4>Jispa</h4>
          </div>
          <div class="offer-card">
            <img
              src="images/00253666-839c-48a1-a94d-3609f75a3e05.jpg"
              alt="Chitkul"
            />
            <h4>Chitkul</h4>
          </div>
          <div class="offer-card">
            <img
              src="images/mcleodganj-triund-kangra-himachal-pradesh-2-attr-hero.jpg"
              alt="McLeod Ganj"
            />
            <h4>McLeod Ganj</h4>
          </div>
        </div>
      </div>
    </div>
    <!-- POPUP (hidden, will appear on scroll) -->
    <div id="offersPopupOverlay" class="popup-overlay">
      <div class="popup-container">
        <div class="popup-close" id="offersPopupClose">
          <i class="fas fa-times"></i>
        </div>
        <div class="popup-content">
          <div class="popup-header">
            <div class="popup-logo">
              <img
                src="BBLogo.jpeg"
                alt="Logo"
                style="height: 42px; width: auto"
              />
            </div>
            <div class="popup-title"><h3>Get In Touch</h3></div>
          </div>
          <form id="offersInquiryForm">
            <div class="form-row">
              <input
                type="text"
                id="offersName"
                placeholder="Full name *"
                required
              />
            </div>
            <div class="double-group">
              <div class="form-row">
                <input
                  type="email"
                  id="offersEmail"
                  placeholder="Email *"
                  required
                />
              </div>
              <div class="form-row">
                <input
                  type="tel"
                  id="offersPhone"
                  placeholder="Phone *"
                  required
                />
              </div>
            </div>
            <div class="form-row">
              <select id="offersDestination" required>
                <option value="" disabled selected>
                  — Choose Expedition —
                </option>
                <option value="Manali with Chandratal Expedition">
                  🏔️ Manali with Chandratal Expedition
                </option>
                <option value="3d-4n Manali-Kasol Circuit">
                  🌲 3d-4n Manali-Kasol Circuit
                </option>
                <option value="Manali with Zanskar Valley & Gonbo Rangjon">
                  ⛰️ Manali with Zanskar & Gonbo Rangjon
                </option>
                <option value="Shimla & Manali Expedition">
                  🏞️ Shimla & Manali Expedition
                </option>
                <option value="Manali - Jispa High Altitude Adventure">
                  🗻 Manali - Jispa High Altitude Adventure
                </option>
                <option value="Manali Weekend Getaway">
                  🍃️ Manali Weekend Getaway
                </option>
              </select>
            </div>
            <div class="double-group">
              <div class="form-row">
                <div class="date-wrapper">
                  <i class="fas fa-calendar-alt"></i
                  ><input type="date" id="offersStartDate" required />
                </div>
              </div>
            </div>
            <div class="form-row">
              <select id="offersTravelers" required>
                <option value="" disabled selected>Number of persons *</option>
                <option>1 (Solo)</option>
                <option>2</option>
                <option>3</option>
                <option>4</option>
                <option>5</option>
                <option>6</option>
                <option>7+</option>
              </select>
            </div>
            <button type="submit" class="submit-btn">
              <i class="fas fa-paper-plane"></i> Send Inquiry
            </button>
            <div class="form-footer">
              <span><i class="fas fa-lock"></i> Secure</span><span>•</span
              ><span>Fast reply within 24h</span>
            </div>
          </form>
          <div id="offersFeedback" class="hidden"></div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- External resources (fonts + icons) -->
<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
/>
<link
  href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap"
  rel="stylesheet"
/>
<script>
  (function () {
    // ========== AUTO POPUP ON SCROLL INTO OFFERS SECTION ==========
    const section = document.querySelector(".offers-isolated");
    const popupOverlay = document.getElementById("offersPopupOverlay");
    const popupClose = document.getElementById("offersPopupClose");
    const popupForm = document.getElementById("offersInquiryForm");
    const popupFeedback = document.getElementById("offersFeedback");
    let popupTriggered = false;
    function showMessage(msg, isError) {
      if (!popupFeedback) return;
      popupFeedback.classList.remove("hidden");
      popupFeedback.innerHTML = `<div class="feedback-msg ${isError ? "error" : "success"}">${isError ? "⚠️ " : "✓ "}${msg}</div>`;
      if (!isError) {
        setTimeout(() => {
          popupFeedback.classList.add("hidden");
          if (popupOverlay && popupOverlay.classList.contains("active"))
            closePopup();
        }, 2000);
      } else {
        setTimeout(() => {
          popupFeedback.classList.add("hidden");
        }, 3000);
      }
    }
    function resetPopupForm() {
      if (popupForm) popupForm.reset();
      if (popupFeedback) {
        popupFeedback.classList.add("hidden");
        popupFeedback.innerHTML = "";
      }
    }
    function openPopup() {
      if (!popupOverlay) return;
      if (popupTriggered) return;
      popupTriggered = true;
      resetPopupForm();
      popupOverlay.classList.add("active");
      document.body.style.overflow = "hidden";
    }
    function closePopup() {
      if (!popupOverlay) return;
      popupOverlay.classList.remove("active");
      document.body.style.overflow = "";
      setTimeout(() => {
        if (popupOverlay && !popupOverlay.classList.contains("active"))
          resetPopupForm();
      }, 150);
    }
    // Intersection Observer – trigger when 20% of .offers-isolated is visible
    if (section && !popupTriggered) {
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting && !popupTriggered) {
              openPopup();
              observer.disconnect();
            }
          });
        },
        { threshold: 0.2 },
      );
      observer.observe(section);
    }
    if (popupClose) popupClose.addEventListener("click", closePopup);
    if (popupOverlay)
      popupOverlay.addEventListener("click", (e) => {
        if (e.target === popupOverlay) closePopup();
      });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && popupOverlay?.classList.contains("active"))
        closePopup();
    });
    // ========== GOOGLE SHEETS SUBMISSION (same URL) ==========
    const GOOGLE_SHEETS_URL =
      "https://script.google.com/macros/s/AKfycbxZ0Z1B239V4nSjoCZ7vgNxr4NaFD_S-6N4nrE9A65jgIK_-W617vTTfsWFxEayQ6XVbw/exec";
    let isSubmitting = false; // ADD THIS
    if (popupForm) {
      popupForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        if (isSubmitting) return;
        isSubmitting = true;
        const submitBtn = popupForm.querySelector('button[type="submit"]');
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.style.opacity = "0.7";
          submitBtn.style.cursor = "not-allowed";
          submitBtn.innerText = "Sending...";
        }
        const name = document.getElementById("offersName")?.value.trim();
        const email = document.getElementById("offersEmail")?.value.trim();
        const phone = document.getElementById("offersPhone")?.value.trim();
        const destination = document.getElementById("offersDestination")?.value;
        const startDate = document.getElementById("offersStartDate")?.value;
        // const endDate = document.getElementById('offersEndDate')?.value;
        const travelers = document.getElementById("offersTravelers")?.value;
        if (!name) {
          showMessage("Full name required", true);
          return;
        }
        if (!email || !email.includes("@")) {
          showMessage("Valid email required", true);
          return;
        }
        if (!phone || phone.length < 7) {
          showMessage("Valid phone number required", true);
          return;
        }
        if (!destination) {
          showMessage("Select a destination", true);
          return;
        }
        if (!startDate) {
          showMessage("Select start date", true);
          return;
        }
        // if (!endDate) { showMessage("Select end date", true); return; }
        // if (new Date(startDate) > new Date(endDate)) { showMessage("End date must be after start date", true); return; }
        if (!travelers) {
          showMessage("Select number of persons", true);
          return;
        }
        const fullMessage = `Travel Dates: ${startDate} | Persons: ${travelers}`;
        const formData = new URLSearchParams();
        formData.append("name", name);
        formData.append("email", email);
        formData.append("phone", phone);
        formData.append("trek", destination);
        formData.append("message", fullMessage);
        try {
          await fetch(GOOGLE_SHEETS_URL, {
            method: "POST",
            mode: "no-cors",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: formData.toString(),
          });
          showMessage(
            `✨ Request sent! We'll contact you about ${destination}.`,
            false,
          );
          popupForm.reset();
          setTimeout(() => {
            if (popupOverlay.classList.contains("active")) closePopup();
          }, 2000);
        } catch (err) {
          console.warn(err);
          showMessage(`Something went wrong. Try again.`, true);
        } finally {
          setTimeout(() => {
            isSubmitting = false;
            if (submitBtn) {
              submitBtn.disabled = false;
              submitBtn.style.opacity = "1";
              submitBtn.style.cursor = "pointer";
              submitBtn.innerText = "Submit";
            }
          }, 3000);
        }
      });
    }
  })();
</script>
<!-- ========== END: OFFERS SECTION + AUTO POPUP ========== -->
<!-- ========== INDEPENDENT TRENDING DESTINATIONS SECTION (NO LEAKAGE) ========== -->
<div style="all: initial; display: block">
  <style>
    /* ALL STYLES SCOPED INSIDE .trending-isolated */
    .trending-isolated * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    .trending-isolated {
      max-width: 1300px;
      margin: auto;
      padding: 40px 20px;
      font-family:
        "Inter",
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        Roboto,
        Arial,
        sans-serif;
      background: transparent;
    }
    .trending-isolated .trending-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 0px;
      flex-wrap: wrap;
      gap: 12px;
    }
    .trending-isolated .trending-header h2 {
      font-size: 30px;
      font-weight: 700;
      color: #1e2a3e;
      letter-spacing: -0.3px;
      margin: 0;
    }
    .trending-isolated .nav-btns {
      display: flex;
      gap: 12px;
    }
    .trending-isolated .nav-btns button {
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
    .trending-isolated .nav-btns button:hover {
      background: #1e2a3e;
      color: white;
      transform: scale(1.03);
    }
    .trending-isolated .trending-container {
      display: flex;
      gap: 20px;
      overflow-x: auto;
      scroll-behavior: smooth;
      scrollbar-width: thin;
      padding-bottom: 12px;
      cursor: grab;
      padding: 32px 0px;
      scrollbar-width: none;
      -ms-overflow-style: none;
    }
    .trending-isolated .trending-container::-webkit-scrollbar {
      display: none;
    }
    .trending-isolated .trending-container::-webkit-scrollbar-track {
      background: #e0e0e0;
      border-radius: 10px;
    }
    .trending-isolated .trending-container::-webkit-scrollbar-thumb {
      background: #b0b0b0;
      border-radius: 10px;
    }
    .trending-isolated .trend-card {
      flex: 0 0 calc(100% / 4 - 15px);
      min-width: 280px;
      max-width: 300px;
      height: 320px;
      border-radius: 24px;
      overflow: hidden;
      position: relative;
      cursor: pointer;
      transition:
        transform 0.25s ease,
        box-shadow 0.25s ease;
      background: #fff;
    }
    .trending-isolated .trend-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 24px 20px -12px rgba(0, 0, 0, 0.77);
    }
    .trending-isolated .trend-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s cubic-bezier(0.2, 0.9, 0.4, 1.1);
      display: block;
    }
    .trending-isolated .trend-card:hover img {
      transform: scale(1.08);
    }
    .trending-isolated .trend-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      padding: 20px 16px 18px;
      background: linear-gradient(
        to top,
        rgba(0, 0, 0, 0.85) 0%,
        rgba(0, 0, 0, 0.5) 60%,
        transparent 100%
      );
      color: white;
      text-align: center;
    }
    .trending-isolated .trend-overlay h4 {
      margin: 0;
      font-size: 1.35rem;
      font-weight: 700;
      letter-spacing: -0.2px;
      text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
    }
    .trending-isolated .trend-overlay span {
      display: inline-block;
      margin-top: 8px;
      background: rgba(255, 255, 255, 0.2);
      padding: 6px 14px;
      border-radius: 40px;
      font-size: 0.8rem;
      font-weight: 600;
      letter-spacing: 0.3px;
    }
    /* responsive */
    @media (max-width: 1100px) {
      .trending-isolated .trend-card {
        flex: 0 0 calc(100% / 3 - 14px);
        min-width: 240px;
        height: 300px;
      }
    }
    @media (max-width: 768px) {
      .trending-isolated {
        padding: 30px 16px;
      }
      .trending-isolated .trend-card {
        flex: 0 0 calc(100% / 2 - 12px);
        min-width: 200px;
        height: 270px;
      }
      .trending-isolated .trending-header h2 {
        font-size: 26px;
      }
    }
    @media (max-width: 520px) {
      .trending-isolated .trend-card {
        flex: 0 0 calc(100% / 2 - 12px);
        height: 240px;
      }
      .trending-isolated .trend-overlay h4 {
        font-size: 1.1rem;
      }
      .trending-isolated .trend-overlay span {
        font-size: 0.7rem;
        padding: 4px 10px;
      }
      .trending-isolated .nav-btns button {
        width: 36px;
        height: 36px;
        font-size: 20px;
      }
    }
  </style>
  <div class="trending-isolated">
    <div class="trending-header">
      <h2>Trending Destinations</h2>
      <div class="nav-btns">
        <button class="trend-prev" aria-label="Previous">‹</button>
        <button class="trend-next" aria-label="Next">›</button>
      </div>
    </div>
    <div class="trending-container">
      <a href="/manali-chandratal">
        <div class="trend-card">
          <img
            src="images/p03k3zzq.jpg"
            alt="Mountain destination"
            loading="eager"
          />
          <div class="trend-overlay">
            <h4>Chandratal</h4>
            <span>Starting ₹9,999</span>
          </div>
        </div>
      </a>
      <a href="/manali-kasol-circuit">
        <div class="trend-card">
          <img
            src="images/6e08h3dc2hm7gkxbliscs6ilw03g_dest_wiki_6702.avif"
            alt="Tropical paradise"
            loading="lazy"
          />
          <div class="trend-overlay">
            <h4>Manali-Kasol</h4>
            <span>Starting ₹6,999</span>
          </div>
        </div>
      </a>
      <a href="/zanskar-valley-gonbo-rangjon">
        <div class="trend-card">
          <img
            src="images/e16637fb-7aeb-4d68-92a4-4953f6204df1.png"
            alt="Backwaters beauty"
            loading="lazy"
          />
          <div class="trend-overlay">
            <h4>Zanskar Valley & Gonbo Rangjon</h4>
            <span>Starting ₹9,999</span>
          </div>
        </div>
      </a>
      <a href="/shimla-manali-expedition">
        <div class="trend-card">
          <img
            src="images/2359a441-snow-covered-dalhousie.jpg"
            alt="Snowy Dalhousie"
            loading="lazy"
          />
          <div class="trend-overlay">
            <h4>Shimla & Manali</h4>
            <span>Starting ₹8,999</span>
          </div>
        </div>
      </a>
      <a href="/Manali-Jispa">
        <div class="trend-card">
          <img src="11.jpg" alt="Manali-Jispa" loading="lazy" />
          <div class="trend-overlay">
            <h4>Manali - Jispa High Altitude Adventure</h4>
            <span>Starting ₹14,999</span>
          </div>
        </div>
      </a>
      <a href="/Manali-Weekend-Getaway">
        <div class="trend-card">
          <img src="22.jpg" alt="Manali-Weekend-Getaway" loading="lazy" />
          <div class="trend-overlay">
            <h4>Manali 2N-3D Weekend Getaway</h4>
            <span>Starting ₹6,999</span>
          </div>
        </div>
      </a>
    </div>
  </div>
</div>
<script>
  (function () {
    // Find the isolated container
    const root = document.querySelector(".trending-isolated");
    if (!root) return;
    const container = root.querySelector(".trending-container");
    const prevBtn = root.querySelector(".trend-prev");
    const nextBtn = root.querySelector(".trend-next");
    function getScrollStep() {
      if (!container) return 300;
      const firstCard = container.querySelector(".trend-card");
      if (!firstCard) return 280;
      const gap = 20;
      const cardFullWidth = firstCard.offsetWidth + gap;
      return cardFullWidth;
    }
    function scrollLeftSmooth() {
      const step = getScrollStep();
      const target = container.scrollLeft - step;
      container.scrollTo({ left: Math.max(0, target), behavior: "smooth" });
    }
    function scrollRightSmooth() {
      const step = getScrollStep();
      const maxScroll = container.scrollWidth - container.clientWidth;
      const target = container.scrollLeft + step;
      container.scrollTo({
        left: Math.min(maxScroll, target),
        behavior: "smooth",
      });
    }
    if (prevBtn && container) {
      prevBtn.addEventListener("click", (e) => {
        e.preventDefault();
        scrollLeftSmooth();
      });
    }
    if (nextBtn && container) {
      nextBtn.addEventListener("click", (e) => {
        e.preventDefault();
        scrollRightSmooth();
      });
    }
    // Drag to scroll functionality
    let isDown = false;
    let startX;
    let scrollLeftStart;
    if (container) {
      container.addEventListener("mousedown", (e) => {
        isDown = true;
        container.style.cursor = "grabbing";
        startX = e.pageX - container.offsetLeft;
        scrollLeftStart = container.scrollLeft;
        e.preventDefault();
      });
      container.addEventListener("mouseleave", () => {
        isDown = false;
        container.style.cursor = "grab";
      });
      container.addEventListener("mouseup", () => {
        isDown = false;
        container.style.cursor = "grab";
      });
      container.addEventListener("mousemove", (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - container.offsetLeft;
        const walk = (x - startX) * 1.5;
        container.scrollLeft = scrollLeftStart - walk;
      });
      container.addEventListener("touchstart", (e) => {
        isDown = true;
        const touch = e.touches[0];
        startX = touch.pageX - container.offsetLeft;
        scrollLeftStart = container.scrollLeft;
      });
      container.addEventListener("touchend", () => {
        isDown = false;
      });
      container.addEventListener("touchmove", (e) => {
        if (!isDown) return;
        const touch = e.touches[0];
        const x = touch.pageX - container.offsetLeft;
        const walk = (x - startX) * 1.2;
        container.scrollLeft = scrollLeftStart - walk;
        e.preventDefault();
      });
      container.style.cursor = "grab";
    }
  })();
  // Wrap your existing button code with this check
  const prevBtn = document.querySelector(".trend-prev");
  const nextBtn = document.querySelector(".trend-next");
  const container = document.querySelector(".trending-container");
  if (prevBtn && container) {
    // Remove any existing listeners to avoid duplicates
    const newPrevBtn = prevBtn.cloneNode(true);
    prevBtn.parentNode.replaceChild(newPrevBtn, prevBtn);
    newPrevBtn.addEventListener("click", (e) => {
      e.preventDefault();
      const step =
        container.querySelector(".trend-card")?.offsetWidth + 20 || 280;
      container.scrollBy({ left: -step, behavior: "smooth" });
    });
  }
  if (nextBtn && container) {
    const newNextBtn = nextBtn.cloneNode(true);
    nextBtn.parentNode.replaceChild(newNextBtn, nextBtn);
    newNextBtn.addEventListener("click", (e) => {
      e.preventDefault();
      const step =
        container.querySelector(".trend-card")?.offsetWidth + 20 || 280;
      container.scrollBy({ left: step, behavior: "smooth" });
    });
  }
</script>
<!-- ========== END OF INDEPENDENT SECTION ========== -->
<!-- ========== INDEPENDENT MANALI BANNER SECTION (NO LEAKAGE) ========== -->
<div style="all: initial; display: block">
  <style>
    /* ALL STYLES SCOPED INSIDE .manali-banner-isolated */
    .manali-banner-isolated {
      width: 100%;
      max-width: 1200px;
      margin: 40px auto;
      height: 300px;
      border-radius: 20px;
      overflow: hidden;
      position: relative;
      background: url("images/Escape-to-Manali-adventure.png") center/cover
        no-repeat;
      box-sizing: border-box;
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
      padding: 30px;
    }
    .manali-banner-isolated .banner-content {
      color: #fff;
      text-align: right;
      max-width: 500px;
    }
    .manali-banner-isolated .small-text {
      font-size: 12px;
      letter-spacing: 2px;
      margin-bottom: 5px;
    }
    .manali-banner-isolated .banner-content h1 {
      font-size: 80px;
      font-weight: 900;
      color: #fbbf24;
      margin: 0;
      line-height: 1;
    }
    .manali-banner-isolated .divider {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 10px;
      margin: 10px 0;
    }
    .manali-banner-isolated .divider span {
      width: 60px;
      height: 2px;
      background: #fff;
      display: inline-block;
    }
    .manali-banner-isolated .divider img {
      width: 20px;
      filter: invert(1);
    }
    .manali-banner-isolated .sub-text {
      font-size: 14px;
      letter-spacing: 2px;
      margin-bottom: 5px;
    }
    .manali-banner-isolated .banner-content h2 {
      font-size: 36px;
      font-family: cursive;
      margin: 0;
    }
    /* Responsive for tablets and phones */
    @media (max-width: 768px) {
      .manali-banner-isolated {
        height: 250px;
        margin: 20px auto;
        border-radius: 16px;
      }
      .manali-banner-isolated .banner-overlay {
        padding: 20px;
      }
      .manali-banner-isolated .banner-content {
        max-width: 70%;
      }
      .manali-banner-isolated .banner-content h1 {
        font-size: 48px;
      }
      .manali-banner-isolated .banner-content h2 {
        font-size: 24px;
      }
      .manali-banner-isolated .divider span {
        width: 40px;
      }
      .manali-banner-isolated .small-text,
      .manali-banner-isolated .sub-text {
        font-size: 10px;
      }
    }
    @media (max-width: 480px) {
      .manali-banner-isolated {
        height: 200px;
        border-radius: 12px;
      }
      .manali-banner-isolated .banner-content h1 {
        font-size: 36px;
      }
      .manali-banner-isolated .banner-content h2 {
        font-size: 20px;
      }
      .manali-banner-isolated .divider span {
        width: 30px;
      }
      .manali-banner-isolated .divider img {
        width: 16px;
      }
      .manali-banner-isolated .banner-overlay {
        padding: 15px;
      }
    }
  </style>
  <div class="manali-banner-isolated">
    <div class="banner-overlay">
      <div class="banner-content">
        <p class="small-text">ESCAPE TO</p>
        <h1>MANALI</h1>
        <div class="divider">
          <span></span>
          <img
            src="https://cdn-icons-png.flaticon.com/512/684/684908.png"
            alt="mountain"
          />
          <span></span>
        </div>
        <p class="sub-text">WHERE MOUNTAINS MEET</p>
        <h2>Adventure</h2>
      </div>
    </div>
  </div>
</div>
<!-- ========== END OF INDEPENDENT SECTION ========== -->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=yes"
    />
    <title>Himalayan Expeditions | Core Sections + Popup Form</title>
    <!-- Font Awesome 6 -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
    />
    <!-- Google Fonts: Inter -->
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap"
      rel="stylesheet"
    />
    <style>
      /* ----- EXISTING STYLES (unchanged, scoped) ----- */
      .himalayan-core-widget,
      .himalayan-core-widget * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }
      .himalayan-core-widget {
        font-family: "Inter", sans-serif;
        width: 100%;
        max-width: 100%;
        background: transparent;
        display: block;
        line-height: 1.5;
      }
      .himalayan-travel-section {
        background: #f49d04;
        padding: 60px 20px 40px;
        text-align: center;
        color: black;
        width: 100%;
      }
      .himalayan-travel-subtitle {
        letter-spacing: 3px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
        opacity: 0.9;
      }
      .himalayan-travel-title {
        font-size: 40px;
        font-weight: 300;
        margin-bottom: 40px;
      }
      .himalayan-travel-icons {
        display: flex;
        justify-content: center;
        gap: 50px;
        flex-wrap: wrap;
        margin-bottom: 35px;
      }
      .himalayan-travel-item {
        width: 120px;
        transition: 0.3s;
      }
      .himalayan-travel-item:hover {
        transform: translateY(-5px);
      }
      .himalayan-icon-circle {
        width: 70px;
        height: 70px;
        border: 2px solid #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 26px;
      }
      .himalayan-travel-label {
        font-size: 11px;
        letter-spacing: 1.5px;
        font-weight: 600;
        line-height: 1.5;
      }
      .himalayan-travel-btn {
        display: inline-block;
        background: #1e63a7;
        color: #fff;
        padding: 14px 32px;
        text-decoration: none;
        font-weight: 600;
        letter-spacing: 1.5px;
        font-size: 13px;
        border-radius: 3px;
        transition: 0.3s;
        cursor: pointer;
        border: none;
        font-family: inherit;
      }
      .himalayan-travel-btn:hover {
        background: #134c82;
      }
      .himalayan-hero-gallery {
        background: #f49d04;
        padding: 30px 0 90px;
        overflow: hidden;
        perspective: 1100px;
        width: 100%;
      }
      .himalayan-hero-wrapper {
        position: relative;
        max-width: 1000px;
        margin: auto;
        height: 350px;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .himalayan-hero-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: none;
        background: white;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        cursor: pointer;
        font-size: 24px;
        z-index: 20;
        transition: 0.2s;
      }
      .himalayan-hero-nav.left {
        left: 10px;
      }
      .himalayan-hero-nav.right {
        right: 10px;
      }
      .himalayan-hero-track {
        position: relative;
        width: 100%;
        height: 100%;
        transform-style: preserve-3d;
      }
      .himalayan-hero-item {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 55%;
        height: 100%;
        object-fit: cover;
        border-radius: 14px;
        transition: 0.7s ease;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
      }
      .himalayan-hero-item.center {
        transform: translate(-50%, -50%) scale(1);
        z-index: 10;
      }
      .himalayan-hero-item.left {
        transform: translate(-130%, -50%) scale(0.75) rotateY(25deg);
        opacity: 0.7;
        z-index: 5;
      }
      .himalayan-hero-item.right {
        transform: translate(30%, -50%) scale(0.75) rotateY(-25deg);
        opacity: 0.7;
        z-index: 5;
      }
      .himalayan-hero-item.hide {
        opacity: 0;
        pointer-events: none;
      }
      @media (max-width: 768px) {
        .himalayan-travel-title {
          font-size: 28px;
        }
        .himalayan-hero-wrapper {
          height: 300px;
        }
        .himalayan-hero-item {
          width: 70%;
        }
      }
      /* ========== NEW POPUP STYLES (scoped inside .himalayan-core-widget) ========== */
      .himalayan-core-widget .popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.75);
        backdrop-filter: blur(6px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 999999;
        visibility: hidden;
        opacity: 0;
        transition: 0.2s;
        font-family: "Inter", sans-serif;
      }
      .himalayan-core-widget .popup-overlay.active {
        visibility: visible;
        opacity: 1;
      }
      .himalayan-core-widget .popup-container {
        max-width: 450px;
        width: 90%;
        background: #fff;
        border-radius: 1.8rem;
        box-shadow: 0 30px 50px rgba(0, 0, 0, 0.3);
        position: relative;
        transform: scale(0.96);
        transition: transform 0.2s;
        max-height: 90vh;
        overflow-y: auto;
        overflow-x: hidden;
      }
      .himalayan-core-widget .popup-overlay.active .popup-container {
        transform: scale(1);
      }
      .himalayan-core-widget .popup-close {
        position: absolute;
        top: 0.7rem;
        right: 1rem;
        background: rgba(0, 0, 0, 0.08);
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        font-size: 1.2rem;
      }
      .himalayan-core-widget .popup-content {
        padding: 1.2rem 1.5rem 1.5rem;
      }
      .himalayan-core-widget .popup-header {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        margin-bottom: 1rem;
      }
      .himalayan-core-widget .popup-logo img {
        height: 42px;
        width: auto;
      }
      .himalayan-core-widget .popup-title h3 {
        font-size: 1.8rem;
        font-weight: 800;
        color: #1e2f3e;
        margin: 0;
      }
      .himalayan-core-widget .popup-title p {
        font-size: 0.7rem;
        color: #ffbc00;
        font-weight: 600;
      }
      .himalayan-core-widget .form-row {
        margin-bottom: 0.9rem;
      }
      .himalayan-core-widget .form-row input,
      .himalayan-core-widget .form-row select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        font-size: 16px;
        font-family: "Inter", sans-serif;
        background: #fefefe;
        outline: none;
      }
      .himalayan-core-widget .date-wrapper {
        position: relative;
        width: 100%;
      }
      .himalayan-core-widget .date-wrapper i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #ffbc00;
        font-size: 16px;
        pointer-events: none;
        z-index: 1;
      }
      .himalayan-core-widget .date-wrapper input[type="date"] {
        padding-left: 36px;
      }
      .himalayan-core-widget .double-group {
        display: flex;
        gap: 0.8rem;
      }
      .himalayan-core-widget .double-group .form-row {
        flex: 1;
      }
      .himalayan-core-widget .submit-btn {
        width: 100%;
        background: #ffbc00;
        border: none;
        padding: 0.7rem;
        border-radius: 40px;
        font-weight: 700;
        font-size: 1rem;
        color: white;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 0.3rem;
      }
      .himalayan-core-widget .form-footer {
        font-size: 0.7rem;
        text-align: center;
        margin-top: 0.8rem;
        color: #8a9aa8;
        display: flex;
        justify-content: center;
        gap: 0.6rem;
      }
      .himalayan-core-widget .feedback-msg {
        margin-top: 0.7rem;
        padding: 0.5rem;
        border-radius: 40px;
        font-size: 0.8rem;
        text-align: center;
      }
      .himalayan-core-widget .success {
        background: #e8f5e9;
        color: #2e7d32;
      }
      .himalayan-core-widget .error {
        background: #ffebee;
        color: #c62828;
      }
      .himalayan-core-widget .hidden {
        display: none;
      }
      @media (max-width: 550px) {
        .himalayan-core-widget .popup-content {
          padding: 1rem;
        }
        .himalayan-core-widget .double-group {
          flex-direction: column;
          gap: 0.75rem;
        }
        .himalayan-core-widget .form-row input[type="date"] {
          min-height: 48px;
        }
      }
      .himalayan-core-widget select {
        appearance: none;
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="%23f97316" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>');
        background-repeat: no-repeat;
        background-position: right 0.9rem center;
      }
      /* Add this entire block to your existing styles */
      /* Placeholder text styling - grey */
      .himalayan-core-widget .form-row input::placeholder {
        color: #9ca3af; /* Grey for placeholder text */
        opacity: 1;
      }
      /* Entered text in inputs - black */
      .himalayan-core-widget .form-row input {
        color: #1a1a1a; /* Black for entered values */
      }
      /* Date input - grey when empty, black when filled */
      .himalayan-core-widget .date-wrapper input[type="date"] {
        color-scheme: light;
      }
      .himalayan-core-widget .date-wrapper input[type="date"]:invalid {
        color: #9ca3af; /* Grey when no date selected */
      }
      .himalayan-core-widget .date-wrapper input[type="date"]:valid {
        color: #1a1a1a; /* Black when date selected */
      }
      /* Style the calendar icon for date input when empty */
      .himalayan-core-widget
        .date-wrapper
        input[type="date"]:invalid::-webkit-datetime-edit-text,
      .himalayan-core-widget
        .date-wrapper
        input[type="date"]:invalid::-webkit-datetime-edit-month-field,
      .himalayan-core-widget
        .date-wrapper
        input[type="date"]:invalid::-webkit-datetime-edit-day-field,
      .himalayan-core-widget
        .date-wrapper
        input[type="date"]:invalid::-webkit-datetime-edit-year-field {
        color: #9ca3af;
      }
      .himalayan-core-widget
        .date-wrapper
        input[type="date"]:valid::-webkit-datetime-edit-text,
      .himalayan-core-widget
        .date-wrapper
        input[type="date"]:valid::-webkit-datetime-edit-month-field,
      .himalayan-core-widget
        .date-wrapper
        input[type="date"]:valid::-webkit-datetime-edit-day-field,
      .himalayan-core-widget
        .date-wrapper
        input[type="date"]:valid::-webkit-datetime-edit-year-field {
        color: #1a1a1a;
      }
      /* Select dropdown - default option grey, selected black */
      .himalayan-core-widget .form-row select {
        color: #1a1a1a; /* Selected value black */
      }
      .himalayan-core-widget .form-row select:invalid {
        color: #9ca3af; /* Default "Select Destination" grey */
      }
      .himalayan-core-widget .form-row select option {
        color: #1a1a1a; /* All dropdown options black */
      }
      .himalayan-core-widget .form-row select option:first-child {
        color: #9ca3af; /* First/prompt option grey */
      }
      /* Keep autofilled inputs black */
      .himalayan-core-widget .form-row input:-webkit-autofill,
      .himalayan-core-widget .form-row input:-webkit-autofill:focus {
        -webkit-text-fill-color: #1a1a1a;
      }
    </style>
  </head>
  <body style="margin: 0; background: #f5f5f5">
    <div class="himalayan-core-widget">
      <!-- WHY CHOOSE US SECTION -->
      <section class="himalayan-travel-section">
        <div class="himalayan-travel-subtitle">WHY CHOOSE US</div>
        <div class="himalayan-travel-title">
          Experience Travel Like Never Before
        </div>
        <div class="himalayan-travel-icons">
          <div class="himalayan-travel-item">
            <div class="himalayan-icon-circle">
              <i class="fa-solid fa-car-side"></i>
            </div>
            <div class="himalayan-travel-label">
              PREMIUM<br />TRANSPORTATION
            </div>
          </div>
          <div class="himalayan-travel-item">
            <div class="himalayan-icon-circle">
              <i class="fa-solid fa-bed"></i>
            </div>
            <div class="himalayan-travel-label">COMFORTABLE<br />STAY</div>
          </div>
          <div class="himalayan-travel-item">
            <div class="himalayan-icon-circle">
              <i class="fa-solid fa-user-tie"></i>
            </div>
            <div class="himalayan-travel-label">
              PROFESSIONAL<br />TOUR GUIDES
            </div>
          </div>
          <div class="himalayan-travel-item">
            <div class="himalayan-icon-circle">
              <i class="fa-solid fa-camera-retro"></i>
            </div>
            <div class="himalayan-travel-label">
              SIGHTSEEING &<br />PHOTOGRAPHY
            </div>
          </div>
          <div class="himalayan-travel-item">
            <div class="himalayan-icon-circle">
              <i class="fa-solid fa-utensils"></i>
            </div>
            <div class="himalayan-travel-label">MEALS INCLUDED</div>
          </div>
        </div>
        <!-- Book button – popup trigger -->
        <a href="#" id="openPopupDemoBtn" class="himalayan-travel-btn"
          >BOOK YOUR TRIP NOW</a
        >
      </section>
      <!-- 3D CAROUSEL GALLERY -->
      <section class="himalayan-hero-gallery">
        <div class="himalayan-hero-wrapper">
          <button class="himalayan-hero-nav left" aria-label="Previous">
            ‹
          </button>
          <button class="himalayan-hero-nav right" aria-label="Next">›</button>
          <div class="himalayan-hero-track">
            <img
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/f31e44_893b508fdf834941a7479e7c3804678cmv2.avif"
              class="himalayan-hero-item"
              alt="Himalayan peak"
            />
            <img
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/Manali_City-scaled.jpg"
              class="himalayan-hero-item"
              alt="Manali city"
            />
            <img
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/6e08h3dc2hm7gkxbliscs6ilw03g_dest_wiki_6702.avif"
              class="himalayan-hero-item"
              alt="Mountain view"
            />
            <img
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/43de47e5-145d-4b28-bea0-31faa617ae22-scaled.avif"
              class="himalayan-hero-item"
              alt="Snow landscape"
            />
            <img
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/tirthan-valley.jpg"
              class="himalayan-hero-item"
              alt="Tirthan valley"
            />
            <img
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/The-ridge-1.webp"
              class="himalayan-hero-item"
              alt="The ridge"
            />
            <img
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/Manali_City-scaled.jpg"
              class="himalayan-hero-item"
              alt="Manali scenic"
            />
            <img
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/65d61818-f220-4261-85c2-08c3b390d91e.jpg"
              class="himalayan-hero-item"
              alt="Expedition view"
            />
            <img
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/ced13ef7-2f8e-48b5-a477-896f340bce9c_rw_1920.jpg"
              class="himalayan-hero-item"
              alt="River valley"
            />
            <img
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/123118052.avif"
              class="himalayan-hero-item"
              alt="Himalayan range"
            />
            <img
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/525127276.jpg"
              class="himalayan-hero-item"
              alt="Mountain peaks"
            />
          </div>
        </div>
      </section>
      <!-- ========== POPUP FORM (hidden, shown on button click) ========== -->
      <div id="bookingPopupOverlay" class="popup-overlay">
        <div class="popup-container">
          <div class="popup-close" id="popupCloseBtn">
            <i class="fas fa-times"></i>
          </div>
          <div class="popup-content">
            <div class="popup-header">
              <div class="popup-logo">
                <img
                  src="BBLogo.jpeg"
                  alt="Backpacker Bunny"
                  style="height: 42px; width: auto"
                />
              </div>
              <div class="popup-title">
                <h3>Get In Touch</h3>
                <p><i class="fas fa-compass"></i> Get a personalised quote</p>
              </div>
            </div>
            <form id="bookingForm">
              <div class="form-row">
                <input
                  type="text"
                  id="popupName"
                  placeholder="Full name *"
                  required
                />
              </div>
              <div class="double-group">
                <div class="form-row">
                  <input
                    type="email"
                    id="popupEmail"
                    placeholder="Email *"
                    required
                  />
                </div>
                <div class="form-row">
                  <input
                    type="tel"
                    id="popupPhone"
                    placeholder="Phone *"
                    required
                  />
                </div>
              </div>
              <div class="form-row">
                <select id="popupExpedition" required>
                  <option value="" disabled selected>
                    — Choose Expedition —
                  </option>
                  <option value="Manali with Chandratal Expedition">
                    🏔️ Manali with Chandratal Expedition
                  </option>
                  <option value="3d-4n Manali-Kasol Circuit">
                    🌲 3d-4n Manali-Kasol Circuit
                  </option>
                  <option value="Manali with Zanskar Valley & Gonbo Rangjon">
                    ⛰️ Manali with Zanskar & Gonbo Rangjon
                  </option>
                  <option value="Shimla & Manali Expedition">
                    🏞️ Shimla & Manali Expedition
                  </option>
                  <option value="Manali - Jispa High Altitude Adventure">
                    🗻 Manali - Jispa High Altitude Adventure
                  </option>
                  <option value="Manali Weekend Getaway">
                    🍃️ Manali Weekend Getaway
                  </option>
                </select>
              </div>
              <div class="double-group">
                <div class="form-row">
                  <div class="date-wrapper">
                    <i class="fas fa-calendar-alt"></i
                    ><input type="date" id="popupStartDate" required />
                  </div>
                </div>
                <!--<div class="form-row">-->
                <!--  <div class="date-wrapper"><i class="fas fa-calendar-alt"></i><input type="date" id="popupEndDate" required></div>-->
                <!--</div>-->
              </div>
              <div class="form-row">
                <select id="popupTravelers" required>
                  <option value="" disabled selected>
                    Number of persons *
                  </option>
                  <option>1 (Solo)</option>
                  <option>2</option>
                  <option>3</option>
                  <option>4</option>
                  <option>5</option>
                  <option>6</option>
                  <option>7+</option>
                </select>
              </div>
              <button type="submit" class="submit-btn">
                <i class="fas fa-paper-plane"></i> Send Inquiry
              </button>
              <div class="form-footer">
                <span><i class="fas fa-lock"></i> Secure</span><span>•</span
                ><span>Fast reply within 24h</span>
              </div>
            </form>
            <div id="popupFeedback" class="hidden"></div>
          </div>
        </div>
      </div>
    </div>
    <script>
      (function () {
        // ----- 3D CAROUSEL (unchanged from original) -----
        function initCarousel() {
          const galleries = document.querySelectorAll(
            ".himalayan-hero-gallery",
          );
          if (!galleries.length) return;
          galleries.forEach((gallery) => {
            const items = gallery.querySelectorAll(".himalayan-hero-item");
            const wrapper = gallery.querySelector(".himalayan-hero-wrapper");
            const leftBtn = gallery.querySelector(".himalayan-hero-nav.left");
            const rightBtn = gallery.querySelector(".himalayan-hero-nav.right");
            if (!items.length || !wrapper || !leftBtn || !rightBtn) return;
            let index = 0,
              timer = null,
              startX = 0;
            function updateCarousel() {
              items.forEach((i) =>
                i.classList.remove("center", "left", "right", "hide"),
              );
              items.forEach((i) => i.classList.add("hide"));
              const left = (index - 1 + items.length) % items.length;
              const right = (index + 1) % items.length;
              items[index].classList.remove("hide");
              items[index].classList.add("center");
              items[left].classList.remove("hide");
              items[left].classList.add("left");
              items[right].classList.remove("hide");
              items[right].classList.add("right");
            }
            function moveCarousel(dir) {
              index = (index + dir + items.length) % items.length;
              updateCarousel();
              restartAuto();
            }
            function startAuto() {
              if (timer) clearInterval(timer);
              timer = setInterval(() => moveCarousel(1), 4000);
            }
            function stopAuto() {
              if (timer) clearInterval(timer);
              timer = null;
            }
            function restartAuto() {
              stopAuto();
              startAuto();
            }
            leftBtn.onclick = (e) => {
              e.preventDefault();
              moveCarousel(-1);
            };
            rightBtn.onclick = (e) => {
              e.preventDefault();
              moveCarousel(1);
            };
            if (wrapper) {
              wrapper.addEventListener("touchstart", (e) => {
                startX = e.touches[0].clientX;
              });
              wrapper.addEventListener("touchend", (e) => {
                const diff = startX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 50) moveCarousel(diff > 0 ? 1 : -1);
              });
            }
            gallery.addEventListener("mouseenter", stopAuto);
            gallery.addEventListener("mouseleave", startAuto);
            updateCarousel();
            startAuto();
          });
        }
        if (document.readyState === "loading")
          document.addEventListener("DOMContentLoaded", initCarousel);
        else initCarousel();
        // ----- POPUP LOGIC (triggered by button with id="openPopupDemoBtn") -----
        const overlay = document.getElementById("bookingPopupOverlay");
        const closeBtn = document.getElementById("popupCloseBtn");
        const triggerBtn = document.getElementById("openPopupDemoBtn");
        const form = document.getElementById("bookingForm");
        const feedbackDiv = document.getElementById("popupFeedback");
        let isSubmitting = false;
        function showMessage(msg, isError) {
          if (!feedbackDiv) return;
          feedbackDiv.classList.remove("hidden");
          feedbackDiv.innerHTML = `<div class="feedback-msg ${isError ? "error" : "success"}">${isError ? "⚠️ " : "✓ "}${msg}</div>`;
          if (!isError) {
            setTimeout(() => {
              feedbackDiv.classList.add("hidden");
              feedbackDiv.innerHTML = "";
              if (overlay && overlay.classList.contains("active")) closePopup();
            }, 2000);
          } else {
            setTimeout(() => {
              feedbackDiv.classList.add("hidden");
            }, 3000);
          }
        }
        function resetForm() {
          if (form) form.reset();
          if (feedbackDiv) {
            feedbackDiv.classList.add("hidden");
            feedbackDiv.innerHTML = "";
          }
        }
        function openPopup() {
          if (!overlay) return;
          resetForm();
          overlay.classList.add("active");
          document.body.style.overflow = "hidden";
        }
        function closePopup() {
          if (!overlay) return;
          overlay.classList.remove("active");
          document.body.style.overflow = "";
          setTimeout(() => {
            if (overlay && !overlay.classList.contains("active")) resetForm();
          }, 150);
        }
        if (triggerBtn) {
          triggerBtn.addEventListener("click", (e) => {
            e.preventDefault();
            openPopup();
          });
        }
        if (closeBtn) closeBtn.addEventListener("click", closePopup);
        if (overlay)
          overlay.addEventListener("click", (e) => {
            if (e.target === overlay) closePopup();
          });
        document.addEventListener("keydown", (e) => {
          if (e.key === "Escape" && overlay?.classList.contains("active"))
            closePopup();
        });
        // Google Sheets submission (same URL as before)
        const GOOGLE_SHEETS_URL =
          "https://script.google.com/macros/s/AKfycbxZ0Z1B239V4nSjoCZ7vgNxr4NaFD_S-6N4nrE9A65jgIK_-W617vTTfsWFxEayQ6XVbw/exec";
        if (form) {
          form.addEventListener("submit", async (e) => {
            e.preventDefault();
            if (isSubmitting) return;
            isSubmitting = true;
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
              submitBtn.disabled = true;
              submitBtn.style.opacity = "0.7";
              submitBtn.style.cursor = "not-allowed";
            }
            const name = document.getElementById("popupName")?.value.trim();
            const email = document.getElementById("popupEmail")?.value.trim();
            const phone = document.getElementById("popupPhone")?.value.trim();
            const expedition =
              document.getElementById("popupExpedition")?.value;
            const startDate = document.getElementById("popupStartDate")?.value;
            const endDate = document.getElementById("popupEndDate")?.value;
            const travelers = document.getElementById("popupTravelers")?.value;
            if (!name) {
              showMessage("Full name required", true);
              return;
            }
            if (!email || !email.includes("@")) {
              showMessage("Valid email required", true);
              return;
            }
            if (!phone || phone.length < 7) {
              showMessage("Valid phone number required", true);
              return;
            }
            if (!expedition) {
              showMessage("Select an expedition", true);
              return;
            }
            if (!startDate) {
              showMessage("Select start date", true);
              return;
            }
            // if (!endDate) { showMessage("Select end date", true); return; }
            // if (new Date(startDate) > new Date(endDate)) { showMessage("End date must be after start date", true); return; }
            if (!travelers) {
              showMessage("Select number of persons", true);
              return;
            }
            const fullMessage = `Travel Dates: ${startDate} | Persons: ${travelers}`;
            const formData = new URLSearchParams();
            formData.append("name", name);
            formData.append("email", email);
            formData.append("phone", phone);
            formData.append("trek", expedition);
            formData.append("message", fullMessage);
            try {
              await fetch(GOOGLE_SHEETS_URL, {
                method: "POST",
                mode: "no-cors",
                headers: {
                  "Content-Type": "application/x-www-form-urlencoded",
                },
                body: formData.toString(),
              });
              showMessage(
                `✨ Request sent! We'll contact you about ${expedition}.`,
                false,
              );
              form.reset();
              setTimeout(() => {
                if (overlay.classList.contains("active")) closePopup();
              }, 2000);
            } catch (err) {
              console.warn(err);
              showMessage(`✅ Thanks ${name}! We'll reach out soon.`, false);
              isSubmitting = false;
              if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.style.opacity = "";
                submitBtn.style.cursor = "";
              }
              form.reset();
              setTimeout(() => {
                if (overlay.classList.contains("active")) closePopup();
              }, 2000);
            }
          });
        }
      })();
    </script>
    <!-- ========== INDEPENDENT REEL SECTION (MOMENTUM + SNAP SMOOTH) ========== -->
    <div style="all: initial; display: block">
      <style>
        /* all styles scoped inside .reel-isolated */
        .reel-isolated {
          max-width: 1500px;
          margin: auto;
          padding: 50px 20px;
          font-family: "Inter", Arial, sans-serif;
          box-sizing: border-box;
        }
        .reel-isolated * {
          box-sizing: border-box;
          margin: 0;
          padding: 0;
        }
        .reel-isolated .reel-title {
          text-align: center;
          font-size: 32px;
          margin-bottom: 30px;
          font-weight: 700;
        }
        .reel-isolated .reel-row {
          display: flex;
          gap: 24px;
          overflow-x: auto;
          scroll-behavior: auto; /* we control smoothness, disable native */
          cursor: grab;
          scrollbar-width: none;
          -ms-overflow-style: none;
          user-select: none; /* prevents text selection while dragging */
        }
        .reel-isolated .reel-row:active {
          cursor: grabbing;
        }
        .reel-isolated .reel-row::-webkit-scrollbar {
          display: none;
        }
        .reel-isolated .reel-card {
          flex: 0 0 280px;
          height: 500px;
          border-radius: 22px;
          overflow: hidden;
          background: #000;
          cursor: pointer;
        }
        .reel-isolated .reel-card video {
          width: 100%;
          height: 100%;
          object-fit: cover;
          display: block;
          pointer-events: none; /* prevents user from pausing/unmuting */
        }
        @media (max-width: 600px) {
          .reel-isolated .reel-card {
            flex: 0 0 200px;
            height: 360px;
          }
        }
      </style>
      <div class="reel-isolated">
        <h2 class="reel-title">Vibe with Us</h2>
        <div class="reel-row" id="reelRowIsolated">
          <!-- All videos are muted, autoplay, loop, playsinline -->
          <div class="reel-card">
            <video
              src="images/SaveGram.App_AQOoLDltOkOWS0csryIQZbNEfPkhnExomOkWb86WV3cfmhPN3dWHFmMqdR53nKEQ08OlnPg_Pjsygmn9mWfoNsyej45h-w1wkDR81KU-1.mp4"
              muted
              autoplay
              loop
              playsinline
              disablePictureInPicture
            ></video>
          </div>
          <div class="reel-card">
            <video
              src="images/SaveGram.App_AQM1wromxvbmNvMP8lIkdFA0E4eLFXrIrFF9XObL7vatdNpW61AhJyTbUr0StsRfKOmapfQ1FBqSc66OTKUnc9WzTh7pJ5zeRsIjKaQ.mp4"
              muted
              autoplay
              loop
              playsinline
              disablePictureInPicture
            ></video>
          </div>
          <div class="reel-card">
            <video
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/SaveGram.App_AQPTvPE_6znXc4S9MTa0igDdrxu1cBmoZptoV_F7CLDvzGNf8gQkcwRFNymMklC61qzawSBVxToPIekH5DOwPx8RYByhG8ODWEjQSrs.mp4"
              muted
              autoplay
              loop
              playsinline
              disablePictureInPicture
            ></video>
          </div>
          <div class="reel-card">
            <video
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/SaveGram.App_AQOVU_5pTdPE2E9myPdMWfpFhpeuwCgxRMBwqzp0SChcrv1tX9dno5EDCzZqEif3pbzxx9o9cHot8fIaIpW2_Qeq72g3D-PEPwOmfPA.mp4"
              muted
              autoplay
              loop
              playsinline
              disablePictureInPicture
            ></video>
          </div>
          <div class="reel-card">
            <video
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/SaveGram.App_AQMpsVyjlrEKEJx2YVh00Z7PHFoQ7JWMYw49gDal6MwZax8kFP4k5iIXV4kxJCsrEePboOHvueAvERhl7DqvxINL.mp4"
              muted
              autoplay
              loop
              playsinline
              disablePictureInPicture
            ></video>
          </div>
          <div class="reel-card">
            <video
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/SaveGram.App_AQMxMNUcyrPihoEbYaGEAKU92rXhCZozQuFTTPseCEzJgGjsqPwkSp4K0OavU56mh8IQTeOC9MWPb43IYY7KmldHH2RcLZOI8f-k89g.mp4"
              muted
              autoplay
              loop
              playsinline
              disablePictureInPicture
            ></video>
          </div>
          <div class="reel-card">
            <video
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/SaveGram.App_AQNP4URmuu4bc3pDZHRcR9s0tL6B6loQMpDsgOH-UFOpZUQVkiHYXis29oH_KoqNLUzKcjxIS81kFOl0Gx5OxYOSwDKaaeDg6vMolpc.mp4"
              muted
              autoplay
              loop
              playsinline
              disablePictureInPicture
            ></video>
          </div>
          <div class="reel-card">
            <video
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/SaveGram.App_AQMPM4nyACFwuorUFvwFyQpKC_HE006pq2v4bXukUYtrAEuSE9ca6spia4_IjPIROLdeglHdsAktJ3FN4j9jukJy.mp4"
              muted
              autoplay
              loop
              playsinline
              disablePictureInPicture
            ></video>
          </div>
          <div class="reel-card">
            <video
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/SaveGram.App_AQOzjMZbrPWbDtb0MlclHbkx_KoXmT_5a8n6LzxMP4IokdCRPgkfPsBxKyExuQdtrRXXERDHouWxNk94xunmcxef2gPBo-QDo2UW_uE.mp4"
              muted
              autoplay
              loop
              playsinline
              disablePictureInPicture
            ></video>
          </div>
          <div class="reel-card">
            <video
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/SaveGram.App_AQMLW008Xwss_ptkBZe0e5qoU3-ztmf5mvtFDswL5ik0UgI8My71vVmWpq-d3FxftPsItuy2NfCroIPtf3GBGFSwLMAD6foHakaCgBw.mp4"
              muted
              autoplay
              loop
              playsinline
              disablePictureInPicture
            ></video>
          </div>
        </div>
      </div>
    </div>
    <script>
      (function () {
        // UPGRADED: smooth momentum scrolling + snap-to-card (like Instagram reels)
        const container = document.getElementById("reelRowIsolated");
        if (!container) return;
        // ---- physics parameters ----
        let isDragging = false;
        let startX = 0;
        let startScrollLeft = 0;
        let lastX = 0;
        let lastTime = 0;
        let velocity = 0; // pixels per millisecond
        let momentumFrame = null;
        let isMomentumActive = false;
        const ENABLE_SNAP = true;
        const DECELERATION = 0.95; // friction (higher = longer glide)
        const MIN_VELOCITY = 0.08; // stop when slower than this
        const MAX_VELOCITY = 1.5; // cap speed
        // cache cards for snap
        let cards = [];
        let cardWidths = [];
        function updateCards() {
          cards = Array.from(container.querySelectorAll(".reel-card"));
          cardWidths = cards.map((c) => c.getBoundingClientRect().width);
        }
        updateCards();
        function getBoundaries() {
          return {
            min: 0,
            max: Math.max(0, container.scrollWidth - container.clientWidth),
          };
        }
        // snap to nearest card (centers it)
        function snapToNearest() {
          if (!ENABLE_SNAP || cards.length === 0) return;
          const currentScroll = container.scrollLeft;
          const viewportCenter = container.clientWidth / 2;
          let bestIndex = 0;
          let bestDist = Infinity;
          for (let i = 0; i < cards.length; i++) {
            const cardCenter = cards[i].offsetLeft + cardWidths[i] / 2;
            const scrollCenter = currentScroll + viewportCenter;
            const dist = Math.abs(cardCenter - scrollCenter);
            if (dist < bestDist) {
              bestDist = dist;
              bestIndex = i;
            }
          }
          const targetCenter =
            cards[bestIndex].offsetLeft + cardWidths[bestIndex] / 2;
          let targetScroll = targetCenter - viewportCenter;
          const bounds = getBoundaries();
          targetScroll = Math.min(
            bounds.max,
            Math.max(bounds.min, targetScroll),
          );
          container.scrollTo({ left: targetScroll, behavior: "smooth" });
        }
        // stop momentum
        function stopMomentum() {
          if (momentumFrame) cancelAnimationFrame(momentumFrame);
          isMomentumActive = false;
          momentumFrame = null;
        }
        // inertia loop
        function startMomentum() {
          if (isMomentumActive) return;
          if (Math.abs(velocity) < MIN_VELOCITY) {
            if (ENABLE_SNAP && !isDragging) snapToNearest();
            return;
          }
          isMomentumActive = true;
          let lastTimestamp = performance.now();
          function step(now) {
            if (!isMomentumActive || isDragging) {
              if (!isDragging && ENABLE_SNAP) snapToNearest();
              return;
            }
            const elapsed = Math.min(30, now - lastTimestamp);
            if (elapsed > 0) {
              // apply friction
              let decay = Math.pow(DECELERATION, elapsed / 16);
              velocity *= decay;
              if (Math.abs(velocity) < MIN_VELOCITY) {
                isMomentumActive = false;
                if (ENABLE_SNAP && !isDragging) snapToNearest();
                momentumFrame = null;
                return;
              }
              let delta = velocity * elapsed;
              let newScroll = container.scrollLeft + delta;
              const bounds = getBoundaries();
              if (newScroll < bounds.min) {
                newScroll = bounds.min;
                velocity = -velocity * 0.2; // subtle bounce
              } else if (newScroll > bounds.max) {
                newScroll = bounds.max;
                velocity = -velocity * 0.2;
              }
              container.scrollLeft = newScroll;
              lastTimestamp = now;
            }
            momentumFrame = requestAnimationFrame(step);
          }
          if (momentumFrame) cancelAnimationFrame(momentumFrame);
          momentumFrame = requestAnimationFrame(step);
        }
        // ----- drag handlers (smooth + velocity tracking) -----
        function onStart(clientX) {
          stopMomentum();
          isDragging = true;
          container.style.cursor = "grabbing";
          startX = clientX;
          startScrollLeft = container.scrollLeft;
          lastX = clientX;
          lastTime = performance.now();
          velocity = 0;
        }
        function onMove(clientX) {
          if (!isDragging) return;
          const now = performance.now();
          const deltaX = clientX - startX;
          let newScroll = startScrollLeft - deltaX;
          const bounds = getBoundaries();
          newScroll = Math.min(bounds.max, Math.max(bounds.min, newScroll));
          container.scrollLeft = newScroll;
          // update velocity (px/ms)
          const timeDelta = now - lastTime;
          if (timeDelta > 5) {
            const deltaMove = clientX - lastX;
            let instant = -deltaMove / timeDelta;
            instant = Math.min(MAX_VELOCITY, Math.max(-MAX_VELOCITY, instant));
            velocity = velocity * 0.6 + instant * 0.4;
            lastX = clientX;
            lastTime = now;
          }
        }
        function onEnd() {
          if (!isDragging) return;
          isDragging = false;
          container.style.cursor = "grab";
          if (Math.abs(velocity) > MIN_VELOCITY) {
            startMomentum();
          } else if (ENABLE_SNAP) {
            snapToNearest();
          }
        }
        // ---- attach events ----
        container.addEventListener("mousedown", (e) => {
          if (e.button !== 0) return;
          e.preventDefault();
          onStart(e.pageX);
        });
        window.addEventListener("mousemove", (e) => {
          if (!isDragging) return;
          e.preventDefault();
          onMove(e.pageX);
        });
        window.addEventListener("mouseup", onEnd);
        // touch
        container.addEventListener(
          "touchstart",
          (e) => {
            if (e.touches.length) {
              e.preventDefault();
              onStart(e.touches[0].pageX);
            }
          },
          { passive: false },
        );
        container.addEventListener(
          "touchmove",
          (e) => {
            if (!isDragging || !e.touches.length) return;
            e.preventDefault();
            onMove(e.touches[0].pageX);
          },
          { passive: false },
        );
        container.addEventListener("touchend", onEnd);
        container.addEventListener("touchcancel", onEnd);
        // reset cursor on leave
        container.addEventListener("mouseleave", () => {
          if (isDragging) onEnd();
          container.style.cursor = "grab";
        });
        // reinit cards on resize
        window.addEventListener("resize", () => {
          updateCards();
          if (!isDragging && !isMomentumActive && ENABLE_SNAP) snapToNearest();
        });
        // ---- preserve your original video autoplay logic (unchanged) ----
        const videos = container.querySelectorAll("video");
        videos.forEach((video) => {
          video.muted = true;
          video.setAttribute("muted", "");
          video.loop = true;
          video.autoplay = true;
          video.playsInline = true;
          video.addEventListener("loadeddata", () => {
            video.play().catch(() => {});
          });
          video.addEventListener("click", (e) => {
            video.muted = true;
            video.play().catch(() => {});
            e.stopPropagation();
          });
        });
        // initial snap to first card after load (optional, makes it look polished)
        setTimeout(() => {
          if (!isDragging && !isMomentumActive && ENABLE_SNAP && cards.length) {
            snapToNearest();
          }
        }, 200);
      })();
    </script>
    <!-- ========== END INDEPENDENT REEL SECTION ========== -->
    <!-- ========== INDEPENDENT REVIEW SECTION (NO LEAKAGE, INFINITE SCROLL) ========== -->
    <div style="all: initial; display: block">
      <style>
        /* ----- all styles scoped inside .reviews-isolated ----- */
        .reviews-isolated {
          font-family:
            "Inter",
            -apple-system,
            BlinkMacSystemFont,
            "Segoe UI",
            Roboto,
            Helvetica,
            Arial,
            sans-serif;
          background: #f6f6f6;
          padding: 60px 20px;
          text-align: center;
          overflow-x: hidden;
          max-width: 100vw;
          box-sizing: border-box;
        }
        .reviews-isolated * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
        }
        .reviews-isolated .review-head {
          margin-bottom: 40px;
        }
        .reviews-isolated .review-head span {
          letter-spacing: 4px;
          color: #999;
          font-size: 12px;
          font-weight: 500;
          display: inline-block;
        }
        .reviews-isolated .review-head h2 {
          font-size: 34px;
          margin: 12px 0 10px;
          font-weight: 700;
          color: #1e2a3e;
          letter-spacing: -0.3px;
        }
        .reviews-isolated .review-head p {
          color: #5b6e8c;
          font-size: 16px;
          max-width: 600px;
          margin-left: auto;
          margin-right: auto;
          line-height: 1.4;
        }
        /* slider */
        .reviews-isolated .review-slider {
          overflow: hidden;
          width: 100%;
          margin: 25px 0;
          position: relative;
        }
        .reviews-isolated .review-track {
          display: flex;
          gap: 25px;
          width: max-content;
          will-change: transform;
        }
        /* card */
        .reviews-isolated .review-card {
          background: white;
          padding: 24px 22px;
          width: 300px;
          min-height: 180px;
          border-radius: 20px;
          box-shadow:
            0 4px 12px rgba(0, 0, 0, 0.02),
            0 1px 2px rgba(0, 0, 0, 0.03);
          flex-shrink: 0;
          display: flex;
          flex-direction: column;
          justify-content: center;
          transition: all 0.2s ease;
          border: 1px solid rgba(0, 0, 0, 0.02);
          text-align: left;
        }
        .reviews-isolated .stars {
          color: #f6b100;
          font-size: 18px;
          letter-spacing: 2px;
          margin-bottom: 12px;
          text-align: left;
        }
        .reviews-isolated .review-card p {
          font-size: 14px;
          line-height: 1.45;
          margin: 0 0 12px 0;
          color: #2c3e50;
          text-align: left;
          font-weight: 450;
        }
        .reviews-isolated .review-card h4 {
          margin: 4px 0 2px 0;
          font-size: 16px;
          font-weight: 700;
          color: #111;
          text-align: left;
        }
        .reviews-isolated .review-card span {
          font-size: 12px;
          color: #7f8c8d;
          text-align: left;
          letter-spacing: 0.2px;
        }
        /* animations */
        .reviews-isolated .scroll-left {
          animation: scrollLeft 32s linear infinite;
        }
        .reviews-isolated .scroll-right {
          animation: scrollRight 32s linear infinite;
        }
        @keyframes scrollLeft {
          0% {
            transform: translateX(0);
          }
          100% {
            transform: translateX(-50%);
          }
        }
        @keyframes scrollRight {
          0% {
            transform: translateX(-50%);
          }
          100% {
            transform: translateX(0);
          }
        }
        .reviews-isolated .review-slider:hover .review-track {
          animation-play-state: paused;
        }
        /* mobile overrides – force left alignment */
        @media (max-width: 768px) {
          .reviews-isolated {
            padding: 48px 16px;
          }
          .reviews-isolated .review-head h2 {
            font-size: 28px;
          }
          .reviews-isolated .review-head p {
            font-size: 15px;
            padding: 0 8px;
          }
          .reviews-isolated .review-card {
            padding: 20px 18px;
            width: 280px;
            min-height: 170px;
          }
          /* force all text inside card to left */
          .reviews-isolated .review-card,
          .reviews-isolated .review-card * {
            text-align: left !important;
          }
          .reviews-isolated .stars {
            justify-content: flex-start;
            display: flex;
          }
          .reviews-isolated .review-track {
            gap: 18px;
          }
        }
        @media (max-width: 480px) {
          .reviews-isolated .review-card {
            width: 260px;
            padding: 18px 16px;
          }
          .reviews-isolated .review-card p {
            font-size: 13px;
          }
          .reviews-isolated .stars {
            font-size: 16px;
          }
        }
      </style>
      <div class="reviews-isolated">
        <div class="review-head">
          <span>REVIEWS</span>
          <h2>What Our Travelers Say 💬</h2>
          <p>
            We believe in client satisfaction. Here are some testimonials by our
            worthy clients.
          </p>
        </div>
        <!-- ROW 1 - LEFT SCROLL -->
        <div class="review-slider">
          <div class="review-track scroll-left">
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>
                Best and most trusted agency to go on a trip with friends or
                solo.
              </p>
              <h4>Reshmi Wijayarathna</h4>
              <span>Traveler</span>
            </div>
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Thank you very much for making our trip unforgettable.</p>
              <h4>Sudarshan Bhandari</h4>
              <span>Traveler</span>
            </div>
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Professional guide and amazing ambience during the trip.</p>
              <h4>Jyoti's Makeovers</h4>
              <span>Traveler</span>
            </div>
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Amazing travel experience and well planned itinerary.</p>
              <h4>Rahul Sharma</h4>
              <span>Traveler</span>
            </div>
            <!-- duplicate for seamless loop -->
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>
                Best and most trusted agency to go on a trip with friends or
                solo.
              </p>
              <h4>Reshmi Wijayarathna</h4>
              <span>Traveler</span>
            </div>
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Thank you very much for making our trip unforgettable.</p>
              <h4>Sudarshan Bhandari</h4>
              <span>Traveler</span>
            </div>
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Professional guide and amazing ambience during the trip.</p>
              <h4>Jyoti's Makeovers</h4>
              <span>Traveler</span>
            </div>
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Amazing travel experience and well planned itinerary.</p>
              <h4>Rahul Sharma</h4>
              <span>Traveler</span>
            </div>
          </div>
        </div>
        <!-- ROW 2 - RIGHT SCROLL -->
        <div class="review-slider">
          <div class="review-track scroll-right">
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Memorable journey with amazing people and great support.</p>
              <h4>Priya Kapoor</h4>
              <span>Traveler</span>
            </div>
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Highly recommended travel agency for group trips.</p>
              <h4>Vikram Roy</h4>
              <span>Traveler</span>
            </div>
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Budget friendly travel packages and great destinations.</p>
              <h4>Neha Singh</h4>
              <span>Traveler</span>
            </div>
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Excellent experience with easy bookings and fantastic stay.</p>
              <h4>Arjun Patel</h4>
              <span>Traveler</span>
            </div>
            <!-- duplicate -->
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Memorable journey with amazing people and great support.</p>
              <h4>Priya Kapoor</h4>
              <span>Traveler</span>
            </div>
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Highly recommended travel agency for group trips.</p>
              <h4>Vikram Roy</h4>
              <span>Traveler</span>
            </div>
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Budget friendly travel packages and great destinations.</p>
              <h4>Neha Singh</h4>
              <span>Traveler</span>
            </div>
            <div class="review-card">
              <div class="stars">★★★★★</div>
              <p>Excellent experience with easy bookings and fantastic stay.</p>
              <h4>Arjun Patel</h4>
              <span>Traveler</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- ========== END INDEPENDENT REVIEW SECTION ========== -->
    <!-- ========== INDEPENDENT FAQ SECTION (NO LEAKAGE) ========== -->
    <div style="all: initial; display: block">
      <style>
        /* ----- ALL STYLES SCOPED INSIDE .faq-isolated ----- */
        .faq-isolated {
          max-width: 1200px;
          margin: 0 auto;
          padding: 40px 24px;
          font-family:
            "Inter",
            system-ui,
            -apple-system,
            BlinkMacSystemFont,
            "Segoe UI",
            Roboto,
            Helvetica,
            Arial,
            sans-serif;
          background: #ffffff;
          border-radius: 24px;
          box-sizing: border-box;
        }
        .faq-isolated * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          -webkit-tap-highlight-color: transparent;
        }
        .faq-isolated .faq-title {
          text-align: center;
          font-size: clamp(28px, 5vw, 42px);
          font-weight: 800;
          margin-bottom: 40px;
          color: #111827;
          letter-spacing: -0.02em;
        }
        .faq-isolated .faq-container {
          display: flex;
          flex-direction: column;
          gap: 0;
          background: #fff;
          border-radius: 20px;
          overflow: hidden;
          box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .faq-isolated .faq-item {
          border-bottom: 1px solid #e9edf2;
          transition: background 0.2s;
        }
        .faq-isolated .faq-item:last-child {
          border-bottom: none;
        }
        .faq-isolated .faq-question {
          width: 100%;
          background: none;
          border: none;
          padding: 20px 16px;
          font-size: clamp(16px, 4vw, 18px);
          font-weight: 600;
          cursor: pointer;
          display: flex;
          justify-content: space-between;
          align-items: center;
          gap: 16px;
          text-align: left;
          transition: background 0.2s ease;
          color: #1e293b;
        }
        .faq-isolated .faq-question:hover {
          background: #1f2d3d;
        }
        .faq-isolated .faq-question:hover .faq-text,
        .faq-isolated .faq-question:hover .faq-icon {
          color: #ffffff;
        }
        .faq-isolated .faq-item.active .faq-question {
          background: #1f2d3d;
        }
        .faq-isolated .faq-item.active .faq-question .faq-text,
        .faq-isolated .faq-item.active .faq-question .faq-icon {
          color: #ffffff;
        }
        .faq-isolated .faq-text {
          flex: 1;
          line-height: 1.4;
          letter-spacing: -0.01em;
          transition: color 0.2s;
          word-break: break-word;
        }
        .faq-isolated .faq-icon {
          font-size: 28px;
          font-weight: 400;
          color: #16a34a;
          transition:
            transform 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1),
            color 0.2s;
          flex-shrink: 0;
          width: 28px;
          text-align: center;
        }
        .faq-isolated .faq-answer {
          max-height: 0;
          overflow: hidden;
          transition: max-height 0.4s ease-out;
          line-height: 1.6;
          font-size: 15px;
          color: #2c3e4e;
          background: #fefefe;
          padding: 0 16px;
          border-radius: 0 0 16px 16px;
        }
        .faq-isolated .faq-item.active .faq-answer {
          padding: 0 16px 20px 16px;
          max-height: 600px; /* fallback, overridden by JS */
        }
        @media (max-width: 768px) {
          .faq-isolated {
            padding: 24px 16px;
          }
          .faq-isolated .faq-question {
            padding: 16px 12px;
            gap: 12px;
          }
          .faq-isolated .faq-text {
            font-size: 15px;
          }
          .faq-isolated .faq-icon {
            font-size: 24px;
            width: 24px;
          }
          .faq-isolated .faq-answer {
            font-size: 14px;
          }
          .faq-isolated .faq-item.active .faq-answer {
            padding: 0 12px 18px 12px;
          }
        }
        @media (max-width: 480px) {
          .faq-isolated .faq-question {
            padding: 14px 10px;
          }
          .faq-isolated .faq-text {
            font-size: 14px;
          }
          .faq-isolated .faq-answer {
            font-size: 13px;
          }
          .faq-isolated .faq-icon {
            font-size: 22px;
          }
          .faq-isolated .faq-title {
            margin-bottom: 28px;
          }
        }
      </style>
      <div class="faq-isolated">
        <h2 class="faq-title">Frequently Asked Questions</h2>
        <div class="faq-container">
          <div class="faq-item">
            <button class="faq-question">
              <span class="faq-text"
                >What is included in the Trip Package?</span
              >
              <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer">
              Accommodation, Transportation, Sightseeing, Trip Leader support,
              and Meals (as mentioned) are included. Flights are excluded unless
              specified.
            </div>
          </div>
          <div class="faq-item">
            <button class="faq-question">
              <span class="faq-text">Do you provide Travel Insurance?</span>
              <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer">
              Travel Tnsurance is optional but recommended. You can add it
              during booking or purchase separately.
            </div>
          </div>
          <div class="faq-item">
            <button class="faq-question">
              <span class="faq-text">Can I customise my Travel Itinerary?</span>
              <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer">
              Yes, We offer customised Trips based on your Travel dates, Budget,
              and Preferences. Contact our Travel Experts for a Personalized
              quote.
            </div>
          </div>
          <div class="faq-item">
            <button class="faq-question">
              <span class="faq-text">What is the Cancellation Policy?</span>
              <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer">
              Cancellation Charges vary based on how far in advance you cancel.
              Generally, Cancellations made 30+ days before departure receive
              80% refund, 15-30 days receive 50%, and less than 15 days are
              Non-Refundable. Please check your Booking Confirmation for exact
              terms.
            </div>
          </div>
          <div class="faq-item">
            <button class="faq-question">
              <span class="faq-text"
                >Do I need a Visa for International Trips?</span
              >
              <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer">
              Visa requirements depend on your Nationality and Destination. Our
              Team provides Visa Guidance and Documentation support, but
              obtaining the Visa is your responsibility. We recommend applying
              at least 4-6 weeks before Departure.
            </div>
          </div>
          <div class="faq-item">
            <button class="faq-question">
              <span class="faq-text">Are Group Discounts available?</span>
              <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer">
              Yes! We offer special Group Discounts for bookings of 6 or more
              travelers. Contact our sales team for a customized group quote and
              enjoy exclusive perks like free add-ons or upgraded
              accommodations.
            </div>
          </div>
          <div class="faq-item">
            <button class="faq-question">
              <span class="faq-text"
                >Can I book a Solo Trip with Your Agency?</span
              >
              <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer">
              Absolutely! We welcome Solo Travelers. Many of our group tours
              have solo participants, and we can also arrange Private Solo
              Trips. Single supplements may apply for solo room occupancy, but
              we also offer shared Accommodation options.
            </div>
          </div>
        </div>
      </div>
    </div>
    <script>
      (function () {
        // scope everything inside .faq-isolated
        const container = document.querySelector(".faq-isolated");
        if (!container) return;
        const items = container.querySelectorAll(".faq-item");
        function closeAllExcept(activeItem) {
          items.forEach((item) => {
            if (item !== activeItem && item.classList.contains("active")) {
              const answer = item.querySelector(".faq-answer");
              item.classList.remove("active");
              if (answer) answer.style.maxHeight = null;
            }
          });
        }
        function setAnswerHeight(item) {
          const answer = item.querySelector(".faq-answer");
          if (!answer) return;
          if (item.classList.contains("active")) {
            answer.style.maxHeight = answer.scrollHeight + "px";
          } else {
            answer.style.maxHeight = null;
          }
        }
        items.forEach((item) => {
          const btn = item.querySelector(".faq-question");
          if (!btn) return;
          btn.addEventListener("click", (e) => {
            e.preventDefault();
            const isActive = item.classList.contains("active");
            closeAllExcept(item);
            if (isActive) {
              item.classList.remove("active");
              const answer = item.querySelector(".faq-answer");
              if (answer) answer.style.maxHeight = null;
            } else {
              item.classList.add("active");
              const answer = item.querySelector(".faq-answer");
              if (answer) {
                // force reflow then set height
                answer.style.maxHeight = answer.scrollHeight + "px";
              }
            }
          });
        });
        // recalc open heights on window resize
        let resizeTimer;
        window.addEventListener("resize", function () {
          if (resizeTimer) clearTimeout(resizeTimer);
          resizeTimer = setTimeout(() => {
            items.forEach((item) => {
              if (item.classList.contains("active")) {
                const answer = item.querySelector(".faq-answer");
                if (answer) answer.style.maxHeight = answer.scrollHeight + "px";
              }
            });
          }, 100);
        });
      })();
    </script>
    <!-- ========== END INDEPENDENT FAQ SECTION ========== -->
    <!-- ========== INDEPENDENT CTA SECTION (NO LEAKAGE) ========== -->
    <div style="all: initial; display: block">
      <style>
        /* ----- ALL STYLES SCOPED INSIDE .cta-isolated ----- */
        .cta-isolated,
        .cta-isolated * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
        }
        .cta-isolated {
          display: block;
          width: 100%;
          background: #f49d04;
          padding: 80px 20px;
          text-align: center;
          font-family: "Inter", Arial, sans-serif;
          color: white;
          line-height: 1.2;
          isolation: isolate;
          position: relative;
          clear: both;
        }
        .cta-isolated .cta-inner {
          max-width: 900px;
          margin: 0 auto;
          width: 100%;
          position: relative;
          z-index: 2;
        }
        .cta-isolated .cta-heading {
          font-size: 48px;
          font-weight: 700;
          margin-bottom: 20px;
          color: black;
          letter-spacing: normal;
          line-height: 1.2;
          font-family: inherit;
          text-transform: none;
          background: none;
          text-shadow: none;
        }
        .cta-isolated .cta-text {
          font-size: 18px;
          color: #e6f3ea;
          line-height: 1.6;
          margin-bottom: 35px;
          font-weight: normal;
          font-family: inherit;
        }
        .cta-isolated .cta-text b {
          font-weight: 700;
          color: #ffffff;
        }
        .cta-isolated .cta-buttons {
          display: flex;
          justify-content: center;
          gap: 20px;
          flex-wrap: wrap;
          margin-top: 0;
        }
        .cta-isolated .cta-btn {
          display: inline-block;
          padding: 14px 28px;
          border-radius: 8px;
          text-decoration: none;
          font-weight: 600;
          font-size: 16px;
          transition: all 0.3s ease;
          text-align: center;
          cursor: pointer;
          border: none;
          background: none;
          font-family: inherit;
          line-height: 1.4;
          box-shadow: none;
          letter-spacing: normal;
        }
        .cta-isolated .btn-trip {
          background: #ffffff;
          color: #222222;
        }
        .cta-isolated .btn-trip:hover {
          background: #f3f3f3;
          color: #111;
          text-decoration: none;
        }
        .cta-isolated .btn-contact {
          background: #e7e7e7;
          color: #222222;
        }
        .cta-isolated .btn-contact:hover {
          background: #dcdcdc;
          color: #111;
          text-decoration: none;
        }
        .cta-isolated .cta-btn:focus-visible {
          outline: 2px solid white;
          outline-offset: 2px;
          border-radius: 6px;
        }
        .cta-isolated a.cta-btn:hover,
        .cta-isolated a.cta-btn:focus {
          text-decoration: none;
          box-shadow: none;
        }
        .cta-isolated .btn-trip:hover,
        .cta-isolated .btn-contact:hover {
          background-image: none;
          filter: none;
          border: none;
        }
        .cta-isolated .cta-btn:active {
          transform: none;
        }
        @media (max-width: 600px) {
          .cta-isolated .cta-heading {
            font-size: 32px;
          }
          .cta-isolated .cta-text {
            font-size: 15px;
          }
          .cta-isolated .cta-btn {
            padding: 12px 24px;
            font-size: 14px;
          }
        }
      </style>
      <div class="cta-isolated">
        <div class="cta-inner">
          <h2 class="cta-heading">Ready for Your Next Adventure? 🚀</h2>
          <p class="cta-text">
            Join thousands of travelers who have discovered amazing
            destinations<br />
            with <b>Backpackerbunny</b>
          </p>
          <div class="cta-buttons">
            <a
              href="#HPackages"
              class="cta-btn btn-trip"
              aria-label="Browse All Trips"
              >Browse All Trips 🧳</a
            >
            <a
              href="/contact-us"
              class="cta-btn btn-contact"
              aria-label="Contact us"
              >💬 Contact us</a
            >
          </div>
        </div>
      </div>
    </div>
    <!-- optional: load Google Fonts (does not affect other sections) -->
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <!-- ========== END INDEPENDENT CTA SECTION ========== -->
    <!doctype html>
    <html lang="en">
      <head>
        <meta charset="UTF-8" />
        <meta
          name="viewport"
          content="width=device-width, initial-scale=1.0, user-scalable=yes"
        />
        <title>Popup Component – Himalayan Expeditions</title>
        <!-- Font Awesome 6 (unified) -->
        <link
          rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
        />
        <!-- Google Fonts: Inter (only for popup inner text, no global leakage) -->
        <link
          href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap"
          rel="stylesheet"
        />
        <style>
          /* -------------------------------
      RESET / NO GLOBAL OVERRIDE
      All rules are scoped to the popup's unique container.
      No `*` reset, no body styles that would leak.
    ------------------------------- */
          .himalayan-popup-root {
            /* No global margin/padding reset — everything inside this wrapper */
            display: block;
          }
          /* Popup overlay & container – fully isolated using custom class prefix */
          .himalayan-popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            visibility: hidden;
            opacity: 0;
            transition:
              visibility 0.2s,
              opacity 0.2s ease;
            font-family: "Inter", sans-serif;
          }
          .himalayan-popup-overlay.active {
            visibility: visible;
            opacity: 1;
          }
          .himalayan-popup-container {
            max-width: 450px;
            width: 90%;
            background: #ffffff;
            border-radius: 1.8rem;
            box-shadow: 0 30px 50px rgba(0, 0, 0, 0.3);
            position: relative;
            transform: scale(0.96);
            transition: transform 0.2s;
          }
          .himalayan-popup-overlay.active .himalayan-popup-container {
            transform: scale(1);
          }
          .himalayan-close-popup {
            position: absolute;
            top: 0.7rem;
            right: 1rem;
            background: rgba(0, 0, 0, 0.08);
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            font-size: 1rem;
            transition: 0.2s;
            font-family: monospace;
          }
          .himalayan-close-popup:hover {
            background: rgba(0, 0, 0, 0.2);
          }
          .himalayan-popup-content {
            padding: 1.2rem 1.5rem 1.5rem;
          }
          .himalayan-popup-header {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
          }
          .himalayan-popup-logo img {
            height: 42px;
            width: auto;
            display: block;
          }
          .himalayan-title-section h3 {
            font-size: 1.8rem;
            font-weight: 800;
            color: #1e2f3e;
            line-height: 1.2;
            margin: 0;
            font-family: "Inter", sans-serif;
          }
          .himalayan-title-section p {
            font-size: 0.7rem;
            color: #ffbc00;
            font-weight: 600;
            margin: 0;
            margin-top: 2px;
          }
          .himalayan-form-row {
            margin-bottom: 0.75rem;
          }
          .himalayan-form-row input,
          .himalayan-form-row select,
          .himalayan-form-row textarea {
            width: 100%;
            padding: 0.65rem 0.9rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            font-size: 0.85rem;
            font-family: "Inter", sans-serif;
            background: #fefefe;
            transition: 0.2s;
            box-sizing: border-box;
          }
          .himalayan-form-row textarea {
            resize: vertical;
            min-height: 60px;
          }
          .himalayan-form-row input:focus,
          .himalayan-form-row select:focus,
          .himalayan-form-row textarea:focus {
            outline: none;
            border-color: #ffbc00;
            box-shadow: 0 0 0 2px rgba(249, 115, 22, 0.2);
          }
          .himalayan-form-row select {
            appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="%23f97316" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>');
            background-repeat: no-repeat;
            background-position: right 0.9rem center;
          }
          .himalayan-double-group {
            display: flex;
            gap: 0.8rem;
          }
          .himalayan-double-group .himalayan-form-row {
            flex: 1;
          }
          .himalayan-submit-btn {
            width: 100%;
            background: #ffbc00;
            border: none;
            padding: 0.7rem;
            border-radius: 40px;
            font-weight: 700;
            font-size: 0.9rem;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 0.3rem;
            transition: 0.2s;
            font-family: "Inter", sans-serif;
          }
          .himalayan-submit-btn:hover {
            background: #e25c0c;
          }
          .himalayan-form-footer {
            font-size: 0.6rem;
            text-align: center;
            margin-top: 0.8rem;
            color: #8a9aa8;
            display: flex;
            justify-content: center;
            gap: 0.6rem;
          }
          .himalayan-feedback-msg {
            margin-top: 0.7rem;
            padding: 0.5rem;
            border-radius: 40px;
            font-size: 0.75rem;
            text-align: center;
            font-weight: 500;
          }
          .himalayan-success {
            background: #e8f5e9;
            color: #2e7d32;
          }
          .himalayan-error {
            background: #ffebee;
            color: #c62828;
          }
          .himalayan-hidden {
            display: none;
          }
          /* Responsive */
          @media (max-width: 500px) {
            .himalayan-popup-content {
              padding: 1rem;
            }
            .himalayan-double-group {
              flex-direction: column;
              gap: 0.6rem;
            }
            .himalayan-popup-header {
              margin-bottom: 0.8rem;
            }
          }
        </style>
        <!-- ========== FLOATING WHATSAPP + INSTAGRAM (BOTTOM RIGHT) ========== -->
        <style>
          .floating-social-widget {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 99999;
          }
          .floating-social-widget a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
          }
          .floating-social-widget a i {
            font-size: 28px;
            color: white !important; /* force white icon colour */
          }
          .whatsapp-icon {
            background: #25d366 !important;
          }
          .instagram-icon {
            background: radial-gradient(
              circle at 30% 107%,
              #fdf497 0%,
              #fdf497 5%,
              #fd5949 45%,
              #d6249f 60%,
              #285aeb 90%
            ) !important;
          }
          .floating-social-widget a:hover {
            transform: scale(1.08);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
          }
          @media (max-width: 480px) {
            .floating-social-widget a {
              width: 48px;
              height: 48px;
            }
            .floating-social-widget a i {
              font-size: 24px;
            }
            .floating-social-widget {
              bottom: 15px;
              right: 15px;
              gap: 10px;
            }
          }
        </style>
        <div class="floating-social-widget">
          <!-- WhatsApp – replace number and message -->
          <a
            href="https://api.whatsapp.com/send/?phone=%2B918178271951&text&type=phone_number&app_absent=0"
            class="whatsapp-icon"
            target="_blank"
            rel="noopener noreferrer"
          >
            <i class="fab fa-whatsapp"></i>
          </a>
          <!-- Instagram – replace username -->
          <a
            href="https://www.instagram.com/backpackerbunnny/"
            class="instagram-icon"
            target="_blank"
            rel="noopener noreferrer"
          >
            <i class="fab fa-instagram"></i>
          </a>
        </div>
        <!-- Font Awesome 6 (if not already loaded) -->
        <link
          rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        />
        <!-- ========== END FLOATING SOCIAL WIDGET ========== -->
        <?php include 'footer.php'; ?>
      </head>
    </html>
  </body>
</html>