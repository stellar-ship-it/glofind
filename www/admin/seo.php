<?php
/* SEO 관리 — 페이지 메타(덮어쓰기) · 인사이트 메타 점검 · sitemap.xml · robots.txt
   연결 방식은 lib/seo.php 머리말 참조: 원본은 페이지 파일, 덮어쓴 값만 /inc/seo-data.php → layout_head() 가 적용 */
require_once __DIR__ . '/config.php';
require_admin_auth();
require_once __DIR__ . '/lib/seo.php';

$db = get_db();
$pages = seo_pages($db);
$audit = seo_audit($pages);
$tab = in_array($_GET['tab'] ?? '', ['pages', 'insights', 'files'], true) ? $_GET['tab'] : 'pages';
$cnt = ['err' => 0, 'warn' => 0];
foreach ($audit as $l) foreach ($l as [$lv]) $cnt[$lv]++;
$static = array_filter($pages, fn($p) => $p['kind'] === 'static');
$insights = array_filter($pages, fn($p) => $p['kind'] === 'insight');
$insIssues = 0; foreach ($insights as $p) if ($audit[$p['path']]) $insIssues++;
$urls = seo_sitemap_urls();
$robots = seo_robots_read();
$robotsWarn = seo_robots_check($robots);
$writable = ['inc/seo-data.php' => is_writable(SITE_ROOT . '/inc/seo-data.php') || (!file_exists(SITE_ROOT . '/inc/seo-data.php') && is_writable(SITE_ROOT . '/inc')),
             'sitemap.xml' => is_writable(SITE_ROOT . '/sitemap.xml'), 'robots.txt' => is_writable(SITE_ROOT . '/robots.txt')];
$len = fn(string $s) => mb_strlen($s);
$lenCls = function (string $s, string $k) { $n = mb_strlen($s); [$lo, $hi] = SEO_LEN[$k]; return $n === 0 ? 'is-warn' : ($n > $hi || $n < $lo ? 'is-warn' : 'is-ok'); };
$issueBadge = function (array $l): string {
    if (!$l) return '<span class="badge badge--done">양호</span>';
    $e = count(array_filter($l, fn($x) => $x[0] === 'err')); $w = count($l) - $e;
    return ($e ? '<span class="badge badge--err">오류 ' . $e . '</span> ' : '') . ($w ? '<span class="badge badge--warn">경고 ' . $w . '</span>' : '');
};
$host = parse_url(SITE_URL, PHP_URL_HOST);

$pageTitle = 'SEO 관리'; $activeMenu = 'seo';
$pageLead = '검색 결과에 보이는 제목·설명, 공유 미리보기(OG), canonical, 색인 여부와 sitemap.xml · robots.txt 를 관리합니다.';
$pageActions = '<div class="seg" role="tablist" aria-label="SEO 메뉴">'
  . '<a href="seo.php?tab=pages"' . ($tab === 'pages' ? ' aria-current="page"' : '') . '>페이지 메타</a>'
  . '<a href="seo.php?tab=insights"' . ($tab === 'insights' ? ' aria-current="page"' : '') . '>인사이트 점검</a>'
  . '<a href="seo.php?tab=files"' . ($tab === 'files' ? ' aria-current="page"' : '') . '>sitemap · robots</a></div>';
ob_start();
?>
<section class="stats" style="--n:4" aria-label="SEO 현황">
  <div class="stat"><span class="stat__label">관리 페이지</span><span class="stat__value"><?= count($pages) ?><small>곳</small></span><span class="stat__helper">고정 <?= count($static) ?> · 아티클 <?= count($insights) ?></span></div>
  <div class="stat"><span class="stat__label">오류 (누락)</span><span class="stat__value"><?= $cnt['err'] ?><small>건</small></span><span class="stat__helper">제목 · 설명 · canonical 없음</span></div>
  <div class="stat"><span class="stat__label">경고</span><span class="stat__value"><?= $cnt['warn'] ?><small>건</small></span><span class="stat__helper">길이 · OG · 중복 · alt</span></div>
  <div class="stat"><span class="stat__label">sitemap.xml</span><span class="stat__value"><?= count($urls) ?><small>개 URL</small></span><span class="stat__helper"><?= $urls ? '최근 수정 ' . e(max(array_column($urls, 'lastmod'))) : '파일 없음' ?></span></div>
</section>

