<?php
/* 로컬 개발 서버(php -S)용 라우터 — 실행: php -S localhost:8765 -t www dev/router.php — 아파치의 DirectorySlash 를 흉내낸다.
   /admin → /admin/ , /about → /about/ 처럼 폴더 요청에 슬래시를 붙여 준다. 그 외는 내장 서버 기본 처리. */
$root = dirname(__DIR__) . '/www';
$path = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
/* /_proto/ — dev/proto 의 리디자인 시안(로컬 전용). www 밖에 있어 서버에 올라가지 않는다 */
if (str_starts_with($path, '/_proto')) {
    $file = __DIR__ . '/proto' . (substr($path, 7) ?: '/');
    if (str_ends_with($file, '/')) $file .= 'index.html';
    if (!is_file($file)) { http_response_code(404); exit; }
    $types = ['html' => 'text/html; charset=utf-8', 'css' => 'text/css', 'js' => 'text/javascript', 'webp' => 'image/webp', 'jpg' => 'image/jpeg', 'png' => 'image/png', 'mp4' => 'video/mp4'];
    header('Content-Type: ' . ($types[pathinfo($file, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
    readfile($file);
    exit;
}
if ($path !== '/' && !str_ends_with($path, '/') && is_dir($root . $path)) {
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . $path . '/' . ($qs !== '' ? '?' . $qs : ''), true, 301);
    exit;
}
/* 영상 구간 요청: 내장 서버는 Range 를 지원하지 않아 사파리에서 영상이 재생되지 않는다 */
$file = realpath($root . $path);
if ($file && str_ends_with($file, '.mp4') && str_starts_with($file, realpath($root) . '/') && preg_match('/^bytes=(\d+)-(\d*)$/', $_SERVER['HTTP_RANGE'] ?? '', $m)) {
    $size = filesize($file);
    $from = (int) $m[1];
    $to = min($m[2] === '' ? $size - 1 : (int) $m[2], $size - 1);
    if ($from > $to) { http_response_code(416); header("Content-Range: bytes */$size"); exit; }
    http_response_code(206);
    header('Content-Type: video/mp4');
    header('Accept-Ranges: bytes');
    header("Content-Range: bytes $from-$to/$size");
    header('Content-Length: ' . ($to - $from + 1));
    $f = fopen($file, 'rb');
    fseek($f, $from);
    for ($left = $to - $from + 1; $left > 0 && !feof($f) && !connection_aborted(); $left -= 65536) echo fread($f, min(65536, $left));
    exit;
}
return false;
