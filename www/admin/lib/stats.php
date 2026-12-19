<?php
/* 방문 통계 집계 — visitor_stats(방문 비컨) + inquiries(문의) 를 기간별로 묶는다.
   방언 회피: 날짜는 PHP 에서 만든 'Y-m-d' 문자열로 비교하고, SUBSTR·COUNT(DISTINCT 한 컬럼) 만 쓴다(MySQL·SQLite 공통).
   방문자 = COUNT(DISTINCT ip_hash). ip_hash 는 날짜가 섞여 날마다 바뀌므로 '일별 순방문자의 합'이 된다(같은 사람의 다른 날 방문은 따로 센다). */

const STATS_RANGES = ['today' => '오늘', '7d' => '최근 7일', '30d' => '최근 30일', '90d' => '최근 90일', 'custom' => '직접 지정'];

/* 기간 해석 — GET range/from/to → 비교 기간까지 계산 */
function stats_range(array $q): array {
    $today = new DateTimeImmutable('today');
    $key = isset(STATS_RANGES[$q['range'] ?? '']) ? $q['range'] : '30d';
    if ($key === 'custom') {
        $f = DateTimeImmutable::createFromFormat('!Y-m-d', (string)($q['from'] ?? ''));
        $t = DateTimeImmutable::createFromFormat('!Y-m-d', (string)($q['to'] ?? ''));
        if (!$f || !$t) { $key = '30d'; }
        else {
            if ($f > $t) [$f, $t] = [$t, $f];
            if ($t > $today) $t = $today;
            if ($f->diff($t)->days > 365) $f = $t->modify('-365 days');
            $from = $f; $to = $t;
        }
    }
    if ($key !== 'custom') {
        $days = ['today' => 0, '7d' => 6, '30d' => 29, '90d' => 89][$key];
        $from = $today->modify("-$days days"); $to = $today;
    }
    $span = $from->diff($to)->days + 1;
    $gran = $span === 1 ? 'hour' : ($span <= 92 ? 'day' : 'week');
    return [
        'key' => $key, 'from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d'), 'days' => $span, 'gran' => $gran,
        'prev_from' => $from->modify("-$span days")->format('Y-m-d'), 'prev_to' => $from->modify('-1 day')->format('Y-m-d'),
        'label' => $key === 'custom' ? $from->format('Y.m.d') . ' – ' . $to->format('Y.m.d') : STATS_RANGES[$key],
    ];
}

function stats_where(string $from, string $to, string $extra = ''): array {
    return [' WHERE visit_date >= :f AND visit_date <= :t' . ($extra ? " AND $extra" : ''), [':f' => $from, ':t' => $to]];
}

/* 핵심 지표 한 벌 */
function stats_totals(Database $db, string $from, string $to): array {
    [$w, $p] = stats_where($from, $to);
    $r = $db->one("SELECT COUNT(*) AS pv, COUNT(DISTINCT ip_hash) AS uv FROM visitor_stats$w", $p);
    $inq = (int)$db->value('SELECT COUNT(*) FROM inquiries WHERE created_at >= :f AND created_at <= :t', [':f' => "$from 00:00:00", ':t' => "$to 23:59:59"]);
    $uv = (int)$r['uv']; $pv = (int)$r['pv'];
    return ['uv' => $uv, 'pv' => $pv, 'ppv' => $uv ? round($pv / $uv, 2) : 0, 'inq' => $inq, 'cvr' => $uv ? round($inq / $uv * 100, 2) : 0];
}

