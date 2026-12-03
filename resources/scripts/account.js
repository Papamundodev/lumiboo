/**
 * Compte client — formulaire de personnalisation.
 * « Je ne souhaite pas… » : [data-account-without-group] / [data-account-without] / [data-account-without-target].
 * Nom du fichier choisi : [data-account-file] / [data-account-file-name].
 */
function bindWithoutToggles(root = document) {
  root.querySelectorAll("[data-account-without-group]").forEach((group) => {
    const box = group.querySelector("[data-account-without]");
    const target = group.querySelector("[data-account-without-target]");

    if (!box || !target) {
      return;
    }

    const sync = () => {
      target.hidden = box.checked;
    };

    box.addEventListener("change", sync);
    sync();
  });
}

function bindFileNames(root = document) {
  root.querySelectorAll("[data-account-file]").forEach((input) => {
    const label = input.closest("label");
    const name = label?.querySelector("[data-account-file-name]");
    const upload = input.closest(".perso-upload");
    let objectUrl = null;

    input.addEventListener("change", () => {
      const file = input.files?.[0];

      if (name) {
        name.textContent = file?.name ?? "";
      }

      if (!file || !upload || !label) {
        return;
      }

      let current = upload.querySelector(".perso-upload-current");

      if (!current) {
        current = document.createElement("div");
        current.className = "perso-upload-current img-container";
        current.appendChild(document.createElement("img"));
        upload.insertBefore(current, label);
      }

      const img = current.querySelector("img");

      if (!img) {
        return;
      }

      if (objectUrl) {
        URL.revokeObjectURL(objectUrl);
      }

      objectUrl = URL.createObjectURL(file);
      // srcset would otherwise keep the previously saved image displayed.
      img.removeAttribute("srcset");
      img.removeAttribute("sizes");
      img.src = objectUrl;
      img.alt = file.name;
    });
  });
}

function bindProgressSteppers(root = document) {
  const steppers = root.querySelectorAll("[data-account-progress]");

  if (!steppers.length) {
    return;
  }

  if (
    window.matchMedia("(prefers-reduced-motion: reduce)").matches ||
    !("IntersectionObserver" in window)
  ) {
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) {
          return;
        }

        const stepper =
          entry.target.querySelector("[data-account-progress]") ?? entry.target;
        stepper.classList.add("is-in-view");
        observer.unobserve(entry.target);
      });
    },
    { threshold: 0.2 },
  );

  steppers.forEach((stepper) => {
    if (!stepper.querySelector(".account-progress-step.is-done")) {
      return;
    }

    stepper.classList.add("is-animated");
    observer.observe(stepper.closest(".account-card") ?? stepper);
  });
}

function bindTemplateRadios(root = document) {
  const groups = root.querySelectorAll(".account-templates");

  if (!groups.length) {
    return;
  }

  let tabDirection = null;

  document.addEventListener(
    "keydown",
    (event) => {
      if (event.key === "Tab") {
        tabDirection = event.shiftKey ? "backward" : "forward";
      } else {
        tabDirection = null;
      }
    },
    true,
  );

  document.addEventListener(
    "pointerdown",
    () => {
      tabDirection = null;
    },
    true,
  );

  groups.forEach((group) => {
    const getRadios = () =>
      Array.from(group.querySelectorAll('input[type="radio"]:not(:disabled)'));

    group.addEventListener("focusin", (event) => {
      if (!tabDirection || group.contains(event.relatedTarget)) {
        return;
      }

      const radios = getRadios();

      if (!radios.length) {
        return;
      }

      const target =
        tabDirection === "backward" ? radios[radios.length - 1] : radios[0];
      tabDirection = null;

      if (event.target !== target) {
        target.focus();
      }
    });

    group.addEventListener("keydown", (event) => {
      const radio = event.target.closest('input[type="radio"]');

      if (!radio || radio.disabled) {
        return;
      }

      if (event.key === "Tab") {
        const radios = getRadios();
        const index = radios.indexOf(radio);

        if (index === -1) {
          return;
        }

        const nextIndex = event.shiftKey ? index - 1 : index + 1;

        if (nextIndex >= 0 && nextIndex < radios.length) {
          event.preventDefault();
          tabDirection = null;
          radios[nextIndex].focus();
        }

        return;
      }

      if (event.key === "Enter" || event.key === " ") {
        event.preventDefault();

        if (!radio.checked) {
          radio.checked = true;
          radio.dispatchEvent(new Event("change", { bubbles: true }));
        }
      }
    });
  });
}

bindWithoutToggles();
bindFileNames();
bindProgressSteppers();
