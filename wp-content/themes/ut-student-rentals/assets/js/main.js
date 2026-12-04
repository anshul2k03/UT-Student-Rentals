var activePill = "";

function pill(el, f) {
  document.querySelectorAll(".pill").forEach(function(x) { x.classList.remove("active"); });
  el.classList.add("active");
  activePill = f;
  document.getElementById("ft").value = "";
  applyFilters();
}

function applyFilters() {
  var q  = document.getElementById("si").value.toLowerCase();
  var ft = document.getElementById("ft").value;

  if (ft !== "") {
    activePill = ft;
    document.querySelectorAll(".pill").forEach(function(x) { x.classList.remove("active"); });
    document.querySelectorAll(".pill").forEach(function(x) {
      if (ft === "small"  && x.textContent.indexOf("Small")  !== -1) x.classList.add("active");
      if (ft === "medium" && x.textContent.indexOf("Medium") !== -1) x.classList.add("active");
      if (ft === "large"  && x.textContent.indexOf("Large")  !== -1) x.classList.add("active");
    });
  }

  document.querySelectorAll(".property-card").forEach(function(c) {
    var cbeds = parseInt(c.getAttribute("data-beds")) || 0;
    var name  = (c.getAttribute("data-name") || "").toLowerCase();
    var addr  = (c.getAttribute("data-addr") || "").toLowerCase();
    var mq = !q || name.indexOf(q) !== -1 || addr.indexOf(q) !== -1;
    var msize = true;
    if (activePill === "small")  msize = cbeds <= 3;
    if (activePill === "medium") msize = cbeds >= 4 && cbeds <= 5;
    if (activePill === "large")  msize = cbeds >= 6;
    c.style.display = (mq && msize) ? "" : "none";
  });
}

// ── CAROUSEL ─────────────────────────────────────────────
var carouselImgs = [];
var carouselIdx  = 0;
var touchStartX  = 0;

function buildCarousel(gallery) {
  var wrap = document.getElementById("mthumb");
  if (!gallery || gallery.trim() === "") { wrap.innerHTML = ""; return; }
  var tmp = document.createElement("div");
  tmp.innerHTML = gallery;
  var imgs = tmp.querySelectorAll("img");
  carouselImgs = [];
  imgs.forEach(function(img) { carouselImgs.push(img.src); });
  if (carouselImgs.length === 0) { wrap.innerHTML = ""; return; }
  carouselIdx = 0;
  renderCarousel(wrap);
}

function renderCarousel(wrap) {
  var total = carouselImgs.length;
  var html  = '<div class="car-wrap">';
  html += '<div class="car-box">';
  html += '<img id="car-img" src="' + carouselImgs[0] + '" alt="">';
  html += '</div>';
  if (total > 1) {
    html += '<button class="car-btn car-prev" onclick="carMove(-1)">&#8592;</button>';
    html += '<button class="car-btn car-next" onclick="carMove(1)">&#8594;</button>';
    html += '<div class="car-dots" id="car-dots">';
    for (var i = 0; i < total; i++) {
      html += '<span class="car-dot' + (i === 0 ? ' active' : '') + '" onclick="carGo(' + i + ')"></span>';
    }
    html += '</div>';
    html += '<div class="car-count" id="car-count">1 / ' + total + '</div>';
  }
  html += '</div>';
  wrap.innerHTML = html;
  var box = wrap.querySelector(".car-box");
  if (box) {
    box.addEventListener("touchstart", function(e) { touchStartX = e.touches[0].clientX; }, { passive: true });
    box.addEventListener("touchend", function(e) {
      var diff = touchStartX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 40) carMove(diff > 0 ? 1 : -1);
    }, { passive: true });
  }
}

function carMove(dir) {
  var total = carouselImgs.length;
  carouselIdx = (carouselIdx + dir + total) % total;
  carUpdate();
}

function carGo(idx) {
  carouselIdx = idx;
  carUpdate();
}

function carUpdate() {
  var img = document.getElementById("car-img");
  if (img) img.src = carouselImgs[carouselIdx];
  var dots = document.querySelectorAll(".car-dot");
  dots.forEach(function(d, i) { d.classList.toggle("active", i === carouselIdx); });
  var count = document.getElementById("car-count");
  if (count) count.textContent = (carouselIdx + 1) + " / " + carouselImgs.length;
}

function openM(id) {
  var src = document.getElementById("md-" + id);
  if (!src) return;
  document.getElementById("mb").textContent    = src.getAttribute("data-badge");
  document.getElementById("mt").textContent    = src.getAttribute("data-title");
  document.getElementById("ma").textContent    = src.getAttribute("data-addr");
  document.getElementById("mr").innerHTML      = '<div class="mrt">' + src.getAttribute("data-rent") + '</div>';
  document.getElementById("mdesc").textContent = src.getAttribute("data-desc");
  document.getElementById("mf").innerHTML      = src.getAttribute("data-feats");
  document.getElementById("mu").innerHTML      = src.getAttribute("data-units");
  document.getElementById("mbtns").innerHTML   = src.getAttribute("data-btns");
  buildCarousel(src.getAttribute("data-gallery"));
  document.getElementById("modal").classList.add("open");
  document.body.style.overflow = "hidden";
}

function applyFor(interest, name) {
  closeModal();
  document.getElementById("contact").scrollIntoView({ behavior: "smooth" });
}

function closeModal(e) {
  var m = document.getElementById("modal");
  if (!m) return;
  if (!e || e.target === m) {
    m.classList.remove("open");
    document.body.style.overflow = "";
  }
}

