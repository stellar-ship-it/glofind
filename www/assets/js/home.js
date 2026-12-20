import { start } from './scene.js';
import { title } from './title.js';
const $ = q => document.querySelector(q), root = document.documentElement;
const clamp = (x, a = 0, b = 1) => Math.min(b, Math.max(a, x)), mix = (a, b, k) => a + (b - a) * k;
const ease = k => k * k * (3 - 2 * k);
const lerp = (a, b, k) => a.map((v, i) => mix(v, b[i], k));
const calm = matchMedia('(prefers-reduced-motion: reduce)');

const hero = $('.hero'), pin = $('.hero__pin'), services = $('#services'), works = $('#works'), approach = $('#approach'), turn = $('.turn');
const first = $('.strip'), line = $('.bn');
const worry0 = $('#worry'), proof = $('#cases'), insights = $('#insights');
const MOOD = [[hero, [0, 0, 0]], [$('#worry'), [.15, .1, 0]], [services, [0, 0, 0]], [works, [.9, 0, .2]], [approach, [.35, .55, 1]], [proof, [.5, .6, .85]], [insights, [.75, .15, 1]], [turn, [.2, .4, .4]]];
let y = scrollY, spin = 0, spinTo = 0;

/* 물결은 첫 화면에서 서비스로 넘어갈 때 한 번만 퍼진다. 그 뒤에는 색의 경계가 글과 같이 흐르고,
   구체는 정해진 구간에서만 조용히 지나간다. 좌표는 화면 높이를 1로 본 값이다 */
const state = k => {
  y = mix(y, scrollY, k); spin = mix(spin, spinTo, k * .5);
  const h = innerHeight, half = innerWidth / h / 2, small = half < .5, wide = clamp(half, .5, 1), top = el => (el.offsetTop - scrollY) / h, end = el => top(el) + el.offsetHeight / h;
  const gate = calm.matches ? 0 : hero.offsetHeight - pin.offsetHeight, o = gate ? clamp(y / (gate * .86)) : 1;
  const r = small ? half * .9 : .36, home = small ? [half * .34, .235, half * .94] : [wide * .47, -.02, .39];
  const ring = clamp(((y - services.offsetTop) / h + .86) / .74);
  services.classList.toggle('is-lit', ring > .93); root.style.setProperty('--h', clamp(1.35 - ring * 2.4));

  /* 구체: 첫 화면 → 서비스 오른쪽 → 푸터 앞. 표면은 흐르는 선에서 맞물린 판, 점으로 찍은 지구로 바뀐다 */
  let pos;
  if (top(works) > -1) { pos = lerp(home, [half + r - (small ? .02 : .055), 0, r], ease(clamp(((y - services.offsetTop) / h + .56) / .44))); pos[1] += Math.max(0, .9 - end(services)); }
  else if (top(insights) > -.6) pos = [9, 9, .1];
  else { const b = turn.getBoundingClientRect(); pos = [0, .5 - (b.top + b.height / 2) / h, Math.min(b.height / h * .36, half * .8)]; }

  const near = end(approach) > .5 ? first : turn, b = near.getBoundingClientRect(), mid = (b.top + b.height / 2) / h, deepTop = near === first;
  const seam = [1 - mid, b.height / h * .46, deepTop ? 1 : 0];
  root.classList.toggle('is-deep', o < .62 || (ring > .8 && (mid > .05) === deepTop)); root.classList.toggle('is-open', o > .80);
  root.style.setProperty('--o', clamp(1 - o * 5));

  const l = line.getBoundingClientRect(); line.style.setProperty('--p', clamp((h * .86 - l.top) / (h * .62)));
  /* 배경 색감: 구간 사이에서 조금씩 섞인다 */
  let M = MOOD[0][1];
  for (const [el, to] of MOOD) M = lerp(M, to, ease(clamp((.95 - top(el)) / .9)));
  const pane = clamp((y - services.offsetTop) / Math.max(1, services.offsetHeight - h));
  M = [M[0] + (top(works) > .5 && top(services) < 0 ? Math.sin(pane * Math.PI) * .75 : 0), M[1], M[2]];
  const said = clamp((y - worry0.offsetTop) / Math.max(1, worry0.offsetHeight - h * 1.2)), Q = top(services) > .1 ? ease(said) : end(proof) > .5 ? 1 + ease(pane) : 2;
  return { Q, M, open: Math.pow(o, 1.25), settle: ease(clamp((o - .76) / .24)), ring, wave: Math.min(1, ring * 10, (1 - ring) * 5), seam, S: [...pos, y / h * .30 + spin], K: mix(.35, 1, ease(clamp(o * 1.6))) };
};
if (!start($('.scene'), state, calm.matches ? null : title)) { root.classList.add('no-gl'); (function tick() { state(1); requestAnimationFrame(tick); })(); }

