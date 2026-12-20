<?php
/* SEO 관리 — 페이지별 메타 덮어쓰기 · 메타 점검 · robots.txt · sitemap.xml
   원본: 각 페이지 파일의 $page['meta'] (손대지 않는다)
   덮어쓰기: settings.seo_overrides(JSON) → 저장할 때마다 /inc/seo-data.php 를 다시 쓴다.
   공개 페이지는 layout_head() 가 seo-data.php 만 읽어 <title>·description·OG·canonical·robots 를 바꾼다(실행 중 DB 접속 없음).
   백업·복원은 settings 에 들어 있으므로 자동으로 따라간다. */

/* 관리 대상 고정 페이지 — [경로, 이름, 구분] */
const SEO_STATIC = [
    ['/', '메인', '메인'],
    ['/about/', '회사 소개', '회사'],
    ['/services/', '서비스 전체', '서비스'],
    ['/services/gtm/', '해외 진출 전략 수립', '서비스'],
    ['/services/seo-geo-aeo/', 'SEO · GEO · AEO', '서비스'],
    ['/services/media/', '브랜드 미디어 운영', '서비스'],
    ['/services/ads/', '퍼포먼스 광고', '서비스'],
    ['/services/influencer/', '인플루언서 캠페인', '서비스'],
    ['/services/website/', '글로벌 홈페이지 제작', '서비스'],
    ['/cases/', '성공 사례', '회사'],
    ['/cases/healthcare/', '사례: 헬스케어', '사례'],
    ['/cases/foodwaste/', '사례: 환경설비', '사례'],
    ['/cases/appliance/', '사례: 가전', '사례'],
    ['/cases/robot/', '사례: 로봇', '사례'],
    ['/cases/vc/', '사례: 벤처투자', '사례'],
    ['/cases/kbeauty/', '사례: 화장품', '사례'],
    ['/cases/ai-search/', '사례: AI 검색 노출', '사례'],
    ['/works/printing/', '홈페이지: 인쇄 장비', '사례'],
    ['/works/gas-sensor/', '홈페이지: 가스 센서', '사례'],
    ['/works/compressed-air/', '홈페이지: 압축공기 설비', '사례'],
    ['/works/auto-parts/', '홈페이지: 자동차 부품', '사례'],
    ['/works/lifting/', '홈페이지: 인양 장비', '사례'],
    ['/works/marine/', '홈페이지: 해양 장비', '사례'],
    ['/contact/', '프로젝트 문의', '회사'],
    ['/insights/', '인사이트 목록', '인사이트'],
    ['/privacy/', '개인정보처리방침', '기타'],
];
const SEO_FIELDS = ['title', 'description', 'og_title', 'og_description', 'og_image', 'canonical', 'robots'];
/* 길이 기준(한글 기준 글자 수). 구글은 픽셀로 자르므로 한글은 영문의 약 절반에서 잘린다 */
const SEO_LEN = ['title' => [10, 40], 'description' => [50, 120]];

function seo_path_norm(string $p): string {
    $p = '/' . trim(parse_url($p, PHP_URL_PATH) ?? '', '/');
    return $p === '/' ? '/' : $p . '/';
}

/* 메타 HTML 조각 → 값 */
function seo_parse_meta(string $html): array {
    $get = function (string $re) use ($html): string {
        return preg_match($re, $html, $m) ? trim(html_entity_decode($m[1], ENT_QUOTES, 'UTF-8')) : '';
    };
    return [
        'title'          => $get('/<title>(.*?)<\/title>/is'),
        'description'    => $get('/<meta\s+name=["\']description["\']\s+content=["\'](.*?)["\']\s*\/?>/is'),
        'og_title'       => $get('/<meta\s+property=["\']og:title["\']\s+content=["\'](.*?)["\']\s*\/?>/is'),
        'og_description' => $get('/<meta\s+property=["\']og:description["\']\s+content=["\'](.*?)["\']\s*\/?>/is'),
        'og_image'       => $get('/<meta\s+property=["\']og:image["\']\s+content=["\'](.*?)["\']\s*\/?>/is'),
        'canonical'      => $get('/<link\s+rel=["\']canonical["\']\s+href=["\'](.*?)["\']\s*\/?>/is'),
        'robots'         => $get('/<meta\s+name=["\']robots["\']\s+content=["\'](.*?)["\']\s*\/?>/is'),
    ];
}

