/**
 * UT Student Rentals LLC — main.js
 * Handles: modal, property filtering, contact form AJAX, mobile nav
 */

document.addEventListener('DOMContentLoaded', function () {

  /* ── MOBILE NAV ── */
  const hamburger = document.querySelector('.nav-hamburger');
  const nav       = document.getElementById('site-nav');
  if (hamburger) {
    hamburger.addEventListener('click', function () {
      const expanded = this.getAttribute('aria-expanded') === 'true';
      this.setAttribute('aria-expanded', String(!expanded));
      nav.classList.toggle('nav-mobile-open');
    });
  }

  /* ── SMOOTH SCROLL for anchor links ── */
  document.querySelectorAll('a[href*="#"]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      const hash = this.getAttribute('href').split('#')[1];
      if (!hash) return;
      const target = document.getElementById(hash);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth' });
        if (nav.classList.contains('nav-mobile-open')) {
          nav.classList.remove('nav-mobile-open');
          hamburger && hamburger.setAttribute('aria-expanded', 'false');
        }
      }
    });
  });

  /* ── KEYBOARD SUPPORT for property cards ── */
  document.querySelectorAll('.property-card[role="button"]').forEach(function (card) {
    card.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        card.click();
      }
    });
  });

});

/* ──────────────────────────────────────────
   MODAL — for WP CPT cards (data via PHP attributes)
────────────────────────────────────────── */
function utsr_openModal(postId) {
  const card = document.querySelector('[data-id="' + postId + '"]');
  if (!card) return;

  const title   = card.getAttribute('data-title')   || '';
  const price   = card.getAttribute('data-price')   || '';
  const desc    = card.getAttribute('data-desc')    || '';
  const beds    = card.getAttribute('data-beds')    || '';
  const baths   = card.getAttribute('data-baths')   || '';
  const sqft    = card.getAttribute('data-sqft')    || '';
  const lease   = card.getAttribute('data-lease')   || '';
  const parking = card.getAttribute('data-parking') || '';
  const laundry = card.getAttribute('data-laundry') || '';
  const pets    = card.getAttribute('data-pets')    || '';

  var features = '';
  var rows = [
    ['Bedrooms', beds], ['Bathrooms', baths], ['Sq Footage', sqft],
    ['Lease Terms', lease], ['Parking', parking], ['Laundry', laundry], ['Pets', pets]
  ];
  rows.forEach(function (r) {
    if (r[1]) {
      features += '<div class="modal-feature"><strong>' + r[0] + '</strong>' + r[1] + '</div>';
    }
  });

  document.getElementById('modal-title').textContent    = title;
  document.getElementById('modal-price').textContent    = price;
  document.getElementById('modal-desc').textContent     = desc;
  document.getElementById('modal-features').innerHTML   = features;
  document.getElementById('modal').classList.add('open');
  document.body.style.overflow = 'hidden';
}

/* ── MODAL — for static sample cards (data-details JSON) ── */
function utsr_openModalStatic(card) {
  const title   = card.getAttribute('data-title')  || '';
  const price   = card.getAttribute('data-price')  || '';
  const desc    = card.getAttribute('data-desc')   || '';
  const details = JSON.parse(card.getAttribute('data-details') || '[]');

  const features = details.map(function (d) {
    return '<div class="modal-feature"><strong>' + d[0] + '</strong>' + d[1] + '</div>';
  }).join('');

  document.getElementById('modal-title').textContent  = title;
  document.getElementById('modal-price').textContent  = price;
  document.getElementById('modal-desc').textContent   = desc;
  document.getElementById('modal-features').innerHTML = features;
  document.getElementById('modal').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function utsr_closeModal(e) {
  if (!e || e.target === document.getElementById('modal')) {
    document.getElementById('modal').classList.remove('open');
    document.body.style.overflow = '';
  }
}

document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') utsr_closeModal();
});

