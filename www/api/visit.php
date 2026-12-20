<?php
/* 방문 기록 비컨 — 공개 페이지에서 sendBeacon 으로 호출. 응답 본문 없음.
   받는 값(JSON): p 경로 · r document.referrer · u 쿼리의 utm_* · e 진입 여부
   저장 원칙: IP 원문·UA 원문·리퍼러 전체 URL 은 남기지 않는다(→ api/db.php recordVisit). */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
http_response_code(204);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;

$raw  = file_get_contents('php://input', false, null, 0, 4096);
$data = json_decode((string)$raw, true);
if (!is_array($data)) $data = $_POST;
$page = preg_replace('/[^\x20-\x7E\p{L}\p{N}\/\-_.%]/u', '', (string)($data['p'] ?? ''));
$page = '/' . ltrim(explode('?', $page)[0], '/');
if ($page === '/' && ($data['p'] ?? '') === '') exit;
if (str_starts_with($page, '/admin') || str_starts_with($page, '/api')) exit;

$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
if ($ua === '' || preg_match('/bot|crawl|spider|slurp|facebookexternalhit|preview|headless|lighthouse|yeti|daum|bingpreview/i', $ua)) exit;

/* 외부 유입 호스트 — 같은 사이트 안의 이동은 비운다 */
$refHost = strtolower((string)parse_url((string)($data['r'] ?? ''), PHP_URL_HOST));
$selfHost = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
$siteHost = strtolower((string)parse_url(SITE_URL, PHP_URL_HOST));
$refHost = preg_replace('/^www\./', '', $refHost);
if ($refHost !== '' && ($refHost === preg_replace('/^www\./', '', $selfHost) || $refHost === preg_replace('/^www\./', '', $siteHost))) $refHost = '';
$refHost = mb_substr(preg_replace('/[^a-z0-9.\-]/', '', $refHost), 0, 190);

$utm = is_array($data['u'] ?? null) ? $data['u'] : [];
$clip = fn($v, $n) => mb_substr(trim(preg_replace('/[^\p{L}\p{N} ._\-+]/u', '', (string)$v)), 0, $n);
$lang = strtolower(substr(preg_replace('/[^A-Za-z\-]/', '', explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '')[0]), 0, 2));

try {
    get_db()->recordVisit($page, '', $ua, $_SERVER['REMOTE_ADDR'] ?? '', [
        'ref_host'     => $refHost,
        'utm_source'   => $clip($utm['source'] ?? '', 100),
        'utm_medium'   => strtolower($clip($utm['medium'] ?? '', 100)),
        'utm_campaign' => $clip($utm['campaign'] ?? '', 150),
        'lang'         => $lang,
        'is_entry'     => !empty($data['e']) ? 1 : 0,
    ]);
} catch (Throwable $e) {
    error_log('[visit] ' . $e->getMessage());
}
