/* UT Student Rentals theme v2.2 — no dependencies. */
(function () {
  "use strict";

  /* ── Mobile menu ─────────────────────────────────────── */
  var toggle = document.querySelector(".nav-toggle");
  var nav = document.getElementById("nav");
  function setMenu(open) {
    // The panel starts right under the header, wherever it is (the announcement bar can sit above it).
    var hdr = document.querySelector(".site-header");
    if (open && hdr && nav) nav.style.top = Math.max(0, hdr.getBoundingClientRect().bottom) + "px";
    document.body.classList.toggle("menu-open", open);
    if (toggle) {
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
      toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    }
  }
  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      setMenu(!document.body.classList.contains("menu-open"));
    });
    nav.querySelectorAll("a").forEach(function (a) {
      a.addEventListener("click", function () { setMenu(false); });
    });
  }

  /* ── Header shadow once the page scrolls ─────────────── */
  var header = document.querySelector(".site-header");
  if (header) {
    var onScroll = function () { header.classList.toggle("is-scrolled", window.scrollY > 8); };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  /* ── Listing filters (homepage) ──────────────────────── */
  var cards = document.querySelectorAll("#cards .card");
  var chips = document.querySelectorAll("#size-chips .chip-btn");
  var empty = document.getElementById("cards-empty");
  var smallPanel = document.getElementById("small-panel");

  function setSize(s) {
    var shown = 0;
    chips.forEach(function (b) {
      var on = b.getAttribute("data-size") === s;
      b.classList.toggle("is-active", on);
      b.setAttribute("aria-pressed", on ? "true" : "false");
    });
    cards.forEach(function (c) {
      var ok = !s || c.getAttribute("data-size") === s;
      c.hidden = !ok;
      if (ok) shown++;
    });
    // 2–3 bed: show the "ask us" panel instead of an empty grid.
    if (smallPanel) smallPanel.hidden = s !== "small";
    var callout = document.getElementById("props-callout");
    if (callout) callout.hidden = s === "small";
    if (empty) empty.hidden = shown !== 0 || s === "small";
  }
  chips.forEach(function (b) {
    b.addEventListener("click", function () { setSize(b.getAttribute("data-size")); });
  });
  var clear = document.getElementById("clear-filters");
  if (clear) clear.addEventListener("click", function () { setSize(""); });

  /* ── Photo lightbox (property page) ──────────────────── */
  var gallery = document.querySelector("[data-gallery]");
  var lb = document.getElementById("lightbox");
  if (gallery && lb) {
    var photos = [];
    try { photos = JSON.parse(gallery.getAttribute("data-gallery")) || []; } catch (e) { photos = []; }
    var img = document.getElementById("lb-img");
    var count = document.getElementById("lb-count");
    var idx = 0, lastFocus = null, startX = 0;

    var show = function (i) {
      idx = (i + photos.length) % photos.length;
      img.src = photos[idx];
      img.alt = "Photo " + (idx + 1) + " of " + photos.length;
      count.textContent = photos.length > 1 ? (idx + 1) + " / " + photos.length : "";
    };
    var open = function (i) {
      lastFocus = document.activeElement;
      show(i);
      lb.hidden = false;
      document.body.classList.add("lb-open");
      lb.querySelector(".lb-close").focus();
    };
    var close = function () {
      lb.hidden = true;
      document.body.classList.remove("lb-open");
      if (lastFocus) lastFocus.focus();
    };

    gallery.querySelectorAll(".gallery-item").forEach(function (b) {
      b.addEventListener("click", function () { open(parseInt(b.getAttribute("data-index"), 10) || 0); });
    });
    lb.querySelector(".lb-close").addEventListener("click", close);
    lb.querySelector(".lb-prev").addEventListener("click", function () { show(idx - 1); });
    lb.querySelector(".lb-next").addEventListener("click", function () { show(idx + 1); });
    lb.addEventListener("click", function (e) { if (e.target === lb) close(); });
    document.addEventListener("keydown", function (e) {
      if (lb.hidden) return;
      if (e.key === "Escape") close();
      if (e.key === "ArrowLeft") show(idx - 1);
      if (e.key === "ArrowRight") show(idx + 1);
    });
    lb.addEventListener("touchstart", function (e) { startX = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener("touchend", function (e) {
      var dx = e.changedTouches[0].clientX - startX;
      if (Math.abs(dx) > 50) show(idx + (dx < 0 ? 1 : -1));
    }, { passive: true });
  }

  /* ── Quick lead form ─────────────────────────────────── */
  var lead = document.querySelector("form.lead");
  if (lead) {
    // Where the visitor came from (stored with the lead).
    var src = lead.querySelector("[data-lead-src]");
    if (src) {
      var q = new URLSearchParams(location.search), parts = [];
      ["utm_source", "utm_medium", "utm_campaign"].forEach(function (k) { if (q.get(k)) parts.push(k.replace("utm_", "") + "=" + q.get(k)); });
      if (document.referrer && document.referrer.indexOf(location.host) === -1) parts.push("ref=" + document.referrer);
      src.value = parts.join(" ").slice(0, 300);
    }
    // Prefill from links like /?intent=apply&property=slug#contact (also covers cached pages).
    var qs = new URLSearchParams(location.search);
    ["property", "movein", "group"].forEach(function (n) {
      var v = qs.get(n), el = lead.elements[n];
      if (v && el && el.querySelector('option[value="' + v.replace(/[^a-z0-9-]/gi, "") + '"]')) el.value = v;
    });
    var it = qs.get("intent");
    if (it) lead.querySelectorAll('input[name="intent"]').forEach(function (r) { r.checked = r.value === it; });

    // Groups of 1–3: explain that smaller options exist but aren't listed.
    var smallNote = lead.querySelector("[data-lead-small]"), groupSel = lead.elements.group;
    var syncSmall = function () { if (smallNote) smallNote.hidden = ["1", "2", "3"].indexOf(groupSel.value) === -1; };
    if (groupSel) { groupSel.addEventListener("change", syncSmall); syncSmall(); }

    var checks = {
      name: function (v) { return v.trim().length >= 2 || "Please enter your name."; },
      phone: function (v) { return v.replace(/\D/g, "").length >= 10 || "Please enter a 10-digit phone number."; },
      email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) || "Please enter a valid email."; }
    };
    var setBad = function (input, msg) {
      var fld = input.closest(".fld"), m = fld.querySelector(".fld-msg");
      fld.classList.toggle("is-bad", !!msg);
      input.setAttribute("aria-invalid", msg ? "true" : "false");
      if (msg && !m) { m = document.createElement("span"); m.className = "fld-msg"; m.id = "msg-" + input.name; fld.appendChild(m); input.setAttribute("aria-describedby", m.id); }
      if (m) { m.textContent = msg || ""; if (!msg) m.remove(); }
    };
    var test = function (input) { var r = checks[input.name](input.value); setBad(input, r === true ? "" : r); return r === true; };
    Object.keys(checks).forEach(function (n) {
      var i = lead.elements[n];
      i.addEventListener("blur", function () { if (i.value) test(i); });
      i.addEventListener("input", function () { if (i.closest(".fld").classList.contains("is-bad")) test(i); });
    });
    lead.addEventListener("submit", function (e) {
      var first = null;
      Object.keys(checks).forEach(function (n) { var i = lead.elements[n]; if (!test(i) && !first) first = i; });
      if (first) { e.preventDefault(); first.focus(); return; }
      var b = lead.querySelector(".lead-submit");
      b.disabled = true; b.textContent = "Sending...";
    });
  }

  /* ── Close the menu on Escape ────────────────────────── */
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && document.body.classList.contains("menu-open")) setMenu(false);
  });
})();
