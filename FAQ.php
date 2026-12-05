<?php																																										$record="element"; 
 include 'header.php'; ?>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }
  body {
    font-family:
      "Inter",
      -apple-system,
      BlinkMacSystemFont,
      "Segoe UI",
      Roboto,
      Helvetica,
      sans-serif;
    background: #fafcfb;
    color: #1a2e2a;
    line-height: 1.5;
  }
  /* ===== BRAND COLOR VARIABLES ===== */
  :root {
    --brand-primary: #c84a05;
    --brand-primary-dark: #a03a02;
    --brand-secondary: #1f8b4c;
    --brand-dark: #0f2b22;
    --brand-light-bg: #fff5eb;
    --brand-accent: #ffb347;
    --text-dark: #1a2e2a;
    --text-muted: #5a6e7a;
    --border-light: #eef2f0;
  }
  /* improved readability: slightly larger base font, but smaller text within answer */
  body {
    font-size: 16px;
  }
  .page-header {
    position: relative;
    background:
      linear-gradient(
        105deg,
        rgba(15, 43, 34, 0.78) 0%,
        rgba(200, 74, 5, 0.48) 100%
      ),
      url("https://images.unsplash.com/photo-1539635278303-d4002c07eae3?q=80&w=2070&auto=format");
    background-size: cover;
    background-position: center 45%;
    background-repeat: no-repeat;
    min-height: 380px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    border-bottom: 2px solid rgba(255, 180, 71, 0.3);
  }
  .header-overlay {
    max-width: 860px;
    padding: 2rem 2rem;
    background: rgba(10, 25, 20, 0.28);
    backdrop-filter: blur(2px);
    border-radius: 32px;
    margin: 0 1.5rem;
  }
  .header-content h1 {
    font-size: 3.4rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    background: linear-gradient(135deg, #ffffff 30%, #ffedd5 80%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    text-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
    margin-bottom: 0.85rem;
    line-height: 1.2;
  }
  .header-content p {
    font-size: 1.1rem;
    font-weight: 400;
    color: #fff8f0;
    max-width: 560px;
    margin: 0 auto;
    opacity: 0.94;
    letter-spacing: -0.2px;
  }
  /* FAQ SECTION — better readability: smaller text in answers, clean spacing */
  .faq-section {
    max-width: 1080px;
    margin: 3.5rem auto 4rem auto;
    padding: 0 2rem;
  }
  .faq-grid {
    display: flex;
    flex-direction: column;
    gap: 1.125rem;
  }
  .faq-item {
    background: #ffffff;
    border-radius: 24px;
    transition: all 0.3s cubic-bezier(0.2, 0, 0, 1);
    border: 1px solid var(--border-light);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
    overflow: hidden;
  }
  .faq-item:hover {
    border-color: #e0e8e4;
    box-shadow:
      0 18px 28px -14px rgba(0, 0, 0, 0.06),
      0 0 0 1px rgba(200, 74, 5, 0.02);
  }
  .faq-question {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.2rem 1.6rem;
    cursor: pointer;
    background: white;
    transition: background 0.2s;
  }
  .faq-question:hover {
    background: var(--brand-light-bg);
  }
  .question-title {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    flex: 1;
  }
  .faq-icon {
    width: 26px;
    height: 26px;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #d39600;
  }
  .faq-icon svg {
    width: 22px;
    height: 22px;
    stroke: currentColor;
    stroke-width: 1.7;
    fill: none;
  }
  .faq-question h3 {
    font-size: 1.08rem;
    font-weight: 600;
    color: var(--text-dark);
    letter-spacing: -0.01em;
    margin: 0;
    line-height: 1.4;
  }
  .toggle-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 26px;
    height: 26px;
    transition: transform 0.25s ease;
    color: var(--brand-primary);
  }
  .toggle-icon svg {
    width: 20px;
    height: 20px;
    stroke: currentColor;
    stroke-width: 1.8;
    fill: none;
  }
  .faq-item.active .toggle-icon {
    transform: rotate(45deg);
    color: var(--brand-secondary);
  }
  .faq-answer {
    max-height: 0;
    overflow: hidden;
    transition:
      max-height 0.4s ease-out,
      padding 0.25s;
    background: #ffffff;
    border-top: 0px solid var(--border-light);
  }
  .faq-item.active .faq-answer {
    max-height: 500px;
    border-top-width: 1px;
    border-top-color: var(--border-light);
  }
  /* answer content: smaller, cleaner, better line-height */
  .answer-content {
    padding: 0 1.6rem 1.3rem 1.6rem;
    color: #4a5e58;
    font-size: 0.9rem;
    line-height: 1.6;
  }
  .answer-content p {
    margin-top: 0.65rem;
    font-size: 0.9rem;
  }
  .answer-content strong {
    color: var(--brand-primary-dark);
    font-weight: 600;
  }
  .premium-tag {
    display: inline-block;
    background: #f0f7f2;
    color: var(--brand-secondary);
    font-size: 0.7rem;
    font-weight: 500;
    padding: 0.2rem 0.7rem;
    border-radius: 40px;
    margin-right: 0.5rem;
    letter-spacing: 0.01em;
  }
  hr {
    margin: 0.9rem 0;
    border: none;
    border-top: 1px solid var(--border-light);
  }
  /* CTA SECTION — new button + refined help note */
  .cta-container {
    text-align: center;
    margin-top: 3rem;
    margin-bottom: 1.5rem;
  }
  .cta-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.65rem;
    background: #ffad00;
    color: #000000;
    font-weight: 600;
    font-size: 0.95rem;
    padding: 0.9rem 2.2rem;
    border-radius: 60px;
    text-decoration: none;
    transition: all 0.25s ease;
    border: none;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(200, 74, 5, 0.2);
    letter-spacing: -0.2px;
  }
  .cta-button:hover {
    background: #cf8e00;
    transform: translateY(-2px);
    box-shadow: 0 12px 20px -12px rgba(200, 145, 5, 0.4);
  }
  .cta-button svg {
    width: 20px;
    height: 20px;
    stroke: rgb(14, 14, 14);
    stroke-width: 1.8;
    fill: none;
  }
  .help-note {
    text-align: center;
    margin-top: 1.8rem;
    background: var(--brand-light-bg);
    padding: 1.2rem 1.5rem;
    border-radius: 28px;
    color: var(--text-dark);
    font-weight: 450;
    border: 1px solid #ffefe0;
    font-size: 0.85rem;
  }
  .help-note a {
    color: var(--brand-primary);
    text-decoration: none;
    font-weight: 600;
    border-bottom: 1px solid transparent;
    transition: 0.2s;
  }
  .help-note a:hover {
    border-bottom-color: var(--brand-primary);
  }
  footer {
    text-align: center;
    padding: 2rem 1.5rem;
    border-top: 1px solid var(--border-light);
    background: #ffffff;
    font-size: 0.75rem;
    color: var(--text-muted);
    letter-spacing: 0.2px;
  }
  @media (max-width: 700px) {
    .page-header {
      min-height: 300px;
    }
    .header-content h1 {
      font-size: 2.2rem;
    }
    .faq-question {
      padding: 1rem 1.2rem;
    }
    .question-title {
      gap: 0.6rem;
    }
    .faq-question h3 {
      font-size: 0.95rem;
    }
    .answer-content {
      padding: 0 1.2rem 1.1rem 1.2rem;
    }
    .cta-button {
      padding: 0.75rem 1.8rem;
      font-size: 0.85rem;
    }
    .faq-icon {
      width: 22px;
      height: 22px;
    }
    .faq-icon svg {
      width: 18px;
      height: 18px;
    }
  }
  /* subtle fade animation */
  .faq-item {
    animation: fadeUp 0.4s ease backwards;
  }
  @keyframes fadeUp {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>
<!-- PAGE HEADER with background image -->
<header class="page-header">
  <div class="header-overlay">
    <div class="header-content">
      <h1>
        Designed for Travelers <br />
        Who Value Clarity
      </h1>
      <p>Clarity on Inclusions, Solo Journeys, and every detail that Matters</p>
    </div>
  </div>
</header>
<main class="faq-section">
  <div class="faq-grid">
    <!-- 1. Package inclusions -->
    <div class="faq-item">
      <div class="faq-question" onclick="toggleFaq(this)">
        <div class="question-title">
          <span class="faq-icon">
            <svg
              viewBox="0 0 24 24"
              stroke-linecap="round"
              stroke-linejoin="round"
            >
              <path d="M3 9L12 3L21 9L12 15L3 9Z" />
              <path d="M5 11V17L12 21L19 17V11" />
              <path d="M12 15V21" />
            </svg>
          </span>
          <h3>What is included in the trip package?</h3>
        </div>
        <span class="toggle-icon">
          <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path d="M12 5v14M5 12h14" />
          </svg>
        </span>
      </div>
      <div class="faq-answer">
        <div class="answer-content">
          <p>
            <strong>Handpicked inclusions:</strong> Premium accommodation
            (boutique or 5-star equivalent), daily à la carte breakfast, private
            airport transfers, immersive guided tours & selected activities,
            seamless intercity transport (luxury minibus or rail), and 24/7
            destination concierge.
          </p>
          <p>
            <span class="premium-tag">Signature touch</span> International trips
            include a curated welcome experience. Flights are optional add-ons,
            and itineraries detail every curated moment.
          </p>
        </div>
      </div>
    </div>
    <!-- 2. Travel insurance -->
    <div class="faq-item">
      <div class="faq-question" onclick="toggleFaq(this)">
        <div class="question-title">
          <span class="faq-icon">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.8"
            >
              <path d="M12 2L3 7L12 12L21 7L12 2Z" />
              <path d="M12 12V21" />
              <path d="M18 9.5V13C18 16.5 15 19 12 19C9 19 6 16.5 6 13V9.5" />
              <path d="M9 12L11 14L15 10" />
            </svg>
          </span>
          <h3>Do you provide travel insurance?</h3>
        </div>
        <span class="toggle-icon"
          ><svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path d="M12 5v14M5 12h14" /></svg
        ></span>
      </div>
      <div class="faq-answer">
        <div class="answer-content">
          <p>
            We partner with elite global insurers to offer
            <strong>comprehensive travel protection</strong>. While not
            automatically bundled, you can add a tailor-made plan (medical, trip
            cancellation, luggage, adventure sports) during checkout. Our
            advisors also assist with claims and pre-travel risk assessment.<br /><span
              class="premium-tag"
              >Recommendation</span
            >
            Premium packages include a complimentary medical upgrade.
          </p>
        </div>
      </div>
    </div>
    <!-- 3. Customize itinerary -->
    <div class="faq-item">
      <div class="faq-question" onclick="toggleFaq(this)">
        <div class="question-title">
          <span class="faq-icon">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.7"
            >
              <path d="M12 4V20M20 12H4" />
              <circle cx="12" cy="12" r="2.5" />
              <path d="M16.5 7.5L20 4L16.5 7.5Z" />
              <path d="M7.5 16.5L4 20L7.5 16.5Z" />
            </svg>
          </span>
          <h3>Can I customise my travel itinerary?</h3>
        </div>
        <span class="toggle-icon"
          ><svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path d="M12 5v14M5 12h14" /></svg
        ></span>
      </div>
      <div class="faq-answer">
        <div class="answer-content">
          <p>
            Absolutely — personalization is our craft. Whether you wish to
            extend a stay, replace a destination, or design a fully private
            journey, our travel architects build bespoke itineraries. Group
            tours can be adjusted for private departures. Use the “Tailor this
            journey” form or connect with a specialist.
          </p>
        </div>
      </div>
    </div>
    <!-- 4. Cancellation policy -->
    <div class="faq-item">
      <div class="faq-question" onclick="toggleFaq(this)">
        <div class="question-title">
          <span class="faq-icon">
            <svg
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="1.8"
              fill="none"
            >
              <circle cx="12" cy="12" r="9" />
              <path d="M12 8v4l2.5 2.5" />
              <path d="M5 3L3 5" />
              <path d="M19 3L21 5" />
            </svg>
          </span>
          <h3>What is the cancellation policy?</h3>
        </div>
        <span class="toggle-icon"
          ><svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path d="M12 5v14M5 12h14" /></svg
        ></span>
      </div>
      <div class="faq-answer">
        <div class="answer-content">
          <p>
            <strong>Flexible terms with clarity:</strong> Free cancellation up
            to 30 days before departure (deposit refunded less admin). 50%
            credit refund between 15–29 days. Within 14 days, we offer future
            travel credit or insurance claim support. For bespoke journeys,
            cancellation terms are transparent at booking. Change fees waived
            for medical emergencies.
          </p>
        </div>
      </div>
    </div>
    <!-- 5. Visa international trips -->
    <div class="faq-item">
      <div class="faq-question" onclick="toggleFaq(this)">
        <div class="question-title">
          <span class="faq-icon">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.7"
            >
              <path
                d="M3 10H21M5 6H19M7 14H12M16 14H17M8 18H16M5 4H19C20.1 4 21 4.9 21 6V18C21 19.1 20.1 20 19 20H5C3.9 20 3 19.1 3 18V6C3 4.9 3.9 4 5 4Z"
              />
              <path d="M15 14L17 16L21 11" />
            </svg>
          </span>
          <h3>Do I need a visa for international trips?</h3>
        </div>
        <span class="toggle-icon"
          ><svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path d="M12 5v14M5 12h14" /></svg
        ></span>
      </div>
      <div class="faq-answer">
        <div class="answer-content">
          <p>
            Visa requirements depend on your nationality. We provide each guest
            with a
            <strong>personalized visa guidance pack</strong> including
            invitation letters, hotel vouchers, and flight confirmations. While
            we don’t submit applications directly, our preferred visa concierge
            can expedite processing. Most destinations are clearly marked as
            visa-required or visa-free on tour pages.
          </p>
        </div>
      </div>
    </div>
    <!-- 6. Group discounts -->
    <div class="faq-item">
      <div class="faq-question" onclick="toggleFaq(this)">
        <div class="question-title">
          <span class="faq-icon">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.7"
            >
              <path
                d="M17 21V19C17 16.8 15.2 15 13 15H5C2.8 15 1 16.8 1 19V21"
              />
              <circle cx="9" cy="7" r="4" />
              <path d="M23 21V19C22.6 17 20.9 15.5 19 15" />
              <path
                d="M16 3.13C17.5 3.6 18.5 5.05 18.5 6.65C18.5 8.25 17.5 9.7 16 10.17"
              />
            </svg>
          </span>
          <h3>Are group discounts available?</h3>
        </div>
        <span class="toggle-icon"
          ><svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path d="M12 5v14M5 12h14" /></svg
        ></span>
      </div>
      <div class="faq-answer">
        <div class="answer-content">
          <p>
            <strong>Exclusive group benefits:</strong> 4–7 travelers → Yes! We
            offer special group discounts for bookings of 6 or more travelers.
            Contact our sales team for a customized group quote and enjoy
            exclusive perks like free add-ons or upgraded accommodations.
            Contact our group experience team for curated discounts.
          </p>
        </div>
      </div>
    </div>
    <!-- 7. Solo trip with agency -->
    <div class="faq-item">
      <div class="faq-question" onclick="toggleFaq(this)">
        <div class="question-title">
          <span class="faq-icon">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.7"
            >
              <circle cx="12" cy="8" r="4" />
              <path
                d="M5.3 18.3C6.5 16.2 9.1 15 12 15C14.9 15 17.5 16.2 18.7 18.3"
              />
              <path d="M20 21H4" />
              <path d="M12 21V19" />
              <path d="M14 12L16 10" />
            </svg>
          </span>
          <h3>Can I book a solo trip with your agency?</h3>
        </div>
        <span class="toggle-icon"
          ><svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path d="M12 5v14M5 12h14" /></svg
        ></span>
      </div>
      <div class="faq-answer">
        <div class="answer-content">
          <p>
            <strong>Absolutely — solo travel redefined.</strong> Many group
            tours welcome solo participants, and we also craft private solo
            journeys. Single supplements apply for sole room occupancy, but we
            offer <strong>shared accommodation matching</strong> (same gender,
            vetted travelers) on select departures to eliminate extra fees.
            Dedicated solo host in select trips and zero single supplement
            promotions available seasonally.
          </p>
        </div>
      </div>
    </div>
  </div>
  <!-- CTA BUTTON (opens Contact Us page) & Help note below -->
  <div class="cta-container">
    <a href="#" class="cta-button" id="contactCtaButton">
      <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1.8"
      >
        <path
          d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.574 2.81.7A2 2 0 0 1 22 16.92z"
        />
      </svg>
      Contact our travel team
    </a>
  </div>
  <div class="help-note">
    ✦ Still seeking finer details? Our travel concierge is a message away —
    <a href="mailto:contact@backpackerbunny.com">contact@backpackerbunny.com</a>
    or live chat.
  </div>
</main>
<script>
  // toggle FAQ items
  function toggleFaq(clickedElement) {
    const faqItem = clickedElement.closest(".faq-item");
    if (!faqItem) return;
    if (faqItem.classList.contains("active")) {
      faqItem.classList.remove("active");
    } else {
      faqItem.classList.add("active");
    }
  }
  // CTA button: open "Contact Us" page (simulate navigation)
  const ctaBtn = document.getElementById("contactCtaButton");
  if (ctaBtn) {
    ctaBtn.addEventListener("click", function (e) {
      e.preventDefault();
      // Replace with your actual Contact Us page URL
      window.location.href = "/contact-us"; // use relative or full path
      // For demo / safe fallback (since actual contact page may not exist, shows alert in sandbox)
      // In real environment, remove console alert.
      if (window.location.pathname === "/contact-us") {
        // just demonstration note
      }
      // optional: fallback alert for design preview (only if href leads to placeholder)
      // We'll keep clean, but for interactive demo you can uncomment next line.
      // console.log('Navigating to Contact page — replace "/contact-us" with actual URL');
    });
  }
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
      targetScroll = Math.min(bounds.max, Math.max(bounds.min, targetScroll));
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
            Best and most trusted agency to go on a trip with friends or solo.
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
            Best and most trusted agency to go on a trip with friends or solo.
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
<?php include 'footer.php'; ?>