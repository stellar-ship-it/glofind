<?php
/* 공통 레이아웃: 모든 공개 페이지의 <head> 공통부 · 상단 메뉴 · 푸터 · 스크립트를 여기 한 곳에서 관리한다.
   페이지 파일(index.php)은 $page 배열과 <main> 본문만 갖는다.

   $page 키
     current  'home' | 'about' | 'services' | 'cases' | 'insights' | 'contact' | 'privacy'
     meta     페이지 고유 <head> 내용(title·description·OG·canonical·JSON-LD 등). 그대로 출력
     after    공통 스크립트 뒤에 붙일 페이지 전용 <script>. 그대로 출력
     path     (선택) SEO 덮어쓰기를 찾을 경로. 없으면 요청 주소로 찾는다

   SEO 덮어쓰기: 관리자 > SEO 관리에서 바꾼 title·description·OG·canonical·robots 는 /inc/seo-data.php 에 있고,
   layout_seo() 가 meta 의 해당 태그만 바꾼다(없으면 추가). 페이지 파일의 원래 meta·JSON-LD 는 그대로다.

   CSS·JS 를 고치면 ASSET_VER 만 올린다(브라우저 캐시 무효화). */

const ASSET_VER = '20261221e';
const GA4_ID    = 'G-W9BMDKGVHF';
const GTM_ID    = 'GTM-MDFZTVQ5';
const META_PIXEL_ID = '1472124075103447';

const LAYOUT_SERVICES = [
    '/services/gtm/' => '해외 진출 전략 수립', '/services/seo-geo-aeo/' => 'SEO · GEO · AEO', '/services/media/' => '브랜드 미디어 운영',
    '/services/ads/' => '퍼포먼스 광고', '/services/influencer/' => '인플루언서 캠페인', '/services/website/' => '글로벌 홈페이지 제작',
];

function layout_asset(string $path): string {
    return '/assets/' . ltrim($path, '/') . '?v=' . ASSET_VER;
}

/* SEO 덮어쓰기 적용 — 실행 중 DB 를 읽지 않고 seo-data.php(배열 파일)만 읽는다 */
function layout_seo(string $meta, string $path): string {
    static $data = null;
    if ($data === null) { $f = __DIR__ . '/seo-data.php'; $data = is_file($f) ? (array)(include $f) : []; }
    $path = '/' . trim((string)parse_url($path, PHP_URL_PATH), '/'); $path = $path === '/' ? '/' : $path . '/';
    $o = $data[$path] ?? null;
    if (!$o) return $meta;
    $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    $set = function (string $re, string $tag) use (&$meta) {
        $n = 0;
        $meta = preg_replace_callback($re, fn() => $tag, $meta, 1, $n);
        if (!$n) $meta = rtrim($meta) . "\n  " . $tag;
    };
    if (!empty($o['title']))          $set('/<title>.*?<\/title>/is', '<title>' . $h($o['title']) . '</title>');
    if (!empty($o['description']))    $set('/<meta\s+name=["\']description["\'][^>]*>/i', '<meta name="description" content="' . $h($o['description']) . '">');
    foreach (['og_title' => ['og:title', 'twitter:title'], 'og_description' => ['og:description', 'twitter:description'], 'og_image' => ['og:image', 'twitter:image']] as $k => [$og, $tw]) {
        if (empty($o[$k])) continue;
        $v = $o[$k];   // 관리자가 저장할 때 절대 주소로 바꿔 둔다
        $set('/<meta\s+property=["\']' . preg_quote($og, '/') . '["\'][^>]*>/i', '<meta property="' . $og . '" content="' . $h($v) . '">');
        if (preg_match('/<meta\s+name=["\']' . preg_quote($tw, '/') . '["\']/i', $meta)) $set('/<meta\s+name=["\']' . preg_quote($tw, '/') . '["\'][^>]*>/i', '<meta name="' . $tw . '" content="' . $h($v) . '">');
    }
    if (!empty($o['canonical']))      $set('/<link\s+rel=["\']canonical["\'][^>]*>/i', '<link rel="canonical" href="' . $h($o['canonical']) . '">');
    if (!empty($o['robots']))         $set('/<meta\s+name=["\']robots["\'][^>]*>/i', '<meta name="robots" content="' . $h($o['robots']) . '">');
    return $meta;
}

/* 내 컴퓨터에서 미리 볼 때는 방문 통계(GA4·GTM·Meta)에 잡히지 않게 태그를 빼고 출력한다 */
function layout_is_local(): bool {
    return (bool)preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $_SERVER['HTTP_HOST'] ?? '');
}

function layout_head(array $page): void {
    $cur  = $page['current'] ?? '';
    $home = $cur === 'home';
    $aria = fn(string $k) => $cur === $k ? ' aria-current="page"' : '';
    $menu = ['about' => '회사 소개', 'services' => '서비스', 'cases' => '성과 사례', 'insights' => '인사이트'];
?>
<!doctype html>
<html lang="ko">
<head>
<?php if (!layout_is_local()): ?>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= GA4_ID ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', '<?= GA4_ID ?>');
</script>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?= GTM_ID ?>');</script>
<!-- End Google Tag Manager -->
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '<?= META_PIXEL_ID ?>');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=<?= META_PIXEL_ID ?>&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
<?php endif; ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="/favicon.ico?v=2" sizes="32x32">
  <link rel="icon" href="/assets/media/favicon.svg?v=2" type="image/svg+xml">
  <link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png?v=2">
