-- Migration 002 : statistiques de frequentation (sans cookie, sans IP stockee).
-- A executer UNE SEULE FOIS dans phpMyAdmin si votre base existe deja.
CREATE TABLE IF NOT EXISTS page_views (
    id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    day          DATE NOT NULL,
    path         VARCHAR(190) NOT NULL,
    referrer     VARCHAR(120) NULL,
    device       ENUM('desktop','mobile','tablet') NOT NULL DEFAULT 'desktop',
    browser      VARCHAR(20) NOT NULL DEFAULT 'Autre',
    visitor_hash CHAR(32) NOT NULL,
    created_at   DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_views_day (day),
    KEY idx_views_path (day, path),
    KEY idx_views_visitor (day, visitor_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
