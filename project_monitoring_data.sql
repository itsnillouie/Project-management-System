-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: proj_mgmt
-- ------------------------------------------------------
-- Server version	8.4.3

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

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `changes` json DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_index` (`user_id`),
  KEY `activity_logs_model_type_index` (`model_type`),
  KEY `activity_logs_model_id_index` (`model_id`),
  KEY `activity_logs_action_index` (`action`),
  KEY `activity_logs_created_at_index` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,1,'super admin','App\\Models\\Subtask',35,'create','{\"id\": 35, \"title\": \"Fix \\\"My Profile\\\"\", \"todo_id\": \"14\", \"due_date\": \"2026-06-05 00:00:00\", \"priority\": \"high\", \"created_at\": \"2026-04-20 05:58:38\", \"created_by\": 1, \"updated_at\": \"2026-04-20 05:58:38\", \"description\": null, \"task_weight\": \"1\", \"completed_at\": null, \"completion_rate\": 0}','super admin created Subtask #35','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 21:58:38','2026-04-19 21:58:38'),(2,1,'super admin','App\\Models\\Todo',14,'update','{\"status\": {\"new\": \"in_progress\", \"old\": \"pending\"}}','super admin updated Todo #14','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 21:58:38','2026-04-19 21:58:38'),(3,1,'super admin','App\\Models\\Subtask',36,'create','{\"id\": 36, \"title\": \"Create \\\"Project Management\\\" layout\", \"todo_id\": \"14\", \"due_date\": \"2026-06-05 00:00:00\", \"priority\": \"low\", \"created_at\": \"2026-04-20 05:59:50\", \"created_by\": 1, \"updated_at\": \"2026-04-20 05:59:50\", \"description\": null, \"task_weight\": \"1\", \"completed_at\": null, \"completion_rate\": 0}','super admin created Subtask #36','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 21:59:50','2026-04-19 21:59:50'),(4,1,'super admin','App\\Models\\Subtask',36,'update','{\"status\": {\"new\": \"completed\", \"old\": \"pending\"}, \"completed_at\": {\"new\": \"2026-04-20 05:59:58\", \"old\": null}}','super admin updated Subtask #36','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 21:59:58','2026-04-19 21:59:58'),(5,1,'super admin','App\\Models\\Todo',14,'update','{\"completion_rate\": {\"new\": 50, \"old\": \"0.00\"}}','super admin updated Todo #14','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 21:59:58','2026-04-19 21:59:58'),(6,1,'super admin','App\\Models\\Subtask',37,'create','{\"id\": 37, \"title\": \"User Manual\", \"todo_id\": \"13\", \"due_date\": \"2026-06-05 00:00:00\", \"priority\": \"high\", \"created_at\": \"2026-04-20 06:05:09\", \"created_by\": 1, \"updated_at\": \"2026-04-20 06:05:09\", \"description\": null, \"task_weight\": \"1\", \"completed_at\": null, \"completion_rate\": 0}','super admin created Subtask #37','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:05:09','2026-04-19 22:05:09'),(7,1,'super admin','App\\Models\\Todo',13,'update','{\"completion_rate\": {\"new\": 55.55555555555556, \"old\": \"62.50\"}}','super admin updated Todo #13','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:05:09','2026-04-19 22:05:09'),(8,1,'super admin','App\\Models\\Subtask',38,'create','{\"id\": 38, \"title\": \"PowerPoint Presentation\", \"todo_id\": \"13\", \"due_date\": \"2026-06-05 00:00:00\", \"priority\": \"high\", \"created_at\": \"2026-04-20 06:05:55\", \"created_by\": 1, \"updated_at\": \"2026-04-20 06:05:55\", \"description\": null, \"task_weight\": \"1\", \"completed_at\": null, \"completion_rate\": 0}','super admin created Subtask #38','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:05:55','2026-04-19 22:05:55'),(9,1,'super admin','App\\Models\\Todo',13,'update','{\"completion_rate\": {\"new\": 50, \"old\": \"55.56\"}}','super admin updated Todo #13','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:05:55','2026-04-19 22:05:55'),(10,1,'super admin','App\\Models\\Subtask',35,'update','{\"title\": {\"new\": \"Fix Project Management \\\"My Profile\\\"\", \"old\": \"Fix \\\"My Profile\\\"\"}}','super admin updated Subtask #35','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:07:37','2026-04-19 22:07:37'),(11,1,'super admin','App\\Models\\Subtask',39,'create','{\"id\": 39, \"title\": \"Create \\\"OJT Monitoring\\\" layout\", \"todo_id\": \"14\", \"due_date\": \"2026-06-05 00:00:00\", \"priority\": \"low\", \"created_at\": \"2026-04-20 06:09:13\", \"created_by\": 1, \"updated_at\": \"2026-04-20 06:09:13\", \"description\": null, \"task_weight\": \"1\", \"completed_at\": null, \"completion_rate\": 0}','super admin created Subtask #39','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:09:13','2026-04-19 22:09:13'),(12,1,'super admin','App\\Models\\Todo',14,'update','{\"completion_rate\": {\"new\": 33.33333333333333, \"old\": \"50.00\"}}','super admin updated Todo #14','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:09:13','2026-04-19 22:09:13'),(13,1,'super admin','App\\Models\\Subtask',39,'update','{\"status\": {\"new\": \"completed\", \"old\": \"pending\"}, \"completed_at\": {\"new\": \"2026-04-20 06:09:39\", \"old\": null}}','super admin updated Subtask #39','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:09:39','2026-04-19 22:09:39'),(14,1,'super admin','App\\Models\\Todo',14,'update','{\"completion_rate\": {\"new\": 66.66666666666666, \"old\": \"33.33\"}}','super admin updated Todo #14','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:09:39','2026-04-19 22:09:39'),(15,1,'super admin','App\\Models\\Subtask',40,'create','{\"id\": 40, \"title\": \"Create \\\"Project Member Monitoring\\\" layout\", \"todo_id\": \"14\", \"due_date\": \"2026-06-05 00:00:00\", \"priority\": \"low\", \"created_at\": \"2026-04-20 06:10:33\", \"created_by\": 1, \"updated_at\": \"2026-04-20 06:10:33\", \"description\": null, \"task_weight\": \"1\", \"completed_at\": null, \"completion_rate\": 0}','super admin created Subtask #40','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:10:33','2026-04-19 22:10:33'),(16,1,'super admin','App\\Models\\Todo',14,'update','{\"completion_rate\": {\"new\": 50, \"old\": \"66.67\"}}','super admin updated Todo #14','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:10:33','2026-04-19 22:10:33'),(17,1,'super admin','App\\Models\\Subtask',40,'update','{\"status\": {\"new\": \"completed\", \"old\": \"pending\"}, \"completed_at\": {\"new\": \"2026-04-20 06:10:47\", \"old\": null}}','super admin updated Subtask #40','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:10:47','2026-04-19 22:10:47'),(18,1,'super admin','App\\Models\\Todo',14,'update','{\"completion_rate\": {\"new\": 75, \"old\": \"50.00\"}}','super admin updated Todo #14','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:10:47','2026-04-19 22:10:47'),(19,1,'super admin','App\\Models\\Subtask',41,'create','{\"id\": 41, \"title\": \"Create layout\", \"todo_id\": \"8\", \"due_date\": \"2026-06-05 00:00:00\", \"priority\": \"low\", \"created_at\": \"2026-04-20 06:23:13\", \"created_by\": 1, \"updated_at\": \"2026-04-20 06:23:13\", \"description\": \"layout creation\", \"task_weight\": \"1\", \"completed_at\": null, \"completion_rate\": 0}','super admin created Subtask #41','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:23:13','2026-04-19 22:23:13'),(20,1,'super admin','App\\Models\\Todo',8,'update','{\"status\": {\"new\": \"in_progress\", \"old\": \"pending\"}}','super admin updated Todo #8','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:23:13','2026-04-19 22:23:13'),(21,1,'super admin','App\\Models\\Subtask',42,'create','{\"id\": 42, \"title\": \"Add \\\"Compare\\\" button\", \"todo_id\": \"8\", \"due_date\": \"2026-06-05 00:00:00\", \"priority\": \"low\", \"created_at\": \"2026-04-20 06:24:48\", \"created_by\": 1, \"updated_at\": \"2026-04-20 06:24:48\", \"description\": null, \"task_weight\": \"1\", \"completed_at\": null, \"completion_rate\": 0}','super admin created Subtask #42','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:24:48','2026-04-19 22:24:48'),(22,1,'super admin','App\\Models\\Subtask',43,'create','{\"id\": 43, \"title\": \"Fix overview modal\", \"todo_id\": \"8\", \"due_date\": \"2026-06-05 00:00:00\", \"priority\": \"low\", \"created_at\": \"2026-04-20 06:26:10\", \"created_by\": 1, \"updated_at\": \"2026-04-20 06:26:10\", \"description\": null, \"task_weight\": \"1\", \"completed_at\": null, \"completion_rate\": 0}','super admin created Subtask #43','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:26:10','2026-04-19 22:26:10'),(23,1,'super admin','App\\Models\\Subtask',41,'update','{\"status\": {\"new\": \"completed\", \"old\": \"pending\"}, \"completed_at\": {\"new\": \"2026-04-20 06:26:26\", \"old\": null}}','super admin updated Subtask #41','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:26:26','2026-04-19 22:26:26'),(24,1,'super admin','App\\Models\\Todo',8,'update','{\"completion_rate\": {\"new\": 33.33333333333333, \"old\": \"0.00\"}}','super admin updated Todo #8','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-19 22:26:26','2026-04-19 22:26:26');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#3B82F6',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Development','Software development and programming tasks','#3B82F6',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(2,'Design','UI/UX design and creative tasks','#8B5CF6',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(3,'Testing','Quality assurance and testing tasks','#10B981',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(4,'Documentation','Writing and maintaining documentation','#F59E0B',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(5,'Research','Research and analysis tasks','#EF4444',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(6,'Meeting','Meetings and collaboration tasks','#6B7280',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(7,'Administrative','Administrative and organizational tasks','#84CC16',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(8,'Maintenance','System maintenance and updates','#F97316',1,'2026-04-16 21:39:43','2026-04-16 21:39:43');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dev_tools`
