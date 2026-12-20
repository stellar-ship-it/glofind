<?php
/* 방문자 통계 — 우리가 만든 관리자(jace·samineng visits.php)와 같은 항목·순서만 둔다. 자세한 분석은 GA4.
   기간 선택 → 방문자·페이지뷰 → 추이 → 유입 경로·기기(도넛)·브라우저 → 많이 본 페이지·유입 사이트 → 시간대·요일 → 방문자 로그
   jace 와 다른 점: IP 를 저장하지 않아 로그의 IP 칸 대신 '방문자 ID'(날짜·솔트 해시 앞 6자리), 도넛은 conic-gradient 대신 SVG */
require_once __DIR__ . '/config.php';
require_admin_auth();
require_once __DIR__ . '/lib/stats.php';
require_once __DIR__ . '/lib/seo.php';

$db = get_db();
$R = stats_range($_GET);
$cur = stats_totals($db, $R['from'], $R['to']);
$prev = stats_totals($db, $R['prev_from'], $R['prev_to']);
$series = stats_series($db, $R);
$wd = ['일', '월', '화', '수', '목', '금', '토'];
foreach ($series as &$s) if (!empty($s['key'])) { $t = strtotime($s['key']); $s['tip'] = date('Y.m.d', $t) . ' (' . $wd[(int)date('w', $t)] . ')' . ($R['gran'] === 'week' ? ' 주' : ''); }
unset($s);

$entries = (int)$db->value("SELECT COUNT(DISTINCT ip_hash) FROM visitor_stats WHERE visit_date >= :f AND visit_date <= :t AND is_entry = 1", [':f' => $R['from'], ':t' => $R['to']]);
$channels = stats_channels($db, $R);
$devices = stats_breakdown($db, $R, 'device', 4);
$devTotal = array_sum(array_column($devices, 'uv'));
$mobile = 0; foreach ($devices as $d) if ($d['k'] !== 'desktop') $mobile += (int)$d['uv'];
$browsers = stats_breakdown($db, $R, 'browser', 6);
$pages = stats_breakdown($db, $R, 'page_url', 10);
$refs = stats_breakdown($db, $R, 'ref_host', 8, 'is_entry = 1');
$hours = stats_hours($db, $R);
$week = stats_weekdays($db, $R);
$since = stats_collect_since($db);

$f = ['ch' => (string)($_GET['ch'] ?? ''), 'dev' => (string)($_GET['dev'] ?? ''), 'q' => mb_substr(trim((string)($_GET['q'] ?? '')), 0, 80)];
$log = stats_log($db, $R, $f, (int)($_GET['p'] ?? 1));
$keep = ['range' => $R['key'], 'from' => $R['key'] === 'custom' ? $R['from'] : null, 'to' => $R['key'] === 'custom' ? $R['to'] : null];
$url = fn(array $o) => 'visits.php?' . http_build_query(array_filter($o + $keep + $f, fn($v) => $v !== null && $v !== ''));
seo_page_name('/', seo_pages($db));

