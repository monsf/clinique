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