document.addEventListener("keydown", function(e) {
  if (e.key === "Escape") closeModal();
  if (e.key === "ArrowLeft")  carMove(-1);
  if (e.key === "ArrowRight") carMove(1);
});

function fav(e, b) {
  e.stopPropagation();
  var on = b.innerHTML.indexOf("9829") !== -1;
  b.innerHTML   = on ? "&#9825;" : "&#9829;";
  b.style.color = on ? "" : "#e53e3e";
}

function submitForm() {
  var fn  = document.getElementById("cf-fname").value.trim();
  var ln  = document.getElementById("cf-lname").value.trim();
  var em  = document.getElementById("cf-email").value.trim();
  var ph  = document.getElementById("cf-phone").value.trim();
  var msg = document.getElementById("fm");
  if (!fn || !ln) { showMsg(msg, "Please enter your first and last name.", "error"); return; }
  if (!em)        { showMsg(msg, "Please enter your email address.", "error"); return; }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)) { showMsg(msg, "Please enter a valid email address.", "error"); return; }
  if (!ph)        { showMsg(msg, "Please enter your cell phone number.", "error"); return; }
  showMsg(msg, "Thanks " + fn + " " + ln + "! We will be in touch within 24 hours.", "success");
}

function showMsg(el, text, cls) {
  el.textContent = text;
  el.className   = cls;
  el.style.display = "block";
  el.scrollIntoView({ behavior: "smooth", block: "nearest" });
}

// ── LIGHTBOX ─────────────────────────────────────────────
var lbIdx = 0;

function openLightbox(idx) {
  lbIdx = idx;
  updateLightbox();
  document.getElementById("lightbox").classList.add("open");
  document.body.style.overflow = "hidden";
}

function updateLightbox() {
  var img = document.getElementById("lb-img");
  var count = document.getElementById("lb-count");
  if (img) img.src = carouselImgs[lbIdx];
  if (count && carouselImgs.length > 1) {
    count.textContent = (lbIdx + 1) + " / " + carouselImgs.length;
  }
}

function lbMove(dir) {
  lbIdx = (lbIdx + dir + carouselImgs.length) % carouselImgs.length;
  updateLightbox();
}

function closeLightbox(e) {
  if (!e || e.target === document.getElementById("lightbox") || e.target === document.querySelector(".lb-close")) {
    document.getElementById("lightbox").classList.remove("open");
    // Keep the page locked only if the property modal is still open underneath.
    var m = document.getElementById("modal");
    document.body.style.overflow = (m && m.classList.contains("open")) ? "hidden" : "";
  }
}

// Override renderCarousel to add click-to-lightbox
var _origRender = renderCarousel;
renderCarousel = function(wrap) {
  _origRender(wrap);
  var img = document.getElementById("car-img");
  if (img) {
    img.addEventListener("click", function() {
      openLightbox(carouselIdx);
    });
  }
};

document.addEventListener("keydown", function(e) {
  var lb = document.getElementById("lightbox");
  if (lb && lb.classList.contains("open")) {
    if (e.key === "ArrowLeft")  lbMove(-1);
    if (e.key === "ArrowRight") lbMove(1);
    if (e.key === "Escape") closeLightbox();
  }
});

// ── MOBILE IMPROVEMENTS ───────────────────────────────────

// Close mobile nav when a link is tapped
document.addEventListener("DOMContentLoaded", function() {
  var navLinks = document.getElementById("nav-links");
  if (navLinks) {
    navLinks.querySelectorAll("a").forEach(function(a) {
      a.addEventListener("click", function() {
        navLinks.classList.remove("open");
      });
    });
  }

  // Close modal when tapping the backdrop (mobile-friendly)
  var modal = document.querySelector(".mo");
  if (modal) {
    modal.addEventListener("click", function(e) {
      if (e.target === modal) closeModal();
    });
  }

  // Prevent body scroll when modal is open on iOS
  var md = document.querySelector(".md");
  if (md) {
    md.addEventListener("touchmove", function(e) {
      e.stopPropagation();
    }, { passive: true });
  }
});

// Swipe-to-close modal (swipe down on mobile)
(function() {
  var startY = 0;
  var md = null;
  document.addEventListener("touchstart", function(e) {
    md = document.querySelector(".md");
    if (md && document.querySelector(".mo.open")) {
      startY = e.touches[0].clientY;
    }
  }, { passive: true });
  document.addEventListener("touchend", function(e) {
    if (md && document.querySelector(".mo.open")) {
      var dy = e.changedTouches[0].clientY - startY;
      // Swipe down 80px+ from near the top of modal = close
      if (dy > 80 && startY < md.getBoundingClientRect().top + 60) {
        closeModal();
      }
    }
  }, { passive: true });
})();

// Lightbox: swipe left/right to navigate images on mobile
(function() {
  var lbStartX = 0;
  var lb = document.getElementById("lightbox");
  if (!lb) return;
  lb.addEventListener("touchstart", function(e) {
    lbStartX = e.touches[0].clientX;
  }, { passive: true });
  lb.addEventListener("touchend", function(e) {
    var diff = lbStartX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) lbMove(diff > 0 ? 1 : -1);
  }, { passive: true });
})();

// Property page (single-property.php): its photo grid opens the same lightbox.
if (window.utsrGallery && window.utsrGallery.length) {
  carouselImgs = window.utsrGallery;
}
