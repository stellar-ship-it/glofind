<?php
$page = [
    'current' => 'home',
    'contact' => '#contact',
    'meta' => <<<'META'
  <title>글로파인드 | 수출기업의 B2B 해외 마케팅</title>
  <meta name="description" content="수출기업의 해외 마케팅. 해외 진출 전략, SEO·GEO·AEO, 브랜드 미디어 운영, 퍼포먼스 광고까지 전 과정을 수행합니다.">
  <meta name="naver-site-verification" content="68382e50f0da6acf2f28cc353c6b7da7e365a113">
  <meta property="og:title" content="글로파인드 | 수출기업의 B2B 해외 마케팅">
  <meta property="og:description" content="B2B 기업의 해외 시장 진입과 성장을 설계하는 글로벌 마케팅 파트너. 해외 진출 전략부터 SEO·GEO·AI 최적화까지.">
  <meta property="og:image" content="https://glo-find.com/assets/images/og-home.jpg">
  <meta property="og:url" content="https://glo-find.com/">
  <meta property="og:type" content="website">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="canonical" href="https://glo-find.com/">


  <link rel="preload" as="image" href="/assets/images/v2/hero-3d-poster.webp" fetchpriority="high">
META,
];
require __DIR__ . '/inc/layout.php';
layout_head($page);
?>
<main id="main">

<section class="hero tmask" id="hero" data-tmask aria-labelledby="hero-heading">
  <div class="tmask__pin">
  <div class="hero__stage" aria-hidden="true">
    <div class="topo topo--photo" id="topo">
      <div class="topo__layer topo__layer--1">
        <img src="/assets/images/v2/hero-3d-poster.webp" alt="" width="1600" height="900" fetchpriority="high" decoding="async">
        <video class="hero__video" autoplay muted loop playsinline preload="auto" poster="/assets/images/v2/hero-3d-poster.webp" aria-hidden="true"><source src="/assets/images/v2/hero-3d.mp4" type="video/mp4"></video>
      </div>
      <div class="topo__layer topo__layer--2"><img src="/assets/images/v2/city-night.webp" alt="" width="2000" height="1116" decoding="async"></div>
      <div class="topo__layer topo__layer--3"><img src="/assets/images/v2/dashboard.webp" alt="" width="2000" height="1116" decoding="async"></div>
      <div class="topo__contours"></div>
    </div>
  </div>

    <svg class="tmask__svg" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
      <defs>
        <mask id="tmask-m" maskUnits="userSpaceOnUse" x="0" y="0" width="1440" height="900">
          <rect width="1440" height="900" fill="#fff"/>
          <text class="tmask__t tmask__t--d" x="720" y="450" text-anchor="middle" dominant-baseline="central" fill="#000">Find. Enter. Grow.</text>
          <text class="tmask__t tmask__t--m" x="720" y="450" text-anchor="middle" dominant-baseline="central" fill="#000"><tspan x="720" dy="-1.05em">Find.</tspan><tspan x="720" dy="1.05em">Enter.</tspan><tspan x="720" dy="1.05em">Grow.</tspan></text>
        </mask>
      </defs>
      <rect class="tmask__cover" width="1440" height="900" fill="#10141B" mask="url(#tmask-m)"/>
      <text class="tmask__t tmask__white tmask__t--d" x="720" y="450" text-anchor="middle" dominant-baseline="central" fill="#fff">Find. Enter. Grow.</text>
      <text class="tmask__t tmask__white tmask__t--m" x="720" y="450" text-anchor="middle" dominant-baseline="central" fill="#fff"><tspan x="720" dy="-1.05em">Find.</tspan><tspan x="720" dy="1.05em">Enter.</tspan><tspan x="720" dy="1.05em">Grow.</tspan></text>
    </svg>
  <div class="hero__inner tmask__content">
    <div class="container">
      <p class="label hero__label" data-num="01">Global B2B Marketing Agency</p>

      <div class="hero__grid">
        <h1 class="t-display hero__title" id="hero-heading">
          <span class="hero__line">해외 마케팅,<br>전략부터 실행까지<em>.</em></span>
        </h1>
        <div class="hero__pitch">
          <div>
            <p class="t-lead">한국의 제품이 해외 시장에서<br>발견되고, 검토되고, 선택되도록<br>끝까지 실행하겠습니다.</p>
          </div>
        </div>
      </div>
    </div>

  </div>
  </div>
