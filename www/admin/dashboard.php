<?php
/* 대시보드 — 우리가 만든 관리자(jace·samineng) index.php 와 같은 구성: 인사말 → 지표 카드 4 → 방문자 추이 + 기간별 수치(합계 줄) → 최근 방문 → 최근 문의 · 최근 수정 콘텐츠 */
require_once __DIR__ . '/config.php';
require_admin_auth();
require_once __DIR__ . '/lib/stats.php';
require_once __DIR__ . '/lib/seo.php';

$db = get_db();
$today = new DateTimeImmutable('today');
$T = fn(int $back) => $today->modify("-$back days")->format('Y-m-d');

/* 일자별 1년치 한 번에 → 일간 14일 · 주간 12주 · 월간 12개월로 묶는다 */
$map = [];
foreach ($db->all('SELECT visit_date AS d, COUNT(*) AS pv, COUNT(DISTINCT ip_hash) AS uv FROM visitor_stats WHERE visit_date >= :f GROUP BY visit_date', [':f' => $T(370)]) as $r) $map[substr($r['d'], 0, 10)] = $r;
$sum = function (DateTimeImmutable $a, DateTimeImmutable $b) use ($map): array {
    $uv = $pv = 0; for ($d = $a; $d <= $b; $d = $d->modify('+1 day')) { $k = $d->format('Y-m-d'); $uv += (int)($map[$k]['uv'] ?? 0); $pv += (int)($map[$k]['pv'] ?? 0); }
    return ['uv' => $uv, 'pv' => $pv];
};
$wd = ['일', '월', '화', '수', '목', '금', '토'];
$series = ['day' => [], 'week' => [], 'month' => []];
for ($i = 13; $i >= 0; $i--) { $d = $today->modify("-$i days"); $series['day'][] = ['label' => $d->format('n/j'), 'tip' => $d->format('Y.m.d') . ' (' . $wd[(int)$d->format('w')] . ')'] + $sum($d, $d); }
$mon = $today->modify('monday this week');
for ($i = 11; $i >= 0; $i--) { $s = $mon->modify('-' . ($i * 7) . ' days'); $e = min($s->modify('+6 days'), $today); $series['week'][] = ['label' => $s->format('n/j'), 'tip' => $s->format('n/j') . ' – ' . $e->format('n/j')] + $sum($s, $e); }
$first = $today->modify('first day of this month');
for ($i = 11; $i >= 0; $i--) { $m = $first->modify("-$i months"); $series['month'][] = ['label' => $m->format('n월'), 'tip' => $m->format('Y년 n월')] + $sum($m, min($m->modify('last day of this month'), $today)); }

$todayV = $sum($today, $today); $yestV = $sum($today->modify('-1 day'), $today->modify('-1 day'));
$wk = $sum($today->modify('-6 days'), $today); $wkPrev = $sum($today->modify('-13 days'), $today->modify('-7 days'));
$monthV = $sum($first, $today);
$inq30 = (int)$db->value('SELECT COUNT(*) FROM inquiries WHERE created_at >= :f', [':f' => $T(29) . ' 00:00:00']);
$uv30 = $sum($today->modify('-29 days'), $today)['uv'];
$pending = $db->count('inquiries', ['status' => 'pending']);
$todayInq = (int)$db->value('SELECT COUNT(*) FROM inquiries WHERE created_at >= :t', [':t' => $today->format('Y-m-d') . ' 00:00:00']);
$published = $db->count('insights', ['is_published' => 1]);
$drafts = $db->count('insights', ['is_published' => 0]);
$seoN = seo_issue_count($db);
$recentInq = $db->all('SELECT id, company, name, service, status, created_at FROM inquiries ORDER BY created_at DESC LIMIT 5');
$recentIns = $db->all('SELECT id, slug, title, category, is_published, published_at, updated_at FROM insights ORDER BY COALESCE(updated_at, published_at) DESC LIMIT 5');
$recentVisits = $db->all('SELECT created_at, page_url, channel, ref_host, device FROM visitor_stats ORDER BY created_at DESC, id DESC LIMIT 8');
$services = service_labels(); $statuses = status_labels();
$pageNames = seo_pages($db); seo_page_name('/', $pageNames);
$delta = function ($now, $prev): string {
    $d = stats_delta($now, $prev);
    if ($d === null) return '<em class="eq">이전 기록 없음</em>';
    if ($d == 0) return '<em class="eq">변화 없음</em>';
    return '<em class="' . ($d > 0 ? 'up' : 'down') . '">' . ($d > 0 ? '▲ ' : '▼ ') . abs($d) . '%</em>';
};

