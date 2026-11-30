// Er. Shikhar Joshi — small progressive enhancements. The page works fully without this file.
(function () {
  "use strict";

  // Header rule appears once the page scrolls
  var header = document.querySelector(".site-header");
  if (header) {
    var onScroll = function () { header.classList.toggle("is-scrolled", window.scrollY > 8); };
    document.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  // Hero entrance: one authored moment, skipped for reduced motion
  var hero = document.querySelector(".hero");
  if (hero && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    hero.querySelectorAll("[data-rise]").forEach(function (el, i) { el.style.setProperty("--i", i); });
    document.documentElement.classList.add("motion");
    requestAnimationFrame(function () {
      requestAnimationFrame(function () { hero.classList.add("is-in"); });
    });
  }

  // Contact form: Netlify Forms, submitted in place. Without JS it posts to /thanks.html.
  var form = document.querySelector("form[name='contact']");
  if (!form) return;
  var status = form.querySelector(".form-status");
  var button = form.querySelector("button[type='submit']");
  var show = function (msg, kind) {
    status.textContent = msg;
    status.className = "form-status" + (kind ? " is-" + kind : "");
  };

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    if (!form.checkValidity()) { form.reportValidity(); return; }
    button.setAttribute("aria-busy", "true");
    show("Sending…");
    fetch("/", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams(new FormData(form)).toString()
    }).then(function (res) {
      if (res.ok) {
        form.reset();
        show("Thanks, your message is on its way. I'll reply by email.", "ok");
      } else {
        show("That didn't go through. Try again, or email joshishikhar05@gmail.com.", "error");
      }
    }).catch(function () {
      show("Couldn't reach the server. Check your connection, or email joshishikhar05@gmail.com.", "error");
    }).finally(function () {
      button.removeAttribute("aria-busy");
    });
  });
})();
