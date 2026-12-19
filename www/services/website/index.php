<?php
$page = [
    'current' => 'services',
    'service' => '글로벌 홈페이지 제작',
    'css_end' => ['css/pages/services.css'],
    'meta' => <<<'META'
  <title>글로벌 홈페이지 제작 — 해외 바이어 문의를 만드는 수출기업 영문 · 다국어 홈페이지 | Glofind</title>
  <meta name="description" content="해외 바이어의 문의가 오도록 설계하는 수출기업 글로벌 홈페이지 제작. 인터뷰형 사전질의서로 기획부터 맡고, 국가별 디자인 트렌드 분석과 웹 표준 반응형 영문 · 다국어 사이트, 맞춤형 관리자 페이지와 운영 매뉴얼까지 외주 없이 자체 제작합니다.">
  <meta property="og:title" content="글로벌 홈페이지 제작 — Glofind">
  <meta property="og:description" content="해외 바이어의 문의가 오도록 설계하는 수출기업 글로벌 홈페이지 제작. 인터뷰형 사전질의서로 기획부터 맡고, 국가별 디자인 트렌드 분석과 웹 표준 반응형 영문 · 다국어 사이트, 맞춤형 관리자 페이지와 운영 매뉴얼까지 외주 없이 자체 제작합니다.">
  <meta property="og:url" content="https://glo-find.com/services/website/">
  <meta property="og:type" content="website">
  <link rel="canonical" href="https://glo-find.com/services/website/">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://glo-find.com/" },
      { "@type": "ListItem", "position": 2, "name": "Services", "item": "https://glo-find.com/services/" },
      { "@type": "ListItem", "position": 3, "name": "글로벌 홈페이지 제작", "item": "https://glo-find.com/services/website/" }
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
      <span aria-current="page">글로벌 홈페이지 제작</span>
    </nav>
    <div class="page-hero__grid">
      <h1 class="t-display-2 m-split" id="page-h1">글로벌<br>홈페이지 제작<em>.</em></h1>
      <div>
        <p class="t-lead reveal">보기 좋은 사이트가 아니라, 해외 바이어의 문의가 오는 사이트를 설계합니다.<br>인터뷰형 사전질의서로 기획부터 맡아 글로벌 홈페이지를 자체 제작합니다.</p>
        <div class="page-hero__actions reveal">
          <a href="/#contact" class="btn btn--solid"><span class="btn__label" data-label="제작 상담">제작 상담</span><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg></a>
        </div>
      </div>
    </div>
    <div class="svc-stats reveal">
      <div class="svc-stat"><b class="is-text">기획부터</b><span>사전질의서 · 인터뷰로 구성안과 문구를 먼저 제안</span></div>
      <div class="svc-stat"><b class="is-text">문의 설계</b><span>바이어가 확인하고 문의하기까지의 동선을 먼저 설계</span></div>
      <div class="svc-stat"><b class="is-text">자체 제작</b><span>기획 · 디자인 · 개발 · 다국어까지 외주 없이</span></div>
    </div>
  </div>
</section>


<section class="svc" aria-labelledby="pain-heading">
  <div class="container">
    <div class="split split--half">
      <div class="split__text">
        <p class="label reveal">문제는 번역이 아니라 설계입니다</p>
        <h2 class="t-h2 m-split" id="pain-heading">번역만 한<br>홈페이지에는<br>문의가 오지 않습니다</h2>
        <p class="split__body reveal">바이어는 회사 소개보다 먼저 제품 사양, 인증, 생산 능력, 거래 방식을 찾습니다. 국문 사이트의 순서와 문장을 그대로 번역하면 바이어가 찾는 정보는 뒤로 밀립니다. 글로파인드는 사전질의서와 인터뷰로 회사의 강점을 먼저 정리하고, 타깃 시장의 바이어가 읽고 확인하고 문의하는 순서대로 글로벌 홈페이지를 다시 설계합니다.</p>
      </div>
      <div class="rows reveal">
        <p class="label">수출기업 홈페이지에서 자주 보는 상태</p>
        <div class="row"><span class="row__dot">국문 사이트를 번역만 해서, 바이어가 찾는 정보가 보이지 않는다</span></div>
        <div class="row"><span class="row__dot">무엇을 강점으로 내세워야 할지 정리되지 않았다</span></div>
        <div class="row"><span class="row__dot">문의하려면 메일 주소부터 찾아야 하고, 문의 양식이 바이어에게 맞지 않는다</span></div>
        <div class="row"><span class="row__dot">타깃 국가의 업계 사이트와 비교하면 디자인이 낡아 보인다</span></div>
        <div class="row"><span class="row__dot">오픈 뒤 직접 고칠 수 없어 오래된 정보가 그대로 걸려 있다</span></div>
      </div>
    </div>
  </div>
</section>


<section class="svc svc--bg" aria-labelledby="diff-heading">
  <div class="container">
    <div class="svc__head">
      <p class="label reveal">Why Glofind</p>
      <h2 class="t-h2 m-split" id="diff-heading">수출기업의 홈페이지는<br>바이어의 검토 자료입니다</h2>
      <p class="reveal">예쁜 화면보다 먼저, 해외 바이어가 거래처를 고를 때 확인하는 순서와 정보를 기준으로 설계합니다.</p>
    </div>
    <div class="hl hl--2">
      <article class="reveal">
        <p class="hl__num" aria-hidden="true">01</p>
        <h3>인터뷰형 사전질의서로 기획부터</h3>
        <p>담당자 인터뷰와 사전질의서로 제품 · 고객 · 강점을 정리합니다. 자료가 충분하지 않아도 사이트 구성안과 문구 초안을 저희가 먼저 제안합니다.</p>
      </article>
      <article class="reveal">
        <p class="hl__num" aria-hidden="true">02</p>
        <h3>국가별 디자인 트렌드 분석</h3>
        <p>나라마다 바이어에게 익숙한 화면과 정보 배치가 다릅니다. 타깃 국가의 경쟁사 · 업계 사이트를 분석한 뒤, 웹 표준에 맞춰 디자인합니다.</p>
      </article>
      <article class="reveal">
        <p class="hl__num" aria-hidden="true">03</p>
        <h3>PC · 태블릿 · 모바일 반응형</h3>
        <p>모든 화면 크기에서 같은 정보가 무너지지 않도록 반응형으로 제작하고, 기기별로 직접 검수합니다.</p>
      </article>
      <article class="reveal">
        <p class="hl__num" aria-hidden="true">04</p>
        <h3>맞춤형 관리자 페이지 (CMS)</h3>
        <p>제품 · 소식 · 자료실처럼 자주 바뀌는 내용을 직접 고칠 수 있게, 회사에 맞춘 관리자 페이지를 만들어 드립니다.</p>
      </article>
      <article class="reveal">
        <p class="hl__num" aria-hidden="true">05</p>
        <h3>운영 매뉴얼 제공</h3>
        <p>화면별 사용법을 담은 운영 매뉴얼을 함께 드립니다. 담당자가 바뀌어도 사이트 운영이 멈추지 않습니다.</p>
      </article>
      <article class="reveal">
        <p class="hl__num" aria-hidden="true">06</p>
        <h3>외주 없는 자체 제작</h3>
        <p>기획 · 디자인 · 개발 · 다국어 구성을 한 팀이 직접 합니다. 중간 전달 과정이 없어 의도가 그대로 반영되고, 오픈 뒤에도 만든 팀이 응대합니다.</p>
      </article>
    </div>
  </div>
</section>


<section class="svc is-dark" aria-labelledby="process-heading">
  <div class="container">
    <div class="svc__head">
      <p class="label reveal">Process</p>
      <h2 class="t-h2 m-split" id="process-heading">사전질의서에서 오픈까지, 6단계</h2>
    </div>
    <div class="hl hl--num">
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">01</span>
        <h3>사전질의서 · 인터뷰</h3>
        <p>제품 · 타깃 시장 · 주요 바이어 · 경쟁사 · 보유 자료를 사전질의서와 인터뷰로 정리합니다.</p>
      </article>
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">02</span>
        <h3>기획 · 구성안 제안</h3>
        <p>사이트맵과 페이지별 구성, 핵심 문구 초안을 제안합니다. 부족한 자료는 이 단계에서 함께 채웁니다.</p>
      </article>
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">03</span>
        <h3>트렌드 분석 · 디자인</h3>
        <p>타깃 국가의 업계 사이트를 분석하고, 웹 표준과 반응형을 기준으로 디자인 시안을 만듭니다.</p>
      </article>
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">04</span>
        <h3>개발 · 다국어 구축</h3>
        <p>PC · 태블릿 · 모바일 반응형으로 개발하고, 언어별 페이지와 주소 구조를 갖춥니다.</p>
      </article>
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">05</span>
        <h3>관리자 페이지 · 검수</h3>
        <p>맞춤형 관리자 페이지(CMS)를 연결하고, 기기 · 브라우저별 화면과 검색 기본 설정을 검수합니다.</p>
      </article>
      <article class="reveal">
        <span class="hl__big" aria-hidden="true">06</span>
        <h3>오픈 · 매뉴얼 전달</h3>
        <p>오픈과 함께 운영 매뉴얼을 전달합니다. 오픈 뒤 문의도 제작한 팀이 직접 받습니다.</p>
      </article>
    </div>
  </div>
</section>


<section class="svc" aria-labelledby="work-heading">
  <div class="container">
    <div class="svc__head svc__head--row">
      <div>
        <p class="label reveal">Reference</p>
        <h2 class="t-h2 m-split" id="work-heading">업종별 제작 사례</h2>
      </div>
      <p class="reveal">수출 제조 · 소재 · 식품 · 뷰티 기업의 해외용 홈페이지입니다. PC와 모바일 화면을 함께 담았습니다.</p>
    </div>
    <div class="work">
      <figure class="work__item reveal">
        <div class="work__shot">
          <div class="work__frame"><div class="work__bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="/assets/images/work/web-inspection.webp" width="1200" height="750" loading="lazy" decoding="async" alt="반도체 3D 검사장비 기업 홈페이지 PC 화면"></div>
          <div class="work__phone"><img src="/assets/images/work/m-inspection.webp" width="300" height="649" loading="lazy" decoding="async" alt="반도체 3D 검사장비 기업 홈페이지 모바일 화면"></div>
        </div>
        <figcaption class="work__cap"><b>반도체 3D 검사장비</b><span>국문 · 영문 · 반응형</span></figcaption>
      </figure>
      <figure class="work__item reveal">
        <div class="work__shot">
          <div class="work__frame"><div class="work__bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="/assets/images/work/web-compressed-air.webp" width="1200" height="750" loading="lazy" decoding="async" alt="압축공기 설비 제조 기업 홈페이지 PC 화면"></div>
          <div class="work__phone"><img src="/assets/images/work/m-compressed-air.webp" width="300" height="649" loading="lazy" decoding="async" alt="압축공기 설비 제조 기업 홈페이지 모바일 화면"></div>
        </div>
        <figcaption class="work__cap"><b>압축공기 설비 제조</b><span>영문 · 반응형</span></figcaption>
      </figure>
      <figure class="work__item reveal">
        <div class="work__shot">
          <div class="work__frame"><div class="work__bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="/assets/images/work/web-marine.webp" width="1200" height="750" loading="lazy" decoding="async" alt="수산 · 해양 장비 제조 기업 홈페이지 PC 화면"></div>
          <div class="work__phone"><img src="/assets/images/work/m-marine.webp" width="300" height="649" loading="lazy" decoding="async" alt="수산 · 해양 장비 제조 기업 홈페이지 모바일 화면"></div>
        </div>
        <figcaption class="work__cap"><b>수산 · 해양 장비 제조</b><span>영문 · 반응형</span></figcaption>
      </figure>
      <figure class="work__item reveal">
        <div class="work__shot">
          <div class="work__frame"><div class="work__bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="/assets/images/work/web-printing.webp" width="1200" height="750" loading="lazy" decoding="async" alt="디지털 인쇄 · 후가공 장비 기업 홈페이지 PC 화면"></div>
          <div class="work__phone"><img src="/assets/images/work/m-printing.webp" width="300" height="649" loading="lazy" decoding="async" alt="디지털 인쇄 · 후가공 장비 기업 홈페이지 모바일 화면"></div>
        </div>
        <figcaption class="work__cap"><b>디지털 인쇄 · 후가공 장비</b><span>영문 · 반응형</span></figcaption>
      </figure>
      <figure class="work__item reveal">
        <div class="work__shot">
          <div class="work__frame"><div class="work__bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="/assets/images/work/web-gas-sensor.webp" width="1200" height="750" loading="lazy" decoding="async" alt="가스 센서 제조 기업 홈페이지 PC 화면"></div>
          <div class="work__phone"><img src="/assets/images/work/m-gas-sensor.webp" width="300" height="649" loading="lazy" decoding="async" alt="가스 센서 제조 기업 홈페이지 모바일 화면"></div>
        </div>
        <figcaption class="work__cap"><b>가스 센서 제조</b><span>영문 · 반응형</span></figcaption>
      </figure>
      <figure class="work__item reveal">
        <div class="work__shot">
          <div class="work__frame"><div class="work__bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="/assets/images/work/web-lifting.webp" width="1200" height="750" loading="lazy" decoding="async" alt="산업용 리프팅 장비 기업 홈페이지 PC 화면"></div>
          <div class="work__phone"><img src="/assets/images/work/m-lifting.webp" width="300" height="649" loading="lazy" decoding="async" alt="산업용 리프팅 장비 기업 홈페이지 모바일 화면"></div>
        </div>
        <figcaption class="work__cap"><b>산업용 리프팅 장비</b><span>영문 · 반응형</span></figcaption>
      </figure>
      <figure class="work__item reveal">
        <div class="work__shot">
          <div class="work__frame"><div class="work__bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="/assets/images/work/web-chemical.webp" width="1200" height="750" loading="lazy" decoding="async" alt="재생 도료 소재 수출 기업 홈페이지 PC 화면"></div>
          <div class="work__phone"><img src="/assets/images/work/m-chemical.webp" width="300" height="649" loading="lazy" decoding="async" alt="재생 도료 소재 수출 기업 홈페이지 모바일 화면"></div>
        </div>
        <figcaption class="work__cap"><b>재생 도료 소재 수출</b><span>영문 · 반응형</span></figcaption>
      </figure>
      <figure class="work__item reveal">
        <div class="work__shot">
          <div class="work__frame"><div class="work__bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="/assets/images/work/web-auto-parts.webp" width="1200" height="750" loading="lazy" decoding="async" alt="자동차 부품 · 윤활유 기업 홈페이지 PC 화면"></div>
          <div class="work__phone"><img src="/assets/images/work/m-auto-parts.webp" width="300" height="649" loading="lazy" decoding="async" alt="자동차 부품 · 윤활유 기업 홈페이지 모바일 화면"></div>
        </div>
        <figcaption class="work__cap"><b>자동차 부품 · 윤활유</b><span>영문 · 반응형</span></figcaption>
      </figure>
      <figure class="work__item reveal">
        <div class="work__shot">
          <div class="work__frame"><div class="work__bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="/assets/images/work/web-food-oem.webp" width="1200" height="750" loading="lazy" decoding="async" alt="HACCP 식품 OEM · ODM 기업 홈페이지 PC 화면"></div>
          <div class="work__phone"><img src="/assets/images/work/m-food-oem.webp" width="300" height="649" loading="lazy" decoding="async" alt="HACCP 식품 OEM · ODM 기업 홈페이지 모바일 화면"></div>
        </div>
        <figcaption class="work__cap"><b>HACCP 식품 OEM · ODM</b><span>영문 · 반응형</span></figcaption>
      </figure>
      <figure class="work__item reveal">
        <div class="work__shot">
          <div class="work__frame"><div class="work__bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="/assets/images/work/web-aesthetic.webp" width="1200" height="750" loading="lazy" decoding="async" alt="메디컬 에스테틱 기업 홈페이지 PC 화면"></div>
          <div class="work__phone"><img src="/assets/images/work/m-aesthetic.webp" width="300" height="649" loading="lazy" decoding="async" alt="메디컬 에스테틱 기업 홈페이지 모바일 화면"></div>
        </div>
        <figcaption class="work__cap"><b>메디컬 에스테틱</b><span>영문 · 반응형</span></figcaption>
      </figure>
      <figure class="work__item reveal">
        <div class="work__shot">
          <div class="work__frame"><div class="work__bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="/assets/images/work/web-safety.webp" width="1200" height="750" loading="lazy" decoding="async" alt="안전 설비 제조 기업 홈페이지 PC 화면"></div>
          <div class="work__phone"><img src="/assets/images/work/m-safety.webp" width="300" height="649" loading="lazy" decoding="async" alt="안전 설비 제조 기업 홈페이지 모바일 화면"></div>
        </div>
        <figcaption class="work__cap"><b>안전 설비 제조</b><span>국문 · 영문 · 반응형</span></figcaption>
      </figure>
      <figure class="work__item reveal">
        <div class="work__shot">
          <div class="work__frame"><div class="work__bar" aria-hidden="true"><i></i><i></i><i></i></div><img src="/assets/images/work/web-coffee-roaster.webp" width="1200" height="750" loading="lazy" decoding="async" alt="스페셜티 커피 로스터리 기업 홈페이지 PC 화면"></div>
          <div class="work__phone"><img src="/assets/images/work/m-coffee-roaster.webp" width="300" height="649" loading="lazy" decoding="async" alt="스페셜티 커피 로스터리 기업 홈페이지 모바일 화면"></div>
        </div>
        <figcaption class="work__cap"><b>스페셜티 커피 로스터리</b><span>영문 · 국문 · 반응형</span></figcaption>
      </figure>
    </div>
    <p class="work__note reveal">기업명 대신 업종으로 표기했습니다.</p>
  </div>
</section>


<section class="svc svc--bg" aria-labelledby="del-heading">
  <div class="container">
    <div class="split split--rev">
      <div class="rows reveal">
        <div class="row row--3"><span class="row__k">01</span><b>다국어 반응형 웹사이트</b><span>PC · 태블릿 · 모바일, 언어별 페이지와 주소 구조</span></div>
        <div class="row row--3"><span class="row__k">02</span><b>맞춤형 관리자 페이지</b><span>제품 · 소식 · 자료실 · 문의를 직접 관리하는 CMS</span></div>
        <div class="row row--3"><span class="row__k">03</span><b>운영 매뉴얼</b><span>화면별 사용법을 정리한 문서</span></div>
        <div class="row row--3"><span class="row__k">04</span><b>기획 문서</b><span>사이트맵 · 페이지 구성안 · 핵심 문구</span></div>
        <div class="row row--3"><span class="row__k">05</span><b>검색 기본 설정</b><span>메타 정보 · 사이트맵 · 구조화 데이터 · 문의 추적</span></div>
      </div>
      <div class="split__text">
        <p class="label reveal">Deliverables</p>
        <h2 class="t-h2 m-split" id="del-heading">받게 되는 것</h2>
        <p class="split__body reveal">오픈한 날부터 직접 운영할 수 있는 상태로 넘겨 드립니다. 이후 검색 · AI 노출이나 광고로 확장할 때도 같은 팀이 이어서 맡습니다.</p>
        <div class="split__actions reveal"><a href="/services/seo-geo-aeo/" class="arrow">SEO · GEO · AEO 보기</a></div>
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
        <p class="t-lead reveal">홈페이지 제작을 맡기기 전 궁금하신 것들을 모았습니다.</p>
      </div>

      <div class="faq__list" data-accordion>
        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a1" id="faq-q1">자료가 거의 없어도 제작할 수 있나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a1" role="region" aria-labelledby="faq-q1"><div><p>가능합니다. 인터뷰형 사전질의서로 제품 · 고객 · 강점을 함께 정리하고, 부족한 부분은 사이트 구성안과 문구 초안을 저희가 먼저 제안합니다. 회사소개서나 카탈로그 한 부만 있어도 시작할 수 있습니다.</p></div></div>
        </div>
        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a2" id="faq-q2">홈페이지를 만든 뒤 수정은 어떻게 하나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a2" role="region" aria-labelledby="faq-q2"><div><p>제품 · 소식 · 자료실처럼 자주 바뀌는 내용은 맞춤형 관리자 페이지(CMS)에서 직접 수정할 수 있게 만들고, 화면별 사용법을 담은 운영 매뉴얼을 함께 드립니다. 직접 고치기 어려운 부분은 제작한 팀에 그대로 요청하시면 됩니다.</p></div></div>
        </div>
        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a3" id="faq-q3">어떤 언어로 만들 수 있나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a3" role="region" aria-labelledby="faq-q3"><div><p>영문을 기본으로, 타깃 시장에 맞춰 언어를 추가합니다. 언어별 주소 구조를 나눠 각 나라의 검색엔진이 해당 언어 페이지를 제대로 찾도록 구성합니다.</p></div></div>
        </div>
        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a4" id="faq-q4">모바일에서도 잘 보이나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a4" role="region" aria-labelledby="faq-q4"><div><p>모든 사이트를 PC · 태블릿 · 모바일 반응형으로 제작합니다. 해외 바이어가 이동 중에 휴대폰으로 처음 확인하는 경우가 많아, 모바일 화면도 PC와 같은 기준으로 검수합니다.</p></div></div>
        </div>
        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a5" id="faq-q5">해외 검색에도 노출되나요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a5" role="region" aria-labelledby="faq-q5"><div><p>메타 정보 · 사이트맵 · 다국어 주소 구조 · 구조화 데이터 같은 검색 기본 설정을 포함해 오픈합니다. 상위 노출과 AI 검색 인용까지 원하시면 SEO · GEO · AEO 서비스로 이어서 진행할 수 있습니다.</p></div></div>
        </div>
        <div class="faq__item reveal" data-spot-item>
          <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a6" id="faq-q6">기존 국문 홈페이지가 있으면요?
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 8 10 13 15 8"/></svg>
          </button>
          <div class="faq__a" id="faq-a6" role="region" aria-labelledby="faq-q6"><div><p>기존 사이트의 내용과 자료를 바탕으로 해외용 사이트를 새로 구성합니다. 국문을 그대로 번역하지 않고, 해외 바이어가 확인하는 순서와 표현에 맞춰 다시 짭니다.</p></div></div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="cta is-dark" aria-labelledby="cta-heading">
  <div class="container">
    <div class="cta__grid">
      <div>
        <h2 class="t-h2 m-split" id="cta-heading">문의가 오는 글로벌 홈페이지,<br>기획부터 함께 만듭니다</h2>
        <p class="reveal">지금 가진 자료와 진출하려는 시장을 알려 주시면, 사이트 구성안부터 제안드립니다.</p>
      </div>
      <div class="cta__actions reveal-right">
        <a href="/#contact" class="btn btn--solid"><span class="btn__label" data-label="제작 상담">제작 상담</span><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="2" y1="8" x2="13" y2="8"/><polyline points="9 4 13 8 9 12"/></svg></a>
        <p class="cta__note reveal">1영업일 내 담당자가 회신드립니다.</p>
      </div>
    </div>
  </div>
</section>

</main>
<?php layout_foot($page); ?>
