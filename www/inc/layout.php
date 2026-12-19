<?php
/* 공통 레이아웃 — 모든 공개 페이지의 <head> 공통부 · 상단 메뉴 · 푸터 · 스크립트를 여기 한 곳에서 관리한다.
   페이지 파일(index.php)은 $page 배열(고유 메타·현재 메뉴·추가 CSS)과 본문만 갖는다.

   $page 키
     current  'home' | 'about' | 'services' | 'cases' | 'insights' | 'privacy'
     meta     페이지 고유 <head> 내용(title·description·OG·canonical·JSON-LD 등) — 그대로 출력
     contact  상담 링크 대상. 페이지 안에 #contact 섹션이 있으면 '#contact', 없으면 생략('/#contact')
     css_mid  site.css 와 motion.css 사이에 넣을 CSS 경로 목록 (예: ['pages/insights.css'])
     css_end  motion.css 뒤에 넣을 CSS 경로 목록 (예: ['pages/services.css'])
     after    공통 스크립트 뒤에 붙일 페이지 전용 <script> — 그대로 출력
     path     (선택) SEO 덮어쓰기를 찾을 경로. 없으면 요청 주소로 찾는다
     service  (선택) 서비스 상세 페이지의 서비스명 — 있으면 Service 구조화 데이터를 만든다

   구조화 데이터(JSON-LD) 공통부: 회사(Organization)·사이트(WebSite)는 layout_schema() 가 모든 페이지에 한 번 낸다.
   페이지 meta 에는 그 페이지만의 노드(Breadcrumb·Article 등)만 두고 '@id' 로 회사를 가리킨다.
   본문에 .faq__q / .faq__a 문항이 있으면 layout_foot() 가 FAQPage 를 자동으로 만든다(meta 에 FAQPage 가 이미 있으면 생략).

   SEO 덮어쓰기: 관리자 > SEO 관리에서 바꾼 title·description·OG·canonical·robots 는 /inc/seo-data.php 에 있고,
   layout_seo() 가 meta 의 해당 태그만 바꾼다(없으면 추가). 페이지 파일의 원래 meta·JSON-LD 는 그대로다.

   CSS·JS 를 고치면 ASSET_VER 만 올린다(브라우저 캐시 무효화). */

const ASSET_VER = '20261219a';
const GA4_ID    = 'G-W9BMDKGVHF';
const GTM_ID    = 'GTM-MDFZTVQ5';
const META_PIXEL_ID = '1472124075103447';   // Meta(페이스북) 픽셀 — 2026-11-27 추가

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

/* 회사 정보 — 푸터의 사업자 정보와 같은 값. 바뀌면 여기와 푸터를 함께 고친다 */
const SITE_ORIGIN = 'https://glo-find.com';
function layout_org(): array {
    return [
        '@type' => 'Organization', '@id' => SITE_ORIGIN . '/#organization',
        'name' => '글로파인드', 'alternateName' => 'Glofind', 'url' => SITE_ORIGIN . '/',
        'logo' => SITE_ORIGIN . '/assets/images/logo-light.webp',
        'description' => 'B2B 기업의 해외 시장 진입과 성장을 설계하는 글로벌 마케팅 파트너.',
        'email' => 'hetos@glo-find.com',
        'taxID' => '537-23-01567',
        'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'KR', 'addressRegion' => '인천광역시', 'addressLocality' => '서해구', 'streetAddress' => '중봉대로586번길 22, 3906호'],
        'contactPoint' => ['@type' => 'ContactPoint', 'contactType' => 'sales', 'email' => 'hetos@glo-find.com', 'url' => SITE_ORIGIN . '/#contact', 'availableLanguage' => ['ko', 'en']],
        'sameAs' => ['https://www.linkedin.com/company/glofind'],
        'knowsAbout' => ['해외 진출 전략', '글로벌 B2B 마케팅', 'GEO (Generative Engine Optimization)', 'AEO (Answer Engine Optimization)', 'SEO', '인플루언서 마케팅', '디지털 광고 운영'],
    ];
}

function layout_jsonld(array $graph): string {
    $j = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    return $j ? '  <script type="application/ld+json">' . $j . "</script>\n" : '';
}

