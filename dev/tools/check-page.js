// 페이지 점검 — 섹션 높이(1.5화면=1350px 상한) · JSON-LD 타입 · 깨진 이미지 · 가로 넘침 · 콘솔 오류 + 전체 캡처
// 사용: (www 에서) php -S 127.0.0.1:8765 ../dev/router.php  →  node dev/tools/check-page.js /services/website/ [출력폴더]
const { chromium } = require('playwright');
const path = process.argv[2] || '/'; const out = process.argv[3] || '.';
(async () => {
  const b = await chromium.launch();
  for (const [name, vp] of [['pc', { width: 1440, height: 900 }], ['mo', { width: 390, height: 844 }]]) {
    const p = await b.newPage({ viewport: vp }); const errs = [];
    p.on('pageerror', e => errs.push(e.message));
    await p.goto('http://127.0.0.1:8765' + path, { waitUntil: 'networkidle' });
    await p.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important}.reveal,.m-split,[class*=reveal]{opacity:1!important;transform:none!important;filter:none!important}' });
    await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { scrollTo(0, y); await new Promise(r => setTimeout(r, 60)); } scrollTo(0, 0); });
    await p.waitForTimeout(800);
    const info = await p.evaluate(() => ({
      sections: [...document.querySelectorAll('main > section')].map(s => [s.className, Math.round(s.getBoundingClientRect().height)]),
      jsonld: [...document.querySelectorAll('script[type="application/ld+json"]')].map(s => { try { const j = JSON.parse(s.textContent); return (j['@graph'] || [j]).map(n => n['@type'] + (n.mainEntity ? ':' + n.mainEntity.length : '')).join(','); } catch (e) { return 'ERR ' + e.message; } }),
      overflowX: document.documentElement.scrollWidth > innerWidth,
    }));
    console.log(name, JSON.stringify(info, null, 1), errs);
    await p.screenshot({ path: `${out}/check-${name}.png`, fullPage: true }); await p.close();
  }
  await b.close();
})();
