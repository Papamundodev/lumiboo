/**
 * Dev only: breakpoint badge. Keep in sync with resources/styles/utilities/_container.scss
 */
const breakpoints = [
  ["$breakpoint-big", 1800],
  ["$breakpoint-xxxl", 1600],
  ["$breakpoint-xxl", 1440],
  ["$breakpoint-xl", 1200],
  ["$breakpoint-lg", 992],
  ["$breakpoint-md", 768],
  ["$breakpoint-sm", 576],
];

const badge = document.createElement("div");
badge.style.cssText = `
  position: fixed;
  top: 0;
  left: 50%;
  transform: translateX(-50%);
  z-index: 2147483647;
  padding: 2px 10px;
  font: 600 12px/1.6 ui-monospace, Menlo, monospace;
  color: #fff;
  background: rgba(220, 38, 38, 0.9);
  border-radius: 0 0 6px 6px;
  pointer-events: none;
`;

let frame = null;

function update() {
  frame = null;
  const width = window.innerWidth;
  const match = breakpoints.find(([, min]) => width >= min);
  const label = match ? match[0] : "< $breakpoint-sm";
  badge.textContent = `${label} ${width}px`;
}

window.addEventListener(
  "resize",
  () => {
    if (frame === null) frame = requestAnimationFrame(update);
  },
  { passive: true }
);

document.body.appendChild(badge);
update();