/* ──────────────────────────────────────────
   FILTER PILLS
────────────────────────────────────────── */
function filterPill(el, filter) {
  document.querySelectorAll('.pill').forEach(function (p) { p.classList.remove('active'); });
  el.classList.add('active');
  // Future: add AJAX filtering by taxonomy here
}

/* ──────────────────────────────────────────
   SEARCH (client-side for static samples)
────────────────────────────────────────── */
function utsr_searchProperties() {
  const query = (document.getElementById('search-input')  || {value:''}).value.toLowerCase();
  const beds  = (document.getElementById('filter-beds')   || {value:''}).value;
  const cards = document.querySelectorAll('.property-card');

  cards.forEach(function (card) {
    const name    = (card.getAttribute('data-title')  || card.querySelector('.property-name')  && card.querySelector('.property-name').textContent || '').toLowerCase();
    const addr    = (card.querySelector('.property-addr') && card.querySelector('.property-addr').textContent || '').toLowerCase();
    const cardBeds = card.getAttribute('data-beds') || '';

    const matchesQuery = !query || name.includes(query) || addr.includes(query);
    const matchesBeds  = !beds  || parseInt(cardBeds) >= parseInt(beds);

    card.style.display = (matchesQuery && matchesBeds) ? '' : 'none';
  });
}

/* ──────────────────────────────────────────
   CONTACT FORM — WordPress AJAX
────────────────────────────────────────── */
function utsr_submitContact(e) {
  e.preventDefault();

  var fname   = (document.getElementById('cf-fname')   || {value:''}).value.trim();
  var lname   = (document.getElementById('cf-lname')   || {value:''}).value.trim();
  var email   = (document.getElementById('cf-email')   || {value:''}).value.trim();
  var movein  = (document.getElementById('cf-movein')  || {value:''}).value;
  var budget  = (document.getElementById('cf-budget')  || {value:''}).value;
  var message = (document.getElementById('cf-message') || {value:''}).value.trim();
  var msgDiv  = document.getElementById('form-message');

  // Basic validation
  if (!fname || !email) {
    utsr_showFormMessage('Please fill in your name and email.', 'error');
    return;
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    utsr_showFormMessage('Please enter a valid email address.', 'error');
    return;
  }

  // Check if WordPress AJAX is available
  if (typeof UTSR === 'undefined' || !UTSR.ajaxUrl) {
    // Fallback for static/demo mode
    utsr_showFormMessage('✅ Thanks ' + fname + '! Our team will respond within 24 hours. Go Rockets! 🚀', 'success');
    return;
  }

  var btn = document.querySelector('#utsr-contact-form .btn-primary');
  if (btn) { btn.disabled = true; btn.textContent = 'Sending…'; }

  var formData = new FormData();
  formData.append('action',  'utsr_contact');
  formData.append('nonce',   UTSR.nonce);
  formData.append('name',    fname + ' ' + lname);
  formData.append('email',   email);
  formData.append('movein',  movein);
  formData.append('budget',  budget);
  formData.append('message', message);

  fetch(UTSR.ajaxUrl, { method: 'POST', body: formData })
    .then(function (r) { return r.json(); })
    .then(function (data) {
      if (data.success) {
        utsr_showFormMessage(data.data.message, 'success');
        document.getElementById('utsr-contact-form').reset && document.getElementById('utsr-contact-form').reset();
      } else {
        utsr_showFormMessage(data.data.message || 'Something went wrong. Please try again.', 'error');
      }
    })
    .catch(function () {
      utsr_showFormMessage('Network error. Please email us directly.', 'error');
    })
    .finally(function () {
      if (btn) { btn.disabled = false; btn.textContent = 'Send Inquiry →'; }
    });
}

function utsr_showFormMessage(text, type) {
  var div = document.getElementById('form-message');
  if (!div) return;
  div.textContent = text;
  div.className   = type;
  div.style.display = 'block';
  div.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}
