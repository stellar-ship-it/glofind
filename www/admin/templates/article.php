<?php /* 아티클 템플릿 — 변수: $a(pub_prepare 결과), $related */ 
$e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
$url = pub_url($a['slug']); $img = pub_abs($a['hero_image']); $pub = pub_date_iso($a['published_at']); $mod = pub_date_iso($a['updated_at'] ?: $a['published_at']);
$graph = [
  ['@type' => 'Organization', '@id' => SITE_URL . '/#organization', 'name' => '글로파인드', 'alternateName' => 'Glofind', 'url' => SITE_URL . '/', 'logo' => SITE_URL . '/assets/images/logo.png', 'email' => 'hetos@glo-find.com', 'description' => 'B2B 기업의 해외 시장 진입과 성장을 설계하는 글로벌 마케팅 파트너.', 'sameAs' => ['https://www.linkedin.com/company/glofind']],
  ['@type' => 'WebSite', '@id' => SITE_URL . '/#website', 'url' => SITE_URL . '/', 'name' => 'Glofind', 'publisher' => ['@id' => SITE_URL . '/#organization'], 'inLanguage' => 'ko-KR'],
  ['@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => '홈', 'item' => SITE_URL . '/'],
    ['@type' => 'ListItem', 'position' => 2, 'name' => '인사이트', 'item' => SITE_URL . '/insights/'],
    ['@type' => 'ListItem', 'position' => 3, 'name' => $a['title'], 'item' => $url]]],
  ['@type' => 'Article', '@id' => $url . '#article', 'headline' => $a['title'], 'description' => $a['description'], 'image' => [$img], 'inLanguage' => 'ko-KR',
   'datePublished' => $pub, 'dateModified' => $mod, 'author' => ['@type' => 'Organization', '@id' => SITE_URL . '/#organization', 'name' => $a['author']],
   'publisher' => ['@id' => SITE_URL . '/#organization'], 'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url], 'articleSection' => $a['category'],
   'keywords' => $a['keywords'], 'isPartOf' => ['@id' => SITE_URL . '/#website'], 'abstract' => $a['lead_text']],
];
if ($a['faq']) $graph[] = ['@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => pub_text($f['a'])]], $a['faq'])];
?>
<?php ob_start(); ?>
  <title><?= $e($a['meta_title'] ?: $a['title']) ?> | Glofind</title>
  <meta name="description" content="<?= $e($a['description']) ?>">
  <meta name="keywords" content="<?= $e($a['keywords']) ?>">
  <meta name="author" content="<?= $e($a['author']) ?>">
  <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
  <meta property="og:type" content="article">
  <meta property="og:site_name" content="Glofind">
  <meta property="og:locale" content="ko_KR">
  <meta property="og:title" content="<?= $e($a['title']) ?>">
  <meta property="og:description" content="<?= $e($a['description']) ?>">
  <meta property="og:url" content="<?= $e($url) ?>">
  <meta property="og:image" content="<?= $e($img) ?>">
  <meta property="article:published_time" content="<?= $pub ?>T09:00:00+09:00">
  <meta property="article:section" content="<?= $e($a['category']) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= $e($a['title']) ?>">
  <meta name="twitter:description" content="<?= $e($a['description']) ?>">
  <meta name="twitter:image" content="<?= $e($img) ?>">
  <link rel="canonical" href="<?= $e($url) ?>">

  <script type="application/ld+json">
<?= pub_json(['@context' => 'https://schema.org', '@graph' => $graph]) ?>

  </script>

<?php $META = ob_get_clean(); ob_start(); ?>
<main id="main">
<article>

<section class="cs top top--art" aria-labelledby="t">
  <nav class="crumb" aria-label="현재 위치"><a href="/insights/">인사이트</a> · <?= $e($a['category']) ?></nav>
  <h1 id="t"><?= pub_dots($e($a['title'])) ?></h1>
  <div class="top__side"><p><?= pub_dots($e($a['lead_text'])) ?></p><p class="tags"><?= $e($a['author']) ?> · <time datetime="<?= $pub ?>"><?= pub_date_kr($a['published_at']) ?></time> · <?= (int)$a['read_minutes'] ?>분 읽기</p></div>
</section>

<section class="cs artc" aria-label="본문">
  <img class="artc__img" src="<?= $e($a['hero_image']) ?>" alt="<?= $e($a['hero_alt']) ?>" width="1600" height="900" fetchpriority="high" decoding="async">
      <nav class="artc__toc" aria-label="목차" id="toc">
        <b>목차</b>
<?php if ($a['summary']): ?>        <a href="#summary">핵심 요약</a>
<?php endif; foreach ($a['sections'] as $s): ?>        <a href="#<?= $s['id'] ?>"><?= $e($s['title']) ?></a>
<?php endforeach; if ($a['faq']): ?>        <a href="#faq">자주 묻는 질문</a>
<?php endif; ?>      </nav>

      <div class="prose">
<?php if ($a['summary']): ?>
        <div class="prose__summary" id="summary">
          <h2>핵심 요약</h2>
          <ul>
<?php foreach ($a['summary'] as $li): ?>            <li><?= $li ?></li>
<?php endforeach; ?>          </ul>
        </div>
<?php endif; ?>

<?php foreach ($a['sections'] as $s): ?>        <section id="<?= $s['id'] ?>"><?= $s['html'] ?></section>

<?php endforeach; ?>
<?php if ($a['faq']): ?>        <section class="prose__faq" id="faq">
          <h2>자주 묻는 질문</h2>
<?php foreach ($a['faq'] as $f): ?>          <details><summary><?= $e($f['q']) ?></summary><div><?= str_starts_with(trim($f['a']), '<') ? $f['a'] : '<p>' . $e($f['a']) . '</p>' ?></div></details>
<?php endforeach; ?>        </section>
<?php endif; ?>
<?php if ($a['links']): ?>
        <div class="prose__links">
          <p>함께 보면 좋은 페이지</p>
          <ul>
<?php foreach ($a['links'] as $l): ?>            <li><a href="<?= $e($l['url']) ?>"><?= $e($l['title']) ?></a></li>
<?php endforeach; ?>          </ul>
        </div>
<?php endif; ?>
<?php if ($a['cta_text'] || $a['cta_label']): ?>
        <div class="prose__cta">
          <p><?= $e($a['cta_text']) ?></p>
          <a href="/contact/" class="btn"><?= $e($a['cta_label'] ?: '전략 세션 신청') ?></a>
        </div>
<?php endif; ?>

      </div>
</section>

</article>

<section class="cs sub insl" aria-labelledby="rel-heading">
  <div class="sub__head"><h2 id="rel-heading">함께 읽으면 좋은 아티클</h2></div>
  <ul class="insl__l">
<?php foreach ($related as $r) echo pub_card($r); ?>  </ul>
</section>

<?= pub_partial('article-end') ?>
<?php
$MAIN = ob_get_clean();
$PAGE = ['current' => 'insights', 'meta' => $META, 'after' => pub_partial('article-script')];