<?php if (in_array(false, $writable, true)): ?>
<p class="alert alert--error">쓰기 권한 없음: <?= e(implode(', ', array_keys(array_filter($writable, fn($w) => !$w)))) ?> — FTP 에서 해당 파일(또는 inc 폴더)을 쓰기 가능(644/755)으로 맞춰야 저장이 반영됩니다.</p>
<?php endif; ?>

<?php if ($tab === 'pages'): ?>
<section class="card">
  <div class="card__head"><h2>페이지 메타<small>고정 페이지 <?= count($static) ?>곳</small></h2><span class="note">원본은 각 페이지 파일. 여기서 바꾼 값만 덮어쓰고, '원래대로'로 언제든 되돌립니다.</span></div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>페이지</th><th>검색 결과 제목</th><th class="num">제목</th><th class="num">설명</th><th>색인</th><th>점검</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($static as $p): $m = $p['meta']; $noindex = stripos($m['robots'], 'noindex') !== false; ?>
      <tr>
        <td class="nowrap"><span class="tag"><?= e($p['type']) ?></span><b style="font-weight:500"><?= e($p['name']) ?></b><span class="cell-sub"><?= e($p['path']) ?><?= count(array_diff_key($p['override'], array_flip(['sitemap', 'priority', 'changefreq', 'updated_at']))) ? ' · <span style="color:var(--cyan-ink)">덮어씀</span>' : '' ?></span></td>
        <td style="max-width:360px"><span style="display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap"><?= e($m['title'] ?: '—') ?></span><span class="cell-sub" style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap"><?= e($m['description'] ?: '설명 없음') ?></span></td>
        <td class="num"><span class="count <?= $lenCls($m['title'], 'title') ?>"><?= $len($m['title']) ?></span></td>
        <td class="num"><span class="count <?= $lenCls($m['description'], 'description') ?>"><?= $len($m['description']) ?></span></td>
        <td class="nowrap"><span class="badge <?= $noindex ? 'badge--off' : 'badge--done' ?>"><?= $noindex ? 'noindex' : '색인' ?></span><span class="cell-sub">sitemap <?= $p['sitemap'] ? '포함' : '제외' ?></span></td>
        <td class="nowrap"><?= $issueBadge($audit[$p['path']]) ?></td>
        <td class="nowrap"><button type="button" class="btn btn--ghost btn--sm" data-edit="<?= e($p['path']) ?>">편집</button></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</section>

