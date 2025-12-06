

-- Désactive temporaire vérif pour éviter conflits
SET FOREIGN_KEY_CHECKS = 0;


CREATE TABLE Utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NULL,
    prenom VARCHAR(100) NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    telephone VARCHAR(20) NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('client', 'veterinaire', 'admin') NOT NULL
);

CREATE TABLE Specialisation_Veterinaire (
    id_specialisation INT AUTO_INCREMENT PRIMARY KEY,
    id_veterinaire INT NOT NULL,
    specialisation VARCHAR(150) NOT NULL,
    date_obtention DATE,
    description TEXT,
    FOREIGN KEY (id_veterinaire) REFERENCES Utilisateur(id_utilisateur)
        ON DELETE CASCADE ON UPDATE CASCADE
);



CREATE TABLE Maladie (
    id_maladie INT AUTO_INCREMENT PRIMARY KEY,
    nom_maladie VARCHAR(150) NOT NULL,
    description TEXT
);

CREATE TABLE Animal (
    id_animal INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    espece VARCHAR(100),
    race VARCHAR(100),
    date_naissance DATE,
    id_proprietaire INT NOT NULL,
    id_veterinaire INT,
    FOREIGN KEY (id_proprietaire) REFERENCES Utilisateur(id_utilisateur)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_veterinaire) REFERENCES Utilisateur(id_utilisateur)
        ON DELETE SET NULL ON UPDATE CASCADE
);


CREATE TABLE Animal_Maladie (
    id_animal INT,
    id_maladie INT,
    PRIMARY KEY (id_animal, id_maladie),
    FOREIGN KEY (id_animal) REFERENCES Animal(id_animal)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_maladie) REFERENCES Maladie(id_maladie)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE Disponibilite_Veterinaire (
    id_disponibilite INT AUTO_INCREMENT PRIMARY KEY,
    id_veterinaire INT NOT NULL,
    date_dispo DATE NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    est_disponible BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (id_veterinaire) REFERENCES Utilisateur(id_utilisateur)
        ON DELETE CASCADE ON UPDATE CASCADE
);


CREATE TABLE Rendez_Vous (
    id_rendezvous INT AUTO_INCREMENT PRIMARY KEY,
    id_veterinaire INT NOT NULL,
    id_animal INT NOT NULL,
    date_rdv DATE NOT NULL,
    heure_rdv TIME NOT NULL,
    motif VARCHAR(255),
    commentaire TEXT,
    statut ENUM('prévu', 'annulé', 'terminé') DEFAULT 'prévu',
    FOREIGN KEY (id_veterinaire) REFERENCES Utilisateur(id_utilisateur)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_animal) REFERENCES Animal(id_animal)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE Produit (
    id_produit INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    categorie VARCHAR(100)
);


CREATE TABLE Commande (
    id_commande INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente', 'payée', 'expédiée', 'annulée') DEFAULT 'en_attente',
    FOREIGN KEY (id_client) REFERENCES Utilisateur(id_utilisateur)
        ON DELETE CASCADE ON UPDATE CASCADE
);


CREATE TABLE Ligne_Commande (
    id_commande INT,
    id_produit INT,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (id_commande, id_produit),
    FOREIGN KEY (id_commande) REFERENCES Commande(id_commande)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_produit) REFERENCES Produit(id_produit)
        ON DELETE CASCADE ON UPDATE CASCADE
);


CREATE TABLE Notification (
    id_notification INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    message TEXT NOT NULL,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,
    lu BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (id_utilisateur) REFERENCES Utilisateur(id_utilisateur)
        ON DELETE CASCADE ON UPDATE CASCADE
);


CREATE TABLE IF NOT EXISTS Motif_Consultation (
    id_motif INT AUTO_INCREMENT PRIMARY KEY,
    nom_motif VARCHAR(150) NOT NULL,
    duree_estimee INT DEFAULT 30 COMMENT 'Durée estimée en minutes'
);



-- Ajout la granularité aux disponibilité
ALTER TABLE Disponibilite_Veterinaire ADD COLUMN granularite INT DEFAULT 30 COMMENT 'Durée en minutes (15, 30, 45, 60)';



-- Réactivation des vérif
SET FOREIGN_KEY_CHECKS = 1;





