// Er. Shikhar Joshi — small progressive enhancements. The page works fully without this file.
(function () {
  "use strict";

  var root = document.documentElement;
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var systemDark = window.matchMedia("(prefers-color-scheme: dark)");

  /* ---------- Theme toggle (light / dark), remembered per visitor ---------- */
  var toggle = document.querySelector(".theme-toggle");
  function isDark() {
    var t = root.dataset.theme;
    return t ? t === "dark" : systemDark.matches;
  }
  function paintToggle() {
    var dark = isDark();
    root.classList.toggle("is-dark", dark);
    if (toggle) toggle.setAttribute("aria-label", dark ? "Switch to light theme" : "Switch to dark theme");
  }
  if (toggle) {
    toggle.hidden = false;
    toggle.addEventListener("click", function () {
      var next = isDark() ? "light" : "dark";
      root.dataset.theme = next;
      try { localStorage.setItem("theme", next); } catch (e) {}
      paintToggle();
    });
  }
  if (systemDark.addEventListener) systemDark.addEventListener("change", paintToggle);
  paintToggle();

  /* ---------- Years of experience, counted from the first job ---------- */
  document.querySelectorAll(".years[data-since]").forEach(function (el) {
    var parts = el.getAttribute("data-since").split("-");
    var since = new Date(+parts[0], (+parts[1] || 1) - 1, 1);
    var now = new Date();
    var years = now.getFullYear() - since.getFullYear() - (now.getMonth() < since.getMonth() ? 1 : 0);
    if (years > 0) el.textContent = String(years);
  });

  /* ---------- Header rule once scrolled ---------- */
  var header = document.querySelector(".site-header");
  if (header) {
    var onScroll = function () { header.classList.toggle("is-scrolled", window.scrollY > 8); };
    document.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  /* ---------- Working hours in the visitor's time zone ---------- */
  // 9:00–17:00 Kathmandu (UTC+5:45) = 03:15–11:15 UTC
  var WORK_START_UTC = 3 * 60 + 15;
  var WORK_LEN = 8 * 60;
  var hours = document.querySelector(".hours");
  if (hours) {
    var day = 24 * 60;
    var localOffset = -new Date().getTimezoneOffset(); // minutes east of UTC
    var start = ((WORK_START_UTC + localOffset) % day + day) % day;
    var tz = "";
    try { tz = Intl.DateTimeFormat().resolvedOptions().timeZone || ""; } catch (e) {}

    var fmt = function (mins) {
      var d = new Date();
      d.setHours(Math.floor(mins / 60) % 24, mins % 60, 0, 0);
      return d.toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
    };

    var local = hours.querySelector(".hours-local");
    var note = hours.querySelector(".hours-note");
    var label = hours.querySelector(".hours-tz");
    var sameZone = tz === "Asia/Kathmandu" || tz === "Asia/Katmandu";
    if (!sameZone) {
      label.textContent = "in your time zone";
      local.textContent = fmt(start) + " – " + fmt((start + WORK_LEN) % day) + " your time";
      note.textContent = "9:00–17:00 in Kathmandu" + (tz ? ", shown for " + tz.replace(/_/g, " ") : "") + "; flexible to overlap with your team";
    } else {
      label.textContent = "(you're in Kathmandu too)";
    }

    // 24-hour bar for the visitor's day; split when the window crosses midnight
    var bar = hours.querySelector(".dayline");
    var span = bar.querySelector(".dayline-span");
    var end = start + WORK_LEN;
    span.style.setProperty("--start", (start / day * 100) + "%");
    span.style.setProperty("--len", (Math.min(end, day) - start) / day * 100 + "%");
    if (end > day) {
      var tail = document.createElement("span");
      tail.className = "dayline-span wrap-tail";
      tail.style.setProperty("--tail", ((end - day) / day * 100) + "%");
      bar.insertBefore(tail, span);
    }

    var nowMark = bar.querySelector(".dayline-now");
    var clock = hours.querySelector(".clock-time");
    var tick = function () {
      var n = new Date();
      nowMark.style.setProperty("--now", ((n.getHours() * 60 + n.getMinutes()) / day * 100) + "%");
      try {
        clock.textContent = n.toLocaleTimeString([], { hour: "2-digit", minute: "2-digit", timeZone: "Asia/Kathmandu" });
      } catch (e) { clock.parentNode.hidden = true; }
    };
    tick();
    setInterval(tick, 30000);
  }

  /* ---------- Motion: hero entrance + scroll reveals ---------- */
  if (!reduceMotion) {
    root.classList.add("motion");

    var hero = document.querySelector(".hero");
    if (hero) {
      hero.querySelectorAll("[data-rise]").forEach(function (el, i) { el.style.setProperty("--i", i); });
      requestAnimationFrame(function () {
        requestAnimationFrame(function () { hero.classList.add("is-in"); });
      });
    }

    var groups = [
      ".section-head", ".approach > div", ".work-item", ".nda", ".role",
      ".toolkit > div", ".contact-grid > *", ".page .case-facts", ".page .case-figure",
      ".page .case-body", ".page .next-case"
    ];
    var targets = [];
    groups.forEach(function (sel) {
      document.querySelectorAll(sel).forEach(function (el) {
        var siblings = el.parentNode ? Array.prototype.indexOf.call(el.parentNode.children, el) : 0;
        el.setAttribute("data-reveal", "");
        el.style.setProperty("--d", Math.min(siblings, 4));
        targets.push(el);
      });
    });

    if ("IntersectionObserver" in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            io.unobserve(entry.target);
          }
        });
      }, { rootMargin: "0px 0px -8% 0px", threshold: 0.12 });
      targets.forEach(function (el) { io.observe(el); });
    } else {
      targets.forEach(function (el) { el.classList.add("is-visible"); });
    }
  }

  /* ---------- Contact form: Netlify Forms, submitted in place ---------- */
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