<div class="modal" id="seoModal" role="dialog" aria-modal="true" aria-labelledby="seoTitle">
  <div class="modal__box modal__box--wide">
    <div class="modal__head"><h2 id="seoTitle">페이지 메타 편집</h2><button type="button" class="modal__close" data-close="seoModal" aria-label="닫기">×</button></div>
    <div class="modal__body">
      <div class="grid-7-5">
        <div style="display:grid; gap:18px; align-content:start">
          <p class="micro">검색 결과</p>
          <div class="field"><label for="f_title">제목 (title) <span class="count" data-count="f_title" data-lim="title"></span></label><input type="text" id="f_title" data-k="title"><span class="hint">한글 <?= SEO_LEN['title'][0] ?>–<?= SEO_LEN['title'][1] ?>자. 비우면 원본을 씁니다.</span></div>
          <div class="field"><label for="f_description">설명 (description) <span class="count" data-count="f_description" data-lim="description"></span></label><textarea id="f_description" data-k="description" rows="3"></textarea><span class="hint">한글 <?= SEO_LEN['description'][0] ?>–<?= SEO_LEN['description'][1] ?>자. 검색 결과 아래 두 줄로 보입니다.</span></div>
          <div class="form-section"><p class="micro">공유 미리보기 (OG)</p>
            <div style="display:grid; gap:16px">
              <div class="field"><label for="f_og_title">OG 제목</label><input type="text" id="f_og_title" data-k="og_title"></div>
              <div class="field"><label for="f_og_description">OG 설명</label><textarea id="f_og_description" data-k="og_description" rows="2"></textarea></div>
              <div class="field"><label for="f_og_image">OG 이미지 주소</label><input type="text" id="f_og_image" data-k="og_image" placeholder="/assets/images/og-….jpg"><span class="hint">1200×630 권장. / 로 시작하면 <?= e(SITE_URL) ?> 를 붙입니다.</span></div>
            </div>
          </div>
          <div class="form-section"><p class="micro">색인 · sitemap</p>
            <div class="form-grid">
              <div class="field span-2"><label for="f_canonical">canonical</label><input type="text" id="f_canonical" data-k="canonical"><span class="hint">대표 주소. 보통 페이지 자신의 주소입니다.</span></div>
              <div class="field"><label for="f_robots">검색 노출</label><select id="f_robots" data-k="robots"><option value="">원본 그대로</option><option value="index, follow">노출 (index, follow)</option><option value="noindex, follow">숨김 (noindex, follow)</option><option value="noindex, nofollow">숨김 · 링크 무시 (noindex, nofollow)</option></select></div>
              <div class="field"><span class="label">sitemap.xml</span><label class="check" style="height:42px; color:var(--ink)"><input type="checkbox" id="f_sitemap"> 포함</label></div>
              <div class="field"><label for="f_priority">우선순위</label><select id="f_priority"><option value="">기본값</option><?php foreach (['1.0', '0.9', '0.8', '0.7', '0.6', '0.5', '0.3'] as $v): ?><option><?= $v ?></option><?php endforeach; ?></select></div>
              <div class="field"><label for="f_changefreq">변경 빈도</label><select id="f_changefreq"><option value="">기본값</option><?php foreach (['daily' => '매일', 'weekly' => '매주', 'monthly' => '매월', 'yearly' => '매년'] as $k => $v): ?><option value="<?= $k ?>"><?= $v ?></option><?php endforeach; ?></select></div>
            </div>
          </div>
        </div>
        <div style="display:grid; gap:18px; align-content:start">
          <p class="micro">미리보기</p>
          <div class="serp" aria-label="검색 결과 미리보기"><p class="serp__url" id="pvUrl"></p><p class="serp__title" id="pvTitle"></p><p class="serp__desc" id="pvDesc"></p></div>
          <div class="ogcard" aria-label="공유 미리보기"><div class="ogcard__img" id="pvImg">이미지 없음</div><div class="ogcard__body"><p class="ogcard__host"><?= e($host) ?></p><p class="ogcard__title" id="pvOgTitle"></p><p class="ogcard__desc" id="pvOgDesc"></p></div></div>
          <div><p class="micro" style="margin-bottom:8px">점검</p><ul class="issues" id="pvIssues"></ul></div>
        </div>
      </div>
    </div>
    <div class="modal__foot"><button type="button" class="btn btn--danger left" id="btnReset">원래대로</button><button type="button" class="btn btn--ghost" data-close="seoModal">취소</button><button type="button" class="btn btn--solid" id="btnSaveSeo">저장 · 반영</button></div>
  </div>
</div>
<?php endif; ?>

<?php if ($tab === 'insights'): ?>
<section class="card">
  <div class="card__head"><h2>인사이트 메타 점검<small>발행 <?= count($insights) ?>편 · 문제 있음 <?= $insIssues ?>편</small></h2><span class="note">아티클 메타는 아티클 편집 화면에서 고칩니다. 저장하면 페이지가 다시 발행됩니다.</span></div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>아티클</th><th class="num">제목</th><th class="num">설명</th><th>점검 결과</th><th></th></tr></thead>
    <tbody>
    <?php if (!$insights): ?><tr><td colspan="5" class="empty">발행된 아티클이 없습니다.</td></tr><?php endif; ?>
    <?php foreach ($insights as $p): $l = $audit[$p['path']]; ?>
      <tr>
        <td class="cell-main"><a href="insight_edit.php?id=<?= (int)$p['id'] ?>" class="row-link"><?= e($p['name']) ?></a><span class="cell-sub"><?= e($p['path']) ?></span></td>
        <td class="num"><span class="count <?= $lenCls($p['title_only'], 'title') ?>"><?= $len($p['title_only']) ?></span></td>
        <td class="num"><span class="count <?= $lenCls($p['meta']['description'], 'description') ?>"><?= $len($p['meta']['description']) ?></span></td>
        <td><?php if (!$l): ?><span class="badge badge--done">양호</span><?php else: ?><ul class="issues"><?php foreach ($l as [$lv, $msg]): ?><li class="<?= $lv ?>"><?= e($msg) ?></li><?php endforeach; ?></ul><?php endif; ?></td>
        <td class="nowrap"><a href="insight_edit.php?id=<?= (int)$p['id'] ?>" class="btn btn--ghost btn--sm">고치기</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</section>
