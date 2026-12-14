-- Suivi des messages de contact : statut de traitement + note interne.
ALTER TABLE messages
    ADD COLUMN status ENUM('new','in_progress','done') NOT NULL DEFAULT 'new' AFTER is_read,
    ADD COLUMN admin_note TEXT NULL AFTER status;
