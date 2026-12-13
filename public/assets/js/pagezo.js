/* Pagezo core behaviour. No dependencies. Loaded with defer from the same origin (CSP script-src 'self' + nonce). */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  window.Pagezo = window.Pagezo || {};

  function toast(msg, type) {
    var box = $('.toasts');
    if (!box) { box = document.createElement('div'); box.className = 'toasts'; box.setAttribute('role', 'status'); box.setAttribute('aria-live', 'polite'); document.body.appendChild(box); }
    var t = document.createElement('div'); t.className = 'toast toast--' + (type || 'success');
    var s = document.createElement('span'); s.textContent = msg; t.appendChild(s);
    var b = document.createElement('button'); b.type = 'button'; b.setAttribute('aria-label', 'Dismiss'); b.textContent = '×'; b.onclick = function () { t.remove(); };
    t.appendChild(b); box.appendChild(t); setTimeout(function () { t.remove(); }, 5000);
  }
  Pagezo.toast = toast;
  Pagezo.csrf = csrf;
  Pagezo.post = function (url, data) {
    return fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify(data || {}) });
  };

  /* theme: system | light | dark. Applied before paint by the inline bootstrap in <head>. */
  function applyTheme(mode) {
    var r = document.documentElement;
    if (mode === 'light' || mode === 'dark') r.setAttribute('data-theme', mode); else r.removeAttribute('data-theme');
    document.cookie = 'pz_theme=' + mode + ';path=/;max-age=31536000;SameSite=Lax' + (window.PZ_COOKIE_DOMAIN ? ';domain=' + window.PZ_COOKIE_DOMAIN : '') + (location.protocol === 'https:' ? ';Secure' : '');
    $$('[data-theme-set]').forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-theme-set') === mode ? 'true' : 'false'); });
  }
  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-theme-set]'); if (!t) return;
    var mode = t.getAttribute('data-theme-set'); applyTheme(mode);
    if (t.hasAttribute('data-persist') && window.PZ_PREF_URL) Pagezo.post(window.PZ_PREF_URL + '/theme', { value: mode });
  });

  /* modals via <dialog> */
  document.addEventListener('click', function (e) {
    var o = e.target.closest('[data-modal-open]');
    if (o) { var d = document.getElementById(o.getAttribute('data-modal-open')); if (d && d.showModal) { d.showModal(); var f = $('[autofocus],input,button', d); } return; }
    var c = e.target.closest('[data-modal-close]');
    if (c) { var dd = c.closest('dialog'); if (dd) dd.close(); return; }
    if (e.target.tagName === 'DIALOG' && e.target.classList.contains('modal')) {
      var r = e.target.getBoundingClientRect();
      if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) e.target.close();
    }
  });

  /* dropdown menus */
  function closeMenus(except) { $$('.menu.is-open').forEach(function (m) { if (m !== except) { m.classList.remove('is-open'); var b = m.previousElementSibling; if (b) b.setAttribute('aria-expanded', 'false'); } }); }
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-menu]');
    if (b) {
      var m = b.nextElementSibling; var open = !m.classList.contains('is-open'); closeMenus(m);
      m.classList.toggle('is-open', open); b.setAttribute('aria-expanded', open ? 'true' : 'false'); return;
    }
    if (!e.target.closest('.menu')) closeMenus();
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeMenus(); closeMega(); } });

  /* mega menu (marketing header) */
  function closeMega(except) { $$('.mega.is-open').forEach(function (m) { if (m !== except) { m.classList.remove('is-open'); var b = m.previousElementSibling; if (b) b.setAttribute('aria-expanded', 'false'); } }); }
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-mega]');
    if (b) { var m = b.nextElementSibling; var open = !m.classList.contains('is-open'); closeMega(m); m.classList.toggle('is-open', open); b.setAttribute('aria-expanded', open ? 'true' : 'false'); return; }
    if (!e.target.closest('.mega')) closeMega();
  });

  /* mobile nav and app shell nav */
  document.addEventListener('click', function (e) {
    var o = e.target.closest('[data-mobile-nav]');
    if (o) { var n = document.getElementById('mobile-nav'); if (n) { n.classList.toggle('is-open'); document.body.style.overflow = n.classList.contains('is-open') ? 'hidden' : ''; } return; }
    var s = e.target.closest('[data-shell-toggle]');
    if (s) { var sh = $('.shell'); if (sh) sh.classList.toggle('nav-open'); return; }
    if (e.target.classList && e.target.classList.contains('shell') ) e.target.classList.remove('nav-open');
  });

  /* password reveal */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('.toggle-pass'); if (!b) return;
    var i = b.parentElement.querySelector('input'); var show = i.type === 'password';
    i.type = show ? 'text' : 'password'; b.setAttribute('aria-pressed', show ? 'true' : 'false');
  });

  /* confirm prompts on forms/buttons */
  document.addEventListener('submit', function (e) {
    var m = e.target.getAttribute('data-confirm'); if (m && !window.confirm(m)) e.preventDefault();
    var btn = e.target.querySelector('button[type=submit][data-loading]');
    if (btn && !e.defaultPrevented) setTimeout(function () { btn.classList.add('is-loading'); }, 0);
  });

  /* copy to clipboard */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-copy]'); if (!b) return;
    var v = b.getAttribute('data-copy');
    (navigator.clipboard ? navigator.clipboard.writeText(v) : Promise.reject()).then(function () { toast(b.getAttribute('data-copied') || 'Copied'); }, function () { toast('Copy failed', 'error'); });
  });

  /* pricing toggles: audience and billing period */
  var pricing = $('[data-pricing]');
  if (pricing) {
    var state = { period: 'monthly', audience: 'individual' };
    var render = function () {
      $$('[data-period]', pricing).forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-period') === state.period ? 'true' : 'false'); });
      $$('[data-audience]', pricing).forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-audience') === state.audience ? 'true' : 'false'); });
      $$('[data-show-period]', pricing).forEach(function (el) { el.hidden = el.getAttribute('data-show-period') !== state.period; });
      $$('[data-plan-audience]', pricing).forEach(function (el) { var a = el.getAttribute('data-plan-audience'); el.hidden = a !== 'all' && a !== state.audience; });
    };
    pricing.addEventListener('click', function (e) {
      var p = e.target.closest('[data-period]'); if (p) { state.period = p.getAttribute('data-period'); render(); }
      var a = e.target.closest('[data-audience]'); if (a) { state.audience = a.getAttribute('data-audience'); render(); }
    });
    render();
  }

  /* language / currency / theme popup */
  document.addEventListener('click', function (e) {
    var o = e.target.closest('[data-pref]'); if (!o) return;
    var kind = o.getAttribute('data-pref'), val = o.getAttribute('data-value');
    if (!window.PZ_PREF_URL) return;
    Pagezo.post(window.PZ_PREF_URL + '/' + kind, { value: val }).then(function (r) { if (r.ok) location.reload(); else toast('Could not save that choice', 'error'); });
  });

  /* tabs */
  $$('[role=tablist]').forEach(function (list) {
    var tabs = $$('[role=tab]', list);
    tabs.forEach(function (t) {
      t.addEventListener('click', function () {
        tabs.forEach(function (x) { var on = x === t; x.setAttribute('aria-selected', on ? 'true' : 'false'); var p = document.getElementById(x.getAttribute('aria-controls')); if (p) p.hidden = !on; });
      });
    });
  });

  /* help centre live search */
  var hs = $('[data-help-search]');
  if (hs) {
    var input = $('input', hs), out = $('.search__results', hs), tmr;
    input.addEventListener('input', function () {
      clearTimeout(tmr); var q = input.value.trim();
      if (q.length < 2) { out.hidden = true; return; }
      tmr = setTimeout(function () {
        fetch(hs.getAttribute('data-url') + '?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' } }).then(function (r) { return r.json(); }).then(function (d) {
          out.innerHTML = '';
          (d.results || []).forEach(function (a) { var l = document.createElement('a'); l.href = a.url; var s = document.createElement('strong'); s.textContent = a.title; var m = document.createElement('small'); m.textContent = a.category || ''; l.appendChild(s); l.appendChild(m); out.appendChild(l); });
          if (!out.children.length) { var n = document.createElement('div'); n.className = 'small muted'; n.style.padding = '12px 14px'; n.textContent = hs.getAttribute('data-empty') || 'No results'; out.appendChild(n); }
          out.hidden = false;
        }).catch(function () { out.hidden = true; });
      }, 200);
    });
    document.addEventListener('click', function (e) { if (!hs.contains(e.target)) out.hidden = true; });
  }

  /* video poster click-to-play */
  document.addEventListener('click', function (e) {
    var p = e.target.closest('[data-play]'); if (!p) return;
    var v = p.parentElement.querySelector('video'); if (v) { v.controls = true; v.play(); p.remove(); }
  });

  /* command palette: Ctrl/Cmd+K focuses the topbar search or opens the dialog */
  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      var d = document.getElementById('palette'); if (d && d.showModal) { e.preventDefault(); d.showModal(); var i = $('input', d); if (i) i.focus(); }
    }
  });
  var pal = document.getElementById('palette');
  if (pal) {
    var pi = $('input', pal), pr = $('.palette__results', pal), pt;
    pi.addEventListener('input', function () {
      clearTimeout(pt); var q = pi.value.trim();
      pt = setTimeout(function () {
        fetch(pal.getAttribute('data-url') + '?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' }, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (d) {
          pr.innerHTML = '';
          (d.results || []).forEach(function (a) { var l = document.createElement('a'); l.href = a.url; l.className = 'side-link'; l.textContent = a.title; if (a.group) { var s = document.createElement('small'); s.className = 'muted'; s.style.marginInlineStart = 'auto'; s.textContent = a.group; l.appendChild(s); } pr.appendChild(l); });
        });
      }, 150);
    });
  }

  /* forms marked data-autosubmit save themselves once an upload inside them has finished */
  document.addEventListener('pz:uploaded', function (e) {
    var f = e.target.closest && e.target.closest('form[data-autosubmit]');
    if (f && f.requestSubmit) setTimeout(function () { f.requestSubmit(); }, 300);
  });

  /* print buttons (invoice page) */
  $$('[data-print]').forEach(function (b) { b.addEventListener('click', function () { window.print(); }); });

  /* flash messages become toasts */
  $$('[data-flash]').forEach(function (el) { toast(el.getAttribute('data-flash'), el.getAttribute('data-type') || 'success'); el.remove(); });
})();