/* 추이 — 시간/일/주 버킷. 이전 기간 값을 같은 위치에 붙인다 */
function stats_series(Database $db, array $R): array {
    $buckets = function (string $from, string $to) use ($db, $R): array {
        [$w, $p] = stats_where($from, $to);
        $ip = [':f' => "$from 00:00:00", ':t' => "$to 23:59:59"];
        $out = [];
        if ($R['gran'] === 'hour') {
            foreach ($db->all("SELECT SUBSTR(created_at, 12, 2) AS k, COUNT(*) AS pv, COUNT(DISTINCT ip_hash) AS uv FROM visitor_stats$w GROUP BY SUBSTR(created_at, 12, 2)", $p) as $r) $out[(int)$r['k']] = $r;
            foreach ($db->all('SELECT SUBSTR(created_at, 12, 2) AS k, COUNT(*) AS n FROM inquiries WHERE created_at >= :f AND created_at <= :t GROUP BY SUBSTR(created_at, 12, 2)', $ip) as $r) $out[(int)$r['k']]['inq'] = $r['n'];
            $list = [];
            for ($h = 0; $h < 24; $h++) $list[] = ['label' => $h . '시', 'uv' => (int)($out[$h]['uv'] ?? 0), 'pv' => (int)($out[$h]['pv'] ?? 0), 'inq' => (int)($out[$h]['inq'] ?? 0)];
            return $list;
        }
        $day = [];
        foreach ($db->all("SELECT visit_date AS k, COUNT(*) AS pv, COUNT(DISTINCT ip_hash) AS uv FROM visitor_stats$w GROUP BY visit_date", $p) as $r) $day[substr($r['k'], 0, 10)] = $r;
        foreach ($db->all('SELECT SUBSTR(created_at, 1, 10) AS k, COUNT(*) AS n FROM inquiries WHERE created_at >= :f AND created_at <= :t GROUP BY SUBSTR(created_at, 1, 10)', $ip) as $r) $day[$r['k']]['inq'] = $r['n'];
        $list = [];
        $d = new DateTimeImmutable($from); $end = new DateTimeImmutable($to);
        $step = $R['gran'] === 'week' ? 7 : 1;
        while ($d <= $end) {
            $uv = $pv = $inq = 0; $last = min($d->modify('+' . ($step - 1) . ' days'), $end);
            for ($x = $d; $x <= $last; $x = $x->modify('+1 day')) { $k = $x->format('Y-m-d'); $uv += (int)($day[$k]['uv'] ?? 0); $pv += (int)($day[$k]['pv'] ?? 0); $inq += (int)($day[$k]['inq'] ?? 0); }
            $list[] = ['label' => $step === 7 ? $d->format('n/j') . '~' : $d->format('n/j'), 'key' => $d->format('Y-m-d'), 'uv' => $uv, 'pv' => $pv, 'inq' => $inq];
            $d = $d->modify("+$step days");
        }
        return $list;
    };
    $cur = $buckets($R['from'], $R['to']);
    $prev = $buckets($R['prev_from'], $R['prev_to']);
    foreach ($cur as $i => &$c) { $c['p_uv'] = $prev[$i]['uv'] ?? 0; $c['p_pv'] = $prev[$i]['pv'] ?? 0; $c['p_inq'] = $prev[$i]['inq'] ?? 0; }
    return $cur;
}

/* 컬럼별 분해 — 방문자 많은 순 */
function stats_breakdown(Database $db, array $R, string $col, int $limit = 8, string $extra = ''): array {
    if (!preg_match('/^[a-z_]+$/', $col)) return [];
    [$w, $p] = stats_where($R['from'], $R['to'], trim("$col <> '' " . ($extra ? "AND $extra" : '')));
    return $db->all("SELECT $col AS k, COUNT(DISTINCT ip_hash) AS uv, COUNT(*) AS pv FROM visitor_stats$w GROUP BY $col ORDER BY uv DESC, pv DESC LIMIT $limit", $p);
}

const CH_LABEL = ['search' => '검색', 'ai' => 'AI 검색', 'social' => '소셜', 'ads' => '광고', 'email' => '이메일', 'referral' => '외부 링크', 'direct' => '직접 입력', 'internal' => '사이트 내 이동'];
const DEV_LABEL = ['desktop' => 'PC', 'mobile' => '모바일', 'tablet' => '태블릿'];
const LANG_LABEL = ['ko' => '한국어', 'en' => '영어', 'ja' => '일본어', 'zh' => '중국어', 'vi' => '베트남어', 'de' => '독일어', 'es' => '스페인어', 'fr' => '프랑스어', 'th' => '태국어', 'id' => '인도네시아어', 'ru' => '러시아어', 'pt' => '포르투갈어'];

/* 유입 경로 — 진입 행(is_entry=1)의 channel */
function stats_channels(Database $db, array $R): array {
    return stats_breakdown($db, $R, 'channel', 10, 'is_entry = 1');
}

function stats_campaigns(Database $db, array $R, int $limit = 8): array {
    [$w, $p] = stats_where($R['from'], $R['to'], "is_entry = 1 AND utm_campaign <> ''");
    return $db->all("SELECT utm_campaign AS k, utm_source AS src, utm_medium AS med, COUNT(DISTINCT ip_hash) AS uv FROM visitor_stats$w GROUP BY utm_campaign, utm_source, utm_medium ORDER BY uv DESC LIMIT $limit", $p);
}

