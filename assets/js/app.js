/* ==========================================================================
   ELVARA — public site behaviour
   Progressive enhancement: everything is readable without JS; animations are
   skipped for prefers-reduced-motion or when GSAP fails to load.
   ========================================================================== */
(function () {
  'use strict';
  window.__elvara = true;

  var root = document.documentElement;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var hasGsap = typeof window.gsap !== 'undefined';
  var hasST = hasGsap && typeof window.ScrollTrigger !== 'undefined';
  var canAnimate = hasGsap && hasST && !reduce;
  var fine = window.matchMedia('(pointer: fine)').matches;
  var lenis = null;

  if (!canAnimate) { root.classList.remove('has-anim'); root.classList.add('no-loader'); }
  if (hasST) { gsap.registerPlugin(ScrollTrigger); }

  /* ------------------------------------------------------------ Navbar */
  var nav = $('#nav');
  var fab = $('.fab__top');
  var forceSolid = nav && nav.getAttribute('data-solid') === '1';
  function onScroll() {
    var y = window.pageYOffset || document.documentElement.scrollTop;
    if (nav) { nav.classList.toggle('is-solid', forceSolid || y > 40); }
    if (fab) { fab.classList.toggle('is-visible', y > 700); }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (fab) { fab.addEventListener('click', function () { lenis ? lenis.scrollTo(0) : window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); }); }

  var burger = $('.burger');
  var mnav = $('#mnav');
  function setMenu(open) {
    root.classList.toggle('menu-open', open);
    if (burger) { burger.setAttribute('aria-expanded', String(open)); burger.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu'); }
    if (mnav) { mnav.setAttribute('aria-hidden', String(!open)); }
    document.body.style.overflow = open ? 'hidden' : '';
    if (lenis) { open ? lenis.stop() : lenis.start(); }
    if (nav && open) { nav.classList.remove('is-solid'); } else { onScroll(); }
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

  /* ------------------------------------------------------------ Smooth scroll (Lenis) */
  if (canAnimate && window.Lenis && fine && window.innerWidth >= 1024) {
    lenis = new Lenis({ duration: 1.1, easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); }, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(function (t) { lenis.raf(t * 1000); });
    gsap.ticker.lagSmoothing(0);
  }
  $$('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var id = a.getAttribute('href'); if (id.length < 2) { return; }
      var t = $(id); if (!t) { return; }
      e.preventDefault();
      if (lenis) { lenis.scrollTo(t, { offset: -70 }); } else { t.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' }); }
    });
  });

  /* ------------------------------------------------------------ Page transition (light) */
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) { return; }
    if ((a.target && a.target !== '_self') || a.hasAttribute('download') || reduce) { return; }
    var href = a.getAttribute('href');
    if (!href || /^(#|mailto:|tel:|javascript:)/i.test(href)) { return; }
    var u; try { u = new URL(a.href, location.href); } catch (err) { return; }
    if (u.origin !== location.origin) { return; }
    if (u.pathname === location.pathname && u.search === location.search) { return; }
    e.preventDefault();
    root.classList.add('is-leaving');
    setTimeout(function () { location.href = a.href; }, 360);
  });
  window.addEventListener('pageshow', function (e) { if (e.persisted) { root.classList.remove('is-leaving'); } });

  /* ------------------------------------------------------------ Split text */
  function splitText(el) {
    (function walk(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (child) {
        if (child.nodeType === 3) {
          var frag = document.createDocumentFragment();
          child.textContent.split(/(\s+)/).forEach(function (p) {
            if (!p) { return; }
            if (/^\s+$/.test(p)) { frag.appendChild(document.createTextNode(' ')); return; }
            var w = document.createElement('span'); w.className = 'w';
            var i = document.createElement('span'); i.className = 'wi'; i.textContent = p;
            w.appendChild(i); frag.appendChild(w);
          });
          node.replaceChild(frag, child);
        } else if (child.nodeType === 1 && child.tagName !== 'BR') { walk(child); }
      });
    })(el);
    return $$('.wi', el);
  }

  /* ------------------------------------------------------------ Counters */
  function formatNum(v, dec) { return dec ? v.toLocaleString('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec }) : Math.round(v).toLocaleString('id-ID'); }
  function setupCounters() {
    $$('[data-count]').forEach(function (el) {
      var target = parseFloat(el.getAttribute('data-count')) || 0;
      var dec = (String(el.getAttribute('data-count')).split('.')[1] || '').length;
      if (!canAnimate) { return; }
      el.textContent = formatNum(0, dec);
      ScrollTrigger.create({
        trigger: el, start: 'top 92%', once: true,
        onEnter: function () { var o = { v: 0 }; gsap.to(o, { v: target, duration: 2.2, ease: 'power2.out', onUpdate: function () { el.textContent = formatNum(o.v, dec); } }); }
      });
    });
  }

  /* ------------------------------------------------------------ Animations bootstrap */
  var started = false;
  function startAnimations() {
    if (started) { return; } started = true;
    if (!canAnimate) { return; }
    var ease = 'expo.out';

    // ---- hero / banner intro (plays once, right after the loader)
    var heroEl = $('.hero') || $('.banner');
    var tl = gsap.timeline({ defaults: { ease: ease } });
    var heroSplits = $$('[data-split]').filter(function (el) { return heroEl && heroEl.contains(el); });
    var heroFades = $$('[data-hero-fade]');
    var heroWords = [];
    heroSplits.forEach(function (el) { var w = splitText(el); heroWords = heroWords.concat(w); gsap.set(w, { yPercent: 112 }); el.classList.add('is-in'); });
    heroFades.forEach(function (el) { gsap.set(el, { opacity: 0, y: 24 }); el.classList.add('is-in'); });
    var heroImg = $('[data-hero-bg] img');
    if (heroImg) { tl.fromTo(heroImg, { scale: 1.18 }, { scale: 1, duration: 2.6, ease: 'power3.out' }, 0); }
    var ring = $('.hero__ring');
    if (ring) { tl.fromTo(ring, { scale: .82, opacity: 0 }, { scale: 1, opacity: 1, duration: 2.2 }, .2); }
    if (heroWords.length) { tl.to(heroWords, { yPercent: 0, duration: 1.25, stagger: .06 }, .25); }
    if (heroFades.length) { tl.to(heroFades, { opacity: 1, y: 0, duration: 1, stagger: .12, clearProps: 'opacity,transform' }, .65); }

    // ---- scroll based effects
    var heroBg = $('[data-hero-bg]');
    if (heroBg) { gsap.to(heroBg, { yPercent: 6, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } }); }
    $$('[data-parallax]').forEach(function (el) {
      var f = parseFloat(el.getAttribute('data-parallax')) || .08;
      gsap.fromTo(el, { yPercent: -f * 100 }, { yPercent: f * 100, ease: 'none', scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
    });

    // ---- split headings (outside hero)
    $$('[data-split]').forEach(function (el) {
      if (el.classList.contains('is-in')) { return; }
      var words = splitText(el);
      gsap.set(words, { yPercent: 112 });
      el.classList.add('is-in');
      ScrollTrigger.create({ trigger: el, start: 'top 90%', once: true, onEnter: function () { gsap.to(words, { yPercent: 0, duration: 1.1, ease: ease, stagger: .045 }); } });
    });

    // ---- generic reveals
    $$('[data-reveal]').forEach(function (el) {
      if (el.classList.contains('is-in')) { return; }
      var kind = el.getAttribute('data-reveal');
      var from = { opacity: 0, y: 30 };
      if (kind === 'left') { from = { opacity: 0, x: -44 }; } else if (kind === 'right') { from = { opacity: 0, x: 44 }; } else if (kind === 'zoom') { from = { opacity: 0, scale: .9 }; }
      gsap.set(el, from); el.classList.add('is-in');
      ScrollTrigger.create({ trigger: el, start: 'top 90%', once: true, onEnter: function () { gsap.to(el, { opacity: 1, x: 0, y: 0, scale: 1, duration: 1.05, ease: ease, clearProps: 'opacity,transform' }); } });
    });
    $$('[data-stagger]').forEach(function (group) {
      var kids = Array.prototype.slice.call(group.children).filter(function (k) { return !k.classList.contains('is-in'); });
      if (!kids.length) { return; }
      gsap.set(kids, { opacity: 0, y: 36 }); kids.forEach(function (k) { k.classList.add('is-in'); });
      ScrollTrigger.create({ trigger: group, start: 'top 88%', once: true, onEnter: function () { gsap.to(kids, { opacity: 1, y: 0, duration: 1, ease: ease, stagger: .1, clearProps: 'opacity,transform' }); } });
    });
    // services bento / cards that use data-reveal individually get a gentle stagger by batch
    $$('.img-reveal').forEach(function (el) {
      var img = $('img', el);
      gsap.set(el, { clipPath: 'inset(0% 0% 100% 0%)' }); el.classList.add('is-in');
      if (img) { gsap.set(img, { scale: 1.28 }); }
      ScrollTrigger.create({
        trigger: el, start: 'top 88%', once: true,
        onEnter: function () {
          gsap.to(el, { clipPath: 'inset(0% 0% 0% 0%)', duration: 1.4, ease: 'power4.inOut', clearProps: 'clipPath' });
          if (img) { gsap.to(img, { scale: 1, duration: 1.9, ease: 'power3.out', clearProps: 'transform' }); }
        }
      });
    });

    setupCounters();

    // ---- magnetic buttons (fine pointers only)
    if (fine) {
      $$('[data-magnetic]').forEach(function (el) {
        var xTo = gsap.quickTo(el, 'x', { duration: .55, ease: 'power3' });
        var yTo = gsap.quickTo(el, 'y', { duration: .55, ease: 'power3' });
        el.addEventListener('mousemove', function (e) { var r = el.getBoundingClientRect(); xTo((e.clientX - r.left - r.width / 2) * .22); yTo((e.clientY - r.top - r.height / 2) * .32); });
        el.addEventListener('mouseleave', function () { xTo(0); yTo(0); });
      });
    }

    window.addEventListener('load', function () { ScrollTrigger.refresh(); });
    if (document.fonts && document.fonts.ready) { document.fonts.ready.then(function () { ScrollTrigger.refresh(); }); }
  }

  /* ------------------------------------------------------------ Loader */
  var loader = $('.loader');
  var loaderActive = loader && window.getComputedStyle(loader).display !== 'none';
  if (loaderActive && canAnimate) {
    var t0 = performance.now();
    var hide = function () {
      var wait = Math.max(0, 1500 - (performance.now() - t0));
      setTimeout(function () {
        try { sessionStorage.setItem('elvara_seen', '1'); } catch (e) { /* ignore */ }
        gsap.to(loader, { yPercent: -100, duration: .95, ease: 'power4.inOut', onComplete: function () { loader.remove(); } });
        setTimeout(startAnimations, 450);
      }, wait);
    };
    if (document.readyState === 'complete') { hide(); } else { window.addEventListener('load', hide); }
  } else {
    if (loader) { loader.remove(); }
    try { sessionStorage.setItem('elvara_seen', '1'); } catch (e) { /* ignore */ }
    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', startAnimations); } else { startAnimations(); }
  }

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
      var apply = function () {
        items.forEach(function (it) { it.classList.toggle('is-hidden', !(v === '*' || it.getAttribute('data-cat') === v)); });
        if (gridMode) { target.classList.toggle('is-filtered', v !== '*'); }
        target.dispatchEvent(new CustomEvent('filtered'));
        var shown = items.filter(function (it) { return !it.classList.contains('is-hidden'); });
        if (canAnimate) { gsap.fromTo(shown, { opacity: 0, y: 24, scale: .98 }, { opacity: 1, y: 0, scale: 1, duration: .7, ease: 'expo.out', stagger: .06, clearProps: 'opacity,transform' }); }
        if (target.scrollTo) { target.scrollTo({ left: 0 }); }
        if (window.ScrollTrigger) { setTimeout(function () { ScrollTrigger.refresh(); }, 80); }
      };
      if (canAnimate) { gsap.to(items, { opacity: 0, duration: .18, onComplete: apply }); } else { apply(); }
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
    function step(dir) { var card = track.firstElementChild; var w = card ? card.getBoundingClientRect().width + 20 : 320; track.scrollBy({ left: dir * w * (window.innerWidth > 900 ? 2 : 1), behavior: reduce ? 'auto' : 'smooth' }); }
    if (prev) { prev.addEventListener('click', function () { step(-1); }); }
    if (next) { next.addEventListener('click', function () { step(1); }); }
    track.addEventListener('scroll', update, { passive: true });
    track.addEventListener('filtered', update);
    window.addEventListener('resize', update);
    // mouse drag
    var down = false, sx = 0, sl = 0, moved = false;
    track.addEventListener('pointerdown', function (e) { if (e.pointerType !== 'mouse') { return; } down = true; moved = false; sx = e.clientX; sl = track.scrollLeft; });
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
      phone: function (v) { return v === '' || /^[0-9+()\-\s.]{6,25}$/.test(v) ? '' : 'Nomor telepon tidak valid.'; },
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

  /* ------------------------------------------------------------ Toasts auto-dismiss */
  $$('.toast').forEach(function (t, i) { setTimeout(function () { t.style.transition = 'opacity .6s, transform .6s'; t.style.opacity = 0; t.style.transform = 'translateY(12px)'; setTimeout(function () { t.remove(); }, 700); }, 7000 + i * 600); });
  if (location.hash === '#form') { var fc = $('#form'); if (fc && $('.toast, .alert--error')) { setTimeout(function () { fc.scrollIntoView({ block: 'center' }); }, 300); } }
})();
