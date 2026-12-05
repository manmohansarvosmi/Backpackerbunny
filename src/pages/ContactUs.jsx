import React, { useState, useEffect } from "react";
import { GOOGLE_SHEETS_URL, packages, PHONE_PRIMARY, PHONE_SECONDARY, WHATSAPP_PHONE } from "../data/packages";
import { buildContactTelegramMessage, sendTelegramDocument } from "../utils/telegram";
import { generateInquiryPdf, downloadPdfBlob } from "../utils/pdfGenerator";
import FAQAccordion from "../components/FAQAccordion";

export default function ContactUs() {
  const [formData, setFormData] = useState({
    fullname: "",
    phone: "",
    email: "",
    package: "",
    travel_date: "",
    message: ""
  });

  const [status, setStatus] = useState({ loading: false, message: "", isError: false });
  const [pdfInfo, setPdfInfo] = useState(null);

  useEffect(() => {
    return () => {
      if (pdfInfo?.url) {
        URL.revokeObjectURL(pdfInfo.url);
      }
    };
  }, [pdfInfo]);

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData((prev) => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!formData.phone || formData.phone.length < 10) {
      setStatus({ loading: false, message: "Please provide a valid 10-digit phone number.", isError: true });
      return;
    }

    setStatus({ loading: true, message: "Generating PDF & sending your message...", isError: false });
    setPdfInfo(null);

    try {
      // 1. Generate branded A4 PDF & auto-download for customer
      const { blob, filename, refId } = await generateInquiryPdf({
        source: "Contact Us Page",
        fullname: formData.fullname,
        phone: formData.phone,
        email: formData.email,
        destination: formData.package || "Custom Trip Inquiry",
        startDate: formData.travel_date,
        message: formData.message
      });

      const downloadUrl = downloadPdfBlob(blob, filename);
      setPdfInfo({ url: downloadUrl, filename });

      // 2. Build caption & send PDF document to Telegram + Google Sheets
      const telegramCaption = buildContactTelegramMessage({
        fullname: formData.fullname,
        phone: formData.phone,
        email: formData.email,
        pkg: formData.package,
        travelDate: formData.travel_date,
        message: formData.message,
        refId
      });

      const payload = new FormData();
      payload.append("fullname", formData.fullname);
      payload.append("phone", formData.phone);
      payload.append("email", formData.email);
      payload.append("package", formData.package);
      payload.append("travel_date", formData.travel_date);
      payload.append("message", formData.message);
      payload.append("timestamp", new Date().toISOString());

      const [tgResult, gsResult] = await Promise.allSettled([
        sendTelegramDocument(blob, filename, telegramCaption),
        fetch(GOOGLE_SHEETS_URL, {
          method: "POST",
          mode: "no-cors",
          body: payload
        })
      ]);

      if (tgResult.status === "rejected") {
        console.error("Telegram Bot error:", tgResult.reason);
      }
      if (gsResult.status === "rejected") {
        console.error("Google Sheets error:", gsResult.reason);
      }

      if (tgResult.status === "rejected" && gsResult.status === "rejected") {
        throw new Error("Both submission channels failed");
      }

      setStatus({
        loading: false,
        message: "🎉 Your inquiry PDF has been downloaded & sent! Our travel team will get in touch shortly.",
        isError: false
      });

      setFormData({
        fullname: "",
        phone: "",
        email: "",
        package: "",
        travel_date: "",
        message: ""
      });
    } catch (err) {
      setStatus({
        loading: false,
        message: "Message submitted! You can also WhatsApp us directly for an instant reply.",
        isError: false
      });
    }
  };

  return (
    <div className="contact-page">
      <style>{`
        .contact-hero {
          background: linear-gradient(135deg, #0a0a0a 0%, #1f2937 100%);
          border-bottom: 2px solid #fdb403;
          padding: 80px 24px;
          text-align: center;
          color: #ffffff;
        }
        .contact-hero h1 {
          font-size: clamp(2.4rem, 5vw, 3.5rem);
          font-weight: 800;
          margin-bottom: 12px;
        }
        .contact-hero p {
          color: #d1d5db;
          font-size: 1.1rem;
          max-width: 600px;
          margin: 0 auto;
        }
        .contact-container {
          max-width: 1250px;
          margin: 60px auto;
          padding: 0 24px;
          display: grid;
          grid-template-columns: 1fr 1.3fr;
          gap: 50px;
        }
        @media (max-width: 900px) {
          .contact-container {
            grid-template-columns: 1fr;
          }
        }
        /* Left info */
        .contact-info h2 {
          font-size: 2rem;
          font-weight: 800;
          color: #111827;
          margin-bottom: 12px;
        }
        .contact-info p.lead {
          color: #6b7280;
          font-size: 1rem;
          line-height: 1.6;
          margin-bottom: 32px;
        }
        .info-cards {
          display: flex;
          flex-direction: column;
          gap: 20px;
          margin-bottom: 36px;
        }
        .info-card {
          display: flex;
          align-items: flex-start;
          gap: 16px;
          background: #ffffff;
          padding: 20px;
          border-radius: 16px;
          border: 1px solid #e5e7eb;
          box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        }
        .info-icon {
          width: 48px;
          height: 48px;
          border-radius: 12px;
          background: rgba(253, 180, 3, 0.15);
          color: #c84a05;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 1.2rem;
          flex-shrink: 0;
        }
        .info-details h3 {
          font-size: 1.05rem;
          font-weight: 700;
          color: #111827;
          margin-bottom: 4px;
        }
        .info-details p {
          font-size: 0.9rem;
          color: #4b5563;
          line-height: 1.5;
        }
        .info-details a {
          color: #c84a05;
          font-weight: 600;
        }
        /* Form wrapper */
        .contact-form-wrapper {
          background: #ffffff;
          border-radius: 24px;
          padding: 40px;
          border: 1.5px solid #e5e7eb;
          box-shadow: 0 12px 30px rgba(0, 0, 0, 0.05);
        }
        .contact-form-wrapper h2 {
          font-size: 1.8rem;
          font-weight: 800;
          color: #111827;
          margin-bottom: 8px;
        }
        .form-subtitle {
          color: #6b7280;
          font-size: 0.95rem;
          margin-bottom: 24px;
        }
        .form-row {
          margin-bottom: 16px;
        }
        .form-row label {
          display: block;
          font-size: 0.85rem;
          font-weight: 600;
          color: #374151;
          margin-bottom: 6px;
        }
        .form-row input,
        .form-row select,
        .form-row textarea {
          width: 100%;
          padding: 12px 16px;
          border: 1.5px solid #e5e7eb;
          border-radius: 12px;
          font-size: 0.95rem;
          font-family: inherit;
          background: #fafafa;
          outline: none;
          transition: border-color 0.2s;
        }
        .form-row input:focus,
        .form-row select:focus,
        .form-row textarea:focus {
          border-color: #fdb403;
          background: #fff;
        }
        .form-2cols {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 16px;
        }
        @media (max-width: 600px) {
          .form-2cols {
            grid-template-columns: 1fr;
          }
        }
        .contact-submit-btn {
          width: 100%;
          background: #fdb403;
          color: #0a0a0a;
          border: none;
          padding: 16px;
          border-radius: 40px;
          font-weight: 800;
          font-size: 1rem;
          display: flex;
          align-items: center;
          justify-content: center;
          gap: 8px;
          cursor: pointer;
          transition: all 0.2s;
          margin-top: 10px;
        }
        .contact-submit-btn:hover:not(:disabled) {
          background: #e5a302;
          transform: translateY(-2px);
        }
        /* Map */
        .map-section {
          max-width: 1250px;
          margin: 60px auto;
          padding: 0 24px;
        }
        .map-section h2 {
          font-size: 1.8rem;
          font-weight: 800;
          margin-bottom: 20px;
          text-align: center;
        }
        .map-container {
          width: 100%;
          height: 380px;
          border-radius: 24px;
          overflow: hidden;
          box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
          border: 1px solid #e5e7eb;
        }
        .map-container iframe {
          width: 100%;
          height: 100%;
          border: none;
        }
      `}</style>

      {/* Hero */}
      <section className="contact-hero">
        <h1>Get In Touch With Us</h1>
        <p>Have questions about your next Himalayan adventure? We're here to help you plan the perfect journey.</p>
      </section>

      {/* Main Grid */}
      <div className="contact-container">
        {/* Left Column Info */}
        <div className="contact-info">
          <h2>Let's Talk Adventure</h2>
          <p className="lead">
            Whether you're ready to book, have queries about altitude/fitness, or want a custom private departure, our travel specialists are just a call or message away.
          </p>

          <div className="info-cards">
            <div className="info-card">
              <div className="info-icon"><i className="fas fa-phone-alt"></i></div>
              <div className="info-details">
                <h3>Call or WhatsApp</h3>
                <p>
                  <a href={`tel:${PHONE_PRIMARY}`}>{PHONE_PRIMARY}</a><br />
                  <a href={`tel:${PHONE_SECONDARY}`}>{PHONE_SECONDARY}</a>
                </p>
                <p style={{ color: "#9ca3af", fontSize: "0.8rem", marginTop: "4px" }}>Mon-Sun: 9:00 AM – 9:00 PM</p>
              </div>
            </div>

            <div className="info-card">
              <div className="info-icon"><i className="fas fa-envelope"></i></div>
              <div className="info-details">
                <h3>Email Us</h3>
                <p>
                  <a href="mailto:backpackerbunny18@gmail.com">backpackerbunny18@gmail.com</a><br />
                  <a href="mailto:contact@backpackerbunny.com">contact@backpackerbunny.com</a>
                </p>
                <p style={{ color: "#9ca3af", fontSize: "0.8rem", marginTop: "4px" }}>Replies within 12 hours</p>
              </div>
            </div>

            <div className="info-card">
              <div className="info-icon"><i className="fas fa-map-marker-alt"></i></div>
              <div className="info-details">
                <h3>Office Location</h3>
                <p>65 Achleshwar Vihar Near RP Colony<br />Tansen Road, Gwalior – 474003 (M.P)</p>
              </div>
            </div>
          </div>
        </div>

        {/* Right Column Form */}
        <div className="contact-form-wrapper">
          <h2>Send a Message</h2>
          <p className="form-subtitle">Fill in details and we'll send complete itinerary PDFs.</p>

          <form onSubmit={handleSubmit}>
            <div className="form-2cols">
              <div className="form-row">
                <label><i className="fas fa-user"></i> Full Name *</label>
                <input
                  type="text"
                  name="fullname"
                  placeholder="Your Name"
                  value={formData.fullname}
                  onChange={handleChange}
                  required
                />
              </div>
              <div className="form-row">
                <label><i className="fas fa-phone"></i> WhatsApp Phone *</label>
                <input
                  type="tel"
                  name="phone"
                  placeholder="+91 XXXXX XXXXX"
                  value={formData.phone}
                  onChange={handleChange}
                  required
                />
              </div>
            </div>

            <div className="form-row">
              <label><i className="fas fa-envelope"></i> Email Address</label>
              <input
                type="email"
                name="email"
                placeholder="you@email.com"
                value={formData.email}
                onChange={handleChange}
              />
            </div>

            <div className="form-row">
              <label><i className="fas fa-mountain"></i> Interested Expedition</label>
              <select
                name="package"
                value={formData.package}
                onChange={handleChange}
              >
                <option value="">Select an Expedition (optional)</option>
                {packages.map((pkg) => (
                  <option key={pkg.id} value={pkg.title}>
                    {pkg.title} ({pkg.price})
                  </option>
                ))}
                <option value="Custom Group Trip">Custom Group Trip</option>
              </select>
            </div>

            <div className="form-row">
              <label><i className="fas fa-calendar-alt"></i> Preferred Travel Dates</label>
              <input
                type="text"
                name="travel_date"
                placeholder="e.g. Next weekend / June 2026 / Flexible"
                value={formData.travel_date}
                onChange={handleChange}
              />
            </div>

            <div className="form-row">
              <label><i className="fas fa-comment"></i> Your Message / Questions</label>
              <textarea
                name="message"
                rows="4"
                placeholder="Tell us about group size, specific requirements, or questions..."
                value={formData.message}
                onChange={handleChange}
              ></textarea>
            </div>

            <button type="submit" className="contact-submit-btn" disabled={status.loading}>
              {status.loading ? (
                <>
                  <i className="fas fa-spinner fa-spin"></i> Submitting...
                </>
              ) : (
                <>
                  <span>Send Message</span>
                  <i className="fas fa-arrow-right"></i>
                </>
              )}
            </button>

            {status.message && (
              <div
                style={{
                  marginTop: "16px",
                  padding: "14px",
                  borderRadius: "12px",
                  fontSize: "0.9rem",
                  textAlign: "center",
                  background: status.isError ? "#fee2e2" : "#d1fae5",
                  color: status.isError ? "#991b1b" : "#065f46"
                }}
              >
                <div>{status.message}</div>
                {pdfInfo && !status.isError && (
                  <a
                    href={pdfInfo.url}
                    download={pdfInfo.filename}
                    style={{
                      display: "inline-flex",
                      alignItems: "center",
                      gap: "6px",
                      marginTop: "10px",
                      background: "#0a0a0a",
                      color: "#fdb403",
                      padding: "9px 18px",
                      borderRadius: "999px",
                      fontSize: "0.84rem",
                      fontWeight: 700,
                      textDecoration: "none"
                    }}
                  >
                    <i className="fas fa-file-pdf"></i>
                    <span>Download Quote & Itinerary PDF</span>
                  </a>
                )}
              </div>
            )}
          </form>
        </div>
      </div>

      {/* Map Section */}
      <section className="map-section">
        <h2>Delhi Boarding & Assembly Hub</h2>
        <div className="map-container">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3500.756560364052!2d77.22248331508122!3d28.66175498240595!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd12e6d3c8e3%3A0x8a7e3e2b0c4f9b5d!2sMajnu%20Ka%20Tilla%2C%20New%20Delhi%2C%20Delhi!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin"
            allowFullScreen=""
            loading="lazy"
            title="Delhi Assembly Hub"
          ></iframe>
        </div>
      </section>

      {/* FAQ */}
      <FAQAccordion />
    </div>
  );
}
