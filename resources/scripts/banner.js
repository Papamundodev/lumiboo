const scrollers = document.querySelectorAll(".section-banner .scroller");
// Below ~40px/s the movement is under 1px per frame and looks jerky.
const SCROLL_SPEED_PX_PER_SECOND = 50;
const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

if (scrollers.length > 0 && !prefersReducedMotion) {
  addInfiniteScroll();

  window.addEventListener("load", () => {
    scrollers.forEach((scroller) => {
      setScrollDistance(scroller);
    });
  });
}

function addInfiniteScroll() {
  scrollers.forEach((scroller) => {
    const scrollerInner = scroller.querySelector(".scroller-inner");
    if (scrollerInner === null || scrollerInner.children.length === 0) {
      return;
    }
    scroller.setAttribute("data-infinite-scroll", "true");
    const scrollerContent = Array.from(scrollerInner.children);
    scroller.dataset.originalCount = String(scrollerContent.length);

    setScrollDistance(scroller);
    for (let copy = 0; copy < 2; copy++) {
      scrollerContent.forEach((child) => {
        const duplicatedChild = child.cloneNode(true);
        duplicatedChild.setAttribute("aria-hidden", "true");
        duplicatedChild.inert = true;
        scrollerInner.appendChild(duplicatedChild);
      });
    }
  });
}

function setScrollDistance(scroller) {
  const scrollerInner = scroller.querySelector(".scroller-inner");
  const originalCount = Number(scroller.dataset.originalCount || 0);
  if (originalCount === 0) {
    return;
  }
  const children = Array.from(scrollerInner.children).slice(0, originalCount);
  const originalWidth = children.reduce((total, child) => {
    return total + child.getBoundingClientRect().width;
  }, 0);
  if (originalWidth > 0) {
    scroller.style.setProperty("--scroll-distance", `${originalWidth}px`);
    scroller.style.setProperty(
      "--scroll-duration",
      `${originalWidth / SCROLL_SPEED_PX_PER_SECOND}s`
    );
  }
}
