<?php /* 인사이트 목록 템플릿 — 변수: $all, $featured, $list, $cats, $counts */
$e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
$desc = '해외 시장 진입, 해외 진출 전략, SEO·GEO·AEO, 인플루언서 마케팅에 관한 실전 인사이트를 공유합니다.';
$items = []; $pos = 0;
foreach ($all as $a) $items[] = ['@type' => 'ListItem', 'position' => ++$pos, 'url' => pub_url($a['slug']), 'name' => $a['title']];
$graph = [
  ['@type' => 'CollectionPage', '@id' => SITE_URL . '/insights/#collection', 'url' => SITE_URL . '/insights/', 'name' => '글로벌 B2B 마케팅 인사이트 | Glofind', 'description' => '해외 시장 진입, 해외 진출 전략, SEO·GEO·AEO, 인플루언서 마케팅에 관한 실전 인사이트.', 'inLanguage' => 'ko-KR', 'isPartOf' => ['@id' => SITE_URL . '/#website'], 'publisher' => ['@id' => SITE_URL . '/#organization']],
  ['@type' => 'BreadcrumbList', '@id' => SITE_URL . '/insights/#breadcrumb', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => '홈', 'item' => SITE_URL . '/'], ['@type' => 'ListItem', 'position' => 2, 'name' => 'Insights', 'item' => SITE_URL . '/insights/']]],
  ['@type' => 'ItemList', '@id' => SITE_URL . '/insights/#list', 'name' => '글로파인드 인사이트 아티클', 'numberOfItems' => count($items), 'itemListElement' => $items],
];
$ogImg = $featured ? pub_abs($featured['hero_image']) : SITE_URL . '/assets/images/og-home.jpg';
?>
<?php ob_start(); ?>
  <title>Insights — 글로벌 B2B 마케팅 인사이트 | Glofind</title>
  <meta name="description" content="<?= $e($desc) ?>">
  <meta name="robots" content="index, follow, max-image-preview:large">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Glofind">
  <meta property="og:locale" content="ko_KR">
  <meta property="og:title" content="글로벌 B2B 마케팅 인사이트 | Glofind">
  <meta property="og:description" content="<?= $e($desc) ?>">
  <meta property="og:url" content="<?= SITE_URL ?>/insights/">
  <meta property="og:image" content="<?= $e($ogImg) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="canonical" href="<?= SITE_URL ?>/insights/">

  <script type="application/ld+json">
<?= pub_json(['@context' => 'https://schema.org', '@graph' => $graph]) ?>

  </script>

<?php $META = ob_get_clean(); ob_start(); ?>
<main id="main">

  <section class="cs top" aria-labelledby="t">
    <h1 id="t" class="one">글로벌 B2B <br>마케팅 인사이트</h1>
    <div class="top__side"><p><?= pub_dots('해외 시장 진입·해외 진출 전략·SEO·GEO·AEO·인플루언서 마케팅. 실전에서 검증한 인사이트를 공유합니다.') ?></p></div>
  </section>
<?php if ($featured): ?>
  <section class="cs sub insz" aria-label="추천 아티클"><a class="insz__f" href="/insights/<?= $e($featured['slug']) ?>/"><img src="<?= $e($featured['hero_image']) ?>" alt="" width="1600" height="900" decoding="async"><div><p class="tags"><?= $e($featured['category']) ?></p><h2><?= pub_dots($e($featured['title'])) ?></h2><p><?= pub_dots($e($featured['excerpt'])) ?></p><p class="tags"><?= $e($featured['author']) ?> · <time datetime="<?= pub_date_iso($featured['published_at']) ?>"><?= pub_date_kr($featured['published_at']) ?></time> · <?= (int)$featured['read_minutes'] ?>분 읽기</p></div></a></section>
<?php endif; ?>
  <section class="cs sub insl" aria-labelledby="articles-h">
    <div class="sub__head"><h2 id="articles-h">최신 아티클</h2></div>
    <div class="insl__c" role="group" aria-label="분야별 보기"><button type="button" aria-pressed="true" data-c="all">전체<span><?= count($all) ?></span></button><?php foreach ($cats as $c): if (empty($counts[$c])) continue; ?><button type="button" aria-pressed="false" data-c="<?= $e($c) ?>"><?= $e($c) ?><span><?= $counts[$c] ?></span></button><?php endforeach; ?></div>
    <ul class="insl__l">
<?php if ($featured) echo str_replace('<li ', '<li hidden data-top ', pub_card($featured)); foreach ($list as $a) echo pub_card($a); ?>    </ul>
  </section>
<?= pub_partial('index-end') ?>
<?php
$MAIN = ob_get_clean();
$PAGE = ['current' => 'insights', 'meta' => $META];
