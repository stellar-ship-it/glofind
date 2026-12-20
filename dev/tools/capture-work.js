// 레퍼런스(고객사 홈페이지) 캡처 — /services/website/ 사례 갤러리용 원본 생성
// 사용: node dev/tools/capture-work.js <출력폴더>
//   PC 1440×900 → <키>-pc.png, iPhone 13 → <키>-m.png
//   애니메이션 중간 프레임을 피하려고 9초 대기 + transition/animation 정지 주입
// 변환: 1200×750 webp(web-<키>) · 폭 300 webp(m-<키>) → www/assets/images/work/
// 주의: nextbio(봇 차단 403) · acupofsupers(국내 B2C) 는 갤러리에서 제외했다
const { chromium, devices } = require('playwright');
const SITES = {
  inspection: 'https://pemtron.com/', 'compressed-air': 'https://enesystem1.mycafe24.com/',
  marine: 'https://bminternational1.mycafe24.com/', printing: 'https://valloy.mycafe24.com/',
  'coffee-roaster': 'https://acrkorea.com/', aesthetic: 'https://synerfill.com/',
  chemical: 'https://web0215.mycafe24.com/', 'food-oem': 'https://prdw02198.mycafe24.com/',
  safety: 'https://sview119.mycafe24.com/', lifting: 'https://elin0932.mycafe24.com/',
  'gas-sensor': 'https://wprd0225.mycafe24.com/', 'auto-parts': 'https://web20262.mycafe24.com/',
};
const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36'; // sview119 은 헤드리스 UA 를 403 처리
const FREEZE = '*,*::before,*::after{transition:none!important;animation-play-state:paused!important}';
const out = process.argv[2] || '.';
(async () => {
  const b = await chromium.launch();
  for (const [k, u] of Object.entries(SITES)) {
    for (const [tag, opt] of [['pc', { viewport: { width: 1440, height: 900 }, locale: 'ko-KR', userAgent: UA }], ['m', { ...devices['iPhone 13'] }]]) {
      const ctx = await b.newContext(opt); const p = await ctx.newPage();
      try {
        await p.goto(u, { waitUntil: 'load', timeout: 40000 }); await p.waitForTimeout(9000);
        await p.addStyleTag({ content: FREEZE }); await p.waitForTimeout(300);
        await p.screenshot({ path: `${out}/${k}-${tag}.png` }); console.log('ok', k, tag);
      } catch (e) { console.log('ERR', k, tag, e.message.split('\n')[0]); }
      await ctx.close();
    }
  }
  await b.close();
})();