<?php endif; ?>

<?php if ($tab === 'files'): ?>
<section class="grid-2">
  <div class="card">
    <div class="card__head"><h2>sitemap.xml<small><?= count($urls) ?>개 URL</small></h2><div class="btn-group"><a href="/sitemap.xml" target="_blank" rel="noopener" class="card__link">열기 →</a><button type="button" class="btn btn--sm" id="btnSitemap">다시 생성</button></div></div>
    <div class="card__body" style="padding-bottom:12px"><p class="note">아티클을 저장하거나 페이지 메타를 바꾸면 자동으로 다시 만듭니다. noindex 이거나 'sitemap 제외'인 페이지는 빠집니다.</p></div>
    <div class="table-wrap" style="max-height:520px; overflow:auto; border-top:1px solid var(--line-2)"><table class="table table--compact">
      <thead><tr><th>주소</th><th class="nowrap">수정일</th></tr></thead>
      <tbody><?php foreach ($urls as $u): ?><tr><td class="code" style="word-break:break-all"><?= e(str_replace(SITE_URL, '', $u['loc'])) ?></td><td class="muted num nowrap"><?= e($u['lastmod']) ?></td></tr><?php endforeach; ?></tbody>
    </table></div>
  </div>
  <div class="card">
    <div class="card__head"><h2>robots.txt</h2><div class="btn-group"><a href="/robots.txt" target="_blank" rel="noopener" class="card__link">열기 →</a></div></div>
    <div class="card__body" style="display:grid; gap:16px">
      <div class="field"><label for="robotsTxt">내용</label><textarea id="robotsTxt" class="mono" rows="12" spellcheck="false"><?= e($robots) ?></textarea></div>
      <ul class="issues" id="robotsWarn"><?php if (!$robotsWarn): ?><li class="ok">문제 없음</li><?php endif; ?><?php foreach ($robotsWarn as $w): ?><li><?= e($w) ?></li><?php endforeach; ?></ul>
      <div class="btn-group"><button type="button" class="btn btn--solid" id="btnRobots">저장</button><button type="button" class="btn btn--ghost" id="btnRobotsDefault">기본값 불러오기</button></div>
      <p class="note">관리자(/admin/)는 robots.txt 와 별개로 <b>X-Robots-Tag: noindex</b> 헤더로도 막혀 있습니다.</p>
    </div>
  </div>
