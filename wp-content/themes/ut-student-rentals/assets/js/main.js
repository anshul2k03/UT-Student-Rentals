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
    var legacy = { "spring-2027": ["2027-01", ""], "2027-28": ["2027-08", "full"], "semester": ["", "semester"] };
    if (legacy[qs.get("movein")]) { var lg = legacy[qs.get("movein")]; qs.set("movein", lg[0]); if (lg[1] && !qs.get("lease")) qs.set("lease", lg[1]); }
    ["property", "movein", "group", "lease"].forEach(function (n) {
      var v = qs.get(n), el = lead.elements[n];
      if (v && el && el.querySelector('option[value="' + v.replace(/[^a-z0-9-]/gi, "") + '"]')) el.value = v;
    });
    var it = qs.get("intent");
    if (it) lead.querySelectorAll('input[name="intent"]').forEach(function (r) { r.checked = r.value === it; });

    // Each request type shows only its own fields (Book a tour / Apply / Question).
    var btnText = {}, msgText = {};
    try { btnText = JSON.parse(lead.getAttribute("data-btn")) || {}; msgText = JSON.parse(lead.getAttribute("data-msg")) || {}; } catch (err) {}
    var intentNow = function () { var r = lead.querySelector('input[name="intent"]:checked'); return r ? r.value : "tour"; };
    var smallNote = lead.querySelector("[data-lead-small]"), groupSel = lead.elements.group;
    var syncSmall = function () {
      if (smallNote) smallNote.hidden = intentNow() === "question" || ["1", "2", "3"].indexOf(groupSel.value) === -1;
    };
    var syncIntent = function () {
      var it = intentNow();
      lead.querySelectorAll("[data-for]").forEach(function (el) {
        var on = el.getAttribute("data-for").split(" ").indexOf(it) !== -1;
        el.hidden = !on;
        el.querySelectorAll("input, select, textarea").forEach(function (f) { f.disabled = !on; });
      });
      var sub = lead.querySelector(".lead-submit"), ta = lead.elements.message, lab = lead.querySelector("[data-msg-label]");
      if (btnText[it] && sub) sub.textContent = btnText[it];
      if (msgText[it] && ta && lab) { lab.innerHTML = msgText[it][0]; ta.placeholder = msgText[it][1]; }
      if (ta) { ta.required = it === "question"; if (it !== "question") setBad(ta, ""); }
      syncSmall();
    };
    lead.querySelectorAll('input[name="intent"]').forEach(function (r) { r.addEventListener("change", syncIntent); });
    if (groupSel) groupSel.addEventListener("change", syncSmall);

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
    checks.message = function (v) { return intentNow() !== "question" || v.trim().length >= 2 || "Please type your question."; };
    var test = function (input) { var r = checks[input.name](input.value); setBad(input, r === true ? "" : r); return r === true; };
    syncIntent();
    Object.keys(checks).forEach(function (n) {
      var i = lead.elements[n];
      i.addEventListener("blur", function () { if (i.value) test(i); });
      i.addEventListener("input", function () { if (i.closest(".fld").classList.contains("is-bad")) test(i); });
    });
    lead.addEventListener("submit", function (e) {
      var first = null;
      Object.keys(checks).forEach(function (n) { var i = lead.elements[n]; if (!test(i) && !first) first = i; });
      if (first) { e.preventDefault(); first.focus(); return; }
      try {
        var it2 = lead.querySelector('input[name="intent"]:checked');
        sessionStorage.setItem("utsr_lead", JSON.stringify({
          intent: it2 ? it2.value : "", property: lead.elements.property.value || "not_sure",
          group_size: lead.elements.group.value || "", move_in: lead.elements.movein.value || "",
          lease: lead.elements.lease.value || "", school_year: lead.elements.year.value || ""
        }));
      } catch (err) {}
      var b = lead.querySelector(".lead-submit");
      b.disabled = true; b.textContent = "Sending...";
    });
  }

  /* ── Analytics events (only if Google Analytics is loaded) ── */
  var track = function (name, params) { if (typeof window.gtag === "function") window.gtag("event", name, params || {}); };
  var where = function (el) {
    if (el.closest(".mbar")) return "mobile_bar";
    if (el.closest(".site-header")) return "header";
    if (el.closest(".announce")) return "top_bar";
    if (el.closest(".book")) return "property_page";
    if (el.closest(".site-footer, footer")) return "footer";
    var sec = el.closest("section[id]");
    return sec ? sec.id : "page";
  };
  document.addEventListener("click", function (e) {
    var a = e.target.closest("a, button");
    if (!a) return;
    var href = a.getAttribute("href") || "";
    if (href.indexOf("tel:") === 0) track("call_click", { location: where(a) });
    else if (href.indexOf("sms:") === 0) track("text_click", { location: where(a) });
    else if (href.indexOf("mailto:") === 0) track("email_click", { location: where(a) });
    else if (/book a tour|reserve a tour/i.test(a.textContent)) track("book_tour_click", { location: where(a) });
    if (a.matches("#size-chips .chip-btn")) track("filter_size", { size: a.getAttribute("data-size") || "all" });
    if (a.closest("#small-panel")) track("small_group_click", { group_size: (a.textContent.match(/\d/) || [""])[0] });
  });
  if (lead) {
    var started = false;
    lead.addEventListener("input", function () { if (!started) { started = true; track("form_start"); } });
  }
  // Lead confirmed: the thank-you panel is showing after a redirect.
  if (document.querySelector(".lead-done")) {
    var info = {};
    try { info = JSON.parse(sessionStorage.getItem("utsr_lead") || "{}"); sessionStorage.removeItem("utsr_lead"); } catch (err) {}
    if (info.intent) track("generate_lead", info);
  }

  /* ── Close the menu on Escape ────────────────────────── */
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && document.body.classList.contains("menu-open")) setMenu(false);
  });
})();
