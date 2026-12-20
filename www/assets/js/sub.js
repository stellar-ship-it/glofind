const root = document.documentElement;

/* 진한 면 위에서는 머리말을 흰색으로 */
const deeps = [...document.querySelectorAll('.none')];
const tone = () => root.classList.toggle('is-deep', deeps.some(el => { const b = el.getBoundingClientRect(); return b.top + (el.matches('.ask') ? innerHeight * .24 : 0) < 44 && b.bottom + (el.matches('.ask, .foot, .tone') ? 0 : innerHeight * .1) > 44; }));
const sky = document.querySelector('.bgs i'); const drift = () => { if (sky) sky.style.opacity = .5 - .5 * Math.cos(scrollY / innerHeight * 1.1); };
addEventListener('scroll', () => { tone(); drift(); }, { passive: true }); drift(); addEventListener('resize', tone); tone();

const seen = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('is-on'); seen.unobserve(e.target); } }), { threshold: .12 });
document.querySelectorAll('.rise').forEach(el => seen.observe(el));

let before = scrollY;
addEventListener('scroll', () => {
  const now = scrollY;
  if (Math.abs(now - before) < 6) return;
  root.classList.toggle('is-down', now > before && now > 60); root.classList.toggle('is-past', now > 60); before = now;
}, { passive: true });

/* 와이어프레임 비교: 선을 끌거나 방향키로 움직인다 */
document.querySelectorAll('.ba__box').forEach(box => {
  const r = box.querySelector('input'), set = () => { box.style.setProperty('--x', r.value + '%'); r.setAttribute('aria-valuetext', `와이어프레임 ${r.value}%`); };
  box.classList.add('is-live'); r.hidden = false; r.value = 50; r.addEventListener('input', set); set();
});

/* 인사이트: 분야를 누르면 그 글만 남긴다 */
const cats = [...document.querySelectorAll('.insl__c button')];
cats.forEach(b => b.addEventListener('click', () => {
  cats.forEach(x => x.setAttribute('aria-pressed', x === b));
  document.querySelectorAll('.insl__l > li').forEach(li => { li.hidden = b !== cats[0] && li.dataset.c !== b.dataset.c; });
}));

/* 비교 화면: 얼마나 내려왔는지 오른쪽 막대로 알린다 */
document.querySelectorAll('.ba__s').forEach(s => {
  const bar = document.createElement('div'); bar.className = 'ba__bar'; bar.setAttribute('aria-hidden', 'true'); bar.append(document.createElement('i')); s.after(bar);
  s.addEventListener('scroll', () => bar.style.setProperty('--y', s.scrollTop / (s.scrollHeight - s.clientHeight)), { passive: true });
});

/* 리뷰 영상: 화면에 보일 때만 소리 없이 재생하고, 한 번에 하나만 소리를 낸다 */
const rvs = [...document.querySelectorAll('.rv video')], still = matchMedia('(prefers-reduced-motion: reduce)').matches;
rvs.forEach(v => {
  const [p, s] = v.parentElement.querySelectorAll('button'); let off = still;
  const play = () => v.play().catch(() => {});
  v.addEventListener('play', () => { p.textContent = '멈춤'; }); v.addEventListener('pause', () => { p.textContent = '재생'; });
  v.addEventListener('volumechange', () => { s.textContent = v.muted ? '소리 켜기' : '소리 끄기'; s.setAttribute('aria-pressed', !v.muted); });
  p.addEventListener('click', () => { off = !v.paused; off ? v.pause() : play(); });
  s.addEventListener('click', () => { v.muted = !v.muted; if (!v.muted) { rvs.forEach(x => { if (x !== v) x.muted = true; }); off = false; play(); } });
  new IntersectionObserver(([e]) => { if (!e.isIntersecting) v.pause(); else if (!off) play(); }, { threshold: .25 }).observe(v);
});

/* 유튜브: 누르기 전에는 표지만 두고, 누르면 그 자리에서 영상을 불러온다 */
document.querySelectorAll('[data-yt]').forEach(b => b.addEventListener('click', () => {
  const f = document.createElement('iframe'); f.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(b.dataset.yt)}?autoplay=1&playsinline=1&rel=0`; f.title = b.getAttribute('aria-label'); f.allow = 'autoplay; encrypted-media; picture-in-picture'; f.allowFullscreen = true; f.referrerPolicy = 'strict-origin-when-cross-origin'; b.replaceWith(f); f.focus();
}));

/* 릴스: 누르면 인스타그램 공식 재생 화면을 창으로 띄우고, 닫으면 영상을 내린다 */
const igs = document.querySelectorAll('[data-ig]');
if (igs.length && window.HTMLDialogElement) {
  const d = document.createElement('dialog'); d.className = 'igd'; d.setAttribute('aria-label', '릴스 영상');
  d.innerHTML = '<div class="igd__b"><a target="_blank" rel="noopener noreferrer">인스타그램에서 보기</a><button type="button" autofocus>닫기</button></div>';
  const a = d.querySelector('a'); document.body.append(d);
  d.querySelector('button').addEventListener('click', () => d.close());
  d.addEventListener('click', e => { if (e.target === d) d.close(); });
  d.addEventListener('close', () => { d.querySelector('iframe')?.remove(); document.documentElement.style.overflow = ''; });
  igs.forEach(b => b.addEventListener('click', () => {
    const id = b.dataset.ig; if (!/^[\w-]{11}$/.test(id)) return;
    document.querySelectorAll('.rv video').forEach(v => v.pause());
    const f = document.createElement('iframe'); f.src = `https://www.instagram.com/reel/${id}/embed/`; f.title = b.getAttribute('aria-label'); f.allow = 'autoplay; encrypted-media; picture-in-picture'; f.allowFullscreen = true; f.referrerPolicy = 'strict-origin-when-cross-origin';
    a.href = `https://www.instagram.com/reel/${id}/`; d.append(f); document.documentElement.style.overflow = 'hidden'; d.showModal();
  }));
}