--

DROP TABLE IF EXISTS `dev_tools`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dev_tools` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dev_tools`
--

LOCK TABLES `dev_tools` WRITE;
/*!40000 ALTER TABLE `dev_tools` DISABLE KEYS */;
/*!40000 ALTER TABLE `dev_tools` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `divisions`
--

DROP TABLE IF EXISTS `divisions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `divisions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `divisions`
--

LOCK TABLES `divisions` WRITE;
/*!40000 ALTER TABLE `divisions` DISABLE KEYS */;
INSERT INTO `divisions` VALUES (1,'Information Technology Support Division','Supports the IT department with technical assistance, system maintenance, and troubleshooting.',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(2,'Administrative Resource Management Division','Manages administrative tasks, documentations, and records.',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(3,'Information Technology Program Management Division','Manages IT projects, policies, and procedures.',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(4,'Information System Security Division','Manages information system security, data protection, and compliance.',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(5,'Personnel Training Division','Manages training programs, workshops, and seminars.',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(6,'Data Management Division','Manages data management, storage, and retrieval.',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(7,'Systems Management Division','Manages systems management, maintenance, and support.',1,'2026-04-16 21:39:43','2026-04-16 21:39:43');
/*!40000 ALTER TABLE `divisions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_01_01_000002_create_todos_table',1),(5,'2025_08_27_085247_create_projects_table',1),(6,'2025_08_27_085258_add_project_id_to_todos_table',1),(7,'2025_08_27_090440_create_project_members_table',1),(8,'2025_08_28_014208_remove_is_active_from_project_members_table',1),(9,'2025_08_28_044113_add_completion_rate_and_task_weight_to_todos_table',1),(10,'2025_08_28_061757_add_remarks_and_image_to_todos_table',1),(11,'2025_08_28_150000_create_subtasks_table',1),(12,'2025_08_29_004436_add_first_name_last_name_to_users_table',1),(13,'2025_08_29_065141_add_additional_fields_to_projects_table',1),(14,'2025_09_02_043124_create_project_designations_table',1),(15,'2025_09_02_043145_add_designation_id_to_project_members_table',1),(16,'2025_09_02_080819_add_title_to_users_table',1),(17,'2025_09_02_082739_create_titles_table',1),(18,'2025_09_02_082824_update_users_table_for_titles',1),(19,'2025_09_02_083321_remove_team_member_title_id_from_users_table',1),(20,'2025_09_02_083347_drop_team_member_titles_table',1),(21,'2025_09_02_083856_add_hierarchy_level_to_titles_table',1),(22,'2025_09_02_085935_add_is_superadmin_to_users_table',1),(23,'2025_09_03_004517_create_divisions_table',1),(24,'2025_09_03_004520_add_division_id_to_users_table',1),(25,'2025_09_03_012342_create_sections_table',1),(26,'2025_09_03_012348_add_section_id_to_users_table',1),(27,'2025_09_03_020000_create_tasks_table',1),(28,'2025_09_03_030000_create_categories_table',1),(29,'2025_09_03_030001_add_category_and_completion_rate_to_tasks_table',1),(30,'2025_09_03_072935_create_project_types_table',1),(31,'2025_09_03_072946_create_project_categories_table',1),(32,'2025_09_03_073000_add_project_type_and_category_to_projects_table',1),(33,'2025_09_03_090653_create_project_statuses_table',1),(34,'2025_09_03_090704_replace_is_active_with_project_status_id_in_projects_table',1),(35,'2025_09_03_091000_add_discontinued_status_to_project_statuses_table',1),(36,'2025_09_05_085446_create_project_activities_table',1),(37,'2025_09_05_085503_add_project_activity_id_to_todos_table',1),(38,'2025_09_09_055510_create_dev_tools_table',1),(39,'2025_09_10_032937_create_ojt_table',1),(40,'2026_03_16_012736_drop_name_from_users_table',1),(41,'2026_03_16_012756_add_name_to_users_table',1),(42,'2026_03_16_012803_add_phone_number_to_users_table',1),(43,'2026_03_17_024139_create_project_snapshots_table',1),(44,'2026_03_19_000000_update_project_members_role_enum',1),(45,'2026_03_19_022024_add_first_name_and_last_name_to_users_table',1),(46,'2026_03_19_031439_create_subtasks_user_table',1),(47,'2026_03_19_063112_add_is_active_to_users_table',1),(48,'2026_03_25_210000_add_status_to_todos_table',1),(49,'2026_03_26_000001_add_completed_at_to_subtasks_table',1),(50,'2026_03_26_000002_add_completed_at_to_todos_table',1),(51,'2026_03_30_054739_rename_titles_command_and_staff',1),(52,'2026_03_31_000001_add_bio_to_users_table',1),(53,'2026_03_31_000002_add_address_to_users_table',1),(54,'2026_03_31_120000_add_delay_to_todo_status_enum',1),(55,'2026_04_06_082049_fix_subtask_user_table',1),(56,'2026_04_10_001400_add_photo_to_users_table',1),(57,'2026_04_13_000000_create_todo_user_table',1),(58,'2025_01_15_000000_create_activity_logs_table',2),(59,'2026_04_17_120000_add_approval_fields_to_projects_table',2),(60,'2026_04_17_120100_create_notifications_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ojts`
--

DROP TABLE IF EXISTS `ojts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ojts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `school` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ojts`
--

LOCK TABLES `ojts` WRITE;
/*!40000 ALTER TABLE `ojts` DISABLE KEYS */;
INSERT INTO `ojts` VALUES (1,'2026-04-16 21:53:00','2026-04-16 21:53:00','Aldrin Tejares','STI College Marikina','aldrintejares@gmail.com','09123456789',1,'2026-03-04','2026-06-04'),(2,'2026-04-16 21:53:35','2026-04-16 21:53:35','Ryan Supena','STI College Marikina','ryansupena@gmail.com','09123456789',1,'2026-03-04','2026-06-04'),(3,'2026-04-16 21:54:07','2026-04-16 21:54:07','Russel Ang','STI College Marikina','russelang@gmail.com','09123456789',1,'2026-03-04','2026-06-04'),(4,'2026-04-16 21:54:37','2026-04-16 21:54:37','Alec Mabini','STI College Marikina','alecmabini@gmail.com','09123456789',1,'2026-03-04','2026-06-04'),(5,'2026-04-16 21:55:33','2026-04-16 21:55:33','Fiona Del Rosario','STI College Marikina','fionadelrosario@gmail.com','09123456789',1,'2026-03-04','2026-06-04'),(6,'2026-04-16 21:56:40','2026-04-16 21:56:40','Kenan Ampeloquio','Don Bosco','kenanampeloquio@gmail.com','09123456789',1,'2026-03-04','2026-06-04'),(7,'2026-04-16 21:57:05','2026-04-16 21:57:05','Neil Budol','Don Bosco','neilbudol@gmail.com','09123456789',1,'2026-03-04','2026-06-04'),(8,'2026-04-16 21:58:08','2026-04-16 21:58:08','Jason Barairo','Don Bosco','jasonbarairo@gmail.com','09123456789',1,'2026-03-04','2026-06-04'),(9,'2026-04-16 21:59:25','2026-04-16 21:59:25','Vincent Sebastian','STI Malolos','vincentsebastian@gmail.com','09123456789',1,'2026-03-04','2026-06-04');
/*!40000 ALTER TABLE `ojts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_activities`
--

DROP TABLE IF EXISTS `project_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_activities`
--

LOCK TABLES `project_activities` WRITE;
/*!40000 ALTER TABLE `project_activities` DISABLE KEYS */;
INSERT INTO `project_activities` VALUES (1,'System Investigation','SI','Initial investigation and requirements gathering phase',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(2,'Systems Analysis & Design','SAD','System analysis and design phase including architecture planning',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(3,'Program Development','PD','Core programming and development activities',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(4,'System Implementation','SIM','Implementation and deployment of the system',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(5,'System Documentation','SD','Documentation creation and maintenance activities',1,'2026-04-16 21:39:43','2026-04-16 21:39:43');
/*!40000 ALTER TABLE `project_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_categories`
--

DROP TABLE IF EXISTS `project_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#28a745',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `project_categories_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_categories`
--

LOCK TABLES `project_categories` WRITE;
/*!40000 ALTER TABLE `project_categories` DISABLE KEYS */;
INSERT INTO `project_categories` VALUES (1,'Enhancement','Feature enhancement and improvement projects','#17a2b8',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(2,'Development','New development projects','#dc3545',1,'2026-04-16 21:39:43','2026-04-16 21:39:43');
/*!40000 ALTER TABLE `project_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_designations`
--

DROP TABLE IF EXISTS `project_designations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_designations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_designations`
--

LOCK TABLES `project_designations` WRITE;
/*!40000 ALTER TABLE `project_designations` DISABLE KEYS */;

INSERT INTO `project_designations` (`name`, `description`, `is_active`) VALUES
('Project Supervisor', 'Oversees the entire project, manages resources, and ensures project success', 1),
('Assistant Project Supervisor', 'Assists the Project Supervisor with project management tasks and coordination', 1),
('Development Team Leader', 'Leads the development team and is responsible for software development tasks', 1),
('Information System Analyst', 'Analyzes information systems and recommends improvements', 1),
('Computer Programmer', 'Programs and codes software applications based on project requirements', 1),
('Information System Researcher', 'Conducts research on information systems and provides insights for project development', 1),
('Database Administration Team Leader', 'Manages database administration tasks and ensures data integrity', 1),
('Database Administrator', 'Administers and maintains databases, ensuring optimal performance and security', 1),
('Information System Security Specialist', 'Ensures the security of information systems and protects against cyber threats', 1),
('Server Administrator', 'Manages and maintains server infrastructure, ensuring optimal performance and availability', 1);

 /*!40000 ALTER TABLE `project_designations` ENABLE KEYS */;

UNLOCK TABLES;
--
-- Table structure for table `project_members`
--

DROP TABLE IF EXISTS `project_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `role` enum('manager','lead','member') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'member',
  `joined_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `designation_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `project_members_project_id_user_id_unique` (`project_id`,`user_id`),
  KEY `project_members_user_id_foreign` (`user_id`),
  KEY `project_members_designation_id_foreign` (`designation_id`),
  CONSTRAINT `project_members_designation_id_foreign` FOREIGN KEY (`designation_id`) REFERENCES `project_designations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `project_members_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `project_members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_members`
--

LOCK TABLES `project_members` WRITE;
/*!40000 ALTER TABLE `project_members` DISABLE KEYS */;
INSERT INTO `project_members` VALUES (1,1,1,'manager','2026-04-16 22:01:38','2026-04-16 22:01:38','2026-04-16 22:01:38',NULL),(2,2,1,'manager','2026-04-16 22:10:40','2026-04-16 22:10:40','2026-04-16 22:10:40',NULL),(3,2,3,'member','2026-04-16 22:43:34','2026-04-16 22:43:34','2026-04-16 22:43:34',2),(4,2,5,'member','2026-04-16 22:43:43','2026-04-16 22:43:43','2026-04-16 22:43:43',2),(5,2,6,'member','2026-04-16 22:43:48','2026-04-16 22:43:48','2026-04-16 22:43:48',2),(6,2,11,'member','2026-04-16 22:43:51','2026-04-16 22:43:51','2026-04-16 22:43:51',2),(7,2,8,'member','2026-04-16 22:43:55','2026-04-16 22:43:55','2026-04-16 22:43:55',2),(8,2,10,'lead','2026-04-16 22:44:03','2026-04-16 22:44:03','2026-04-16 22:44:03',1),(9,2,7,'member','2026-04-16 22:44:08','2026-04-16 22:44:08','2026-04-16 22:44:08',2),(10,2,4,'member','2026-04-16 22:44:14','2026-04-16 22:44:14','2026-04-16 22:44:14',2),(11,2,9,'member','2026-04-16 22:44:21','2026-04-16 22:44:21','2026-04-16 22:44:21',2);
/*!40000 ALTER TABLE `project_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_snapshots`
--

DROP TABLE IF EXISTS `project_snapshots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_snapshots` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint unsigned NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `week_ending` date NOT NULL,
  `overall_completion` decimal(5,2) NOT NULL,
  `total_todos` int NOT NULL,
  `completed_todos` int NOT NULL,
  `in_progress_todos` int NOT NULL,
  `pending_todos` int NOT NULL,
  `snapshot_data` json NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `project_snapshots_created_by_foreign` (`created_by`),
  KEY `project_snapshots_project_id_week_ending_index` (`project_id`,`week_ending`),
  CONSTRAINT `project_snapshots_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `project_snapshots_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_snapshots`
--

LOCK TABLES `project_snapshots` WRITE;
/*!40000 ALTER TABLE `project_snapshots` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_snapshots` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_statuses`
--

DROP TABLE IF EXISTS `project_statuses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_statuses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#6B7280',
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `project_statuses_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_statuses`
--

LOCK TABLES `project_statuses` WRITE;
/*!40000 ALTER TABLE `project_statuses` DISABLE KEYS */;
INSERT INTO `project_statuses` VALUES (1,'Discontinued','#EF4444','Project has been discontinued or cancelled',1,'2026-04-16 21:29:53','2026-04-16 21:29:53'),(2,'Ongoing','#3B82F6','Project is currently active and in progress',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(3,'Completed','#10B981','Project has been completed successfully',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(4,'On Hold','#F59E0B','Project is temporarily paused or suspended',1,'2026-04-16 21:39:43','2026-04-16 21:39:43');
/*!40000 ALTER TABLE `project_statuses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_types`
--

DROP TABLE IF EXISTS `project_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#007bff',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `project_types_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_types`
--

LOCK TABLES `project_types` WRITE;
/*!40000 ALTER TABLE `project_types` DISABLE KEYS */;
INSERT INTO `project_types` VALUES (1,'Web Based','Projects are web based','#007bff',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(2,'Lan Based','LAN-based projects','#28a745',1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(3,'Mobile Based','Mobile-based projects','#9479c5',1,'2026-04-16 21:39:43','2026-04-16 21:39:43');
/*!40000 ALTER TABLE `project_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `projects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `project_type_id` bigint unsigned DEFAULT NULL,
  `project_category_id` bigint unsigned DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `target_date` date DEFAULT NULL,
  `project_owner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `user_id` bigint unsigned NOT NULL,
  `color` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#3B82F6',
  `project_status_id` bigint unsigned NOT NULL DEFAULT '1',
  `approval_status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'approved',
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `projects_user_id_foreign` (`user_id`),
  KEY `projects_project_type_id_foreign` (`project_type_id`),
  KEY `projects_project_category_id_foreign` (`project_category_id`),
  KEY `projects_project_status_id_foreign` (`project_status_id`),
  KEY `projects_reviewed_by_foreign` (`reviewed_by`),
  CONSTRAINT `projects_project_category_id_foreign` FOREIGN KEY (`project_category_id`) REFERENCES `project_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `projects_project_status_id_foreign` FOREIGN KEY (`project_status_id`) REFERENCES `project_statuses` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `projects_project_type_id_foreign` FOREIGN KEY (`project_type_id`) REFERENCES `project_types` (`id`) ON DELETE SET NULL,
  CONSTRAINT `projects_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `projects_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (1,'Personal Tasks','Default project for personal tasks',NULL,NULL,'2026-04-17','2027-04-17','super admin','Default project created automatically',1,'#3B82F6',1,'approved',NULL,NULL,NULL,'2026-04-16 22:01:38','2026-04-16 22:01:38'),(2,'Project Monitoring System','Project Monitoring System',1,2,'2026-03-02','2026-06-04','Emilio G. Raro Jr',NULL,1,'#696cff',2,'approved',NULL,NULL,NULL,'2026-04-16 22:10:40','2026-04-16 22:10:40');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sections`
--

DROP TABLE IF EXISTS `sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `division_id` bigint unsigned NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sections_division_id_foreign` (`division_id`),
  CONSTRAINT `sections_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sections`
--

LOCK TABLES `sections` WRITE;
/*!40000 ALTER TABLE `sections` DISABLE KEYS */;
INSERT INTO `sections` VALUES (1,'Software Development','Handles application development and programming tasks.',1,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(2,'System Administration','Manages server infrastructure and system maintenance.',1,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(3,'Network Security','Oversees cybersecurity and network protection.',1,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(4,'Recruitment','Handles talent acquisition and hiring processes.',2,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(5,'Employee Relations','Manages employee welfare and workplace relations.',2,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(6,'Accounting','Handles financial records and bookkeeping.',3,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(7,'Budget Planning','Manages financial planning and budget allocation.',3,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(8,'Process Improvement','Focuses on operational efficiency and optimization.',4,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(9,'Quality Assurance','Ensures quality standards and compliance.',4,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(10,'Digital Marketing','Handles online marketing and social media campaigns.',5,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(11,'Brand Management','Manages brand identity and corporate communications.',5,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(12,'Data Management','Manages data management, storage, and retrieval.',6,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(13,'Systems Management','Manages systems management, maintenance, and support.',7,1,'2026-04-16 21:39:43','2026-04-16 21:39:43');
/*!40000 ALTER TABLE `sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('Be1rmfAyHhvABTm95JIibKs0Ts0DcFcizQjAtfdv',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoidTRycUM2QmZONnhMR3VObVIyd01EMnZrcXNHbGQ1NXRjU1BUdGlJcCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM2OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvb2p0LW1hbmFnZW1lbnQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=',1776675378);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subtask_user`
--

DROP TABLE IF EXISTS `subtask_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subtask_user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `subtask_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subtask_user_subtask_id_user_id_unique` (`subtask_id`,`user_id`),
  KEY `subtask_user_user_id_foreign` (`user_id`),
  CONSTRAINT `subtask_user_subtask_id_foreign` FOREIGN KEY (`subtask_id`) REFERENCES `subtasks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `subtask_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subtask_user`
--

LOCK TABLES `subtask_user` WRITE;
/*!40000 ALTER TABLE `subtask_user` DISABLE KEYS */;
INSERT INTO `subtask_user` VALUES (1,1,3,'2026-04-16 23:12:23','2026-04-16 23:12:23'),(3,1,10,'2026-04-16 23:12:23','2026-04-16 23:12:23'),(4,2,3,'2026-04-16 23:16:57','2026-04-16 23:16:57'),(6,2,10,'2026-04-16 23:16:57','2026-04-16 23:16:57'),(7,3,3,'2026-04-16 23:33:49','2026-04-16 23:33:49'),(8,3,7,'2026-04-16 23:38:16','2026-04-16 23:38:16'),(10,4,10,'2026-04-16 23:41:53','2026-04-16 23:41:53'),(11,5,1,'2026-04-16 23:44:43','2026-04-16 23:44:43'),(12,6,1,'2026-04-16 23:47:39','2026-04-16 23:47:39'),(23,15,3,'2026-04-17 00:14:38','2026-04-17 00:14:38'),(26,18,7,'2026-04-17 00:29:50','2026-04-17 00:29:50'),(27,19,6,'2026-04-17 00:31:02','2026-04-17 00:31:02'),(28,20,5,'2026-04-17 00:31:28','2026-04-17 00:31:28'),(29,21,5,'2026-04-17 00:31:58','2026-04-17 00:31:58'),(30,22,6,'2026-04-17 00:32:27','2026-04-17 00:32:27'),(31,23,5,'2026-04-17 00:33:26','2026-04-17 00:33:26'),(32,23,6,'2026-04-17 00:33:26','2026-04-17 00:33:26'),(33,24,5,'2026-04-17 00:34:29','2026-04-17 00:34:29'),(34,24,6,'2026-04-17 00:34:29','2026-04-17 00:34:29'),(35,25,5,'2026-04-17 00:35:08','2026-04-17 00:35:08'),(36,25,6,'2026-04-17 00:35:08','2026-04-17 00:35:08'),(37,26,5,'2026-04-17 00:35:52','2026-04-17 00:35:52'),(38,26,6,'2026-04-17 00:35:52','2026-04-17 00:35:52'),(39,27,7,'2026-04-19 16:27:17','2026-04-19 16:27:17'),(40,28,11,'2026-04-19 16:30:04','2026-04-19 16:30:04'),(44,8,11,'2026-04-19 16:45:12','2026-04-19 16:45:12'),(45,7,10,'2026-04-19 16:45:24','2026-04-19 16:45:24'),(46,10,10,'2026-04-19 16:45:52','2026-04-19 16:45:52'),(47,11,11,'2026-04-19 16:46:04','2026-04-19 16:46:04'),(48,12,11,'2026-04-19 16:46:12','2026-04-19 16:46:12'),(49,12,10,'2026-04-19 16:46:12','2026-04-19 16:46:12'),(51,14,1,'2026-04-19 16:50:36','2026-04-19 16:50:36'),(52,13,11,'2026-04-19 16:50:43','2026-04-19 16:50:43'),(53,17,11,'2026-04-19 16:51:11','2026-04-19 16:51:11'),(54,16,10,'2026-04-19 16:51:22','2026-04-19 16:51:22'),(55,31,1,'2026-04-19 16:51:56','2026-04-19 16:51:56'),(56,30,1,'2026-04-19 16:52:04','2026-04-19 16:52:04'),(57,29,4,'2026-04-19 16:52:11','2026-04-19 16:52:11'),(58,32,7,'2026-04-19 16:53:33','2026-04-19 16:53:33'),(59,33,7,'2026-04-19 16:55:17','2026-04-19 16:55:17'),(60,34,5,'2026-04-19 16:56:48','2026-04-19 16:56:48'),(61,34,6,'2026-04-19 16:56:48','2026-04-19 16:56:48'),(62,35,3,'2026-04-19 21:58:38','2026-04-19 21:58:38'),(63,35,11,'2026-04-19 21:58:38','2026-04-19 21:58:38'),(64,35,10,'2026-04-19 21:58:38','2026-04-19 21:58:38'),(65,35,7,'2026-04-19 21:58:38','2026-04-19 21:58:38'),(66,36,7,'2026-04-19 21:59:50','2026-04-19 21:59:50'),(67,37,5,'2026-04-19 22:05:09','2026-04-19 22:05:09'),(68,37,6,'2026-04-19 22:05:09','2026-04-19 22:05:09'),(69,38,5,'2026-04-19 22:05:55','2026-04-19 22:05:55'),(70,38,6,'2026-04-19 22:05:55','2026-04-19 22:05:55'),(71,39,7,'2026-04-19 22:09:13','2026-04-19 22:09:13'),(72,40,7,'2026-04-19 22:10:33','2026-04-19 22:10:33'),(73,41,11,'2026-04-19 22:23:13','2026-04-19 22:23:13'),(74,41,10,'2026-04-19 22:23:13','2026-04-19 22:23:13'),(75,41,9,'2026-04-19 22:23:13','2026-04-19 22:23:13'),(76,42,11,'2026-04-19 22:24:48','2026-04-19 22:24:48'),(77,42,10,'2026-04-19 22:24:48','2026-04-19 22:24:48'),(78,42,9,'2026-04-19 22:24:48','2026-04-19 22:24:48'),(79,43,11,'2026-04-19 22:26:10','2026-04-19 22:26:10'),(80,43,10,'2026-04-19 22:26:10','2026-04-19 22:26:10'),(81,43,9,'2026-04-19 22:26:10','2026-04-19 22:26:10');
/*!40000 ALTER TABLE `subtask_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subtasks`
--

DROP TABLE IF EXISTS `subtasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subtasks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `priority` enum('low','medium','high') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `status` enum('pending','in_progress','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `completed_at` timestamp NULL DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `todo_id` bigint unsigned NOT NULL,
  `assigned_to` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `completion_rate` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Completion rate as percentage (0-100)',
  `task_weight` decimal(5,2) NOT NULL DEFAULT '5.00' COMMENT 'Task weight as percentage of total project (0-100)',
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subtasks_todo_id_foreign` (`todo_id`),
  KEY `subtasks_assigned_to_foreign` (`assigned_to`),
  KEY `subtasks_created_by_foreign` (`created_by`),
  CONSTRAINT `subtasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `subtasks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `subtasks_todo_id_foreign` FOREIGN KEY (`todo_id`) REFERENCES `todos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subtasks`
--

LOCK TABLES `subtasks` WRITE;
/*!40000 ALTER TABLE `subtasks` DISABLE KEYS */;
INSERT INTO `subtasks` VALUES (1,'Create layout','layout creation','low','completed','2026-04-19 16:44:37','2026-06-04',2,NULL,1,0.00,1.00,NULL,NULL,'2026-04-16 23:12:23','2026-04-19 16:44:37'),(2,'Create \"Add New User\" button',NULL,'low','completed','2026-04-19 16:44:18','2026-05-04',2,NULL,1,0.00,1.00,NULL,NULL,'2026-04-16 23:16:57','2026-04-19 16:44:18'),(3,'Fix \"User Management Overview\"',NULL,'low','completed','2026-04-16 23:44:52','2026-06-04',2,NULL,1,0.00,1.00,NULL,NULL,'2026-04-16 23:33:49','2026-04-16 23:44:52'),(4,'Add \"Export\" function button',NULL,'low','completed','2026-04-19 16:43:41','2026-06-05',2,NULL,1,0.00,1.00,NULL,NULL,'2026-04-16 23:41:53','2026-04-19 16:43:41'),(5,'Fix \"Page Dropdown\" box',NULL,'high','pending',NULL,'2026-06-05',2,NULL,1,0.00,1.00,NULL,NULL,'2026-04-16 23:44:43','2026-04-19 16:39:05'),(6,'Add \"Project Designation\"',NULL,'high','pending',NULL,'2026-06-04',3,NULL,1,0.00,1.00,NULL,NULL,'2026-04-16 23:47:39','2026-04-19 16:39:25'),(7,'Create layout',NULL,'low','completed','2026-04-19 16:45:24','2026-06-05',3,NULL,1,0.00,1.00,NULL,NULL,'2026-04-16 23:48:31','2026-04-19 16:45:24'),(8,'Fix \"Action\" button',NULL,'low','completed','2026-04-19 16:45:12','2026-06-05',3,NULL,1,0.00,1.00,NULL,NULL,'2026-04-16 23:49:33','2026-04-19 16:45:12'),(10,'Create layout',NULL,'low','completed','2026-04-19 16:45:52','2026-06-04',4,NULL,1,0.00,1.00,NULL,NULL,'2026-04-16 23:54:18','2026-04-19 16:45:52'),(11,'Fix \"Edit User Assignment\"',NULL,'low','completed','2026-04-19 16:46:04','2026-06-05',4,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:00:07','2026-04-19 16:46:04'),(12,'Add \"Assign User\"',NULL,'low','completed','2026-04-19 16:46:12','2026-06-04',4,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:01:55','2026-04-19 16:46:12'),(13,'Create layout',NULL,'low','completed','2026-04-19 16:50:43','2026-06-04',5,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:04:32','2026-04-19 16:50:43'),(14,'Fix \"Edit Button\" bug','when clicked','high','pending',NULL,'2026-06-05',5,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:13:01','2026-04-19 16:39:44'),(15,'Add \"Division list\" in \"Create New section\"',NULL,'low','completed','2026-04-17 00:15:40','2026-06-05',5,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:14:38','2026-04-17 00:15:40'),(16,'Create layout',NULL,'low','completed','2026-04-19 16:51:22','2026-06-04',6,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:17:33','2026-04-19 16:51:22'),(17,'Fix \"OJT Trainees\" overview',NULL,'low','completed','2026-04-19 16:51:11','2026-06-05',6,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:24:53','2026-04-19 16:51:11'),(18,'Create layout',NULL,'low','completed','2026-04-17 00:29:59','2026-06-05',7,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:29:50','2026-04-17 00:29:59'),(19,'Project Description',NULL,'low','completed','2026-04-17 00:33:44','2026-06-05',13,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:31:02','2026-04-17 00:33:44'),(20,'System Outline',NULL,'low','completed','2026-04-17 00:33:43','2026-06-05',13,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:31:28','2026-04-17 00:33:43'),(21,'Data Dictionary',NULL,'low','completed','2026-04-17 00:33:43','2026-06-05',13,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:31:58','2026-04-17 00:33:43'),(22,'Concept of Operation',NULL,'low','completed','2026-04-17 00:33:42','2026-06-05',13,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:32:27','2026-04-17 00:33:42'),(23,'File Structure',NULL,'low','completed','2026-04-17 00:33:42','2026-06-05',13,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:33:26','2026-04-17 00:33:42'),(24,'Process Flow',NULL,'high','pending',NULL,'2026-06-05',13,NULL,1,0.00,5.00,NULL,NULL,'2026-04-17 00:34:29','2026-04-19 16:54:20'),(25,'Entity Relationship Model',NULL,'high','pending',NULL,'2026-05-01',13,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:35:08','2026-04-19 16:54:13'),(26,'Conceptual Data Model',NULL,'high','pending',NULL,'2026-06-05',13,NULL,1,0.00,1.00,NULL,NULL,'2026-04-17 00:35:52','2026-04-19 16:53:58'),(27,'Fix \"Account Photo\" size format',NULL,'low','completed','2026-04-19 16:30:25','2026-06-05',7,NULL,1,0.00,5.00,NULL,NULL,'2026-04-19 16:27:17','2026-04-19 16:30:25'),(28,'Fix \"Deactivate Account\" button',NULL,'low','completed','2026-04-19 16:30:24','2026-06-05',7,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 16:30:04','2026-04-19 16:30:24'),(29,'Create layout',NULL,'low','completed','2026-04-19 16:52:11','2026-06-05',9,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 16:31:26','2026-04-19 16:52:11'),(30,'Fix \"Detailed View',NULL,'high','pending',NULL,'2026-06-05',9,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 16:37:02','2026-04-19 16:37:02'),(31,'Fix \'Create New Project\" button',NULL,'high','pending',NULL,'2026-06-05',9,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 16:38:37','2026-04-19 16:38:37'),(32,'Create layout',NULL,'low','completed','2026-04-19 16:57:07','2026-06-05',12,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 16:53:33','2026-04-19 16:57:07'),(33,'Dark Mode',NULL,'low','completed','2026-04-19 16:57:22','2026-06-05',11,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 16:55:17','2026-04-19 16:57:22'),(34,'Fix \"Dashboard\" layout view per account',NULL,'low','completed','2026-04-19 16:57:24','2026-06-05',11,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 16:56:48','2026-04-19 16:57:24'),(35,'Fix Project Management \"My Profile\"',NULL,'high','pending',NULL,'2026-06-05',14,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 21:58:38','2026-04-19 22:07:37'),(36,'Create \"Project Management\" layout',NULL,'low','completed','2026-04-19 21:59:58','2026-06-05',14,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 21:59:50','2026-04-19 21:59:58'),(37,'User Manual',NULL,'high','pending',NULL,'2026-06-05',13,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 22:05:09','2026-04-19 22:05:09'),(38,'PowerPoint Presentation',NULL,'high','pending',NULL,'2026-06-05',13,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 22:05:55','2026-04-19 22:05:55'),(39,'Create \"OJT Monitoring\" layout',NULL,'low','completed','2026-04-19 22:09:39','2026-06-05',14,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 22:09:13','2026-04-19 22:09:39'),(40,'Create \"Project Member Monitoring\" layout',NULL,'low','completed','2026-04-19 22:10:47','2026-06-05',14,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 22:10:33','2026-04-19 22:10:47'),(41,'Create layout','layout creation','low','completed','2026-04-19 22:26:26','2026-06-05',8,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 22:23:13','2026-04-19 22:26:26'),(42,'Add \"Compare\" button',NULL,'low','pending',NULL,'2026-06-05',8,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 22:24:48','2026-04-19 22:24:48'),(43,'Fix overview modal',NULL,'low','pending',NULL,'2026-06-05',8,NULL,1,0.00,1.00,NULL,NULL,'2026-04-19 22:26:10','2026-04-19 22:26:10');
/*!40000 ALTER TABLE `subtasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tasks`
--

DROP TABLE IF EXISTS `tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tasks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','in_progress','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `priority` enum('low','medium','high','urgent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `category_id` bigint unsigned DEFAULT NULL,
  `completion_rate` int NOT NULL DEFAULT '0',
  `assigned_to` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `due_date` date DEFAULT NULL,
  `completion_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tasks_assigned_to_foreign` (`assigned_to`),
  KEY `tasks_created_by_foreign` (`created_by`),
  KEY `tasks_category_id_foreign` (`category_id`),
  CONSTRAINT `tasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tasks_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tasks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tasks`
--

LOCK TABLES `tasks` WRITE;
/*!40000 ALTER TABLE `tasks` DISABLE KEYS */;
/*!40000 ALTER TABLE `tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `titles`
--

DROP TABLE IF EXISTS `titles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `titles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hierarchy_level` int NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `titles`
--

LOCK TABLES `titles` WRITE;
/*!40000 ALTER TABLE `titles` DISABLE KEYS */;
INSERT INTO `titles` VALUES (1,'Command Group','Highest level of authority and decision making',1,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(2,'Division Chief','Manages and oversees division operations',2,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(3,'Section Chief','Manages and oversees section operations',3,1,'2026-04-16 21:39:43','2026-04-16 21:39:43'),(4,'Team Leader','Team leader and member personnel',4,1,'2026-04-16 21:39:43','2026-04-16 21:39:43');
/*!40000 ALTER TABLE `titles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `todo_user`
--

DROP TABLE IF EXISTS `todo_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `todo_user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `todo_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `todo_user_todo_id_user_id_unique` (`todo_id`,`user_id`),
  KEY `todo_user_user_id_foreign` (`user_id`),
  CONSTRAINT `todo_user_todo_id_foreign` FOREIGN KEY (`todo_id`) REFERENCES `todos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `todo_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `todo_user`
--

LOCK TABLES `todo_user` WRITE;
/*!40000 ALTER TABLE `todo_user` DISABLE KEYS */;
INSERT INTO `todo_user` VALUES (1,2,3,'2026-04-16 22:46:43','2026-04-16 22:46:43'),(2,2,10,'2026-04-16 22:46:43','2026-04-16 22:46:43'),(3,2,7,'2026-04-16 22:46:43','2026-04-16 22:46:43'),(4,3,11,'2026-04-16 22:48:36','2026-04-16 22:48:36'),(5,3,10,'2026-04-16 22:48:36','2026-04-16 22:48:36'),(6,5,11,'2026-04-16 22:53:56','2026-04-16 22:53:56'),(7,5,10,'2026-04-16 22:53:56','2026-04-16 22:53:56'),(8,6,11,'2026-04-16 22:54:28','2026-04-16 22:54:28'),(9,6,10,'2026-04-16 22:54:28','2026-04-16 22:54:28'),(10,4,11,'2026-04-16 22:54:50','2026-04-16 22:54:50'),(11,4,10,'2026-04-16 22:54:50','2026-04-16 22:54:50'),(12,7,11,'2026-04-16 22:57:47','2026-04-16 22:57:47'),(13,7,10,'2026-04-16 22:57:47','2026-04-16 22:57:47'),(14,7,7,'2026-04-16 22:57:47','2026-04-16 22:57:47'),(15,7,4,'2026-04-16 22:57:47','2026-04-16 22:57:47'),(16,8,11,'2026-04-16 23:03:04','2026-04-16 23:03:04'),(17,8,10,'2026-04-16 23:03:04','2026-04-16 23:03:04'),(18,8,9,'2026-04-16 23:03:04','2026-04-16 23:03:04'),(19,9,3,'2026-04-16 23:04:08','2026-04-16 23:04:08'),(20,9,8,'2026-04-16 23:04:08','2026-04-16 23:04:08'),(21,9,4,'2026-04-16 23:04:08','2026-04-16 23:04:08'),(25,11,5,'2026-04-16 23:05:21','2026-04-16 23:05:21'),(26,11,6,'2026-04-16 23:05:21','2026-04-16 23:05:21'),(27,11,7,'2026-04-16 23:05:21','2026-04-16 23:05:21'),(28,12,7,'2026-04-16 23:06:05','2026-04-16 23:06:05'),(29,13,5,'2026-04-16 23:06:40','2026-04-16 23:06:40'),(30,13,6,'2026-04-16 23:06:40','2026-04-16 23:06:40'),(31,14,3,'2026-04-17 00:38:33','2026-04-17 00:38:33'),(32,14,11,'2026-04-17 00:38:33','2026-04-17 00:38:33'),(33,14,10,'2026-04-17 00:38:33','2026-04-17 00:38:33'),(34,14,7,'2026-04-17 00:38:33','2026-04-17 00:38:33');
/*!40000 ALTER TABLE `todo_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `todos`
--

DROP TABLE IF EXISTS `todos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `todos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `due_date` date DEFAULT NULL,
  `priority` enum('low','medium','high') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `status` enum('pending','delay','in_progress','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `completed_at` timestamp NULL DEFAULT NULL,
  `completed` tinyint(1) NOT NULL DEFAULT '0',
  `user_id` bigint unsigned NOT NULL,
  `project_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `completion_rate` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Completion rate as percentage (0-100)',
  `task_weight` decimal(5,2) NOT NULL DEFAULT '10.00' COMMENT 'Task weight as percentage of total project (0-100)',
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `completion_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `project_activity_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `todos_user_id_foreign` (`user_id`),
  KEY `todos_project_id_foreign` (`project_id`),
  KEY `todos_project_activity_id_foreign` (`project_activity_id`),
  CONSTRAINT `todos_project_activity_id_foreign` FOREIGN KEY (`project_activity_id`) REFERENCES `project_activities` (`id`) ON DELETE SET NULL,
  CONSTRAINT `todos_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `todos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `todos`
--

LOCK TABLES `todos` WRITE;
/*!40000 ALTER TABLE `todos` DISABLE KEYS */;
INSERT INTO `todos` VALUES (1,'test','test','2026-03-02','low','in_progress',NULL,0,1,1,'2026-04-16 22:23:26','2026-04-16 22:23:39',0.00,10.00,NULL,NULL,5),(2,'User Management',NULL,'2026-06-04','low','in_progress',NULL,0,1,2,'2026-04-16 22:46:43','2026-04-16 23:44:55',80.00,1.00,NULL,NULL,3),(3,'Manage Designations',NULL,'2026-06-04','low','in_progress',NULL,0,1,2,'2026-04-16 22:48:36','2026-04-16 23:52:30',66.67,10.00,NULL,NULL,3),(4,'Manage Team Members',NULL,'2026-06-04','low','completed',NULL,0,1,2,'2026-04-16 22:49:33','2026-04-17 00:03:05',100.00,1.00,NULL,NULL,3),(5,'Manage Divisions & Sections',NULL,'2026-06-04','low','in_progress',NULL,0,1,2,'2026-04-16 22:53:56','2026-04-17 00:15:40',66.67,1.00,NULL,NULL,3),(6,'OJT Management',NULL,'2026-06-04','low','completed',NULL,0,1,2,'2026-04-16 22:54:28','2026-04-17 00:25:07',100.00,1.00,NULL,NULL,3),(7,'Account Settings',NULL,'2026-06-04','low','completed',NULL,0,1,2,'2026-04-16 22:57:47','2026-04-19 16:30:25',100.00,0.99,NULL,NULL,3),(8,'Gantt Chart',NULL,'2026-06-04','low','in_progress',NULL,0,1,2,'2026-04-16 23:03:04','2026-04-19 22:26:26',33.33,1.00,NULL,NULL,3),(9,'Projects Module',NULL,'2026-06-04','low','in_progress',NULL,0,1,2,'2026-04-16 23:04:08','2026-04-19 16:38:47',33.33,1.00,NULL,NULL,3),(11,'UI/UX Module',NULL,'2026-06-04','low','completed',NULL,0,1,2,'2026-04-16 23:05:21','2026-04-19 16:57:24',100.00,1.00,NULL,NULL,3),(12,'Activity Logs',NULL,'2026-06-04','low','completed',NULL,0,1,2,'2026-04-16 23:06:05','2026-04-19 16:57:07',100.00,1.00,NULL,NULL,3),(13,'Documentation',NULL,'2026-06-04','low','in_progress',NULL,0,1,2,'2026-04-16 23:06:40','2026-04-19 22:05:55',50.00,1.00,NULL,NULL,5),(14,'Dashboard Module',NULL,'2026-06-05','low','in_progress',NULL,0,1,2,'2026-04-17 00:38:33','2026-04-19 22:10:47',75.00,1.00,NULL,NULL,NULL);
/*!40000 ALTER TABLE `todos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_id` bigint unsigned DEFAULT NULL,
  `division_id` bigint unsigned DEFAULT NULL,
  `section_id` bigint unsigned DEFAULT NULL,
  `is_superadmin` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_title_id_foreign` (`title_id`),
  KEY `users_division_id_foreign` (`division_id`),
  KEY `users_section_id_foreign` (`section_id`),
  CONSTRAINT `users_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_title_id_foreign` FOREIGN KEY (`title_id`) REFERENCES `titles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'super admin','super','admin',NULL,NULL,NULL,1,1,'superadmin@todoapp.com',NULL,NULL,NULL,NULL,'$2y$12$Ju3LDHvrgmH72TJJz9UGeO6DEkZU25lhhfkS1zzmOC2d4Ii7iXDHW',NULL,'2026-04-16 21:35:25','2026-04-16 21:35:25'),(3,'Aldrin Tejares','Aldrin','Tejares',1,7,13,1,1,'aldrintejares@gmail.com','09123456789',NULL,NULL,NULL,'$2y$12$ywHoUh25UVL9C0BcK79Hvu/dWAu3havc1lGiG3O.ns5z9byq.EJ36',NULL,'2026-04-16 21:42:50','2026-04-16 22:25:27'),(4,'Ryan Supena','Ryan','Supena',1,7,13,0,1,'ryansupena@gmail.com','09123456789',NULL,NULL,NULL,'$2y$12$jF.STCzfuChgqsNZ0qlPnexXDRKLyP8BixRV88M8o/38sgdaD9ZbS',NULL,'2026-04-16 21:43:43','2026-04-16 22:27:29'),(5,'Alec Mabini','Alec','Mabini',1,7,13,0,1,'alecmabini@gmail.com','09123456789',NULL,NULL,NULL,'$2y$12$NCUgOUGq.zeWc3oznindkOKAIWqENxVbwr0GnaINedm5goZ1DXQf2',NULL,'2026-04-16 21:44:16','2026-04-16 22:25:51'),(6,'Fiona Del Rosario','Fiona','Del Rosario',1,7,13,0,1,'fionadelrosario@gmail.com','09123456789',NULL,NULL,NULL,'$2y$12$4VXtFa9c0pXvgjPD8jxQeepu5o8C5RlK/IREe6kddSnmgjbZ3mopK',NULL,'2026-04-16 21:44:50','2026-04-16 22:26:26'),(7,'Russel Ang','Russel','Ang',1,7,13,0,1,'russelang@gmail.com','09123456789',NULL,NULL,NULL,'$2y$12$/f7.lb9ffh.UNqF1HGS6IeXmjUKO0BYvRcxY72/aEiKqFn6SM9Vim',NULL,'2026-04-16 21:45:53','2026-04-16 22:27:19'),(8,'Kenan Ampeloquio','Kenan','Ampeloquio',1,7,13,0,1,'kenanampeloquio@gmail.com','09123456789',NULL,NULL,NULL,'$2y$12$xfcXXIrKEfYDq2BQcS0xw.bArdbANr8mDougtjzDo.94E//UxH7la',NULL,'2026-04-16 21:47:23','2026-04-16 22:26:51'),(9,'Vincent Sebastian','Vincent','Sebastian',1,7,13,0,1,'vincentsebastian@gmail.com','09123456789',NULL,NULL,NULL,'$2y$12$.lj5lT2h.39eewQ/eEep9OZLTXTX/HG2uCPsh8w0HUuu17wX0NsnC',NULL,'2026-04-16 21:47:50','2026-04-16 22:27:37'),(10,'Neil Budol','Neil','Budol',4,7,13,0,1,'neilbudol@gmail.com','09123456789',NULL,NULL,NULL,'$2y$12$ax1TdlgoltCVlxhFwGsCpek3b0BGaQPjAYvrRATDhRy3A2pb3nYia',NULL,'2026-04-16 21:48:17','2026-04-16 22:27:07'),(11,'Jason Barairo','Jason','Barairo',1,7,13,0,1,'jasonbarairo@gmail.com','09123456789',NULL,NULL,NULL,'$2y$12$eGndUmMT40A8DDDhklDycOWeqckjwdNfG/XfZlfcsoHfv9qpBj4uO',NULL,'2026-04-16 21:49:01','2026-04-16 22:26:39');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-21  9:29:42