/* 서비스: 화면이 고정된 동안 스크롤에 맞춰 이름과 작업물이 바뀐다. 이름을 누르면 그 자리로 간다 */
const names = [...document.querySelectorAll('.names button')], panes = [...document.querySelectorAll('.svc')], wide = matchMedia('(min-width: 1024px) and (min-height: 620px)');
let now = -1;
const span = () => services.offsetHeight - innerHeight;
const pick = i => { if (i === now) return; now = i; names.forEach((n, k) => { if (k === i) n.setAttribute('aria-current', 'true'); else n.removeAttribute('aria-current'); panes[k].classList.toggle('is-off', k !== i); }); };
const follow = () => { services.classList.toggle('is-pinned', wide.matches); if (wide.matches) pick(Math.floor(clamp((scrollY - services.offsetTop) / span(), 0, .999) * panes.length)); else { now = -1; panes.forEach(p => p.classList.remove('is-off')); } };
names.forEach((n, i) => n.addEventListener('click', () => scrollTo({ top: services.offsetTop + span() * (i + .5) / panes.length, behavior: calm.matches ? 'instant' : 'smooth' })));
addEventListener('scroll', follow, { passive: true }); addEventListener('resize', follow); follow();

/* 구체는 마우스를 따라 조금 돈다 */
if (!calm.matches && matchMedia('(hover: hover)').matches) addEventListener('pointermove', e => { spinTo = (e.clientX / innerWidth - .5) * 1.1; }, { passive: true });

/* 고민: 스크롤에 맞춰 문장이 바뀐다 */
const worry = $('#worry'), lines = [...worry.querySelectorAll('li')];
if (!calm.matches) {
  worry.classList.add('is-pinned');
  const turnTo = () => { const i = Math.floor(clamp((scrollY - worry.offsetTop) / (worry.offsetHeight - innerHeight), 0, .999) * lines.length); lines.forEach((l, k) => { l.classList.toggle('is-now', k === i); l.classList.toggle('is-gone', k < i); }); };
  addEventListener('scroll', turnTo, { passive: true }); addEventListener('resize', turnTo); turnTo();
}