$ratio = fn($n, $t) => $t ? round($n / $t * 100) : 0;
$delta = function ($now, $prev): string {
    $d = stats_delta($now, $prev);
    if ($d === null) return '<em class="eq">이전 기간 기록 없음</em>';
    if ($d == 0) return '<em class="eq">이전 기간과 같음</em>';
    return '<em class="' . ($d > 0 ? 'up' : 'down') . '">' . ($d > 0 ? '▲ ' : '▼ ') . abs(round($d)) . '%</em> 이전 기간 대비';
};
/* 도넛 — SVG 원 둘레를 stroke-dasharray 로 나눈다(그라디언트 아님) */
$donut = function (array $rows, int $total, string $center, string $label): string {
    $r = 55; $c = 2 * M_PI * $r; $at = 0; $h = '<div class="donut"><svg viewBox="0 0 132 132" aria-hidden="true"><circle cx="66" cy="66" r="55" class="k7"/>';
    foreach (array_values($rows) as $i => $x) {
        $len = $total ? (int)$x['uv'] / $total * $c : 0;
        $h .= '<circle cx="66" cy="66" r="55" class="k' . min($i, 6) . '" stroke-dasharray="' . round($len, 2) . ' ' . round($c - $len, 2) . '" stroke-dashoffset="' . round(-$at, 2) . '"/>';
        $at += $len;
    }
    return $h . '</svg><span><b>' . e($center) . '</b>' . e($label) . '</span></div>';
};
$hbars = function (array $rows, callable $label, bool $rank = false, int $total = 0): string {
    if (!$rows) return '<p class="empty-s">기록이 없습니다.</p>';
    $m = max(1, ...array_map(fn($x) => (int)$x['uv'], $rows));
    $h = $rank ? '<ol class="hbars hbars--rank">' : '<ul class="hbars">';
    foreach ($rows as $x) $h .= '<li>' . $label($x) . '<div><i style="width:' . round((int)$x['uv'] / $m * 100, 1) . '%"></i></div><b>' . ($total ? round((int)$x['uv'] / $total * 100) . '%' : number_format((int)$x['uv'])) . '</b></li>';
    return $h . ($rank ? '</ol>' : '</ul>');
};
$vbars = function (array $vals, array $labels, string $unit, bool $wide = false): string {
    $m = max(1, ...$vals); $top = max($vals);
    $h = '<div class="vbars2' . ($wide ? ' vbars2--24' : '') . '">';
    foreach ($vals as $i => $v) $h .= '<div title="' . e($labels[$i][0]) . ' · ' . number_format($v) . $unit . '"><i style="height:' . round($v / $m * 100, 1) . '%"' . ($v === $top && $v > 0 ? ' class="hot"' : '') . '></i><span>' . e($labels[$i][1]) . '</span></div>';
    return $h . '</div>';
};

$pageTitle = '방문자 통계'; $activeMenu = 'visits';
$pageLead = $R['label'] === STATS_RANGES['custom'] ? $R['label'] : $R['label'] . ' · ' . str_replace('-', '.', $R['from']) . ($R['days'] > 1 ? ' ~ ' . str_replace('-', '.', $R['to']) : '');
if ($R['key'] === 'custom') $pageLead = str_replace('-', '.', $R['from']) . ' ~ ' . str_replace('-', '.', $R['to']);
ob_start();
?>
<form class="range" method="get" aria-label="기간 선택">
  <div class="seg" role="group" aria-label="기간">
    <?php foreach (['today' => '오늘', '7d' => '7일', '30d' => '30일', '90d' => '90일'] as $k => $v): ?><a href="visits.php?range=<?= $k ?>"<?= $R['key'] === $k ? ' aria-current="page"' : '' ?>><?= $v ?></a><?php endforeach; ?>
  </div>
  <input type="hidden" name="range" value="custom">
  <label class="sr-only" for="from">시작일</label><input id="from" type="date" name="from" value="<?= e($R['from']) ?>" max="<?= date('Y-m-d') ?>">
  <span class="muted">~</span>
  <label class="sr-only" for="to">종료일</label><input id="to" type="date" name="to" value="<?= e($R['to']) ?>" max="<?= date('Y-m-d') ?>">
  <button class="btn btn--ghost btn--sm" type="submit">조회</button>
  <a class="btn btn--ghost btn--sm" href="https://analytics.google.com/" target="_blank" rel="noopener">GA4에서 자세히 보기 ↗</a>
</form>
<?php $pageActions = ob_get_clean(); ob_start(); ?>

<?php if ($since && $since > $R['from']): ?>
<p class="alert alert--info">유입 경로 · 기기 · 브라우저는 <b><?= e(str_replace('-', '.', $since)) ?></b>부터 수집했습니다. 그 이전 기간은 방문자 · 페이지뷰만 집계됩니다.</p>
<?php endif; ?>

<section class="stats" style="--n:2" aria-label="방문 지표">
  <div class="stat"><span class="stat__label">방문자</span><span class="stat__value"><?= number_format($cur['uv']) ?><small>명</small></span><span class="stat__helper"><?= $delta($cur['uv'], $prev['uv']) ?></span></div>
  <div class="stat"><span class="stat__label">페이지뷰</span><span class="stat__value"><?= number_format($cur['pv']) ?><small>회</small></span><span class="stat__helper"><?= $delta($cur['pv'], $prev['pv']) ?></span></div>
