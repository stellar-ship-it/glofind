<?php
/* SEO 관리 API — save(페이지 메타 덮어쓰기) · reset(원래대로) · robots(저장) · sitemap(다시 생성) */
require_once __DIR__ . '/../config.php';
require_admin_auth();
verify_csrf();
require_once __DIR__ . '/../lib/seo.php';
require_once __DIR__ . '/../lib/publisher.php';
$db = get_db(); $in = json_input(); $action = $in['action'] ?? '';
$sitemap = function () use ($db): int {
    pub_write('sitemap.xml', pub_render_sitemap(pub_published($db), pub_seo_overrides($db)));
    return count(seo_sitemap_urls());
};
try {
    if ($action === 'save') {
        $o = seo_save_override($db, (string)($in['path'] ?? ''), (array)($in['data'] ?? []));
        json_out(['ok' => true, 'override' => $o, 'sitemap' => $sitemap()]);
    }
    if ($action === 'reset') {
        seo_reset_override($db, (string)($in['path'] ?? ''));
        json_out(['ok' => true, 'sitemap' => $sitemap()]);
    }
    if ($action === 'robots') {
        $txt = (string)($in['text'] ?? '');
        seo_robots_save($txt);
        json_out(['ok' => true, 'warnings' => seo_robots_check($txt)]);
    }
    if ($action === 'sitemap') {
        json_out(['ok' => true, 'count' => $sitemap()]);
    }
    json_out(['ok' => false, 'error' => '알 수 없는 요청입니다.'], 400);
} catch (Throwable $e) {
    error_log('[admin/seo] ' . $e->getMessage());
    json_out(['ok' => false, 'error' => $e->getMessage()], 500);
}
