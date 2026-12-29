/* ==========================================================================
   ELVARA — public site behaviour
   Progressive enhancement: everything is readable without JS; motion is skipped
   for prefers-reduced-motion. Animations themselves live in CSS.
   ========================================================================== */
(function () {
  'use strict';
  window.__elvara = true;

  var root = document.documentElement;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine = window.matchMedia('(pointer: fine)').matches;
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var canObserve = 'IntersectionObserver' in window;
  var lenis = null;

  if (!canObserve) { root.classList.remove('has-anim'); }

  /* ------------------------------------------------------------ Smooth scroll (Lenis, mouse/trackpad only) */
  if (!reduce && fine && window.Lenis) {
    lenis = new window.Lenis({ lerp: 0.11, smoothWheel: true });
    var raf = function (time) { lenis.raf(time); window.requestAnimationFrame(raf); };
    window.requestAnimationFrame(raf);
  }
  function scrollToEl(target) {
    if (lenis) { lenis.scrollTo(target, { offset: -(($('#nav') || {}).offsetHeight || 0) }); }
    else { target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' }); }
  }
  $$('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var id = a.getAttribute('href'); if (id.length < 2) { return; }
      var t = $(id); if (!t) { return; }
      e.preventDefault();
      scrollToEl(t);
    });
  });

  /* ------------------------------------------------------------ Navbar: solid after the fold, tucks away while scrolling down */
  var nav = $('#nav');
  var fab = $('.fab__top');
  var fabWa = $('.fab__wa');
  var hero = $('.hero');
  var forceSolid = nav && nav.getAttribute('data-solid') === '1';
  var lastY = window.pageYOffset;
  var ticking = false;
  function paintNav() {
    ticking = false;
    var y = window.pageYOffset;
    if (nav) {
      nav.classList.toggle('is-solid', forceSolid || y > 24);
      if (Math.abs(y - lastY) > 6) {
        nav.classList.toggle('is-away', y > lastY && y > 400 && !$('.nav__item.is-open'));
        lastY = y;
      }
    }
    if (fab) { fab.classList.toggle('is-visible', y > 700); }
    // keep the floating button off the hero's own call-to-action
    if (fabWa && hero) { fabWa.classList.toggle('is-tucked', y < window.innerHeight * 0.5); }
  }
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; window.requestAnimationFrame(paintNav); } }, { passive: true });
  paintNav();
  if (fab) { fab.addEventListener('click', function () { if (lenis) { lenis.scrollTo(0); } else { window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); } }); }

  /* ------------------------------------------------------------ Mobile menu & dropdowns */
  var burger = $('.burger');
  var mnav = $('#mnav');
  function setMenu(open) {
    root.classList.toggle('menu-open', open);
    if (burger) { burger.setAttribute('aria-expanded', String(open)); burger.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu'); }
    if (mnav) { mnav.setAttribute('aria-hidden', String(!open)); }
    document.body.style.overflow = open ? 'hidden' : '';
    if (lenis) { if (open) { lenis.stop(); } else { lenis.start(); } }
    if (nav && open) { nav.classList.remove('is-solid', 'is-away'); } else { paintNav(); }
  }
  if (burger && mnav) {
    burger.addEventListener('click', function () { setMenu(!root.classList.contains('menu-open')); });
    $$('.mnav a').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
    $$('.mnav__toggle').forEach(function (b) {
      b.addEventListener('click', function () {
        var li = b.closest('.mnav__item'); var o = li.classList.toggle('is-open'); b.setAttribute('aria-expanded', String(o));
      });
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && root.classList.contains('menu-open')) { setMenu(false); burger.focus(); } });
    window.addEventListener('resize', function () { if (window.innerWidth > 1080 && root.classList.contains('menu-open')) { setMenu(false); } });
  }
  // desktop dropdown: allow tap to open on touch laptops, close on outside click / Esc
  $$('.nav__item.has-dropdown').forEach(function (item) {
    var link = $('.nav__link', item);
    item.addEventListener('keydown', function (e) { if (e.key === 'Escape') { item.classList.remove('is-open'); link.focus(); } });
    if (!fine) {
      link.addEventListener('click', function (e) { if (!item.classList.contains('is-open')) { e.preventDefault(); $$('.nav__item.is-open').forEach(function (o) { o.classList.remove('is-open'); }); item.classList.add('is-open'); } });
    }
  });
  document.addEventListener('click', function (e) { if (!e.target.closest('.nav__item')) { $$('.nav__item.is-open').forEach(function (o) { o.classList.remove('is-open'); }); } });

  /* ------------------------------------------------------------ Scroll reveals & counters */
  function formatNum(v, dec) { return dec ? v.toLocaleString('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec }) : Math.round(v).toLocaleString('id-ID'); }
  function runCounter(el) {
    var raw = String(el.getAttribute('data-count'));
    var target = parseFloat(raw) || 0;
    var dec = (raw.split('.')[1] || '').length;
    var t0 = null;
    var frame = function (now) {
      if (t0 === null) { t0 = now; }
      var p = Math.min(1, (now - t0) / 1600);
      el.textContent = formatNum(target * (1 - Math.pow(1 - p, 3)), dec);
      if (p < 1) { window.requestAnimationFrame(frame); }
    };
    window.requestAnimationFrame(frame);
  }
  if (canObserve && !reduce) {
    var targets = $$('[data-reveal], [data-stagger] > *, [data-split], .img-reveal').filter(function (el) { return !el.closest('.hero, .banner'); });
    var io = new IntersectionObserver(function (entries) {
      var n = 0;
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) { return; }
        var el = entry.target;
        el.style.setProperty('--d', (Math.min(n, 4) * 0.08) + 's');
        n += 1;
        el.classList.add('is-in');
        io.unobserve(el);
      });
    }, { rootMargin: '0px 0px -6% 0px' });
    targets.forEach(function (el) { io.observe(el); });

    var counterIo = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) { if (entry.isIntersecting) { counterIo.unobserve(entry.target); runCounter(entry.target); } });
    }, { rootMargin: '0px 0px -6% 0px' });
    $$('[data-count]').forEach(function (el) { el.textContent = '0'; counterIo.observe(el); });
  }

  /* ------------------------------------------------------------ Service index: preview follows hover / scroll */
  $$('[data-svx]').forEach(function (box) {
    var rows = $$('[data-svx-row]', box);
    var shots = $$('.svx__preview img', box);
    function activate(i) {
      rows.forEach(function (r, n) { r.classList.toggle('is-active', n === i); });
      shots.forEach(function (s, n) { s.classList.toggle('is-active', n === i); });
    }
    rows.forEach(function (r, i) {
      r.addEventListener('mouseenter', function () { activate(i); });
      r.addEventListener('focus', function () { activate(i); });
    });
    if (canObserve) {
      var mid = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) { if (entry.isIntersecting) { activate(rows.indexOf(entry.target)); } });
      }, { rootMargin: '-48% 0px -48% 0px' });
      rows.forEach(function (r) { mid.observe(r); });
    }
  });

  /* ------------------------------------------------------------ Filters (pills) */
  $$('[data-filter]').forEach(function (group) {
    var target = $(group.getAttribute('data-filter'));
    if (!target) { return; }
    var gridMode = group.hasAttribute('data-filter-grid');
    group.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-filter-value]'); if (!btn) { return; }
      $$('.pill', group).forEach(function (p) { p.classList.remove('is-active'); }); btn.classList.add('is-active');
      var v = btn.getAttribute('data-filter-value');
      var items = Array.prototype.slice.call(target.children);
      items.forEach(function (it) { it.classList.toggle('is-hidden', !(v === '*' || it.getAttribute('data-cat') === v)); });
      if (gridMode) { target.classList.toggle('is-filtered', v !== '*'); }
      if (!reduce && target.animate) { target.animate([{ opacity: 0, transform: 'translateY(12px)' }, { opacity: 1, transform: 'none' }], { duration: 450, easing: 'cubic-bezier(.22,1,.36,1)' }); }
      if (target.scrollTo) { target.scrollTo({ left: 0 }); }
      target.dispatchEvent(new CustomEvent('filtered'));
    });
  });

  /* ------------------------------------------------------------ Carousel */
  $$('[data-carousel]').forEach(function (c) {
    var track = $('.carousel__track', c); var bar = $('.carousel__progress i', c);
    var prev = $('[data-carousel-prev]', c); var next = $('[data-carousel-next]', c);
    function update() {
      var max = track.scrollWidth - track.clientWidth;
      if (bar) { var w = Math.min(100, (track.clientWidth / Math.max(track.scrollWidth, 1)) * 100); bar.style.width = w + '%'; bar.style.transform = 'translateX(' + (track.scrollLeft / Math.max(track.clientWidth, 1)) * 100 + '%)'; }
      if (prev) { prev.disabled = track.scrollLeft < 4; }
      if (next) { next.disabled = track.scrollLeft > max - 4; }
    }
    function step(dir) { var card = $('.pcard:not(.is-hidden)', track); var w = card ? card.getBoundingClientRect().width + 24 : 340; track.scrollBy({ left: dir * w * (window.innerWidth > 900 ? 2 : 1), behavior: reduce ? 'auto' : 'smooth' }); }
    if (prev) { prev.addEventListener('click', function () { step(-1); }); }
    if (next) { next.addEventListener('click', function () { step(1); }); }
    track.addEventListener('scroll', update, { passive: true });
    track.addEventListener('filtered', update);
    window.addEventListener('resize', update);
    // mouse drag
    var down = false, sx = 0, sl = 0, moved = false;
    track.addEventListener('pointerdown', function (e) { if (e.pointerType !== 'mouse') { return; } down = true; moved = false; sx = e.clientX; sl = track.scrollLeft; });
    track.addEventListener('dragstart', function (e) { e.preventDefault(); });
    window.addEventListener('pointermove', function (e) {
      if (!down) { return; } var dx = e.clientX - sx;
      if (Math.abs(dx) > 6) { moved = true; track.classList.add('is-dragging'); }
      if (moved) { track.scrollLeft = sl - dx; }
    });
    window.addEventListener('pointerup', function () { if (!down) { return; } down = false; setTimeout(function () { track.classList.remove('is-dragging'); }, 30); });
    update(); setTimeout(update, 400);
  });

  /* ------------------------------------------------------------ Tabs / gallery / copy */
  $$('[data-tabs]').forEach(function (t) {
    var btns = $$('[data-tab]', t); var panels = $$('[data-panel]', t);
    btns.forEach(function (b) {
      b.addEventListener('click', function () {
        btns.forEach(function (x) { var on = x === b; x.classList.toggle('is-active', on); x.setAttribute('aria-selected', String(on)); });
        panels.forEach(function (p) { p.hidden = p.getAttribute('data-panel') !== b.getAttribute('data-tab'); });
      });
    });
  });
  $$('[data-gallery]').forEach(function (g) {
    var main = $('.js-main', g);
    $$('.gallery__thumbs button', g).forEach(function (b) {
      b.addEventListener('click', function () {
        $$('.gallery__thumbs button', g).forEach(function (x) { x.classList.toggle('is-active', x === b); });
        main.style.opacity = 0;
        setTimeout(function () { main.src = b.getAttribute('data-src'); main.style.opacity = 1; }, 180);
      });
    });
  });
  $$('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
      var url = b.getAttribute('data-copy');
      var done = function () { b.setAttribute('aria-label', 'Tautan disalin'); b.style.background = 'var(--orange)'; b.style.borderColor = 'var(--orange)'; setTimeout(function () { b.style.background = ''; b.style.borderColor = ''; b.setAttribute('aria-label', 'Salin tautan'); }, 1800); };
      if (navigator.clipboard) { navigator.clipboard.writeText(url).then(done); } else { var ta = document.createElement('textarea'); ta.value = url; document.body.appendChild(ta); ta.select(); try { document.execCommand('copy'); done(); } catch (e) { /* ignore */ } ta.remove(); }
    });
  });

  /* ------------------------------------------------------------ Contact form validation */
  $$('[data-contact-form]').forEach(function (form) {
    var rules = {
      name: function (v) { return v.trim().length >= 2 ? '' : 'Nama wajib diisi (minimal 2 karakter).'; },
      email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) ? '' : 'Masukkan alamat email yang valid.'; },
      phone: function (v) { v = v.trim(); if (!v) { return 'Nomor telepon wajib diisi.'; } return /^[0-9+()\-\s.]{6,25}$/.test(v) && v.replace(/\D/g, '').length >= 6 ? '' : 'Nomor telepon tidak valid.'; },
      subject: function (v) { return v.trim().length >= 3 ? '' : 'Subjek wajib diisi.'; },
      message: function (v) { return v.trim().length >= 10 ? '' : 'Pesan minimal 10 karakter.'; }
    };
    function check(name) {
      var input = form.elements[name]; if (!input) { return ''; }
      var msg = rules[name](input.value); var field = input.closest('.field');
      if (field) { field.classList.toggle('has-error', !!msg); var err = $('.err', field); if (err) { err.textContent = msg; } }
      return msg;
    }
    Object.keys(rules).forEach(function (n) { var i = form.elements[n]; if (i) { i.addEventListener('blur', function () { check(n); }); i.addEventListener('input', function () { if (i.closest('.field').classList.contains('has-error')) { check(n); } }); } });
    form.addEventListener('submit', function (e) {
      var firstBad = null;
      Object.keys(rules).forEach(function (n) { if (check(n) && !firstBad) { firstBad = form.elements[n]; } });
      if (firstBad) { e.preventDefault(); firstBad.focus(); return; }
      var btn = $('button[type=submit]', form); if (btn) { btn.disabled = true; btn.firstChild.textContent = 'Mengirim… '; }
    });
  });

  /* ------------------------------------------------------------ Contact clicks -> GA4 / Meta Pixel (no-op until the tags are loaded) */
  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a[href]') : null; if (!a) { return; }
    var m = /^(?:https:\/\/wa\.me\/\d|(mailto|tel):)/.exec(a.getAttribute('href')); if (!m) { return; }
    var method = m[1] === 'mailto' ? 'email' : m[1] === 'tel' ? 'phone' : 'whatsapp';
    if (window.gtag) { window.gtag('event', 'contact_click', { method: method }); }
    if (window.fbq) { window.fbq('track', 'Contact', { content_category: method }); }
  });

  /* ------------------------------------------------------------ Toasts auto-dismiss */
  $$('.toast').forEach(function (t, i) { setTimeout(function () { t.style.transition = 'opacity .6s, transform .6s'; t.style.opacity = 0; t.style.transform = 'translateY(12px)'; setTimeout(function () { t.remove(); }, 700); }, 7000 + i * 600); });
  if (location.hash === '#form') { var fc = $('#form'); if (fc && $('.toast, .alert--error')) { setTimeout(function () { fc.scrollIntoView({ block: 'center' }); }, 300); } }
})();
