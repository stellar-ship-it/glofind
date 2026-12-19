<?php
$page = [
    'current' => 'services',
    'css_end' => ['css/pages/services.css'],
    'meta' => <<<'META'
  <title>Services — 6가지 전문 서비스 | Glofind 글로벌 B2B 마케팅</title>
  <meta name="description" content="해외 진출 전략부터 SEO·GEO·AEO까지 — Glofind의 6가지 전문 서비스로 해외 시장 진입과 성장을 완결합니다.">
  <meta property="og:title" content="Services — Glofind">
  <meta property="og:description" content="해외 진출 전략부터 SEO·GEO·AEO까지 — Glofind의 6가지 전문 서비스로 해외 시장 진입과 성장을 완결합니다.">
  <meta property="og:url" content="https://glo-find.com/services/">
  <meta property="og:type" content="website">
  <link rel="canonical" href="https://glo-find.com/services/">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://glo-find.com/" },
      { "@type": "ListItem", "position": 2, "name": "Services", "item": "https://glo-find.com/services/" }
    ]
  }
  </script>
META,
];
require dirname(__DIR__) . '/inc/layout.php';
layout_head($page);
?>
<main id="main">

<section class="page-hero" aria-labelledby="page-h1">
  <div class="container">
    <nav class="page-hero__crumb" aria-label="breadcrumb">
      <i aria-hidden="true"></i>
      <a href="/">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">Services</span>
    </nav>
    <div class="page-hero__grid">
      <h1 class="t-display-2 m-split" id="page-h1">
        필요한 것만, 처음부터<em>.</em><br>
        6가지 전문 서비스
      </h1>
      <div>
        <p class="t-lead reveal">시장 선정부터 리드 확보까지 — 해외 시장 진입 전체 흐름을 단일 파트너가 책임집니다. 필요한 서비스만 골라도 되고, 통합 운영으로 시작해도 됩니다.</p>
        <div class="page-hero__actions reveal">
          <a href="/#contact" class="btn btn--solid">전략 세션 신청 →</a>
          <a href="/cases/" class="btn btn--line">성공사례 보기</a>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="svc" aria-labelledby="services-heading">
  <div class="container">
    <div class="svc__head">
      <p class="label reveal">Our Services</p>
      <h2 class="t-h2 m-split" id="services-heading">해외 진출 전략부터 리드 확보까지<br>6가지 전문 영역</h2>
    </div>

    <div class="hl">

      <article class="reveal">
        <p class="hl__num" aria-hidden="true">01</p>
        <h3>해외 진출 전략 수립</h3>
        <p>어느 시장에, 누구에게, 어떤 메시지로 진입할지 — 실행 전 전략의 골격을 설계합니다.</p>
        <ul class="bullets">
          <li>거시·미시 시장 분석 &amp; ICP 정의</li>
          <li>고객 페르소나 &amp; 채널 전략 설계</li>
          <li>메시지 프레임워크 구축</li>
        </ul>
        <a href="/services/gtm/" class="arrow">상세 보기
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
        </a>
      </article>

      <article class="reveal">
        <p class="hl__num" aria-hidden="true">02</p>
        <h3>SEO · GEO · AEO</h3>
        <p>검색엔진 · AI 답변 · 질문형 검색을 하나의 구조로 설계합니다. 노출(SEO) 위에 인용(GEO)과 답변 채택(AEO)이 함께 필요합니다.</p>
        <ul class="bullets">
          <li>현황 진단 — 기술 · 온페이지 · 콘텐츠 · 권위 · AI 가시성 5축</li>
          <li>기술 세팅 — GA4 · GTM · schema · llms.txt</li>
          <li>콘텐츠 구조화 · 월간 모니터링 리포트</li>
        </ul>
        <a href="/services/seo-geo-aeo/" class="arrow">상세 보기
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
        </a>
      </article>

      <article class="reveal">
        <p class="hl__num" aria-hidden="true">03</p>
        <h3>브랜드 미디어 운영</h3>
        <p>글로벌 SNS 채널 운영으로 해외 잠재고객에게 브랜드를 전달하고 신뢰도를 높입니다.</p>
        <ul class="bullets">
          <li>Instagram · YouTube Shorts · TikTok 운영</li>
          <li>월간 콘텐츠 캘린더 &amp; 게시 관리</li>
          <li>글로벌 투트랙 (국내+영문) 채널</li>
        </ul>
        <a href="/services/media/" class="arrow">상세 보기
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
        </a>
      </article>

      <article class="reveal">
        <p class="hl__num" aria-hidden="true">04</p>
        <h3>인플루언서 캠페인</h3>
        <p>현지 인플루언서 네트워크로 브랜드 인지도를 빠르게 확산시키고 리드를 확보합니다.</p>
        <ul class="bullets">
          <li>발굴 · 협상 · 실행 · 측정 원스톱</li>
          <li>나노 ~ 매크로 인플루언서</li>
          <li>동남아 · 미국 · 유럽 시장 커버</li>
        </ul>
        <a href="/services/influencer/" class="arrow">상세 보기
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
        </a>
      </article>

      <article class="reveal">
        <p class="hl__num" aria-hidden="true">05</p>
        <h3>디지털 광고 운영</h3>
        <p>Meta · Google · LinkedIn 광고로 B2B 타겟 고객에게 정밀 도달하고 리드를 확보합니다.</p>
        <ul class="bullets">
          <li>B2B 타겟 오디언스 &amp; 퍼널 설계</li>
          <li>A/B 테스트 &amp; 지속 최적화</li>
          <li>ROAS · CPC · CPL 분석 리포트</li>
        </ul>
        <a href="/services/ads/" class="arrow">상세 보기
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
        </a>
      </article>

      <article class="reveal">
        <p class="hl__num" aria-hidden="true">06</p>
        <h3>글로벌 홈페이지 제작</h3>
        <p>해외 바이어의 문의가 오도록 설계합니다. 인터뷰형 사전질의서로 기획부터 시작해, 국가별 디자인 트렌드와 웹표준에 맞춘 반응형 글로벌 홈페이지를 자체 제작합니다.</p>
        <ul class="bullets">
          <li>사전질의서 · 기획안 · 문의 동선 설계</li>
          <li>PC · 태블릿 · 모바일 반응형</li>
          <li>맞춤 관리자(CMS) &amp; 운영 매뉴얼 제공</li>
        </ul>
        <a href="/services/website/" class="arrow">상세 보기
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
        </a>
      </article>

      <article class="reveal">
        <p class="hl__num" aria-hidden="true">Core Capability</p>
        <h3>One Source, Any Market</h3>
        <p>가지고 있는 소스가 부족해도 시작할 수 있습니다. 제품 사진 몇 장과 AI 제작을 함께 활용해 북미·동남아·유럽 시장별 비주얼을 만들고, 시즌·캠페인마다 소재를 변형합니다.</p>
        <a href="/services/media/" class="arrow">상세 보기
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
        </a>
      </article>
    </div>
  </div>
