/**
 * Scroll top button
 */
let scrollTop = document.querySelector(".scroll-top");

function toggleScrollTop() {
  if (scrollTop) {
    window.scrollY > 100
      ? scrollTop.classList.add("active")
      : scrollTop.classList.remove("active");
  }
}
scrollTop.addEventListener("click", (e) => {
  e.preventDefault();
  window.scrollTo({
    top: 0,
    behavior: "smooth",
  });
});

window.addEventListener("load", toggleScrollTop);
document.addEventListener("scroll", toggleScrollTop);

/**
 * Sticky header active state on scroll
 */
const headerContainer = document.querySelector(".header-container");

function toggleHeaderContainerActive() {
  if (!headerContainer) return;
  const y = window.scrollY;
  if (y > 100) {
    headerContainer.classList.add("active");
  } else if (y < 20) {
    headerContainer.classList.remove("active");
  }
  // between 20 and 100: do nothing, keep the current state
}

window.addEventListener("load", toggleHeaderContainerActive);
document.addEventListener("scroll", toggleHeaderContainerActive, {
  passive: true,
});

/**
 * Run flying decoration animations only while their box is in view
 */
const animatedBoxes = document.querySelectorAll(".animation-moving");

if (animatedBoxes.length) {
  const animationObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        entry.target.classList.toggle("is-in-view", entry.isIntersecting);
      });
    },
    // Decorations are offset up to -25vh above the box, so trigger a bit early
    { rootMargin: "25% 0px 25% 0px" },
  );

  animatedBoxes.forEach((box) => animationObserver.observe(box));
}

const desktopNav = document.querySelector(".navmenu-desktop");

if (desktopNav) {
  const OPEN_DELAY = 200;
  const SWITCH_DELAY = 80;
  const CLOSE_DELAY = 200;

  const dropdowns = Array.from(desktopNav.querySelectorAll(".dropdown-nav"))
    .map((el) => {
      const trigger = el.querySelector(".dropdown-title[aria-controls]");
      const panel = trigger
        ? document.getElementById(trigger.getAttribute("aria-controls"))
        : null;
      return trigger && panel
        ? {
            el,
            trigger,
            panel,
            hoverBlocked: false,
            openTimer: null,
            closeTimer: null,
          }
        : null;
    })
    .filter(Boolean);

  const hasOpenDropdown = () =>
    dropdowns.some(
      (item) => !item.panel.hidden || item.el.classList.contains("is-open"),
    );

  const closeDropdown = (
    item,
    { restoreFocus = false, blockHover = false } = {},
  ) => {
    clearTimeout(item.openTimer);
    clearTimeout(item.closeTimer);
    if (blockHover) item.hoverBlocked = true;
    if (item.panel.hidden && !item.el.classList.contains("is-open")) return;
    item.el.classList.remove("is-open");
    item.trigger.setAttribute("aria-expanded", "false");
    item.panel.hidden = true;
    if (restoreFocus) item.trigger.focus();
  };

  const openDropdown = (item) => {
    clearTimeout(item.openTimer);
    clearTimeout(item.closeTimer);
    dropdowns.forEach((other) => {
      if (other !== item) closeDropdown(other);
    });
    item.panel.hidden = false;
    item.trigger.setAttribute("aria-expanded", "true");
    item.el.classList.add("is-open");
  };

  dropdowns.forEach((item) => {
    item.trigger.addEventListener("click", () => {
      clearTimeout(item.openTimer);
      const isOpen = item.trigger.getAttribute("aria-expanded") === "true";
      if (isOpen) {
        closeDropdown(item, { blockHover: true });
      } else {
        item.hoverBlocked = false;
        openDropdown(item);
      }
    });

    item.el.addEventListener("pointerenter", (e) => {
      if (e.pointerType !== "mouse") return;
      clearTimeout(item.closeTimer);
      if (item.hoverBlocked || item.el.classList.contains("is-open")) return;
      clearTimeout(item.openTimer);
      const delay = hasOpenDropdown() ? SWITCH_DELAY : OPEN_DELAY;
      item.openTimer = setTimeout(() => {
        if (!item.hoverBlocked) openDropdown(item);
      }, delay);
    });

    item.el.addEventListener("pointerleave", (e) => {
      if (e.pointerType !== "mouse") return;
      clearTimeout(item.openTimer);
      item.hoverBlocked = false;
      if (item.el.contains(document.activeElement)) return;
      item.closeTimer = setTimeout(() => {
        if (!item.el.contains(document.activeElement)) closeDropdown(item);
      }, CLOSE_DELAY);
    });

    item.el.addEventListener("focusout", (e) => {
      if (e.relatedTarget && !item.el.contains(e.relatedTarget)) {
        closeDropdown(item);
      }
    });

    item.panel.addEventListener("click", (e) => {
      const link = e.target.closest("a[href]");
      if (link && link.hash && link.pathname === window.location.pathname) {
        closeDropdown(item, { blockHover: true });
      }
    });
  });

  document.addEventListener("keydown", (e) => {
    if (e.key !== "Escape") return;
    dropdowns.forEach((item) => {
      clearTimeout(item.openTimer);
      if (item.trigger.getAttribute("aria-expanded") === "true") {
        const focusInside = item.el.contains(document.activeElement);
        closeDropdown(item, { restoreFocus: focusInside, blockHover: true });
      }
    });
  });

  document.addEventListener("pointerdown", (e) => {
    dropdowns.forEach((item) => {
      if (!item.el.contains(e.target)) closeDropdown(item);
    });
  });
}

const revealItems = document.querySelectorAll(".reveal-item");
if (revealItems.length > 0) {
  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  );
  if (prefersReducedMotion.matches) {
    revealItems.forEach((item) => item.classList.add("is-revealed"));
  } else if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-revealed");
            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "0px 0px -10% 0px", threshold: 0.15 },
    );
    revealItems.forEach((item) => revealObserver.observe(item));
  } else {
    revealItems.forEach((item) => item.classList.add("is-revealed"));
  }
}

const revealItemsLeft = document.querySelectorAll(".reveal-item-left");
if (revealItemsLeft.length > 0) {
  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  );
  if (prefersReducedMotion.matches) {
    revealItemsLeft.forEach((item) => item.classList.add("is-revealed"));
  } else if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-revealed");
            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "0px 0px -10% 0px", threshold: 0.15 },
    );
    revealItemsLeft.forEach((item) => revealObserver.observe(item));
  } else {
    revealItemsLeft.forEach((item) => item.classList.add("is-revealed"));
  }
}

const revealItemsRight = document.querySelectorAll(".reveal-item-right");
if (revealItemsRight.length > 0) {
  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  );
  if (prefersReducedMotion.matches) {
    revealItemsRight.forEach((item) => item.classList.add("is-revealed"));
  } else if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-revealed");
            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "0px 0px -10% 0px", threshold: 0.15 },
    );
    revealItemsRight.forEach((item) => revealObserver.observe(item));
  } else {
    revealItemsRight.forEach((item) => item.classList.add("is-revealed"));
  }
}

const revealButtonSecondary = document.querySelectorAll(
  ".button-background-secondary",
);
if (revealButtonSecondary.length > 0) {
  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  );
  if (prefersReducedMotion.matches) {
    revealButtonSecondary.forEach((item) => item.classList.add("is-revealed"));
  } else if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-revealed");
            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "0px 0px -10% 0px", threshold: 0.15 },
    );
    revealButtonSecondary.forEach((item) => revealObserver.observe(item));
  } else {
    revealButtonSecondary.forEach((item) => item.classList.add("is-revealed"));
  }
}
