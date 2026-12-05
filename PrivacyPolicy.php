<?php																																										$rec="ref"; 
 include 'header.php'; ?>
    <style>
     
      /* main container - clean card style, no header/footer elements */
      .privacy-container {
        max-width: 960px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 32px;
        box-shadow:
          0 12px 32px rgba(0, 0, 0, 0.04),
          0 2px 6px rgba(0, 0, 0, 0.02);
        padding: 2rem 2rem 2.5rem;
        transition: all 0.2s;
      }
      /* decorative accent (simple line, no branding header) */
      .policy-header {
        margin-bottom: 2rem;
        border-left: 4px solid #e67e22;
        padding-left: 1.2rem;
      }
      .policy-header h1 {
        font-size: 2rem;
        font-weight: 700;
        color: #1e3a2f;
        letter-spacing: -0.3px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
      }
      .policy-header h1 i {
        color: #e67e22;
        font-size: 1.9rem;
      }
      .effective-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #f6f2ea;
        padding: 6px 14px;
        border-radius: 60px;
        font-size: 0.85rem;
        font-weight: 500;
        color: #b45f2a;
        margin-top: 14px;
        width: fit-content;
      }
      .effective-badge i {
        font-size: 0.8rem;
      }
      .welcome-note {
        background: #fef7e8;
        border-radius: 24px;
        padding: 1rem 1.5rem;
        margin: 1.8rem 0 2rem;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        border: 1px solid #ffe1b3;
      }
      .welcome-note i {
        color: #e67e22;
        font-size: 1.4rem;
        margin-top: 2px;
      }
      .welcome-note p {
        font-size: 0.95rem;
        color: #4a5a4f;
        margin: 0;
      }
      /* sections styling */
      .policy-section {
        margin-bottom: 2rem;
        border-bottom: 1px solid #e9efeb;
        padding-bottom: 1.8rem;
      }
      .policy-section:last-of-type {
        border-bottom: none;
        padding-bottom: 0;
      }
      .section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.4rem;
        font-weight: 700;
        color: #1e3a2f;
        margin-bottom: 1rem;
      }
      .section-title i {
        color: #e67e22;
        font-size: 1.35rem;
        width: 1.8rem;
        text-align: center;
      }
      .policy-section p,
      .policy-section li {
        color: #2c4239;
        font-size: 0.95rem;
        margin-bottom: 0.6rem;
        line-height: 1.55;
      }
      .policy-section ul,
      .policy-section ol {
        margin: 0.8rem 0 0.8rem 1.8rem;
      }
      .policy-section li {
        margin-bottom: 0.4rem;
      }
      .sub-list {
        margin-left: 1.5rem;
        list-style-type: circle;
      }
      .inline-icon {
        margin-right: 6px;
        font-size: 0.85rem;
        color: #e67e22;
      }
      /* contact card */
      .contact-card {
        background: #f9faf8;
        border-radius: 24px;
        padding: 1.5rem;
        margin-top: 2rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        border: 1px solid #e2eae5;
      }
      .contact-left {
        display: flex;
        align-items: center;
        gap: 16px;
      }
      .contact-left i {
        font-size: 2rem;
        color: #e67e22;
      }
      .contact-left div h4 {
        font-weight: 700;
        margin-bottom: 4px;
        color: #1e3a2f;
      }
      .contact-left div p {
        font-size: 0.85rem;
        color: #5f786c;
      }
      .contact-link {
        background: #ffffff;
        padding: 10px 24px;
        border-radius: 48px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        color: #e67e22;
        border: 1px solid #e67e22;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
      }
      .contact-link i {
        font-size: 0.9rem;
      }
      .contact-link:hover {
        background: #e67e22;
        color: white;
        border-color: #e67e22;
      }
      /* simple spacer */
      hr {
        margin: 1rem 0;
        border: 0;
        height: 1px;
        background: linear-gradient(to right, #e0e8e2, transparent);
      }
      /* responsive */
      @media (max-width: 680px) {
        body {
          padding: 1rem;
        }
        .privacy-container {
          padding: 1.5rem;
        }
        .section-title {
          font-size: 1.25rem;
        }
        .policy-header h1 {
          font-size: 1.6rem;
        }
        .contact-card {
          flex-direction: column;
          align-items: flex-start;
        }
      }
      /* simple footer-less: absolutely no global header/nav/footer */
      a {
        text-decoration: none;
      }
    </style>
    <div class="privacy-container">
      <!-- Header area: title only, no global website header / logo bar / navigation -->
      <div class="policy-header">
        <h1>
          <i class="fas fa-shield-alt"></i>
          Privacy Policy
        </h1>
        <div class="effective-badge">
          <i class="fas fa-calendar-alt"></i>
          <span>Effective Date: May 16, 2026</span>
        </div>
      </div>
      <!-- welcome note: no emoji, clean icon -->
      <div class="welcome-note">
        <i class="fas fa-leaf"></i>
        <p>
          Welcome to <strong>Backpacker Bunny</strong> (<i
            class="fas fa-globe"
          ></i>
          backpackerbunny.com). Your privacy is important to us. This Privacy
          Policy explains how we collect, use, and protect your information when
          you use our website and services. By accessing or using this website,
          you agree to the terms of this Privacy Policy.
        </p>
      </div>
      <!-- 1. Information We Collect -->
      <div class="policy-section">
        <div class="section-title">
          <i class="fas fa-database"></i>
          <span>1. Information We Collect</span>
        </div>
        <p>
          <strong>Personal Information</strong><br />When you contact us, submit
          a form, subscribe, or make an inquiry, we may collect:
        </p>
        <ul>
          <li><i class="fas fa-user inline-icon"></i> Full name</li>
          <li><i class="fas fa-envelope inline-icon"></i> Email address</li>
          <li><i class="fas fa-phone-alt inline-icon"></i> Phone number</li>
          <li>
            <i class="fas fa-passport inline-icon"></i> Travel preferences or
            booking details
          </li>
          <li>
            <i class="fas fa-edit inline-icon"></i> Any information you
            voluntarily provide
          </li>
        </ul>
        <p>
          <strong>Non-Personal Information</strong><br />We may automatically
          collect:
        </p>
        <ul>
          <li><i class="fas fa-chrome inline-icon"></i> Browser type</li>
          <li>
            <i class="fas fa-mobile-alt inline-icon"></i> Device information
          </li>
          <li><i class="fas fa-network-wired inline-icon"></i> IP address</li>
          <li><i class="fas fa-chart-line inline-icon"></i> Pages visited</li>
          <li>
            <i class="fas fa-clock inline-icon"></i> Time spent on the website
          </li>
          <li>
            <i class="fas fa-cookie-bite inline-icon"></i> Cookies and analytics
            data
          </li>
        </ul>
      </div>
      <!-- 2. How We Use Your Information -->
      <div class="policy-section">
        <div class="section-title">
          <i class="fas fa-chart-simple"></i>
          <span>2. How We Use Your Information</span>
        </div>
        <p>We use your information to:</p>
        <ul>
          <li>
            <i class="fas fa-reply-all inline-icon"></i> Respond to inquiries
            and travel requests
          </li>
          <li>
            <i class="fas fa-headset inline-icon"></i> Provide customer support
          </li>
          <li>
            <i class="fas fa-chart-line inline-icon"></i> Improve website
            performance and user experience
          </li>
          <li>
            <i class="fas fa-envelope-open-text inline-icon"></i> Send updates,
            offers, or promotional communication
          </li>
          <li>
            <i class="fas fa-ticket-alt inline-icon"></i> Process bookings or
            registrations
          </li>
          <li>
            <i class="fas fa-lock inline-icon"></i> Maintain website security
            and prevent misuse
          </li>
        </ul>
        <p>
          <i class="fas fa-ban inline-icon" style="color: #e67e22"></i>
          <strong
            >We do not sell your personal information to third parties.</strong
          >
        </p>
      </div>
      <!-- 3. Cookies & Tracking Technologies -->
      <div class="policy-section">
        <div class="section-title">
          <i class="fas fa-cookie"></i>
          <span>3. Cookies & Tracking Technologies</span>
        </div>
        <p>Our website may use cookies and similar technologies to:</p>
        <ul>
          <li>
            <i class="fas fa-wrench inline-icon"></i> Improve website
            functionality
          </li>
          <li>
            <i class="fas fa-chart-pie inline-icon"></i> Analyze visitor
            behavior
          </li>
          <li>
            <i class="fas fa-user-check inline-icon"></i> Remember user
            preferences
          </li>
          <li>
            <i class="fas fa-laptop-code inline-icon"></i> Enhance user
            experience
          </li>
        </ul>
        <p>
          You can disable cookies through your browser settings if preferred.
        </p>
      </div>
      <!-- 4. Third-Party Services -->
      <div class="policy-section">
        <div class="section-title">
          <i class="fas fa-share-alt"></i>
          <span>4. Third-Party Services</span>
        </div>
        <p>We may use trusted third-party services such as:</p>
        <ul>
          <li><i class="fab fa-google inline-icon"></i> Google Analytics</li>
          <li>
            <i class="fas fa-credit-card inline-icon"></i> Payment gateways
          </li>
          <li>
            <i class="fas fa-mail-bulk inline-icon"></i> Email marketing tools
          </li>
          <li>
            <i class="fas fa-code-branch inline-icon"></i> Embedded content or
            social media integrations
          </li>
        </ul>
        <p>
          These services may collect information according to their own privacy
          policies.
        </p>
      </div>
      <!-- 5. Data Protection -->
      <div class="policy-section">
        <div class="section-title">
          <i class="fas fa-shield-virus"></i>
          <span>5. Data Protection</span>
        </div>
        <p>
          We take reasonable security measures to protect your information from
          unauthorized access, misuse, or disclosure. However, no internet
          transmission is completely secure, and we cannot guarantee absolute
          security.
        </p>
      </div>
      <!-- 6. Links to External Websites -->
      <div class="policy-section">
        <div class="section-title">
          <i class="fas fa-external-link-alt"></i>
          <span>6. Links to External Websites</span>
        </div>
        <p>
          Our website may contain links to external websites. We are not
          responsible for the privacy practices or content of those third-party
          sites.
        </p>
      </div>
      <!-- 7. Your Rights -->
      <div class="policy-section">
        <div class="section-title">
          <i class="fas fa-gavel"></i>
          <span>7. Your Rights</span>
        </div>
        <p>
          Depending on your location and applicable laws, you may have the right
          to:
        </p>
        <ul>
          <li>
            <i class="fas fa-eye inline-icon"></i> Access your personal data
          </li>
          <li>
            <i class="fas fa-pen inline-icon"></i> Request corrections or
            updates
          </li>
          <li>
            <i class="fas fa-trash-alt inline-icon"></i> Request deletion of
            your data
          </li>
          <li>
            <i class="fas fa-comment-slash inline-icon"></i> Withdraw consent
            for communications
          </li>
        </ul>
        <p>To make any request, contact us using the details below.</p>
      </div>
      <!-- 8. Children’s Privacy -->
      <div class="policy-section">
        <div class="section-title">
          <i class="fas fa-child"></i>
          <span>8. Children’s Privacy</span>
        </div>
        <p>
          Our services are not directed toward children under 13 years of age.
          We do not knowingly collect personal information from children.
        </p>
      </div>
      <!-- 9. Changes to This Privacy Policy -->
      <div class="policy-section">
        <div class="section-title">
          <i class="fas fa-history"></i>
          <span>9. Changes to This Privacy Policy</span>
        </div>
        <p>
          We may update this Privacy Policy from time to time. Any changes will
          be posted on this page with an updated effective date.
        </p>
      </div>
      <!-- 10. Contact Us (icon based, no footer elements) -->
      <div class="contact-card">
        <div class="contact-left">
          <i class="fas fa-paper-plane"></i>
          <div>
            <h4>
              <i class="fas fa-comment-dots" style="font-size: 0.9rem"></i>
              Contact Us
            </h4>
            <p>
              If you have any questions regarding this Privacy Policy, please
              contact us through:
            </p>
          </div>
        </div>
        <a
          href="/contact-us"
          class="contact-link"
        >
          <i class="fas fa-globe"></i> backpackerbunny.com
          <i class="fas fa-arrow-right"></i>
        </a>
      </div>
      <!-- no footer or copyright line — intentionally removed per requirement -->
    </div>
 
<?php include 'footer.php'; ?>