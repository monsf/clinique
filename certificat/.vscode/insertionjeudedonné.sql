
INSERT INTO Utilisateur (nom, prenom, email, telephone, mot_de_passe, role) VALUES
('Dupont', 'Alice', 'alice.dupont@gmail.com', '0600000001', 'azerty123', 'client'),
('Martin', 'Julien', 'julien.martin@vet.fr', '0600000002', 'veto1234', 'veterinaire'),
('Admin', 'Root', 'admin@clinique.fr', '0600000000', 'adminroot', 'admin');

INSERT INTO Animal (nom, espece, race, date_naissance, id_proprietaire, id_veterinaire) VALUES
('Rex', 'Chien', 'Berger Allemand', '2020-03-15', 1, 2),
('Mia', 'Chat', 'Siamois', '2022-07-08', 1, 2);

INSERT INTO Maladie (nom_maladie, description) VALUES
('Otite', 'Inflammation de l’oreille, fréquente chez les chiens.'),
('Coryza', 'Maladie respiratoire du chat.');

INSERT INTO Animal_Maladie (id_animal, id_maladie) VALUES
(1, 1),
(2, 2);

INSERT INTO Disponibilite_Veterinaire (id_veterinaire, date_dispo, heure_debut, heure_fin, est_disponible) VALUES
(2, '2025-11-05', '09:00:00', '12:00:00', TRUE),
(2, '2025-11-06', '14:00:00', '18:00:00', TRUE);

INSERT INTO Rendez_Vous (id_veterinaire, id_animal, date_rdv, heure_rdv, motif, commentaire, statut) VALUES
(2, 1, '2025-11-05', '09:30:00', 'Consultation annuelle', 'Vaccins à vérifier', 'prévu'),
(2, 2, '2025-11-06', '14:15:00', 'Visite de contrôle', 'Chat un peu fatigué', 'prévu');

INSERT INTO Produit (nom, description, prix, stock, categorie) VALUES
('Croquettes premium chien 5kg', 'Croquettes pour chien adulte', 39.99, 25, 'Alimentation'),
('Laisse en nylon', 'Laisse robuste pour chien', 14.50, 10, 'Accessoire'),
('Antipuce chat', 'Traitement antipuce pour chat', 19.90, 30, 'Médicament');

INSERT INTO Commande (id_client, total, statut) VALUES
(1, 54.49, 'payée');

INSERT INTO Ligne_Commande (id_commande, id_produit, quantite, prix_unitaire) VALUES
(1, 1, 1, 39.99),
(1, 2, 1, 14.50);

INSERT INTO Notification (id_utilisateur, message, lu) VALUES
(1, 'Votre rendez-vous avec Dr Martin est prévu le 5 novembre à 9h30.', FALSE),
(2, 'Nouveau rendez-vous ajouté : Rex - 5 novembre 9h30.', FALSE);
