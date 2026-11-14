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

bindWithoutToggles();
bindFileNames();