</section>

<section class="card">
  <div class="card__head"><h2><?= $R['gran'] === 'hour' ? '시간대별 추이' : '방문 추이' ?></h2><div class="legend"><span><i></i>방문자</span><span><i class="ink"></i>페이지뷰</span></div></div>
  <div class="card__body"><div class="chart" id="visitChart" aria-label="방문 추이 그래프"></div></div>
</section>

<section class="sheet sheet--3">
  <div class="pane">
    <div class="pane__head"><h2>유입 경로</h2></div>
    <div class="pane__body">
      <?php if (!$entries): ?><p class="empty-s">기록이 없습니다.</p><?php else: ?>
      <div class="donut-wrap"><?= $donut($channels, $entries, number_format($entries), '방문') ?>
        <ul class="legend-list"><?php foreach ($channels as $i => $x): ?>
          <li><a href="<?= e($url(['ch' => $x['k'], 'p' => null])) ?>#log"><i class="k<?= min($i, 6) ?>"></i><?= e(CH_LABEL[$x['k']] ?? $x['k']) ?><b><?= $ratio($x['uv'], $entries) ?>%</b><small><?= number_format($x['uv']) ?></small></a></li>
        <?php endforeach; ?></ul>
      </div>
      <?php endif; ?>
    </div>
  </div>
  <div class="pane">
    <div class="pane__head"><h2>기기</h2></div>
    <div class="pane__body">
      <?php if (!$devTotal): ?><p class="empty-s">기록이 없습니다.</p><?php else: ?>
      <div class="donut-wrap"><?= $donut($devices, $devTotal, $ratio($mobile, $devTotal) . '%', '모바일') ?>
        <ul class="legend-list"><?php foreach ($devices as $i => $x): ?>
          <li><a href="<?= e($url(['dev' => $x['k'], 'p' => null])) ?>#log"><i class="k<?= min($i, 6) ?>"></i><?= e(DEV_LABEL[$x['k']] ?? $x['k']) ?><b><?= $ratio($x['uv'], $devTotal) ?>%</b><small><?= number_format($x['uv']) ?></small></a></li>
        <?php endforeach; ?></ul>
      </div>
      <?php endif; ?>
    </div>
  </div>
  <div class="pane">
    <div class="pane__head"><h2>브라우저</h2></div>
    <div class="pane__body"><?= $hbars($browsers, fn($x) => '<span>' . e($x['k']) . '</span>', false, $devTotal) ?></div>
  </div>
</section>

<section class="sheet sheet--7-5" style="align-items:stretch">
  <div class="pane">
    <div class="pane__head"><h2>많이 본 페이지</h2><span class="muted" style="font-size:14px">방문자 기준 상위 10</span></div>
    <div class="pane__body"><?= $hbars($pages, function ($x) use ($url) { [$n, $t] = seo_page_name($x['k']); return '<a href="' . e($url(['q' => $x['k'], 'p' => null, 'ch' => null, 'dev' => null])) . '#log" title="' . e($x['k']) . '">' . e($n) . '<small>' . e($t) . '</small></a>'; }, true) ?></div>
  </div>
  <div class="pane">
    <div class="pane__head"><h2>유입 사이트</h2><span class="muted" style="font-size:14px">검색엔진 · 소셜 · 링크</span></div>
    <div class="pane__body"><?= $refs ? $hbars($refs, fn($x) => '<span title="' . e($x['k']) . '">' . e($x['k']) . '</span>') : '<p class="empty-s">다른 사이트에서 들어온 기록이 없습니다.</p>' ?></div>
  </div>
</section>

<section class="sheet sheet--2">
  <div class="pane">
    <div class="pane__head"><h2>시간대별 페이지뷰</h2><span class="muted" style="font-size:14px">0시 ~ 23시</span></div>
    <div class="pane__body"><?= $vbars($hours, array_map(fn($h) => [$h . '시', $h % 3 === 0 ? (string)$h : ''], range(0, 23)), '회', true) ?></div>
  </div>
  <div class="pane">
    <div class="pane__head"><h2>요일별 페이지뷰</h2></div>
    <div class="pane__body"><?= $vbars($week, array_map(fn($d) => [$d . '요일', $d], ['월', '화', '수', '목', '금', '토', '일']), '회') ?></div>
  </div>