<?= rtrim(layout_seo($page['meta'] ?? '', $page['path'] ?? ($_SERVER['REQUEST_URI'] ?? '/'))) . "\n" ?>
  <meta name="theme-color" content="#BDE3F2">
  <link rel="stylesheet" href="<?= layout_asset('css/main.css') ?>">
<?php if ($home): ?>
  <script type="importmap">{"imports":{"/assets/js/scene.js":"<?= layout_asset('js/scene.js') ?>","/assets/js/title.js":"<?= layout_asset('js/title.js') ?>"}}</script>
<?php else: ?>
  <link rel="stylesheet" href="<?= layout_asset('css/sub.css') ?>">
<?php endif; ?>
</head>
<body>
<?php if (!layout_is_local()): ?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= GTM_ID ?>"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php endif; ?>
<?php if (!$home): ?>
<div class="bgs" aria-hidden="true"><i></i></div>
<?php endif; ?>
<a class="skip" href="#main">본문으로 건너뛰기</a>
<?php if ($home): ?>
<div class="scene" aria-hidden="true"></div>
<?php endif; ?>
<header class="head">
  <a class="logo" href="/" aria-label="글로파인드 홈"><img src="/assets/media/logo-dark.svg" alt=""><img src="/assets/media/logo-light.svg" alt=""></a>
  <nav class="menu" aria-label="주 메뉴"><?php foreach ($menu as $k => $t): if ($k === 'services'): ?><div class="menu__s"><a href="/services/"<?= $aria($k) ?>><?= $t ?></a><div class="menu__d"><?php foreach (LAYOUT_SERVICES as $u => $n): ?><a href="<?= $u ?>"><?= $n ?></a><?php endforeach; ?></div></div><?php else: ?><a href="/<?= $k ?>/"<?= $aria($k) ?>><?= $t ?></a><?php endif; endforeach; ?><a class="btn" href="/contact/"<?= $aria('contact') ?>>전략 상담 신청</a></nav>
  <button class="burger" type="button" aria-label="메뉴 열기" aria-expanded="false" aria-controls="mnav"><i></i><i></i></button>
</header>
<nav class="mnav" id="mnav" aria-label="전체 메뉴">
  <ul>
<?php foreach ($menu as $k => $t): ?>
    <li><a href="/<?= $k ?>/"<?= $aria($k) ?>><?= $t ?></a><?php if ($k === 'services'): ?><ul><?php foreach (LAYOUT_SERVICES as $u => $n): ?><li><a href="<?= $u ?>"><?= $n ?></a></li><?php endforeach; ?></ul><?php endif; ?></li>
<?php endforeach; ?>
    <li><a href="/contact/"<?= $aria('contact') ?>>프로젝트 문의</a></li>
  </ul>
</nav>
<?php
}

function layout_foot(array $page): void {
    $home = ($page['current'] ?? '') === 'home';
?>
<footer class="foot">
  <p class="foot__word" aria-hidden="true">Find. Enter. Grow.</p>
  <div class="foot__cols">
    <p><img class="foot__logo" src="/assets/media/logo-light.svg" width="213" height="43" alt="글로파인드">수출기업의 해외 마케팅을 전략부터 실행까지 <br>책임지는 글로벌 B2B 마케팅 에이전시</p>
    <ul><li><a href="/services/gtm/">해외 진출 전략 수립</a></li><li><a href="/services/seo-geo-aeo/">SEO · GEO · AEO</a></li><li><a href="/services/media/">브랜드 미디어 운영</a></li><li><a href="/services/ads/">퍼포먼스 광고</a></li><li><a href="/services/influencer/">인플루언서 캠페인</a></li><li><a href="/services/website/">글로벌 홈페이지 제작</a></li></ul>
    <ul><li><a href="/about/">회사 소개</a></li><li><a href="/cases/">성과 사례</a></li><li><a href="/insights/">인사이트</a></li><li><a href="/contact/">프로젝트 문의</a></li></ul>
  </div>
  <p class="foot__info"><span>글로파인드 대표 · 강정규</span> <span>사업자등록번호 · 537-23-01567</span> <span>주소 · 인천광역시 서해구 중봉대로586번길 22, 3906호</span> <span>전화 · <a href="tel:0507-1418-9106">0507-1418-9106</a></span> <span>이메일 · <a href="mailto:hetos@glo-find.com">hetos@glo-find.com</a></span> <span>개인정보보호책임자 · 강정규</span> <br><span>© <?= date('Y') ?> 글로파인드. All rights reserved.</span> <span><a href="/privacy/">개인정보처리방침</a></span></p>
</footer>
<script src="<?= layout_asset('js/common.js') ?>"></script>
<script type="module" src="<?= layout_asset($home ? 'js/home.js' : 'js/sub.js') ?>"></script>
<?php if (!empty($page['after'])) echo rtrim($page['after']) . "\n"; ?>
</body>
</html>
<?php
}

/* 한 번에 그린 HTML 이 필요할 때(관리자 미리보기) */
function layout_render(array $page, string $main): string {
    ob_start();
    layout_head($page);
    echo $main;
    layout_foot($page);
    return ob_get_clean();
}
