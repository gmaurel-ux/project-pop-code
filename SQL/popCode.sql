-- ============================================================
-- Script de création de la base de données (MySQL / MariaDB)
-- Import : mysql -u root -p < database.sql
-- ============================================================

DROP DATABASE IF EXISTS langages_game;
CREATE DATABASE langages_game
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE langages_game;

-- ------------------------------------------------------------
-- Table User
-- ------------------------------------------------------------
CREATE TABLE `User` (
    user_id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    admin           BOOLEAN      NOT NULL DEFAULT FALSE,
    meilleur_score  INT          NOT NULL DEFAULT 0,
    meilleur_temps  INT          NOT NULL DEFAULT 0,   -- en secondes
    name            VARCHAR(50)  NOT NULL,
    password        VARCHAR(255) NOT NULL,             -- stocker un hash, jamais le mot de passe en clair
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_user_name (name)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table language
-- ------------------------------------------------------------
CREATE TABLE `language` (
    language_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name        VARCHAR(50)  NOT NULL,
    PRIMARY KEY (language_id),
    UNIQUE KEY uq_language_name (name)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table games
-- ------------------------------------------------------------
CREATE TABLE games (
    party_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id        INT UNSIGNED NOT NULL,
    nombre_erreur  INT          NOT NULL DEFAULT 0,
    score          INT          NOT NULL DEFAULT 0,
    temp           INT          NOT NULL DEFAULT 0,    -- en secondes
    PRIMARY KEY (party_id),
    CONSTRAINT fk_games_user
        FOREIGN KEY (user_id) REFERENCES `User` (user_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table de liaison : langages trouvés pendant une partie
-- (remplace le champ nom_des_language_trouver)
-- ------------------------------------------------------------
CREATE TABLE games_language (
    party_id    INT UNSIGNED NOT NULL,
    language_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (party_id, language_id),
    CONSTRAINT fk_gl_games
        FOREIGN KEY (party_id) REFERENCES games (party_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_gl_language
        FOREIGN KEY (language_id) REFERENCES `language` (language_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Données : les 25 langages
-- ------------------------------------------------------------
INSERT INTO `language` (name) VALUES
    ('html'),
    ('javascript'),
    ('css'),
    ('python'),
    ('java'),
    ('bash'),
    ('powershell'),
    ('php'),
    ('typescript'),
    ('c'),
    ('objective-c'),
    ('ruby'),
    ('go'),
    ('assembly'),
    ('swift'),
    ('kotlin'),
    ('r'),
    ('vba'),
    ('scala'),
    ('rust'),
    ('dart'),
    ('elixir'),
    ('clojure'),
    ('webassembly'),
    ('sql');