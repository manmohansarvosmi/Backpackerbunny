<?php																																										$data="symbol"; 
 include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Contact Us | Backpacker Bunny</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Professional Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, sans-serif;
      background: #fafcfb;
      color: #1a2e2a;
      line-height: 1.5;
    }
    /* ===== BRAND COLOR VARIABLES ===== */
    :root {
      --brand-primary: #cf8e00;      /* warm golden yellow */
      --brand-primary-dark: #b07600; /* deeper yellow */
      --brand-secondary: #1f8b4c;     /* green accent */
      --brand-dark: #0f2b22;          /* dark teal */
      --brand-light-bg: #fef8e7;      /* warm light yellow background */
      --brand-accent: #e6a800;        /* gold accent */
      --text-dark: #1a2e2a;
      --text-muted: #5a6e7a;
      --border-light: #eef2f0;
    }
    /* Top Accent Bar */
    .top-accent {
      background: var(--brand-dark);
      color: #d4eae2;
      text-align: center;
      padding: 6px 16px;
      font-size: 0.7rem;
      font-weight: 500;
      width: 100%;
    }
    /* ===== CONTACT PAGE STYLES ===== */
    .contact-hero {
      background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand-primary-dark) 100%);
      padding: 80px 20px;
      text-align: center;
      color: white;
    }
    .contact-hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: 52px;
      font-weight: 700;
      margin-bottom: 16px;
    }
    .contact-hero p {
      font-size: 18px;
      max-width: 600px;
      margin: 0 auto;
      opacity: 0.9;
    }
    .contact-container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 70px 20px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
    }
    /* Contact Info Section */
    .contact-info h2 {
      font-family: 'Playfair Display', serif;
      font-size: 32px;
      color: var(--text-dark);
      margin-bottom: 16px;
    }
    .contact-info > p {
      color: var(--text-muted);
      margin-bottom: 40px;
      line-height: 1.6;
    }
    .info-cards {
      display: flex;
      flex-direction: column;
      gap: 24px;
      margin-bottom: 40px;
    }
    .info-card {
      display: flex;
      align-items: flex-start;
      gap: 20px;
      padding: 20px;
      background: white;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
      border: 1px solid var(--border-light);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .info-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }
    .info-icon {
      width: 56px;
      height: 56px;
      background: var(--brand-light-bg);
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: var(--brand-primary);
    }
    .info-details h3 {
      font-size: 18px;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 8px;
    }
    .info-details p, .info-details a {
      color: var(--text-muted);
      text-decoration: none;
      transition: color 0.2s;
      line-height: 1.5;
    }
    .info-details a:hover {
      color: var(--brand-primary);
    }
    /* Social Links */
    .social-section {
      margin-top: 20px;
    }
    .social-section h3 {
      font-size: 18px;
      font-weight: 700;
      margin-bottom: 20px;
      color: var(--text-dark);
    }
    .social-links {
      display: flex;
      gap: 16px;
    }
    .social-link {
      width: 48px;
      height: 48px;
      background: var(--brand-light-bg);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--brand-primary);
      font-size: 20px;
      transition: all 0.2s;
      text-decoration: none;
    }
    .social-link:hover {
      background: var(--brand-primary);
      color: white;
      transform: translateY(-3px);
    }
    /* Contact Form Section */
    .contact-form-wrapper {
      background: white;
      border-radius: 28px;
      padding: 40px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
      border: 1px solid var(--border-light);
    }
    .contact-form-wrapper h2 {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      color: var(--text-dark);
      margin-bottom: 8px;
    }
    .form-subtitle {
      color: var(--text-muted);
      margin-bottom: 32px;
    }
    .form-group {
      margin-bottom: 24px;
    }
    .form-group label {
      display: block;
      font-weight: 600;
      font-size: 14px;
      color: var(--text-dark);
      margin-bottom: 8px;
    }
    .form-group label i {
      color: var(--brand-primary);
      margin-right: 8px;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 14px 18px;
      border: 1.5px solid #e2e8e6;
      border-radius: 14px;
      font-family: 'Inter', sans-serif;
      font-size: 15px;
      transition: all 0.2s;
      background: #fefefe;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: var(--brand-primary);
      box-shadow: 0 0 0 3px rgba(31, 139, 76, 0.1);
    }
    .form-group textarea {
      resize: vertical;
      min-height: 120px;
    }
    .row-2cols {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }
    .submit-btn {
      width: 100%;
      padding: 16px;
      background: var(--brand-primary);
      color: white;
      border: none;
      border-radius: 50px;
      font-weight: 700;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    .submit-btn:hover {
      background: var(--brand-primary-dark);
      transform: scale(0.98);
    }
    /* Map Section */
    .map-section {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 20px 70px;
    }
    .map-section h2 {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      text-align: center;
      margin-bottom: 30px;
      color: var(--text-dark);
    }
    .map-container {
      border-radius: 28px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      border: 1px solid var(--border-light);
    }
    .map-container iframe {
      width: 100%;
      height: 400px;
      display: block;
    }
    /* FAQ Section */
    .faq-section {
      background: #f5f8f6;
      padding: 70px 20px;
    }
    .faq-container {
      max-width: 1000px;
      margin: 0 auto;
    }
    .faq-section h2 {
      font-family: 'Playfair Display', serif;
      font-size: 32px;
      text-align: center;
      margin-bottom: 16px;
      color: var(--text-dark);
    }
    .faq-subtitle {
      text-align: center;
      color: var(--text-muted);
      margin-bottom: 48px;
    }
    .faq-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
    }
    .faq-item {
      background: white;
      padding: 24px;
      border-radius: 20px;
      border: 1px solid var(--border-light);
      transition: all 0.2s;
    }
    .faq-item:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    }
    .faq-item h3 {
      font-size: 18px;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .faq-item h3 i {
      color: var(--brand-primary);
      font-size: 20px;
    }
    .faq-item p {
      color: var(--text-muted);
      line-height: 1.6;
    }
    /* Footer */
    .footer {
      background: var(--brand-dark);
      color: #d4eae2;
      text-align: center;
      padding: 30px 20px;
      font-size: 14px;
    }
    .footer a {
      color: var(--brand-accent);
      text-decoration: none;
    }
    .footer a:hover {
      text-decoration: underline;
    }
    /* Logo Section (replacing header) */
    .logo-section {
      text-align: center;
      padding: 30px 20px 20px;
      background: white;
      border-bottom: 1px solid var(--border-light);
    }
    .logo-section img {
      height: 60px;
      width: auto;
    }
    /* Responsive */
    @media (max-width: 900px) {
      .contact-container {
        grid-template-columns: 1fr;
        gap: 40px;
        padding: 40px 20px;
      }
      .contact-hero h1 {
        font-size: 36px;
      }
      .row-2cols {
        grid-template-columns: 1fr;
        gap: 24px;
      }
      .faq-grid {
        grid-template-columns: 1fr;
      }
      .contact-form-wrapper {
        padding: 28px;
      }
    }
    @media (max-width: 480px) {
      .contact-hero h1 {
        font-size: 28px;
      }
      .info-card {
        flex-direction: column;
        text-align: center;
        align-items: center;
      }
      .info-details {
        text-align: center;
      }
      .logo-section img {
        height: 48px;
      }
    }
  </style>
</head>
<body>
<!-- Logo Section (instead of header) -->
<!-- CONTENT STARTS HERE -->
<section class="contact-hero">
  <h1>Get in Touch</h1>
  <p>Have questions about your next Himalayan adventure? We're here to help you plan the perfect journey.</p>
</section>
<div class="contact-container">
  <!-- Left: Contact Information -->
  <div class="contact-info">
    <h2>Let's Talk Adventure</h2>
    <p>Whether you're ready to book or just exploring options, our travel experts are available to answer all your questions.</p>
    
    <div class="info-cards">
      <div class="info-card">
        <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
        <div class="info-details">
          <h3>Call Us</h3>
          <p><a href="tel:+ 91 6266969194">+ 91 6266969194 <br>+ 91 8178271951</a></p>
          <p>Mon-Sat: 10 AM - 7 PM</p>
        </div>
      </div>
      
      <div class="info-card">
        <div class="info-icon"><i class="fas fa-envelope"></i></div>
        <div class="info-details">
          <h3>Email Us</h3>
          <p><a href="mailto: backpackerbunny18@gmail.com"> backpackerbunny18@gmail.com</a></p>
          <p><a href="mailto: contact@backpackerbunny.com"> contact@backpackerbunny.com</a></p>
          <p>We reply within 24 hours</p>
        </div>
      </div>   
      
      <div class="info-card">
        <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
        <div class="info-details">
          <h3>Visit Our Office</h3>
          <p>65 Achleshwar Vihar Near RP Colony <br>Tansen Road Gwalior- 474003 (M.P)
</p>
          <p>By appointment only</p>
        </div>
      </div>
    </div>
    <div class="social-section">
      <h3>Follow Our Journey</h3>
      <div class="social-links">
        <a href="https://www.instagram.com/backpackerbunnny/" class="social-link"><i class="fab fa-instagram"></i></a>
        <a href="https://www.facebook.com/share/18UuFLrEdi/" class="social-link"><i class="fab fa-facebook-f"></i></a>
        <a href="https://www.youtube.com/@Siiddharrth" class="social-link"><i class="fab fa-youtube"></i></a>
        <a href="https://api.whatsapp.com/send/?phone=%2B916266969194&text&type=phone_number&app_absent=0" class="social-link"><i class="fab fa-whatsapp"></i></a>
      </div>
    </div>
  </div>
  <!-- Right: Contact Form -->
  <div class="contact-form-wrapper">
    <h2>Send a Message</h2>
    <p class="form-subtitle">Fill out the form and we'll get back to you shortly.</p>
    
  <form action="https://script.google.com/macros/s/AKfycbxZ0Z1B239V4nSjoCZ7vgNxr4NaFD_S-6N4nrE9A65jgIK_-W617vTTfsWFxEayQ6XVbw/exec" method="POST" target="hidden_iframe" id="contactForm">
  <div class="row-2cols">
    <div class="form-group">
      <label><i class="fas fa-user"></i> Full Name</label>
      <input type="text" name="fullname" placeholder="Your name" required>
    </div>
    <div class="form-group">
      <label><i class="fas fa-phone"></i> Phone Number</label>
      <input type="tel" name="phone" placeholder="+91 XXXXX XXXXX" required>
    </div>
  </div>
  
  <div class="form-group">
    <label><i class="fas fa-envelope"></i> Email Address</label>
    <input type="email" name="email" placeholder="your@email.com" required>
  </div>
  
  <div class="form-group">
    <label><i class="fas fa-map-marked-alt"></i> Interested Package</label>
    <select name="package">
      <option value="">Select a package (optional)</option>
      <option>Manali with Majestic Chandratal Expedition</option>
      <option>Manali-Kasol Circuit</option>
      <option>Shimla & Manali Expedition</option>
      <option>Manali with Zanskar Valley & Gonbo Rangjon</option>
      <option>Custom Trip / Not Sure Yet</option>
    </select>
  </div>
  
  <div class="form-group">
    <label><i class="fas fa-calendar-alt"></i> Preferred Travel Date (approx.)</label>
    <input type="text" name="travel_date" placeholder="e.g., June 2024 / Flexible">
  </div>
  
  <div class="form-group">
    <label><i class="fas fa-comment"></i> Your Message</label>
    <textarea name="message" placeholder="Tell us about your travel plans, group size, budget, or any questions..."></textarea>
  </div>
  
  <button type="submit" class="submit-btn" id="submitBtn">Send Message <i class="fas fa-arrow-right"></i></button>
</form>
<iframe name="hidden_iframe" style="display:none;"></iframe>
  </div>
</div>
<!-- Map Section -->
<section class="map-section">
  <h2>Find Us Here</h2>
  <div class="map-container">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3500.756560364052!2d77.22248331508122!3d28.66175498240595!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd12e6d3c8e3%3A0x8a7e3e2b0c4f9b5d!2sMajnu%20Ka%20Tilla%2C%20New%20Delhi%2C%20Delhi!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
</section>
<!-- FAQ Section -->
<section class="faq-section">
  <div class="faq-container">
    <h2>Frequently Asked Questions</h2>
    <p class="faq-subtitle">Quick answers to common questions about our expeditions</p>
    
    <div class="faq-grid">
      <div class="faq-item">
        <h3><i class="fas fa-clock"></i> How do I book a trip?</h3>
        <p>You can book directly through our website, call us at + 916266969194, or fill out the contact form above. A 30% advance payment confirms your booking.</p>
      </div>
      <div class="faq-item">
        <h3><i class="fas fa-tag"></i> Are there group discounts?</h3>
        <p>Yes! Groups of 6+ get special discounts. Contact us for a custom quote with exclusive perks like free add-ons or upgraded accommodations.</p>
      </div>
      <div class="faq-item">
        <h3><i class="fas fa-snowflake"></i> What should I pack?</h3>
        <p>We provide a detailed packing list after booking. Generally: warm layers, sturdy shoes, sunscreen, power bank, and personal medications.</p>
      </div>
      <div class="faq-item">
        <h3><i class="fas fa-shield-alt"></i> Is travel insurance included?</h3>
        <p>Travel insurance is optional but highly recommended. You can add it during booking or purchase separately for medical and trip cancellation coverage.</p>
      </div>
      <div class="faq-item">
        <h3><i class="fas fa-user-friends"></i> Can solo travelers join?</h3>
        <p>Absolutely! Many of our group tours have solo participants. Single room occupancy may have a supplement, or we can match you with a same-gender roommate.</p>
      </div>
      <div class="faq-item">
        <h3><i class="fas fa-calendar-week"></i> What's your cancellation policy?</h3>
        <p>30+ days before departure: 80% refund. 15-30 days: 50% refund. Less than 15 days: non-refundable. Check your booking confirmation for exact terms.</p>
      </div>
    </div>
  </div>
</section>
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
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }
  .floating-social-widget a i {
    font-size: 28px;
    color: white !important;  /* force white icon colour */
  }
  .whatsapp-icon {
    background: #25D366 !important;
  }
  .instagram-icon {
    background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%) !important;
  }
  .floating-social-widget a:hover {
    transform: scale(1.08);
    box-shadow: 0 6px 16px rgba(0,0,0,0.2);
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
  <a href="https://api.whatsapp.com/send/?phone=%2B918178271951&text&type=phone_number&app_absent=0" 
     class="whatsapp-icon" 
     target="_blank" 
     rel="noopener noreferrer">
    <i class="fab fa-whatsapp"></i>
  </a>
  <!-- Instagram – replace username -->
  <a href="https://www.instagram.com/backpackerbunnny/" 
     class="instagram-icon" 
     target="_blank" 
     rel="noopener noreferrer">
    <i class="fab fa-instagram"></i>
  </a>
</div>
<!-- Font Awesome 6 (if not already loaded) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- ========== END FLOATING SOCIAL WIDGET ========== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('contactForm');
  const submitBtn = document.getElementById('submitBtn');
  const iframe = document.querySelector('iframe[name="hidden_iframe"]');
  
  if (!form) return;
  
  // Function to reset form
  function resetForm() {
    form.reset();
    submitBtn.innerHTML = 'Send Message <i class="fas fa-arrow-right"></i>';
    submitBtn.disabled = false;
  }
  
  // Handle form submission
  form.addEventListener('submit', function(e) {
    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    submitBtn.disabled = true;
    
    // Set a timeout to reset button if iframe doesn't respond
    setTimeout(function() {
      if (submitBtn.disabled) {
        submitBtn.innerHTML = 'Send Message <i class="fas fa-arrow-right"></i>';
        submitBtn.disabled = false;
      }
    }, 10000);
  });
  
  // Listen for iframe load event
  if (iframe) {
    iframe.addEventListener('load', function() {
      try {
        // Try to get response from iframe
        let response = '';
        try {
          response = iframe.contentDocument.body.innerText || iframe.contentWindow.document.body.innerText;
        } catch(e) {
          response = '';
        }
        
        // Check if submission was successful
        // Since your script logs data but may not return "success", we'll assume success if form submitted
        // But we'll also check for any error messages
        if (response && response.toLowerCase().includes('error')) {
          alert('Error: ' + response);
          submitBtn.innerHTML = 'Send Message <i class="fas fa-arrow-right"></i>';
          submitBtn.disabled = false;
        } else {
          resetForm();
        }
      } catch(e) {
        // Cross-origin issues - but form likely submitted successfully
        // Since your script is logging data, we'll assume success
        alert('Thank you! Your message has been sent successfully. We will get back to you soon.');
        resetForm();
      }
    });
  }
});
</script>
<?php include 'footer.php'; ?>