const formMessages =
  document.getElementById("cf-form-messages") ||
  document.getElementById("sr-form-messages");

if (formMessages) {
  const scrollToMessages = () => {
    const behavior = window.matchMedia("(prefers-reduced-motion: reduce)").matches
      ? "auto"
      : "smooth";
    formMessages.scrollIntoView({ behavior, block: "start" });
  };

  if (document.readyState === "complete") {
    scrollToMessages();
  } else {
    window.addEventListener("load", scrollToMessages, { once: true });
  }
}

const dateFrom = document.getElementById("sr_date_from");
const dateTo = document.getElementById("sr_date_to");

if (dateFrom && dateTo) {
  const syncDateBounds = () => {
    if (dateFrom.value) {
      dateTo.min = dateFrom.value;
      if (dateTo.value && dateTo.value < dateFrom.value) {
        dateTo.value = dateFrom.value;
      }
    } else {
      dateTo.removeAttribute("min");
    }
  };

  dateFrom.addEventListener("change", syncDateBounds);
  syncDateBounds();
}