</section>

<section class="pain" id="services" aria-labelledby="services-heading" data-spot>
  <div class="container">
    <div class="pain__grid">
      <div class="pain__intro">
        <p class="label reveal" data-num="02">Business</p>
        <h2 class="t-h2 m-split" id="services-heading">우리가<br>하는 일</h2>
        <p class="t-lead reveal">글로파인드는 수출기업의 해외 마케팅을 전략부터 실행까지 책임지는 B2B 마케팅 에이전시입니다.</p>
      </div>
      <div class="pain__rows">
        <article class="pain__row reveal" data-spot-item>
          <p class="pain__row-num" aria-hidden="true">01</p>
          <div>
            <h3>해외 진출 전략 수립</h3>
            <p>진입할 시장과 고객, 메시지와 채널을 진입 전에 확정합니다.</p>
            <a href="/services/gtm/" class="arrow">자세히 보기
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
            </a>
          </div>
        </article>

        <article class="pain__row reveal" data-spot-item>
          <p class="pain__row-num" aria-hidden="true">02</p>
          <div>
            <h3>SEO · GEO · AEO</h3>
            <p>바이어가 검색할 때, AI가 답할 때 후보에 오르게 만듭니다.</p>
            <a href="/services/seo-geo-aeo/" class="arrow">자세히 보기
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
            </a>
          </div>
        </article>

        <article class="pain__row reveal" data-spot-item>
          <p class="pain__row-num" aria-hidden="true">03</p>
          <div>
            <h3>브랜드 미디어 운영</h3>
            <p>영문 채널과 콘텐츠로, 바이어가 돌아와 검토할 자산을 쌓습니다.</p>
            <a href="/services/media/" class="arrow">자세히 보기
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
            </a>
          </div>
        </article>

        <article class="pain__row reveal" data-spot-item>
          <p class="pain__row-num" aria-hidden="true">04</p>
          <div>
            <h3>퍼포먼스 광고</h3>
            <p>B2B 바이어 기준으로 타겟과 소재를 나눠 테스트하고 집행합니다.</p>
            <a href="/services/ads/" class="arrow">자세히 보기
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
            </a>
          </div>
        </article>

        <article class="pain__row reveal" data-spot-item>
          <p class="pain__row-num" aria-hidden="true">05</p>
          <div>
            <h3>인플루언서 캠페인</h3>
            <p>현지 신뢰 접점을 통해 브랜드 인지를 넓힙니다.</p>
            <a href="/services/influencer/" class="arrow">자세히 보기
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
            </a>
          </div>
        </article>

        <article class="pain__row reveal" data-spot-item>
          <p class="pain__row-num" aria-hidden="true">06</p>
          <div>
            <h3>다국어 홈페이지 제작</h3>
            <p>사전질의서로 기획부터 함께 잡고, 바이어가 처음 여는 화면을 반응형으로 만듭니다.</p>
            <a href="/services/website/" class="arrow">자세히 보기
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
            </a>
          </div>
        </article>

      </div>
    </div>
  </div>
</section>



