<?php include 'header.php'; ?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=yes"
    />
    <title>About Us - Backpacker Bunny | Our Story & Mission</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap"
      rel="stylesheet"
    />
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
        background: #ffffff;
        font-family: "Inter", sans-serif;
        line-height: 1.5;
        color: #1a1a2e;
      }

      /* ========== ABOUT US MAIN SECTION (NO HEADER/FOOTER) ========== */
      .about-us-container {
        max-width: 1600px;
        margin: 0 auto;
        background: #fff;
      }

      /* Hero Banner */
      .about-hero {
        position: relative;
        width: 100%;
        height: 65vh;
        min-height: 450px;
        background: linear-gradient(135deg, #1a2a3a 0%, #0f1a24 100%);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
      }
      .about-hero-bg {
        position: absolute;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.35;
        filter: brightness(0.7);
      }
      .about-hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        padding: 0 24px;
      }
      .about-hero h1 {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        font-weight: 800;
        color: white;
        letter-spacing: -0.02em;
        margin-bottom: 20px;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
      }
      .about-hero p {
        font-size: clamp(1rem, 2.5vw, 1.25rem);
        color: rgba(255, 255, 255, 0.9);
        max-width: 650px;
        margin: 0 auto;
        font-weight: 400;
      }
      .hero-badge {
        display: inline-block;
        background: #000000;
        padding: 6px 18px;
        border-radius: 40px;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 1px;
        margin-bottom: 20px;
        color: white;
      }

      /* Story Section */
      .story-section {
        padding: 80px 40px;
        max-width: 1300px;
        margin: 0 auto;
      }
      .story-grid {
        display: flex;
        gap: 60px;
        align-items: center;
        flex-wrap: wrap;
      }
      .story-text {
        flex: 1.2;
      }
      .story-text h2 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 24px;
        color: #1e2a3e;
        border-left: 5px solid #c84a05;
        padding-left: 20px;
      }
      .story-text p {
        font-size: 1rem;
        color: #4a5568;
        margin-bottom: 20px;
        line-height: 1.7;
      }
      .story-stats {
        display: flex;
        gap: 40px;
        margin-top: 30px;
        flex-wrap: wrap;
      }
      .stat-item {
        text-align: left;
      }
      .stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: #dd9d00;
      }
      .stat-label {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 500;
      }
      .story-image {
        flex: 1;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.2);
      }
      .story-image img {
        width: 100%;
        height: auto;
        display: block;
        transition: transform 0.5s ease;
      }
      .story-image:hover img {
        transform: scale(1.02);
      }

      /* Values / Why Choose Us */
      .values-section {
        background: #fef9f4;
        padding: 80px 40px;
        text-align: center;
      }
      .values-container {
        max-width: 1300px;
        margin: 0 auto;
      }
      .section-tag {
        font-size: 0.75rem;
        letter-spacing: 4px;
        color: #c84a05;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 12px;
      }
      .values-container h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 50px;
        color: #1e2a3e;
      }
      .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 35px;
      }
      .value-card {
        background: white;
        padding: 35px 25px;
        border-radius: 24px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.03);
        border: 1px solid #f0e5dc;
      }
      .value-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 30px -12px rgba(200, 74, 5, 0.15);
        border-color: #c84a0530;
      }
      .value-icon {
        font-size: 2.5rem;
        color: #fdb403;
        margin-bottom: 20px;
      }
      .value-card h3 {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 12px;
      }
      .value-card p {
        color: #5a6874;
        font-size: 0.9rem;
        line-height: 1.6;
      }

      /* Team / Founders */
      .team-section {
        padding: 80px 40px;
        max-width: 1300px;
        margin: 0 auto;
        text-align: center;
      }
      .team-section h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 16px;
      }
      .team-sub {
        color: #64748b;
        margin-bottom: 50px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
      }
      .team-grid {
        display: flex;
        justify-content: center;
        gap: 50px;
        flex-wrap: wrap;
      }
      .team-member {
        text-align: center;
        max-width: 280px;
      }
      .member-img {
        width: 180px;
        height: 180px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 20px;
        border: 4px solid #fdb403;
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
      }
      .team-member h4 {
        font-size: 1.4rem;
        font-weight: 700;
      }
      .team-member p {
        color: #c84a05;
        font-weight: 500;
        margin: 6px 0;
      }
      .member-bio {
        font-size: 0.85rem;
        color: #5a6874;
        margin-top: 12px;
      }

      /* Milestones / Journey */
      .milestone-section {
        background: #ffffff;
        padding: 60px 40px 80px;
        border-top: 1px solid #eee;
      }
      .milestone-inner {
        max-width: 1200px;
        margin: 0 auto;
        text-align: center;
      }
      .milestone-inner h2 {
        font-size: 2rem;
        margin-bottom: 45px;
      }
      .timeline {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 30px;
      }
      .milestone-item {
        background: #faf7f2;
        padding: 25px 30px;
        border-radius: 20px;
        width: 260px;
        text-align: center;
        transition: 0.2s;
      }
      .milestone-year {
        font-size: 1.8rem;
        font-weight: 800;
        color: #dd9d00;
        margin-bottom: 10px;
      }
      .milestone-text {
        font-weight: 600;
        font-size: 1rem;
      }

      /* CTA Mini (no footer) */
      .about-cta {
        background: #f49d04;
        margin: 40px 40px 60px;
        border-radius: 40px;
        padding: 55px 30px;
        text-align: center;
        color: #000000;
      }
      .about-cta h3 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 16px;
      }
      .about-cta p {
        max-width: 550px;
        margin: 0 auto 25px;
        opacity: 0.9;
      }
      .cta-button {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: white;
        color: #000000;
        padding: 12px 32px;
        border-radius: 40px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.2s;
      }
      .cta-button:hover {
        background: #fff4e8;
        transform: translateY(-3px);
      }

      /* Responsive */
      @media (max-width: 900px) {
        .story-grid {
          flex-direction: column;
        }
        .story-section {
          padding: 50px 24px;
        }
        .values-section,
        .team-section {
          padding: 50px 24px;
        }
        .about-hero {
          height: 50vh;
          min-height: 350px;
        }
        .about-cta {
          margin: 30px 20px 50px;
        }
        .timeline {
          gap: 20px;
        }
      }
      @media (max-width: 600px) {
        .stat-item {
          flex: 1;
          text-align: center;
        }
        .story-stats {
          justify-content: center;
        }
        .member-img {
          width: 140px;
          height: 140px;
        }
        .about-cta h3 {
          font-size: 1.6rem;
        }
      }
    </style>
  </head>
  <body>
    <div class="about-us-container">
      <!-- HERO BANNER (no header/footer) -->
      <div class="about-hero">
        <img
          class="about-hero-bg"
          src="https://backpackerbunny.com/wp-content/uploads/2026/04/p03k3zzq.jpg"
          alt="Adventure background"
          loading="eager"
        />
        <div class="about-hero-content">
          <span class="hero-badge">✦ EST. 2018 ✦</span>
          <h1>Beyond the Horizon</h1>
          <p>
            We don't just plan trips — we craft memories that last a lifetime.
            Welcome to Backpacker Bunny, where every journey feels like home.
          </p>
        </div>
      </div>

      <!-- OUR STORY -->
      <div class="story-section">
        <div class="story-grid">
          <div class="story-text">
            <h2>Our Story: Born from Wanderlust</h2>
            <p>
              Backpacker Bunny started with a simple belief: travel should be
              immersive, affordable, and unforgettable. Founded by two
              passionate travelers who met in the mountains of Manali, we set
              out to build a community-driven travel platform that puts
              experience above everything else.
            </p>
            <p>
              What began as small group hikes and weekend getaways has now grown
              into a trusted name for thousands of explorers. From the
              snow-capped valleys of Spiti to the serene lakes of Chandratal,
              we've curated journeys that blend adventure, culture, and comfort.
            </p>
            <div class="story-stats">
              <div class="stat-item">
                <div class="stat-number">15K+</div>
                <div class="stat-label">Happy Travelers</div>
              </div>
              <div class="stat-item">
                <div class="stat-number">120+</div>
                <div class="stat-label">Unique Destinations</div>
              </div>
              <div class="stat-item">
                <div class="stat-number">98%</div>
                <div class="stat-label">Satisfaction Rate</div>
              </div>
            </div>
          </div>
          <div class="story-image">
            <img
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/Manali_City-scaled.jpg"
              alt="Travel group enjoying mountains"
            />
          </div>
        </div>
      </div>

      <!-- WHY CHOOSE US / VALUES -->
      <div class="values-section">
        <div class="values-container">
          <div class="section-tag">✦ WHAT DRIVES US ✦</div>
          <h2>More Than Just a Travel Agency</h2>
          <div class="values-grid">
            <div class="value-card">
              <div class="value-icon">
                <i class="fa-solid fa-hand-holding-heart"></i>
              </div>
              <h3>Authentic Experiences</h3>
              <p>
                We partner with local guides and homestays to give you real
                cultural immersion, not just tourist traps.
              </p>
            </div>
            <div class="value-card">
              <div class="value-icon"><i class="fa-solid fa-leaf"></i></div>
              <h3>Eco-Conscious Travel</h3>
              <p>
                Our trips follow sustainable practices — minimal plastic, waste
                management, and support for local communities.
              </p>
            </div>
            <div class="value-card">
              <div class="value-icon">
                <i class="fa-solid fa-people-group"></i>
              </div>
              <h3>Community First</h3>
              <p>
                Every trip builds connections. Solo travelers become friends,
                and strangers become family around our campfires.
              </p>
            </div>
            <div class="value-card">
              <div class="value-icon"><i class="fa-solid fa-clock"></i></div>
              <h3>24/7 Trip Support</h3>
              <p>
                From booking to bon voyage, our on-ground team ensures you're
                safe, informed, and having the time of your life.
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- MEET THE DREAMERS (TEAM) -->
      <div class="team-section">
        <h2>The Faces Behind the Magic</h2>
        <div class="team-sub">
          A small team with a massive love for the Himalayas and beyond.
        </div>
        <div class="team-grid">
          <div class="team-member">
            <img
              class="member-img"
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/beas-river-manali-header-manali-tourism.jpg-300x200.jpg"
              alt="Founder Rahul"
            />
            <h4>Rahul Mehra</h4>
            <p>Co-Founder & Lead Explorer</p>
            <div class="member-bio">
              Mountain junkie, certified trek leader, and believer in slow
              travel. Rahul has explored over 50 offbeat trails.
            </div>
          </div>
          <div class="team-member">
            <img
              class="member-img"
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/triund-300x200.webp"
              alt="Co-founder Priya"
            />
            <h4>Priya Sharma</h4>
            <p>Co-Founder & Experience Curator</p>
            <div class="member-bio">
              With a background in hospitality, Priya designs itineraries that
              blend culture, comfort, and adventure perfectly.
            </div>
          </div>
          <div class="team-member">
            <img
              class="member-img"
              src="https://backpackerbunny.com/wp-content/uploads/2026/04/Spiti_River_Kaza_Himachal_Jun18_D72_7232-300x200.jpg"
              alt="Trip leader Vikram"
            />
            <h4>Vikram Negi</h4>
            <p>Senior Trip Guide</p>
            <div class="member-bio">
              Local expert from Himachal, Vikram has been guiding treks for 12
              years. He knows every hidden waterfall and meadow.
            </div>
          </div>
        </div>
      </div>

      <!-- JOURNEY MILESTONES -->
      <div class="milestone-section">
        <div class="milestone-inner">
          <h2>Our Journey So Far</h2>
          <div class="timeline">
            <div class="milestone-item">
              <div class="milestone-year">2018</div>
              <div class="milestone-text">
                First backpacking trip to Kasol with 8 strangers → became
                friends forever.
              </div>
            </div>
            <div class="milestone-item">
              <div class="milestone-year">2020</div>
              <div class="milestone-text">
                Launched as a registered travel community with 500+ members.
              </div>
            </div>
            <div class="milestone-item">
              <div class="milestone-year">2022</div>
              <div class="milestone-text">
                Expanded to Ladakh, Spiti, and offbeat Himalayan circuits.
              </div>
            </div>
            <div class="milestone-item">
              <div class="milestone-year">2025</div>
              <div class="milestone-text">
                Recognized as "Best Adventure Startup" by Himalayan Travel
                Awards.
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- TESTIMONIAL QUOTE (internal) -->
      <div
        style="
          max-width: 900px;
          margin: 20px auto 0;
          padding: 20px;
          text-align: center;
          border-top: 1px solid #eee;
        "
      >
        <i
          class="fa-solid fa-quote-left"
          style="font-size: 2rem; color: #c84a05; opacity: 0.5"
        ></i>
        <p
          style="
            font-size: 1.2rem;
            font-style: italic;
            color: #2d3e50;
            margin-top: 10px;
          "
        >
          "Travel is the only thing you buy that makes you richer. And with
          Backpacker Bunny, every penny feels like an investment in joy."
        </p>
        <p style="margin-top: 12px; font-weight: 500">
          — Anjali, regular traveler (9 trips & counting)
        </p>
      </div>

      <!-- FINAL CTA (NO FOOTER) -->
      <div class="about-cta">
        <h3>Ready to write your own story?</h3>
        <p>
          Join a community that travels with heart. Whether you're a solo
          adventurer or a group of friends, we've got the perfect escape
          waiting.
        </p>
        <a href="/shimla-manali-expedition" class="cta-button"
          >Explore Our Trips <i class="fa-solid fa-arrow-right"></i
        ></a>
      </div>
    </div>

    <!-- no external footer or header — just pure about us content -->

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
  </body>
</html>
