import { jsPDF } from "jspdf";
import { packages, PHONE_PRIMARY, PHONE_SECONDARY } from "../data/packages";

/**
 * Sanitize text for jsPDF standard Helvetica (Latin-1 safe)
 * Replaces Rupee symbol, arrows, dashes, and unsupported emojis cleanly.
 */
function cleanPdfText(value) {
  return String(value ?? "")
    .replace(/₹/g, "Rs. ")
    .replace(/→/g, "->")
    .replace(/[–—]/g, "-")
    .replace(/[“”]/g, '"')
    .replace(/[‘’]/g, "'")
    .replace(/•/g, "-")
    .replace(/[^\x20-\x7E\n\r]/g, "")
    .replace(/\s+/g, " ")
    .trim();
}

function cleanMultiLinePdfText(value) {
  return String(value ?? "")
    .replace(/₹/g, "Rs. ")
    .replace(/→/g, "->")
    .replace(/[–—]/g, "-")
    .replace(/[“”]/g, '"')
    .replace(/[‘’]/g, "'")
    .replace(/[^\x20-\x7E\n\r]/g, "")
    .trim();
}

function loadImageAsDataUrl(url) {
  return new Promise((resolve) => {
    try {
      const img = new Image();
      img.crossOrigin = "anonymous";
      const timeout = setTimeout(() => resolve(null), 2000);

      img.onload = () => {
        clearTimeout(timeout);
        try {
          const canvas = document.createElement("canvas");
          canvas.width = img.naturalWidth || img.width;
          canvas.height = img.naturalHeight || img.height;
          const ctx = canvas.getContext("2d");
          ctx.drawImage(img, 0, 0);
          resolve({
            dataUrl: canvas.toDataURL("image/png"),
            width: canvas.width,
            height: canvas.height
          });
        } catch {
          resolve(null);
        }
      };

      img.onerror = () => {
        clearTimeout(timeout);
        resolve(null);
      };

      img.src = url;
    } catch {
      resolve(null);
    }
  });
}

function findMatchedPackage(destinationName) {
  if (!destinationName) return null;
  const target = destinationName.toLowerCase().trim();
  return (
    packages.find(
      (p) =>
        p.title.toLowerCase() === target ||
        p.slug.toLowerCase() === target ||
        target.includes(p.title.toLowerCase()) ||
        p.title.toLowerCase().includes(target)
    ) || null
  );
}

function getISTDateString() {
  try {
    return cleanPdfText(
      new Date().toLocaleString("en-IN", {
        timeZone: "Asia/Kolkata",
        day: "2-digit",
        month: "short",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
        hour12: true
      })
    );
  } catch {
    return new Date().toISOString().slice(0, 16).replace("T", " ");
  }
}

/**
 * Generates a branded A4 Backpacker Bunny Inquiry & Itinerary PDF.
 * Returns { blob, filename, matchedPkg, refId }.
 */
