<?php
$page = [
    'current' => 'cases',
    'contact' => '#contact',
    'meta' => <<<'META'
  <title>성공사례 — Cases | Glofind 글로벌 B2B 마케팅</title>
  <meta name="description" content="의료기기·로봇·가전·환경설비·화장품·벤처투자 — 글로파인드가 전략부터 실행까지 원팀으로 운영한 해외 B2B 마케팅 6건의 실제 성과.">
  <meta property="og:title" content="성공사례 — Glofind">
  <meta property="og:description" content="해외 바이어 문의 45건, 오가닉 트래픽 +500%, ROAS 508%. 글로파인드가 실행한 해외 B2B 마케팅 6건의 실제 성과.">
  <meta property="og:url" content="https://glo-find.com/cases/">
  <meta property="og:type" content="website">
  <link rel="canonical" href="https://glo-find.com/cases/">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://glo-find.com/" },
      { "@type": "ListItem", "position": 2, "name": "Cases", "item": "https://glo-find.com/cases/" }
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
      <span aria-current="page">Cases</span>
    </nav>
    <div class="page-hero__grid">
      <h1 class="t-display-2 m-split" id="page-h1">
        제품력이 있는 기업이<br>
        발견되고 선택된<br>기록<em>.</em>
      </h1>
      <div>
        <p class="t-lead reveal">의료기기·로봇·가전·환경설비·화장품·벤처투자까지. 글로파인드가 전략 수립부터 채널 운영·광고·검색 최적화까지 원팀으로 실행한 6건의 실제 성과입니다.</p>
        <div class="page-hero__actions reveal">
          <a href="#contact" class="btn btn--solid">전략 세션 신청 →</a>
          <a href="/services/" class="btn btn--line">서비스 보기</a>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="cases" aria-labelledby="featured-heading">
  <div class="container">

    <div class="cases__head">
      <div>
        <p class="label reveal">Featured</p>
        <h2 class="t-h2 m-split" id="featured-heading">대표 성공사례</h2>
      </div>
    </div>

    <article class="case-feature reveal">
      <a href="#case-healthcare" class="case-feature__media reveal-media duo" tabindex="-1" aria-hidden="true">
        <img src="/assets/images/v2/case-buyer.webp" alt="" loading="eager" width="1600" height="1200" decoding="async">
        <span class="case-feature__badge">대표 성공사례</span>
      </a>
      <div class="case-feature__body">
        <p class="case-row__meta"><span class="tag tag--cyan">헬스케어 · 의료기기 제조</span><span class="tag">브랜드 미디어 운영 · 해외 진출 전략 · 인플루언서</span></p>
        <h3>해외 바이어 접점 0에서,<br>3개월 만에 신규 바이어 문의 45건</h3>
        <p>글로벌 SNS 채널이 없던 B2B 의료기기 제조사. Instagram · YouTube 글로벌 채널을 새로 열고, 제품 원소스 비주얼을 북미·유럽 시장에 맞춘 릴스로 제작·운영해 신규 계정에서 단일 콘텐츠 최대 8.8만 인게이지먼트를 만들었습니다.</p>
        <div class="case-feature__metrics">
          <div><b><span data-odo="45">45</span><i>건</i></b><span>신규 해외 바이어 문의 (MQL)</span></div>
          <div><b>3<i>개월</i></b><span>채널 개설 후 성과 도달</span></div>
          <div><b>8.8<i>만</i></b><span>단일 릴스 최대 인게이지먼트</span></div>
        </div>
        <a href="#case-healthcare" class="arrow">사례 자세히 보기
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg>
        </a>
      </div>
    </article>

  </div>
</section>


<section class="case-list" aria-labelledby="list-heading">
  <div class="container">

    <div class="case-list__head">
      <div>
        <p class="label reveal">All Cases</p>
        <h2 class="t-h2 m-split" id="list-heading">업종별 성공사례</h2>
      </div>
      <p class="reveal-right">각 사례는 레퍼런스 지표 · 도전 과제 · 글로파인드 솔루션 · 활용 서비스 네 블록으로 정리했습니다. 기업명은 파트너사 동의 범위에 따라 업종으로 표기합니다.</p>
    </div>

    <article class="case-detail reveal" id="case-healthcare">
      <div class="case-detail__side">
        <p class="case-detail__idx">Case 01</p>
        <p class="case-row__meta"><span class="tag tag--cyan">헬스케어 · 의료기기 제조</span></p>
        <div class="case-detail__stats">
          <div><b><span data-odo="45">45</span><i>건</i></b><span>신규 해외 바이어 문의 (MQL)</span></div>
          <div><b>2<i>채널</i></b><span>글로벌 SNS 신규 구축</span></div>
          <div><b>8.8<i>만</i></b><span>단일 릴스 최대 인게이지먼트</span></div>
        </div>
      </div>
      <div>
        <h3>타겟국가 의료기기 B2B 바이어 문의(MQL) 유도 프로젝트</h3>
        <div class="case-detail__block">
          <h4>도전 과제</h4>
          <p>B2B 헬스케어·의료기기 제조사로 해외 바이어 접점이 없었고, 글로벌 SNS 채널 자체가 없는 상태에서 시작했습니다.</p>
        </div>
        <div class="case-detail__block">
          <h4>글로파인드 솔루션</h4>
          <ul>
            <li>Instagram · YouTube 글로벌 채널 신규 개설 + 월간 콘텐츠 운영</li>
            <li>제품 One Source 비주얼을 북미·유럽 시장에 맞게 릴스 콘텐츠로 제작·운영</li>
            <li>신규 계정임에도 단일 콘텐츠 최대 8.8만 인게이지먼트, 3개월 내 해외 바이어 문의 45건 유도</li>
          </ul>
        </div>
        <div class="case-detail__block">
          <h4>활용 서비스</h4>
          <div class="case-detail__tags"><span class="tag">브랜드 미디어 운영</span><span class="tag">해외 진출 전략 수립</span><span class="tag">인플루언서 캠페인</span></div>
        </div>
      </div>
    </article>

    <article class="case-detail reveal" id="case-foodwaste">
      <div class="case-detail__side">
        <p class="case-detail__idx">Case 02</p>
        <p class="case-row__meta"><span class="tag tag--cyan">환경설비 제조 · 업소용 음식물처리기</span></p>
        <div class="case-detail__stats">
          <div><b><span data-odo="500">500</span><i>%+</i></b><span>오가닉 트래픽 · 6개월</span></div>
          <div><b>3<i>개월</i></b><span>AI 검색(ChatGPT) 인용 시작</span></div>
          <div><b>$1M<i>수출의탑</i></b><span>2023년 백만불 수출의탑</span></div>
        </div>
      </div>
      <div>
        <h3>글로벌 음식물처리기 B2B 바이어 문의 유도 프로젝트</h3>
        <div class="case-detail__block">
          <h4>도전 과제</h4>
          <p>미국·유럽 시장 진입을 원했으나 핵심 키워드 발굴이 되어 있지 않았고, 오가닉 트래픽이 낮고 AI 검색에서 브랜드가 노출되지 않았습니다.</p>
        </div>
        <div class="case-detail__block">
          <h4>글로파인드 솔루션</h4>
          <ul>
            <li>타겟 시장 ICP 정의 + 키워드 발굴 + 기술 SEO 구조 개선</li>
            <li>GEO 최적화 — ChatGPT · Perplexity 인용 설계</li>
            <li>AEO 콘텐츠 제작 및 스키마 마크업 → 3개월 만에 AI 검색 인용 시작, 6개월 후 오가닉 트래픽 5배</li>
          </ul>
        </div>
        <div class="case-detail__block">
          <h4>활용 서비스</h4>
          <div class="case-detail__tags"><span class="tag">해외 진출 전략 수립</span><span class="tag">SEO</span><span class="tag">GEO</span><span class="tag">AEO</span></div>
        </div>
      </div>
    </article>

    <article class="case-detail reveal" id="case-appliance">
      <div class="case-detail__side">
        <p class="case-detail__idx">Case 03</p>
        <p class="case-row__meta"><span class="tag tag--cyan">가전</span></p>
        <div class="case-detail__stats">
          <div><b>+<span data-odo="176">176</span><i>%</i></b><span>매출 증가</span></div>
          <div><b><span data-odo="508">508</span><i>%</i></b><span>ROAS · 150%에서 개선</span></div>
          <div><b>Meta<i>· Google</i></b><span>주 광고 채널</span></div>
        </div>
      </div>
      <div>
        <h3>국내 광고 운영 개선 + 타겟국가 수출 실적 생성 프로젝트</h3>
        <div class="case-detail__block">
          <h4>도전 과제</h4>
          <p>국내 소형 가전사로, 국내 퍼포먼스 광고 운영 개선(Meta)과 해외 수출 실적 증진을 위한 타겟 국가 광고 운영(Google)이 동시에 필요했습니다.</p>
        </div>
        <div class="case-detail__block">
          <h4>글로파인드 솔루션</h4>
          <ul>
            <li>Meta + Google 광고 통합 운영 체계 구축</li>
            <li>해외 타겟별 오디언스 분리, 마케팅 전략 수립, 코호트 발굴·운영</li>
            <li>월간 광고 운영 프레임워크 도입 후 국내 매출 개선, 타겟국가 광고로 수출 실적 발생</li>
          </ul>
        </div>
        <div class="case-detail__block">
          <h4>활용 서비스</h4>
          <div class="case-detail__tags"><span class="tag">퍼포먼스 광고 (Meta · Google)</span></div>
        </div>
      </div>
    </article>

    <article class="case-detail reveal" id="case-robot">
      <div class="case-detail__side">
        <p class="case-detail__idx">Case 04</p>
        <p class="case-row__meta"><span class="tag tag--cyan">로봇 · 의료기기 제조</span></p>
        <div class="case-detail__stats">
          <div><b><span data-odo="300">300</span><i>%+</i></b><span>SQL 증가</span></div>
          <div><b><span data-odo="292">292</span><i>%</i></b><span>검색 노출 증진</span></div>
          <div><b><span data-odo="260">260</span><i>%</i></b><span>자연 클릭 증진</span></div>
        </div>
      </div>
      <div>
        <h3>타겟국가 B2B 바이어 문의(SQL) 유도 프로젝트</h3>
        <div class="case-detail__block">
          <h4>도전 과제</h4>
          <p>국내 의료용 로봇 제조기업으로, 새로운 B2B 바이어를 유치해 해외 수출 실적을 늘려야 했습니다.</p>
        </div>
        <div class="case-detail__block">
          <h4>글로파인드 솔루션</h4>
          <ul>
            <li>해외 진출 전략 수립 → 검색엔진 최적화(SEO) → AI 검색 최적화(GEO) 3단계 원팀 운영</li>
            <li>핵심 목표 키워드 5위 이내 노출 (Google · Organic)</li>
            <li>타겟국가 잠재고객 노출·클릭 260% 증진 → SQL 300% 이상 증가</li>
          </ul>
        </div>
        <div class="case-detail__block">
          <h4>활용 서비스</h4>
          <div class="case-detail__tags"><span class="tag">해외 진출 전략 수립</span><span class="tag">SEO</span><span class="tag">GEO</span></div>
        </div>
      </div>
    </article>

    <article class="case-detail reveal" id="case-vc">
      <div class="case-detail__side">
        <p class="case-detail__idx">Case 05</p>
        <p class="case-row__meta"><span class="tag tag--cyan">벤처투자 (VC)</span></p>
        <div class="case-detail__stats">
          <div><b>+<span data-odo="160">160</span><i>%</i></b><span>프로그램 참여 문의 증가</span></div>
          <div><b><span data-odo="51">51</span><i>%</i></b><span>CPL 개선</span></div>
          <div><b>Meta<i>· 버티컬 매체</i></b><span>주 광고 채널</span></div>
        </div>
      </div>
      <div>
        <h3>글로벌 투자 프로그램 참여 리드 확보 프로젝트</h3>
        <div class="case-detail__block">
          <h4>도전 과제</h4>
          <p>글로벌 VC 프로그램(북미·일본) 참여를 위한 국내 유망 스타트업 리드 발굴이 필요했고, 기존 Meta 광고 운영 구조의 한계(전환 미비) 개선과 프로그램별 유효 ICP 타겟 구축이 과제였습니다.</p>
        </div>
        <div class="case-detail__block">
          <h4>글로파인드 솔루션</h4>
          <ul>
            <li>웹 트래킹 환경 구축 — 기업 맞춤 ATA(Awareness · Trust · Action) 퍼널, 유입 분석 및 데이터 시각화</li>
            <li>Meta 캠페인 구조 재설계 및 광고 운영 개선</li>
            <li>글로벌 프로그램별 광고 운영 전략 수립, CPL 최적화</li>
          </ul>
        </div>
        <div class="case-detail__block">
          <h4>활용 서비스</h4>
          <div class="case-detail__tags"><span class="tag">퍼포먼스 광고 (Meta)</span><span class="tag">버티컬 매체 광고</span></div>
        </div>
      </div>
    </article>

    <article class="case-detail reveal" id="case-kbeauty">
      <div class="case-detail__side">
        <p class="case-detail__idx">Case 06</p>
        <p class="case-row__meta"><span class="tag tag--cyan">화장품 제조 · K뷰티</span></p>
        <div class="case-detail__stats">
          <div><b><span data-odo="5">5</span><i>개국</i></b><span>해외 수출 계약 (OBM)</span></div>
          <div><b>2<i>채널</i></b><span>글로벌 SNS 신규 구축</span></div>
          <div><b>MOQ<i>계약</i></b><span>자사 브랜드 수출 실적 향상</span></div>
        </div>
      </div>
      <div>
        <h3>K뷰티 브랜드 수출 B2B 바이어 문의 유도 프로젝트</h3>
        <div class="case-detail__block">
          <h4>도전 과제</h4>
          <p>국내에서 신규 런칭한 화장품 제조기업으로, 과열된 국내 뷰티 시장을 벗어나 글로벌 B2B 바이어와 MOQ 계약을 맺어 K뷰티 브랜드로 수출하고자 했습니다.</p>
        </div>
        <div class="case-detail__block">
          <h4>글로파인드 솔루션</h4>
          <ul>
            <li>Instagram 채널 신규 개설 + 월간 콘텐츠 운영</li>
            <li>국내 K뷰티 인기 브랜드 포지셔닝을 위한 인플루언서 캠페인 운영 (릴스 콘텐츠 확보)</li>
            <li>K뷰티 브랜드로 5개국 OBM 수출 계약, 수출 실적 향상</li>
          </ul>
        </div>
        <div class="case-detail__block">
          <h4>활용 서비스</h4>
          <div class="case-detail__tags"><span class="tag">브랜드 미디어 운영</span><span class="tag">해외 진출 전략 수립</span><span class="tag">인플루언서 캠페인</span></div>
        </div>
      </div>
    </article>

  </div>
</section>


<section class="quotes" aria-labelledby="quotes-heading">
  <div class="container">
    <div class="quotes__head">
      <p class="label reveal">Voices</p>
      <h2 class="t-h2 m-split" id="quotes-heading">파트너사의 말</h2>
    </div>
    <div class="quotes__grid">

      <figure class="quote reveal">
        <span class="quote__mark" aria-hidden="true">“</span>
        <p>15년간 국내에서 제조기업으로 맨땅에 헤딩했었는데, 글로파인드를 만나고 판매가 발생하기 시작하고, 여러 국가에서 문의가 오는 게 신기하고 감사했습니다.</p>
        <figcaption><b>헬스케어 · 의료기기 제조기업</b>대표</figcaption>
      </figure>

      <figure class="quote reveal">
        <span class="quote__mark" aria-hidden="true">“</span>
        <p>홈페이지가 구글이나 네이버에 잘 노출되지 않던 상황에서, 검색엔진 최적화 작업으로 지금은 대부분 저희 기업이 노출되고 있고 특히 타겟이던 북미 쪽 문의가 많이 늘었습니다. 유튜브 콘텐츠도 영업용으로 잘 쓰고 있습니다.</p>
        <figcaption><b>환경설비 제조기업</b>대표</figcaption>
      </figure>

      <figure class="quote reveal">
        <span class="quote__mark" aria-hidden="true">“</span>
        <p>처음 상담 때는 국내 시장을 타겟으로 뷰티 브랜드 런칭을 고민했는데, 버짓과 목표 매출을 봤을 때 해외 시장이 더 유력하다고 진솔하게 상담해 주셨고, 결과적으로 그 판단이 옳았습니다.</p>
        <figcaption><b>화장품 제조기업</b>대표</figcaption>
      </figure>

      <figure class="quote reveal">
        <span class="quote__mark" aria-hidden="true">“</span>
        <p>짧은 기간에 글로벌 프로그램 2개와 국내 프로그램 1개의 SQL급 리드를 요청드렸는데, 체계적인 Meta 광고 전략·구조 수립으로 목표 리드 123% 이상 달성과 CPL 50% 이상 최적화를 해주셨습니다. 국내 프로그램은 이전 기수 중 최고 리드 수를 달성했습니다.</p>
        <figcaption><b>벤처투자사</b>프로그램 담당</figcaption>
      </figure>

      <figure class="quote reveal">
        <span class="quote__mark" aria-hidden="true">“</span>
        <p>국내에서 포지셔닝과 인지도는 쌓였지만 예산을 늘릴 때마다 ROAS가 떨어져 의뢰드렸습니다. 광고 전략과 코호트를 체계적으로 구축하니 캠페인별 ROAS가 관리되는 모습에 놀랐고, 목표 수익률 달성과 광고 운영 내재화까지 신경 써주셔서 감사했습니다.</p>
        <figcaption><b>가전 브랜드</b>마케팅 책임자</figcaption>
      </figure>

      <figure class="quote reveal">
        <span class="quote__mark" aria-hidden="true">“</span>
        <p>AI 문의 유입 개선과 GEO 노출 향상은 물론, 타사 대비 꼼꼼한 관리가 인상적이었습니다.</p>
        <figcaption><b>로봇 기업</b>GEO 프로젝트</figcaption>
      </figure>

    </div>
  </div>
</section>


<section class="cta is-dark" aria-labelledby="cta-heading">
  <div class="container">
    <div class="cta__grid">
      <div>
        <h2 class="t-h2 m-split" id="cta-heading">귀사의 해외 성공사례를<br>함께 만들어 드립니다.</h2>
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
          <span>30분 전략 상담</span>
          <span>초기 진단 리포트 제공</span>
          <span>B2B 성공사례 보유</span>
        </div>

        <div class="contact__steps reveal">
          <h3>상담 신청 후 진행 순서</h3>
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
              <option value="media">브랜드 미디어 운영</option>
              <option value="influencer">인플루언서 캠페인</option>
              <option value="ads">디지털 광고 운영</option>
              <option value="seo">검색 · AI 최적화 (SEO · GEO · AEO)</option>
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

          <button type="submit" class="btn btn--solid btn--full"><span class="btn__label" data-label="상담 신청하기">상담 신청하기</span><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg></button>
          <p class="form-note">전략 상담은 비용 없이 진행됩니다.</p>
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
