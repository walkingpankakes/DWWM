CREATE DATABASE IF NOT EXISTS taches_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE taches_db;

CREATE TABLE IF NOT EXISTS taches (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(150) NOT NULL,
  termine TINYINT(1) NOT NULL DEFAULT 0,
  date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO taches (titre, termine) VALUES
  ('Tester la connexion XAMPP en localhost', 1),
  ('Deployer le code sur Apache (192.168.56.10)', 0),
  ('Verifier l acces distant vers MySQL (192.168.56.11)', 0);