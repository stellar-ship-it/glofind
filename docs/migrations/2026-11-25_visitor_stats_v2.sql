-- 글로파인드 — 방문 통계 확장 (2026-11-25)
-- 대상: 카페24 MySQL. 관리자에 로그인하면 같은 내용이 자동으로 적용된다(api/db.php migrate()).
-- 자동 적용이 실패했거나 phpMyAdmin 으로 먼저 적용하고 싶을 때만 아래를 순서대로 실행한다.
-- 이미 있는 컬럼에서 "Duplicate column" 오류가 나면 그 줄은 건너뛰면 된다.

ALTER TABLE visitor_stats ADD COLUMN ref_host     VARCHAR(190) DEFAULT '';
ALTER TABLE visitor_stats ADD COLUMN utm_source   VARCHAR(100) DEFAULT '';
ALTER TABLE visitor_stats ADD COLUMN utm_medium   VARCHAR(100) DEFAULT '';
ALTER TABLE visitor_stats ADD COLUMN utm_campaign VARCHAR(150) DEFAULT '';
ALTER TABLE visitor_stats ADD COLUMN device       VARCHAR(10)  DEFAULT '';
ALTER TABLE visitor_stats ADD COLUMN browser      VARCHAR(30)  DEFAULT '';
ALTER TABLE visitor_stats ADD COLUMN os           VARCHAR(30)  DEFAULT '';
ALTER TABLE visitor_stats ADD COLUMN lang         VARCHAR(10)  DEFAULT '';
ALTER TABLE visitor_stats ADD COLUMN is_entry     TINYINT NOT NULL DEFAULT 0;
ALTER TABLE visitor_stats ADD COLUMN channel      VARCHAR(20)  DEFAULT '';
CREATE INDEX idx_visit_date_page ON visitor_stats (visit_date, page_url(120));

-- 기존 행의 user_agent 원문 → 기기·브라우저·OS 변환과 원문 삭제는 PHP 가 한다(SQL 로는 UA 해석 불가).
-- 관리자에 한 번 로그인하면 끝난다. 아래 줄은 그 작업이 끝났다는 표시 — 직접 실행하지 않는다.
-- INSERT INTO settings (skey, svalue) VALUES ('schema_version', '2026112502') ON DUPLICATE KEY UPDATE svalue = VALUES(svalue);
