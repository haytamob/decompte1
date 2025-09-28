
CREATE DATABASE IF NOT EXISTS ormvae CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ormvae;
CREATE TABLE IF NOT EXISTS marches (
  id_marche INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(255),
  description VARCHAR(255),
  date_lancement DATE DEFAULT CURRENT_DATE
);
CREATE TABLE IF NOT EXISTS bordereaux (
  id_bordereau INT AUTO_INCREMENT PRIMARY KEY,
  id_marche INT,
  titre_bordereau VARCHAR(255),
  FOREIGN KEY (id_marche) REFERENCES marches(id_marche) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS articles (
  id_article INT AUTO_INCREMENT PRIMARY KEY,
  id_bordereau INT,
  designation VARCHAR(255),
  unite VARCHAR(50),
  prix_unitaire DECIMAL(10,2),
  FOREIGN KEY (id_bordereau) REFERENCES bordereaux(id_bordereau) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS quantites_realisees (
  id_qte INT AUTO_INCREMENT PRIMARY KEY,
  id_article INT,
  quantite_realisee DECIMAL(10,2),
  date_realisation DATE DEFAULT CURRENT_DATE,
  FOREIGN KEY (id_article) REFERENCES articles(id_article) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS decomptes (
  id_decompte INT AUTO_INCREMENT PRIMARY KEY,
  id_marche INT,
  numero VARCHAR(50),
  date_emission DATE DEFAULT CURRENT_DATE,
  montant_HT DECIMAL(12,2),
  montant_TVA DECIMAL(12,2),
  montant_TTC DECIMAL(12,2),
  FOREIGN KEY (id_marche) REFERENCES marches(id_marche) ON DELETE CASCADE
);
