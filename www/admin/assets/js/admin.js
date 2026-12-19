/* Glofind Admin 공통 — CSRF 포함 fetch, 모달, 토스트, 일괄 선택, 시계, 모바일 내비 */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var csrf = ($('meta[name="csrf-token"]') || {}).content || '';

  window.api = function (url, data, opts) {
    opts = opts || {};
    var init = { method: 'POST', headers: { 'X-CSRF-Token': csrf }, credentials: 'same-origin' };
    if (data instanceof FormData) { data.append('_csrf', csrf); init.body = data; }
    else { init.headers['Content-Type'] = 'application/json'; init.body = JSON.stringify(data || {}); }
    return fetch(url, init).then(function (r) {
      return r.json().catch(function () { throw new Error('서버 응답을 읽을 수 없습니다.'); }).then(function (j) {
        if (!j.ok) throw new Error(j.error || '처리에 실패했습니다.');
        return j;
      });
    }).catch(function (e) { if (!opts.silent) toast(e.message, true); throw e; });
  };

  var toastT;
  window.toast = function (msg, isError) {
    var toastEl = $('#toast');
    if (!toastEl) { alert(msg); return; }
    toastEl.textContent = msg; toastEl.classList.toggle('is-error', !!isError); toastEl.classList.add('is-on');
    clearTimeout(toastT); toastT = setTimeout(function () { toastEl.classList.remove('is-on'); }, 2600);
  };

  window.openModal = function (id) { var m = $('#' + id); if (m) { m.classList.add('is-open'); document.body.style.overflow = 'hidden'; } };
  window.closeModal = function (id) { var m = $('#' + id); if (m) { m.classList.remove('is-open'); document.body.style.overflow = ''; } };
  document.addEventListener('click', function (e) {
    var c = e.target.closest('[data-close]'); if (c) { closeModal(c.getAttribute('data-close')); return; }
    if (e.target.classList.contains('modal')) { e.target.classList.remove('is-open'); document.body.style.overflow = ''; }
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') $$('.modal.is-open').forEach(function (m) { m.classList.remove('is-open'); document.body.style.overflow = ''; }); });

  /* drawLine(el, rows, opts) — 외부 라이브러리 없이 SVG 선 그래프.
     rows: [{label, tip?, ...값}] · opts: { keys: [{k, name, cls}], fmt(v, key) } — cls: s-main(시안) · s-ink · s-prev(점선) */
  var NS = 'http://www.w3.org/2000/svg';
  function sv(tag, attrs, parent) { var n = document.createElementNS(NS, tag); for (var k in attrs) n.setAttribute(k, attrs[k]); if (parent) parent.appendChild(n); return n; }
  function niceMax(v) { if (v <= 4) return 4; var p = Math.pow(10, Math.floor(Math.log10(v))), m = v / p; return (m <= 1 ? 1 : m <= 2 ? 2 : m <= 2.5 ? 2.5 : m <= 5 ? 5 : 10) * p; }
  function fmtShort(v) { v = Math.round(v * 100) / 100; return v >= 10000 ? (v / 1000).toFixed(0) + 'k' : v >= 1000 ? (v / 1000).toFixed(1).replace('.0', '') + 'k' : String(v); }
  window.drawLine = function (el, rows, opts) {
    opts = opts || { keys: [{ k: 'uv', name: '방문자', cls: 's-main' }] };
    el._opts = opts; el._rows = rows;
    var W = el.clientWidth || 600, H = el.clientHeight || 300, pl = 44, pr = 12, pt = 12, pb = 28;
    el.innerHTML = '';
    var svg = sv('svg', { viewBox: '0 0 ' + W + ' ' + H, role: 'img', 'aria-label': el.getAttribute('aria-label') || '그래프' }, el);
    var max = 0; rows.forEach(function (r) { opts.keys.forEach(function (s) { max = Math.max(max, +r[s.k] || 0); }); });
    max = niceMax(max || 1);
    var n = rows.length, iw = W - pl - pr, ih = H - pt - pb;
    var x = function (i) { return pl + (n <= 1 ? iw / 2 : i * iw / (n - 1)); }, y = function (v) { return pt + ih - (v / max) * ih; };
    for (var g = 0; g <= 4; g++) {
      var gy = pt + ih * g / 4; sv('line', { x1: pl, x2: W - pr, y1: gy, y2: gy, class: 'grid' }, svg);
      var t = sv('text', { x: pl - 10, y: gy + 4, 'text-anchor': 'end', class: 'axis' }, svg); t.textContent = fmtShort(max * (4 - g) / 4);
    }
    var every = Math.max(1, Math.ceil(n / Math.max(2, Math.floor(iw / 64))));
    rows.forEach(function (r, i) {
      if (i % every && i !== n - 1) return;
      if (i !== n - 1 && n - 1 - i < every) return;
      var lt = sv('text', { x: x(i), y: H - 6, 'text-anchor': i === 0 ? 'start' : (i === n - 1 ? 'end' : 'middle'), class: 'axis' }, svg); lt.textContent = r.label;
    });
    opts.keys.slice().reverse().forEach(function (s) {
      var d = rows.map(function (r, i) { return (i ? 'L' : 'M') + x(i).toFixed(1) + ' ' + y(+r[s.k] || 0).toFixed(1); }).join(' ');
      sv('path', { d: d, class: s.cls || 's-main' }, svg);
      if (n <= 31 && (s.cls || 's-main') === 's-main') rows.forEach(function (r, i) { sv('circle', { cx: x(i), cy: y(+r[s.k] || 0), r: 2.5, class: 'dot-plain' }, svg); });
    });
    var cross = sv('line', { y1: pt, y2: pt + ih, class: 'cross', visibility: 'hidden' }, svg);
    var dot = sv('circle', { r: 4, class: 'dot', visibility: 'hidden' }, svg);
    var tip = document.createElement('div'); tip.className = 'chart-tip'; tip.hidden = true; el.appendChild(tip);
    var hit = sv('rect', { x: pl, y: pt, width: iw, height: ih, class: 'hit' }, svg);
    function at(evt) {
      var rect = svg.getBoundingClientRect(), px = (evt.touches ? evt.touches[0].clientX : evt.clientX) - rect.left;
      var i = Math.round((px * W / rect.width - pl) / (iw / Math.max(1, n - 1))); i = Math.max(0, Math.min(n - 1, i));
      var r = rows[i], main = opts.keys[0];
      cross.setAttribute('x1', x(i)); cross.setAttribute('x2', x(i)); cross.setAttribute('visibility', 'visible');
      dot.setAttribute('cx', x(i)); dot.setAttribute('cy', y(+r[main.k] || 0)); dot.setAttribute('visibility', 'visible');
      tip.innerHTML = '<b>' + escapeHtml(r.tip || r.label) + '</b>' + opts.keys.map(function (s) { return '<span>' + escapeHtml(s.name) + '<em>' + (opts.fmt ? opts.fmt(r[s.k], s) : fmtNum(r[s.k])) + '</em></span>'; }).join('');
      tip.hidden = false;
      var tx = x(i) * rect.width / W, tw = tip.offsetWidth;
      tip.style.left = Math.max(0, Math.min(rect.width - tw, tx + 12 + tw > rect.width ? tx - tw - 12 : tx + 12)) + 'px';
      tip.style.top = '8px';
    }
    function off() { cross.setAttribute('visibility', 'hidden'); dot.setAttribute('visibility', 'hidden'); tip.hidden = true; }
    hit.addEventListener('mousemove', at); hit.addEventListener('touchstart', at, { passive: true }); hit.addEventListener('touchmove', at, { passive: true });
    hit.addEventListener('mouseleave', off);
  };
  var rz; window.addEventListener('resize', function () { clearTimeout(rz); rz = setTimeout(function () { $$('.chart').forEach(function (c) { if (c._rows) drawLine(c, c._rows, c._opts); }); }, 150); });

  window.escapeHtml = function (s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; };
  window.fmtNum = function (n) { return Number(n || 0).toLocaleString('ko-KR'); };

  document.addEventListener('DOMContentLoaded', function () {
  /* 일괄 선택: [data-check-all] 마스터, .row-cb 행, [data-bulk] 버튼 활성/비활성 */
  var master = $('[data-check-all]');
  function syncBulk() {
    var n = $$('.row-cb:checked').length;
    $$('[data-bulk]').forEach(function (b) { b.disabled = n === 0; });
    var lab = $('[data-bulk-count]'); if (lab) lab.textContent = n;
  }
  if (master) master.addEventListener('change', function () { $$('.row-cb').forEach(function (c) { c.checked = master.checked; }); syncBulk(); });
  document.addEventListener('change', function (e) { if (e.target.classList.contains('row-cb')) syncBulk(); });
  window.checkedIds = function () { return $$('.row-cb:checked').map(function (c) { return c.value; }); };
  syncBulk();

  /* 필터 폼 — select 변경 시 즉시 제출 */
  $$('form[data-autosubmit] select').forEach(function (s) { s.addEventListener('change', function () { s.form.submit(); }); });

  /* 시계 · 모바일 내비 */
  var clock = $('[data-clock]');
  if (clock) { var tick = function () { var d = new Date(); clock.textContent = d.toLocaleString('ko-KR', { month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit', hour12: false }); }; tick(); setInterval(tick, 30000); }
  var burger = $('[data-burger]'), frame = $('.adm'), dim = $('[data-close-side]');
  function nav(on) { if (!frame) return; frame.classList.toggle('is-nav-open', on); if (burger) burger.setAttribute('aria-expanded', String(on)); if (dim) dim.hidden = !on; }
  if (burger) burger.addEventListener('click', function () { nav(!frame.classList.contains('is-nav-open')); });
  if (dim) dim.addEventListener('click', function () { nav(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') nav(false); });

  /* 패널 안 탭 — [data-tabs] 안의 button[data-tab="x"] ↔ 같은 .pane 안의 [data-panel="x"] */
  $$('[data-tabs]').forEach(function (tl) {
    var scope = tl.closest('.pane, .card') || document;
    tl.addEventListener('click', function (e) {
      var b = e.target.closest('[data-tab]'); if (!b) return;
      $$('[data-tab]', tl).forEach(function (x) { x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
      $$('[data-panel]', scope).forEach(function (p) { p.hidden = p.getAttribute('data-panel') !== b.getAttribute('data-tab'); });
    });
  });

  /* [data-chart] — 그래프 자동 그리기. 데이터는 바로 뒤 <script type="application/json"> */
  $$('[data-chart]').forEach(function (el) {
    var src = el.nextElementSibling; if (!src) return;
    var rows; try { rows = JSON.parse(src.textContent); } catch (e) { return; }
    drawLine(el, rows, window.chartOpts && window.chartOpts[el.id]);
  });

  });
})();
