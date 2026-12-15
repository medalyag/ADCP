-- Version anglaise du contenu (facultative : sans traduction, le francais est affiche).
ALTER TABLE projects
    ADD COLUMN title_en VARCHAR(200) NULL,
    ADD COLUMN summary_en VARCHAR(400) NULL,
    ADD COLUMN description_en MEDIUMTEXT NULL,
    ADD COLUMN location_en VARCHAR(150) NULL,
    ADD COLUMN period_label_en VARCHAR(100) NULL,
    ADD COLUMN extra_label_en VARCHAR(150) NULL;
ALTER TABLE articles
    ADD COLUMN title_en VARCHAR(200) NULL,
    ADD COLUMN excerpt_en VARCHAR(400) NULL,
    ADD COLUMN body_en MEDIUMTEXT NULL,
    ADD COLUMN location_en VARCHAR(150) NULL;
ALTER TABLE events
    ADD COLUMN title_en VARCHAR(200) NULL,
    ADD COLUMN summary_en VARCHAR(400) NULL,
    ADD COLUMN description_en MEDIUMTEXT NULL,
    ADD COLUMN location_en VARCHAR(150) NULL;
ALTER TABLE team_members
    ADD COLUMN role_en VARCHAR(150) NULL,
    ADD COLUMN description_en VARCHAR(400) NULL;
ALTER TABLE documents
    ADD COLUMN title_en VARCHAR(200) NULL,
    ADD COLUMN description_en VARCHAR(400) NULL;
ALTER TABLE projects MODIFY description MEDIUMTEXT NULL;
ALTER TABLE events MODIFY description MEDIUMTEXT NULL;
UPDATE team_members SET role_en = 'Executive Director', description_en = 'In charge of programme implementation and project coordination.' WHERE legacy_photo = 'Photo/LaBlanche.jpeg' AND role_en IS NULL;
UPDATE team_members SET role_en = 'Administrative and Financial Manager', description_en = 'Administrative and financial management and reporting of the association''s activities.' WHERE legacy_photo = 'Photo/Aminata.jpeg' AND role_en IS NULL;
