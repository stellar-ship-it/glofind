<?php
/* 공통 레이아웃 — 각 페이지는 $pageTitle, $activeMenu, $content 를 채운 뒤 include 한다.
   선택: $pageLead(제목 아래 한 줄) · $pageActions(제목 오른쪽 HTML) · $pageHead(false 면 페이지 머리 생략 — 페이지가 직접 그린다)
   메뉴 구성은 우리가 만든 관리자(jace · samineng)와 같은 틀: 대시보드 · 방문자 통계 / 콘텐츠 / 문의 / 설정 */
require_once __DIR__ . '/config.php';
$pageTitle   = $pageTitle ?? 'Admin';
$activeMenu  = $activeMenu ?? 'dashboard';
$pageLead    = $pageLead ?? '';
$pageActions = $pageActions ?? '';
$pageHead    = $pageHead ?? true;

const ADMIN_ICONS = [
    'grid'  => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
    'chart' => '<path d="M3 3v18h18"/><path d="M7 15l4-5 4 3 5-7"/>',
    'doc'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
    'search'=> '<circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
    'chat'  => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
    'gear'  => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
    'db'    => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/>',
    'out'   => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
    'exit'  => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
    'menu'  => '<line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/>',
];
function adm_icon(string $k): string { return '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true">' . (ADMIN_ICONS[$k] ?? '') . '</svg>'; }

$menu = [
    ['dashboard', '대시보드', 'dashboard.php', 'grid', ''],
    ['visits', '방문자 통계', 'visits.php', 'chart', ''],
    ['insights', '인사이트', 'insights.php', 'doc', '콘텐츠'],
    ['seo', 'SEO 관리', 'seo.php', 'search', '콘텐츠'],
    ['inquiries', '문의 관리', 'inquiries.php', 'chat', '문의'],
    ['settings', '설정', 'settings.php', 'gear', '설정'],
    ['backup', '백업 · 복원', 'backup.php', 'db', '설정'],
];
$pendingCount = 0;
try { $pendingCount = get_db()->count('inquiries', ['status' => 'pending']); } catch (Throwable $e) {}
$group = '';
foreach ($menu as $m) if ($m[0] === $activeMenu) $group = $m[4];
$lastGroup = null;
?>
<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <title><?= e($pageTitle) ?> — Glofind Admin</title>
  <link rel="icon" href="/favicon.ico" sizes="any">
  <link rel="stylesheet" href="/assets/css/tokens.css?v=20261125c">
  <link rel="stylesheet" href="assets/css/admin.css?v=20261125c">
  <script src="assets/js/admin.js?v=20261125c"></script>
</head>
<body>
<div class="adm">
  <aside class="adm-side" id="adm-side">
    <a class="adm-logo" href="dashboard.php"><img src="/assets/images/logo-light.webp" alt="Glofind" width="98" height="22"><span>Admin</span></a>
    <nav class="adm-nav" aria-label="관리자 메뉴">
      <?php foreach ($menu as [$key, $label, $href, $ic, $grp]): ?>
        <?php if ($grp !== '' && $grp !== $lastGroup): ?><p class="adm-nav__group"><?= e($grp) ?></p><?php endif; $lastGroup = $grp; ?>
        <a href="<?= e($href) ?>"<?= $activeMenu === $key ? ' aria-current="page"' : '' ?>><?= adm_icon($ic) ?><span><?= e($label) ?></span><?php if ($key === 'inquiries' && $pendingCount > 0): ?><em class="adm-nav__count" aria-label="미처리 <?= (int)$pendingCount ?>건"><?= (int)$pendingCount ?></em><?php endif; ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="adm-side__foot">
      <a href="/" target="_blank" rel="noopener"><?= adm_icon('out') ?>사이트 바로가기</a>
      <a href="logout.php"><?= adm_icon('exit') ?>로그아웃</a>
    </div>
  </aside>
  <div class="adm-dim" data-close-side hidden></div>

  <div class="adm-main">
    <header class="adm-head">
      <button type="button" class="adm-burger" aria-label="메뉴 열기" aria-expanded="false" aria-controls="adm-side" data-burger><?= adm_icon('menu') ?></button>
      <p class="adm-crumb"><b><?= e($pageTitle) ?></b><?php if ($group): ?><span>/ <?= e($group) ?></span><?php endif; ?></p>
      <div class="adm-head__right">
        <span class="adm-user"><i aria-hidden="true"></i><?= e(ADMIN_ID) ?></span>
        <time class="adm-clock" data-clock></time>
        <a href="logout.php" class="btn btn--ghost btn--sm">로그아웃</a>
      </div>
    </header>
    <main class="adm-content" id="main">
      <?php if ($pageHead): ?>
      <div class="ph">
        <div><h1><?= e($pageTitle) ?></h1><?php if ($pageLead): ?><p class="ph__lead"><?= e($pageLead) ?></p><?php endif; ?></div>
        <?php if ($pageActions): ?><div class="ph__act"><?= $pageActions ?></div><?php endif; ?>
      </div>
      <?php endif; ?>
      <?= $content ?? '' ?>
    </main>
  </div>
</div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
</body>
</html>
