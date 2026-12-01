CREATE DATABASE IF NOT EXISTS popcode CHARACTER SET utf8mb4;
USE popcode;
DROP TABLE IF EXISTS languages; DROP TABLE IF EXISTS admins;
CREATE TABLE languages(
 id INT AUTO_INCREMENT PRIMARY KEY,
 linguist_id INT NULL UNIQUE,            -- identifiant stable Linguist (anti-doublons)
 name VARCHAR(50) NOT NULL UNIQUE,       -- réponse attendue (minuscules)
 label VARCHAR(80) NOT NULL,             -- nom d'affichage
 type VARCHAR(30), color VARCHAR(9),
 extensions JSON, alternatives JSON,     -- réponses alternatives acceptées
 description TEXT, logo VARCHAR(200),
 active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP);
CREATE TABLE admins(id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL);
-- Compte admin : php bin/create_admin.php admin admin123
