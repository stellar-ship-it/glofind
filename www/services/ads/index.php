<?php
$page = [
    'current' => 'services',
    'service' => '디지털 광고 운영',
    'css_end' => ['css/pages/services.css'],
    'meta' => <<<'META'
  <title>디지털 광고 운영 — Google · Meta · LinkedIn 퍼포먼스 마케팅 | Glofind</title>
  <meta name="description" content="Google Search·Display, Meta, LinkedIn 광고를 통합 운영합니다. B2B 글로벌 퍼넬에 최적화된 광고 전략으로 리드 비용을 낮춥니다.">
  <meta property="og:title" content="디지털 광고 운영 — Glofind">
  <meta property="og:description" content="Google Search·Display, Meta, LinkedIn 광고를 통합 운영합니다. B2B 글로벌 퍼넬에 최적화된 광고 전략으로 리드 비용을 낮춥니다.">
  <meta property="og:url" content="https://glo-find.com/services/ads/">
  <meta property="og:type" content="website">
  <link rel="canonical" href="https://glo-find.com/services/ads/">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://glo-find.com/" },
      { "@type": "ListItem", "position": 2, "name": "Services", "item": "https://glo-find.com/services/" },
      { "@type": "ListItem", "position": 3, "name": "디지털 광고 운영", "item": "https://glo-find.com/services/ads/" }
    ]
  }
  </script>
META,
];
require dirname(__DIR__, 2) . '/inc/layout.php';
layout_head($page);
?>
<main id="main">

<section class="page-hero" aria-labelledby="page-h1">
  <div class="container">
    <nav class="page-hero__crumb" aria-label="breadcrumb">
      <i aria-hidden="true"></i>
      <a href="/">Home</a>
      <span aria-hidden="true">/</span>
      <a href="/services/">Services</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">디지털 광고 운영</span>
    </nav>
    <div class="page-hero__grid">
      <h1 class="t-display-2 m-split" id="page-h1">디지털 광고 운영<em>.</em><br>글로벌 퍼포먼스 마케팅</h1>
      <div>
        <p class="t-lead reveal">Google · Meta · LinkedIn 광고를 B2B 글로벌 구매 여정에 맞게 통합 설계합니다. 인지에서 전환까지 퍼널별로 집행하고 리드 비용을 지속 최적화합니다.</p>
        <div class="page-hero__actions reveal">
          <a href="/#contact" class="btn btn--solid">전략 세션 신청 →</a>
          <a href="/cases/" class="btn btn--line">성공사례 보기</a>
        </div>
      </div>
    </div>
    <div class="svc-stats" aria-label="핵심 지표">
      <div class="svc-stat reveal"><b class="is-text">CTR · CPM · CVR</b><span>Meta · Google · LinkedIn 핵심지표 운영개선</span></div>
      <div class="svc-stat reveal"><b>-40%</b><span>퍼넬 통합 운영 시 평균 CPL 절감</span></div>
      <div class="svc-stat reveal"><b class="is-text">데이터 분석<br>리포팅 제공</b><span>월별 성과 리포트 &amp; 다음 달 전략 제안</span></div>

    </div>
  </div>
</section>


<section class="svc is-dark" aria-labelledby="channels-heading">
  <div class="container">
    <div class="svc__head">
      <p class="label reveal">Channels</p>
      <h2 class="t-h2 m-split" id="channels-heading">운영 채널 &amp; 전문 영역</h2>
    </div>
    <div class="hl">
      <article class="reveal">
        <svg class="hl__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <h3>Google Search &amp; Display</h3>
        <p>구매 의도가 높은 키워드를 포착합니다. Display는 경쟁사 방문자와 관심군을 리타겟팅합니다.</p>
        <div class="hl__tags"><span>Search</span><span>Display</span><span>Remarketing</span></div>
      </article>
      <article class="reveal">
        <svg class="hl__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        <h3>LinkedIn Ads</h3>
        <p>직책·산업·기업 규모로 정확히 타겟팅합니다. B2B 의사결정자에게 직접 도달하는 가장 효과적인 유료 채널입니다.</p>
        <div class="hl__tags"><span>Sponsored Content</span><span>InMail</span><span>Lead Gen</span></div>
      </article>
      <article class="reveal">
        <svg class="hl__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="2" width="14" height="20"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
        <h3>Meta (Facebook &amp; Instagram)</h3>
        <p>상위 퍼널 인지도 캠페인과 바텀 퍼널 전환 캠페인을 분리 운영합니다. 글로벌 리타겟팅에 효과적입니다.</p>
        <div class="hl__tags"><span>Awareness</span><span>Conversion</span><span>Retargeting</span></div>
      </article>
    </div>
  </div>
</section>


<section class="svc" aria-labelledby="funnel-heading">
  <div class="container">
    <div class="split">
      <div class="split__text">
        <p class="label reveal">Funnel Strategy</p>
        <h2 class="t-h2 m-split" id="funnel-heading">퍼널별<br>광고 전략</h2>
      </div>
      <div class="rows reveal">
        <div class="row"><span class="row__k">Top</span><div><b>인지 &amp; 관심</b><span>브랜드를 처음 만나는 잠재 고객에게 도달합니다.</span>
          <ul class="bullets"><li>LinkedIn Sponsored Content</li><li>Meta Awareness 캠페인</li><li>Google Display 네트워크</li></ul></div></div>
        <div class="row"><span class="row__k">Middle</span><div><b>검토 &amp; 비교</b><span>솔루션을 비교·검토 중인 구매 후보군을 포착합니다.</span>
          <ul class="bullets"><li>Google Search 광고</li><li>LinkedIn Lead Gen Form</li><li>경쟁사 키워드 입찰</li></ul></div></div>
        <div class="row"><span class="row__k">Bottom</span><div><b>전환 &amp; 리드</b><span>구매 의향이 높은 방문자를 리드로 전환합니다.</span>
          <ul class="bullets"><li>Google 브랜드 키워드</li><li>LinkedIn InMail</li><li>방문자 리타겟팅</li></ul></div></div>
      </div>
    </div>
  </div>
