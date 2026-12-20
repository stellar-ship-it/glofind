<?php
/* 발행기 — DB 의 insights 를 글마다 index.php 로 쓴다.
   파일에는 글 고유의 메타·본문만 들어가고, <head> 공통부·메뉴·푸터·스크립트는 /inc/layout.php 를 실행 시점에 불러온다.
   그래서 메뉴·푸터·태그를 고쳐도 재발행할 필요가 없다. 재발행은 글 내용·목록·사이트맵이 바뀔 때만 한다. */
require_once SITE_ROOT . '/inc/layout.php';
const PUB_STATIC_PAGES = [
    ['/', '1.0', 'weekly'], ['/about/', '0.8', 'monthly'], ['/cases/', '0.8', 'monthly'], ['/services/', '0.9', 'monthly'],
    ['/services/gtm/', '0.8', 'monthly'], ['/services/seo-geo-aeo/', '0.8', 'monthly'], ['/services/media/', '0.8', 'monthly'],
    ['/services/ads/', '0.8', 'monthly'], ['/services/influencer/', '0.8', 'monthly'],
    ['/services/website/', '0.8', 'monthly'], ['/contact/', '0.7', 'yearly'], ['/cases/healthcare/', '0.7', 'monthly'], ['/cases/foodwaste/', '0.7', 'monthly'],
    ['/cases/appliance/', '0.7', 'monthly'], ['/cases/robot/', '0.7', 'monthly'], ['/cases/vc/', '0.7', 'monthly'],
    ['/cases/kbeauty/', '0.7', 'monthly'], ['/cases/ai-search/', '0.7', 'monthly'], ['/works/printing/', '0.6', 'monthly'],
    ['/works/gas-sensor/', '0.6', 'monthly'], ['/works/compressed-air/', '0.6', 'monthly'], ['/works/auto-parts/', '0.6', 'monthly'],
    ['/works/lifting/', '0.6', 'monthly'], ['/works/marine/', '0.6', 'monthly'],
];
const PUB_STATIC_LASTMOD = '2026-12-20';