<section class="process is-dark" id="approach" data-open aria-labelledby="approach-heading">
  <div class="container">

    <div class="process__head">
      <div>
        <p class="label reveal" data-num="03">Approach</p>
        <h2 class="t-h2 m-split" id="approach-heading">진단에서 측정까지</h2>
      </div>
      <p class="reveal-right process__lead">해외 진입이 막히는 지점은 대체로 세 곳입니다. 전시회·대리점으로 만든 접점 다음이 비어 있거나, 검색과 AI 답변에서 후보에 오르지 못하거나, 유통에만 의존해 브랜드가 남지 않는 경우입니다. 글로파인드는 진단으로 열고 측정으로 닫습니다. 각 단계의 판단 근거는 문서로 남습니다.</p>
    </div>

    <div class="stack" data-stack>
      <article class="step" style="--i:0">
        <div class="step__body">
          <h3>진단</h3>
          <h4>현재 해외 접점 · 검색 노출 ·<br>콘텐츠 자산을 점검합니다</h4>
        </div>
        <div class="step__media" aria-hidden="true"><span class="step__big">01</span></div>
      </article>

      <article class="step" style="--i:1">
        <div class="step__body">
          <h3>전략</h3>
          <h4>시장 · 고객 정의 · 포지셔닝 ·<br>채널 우선순위를 확정합니다</h4>
        </div>
        <div class="step__media" aria-hidden="true"><span class="step__big">02</span></div>
      </article>

      <article class="step" style="--i:2">
        <div class="step__body">
          <h3>실행</h3>
          <h4>영문 콘텐츠, 검색 최적화,<br>채널 운영을 집행합니다</h4>
        </div>
        <div class="step__media" aria-hidden="true"><span class="step__big">03</span></div>
      </article>

      <article class="step" style="--i:3">
        <div class="step__body">
          <h3>측정</h3>
          <h4>리드 · 파이프라인 기준으로<br>판단 근거를 남깁니다</h4>
        </div>
        <div class="step__media" aria-hidden="true"><span class="step__big">04</span></div>
      </article>

    </div>
  </div>
</section>


<section class="stats is-dark stats--bg" id="scope" aria-labelledby="scope-heading">
  <video class="stats__bg" muted loop playsinline preload="none" poster="/assets/images/v2/map-3d-poster.webp" data-src="/assets/images/v2/map-3d.mp4" aria-hidden="true"></video>
  <div class="container">
    <div class="stats__head">
      <div>
        <p class="label reveal" data-num="04">Where we work</p>
        <h2 class="t-h2 m-split" id="scope-heading">활동 범위</h2>
      </div>
    </div>
    <div class="stats__grid4 reveal" aria-label="활동 지표">
      <div class="stat"><b><span data-count="65">0</span><i>+</i></b><span>B2B 브랜드</span></div>
      <div class="stat"><b><span data-count="11">0</span><i>+</i></b><span>업종</span></div>
      <div class="stat"><b><span data-count="500">0</span><i>%+</i></b><span>최대 오가닉 트래픽</span></div>
      <div class="stat"><b><span data-count="3">0</span><i>년+</i></b><span>장기 파트너십 다수</span></div>
    </div>
    <div class="scope reveal">
      <div class="scope__row"><span class="scope__k">Regions</span><p class="scope__v">미국<i>·</i>유럽<i>·</i>동남아<i>·</i>일본<i>·</i>중동</p></div>
      <div class="scope__row"><span class="scope__k">Scope</span><p class="scope__v">전략 수립<i>·</i>검색 최적화<i>·</i>채널 운영<i>·</i>광고 집행</p></div>
    </div>
  </div>
</section>


