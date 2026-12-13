/* Direct-to-storage uploader. Works with the server endpoints: init, complete, resume, direct (local fallback).
   Usage: Pagezo.upload(file, {endpoint:'/uploads', purpose:'library', onProgress(p), signal}) -> Promise<media>. */
(function () {
  'use strict';
  var P = (window.Pagezo = window.Pagezo || {});
  var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  var PART = 16 * 1024 * 1024, MULTI_FROM = 50 * 1024 * 1024;

  function api(url, body, method) {
    return fetch(url, { method: method || 'POST', credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json', 'Content-Type': 'application/json' }, body: body ? JSON.stringify(body) : undefined })
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (d) { if (!r.ok) { var e = new Error(d.message || 'Upload failed'); e.status = r.status; throw e; } return d; }); });
  }
  function putXhr(url, blob, headers, onp, signal) {
    return new Promise(function (res, rej) {
      var x = new XMLHttpRequest(); x.open('PUT', url);
      Object.keys(headers || {}).forEach(function (k) { x.setRequestHeader(k, headers[k]); });
      x.upload.onprogress = function (e) { if (e.lengthComputable && onp) onp(e.loaded); };
      x.onload = function () { (x.status >= 200 && x.status < 300) ? res(x.getResponseHeader('ETag')) : rej(new Error('Storage rejected the upload (' + x.status + ')')); };
      x.onerror = function () { rej(new Error('Network error during upload')); };
      if (signal) signal.addEventListener('abort', function () { x.abort(); rej(new Error('Upload cancelled')); });
      x.send(blob);
    });
  }
  function retry(fn, n) { return fn().catch(function (e) { if (n <= 0 || /cancel/i.test(e.message)) throw e; return new Promise(function (r) { setTimeout(r, 800); }).then(function () { return retry(fn, n - 1); }); }); }

  P.upload = function (file, o) {
    o = o || {}; var ep = o.endpoint || '/uploads'; var prog = o.onProgress || function () {};
    return api(ep + '/init', { name: file.name, size: file.size, type: file.type, purpose: o.purpose || 'library', meta: o.meta || {} }).then(function (init) {
      if (init.mode === 'direct') {
        var fd = new FormData(); fd.append('file', file); fd.append('id', init.id);
        return new Promise(function (res, rej) {
          var x = new XMLHttpRequest(); x.open('POST', init.url); x.setRequestHeader('X-CSRF-TOKEN', csrf); x.setRequestHeader('Accept', 'application/json');
          x.upload.onprogress = function (e) { if (e.lengthComputable) prog(e.loaded / e.total); };
          x.onload = function () { var d = {}; try { d = JSON.parse(x.responseText); } catch (e) {} x.status < 300 ? res(d.media || d) : rej(new Error(d.message || 'Upload failed')); };
          x.onerror = function () { rej(new Error('Network error during upload')); };
          if (o.signal) o.signal.addEventListener('abort', function () { x.abort(); rej(new Error('Upload cancelled')); });
          x.send(fd);
        });
      }
      if (init.mode === 'single') {
        return putXhr(init.url, file, init.headers, function (l) { prog(l / file.size); }, o.signal).then(function () { return api(ep + '/complete', { id: init.id }); }).then(function (d) { prog(1); return d.media || d; });
      }
      /* multipart */
      var parts = [], total = Math.ceil(file.size / init.part_size), done = 0, loaded = new Array(total).fill(0);
      var tick = function () { prog(Math.min(0.99, loaded.reduce(function (a, b) { return a + b; }, 0) / file.size)); };
      var next = 0, conc = 3;
      function worker() {
        if (next >= total) return Promise.resolve();
        var i = next++; var blob = file.slice(i * init.part_size, Math.min(file.size, (i + 1) * init.part_size));
        return retry(function () {
          return api(ep + '/part', { id: init.id, part: i + 1 }).then(function (p) {
            return putXhr(p.url, blob, {}, function (l) { loaded[i] = l; tick(); }, o.signal);
          });
        }, 2).then(function (etag) { loaded[i] = blob.size; parts[i] = { PartNumber: i + 1, ETag: etag }; tick(); return worker(); });
      }
      var ws = []; for (var k = 0; k < conc; k++) ws.push(worker());
      return Promise.all(ws).then(function () { return api(ep + '/complete', { id: init.id, parts: parts }); }).then(function (d) { prog(1); return d.media || d; })
        .catch(function (e) { api(ep + '/abort', { id: init.id }).catch(function () {}); throw e; });
    });
  };

  /* Declarative widget: <div data-uploader data-endpoint data-purpose data-accept data-max-mb data-multiple data-target-input> */
  function fmt(b) { return b > 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }
  function init(el) {
    var ep = el.getAttribute('data-endpoint'), purpose = el.getAttribute('data-purpose') || 'library', max = parseFloat(el.getAttribute('data-max-mb') || '0') * 1048576;
    var multi = el.hasAttribute('data-multiple'), accept = el.getAttribute('data-accept') || '';
    var input = el.querySelector('input[type=file]'), list = el.querySelector('.upload-list'), zone = el.querySelector('.dropzone');
    var hidden = el.getAttribute('data-target') ? document.querySelector(el.getAttribute('data-target')) : null;
    if (accept) input.setAttribute('accept', accept); if (multi) input.multiple = true;
    function add(file) {
      if (max && file.size > max) { P.toast(file.name + ' is larger than ' + Math.round(max / 1048576) + ' MB', 'error'); return; }
      var row = document.createElement('div'); row.className = 'upload-item';
      row.innerHTML = '<span class="icon-chip icon-chip--sky" aria-hidden="true">↑</span><div class="grow"><strong class="small"></strong><div class="progress"><span style="width:0"></span></div><small class="muted"></small></div><button type="button" class="btn btn--ghost btn--sm">Cancel</button>';
      row.querySelector('strong').textContent = file.name; row.querySelector('small').textContent = fmt(file.size);
      list.appendChild(row);
      var ac = new AbortController(), bar = row.querySelector('.progress span'), st = row.querySelector('small'), btn = row.querySelector('button');
      btn.onclick = function () { ac.abort(); row.remove(); };
      P.upload(file, { endpoint: ep, purpose: purpose, signal: ac.signal, onProgress: function (p) { bar.style.width = Math.round(p * 100) + '%'; } })
        .then(function (m) { st.textContent = 'Done'; btn.remove(); if (hidden && m && m.id) hidden.value = m.id; el.dispatchEvent(new CustomEvent('pz:uploaded', { detail: m, bubbles: true })); })
        .catch(function (e) { st.textContent = e.message; st.style.color = 'var(--bad)'; btn.textContent = 'Dismiss'; btn.onclick = function () { row.remove(); }; });
    }
    function take(files) { Array.prototype.slice.call(files).slice(0, multi ? 50 : 1).forEach(add); input.value = ''; }
    input.addEventListener('change', function () { take(input.files); });
    ['dragenter', 'dragover'].forEach(function (n) { zone.addEventListener(n, function (e) { e.preventDefault(); zone.classList.add('is-over'); }); });
    ['dragleave', 'drop'].forEach(function (n) { zone.addEventListener(n, function (e) { e.preventDefault(); zone.classList.remove('is-over'); }); });
    zone.addEventListener('drop', function (e) { take(e.dataTransfer.files); });
    zone.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); } });
  }
  document.querySelectorAll('[data-uploader]').forEach(init);
})();
