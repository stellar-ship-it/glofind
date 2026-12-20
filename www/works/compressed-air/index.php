<?php
$page = [
    'current' => 'cases',
    'meta' => <<<'META'
  <title>압축공기 설비 영문 홈페이지 제작 | Glofind</title>
  <meta name="description" content="압축공기 설비 제조사 EnE System의 영문 반응형 홈페이지. 와이어프레임과 완성 화면을 비교해 볼 수 있습니다.">
  <meta property="og:title" content="압축공기 설비 영문 홈페이지 제작 | Glofind">
  <meta property="og:description" content="압축공기 설비 제조사 EnE System의 영문 반응형 홈페이지. 와이어프레임과 완성 화면을 비교해 볼 수 있습니다.">
  <meta property="og:image" content="https://glo-find.com/assets/images/og-home.jpg">
  <meta property="og:url" content="https://glo-find.com/works/compressed-air/">
  <meta property="og:type" content="website">
  <link rel="canonical" href="https://glo-find.com/works/compressed-air/">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://glo-find.com/" },
      { "@type": "ListItem", "position": 2, "name": "성공사례", "item": "https://glo-find.com/cases/" },
      { "@type": "ListItem", "position": 3, "name": "압축공기 설비 영문 홈페이지 제작", "item": "https://glo-find.com/works/compressed-air/" }
    ]
  }
  </script>
META,
];
require dirname(__DIR__, 2) . '/inc/layout.php';
layout_head($page);
?>
<main id="main">
  <section class="cs wk" aria-labelledby="t">
    <h1 id="t">EnE System<span>영문 반응형 홈페이지</span></h1>
    <dl class="wk__d"><div><dt>업종</dt><dd>압축공기 설비 제조</dd></div><div><dt>맡은 일</dt><dd>기획 · 디자인 · 개발</dd></div><div><dt>기술</dt><dd>PHP · CSS · JavaScript · GSAP · Lenis</dd></div></dl><a class="btn" href="https://enesystem1.mycafe24.com/" target="_blank" rel="noopener">사이트 보기</a>
  </section>
  <section class="cs wire" aria-labelledby="wire"><div class="wire__head rise"><h2 id="wire">와이어프레임에서 완성까지</h2><p>화면을 위아래로 내리고, 가운데 선을 좌우로 끌어 비교해 보세요.</p></div>
    <figure class="ba rise"><div class="ba__box"><div class="ba__s" tabindex="0" role="region" aria-label="와이어프레임과 완성 화면 비교"><div class="ba__p"><img class="ba__done" src="/assets/media/work/compressed-air-full.webp" width="1800" height="12456" loading="lazy" decoding="async" alt="완성된 메인 화면"><img class="ba__wire" src="/assets/media/work/compressed-air-full-wf.svg" width="1800" height="12456" loading="lazy" decoding="async" alt="메인 화면 와이어프레임"><input type="range" min="0" max="100" value="50" step="1" hidden aria-label="와이어프레임이 보이는 비율"></div></div></div><figcaption><span>와이어프레임</span><span>완성 화면</span></figcaption></figure>
  </section>
  <section class="cs story" aria-label="과제와 설계">
    <div class="story__a rise"><h2>과제</h2><ul><li>무엇을 해결하는 제품인지 첫 화면에서 알 수 없었습니다</li><li>용량과 압력을 확인하려면 상세까지 들어가야 했습니다</li><li>제품과 컨설팅이 섞여 길을 찾기 어려웠습니다</li></ul></div>
    <div class="story__b rise"><h2>설계</h2><p>배관에 고인 물이 어떤 피해를 주는지 먼저 말하고, 대표 제품의 수치와 처리 과정을 이어서 보여 줍니다.</p></div>
  </section>
  <section class="cs whole" aria-labelledby="whole"><h2 id="whole" class="rise">메인 화면 전체</h2><figure><img src="/assets/media/work/compressed-air-full.webp" width="1800" height="12456" loading="lazy" decoding="async" alt="홈페이지 메인 화면 전체"></figure></section>

  <section class="cs deep ask" aria-labelledby="ask-h">
    <h2 id="ask-h">프로젝트 문의</h2>
    <p>현재 상황을 공유해 주시면, 진단 후 제안드립니다.</p>
    <a class="btn" href="/contact/">전략 상담 신청</a>
    <ol class="ask__o"><li>1영업일 안에 담당 전략가가 이메일을 드립니다</li><li>업종과 시장에 맞춘 현황 진단 체크리스트를 보냅니다</li><li>30분 전략 세션 일정을 잡습니다</li></ol>
  </section>
</main>
<?php layout_foot($page); ?>
