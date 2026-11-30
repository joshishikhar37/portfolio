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

/**
 * Contact form: Netlify Forms, submitted in place so the visitor stays on the page.
 * Without JS the form still posts normally and lands on /thanks.html.
 */
(function () {
  "use strict";
  const form = document.querySelector(".contact-form-static");
  if (!form) return;
  const status = form.querySelector(".form-status");
  const button = form.querySelector('button[type="submit"]');

  function show(msg, kind) {
    status.textContent = msg;
    status.className = "form-status" + (kind ? " is-" + kind : "");
  }

  form.addEventListener("submit", async function (e) {
    e.preventDefault();
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    button.setAttribute("aria-busy", "true");
    show("Sending…");
    try {
      const res = await fetch("/", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams(new FormData(form)).toString(),
      });
      if (res.ok) {
        form.reset();
        show("Thanks, your message is on its way. I'll reply by email.", "ok");
      } else {
        show("That didn't go through. Try again, or email joshishikhar05@gmail.com.", "error");
      }
    } catch (err) {
      show("Couldn't reach the server. Check your connection, or email joshishikhar05@gmail.com.", "error");
    } finally {
      button.removeAttribute("aria-busy");
    }
  });
})();
