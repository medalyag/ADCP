-- Migration 001 : double authentification (2FA) des comptes admin.
-- A executer UNE SEULE FOIS dans phpMyAdmin si votre base existe deja.
-- (Une installation neuve avec schema.sql n'en a pas besoin.)
ALTER TABLE users
    ADD COLUMN totp_secret    VARCHAR(255) NULL AFTER last_login,
    ADD COLUMN totp_enabled   TINYINT(1) NOT NULL DEFAULT 0 AFTER totp_secret,
    ADD COLUMN totp_last_step BIGINT UNSIGNED NULL AFTER totp_enabled,
    ADD COLUMN totp_recovery  TEXT NULL AFTER totp_last_step;
