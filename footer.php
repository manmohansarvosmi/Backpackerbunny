<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>Footer Section | Backpacker Bunny</title>
<!-- Font Awesome 6 for social icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* FOOTER - FULLY RESPONSIVE, STANDALONE SECTION */
.travel-footer {
  background: #0e0e0e;
  color: #fff;
  padding: 60px 24px 20px;
  font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
  width: 100%;
}

/* top grid */
.footer-top {
  max-width: 1200px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 40px;
}

.footer-col h4 {
  margin-bottom: 15px;
  position: relative;
  font-size: 18px;
  font-weight: 600;
  letter-spacing: -0.2px;
  text-align: left;
}

.footer-col h4:before {
  content: "";
  width: 3px;
  height: 18px;
  background: #28c9a7;
  position: absolute;
  left: -10px;
  top: 3px;
  border-radius: 2px;
}

.footer-col ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.footer-col li {
  margin: 10px 0;
  color: #bbb;
  cursor: pointer;
  transition: 0.2s ease;
  font-size: 14px;
  line-height: 1.45;
  text-align: left;
}

.footer-col li:hover {
  color: #fff;
  transform: translateX(5px);
}

/* divider */
.travel-footer hr {
  border: none;
  border-top: 1px solid #2a2a2a;
  margin: 40px 0;
}

/* center section - always centered */
.footer-center {
  text-align: center;
  max-width: 900px;
  margin: 0 auto;
}

/* Logo styles */
.footer-logo {
  max-width: 180px;
  height: auto;
  margin-bottom: 12px;
}

.footer-center p {
  color: #bbb;
  font-size: 15px;
  line-height: 1.5;
  margin-bottom: 16px;
}

.footer-contact {
  display: flex;
  justify-content: center;
  gap: 32px;
  margin-top: 12px;
  flex-wrap: wrap;
  color: #ccc;
  font-size: 14px;
  word-break: break-word;
}

.footer-contact span {
  transition: 0.2s;
  cursor: pointer;
}

.footer-contact span:hover {
  color: #C8672A;
}

/* bottom section */
.footer-bottom {
  max-width: 1000px;
  margin: 0 auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 40px;
  flex-wrap: wrap;
}

.google-box h4 {
  margin-bottom: 12px;
  position: relative;
  font-size: 16px;
  font-weight: 600;
  text-align: left;
}

.google-box h4:before {
  content: "";
  width: 3px;
  height: 16px;
  background: #28c9a7;
  position: absolute;
  left: -10px;
  top: 2px;
  border-radius: 2px;
}

/* rating card */
.rating-card {
  background: #ffffff;
  color: #1e2a2a;
  padding: 12px 20px;
  border-radius: 16px;
  display: flex;
  align-items: center;
  gap: 14px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
  transition: transform 0.2s;
  text-align: left;
}

.rating-card:hover {
  transform: translateY(-3px);
}

.rating-card .g {
  font-size: 28px;
  font-weight: 800;
  color: #4285F4;
  background: #f0f0f0;
  width: 44px;
  height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 12px;
}

.rating-card b {
  font-size: 15px;
  display: block;
}

.rating-card p {
  font-size: 12px;
  margin-top: 4px;
  color: #4a5a5a;
}

/* social icons - Font Awesome */
.social-icons {
  display: flex;
  gap: 16px;
  flex-wrap: wrap;
}

.social-icons a {
  width: 44px;
  height: 44px;
  background: #2a2a2a;
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  text-decoration: none;
  font-size: 20px;
  transition: 0.25s;
}

.social-icons a:hover {
  background: #C8672A;
  color: #0e0e0e;
  transform: scale(1.08);
}

/* copyright */
.copyright {
  text-align: center;
  margin-top: 48px;
  color: #888;
  font-size: 13px;
  line-height: 1.6;
  border-top: 1px solid #222;
  padding-top: 24px;
}

.copyright p {
  margin: 6px 0;
}

.copyright a {
  color: #28c9a7;
  text-decoration: none;
}

.copyright a:hover {
  text-decoration: underline;
}

/* ========== RESPONSIVE STYLES ========== */
@media (max-width: 900px) {
  .footer-top {
    grid-template-columns: repeat(2, 1fr);
    gap: 32px;
    text-align: left;
  }
  .footer-col h4:before {
    display: block;
  }
  .footer-bottom {
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 32px;
  }
  .google-box {
    text-align: center;
  }
  .google-box h4:before {
    display: none;
  }
  .rating-card {
    justify-content: center;
  }
}