/* 파일에 적힌 원래 메타 — 고정 페이지는 소스에서, 인사이트 목록은 발행된 파일에서 읽는다 */
function seo_file_meta(string $path): array {
    $f = SITE_ROOT . ($path === '/' ? '' : rtrim($path, '/')) . '/index.php';
    if (!is_file($f)) return array_fill_keys(SEO_FIELDS, '');
    $src = (string)file_get_contents($f);
    $src = str_replace(["\\'", '\\\\'], ["'", '\\'], $src);   // var_export 로 쓴 파일(발행기)의 이스케이프 해제
    return seo_parse_meta($src);
}

function seo_overrides(Database $db): array {
    $o = json_decode((string)$db->setting('seo_overrides', '{}'), true);
    return is_array($o) ? $o : [];
}

/* 고정 페이지 + 발행 아티클 — 점검·목록에 쓰는 한 벌 */
function seo_pages(Database $db): array {
    $ov = seo_overrides($db); $out = [];
    foreach (SEO_STATIC as [$path, $name, $type]) {
        $base = seo_file_meta($path); $o = $ov[$path] ?? [];
        $eff = $base;
        foreach (SEO_FIELDS as $k) if (($o[$k] ?? '') !== '') $eff[$k] = $o[$k];
        $out[$path] = ['path' => $path, 'name' => $name, 'type' => $type, 'kind' => 'static', 'base' => $base, 'override' => $o, 'meta' => $eff,
                       'sitemap' => (int)($o['sitemap'] ?? ($path === '/privacy/' ? 0 : 1)), 'priority' => $o['priority'] ?? '', 'changefreq' => $o['changefreq'] ?? '',
                       'updated_at' => $o['updated_at'] ?? ''];
    }
    foreach ($db->all('SELECT id, slug, title, meta_title, description, hero_image, hero_alt, keywords, is_published, updated_at, published_at FROM insights WHERE is_published = 1 ORDER BY published_at DESC') as $a) {
        $path = '/insights/' . $a['slug'] . '/';
        $meta = ['title' => ($a['meta_title'] ?: $a['title']) . ' | Glofind', 'description' => (string)$a['description'], 'og_title' => $a['title'], 'og_description' => (string)$a['description'],
                 'og_image' => (string)$a['hero_image'], 'canonical' => SITE_URL . $path, 'robots' => 'index, follow'];
        $out[$path] = ['path' => $path, 'name' => $a['title'], 'type' => '아티클', 'kind' => 'insight', 'id' => (int)$a['id'], 'base' => $meta, 'override' => [], 'meta' => $meta,
                       'sitemap' => 1, 'priority' => '', 'changefreq' => '', 'updated_at' => (string)($a['updated_at'] ?: $a['published_at']),
                       'hero_alt' => (string)$a['hero_alt'], 'keywords' => (string)$a['keywords'], 'title_only' => $a['meta_title'] ?: $a['title']];
    }
    return $out;
}

/* 경로 → [이름, 구분] — 방문 통계의 페이지 표시용 */
function seo_page_name(string $path, ?array $pages = null): array {
    static $cache = null;
    if ($pages !== null) $cache = $pages;
    $p = seo_path_norm($path);
    if ($cache && isset($cache[$p])) return [$cache[$p]['name'], $cache[$p]['type']];
    foreach (SEO_STATIC as [$sp, $n, $t]) if ($sp === $p) return [$n, $t];
    if (str_starts_with($p, '/insights/')) return [trim(substr($p, 10), '/'), '아티클'];
    return [$path, '기타'];
}