$pageTitle = '대시보드'; $activeMenu = 'dashboard'; $pageHead = false;
ob_start();
?>
<p class="hello">오늘 <?= $today->format('Y.m.d') ?> (<?= $wd[(int)$today->format('w')] ?>) · 사이트 현황입니다.</p>

<section class="stats" aria-label="핵심 지표">
  <a class="stat" href="visits.php?range=today"><span class="stat__label">오늘 방문자</span><span class="stat__value"><?= number_format($todayV['uv']) ?><small>명</small></span></a>
  <a class="stat" href="inquiries.php?status=pending"><span class="stat__label">미처리 문의</span><span class="stat__value"><?= number_format($pending) ?><small>건</small></span></a>
  <a class="stat" href="insights.php"><span class="stat__label">발행 아티클</span><span class="stat__value"><?= number_format($published) ?><small>편</small></span></a>
  <a class="stat" href="seo.php"><span class="stat__label">SEO 점검 경고</span><span class="stat__value"><?= number_format($seoN['err'] + $seoN['warn']) ?><small>건</small></span></a>
</section>

<section class="sheet sheet--7-5">
  <div class="pane">
    <div class="pane__head">
      <h2>방문자 추이</h2>
      <div class="btn-group"><a class="more" href="visits.php">자세히 보기 →</a>
        <div class="seg" role="group" aria-label="단위"><button type="button" data-mode="day" aria-pressed="true">일간</button><button type="button" data-mode="week" aria-pressed="false">주간</button><button type="button" data-mode="month" aria-pressed="false">월간</button></div>
      </div>
    </div>
    <div class="pane__body">
      <div class="legend" style="margin-bottom:12px"><span><i></i>방문자</span><span><i class="ink"></i>페이지뷰</span><span id="rangeNote" style="margin-left:auto">최근 14일</span></div>
      <div class="chart" id="dashChart" aria-label="방문자 추이 그래프"></div>
    </div>
  </div>
  <div class="pane">
    <div class="pane__head"><h2>기간별 수치</h2><span class="muted" style="font-size:14px" id="periodNote">일간 · 최신순</span></div>
    <div class="table-wrap" style="max-height:330px; overflow:auto"><table class="table table--compact">
      <thead><tr><th>기간</th><th class="num">방문자</th><th class="num">페이지뷰</th><th class="num">증감</th></tr></thead>
      <tbody id="periodRows"></tbody>
    </table></div>
    <div class="sum">
      <div><span>오늘</span><b><?= number_format($todayV['uv']) ?></b></div>
      <div><span>최근 7일</span><b><?= number_format($wk['uv']) ?></b></div>
      <div><span>이번 달</span><b><?= number_format($monthV['uv']) ?></b></div>
    </div>
  </div>
</section>

<section class="card">
  <div class="card__head"><h2>최근 방문</h2><a class="card__link" href="visits.php#log">전체 보기</a></div>
  <?php if (!$recentVisits): ?><p class="empty">아직 방문 기록이 없습니다.</p><?php else: ?>
  <div class="table-wrap"><table class="table table--compact">
    <thead><tr><th>시각</th><th>페이지</th><th>유입</th><th class="hide-m">기기</th></tr></thead>
    <tbody><?php foreach ($recentVisits as $v): [$pn, $pt] = seo_page_name($v['page_url']); ?>
      <tr>
        <td class="tnum muted nowrap"><?= e(str_replace('-', '.', substr($v['created_at'], 5, 11))) ?></td>
        <td><b style="font-weight:500"><?= e($pn) ?></b> <span class="tag"><?= e($pt) ?></span></td>
        <td><?= e(CH_LABEL[$v['channel']] ?? '–') ?><?php if ($v['ref_host']): ?><span class="cell-sub"><?= e($v['ref_host']) ?></span><?php endif; ?></td>
        <td class="hide-m muted"><?= e(DEV_LABEL[$v['device']] ?? '–') ?></td>
      </tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <?php endif; ?>
