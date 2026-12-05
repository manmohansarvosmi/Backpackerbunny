// Telegram Bot Direct Message & PDF Document Service

const FALLBACK_BOT_TOKEN = "";
const FALLBACK_CHAT_ID = "";

export function getTelegramCredentials() {
  const botToken = (import.meta.env.VITE_TELEGRAM_BOT_TOKEN || FALLBACK_BOT_TOKEN || "").trim();
  const chatId = (import.meta.env.VITE_TELEGRAM_CHAT_ID || FALLBACK_CHAT_ID || "").trim();

  const isConfigured =
    Boolean(botToken) &&
    Boolean(chatId) &&
    !botToken.includes("YOUR_TELEGRAM_BOT_TOKEN") &&
    !chatId.includes("YOUR_TELEGRAM_CHAT_ID");

  return { botToken, chatId, isConfigured };
}

function escapeHtml(value) {
  return String(value ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;");
}

function getCleanWhatsAppNumber(phone) {
  const digits = String(phone || "").replace(/\D/g, "");
  if (digits.length >= 10) {
    return `91${digits.slice(-10)}`;
  }
  return digits;
}

function formatTimestamp() {
  try {
    return new Date().toLocaleString("en-IN", {
      timeZone: "Asia/Kolkata",
      day: "2-digit",
      month: "short",
      year: "numeric",
      hour: "2-digit",
      minute: "2-digit",
      hour12: true
    });
  } catch {
    return new Date().toISOString();
  }
}

/**
 * Template 1: Popup Modal ("Plan Your Adventure")
 */
export function buildPopupTelegramMessage({
  fullname,
  phone,
  email,
  destination,
  startDate,
  travelers,
  refId
}) {
  const waNum = getCleanWhatsAppNumber(phone);
  const pageUrl = typeof window !== "undefined" ? window.location.href : "Website";

  return [
    `🏔️ <b>NEW ADVENTURE INQUIRY — BACKPACKER BUNNY</b>`,
    `━━━━━━━━━━━━━━━━━━━━━━`,
    refId ? `🆔 <b>Quote Ref:</b> <code>${escapeHtml(refId)}</code>` : "",
    `📌 <b>Source:</b> Popup Quote Form`,
    `👤 <b>Full Name:</b> ${escapeHtml(fullname)}`,
    `📱 <b>WhatsApp Phone:</b> <code>${escapeHtml(phone)}</code>`,
    `📧 <b>Email:</b> ${escapeHtml(email || "Not provided")}`,
    `⛰️ <b>Expedition:</b> ${escapeHtml(destination || "General Inquiry")}`,
    `📅 <b>Travel Date:</b> ${escapeHtml(startDate || "Flexible")}`,
    `👥 <b>No. of Persons:</b> ${escapeHtml(travelers || "1")}`,
    `🔗 <b>Page:</b> ${escapeHtml(pageUrl)}`,
    `🕒 <b>Time:</b> ${escapeHtml(formatTimestamp())}`,
    `━━━━━━━━━━━━━━━━━━━━━━`,
    waNum ? `⚡ <b>Quick WhatsApp:</b> https://wa.me/${waNum}` : ""
  ]
    .filter(Boolean)
    .join("\n");
}

/**
 * Template 2: Contact Us Page ("Send a Message")
 */
export function buildContactTelegramMessage({
  fullname,
  phone,
  email,
  pkg,
  travelDate,
  message,
  refId
}) {
  const waNum = getCleanWhatsAppNumber(phone);
  const pageUrl = typeof window !== "undefined" ? window.location.href : "Contact Page";
  const trimmedMsg = String(message || "").slice(0, 320);

  return [
    `📩 <b>NEW CONTACT MESSAGE — BACKPACKER BUNNY</b>`,
    `━━━━━━━━━━━━━━━━━━━━━━`,
    refId ? `🆔 <b>Quote Ref:</b> <code>${escapeHtml(refId)}</code>` : "",
    `📌 <b>Source:</b> Contact Us Page`,
    `👤 <b>Full Name:</b> ${escapeHtml(fullname)}`,
    `📱 <b>WhatsApp Phone:</b> <code>${escapeHtml(phone)}</code>`,
    `📧 <b>Email:</b> ${escapeHtml(email || "Not provided")}`,
    `⛰️ <b>Expedition:</b> ${escapeHtml(pkg || "Not specified")}`,
    `📅 <b>Preferred Dates:</b> ${escapeHtml(travelDate || "Flexible")}`,
    trimmedMsg ? `💬 <b>Message:</b> <blockquote>${escapeHtml(trimmedMsg)}</blockquote>` : "",
    `🔗 <b>Page:</b> ${escapeHtml(pageUrl)}`,
    `🕒 <b>Time:</b> ${escapeHtml(formatTimestamp())}`,
    `━━━━━━━━━━━━━━━━━━━━━━`,
    waNum ? `⚡ <b>Quick WhatsApp:</b> https://wa.me/${waNum}` : ""
  ]
    .filter(Boolean)
    .join("\n");
}

/**
 * Sends a formatted HTML text message via Telegram Bot API.
 */
export async function sendTelegramMessage(htmlText) {
  const { botToken, chatId, isConfigured } = getTelegramCredentials();

  if (!isConfigured) {
    console.warn(
      "[Telegram Bot] VITE_TELEGRAM_BOT_TOKEN or VITE_TELEGRAM_CHAT_ID is not set in .env"
    );
    return { ok: false, skipped: true, error: "Telegram credentials not configured" };
  }

  const endpoint = `https://api.telegram.org/bot${botToken}/sendMessage`;
  const response = await fetch(endpoint, {
    method: "POST",
    headers: {
      "Content-Type": "application/json"
    },
    body: JSON.stringify({
      chat_id: chatId,
      text: htmlText,
      parse_mode: "HTML",
      disable_web_page_preview: true
    })
  });

  const data = await response.json();
  if (!response.ok || !data.ok) {
    throw new Error(data.description || "Failed to send message via Telegram Bot");
  }

  return { ok: true, result: data.result };
}

/**
 * Sends the generated PDF document + summary caption directly via Telegram Bot API.
 */
export async function sendTelegramDocument(pdfBlob, filename, captionHtml = "") {
  const { botToken, chatId, isConfigured } = getTelegramCredentials();

  if (!isConfigured) {
    console.warn(
      "[Telegram Bot] VITE_TELEGRAM_BOT_TOKEN or VITE_TELEGRAM_CHAT_ID is not set in .env"
    );
    return { ok: false, skipped: true, error: "Telegram credentials not configured" };
  }

  const formData = new FormData();
  formData.append("chat_id", chatId);
  formData.append("document", pdfBlob, filename);
  if (captionHtml) {
    // Telegram caption limit is 1024 characters; strip tags if truncation is needed so HTML stays valid
    const safeCaption =
      captionHtml.length <= 1024
        ? captionHtml
        : captionHtml.replace(/<[^>]*>/g, "").slice(0, 1020) + "...";
    formData.append("caption", safeCaption);
    if (captionHtml.length <= 1024) {
      formData.append("parse_mode", "HTML");
    }
  }

  const endpoint = `https://api.telegram.org/bot${botToken}/sendDocument`;
  const response = await fetch(endpoint, {
    method: "POST",
    body: formData
  });

  const data = await response.json();
  if (!response.ok || !data.ok) {
    throw new Error(data.description || "Failed to send PDF via Telegram Bot");
  }

  return { ok: true, result: data.result };
}
