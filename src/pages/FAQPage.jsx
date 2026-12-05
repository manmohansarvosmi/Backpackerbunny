import React, { useState } from "react";
import { Link } from "react-router-dom";
import ReelsSection from "../components/ReelsSection";
import ReviewsMarquee from "../components/ReviewsMarquee";
import PopupForm from "../components/PopupForm";

export default function FAQPage() {
  const [activeCategory, setActiveCategory] = useState("all");
  const [modalOpen, setModalOpen] = useState(false);
  const [openItems, setOpenItems] = useState({});

  const faqData = [
    {
      id: 1,
      cat: "bookings",
      q: "How do I book a tour with Backpacker Bunny?",
      a: "Booking is very simple! Browse through our expeditions, click 'Book Now' or 'Get in Touch', and enter your basic details. Our trip coordinator will send you the itinerary PDF, confirm seat availability, and guide you through payment."
    },
    {
      id: 2,
      cat: "bookings",
      q: "How much advance payment is required?",
      a: "You can lock in your seat by paying an advance booking deposit of ₹2,000 to ₹3,000 per person. The remaining balance can be cleared 3 days prior to departure or at the time of boarding in Delhi."
    },
    {
      id: 3,
      cat: "solo",
      q: "I am traveling solo. Will I feel comfortable?",
      a: "Absolutely! Over 40% of our travelers are solo backpackers (both men and women). We promote a friendly, inclusive tribe culture where everyone hangs out, shares meals, and bonds. You'll never feel alone!"
    },
    {
      id: 4,
      cat: "stays",
      q: "What type of accommodation is provided?",
      a: "We provide neat, pre-vetted 3-star boutique hotels in Manali and Shimla, and luxury Swiss alpine tents with attached western washrooms at high-altitude locations like Chandratal and Jispa."
    },
    {
      id: 5,
      cat: "safety",
      q: "What happens if someone feels altitude sickness (AMS)?",
      a: "Our team carries emergency medical first aid and portable oxygen cylinders. Our itineraries are carefully planned to include proper acclimatization stops. Our trip leads are trained to recognize AMS symptoms early."
    },
    {
      id: 6,
      cat: "gear",
      q: "What clothing and gear should I pack?",
      a: "We recommend thermal innerwear, a fleece sweatshirt, a heavy windproof/waterproof jacket, comfortable trekking shoes with good grip, sunglasses (to protect against snow reflection), personal medicines, and a high-capacity power bank."
    },
    {
      id: 7,
      cat: "transport",
      q: "Where is the boarding and drop-off point in Delhi?",
      a: "Boarding typically happens at Majnu Ka Tilla or Kashmiri Gate Metro Station in Delhi between 6:00 PM and 8:30 PM. Exact bus details and coordinator contact are shared on WhatsApp on the morning of departure."
    },
    {
      id: 8,
      cat: "transport",
      q: "What vehicle is used for the mountain journey?",
      a: "For Delhi to Manali and return, we use Premium AC Volvo semi-sleeper buses. For mountain internal circuits (Chandratal, Zanskar, Rohtang), we use high-clearance 4x4 vehicles or 12/17-seater luxury Tempo Travellers driven by experienced mountain drivers."
    }
  ];

  const filteredFaqs =
    activeCategory === "all"
      ? faqData
      : faqData.filter((item) => item.cat === activeCategory);

  const toggleItem = (id) => {
    setOpenItems((prev) => ({ ...prev, [id]: !prev[id] }));
  };

  return (
    <div className="faq-page">
      <style>{`
        .faq-page-header {
          position: relative;
          background: linear-gradient(105deg, rgba(10, 10, 10, 0.85) 0%, rgba(200, 74, 5, 0.55) 100%),
            url("https://images.unsplash.com/photo-1539635278303-d4002c07eae3?q=80&w=2070&auto=format") center/cover no-repeat;
          min-height: 380px;
          display: flex;
          align-items: center;
          justify-content: center;
          text-align: center;
          border-bottom: 2px solid #fdb403;
          padding: 40px 24px;
        }
        .faq-hero-box {
          max-width: 800px;
          color: #ffffff;
        }
        .faq-hero-box h1 {
          font-size: clamp(2.4rem, 5vw, 3.6rem);
          font-weight: 800;
          margin-bottom: 14px;
        }
        .faq-hero-box p {
          font-size: 1.1rem;
          color: #e5e7eb;
          line-height: 1.6;
        }
        /* Filter tabs */
        .faq-categories {
          max-width: 900px;
          margin: 40px auto 0;
          padding: 0 24px;
          display: flex;
          justify-content: center;
          gap: 10px;
          flex-wrap: wrap;
        }
        .cat-btn {
          padding: 10px 20px;
          border-radius: 40px;
          font-size: 0.85rem;
          font-weight: 700;
          border: 1.5px solid #e5e7eb;
          background: #ffffff;
          color: #4b5563;
          cursor: pointer;
          transition: all 0.2s;
        }
        .cat-btn.active, .cat-btn:hover {
          background: #fdb403;
          color: #0a0a0a;
          border-color: #fdb403;
        }
        /* FAQ list */
        .faq-list-container {
          max-width: 900px;
          margin: 40px auto 80px;
          padding: 0 24px;
          display: flex;
          flex-direction: column;
          gap: 16px;
        }
        .faq-card {
          background: #ffffff;
          border-radius: 16px;
          border: 1.5px solid #e5e7eb;
          overflow: hidden;
          transition: all 0.2s;
        }
        .faq-card.open {
          border-color: #fdb403;
          box-shadow: 0 8px 24px rgba(253, 180, 3, 0.12);
        }
        .faq-q-btn {
          width: 100%;
          padding: 22px 24px;
          text-align: left;
          font-size: 1.1rem;
          font-weight: 700;
          color: #111827;
          display: flex;
          align-items: center;
          justify-content: space-between;
          cursor: pointer;
        }
        .faq-q-btn i {
          width: 28px;
          height: 28px;
          border-radius: 50%;
          background: #f3f4f6;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 12px;
          transition: transform 0.2s;
          flex-shrink: 0;
        }
        .faq-card.open .faq-q-btn i {
          background: #fdb403;
          color: #0a0a0a;
          transform: rotate(180deg);
        }
        .faq-a-content {
          padding: 0 24px 22px;
          font-size: 0.95rem;
          color: #4b5563;
          line-height: 1.65;
        }
      `}</style>

      {/* Header */}
      <div className="faq-page-header">
        <div className="faq-hero-box">
          <h1>Himalayan Trip FAQ & Travel Guide</h1>
          <p>
            Find comprehensive answers about bookings, solo travel safety, high-altitude gear, and route logistics.
          </p>
        </div>
      </div>

      {/* Category Filter */}
      <div className="faq-categories">
        <button
          className={`cat-btn ${activeCategory === "all" ? "active" : ""}`}
          onClick={() => setActiveCategory("all")}
        >
          All Questions
        </button>
        <button
          className={`cat-btn ${activeCategory === "bookings" ? "active" : ""}`}
          onClick={() => setActiveCategory("bookings")}
        >
          Bookings & Payments
        </button>
        <button
          className={`cat-btn ${activeCategory === "solo" ? "active" : ""}`}
          onClick={() => setActiveCategory("solo")}
        >
          Solo Travel
        </button>
        <button
          className={`cat-btn ${activeCategory === "stays" ? "active" : ""}`}
          onClick={() => setActiveCategory("stays")}
        >
          Stays & Meals
        </button>
        <button
          className={`cat-btn ${activeCategory === "safety" ? "active" : ""}`}
          onClick={() => setActiveCategory("safety")}
        >
          Safety & AMS
        </button>
        <button
          className={`cat-btn ${activeCategory === "transport" ? "active" : ""}`}
          onClick={() => setActiveCategory("transport")}
        >
          Transportation
        </button>
      </div>

      {/* Accordion */}
      <div className="faq-list-container">
        {filteredFaqs.map((faq) => (
          <div
            key={faq.id}
            className={`faq-card ${openItems[faq.id] ? "open" : ""}`}
          >
            <button className="faq-q-btn" onClick={() => toggleItem(faq.id)}>
              <span>{faq.q}</span>
              <i className="fas fa-chevron-down"></i>
            </button>
            {openItems[faq.id] && (
              <div className="faq-a-content">{faq.a}</div>
            )}
          </div>
        ))}
      </div>

      {/* Reels */}
      <ReelsSection />

      {/* Reviews */}
      <ReviewsMarquee />

      <PopupForm isOpen={modalOpen} onClose={() => setModalOpen(false)} defaultDestination="FAQ Query" />
    </div>
  );
}