</section>

<section class="sheet sheet--2" style="align-items:start">
  <div class="pane">
    <div class="pane__head"><h2>최근 문의</h2><a href="inquiries.php" class="card__link">전체 보기</a></div>
    <div class="table-wrap"><table class="table table--compact">
      <thead><tr><th>상태</th><th>회사 / 서비스</th><th class="hide-m">받은 날</th></tr></thead>
      <tbody>
      <?php if (!$recentInq): ?><tr><td colspan="3" class="empty">아직 들어온 문의가 없습니다.</td></tr><?php endif; ?>
      <?php foreach ($recentInq as $q): $st = $q['status']; ?>
        <tr>
          <td><span class="badge badge--<?= $st === 'completed' ? 'done' : ($st === 'in_progress' ? 'progress' : 'pending') ?>"><?= e($statuses[$st] ?? $st) ?></span></td>
          <td><a href="inquiries.php?open=<?= (int)$q['id'] ?>" class="row-link"><?= e($services[$q['service']] ?? $q['service']) ?> · <?= e($q['company']) ?></a><span class="cell-sub"><?= e($q['name']) ?></span></td>
          <td class="hide-m muted tnum nowrap"><?= e(str_replace('-', '.', substr($q['created_at'], 0, 10))) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
  <div class="pane">
    <div class="pane__head"><h2>최근 수정한 인사이트</h2><a href="insights.php" class="card__link">인사이트 관리</a></div>
    <ul class="mini">
    <?php foreach ($recentIns as $i): ?>
      <li><a href="insight_edit.php?id=<?= (int)$i['id'] ?>"><?= e($i['title']) ?></a><span class="tag"><?= e($i['category']) ?></span><?php if (!$i['is_published']): ?><span class="tag">임시저장</span><?php endif; ?><time><?= e(str_replace('-', '.', substr((string)($i['updated_at'] ?: $i['published_at']), 0, 10))) ?></time></li>
    <?php endforeach; ?>
    </ul>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var data = <?= json_encode($series, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
  var note = { day: ['최근 14일', '일간 · 최신순'], week: ['최근 12주', '주간 · 최신순'], month: ['최근 12개월', '월간 · 최신순'] };
  var el = document.getElementById('dashChart'), tbody = document.getElementById('periodRows');
  var opts = { keys: [{ k: 'uv', name: '방문자', cls: 's-main' }, { k: 'pv', name: '페이지뷰', cls: 's-prev' }] };
  function render(mode) {
    var rows = data[mode];
    drawLine(el, rows, opts);
    document.getElementById('rangeNote').textContent = note[mode][0];
    document.getElementById('periodNote').textContent = note[mode][1];
    var html = '';
    for (var i = rows.length - 1; i >= 0; i--) {
      var r = rows[i], p = rows[i - 1], d = p && p.uv ? Math.round((r.uv - p.uv) / p.uv * 100) : null;
      html += '<tr><td>' + escapeHtml(r.tip) + '</td><td class="num">' + fmtNum(r.uv) + '</td><td class="num muted">' + fmtNum(r.pv) + '</td><td class="num">' +
        (d === null ? '<em class="eq">–</em>' : d === 0 ? '<em class="eq">0%</em>' : '<em class="' + (d > 0 ? 'up' : 'down') + '">' + (d > 0 ? '▲' : '▼') + Math.abs(d) + '%</em>') + '</td></tr>';
    }
    tbody.innerHTML = html;
  }
  document.querySelectorAll('[data-mode]').forEach(function (b) {
    b.addEventListener('click', function () {
      document.querySelectorAll('[data-mode]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      render(b.dataset.mode);
    });
  });
  render('day');
});
</script>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