/* 작업물: 둥글게 휜 길을 따라 흐른다. 화면 밖이거나, 마우스를 올리거나, 멈춤을 누르면 선다 */
const strip = $('.strip'), cards = [...strip.querySelectorAll('.work')], stop = $('.strip__stop');
if (!calm.matches) {
  strip.classList.add('is-curved');
  let near = false, held = false, over = false, at = 0, goal = null, drag = null, vel = 0, last = 0, step = 1, W = 1;
  const size = () => { W = strip.clientWidth; step = cards[0].offsetWidth + 28; };
  const put = () => { const all = step * cards.length, R = Math.max(W * 1.1, step * 2.2); cards.forEach((c, i) => {
    const x = ((i * step - at) % all + all * 1.5) % all - all / 2, a = x / R, show = Math.abs(a) < .95;
    c.classList.toggle('is-mid', Math.abs(x) < step * .5); c.style.visibility = show ? '' : 'hidden'; if (show) c.style.transform = `translate3d(${R * Math.sin(a)}px, 0, ${R * (1 - Math.cos(a))}px) rotateY(${-a}rad)`; }); };
  const go = now => { const d = Math.min(50, now - last); last = now; if (!near) return;
    if (goal !== null) at += (goal - at) * .12; else if (drag?.on) ; else if (Math.abs(vel) > .02) { at += vel * d; vel *= .95 ** (d / 16); } else if (!held && !over) at += W * .00004 * d;
    put(); requestAnimationFrame(go); };
  new IntersectionObserver(es => { const on = es.at(-1).isIntersecting; if (on && !near) { near = true; last = performance.now(); requestAnimationFrame(go); } near = on; }).observe(strip);
  strip.addEventListener('pointerenter', e => { over = e.pointerType === 'mouse'; }); strip.addEventListener('pointerleave', () => { over = false; });
  strip.addEventListener('pointerdown', e => { if (e.button || !e.isPrimary) return; vel = 0; goal = null; drag = { id: e.pointerId, x: e.clientX, px: e.clientX, t: e.timeStamp, at, on: false }; });
  strip.addEventListener('pointermove', e => { if (!drag || e.pointerId !== drag.id) return; const dx = e.clientX - drag.x;
    if (!drag.on) { if (Math.abs(dx) < 6) return; drag.on = true; strip.setPointerCapture(e.pointerId); strip.classList.add('is-drag'); }
    const dt = e.timeStamp - drag.t; if (dt > 0) vel = vel * .4 + (drag.px - e.clientX) / dt * .6; drag.px = e.clientX; drag.t = e.timeStamp; at = drag.at - dx; });
  const drop = e => { if (!drag || e.pointerId !== drag.id) return; if (drag.on) { if (e.timeStamp - drag.t > 90) vel = 0; vel = clamp(vel, -3, 3); over = false; strip.classList.remove('is-drag'); strip.dataset.moved = 1; setTimeout(() => delete strip.dataset.moved, 60); } drag = null; };
  strip.addEventListener('pointerup', drop); strip.addEventListener('pointercancel', drop); strip.addEventListener('dragstart', e => e.preventDefault());
  strip.addEventListener('click', e => { if (strip.dataset.moved) { e.preventDefault(); e.stopPropagation(); } }, true);
  strip.addEventListener('wheel', e => { if (Math.abs(e.deltaX) <= Math.abs(e.deltaY)) return; e.preventDefault(); vel = 0; at += e.deltaX; }, { passive: false });
  strip.addEventListener('focusin', e => { const c = e.target.closest('.work'); if (!e.target.matches(':focus-visible') || !c) return; const all = step * cards.length, x = cards.indexOf(c) * step - at; goal = at + x - Math.round(x / all) * all; });
  strip.addEventListener('focusout', () => { goal = null; });
  stop.addEventListener('click', () => { held = !held; stop.textContent = held ? '다시 움직이기' : '움직임 멈추기'; });
  addEventListener('resize', () => { size(); put(); }); size(); put();
}

/* 화면에 들어오면 나타난다 */
const seen = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('is-on'); seen.unobserve(e.target); } }), { threshold: .12 });
document.querySelectorAll('.rise').forEach(el => seen.observe(el));

/* 내릴 때 메뉴를 숨기고 올릴 때 보인다 */
let before = scrollY;
addEventListener('scroll', () => {
  const at = scrollY;
  if (Math.abs(at - before) < 6) return;
  root.classList.toggle('is-down', at > before && at > 60); root.classList.toggle('is-past', at > 60); before = at;
}, { passive: true });

/* 탑버튼: 첫 화면을 지나면 나타난다 */
{ const t = document.createElement('button'); t.type = 'button'; t.className = 'totop'; t.setAttribute('aria-label', '맨 위로');
  t.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5.500 11.500 12 5l6.500 6.500"/></svg>'; document.body.append(t);
  const on = () => t.classList.toggle('is-on', scrollY > innerHeight * .8); addEventListener('scroll', on, { passive: true }); addEventListener('resize', on); on();
  t.addEventListener('click', () => { scrollTo({ top: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' }); document.querySelector('header a')?.focus({ preventScroll: true }); }); }

/* 하위 메뉴: Esc 로 닫는다 */
{ const s = document.querySelector('.menu__s'); if (s) { addEventListener('keydown', e => { if (e.key === 'Escape') s.classList.add('is-off'); }); s.addEventListener('pointerleave', () => s.classList.remove('is-off')); s.addEventListener('focusout', e => { if (!s.contains(e.relatedTarget)) s.classList.remove('is-off'); }); } }

/* 작업물 이미지는 두 화면 앞에서 미리 받는다 */
{ const o = new IntersectionObserver(es => { if (!es.some(e => e.isIntersecting)) return; o.disconnect(); strip.querySelectorAll('img').forEach(i => { i.loading = 'eager'; }); }, { rootMargin: '200% 0px' }); o.observe(strip); }