/* 점검 — 페이지마다 [level, msg] 목록. level: err(누락) · warn(권장 범위 밖) */
function seo_audit(array $pages): array {
    $issues = []; $titles = []; $descs = [];
    foreach ($pages as $p) {
        $m = $p['meta']; $list = [];
        $noindex = stripos((string)$m['robots'], 'noindex') !== false;
        $t = $p['kind'] === 'insight' ? $p['title_only'] : $m['title'];
        if ($m['title'] === '') $list[] = ['err', '제목(title) 없음'];
        else {
            $n = mb_strlen($t);
            if ($n > SEO_LEN['title'][1]) $list[] = ['warn', "제목 {$n}자 — " . SEO_LEN['title'][1] . '자를 넘으면 검색 결과에서 잘림'];
            elseif ($n < SEO_LEN['title'][0]) $list[] = ['warn', "제목 {$n}자 — 너무 짧음"];
            $titles[$m['title']][] = $p['path'];
        }
        if ($m['description'] === '') $list[] = ['err', '설명(description) 없음'];
        else {
            $n = mb_strlen($m['description']);
            if ($n > SEO_LEN['description'][1]) $list[] = ['warn', "설명 {$n}자 — " . SEO_LEN['description'][1] . '자 이후는 잘림'];
            elseif ($n < SEO_LEN['description'][0]) $list[] = ['warn', "설명 {$n}자 — " . SEO_LEN['description'][0] . '자 이상 권장'];
            $descs[$m['description']][] = $p['path'];
        }
        if (!$noindex) {
            if ($m['canonical'] === '') $list[] = ['err', 'canonical 없음'];
            elseif (seo_path_norm($m['canonical']) !== $p['path']) $list[] = ['warn', 'canonical 이 다른 주소를 가리킴'];
            if ($m['og_image'] === '') $list[] = ['warn', 'OG 이미지 없음 — 공유 시 미리보기 이미지가 비어 보임'];
            if ($m['og_title'] === '') $list[] = ['warn', 'OG 제목 없음'];
        } elseif ($p['sitemap']) {
            $list[] = ['warn', 'noindex 인데 sitemap 에 포함됨'];
        }
        if ($p['kind'] === 'insight') {
            if (trim($p['hero_alt']) === '') $list[] = ['warn', '대표 이미지 대체 텍스트(alt) 없음'];
            if (trim($p['keywords']) === '') $list[] = ['warn', '키워드 없음'];
        }
        $issues[$p['path']] = $list;
    }
    foreach ([$titles, $descs] as $i => $group) foreach ($group as $paths) if (count($paths) > 1) foreach ($paths as $pp) $issues[$pp][] = ['warn', ($i ? '설명' : '제목') . '이 다른 페이지(' . count($paths) - 1 . '곳)와 같음'];
    return $issues;
}

function seo_issue_count(Database $db): array {
    $err = $warn = 0;
    foreach (seo_audit(seo_pages($db)) as $list) foreach ($list as [$lv]) $lv === 'err' ? $err++ : $warn++;
    return ['err' => $err, 'warn' => $warn];
}

/* /inc/seo-data.php — 공개 레이아웃이 읽는 덮어쓰기 값만 */
function seo_write_runtime(Database $db): void {
    $out = [];
    foreach (seo_overrides($db) as $path => $o) {
        $v = array_filter(array_intersect_key($o, array_flip(SEO_FIELDS)), fn($x) => (string)$x !== '');
        if ($v) $out[$path] = $v;
    }
    $php = "<?php\n/* 관리자 > SEO 관리에서 자동 생성 — 직접 고치지 않는다. 원본 메타는 각 페이지 파일, 덮어쓴 값만 여기 있다. */\nreturn " . var_export($out, true) . ";\n";
    if (file_put_contents(SITE_ROOT . '/inc/seo-data.php', $php, LOCK_EX) === false) throw new Exception('inc/seo-data.php 를 쓸 수 없습니다. inc 폴더 쓰기 권한을 확인하세요.');
}