</section>


<section class="svc svc--tint" aria-labelledby="opt-heading">
  <div class="container">
    <div class="split split--rev">
      <div class="rows reveal">
        <div class="row"><span class="row__k">W1</span><div><b>계정 셋업 &amp; 픽셀 설치</b><span>전환 추적·오디언스·캠페인 구조 설계</span></div></div>
        <div class="row"><span class="row__k">W2</span><div><b>소재 제작 &amp; 런칭</b><span>헤드라인·비주얼·CTA 초안 → 배포</span></div></div>
        <div class="row"><span class="row__k">W3–4</span><div><b>데이터 수집 &amp; 초기 최적화</b><span>클릭·전환 데이터 기반 입찰 조정</span></div></div>
        <div class="row"><span class="row__k">M2+</span><div><b>지속 최적화 &amp; 스케일업</b><span>A/B 테스트·예산 재배분·성과 리포트</span></div></div>
      </div>
      <div class="split__text reveal-right">
        <p class="label">Optimization</p>
        <h3 class="t-h2 m-split" id="opt-heading">캠페인은 만드는 것이<br>아니라 키우는 것입니다</h3>
        <p class="split__body">광고는 셋업 후 방치하면 성과가 떨어집니다. Glofind는 데이터를 매일 모니터링하며 입찰가·소재·오디언스를 지속 최적화합니다. A/B 테스트를 통해 무엇이 통하는지 빠르게 확인합니다.</p>
        <ul class="bullets">
          <li>일별 성과 모니터링 &amp; 이상 신호 알림</li>
          <li>소재·헤드라인·CTA A/B 테스트</li>
          <li>오디언스 세분화 &amp; 입찰 전략 조정</li>
          <li>월별 성과 리포트 &amp; 다음 달 전략 제안</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="faq" id="faq" aria-labelledby="faq-heading" data-spot>
  <div class="container">
    <div class="faq__grid">

      <div class="faq__intro">
        <p class="label reveal">FAQ</p>
        <h2 class="t-h2 m-split" id="faq-heading">자주 묻는 질문</h2>
        <p class="t-lead reveal">글로파인드와 함께하기 전 궁금하신 것들을 모았습니다.</p>
      </div>

      <div class="faq__list" data-accordion>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a1" id="faq-q1">광고 계정이 없어도 시작할 수 있나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a1" role="region" aria-labelledby="faq-q1"><div><p>가능합니다. Google Ads, LinkedIn Campaign Manager, Meta Business Manager 계정 신규 생성부터 픽셀·전환 추적 설치까지 초기 셋업 전 과정을 지원합니다. 기존 계정이 있는 경우 계정 접근 권한을 공유해 주시면 현황 진단 후 시작합니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a2" id="faq-q2">광고비와 운영 수수료는 어떻게 구분되나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a2" role="region" aria-labelledby="faq-q2"><div><p>광고비(미디어 비용)는 각 플랫폼에 직접 지불하며 Glofind는 운영·최적화에 대한 별도 수수료를 청구합니다. 광고비 예산과 수수료 구조는 초기 상담 시 명확히 안내드립니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a3" id="faq-q3">B2B 글로벌 광고에서 어떤 채널이 가장 효과적인가요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a3" role="region" aria-labelledby="faq-q3"><div><p>업종·타깃·예산에 따라 다르지만, B2B에서는 LinkedIn(직책 기반 타겟팅)과 Google Search(구매 의도 키워드)의 조합이 가장 안정적인 리드를 만들어냅니다. Meta는 리타겟팅과 상위 퍼널 인지도에 효과적입니다. 초기 상담 시 업종에 맞는 채널 우선순위를 제안드립니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a4" id="faq-q4">광고 소재(비주얼·카피)는 누가 제작하나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a4" role="region" aria-labelledby="faq-q4"><div><p>Glofind가 광고 소재 제작을 포함해 운영합니다. 브랜드 가이드라인을 공유해 주시면 헤드라인·광고 카피·비주얼 초안을 제작하고 승인 후 배포합니다. A/B 테스트를 위한 2~3개 버전을 기본 제공합니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a5" id="faq-q5">성과는 어떻게 측정하고 보고받나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a5" role="region" aria-labelledby="faq-q5"><div><p>클릭수·전환수·CPL(리드당 비용)·ROAS·리드 품질(MQL/SQL 비율)을 측정합니다. 실시간 대시보드를 공유하며 월 1회 심층 성과 리포트를 제공합니다. 이상 신호(CTR 급락, CPL 급등) 발생 시 신속하게 대응합니다.</p></div></div>
        </div>

      </div>

    </div>
  </div>
</section>


<section class="cta is-dark" aria-labelledby="cta-heading">
  <div class="container">
    <div class="cta__grid">
      <div>
        <h2 class="t-h2 m-split" id="cta-heading">리드 비용을 낮추고 파이프라인을 채웁니다.</h2>
        <p class="reveal">광고 계정 진단 · 캠페인 개선 리포트 · B2B 개선사례(CPL) 보유</p>
      </div>
      <div class="cta__actions reveal-right">
        <a href="/#contact" class="btn btn--solid">전략 세션 신청 →</a>
      </div>
    </div>
  </div>
</section>

</main>
<?php layout_foot($page); ?>
