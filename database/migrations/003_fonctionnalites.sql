-- Migration 003 : parametres, documents, indicateurs de suivi-evaluation, galerie, equipe.
-- A executer UNE SEULE FOIS (ou : php tools/migrate.php).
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
    created_at   DATETIME NOT NULL,
    updated_at   DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO team_members (name, role, description, contact, legacy_photo, sort_order, is_published, created_at, updated_at) VALUES
('Fadimata Wallet Abdallah', 'Directrice Exécutive', 'Responsable de la mise en œuvre des programmes et de la coordination des projets.', 'adcp@ong-adcp.org', 'Photo/LaBlanche.jpeg', 1, 1, NOW(), NOW()),
('Aminata Diakité', 'Responsable Administratif et Financier', 'Gestion administrative, financière et rapportage des activités de l''association.', NULL, 'Photo/Aminata.jpeg', 2, 1, NOW(), NOW());
