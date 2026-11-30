/**
 * UI + motion refresh: hero entrance and pointer-reactive blobs.
 * Progressive: without this file (or with reduced motion) the page renders fully.
 */
(function () {
  "use strict";

  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  const hero = document.querySelector(".hero");
  if (!hero) return;

  // Hide only once JS is confirmed running, then reveal on the next frame
  hero.querySelectorAll(".content h2, .content .lead, .cta-buttons, .hero-stats").forEach(function (el, i) {
    el.setAttribute("data-hero", "");
    el.style.setProperty("--i", i);
  });
  document.documentElement.classList.add("motion-ready");
  requestAnimationFrame(function () {
    requestAnimationFrame(function () { hero.classList.add("is-in"); });
  });

  // Blobs follow the pointer gently (fine pointers only)
  const image = hero.querySelector(".hero-image");
  if (image && window.matchMedia("(pointer: fine)").matches) {
    hero.addEventListener("pointermove", function (e) {
      const r = hero.getBoundingClientRect();
      image.style.setProperty("--mx", ((e.clientX - r.left) / r.width - 0.5).toFixed(3));
      image.style.setProperty("--my", ((e.clientY - r.top) / r.height - 0.5).toFixed(3));
    });
    hero.addEventListener("pointerleave", function () {
      image.style.setProperty("--mx", 0);
      image.style.setProperty("--my", 0);
    });
  }
})();
