<?php
$page = [
    'current' => 'services',
    'service' => '인플루언서 캠페인',
    'css_end' => ['css/pages/services.css'],
    'meta' => <<<'META'
  <title>인플루언서 캠페인 — 글로벌 KOL 네트워크 | Glofind</title>
  <meta name="description" content="북미·동남아·유럽 글로벌 인플루언서 네트워크로 신뢰 기반 B2B 브랜드 인지도를 구축합니다.">
  <meta property="og:title" content="인플루언서 캠페인 — Glofind">
  <meta property="og:description" content="북미·동남아·유럽 글로벌 인플루언서 네트워크로 신뢰 기반 B2B 브랜드 인지도를 구축합니다.">
  <meta property="og:url" content="https://glo-find.com/services/influencer/">
  <meta property="og:type" content="website">
  <link rel="canonical" href="https://glo-find.com/services/influencer/">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://glo-find.com/" },
      { "@type": "ListItem", "position": 2, "name": "Services", "item": "https://glo-find.com/services/" },
      { "@type": "ListItem", "position": 3, "name": "인플루언서 캠페인", "item": "https://glo-find.com/services/influencer/" }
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
      <span aria-current="page">인플루언서 캠페인</span>
    </nav>
    <div class="page-hero__grid">
      <h1 class="t-display-2 m-split" id="page-h1">인플루언서 캠페인<em>.</em><br>글로벌 KOL 네트워크</h1>
      <div>
        <p class="t-lead reveal">광고가 아닌 신뢰로 팔립니다. 북미·동남아·유럽의 버티컬 인플루언서와 LinkedIn KOL이 실제 사용자로서 브랜드를 소개합니다.</p>
        <div class="page-hero__actions reveal">
          <a href="/#contact" class="btn btn--solid">전략 세션 신청 →</a>
          <a href="/cases/" class="btn btn--line">성공사례 보기</a>
        </div>
      </div>
    </div>
    <div class="svc-stats svc-stats--2" aria-label="핵심 지표">
      <div class="svc-stat reveal"><b>+180%</b><span>KOL 협업 후 평균 브랜드 검색량 증가</span></div>
      <div class="svc-stat reveal"><b class="is-text">캠페인 운영<br>통합 대행</b><span>발굴·검증·계약·실행·측정</span></div>

    </div>
  </div>
</section>


<section class="svc" aria-labelledby="types-heading">
  <div class="container">
    <div class="svc__head">
      <p class="label reveal">KOL Types</p>
      <h2 class="t-h2 m-split" id="types-heading">3가지 인플루언서 유형</h2>
    </div>
    <div class="hl">
      <article class="reveal">
        <svg class="hl__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14"/></svg>
        <h3>버티컬 유튜버</h3>
        <p>특정 산업·카테고리 전문 채널. 구독자 충성도가 높아 실제 구매 전환율이 일반 광고 대비 3~5배 높습니다.</p>
        <span class="tag">전환율 특화</span>
      </article>
      <article class="reveal">
        <svg class="hl__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
        <h3>나노/마이크로 SNS</h3>
        <p>팔로워 1만~10만 규모의 고관여 계정. 특정 지역·커뮤니티 내 입소문 효과가 강력합니다.</p>
        <span class="tag">인지도 확산</span>
      </article>
      <article class="reveal">
        <svg class="hl__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        <h3>LinkedIn 인플루언서</h3>
        <p>B2B 의사결정자·구매담당자가 팔로우하는 업계 전문가. 제품 리뷰·케이스 스터디 형식의 신뢰도 높은 콘텐츠를 생성합니다.</p>
        <span class="tag">B2B 특화</span>
      </article>
    </div>
  </div>
</section>


<section class="svc is-dark" aria-labelledby="valid-heading">
  <div class="container">
    <div class="split">
      <div class="split__text">
        <p class="label reveal">Influencer Validation</p>
        <h3 class="t-h2 m-split" id="valid-heading">팔로워 수보다<br>신뢰도가 중요합니다</h3>
        <p class="split__body reveal">팔로워 100만 계정이 팔로워 5만 계정보다 전환율이 낮은 경우가 많습니다. Glofind는 팔로워 신뢰도·참여율·팔로워 구성·허위 계정 비율을 다층 검증해 실제 타겟에게 닿는 인플루언서만 선별합니다.</p>
        <ul class="bullets reveal">
          <li>팔로워 참여율 (Engagement Rate) 분석</li>
          <li>팔로워 구성 (국가·직업·연령) 검증</li>
          <li>허위 팔로워·봇 계정 필터링</li>
          <li>과거 협업 이력 &amp; 브랜드 적합성 검토</li>
        </ul>
      </div>
      <div class="rows reveal">
        <div class="row"><span class="row__k">01</span><div><b>1차 롱리스트 작성</b><span>카테고리·시장·팔로워 규모 기준 100명+</span></div></div>
        <div class="row"><span class="row__k">02</span><div><b>데이터 기반 검증</b><span>참여율·팔로워 구성·봇 필터링</span></div></div>
        <div class="row"><span class="row__k">03</span><div><b>브랜드 적합성 검토</b><span>과거 협업·콘텐츠 톤앤매너 확인</span></div></div>
        <div class="row"><span class="row__k">04</span><div><b>최종 숏리스트 제안</b><span>클라이언트 승인 후 컨택 진행</span></div></div>
      </div>
    </div>
  </div>
</section>


<section class="svc svc--bg" aria-labelledby="process-heading">
  <div class="container">
    <div class="svc__head">
      <p class="label reveal">Campaign Process</p>
      <h2 class="t-h2 m-split" id="process-heading">캠페인 진행 5단계</h2>
    </div>
    <div class="hl hl--5 hl--num">
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">01</span>
        <h3>브리프 &amp; 목표 설정</h3>
        <p>캠페인 목표(인지도·전환·리드), 타깃 시장, 메시지 방향, 금지 사항을 확정합니다.</p>
      </article>
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">02</span>
        <h3>인플루언서 발굴 &amp; 검증</h3>
        <p>다층 검증 프로세스로 팔로워 신뢰도·참여율·허위 계정 비율을 확인하고 숏리스트를 제안합니다.</p>
      </article>
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">03</span>
        <h3>컨택 &amp; 계약 대행</h3>
        <p>인플루언서 아웃리치, 조건 협상, 계약 처리까지 전 과정을 대행합니다.</p>
      </article>
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">04</span>
        <h3>콘텐츠 제작 &amp; 배포</h3>
        <p>크리에이터와 협력해 자연스러운 콘텐츠를 제작합니다. 브랜드 검토 후 배포합니다.</p>
      </article>
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">05</span>
        <h3>성과 측정 &amp; 보고</h3>
        <p>도달수·참여율·링크 클릭·리드 전환을 측정하고 캠페인 종료 2주 내 성과 보고서를 납품합니다.</p>
      </article>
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
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a1" id="faq-q1">B2B 제품도 인플루언서 캠페인이 효과적인가요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a1" role="region" aria-labelledby="faq-q1"><div><p>B2B 구매자도 유튜브·SNS에서 정보를 탐색합니다. 대중 인플루언서보다 버티컬 전문 유튜버·산업 전문가의 신뢰 전달이 핵심입니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a2" id="faq-q2">최소 몇 명의 인플루언서부터 캠페인이 가능한가요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a2" role="region" aria-labelledby="faq-q2"><div><p>캠페인당 <strong>최소 5명</strong> 단위로 진행합니다(해외 캠페인도 5명 단위). 통계적으로 의미 있는 성과 데이터를 위해 10명 이상을 권장하며, 소규모 파일럿으로 시작해 성과 확인 후 확대하는 방식도 지원합니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a3" id="faq-q3">콘텐츠 방향은 인플루언서가 자유롭게 결정하나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a3" role="region" aria-labelledby="faq-q3"><div><p>크리에이터의 자연스러운 목소리가 가장 효과적이므로, 콘텐츠 방향은 크리에이터에게 주도권을 드리되 핵심 메시지·금지 사항·브랜드 가이드라인을 브리프로 공유합니다. 배포 전 브랜드 검토를 통해 최소한의 기준을 확인합니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a4" id="faq-q4">어떤 시장의 인플루언서 네트워크를 보유하고 있나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a4" role="region" aria-labelledby="faq-q4"><div><p>북미(미국·캐나다), 동남아(베트남·태국·인도네시아·싱가포르·말레이시아), 유럽(영국·독일·프랑스·네덜란드), 일본·호주 시장 인플루언서 네트워크를 보유하고 있습니다. 특정 시장이나 산업 버티컬을 말씀해 주시면 네트워크 보유 현황을 확인해 드립니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a5" id="faq-q5">인플루언서 계약과 저작권은 어떻게 처리되나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a5" role="region" aria-labelledby="faq-q5"><div><p>Glofind가 인플루언서와의 계약을 대행하며, 콘텐츠 사용 기간·채널·용도를 계약서에 명시합니다. 브랜드가 콘텐츠를 광고 소재로 재활용할 경우 별도 라이선스 조항을 추가합니다. 계약서 초안 검토를 위해 법무팀 공유가 가능합니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a6" id="faq-q6">비용 구조는 어떻게 되나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a6" role="region" aria-labelledby="faq-q6"><div><p>캠페인 단위로 견적을 산정합니다.</p></div></div>
        </div>

        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a7" id="faq-q7">성과는 어떻게 측정하나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a7" role="region" aria-labelledby="faq-q7"><div><p>도달·검색량·리드를 캠페인 리포트와 GA4로 측정합니다.</p></div></div>
        </div>

      </div>

    </div>
  </div>
</section>


<section class="cta is-dark" aria-labelledby="cta-heading">
  <div class="container">
    <div class="cta__grid">
      <div>
        <h2 class="t-h2 m-split" id="cta-heading">신뢰가 가장 강력한 광고입니다.</h2>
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