export async function generateInquiryPdf({
  source = "Website Inquiry",
  fullname = "",
  phone = "",
  email = "",
  destination = "",
  startDate = "",
  travelers = "",
  message = ""
}) {
  const doc = new jsPDF({ orientation: "portrait", unit: "mm", format: "a4" });
  const pageWidth = doc.internal.pageSize.getWidth();
  const pageHeight = doc.internal.pageSize.getHeight();
  const margin = 14;
  const contentWidth = pageWidth - margin * 2;

  const refId = `BB-${Date.now().toString().slice(-6)}`;
  const dateStr = getISTDateString();
  const matchedPkg = findMatchedPackage(destination);

  const ensureSpace = (neededHeight, currentY) => {
    if (currentY + neededHeight > pageHeight - 20) {
      doc.addPage();
      // Subtle top accent bar on subsequent pages
      doc.setFillColor(10, 10, 10);
      doc.rect(0, 0, pageWidth, 12, "F");
      doc.setFillColor(253, 180, 3);
      doc.rect(0, 12, pageWidth, 1.5, "F");
      doc.setFont("helvetica", "bold");
      doc.setFontSize(8.5);
      doc.setTextColor(253, 180, 3);
      doc.text("BACKPACKER BUNNY  |  TRIP INQUIRY & ITINERARY QUOTE", margin, 8);
      doc.setTextColor(220, 220, 220);
      doc.text(`Ref: ${refId}`, pageWidth - margin, 8, { align: "right" });
      return 22;
    }
    return currentY;
  };

  // --- 1. TOP LUXURY HEADER BANNER ---
  doc.setFillColor(10, 10, 10);
  doc.rect(0, 0, pageWidth, 38, "F");
  doc.setFillColor(253, 180, 3);
  doc.rect(0, 38, pageWidth, 2, "F");

  // Logo image
  const logoImg = await loadImageAsDataUrl("/BBLogo-Photoroom.png");
  let textStartX = margin;
  if (logoImg && logoImg.dataUrl) {
    const logoH = 20;
    const logoW = Math.min(28, (logoImg.width / logoImg.height) * logoH);
    doc.addImage(logoImg.dataUrl, "PNG", margin, 9, logoW, logoH);
    textStartX = margin + logoW + 5;
  }

  doc.setFont("helvetica", "bold");
  doc.setFontSize(17);
  doc.setTextColor(253, 180, 3);
  doc.text("BACKPACKER BUNNY", textStartX, 17);

  doc.setFont("helvetica", "normal");
  doc.setFontSize(8.5);
  doc.setTextColor(215, 215, 215);
  doc.text("YOU PACK IT, WE BACK IT  |  HIMALAYAN EXPEDITIONS", textStartX, 23);
  doc.setFontSize(8);
  doc.setTextColor(175, 175, 175);
  doc.text(`Call / WhatsApp: ${PHONE_PRIMARY}  |  ${PHONE_SECONDARY}`, textStartX, 29);

  // Right Badge
  doc.setFillColor(253, 180, 3);
  doc.roundedRect(pageWidth - margin - 48, 8, 48, 7.5, 2, 2, "F");
  doc.setFont("helvetica", "bold");
  doc.setFontSize(8);
  doc.setTextColor(10, 10, 10);
  doc.text("INQUIRY & QUOTE", pageWidth - margin - 24, 13.2, { align: "center" });

  doc.setFont("helvetica", "normal");
  doc.setFontSize(8);
  doc.setTextColor(235, 235, 235);
  doc.text(`Ref ID: ${refId}`, pageWidth - margin, 22.5, { align: "right" });
  doc.text(`Date: ${dateStr}`, pageWidth - margin, 28, { align: "right" });

  let y = 48;

  // --- 2. TRAVELER & INQUIRY DETAILS CARD ---
  doc.setFont("helvetica", "bold");
  doc.setFontSize(11);
  doc.setTextColor(17, 24, 39);
  doc.text("TRAVELER & TRIP INQUIRY DETAILS", margin, y);
  y += 4;

  const boxStartY = y;
  const colW = contentWidth / 2 - 4;
  const leftX = margin + 6;
  const rightX = margin + contentWidth / 2 + 4;

  const detailsRows = [
    ["Full Name", cleanPdfText(fullname) || "Not provided", "Source", cleanPdfText(source)],
    ["WhatsApp / Phone", cleanPdfText(phone) || "Not provided", "Email", cleanPdfText(email) || "Not provided"],
    [
      "Expedition / Trip",
      cleanPdfText(destination) || "General Himalayan Inquiry",
      "Travel Date",
      cleanPdfText(startDate) || "Flexible"
    ],
    [
      "Group Size",
      travelers ? `${cleanPdfText(travelers)} Person(s)` : "To be decided",
      "Quote Status",
      "Confirmed Request Received"
    ]
  ];

  // Pre-calculate card height
  let cardHeight = 8;
  detailsRows.forEach(([l1, v1, l2, v2]) => {
    const lines1 = doc.splitTextToSize(v1, colW - 4);
    const lines2 = doc.splitTextToSize(v2, colW - 4);
    const rowH = Math.max(lines1.length, lines2.length) * 4.5 + 7;
    cardHeight += rowH;
  });

  doc.setFillColor(250, 248, 243);
  doc.setDrawColor(235, 228, 210);
  doc.roundedRect(margin, boxStartY, contentWidth, cardHeight, 3, 3, "FD");

  // Left gold stripe
  doc.setFillColor(253, 180, 3);
  doc.rect(margin, boxStartY, 2.2, cardHeight, "F");

  let rowY = boxStartY + 7;
  detailsRows.forEach(([l1, v1, l2, v2]) => {
    doc.setFont("helvetica", "bold");
    doc.setFontSize(7.5);
    doc.setTextColor(154, 64, 5);
    doc.text(l1.toUpperCase(), leftX, rowY);
    doc.text(l2.toUpperCase(), rightX, rowY);

    doc.setFont("helvetica", "bold");
    doc.setFontSize(9.5);
    doc.setTextColor(17, 24, 39);
    const lines1 = doc.splitTextToSize(v1, colW - 4);
    const lines2 = doc.splitTextToSize(v2, colW - 4);
    doc.text(lines1, leftX, rowY + 4.5);
    doc.text(lines2, rightX, rowY + 4.5);

    rowY += Math.max(lines1.length, lines2.length) * 4.5 + 7;
  });

  y = boxStartY + cardHeight + 8;

  // --- Optional Message Box (from Contact Us) ---
  if (message && cleanMultiLinePdfText(message)) {
    const cleanMsg = cleanMultiLinePdfText(message);
    const msgLines = doc.splitTextToSize(cleanMsg, contentWidth - 12);
    const msgBoxH = msgLines.length * 4.8 + 12;
    y = ensureSpace(msgBoxH + 8, y);

    doc.setFillColor(248, 250, 252);
    doc.setDrawColor(226, 232, 240);
    doc.roundedRect(margin, y, contentWidth, msgBoxH, 3, 3, "FD");

    doc.setFont("helvetica", "bold");
    doc.setFontSize(8);
    doc.setTextColor(154, 64, 5);
    doc.text("TRAVELER MESSAGE / SPECIAL REQUIREMENTS", margin + 6, y + 6.5);

    doc.setFont("helvetica", "normal");
    doc.setFontSize(9.2);
    doc.setTextColor(55, 65, 81);
    doc.text(msgLines, margin + 6, y + 12);

    y += msgBoxH + 8;
  }

  // --- 3. MATCHED PACKAGE ITINERARY & INCLUSIONS ---
  if (matchedPkg) {
    y = ensureSpace(45, y);

    // Package Banner Box
    doc.setFillColor(17, 17, 19);
    doc.roundedRect(margin, y, contentWidth, 22, 3, 3, "F");

    doc.setFont("helvetica", "bold");
    doc.setFontSize(11.5);
    doc.setTextColor(253, 180, 3);
    doc.text(cleanPdfText(matchedPkg.title), margin + 6, y + 8.5);

    doc.setFont("helvetica", "normal");
    doc.setFontSize(8.5);
    doc.setTextColor(220, 220, 220);
    doc.text(
      cleanPdfText(`Route: ${matchedPkg.tagline}  |  Duration: ${matchedPkg.duration}`),
      margin + 6,
      y + 15.5
    );

    // Price pill on right
    doc.setFillColor(253, 180, 3);
    doc.roundedRect(pageWidth - margin - 42, y + 5, 36, 12, 2, 2, "F");
    doc.setFont("helvetica", "bold");
    doc.setFontSize(10.5);
    doc.setTextColor(10, 10, 10);
    doc.text(cleanPdfText(matchedPkg.price), pageWidth - margin - 24, y + 11.5, { align: "center" });
    doc.setFontSize(6.5);
    doc.text("PER PERSON", pageWidth - margin - 24, y + 15.5, { align: "center" });

    y += 29;

    // Inclusions
    if (matchedPkg.inclusions && matchedPkg.inclusions.length > 0) {
      y = ensureSpace(28, y);
      doc.setFont("helvetica", "bold");
      doc.setFontSize(10.5);
      doc.setTextColor(17, 24, 39);
      doc.text("PACKAGE INCLUSIONS", margin, y);
      y += 5;

      matchedPkg.inclusions.forEach((inc) => {
        const lineText = cleanPdfText(`${inc.title}: ${inc.desc}`);
        const wrapped = doc.splitTextToSize(lineText, contentWidth - 10);
        const rowH = wrapped.length * 4.5 + 2;
        y = ensureSpace(rowH, y);

        doc.setFillColor(253, 180, 3);
        doc.circle(margin + 3, y - 1.2, 1.1, "F");

        doc.setFont("helvetica", "normal");
        doc.setFontSize(9);
        doc.setTextColor(55, 65, 81);
        doc.text(wrapped, margin + 7, y);
        y += rowH;
      });

      y += 5;
    }

    // Day-by-Day Itinerary
    if (matchedPkg.itinerary && matchedPkg.itinerary.length > 0) {
      y = ensureSpace(24, y);
      doc.setFont("helvetica", "bold");
      doc.setFontSize(10.5);
      doc.setTextColor(17, 24, 39);
      doc.text("DAY-BY-DAY ITINERARY OVERVIEW", margin, y);
      y += 6;

      matchedPkg.itinerary.forEach((step) => {
        const stepTitle = cleanPdfText(step.title);
        const stepDesc = cleanPdfText(step.desc);
        const descLines = doc.splitTextToSize(stepDesc, contentWidth - 14);
        const itemH = descLines.length * 4.3 + 11;
        y = ensureSpace(itemH + 3, y);

        doc.setFillColor(255, 253, 247);
        doc.setDrawColor(245, 232, 195);
        doc.roundedRect(margin, y, contentWidth, itemH, 2.5, 2.5, "FD");

        doc.setFont("helvetica", "bold");
        doc.setFontSize(9.2);
        doc.setTextColor(180, 68, 5);
        doc.text(stepTitle, margin + 5, y + 6);

        if (step.badge) {
          doc.setFont("helvetica", "bold");
          doc.setFontSize(7.5);
          doc.setTextColor(100, 116, 139);
          doc.text(cleanPdfText(step.badge), pageWidth - margin - 5, y + 6, { align: "right" });
        }

        doc.setFont("helvetica", "normal");
        doc.setFontSize(8.5);
        doc.setTextColor(75, 85, 99);
        doc.text(descLines, margin + 5, y + 11.2);

        y += itemH + 3.5;
      });
    }
  }

  // --- 4. BOOKING & CONTACT FOOTER BOX ---
  y = ensureSpace(32, y + 4);
  doc.setFillColor(254, 243, 199);
  doc.setDrawColor(253, 180, 3);
  doc.roundedRect(margin, y, contentWidth, 24, 3, 3, "FD");

  doc.setFont("helvetica", "bold");
  doc.setFontSize(9.5);
  doc.setTextColor(17, 24, 39);
  doc.text("HOW TO CONFIRM YOUR SEAT & SUPPORT", margin + 6, y + 7.5);

  doc.setFont("helvetica", "normal");
  doc.setFontSize(8.5);
  doc.setTextColor(55, 65, 81);
  doc.text(
    "Our trip coordinator will contact you shortly on WhatsApp / Call with batch dates & payment link.",
    margin + 6,
    y + 13.5
  );
  doc.setFont("helvetica", "bold");
  doc.text(
    `WhatsApp: ${PHONE_SECONDARY}  |  Call: ${PHONE_PRIMARY}  |  Email: contact@backpackerbunny.com`,
    margin + 6,
    y + 19.5
  );

  // Page footer on every page
  const totalPages = doc.internal.getNumberOfPages();
  for (let i = 1; i <= totalPages; i++) {
    doc.setPage(i);
    doc.setFont("helvetica", "normal");
    doc.setFontSize(7.5);
    doc.setTextColor(130, 130, 130);
    doc.text(
      `Backpacker Bunny | Manali, Himachal Pradesh | Page ${i} of ${totalPages}`,
      pageWidth / 2,
      pageHeight - 8,
      { align: "center" }
    );
  }

  const safeName = (cleanPdfText(fullname) || "Traveler")
    .replace(/[^a-zA-Z0-9]+/g, "-")
    .replace(/^-|-$/g, "");
  const filename = `Backpacker-Bunny-Quote-${safeName}-${refId}.pdf`;
  const blob = doc.output("blob");

  return { blob, filename, matchedPkg, refId };
}

/**
 * Triggers instant PDF download in the customer's browser.
 */
export function downloadPdfBlob(blob, filename) {
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  return url;
}
