const forms = document.querySelectorAll("form[data-site-key]");

forms.forEach((form) => {
  const siteKey = form.dataset.siteKey || "";
  const recaptchaAction = form.dataset.recaptchaAction || "contact";
  const tokenField = form.querySelector(
    'input[data-recaptcha-token], input[name="cf_recaptcha_token"], input[name="sr_recaptcha_token"]'
  );

  if (siteKey && tokenField) {
    let submitting = false;

    form.addEventListener("submit", (event) => {
      if (submitting) return;
      if (!window.grecaptcha || typeof window.grecaptcha.ready !== "function") {
        return;
      }

      event.preventDefault();
      submitting = true;

      window.grecaptcha.ready(() => {
        window.grecaptcha
          .execute(siteKey, { action: recaptchaAction })
          .then((token) => {
            tokenField.value = token;
            form.submit();
          })
          .catch(() => {
            submitting = false;
          });
      });
    });
  }
});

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
