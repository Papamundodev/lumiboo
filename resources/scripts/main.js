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
    { rootMargin: "25% 0px 25% 0px" }
  );

  animatedBoxes.forEach((box) => animationObserver.observe(box));
}