/* 모든 페이지 공통 노드 + 서비스 상세의 Service 노드 */
function layout_schema(array $page, string $meta): string {
    $graph = [layout_org(), ['@type' => 'WebSite', '@id' => SITE_ORIGIN . '/#website', 'url' => SITE_ORIGIN . '/', 'name' => 'Glofind', 'alternateName' => '글로파인드', 'inLanguage' => 'ko-KR', 'publisher' => ['@id' => SITE_ORIGIN . '/#organization']]];
    if (!empty($page['service'])) {
        $pick = fn(string $re) => preg_match($re, $meta, $m) ? html_entity_decode($m[1], ENT_QUOTES, 'UTF-8') : '';
        $url  = $pick('/<link\s+rel=["\']canonical["\']\s+href=["\']([^"\']+)/i');
        if (!str_starts_with($url, SITE_ORIGIN . '/')) $url = '';   // 덮어쓴 canonical 이 외부 주소면 구조화 데이터에 쓰지 않는다
        $graph[] = array_filter([
            '@type' => 'Service', '@id' => $url ? $url . '#service' : null,
            'name' => $page['service'], 'serviceType' => $page['service'], 'url' => $url ?: null,
            'description' => $pick('/<meta\s+name=["\']description["\']\s+content=["\']([^"\']+)/i') ?: null,
            'provider' => ['@id' => SITE_ORIGIN . '/#organization'], 'inLanguage' => 'ko-KR',
        ]);
    }
    return layout_jsonld($graph);
}

/* 본문의 FAQ 문항(.faq__q 버튼 · .faq__a 답) → FAQPage */
function layout_faq_schema(string $body, string $url): string {
    if (!preg_match_all('/<button[^>]*class="faq__q"[^>]*>(.*?)<\/button>\s*<div[^>]*class="faq__a"[^>]*>(.*?)<\/div>\s*<\/div>/is', $body, $m, PREG_SET_ORDER)) return '';
    $txt = fn(string $h) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($h), ENT_QUOTES, 'UTF-8')));
    $qa = [];
    foreach ($m as [, $q, $a]) {
        $q = $txt($q); $a = $txt($a);
        if ($q !== '' && $a !== '') $qa[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]];
    }
    return $qa ? layout_jsonld([array_filter(['@type' => 'FAQPage', '@id' => $url ? $url . '#faq' : null, 'mainEntity' => $qa])]) : '';
}

function layout_head(array $page): void {
    $cur  = $page['current'] ?? '';
    $home = $cur === 'home';
    $contact = $page['contact'] ?? '/#contact';
    $aria = fn(string $k) => $cur === $k ? ' aria-current="page"' : '';
    $css = array_merge(['css/tokens.css', 'css/site.css'], $page['css_mid'] ?? [], ['css/motion.css'], $page['css_end'] ?? []);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="/favicon.ico" sizes="any">
<?php $meta = layout_seo($page['meta'] ?? '', $page['path'] ?? ($_SERVER['REQUEST_URI'] ?? '/')); ?>
<?= rtrim($meta) . "\n" ?>
<?= layout_schema($page, $meta) ?>
  <meta name="theme-color" content="#191F28">
<?php foreach ($css as $c): ?>
  <link rel="stylesheet" href="<?= layout_asset(str_starts_with($c, 'css/') ? $c : 'css/' . $c) ?>">
<?php endforeach; ?>
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= GTM_ID ?>"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<a href="#main" class="sr-only">본문으로 건너뛰기</a>

<nav id="nav" aria-label="주 내비게이션">
  <div class="container">
    <div class="nav-inner">

      <a href="/" class="nav-logo" aria-label="Glofind 홈으로">
<?php if ($home): ?>
        <img class="on-light" src="/assets/images/logo-light.webp" alt="Glofind" width="131" height="30">
        <img class="on-dark" src="/assets/images/logo-dark.webp" alt="" width="131" height="30" aria-hidden="true">
<?php else: ?>
        <img src="/assets/images/logo-light.webp" alt="Glofind" width="131" height="30">
<?php endif; ?>
      </a>

      <div class="nav-menu" id="nav-menu">
        <ul class="nav-links">
          <li><a href="/about/"<?= $aria('about') ?>>About</a></li>
          <li class="nav-has-dropdown">
            <a href="/services/"<?= $home ? ' data-section="services"' : $aria('services') ?>>Services</a>
            <div class="nav-dropdown">
              <a href="/services/gtm/">해외 진출 전략 수립</a>
              <a href="/services/seo-geo-aeo/">SEO · GEO · AEO</a>
              <a href="/services/media/">브랜드 미디어 운영</a>
              <a href="/services/influencer/">인플루언서 캠페인</a>
              <a href="/services/ads/">퍼포먼스 광고</a>
              <a href="/services/website/">글로벌 홈페이지 제작</a>
            </div>
          </li>
          <li><a href="/cases/"<?= $home ? ' data-section="cases"' : $aria('cases') ?>>Cases</a></li>
          <li><a href="/insights/"<?= $aria('insights') ?>>Insights</a></li>
        </ul>
<?php if ($home): ?>
        <a href="<?= $contact ?>" class="btn btn--line nav-cta"><span class="btn__label" data-label="전략 상담 신청">전략 상담 신청</span><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg></a>
<?php else: ?>
        <a href="<?= $contact ?>" class="btn btn--line nav-cta">전략 상담 신청</a>
<?php endif; ?>
      </div>

      <button class="hamburger" id="hamburger" aria-label="메뉴 열기" aria-expanded="false" aria-controls="nav-menu">
        <span></span><span></span><span></span>
      </button>

    </div>
  </div>
</nav>
<?php
    ob_start();   // 본문을 받아 layout_foot() 에서 FAQ 구조화 데이터를 만든다
}