/* 문의 전환 — 문의자의 같은 날 진입 기록(ip_hash 일치)으로 유입 채널을 잇는다.
   ip_hash 는 날짜가 섞인 해시라 같은 날 안에서만 이어진다(다른 날 방문 후 문의는 '확인 불가'). */
function stats_conversions(Database $db, array $R): array {
    $inqs = $db->all('SELECT id, company, name, service, source_page, ip_hash, created_at, status FROM inquiries WHERE created_at >= :f AND created_at <= :t ORDER BY created_at DESC', [':f' => $R['from'] . ' 00:00:00', ':t' => $R['to'] . ' 23:59:59']);
    $byChannel = []; $byPage = [];
    foreach ($inqs as &$q) {
        $v = $q['ip_hash'] === '' ? null : $db->one('SELECT channel, ref_host, page_url FROM visitor_stats WHERE ip_hash = :h AND visit_date = :d AND is_entry = 1 ORDER BY id LIMIT 1', [':h' => $q['ip_hash'], ':d' => substr($q['created_at'], 0, 10)]);
        $q['channel'] = $v['channel'] ?? 'unknown';
        $q['ref_host'] = $v['ref_host'] ?? '';
        $q['entry'] = $v['page_url'] ?? '';
        $byChannel[$q['channel']] = ($byChannel[$q['channel']] ?? 0) + 1;
        $pg = $q['source_page'] ?: '(미기록)';
        $byPage[$pg] = ($byPage[$pg] ?? 0) + 1;
    }
    unset($q);
    arsort($byChannel); arsort($byPage);
    return ['list' => $inqs, 'channel' => $byChannel, 'page' => $byPage];
}

/* 시간대(0~23시) · 요일(월~일) 페이지뷰 */
function stats_hours(Database $db, array $R): array {
    [$w, $p] = stats_where($R['from'], $R['to']);
    $h = array_fill(0, 24, 0);
    foreach ($db->all("SELECT SUBSTR(created_at, 12, 2) AS k, COUNT(*) AS n FROM visitor_stats$w GROUP BY SUBSTR(created_at, 12, 2)", $p) as $r) $h[(int)$r['k']] = (int)$r['n'];
    return $h;
}
function stats_weekdays(Database $db, array $R): array {
    [$w, $p] = stats_where($R['from'], $R['to']);
    $d = array_fill(0, 7, 0);
    foreach ($db->all("SELECT visit_date AS k, COUNT(*) AS n FROM visitor_stats$w GROUP BY visit_date", $p) as $r) $d[(int)date('N', strtotime(substr($r['k'], 0, 10))) - 1] += (int)$r['n'];
    return $d;
}

/* 방문 로그 — 필터: ch 채널 · dev 기기 · q 페이지/유입 사이트 */
function stats_log(Database $db, array $R, array $f, int $page, int $per = 30): array {
    [$w, $p] = stats_where($R['from'], $R['to']);
    if (isset(CH_LABEL[$f['ch'] ?? ''])) { $w .= ' AND channel = :ch'; $p[':ch'] = $f['ch']; }
    if (isset(DEV_LABEL[$f['dev'] ?? ''])) { $w .= ' AND device = :dev'; $p[':dev'] = $f['dev']; }
    if (($f['q'] ?? '') !== '') { $w .= ' AND (page_url LIKE :q1 OR ref_host LIKE :q2)'; $p[':q1'] = $p[':q2'] = '%' . $f['q'] . '%'; }
    $total = (int)$db->value("SELECT COUNT(*) FROM visitor_stats$w", $p);
    $pages = max(1, (int)ceil($total / $per)); $page = min(max(1, $page), $pages);
    $rows = $db->all("SELECT created_at, page_url, channel, ref_host, utm_campaign, device, browser, os, lang, ip_hash FROM visitor_stats$w ORDER BY created_at DESC, id DESC LIMIT $per OFFSET " . (($page - 1) * $per), $p);
    return ['total' => $total, 'pages' => $pages, 'page' => $page, 'rows' => $rows];
}

/* 새 수집 항목(유입·기기 등)이 쌓이기 시작한 날 */
function stats_collect_since(Database $db): ?string {
    $v = $db->value("SELECT MIN(visit_date) FROM visitor_stats WHERE is_entry = 1");
    return $v ? substr((string)$v, 0, 10) : null;
}

function stats_delta($now, $prev): ?float {
    if (!$prev) return $now ? null : 0.0;
    return round(($now - $prev) / $prev * 100, 1);
}