/* 제작 과정: 넓은 화면은 단계 탭, 좁은 화면은 여섯 단계를 이어서 보여 준다 */
(() => {
  const t = document.querySelector('.stp__t'); if (!t) return;
  const bs = [...t.children], ps = bs.map(b => document.getElementById(b.getAttribute('aria-controls'))), mq = matchMedia('(min-width: 1024px)'); let on = 0;
  const go = (i, focus) => { on = (i + bs.length) % bs.length; bs.forEach((b, k) => { b.setAttribute('aria-selected', k === on); b.tabIndex = k === on ? 0 : -1; ps[k].hidden = k !== on; ps[k].classList.toggle('is-on', k === on); }); if (focus) bs[on].focus(); };
  const set = () => {
    t.hidden = !mq.matches;
    ps.forEach((p, k) => { if (mq.matches) { p.setAttribute('role', 'tabpanel'); p.setAttribute('aria-labelledby', bs[k].id); } else { p.removeAttribute('role'); p.removeAttribute('aria-labelledby'); p.hidden = false; p.classList.remove('is-on'); } });
    if (mq.matches) go(on);
  };
  bs.forEach((b, i) => b.addEventListener('click', () => go(i)));
  t.addEventListener('keydown', e => { const k = { ArrowRight: on + 1, ArrowLeft: on - 1, Home: 0, End: bs.length - 1 }[e.key]; if (k !== undefined) { e.preventDefault(); go(k, true); } });
  mq.addEventListener('change', set); set();
})();
/* 휴대폰에서는 화면 가운데 온 작업이 움직인다 */
if (matchMedia('(hover: none)').matches) { const io = new IntersectionObserver(es => es.forEach(e => e.target.classList.toggle('is-mid', e.isIntersecting)), { rootMargin: '-42% 0px -42% 0px' }); document.querySelectorAll('.wkz .work').forEach(w => io.observe(w)); }

/* 탑버튼: 첫 화면을 지나면 나타난다 */
{ const t = document.createElement('button'); t.type = 'button'; t.className = 'totop'; t.setAttribute('aria-label', '맨 위로');
  t.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5.500 11.500 12 5l6.500 6.500"/></svg>'; document.body.append(t);
  const on = () => t.classList.toggle('is-on', scrollY > innerHeight * .8); addEventListener('scroll', on, { passive: true }); addEventListener('resize', on); on();
  t.addEventListener('click', () => { scrollTo({ top: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' }); document.querySelector('header a')?.focus({ preventScroll: true }); }); }

/* 하위 메뉴: Esc 로 닫는다 */
{ const s = document.querySelector('.menu__s'); if (s) { addEventListener('keydown', e => { if (e.key === 'Escape') s.classList.add('is-off'); }); s.addEventListener('pointerleave', () => s.classList.remove('is-off')); s.addEventListener('focusout', e => { if (!s.contains(e.relatedTarget)) s.classList.remove('is-off'); }); } }

/* 흐르는 게시물: 저절로 흐르고 밀어서 넘긴다 */
document.querySelectorAll('.reelz').forEach(box => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) { box.tabIndex = 0; return; }
  const t = box.firstElementChild, set = [...t.children];
  set.forEach(i => { const c = i.cloneNode(); c.alt = ''; c.setAttribute('aria-hidden', 'true'); t.append(c); });
  let at = 0, vel = 0, last = 0, over = false, seen = true, d = null;
  new IntersectionObserver(e => { seen = e[0].isIntersecting; }).observe(box);
  const tick = now => {
    const dt = Math.min(now - last, 50); last = now;
    if (seen) {
      const W = t.children[set.length].offsetLeft - t.children[0].offsetLeft;
      if (!d?.on) { if (Math.abs(vel) > .02) { at += vel * dt; vel *= .95 ** (dt / 16); } else if (!over) at += .045 * dt; }
      if (W) { at = ((at % W) + W) % W; t.style.transform = `translate3d(${-at}px, 0, 0)`; }
    }
    requestAnimationFrame(tick);
  };
  requestAnimationFrame(tick);
  box.addEventListener('pointerenter', e => { over = e.pointerType === 'mouse'; }); box.addEventListener('pointerleave', () => { over = false; });
  box.addEventListener('pointerdown', e => { if (e.button || !e.isPrimary) return; vel = 0; d = { id: e.pointerId, x: e.clientX, px: e.clientX, t: e.timeStamp, on: false }; });
  box.addEventListener('pointermove', e => {
    if (!d || e.pointerId !== d.id) return;
    if (!d.on) { if (Math.abs(e.clientX - d.x) < 6) return; d.on = true; box.setPointerCapture(e.pointerId); box.classList.add('is-drag'); }
    const dx = d.px - e.clientX, dt = e.timeStamp - d.t; at += dx; if (dt > 0) vel = vel * .4 + dx / dt * .6; d.px = e.clientX; d.t = e.timeStamp;
  });
  const drop = e => { if (!d || e.pointerId !== d.id) return; if (d.on) { if (e.timeStamp - d.t > 90) vel = 0; vel = Math.max(-3, Math.min(3, vel)); box.classList.remove('is-drag'); } d = null; };
  box.addEventListener('pointerup', drop); box.addEventListener('pointercancel', drop); box.addEventListener('dragstart', e => e.preventDefault());
});