function seo_save_override(Database $db, string $path, array $in): array {
    $path = seo_path_norm($path);
    $ok = false; foreach (SEO_STATIC as [$sp]) if ($sp === $path) $ok = true;
    if (!$ok) throw new Exception('관리 대상이 아닌 경로입니다.');
    $base = seo_file_meta($path); $o = [];
    foreach (SEO_FIELDS as $k) {
        $v = trim(preg_replace('/\s+/u', ' ', (string)($in[$k] ?? '')));
        if ($k === 'robots') $v = in_array($v, ['noindex, follow', 'noindex, nofollow', 'index, follow'], true) ? $v : '';
        if (in_array($k, ['og_image', 'canonical'], true) && $v !== '' && !preg_match('#^(https?://|/)#', $v)) throw new Exception(($k === 'canonical' ? 'canonical' : 'OG 이미지') . ' 는 https:// 또는 / 로 시작해야 합니다.');
        if (in_array($k, ['og_image', 'canonical'], true) && str_starts_with($v, '/')) $v = SITE_URL . $v;   // 공개 레이아웃은 절대 주소만 쓴다
        if ($v !== '' && $v !== $base[$k]) $o[$k] = mb_substr($v, 0, 500);   // 원본과 같으면 저장하지 않는다
    }
    $o['sitemap'] = !empty($in['sitemap']) ? 1 : 0;
    $pr = (string)($in['priority'] ?? '');
    if (preg_match('/^(0(\.\d)?|1(\.0)?)$/', $pr)) $o['priority'] = $pr;
    if (in_array($in['changefreq'] ?? '', ['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'], true)) $o['changefreq'] = $in['changefreq'];
    $o['updated_at'] = date('Y-m-d H:i:s');
    $all = seo_overrides($db); $all[$path] = $o;
    $db->setSetting('seo_overrides', json_encode($all, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    seo_write_runtime($db);
    return $o;
}

function seo_reset_override(Database $db, string $path): void {
    $all = seo_overrides($db); unset($all[seo_path_norm($path)]);
    $db->setSetting('seo_overrides', json_encode($all, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    seo_write_runtime($db);
}

/* ── robots.txt ── */
function seo_robots_default(): string {
    return "User-agent: *\nAllow: /\nDisallow: /privacy/\nDisallow: /admin/\nDisallow: /api/\n\nSitemap: " . SITE_URL . "/sitemap.xml\n";
}
function seo_robots_read(): string {
    $f = SITE_ROOT . '/robots.txt';
    return is_file($f) ? (string)file_get_contents($f) : seo_robots_default();
}
function seo_robots_check(string $txt): array {
    $w = [];
    if (preg_match('/^\s*Disallow:\s*\/\s*$/mi', $txt) && !preg_match('/^\s*Allow:\s*\/\s*$/mi', $txt)) $w[] = '"Disallow: /" — 사이트 전체가 검색에서 빠집니다.';
    if (!preg_match('/^\s*Sitemap:\s*https?:\/\//mi', $txt)) $w[] = 'Sitemap 줄이 없습니다. 검색엔진이 sitemap.xml 을 찾기 어렵습니다.';
    if (!preg_match('/^\s*User-agent:/mi', $txt)) $w[] = 'User-agent 줄이 없습니다.';
    if (!preg_match('/Disallow:\s*\/admin/i', $txt)) $w[] = '/admin/ 차단 줄이 없습니다(관리자는 noindex 헤더로도 막혀 있음).';
    return $w;
}
function seo_robots_save(string $txt): void {
    $txt = str_replace("\r\n", "\n", $txt);
    if (strlen($txt) > 20000) throw new Exception('robots.txt 가 너무 깁니다.');
    if (file_put_contents(SITE_ROOT . '/robots.txt', rtrim($txt) . "\n", LOCK_EX) === false) throw new Exception('robots.txt 를 쓸 수 없습니다. 쓰기 권한을 확인하세요.');
}

/* sitemap.xml 에서 실제로 나가는 주소 목록(검증용) */
function seo_sitemap_urls(): array {
    $f = SITE_ROOT . '/sitemap.xml';
    if (!is_file($f)) return [];
    preg_match_all('/<loc>(.*?)<\/loc>\s*<lastmod>(.*?)<\/lastmod>/', (string)file_get_contents($f), $m, PREG_SET_ORDER);
    return array_map(fn($x) => ['loc' => $x[1], 'lastmod' => $x[2]], $m);
}
