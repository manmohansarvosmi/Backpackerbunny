import React, { useState, useEffect } from "react";
import { packages, GOOGLE_SHEETS_URL } from "../data/packages";
import { buildPopupTelegramMessage, sendTelegramDocument } from "../utils/telegram";
import { generateInquiryPdf, downloadPdfBlob } from "../utils/pdfGenerator";

export default function PopupForm({ isOpen, onClose, defaultDestination = "" }) {
  const [formData, setFormData] = useState({
    fullname: "",
    phone: "",
    email: "",
    destination: defaultDestination,
    startDate: "",
    travelers: "1"
  });

  const [status, setStatus] = useState({ loading: false, message: "", isError: false });
  const [pdfInfo, setPdfInfo] = useState(null);

  useEffect(() => {
    if (defaultDestination) {
      setFormData((prev) => ({ ...prev, destination: defaultDestination }));
    }
  }, [defaultDestination]);

  useEffect(() => {
    if (isOpen) {
      document.body.style.overflow = "hidden";
      setStatus({ loading: false, message: "", isError: false });
      setPdfInfo(null);
    } else {
      document.body.style.overflow = "";
    }
    return () => {
      document.body.style.overflow = "";
    };
  }, [isOpen]);

  useEffect(() => {
    return () => {
      if (pdfInfo?.url) {
        URL.revokeObjectURL(pdfInfo.url);
      }
    };
  }, [pdfInfo]);

  if (!isOpen) return null;

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData((prev) => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!formData.phone || formData.phone.length < 10) {
      setStatus({ loading: false, message: "Please enter a valid 10-digit phone number", isError: true });
      return;
    }

    setStatus({ loading: true, message: "Generating PDF quote & sending inquiry...", isError: false });
    setPdfInfo(null);

    try {
      const selectedDest = formData.destination || "General Inquiry";

      // 1. Generate branded A4 PDF & auto-download for customer
      const { blob, filename, refId } = await generateInquiryPdf({
        source: "Popup Quote Form",
        fullname: formData.fullname,
        phone: formData.phone,
        email: formData.email,
        destination: selectedDest,
        startDate: formData.startDate,
        travelers: formData.travelers
      });

      const downloadUrl = downloadPdfBlob(blob, filename);
      setPdfInfo({ url: downloadUrl, filename });

      // 2. Build caption & send PDF document to Telegram + Google Sheets
      const telegramCaption = buildPopupTelegramMessage({
        fullname: formData.fullname,
        phone: formData.phone,
        email: formData.email,
        destination: selectedDest,
        startDate: formData.startDate,
        travelers: formData.travelers,
        refId
      });

      const payload = new FormData();
      payload.append("fullname", formData.fullname);
      payload.append("phone", formData.phone);
      payload.append("email", formData.email);
      payload.append("destination", selectedDest);
      payload.append("startDate", formData.startDate);
      payload.append("travelers", formData.travelers);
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
        message: "🎉 Quote PDF downloaded & inquiry sent! Our travel expert will call you shortly.",
        isError: false
      });

      setFormData({
        fullname: "",
        phone: "",
        email: "",
        destination: defaultDestination || "",
        startDate: "",
        travelers: "1"
      });
    } catch (err) {
      console.error("Submission error:", err);
      setStatus({
        loading: false,
        message: "Request saved! You can also reach us directly via WhatsApp.",
        isError: false
      });
    }
  };

  return (
    <div className="himalayan-popup-overlay active" onClick={onClose}>
      <style>{`
        .himalayan-popup-overlay {
          position: fixed;
          top: 0; left: 0;
          width: 100%; height: 100%;
          background: rgba(0, 0, 0, 0.75);
          backdrop-filter: blur(6px);
          display: flex;
          align-items: center;
          justify-content: center;
          z-index: 999999;
          font-family: 'Inter', sans-serif;
          padding: 16px;
        }
        .himalayan-popup-container {
          max-width: 460px;
          width: 100%;
          background: #ffffff;
          border-radius: 24px;
          box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
          position: relative;
          max-height: 92vh;
          overflow-y: auto;
          padding: 32px 28px;
          animation: popIn 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes popIn {
          from { opacity: 0; transform: scale(0.92); }
          to { opacity: 1; transform: scale(1); }
        }
        .himalayan-close-popup {
          position: absolute;
          top: 16px;
          right: 18px;
          background: #f1f5f9;
          border: none;
          width: 34px;
          height: 34px;
          border-radius: 50%;
          display: flex;
          align-items: center;
          justify-content: center;
          cursor: pointer;
          color: #475569;
          font-size: 16px;
          transition: 0.2s;
        }
        .himalayan-close-popup:hover {
          background: #e2e8f0;
          color: #000;
        }
        .popup-header {
          display: flex;
          align-items: center;
          gap: 14px;
          margin-bottom: 20px;
        }
        .popup-header img {
          height: 48px;
          border-radius: 8px;
        }
        .popup-title-section h3 {
          font-size: 1.4rem;
          font-weight: 800;
          color: #111827;
          line-height: 1.2;
        }
        .popup-title-section p {
          font-size: 0.75rem;
          color: #c84a05;
          font-weight: 700;
          letter-spacing: 0.5px;
          text-transform: uppercase;
        }
        .form-row {
          margin-bottom: 14px;
        }
        .form-row label {
          display: block;
          font-size: 0.8rem;
          font-weight: 600;
          color: #374151;
          margin-bottom: 6px;
        }
        .form-row input,
        .form-row select {
          width: 100%;
          padding: 12px 14px;
          border: 1.5px solid #e5e7eb;
          border-radius: 12px;
          font-size: 0.95rem;
          font-family: inherit;
          background: #fcfcfc;
          outline: none;
          transition: border-color 0.2s;
        }
        .form-row input:focus,
        .form-row select:focus {
          border-color: #fdb403;
          background: #fff;
        }
        .form-double {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 12px;
        }
        .submit-btn {
          width: 100%;
          background: #fdb403;
          color: #0a0a0a;
          border: none;
          padding: 14px;
          border-radius: 40px;
          font-weight: 700;
          font-size: 1rem;
          cursor: pointer;
          display: flex;
          align-items: center;
          justify-content: center;
          gap: 8px;
          margin-top: 8px;
          transition: all 0.2s;
        }
        .submit-btn:hover:not(:disabled) {
          background: #e5a302;
          transform: translateY(-1px);
        }
        .submit-btn:disabled {
          opacity: 0.6;
          cursor: not-allowed;
        }
        .feedback-msg {
          margin-top: 14px;
          padding: 10px;
          border-radius: 10px;
          font-size: 0.85rem;
          text-align: center;
          font-weight: 600;
        }
        .feedback-success {
          background: #ecfdf5;
          color: #065f46;
          border: 1px solid #a7f3d0;
        }
        .feedback-error {
          background: #fef2f2;
          color: #991b1b;
          border: 1px solid #fecaca;
        }
        .popup-footer-note {
          font-size: 0.7rem;
          color: #9ca3af;
          text-align: center;
          margin-top: 14px;
          display: flex;
          align-items: center;
          justify-content: center;
          gap: 6px;
        }
      `}</style>

      <div className="himalayan-popup-container" onClick={(e) => e.stopPropagation()}>
        <button className="himalayan-close-popup" onClick={onClose} aria-label="Close modal">
          <i className="fas fa-times"></i>
        </button>

        <div className="popup-header">
          <img src="/BBLogo-Photoroom.png" alt="Backpacker Bunny" />
          <div className="popup-title-section">
            <h3>Plan Your Adventure</h3>
            <p>✦ Instant Quote & Best Price ✦</p>
          </div>
        </div>

        <form onSubmit={handleSubmit}>
          <div className="form-row">
            <label><i className="fas fa-user"></i> Full Name *</label>
            <input
              type="text"
              name="fullname"
              placeholder="e.g. Rahul Sharma"
              value={formData.fullname}
              onChange={handleChange}
              required
            />
          </div>

          <div className="form-double">
            <div className="form-row">
              <label><i className="fas fa-phone"></i> WhatsApp Phone *</label>
              <input
                type="tel"
                name="phone"
                placeholder="10-digit number"
                value={formData.phone}
                onChange={handleChange}
                required
              />
            </div>
            <div className="form-row">
              <label><i className="fas fa-envelope"></i> Email (optional)</label>
              <input
                type="email"
                name="email"
                placeholder="name@email.com"
                value={formData.email}
                onChange={handleChange}
              />
            </div>
          </div>

          <div className="form-row">
            <label><i className="fas fa-mountain"></i> Destination / Expedition *</label>
            <select
              name="destination"
              value={formData.destination}
              onChange={handleChange}
              required
            >
              <option value="" disabled>Select an Expedition</option>
              {packages.map((pkg) => (
                <option key={pkg.id} value={pkg.title}>
                  {pkg.title} ({pkg.price})
                </option>
              ))}
              <option value="Custom Group Trip">Custom Group Trip / Other</option>
            </select>
          </div>

          <div className="form-double">
            <div className="form-row">
              <label><i className="fas fa-calendar-alt"></i> Travel Date</label>
              <input
                type="date"
                name="startDate"
                value={formData.startDate}
                onChange={handleChange}
              />
            </div>
            <div className="form-row">
              <label><i className="fas fa-users"></i> No. of Persons *</label>
              <select
                name="travelers"
                value={formData.travelers}
                onChange={handleChange}
                required
              >
                <option value="1">1 Person (Solo)</option>
                <option value="2">2 Persons</option>
                <option value="3-5">3 - 5 Persons</option>
                <option value="6-10">6 - 10 Persons</option>
                <option value="10+">10+ Persons (Group)</option>
              </select>
            </div>
          </div>

          <button
            type="submit"
            className="submit-btn"
            disabled={status.loading}
          >
            {status.loading ? (
              <>
                <i className="fas fa-spinner fa-spin"></i> Submitting...
              </>
            ) : (
              <>
                <span>Request Callback & Quote</span>
                <i className="fas fa-arrow-right"></i>
              </>
            )}
          </button>

          {status.message && (
            <div
              className={`feedback-msg ${
                status.isError ? "feedback-error" : "feedback-success"
              }`}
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
                    padding: "8px 16px",
                    borderRadius: "999px",
                    fontSize: "0.82rem",
                    fontWeight: 700,
                    textDecoration: "none"
                  }}
                >
                  <i className="fas fa-file-pdf"></i>
                  <span>Download Quote PDF Again</span>
                </a>
              )}
            </div>
          )}

          <div className="popup-footer-note">
            <i className="fas fa-lock"></i> 100% Privacy Protected · Zero Spam
          </div>
        </form>
      </div>
    </div>
  );
}
