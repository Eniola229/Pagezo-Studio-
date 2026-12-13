/* Support widget (Orby-style panel). Talks to the JSON endpoints under data-base. */
(function () {
  'use strict';
  var root = document.getElementById('support-widget'); if (!root) return;
  var P = window.Pagezo || {}, base = root.getAttribute('data-base');
  var fab = root.querySelector('.sw-fab'), panel = root.querySelector('.sw-panel');
  var views = { home: root.querySelector('[data-view=home]'), thread: root.querySelector('[data-view=thread]'), notes: root.querySelector('[data-view=notes]'), tickets: root.querySelector('[data-view=tickets]') };
  var segBtns = Array.prototype.slice.call(root.querySelectorAll('[data-seg]'));
  var input = root.querySelector('.sw-input input'), form = root.querySelector('.sw-input'), msgs = root.querySelector('.sw-msgs'), results = root.querySelector('[data-results]');
  var current = null, poll = null, i18n = JSON.parse(root.getAttribute('data-i18n') || '{}');
  function t(k, d) { return i18n[k] || d; }
  function get(u) { return fetch(base + u, { headers: { Accept: 'application/json' }, credentials: 'same-origin' }).then(function (r) { if (!r.ok) throw new Error('x'); return r.json(); }); }
  function show(name) {
    Object.keys(views).forEach(function (k) { if (views[k]) views[k].hidden = k !== name; });
    segBtns.forEach(function (b) { b.setAttribute('aria-pressed', (b.getAttribute('data-seg') === 'notes') === (name === 'notes') ? 'true' : 'false'); });
    form.hidden = name === 'notes' || name === 'tickets';
    input.placeholder = name === 'thread' ? t('reply', 'Write a reply') : t('ask', 'What are you looking for?');
    if (name !== 'thread') { stopPoll(); current = null; }
  }
  function open(on) {
    panel.classList.toggle('is-open', on); fab.setAttribute('aria-expanded', on ? 'true' : 'false');
    if (on) { show('home'); setTimeout(function () { input.focus(); }, 50); } else stopPoll();
  }
  fab.addEventListener('click', function () { open(!panel.classList.contains('is-open')); });
  root.querySelector('[data-close]').addEventListener('click', function () { open(false); });
  root.querySelector('[data-new]').addEventListener('click', function () { show('home'); input.focus(); });
  segBtns.forEach(function (b) { b.addEventListener('click', function () { var n = b.getAttribute('data-seg'); show(n); if (n === 'notes') loadNotes(); }); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && panel.classList.contains('is-open')) open(false); });

  function el(tag, cls, text) { var e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; return e; }
  function arrowBtn(label, handler, href) {
    var b = el(href ? 'a' : 'button', ''); if (href) b.href = href; else b.type = 'button';
    b.appendChild(el('span', '', label)); var s = root.querySelector('template[data-arrow]'); if (s) b.appendChild(s.content.cloneNode(true));
    if (handler) b.addEventListener('click', handler); return b;
  }
  function renderMsg(m) {
    var d = el('div', 'sw-msg ' + (m.from === 'user' ? 'sw-msg--me' : 'sw-msg--staff'), m.body); d.appendChild(el('small', '', m.time || '')); return d;
  }
  function openTicket(id) {
    current = id; show('thread'); msgs.innerHTML = '';
    get('/tickets/' + id).then(function (d) {
      root.querySelector('[data-thread-title]').textContent = d.subject + ' (' + d.status + ')';
      msgs.innerHTML = ''; d.messages.forEach(function (m) { msgs.appendChild(renderMsg(m)); }); views.thread.scrollTop = views.thread.scrollHeight;
      stopPoll(); poll = setInterval(function () { if (!current) return; get('/tickets/' + current).then(function (x) { if (x.messages.length !== msgs.children.length) { msgs.innerHTML = ''; x.messages.forEach(function (m) { msgs.appendChild(renderMsg(m)); }); views.thread.scrollTop = views.thread.scrollHeight; } }); }, 15000);
    }).catch(function () { P.toast && P.toast(t('error', 'Could not load this conversation'), 'error'); show('home'); });
  }
  function stopPoll() { if (poll) { clearInterval(poll); poll = null; } }

  var st; input.addEventListener('input', function () {
    if (current) return; clearTimeout(st); var q = input.value.trim();
    if (q.length < 2) { results.innerHTML = ''; return; }
    st = setTimeout(function () {
      get('/search?q=' + encodeURIComponent(q)).then(function (d) {
        results.innerHTML = ''; (d.results || []).forEach(function (a) { results.appendChild(arrowBtn(a.title, null, a.url)); });
        results.appendChild(arrowBtn(t('talk', 'Talk to a person about "') + q + '"', function () { startTicket(q); }));
      });
    }, 220);
  });
  function startTicket(text) {
    var subj = text.length > 70 ? text.slice(0, 67) + '...' : text;
    P.post(base + '/tickets', { subject: subj, body: text }).then(function (r) { return r.json().then(function (d) { if (!r.ok) throw new Error(d.message || 'x'); return d; }); })
      .then(function (d) { input.value = ''; results.innerHTML = ''; openTicket(d.id); loadTickets(); })
      .catch(function (e) { P.toast && P.toast(e.message === 'x' ? t('error', 'Could not send your message') : e.message, 'error'); });
  }
  form.addEventListener('submit', function (e) {
    e.preventDefault(); var v = input.value.trim(); if (!v) return;
    if (current) { P.post(base + '/tickets/' + current + '/messages', { body: v }).then(function (r) { if (!r.ok) throw 0; input.value = ''; openTicket(current); }).catch(function () { P.toast && P.toast(t('error', 'Could not send your message'), 'error'); }); }
    else startTicket(v);
  });
  function loadTickets() {
    var box = root.querySelector('[data-tickets]'); if (!box) return;
    get('/tickets').then(function (d) {
      box.innerHTML = ''; if (!d.tickets.length) { box.appendChild(el('p', 'small muted', t('noconv', 'No conversations yet.'))); return; }
      d.tickets.forEach(function (x) { box.appendChild(arrowBtn(x.subject + ' - ' + x.status, function () { openTicket(x.id); })); });
    }).catch(function () {});
  }
  function loadNotes() {
    var box = root.querySelector('[data-notes]'); box.innerHTML = '';
    get('/notifications').then(function (d) {
      if (!d.items.length) { box.appendChild(el('p', 'small muted', t('nonotes', 'You are all caught up.'))); return; }
      d.items.forEach(function (n) { var c = el('div', 'card'); c.style.marginBottom = '10px'; c.appendChild(el('strong', 'small', n.title)); c.appendChild(el('p', 'small muted', n.body)); box.appendChild(c); });
      var dot = root.querySelector('.sw-fab__dot'); if (dot) dot.hidden = true;
    });
  }
  loadTickets();
})();
