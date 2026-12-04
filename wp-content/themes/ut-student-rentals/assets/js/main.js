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
  var search = document.getElementById("home-search");
  var chips = document.querySelectorAll("#size-chips .chip-btn");
  var empty = document.getElementById("cards-empty");
  var size = "";

  function applyFilters() {
    var q = search ? search.value.trim().toLowerCase() : "";
    var shown = 0;
    cards.forEach(function (c) {
      var ok = (!size || c.getAttribute("data-size") === size) &&
               (!q || (c.getAttribute("data-search") || "").indexOf(q) !== -1);
      c.hidden = !ok;
      if (ok) shown++;
    });
    if (empty) empty.hidden = shown !== 0;
  }
  function setSize(s) {
    size = s;
    chips.forEach(function (b) { b.classList.toggle("is-active", b.getAttribute("data-size") === s); });
    applyFilters();
  }
  chips.forEach(function (b) {
    b.addEventListener("click", function () { setSize(b.getAttribute("data-size")); });
  });
  if (search) search.addEventListener("input", applyFilters);
  var clear = document.getElementById("clear-filters");
  if (clear) clear.addEventListener("click", function () { if (search) search.value = ""; setSize(""); });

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

  /* ── Close the menu on Escape ────────────────────────── */
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && document.body.classList.contains("menu-open")) setMenu(false);
  });
})();
