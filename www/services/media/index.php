<?php
$page = [
    'current' => 'services',
    'service' => '브랜드 미디어 운영',
    'css_end' => ['css/pages/services.css'],
    'meta' => <<<'META'
  <title>브랜드 미디어 운영 — One Source, Any Market | Glofind</title>
  <meta name="description" content="촬영 사진과 AI 제작을 결합해 북미·동남아·유럽 각 시장 맞춤 비주얼을 만듭니다. 소스가 적어도 시작할 수 있고, 월정기 브랜드 미디어 운영으로 글로벌 인지도를 키웁니다.">
  <meta property="og:title" content="브랜드 미디어 운영 — Glofind">
  <meta property="og:description" content="촬영 사진과 AI 제작을 결합해 북미·동남아·유럽 각 시장 맞춤 비주얼을 만듭니다. 소스가 적어도 시작할 수 있고, 월정기 브랜드 미디어 운영으로 글로벌 인지도를 키웁니다.">
  <meta property="og:url" content="https://glo-find.com/services/media/">
  <meta property="og:type" content="website">
  <link rel="canonical" href="https://glo-find.com/services/media/">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://glo-find.com/" },
      { "@type": "ListItem", "position": 2, "name": "Services", "item": "https://glo-find.com/services/" },
      { "@type": "ListItem", "position": 3, "name": "브랜드 미디어 운영", "item": "https://glo-find.com/services/media/" }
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
      <span aria-current="page">브랜드 미디어 운영</span>
    </nav>
    <div class="page-hero__grid">
      <h1 class="t-display-2 m-split" id="page-h1">브랜드 미디어 운영<em>.</em><br>One Source, Any Market</h1>
      <div>
        <p class="t-lead reveal">촬영한 제품 사진과 AI 제작을 결합해 북미·동남아·유럽 각 시장에 맞는 비주얼 · 숏폼 · 아티클을 만듭니다. 가지고 있는 소스가 적어도 괜찮습니다 — 필요한 컷은 촬영하고, 시장별 변형은 AI로 확장합니다.</p>
        <div class="page-hero__actions reveal">
          <a href="/#contact" class="btn btn--solid">전략 세션 신청 →</a>
          <a href="/cases/" class="btn btn--line">성공사례 보기</a>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="svc" aria-labelledby="os-heading">
  <div class="container">
    <div class="split split--half">
      <div class="split__text">
        <p class="label reveal">Core Capability</p>
        <h2 class="t-h2 m-split" id="os-heading">같은 제품, 다른 시장<br>다른 감성으로 말합니다</h2>
        <p class="split__body reveal">북미 바이어는 데이터와 ROI로 설득됩니다. 동남아 시장은 라이프스타일 감성이 효과적입니다. 유럽은 지속가능성과 품질 신뢰가 핵심입니다. Glofind는 촬영한 제품 소재를 시장별 문화 코드에 맞게 재해석해 현지 감성의 콘텐츠를 만듭니다.</p>
        <ul class="bullets reveal">
          <li>필요한 컷은 촬영하고, 보유 이미지·영상과 함께 원본 소스로 확보</li>
          <li>배경·모델·레이아웃·색감 현지화 — 촬영 컷을 AI로 시장별 확장</li>
          <li>영문·현지어 카피라이팅 포함</li>
          <li>채널별 포맷 최적화 (피드·스토리·배너·썸네일)</li>
        </ul>
      </div>
      <div class="rows reveal">
        <div class="row"><span class="row__k">01</span><div><b>소스 확보</b><span>보유 사진·영상 정리 + 필요한 컷 촬영</span></div></div>
        <div class="row"><span class="row__k">02</span><div><b>시장별 현지화 설계</b><span>색상·모델·레이아웃·카피 방향 기획</span></div></div>
        <div class="row"><span class="row__k">03</span><div><b>촬영 + AI 제작</b><span>촬영 컷을 기반으로 북미·동남아·유럽 시장별 버전을 AI로 확장</span></div></div>
        <div class="row"><span class="row__k">04</span><div><b>채널 배포 &amp; 성과 측정</b><span>SNS·광고·이메일 포맷별 최적화 배포</span></div></div>
      </div>
    </div>
  </div>
</section>


<section class="svc is-dark" aria-labelledby="ct-heading">
  <div class="container">
    <div class="svc__head">
      <p class="label reveal">Content Types</p>
      <h2 class="t-h2 m-split" id="ct-heading">제작하는 콘텐츠 유형</h2>
    </div>
    <div class="hl hl--4">
      <article class="reveal">
        <svg class="hl__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18"/><circle cx="8.5" cy="8.5" r="1.5" fill="currentColor" stroke="none"/><polyline points="21 15 16 10 5 21"/></svg>
        <h3>단일 이미지</h3>
        <p>Instagram 피드용 정방형·세로형 이미지. 시장별 색감·모델 현지화.</p>
      </article>
      <article class="reveal">
        <svg class="hl__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14"/></svg>
        <h3>릴스/숏폼</h3>
        <p>Reels·TikTok·YouTube Shorts용 15~60초 제품 시연·케이스 스터디 영상. 오리지널 BGM 자체 제작 포함.</p>
      </article>
      <article class="reveal">
        <svg class="hl__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14"/><polygon points="10 9 15 12 10 15 10 9" fill="currentColor" stroke="none"/></svg>
        <h3>YouTube 영상</h3>
        <p>제품 시연 · How-to · 고객 인터뷰 형식의 긴 호흡 영상. 구매 검토 단계의 교육 콘텐츠.</p>
      </article>
      <article class="reveal">
        <svg class="hl__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
        <h3>블로그 아티클 · LinkedIn 텍스트 포스트</h3>
        <p>SEO 최적화된 영문 블로그와 LinkedIn 텍스트 포스트. 산업 인사이트·케이스 스터디·How-to 형식.</p>
      </article>
      </div>
  </div>
</section>


<section class="svc svc--bg" aria-labelledby="channel-heading">
  <div class="container">
    <div class="split split--rev">
      <div class="rows reveal">
        <div class="row"><span class="row__k">W1</span><div><b>콘텐츠 전략 &amp; 캘린더 수립</b><span>채널별 포스팅 빈도·테마 확정</span></div></div>
        <div class="row"><span class="row__k">W2</span><div><b>소재 제작 &amp; 내부 검토</b><span>비주얼·카피 초안 → 승인</span></div></div>
        <div class="row"><span class="row__k">W3</span><div><b>배포 &amp; 게시 관리</b><span>채널별 예약 게시·게시 일정 운영</span></div></div>
        <div class="row"><span class="row__k">W4</span><div><b>성과 분석 &amp; 다음 달 최적화</b><span>도달·참여율·링크 클릭 리포트</span></div></div>
      </div>
      <div class="split__text reveal-right">
        <p class="label">Channel Strategy</p>
        <h3 class="t-h2 m-split" id="channel-heading">채널마다 다른<br>전략이 필요합니다</h3>
        <p class="split__body">Instagram은 비주얼로 감성을 팝니다. LinkedIn은 전문성과 데이터로 신뢰를 쌓습니다. YouTube는 긴 호흡의 교육 콘텐츠로 구매 결정을 돕습니다. 각 채널의 알고리즘과 오디언스 특성에 맞는 콘텐츠 전략을 설계합니다.</p>
        <ul class="bullets">
          <li><strong>LinkedIn</strong> — 업계 인사이트·케이스 스터디·리더십 콘텐츠</li>
          <li><strong>Instagram</strong> — 제품 비주얼·Behind the scene·UGC</li>
          <li><strong>YouTube</strong> — 제품 시연·How-to·고객 인터뷰</li>
          <li><strong>블로그</strong> — SEO 아티클·산업 리포트</li>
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
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a1" id="faq-q1">제품 이미지나 영상이 없어도 시작할 수 있나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a1" role="region" aria-labelledby="faq-q1"><div><p>가능합니다. 제품 실물 사진이나 기존 카탈로그 이미지만 있어도 AI 비주얼 제작이 가능합니다. 단, 원본 소재의 품질이 높을수록 결과물 퀄리티가 높아집니다. 처음 시작 시 최소한 제품 컷 5~10장과 브랜드 가이드라인(로고·색상)을 공유해 주시면 됩니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a2" id="faq-q2">콘텐츠 승인 프로세스는 어떻게 되나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a2" role="region" aria-labelledby="faq-q2"><div><p>매월 콘텐츠 캘린더와 초안을 공유하고 클라이언트 검토 후 배포합니다. 수정 요청은 2회까지 반영합니다. Notion·Google Docs 기반 승인 워크플로우를 사용해 커뮤니케이션 비용을 최소화합니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a3" id="faq-q3">어떤 SNS 채널을 운영하나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a3" role="region" aria-labelledby="faq-q3"><div><p>Instagram, LinkedIn, YouTube와 블로그를 운영합니다. B2B 기업의 경우 LinkedIn + 블로그 조합이 가장 효과적입니다. 시작 시 2개 채널을 집중 운영하고, 성과에 따라 확장하는 방식을 권장합니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a4" id="faq-q4">콘텐츠 성과는 어떻게 측정하나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a4" role="region" aria-labelledby="faq-q4"><div><p>매월 도달수·노출수·참여율(좋아요·댓글·공유)·프로필 방문·웹사이트 클릭을 측정합니다. 광고와 연계 시 전환·리드·ROAS까지 통합 리포트로 제공합니다. 데이터 기반으로 다음 달 콘텐츠 전략을 조정합니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a5" id="faq-q5">최소 계약 기간이 있나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a5" role="region" aria-labelledby="faq-q5"><div><p>콘텐츠 마케팅은 3개월 이상 운영해야 알고리즘 학습과 오디언스 누적 효과가 나타납니다. 최소 3개월을 권장하며, 첫 달은 채널 세팅 및 방향 수립에 집중합니다. 계약 조건은 초기 상담 시 협의합니다.</p></div></div>
        </div>

      </div>

    </div>
  </div>
</section>


<section class="cta is-dark" aria-labelledby="cta-heading">
  <div class="container">
    <div class="cta__grid">
      <div>
        <h2 class="t-h2 m-split" id="cta-heading">촬영의 완성도에<br>AI의 확장성을 더해,<br>글로벌 비주얼을 설계합니다.</h2>
        <p class="reveal">소재 진단 리포트 · 채널 믹스 제안 · 파일럿 소재 제작</p>
      </div>
      <div class="cta__actions reveal-right">
        <a href="/#contact" class="btn btn--solid">전략 세션 신청 →</a>
      </div>
    </div>
  </div>
</section>

</main>
<?php layout_foot($page); ?>
