
SET FOREIGN_KEY_CHECKS = 0;

-- 1. INSERTION DES UTILISATEURS
INSERT INTO Utilisateur (nom, prenom, email, telephone, mot_de_passe, role) VALUES
-- Clients
('Dupont', 'Marie', 'marie.dupont@email.com', '0612345678', '$2y$10$abcdef123', 'client'),
('Martin', 'Pierre', 'pierre.martin@email.com', NULL, '$2y$10$abcdef124', 'client'),
('Bernard', 'Sophie', 'sophie.bernard@email.com', '0634567890', '$2y$10$abcdef125', 'client'),
-- Vétérinaires
('Lefevre', 'Dr. Jean', 'dr.lefevre@vetclinic.com', '0601234567', '$2y$10$abcdef126', 'veterinaire'),
('Laurent', 'Dr. Claire', 'dr.laurent@vetclinic.com', '0602345678', '$2y$10$abcdef127', 'veterinaire'),
-- Administrateur
('Admin', 'Système', 'admin@vetclinic.com', '0600000000', '$2y$10$abcdef128', 'admin');


-- 2. INSERTION DES SPÉCIALISATIONS VÉTÉRINAIRES
INSERT INTO Specialisation_Veterinaire (id_veterinaire, specialisation, date_obtention, description) VALUES
(4, 'Chirurgie générale', '2018-06-15', 'Spécialiste en chirurgie'),
(4, 'Médecine interne', '2020-09-10', 'Diagnostic des maladies complexes'),
(5, 'Dermatologie', '2019-03-20', 'Traitement des maladies de peau');


-- 3. INSERTION DES MALADIES
INSERT INTO Maladie (nom_maladie, description) VALUES
('Otite externe', 'Inflammation du conduit auditif externe'),
('Coryza', 'Infection respiratoire féline contagieuse'),
('Diabète', 'Trouble métabolique du glucose'),
('Arthrose', 'Dégénérescence des articulations'),
('Gingivite', 'Inflammation des gencives');


-- 4. INSERTION DES ANIMAUX
INSERT INTO Animal (nom, espece, race, date_naissance, id_proprietaire, id_veterinaire) VALUES
('Max', 'Chien', 'Labrador', '2019-05-10', 1, 4),
('Luna', 'Chat', 'Européen', '2020-03-15', 1, 5),
('Rex', 'Chien', 'Berger Allemand', '2018-08-20', 2, 4),
('Mimi', 'Chat', 'Persan', '2021-01-10', 3, 5);


-- 5. INSERTION DES ASSOCIATIONS ANIMAL-MALADIE
INSERT INTO Animal_Maladie (id_animal, id_maladie) VALUES
(1, 1),  -- Max a une otite
(1, 4),  -- Max a de l'arthrose
(2, 2),  -- Luna a le coryza
(3, 4),  -- Rex a de l'arthrose
(4, 5);  -- Mimi a une gingivite


-- 6. INSERTION DES DISPONIBILITÉS VÉTÉRINAIRES
INSERT INTO Disponibilite_Veterinaire (id_veterinaire, date_dispo, heure_debut, heure_fin, est_disponible) VALUES
(4, '2025-11-17', '09:00:00', '12:00:00', TRUE),
(4, '2025-11-17', '14:00:00', '18:00:00', TRUE),
(5, '2025-11-17', '08:30:00', '12:30:00', TRUE),
(5, '2025-11-18', '08:30:00', '16:00:00', TRUE);


-- 7. INSERTION DES RENDEZ-VOUS
INSERT INTO Rendez_Vous (id_veterinaire, id_animal, date_rdv, heure_rdv, motif, commentaire, statut) VALUES
(4, 1, '2025-11-10', '10:00:00', 'Vaccination annuelle', 'Rappel vaccins effectué', 'terminé'),
(5, 2, '2025-11-08', '14:30:00', 'Traitement coryza', 'Antibiotiques prescrits', 'terminé'),
(4, 3, '2025-11-17', '10:00:00', 'Bilan de santé', NULL, 'prévu'),
(5, 4, '2025-11-17', '09:00:00', 'Détartrage', 'Traitement gingivite', 'prévu');


-- 8. INSERTION DES PRODUITS
INSERT INTO Produit (nom, description, prix, stock, categorie) VALUES
('Croquettes Premium Chien 10kg', 'Alimentation équilibrée pour chiens adultes', 45.99, 50, 'Alimentation'),
('Croquettes Chat 3kg', 'Alimentation complète pour chats', 28.50, 35, 'Alimentation'),
('Shampoing Antiparasitaire 250ml', 'Shampoing contre puces et tiques', 15.90, 60, 'Hygiène'),
('Collier Antiparasitaire', 'Protection 8 mois contre parasites', 19.99, 70, 'Santé'),
('Laisse Nylon', 'Laisse réglable 1,5m', 14.90, 100, 'Accessoires'),
('Litière Agglomérante 10L', 'Litière végétale sans poussière', 13.90, 100, 'Litière');


-- 9. INSERTION DES COMMANDES
INSERT INTO Commande (id_client, date_commande, total, statut) VALUES
(1, '2025-11-05 10:30:00', 61.89, 'expédiée'),
(2, '2025-11-10 09:15:00', 45.99, 'payée'),
(3, '2025-11-12 11:00:00', 42.40, 'en_attente');


-- 10. INSERTION DES LIGNES DE COMMANDE
INSERT INTO Ligne_Commande (id_commande, id_produit, quantite, prix_unitaire) VALUES
(1, 1, 1, 45.99),  -- Commande 1: Croquettes Chien
(1, 3, 1, 15.90),  -- Commande 1: Shampoing
(2, 1, 1, 45.99),  -- Commande 2: Croquettes Chien
(3, 2, 1, 28.50),  -- Commande 3: Croquettes Chat
(3, 6, 1, 13.90);  -- Commande 3: Litière


-- 11. INSERTION DES NOTIFICATIONS
INSERT INTO Notification (id_utilisateur, message, date_envoi, lu) VALUES
(1, 'Votre rendez-vous pour Max est confirmé le 17/11/2025', '2025-11-14 08:00:00', FALSE),
(2, 'Votre commande a été payée avec succès', '2025-11-10 09:20:00', TRUE),
(3, 'Rappel: rendez-vous de Mimi demain à 9h', '2025-11-16 18:00:00', FALSE),
(4, 'Nouveau rendez-vous prévu: Rex le 17/11/2025', '2025-11-14 09:00:00', FALSE);


--12. Insérer des motifs par défaut
INSERT INTO Motif_Consultation (nom_motif, duree_estimee) VALUES
('Consultation générale', 30),
('Vaccination', 15),
('Chirurgie', 60),
('Urgence', 45),
('Suivi post-opératoire', 30),
('Bilan de santé', 45);


SET FOREIGN_KEY_CHECKS = 1;