<section class="cases" id="cases" aria-labelledby="cases-heading">
  <div class="container">

    <div class="cases__head">
      <div>
        <p class="label reveal" data-num="05">Cases</p>
        <h2 class="t-h2 m-split" id="cases-heading">대표 사례</h2>
      </div>
      <a href="/cases/" class="arrow reveal-right">전체 사례 보기
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
      </a>
    </div>

    <article class="case-feature reveal" id="case-healthcare">
      <a href="/cases/#case-healthcare" class="case-feature__media reveal-media duo" data-open tabindex="-1" aria-hidden="true">
        <img src="/assets/images/v2/case-buyer.webp" alt="" loading="lazy" width="1600" height="1200" decoding="async">
        <span class="case-feature__badge">대표 사례</span>
      </a>
      <div class="case-feature__body">
        <p class="case-row__meta"><span class="tag tag--cyan">헬스케어 · 의료기기 제조</span><span class="tag">브랜드 미디어 운영 · 해외 진출 전략 · 인플루언서</span></p>
        <h3>해외 바이어 접점 0에서,<br>3개월 만에 신규 바이어 문의 45건</h3>
        <p>글로벌 SNS 채널이 없던 B2B 의료기기 제조사입니다. Instagram · YouTube 글로벌 채널을 새로 열고, 제품 원소스 비주얼을 북미·유럽 시장에 맞춘 릴스로 제작·운영했습니다.</p>
        <div class="case-feature__metrics">
          <div><b>45<i>건</i></b><span>신규 해외 바이어 문의 (MQL)</span></div>
          <div><b>3<i>개월</i></b><span>채널 개설 후 성과 도달</span></div>
          <div><b>8.8<i>만</i></b><span>단일 릴스 최대 인게이지먼트</span></div>
        </div>
        <a href="/cases/#case-healthcare" class="arrow">사례 자세히 보기
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
        </a>
      </div>
    </article>

    <div class="case-grid">

      <article class="case-card reveal">
        <a href="/cases/#case-foodwaste" class="case-card__media reveal-media duo" tabindex="-1" aria-hidden="true"><img src="/assets/images/v2/dashboard.webp" alt="" loading="lazy" width="1600" height="1000" decoding="async"></a>
        <div class="case-card__body">
          <p class="case-row__meta"><span class="tag tag--cyan">환경설비 제조</span><span class="tag">SEO · GEO · AEO</span></p>
          <h3>음식물처리기 제조기업 — 6개월 만에 오가닉 트래픽 5배, ChatGPT 인용 시작</h3>
          <div class="case-card__foot">
            <div class="case-card__metrics"><b>500<i>%+</i></b><span>오가닉 트래픽</span><b>6<i>개월</i></b><span>AI 검색 인용 시작</span></div>
            <a href="/cases/#case-foodwaste" class="arrow">상세 보기
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
            </a>
          </div>
        </div>
      </article>

      <article class="case-card reveal">
        <a href="/cases/#case-appliance" class="case-card__media reveal-media duo" tabindex="-1" aria-hidden="true"><img src="/assets/images/gen/case-tech.webp" alt="" loading="lazy" width="1600" height="1000" decoding="async"></a>
        <div class="case-card__body">
          <p class="case-row__meta"><span class="tag tag--cyan">가전</span><span class="tag">퍼포먼스 광고</span></p>
          <h3>가전 브랜드 — ROAS 150%→508%, 매출 176% 증가와 첫 수출 실적</h3>
          <div class="case-card__foot">
            <div class="case-card__metrics"><b>508<i>%</i></b><span>ROAS</span><b>+176<i>%</i></b><span>매출 증가</span></div>
            <a href="/cases/#case-appliance" class="arrow">상세 보기
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
            </a>
          </div>
        </div>
      </article>

      <article class="case-card reveal">
        <a href="/cases/#case-robot" class="case-card__media reveal-media duo" tabindex="-1" aria-hidden="true"><img src="/assets/images/v2/cap-03-search.webp" alt="" loading="lazy" width="1600" height="1000" decoding="async"></a>
        <div class="case-card__body">
          <p class="case-row__meta"><span class="tag tag--cyan">로봇 · 의료기기 제조</span><span class="tag">해외 진출 전략 · SEO · GEO</span></p>
          <h3>의료용 로봇 제조기업 — 타깃국가 검색 노출 292%, SQL 300% 이상 증가</h3>
          <div class="case-card__foot">
            <div class="case-card__metrics"><b>300<i>%+</i></b><span>SQL 증가</span><b>292<i>%</i></b><span>검색 노출</span></div>
            <a href="/cases/#case-robot" class="arrow">상세 보기
              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
            </a>
          </div>
        </div>
      </article>

    </div>
  </div>
</section>

