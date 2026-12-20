/* 첫 진입 글자: 글자를 거리 지도로 바꿔 셰이더에 넘긴다. 크게 확대해도 가장자리가 흐려지지 않는다 */
const FONT = "600 200px 'Montserrat'", SPREAD = 44;

const edt = (g, w, h) => {
  const n = Math.max(w, h), f = new Float32Array(n), v = new Int32Array(n), z = new Float32Array(n + 1);
  const pass = (at, step, len) => {
    for (let i = 0; i < len; i++) f[i] = g[at + i * step];
    let k = 0; v[0] = 0; z[0] = -1e9; z[1] = 1e9;
    for (let i = 1; i < len; i++) {
      let s;
      do { const r = v[k]; s = (f[i] - f[r] + i * i - r * r) / (i - r) / 2; } while (s <= z[k] && --k > -1);
      v[++k] = i; z[k] = s; z[k + 1] = 1e9;
    }
    for (let i = 0, j = 0; i < len; i++) { while (z[j + 1] < i) j++; const r = i - v[j]; g[at + i * step] = r * r + f[v[j]]; }
  };
  for (let x = 0; x < w; x++) pass(x, w, h);
  for (let y = 0; y < h; y++) pass(y * w, 1, w);
};

export async function title(stacked) {
  await document.fonts.load(FONT, 'Find. Enter. Grow.').catch(() => {});
  const lines = stacked ? ['Find.', 'Enter.', 'Grow.'] : ['Find. Enter. Grow.'];
  const cv = document.createElement('canvas'), c = cv.getContext('2d', { willReadFrequently: true });
  const set = () => { c.font = FONT; if ('letterSpacing' in c) c.letterSpacing = '-9px'; };
  set();
  const wide = Math.max(...lines.map(l => c.measureText(l).width)), lead = 196, pad = 44;
  const W = wide + pad * 2, H = lead * lines.length + pad * 2, k = (stacked ? 1280 : 2048) / Math.max(W, H);
  const w = cv.width = Math.round(W * k), h = cv.height = Math.round(H * k);
  c.scale(k, k); set(); c.fillStyle = '#fff';
  lines.forEach((l, i) => c.fillText(l, pad, pad + lead * (i + .5) + 70));
  /* 확대 중심은 Enter 뒤의 점 */
  const row = stacked ? 1 : 0, head = stacked ? 'Enter' : 'Find. Enter', dot = c.measureText('.');
  const r = (dot.actualBoundingBoxRight + dot.actualBoundingBoxLeft) / 2;
  const dx = pad + c.measureText(head).width + (dot.actualBoundingBoxRight - dot.actualBoundingBoxLeft) / 2;
  const dy = pad + lead * (row + .5) + 70 - (dot.actualBoundingBoxAscent - dot.actualBoundingBoxDescent) / 2;
  const px = c.getImageData(0, 0, w, h).data, out = new Float32Array(w * h), inn = new Float32Array(w * h), data = new Float32Array(w * h);
  for (let i = 0; i < w * h; i++) {
    const a = px[i * 4 + 3] / 255;
    out[i] = a >= 1 ? 0 : a <= 0 ? 1e8 : Math.max(0, .5 - a) ** 2;
    inn[i] = a <= 0 ? 0 : a >= 1 ? 1e8 : Math.max(0, a - .5) ** 2;
  }
  edt(out, w, h); edt(inn, w, h);
  for (let i = 0; i < w * h; i++) data[i] = Math.max(-1, Math.min(1, (Math.sqrt(inn[i]) - Math.sqrt(out[i])) / SPREAD));
  /* 길이는 모두 글자판 너비를 1로 본 값 */
  return { data, w, h, ratio: h / w, dot: [dx / W - .5, .5 * H / W - dy / W, r / W], spread: SPREAD / w };
}