</section>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var $ = function (id) { return document.getElementById(id); };
  <?php if ($tab === 'pages'): ?>
  var pages = <?= json_encode(array_map(fn($p) => ['path' => $p['path'], 'name' => $p['name'], 'base' => $p['base'], 'override' => $p['override'], 'sitemap' => $p['sitemap'], 'issues' => $audit[$p['path']]], array_values($static)), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?>;
  var LEN = <?= json_encode(SEO_LEN) ?>, SITE = <?= json_encode(SITE_URL) ?>;
  var keys = ['title', 'description', 'og_title', 'og_description', 'og_image', 'canonical', 'robots'], cur = null;
  function val(k) { var v = $('f_' + k).value.trim(); return v !== '' ? v : (cur.base[k] || ''); }
  function abs(u) { return u && u.charAt(0) === '/' ? SITE + u : u; }
  function preview() {
    $('pvUrl').textContent = (abs(val('canonical')) || SITE + cur.path).replace(/^https?:\/\//, '').replace(/\/$/, '').replace(/\//g, ' › ');
    $('pvTitle').textContent = val('title') || '(제목 없음)';
    $('pvDesc').textContent = val('description') || '(설명 없음 — 검색엔진이 본문에서 임의로 뽑습니다)';
    $('pvOgTitle').textContent = val('og_title') || val('title');
    $('pvOgDesc').textContent = val('og_description') || val('description');
    var img = abs(val('og_image')), box = $('pvImg');
    box.style.backgroundImage = img ? 'url("' + img.replace(SITE, '') + '")' : ''; box.textContent = img ? '' : '이미지 없음';
    document.querySelectorAll('[data-count]').forEach(function (c) {
      var k = c.getAttribute('data-lim'), n = val(k).length, lim = LEN[k];
      c.textContent = n + '자'; c.className = 'count ' + (n >= lim[0] && n <= lim[1] ? 'is-ok' : 'is-warn');
    });
    var iss = [], t = val('title').length, d = val('description').length;
    if (!t) iss.push(['err', '제목 없음']); else if (t > LEN.title[1]) iss.push(['warn', '제목 ' + t + '자 — 검색 결과에서 잘림']); else if (t < LEN.title[0]) iss.push(['warn', '제목이 너무 짧음']);
    if (!d) iss.push(['err', '설명 없음']); else if (d > LEN.description[1]) iss.push(['warn', '설명 ' + d + '자 — 뒷부분 잘림']); else if (d < LEN.description[0]) iss.push(['warn', '설명이 짧음 (' + LEN.description[0] + '자 이상 권장)']);
    var noindex = /noindex/i.test(val('robots'));
    if (!noindex && !val('og_image')) iss.push(['warn', 'OG 이미지 없음']);
    if (!noindex && !val('canonical')) iss.push(['err', 'canonical 없음']);
    if (noindex && $('f_sitemap').checked) iss.push(['warn', 'noindex 인데 sitemap 에 포함됨']);
    $('pvIssues').innerHTML = iss.length ? iss.map(function (i) { return '<li class="' + i[0] + '">' + escapeHtml(i[1]) + '</li>'; }).join('') : '<li class="ok">문제 없음</li>';
  }
  function open(path) {
    cur = pages.filter(function (p) { return p.path === path; })[0]; if (!cur) return;
    $('seoTitle').textContent = cur.name + ' — ' + cur.path;
    keys.forEach(function (k) { var f = $('f_' + k); f.value = cur.override[k] || ''; if (f.tagName !== 'SELECT') f.placeholder = cur.base[k] ? '원본: ' + cur.base[k] : '원본 없음'; });
    $('f_robots').options[0].textContent = '원본 그대로' + (cur.base.robots ? ' (' + cur.base.robots + ')' : ' (index)');
    $('f_sitemap').checked = !!cur.sitemap; $('f_priority').value = cur.override.priority || ''; $('f_changefreq').value = cur.override.changefreq || '';
    $('btnReset').disabled = !Object.keys(cur.override).length;
    preview(); openModal('seoModal');
  }
  document.addEventListener('click', function (e) { var b = e.target.closest('[data-edit]'); if (b) open(b.getAttribute('data-edit')); });
  document.querySelectorAll('#seoModal input, #seoModal textarea, #seoModal select').forEach(function (f) { f.addEventListener('input', preview); f.addEventListener('change', preview); });
  $('btnSaveSeo').addEventListener('click', function () {
    var data = { sitemap: $('f_sitemap').checked ? 1 : 0, priority: $('f_priority').value, changefreq: $('f_changefreq').value };
    keys.forEach(function (k) { data[k] = $('f_' + k).value; });
    var b = this; b.disabled = true;
    api('api/seo.php', { action: 'save', path: cur.path, data: data }).then(function () { toast('저장했습니다. 공개 페이지에 바로 반영됩니다.'); setTimeout(function () { location.reload(); }, 700); }).finally(function () { b.disabled = false; });
  });
  $('btnReset').addEventListener('click', function () {
    if (!confirm(cur.name + ' 의 덮어쓴 값을 지우고 페이지 파일의 원래 메타로 되돌립니다.')) return;
    api('api/seo.php', { action: 'reset', path: cur.path }).then(function () { toast('원래대로 되돌렸습니다.'); setTimeout(function () { location.reload(); }, 600); });
  });
  <?php endif; ?>
  <?php if ($tab === 'files'): ?>
  $('btnSitemap').addEventListener('click', function () { var b = this; b.disabled = true; api('api/seo.php', { action: 'sitemap' }).then(function (r) { toast('sitemap.xml 을 다시 만들었습니다 — URL ' + r.count + '개'); setTimeout(function () { location.reload(); }, 700); }).finally(function () { b.disabled = false; }); });
  $('btnRobotsDefault').addEventListener('click', function () { $('robotsTxt').value = <?= json_encode(seo_robots_default()) ?>; });
  $('btnRobots').addEventListener('click', function () {
    api('api/seo.php', { action: 'robots', text: $('robotsTxt').value }).then(function (r) {
      $('robotsWarn').innerHTML = r.warnings.length ? r.warnings.map(function (w) { return '<li>' + escapeHtml(w) + '</li>'; }).join('') : '<li class="ok">문제 없음</li>';
      toast('robots.txt 를 저장했습니다.');
    });
  });
  <?php endif; ?>
});
</script>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