function layout_foot(array $page): void {
    $body = (string)ob_get_clean();
    echo $body;
    $meta = $page['meta'] ?? '';
    if (stripos($meta, 'FAQPage') === false) {
        $url = preg_match('/<link\s+rel=["\']canonical["\']\s+href=["\']([^"\']+)/i', $meta, $m) ? $m[1] : '';
        if (!str_starts_with($url, SITE_ORIGIN . '/')) $url = '';
        echo layout_faq_schema($body, $url);
    }
    $cur  = $page['current'] ?? '';
    $home = $cur === 'home';
    $contact = $page['contact'] ?? '/#contact';
?>

<footer role="contentinfo">
  <div class="container">
    <p class="footer__display" aria-hidden="true">Find<i>.</i> Enter<i>.</i> Grow<i>.</i></p>

    <div class="footer__grid">

      <div class="footer__brand">
        <a href="/" aria-label="Glofind 홈으로">
          <img src="/assets/images/logo-dark.webp" alt="Glofind" width="81" height="32">
        </a>
        <p class="footer__tag">Find. Enter. Grow.</p>
        <p>수출기업의 해외 마케팅을 전략부터 실행까지 책임지는 글로벌 B2B 마케팅 에이전시</p>
      </div>

      <div class="footer__col">
        <h4>Services</h4>
        <ul>
          <li><a href="/services/gtm/">해외 진출 전략 수립</a></li>
          <li><a href="/services/seo-geo-aeo/">SEO · GEO · AEO</a></li>
          <li><a href="/services/media/">브랜드 미디어 운영</a></li>
          <li><a href="/services/ads/">퍼포먼스 광고</a></li>
          <li><a href="/services/influencer/">인플루언서 캠페인</a></li>
          <li><a href="/services/website/">글로벌 홈페이지 제작</a></li>
        </ul>
      </div>

      <div class="footer__col">
        <h4>Company</h4>
        <ul>
          <li><a href="/about/">About</a></li>
          <li><a href="/cases/"<?= $home ? ' data-section="cases"' : ($cur === 'cases' ? ' aria-current="page"' : '') ?>>Cases</a></li>
          <li><a href="/insights/">Insights</a></li>
          <li><a href="<?= $contact ?>">Contact</a></li>
        </ul>
      </div>

      <div class="footer__col">
        <h4>Contact</h4>
        <ul>
          <li><a href="mailto:hetos@glo-find.com">hetos@glo-find.com</a></li>
          <li>평일 09:00–18:00 KST</li>
<?php if ($home): ?>
          <li class="footer__clock"><span>Seoul</span> <b data-clock aria-live="off">--:--</b> <span>KST</span></li>
<?php endif; ?>
        </ul>
      </div>

    </div>

    <div class="footer__legal">
      <span>글로파인드</span><span>대표 · 강정규</span><span>사업자등록번호 · 537-23-01567</span><span>주소 · 인천광역시 서해구 중봉대로586번길 22, 3906호</span><span>이메일 · <a href="mailto:hetos@glo-find.com">hetos@glo-find.com</a></span><span>개인정보보호책임자 · 강정규</span>
    </div>
    <div class="footer__bottom">
      <p>© 2026 글로파인드. All rights reserved.</p>
      <p><a href="/privacy/"<?= $cur === 'privacy' ? ' aria-current="page"' : '' ?>>개인정보처리방침</a></p>
    </div>
  </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="https://unpkg.com/lenis@1.1.13/dist/lenis.min.js"></script>
<script src="<?= layout_asset('js/site.js') ?>"></script>
<script src="<?= layout_asset('js/motion.js') ?>"></script>
<script src="<?= layout_asset('js/motion2.js') ?>"></script>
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
