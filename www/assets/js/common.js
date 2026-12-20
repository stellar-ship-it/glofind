(() => {
  'use strict';
  const root = document.documentElement, $ = (s, r = document) => r.querySelector(s);

  /* 예전 문의 주소(#contact)로 들어오면 문의 페이지로 보낸다 */
  const old = () => { if (location.hash === '#contact' && !$('#contact')) location.replace('/contact/'); };
  old(); addEventListener('hashchange', old);

  /* 휴대폰 메뉴 */
  const btn = $('.burger'), panel = $('#mnav');
  if (btn && panel) {
    const set = open => {
      root.classList.toggle('is-menu', open); panel.inert = !open;
      btn.setAttribute('aria-expanded', String(open)); btn.setAttribute('aria-label', open ? '메뉴 닫기' : '메뉴 열기');
    };
    set(false);
    btn.addEventListener('click', () => set(!root.classList.contains('is-menu')));
    panel.addEventListener('click', e => { if (e.target.closest('a')) set(false); });
    addEventListener('keydown', e => { if (e.key === 'Escape' && root.classList.contains('is-menu')) { set(false); btn.focus(); } });
    matchMedia('(min-width: 768px)').addEventListener('change', e => { if (e.matches) set(false); });
  }

  /* 상담 폼 */
  const form = $('#contact-form'), done = $('#form-done');
  if (!form) return;
  const note = $('.form-note', form), send = $('button[type=submit]', form);
  const fields = [...form.querySelectorAll('input, select, textarea')].filter(f => f.name !== 'website');
  const check = f => {
    const err = document.getElementById(f.id + '-err'), v = f.value.trim();
    let msg = '';
    if (f.required && (f.type === 'checkbox' ? !f.checked : !v)) msg = err?.dataset.msg || '필수 항목입니다.';
    else if (f.type === 'email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) msg = '올바른 이메일 형식을 입력해주세요.';
    f.classList.toggle('is-error', !!msg); f.setAttribute('aria-invalid', String(!!msg));
    if (err) { err.textContent = msg; err.classList.toggle('is-on', !!msg); }
    return !msg;
  };
  fields.forEach(f => {
    f.addEventListener('blur', () => { if (f.value.trim() || f.classList.contains('is-error')) check(f); });
    f.addEventListener(f.type === 'checkbox' || f.tagName === 'SELECT' ? 'change' : 'input', () => { if (f.classList.contains('is-error')) check(f); });
  });
  form.addEventListener('submit', async e => {
    e.preventDefault();
    const bad = fields.filter(f => !check(f));
    if (bad.length) { bad[0].focus(); return; }
    const data = Object.fromEntries(new FormData(form)); data.consent = $('#consent').checked; data.page = location.pathname;
    send.disabled = true; note.textContent = '전송 중입니다.'; note.classList.remove('is-error');
    try {
      const r = await fetch('/api/inquiry-submit.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
      const j = await r.json().catch(() => ({}));
      if (!r.ok || !j.ok) throw new Error(j.message || '전송에 실패했습니다.');
      form.hidden = true; done.hidden = false; done.focus();
    } catch (x) {
      send.disabled = false; note.classList.add('is-error');
      note.textContent = (x instanceof TypeError ? '전송에 실패했습니다.' : x.message) + ' hetos@glo-find.com 으로 보내주셔도 됩니다.';
    }
  });
})();

/* 방문 기록 비컨 — /api/visit.php (정적 호스팅에서는 조용히 실패) */
(function () {
  if (location.protocol === 'file:' || /^\/(admin|api)\b/.test(location.pathname)) return;
  try {
    /* r: 외부 유입 주소(서버에서 호스트명만 남김) · u: utm_* · e: 이 탭의 첫 페이지(진입)인지 */
    const qs = new URLSearchParams(location.search), u = {};
    ['source', 'medium', 'campaign'].forEach(k => { const v = qs.get('utm_' + k); if (v) u[k] = v.slice(0, 150); });
    /* 진입 = 이 탭의 첫 페이지, 또는 UTM 링크·다른 사이트에서 새로 들어온 경우(같은 탭이라도 새 유입으로 센다) */
    let ext = false;
    try { ext = !!document.referrer && new URL(document.referrer).host !== location.host; } catch (e) {}
    let entry = 1;
    try { entry = (!sessionStorage.getItem('gf_seen') || ext || Object.keys(u).length) ? 1 : 0; sessionStorage.setItem('gf_seen', '1'); } catch (e) {}
    const body = JSON.stringify({ p: location.pathname, r: entry ? document.referrer : '', u, e: entry });
    if (navigator.sendBeacon) navigator.sendBeacon('/api/visit.php', new Blob([body], { type: 'application/json' }));
    else fetch('/api/visit.php', { method: 'POST', body, keepalive: true }).catch(() => {});
  } catch (e) {}
})();
