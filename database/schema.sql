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
    session_epoch INT UNSIGNED NOT NULL DEFAULT 0, -- incremente pour couper toutes les sessions ouvertes
    created_at    DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS projects (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug         VARCHAR(160) NOT NULL,
    title        VARCHAR(200) NOT NULL,
    summary      VARCHAR(400) NOT NULL,
    description  MEDIUMTEXT NULL,
    domain       VARCHAR(30) NOT NULL,
    location     VARCHAR(150) NULL,
    period_label VARCHAR(100) NULL,
    extra_label  VARCHAR(150) NULL,
    status       ENUM('planned','ongoing','completed') NOT NULL DEFAULT 'ongoing',
    image        VARCHAR(40) NULL,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_by   INT UNSIGNED NULL,
    title_en VARCHAR(200) NULL,
    summary_en VARCHAR(400) NULL,
    description_en MEDIUMTEXT NULL,
    location_en VARCHAR(150) NULL,
    period_label_en VARCHAR(100) NULL,
    extra_label_en VARCHAR(150) NULL,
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
    description  MEDIUMTEXT NULL,
    location     VARCHAR(150) NULL,
    starts_at    DATETIME NOT NULL,
    ends_at      DATETIME NULL,
    image        VARCHAR(40) NULL,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_by   INT UNSIGNED NULL,
    title_en VARCHAR(200) NULL,
    summary_en VARCHAR(400) NULL,
    description_en MEDIUMTEXT NULL,
    location_en VARCHAR(150) NULL,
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
    title_en VARCHAR(200) NULL,
    excerpt_en VARCHAR(400) NULL,
    body_en MEDIUMTEXT NULL,
    location_en VARCHAR(150) NULL,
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
    status     ENUM('new','in_progress','done') NOT NULL DEFAULT 'new',
    admin_note TEXT NULL,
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
    target_hash CHAR(16) NULL,   -- empreinte HMAC de l'e-mail vise (jamais l'e-mail en clair)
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

-- Migration 003 : parametres, documents, indicateurs, galerie, equipe
CREATE TABLE IF NOT EXISTS settings (
    `key`      VARCHAR(60) NOT NULL,
    `value`    TEXT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS documents (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title         VARCHAR(200) NOT NULL,
    description   VARCHAR(400) NULL,
    category      VARCHAR(30) NOT NULL,
    year          SMALLINT UNSIGNED NULL,
    file          VARCHAR(64) NOT NULL,
    original_name VARCHAR(190) NOT NULL,
    mime          VARCHAR(100) NOT NULL,
    size          INT UNSIGNED NOT NULL,
    is_published  TINYINT(1) NOT NULL DEFAULT 1,
    created_by    INT UNSIGNED NULL,
    title_en VARCHAR(200) NULL,
    description_en VARCHAR(400) NULL,
    created_at    DATETIME NOT NULL,
    updated_at    DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_documents_pub (is_published, category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS project_indicators (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    project_id INT UNSIGNED NOT NULL,
    label      VARCHAR(200) NOT NULL,
    unit       VARCHAR(30) NULL,
    baseline   DECIMAL(14,2) NOT NULL DEFAULT 0,
    target     DECIMAL(14,2) NOT NULL,
    current    DECIMAL(14,2) NOT NULL DEFAULT 0,
    source     VARCHAR(150) NULL,
    sort_order SMALLINT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_indicators_project (project_id),
    CONSTRAINT fk_indicators_project FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS gallery_images (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    owner_type ENUM('projets','evenements') NOT NULL,
    owner_id   INT UNSIGNED NOT NULL,
    image      VARCHAR(64) NOT NULL,
    caption    VARCHAR(200) NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_gallery_owner (owner_type, owner_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS team_members (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name         VARCHAR(120) NOT NULL,
    role         VARCHAR(150) NOT NULL,
    description  VARCHAR(400) NULL,
    contact      VARCHAR(150) NULL,
    image        VARCHAR(64) NULL,
    legacy_photo VARCHAR(120) NULL,
    sort_order   SMALLINT NOT NULL DEFAULT 0,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_by   INT UNSIGNED NULL,
    role_en VARCHAR(150) NULL,
    description_en VARCHAR(400) NULL,
    created_at   DATETIME NOT NULL,
    updated_at   DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO team_members (name, role, description, contact, legacy_photo, sort_order, is_published, created_at, updated_at) VALUES
('Fadimata Wallet Abdallah', 'Directrice Exécutive', 'Responsable de la mise en œuvre des programmes et de la coordination des projets.', 'adcp@ong-adcp.org', 'Photo/LaBlanche.jpeg', 1, 1, NOW(), NOW()),
('Aminata Diakité', 'Responsable Administratif et Financier', 'Gestion administrative, financière et rapportage des activités de l''association.', NULL, 'Photo/Aminata.jpeg', 2, 1, NOW(), NOW());
