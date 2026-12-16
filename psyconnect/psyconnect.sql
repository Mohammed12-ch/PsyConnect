CREATE DATABASE IF NOT EXISTS psyconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE psyconnect;

-- Table admin 
CREATE TABLE admin (
    idAdmin    INT PRIMARY KEY AUTO_INCREMENT,
    motDePasse VARCHAR(255) NOT NULL
);
INSERT INTO admin (motDePasse) VALUES (SHA2('admin123', 256));

-- Table psychologue
CREATE TABLE psychologue (
    idPsy       INT PRIMARY KEY AUTO_INCREMENT,
    nom_psy     VARCHAR(20) NOT NULL,
    prenom_psy  VARCHAR(20) NOT NULL,
    email_psy   VARCHAR(150) NOT NULL UNIQUE,
    motDePasse  VARCHAR(255) NOT NULL,
    specialite  VARCHAR(150),
    biographie  TEXT,
    noteMoyenne FLOAT DEFAULT 0,
    statut      ENUM('en_attente','valide','refuse','bloque') DEFAULT 'en_attente'
);

-- Table patient 
CREATE TABLE patient (
    idPatient  INT PRIMARY KEY AUTO_INCREMENT,
    pseudo     VARCHAR(30)  NOT NULL UNIQUE,
    motDePasse VARCHAR(255) NOT NULL
);

-- Table disponibilite
CREATE TABLE disponibilite (
    idDispo     INT PRIMARY KEY AUTO_INCREMENT,
    idPsy       INT NOT NULL,
    jour        ENUM('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche') NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin   TIME NOT NULL,
    FOREIGN KEY (idPsy) REFERENCES psychologue(idPsy) ON DELETE CASCADE
);

-- Table message
CREATE TABLE message (
    idMessage  INT PRIMARY KEY AUTO_INCREMENT,
    contenu    TEXT NOT NULL,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,
    idPatient  INT NOT NULL,
    idPsy      INT NOT NULL,
    envoyePar  ENUM('patient','psychologue') NOT NULL,
    FOREIGN KEY (idPatient) REFERENCES patient(idPatient) ON DELETE CASCADE,
    FOREIGN KEY (idPsy)     REFERENCES psychologue(idPsy) ON DELETE CASCADE
);

-- Table evaluation
CREATE TABLE evaluation (
    idEvaluation INT PRIMARY KEY AUTO_INCREMENT,
    note         INT NOT NULL CHECK (note BETWEEN 1 AND 5),
    commentaire  TEXT,
    date_eval    DATETIME DEFAULT CURRENT_TIMESTAMP,
    idPatient    INT NOT NULL,
    idPsy        INT NOT NULL,
    UNIQUE KEY une_eval_par_patient (idPatient, idPsy),
    FOREIGN KEY (idPatient) REFERENCES patient(idPatient) ON DELETE CASCADE,
    FOREIGN KEY (idPsy)     REFERENCES psychologue(idPsy) ON DELETE CASCADE
);