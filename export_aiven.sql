<<<<<<< HEAD
-- MySQL dump 10.13  Distrib 9.1.0, for Win64 (x86_64)
--
-- Host: bdd-clinique-vet-s3-cliniquevetsaes3.b.aivencloud.com    Database: defaultdb
-- ------------------------------------------------------
-- Server version	8.0.45

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
-- SET @MYSQLDUMP_TEMP_LOG_BIN = @@SESSION.SQL_LOG_BIN;
-- SET @@SESSION.SQL_LOG_BIN= 0;

--
-- GTID state at the beginning of the backup 
--

-- SET @@GLOBAL.GTID_PURGED=/*!80000 '+'*/ '87f843e3-debf-11f0-b7d4-862ccfb00106:1-760,
-- d8625ddf-afef-11f0-bdf6-862ccfb0360d:1-334,
-- ef6752e3-fc95-11f0-a0ba-862ccfb05143:1-15,
-- f6d15296-05d3-11f1-b43d-862ccfb0153f:1-21';

--
-- Table structure for table `Animal`
--

DROP TABLE IF EXISTS `Animal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Animal` (
  `id_animal` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `espece` varchar(100) DEFAULT NULL,
  `race` varchar(100) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `id_proprietaire` int DEFAULT NULL,
  `id_veterinaire` int DEFAULT NULL,
  PRIMARY KEY (`id_animal`),
  KEY `id_proprietaire` (`id_proprietaire`),
  KEY `id_veterinaire` (`id_veterinaire`),
  CONSTRAINT `Animal_ibfk_1` FOREIGN KEY (`id_proprietaire`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `Animal_ibfk_2` FOREIGN KEY (`id_veterinaire`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Animal`
--

LOCK TABLES `Animal` WRITE;
/*!40000 ALTER TABLE `Animal` DISABLE KEYS */;
INSERT INTO `Animal` VALUES (1,'Max','Chien','Labrador','2019-05-10',1,4),(2,'Luna','Chat','Européen','2020-03-15',1,5),(3,'Rex','Chien','Berger Allemand','2018-08-20',2,4),(4,'Mimi','Chat','Persan','2021-01-10',3,5),(7,'Kriss','Chien','Vache','2015-09-15',23,4),(16,'doc','Chien','allemand','2022-08-12',31,4),(17,'kf','Chat','rf','2020-08-12',31,4),(18,'BOBY','Chien',NULL,'2026-01-01',32,16),(22,'lo','Chien','kj','2022-08-12',31,4),(23,'Monsef sabbani','Chien',NULL,NULL,34,16),(26,'momo','Rongeur',NULL,NULL,36,16),(27,'Waf','Chien','Allemand','2005-12-26',NULL,4),(29,'dobd','Chien',NULL,NULL,39,16),(31,'lo','Chien','kj','2020-08-12',NULL,4),(32,'Kriss','Rongeur','Européen','2011-09-11',9,4),(34,'Laisse Nylon','Chat','Allemand','2005-12-26',9,4),(35,'lo','Chien','allemand','2022-08-12',9,4),(37,'test','Rongeur','Allemand','2005-12-26',9,4);
/*!40000 ALTER TABLE `Animal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Animal_Maladie`
--

DROP TABLE IF EXISTS `Animal_Maladie`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Animal_Maladie` (
  `id_animal` int NOT NULL,
  `id_maladie` int NOT NULL,
  PRIMARY KEY (`id_animal`,`id_maladie`),
  KEY `id_maladie` (`id_maladie`),
  CONSTRAINT `Animal_Maladie_ibfk_1` FOREIGN KEY (`id_animal`) REFERENCES `Animal` (`id_animal`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `Animal_Maladie_ibfk_2` FOREIGN KEY (`id_maladie`) REFERENCES `Maladie` (`id_maladie`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Animal_Maladie`
--

LOCK TABLES `Animal_Maladie` WRITE;
/*!40000 ALTER TABLE `Animal_Maladie` DISABLE KEYS */;
INSERT INTO `Animal_Maladie` VALUES (1,1),(2,2),(1,4),(3,4),(4,5);
/*!40000 ALTER TABLE `Animal_Maladie` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Categorie`
--

DROP TABLE IF EXISTS `Categorie`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Categorie` (
  `id_categorie` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `description` text,
  PRIMARY KEY (`id_categorie`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Categorie`
--

LOCK TABLES `Categorie` WRITE;
/*!40000 ALTER TABLE `Categorie` DISABLE KEYS */;
INSERT INTO `Categorie` VALUES (1,'Alimentation',NULL),(2,'Hygiène',NULL),(3,'Santé',NULL),(4,'Accessoires',NULL),(5,'Litière',NULL);
/*!40000 ALTER TABLE `Categorie` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Commande`
--

DROP TABLE IF EXISTS `Commande`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Commande` (
  `id_commande` int NOT NULL AUTO_INCREMENT,
  `id_client` int NOT NULL,
  `date_commande` datetime DEFAULT CURRENT_TIMESTAMP,
  `total` decimal(10,2) NOT NULL,
  `statut` enum('en_attente','payée','expédiée','annulée') DEFAULT 'en_attente',
  PRIMARY KEY (`id_commande`),
  KEY `id_client` (`id_client`),
  CONSTRAINT `Commande_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Commande`
--

LOCK TABLES `Commande` WRITE;
/*!40000 ALTER TABLE `Commande` DISABLE KEYS */;
INSERT INTO `Commande` VALUES (1,1,'2025-11-05 10:30:00',61.89,'expédiée'),(2,2,'2025-11-10 09:15:00',45.99,'payée'),(3,3,'2025-11-12 11:00:00',42.40,'en_attente');
/*!40000 ALTER TABLE `Commande` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Disponibilite_Veterinaire`
--

DROP TABLE IF EXISTS `Disponibilite_Veterinaire`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Disponibilite_Veterinaire` (
  `id_disponibilite` int NOT NULL AUTO_INCREMENT,
  `id_veterinaire` int NOT NULL,
  `date_dispo` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `est_disponible` tinyint(1) DEFAULT '1',
  `granularite` int DEFAULT '30' COMMENT 'Durée en minutes (15, 30, 45, 60)',
  PRIMARY KEY (`id_disponibilite`),
  KEY `id_veterinaire` (`id_veterinaire`),
  CONSTRAINT `Disponibilite_Veterinaire_ibfk_1` FOREIGN KEY (`id_veterinaire`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=319 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Disponibilite_Veterinaire`
--

LOCK TABLES `Disponibilite_Veterinaire` WRITE;
/*!40000 ALTER TABLE `Disponibilite_Veterinaire` DISABLE KEYS */;
INSERT INTO `Disponibilite_Veterinaire` VALUES (1,4,'2025-11-17','09:00:00','12:00:00',0,30),(2,4,'2025-11-17','14:00:00','18:00:00',0,30),(3,5,'2025-11-17','08:30:00','12:30:00',0,30),(4,5,'2025-11-18','08:30:00','16:00:00',0,30),(5,16,'2025-12-30','07:00:00','19:00:00',0,30),(6,16,'2026-05-12','08:15:00','08:30:00',0,30),(7,16,'2025-12-05','08:05:00','08:20:00',0,30),(9,16,'2025-11-27','09:30:00','09:45:00',0,30),(10,16,'2025-11-27','09:45:00','10:00:00',0,30),(11,16,'2026-08-08','12:00:00','13:00:00',0,30),(12,16,'2025-11-29','08:00:00','10:00:00',0,30),(13,16,'2025-11-27','10:45:00','11:00:00',0,30),(14,16,'2025-12-26','08:00:00','18:00:00',0,60),(15,16,'2025-12-12','08:00:00','08:30:00',0,30),(16,16,'2025-12-12','08:30:00','09:00:00',0,30),(17,16,'2025-12-12','09:00:00','09:30:00',0,30),(19,16,'2025-12-12','08:00:00','08:45:00',0,45),(20,16,'2025-12-12','08:45:00','09:30:00',0,45),(21,16,'2025-12-12','09:30:00','10:15:00',0,45),(22,16,'2025-12-12','10:15:00','11:00:00',0,45),(23,16,'2025-12-12','11:00:00','11:45:00',0,45),(24,16,'2025-12-12','11:45:00','12:30:00',0,45),(25,16,'2025-12-12','12:30:00','13:15:00',0,45),(26,16,'2025-12-12','13:15:00','14:00:00',0,45),(27,16,'2025-12-12','14:00:00','14:45:00',0,45),(28,16,'2025-12-12','14:45:00','15:30:00',0,45),(29,16,'2025-12-12','15:30:00','16:15:00',0,45),(30,16,'2025-12-12','16:15:00','17:00:00',0,45),(31,16,'2025-12-12','17:00:00','17:45:00',0,45),(32,16,'2025-12-12','17:45:00','18:00:00',0,45),(34,16,'2026-09-29','08:30:00','09:00:00',0,30),(35,16,'2026-09-29','09:00:00','09:30:00',0,30),(36,16,'2026-09-29','09:30:00','10:00:00',0,30),(37,16,'2026-09-29','10:00:00','10:30:00',0,30),(38,16,'2026-09-29','10:30:00','11:00:00',0,30),(39,16,'2026-09-29','11:00:00','11:30:00',0,30),(40,16,'2026-09-29','11:30:00','12:00:00',0,30),(41,16,'2026-09-29','12:00:00','12:30:00',0,30),(42,16,'2026-09-29','12:30:00','13:00:00',0,30),(43,16,'2026-09-29','13:00:00','13:30:00',0,30),(44,16,'2026-09-29','13:30:00','14:00:00',0,30),(45,16,'2026-09-29','14:00:00','14:30:00',0,30),(46,16,'2026-09-29','14:30:00','15:00:00',0,30),(47,16,'2026-09-29','15:00:00','15:30:00',0,30),(48,16,'2026-09-29','15:30:00','16:00:00',0,30),(49,16,'2026-09-29','16:00:00','16:30:00',1,30),(50,16,'2026-09-29','16:30:00','17:00:00',0,30),(51,16,'2026-09-29','17:00:00','17:30:00',0,30),(52,16,'2026-09-29','17:30:00','18:00:00',0,30),(53,16,'2026-12-12','08:00:00','09:00:00',0,60),(54,16,'2026-12-12','09:00:00','10:00:00',0,60),(55,16,'2026-12-12','10:00:00','11:00:00',1,60),(56,16,'2026-12-12','11:00:00','12:00:00',1,60),(57,16,'2026-12-12','12:00:00','13:00:00',1,60),(58,16,'2026-12-12','13:00:00','14:00:00',1,60),(59,16,'2026-12-12','14:00:00','15:00:00',1,60),(60,16,'2026-12-12','15:00:00','16:00:00',1,60),(61,16,'2026-12-12','16:00:00','17:00:00',1,60),(62,16,'2026-12-12','17:00:00','18:00:00',1,60),(77,16,'2026-01-12','08:00:00','08:30:00',0,30),(88,16,'2026-01-12','13:30:00','14:00:00',1,30),(89,16,'2026-01-12','14:00:00','14:30:00',1,30),(90,16,'2026-01-12','14:30:00','15:00:00',1,30),(91,16,'2026-01-12','15:00:00','15:30:00',1,30),(92,16,'2026-01-12','15:30:00','16:00:00',1,30),(93,16,'2026-01-12','16:00:00','16:30:00',1,30),(94,16,'2026-01-12','16:30:00','17:00:00',1,30),(95,16,'2026-01-12','17:00:00','17:30:00',1,30),(96,16,'2026-01-12','17:30:00','18:00:00',1,30),(97,37,'2026-09-29','08:00:00','08:15:00',0,15),(98,37,'2026-09-29','08:15:00','08:30:00',0,15),(99,37,'2026-09-29','08:30:00','08:45:00',0,15),(100,37,'2026-09-29','08:45:00','09:00:00',0,15),(101,37,'2026-09-29','09:00:00','09:15:00',1,15),(102,37,'2026-09-29','09:15:00','09:30:00',0,15),(103,37,'2026-09-29','09:30:00','09:45:00',0,15),(104,37,'2026-09-29','09:45:00','10:00:00',1,15),(105,37,'2026-09-29','10:00:00','10:15:00',1,15),(106,37,'2026-09-29','10:15:00','10:30:00',1,15),(107,37,'2026-09-29','10:30:00','10:45:00',1,15),(108,37,'2026-09-29','10:45:00','11:00:00',1,15),(109,37,'2026-09-29','11:00:00','11:15:00',1,15),(110,37,'2026-09-29','11:15:00','11:30:00',1,15),(111,37,'2026-09-29','11:30:00','11:45:00',1,15),(112,37,'2026-09-29','11:45:00','12:00:00',1,15),(113,37,'2026-09-29','12:00:00','12:15:00',1,15),(114,37,'2026-09-29','12:15:00','12:30:00',1,15),(115,37,'2026-09-29','12:30:00','12:45:00',1,15),(116,37,'2026-09-29','12:45:00','13:00:00',1,15),(117,37,'2026-09-29','13:00:00','13:15:00',1,15),(118,37,'2026-09-29','13:15:00','13:30:00',1,15),(119,37,'2026-09-29','13:30:00','13:45:00',1,15),(120,37,'2026-09-29','13:45:00','14:00:00',1,15),(121,37,'2026-09-29','14:00:00','14:15:00',1,15),(122,37,'2026-09-29','14:15:00','14:30:00',1,15),(123,37,'2026-09-29','14:30:00','14:45:00',1,15),(124,37,'2026-09-29','14:45:00','15:00:00',1,15),(125,37,'2026-09-29','15:00:00','15:15:00',1,15),(126,37,'2026-09-29','15:15:00','15:30:00',1,15),(127,37,'2026-09-29','15:30:00','15:45:00',1,15),(128,37,'2026-09-29','15:45:00','16:00:00',1,15),(129,37,'2026-09-29','16:00:00','16:15:00',1,15),(130,37,'2026-09-29','16:15:00','16:30:00',1,15),(131,37,'2026-09-29','16:30:00','16:45:00',1,15),(132,37,'2026-09-29','16:45:00','17:00:00',1,15),(133,37,'2026-09-29','17:00:00','17:15:00',1,15),(134,37,'2026-09-29','17:15:00','17:30:00',1,15),(135,37,'2026-09-29','17:30:00','17:45:00',0,15),(136,37,'2026-09-29','17:45:00','18:00:00',1,15),(138,16,'2026-01-22','08:30:00','09:00:00',0,30),(139,16,'2026-01-22','09:00:00','09:30:00',0,30),(140,16,'2026-01-22','09:30:00','10:00:00',1,30),(145,16,'2026-01-22','12:00:00','12:30:00',1,30),(147,16,'2026-01-22','13:00:00','13:30:00',1,30),(152,16,'2026-01-22','15:30:00','16:00:00',1,30),(153,16,'2026-01-22','16:00:00','16:30:00',0,30),(154,16,'2026-01-22','16:30:00','17:00:00',1,30),(155,16,'2026-01-22','17:00:00','17:30:00',1,30),(156,16,'2026-01-22','17:30:00','18:00:00',1,30),(157,16,'2026-01-23','08:00:00','09:00:00',1,60),(161,16,'2026-01-23','12:00:00','13:00:00',1,60),(165,16,'2026-01-23','16:00:00','17:00:00',1,60),(166,16,'2026-01-23','17:00:00','18:00:00',1,60),(172,16,'2026-01-13','10:30:00','11:00:00',1,30),(174,16,'2026-01-13','11:30:00','12:00:00',1,30),(176,16,'2026-01-22','08:00:00','08:30:00',0,30),(177,42,'2026-01-26','08:00:00','08:30:00',1,30),(178,42,'2026-01-26','08:30:00','09:00:00',1,30),(179,42,'2026-01-26','09:00:00','09:30:00',1,30),(180,42,'2026-01-26','09:30:00','10:00:00',1,30),(181,42,'2026-01-26','10:00:00','10:30:00',1,30),(182,42,'2026-01-26','10:30:00','11:00:00',1,30),(183,42,'2026-01-26','11:00:00','11:30:00',1,30),(184,42,'2026-01-26','11:30:00','12:00:00',1,30),(185,42,'2026-01-26','12:00:00','12:30:00',1,30),(186,42,'2026-01-26','12:30:00','13:00:00',1,30),(187,42,'2026-01-26','13:00:00','13:30:00',1,30),(188,42,'2026-01-26','13:30:00','14:00:00',1,30),(189,42,'2026-01-26','14:00:00','14:30:00',1,30),(190,42,'2026-01-26','14:30:00','15:00:00',1,30),(191,42,'2026-01-26','15:00:00','15:30:00',0,30),(192,42,'2026-01-26','15:30:00','16:00:00',1,30),(193,42,'2026-01-26','16:00:00','16:30:00',1,30),(194,42,'2026-01-26','16:30:00','17:00:00',1,30),(195,42,'2026-01-26','17:00:00','17:30:00',1,30),(196,42,'2026-01-26','17:30:00','18:00:00',1,30),(197,42,'2026-01-28','08:00:00','08:30:00',1,30),(198,42,'2026-01-28','08:30:00','09:00:00',1,30),(199,42,'2026-01-28','09:00:00','09:30:00',1,30),(200,42,'2026-01-28','09:30:00','10:00:00',1,30),(201,42,'2026-01-28','10:00:00','10:30:00',1,30),(202,42,'2026-01-28','10:30:00','11:00:00',1,30),(206,42,'2026-01-28','12:30:00','13:00:00',1,30),(207,42,'2026-01-28','13:00:00','13:30:00',1,30),(208,42,'2026-01-28','13:30:00','14:00:00',1,30),(209,42,'2026-01-28','14:00:00','14:30:00',1,30),(210,42,'2026-01-28','14:30:00','15:00:00',1,30),(211,42,'2026-01-28','15:00:00','15:30:00',1,30),(212,42,'2026-01-28','15:30:00','16:00:00',1,30),(213,42,'2026-01-28','16:00:00','16:30:00',1,30),(214,42,'2026-01-28','16:30:00','17:00:00',1,30),(215,42,'2026-01-28','17:00:00','17:30:00',1,30),(216,42,'2026-01-28','17:30:00','18:00:00',1,30),(217,16,'2026-01-23','19:22:00','19:52:00',1,30),(218,46,'2026-01-19','08:00:00','08:30:00',1,30),(220,46,'2026-01-19','09:00:00','09:30:00',1,30),(221,46,'2026-01-19','09:30:00','10:00:00',1,30),(222,46,'2026-01-19','10:00:00','10:30:00',1,30),(223,46,'2026-01-19','10:30:00','11:00:00',1,30),(224,46,'2026-01-19','11:00:00','11:30:00',1,30),(225,46,'2026-01-19','11:30:00','12:00:00',1,30),(226,46,'2026-01-19','12:00:00','12:30:00',1,30),(227,46,'2026-01-19','12:30:00','13:00:00',1,30),(228,46,'2026-01-19','13:00:00','13:30:00',1,30),(229,46,'2026-01-19','13:30:00','14:00:00',1,30),(230,46,'2026-01-19','14:00:00','14:30:00',1,30),(231,46,'2026-01-19','14:30:00','15:00:00',1,30),(232,46,'2026-01-19','15:00:00','15:30:00',1,30),(233,46,'2026-01-19','15:30:00','16:00:00',1,30),(234,46,'2026-01-19','16:00:00','16:30:00',1,30),(235,46,'2026-01-19','16:30:00','17:00:00',1,30),(236,46,'2026-01-19','17:00:00','17:30:00',1,30),(237,46,'2026-01-19','17:30:00','18:00:00',1,30),(238,16,'2026-01-22','11:30:00','12:00:00',1,30),(239,37,'2026-01-23','08:00:00','08:30:00',1,30),(240,37,'2026-01-23','08:30:00','09:00:00',1,30),(241,37,'2026-01-23','09:00:00','09:30:00',1,30),(242,37,'2026-01-23','09:30:00','10:00:00',1,30),(243,37,'2026-01-23','10:00:00','10:30:00',1,30),(244,37,'2026-01-23','10:30:00','11:00:00',1,30),(245,37,'2026-01-23','11:00:00','11:30:00',1,30),(246,37,'2026-01-23','11:30:00','12:00:00',1,30),(247,37,'2026-01-23','12:00:00','12:30:00',1,30),(248,37,'2026-01-23','12:30:00','13:00:00',1,30),(249,37,'2026-01-23','13:00:00','13:30:00',1,30),(250,37,'2026-01-23','13:30:00','14:00:00',1,30),(251,37,'2026-01-23','14:00:00','14:30:00',1,30),(252,37,'2026-01-23','14:30:00','15:00:00',1,30),(253,37,'2026-01-23','15:00:00','15:30:00',1,30),(254,37,'2026-01-23','15:30:00','16:00:00',1,30),(255,37,'2026-01-23','16:00:00','16:30:00',1,30),(256,37,'2026-01-23','16:30:00','17:00:00',1,30),(257,37,'2026-01-23','17:00:00','17:30:00',1,30),(258,37,'2026-01-23','17:30:00','18:00:00',1,30),(299,16,'2026-01-28','08:00:00','08:30:00',1,30),(300,16,'2026-01-28','08:30:00','09:00:00',1,30),(301,16,'2026-01-28','09:00:00','09:30:00',1,30),(302,16,'2026-01-28','09:30:00','10:00:00',1,30),(303,16,'2026-01-28','10:00:00','10:30:00',1,30),(304,16,'2026-01-28','10:30:00','11:00:00',1,30),(305,16,'2026-01-28','11:00:00','11:30:00',1,30),(306,16,'2026-01-28','11:30:00','12:00:00',1,30),(307,16,'2026-01-28','12:00:00','12:30:00',1,30),(308,16,'2026-01-28','12:30:00','13:00:00',1,30),(309,16,'2026-01-28','13:00:00','13:30:00',1,30),(310,16,'2026-01-28','13:30:00','14:00:00',1,30),(311,16,'2026-01-28','14:00:00','14:30:00',1,30),(312,16,'2026-01-28','14:30:00','15:00:00',1,30),(313,16,'2026-01-28','15:00:00','15:30:00',1,30),(314,16,'2026-01-28','15:30:00','16:00:00',1,30),(315,16,'2026-01-28','16:00:00','16:30:00',1,30),(316,16,'2026-01-28','16:30:00','17:00:00',1,30),(317,16,'2026-01-28','17:00:00','17:30:00',1,30),(318,16,'2026-01-28','17:30:00','18:00:00',1,30);
/*!40000 ALTER TABLE `Disponibilite_Veterinaire` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Ligne_Commande`
--

DROP TABLE IF EXISTS `Ligne_Commande`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Ligne_Commande` (
  `id_commande` int NOT NULL,
  `id_produit` int NOT NULL,
  `quantite` int NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_commande`,`id_produit`),
  KEY `id_produit` (`id_produit`),
  CONSTRAINT `Ligne_Commande_ibfk_1` FOREIGN KEY (`id_commande`) REFERENCES `Commande` (`id_commande`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `Ligne_Commande_ibfk_2` FOREIGN KEY (`id_produit`) REFERENCES `Produit` (`id_produit`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Ligne_Commande`
--

LOCK TABLES `Ligne_Commande` WRITE;
/*!40000 ALTER TABLE `Ligne_Commande` DISABLE KEYS */;
INSERT INTO `Ligne_Commande` VALUES (3,6,1,13.90);
/*!40000 ALTER TABLE `Ligne_Commande` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Maladie`
--

DROP TABLE IF EXISTS `Maladie`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Maladie` (
  `id_maladie` int NOT NULL AUTO_INCREMENT,
  `nom_maladie` varchar(150) NOT NULL,
  `description` text,
  PRIMARY KEY (`id_maladie`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Maladie`
--

LOCK TABLES `Maladie` WRITE;
/*!40000 ALTER TABLE `Maladie` DISABLE KEYS */;
INSERT INTO `Maladie` VALUES (1,'Otite externe','Inflammation du conduit auditif externe'),(2,'Coryza','Infection respiratoire féline contagieuse'),(3,'Diabète','Trouble métabolique du glucose'),(4,'Arthrose','Dégénérescence des articulations'),(5,'Gingivite','Inflammation des gencives');
/*!40000 ALTER TABLE `Maladie` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Motif_Consultation`
--

DROP TABLE IF EXISTS `Motif_Consultation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Motif_Consultation` (
  `id_motif` int NOT NULL AUTO_INCREMENT,
  `nom_motif` varchar(150) NOT NULL,
  `duree_estimee` int DEFAULT '30' COMMENT 'Durée estimée en minutes',
  PRIMARY KEY (`id_motif`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Motif_Consultation`
--

LOCK TABLES `Motif_Consultation` WRITE;
/*!40000 ALTER TABLE `Motif_Consultation` DISABLE KEYS */;
INSERT INTO `Motif_Consultation` VALUES (1,'Consultation générale',30),(2,'Vaccination',15),(3,'Chirurgie',60),(4,'Urgence',45),(5,'Suivi post-opératoire',30),(6,'Bilan de santé',45);
/*!40000 ALTER TABLE `Motif_Consultation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Notification`
--

DROP TABLE IF EXISTS `Notification`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Notification` (
  `id_notification` int NOT NULL AUTO_INCREMENT,
  `id_utilisateur` int NOT NULL,
  `message` text NOT NULL,
  `date_envoi` datetime DEFAULT CURRENT_TIMESTAMP,
  `lu` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id_notification`),
  KEY `id_utilisateur` (`id_utilisateur`),
  CONSTRAINT `Notification_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Notification`
--

LOCK TABLES `Notification` WRITE;
/*!40000 ALTER TABLE `Notification` DISABLE KEYS */;
INSERT INTO `Notification` VALUES (1,1,'Votre rendez-vous pour Max est confirmé le 17/11/2025','2025-11-14 08:00:00',0),(2,2,'Votre commande a été payée avec succès','2025-11-10 09:20:00',1),(3,3,'Rappel: rendez-vous de Mimi demain à 9h','2025-11-16 18:00:00',0),(4,4,'Nouveau rendez-vous prévu: Rex le 17/11/2025','2025-11-14 09:00:00',0);
/*!40000 ALTER TABLE `Notification` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Produit`
--

DROP TABLE IF EXISTS `Produit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Produit` (
  `id_produit` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) NOT NULL,
  `description` text,
  `prix` decimal(10,2) NOT NULL,
  `stock` int DEFAULT '0',
  `categorie` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_produit`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Produit`
--

LOCK TABLES `Produit` WRITE;
/*!40000 ALTER TABLE `Produit` DISABLE KEYS */;
INSERT INTO `Produit` VALUES (5,'Laisse Nylon','modification',14.87,100,'Litière',NULL),(6,'Litière Agglomérante 10L','Litière végétale sans poussière',13.90,102,'Litière','p_696f301eaf75d1.53047093.webp'),(11,'Croquettes Premium Chien 10kg','Alimentation équilibrée pour chiens adultes',10.00,2,'Alimentation',NULL),(14,'Laisse Wouf','Laisse réglable 7',10.00,3,NULL,'p_695edd1325c8e7.52581111.jpg'),(16,'Produit Test','un test',3.00,2,NULL,NULL),(17,'Niche','Niche pour chien',1.00,2,NULL,'p_696f3fef1f74b7.27917823.webp');
/*!40000 ALTER TABLE `Produit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Produit_Categorie`
--

DROP TABLE IF EXISTS `Produit_Categorie`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Produit_Categorie` (
  `id_produit` int NOT NULL,
  `id_categorie` int NOT NULL,
  PRIMARY KEY (`id_produit`,`id_categorie`),
  KEY `id_categorie` (`id_categorie`),
  CONSTRAINT `Produit_Categorie_ibfk_1` FOREIGN KEY (`id_produit`) REFERENCES `Produit` (`id_produit`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `Produit_Categorie_ibfk_2` FOREIGN KEY (`id_categorie`) REFERENCES `Categorie` (`id_categorie`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Produit_Categorie`
--

LOCK TABLES `Produit_Categorie` WRITE;
/*!40000 ALTER TABLE `Produit_Categorie` DISABLE KEYS */;
INSERT INTO `Produit_Categorie` VALUES (5,2),(6,2),(14,4),(16,4),(17,4),(11,5);
/*!40000 ALTER TABLE `Produit_Categorie` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Rendez_Vous`
--

DROP TABLE IF EXISTS `Rendez_Vous`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Rendez_Vous` (
  `id_rendezvous` int NOT NULL AUTO_INCREMENT,
  `id_veterinaire` int NOT NULL,
  `id_animal` int NOT NULL,
  `date_rdv` date NOT NULL,
  `heure_rdv` time NOT NULL,
  `motif` varchar(255) DEFAULT NULL,
  `commentaire` text,
  `statut` enum('prévu','annulé','terminé') DEFAULT 'prévu',
  PRIMARY KEY (`id_rendezvous`),
  KEY `id_veterinaire` (`id_veterinaire`),
  KEY `id_animal` (`id_animal`),
  CONSTRAINT `Rendez_Vous_ibfk_1` FOREIGN KEY (`id_veterinaire`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `Rendez_Vous_ibfk_2` FOREIGN KEY (`id_animal`) REFERENCES `Animal` (`id_animal`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=130 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Rendez_Vous`
--

LOCK TABLES `Rendez_Vous` WRITE;
/*!40000 ALTER TABLE `Rendez_Vous` DISABLE KEYS */;
INSERT INTO `Rendez_Vous` VALUES (1,4,1,'2025-11-10','10:00:00','Vaccination annuelle','Rappel vaccins effectué','terminé'),(2,5,2,'2025-11-08','14:30:00','Traitement coryza','Antibiotiques prescrits','terminé'),(3,4,3,'2025-11-17','10:00:00','Bilan de santé',NULL,'prévu'),(4,5,4,'2025-11-17','09:00:00','Détartrage','Traitement gingivite','prévu'),(5,4,1,'2025-11-17','09:00:00','Vaccination annuelle','Piquouze','prévu'),(6,4,1,'2025-11-17','14:00:00','Vaccination annuelle','Papouze','prévu'),(7,5,1,'2025-11-17','08:30:00','Vaccination annuelle','Basile tournes','prévu'),(8,5,1,'2025-11-17','08:30:00','Vaccination annuelle','Basile tourneras 2 ','prévu'),(9,5,1,'2025-11-17','08:30:00','Vaccination annuelle','Piquouze 2 ','prévu'),(10,5,1,'2025-11-17','08:30:00','Vaccination annuelle','Piquouze','prévu'),(11,5,1,'2025-11-17','08:30:00','Vaccination annuelle','kaka','prévu'),(12,4,1,'2025-11-17','09:00:00','Vaccination annuelle','','prévu'),(13,4,1,'2025-11-17','09:00:00','Vaccination annuelle','O\'Reilly','prévu'),(14,4,1,'2025-11-17','14:00:00','Vaccination annuelle','','prévu'),(15,5,1,'2025-11-17','08:30:00','Vaccination annuelle','Back','prévu'),(16,5,1,'2025-11-17','08:30:00','Vaccination annuelle','rotopaff','prévu'),(17,5,1,'2025-11-17','08:30:00','Vaccination annuelle','','prévu'),(18,5,1,'2025-11-17','08:30:00','Vaccination annuelle','','prévu'),(20,16,1,'2026-05-12','08:15:00','Vaccination annuelle','Je prends de l\'avance pour faire vacciner mon bernard l\'hermite nommée bertrand et pas bernard parce que je suis original ','terminé'),(22,5,1,'2025-11-18','08:30:00','Other','KommInterne','prévu'),(23,16,7,'2025-12-30','07:00:00','Vaccination annuelle','Vaccine','terminé'),(28,16,1,'2025-12-05','08:05:00','Vaccination annuelle','ddqdq','prévu'),(31,16,1,'2025-11-29','08:00:00','Vaccination annuelle','','prévu'),(32,16,1,'2025-12-26','08:00:00','Other','mon','annulé'),(35,16,1,'2025-12-12','09:00:00','Traitement coryza','','prévu'),(36,16,1,'2025-12-12','08:00:00','Vaccination annuelle','','terminé'),(37,16,1,'2025-12-12','08:00:00','Vaccination annuelle','','prévu'),(40,16,1,'2025-12-12','11:45:00','Vaccination annuelle','','prévu'),(41,16,1,'2025-12-12','10:15:00','Vaccination annuelle','','prévu'),(43,16,1,'2025-12-12','13:15:00','Vaccination annuelle','12','prévu'),(44,16,1,'2025-12-12','14:00:00','Vaccination annuelle','12','prévu'),(45,16,1,'2025-12-12','12:30:00','Vaccination annuelle','','prévu'),(46,16,1,'2025-12-12','14:45:00','Vaccination annuelle','','prévu'),(48,16,1,'2025-12-12','17:00:00','Vaccination annuelle','','prévu'),(49,16,16,'2025-12-12','16:15:00','Vaccination annuelle','ac','prévu'),(50,16,17,'2025-12-12','17:45:00','Vaccination annuelle','','prévu'),(51,16,17,'2026-09-29','17:30:00','Vaccination annuelle','','annulé'),(52,16,18,'2026-08-08','12:00:00','Chirurgie','','terminé'),(53,16,17,'2026-09-29','14:30:00','Vaccination annuelle','','prévu'),(54,16,1,'2026-09-29','16:30:00','Détartrage','','prévu'),(55,16,1,'2026-12-12','17:00:00','Détartrage','','annulé'),(56,16,1,'2026-12-12','17:00:00','Vaccination annuelle','','prévu'),(57,16,1,'2026-09-29','09:30:00','Vaccination annuelle','','prévu'),(58,16,22,'2026-09-29','17:00:00','Vaccination annuelle','','prévu'),(59,16,1,'2026-09-29','11:00:00','Vaccination annuelle','','prévu'),(60,16,1,'2026-09-29','08:30:00','Vaccination annuelle','','terminé'),(61,16,1,'2026-09-29','09:00:00','Vaccination annuelle','','prévu'),(62,16,1,'2026-09-29','10:00:00','Vaccination annuelle','','prévu'),(64,16,23,'2026-09-29','08:30:00','Chirurgie','','annulé'),(66,16,26,'2026-08-08','12:00:00','Vaccination','','annulé'),(67,16,1,'2026-08-08','12:00:00','Chirurgie','','annulé'),(68,16,7,'2026-09-29','08:30:00','Chirurgie','','prévu'),(69,16,23,'2026-01-12','09:00:00','Chirurgie','','terminé'),(70,16,7,'2026-01-12','14:00:00','Chirurgie','','terminé'),(71,37,27,'2026-09-29','08:00:00','Traitement coryza','jsp brr brr ','prévu'),(73,16,26,'2026-01-12','14:30:00','Suivi','','terminé'),(74,16,23,'2026-01-12','14:00:00','Suivi','','prévu'),(75,16,1,'2026-01-12','13:30:00','Chirurgie','','terminé'),(76,16,3,'2026-01-12','13:30:00','Chirurgie','','annulé'),(77,16,26,'2026-01-12','14:00:00','Chirurgie','','prévu'),(78,16,26,'2026-01-12','13:30:00','Chirurgie','','prévu'),(80,16,1,'2026-09-29','12:30:00','Vaccination annuelle','','prévu'),(82,16,26,'2026-01-12','13:30:00','Chirurgie','','prévu'),(83,16,3,'2026-01-13','10:30:00','Chirurgie','','prévu'),(84,16,26,'2026-01-13','11:00:00','Chirurgie','','terminé'),(85,16,3,'2026-01-16','13:15:00','Vaccination','','terminé'),(86,16,3,'2026-01-16','14:45:00','Vaccination','','prévu'),(88,16,17,'2026-01-16','17:45:00','Chirurgie','','terminé'),(89,16,3,'2026-01-23','19:22:00','Chirurgie','','annulé'),(90,16,29,'2026-01-16','17:00:00','Urgence','','prévu'),(91,16,29,'2026-01-22','08:00:00','Urgence','','annulé'),(92,16,1,'2026-01-22','08:30:00','Vaccination annuelle','','annulé'),(93,16,26,'2026-01-22','08:30:00','Consultation générale','','annulé'),(95,16,31,'2026-01-22','09:00:00','Vaccination annuelle','','prévu'),(96,37,1,'2026-09-29','08:30:00','Vaccination annuelle','','prévu'),(97,37,1,'2026-09-29','08:30:00','Vaccination annuelle','','prévu'),(100,16,29,'2026-01-22','09:30:00','Chirurgie','','annulé'),(101,16,3,'2026-01-22','10:00:00','Chirurgie','','prévu'),(103,16,16,'2026-12-12','09:00:00','Vaccination annuelle','','prévu'),(104,37,32,'2026-09-29','08:45:00','Urgence','','prévu'),(105,16,29,'2026-01-22','11:00:00','Chirurgie','','terminé'),(107,16,16,'2026-09-29','13:00:00','Vaccination annuelle','','terminé'),(112,37,1,'2026-09-29','09:00:00','Vaccination annuelle','','prévu'),(120,46,26,'2026-01-19','08:30:00','Urgence','Urgence','terminé'),(121,42,1,'2026-01-26','15:00:00','Vaccination annuelle','','prévu'),(122,16,34,'2026-01-22','08:00:00','Détartrage','Je test','terminé'),(123,16,35,'2026-01-22','16:00:00','Vaccination annuelle','','prévu'),(124,37,1,'2026-09-29','17:30:00','Vaccination annuelle','','prévu'),(129,16,37,'2026-01-12','08:00:00','Détartrage','jsp','prévu');
/*!40000 ALTER TABLE `Rendez_Vous` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Specialisation_Veterinaire`
--

DROP TABLE IF EXISTS `Specialisation_Veterinaire`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Specialisation_Veterinaire` (
  `id_specialisation` int NOT NULL AUTO_INCREMENT,
  `id_veterinaire` int NOT NULL,
  `specialisation` varchar(150) NOT NULL,
  `date_obtention` date DEFAULT NULL,
  `description` text,
  PRIMARY KEY (`id_specialisation`),
  KEY `id_veterinaire` (`id_veterinaire`),
  CONSTRAINT `Specialisation_Veterinaire_ibfk_1` FOREIGN KEY (`id_veterinaire`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Specialisation_Veterinaire`
--

LOCK TABLES `Specialisation_Veterinaire` WRITE;
/*!40000 ALTER TABLE `Specialisation_Veterinaire` DISABLE KEYS */;
INSERT INTO `Specialisation_Veterinaire` VALUES (1,4,'Chirurgie générale','2018-06-15','Spécialiste en chirurgie'),(2,4,'Médecine interne','2020-09-10','Diagnostic des maladies complexes'),(3,5,'Dermatologie','2019-03-20','Traitement des maladies de peau'),(4,16,'Médecine générale','2025-11-25',NULL),(9,25,'Nouveau',NULL,NULL),(10,37,'Médecine générale',NULL,NULL),(11,42,'Médecine générale',NULL,NULL),(12,46,'Test',NULL,NULL),(13,26,'Test',NULL,NULL),(14,20,'Chirurgie',NULL,NULL);
/*!40000 ALTER TABLE `Specialisation_Veterinaire` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Utilisateur`
--

DROP TABLE IF EXISTS `Utilisateur`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Utilisateur` (
  `id_utilisateur` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) DEFAULT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Utilisateur`
--

LOCK TABLES `Utilisateur` WRITE;
/*!40000 ALTER TABLE `Utilisateur` DISABLE KEYS */;
INSERT INTO `Utilisateur` VALUES (1,'Dupont','Marie','marie.dupont@email.com','0612345678','$2y$10$abcdef123','client'),(2,'Martin','Pierre','pierre.martin@email.com',NULL,'$2y$10$abcdef124','client'),(3,'Bernard','Sophie','sophie.bernard@email.com','0634567890','$2y$10$abcdef125','client'),(4,'Lefevre','Dr. Jean','dr.lefevre@vetclinic.com','0601234567','$2y$10$abcdef126','veterinaire'),(5,'Laurent','Dr. Claire','dr.laurent@vetclinic.com','0602345678','$2y$10$abcdef127','veterinaire'),(6,'Admin','Système','admin@vetclinic.com','0600000000','$2y$10$abcdef128','admin'),(9,'test','test','test','test','test','admin'),(10,NULL,NULL,'test2',NULL,'$2y$10$8xgpB1/nIUtifHnOfuGJGetO1n/PStg8Tg3Fu9jvO85IKWTmwEfM.','admin'),(13,'Dupont','Marie','veterinaire1','0612345678','veterinaire_V69','client'),(16,'Dupont','Marie','vet@clinique.fr',NULL,'$2y$10$G.NtbtRqT5F6kYCQ7muHA.t5jRQwb5VTsBcJKUwePTnJ1H7x0ZWSK','veterinaire'),(20,'aa','aaa','aaa@maildq.fr','aaa','$2y$10$JBonB/GXLPaql.fNdJFR8.Kt/gfrhdgDxn1MkM.tT6V5Cd9fJMv6y','veterinaire'),(21,'Vachette','Donatien','tresorier@pasbdeinfo.com','0606060606','$2y$10$ZJEPYkPjVjxO2JYbMRpLX.aJ.ByeFr68rUCkMi6qD2OpzTMzatvWm','client'),(23,'BOB','Bob','Bobuchan@gmail.com','0655555554','$2y$10$WnrhvhFE3xgMbSDWPh96sOZmBthRYVz6TJI9QWLgvryKSAiHyri.2','client'),(24,'Chacha','patapim','jsp@gmail.com','0613131313','$2y$10$4LSLOMNa8p/bVaiz4CCOy.2EN/j47OGQV.bJdRtTtOVYr8Fy60aeW','client'),(25,'test4','test','test@KQJDKJ.fr','test12','$2y$10$FmC1p.TNSdMqWGs3PBC6Oe5zNZ6Fjzv5JLjt2rxITYWIk7Nsfeex.','veterinaire'),(26,'ddq','dqdqd','dqd@sls.com','1212212','$2y$10$C2w1R19XAkaYTJiS9FIMOehkLQQRzkKI/c5fY90RuaP13hh3W0Vcq','veterinaire'),(31,'sabbani','Monsef','monsefsab01@gmail.com','0745565465','$2y$10$JmRT/vZDMZxmjcrm04pauOTeEPVfgvwKPpHM4cwjxfco6Xoc4pLkm','client'),(32,'','','','','$2y$10$rdxotnmDklJoyKPgPVw4HuJsr0i1WVFhkiL68ieiZif052Ntpk/0y','client'),(34,'sabbani','Monsef','monsefsabbani@gmail.com','','$2y$10$fz70pv6Z6qQqfW.f9EXDpeNk8s9KaEnTSaJubUzYxo5S0/YyUy6UC','client'),(36,'sabbani','Monef','monsefani@gmail.com','0745565460','$2y$10$RoJXwNB7oeI.cYA3E9uNQ.qilOPY..KRVWDb23nMQcpQTm3CJufRu','client'),(37,'Brr brr','Patapim','patapim@gmail.com','12345678','$2y$10$Mwc8.MdPvHrAvZ..EuYks.N2Ohkyxu4AU/gb5piGp3uggDZNiwKNC','veterinaire'),(39,'sabb','nsef','monb01@gmail.com','0745565345','$2y$10$IzqUAHEXexLWWro42LYfeuh1Yi3N/2Lgba.nzoB.Dj6.PT6c5Pxk6','client'),(42,'SABBANII','Monsef','monsefsabbanii@gmail.com','0745565460','$2y$10$r2YLVno.dGOIY1JgJNIAs.10h.4..UYJLUz2hxiPKuyAu5CJJ2VFu','veterinaire'),(45,'Croquettes Premium Chien 10kg','AAAAA','brr@gm.com','12123','$2y$10$c/g/Q26WgnMvbymr9JdntORb3wfztVwCv5xKnEc4RkF2qJoyuu7jS','veterinaire'),(46,'Laisse Nylon','test1','laisse@gmail.com','121234234','$2y$10$NuysCE/mzIEov47tSI.zbO3tJ1LfTghzP21YN5ZG302PohvxTgWte','veterinaire'),(47,'unVet','vet','vet@vet.com','34345656','$2y$10$hZavpOkHlJDelWnlcEADBOqTCwIhA58hirPGHER0oJlOWnLhQPbNO','veterinaire'),(48,'jesaispas','jesaispas','t@gmail.com','12129090','$2y$10$uvMjhsWNjzyHLX5XxIQQIO9du.rSkrpQPE5j/8pPkSfk5xgIEQJr6','veterinaire'),(49,'Monsef','monsef','ms@gmail.com','1212121212','$2y$10$RUgpYmOF2.zquYsRPIm.VubD6jCB85QxbFD3xeUqMPD.rBAuABFEy','veterinaire');
/*!40000 ALTER TABLE `Utilisateur` ENABLE KEYS */;
UNLOCK TABLES;
-- SET @@SESSION.SQL_LOG_BIN = @MYSQLDUMP_TEMP_LOG_BIN;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-02-12 14:23:16
=======





<!DOCTYPE html>
<html class="gl-light ui-neutral with-top-bar with-header application-chrome page-with-panels with-gl-container-queries " lang="en">
<head prefix="og: http://ogp.me/ns#">
<meta charset="utf-8">
<meta content="IE=edge" http-equiv="X-UA-Compatible">
<meta content="width=device-width, initial-scale=1" name="viewport">
<title>export_aiven.sql · 90160f0e39cedabce99fb5fff7d94c7459cb4737 · FAYT ETHAN p2402802 / Clinique_Vet_Sae_S3 · GitLab</title>
<script>
//<![CDATA[
window.gon={};gon.api_version="v4";gon.default_avatar_url="https://forge.univ-lyon1.fr/assets/no_avatar-849f9c04a3a0d0cea2424ae97b27447dc64a7dbfae83c036c45b403392f0e8ba.png";gon.max_file_size=5;gon.asset_host=null;gon.webpack_public_path="/assets/webpack/";gon.relative_url_root="";gon.user_color_mode="gl-light";gon.user_color_scheme="white";gon.markdown_surround_selection=true;gon.markdown_automatic_lists=true;gon.markdown_maintain_indentation=false;gon.math_rendering_limits_enabled=true;gon.allow_immediate_namespaces_deletion=true;gon.iframe_rendering_enabled=false;gon.iframe_rendering_allowlist=[];gon.recaptcha_api_server_url="https://www.recaptcha.net/recaptcha/api.js";gon.recaptcha_sitekey="";gon.gitlab_url="https://forge.univ-lyon1.fr";gon.promo_url="https://about.gitlab.com";gon.forum_url="https://forum.gitlab.com";gon.docs_url="https://docs.gitlab.com";gon.revision="8138e9a8a2f";gon.feature_category="source_code_management";gon.gitlab_logo="/assets/gitlab_logo-2957169c8ef64c58616a1ac3f4fc626e8a35ce4eb3ed31bb0d873712f2a041a0.png";gon.secure=true;gon.sprite_icons="/assets/icons-dafe78f1f5f3f39844d40e6211b4b6b2b89533b96324c26e6ca12cfd6cf1b0ca.svg";gon.sprite_file_icons="/assets/file_icons/file_icons-90de312d3dbe794a19dee8aee171f184ff69ca9c9cf9fe37e8b254e84c3a1543.svg";gon.illustrations_path="/images/illustrations.svg";gon.emoji_sprites_css_path="/assets/emoji_sprites-bd26211944b9d072037ec97cb138f1a52cd03ef185cd38b8d1fcc963245199a1.css";gon.emoji_backend_version=4;gon.gridstack_css_path="/assets/lazy_bundles/gridstack-f42069e5c7b1542688660592b48f2cbd86e26b77030efd195d124dbd8fe64434.css";gon.test_env=false;gon.disable_animations=false;gon.suggested_label_colors={"#cc338b":"Magenta-pink","#dc143c":"Crimson","#c21e56":"Rose red","#cd5b45":"Dark coral","#ed9121":"Carrot orange","#eee600":"Titanium yellow","#009966":"Green-cyan","#8fbc8f":"Dark sea green","#6699cc":"Blue-gray","#e6e6fa":"Lavender","#9400d3":"Dark violet","#330066":"Deep violet","#36454f":"Charcoal grey","#808080":"Gray"};gon.first_day_of_week=0;gon.time_display_relative=true;gon.time_display_format=0;gon.ee=false;gon.jh=false;gon.dot_com=false;gon.uf_error_prefix="UF";gon.pat_prefix="glpat-";gon.keyboard_shortcuts_enabled=true;gon.broadcast_message_dismissal_path="/-/users/broadcast_message_dismissals";gon.diagramsnet_url="https://embed.diagrams.net";gon.version="18.8.5";gon.current_user_id=7475;gon.current_username="p2303777";gon.current_user_fullname="MISTOIHI SAMIA p2303777";gon.current_user_avatar_url="https://secure.gravatar.com/avatar/7b5c022529d086628f975a6d38da166b0c0fb7adf8f31d5cf2b94c86a1817cb1?s=80\u0026d=identicon";gon.text_editor="not_set";gon.features={"uiForOrganizations":false,"organizationSwitching":false,"findAndReplace":false,"removeMonitorMetrics":true,"newProjectCreationForm":false,"workItemsClientSideBoards":false,"glqlWorkItems":true,"glqlAggregation":false,"glqlTypescript":false,"archiveGroup":false,"accessibleLoadingButton":false,"projectStudioEnabled":true,"allowIframesInMarkdown":false,"inlineBlame":false,"repositoryFileTreeBrowser":false,"blobEditRefactor":false};
//]]>
</script>
<script>
//<![CDATA[
window.uploads_path = "/p2402802/clinique_vet_sae_s3/uploads";



//]]>
</script>

<script>
//<![CDATA[
var gl = window.gl || {};
gl.startup_calls = null;
gl.startup_graphql_calls = [{"query":"query getBlobInfo(\n  $projectPath: ID!\n  $filePath: [String!]!\n  $ref: String!\n  $refType: RefType\n  $shouldFetchRawText: Boolean!\n) {\n  project(fullPath: $projectPath) {\n    __typename\n    id\n    repository {\n      __typename\n      empty\n      blobs(paths: $filePath, ref: $ref, refType: $refType) {\n        __typename\n        nodes {\n          __typename\n          id\n          webPath\n          name\n          size\n          rawSize\n          rawTextBlob @include(if: $shouldFetchRawText)\n          fileType\n          language\n          path\n          blamePath\n          editBlobPath\n          gitpodBlobUrl\n          ideEditPath\n          forkAndEditPath\n          ideForkAndEditPath\n          codeNavigationPath\n          projectBlobPathRoot\n          forkAndViewPath\n          environmentFormattedExternalUrl\n          environmentExternalUrlForRouteMap\n          canModifyBlob\n          canModifyBlobWithWebIde\n          canCurrentUserPushToBranch\n          archived\n          storedExternally\n          externalStorage\n          externalStorageUrl\n          rawPath\n          replacePath\n          pipelineEditorPath\n          simpleViewer {\n            fileType\n            tooLarge\n            type\n            renderError\n          }\n          richViewer {\n            fileType\n            tooLarge\n            type\n            renderError\n          }\n        }\n      }\n    }\n  }\n}\n","variables":{"projectPath":"p2402802/clinique_vet_sae_s3","ref":"90160f0e39cedabce99fb5fff7d94c7459cb4737","refType":null,"filePath":"export_aiven.sql","shouldFetchRawText":true}}];

if (gl.startup_calls && window.fetch) {
  Object.keys(gl.startup_calls).forEach(apiCall => {
   gl.startup_calls[apiCall] = {
      fetchCall: fetch(apiCall, {
        // Emulate XHR for Rails AJAX request checks
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        },
        // fetch won’t send cookies in older browsers, unless you set the credentials init option.
        // We set to `same-origin` which is default value in modern browsers.
        // See https://github.com/whatwg/fetch/pull/585 for more information.
        credentials: 'same-origin'
      })
    };
  });
}
if (gl.startup_graphql_calls && window.fetch) {
  const headers = {"X-CSRF-Token":"4EzURCUnpGA9yNWiI8xQunEfjJJMe18VqPsBj84W3sFZM8uWU4lBN3ZfbC32Flgnexq2dbGsEBLLjYrdoP27Kg","x-gitlab-feature-category":"source_code_management"};
  const url = `https://forge.univ-lyon1.fr/api/graphql`

  const opts = {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      ...headers,
    }
  };

  gl.startup_graphql_calls = gl.startup_graphql_calls.map(call => ({
    ...call,
    fetchCall: fetch(url, {
      ...opts,
      credentials: 'same-origin',
      body: JSON.stringify(call)
    })
  }))
}


//]]>
</script>

<link rel="prefetch" href="/assets/webpack/monaco.2f50fc5f.chunk.js">

<link rel="stylesheet" href="/assets/application-cf4aa50cbc2dc9eb0c198d2424a0669f5788a487e0b84edbbd5535eb9d362c7d.css" />
<link rel="stylesheet" href="/assets/page_bundles/tree-87852cf755928d514a7c18c7bc442022c92b8887a274746dadf9ab0f18417de8.css" /><link rel="stylesheet" href="/assets/page_bundles/projects-5ff1d9a4f328199704b89fcdbf5501b932b19e481ac1139171ece972e7cf4c7f.css" /><link rel="stylesheet" href="/assets/page_bundles/commit_description-9e7efe20f0cef17d0606edabfad0418e9eb224aaeaa2dae32c817060fa60abcc.css" /><link rel="stylesheet" href="/assets/page_bundles/work_items-af321897c3b1ae7c1f6f0cb993681211b837df7ec8e5ff59e3795fd08ab83a13.css" /><link rel="stylesheet" href="/assets/page_bundles/notes_shared-8f7a9513332533cc4a53b3be3d16e69570e82bc87b3f8913578eaeb0dce57e21.css" />
<link rel="stylesheet" href="/assets/tailwind_cqs-803bc25d974cea7d6b5a09eb2f7afbe7cbe03c98a0b79af533c664c4b3d075aa.css" />


<link rel="stylesheet" href="/assets/fonts-deb7ad1d55ca77c0172d8538d53442af63604ff490c74acc2859db295c125bdb.css" />
<link rel="stylesheet" href="/assets/highlight/themes/white-c47e38e4a3eafd97b389c0f8eec06dce295f311cdc1c9e55073ea9406b8fe5b0.css" />

<script src="/assets/webpack/runtime.2d7f6004.bundle.js" defer="defer"></script>
<script src="/assets/webpack/main.4e14f048.chunk.js" defer="defer"></script>
<script src="/assets/webpack/tracker.4ac2efa2.chunk.js" defer="defer"></script>
<script>
//<![CDATA[
window.snowplowOptions = {"namespace":"gl","hostname":"forge.univ-lyon1.fr:443","postPath":"/-/collect_events","forceSecureTracker":true,"appId":"gitlab_sm"};
gl = window.gl || {};
gl.snowplowStandardContext = {"schema":"iglu:com.gitlab/gitlab_standard/jsonschema/1-1-7","data":{"environment":"self-managed","source":"gitlab-rails","correlation_id":"01KJJ0N976GSCZFBVY6BS1MEV8","plan":"free","extra":{},"user_id":"VT9SeWIGtsQZwJvA9zcKnjTR0Yp5qZYzM3PgkgnGA90=","global_user_id":"1wzZWMoypi1bPvepBenfORRVRHbvgXxcmCK53Aun+mM=","user_type":"human","is_gitlab_team_member":null,"namespace_id":36935,"ultimate_parent_namespace_id":36935,"project_id":41029,"feature_enabled_by_namespace_ids":null,"realm":"self-managed","deployment_type":"self-managed","instance_id":"f5c82296-3542-4f65-b1c2-1dda5e480b60","unique_instance_id":"e9abbee5-cb54-5525-ac40-d56fb72acea0","host_name":"forge.univ-lyon1.fr","instance_version":"18.8.5","context_generated_at":"2026-02-28T11:38:07.142Z"}};
gl.snowplowPseudonymizedPageUrl = "https://forge.univ-lyon1.fr/namespace36935/project41029/-/blob/:repository_path";
gl.maskedDefaultReferrerUrl = "https://forge.univ-lyon1.fr/namespace/project/-/tree/id";
gl.ga4MeasurementId = 'G-ENFH3X7M5Y';
gl.duoEvents = [];
gl.onlySendDuoEvents = false;


//]]>
</script>
<link rel="preload" href="/assets/application-cf4aa50cbc2dc9eb0c198d2424a0669f5788a487e0b84edbbd5535eb9d362c7d.css" as="style" type="text/css">
<link rel="preload" href="/assets/highlight/themes/white-c47e38e4a3eafd97b389c0f8eec06dce295f311cdc1c9e55073ea9406b8fe5b0.css" as="style" type="text/css">




<script src="/assets/webpack/commons-pages.groups.new-pages.import.gitlab_projects.new-pages.import.manifest.new-pages.projects.n-44c6c18e.606004de.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.search.show-super_sidebar.dcb4ef4b.chunk.js" defer="defer"></script>
<script src="/assets/webpack/super_sidebar.e69735ca.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects-pages.projects.activity-pages.projects.alert_management.details-pages.project-8c2226c2.4213297f.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.admin.application_settings-pages.admin.application_settings.appearances.preview_sign_i-508dffe9.443f1a02.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.admin.impersonation_tokens-pages.groups.issues-pages.groups.merge_requests-pages.group-6b79f70e.1497c876.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.import.bitbucket_server.new-pages.import.gitea.new-pages.import.gitlab_projects.new-pa-7a549248.80e44fb5.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.show-pages.projects.show-pages.projects.snippets.edit-pages.projects.sni-42df7d4c.ffb72640.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.show-pages.projects.show-pages.projects.snippets.show-pages.projects.tre-c684fcf6.49e2e9e8.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.edit-pages.projects.blob.new-pages.projects.blob.show-pages.projects.sho-ec79e51c.64cb1109.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.show-pages.projects.commits.show-pages.projects.show-pages.projects.tree.show.edb397ff.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.show-pages.projects.show-pages.projects.tree.show-pages.search.show.162f3850.chunk.js" defer="defer"></script>
<script src="/assets/webpack/ca242944.8a8fa80c.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blame.show-pages.projects.blob.show-pages.projects.show-pages.projects.tree.show.526b584b.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.show-pages.projects.show-pages.projects.tree.show.cbb35ebe.chunk.js" defer="defer"></script>
<script src="/assets/webpack/commons-pages.projects.blob.show-pages.projects.tree.show-treeList.5b5d8920.chunk.js" defer="defer"></script>
<script src="/assets/webpack/pages.projects.blob.show.8e09b528.chunk.js" defer="defer"></script>

<meta content="object" property="og:type">
<meta content="GitLab" property="og:site_name">
<meta content="export_aiven.sql · 90160f0e39cedabce99fb5fff7d94c7459cb4737 · FAYT ETHAN p2402802 / Clinique_Vet_Sae_S3 · GitLab" property="og:title">
<meta content="Gitlab du département Informatique" property="og:description">
<meta content="https://forge.univ-lyon1.fr/assets/twitter_card-570ddb06edf56a2312253c5872489847a0f385112ddbcd71ccfa1570febab5d2.jpg" property="og:image">
<meta content="64" property="og:image:width">
<meta content="64" property="og:image:height">
<meta content="https://forge.univ-lyon1.fr/p2402802/clinique_vet_sae_s3/-/blob/90160f0e39cedabce99fb5fff7d94c7459cb4737/export_aiven.sql" property="og:url">
<meta content="summary" property="twitter:card">
<meta content="export_aiven.sql · 90160f0e39cedabce99fb5fff7d94c7459cb4737 · FAYT ETHAN p2402802 / Clinique_Vet_Sae_S3 · GitLab" property="twitter:title">
<meta content="Gitlab du département Informatique" property="twitter:description">
<meta content="https://forge.univ-lyon1.fr/assets/twitter_card-570ddb06edf56a2312253c5872489847a0f385112ddbcd71ccfa1570febab5d2.jpg" property="twitter:image">

<meta name="csrf-param" content="authenticity_token" />
<meta name="csrf-token" content="-irPXiq-KHLAnK2DPaeZf4pKLsT08EgYk1EncH8M6KtDVdCMXBDNJYsLFAzofZHigE8UIwknBx_wJ6wiEeeNQA" />
<meta name="csp-nonce" />
<meta name="action-cable-url" content="/-/cable" />
<link href="/-/manifest.json" rel="manifest">
<link rel="icon" type="image/png" href="/assets/favicon-72a2cad5025aa931d6ea56c3201d1f18e68a8cd39788c7c80d5b2b82aa5143ef.png" id="favicon" data-original-href="/assets/favicon-72a2cad5025aa931d6ea56c3201d1f18e68a8cd39788c7c80d5b2b82aa5143ef.png" />
<link rel="apple-touch-icon" type="image/x-icon" href="/assets/apple-touch-icon-b049d4bc0dd9626f31db825d61880737befc7835982586d015bded10b4435460.png" />
<link href="/search/opensearch.xml" rel="search" title="Search GitLab" type="application/opensearchdescription+xml">




<meta content="Gitlab du département Informatique" name="description">
<meta content="#F1F0F6" name="theme-color">
</head>

<body class="tab-width-8 gl-browser-chrome gl-platform-windows " data-namespace-id="36935" data-page="projects:blob:show" data-page-type-id="90160f0e39cedabce99fb5fff7d94c7459cb4737/export_aiven.sql" data-project="clinique_vet_sae_s3" data-project-full-path="p2402802/clinique_vet_sae_s3" data-project-id="41029" data-project-studio-enabled="true">
<div id="js-tooltips-container"></div>

<script>
//<![CDATA[
gl = window.gl || {};
gl.client = {"isChrome":true,"isWindows":true};


//]]>
</script>


<header class="super-topbar js-super-topbar"></header>
<div class="layout-page js-page-layout page-with-super-sidebar">
<script>
//<![CDATA[
const outer = document.createElement('div');
outer.style.visibility = 'hidden';
outer.style.overflow = 'scroll';
document.body.appendChild(outer);
const inner = document.createElement('div');
outer.appendChild(inner);
const scrollbarWidth = outer.offsetWidth - inner.offsetWidth;
outer.parentNode.removeChild(outer);
document.documentElement.style.setProperty('--scrollbar-width', `${scrollbarWidth}px`);

//]]>
</script><aside class="js-super-sidebar super-sidebar super-sidebar-loading" data-command-palette="{&quot;project_files_url&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/files/90160f0e39cedabce99fb5fff7d94c7459cb4737?format=json&quot;,&quot;project_blob_url&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/blob/90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;}" data-force-desktop-expanded-sidebar="" data-is-saas="false" data-root-path="/" data-sidebar="{&quot;whats_new_most_recent_release_items_count&quot;:3,&quot;whats_new_version_digest&quot;:&quot;216b3570203fa72394c66998b237a59653270aeb95aace325fef065a89fdf3b3&quot;,&quot;whats_new_read_articles&quot;:[],&quot;whats_new_mark_as_read_path&quot;:&quot;/-/whats_new/mark_as_read&quot;,&quot;is_logged_in&quot;:true,&quot;compare_plans_url&quot;:&quot;https://about.gitlab.com/pricing&quot;,&quot;context_switcher_links&quot;:[{&quot;title&quot;:&quot;Your work&quot;,&quot;link&quot;:&quot;/&quot;,&quot;icon&quot;:&quot;work&quot;},{&quot;title&quot;:&quot;Explore&quot;,&quot;link&quot;:&quot;/explore&quot;,&quot;icon&quot;:&quot;compass&quot;},{&quot;title&quot;:&quot;Profile&quot;,&quot;link&quot;:&quot;/-/user_settings/profile&quot;,&quot;icon&quot;:&quot;profile&quot;},{&quot;title&quot;:&quot;Preferences&quot;,&quot;link&quot;:&quot;/-/profile/preferences&quot;,&quot;icon&quot;:&quot;preferences&quot;}],&quot;current_menu_items&quot;:[{&quot;id&quot;:&quot;project_overview&quot;,&quot;title&quot;:&quot;Clinique_Vet_Sae_S3&quot;,&quot;entity_id&quot;:41029,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3&quot;,&quot;link_classes&quot;:&quot;shortcuts-project&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;manage_menu&quot;,&quot;title&quot;:&quot;Manage&quot;,&quot;icon&quot;:&quot;users&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/activity&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;activity&quot;,&quot;title&quot;:&quot;Activity&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/activity&quot;,&quot;link_classes&quot;:&quot;shortcuts-project-activity&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;members&quot;,&quot;title&quot;:&quot;Members&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/project_members&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;labels&quot;,&quot;title&quot;:&quot;Labels&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/labels&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;plan_menu&quot;,&quot;title&quot;:&quot;Plan&quot;,&quot;icon&quot;:&quot;planning&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/issues&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;project_issue_list&quot;,&quot;title&quot;:&quot;Issues&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/issues&quot;,&quot;link_classes&quot;:&quot;shortcuts-issues has-sub-items&quot;,&quot;pill_count_field&quot;:&quot;openIssuesCount&quot;,&quot;pill_count_dynamic&quot;:false,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;boards&quot;,&quot;title&quot;:&quot;Issue boards&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/boards&quot;,&quot;link_classes&quot;:&quot;shortcuts-issue-boards&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;milestones&quot;,&quot;title&quot;:&quot;Milestones&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/milestones&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;project_wiki&quot;,&quot;title&quot;:&quot;Wiki&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/wikis/home&quot;,&quot;link_classes&quot;:&quot;shortcuts-wiki&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;code_menu&quot;,&quot;title&quot;:&quot;Code&quot;,&quot;icon&quot;:&quot;code&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/merge_requests&quot;,&quot;is_active&quot;:true,&quot;items&quot;:[{&quot;id&quot;:&quot;project_merge_request_list&quot;,&quot;title&quot;:&quot;Merge requests&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/merge_requests&quot;,&quot;link_classes&quot;:&quot;shortcuts-merge_requests&quot;,&quot;pill_count_field&quot;:&quot;openMergeRequestsCount&quot;,&quot;pill_count_dynamic&quot;:false,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;files&quot;,&quot;title&quot;:&quot;Repository&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/tree/90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;link_classes&quot;:&quot;shortcuts-tree&quot;,&quot;is_active&quot;:true},{&quot;id&quot;:&quot;branches&quot;,&quot;title&quot;:&quot;Branches&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/branches&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;commits&quot;,&quot;title&quot;:&quot;Commits&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/commits/90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;link_classes&quot;:&quot;shortcuts-commits&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;tags&quot;,&quot;title&quot;:&quot;Tags&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/tags&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;graphs&quot;,&quot;title&quot;:&quot;Repository graph&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/network/90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;link_classes&quot;:&quot;shortcuts-network&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;compare&quot;,&quot;title&quot;:&quot;Compare revisions&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/compare?from=main\u0026to=90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;project_snippets&quot;,&quot;title&quot;:&quot;Snippets&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/snippets&quot;,&quot;link_classes&quot;:&quot;shortcuts-snippets&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;build_menu&quot;,&quot;title&quot;:&quot;Build&quot;,&quot;icon&quot;:&quot;rocket&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/pipelines&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;pipelines&quot;,&quot;title&quot;:&quot;Pipelines&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/pipelines&quot;,&quot;link_classes&quot;:&quot;shortcuts-pipelines&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;jobs&quot;,&quot;title&quot;:&quot;Jobs&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/jobs&quot;,&quot;link_classes&quot;:&quot;shortcuts-builds&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;pipelines_editor&quot;,&quot;title&quot;:&quot;Pipeline editor&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/ci/editor?branch_name=90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;pipeline_schedules&quot;,&quot;title&quot;:&quot;Pipeline schedules&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/pipeline_schedules&quot;,&quot;link_classes&quot;:&quot;shortcuts-builds&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;artifacts&quot;,&quot;title&quot;:&quot;Artifacts&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/artifacts&quot;,&quot;link_classes&quot;:&quot;shortcuts-builds&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;secure_menu&quot;,&quot;title&quot;:&quot;Secure&quot;,&quot;icon&quot;:&quot;shield&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/security/configuration&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;configuration&quot;,&quot;title&quot;:&quot;Security configuration&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/security/configuration&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;deploy_menu&quot;,&quot;title&quot;:&quot;Deploy&quot;,&quot;icon&quot;:&quot;deployments&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/releases&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;releases&quot;,&quot;title&quot;:&quot;Releases&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/releases&quot;,&quot;link_classes&quot;:&quot;shortcuts-deployments-releases&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;feature_flags&quot;,&quot;title&quot;:&quot;Feature flags&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/feature_flags&quot;,&quot;link_classes&quot;:&quot;shortcuts-feature-flags&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;packages_registry&quot;,&quot;title&quot;:&quot;Package registry&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/packages&quot;,&quot;link_classes&quot;:&quot;shortcuts-container-registry&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;container_registry&quot;,&quot;title&quot;:&quot;Container registry&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/container_registry&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;model_registry&quot;,&quot;title&quot;:&quot;Model registry&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/ml/models&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;operations_menu&quot;,&quot;title&quot;:&quot;Operate&quot;,&quot;icon&quot;:&quot;cloud-pod&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/environments&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;environments&quot;,&quot;title&quot;:&quot;Environments&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/environments&quot;,&quot;link_classes&quot;:&quot;shortcuts-environments&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;kubernetes&quot;,&quot;title&quot;:&quot;Kubernetes clusters&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/clusters&quot;,&quot;link_classes&quot;:&quot;shortcuts-kubernetes&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;terraform_states&quot;,&quot;title&quot;:&quot;Terraform states&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/terraform&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;infrastructure_registry&quot;,&quot;title&quot;:&quot;Terraform modules&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/terraform_module_registry&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;monitor_menu&quot;,&quot;title&quot;:&quot;Monitor&quot;,&quot;icon&quot;:&quot;monitor&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/error_tracking&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;error_tracking&quot;,&quot;title&quot;:&quot;Error Tracking&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/error_tracking&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;alert_management&quot;,&quot;title&quot;:&quot;Alerts&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/alert_management&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;incidents&quot;,&quot;title&quot;:&quot;Incidents&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/incidents&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false},{&quot;id&quot;:&quot;analyze_menu&quot;,&quot;title&quot;:&quot;Analyze&quot;,&quot;icon&quot;:&quot;chart&quot;,&quot;avatar_shape&quot;:&quot;rect&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/value_stream_analytics&quot;,&quot;is_active&quot;:false,&quot;items&quot;:[{&quot;id&quot;:&quot;cycle_analytics&quot;,&quot;title&quot;:&quot;Value stream analytics&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/value_stream_analytics&quot;,&quot;link_classes&quot;:&quot;shortcuts-project-cycle-analytics&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;contributors&quot;,&quot;title&quot;:&quot;Contributor analytics&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/graphs/90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;ci_cd_analytics&quot;,&quot;title&quot;:&quot;CI/CD analytics&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/pipelines/charts&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;repository_analytics&quot;,&quot;title&quot;:&quot;Repository analytics&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/graphs/90160f0e39cedabce99fb5fff7d94c7459cb4737/charts&quot;,&quot;link_classes&quot;:&quot;shortcuts-repository-charts&quot;,&quot;is_active&quot;:false},{&quot;id&quot;:&quot;model_experiments&quot;,&quot;title&quot;:&quot;Model experiments&quot;,&quot;link&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/ml/experiments&quot;,&quot;is_active&quot;:false}],&quot;separated&quot;:false}],&quot;current_context_header&quot;:&quot;Project&quot;,&quot;university_path&quot;:&quot;https://university.gitlab.com&quot;,&quot;support_path&quot;:&quot;https://forge.univ-lyon1.fr/EMMANUEL.COQUERY/forge/wikis/FAQ&quot;,&quot;docs_path&quot;:&quot;/help/docs&quot;,&quot;display_whats_new&quot;:true,&quot;show_version_check&quot;:false,&quot;search&quot;:{&quot;search_path&quot;:&quot;/search&quot;,&quot;issues_path&quot;:&quot;/dashboard/issues&quot;,&quot;mr_path&quot;:&quot;/dashboard/merge_requests&quot;,&quot;autocomplete_path&quot;:&quot;/search/autocomplete&quot;,&quot;settings_path&quot;:&quot;/search/settings&quot;,&quot;search_context&quot;:{&quot;project&quot;:{&quot;id&quot;:41029,&quot;name&quot;:&quot;Clinique_Vet_Sae_S3&quot;},&quot;project_metadata&quot;:{&quot;mr_path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/merge_requests?assignee_username=p2303777&quot;,&quot;issues_path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/issues&quot;},&quot;code_search&quot;:true,&quot;ref&quot;:&quot;90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;scope&quot;:null,&quot;for_snippets&quot;:null}},&quot;panel_type&quot;:&quot;project&quot;,&quot;shortcut_links&quot;:[{&quot;title&quot;:&quot;Milestones&quot;,&quot;href&quot;:&quot;/dashboard/milestones&quot;,&quot;css_class&quot;:&quot;dashboard-shortcuts-milestones&quot;},{&quot;title&quot;:&quot;Snippets&quot;,&quot;href&quot;:&quot;/dashboard/snippets&quot;,&quot;css_class&quot;:&quot;dashboard-shortcuts-snippets&quot;},{&quot;title&quot;:&quot;Activity&quot;,&quot;href&quot;:&quot;/dashboard/activity&quot;,&quot;css_class&quot;:&quot;dashboard-shortcuts-activity&quot;},{&quot;title&quot;:&quot;Groups&quot;,&quot;href&quot;:&quot;/dashboard/groups&quot;,&quot;css_class&quot;:&quot;dashboard-shortcuts-groups&quot;},{&quot;title&quot;:&quot;Projects&quot;,&quot;href&quot;:&quot;/dashboard/projects&quot;,&quot;css_class&quot;:&quot;dashboard-shortcuts-projects&quot;},{&quot;title&quot;:&quot;Create a new issue&quot;,&quot;href&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/issues/new&quot;,&quot;css_class&quot;:&quot;shortcuts-new-issue&quot;}],&quot;terms&quot;:null,&quot;is_admin&quot;:false,&quot;name&quot;:&quot;MISTOIHI SAMIA p2303777&quot;,&quot;username&quot;:&quot;p2303777&quot;,&quot;admin_url&quot;:&quot;/admin&quot;,&quot;admin_mode&quot;:{&quot;admin_mode_feature_enabled&quot;:false,&quot;admin_mode_active&quot;:false,&quot;enter_admin_mode_url&quot;:&quot;/admin/session/new&quot;,&quot;leave_admin_mode_url&quot;:&quot;/admin/session/destroy&quot;,&quot;user_is_admin&quot;:false},&quot;avatar_url&quot;:&quot;https://secure.gravatar.com/avatar/7b5c022529d086628f975a6d38da166b0c0fb7adf8f31d5cf2b94c86a1817cb1?s=80\u0026d=identicon&quot;,&quot;has_link_to_profile&quot;:true,&quot;link_to_profile&quot;:&quot;/p2303777&quot;,&quot;logo_url&quot;:null,&quot;status&quot;:{&quot;can_update&quot;:true,&quot;busy&quot;:null,&quot;customized&quot;:null,&quot;availability&quot;:&quot;&quot;,&quot;emoji&quot;:null,&quot;message_html&quot;:null,&quot;message&quot;:null,&quot;clear_after&quot;:null},&quot;settings&quot;:{&quot;has_settings&quot;:true,&quot;profile_path&quot;:&quot;/-/user_settings/profile&quot;,&quot;profile_preferences_path&quot;:&quot;/-/profile/preferences&quot;},&quot;user_counts&quot;:{&quot;assigned_issues&quot;:0,&quot;assigned_merge_requests&quot;:0,&quot;review_requested_merge_requests&quot;:0,&quot;todos&quot;:0,&quot;last_update&quot;:1772278687182},&quot;can_sign_out&quot;:true,&quot;sign_out_link&quot;:&quot;/users/sign_out&quot;,&quot;issues_dashboard_path&quot;:&quot;/dashboard/issues?assignee_username=p2303777&quot;,&quot;merge_request_dashboard_path&quot;:&quot;/dashboard/merge_requests&quot;,&quot;todos_dashboard_path&quot;:&quot;/dashboard/todos&quot;,&quot;create_new_menu_groups&quot;:[{&quot;name&quot;:&quot;In this project&quot;,&quot;items&quot;:[{&quot;text&quot;:&quot;New issue&quot;,&quot;href&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/issues/new&quot;,&quot;component&quot;:&quot;create_new_work_item_modal&quot;,&quot;extraAttrs&quot;:{&quot;data-track-label&quot;:&quot;new_issue&quot;,&quot;data-track-action&quot;:&quot;click_link&quot;,&quot;data-track-property&quot;:&quot;nav_create_menu&quot;,&quot;data-testid&quot;:&quot;create_menu_item&quot;,&quot;data-qa-create-menu-item&quot;:&quot;new_issue&quot;}},{&quot;text&quot;:&quot;New merge request&quot;,&quot;href&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/merge_requests/new&quot;,&quot;component&quot;:null,&quot;extraAttrs&quot;:{&quot;data-track-label&quot;:&quot;new_mr&quot;,&quot;data-track-action&quot;:&quot;click_link&quot;,&quot;data-track-property&quot;:&quot;nav_create_menu&quot;,&quot;data-testid&quot;:&quot;create_menu_item&quot;,&quot;data-qa-create-menu-item&quot;:&quot;new_mr&quot;}},{&quot;text&quot;:&quot;New snippet&quot;,&quot;href&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/snippets/new&quot;,&quot;component&quot;:null,&quot;extraAttrs&quot;:{&quot;data-track-label&quot;:&quot;new_snippet&quot;,&quot;data-track-action&quot;:&quot;click_link&quot;,&quot;data-track-property&quot;:&quot;nav_create_menu&quot;,&quot;data-testid&quot;:&quot;create_menu_item&quot;,&quot;data-qa-create-menu-item&quot;:&quot;new_snippet&quot;}}]},{&quot;name&quot;:&quot;In GitLab&quot;,&quot;items&quot;:[{&quot;text&quot;:&quot;New project/repository&quot;,&quot;href&quot;:&quot;/projects/new&quot;,&quot;component&quot;:null,&quot;extraAttrs&quot;:{&quot;data-track-label&quot;:&quot;general_new_project&quot;,&quot;data-track-action&quot;:&quot;click_link&quot;,&quot;data-track-property&quot;:&quot;nav_create_menu&quot;,&quot;data-testid&quot;:&quot;create_menu_item&quot;,&quot;data-qa-create-menu-item&quot;:&quot;general_new_project&quot;}},{&quot;text&quot;:&quot;New group&quot;,&quot;href&quot;:&quot;/groups/new&quot;,&quot;component&quot;:null,&quot;extraAttrs&quot;:{&quot;data-track-label&quot;:&quot;general_new_group&quot;,&quot;data-track-action&quot;:&quot;click_link&quot;,&quot;data-track-property&quot;:&quot;nav_create_menu&quot;,&quot;data-testid&quot;:&quot;create_menu_item&quot;,&quot;data-qa-create-menu-item&quot;:&quot;general_new_group&quot;}},{&quot;text&quot;:&quot;New snippet&quot;,&quot;href&quot;:&quot;/-/snippets/new&quot;,&quot;component&quot;:null,&quot;extraAttrs&quot;:{&quot;data-track-label&quot;:&quot;general_new_snippet&quot;,&quot;data-track-action&quot;:&quot;click_link&quot;,&quot;data-track-property&quot;:&quot;nav_create_menu&quot;,&quot;data-testid&quot;:&quot;create_menu_item&quot;,&quot;data-qa-create-menu-item&quot;:&quot;general_new_snippet&quot;}}]}],&quot;projects_path&quot;:&quot;/dashboard/projects&quot;,&quot;groups_path&quot;:&quot;/dashboard/groups&quot;,&quot;gitlab_com_but_not_canary&quot;:false,&quot;gitlab_com_and_canary&quot;:false,&quot;canary_toggle_com_url&quot;:&quot;https://next.gitlab.com&quot;,&quot;current_context&quot;:{&quot;namespace&quot;:&quot;projects&quot;,&quot;item&quot;:{&quot;id&quot;:41029,&quot;name&quot;:&quot;Clinique_Vet_Sae_S3&quot;,&quot;namespace&quot;:&quot;FAYT ETHAN p2402802 / Clinique_Vet_Sae_S3&quot;,&quot;fullPath&quot;:&quot;p2402802/clinique_vet_sae_s3&quot;,&quot;webUrl&quot;:&quot;/p2402802/clinique_vet_sae_s3&quot;,&quot;avatarUrl&quot;:null}},&quot;pinned_items&quot;:[&quot;project_issue_list&quot;,&quot;project_merge_request_list&quot;],&quot;update_pins_url&quot;:&quot;/-/users/pins&quot;,&quot;is_impersonating&quot;:false,&quot;stop_impersonation_path&quot;:&quot;/admin/impersonation&quot;,&quot;track_visits_path&quot;:&quot;/-/track_namespace_visits&quot;,&quot;work_items&quot;:{&quot;full_path&quot;:&quot;p2402802/clinique_vet_sae_s3&quot;,&quot;has_issuable_health_status_feature&quot;:&quot;false&quot;,&quot;issues_list_path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/issues&quot;,&quot;labels_manage_path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/labels&quot;,&quot;can_admin_label&quot;:&quot;true&quot;,&quot;has_issue_weights_feature&quot;:&quot;false&quot;,&quot;has_iterations_feature&quot;:&quot;false&quot;,&quot;work_item_planning_view_enabled&quot;:&quot;false&quot;},&quot;has_multiple_organizations&quot;:false}"></aside>


<div class="panels-container gl-flex gl-gap-3">
<div class="content-panels gl-flex-1 gl-w-full gl-flex gl-gap-3 gl-relative js-content-panels gl-@container/content-panels">
<div class="js-static-panel static-panel content-wrapper gl-relative paneled-view gl-flex-1 gl-overflow-y-auto gl-bg-default" id="static-panel-portal">
<div class="panel-header">
<div class="broadcast-wrapper">



</div>
<div class="top-bar-fixed container-fluid gl-rounded-t-lg gl-sticky gl-top-0 gl-left-0 gl-mx-0 gl-w-full" data-testid="top-bar">
<div class="top-bar-container gl-flex gl-items-center gl-gap-2">
<div class="gl-grow gl-basis-0 gl-flex gl-items-center gl-justify-start gl-gap-3">
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"FAYT ETHAN p2402802","item":"https://forge.univ-lyon1.fr/p2402802"},{"@type":"ListItem","position":2,"name":"Clinique_Vet_Sae_S3","item":"https://forge.univ-lyon1.fr/p2402802/clinique_vet_sae_s3"},{"@type":"ListItem","position":3,"name":"Repository","item":"https://forge.univ-lyon1.fr/p2402802/clinique_vet_sae_s3/-/blob/90160f0e39cedabce99fb5fff7d94c7459cb4737/export_aiven.sql"}]}


</script>
<div data-testid="breadcrumb-links" id="js-vue-page-breadcrumbs-wrapper">
<div data-breadcrumbs-json="[{&quot;text&quot;:&quot;FAYT ETHAN p2402802&quot;,&quot;href&quot;:&quot;/p2402802&quot;,&quot;avatarPath&quot;:null},{&quot;text&quot;:&quot;Clinique_Vet_Sae_S3&quot;,&quot;href&quot;:&quot;/p2402802/clinique_vet_sae_s3&quot;,&quot;avatarPath&quot;:null},{&quot;text&quot;:&quot;Repository&quot;,&quot;href&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/blob/90160f0e39cedabce99fb5fff7d94c7459cb4737/export_aiven.sql&quot;,&quot;avatarPath&quot;:null}]" id="js-vue-page-breadcrumbs"></div>
<div id="js-injected-page-breadcrumbs"></div>
<div id="js-page-breadcrumbs-extra"></div>
</div>


<div id="js-work-item-feedback"></div>

</div>

</div>
</div>

</div>
<div class="panel-content">
<div class="panel-content-inner js-static-panel-inner">
<div class="alert-wrapper alert-wrapper-top-space gl-flex gl-flex-col gl-gap-3 container-fluid container-limited">


























</div>

<div class="container-fluid container-limited project-highlight-puc">
<main class="content gl-@container/panel gl-pb-3" id="content-body" itemscope itemtype="http://schema.org/SoftwareSourceCode">
<div id="js-drawer-container"></div>
<div class="flash-container flash-container-page sticky" data-testid="flash-container">
<div id="js-global-alerts"></div>
</div>







<div class="js-signature-container" data-signatures-path="/p2402802/clinique_vet_sae_s3/-/commits/90160f0e39cedabce99fb5fff7d94c7459cb4737/signatures?limit=1"></div>
<div class="gl-alert gl-mt-3 gl-alert-success" role="alert">
<div class="gl-alert-icon-container">
<svg class="s16 gl-alert-icon gl-alert-icon-no-title" data-testid="check-circle-icon"><use href="/assets/icons-dafe78f1f5f3f39844d40e6211b4b6b2b89533b96324c26e6ca12cfd6cf1b0ca.svg#check-circle"></use></svg>
</div>
<button class="gl-button btn btn-icon btn-sm btn-default btn-default-tertiary js-close gl-dismiss-btn js-close-banner" aria-label="Dismiss" type="button"><svg class="s16 gl-icon gl-button-icon " data-testid="close-icon"><use href="/assets/icons-dafe78f1f5f3f39844d40e6211b4b6b2b89533b96324c26e6ca12cfd6cf1b0ca.svg#close"></use></svg>

</button>
<div class="gl-alert-content" role="alert">
<div class="gl-alert-body">
<span>You pushed to</span>
<strong class="gl-inline-flex gl-max-w-1/2" data-toggle="tooltip" title="correction">
<a class="ref-name gl-truncate" href="/p2402802/clinique_vet_sae_s3/-/commits/correction">correction</a>
</strong>
<span class="gl-ml-1"><button class="gl-button btn btn-icon btn-sm btn-default btn-default-tertiary " title="Copy branch name" aria-label="Copy branch name" aria-live="polite" data-toggle="tooltip" data-placement="bottom" data-container="body" data-html="true" data-variant="default" data-category="tertiary" data-size="small" data-clipboard-text="correction" type="button"><svg class="s16 gl-icon gl-button-icon " data-testid="copy-to-clipboard-icon"><use href="/assets/icons-dafe78f1f5f3f39844d40e6211b4b6b2b89533b96324c26e6ca12cfd6cf1b0ca.svg#copy-to-clipboard"></use></svg>

</button></span>
<time class="js-timeago" title="Feb 28, 2026 11:37am" datetime="2026-02-28T11:37:46Z" tabindex="0" aria-label="Feb 28, 2026 11:37am" data-toggle="tooltip" data-placement="top" data-container="body">Feb 28, 2026</time>

</div>
<div class="gl-alert-actions">
<a data-testid="create-merge-request-button" class="gl-button btn btn-md btn-confirm " href="/p2402802/clinique_vet_sae_s3/-/merge_requests/new?merge_request%5Bsource_branch%5D=correction"><span class="gl-button-text">
Create merge request

</span>

</a>
</div>
</div>
</div>

<div class="tree-holder gl-pt-5" id="tree-holder">
<div data-blob-path="export_aiven.sql" data-breadcrumbs-can-collaborate="true" data-breadcrumbs-can-edit-tree="false" data-breadcrumbs-can-push-code="true" data-breadcrumbs-can-push-to-branch="true" data-breadcrumbs-fork-new-blob-path="/p2402802/clinique_vet_sae_s3/-/forks?continue%5Bnotice%5D=You%27re+not+allowed+to+make+changes+to+this+project+directly.+A+fork+of+this+project+has+been+created+that+you+can+make+changes+in%2C+so+you+can+submit+a+merge+request.&amp;continue%5Bnotice_now%5D=You%27re+not+allowed+to+make+changes+to+this+project+directly.+A+fork+of+this+project+is+being+created+that+you+can+make+changes+in%2C+so+you+can+submit+a+merge+request.&amp;continue%5Bto%5D=%2Fp2402802%2Fclinique_vet_sae_s3%2F-%2Fnew%2F90160f0e39cedabce99fb5fff7d94c7459cb4737%2Fexport_aiven.sql&amp;namespace_key=37112" data-breadcrumbs-fork-new-directory-path="/p2402802/clinique_vet_sae_s3/-/forks?continue%5Bnotice%5D=You%27re+not+allowed+to+make+changes+to+this+project+directly.+A+fork+of+this+project+has+been+created+that+you+can+make+changes+in%2C+so+you+can+submit+a+merge+request.+Try+to+create+a+new+directory+again.&amp;continue%5Bnotice_now%5D=You%27re+not+allowed+to+make+changes+to+this+project+directly.+A+fork+of+this+project+is+being+created+that+you+can+make+changes+in%2C+so+you+can+submit+a+merge+request.&amp;continue%5Bto%5D=%2Fp2402802%2Fclinique_vet_sae_s3%2F-%2Fblob%2F90160f0e39cedabce99fb5fff7d94c7459cb4737%2Fexport_aiven.sql&amp;namespace_key=37112" data-breadcrumbs-fork-upload-blob-path="/p2402802/clinique_vet_sae_s3/-/forks?continue%5Bnotice%5D=You%27re+not+allowed+to+make+changes+to+this+project+directly.+A+fork+of+this+project+has+been+created+that+you+can+make+changes+in%2C+so+you+can+submit+a+merge+request.+Try+to+upload+a+file+again.&amp;continue%5Bnotice_now%5D=You%27re+not+allowed+to+make+changes+to+this+project+directly.+A+fork+of+this+project+is+being+created+that+you+can+make+changes+in%2C+so+you+can+submit+a+merge+request.&amp;continue%5Bto%5D=%2Fp2402802%2Fclinique_vet_sae_s3%2F-%2Fblob%2F90160f0e39cedabce99fb5fff7d94c7459cb4737%2Fexport_aiven.sql&amp;namespace_key=37112" data-breadcrumbs-new-blob-path="/p2402802/clinique_vet_sae_s3/-/new/90160f0e39cedabce99fb5fff7d94c7459cb4737" data-breadcrumbs-new-branch-path="/p2402802/clinique_vet_sae_s3/-/branches/new" data-breadcrumbs-new-dir-path="/p2402802/clinique_vet_sae_s3/-/create_dir/90160f0e39cedabce99fb5fff7d94c7459cb4737" data-breadcrumbs-new-tag-path="/p2402802/clinique_vet_sae_s3/-/tags/new" data-breadcrumbs-upload-path="/p2402802/clinique_vet_sae_s3/-/create/90160f0e39cedabce99fb5fff7d94c7459cb4737" data-download-links="[{&quot;text&quot;:&quot;zip&quot;,&quot;path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/archive/90160f0e39cedabce99fb5fff7d94c7459cb4737/clinique_vet_sae_s3-90160f0e39cedabce99fb5fff7d94c7459cb4737.zip&quot;},{&quot;text&quot;:&quot;tar.gz&quot;,&quot;path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/archive/90160f0e39cedabce99fb5fff7d94c7459cb4737/clinique_vet_sae_s3-90160f0e39cedabce99fb5fff7d94c7459cb4737.tar.gz&quot;},{&quot;text&quot;:&quot;tar.bz2&quot;,&quot;path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/archive/90160f0e39cedabce99fb5fff7d94c7459cb4737/clinique_vet_sae_s3-90160f0e39cedabce99fb5fff7d94c7459cb4737.tar.bz2&quot;},{&quot;text&quot;:&quot;tar&quot;,&quot;path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/archive/90160f0e39cedabce99fb5fff7d94c7459cb4737/clinique_vet_sae_s3-90160f0e39cedabce99fb5fff7d94c7459cb4737.tar&quot;}]" data-escaped-ref="90160f0e39cedabce99fb5fff7d94c7459cb4737" data-history-link="/p2402802/clinique_vet_sae_s3/-/commits/90160f0e39cedabce99fb5fff7d94c7459cb4737" data-http-url="https://forge.univ-lyon1.fr/p2402802/clinique_vet_sae_s3.git" data-project-id="41029" data-project-path="p2402802/clinique_vet_sae_s3" data-project-root-path="/p2402802/clinique_vet_sae_s3" data-project-short-path="clinique_vet_sae_s3" data-ref="90160f0e39cedabce99fb5fff7d94c7459cb4737" data-ref-type="" data-root-ref="main" data-ssh-url="git@forge.univ-lyon1.fr:p2402802/clinique_vet_sae_s3.git" data-web-ide-button-default-branch="main" data-web-ide-button-options="{&quot;project_path&quot;:&quot;p2402802/clinique_vet_sae_s3&quot;,&quot;ref&quot;:&quot;90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;is_fork&quot;:false,&quot;needs_to_fork&quot;:false,&quot;gitpod_enabled&quot;:false,&quot;is_blob&quot;:true,&quot;show_edit_button&quot;:true,&quot;show_web_ide_button&quot;:true,&quot;show_gitpod_button&quot;:false,&quot;show_pipeline_editor_button&quot;:false,&quot;web_ide_url&quot;:&quot;/-/ide/project/p2402802/clinique_vet_sae_s3/edit/90160f0e39cedabce99fb5fff7d94c7459cb4737/-/export_aiven.sql&quot;,&quot;edit_url&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/edit/90160f0e39cedabce99fb5fff7d94c7459cb4737/export_aiven.sql&quot;,&quot;pipeline_editor_url&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/ci/editor?branch_name=90160f0e39cedabce99fb5fff7d94c7459cb4737&quot;,&quot;gitpod_url&quot;:&quot;&quot;,&quot;user_preferences_gitpod_path&quot;:&quot;/-/profile/preferences#user_gitpod_enabled&quot;,&quot;user_profile_enable_gitpod_path&quot;:&quot;/-/user_settings/profile?user%5Bgitpod_enabled%5D=true&quot;,&quot;fork_path&quot;:&quot;/p2402802/clinique_vet_sae_s3/-/forks/new&quot;,&quot;fork_modal_id&quot;:&quot;modal-confirm-fork-edit&quot;}" data-xcode-url="" id="js-repository-blob-header-app"></div>
<div class="info-well">
<div data-history-link="/p2402802/clinique_vet_sae_s3/-/commits/90160f0e39cedabce99fb5fff7d94c7459cb4737" id="js-last-commit"></div>
<div class="gl-hidden @sm/panel:gl-block">

</div>
</div>
<div class="blob-content-holder js-per-page" data-blame-per-page="1000" id="blob-content-holder">
<div data-blob-path="export_aiven.sql" data-can-download-code="true" data-escaped-ref="90160f0e39cedabce99fb5fff7d94c7459cb4737" data-full-name="FAYT ETHAN p2402802 / Clinique_Vet_Sae_S3" data-has-revs-file="false" data-original-branch="90160f0e39cedabce99fb5fff7d94c7459cb4737" data-project-path="p2402802/clinique_vet_sae_s3" data-ref-type="" data-resource-id="gid://gitlab/Project/41029" data-user-id="gid://gitlab/User/7475" id="js-view-blob-app">
<div class="gl-spinner-container" role="status"><span aria-hidden class="gl-spinner gl-spinner-md gl-spinner-dark !gl-align-text-bottom"></span><span class="gl-sr-only !gl-absolute">Loading</span>
</div>
</div>
</div>

</div>
<script>
//<![CDATA[
  window.gl = window.gl || {};
  window.gl.webIDEPath = '/-/ide/project/p2402802/clinique_vet_sae_s3/edit/90160f0e39cedabce99fb5fff7d94c7459cb4737/-/export_aiven.sql'


//]]>
</script>
<div data-ambiguous="false" data-ref="90160f0e39cedabce99fb5fff7d94c7459cb4737" id="js-ambiguous-ref-modal"></div>

</main>
</div>

</div>

</div>
</div>
<div class="js-dynamic-panel paneled-view contextual-panel gl-@container/panel !gl-absolute gl-shadow-lg @xl/content-panels:gl-w-1/2 @xl/content-panels:gl-shadow-none @xl/content-panels:!gl-relative" id="contextual-panel-portal"></div>
</div>
</div>

</div>


<script>
//<![CDATA[
if ('loading' in HTMLImageElement.prototype) {
  document.querySelectorAll('img.lazy').forEach(img => {
    img.loading = 'lazy';
    let imgUrl = img.dataset.src;
    // Only adding width + height for avatars for now
    if (imgUrl.indexOf('/avatar/') > -1 && imgUrl.indexOf('?') === -1) {
      const targetWidth = img.getAttribute('width') || img.width;
      imgUrl += `?width=${targetWidth}`;
    }
    img.src = imgUrl;
    img.removeAttribute('data-src');
    img.classList.remove('lazy');
    img.classList.add('js-lazy-loaded');
    img.dataset.testid = 'js-lazy-loaded-content';
  });
}

//]]>
</script>
<script>
//<![CDATA[
gl = window.gl || {};
gl.experiments = {};


//]]>
</script>

</body>
</html>

>>>>>>> 35562c48b16a30a48d07fe83ac897c73ed2c9526