</section>


<section class="svc svc--bg" aria-labelledby="diff-heading">
  <div class="container">
    <div class="svc__head">
      <p class="label reveal">Why Glofind</p>
      <h2 class="t-h2 m-split" id="diff-heading">글로파인드가 다른<br>3가지 이유</h2>
    </div>
    <div class="hl hl--num">
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">01</span>
        <h3>One Source, Any Market</h3>
        <p>촬영한 제품 사진과 AI 제작을 결합해 북미·동남아·유럽 각 시장에 맞는 비주얼을 만듭니다. 소스가 적어도 시작할 수 있고, 시즌·캠페인마다 소재를 변형할 수 있어 해외 시장 진입 속도가 빨라집니다.</p>
      </article>
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">02</span>
        <h3>SEO + GEO + AEO 통합</h3>
        <p>Google 검색 최적화에 더해 ChatGPT·Perplexity 등 AI 검색에서도 브랜드가 인용되도록 설계합니다. llms.txt · 스키마 마크업 · AI 인용 최적화 아티클까지 통합 제공합니다.</p>
      </article>
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">03</span>
        <h3>전략 → 실행 → 성과 원팀</h3>
        <p>시장 선정 컨설팅에서 비주얼 제작·채널 운영·광고 집행·성과 분석까지 단일 파트너가 완결합니다. 전략과 실행이 분리될 때 생기는 리드 손실을 구조적으로 방지합니다.</p>
      </article>
    </div>
  </div>
</section>


<section class="cta is-dark" aria-labelledby="cta-heading">
  <div class="container">
    <div class="cta__grid">
      <div>
        <h2 class="t-h2 m-split" id="cta-heading">해외 시장, 전략대로 열립니다.</h2>
        <p class="reveal">30분 전략 상담 · 초기 진단 리포트 제공 · B2B 성공사례 보유</p>
      </div>
      <div class="cta__actions reveal-right">
        <a href="/#contact" class="btn btn--solid">전략 세션 신청 →</a>
      </div>
    </div>
  </div>
</section>

</main>
<?php layout_foot($page); ?>
