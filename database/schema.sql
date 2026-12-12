-- ADCP : schema de la base de donnees (MySQL / MariaDB)
-- A importer via phpMyAdmin (InfinityFree) dans la base creee depuis le panneau.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name          VARCHAR(120) NOT NULL,
    email         VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('admin','editor') NOT NULL DEFAULT 'editor',
    active        TINYINT(1) NOT NULL DEFAULT 1,
    last_login    DATETIME NULL,
    totp_secret   VARCHAR(255) NULL,       -- cle 2FA chiffree (AES-256-GCM)
    totp_enabled  TINYINT(1) NOT NULL DEFAULT 0,
    totp_last_step BIGINT UNSIGNED NULL,   -- anti-rejeu des codes
    totp_recovery TEXT NULL,               -- empreintes des codes de secours
    created_at    DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS projects (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug         VARCHAR(160) NOT NULL,
    title        VARCHAR(200) NOT NULL,
    summary      VARCHAR(400) NOT NULL,
    description  TEXT NULL,
    domain       VARCHAR(30) NOT NULL,
    location     VARCHAR(150) NULL,
    period_label VARCHAR(100) NULL,
    extra_label  VARCHAR(150) NULL,
    status       ENUM('planned','ongoing','completed') NOT NULL DEFAULT 'ongoing',
    image        VARCHAR(40) NULL,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_by   INT UNSIGNED NULL,
    created_at   DATETIME NOT NULL,
    updated_at   DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_projects_slug (slug),
    KEY idx_projects_domain (domain, is_published)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS events (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug         VARCHAR(160) NOT NULL,
    title        VARCHAR(200) NOT NULL,
    summary      VARCHAR(400) NOT NULL,
    description  TEXT NULL,
    location     VARCHAR(150) NULL,
    starts_at    DATETIME NOT NULL,
    ends_at      DATETIME NULL,
    image        VARCHAR(40) NULL,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_by   INT UNSIGNED NULL,
    created_at   DATETIME NOT NULL,
    updated_at   DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_events_slug (slug),
    KEY idx_events_start (is_published, starts_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS articles (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug         VARCHAR(160) NOT NULL,
    title        VARCHAR(200) NOT NULL,
    excerpt      VARCHAR(500) NOT NULL,
    body         MEDIUMTEXT NULL,
    category     VARCHAR(30) NOT NULL,
    author       VARCHAR(120) NULL,
    location     VARCHAR(150) NULL,
    read_minutes TINYINT UNSIGNED NOT NULL DEFAULT 3,
    image        VARCHAR(40) NULL,
    is_featured  TINYINT(1) NOT NULL DEFAULT 0,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    published_at DATETIME NOT NULL,
    created_by   INT UNSIGNED NULL,
    created_at   DATETIME NOT NULL,
    updated_at   DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_articles_slug (slug),
    KEY idx_articles_pub (is_published, published_at),
    KEY idx_articles_cat (category, is_published)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS messages (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name       VARCHAR(120) NOT NULL,
    email      VARCHAR(190) NOT NULL,
    phone      VARCHAR(30) NULL,
    subject    VARCHAR(40) NOT NULL,
    region     VARCHAR(30) NULL,
    message    TEXT NOT NULL,
    is_read    TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_messages_read (is_read, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS partnership_offers (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    organization VARCHAR(160) NOT NULL,
    contact_name VARCHAR(120) NOT NULL,
    email        VARCHAR(190) NOT NULL,
    phone        VARCHAR(30) NULL,
    website      VARCHAR(255) NULL,
    type         VARCHAR(30) NOT NULL,
    proposal     TEXT NOT NULL,
    status       ENUM('new','reviewing','accepted','declined') NOT NULL DEFAULT 'new',
    admin_note   TEXT NULL,
    created_at   DATETIME NOT NULL,
    updated_at   DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_partner_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS rate_limits (
    id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    bucket     VARCHAR(40) NOT NULL,
    key_hash   CHAR(64) NOT NULL,
    created_at INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    KEY idx_rate (bucket, key_hash, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS audit_log (
    id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED NULL,
    action     VARCHAR(40) NOT NULL,
    entity     VARCHAR(40) NOT NULL,
    entity_id  INT UNSIGNED NULL,
    ip_hash    CHAR(64) NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_audit_date (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Statistiques de frequentation : aucune donnee personnelle (ni IP, ni cookie).
-- visitor_hash = empreinte qui change chaque jour : compte les visiteurs uniques
-- du jour sans jamais permettre de reconnaitre quelqu'un d'un jour a l'autre.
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
