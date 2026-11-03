<?php
$page = [
    'current' => 'about',
    'contact' => '#contact',
    'meta' => <<<'META'
  <title>About — Glofind | 글로벌 B2B 마케팅 파트너</title>
  <meta name="description" content="Glofind는 B2B 기업의 해외 시장 진입과 성장을 설계하는 글로벌 마케팅 파트너입니다. Find. Enter. Grow.">
  <meta property="og:title" content="About — Glofind">
  <meta property="og:description" content="Glofind는 B2B 기업의 해외 시장 진입과 성장을 설계하는 글로벌 마케팅 파트너입니다. Find. Enter. Grow.">
  <meta property="og:url" content="https://glo-find.com/about/">
  <meta property="og:type" content="website">
  <link rel="canonical" href="https://glo-find.com/about/">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://glo-find.com/" },
      { "@type": "ListItem", "position": 2, "name": "About", "item": "https://glo-find.com/about/" }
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
      <span aria-current="page">About</span>
    </nav>
    <div class="page-hero__grid">
      <div>
        <p class="label reveal">Global B2B Marketing Agency</p>
        <h1 class="t-display-2 m-split" id="page-h1">
          제품력이 있는 기업이<br>
          발견되고,<br>선택되기까지<em>.</em>
        </h1>
      </div>
      <div>
        <p class="t-lead reveal">제품력은 이미 있습니다. 해외에서 발견되는 일이 남았습니다. 시장 선정과 메시지 설계부터 채널 운영·광고·검색 최적화까지, 글로파인드가 직접 실행합니다.</p>
        <div class="page-hero__actions reveal">
          <a href="/services/" class="btn btn--solid">서비스 보기 →</a>
          <a href="/cases/" class="btn btn--line">성공사례 보기</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="pain" id="challenges" aria-labelledby="challenges-heading" data-spot>
  <div class="container">
    <div class="pain__grid">
      <div class="pain__intro">
        <p class="label reveal">Common Challenges</p>
        <h2 class="t-h2 m-split" id="challenges-heading">접점 다음이<br>비어 있습니다</h2>
        <p class="t-lead reveal">전시회 · 대리점 · 영문 사이트까지 갖춰도, 바이어가 돌아와 검토할 자리가 비어 있으면 후보에 오르지 못합니다. 해외 진입이 막히는 지점은 대체로 이 세 곳입니다.</p>
      </div>
      <div class="pain__rows">
        <article class="pain__row reveal" data-spot-item>
          <p class="pain__row-num" aria-hidden="true">01</p>
          <div>
            <h3>전시회에서 받은 명함이,<br>그 다음으로 이어지지 않습니다</h3>
            <p>접점은 만들었지만 바이어가 돌아와 검토할 자산(영문 사이트 · 콘텐츠 · 레퍼런스)이 없습니다.</p>
            <a href="/services/media/" class="arrow">브랜드 미디어 운영 자세히 보기
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
            </a>
          </div>
        </article>

        <article class="pain__row reveal" data-spot-item>
          <p class="pain__row-num" aria-hidden="true">02</p>
          <div>
            <h3>바이어가 우리 회사를 검색했을 때,<br>나오는 게 없습니다</h3>
            <p>구글에도 ChatGPT 답변에도 후보로 오르지 못하면 비교 테이블에 아예 들어가지 못합니다.</p>
            <a href="/services/seo-geo-aeo/" class="arrow">SEO · GEO · AEO 자세히 보기
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
            </a>
          </div>
        </article>

        <article class="pain__row reveal" data-spot-item>
          <p class="pain__row-num" aria-hidden="true">03</p>
          <div>
            <h3>팔리고는 있는데,<br>브랜드는 남지 않습니다</h3>
            <p>유통에만 의존하면 고객 데이터도 브랜드 인지도 우리 쪽에 쌓이지 않습니다.</p>
            <a href="/services/gtm/" class="arrow">해외 진출 전략 자세히 보기
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
            </a>
          </div>
        </article>

      </div>
    </div>
  </div>
</section>

<section class="mission" aria-labelledby="mission-heading">
  <div class="container">
    <div class="mission__grid">

      <div>
        <p class="label reveal">Our Mission</p>
        <p class="mission__sub reveal">제품력은 있습니다. 이제 발견되고 선택되는 구조가 필요합니다.</p>
        <h2 class="mission__main m-split" id="mission-heading">좋은 제품이 해외에서<br>발견되고 선택되도록,<br>글로파인드가 함께합니다.</h2>
        <p class="mission__body reveal">전략 없는 실행, 실행 없는 전략 — 이 두 가지 실패를 동시에 방지하는 전략 기반 실행 파트너입니다.</p>
      </div>

      <div class="reveal-right">
        <figure class="mission__figure reveal-media">
          <img src="/assets/images/gen/why-strategy.webp" alt="시장 리포트를 함께 검토하는 전략 회의" width="2000" height="1143" loading="lazy" decoding="async">
        </figure>
        <div class="mission__stats">
          <div><b><span data-count="65" data-suffix="+">65+</span></b><span>B2B 브랜드</span></div>
          <div><b><span data-count="11" data-suffix="+">11+</span></b><span>업종</span></div>
          <div><b><span data-count="500" data-suffix="%+">500%+</span></b><span>최대 오가닉 트래픽</span></div>
          <div><b><span data-count="3" data-suffix="년+">3년+</span></b><span>장기 파트너십 다수</span></div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="feg" aria-labelledby="feg-heading">
  <div class="container">
    <div class="feg__head">
      <div>
        <p class="label reveal">Our Approach</p>
        <h2 class="t-h2 m-split" id="feg-heading">Find. Enter. Grow.</h2>
      </div>
      <p class="reveal-right">글로파인드의 세 단어에 모든 서비스 철학이 담겨 있습니다.</p>
    </div>

    <div class="feg__grid">
      <article class="feg__item reveal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <b>Find</b>
        <h3>시장을 발견합니다</h3>
        <p>어느 시장에, 누구에게 먼저 진입할지를 데이터와 전략으로 정의합니다. 거시·미시 시장 분석, 경쟁사 포지셔닝, ICP(이상 고객 프로파일) 설계까지 — 방향이 없으면 실행도 없습니다.</p>
      </article>
      <article class="feg__item reveal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2L11 13"/><path d="M22 2L15 22l-4-9-9-4 20-7z"/></svg>
        <b>Enter</b>
        <h3>시장에 진입합니다</h3>
        <p>해외 진출 전략을 바탕으로 브랜드 현지화, 채널 론칭, 광고 집행, 인플루언서 캠페인까지 실행합니다. 전략을 짠 팀이 실행까지 완결하기 때문에 간극이 없습니다.</p>
      </article>
      <article class="feg__item reveal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
        <b>Grow</b>
        <h3>지속 성장합니다</h3>
        <p>리드 확보 이후에도 퍼포먼스를 지속 최적화하고, SEO·GEO·AEO로 인바운드 구조를 쌓아 장기 성장 기반을 만듭니다. 매주 성과 리포트로 데이터를 공유합니다.</p>
      </article>
    </div>
  </div>
</section>

<section class="history" aria-labelledby="history-heading">
  <div class="container">
    <div class="history__head">
      <p class="label reveal">Our History</p>
      <h2 class="t-h2 m-split" id="history-heading">2015년부터 쌓아온<br>실행의 기록</h2>
    </div>
    <ol class="history__list">
      <li class="history__item reveal">
        <div class="history__year">2015<small>Founded</small></div>
        <div>
          <h3>기홍파트너스 설립</h3>
          <p>국내 제조·B2B 기업의 마케팅 실행 파트너로 출발했습니다.</p>
        </div>
      </li>
      <li class="history__item reveal">
        <div class="history__year">2020<small>Incorporated</small></div>
        <div>
          <h3>(주)GH기획 법인 전환</h3>
          <p>전략 기획과 실행 운영을 한 조직으로 묶는 구조를 갖췄습니다.</p>
        </div>
      </li>
      <li class="history__item reveal">
        <div class="history__year">2026<small>Glofind</small></div>
        <div>
          <h3>글로파인드 출범</h3>
          <p>B2B 기업의 해외 시장 진입과 성장을 설계하는 글로벌 마케팅 파트너로 확장했습니다.</p>
        </div>
      </li>
    </ol>
  </div>
</section>

<section class="values" aria-labelledby="values-heading">
  <div class="container">
    <div class="values__head">
      <p class="label reveal">Core Values</p>
      <h2 class="t-h2 m-split" id="values-heading">글로파인드의<br>핵심 가치 체계</h2>
    </div>

    <div class="values__grid">
      <article class="value">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <b>Discovery</b>
        <p>올바른 시장과 고객을 찾습니다. 시장 선정, 타깃 고객 정의, ICP 설계.</p>
      </article>
      <article class="value">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
        <b>Strategy</b>
        <p>성장을 위한 방향을 설계합니다. 메시지 설계, 포지셔닝, 채널 전략.</p>
      </article>
      <article class="value">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
        <b>One Source, Any Market</b>
        <p>촬영 소재와 AI 제작으로 어느 시장이든 즉시 대응합니다. 소스가 적어도 시작할 수 있습니다.</p>
      </article>
      <article class="value">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
        <b>Integrated Execution</b>
        <p>통합마케팅으로 실행합니다. 콘텐츠·검색·광고·채널 운영 통합.</p>
      </article>
      <article class="value">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
        <b>Lead Growth</b>
        <p>리드 확보로 연결합니다. 문의·리드·비즈니스 기회 전환 설계.</p>
      </article>
    </div>
  </div>
</section>

<section class="targets" aria-labelledby="targets-heading">
  <div class="container">
    <div class="targets__grid">

      <div class="targets__intro">
        <p class="label reveal">Who We Serve</p>
        <h2 class="t-h2 m-split" id="targets-heading">글로파인드가 함께하는<br>파트너 기업</h2>
      </div>

      <div class="targets__list">
        <article class="target reveal">
          <p class="target__num" aria-hidden="true">01</p>
          <div>
            <h3>B2B 제조기업</h3>
            <p class="target__msg">"제품력은 있습니다. 이제 발견되고 선택되는 구조가 필요합니다."</p>
            <p>국내 검증된 제품 보유, 전시회 경험 있음. 해외 바이어·파트너 발굴과 지속적 리드 확보가 필요한 기업.</p>
          </div>
        </article>
        <article class="target reveal">
          <p class="target__num" aria-hidden="true">02</p>
          <div>
            <h3>B2B SaaS / IT 솔루션</h3>
            <p class="target__msg">"기능 설명을 넘어, 해외 고객이 선택할 이유를 설계합니다."</p>
            <p>해외 진출 과제를 담당하지만 내부 전략·실행 인력이 부족한 기업. 명확한 해외 ICP와 글로벌 메시지가 필요.</p>
          </div>
        </article>
        <article class="target reveal">
          <p class="target__num" aria-hidden="true">03</p>
          <div>
            <h3>해외마케팅 성과 부족 기업</h3>
            <p class="target__msg">"노출은 있지만 리드가 없다면, 타깃·메시지·채널 구조를 다시 봐야 합니다."</p>
            <p>광고·콘텐츠·전시회를 이미 시도했지만 성과가 부족한 기업. 마케팅 구조 진단과 재정렬이 필요.</p>
          </div>
        </article>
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
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a1" id="faq-q1">계약 기간과 최소 운영 기간이 어떻게 되나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a1" role="region" aria-labelledby="faq-q1"><div><p>기본 계약은 <strong>3개월 단위</strong>로 시작하며, 프로젝트 성격에 따라 월 단위 계약도 가능합니다. 글로벌 마케팅은 브랜드 현지화와 채널 구축에 초기 시간이 필요하므로, 실질적인 성과 확인을 위해 최소 3개월 운영을 권장합니다.</p></div></div>
        </div>
        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a2" id="faq-q2">성과가 언제부터 나타나기 시작하나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a2" role="region" aria-labelledby="faq-q2"><div><p>채널과 전략에 따라 다르지만, 일반적으로 <strong>퍼포먼스 광고는 4–6주</strong> 이내에 초기 데이터가 나오고, <strong>SEO·GEO는 2–3개월</strong>부터 지속적인 트래픽 성장이 시작됩니다. 킥오프 전 설정한 KPI 기준으로 격주 보고서를 제공합니다.</p></div></div>
        </div>
        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a3" id="faq-q3">어떤 국가와 언어를 타깃으로 할 수 있나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a3" role="region" aria-labelledby="faq-q3"><div><p>현재 <strong>미국·유럽·동남아·일본·중동</strong> 등 12개국 이상에서 운영 경험이 있습니다. 영어 기본, 현지어 콘텐츠는 네이티브 파트너 네트워크를 통해 제작합니다. 타깃 시장에 맞는 최적 채널 믹스를 진출 전략 단계에서 함께 수립합니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a9" id="faq-q9">상담에 비용이 발생하나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a9" role="region" aria-labelledby="faq-q9"><div><p>초기 상담과 현황 진단은 비용 없이 진행하며, 제안서 단계부터 범위에 따라 견적을 안내드립니다.</p></div></div>
        </div>

      </div>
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
        <a href="#contact" class="btn btn--solid">전략 세션 신청 →</a>
      </div>
    </div>
  </div>
</section>

<section class="contact" id="contact" aria-labelledby="contact-heading">
  <div class="container">
    <div class="contact__grid">

      <div>
        <p class="label reveal">Contact Us</p>
        <h2 class="t-h2 m-split" id="contact-heading">글로벌 진출,<br>함께 설계합니다</h2>
        <p class="contact__sub reveal">귀사의 업종, 타겟 시장, 현재 상황을 알려주세요. 글로파인드 전략팀이 직접 검토하고 연락드립니다.</p>

        <div class="contact__info reveal">
          <div>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <a href="mailto:hetos@glo-find.com">hetos@glo-find.com</a>
          </div>
          <div>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span>평일 09:00 — 18:00 KST</span>
          </div>
        </div>

        <div class="contact__promise reveal" aria-label="서비스 약속">
          <span>초기 상담 무료</span>
          <span>빠른 전략 방향 제안</span>
          <span>NDA 체결 가능</span>
        </div>
      </div>

      <div class="contact__panel reveal-right">
        <form id="contact-form" novalidate aria-label="상담 신청 폼">
          <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="hp">

          <div class="form-row">
            <div class="field">
              <label for="company">회사명<i aria-hidden="true">*</i></label>
              <input type="text" id="company" name="company" placeholder="글로파인드" required autocomplete="organization">
              <span class="err" role="alert">회사명을 입력해주세요.</span>
            </div>
            <div class="field">
              <label for="contact-name">담당자 성함<i aria-hidden="true">*</i></label>
              <input type="text" id="contact-name" name="name" placeholder="홍길동" required autocomplete="name">
              <span class="err" role="alert">성함을 입력해주세요.</span>
            </div>
          </div>

          <div class="form-row">
            <div class="field">
              <label for="contact-email">업무 이메일<i aria-hidden="true">*</i></label>
              <input type="email" id="contact-email" name="email" placeholder="name@company.com" required autocomplete="work email">
              <span class="err" role="alert">올바른 이메일을 입력해주세요.</span>
            </div>
            <div class="field">
              <label for="phone">연락처</label>
              <input type="tel" id="phone" name="phone" placeholder="010-0000-0000" autocomplete="tel">
              <span class="err" role="alert"></span>
            </div>
          </div>

          <div class="field">
            <label for="service">관심 서비스<i aria-hidden="true">*</i></label>
            <select id="service" name="service" required>
              <option value="" disabled selected>서비스를 선택해주세요</option>
              <option value="gtm">해외 진출 전략 수립</option>
              <option value="media">브랜드 미디어 운영</option>
              <option value="influencer">인플루언서 캠페인</option>
              <option value="ads">디지털 광고 운영</option>
              <option value="seo">검색 · AI 최적화</option>
              <option value="bundle">복합 서비스</option>
            </select>
            <span class="err" role="alert">서비스를 선택해주세요.</span>
          </div>

          <div class="field">
            <label for="message">문의 내용<i aria-hidden="true">*</i></label>
            <textarea id="message" name="message" placeholder="귀사의 현황과 해외 진출 목표를 자유롭게 알려주세요." required rows="4"></textarea>
            <span class="err" role="alert">문의 내용을 입력해주세요.</span>
          </div>

          <div class="field field--consent">
            <label class="consent" for="consent">
              <input type="checkbox" id="consent" name="consent" required>
              <span>개인정보 수집·이용에 동의합니다. <a href="/privacy/" target="_blank" rel="noopener">개인정보처리방침 보기</a></span>
            </label>
            <span class="err" role="alert">개인정보 수집·이용에 동의해주세요.</span>
          </div>

          <button type="submit" class="btn btn--solid btn--full">상담 신청하기 →</button>
          <p class="form-note">전략 상담은 비용 없이 진행됩니다.</p>
        </form>

        <div class="form-done" id="form-done" role="alert" aria-live="polite">
          <b>✓ 상담 신청이 완료되었습니다.</b>
          담당자가 빠르게 연락드리겠습니다.
        </div>
      </div>

    </div>
  </div>
</section>

</main>
<?php layout_foot($page); ?>
