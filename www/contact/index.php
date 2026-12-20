<?php
$page = [
    'current' => 'contact',
    'meta' => <<<'META'
  <title>프로젝트 문의 | Glofind</title>
  <meta name="description" content="글로파인드 상담 신청. 해외 진출 현황과 목표를 알려 주시면 1영업일 내 담당 전략가가 이메일로 회신드립니다.">
  <meta property="og:title" content="프로젝트 문의 | Glofind">
  <meta property="og:description" content="글로파인드 상담 신청. 해외 진출 현황과 목표를 알려 주시면 1영업일 내 담당 전략가가 이메일로 회신드립니다.">
  <meta property="og:image" content="https://glo-find.com/assets/images/og-home.jpg">
  <meta property="og:url" content="https://glo-find.com/contact/">
  <meta property="og:type" content="website">
  <link rel="canonical" href="https://glo-find.com/contact/">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://glo-find.com/" },
      { "@type": "ListItem", "position": 2, "name": "프로젝트 문의", "item": "https://glo-find.com/contact/" }
    ]
  }
  </script>
META,
];
require dirname(__DIR__) . '/inc/layout.php';
layout_head($page);
?>
<main id="main">
  <section class="cs deep contact" id="contact" aria-labelledby="contact-h">
    <div class="sec__head">
      <div><h1 id="contact-h">프로젝트 문의</h1>
        <p class="sub">현재 상황을 공유해 주시면, 진단 후 제안드립니다.</p>
        <p class="sub"><a class="more" href="tel:0507-1418-9106">0507-1418-9106</a><br><a class="more" href="mailto:hetos@glo-find.com">hetos@glo-find.com</a><br>평일 09:00 — 18:00 KST</p>
        <h2>진행 순서</h2>
        <ol class="order"><li>1영업일 내 담당 전략가 이메일 도착</li><li>귀사 업종⁠·​시장 맞춤 현황 진단 체크리스트 공유</li><li>30분 전략 세션 일정 조율</li></ol>
      </div>
      <form id="contact-form" novalidate aria-label="상담 신청 폼">
        <p class="field"><label for="company">회사명 *</label><input type="text" id="company" aria-describedby="company-err" name="company" placeholder="글로파인드" autocomplete="organization" required><span class="err" id="company-err" role="alert" data-msg="회사명을 입력해주세요."></span></p><p class="field"><label for="name">담당자 성함 *</label><input type="text" id="name" aria-describedby="name-err" name="name" placeholder="홍길동" autocomplete="name" required><span class="err" id="name-err" role="alert" data-msg="성함을 입력해주세요."></span></p>
        <p class="field"><label for="email">업무 이메일 *</label><input type="email" id="email" aria-describedby="email-err" name="email" placeholder="name@company.com" autocomplete="work email" required><span class="err" id="email-err" role="alert" data-msg="이메일을 입력해주세요."></span></p><p class="field"><label for="phone">연락처</label><input type="tel" id="phone" name="phone" placeholder="010-0000-0000" autocomplete="tel"></p>
        <p class="field"><label for="service">관심 서비스 *</label><select id="service" aria-describedby="service-err" name="service" required><option value="" disabled selected>서비스를 선택해주세요</option><option value="gtm">해외 진출 전략 수립</option><option value="seo">SEO · GEO · AEO</option><option value="media">브랜드 미디어 운영</option><option value="ads">퍼포먼스 광고</option><option value="influencer">인플루언서 캠페인</option><option value="website">글로벌 홈페이지 제작</option><option value="bundle">복합 서비스</option></select><span class="err" id="service-err" role="alert" data-msg="서비스를 선택해주세요."></span></p>
        <p class="field"><label for="country">진출 희망 국가/지역</label><input type="text" id="country" name="country" placeholder="미국, 동남아, 유럽 등"></p>
        <p class="field field--wide"><label for="message">문의 내용 *</label><textarea id="message" aria-describedby="message-err" name="message" rows="3" placeholder="귀사의 현황과 해외 진출 목표를 자유롭게 알려주세요." required></textarea><span class="err" id="message-err" role="alert" data-msg="문의 내용을 입력해주세요."></span></p>
        <p class="field field--wide agree"><input type="checkbox" id="consent" aria-describedby="consent-err" required><label for="consent">개인정보 수집⁠·​이용에 동의합니다.</label> <a href="/privacy/">개인정보처리방침 보기</a><span class="err" id="consent-err" role="alert" data-msg="개인정보 수집·이용에 동의해주세요."></span></p>
        <p class="hp" aria-hidden="true"><label>웹사이트 <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
        <p class="field field--wide send"><button class="btn" type="submit">문의 보내기</button><span class="form-note" role="status">1영업일 내 담당자가 회신드립니다.</span></p>
      </form>
      <div class="sent" id="form-done" tabindex="-1" hidden><h2>문의가 접수되었습니다</h2><p>1영업일 내 담당자가 이메일로 회신드립니다.</p></div>
    </div>
  </section>

</main>
<?php layout_foot($page); ?>
