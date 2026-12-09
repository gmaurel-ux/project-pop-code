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
-- Table admin (administrateurs du jeu)
-- ------------------------------------------------------------
CREATE TABLE `admin` (
    admin_id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name        VARCHAR(50)  NOT NULL,
    password    VARCHAR(255) NOT NULL,  -- stocker un hash
    email       VARCHAR(100) NOT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (admin_id),
    UNIQUE KEY uq_admin_name (name),
    UNIQUE KEY uq_admin_email (email)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table user (joueurs)
-- ------------------------------------------------------------
CREATE TABLE `user` (
    user_id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name            VARCHAR(50)  NOT NULL,
    password        VARCHAR(255) NOT NULL,  -- stocker un hash
    email           VARCHAR(100),
    meilleur_score  INT          NOT NULL DEFAULT 0,
    meilleur_temps  INT          NOT NULL DEFAULT 0,  -- en secondes
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_user_name (name),
    UNIQUE KEY uq_user_email (email)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table partie (parties de jeu jouées par un utilisateur)
-- ------------------------------------------------------------
CREATE TABLE `partie` (
    partie_id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id     INT UNSIGNED NOT NULL,
    nombre_erreur INT          NOT NULL DEFAULT 0,
    score       INT          NOT NULL DEFAULT 0,
    temp        INT          NOT NULL DEFAULT 0,    -- en secondes
    date_partie TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (partie_id),
    CONSTRAINT fk_partie_user
        FOREIGN KEY (user_id) REFERENCES `user` (user_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Données : administrateurs
-- ============================================================
INSERT INTO `admin` (name, password, email) VALUES
    ('admin_popcode', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@popcode.fr'),
    ('superadmin',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super@popcode.fr');

-- ============================================================
-- Données : utilisateurs
-- ============================================================
INSERT INTO `user` (name, password, email, meilleur_score, meilleur_temps) VALUES
    ('joueur1',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'joueur1@popcode.fr', 1250, 300),
    ('joueur2',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'joueur2@popcode.fr', 980, 420),
    ('joueur3',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'joueur3@popcode.fr', 760, 510),
    ('joueur4',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'joueur4@popcode.fr', 540, 380),
    ('joueur5',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'joueur5@popcode.fr', 320, 600);

-- ============================================================
-- Données : parties (référencent user)
-- ============================================================
INSERT INTO `partie` (user_id, nombre_erreur, score, temp) VALUES
    (1, 3, 1250, 300),
    (1, 5, 980, 450),
    (2, 2, 980, 420),
    (2, 4, 720, 500),
    (3, 1, 760, 510),
    (3, 6, 540, 480),
    (4, 3, 540, 380),
    (4, 7, 320, 600),
    (5, 2, 320, 600),
    (5, 4, 210, 550);

-- ============================================================
-- REQUÊTES : Jointures (JOIN)
-- ============================================================

-- 1. Détail d'une partie avec son utilisateur
SELECT
    p.partie_id,
    u.name AS joueur,
    p.score,
    p.nombre_erreur,
    p.temp,
    p.date_partie
FROM partie p
JOIN `user` u ON p.user_id = u.user_id;

-- 2. Toutes les parties d'un utilisateur donné (ex: user_id = 1)
SELECT
    p.partie_id,
    p.score,
    p.nombre_erreur,
    p.temp,
    p.date_partie
FROM partie p
WHERE p.user_id = 1
ORDER BY p.score DESC;

-- 3. Classement des joueurs par meilleur score
SELECT
    u.name,
    u.meilleur_score,
    u.meilleur_temps,
    COUNT(p.partie_id) AS nb_parties
FROM `user` u
LEFT JOIN partie p ON u.user_id = p.user_id
GROUP BY u.user_id, u.name, u.meilleur_score, u.meilleur_temps
ORDER BY u.meilleur_score DESC;

-- ============================================================
-- REQUÊTES : GET et filtres
-- ============================================================

-- GET : Récupérer toutes les parties avec infos joueur
SELECT p.partie_id, u.name AS joueur, p.score, p.temp, p.date_partie
FROM partie p
JOIN `user` u ON p.user_id = u.user_id
ORDER BY p.date_partie DESC;

-- GET : Récupérer une partie précise avec son joueur
SELECT
    p.partie_id,
    u.name AS joueur,
    p.score,
    p.nombre_erreur,
    p.temp,
    p.date_partie
FROM partie p
JOIN `user` u ON p.user_id = u.user_id
WHERE p.partie_id = 1;

-- Filtre : Parties avec un score supérieur à un seuil (ex: > 500)
SELECT p.partie_id, u.name AS joueur, p.score, p.temp
FROM partie p
JOIN `user` u ON p.user_id = u.user_id
WHERE p.score > 500
ORDER BY p.score DESC;

-- Filtre : Parties d'un joueur par nom
SELECT p.partie_id, p.score, p.nombre_erreur, p.temp, p.date_partie
FROM partie p
JOIN `user` u ON p.user_id = u.user_id
WHERE u.name = 'joueur1'
ORDER BY p.score DESC;

-- Filtre : Top N joueurs par meilleur score (ex: top 3)
SELECT name, meilleur_score, meilleur_temps
FROM `user`
ORDER BY meilleur_score DESC
LIMIT 3;