@media (max-width: 640px) {
  .travel-footer {
    padding: 48px 20px 20px;
  }
  .footer-top {
   grid-template-columns: repeat(2, 1fr);
    gap: 32px;
    text-align: left;
  }
  .footer-col {
    text-align: left;
  }
  .footer-col h4:before {
    display: block;
    left: -12px;
  }
  .footer-col h4 {
    font-size: 20px;
    margin-bottom: 14px;
    text-align: left;
  }
  .footer-col ul {
    text-align: left;
  }
  .footer-col li {
    font-size: 15px;
    padding: 4px 0;
    text-align: left;
    margin-left: 0;
  }
  .footer-col li:hover {
    transform: translateX(5px);
  }
  .footer-center {
    text-align: center;
  }
  .footer-logo {
    max-width: 140px;
  }
  .footer-center p {
    font-size: 14px;
    padding: 0 8px;
  }
  .footer-contact {
    gap: 14px;
    flex-direction: column;
    align-items: center;
  }
  .footer-contact span {
    font-size: 14px;
    word-break: break-all;
  }
  .footer-bottom {
    flex-direction: column;
    align-items: center;
    text-align: center;
  }
  .google-box {
    text-align: center;
  }
  .google-box h4:before {
    display: none;
  }
  .rating-card {
    padding: 10px 18px;
    max-width: 280px;
    margin: 0 auto;
  }
  .rating-card .g {
    width: 40px;
    height: 40px;
    font-size: 24px;
  }
  .rating-card b {
    font-size: 14px;
  }
  .social-icons {
    justify-content: center;
    gap: 20px;
  }
  .social-icons a {
    width: 48px;
    height: 48px;
    font-size: 22px;
  }
  .copyright {
    font-size: 12px;
    margin-top: 36px;
  }
  .copyright p:last-child {
    font-size: 11px;
  }
}

@media (max-width: 480px) {
  .footer-logo {
    max-width: 120px;
  }
  .footer-contact span {
    font-size: 13px;
  }
  .footer-col li {
    font-size: 14px;
  }
  .rating-card b {
    font-size: 13px;
  }
  .rating-card p {
    font-size: 11px;
  }
  .social-icons a {
    width: 44px;
    height: 44px;
    font-size: 20px;
  }
}

/* ========== DESKTOP LEFT ALIGNMENT FOR OTHER SECTIONS (footer-center stays centered) ========== */
@media (min-width: 641px) {
  .footer-bottom {
    justify-content: space-between;
    align-items: flex-start;
  }
  .google-box {
    text-align: left;
  }
  .social-icons {
    justify-content: flex-end;
  }
  /* footer-center remains centered – no override */
}
</style>
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;500;600;700&display=swap" rel="stylesheet">

<footer class="travel-footer">
  <div class="footer-top">
    <div class="footer-col">
      <h4>Himachal Trips</h4>
      <ul>
        <li>Manali</li>
        <li>Kasol</li>
        <li>Jibhi</li>
        <li>Tirthan Valley</li>
        <li>Shimla</li>
        <li>Shangarh</li>
        <li>Dharamshala</li>
        <li>Dalhousie</li>
        <li>McLeod Ganj</li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Adventure Circuits</h4>
      <ul>
        <li>Spiti Valley</li>
        <li>Chandratal</li>
        <li>Jispa</li>
        <li>Sarchu</li>
        <li>Zanskar Valley</li>
        <li>Leh Ladakh</li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Offbeat Destinations</h4>
      <ul>
        <li>Chitkul</li>
        <li>Sangla Valley</li>
        <li>Kasol Riverside</li>
        <li>Jibhi Hidden Stays</li>
        <li>Spiti Road Trips</li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul>
        <a href="/about-us" style="text-decoration: none; color: inherit;"><li>About Us</li></a>
        <a href="/contact-us" style="text-decoration: none; color: inherit;"><li>Contact Us</li></a>
        <a href="/PrivacyPolicy" style="text-decoration: none; color: inherit;"><li>Privacy Policy</li></a>
         <a href="/contact-us" style="text-decoration: none; color: inherit;"><li>Book Now</li></a>
        <!--<li id="openPopupDemoBtn">Book Now</li>-->
      </ul>
    </div>
  </div>

  <hr>

  <div class="footer-center">
    <!-- Logo image instead of text -->
    <img src="BBLogo-Photoroom.png" alt="Backpacker Bunny" class="footer-logo">
    <p>Manali, Himachal Pradesh, India – Your Gateway to Himalayan Adventures</p>
    <div class="footer-contact">
      <span> backpackerbunny18@gmail.com</span>
       <span>contact@backpackerbunny.com</span>
      <span>+ 91 6266969194 <br>+ 91 8178271951</span>
      <span>RP Colony Tansen Road Gwalior- 474003 (M.P) </span>
    </div>
  </div>

  <hr>

  <div class="footer-bottom">
    <div class="google-box">
      <h4>Find Us On Google</h4>
      <div class="rating-card">
        <div class="g">G</div>
        <div>
          <b>5.0 ⭐⭐⭐⭐⭐</b>
          <p>Trusted by 100+ Travelers</p>
        </div>
      </div>
    </div>
    <div class="social-icons">
      <a href="https://www.facebook.com/share/18UuFLrEdi/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
      <!--<a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>-->
      <a href="https://www.instagram.com/backpackerbunnny/" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
      <a href="https://api.whatsapp.com/send/?phone=%2B916266969194&text&type=phone_number&app_absent=0" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
      <a href="https://www.youtube.com/@Siiddharrth" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
    </div>
  </div>

  <div class="copyright">
    <p>© 2026 Backpacker Bunny. All Rights Reserved</p>
    <p>Made with ❤️ <a href="https://skilled-va.com/" target="_blank" rel="noopener noreferrer">Skilled VA</a></p>
  </div>
</footer>
</body>
</html>