/* ELVARA admin — sidebar, confirmations, previews, slug, counters, rich-text editor */
(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* sidebar (mobile) */
  var adm = $('.adm'); var burger = $('.burger');
  if (adm && burger) {
    burger.addEventListener('click', function () { adm.classList.toggle('nav-open'); });
    adm.addEventListener('click', function (e) { if (adm.classList.contains('nav-open') && !e.target.closest('.side') && !e.target.closest('.burger')) { adm.classList.remove('nav-open'); } });
  }

  /* confirm destructive actions */
  document.addEventListener('submit', function (e) {
    var msg = e.target.getAttribute('data-confirm');
    if (msg && !window.confirm(msg)) { e.preventDefault(); }
  });

  /* auto-submit toggles */
  $$('[data-autosubmit]').forEach(function (el) { el.addEventListener('change', function () { el.form.submit(); }); });

  /* password reveal */
  $$('.pw button').forEach(function (b) {
    b.addEventListener('click', function () {
      var i = $('input', b.parentNode); var show = i.type === 'password'; i.type = show ? 'text' : 'password'; b.textContent = show ? 'Sembunyikan' : 'Tampilkan';
    });
  });

  /* image previews */
  $$('.imgf input[type=file]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var f = inp.files && inp.files[0]; var box = $('.imgf__preview', inp.closest('.imgf'));
      if (!f || !box) { return; }
      var url = URL.createObjectURL(f);
      box.innerHTML = ''; var im = document.createElement('img'); im.src = url; im.alt = ''; box.appendChild(im);
    });
  });
  $$('input[data-multi-preview]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var wrap = $('.newprev', inp.parentNode); if (!wrap) { return; } wrap.innerHTML = '';
      Array.prototype.slice.call(inp.files).slice(0, 30).forEach(function (f) { var im = document.createElement('img'); im.src = URL.createObjectURL(f); im.alt = ''; wrap.appendChild(im); });
    });
  });

  /* slug from source */
  function slugify(s) {
    return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/&/g, ' dan ').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 120);
  }
  $$('input[data-slug-source]').forEach(function (slug) {
    var src = document.getElementById(slug.getAttribute('data-slug-source')); if (!src) { return; }
    var touched = slug.value !== '';
    slug.addEventListener('input', function () { touched = slug.value !== ''; });
    src.addEventListener('input', function () { if (!touched) { slug.value = slugify(src.value); } });
  });

  /* character counters */
  $$('[data-counter]').forEach(function (el) {
    var max = parseInt(el.getAttribute('data-counter'), 10); var c = document.createElement('span'); c.className = 'counter';
    var lbl = el.closest('.field') && $('label', el.closest('.field')); if (!lbl) { return; } lbl.appendChild(c);
    var upd = function () { var n = el.value.length; c.textContent = n + '/' + max; c.classList.toggle('over', n > max); };
    el.addEventListener('input', upd); upd();
  });

  /* rich text editor */
  function cmd(c, v) { document.execCommand(c, false, v || null); }
  $$('textarea.js-rte').forEach(function (ta) {
    var wrap = document.createElement('div'); wrap.className = 'rte';
    var bar = document.createElement('div'); bar.className = 'rte__bar';
    var area = document.createElement('div'); area.className = 'rte__area'; area.contentEditable = 'true'; area.innerHTML = ta.value;
    var src = document.createElement('textarea'); src.className = 'rte__src'; src.setAttribute('spellcheck', 'false');
    var tools = [
      ['B', 'Tebal', function () { cmd('bold'); }], ['I', 'Miring', function () { cmd('italic'); }], ['U', 'Garis bawah', function () { cmd('underline'); }], '|',
      ['H2', 'Judul 2', function () { cmd('formatBlock', 'H2'); }], ['H3', 'Judul 3', function () { cmd('formatBlock', 'H3'); }], ['¶', 'Paragraf', function () { cmd('formatBlock', 'P'); }], '|',
      ['• List', 'Daftar bullet', function () { cmd('insertUnorderedList'); }], ['1. List', 'Daftar angka', function () { cmd('insertOrderedList'); }], ['❝', 'Kutipan', function () { cmd('formatBlock', 'BLOCKQUOTE'); }], '|',
      ['Link', 'Sisipkan tautan', function () { var u = window.prompt('URL tautan (https://…)', 'https://'); if (u) { cmd('createLink', u); } }], ['Unlink', 'Hapus tautan', function () { cmd('unlink'); }], '|',
      ['↶', 'Urungkan', function () { cmd('undo'); }], ['↷', 'Ulangi', function () { cmd('redo'); }], ['Clear', 'Bersihkan format', function () { cmd('removeFormat'); cmd('formatBlock', 'P'); }], '|',
      ['HTML', 'Lihat/ubah kode HTML', function (btn) {
        var on = wrap.classList.toggle('is-src'); btn.classList.toggle('on', on);
        if (on) { src.value = area.innerHTML; } else { area.innerHTML = src.value; }
      }]
    ];
    tools.forEach(function (t) {
      if (t === '|') { var s = document.createElement('span'); s.className = 'sep'; bar.appendChild(s); return; }
      var b = document.createElement('button'); b.type = 'button'; b.textContent = t[0]; b.title = t[1]; b.setAttribute('aria-label', t[1]);
      b.addEventListener('mousedown', function (e) { e.preventDefault(); });
      b.addEventListener('click', function () { if (t[0] !== 'HTML') { area.focus(); } t[2](b); });
      bar.appendChild(b);
    });
    wrap.appendChild(bar); wrap.appendChild(area); wrap.appendChild(src);
    ta.parentNode.insertBefore(wrap, ta); ta.style.display = 'none';
    area.addEventListener('paste', function (e) {
      e.preventDefault(); var t = (e.clipboardData || window.clipboardData).getData('text/plain'); document.execCommand('insertText', false, t);
    });
    ta.form.addEventListener('submit', function () { ta.value = wrap.classList.contains('is-src') ? src.value : area.innerHTML; });
  });

  /* auto-dismiss success alerts */
  $$('.alert--success').forEach(function (a) { setTimeout(function () { a.style.transition = 'opacity .6s'; a.style.opacity = 0; setTimeout(function () { a.remove(); }, 700); }, 6000); });
})();
