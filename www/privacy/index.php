<?php
$page = [
    'current' => 'privacy',
    'meta' => <<<'META'
  <title>개인정보처리방침 — Glofind</title>
  <meta name="description" content="글로파인드 개인정보처리방침. 상담 신청 시 수집하는 개인정보의 항목·목적·보유기간과 정보주체의 권리를 안내합니다.">
  <meta name="robots" content="noindex, follow">
  <link rel="canonical" href="https://glo-find.com/privacy/">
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
      <span aria-current="page">Privacy</span>
    </nav>
    <div class="page-hero__grid">
      <h1 class="t-display-2 m-split" id="page-h1">개인정보<br>처리방침</h1>
      <div>
        <p class="t-lead reveal">글로파인드(이하 "회사")는 「개인정보 보호법」에 따라 이용자의 개인정보를 보호하고, 이와 관련한 고충을 신속하게 처리하기 위해 다음과 같이 개인정보처리방침을 수립·공개합니다.</p>
        <p class="reveal" style="margin-block-start:var(--s2);font-size:var(--fs-label);color:var(--ink-50)">시행일 · 2026년 10월 20일</p>
      </div>
    </div>
  </div>
</section>

<section class="legal" aria-label="개인정보처리방침 본문">
  <div class="container">
    <div class="legal__grid">

      <nav class="legal__toc reveal" aria-label="목차">
        <a href="#p1">1. 수집하는 개인정보 항목</a>
        <a href="#p2">2. 수집·이용 목적</a>
        <a href="#p3">3. 보유 및 이용 기간</a>
        <a href="#p4">4. 제3자 제공</a>
        <a href="#p5">5. 처리 위탁</a>
        <a href="#p6">6. 정보주체의 권리</a>
        <a href="#p7">7. 파기 절차 및 방법</a>
        <a href="#p8">8. 안전성 확보 조치</a>
        <a href="#p9">9. 개인정보 보호책임자</a>
        <a href="#p10">10. 고지의 의무</a>
      </nav>

      <article class="prose reveal">

        <h2 id="p1">1. 수집하는 개인정보 항목</h2>
        <p>회사는 상담 신청 과정에서 아래 개인정보를 수집합니다.</p>
        <table>
          <thead><tr><th scope="col">구분</th><th scope="col">수집 항목</th><th scope="col">수집 방법</th></tr></thead>
          <tbody>
            <tr><td>상담 신청 (필수)</td><td>회사명, 담당자 성함, 업무 이메일, 관심 서비스, 문의 내용</td><td>웹사이트 상담 신청 폼</td></tr>
            <tr><td>상담 신청 (선택)</td><td>연락처, 진출 희망 국가/지역</td><td>웹사이트 상담 신청 폼</td></tr>
            <tr><td>자동 수집</td><td>접속 IP, 브라우저 종류, 방문 일시, 페이지 이용 기록</td><td>웹 로그</td></tr>
          </tbody>
        </table>

        <h2 id="p2">2. 개인정보의 수집·이용 목적</h2>
        <ul>
          <li>상담 신청에 대한 회신, 전략 세션 일정 조율, 진단 리포트 제공</li>
          <li>서비스 제안 및 계약 체결을 위한 연락</li>
          <li>웹사이트 이용 통계 분석 및 서비스 개선</li>
        </ul>

        <h2 id="p3">3. 개인정보의 보유 및 이용 기간</h2>
        <p>회사는 수집·이용 목적이 달성된 후에는 해당 개인정보를 지체 없이 파기합니다. 단, 아래의 경우 명시한 기간 동안 보관합니다.</p>
        <ul>
          <li>상담 신청 정보: 상담 종료 후 1년</li>
          <li>관계 법령에 따라 보존이 필요한 경우: 해당 법령이 정한 기간 (전자상거래법·통신비밀보호법 등)</li>
        </ul>

        <h2 id="p4">4. 개인정보의 제3자 제공</h2>
        <p>회사는 정보주체의 동의 없이 개인정보를 제3자에게 제공하지 않습니다. 다만 법령의 규정에 의거하거나 수사 목적으로 법령에 정해진 절차와 방법에 따라 수사기관의 요구가 있는 경우는 예외로 합니다.</p>

        <h2 id="p5">5. 개인정보 처리의 위탁</h2>
        <p>회사는 원활한 서비스 제공을 위해 아래와 같이 개인정보 처리를 위탁하고 있습니다.</p>
        <table>
          <thead><tr><th scope="col">수탁자</th><th scope="col">위탁 업무</th></tr></thead>
          <tbody>
            <tr><td>카페24 주식회사</td><td>웹사이트 호스팅, 상담 신청 정보 저장 및 알림 메일 발송</td></tr>
          </tbody>
        </table>

        <h2 id="p6">6. 정보주체의 권리·의무 및 행사 방법</h2>
        <p>정보주체는 회사에 대해 언제든지 다음의 권리를 행사할 수 있습니다.</p>
        <ul>
          <li>개인정보 열람 요구</li>
          <li>오류 등이 있을 경우 정정 요구</li>
          <li>삭제 요구</li>
          <li>처리 정지 요구</li>
        </ul>
        <p>권리 행사는 아래 개인정보 보호책임자에게 이메일로 요청하실 수 있으며, 회사는 이에 대해 지체 없이 조치합니다.</p>

        <h2 id="p7">7. 개인정보의 파기 절차 및 방법</h2>
        <p>보유 기간이 경과하거나 처리 목적이 달성된 개인정보는 지체 없이 파기합니다. 전자적 파일 형태는 복구·재생이 불가능한 방법으로 삭제하고, 종이 문서는 분쇄 또는 소각합니다.</p>

        <h2 id="p8">8. 개인정보의 안전성 확보 조치</h2>
        <ul>
          <li>개인정보 접근 권한의 최소화 및 담당자 교육</li>
          <li>개인정보 전송 구간 암호화 (HTTPS)</li>
          <li>접근 통제 및 접속 기록 보관</li>
        </ul>

        <h2 id="p9">9. 개인정보 보호책임자</h2>
        <table>
          <tbody>
            <tr><th scope="row">성명</th><td>강정규</td></tr>
            <tr><th scope="row">이메일</th><td><a href="mailto:hetos@glo-find.com">hetos@glo-find.com</a></td></tr>
          </tbody>
        </table>
        <p>기타 개인정보 침해에 대한 신고나 상담이 필요한 경우 개인정보침해신고센터(privacy.kisa.or.kr · 118), 개인정보분쟁조정위원회(kopico.go.kr · 1833-6972)에 문의하실 수 있습니다.</p>

        <h2 id="p10">10. 고지의 의무</h2>
        <p>이 개인정보처리방침은 2026년 10월 20일부터 적용되며, 법령·정책 또는 보안 기술의 변경에 따라 내용의 추가·삭제 및 수정이 있을 시에는 변경 사항의 시행 7일 전부터 웹사이트를 통해 고지합니다.</p>

      </article>
    </div>
  </div>
</section>

</main>
<?php layout_foot($page); ?>
