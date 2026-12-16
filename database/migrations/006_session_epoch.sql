-- Revocation des sessions apres changement de mot de passe / 2FA
ALTER TABLE users ADD COLUMN session_epoch INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE audit_log ADD COLUMN target_hash CHAR(16) NULL AFTER ip_hash;