function pub_partial(string $name): string {
    return file_get_contents(__DIR__ . '/../templates/partials/' . $name . '.html');
}
function pub_url(string $slug): string { return SITE_URL . '/insights/' . $slug . '/'; }
function pub_abs(string $path): string { return str_starts_with($path, 'http') ? $path : SITE_URL . $path; }
function pub_date_kr(string $dt): string { return date('Y. m. d', strtotime($dt)); }
function pub_date_iso(string $dt): string { return date('Y-m-d', strtotime($dt)); }
function pub_text(string $html): string { return trim(html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8')); }
function pub_json(array $v): string { return json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); }

/* DB 행 → 템플릿용 배열 (JSON 필드 디코드, 본문 섹션 분할) */
function pub_prepare(array $r): array {
    $r['summary'] = json_decode($r['summary_json'] ?: '[]', true) ?: [];
    $r['faq']     = json_decode($r['faq_json'] ?: '[]', true) ?: [];
    $r['links']   = json_decode($r['links_json'] ?: '[]', true) ?: [];
    $r['sections'] = [];
    $chunks = preg_split('/(?=<h2[\s>])/i', trim((string)$r['body_html']));
    $n = 0;
    foreach ($chunks as $c) {
        $c = trim($c); if ($c === '') continue;
        $n++;
        preg_match('/<h2[^>]*>(.*?)<\/h2>/is', $c, $m);
        $r['sections'][] = ['id' => 'sec-' . $n, 'title' => isset($m[1]) ? pub_text($m[1]) : '섹션 ' . $n, 'html' => $c];
    }
    return $r;
}

/* 가운뎃점이 줄 맨 앞에 오지 않게 한다(화면에 보이는 글에만 쓴다) */
function pub_dots(string $s): string { return preg_replace('/(?<=\S)·(?=\S)/u', "\u{2060}·\u{200B}", $s); }

function pub_card(array $a): string {
    $h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    return '    <li data-c="' . $h($a['category']) . '"><a href="/insights/' . $h($a['slug']) . '/"><img src="' . $h($a['hero_image']) . '" alt="" width="1600" height="900" loading="lazy" decoding="async"><div>'
         . '<p class="tags">' . $h($a['category']) . '</p><h3>' . pub_dots($h($a['title'])) . '</h3><p>' . pub_dots($h($a['excerpt'])) . '</p>'
         . '<p class="tags"><time datetime="' . pub_date_iso($a['published_at']) . '">' . pub_date_kr($a['published_at']) . '</time> · ' . (int)$a['read_minutes'] . "분 읽기</p></div></a></li>\n";
}

function pub_related(array $self, array $all, int $n = 3): array {
    $same = []; $others = [];
    foreach ($all as $a) {
        if ($a['slug'] === $self['slug']) continue;
        if ($a['category'] === $self['category']) $same[] = $a; else $others[] = $a;
    }
    return array_slice(array_merge($same, $others), 0, $n);
}

/* 템플릿이 만든 $PAGE·$MAIN 을 파일용 PHP 소스($mode='php') 또는 바로 볼 HTML($mode='html', 관리자 미리보기)로 낸다 */
function pub_output(array $page, string $main, string $mode, int $depth): string {
    if ($mode === 'html') return layout_render($page, $main);
    $root = $depth > 1 ? "dirname(__DIR__, $depth)" : 'dirname(__DIR__)';
    return "<?php\n\$page = " . var_export($page, true) . ";\nrequire $root . '/inc/layout.php';\nlayout_head(\$page);\n?>\n"
         . str_replace('<?', '&lt;?', $main)   // 본문에 섞인 PHP 여는 태그가 실행되지 않게
         . "<?php layout_foot(\$page); ?>\n";
}

function pub_render_article(array $row, array $all, string $mode = 'html'): string {
    $a = pub_prepare($row);
    $related = pub_related($a, $all);
    include __DIR__ . '/../templates/article.php';
    return pub_output($PAGE, $MAIN, $mode, 2);
}

function pub_render_index(array $all, array $categories, string $mode = 'html'): string {
    $featured = null;
    foreach ($all as $a) if (!empty($a['is_featured'])) { $featured = $a; break; }
    if (!$featured && $all) $featured = $all[0];
    $list = array_values(array_filter($all, fn($a) => !$featured || $a['slug'] !== $featured['slug']));
    $counts = [];
    foreach ($all as $a) $counts[$a['category']] = ($counts[$a['category']] ?? 0) + 1;
    $cats = array_values(array_unique(array_merge($categories, array_keys($counts))));
    include __DIR__ . '/../templates/insights-index.php';
    return pub_output($PAGE, $MAIN, $mode, 1);
}

/* $ov: SEO 관리의 페이지별 설정(seo_overrides) — sitemap 제외·noindex·우선순위·변경 빈도·수정일을 반영한다 */
function pub_render_sitemap(array $all, array $ov = []): string {
    $x = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    $url = function (string $p, string $lastmod, string $cf, string $pr) use ($ov): string {
        $o = $ov[$p] ?? [];
        if (isset($o['sitemap']) && !$o['sitemap']) return '';
        if (stripos((string)($o['robots'] ?? ''), 'noindex') !== false) return '';
        if (!empty($o['updated_at']) && substr($o['updated_at'], 0, 10) > $lastmod) $lastmod = substr($o['updated_at'], 0, 10);
        return "  <url><loc>" . SITE_URL . $p . "</loc><lastmod>$lastmod</lastmod><changefreq>" . ($o['changefreq'] ?? $cf) . "</changefreq><priority>" . ($o['priority'] ?? $pr) . "</priority></url>\n";
    };
    foreach (PUB_STATIC_PAGES as [$p, $pr, $cf]) $x .= $url($p, PUB_STATIC_LASTMOD, $cf, $pr);
    $latest = $all ? pub_date_iso(max(array_map(fn($a) => $a['updated_at'] ?: $a['published_at'], $all))) : PUB_STATIC_LASTMOD;
    $x .= $url('/insights/', $latest, 'weekly', '0.8');
    foreach ($all as $a) $x .= "  <url><loc>" . pub_url($a['slug']) . "</loc><lastmod>" . pub_date_iso($a['updated_at'] ?: $a['published_at']) . "</lastmod><changefreq>monthly</changefreq><priority>0.7</priority></url>\n";
    return $x . "</urlset>\n";
}

function pub_seo_overrides(Database $db): array {
    $o = json_decode((string)$db->setting('seo_overrides', '{}'), true);
    return is_array($o) ? $o : [];
}

function pub_write(string $rel, string $content): string {
    $path = SITE_ROOT . '/' . ltrim($rel, '/');
    $dir = dirname($path);
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) throw new Exception("폴더를 만들 수 없습니다: $rel");
    if (file_put_contents($path, $content, LOCK_EX) === false) throw new Exception("파일을 쓸 수 없습니다: $rel");
    return $rel;
}

function pub_published(Database $db): array {
    return $db->all('SELECT * FROM insights WHERE is_published = 1 ORDER BY published_at DESC, id DESC');
}

/* 전체 재발행: 발행 글 파일 생성, 미발행 글 파일 제거, 목록·사이트맵 갱신. 쓴 파일 목록을 돌려준다. */
function publish_all(Database $db): array {
    $all = pub_published($db);
    $written = [];
    foreach ($all as $a) { $written[] = pub_write('insights/' . $a['slug'] . '/index.php', pub_render_article($a, $all, 'php')); pub_remove_legacy('insights/' . $a['slug']); }
    foreach ($db->all('SELECT slug FROM insights WHERE is_published = 0') as $d) pub_unpublish_file($d['slug']);
    $written[] = pub_write('insights/index.php', pub_render_index($all, insight_categories($db), 'php'));
    pub_remove_legacy('insights');
    $written[] = pub_write('sitemap.xml', pub_render_sitemap($all, pub_seo_overrides($db)));
    return $written;
}

function pub_unpublish_file(string $slug): void {
    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) return;
    $dir = SITE_ROOT . '/insights/' . $slug;
    foreach (['index.php', 'index.html'] as $f) if (file_exists("$dir/$f")) @unlink("$dir/$f");
    if (is_dir($dir)) @rmdir($dir);
}

/* 정적 발행 시절의 index.html 이 남아 있으면 지운다 (index.php 와 함께 있으면 옛 파일이 보일 수 있다) */
function pub_remove_legacy(string $relDir): void {
    $f = SITE_ROOT . '/' . trim($relDir, '/') . '/index.html';
    if (file_exists($f)) @unlink($f);
}
