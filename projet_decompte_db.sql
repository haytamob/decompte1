-- Créer une seule base de données
CREATE DATABASE IF NOT EXISTS projet_decompte CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE projet_decompte;

-- Table des sociétés
CREATE TABLE IF NOT EXISTS societe (
    id_societe INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(200),
    ville_societe VARCHAR(50),
    rib VARCHAR(50),
    ville_bank VARCHAR(50), 
    nom_bank VARCHAR(50),
    num_cnss VARCHAR(50),
    num_rc VARCHAR(50),
    ville_rc VARCHAR(50),
    patente VARCHAR(50)
);

-- Table des articles (doit être créée avant les tables qui la référencent)
CREATE TABLE IF NOT EXISTS article (
    num_article VARCHAR(50) PRIMARY KEY,
    prix_unitaire DECIMAL(10,3), 
    unite_mesure VARCHAR(20),
    designation VARCHAR(100)
);

-- Table des marchés
CREATE TABLE IF NOT EXISTS marche (
    num_marche VARCHAR(50) PRIMARY KEY,
    objet VARCHAR(300),
    montant_initiale DECIMAL(15,2),
    date_aprobat DATE,
    date_commencement DATE,
    delai VARCHAR(20),
    retenue_garantie DECIMAL(5,2),
    penalite DECIMAL(5,2),
    revision_prix DECIMAL(5,2),
    imputation_budgetaire VARCHAR(50),
    id_societe INT,
    CONSTRAINT fk_marche_societe FOREIGN KEY (id_societe) REFERENCES societe(id_societe)
);

-- Table des bordereaux liés à un marché
CREATE TABLE IF NOT EXISTS bordereau_prix (
    num_marche VARCHAR(50),
    num_article VARCHAR(50),
    quantite DECIMAL(10,2),
    PRIMARY KEY (num_marche, num_article),
    CONSTRAINT fk_bp_marche FOREIGN KEY (num_marche) REFERENCES marche(num_marche),
    CONSTRAINT fk_bp_article FOREIGN KEY (num_article) REFERENCES article(num_article)
);

-- Table des décomptes
CREATE TABLE IF NOT EXISTS decompte (
    num_decompte VARCHAR(50) PRIMARY KEY,
    date_decompte DATE,
    num_marche VARCHAR(50),
    id_societe INT,
    CONSTRAINT fk_decompte_marche FOREIGN KEY (num_marche) REFERENCES marche(num_marche),
    CONSTRAINT fk_decompte_societe FOREIGN KEY (id_societe) REFERENCES societe(id_societe)
);

-- Table des lignes de décompte
CREATE TABLE IF NOT EXISTS ligne_decompte (
    num_decompte VARCHAR(50),
    num_article VARCHAR(50),
    quantite_realisee DECIMAL(10,2),
    PRIMARY KEY (num_decompte, num_article),
    CONSTRAINT fk_ld_decompte FOREIGN KEY (num_decompte) REFERENCES decompte(num_decompte),
    CONSTRAINT fk_ld_article FOREIGN KEY (num_article) REFERENCES article(num_article)
);

-- Table pour la connexion (authentification)
CREATE TABLE IF NOT EXISTS connect (
    mail VARCHAR(50) PRIMARY KEY,
    mot_de_passe VARCHAR(255) -- Il est recommandé d'utiliser des mots de passe hashés (ex: bcrypt)
);

-- Insertion d'un utilisateur de test (exemple avec mot de passe en clair — à remplacer par un hash)
INSERT INTO connect (mail, mot_de_passe) VALUES
('admin@gmail.com', '12345678@'); -- Remplacer par un mot de passe hashé en production