</section>

<section class="card" id="log">
  <div class="card__head">
    <h2>방문자 로그 <small><?= number_format($log['total']) ?>건</small></h2>
    <form class="filters" method="get">
      <?php foreach ($keep as $k => $v): if ($v !== null): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e((string)$v) ?>"><?php endif; endforeach; ?>
      <label class="sr-only" for="fch">유입 경로</label>
      <select id="fch" name="ch"><option value="">유입 전체</option><?php foreach (CH_LABEL as $k => $v): ?><option value="<?= $k ?>"<?= $f['ch'] === $k ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select>
      <label class="sr-only" for="fdev">기기</label>
      <select id="fdev" name="dev"><option value="">기기 전체</option><?php foreach (DEV_LABEL as $k => $v): ?><option value="<?= $k ?>"<?= $f['dev'] === $k ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select>
      <label class="sr-only" for="fq">페이지 · 유입 사이트 검색</label><input id="fq" type="search" name="q" value="<?= e($f['q']) ?>" placeholder="페이지 · 유입 사이트">
      <button class="btn btn--ghost btn--sm" type="submit">적용</button>
      <?php if ($f['ch'] !== '' || $f['dev'] !== '' || $f['q'] !== ''): ?><a class="btn btn--ghost btn--sm" href="<?= e($url(['ch' => null, 'dev' => null, 'q' => null, 'p' => null])) ?>#log">초기화</a><?php endif; ?>
    </form>
  </div>
  <?php if (!$log['rows']): ?><p class="empty">조건에 맞는 기록이 없습니다.</p><?php else: ?>
  <div class="table-wrap"><table class="table table--compact">
    <thead><tr><th>시각</th><th>페이지</th><th>유입</th><th class="hide-m">기기 · 브라우저</th><th class="hide-m" title="IP 원문은 저장하지 않습니다. 날짜·솔트를 섞은 해시의 앞 6자리">방문자 ID</th></tr></thead>
    <tbody><?php foreach ($log['rows'] as $x): [$pn, $pt] = seo_page_name($x['page_url']); ?>
      <tr>
        <td class="tnum muted nowrap"><?= e(str_replace('-', '.', substr($x['created_at'], 5, 11))) ?></td>
        <td><b style="font-weight:500"><?= e($pn) ?></b> <span class="tag"><?= e($pt) ?></span><span class="cell-sub code"><?= e($x['page_url']) ?></span></td>
        <td><?= e(CH_LABEL[$x['channel']] ?? '–') ?><?php if ($x['ref_host'] || $x['utm_campaign']): ?><span class="cell-sub"><?= e($x['ref_host'] ?: 'utm: ' . $x['utm_campaign']) ?></span><?php endif; ?></td>
        <td class="hide-m"><?= e(DEV_LABEL[$x['device']] ?? '–') ?><span class="cell-sub"><?= e(trim($x['browser'] . ' · ' . $x['os'], ' ·')) ?></span></td>
        <td class="hide-m muted code"><?= e(substr($x['ip_hash'], 0, 6)) ?></td>
      </tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <?php if ($log['pages'] > 1): ?><nav class="pagination" aria-label="로그 페이지">
    <?php for ($i = max(1, $log['page'] - 4); $i <= min($log['pages'], $log['page'] + 4); $i++): ?><a href="<?= e($url(['p' => $i])) ?>#log"<?= $i === $log['page'] ? ' aria-current="page"' : '' ?>><?= $i ?></a><?php endfor; ?>
  </nav><?php endif; ?>
  <?php endif; ?>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  drawLine(document.getElementById('visitChart'), <?= json_encode($series, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>,
    { keys: [{ k: 'uv', name: '방문자', cls: 's-main' }, { k: 'pv', name: '페이지뷰', cls: 's-prev' }] });
});
</script>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
