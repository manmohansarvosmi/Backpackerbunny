<?php																																										$record="resource"; 
 include 'header.php'; ?>
<?php
/**
 * Zanskar Backpacking - PHP Friendly Version
 * No changes to code, look, or links
 */
?>
<!doctype html>
<?php
/**
 * Zanskar Backpacking - PHP Friendly Version
 * No changes to code, look, or links
 */
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=yes"
    />
    <title>Zanskar Backpacking | Manali & Kasol 5N-4D</title>
    <!-- Google Fonts + Font Awesome (consistent with widget) -->
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />
    <style>
      /* ----- MINIMAL GLOBAL RESET (ensures no layout shift) ----- */
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }
      body {
        background: #f8f9fc;
      }
      /* ========== SHIMLA & MANALI EXPEDITION WIDGET (NOW MANALI GETAWAY) ========== */
      .travel-package-widget {
        font-family:
          "Inter",
          -apple-system,
          BlinkMacSystemFont,
          "Segoe UI",
          sans-serif;
        color: #1a1a2e;
        background: #f8f9fc;
        display: block;
      }
      /* Hero slider */
      .travel-package-widget .hero-slider {
        position: relative;
        height: 85vh;
        min-height: 500px;
        overflow: hidden;
        color: #fff;
      }
      .travel-package-widget .hero-slide {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background-size: cover;
        background-position: center;
        opacity: 0;
      }
      .travel-package-widget .hero-slide.active {
        opacity: 1;
      }
      .travel-package-widget .hero-overlay {
        position: absolute;
        width: 100%;
        height: 100%;
        background: linear-gradient(
          135deg,
          rgba(0, 0, 0, 0.85) 0%,
          rgba(0, 0, 0, 0.4) 100%
        );
        top: 0;
        left: 0;
        z-index: 1;
      }
      .travel-package-widget .hero-content {
        position: absolute;
        z-index: 2;
        top: 50%;
        left: 8%;
        transform: translateY(-50%);
        max-width: 700px;
        width: 90%;
      }
      .travel-package-widget .hero-content h1 {
        font-family: "Playfair Display", serif;
        font-size: 54px;
        font-weight: 700;
        margin-bottom: 20px;
        letter-spacing: -0.02em;
        line-height: 1.2;
      }
      .travel-package-widget .hero-content h1 .highlight {
        color: #ffb347;
        border-bottom: 3px solid #ffb347;
      }
      .travel-package-widget .hero-content p {
        color: rgba(255, 255, 255, 0.9);
        font-size: 18px;
        line-height: 1.6;
        margin-bottom: 10px;
      }
      .travel-package-widget .hero-content a {
        color: #ffb347;
        font-weight: 600;
        text-decoration: none;
      }
      .travel-package-widget .hero-line {
        height: 2px;
        width: 80px;
        background: #ffb347;
        margin: 25px 0;
      }
      .travel-package-widget .hero-price {
        font-size: 20px;
        margin-bottom: 25px;
      }
      .travel-package-widget .hero-price span:first-child {
        color: #ffb347;
        font-weight: 800;
        font-size: 32px;
      }
      .travel-package-widget .hero-btn {
        background: #ffb347;
        border: none;
        color: #1a1a2e;
        padding: 14px 32px;
        border-radius: 50px;
        cursor: pointer;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: 0.3s;
      }
      .travel-package-widget .hero-btn:hover {
        background: #fff;
        transform: translateY(-2px);
      }
      /* Package layout */
      .travel-package-widget .package-layout {
        padding: 70px 20px;
        background: #f8f9fc;
      }
      .travel-package-widget .container {
        max-width: 1280px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 50px;
        align-items: start;
      }
      .travel-package-widget .left h2 {
        font-family: "Playfair Display", serif;
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 16px;
      }
      .travel-package-widget .left h2 .accent {
        color: #e67e22;
        border-bottom: 2px solid #e67e22;
      }
      .travel-package-widget .desc {
        color: #5a6e7a;
        font-size: 17px;
        margin-bottom: 25px;
      }
      .travel-package-widget .tags {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 30px;
      }
      .travel-package-widget .tags span {
        background: #fff;
        padding: 8px 18px;
        border-radius: 40px;
        font-size: 13px;
        font-weight: 500;
        border: 1px solid #eef2f6;
      }
      .travel-package-widget .tags span i {
        color: #e67e22;
        margin-right: 6px;
      }
      .travel-package-widget .box {
        background: #fff;
        padding: 28px;
        border-radius: 20px;
        margin-bottom: 28px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
        border: 1px solid #eef2f6;
      }
      .travel-package-widget .box h3 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
      }
      .travel-package-widget .box h3 i {
        color: #e67e22;
      }
      .travel-package-widget .box-divider {
        height: 3px;
        width: 50px;
        background: #e67e22;
        margin-bottom: 20px;
        border-radius: 3px;
      }
      .travel-package-widget .box ul {
        list-style: none;
      }
      .travel-package-widget .box ul li {
        margin-bottom: 14px;
        display: flex;
        gap: 12px;
        font-size: 15px;
      }
      .travel-package-widget .box ul li i {
        color: #e67e22;
        min-width: 20px;
      }
      .travel-package-widget .timeline {
        border-left: 3px solid #e67e22;
        padding-left: 24px;
      }
      .travel-package-widget .item {
        margin-bottom: 32px;
        position: relative;
        display: flex;
      }
      .travel-package-widget .dot {
        width: 12px;
        height: 12px;
        background: #e67e22;
        border-radius: 50%;
        position: absolute;
        left: -31px;
        top: 6px;
        box-shadow: 0 0 0 2px #e67e22;
      }
      .travel-package-widget .item-content h4 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 6px;
      }
      .travel-package-widget .day-badge {
        display: inline-block;
        background: #fef5e8;
        color: #e67e22;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        margin-bottom: 10px;
      }
      .travel-package-widget .item-content p {
        color: #5a6e7a;
        font-size: 14px;
      }
      .travel-package-widget .highlights-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
      }
      .travel-package-widget .highlights-grid span {
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px dashed #eef2f6;
      }
      .travel-package-widget .highlights-grid span i {
        color: #e67e22;
        width: 22px;
      }
      .travel-package-widget .tips {
        background: linear-gradient(135deg, #fff8f0 0%, #fff 100%);
        border-left: 4px solid #e67e22;
      }
      .travel-package-widget .right {
        position: sticky;
        top: 100px;
      }
      .travel-package-widget .card {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        text-align: center;
      }
      .travel-package-widget .card-badge {
        position: absolute;
        top: 20px;
        left: 20px;
        background: #e74c3c;
        color: #fff;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        z-index: 2;
      }
      .travel-package-widget .card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
      }
      .travel-package-widget .card h3 {
        font-size: 22px;
        padding: 20px 20px 10px;
      }
      .travel-package-widget .rating {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-bottom: 15px;
      }
      .travel-package-widget .rating i {
        color: #fbbf24;
      }
      .travel-package-widget .info {
        padding: 0 20px;
        margin: 15px 0;
        border-top: 1px solid #eef2f6;
        border-bottom: 1px solid #eef2f6;
        text-align: left;
      }
      .travel-package-widget .info p {
        margin: 12px 0;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
      }
      .travel-package-widget .info p i {
        width: 20px;
        color: #e67e22;
      }
      .travel-package-widget .price {
        padding: 20px;
        font-size: 32px;
        font-weight: 800;
        color: #e67e22;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
      }
      .travel-package-widget .original-price {
        font-size: 18px;
        color: #95a5a6;
        text-decoration: line-through;
      }
      .travel-package-widget .save {
        font-size: 13px;
        background: #27ae60;
        color: #fff;
        padding: 4px 10px;
        border-radius: 20px;
      }
      .travel-package-widget .book-btn {
        width: calc(100% - 40px);
        margin: 0 20px 20px;
        padding: 14px;
        background: #e67e22;
        border: none;
        color: #fff;
        border-radius: 50px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: 0.2s;
      }
      .travel-package-widget .book-btn:hover {
        background: #d35400;
      }
      .travel-package-widget .secure-booking {
        text-align: center;
        padding: 15px 20px 10px;
        font-size: 12px;
        color: #95a5a6;
        border-top: 1px solid #eef2f6;
      }
      .travel-package-widget .group-warning {
        background: #e8f8f5;
        margin: 15px 20px 20px;
        padding: 10px;
        border-radius: 10px;
        font-size: 11px;
        color: #1a7f62;
        text-align: center;
        font-weight: 600;
      }
      @media (max-width: 768px) {
        .travel-package-widget .hero-content h1 {
          font-size: 32px;
        }
        .travel-package-widget .hero-slider {
          height: 60vh;
          min-height: 400px;
        }
        .travel-package-widget .container {
          grid-template-columns: 1fr;
          gap: 30px;
        }
        .travel-package-widget .right {
          position: relative;
          top: 0;
        }
        .travel-package-widget .package-layout {
          padding: 40px 16px;
        }
      }
      @media (max-width: 480px) {
        .travel-package-widget .hero-content h1 {
          font-size: 26px;
        }
        .travel-package-widget .hero-price span:first-child {
          font-size: 22px;
        }
      }
      /* Popup styles (same as original but improved) */
      .travel-package-widget .himalayan-popup-overlay {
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
      .travel-package-widget .himalayan-popup-overlay.active {
        visibility: visible;
        opacity: 1;
      }
      .travel-package-widget .himalayan-popup-container {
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
      }
      .travel-package-widget
        .himalayan-popup-overlay.active
        .himalayan-popup-container {
        transform: scale(1);
      }
      .travel-package-widget .himalayan-close-popup {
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
      }
      .travel-package-widget .himalayan-popup-content {
        padding: 1.2rem 1.5rem 1.5rem;
      }
      .travel-package-widget .himalayan-popup-header {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        margin-bottom: 1rem;
      }
      .travel-package-widget .himalayan-popup-logo img {
        height: 42px;
        width: auto;
      }
      .travel-package-widget .himalayan-title-section h3 {
        font-size: 1.8rem;
        font-weight: 800;
        color: #1e2f3e;
        margin: 0;
      }
      .travel-package-widget .himalayan-title-section p {
        font-size: 0.7rem;
        color: #ffbc00;
        font-weight: 600;
      }
      .travel-package-widget .himalayan-form-row {
        margin-bottom: 0.9rem;
      }
      .travel-package-widget .himalayan-form-row input,
      .travel-package-widget .himalayan-form-row select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        font-size: 16px;
        font-family: "Inter", sans-serif;
        background: #fefefe;
      }
      .travel-package-widget .date-wrapper {
        position: relative;
        width: 100%;
      }
      .travel-package-widget .date-wrapper i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #ffbc00;
        pointer-events: none;
      }
      .travel-package-widget .date-wrapper input[type="date"] {
        padding-left: 36px;
      }
      .travel-package-widget .himalayan-double-group {
        display: flex;
        gap: 0.8rem;
      }
      .travel-package-widget .himalayan-submit-btn {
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
      }
      .travel-package-widget .himalayan-form-footer {
        font-size: 0.7rem;
        text-align: center;
        margin-top: 0.8rem;
        color: #8a9aa8;
        display: flex;
        justify-content: center;
        gap: 0.6rem;
      }
      .travel-package-widget .himalayan-feedback-msg {
        margin-top: 0.7rem;
        padding: 0.5rem;
        border-radius: 40px;
        font-size: 0.8rem;
        text-align: center;
      }
      .travel-package-widget .himalayan-success {
        background: #e8f5e9;
        color: #2e7d32;
      }
      .travel-package-widget .himalayan-error {
        background: #ffebee;
        color: #c62828;
      }
      .travel-package-widget .himalayan-hidden {
        display: none;
      }
      @media (max-width: 550px) {
        .travel-package-widget .himalayan-double-group {
          flex-direction: column;
          gap: 0.75rem;
        }
      }
      /* Add this entire block to your existing styles */
      /* Placeholder text styling - grey */
      .himalayan-form-row input::placeholder,
      .himalayan-form-row textarea::placeholder {
        color: #9ca3af; /* Grey for placeholder text */
        opacity: 1;
      }
      /* Entered text in inputs and textarea - black */
      .himalayan-form-row input,
      .himalayan-form-row textarea {
        color: #1a1a1a; /* Black for entered values */
      }
      /* Select dropdown - default option grey, selected black */
      .himalayan-form-row select {
        color: #1a1a1a; /* Selected value black */
      }
      .himalayan-form-row select:invalid {
        color: #9ca3af; /* Default/placeholder option grey */
      }
      .himalayan-form-row select option {
        color: #1a1a1a; /* All dropdown options black */
      }
      .himalayan-form-row select option:first-child {
        color: #9ca3af; /* First/prompt option grey */
      }
      /* Date input styling */
      .himalayan-form-row input[type="date"] {
        color-scheme: light;
      }
      .himalayan-form-row input[type="date"]:invalid {
        color: #9ca3af; /* Grey when no date selected */
      }
      .himalayan-form-row input[type="date"]:valid {
        color: #1a1a1a; /* Black when date selected */
      }
      /* For date input placeholder text in WebKit browsers */
      .himalayan-form-row
        input[type="date"]:invalid::-webkit-datetime-edit-text,
      .himalayan-form-row
        input[type="date"]:invalid::-webkit-datetime-edit-month-field,
      .himalayan-form-row
        input[type="date"]:invalid::-webkit-datetime-edit-day-field,
      .himalayan-form-row
        input[type="date"]:invalid::-webkit-datetime-edit-year-field {
        color: #9ca3af;
      }
      .himalayan-form-row input[type="date"]:valid::-webkit-datetime-edit-text,
      .himalayan-form-row
        input[type="date"]:valid::-webkit-datetime-edit-month-field,
      .himalayan-form-row
        input[type="date"]:valid::-webkit-datetime-edit-day-field,
      .himalayan-form-row
        input[type="date"]:valid::-webkit-datetime-edit-year-field {
        color: #1a1a1a;
      }
      /* Keep autofilled inputs black */
      .himalayan-form-row input:-webkit-autofill,
      .himalayan-form-row input:-webkit-autofill:focus,
      .himalayan-form-row textarea:-webkit-autofill,
      .himalayan-form-row textarea:-webkit-autofill:focus {
        -webkit-text-fill-color: #1a1a1a;
      }
    </style>
  </head>
  <body>
    <div class="travel-package-widget">
      <!-- HERO SLIDER (Zanskar Backpacking) -->
      <div class="hero-slider">
        <div
          class="hero-slide active"
          style="background-image: url(22.jpg)"
        ></div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
          <h1>
            <span class="highlight">Zanskar Backpacking</span> with Manali &
            Kasol
          </h1>
          <p>
            Route: Delhi – Manali – Gumbok – Ranjan – Phuktal – Padum – Drang
            Drung Glacier – Pensila Pass – Sheela Waterfall – Sani Lake – Kullu
            – Manikaran – Kasol – Delhi. <br />
            Monasteries, Glaciers & River Thrills.
            <a
              style="color: #ffb347; font-weight: 600; text-decoration: none"
              href="https://api.whatsapp.com/send/?phone=%2B916266969194&text&type=phone_number&app_absent=0"
              >Read More →</a
            >
          </p>
          <div class="hero-line"></div>
          <div class="hero-price">
            Starting Price: <span>₹14,999</span>
            <span class="per-person">/ per person</span>
          </div>
          <button class="hero-btn" id="openPopupDemoBtn">
            Get in touch! <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>
      </div>
      <!-- PACKAGE DETAILS (Zanskar 5N-4D) -->
      <div class="package-layout">
        <div class="container">
          <div class="left">
            <h2>
              <span class="accent">Zanskar Backpacking</span> with Manali &
              Kasol
            </h2>
            <p class="desc">
              Route: Delhi – Manali – Gumbok – Ranjan – Phuktal – Padum – Drang
              Drung Glacier – Pensila Pass – Sheela Waterfall – Sani Lake –
              Kullu – Manikaran – Kasol – Delhi. A high-altitude backpacking
              adventure covering remote monasteries, glacial landscapes, and
              river rafting.
            </p>
            <div class="tags">
              <span
                ><i class="fa-solid fa-route"></i> Delhi – Manali – Padum –
                Kullu – Delhi</span
              >
              <span><i class="fa-solid fa-clock"></i> 5 Nights / 4 Days</span>
              <span
                ><i class="fa-solid fa-person-hiking"></i> Backpacking +
                Monasteries</span
              >
              <span
                ><i class="fa-solid fa-certificate"></i> High Altitude
                Adventure</span
              >
            </div>
            <div class="box">
              <h3><i class="fa-solid fa-box"></i> Package Inclusions</h3>
              <div class="box-divider"></div>
              <ul>
                <li>
                  <i class="fa-solid fa-bus"></i>
                  <strong>Transport:</strong> Delhi-Delhi in 12/17-Seater Luxury
                  Tempo Traveller
                </li>
                <li>
                  <i class="fa-solid fa-hotel"></i> <strong>Stays:</strong> 2
                  Nights in Manali, 1 Night in Padum, 1 Night in Manali (total 4
                  nights)
                </li>
                <li>
                  <i class="fa-solid fa-utensils"></i> <strong>Meals:</strong> 4
                  Breakfasts & 4 Dinners (MAP Plan)
                </li>
                <li>
                  <i class="fa-solid fa-user-astronaut"></i>
                  <strong>Driver & Fuel:</strong> Experienced mountain driver,
                  all tolls & parking
                </li>
                <li>
                  <i class="fa-solid fa-fire"></i>
                  <strong>Experiences:</strong> River rafting, paragliding,
                  monastery visits, glacier sightseeing
                </li>
              </ul>
            </div>
            <div class="box">
              <h3>
                <i class="fa-solid fa-map-location-dot"></i> Detailed Itinerary
                (Zanskar Backpacking)
              </h3>
              <div class="box-divider"></div>
              <div class="timeline">
                <div class="item">
                  <div class="dot"></div>
                  <div class="item-content">
                    <h4>Night 0 – Journey Begins</h4>
                    <div class="day-badge">Delhi → Manali</div>
                    <p>
                      Board your Tempo Traveller from Delhi at 8:00 PM and begin
                      your overnight journey to Manali.
                    </p>
                  </div>
                </div>
                <div class="item">
                  <div class="dot"></div>
                  <div class="item-content">
                    <h4>Day 1 – Manali Local Sightseeing</h4>
                    <div class="day-badge">Manali Local + Stay</div>
                    <p>
                      Arrive in Manali, check-in, and explore local attractions.
                      Overnight stay in Manali.
                    </p>
                  </div>
                </div>
                <div class="item">
                  <div class="dot"></div>
                  <div class="item-content">
                    <h4>Day 2 – Monasteries & Padum</h4>
                    <div class="day-badge">Gumbok, Ranjan, Phuktal → Padum</div>
                    <p>
                      Visit Gumbok, Ranjan, and Phuktal monasteries via Atal
                      Tunnel, Sissu, and Jispa. Reach Padum for overnight stay.
                    </p>
                  </div>
                </div>
                <div class="item">
                  <div class="dot"></div>
                  <div class="item-content">
                    <h4>Day 3 – Glacier & Lakes</h4>
                    <div class="day-badge">
                      Drang Drung Glacier, Pensila Pass, Sheela Waterfall, Sani
                      Lake
                    </div>
                    <p>
                      Explore Drang Drung Glacier, Pensila Pass, Sheela
                      Waterfall, and Sani Lake. Return to Manali for overnight
                      stay.
                    </p>
                  </div>
                </div>
                <div class="item">
                  <div class="dot"></div>
                  <div class="item-content">
                    <h4>Day 4 – River Rafting, Paragliding & Kasol</h4>
                    <div class="day-badge">
                      Kullu Rafting, Paragliding, Manikaran, Kasol → Delhi
                    </div>
                    <p>
                      Enjoy river rafting and paragliding in Kullu, visit
                      Manikaran Sahib Gurudwara and Kasol, then depart for
                      Delhi.
                    </p>
                  </div>
                </div>
                <div class="item">
                  <div class="dot"></div>
                  <div class="item-content">
                    <h4>Night 5 – Overnight Journey to Delhi</h4>
                    <div class="day-badge">Kasol → Delhi</div>
                    <p>
                      Overnight journey back to Delhi, arriving the next morning
                      with unforgettable memories.
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="box">
              <h3><i class="fa-solid fa-star"></i> Adventure Highlights</h3>
              <div class="box-divider"></div>
              <div class="highlights-grid">
                <span
                  ><i class="fa-solid fa-water"></i> River Rafting on Beas</span
                >
                <span
                  ><i class="fa-solid fa-parachute-box"></i> Paragliding
                  (Kullu)</span
                >
                <span
                  ><i class="fa-solid fa-temple"></i> Gumbok, Ranjan & Phuktal
                  Monasteries</span
                >
                <span
                  ><i class="fa-solid fa-snowflake"></i> Drang Drung
                  Glacier</span
                >
                <span><i class="fa-solid fa-mountain"></i> Pensila Pass</span>
                <span
                  ><i class="fa-solid fa-hot-tub"></i> Manikaran Hot
                  Springs</span
                >
              </div>
            </div>
            <div class="box tips">
              <h3><i class="fa-solid fa-lightbulb"></i> Pro Travel Tips</h3>
              <div class="box-divider"></div>
              <ul>
                <li>
                  <i class="fa-solid fa-thermometer-full"></i>
                  <strong>Pack Layers:</strong> High-altitude cold, carry warm
                  clothing.
                </li>
                <li>
                  <i class="fa-solid fa-camera"></i>
                  <strong>Camera Ready:</strong> Glaciers & monasteries are
                  incredibly photogenic.
                </li>
                <li>
                  <i class="fa-solid fa-car"></i> <strong>Roads:</strong> Keep
                  motion sickness medicine handy for ghat sections.
                </li>
              </ul>
            </div>
          </div>
          <div class="right">
            <div class="card">
              <div class="card-badge">🔥 Limited Slots</div>
              <img
                src="https://backpackerbunny.com/wp-content/uploads/2026/04/p03k3zzq.jpg"
                alt="Zanskar Backpacking"
              />
              <h3>5N-4D Zanskar Backpacking</h3>
              <div class="rating">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i
                ><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i
                ><i class="fa-solid fa-star-half-alt"></i
                ><span>4.9 (189 reviews)</span>
              </div>
              <div class="info">
                <p>
                  <i class="fa-solid fa-clock"></i> Duration:
                  <strong>5 Nights / 4 Days</strong>
                </p>
                <p>
                  <i class="fa-solid fa-hotel"></i> Stay:
                  <strong>2N Manali, 1N Padum, 1N Manali</strong>
                </p>
                <p>
                  <i class="fa-solid fa-calendar"></i> Next Departure:
                  <strong>Every Friday</strong>
                </p>
                <p>
                  <i class="fa-solid fa-location-dot"></i> Pickup:
                  <strong>Delhi (Majnu Ka Tilla / RK Ashram)</strong>
                </p>
                <p>
                  <i class="fa-solid fa-bus"></i> Transport:
                  <strong>Luxury Tempo Traveller</strong>
                </p>
                <p>
                  <i class="fa-solid fa-mountain"></i> Max Altitude:
                  <strong>~14,000 ft (Pensila Pass)</strong>
                </p>
              </div>
              <div class="price">
                ₹14,999 <span class="original-price">₹19,999</span>
                <span class="save">Save ₹5,000</span>
              </div>
              <button class="book-btn" id="openPopupDemoBtn">
                Book Now <i class="fa-solid fa-chevron-right"></i>
              </button>
              <div class="secure-booking">
                <i class="fa-solid fa-lock"></i> Secure Booking • No Hidden
                Charges
              </div>
              <div class="group-warning">
                <i class="fa-solid fa-people-group"></i> Group Trip • Perfect
                for backpackers
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- POPUP OVERLAY (identical structure, pre-filled Zanskar) -->
      <div id="himalayanPopupOverlay" class="himalayan-popup-overlay">
        <div class="himalayan-popup-container">
          <div class="himalayan-close-popup" id="himalayanClosePopupBtn">
            <i class="fas fa-times"></i>
          </div>
          <div class="himalayan-popup-content">
            <div class="himalayan-popup-header">
              <div class="himalayan-popup-logo">
                <img
                  src="BBLogo.jpeg"
                  alt="Backpacker Bunny"
                  style="height: 42px"
                />
              </div>
              <div class="himalayan-title-section">
                <h3>Get In Touch</h3>
                <p><i class="fas fa-compass"></i> Conquer the peaks</p>
              </div>
            </div>
            <form id="himalayanInquiryForm">
              <div class="himalayan-form-row">
                <input
                  type="text"
                  id="himalayanName"
                  placeholder="Full name *"
                  required
                />
              </div>
              <div class="himalayan-double-group">
                <div class="himalayan-form-row">
                  <input
                    type="email"
                    id="himalayanEmail"
                    placeholder="Email *"
                    required
                  />
                </div>
                <div class="himalayan-form-row">
                  <input
                    type="tel"
                    id="himalayanPhone"
                    placeholder="Phone *"
                    required
                  />
                </div>
              </div>
              <div class="himalayan-form-row">
                <select id="himalayanTrek" required>
                  <option value="" disabled selected>
                    — Select Expedition —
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
                  <option value="5N-4D Zanskar Backpacking" selected>
                    🏔️ 5N-4D Zanskar Backpacking
                  </option>
                </select>
              </div>
              <div class="himalayan-double-group">
                <div class="himalayan-form-row">
                  <div class="date-wrapper">
                    <i class="fas fa-calendar-alt"></i
                    ><input type="date" id="startDate" required />
                  </div>
                </div>
              </div>
              <div class="himalayan-form-row">
                <select id="travelers" required>
                  <option value="" disabled selected>
                    Number of persons *
                  </option>
                  <option>1 (Solo)</option>
                  <option>2</option>
                  <option>3</option>
                  <option>4</option>
                  <option>5</option>
                  <option>6+</option>
                </select>
              </div>
              <button type="submit" class="himalayan-submit-btn">
                <i class="fas fa-paper-plane"></i> Send Inquiry
              </button>
              <div class="himalayan-form-footer">
                <span><i class="fas fa-lock"></i> Secure</span><span>•</span
                ><span>Fast reply within 24h</span>
              </div>
            </form>
            <div id="himalayanFeedback" class="himalayan-hidden"></div>
          </div>
        </div>
      </div>
    </div>
    <script>
      (function () {
        // Hero Slider rotation
        let slides = document.querySelectorAll(
          ".travel-package-widget .hero-slide",
        );
        let idx = 0;
        if (slides.length) {
          setInterval(() => {
            slides[idx].classList.remove("active");
            idx = (idx + 1) % slides.length;
            slides[idx].classList.add("active");
          }, 4000);
        }
        // Popup logic (auto-open after 40s, manual triggers)
        const AUTO_DELAY = 40000;
        let autoShown = false;
        const overlay = document.getElementById("himalayanPopupOverlay");
        const closeBtn = document.getElementById("himalayanClosePopupBtn");
        const form = document.getElementById("himalayanInquiryForm");
        const feedbackDiv = document.getElementById("himalayanFeedback");
        const submitBtn = form
          ? form.querySelector('button[type="submit"]')
          : null;
        let isSubmitting = false;
        function showMessage(msg, isErr) {
          if (!feedbackDiv) return;
          feedbackDiv.classList.remove("himalayan-hidden");
          feedbackDiv.innerHTML = `<div class="himalayan-feedback-msg ${isErr ? "himalayan-error" : "himalayan-success"}">${isErr ? "⚠️ " : "✓ "}${msg}</div>`;
          setTimeout(() => {
            feedbackDiv.classList.add("himalayan-hidden");
            feedbackDiv.innerHTML = "";
            if (!isErr && overlay?.classList.contains("active")) closePopup();
          }, 2000);
        }
        function openPopup() {
          if (!overlay) return;
          if (form) form.reset();
          if (feedbackDiv) feedbackDiv.classList.add("himalayan-hidden");
          overlay.classList.add("active");
          document.body.style.overflow = "hidden";
        }
        function closePopup() {
          if (!overlay) return;
          overlay.classList.remove("active");
          document.body.style.overflow = "";
        }
        document.querySelectorAll("#openPopupDemoBtn").forEach((btn) =>
          btn.addEventListener("click", (e) => {
            e.preventDefault();
            openPopup();
          }),
        );
        setTimeout(() => {
          if (!autoShown && overlay && !overlay.classList.contains("active")) {
            autoShown = true;
            openPopup();
          }
        }, AUTO_DELAY);
        if (closeBtn) closeBtn.addEventListener("click", closePopup);
        if (overlay)
          overlay.addEventListener("click", (e) => {
            if (e.target === overlay) closePopup();
          });
        document.addEventListener("keydown", (e) => {
          if (e.key === "Escape" && overlay?.classList.contains("active"))
            closePopup();
        });
        // Google Sheets integration (same endpoint but safe)
        const GOOGLE_SHEETS_URL =
          "https://script.google.com/macros/s/AKfycbwGZG3-JDl8rFKU7BNmzxl0KNNyJC91br9uRGHxyopPZVn4PzY8c2UkvaSAxtC3dmfrAg/exec";
        if (form && submitBtn) {
          submitBtn.setAttribute("data-original-text", submitBtn.innerHTML);
          form.addEventListener("submit", async (e) => {
            e.preventDefault();
            if (isSubmitting) return;
            const name = document.getElementById("himalayanName")?.value.trim();
            const email = document
              .getElementById("himalayanEmail")
              ?.value.trim();
            const phone = document
              .getElementById("himalayanPhone")
              ?.value.trim();
            const trek = document.getElementById("himalayanTrek")?.value;
            const startDate = document.getElementById("startDate")?.value;
            const travelers = document.getElementById("travelers")?.value;
            if (
              !name ||
              !email ||
              !email.includes("@") ||
              !phone ||
              phone.length < 7 ||
              !trek ||
              !startDate ||
              !travelers
            ) {
              showMessage("Please fill all required fields", true);
              return;
            }
            isSubmitting = true;
            submitBtn.disabled = true;
            submitBtn.innerHTML = "⏳ Sending...";
            const fullMsg = `Travel date: ${startDate} | Persons: ${travelers}`;
            const formData = new URLSearchParams();
            formData.append("name", name);
            formData.append("email", email);
            formData.append("phone", phone);
            formData.append("trek", trek);
            formData.append("message", fullMsg);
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
                `✨ Thanks ${name}! We'll reach out for the ${trek}.`,
                false,
              );
              form.reset();
              setTimeout(() => {
                if (overlay.classList.contains("active")) closePopup();
              }, 2000);
            } catch (err) {
              showMessage(
                "✅ Inquiry received! We'll contact you shortly.",
                false,
              );
              form.reset();
              setTimeout(() => {
                if (overlay.classList.contains("active")) closePopup();
              }, 2000);
            } finally {
              setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML =
                  submitBtn.getAttribute("data-original-text");
                isSubmitting = false;
              }, 2500);
            }
          });
        }
      })();
    </script>
    <!-- floating social (optional) from original structure but kept minimal -->
    <!-- ======end of 2n-3d - manali============= -->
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
                      <a
                        href="/zanskar-valley-gonbo-rangjon"
                        class="details-link"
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
              slider.addEventListener("transitionend", onFinish, {
                once: true,
              });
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
        <div class="himalayan-popup-root">
          <!-- <button id="openPopupDemoBtn" style="background:#c84a05; border:none; padding:12px 28px; font-weight:700; font-size:0.9rem; color:white; border-radius:40px; cursor:pointer; font-family:system-ui, 'Segoe UI', sans-serif; box-shadow:0 4px 12px rgba(0,0,0,0.2); transition:0.2s; display:inline-flex; align-items:center; gap:8px;">
      <i class="fas fa-mountain"></i> Open Expedition Form
    </button> -->
          <!-- Popup overlay (isolated) -->
          <div id="himalayanPopupOverlay" class="himalayan-popup-overlay">
            <div class="himalayan-popup-container">
              <div class="himalayan-close-popup" id="himalayanClosePopupBtn">
                <i class="fas fa-times"></i>
              </div>
              <div class="himalayan-popup-content">
                <div class="himalayan-popup-header">
                  <div class="himalayan-popup-logo">
                    <img src="BBLogo.jpeg" alt="Backpacker Bunny" />
                  </div>
                  <div class="himalayan-title-section">
                    <h3>Get In Touch</h3>
                    <p><i class="fas fa-compass"></i> Conquer the peaks</p>
                  </div>
                </div>
                <form id="himalayanInquiryForm">
                  <div class="himalayan-form-row">
                    <input
                      type="text"
                      id="himalayanName"
                      name="name"
                      placeholder="Full name *"
                      required
                    />
                  </div>
                  <div class="himalayan-double-group">
                    <div class="himalayan-form-row">
                      <input
                        type="email"
                        id="himalayanEmail"
                        name="email"
                        placeholder="Email *"
                        required
                      />
                    </div>
                    <div class="himalayan-form-row">
                      <input
                        type="tel"
                        id="himalayanPhone"
                        name="phone"
                        placeholder="Phone *"
                        required
                      />
                    </div>
                  </div>
                  <div class="himalayan-form-row">
                    <select id="himalayanTrek" name="trek" required>
                      <option value="" disabled selected>
                        — Select Expedition —
                      </option>
                      <option value="Manali with Chandratal Expedition">
                        🏔️ Manali with Chandratal Expedition
                      </option>
                      <option value="3d-4n Manali-Kasol Circuit">
                        🌲 3d-4n Manali-Kasol Circuit
                      </option>
                      <option
                        value="Manali with Zanskar Valley & Gonbo Rangjon"
                      >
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
                      <option value="5N-4D Zanskar Backpacking" selected>
                        🏔️ 5N-4D Zanskar Backpacking
                      </option>
                    </select>
                  </div>
                  <div class="himalayan-form-row">
                    <textarea
                      id="himalayanMessage"
                      name="message"
                      placeholder="Optional message (dates, group size, etc.)"
                    ></textarea>
                  </div>
                  <button type="submit" class="himalayan-submit-btn">
                    <i class="fas fa-paper-plane"></i> Send Inquiry
                  </button>
                  <div class="himalayan-form-footer">
                    <span><i class="fas fa-lock"></i> Secure</span>
                    <span>•</span>
                    <span>Fast reply within 24h</span>
                  </div>
                </form>
                <div id="himalayanFeedback" class="himalayan-hidden"></div>
              </div>
            </div>
          </div>
        </div>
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
                instant = Math.min(
                  MAX_VELOCITY,
                  Math.max(-MAX_VELOCITY, instant),
                );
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
              if (!isDragging && !isMomentumActive && ENABLE_SNAP)
                snapToNearest();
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
              if (
                !isDragging &&
                !isMomentumActive &&
                ENABLE_SNAP &&
                cards.length
              ) {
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
                We believe in client satisfaction. Here are some testimonials by
                our worthy clients.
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
                  <p>
                    Professional guide and amazing ambience during the trip.
                  </p>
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
                  <p>
                    Professional guide and amazing ambience during the trip.
                  </p>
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
                  <p>
                    Memorable journey with amazing people and great support.
                  </p>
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
                  <p>
                    Excellent experience with easy bookings and fantastic stay.
                  </p>
                  <h4>Arjun Patel</h4>
                  <span>Traveler</span>
                </div>
                <!-- duplicate -->
                <div class="review-card">
                  <div class="stars">★★★★★</div>
                  <p>
                    Memorable journey with amazing people and great support.
                  </p>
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
                  <p>
                    Excellent experience with easy bookings and fantastic stay.
                  </p>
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
                    >What is included in the trip package?</span
                  >
                  <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                  Accommodation, transportation, sightseeing, trip leader
                  support, and meals (as mentioned) are included. Flights are
                  excluded unless specified.
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question">
                  <span class="faq-text">Do you provide travel insurance?</span>
                  <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                  Travel insurance is optional but recommended. You can add it
                  during booking or purchase separately.
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question">
                  <span class="faq-text"
                    >Can I customise my travel itinerary?</span
                  >
                  <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                  Yes, we offer customised trips based on your travel dates,
                  budget, and preferences. Contact our travel experts for a
                  personalized quote.
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question">
                  <span class="faq-text">What is the cancellation policy?</span>
                  <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                  Cancellation charges vary based on how far in advance you
                  cancel. Generally, cancellations made 30+ days before
                  departure receive 80% refund, 15-30 days receive 50%, and less
                  than 15 days are non-refundable. Please check your booking
                  confirmation for exact terms.
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question">
                  <span class="faq-text"
                    >Do I need a visa for international trips?</span
                  >
                  <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                  Visa requirements depend on your nationality and destination.
                  Our team provides visa guidance and documentation support, but
                  obtaining the visa is your responsibility. We recommend
                  applying at least 4-6 weeks before departure.
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question">
                  <span class="faq-text">Are group discounts available?</span>
                  <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                  Yes! We offer special group discounts for bookings of 6 or
                  more travelers. Contact our sales team for a customized group
                  quote and enjoy exclusive perks like free add-ons or upgraded
                  accommodations.
                </div>
              </div>
              <div class="faq-item">
                <button class="faq-question">
                  <span class="faq-text"
                    >Can I book a solo trip with your agency?</span
                  >
                  <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                  Absolutely! We welcome solo travelers. Many of our group tours
                  have solo participants, and we can also arrange private solo
                  trips. Single supplements may apply for solo room occupancy,
                  but we also offer shared accommodation options.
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
                    if (answer)
                      answer.style.maxHeight = answer.scrollHeight + "px";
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
            <div class="himalayan-popup-root">
              <!-- <button id="openPopupDemoBtn" style="background:#c84a05; border:none; padding:12px 28px; font-weight:700; font-size:0.9rem; color:white; border-radius:40px; cursor:pointer; font-family:system-ui, 'Segoe UI', sans-serif; box-shadow:0 4px 12px rgba(0,0,0,0.2); transition:0.2s; display:inline-flex; align-items:center; gap:8px;">
      <i class="fas fa-mountain"></i> Open Expedition Form
    </button> -->
              <!-- Popup overlay (isolated) -->
              <div id="himalayanPopupOverlay" class="himalayan-popup-overlay">
                <div class="himalayan-popup-container">
                  <div
                    class="himalayan-close-popup"
                    id="himalayanClosePopupBtn"
                  >
                    <i class="fas fa-times"></i>
                  </div>
                  <div class="himalayan-popup-content">
                    <div class="himalayan-popup-header">
                      <div class="himalayan-popup-logo">
                        <img src="BBLogo.jpeg" alt="Backpacker Bunny" />
                      </div>
                      <div class="himalayan-title-section">
                        <h3>Get In Touch</h3>
                        <p><i class="fas fa-compass"></i> Conquer the peaks</p>
                      </div>
                    </div>
                    <form id="himalayanInquiryForm">
                      <div class="himalayan-form-row">
                        <input
                          type="text"
                          id="himalayanName"
                          name="name"
                          placeholder="Full name *"
                          required
                        />
                      </div>
                      <div class="himalayan-double-group">
                        <div class="himalayan-form-row">
                          <input
                            type="email"
                            id="himalayanEmail"
                            name="email"
                            placeholder="Email *"
                            required
                          />
                        </div>
                        <div class="himalayan-form-row">
                          <input
                            type="tel"
                            id="himalayanPhone"
                            name="phone"
                            placeholder="Phone *"
                            required
                          />
                        </div>
                      </div>
                      <div class="himalayan-form-row">
                        <select id="himalayanTrek" name="trek" required>
                          <option value="" disabled selected>
                            — Select Expedition —
                          </option>
                          <option value="Manali with Chandratal Expedition">
                            🏔️ Manali with Chandratal Expedition
                          </option>
                          <option value="3d-4n Manali-Kasol Circuit">
                            🌲 3d-4n Manali-Kasol Circuit
                          </option>
                          <option
                            value="Manali with Zanskar Valley & Gonbo Rangjon"
                          >
                            ⛰️ Manali with Zanskar & Gonbo Rangjon
                          </option>
                          <option value="Shimla & Manali Expedition">
                            🏞️ Shimla & Manali Expedition
                          </option>
                          <option
                            value="Manali - Jispa High Altitude Adventure"
                          >
                            🗻 Manali - Jispa High Altitude Adventure
                          </option>
                          <option value="Manali Weekend Getaway" select>
                            🍃️ Manali Weekend Getaway
                          </option>
                        </select>
                      </div>
                      <div class="himalayan-form-row">
                        <textarea
                          id="himalayanMessage"
                          name="message"
                          placeholder="Optional message (dates, group size, etc.)"
                        ></textarea>
                      </div>
                      <button type="submit" class="himalayan-submit-btn">
                        <i class="fas fa-paper-plane"></i> Send Inquiry
                      </button>
                      <div class="himalayan-form-footer">
                        <span><i class="fas fa-lock"></i> Secure</span>
                        <span>•</span>
                        <span>Fast reply within 24h</span>
                      </div>
                    </form>
                    <div id="himalayanFeedback" class="himalayan-hidden"></div>
                  </div>
                </div>
              </div>
            </div>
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
          </head>
        </html>
      </head>
    </html>
  </body>
</html>
<?php include 'footer.php'; ?>