<section class="ins" id="insights" aria-labelledby="ins-heading">
  <div class="container">
    <div class="ins__head">
      <div>
        <p class="label reveal" data-num="06">Insights</p>
        <h2 class="t-h2 m-split" id="ins-heading">글로벌 B2B 마케팅 인사이트</h2>
      </div>
      <a href="/insights/" class="arrow reveal">전체 인사이트 보기
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
      </a>
    </div>
    <div class="ins__grid">
      <article class="ins__card reveal">
        <p class="ins__cat">SEO · AI 검색</p>
        <h3><a href="/insights/geo-complete-guide-2026/">2026 GEO 완전 가이드 — AI가 브랜드를 추천하게 만드는 7가지 전략</a></h3>
        <p>검색 결과가 아니라 AI 답변에서 후보에 오르려면 무엇을 갖춰야 하는지 정리했습니다.</p>
        <a href="/insights/geo-complete-guide-2026/" class="arrow">읽기
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
        </a>
      </article>
      <article class="ins__card reveal">
        <p class="ins__cat">해외 진출 전략</p>
        <h3><a href="/insights/market-selection-framework/">해외 시장 선정 5단계 프레임워크 — 감이 아니라 점수로 정하는 법</a></h3>
        <p>시장 매력도와 진입 난이도 2축을 점수화해 숏리스트를 고르는 절차입니다.</p>
        <a href="/insights/market-selection-framework/" class="arrow">읽기
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
        </a>
      </article>
      <article class="ins__card reveal">
        <p class="ins__cat">퍼포먼스 광고</p>
        <h3><a href="/insights/b2b-ads-lead-quality/">클릭은 나오는데 문의가 없는 이유 — B2B 해외 광고 타겟·퍼널 진단</a></h3>
        <p>타겟 · 랜딩 · 전환 문턱 세 갈래로 원인을 나누고 무엇부터 고칠지 정리했습니다.</p>
        <a href="/insights/b2b-ads-lead-quality/" class="arrow">읽기
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
        </a>
      </article>
    </div>
  </div>
</section>



<section class="contact" id="contact" aria-labelledby="contact-heading">
  <div class="container">
    <div class="contact__grid">

      <div>
        <p class="label reveal" data-num="07">Contact</p>
        <h2 class="t-h2 m-split" id="contact-heading">프로젝트 문의</h2>
        <p class="contact__sub reveal">현재 상황을 공유해 주시면, 진단 후 제안드립니다.</p>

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

        <div class="contact__steps reveal">
          <h3>진행 순서</h3>
          <div><b aria-hidden="true">01</b><p><strong>1영업일 내</strong> 담당 전략가 이메일 도착</p></div>
          <div><b aria-hidden="true">02</b><p>귀사 업종·시장 맞춤 <strong>현황 진단 체크리스트</strong> 공유</p></div>
          <div><b aria-hidden="true">03</b><p><strong>30분 전략 세션</strong> 일정 조율</p></div>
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
              <option value="seo">SEO · GEO · AEO</option>
              <option value="media">브랜드 미디어 운영</option>
              <option value="ads">퍼포먼스 광고</option>
              <option value="influencer">인플루언서 캠페인</option>
              <option value="bundle">복합 서비스</option>
            </select>
            <span class="err" role="alert">서비스를 선택해주세요.</span>
          </div>

          <div class="field">
            <label for="country">진출 희망 국가/지역</label>
            <input type="text" id="country" name="country" placeholder="미국, 동남아, 유럽 등">
            <span class="err" role="alert"></span>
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

          <button type="submit" class="btn btn--solid btn--full"><span class="btn__label" data-label="문의 보내기">문의 보내기</span><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg></button>
          <p class="form-note">1영업일 내 담당자가 회신드립니다.</p>
        </form>

        <div class="form-done" id="form-done" role="alert" aria-live="polite">
          <b>상담 신청이 완료되었습니다.</b>
          담당자가 빠르게 연락드리겠습니다.
        </div>
      </div>

    </div>
  </div>
</section>

</main>
<?php layout_foot($page); ?>
