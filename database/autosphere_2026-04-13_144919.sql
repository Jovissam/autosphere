-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: autosphere
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-admin@gmail.com|127.0.0.1','i:4;',1775510567),('laravel-cache-admin@gmail.com|127.0.0.1:timer','i:1775510567;',1775510567);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;

--
-- Table structure for table `car_feature`
--

DROP TABLE IF EXISTS `car_feature`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `car_feature` (
  `car_id` bigint(20) unsigned NOT NULL,
  `feature_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`car_id`,`feature_id`),
  KEY `car_feature_feature_id_foreign` (`feature_id`),
  CONSTRAINT `car_feature_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE,
  CONSTRAINT `car_feature_feature_id_foreign` FOREIGN KEY (`feature_id`) REFERENCES `features` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `car_feature`
--

/*!40000 ALTER TABLE `car_feature` DISABLE KEYS */;
/*!40000 ALTER TABLE `car_feature` ENABLE KEYS */;

--
-- Table structure for table `car_features`
--

DROP TABLE IF EXISTS `car_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `car_features` (
  `car_id` bigint(20) unsigned NOT NULL,
  `abs` tinyint(1) NOT NULL DEFAULT 0,
  `air_conditioning` tinyint(1) NOT NULL DEFAULT 0,
  `power_windows` tinyint(1) NOT NULL DEFAULT 0,
  `power_door_locks` tinyint(1) NOT NULL DEFAULT 0,
  `cruise_control` tinyint(1) NOT NULL DEFAULT 0,
  `bluetooth_connectivity` tinyint(1) NOT NULL DEFAULT 0,
  `remote_start` tinyint(1) NOT NULL DEFAULT 0,
  `gps_navigation` tinyint(1) NOT NULL DEFAULT 0,
  `heated_seats` tinyint(1) NOT NULL DEFAULT 0,
  `climate_control` tinyint(1) NOT NULL DEFAULT 0,
  `rear_parking_sensors` tinyint(1) NOT NULL DEFAULT 0,
  `leather_seats` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`car_id`),
  CONSTRAINT `car_features_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `car_features`
--

/*!40000 ALTER TABLE `car_features` DISABLE KEYS */;
INSERT INTO `car_features` VALUES (70,1,1,1,0,0,1,0,0,0,0,1,0),(71,1,1,1,1,1,1,0,0,0,0,0,0),(72,1,1,1,1,0,0,0,0,0,1,1,0),(73,1,1,1,0,0,1,0,1,0,0,0,0),(74,1,1,1,1,1,0,0,0,1,1,1,0),(75,1,1,1,0,0,1,0,0,0,0,1,0),(76,1,1,1,1,0,1,1,0,0,0,0,0),(77,1,1,1,1,1,0,0,0,0,0,1,0),(78,1,1,1,1,1,0,1,0,0,0,1,0),(79,1,1,1,0,0,1,0,0,1,0,0,0),(80,1,1,1,1,1,1,0,0,0,0,0,0),(81,1,1,1,0,0,1,0,0,0,0,1,0),(82,1,1,1,1,0,1,0,0,0,0,0,0),(83,1,1,1,1,1,0,0,1,0,1,1,0),(84,1,1,1,1,0,1,0,0,1,0,0,1),(85,1,1,1,1,1,0,0,0,1,0,1,1),(86,1,1,1,1,1,0,0,1,0,1,1,1),(87,1,1,1,1,1,0,0,0,1,1,1,1),(88,1,1,1,1,0,1,0,0,0,1,1,0),(89,1,1,1,1,1,0,0,0,1,0,1,0),(90,1,1,1,0,0,1,0,1,0,0,0,1),(91,1,1,1,1,1,0,0,1,1,1,1,1),(92,1,1,1,1,0,1,0,0,1,0,0,1),(93,1,1,1,0,0,1,0,0,0,1,1,1),(94,1,1,1,1,1,0,0,0,1,0,0,1),(95,1,1,1,1,0,1,0,0,0,1,1,1),(96,1,1,1,1,1,0,0,1,1,1,1,1),(97,1,1,1,1,1,0,0,1,1,1,0,0),(98,1,1,1,1,1,0,0,1,1,1,1,0),(99,1,1,1,1,1,0,0,1,1,1,0,1);
/*!40000 ALTER TABLE `car_features` ENABLE KEYS */;

--
-- Table structure for table `car_images`
--

DROP TABLE IF EXISTS `car_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `car_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `car_id` bigint(20) unsigned NOT NULL,
  `path` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `car_images_car_primary_index` (`car_id`,`is_primary`),
  KEY `car_images_car_sort_index` (`car_id`,`sort_order`),
  CONSTRAINT `car_images_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=104 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `car_images`
--

/*!40000 ALTER TABLE `car_images` DISABLE KEYS */;
INSERT INTO `car_images` VALUES (74,70,'cars/placeholder-sedan.svg',1,0,'2026-04-12 23:14:23','2026-04-12 23:14:23'),(75,71,'cars/placeholder-sedan.svg',1,0,'2026-04-12 23:14:23','2026-04-12 23:14:23'),(76,72,'cars/placeholder-suv.svg',1,0,'2026-04-12 23:14:23','2026-04-12 23:14:23'),(77,73,'cars/placeholder-sedan.svg',1,0,'2026-04-12 23:14:23','2026-04-12 23:14:23'),(78,74,'cars/placeholder-suv.svg',1,0,'2026-04-12 23:14:23','2026-04-12 23:14:23'),(79,75,'cars/placeholder-suv.svg',1,0,'2026-04-12 23:14:23','2026-04-12 23:14:23'),(80,76,'cars/placeholder-sedan.svg',1,0,'2026-04-12 23:14:23','2026-04-12 23:14:23'),(81,77,'cars/placeholder-suv.svg',1,0,'2026-04-12 23:14:23','2026-04-12 23:14:23'),(82,78,'cars/placeholder-truck.svg',1,0,'2026-04-12 23:14:23','2026-04-12 23:14:23'),(83,79,'cars/placeholder-sedan.svg',1,0,'2026-04-12 23:14:23','2026-04-12 23:14:23'),(84,80,'cars/placeholder-sedan.svg',1,0,'2026-04-12 23:14:23','2026-04-12 23:14:23'),(85,81,'cars/placeholder-suv.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(86,82,'cars/placeholder-sedan.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(87,83,'cars/placeholder-suv.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(88,84,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(89,85,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(90,86,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(91,87,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(92,88,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(93,89,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(94,90,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(95,91,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(96,92,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(97,93,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(98,94,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(99,95,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(100,96,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(101,97,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(102,98,'cars/placeholder-suv.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24'),(103,99,'cars/placeholder-luxury.svg',1,0,'2026-04-12 23:14:24','2026-04-12 23:14:24');
/*!40000 ALTER TABLE `car_images` ENABLE KEYS */;

--
-- Table structure for table `car_models`
--

DROP TABLE IF EXISTS `car_models`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `car_models` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `maker_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `car_models_maker_id_name_unique` (`maker_id`,`name`),
  CONSTRAINT `car_models_maker_id_foreign` FOREIGN KEY (`maker_id`) REFERENCES `makers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `car_models`
--

/*!40000 ALTER TABLE `car_models` DISABLE KEYS */;
INSERT INTO `car_models` VALUES (42,20,'Corolla','2026-04-12 23:14:23','2026-04-12 23:14:23'),(43,20,'Camry','2026-04-12 23:14:23','2026-04-12 23:14:23'),(44,20,'RAV4','2026-04-12 23:14:23','2026-04-12 23:14:23'),(45,20,'Prius','2026-04-12 23:14:23','2026-04-12 23:14:23'),(46,20,'Highlander','2026-04-12 23:14:23','2026-04-12 23:14:23'),(47,21,'Escape','2026-04-12 23:14:23','2026-04-12 23:14:23'),(48,21,'Fusion','2026-04-12 23:14:23','2026-04-12 23:14:23'),(49,21,'Explorer','2026-04-12 23:14:23','2026-04-12 23:14:23'),(50,21,'Focus','2026-04-12 23:14:23','2026-04-12 23:14:23'),(51,21,'F-150','2026-04-12 23:14:23','2026-04-12 23:14:23'),(52,22,'Jetta','2026-04-12 23:14:23','2026-04-12 23:14:23'),(53,22,'Passat','2026-04-12 23:14:23','2026-04-12 23:14:23'),(54,22,'Tiguan','2026-04-12 23:14:23','2026-04-12 23:14:23'),(55,22,'Golf','2026-04-12 23:14:23','2026-04-12 23:14:23'),(56,22,'Atlas','2026-04-12 23:14:23','2026-04-12 23:14:23'),(57,23,'ES 350','2026-04-12 23:14:23','2026-04-12 23:14:23'),(58,23,'RX 350','2026-04-12 23:14:23','2026-04-12 23:14:23'),(59,23,'NX 300','2026-04-12 23:14:23','2026-04-12 23:14:23'),(60,24,'328i','2026-04-12 23:14:23','2026-04-12 23:14:23'),(61,24,'X3','2026-04-12 23:14:23','2026-04-12 23:14:23'),(62,24,'528i','2026-04-12 23:14:23','2026-04-12 23:14:23'),(63,24,'X5','2026-04-12 23:14:23','2026-04-12 23:14:23'),(64,25,'C 300','2026-04-12 23:14:23','2026-04-12 23:14:23'),(65,25,'CLA 250','2026-04-12 23:14:23','2026-04-12 23:14:23'),(66,25,'E 350','2026-04-12 23:14:23','2026-04-12 23:14:23'),(67,25,'GLC 300','2026-04-12 23:14:23','2026-04-12 23:14:23'),(68,26,'Model 3','2026-04-12 23:14:23','2026-04-12 23:14:23'),(69,26,'Model Y','2026-04-12 23:14:23','2026-04-12 23:14:23'),(70,26,'Model S','2026-04-12 23:14:23','2026-04-12 23:14:23');
/*!40000 ALTER TABLE `car_models` ENABLE KEYS */;

--
-- Table structure for table `car_types`
--

DROP TABLE IF EXISTS `car_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `car_types` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `car_types_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `car_types`
--

/*!40000 ALTER TABLE `car_types` DISABLE KEYS */;
INSERT INTO `car_types` VALUES (14,'Sedan','2026-04-12 23:14:23','2026-04-12 23:14:23'),(15,'SUV','2026-04-12 23:14:23','2026-04-12 23:14:23'),(16,'Truck','2026-04-12 23:14:23','2026-04-12 23:14:23'),(17,'Hatchback','2026-04-12 23:14:23','2026-04-12 23:14:23'),(18,'Electric','2026-04-12 23:14:23','2026-04-12 23:14:23');
/*!40000 ALTER TABLE `car_types` ENABLE KEYS */;

--
-- Table structure for table `cars`
--

DROP TABLE IF EXISTS `cars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cars` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `car_model_id` bigint(20) unsigned DEFAULT NULL,
  `car_type_id` bigint(20) unsigned DEFAULT NULL,
  `fuel_type_id` bigint(20) unsigned DEFAULT NULL,
  `city_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `year` year(4) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `mileage` bigint(20) unsigned NOT NULL,
  `transmission` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `availability_status` varchar(20) NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cars_car_model_id_foreign` (`car_model_id`),
  KEY `cars_car_type_id_foreign` (`car_type_id`),
  KEY `cars_fuel_type_id_foreign` (`fuel_type_id`),
  KEY `cars_city_id_foreign` (`city_id`),
  CONSTRAINT `cars_car_model_id_foreign` FOREIGN KEY (`car_model_id`) REFERENCES `car_models` (`id`) ON DELETE SET NULL,
  CONSTRAINT `cars_car_type_id_foreign` FOREIGN KEY (`car_type_id`) REFERENCES `car_types` (`id`) ON DELETE SET NULL,
  CONSTRAINT `cars_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE SET NULL,
  CONSTRAINT `cars_fuel_type_id_foreign` FOREIGN KEY (`fuel_type_id`) REFERENCES `fuel_types` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cars`
--

/*!40000 ALTER TABLE `cars` DISABLE KEYS */;
INSERT INTO `cars` VALUES (70,42,14,12,27,'Toyota Corolla LE 2016',2016,14900.00,84200,'Automatic','A dependable daily driver with strong resale value, excellent fuel economy, and the kind of low-cost ownership buyers consistently look for.','available','2026-04-12 23:14:23','2026-04-12 23:14:23'),(71,43,14,12,29,'Toyota Camry SE 2014',2014,16800.00,91800,'Automatic','A roomy midsize sedan with a smooth ride, strong reliability history, and broad buyer appeal for commuting and family use.','available','2026-04-12 23:14:23','2026-04-12 23:14:23'),(72,44,15,12,31,'Toyota RAV4 LE 2015',2015,18900.00,97200,'Automatic','One of the most searched compact SUVs thanks to its reliability, cargo space, and easy everyday practicality.','available','2026-04-12 23:14:23','2026-04-12 23:14:23'),(73,45,17,14,34,'Toyota Prius Two 2015',2015,13900.00,104500,'Automatic','A fuel-saving hybrid hatchback that stays popular with budget-conscious buyers who want proven efficiency and low running costs.','available','2026-04-12 23:14:23','2026-04-12 23:14:23'),(74,46,15,12,33,'Toyota Highlander XLE 2021',2021,32900.00,38200,'Automatic','A family-friendly three-row SUV with high buyer demand, modern safety features, and the space people want for longer trips.','available','2026-04-12 23:14:23','2026-04-12 23:14:23'),(75,47,15,12,32,'Ford Escape SE 2016',2016,12900.00,86700,'Automatic','A compact SUV that balances affordability with utility, making it an easy pick for first-time SUV buyers.','available','2026-04-12 23:14:23','2026-04-12 23:14:23'),(76,48,14,12,30,'Ford Fusion SE 2017',2017,11900.00,89300,'Automatic','A sharp-looking midsize sedan with broad appeal for buyers who want comfort, value, and strong road presence at a reasonable price.','available','2026-04-12 23:14:23','2026-04-12 23:14:23'),(77,49,15,12,28,'Ford Explorer XLT 2014',2014,17900.00,101300,'Automatic','A spacious SUV that remains attractive to large families and buyers who need room without stepping into luxury pricing.','available','2026-04-12 23:14:23','2026-04-12 23:14:23'),(78,51,16,12,29,'Ford F-150 XLT 2020',2020,34900.00,46200,'Automatic','America’s perennial favorite pickup, offering the capability and everyday usability that keep demand consistently high.','available','2026-04-12 23:14:23','2026-04-12 23:14:23'),(79,52,14,12,35,'Volkswagen Jetta SE 2017',2017,10900.00,88300,'Automatic','A compact sedan with a more European driving feel, popular with buyers looking for value beyond the usual mainstream picks.','available','2026-04-12 23:14:23','2026-04-12 23:14:23'),(80,53,14,12,31,'Volkswagen Passat R-Line 2018',2018,14900.00,73400,'Automatic','A roomy midsize sedan with a clean design and comfortable cabin, ideal for buyers comparing Camry and Accord alternatives.','available','2026-04-12 23:14:23','2026-04-12 23:14:23'),(81,54,15,12,33,'Volkswagen Tiguan S 2016',2016,15900.00,79200,'Automatic','A compact SUV with crossover practicality and styling that still attracts urban and family shoppers.','available','2026-04-12 23:14:23','2026-04-12 23:14:23'),(82,55,17,12,27,'Volkswagen Golf TSI 2017',2017,12900.00,82400,'Automatic','A practical hatchback with versatile space and a loyal following among buyers who want something compact but useful.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(83,56,15,12,30,'Volkswagen Atlas SEL 2021',2021,28900.00,40100,'Automatic','A large three-row SUV with standout interior room, making it especially appealing for family-focused buyers.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(84,57,14,12,32,'Lexus ES 350 2011',2011,15900.00,92800,'Automatic','A comfort-first luxury sedan that still commands strong interest from used-car shoppers who want refinement at a lower budget.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(85,58,15,12,34,'Lexus RX 350 2010',2010,17900.00,101700,'Automatic','A long-time favorite in the used luxury SUV market thanks to reliability, comfort, and broad family appeal.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(86,59,15,12,28,'Lexus NX 300 2020',2020,31900.00,37800,'Automatic','A highly desirable luxury crossover with strong styling, brand trust, and excellent day-to-day usability.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(87,58,15,12,29,'Lexus RX 350 Premium 2022',2022,46900.00,21200,'Automatic','A premium family SUV with excellent market demand, upscale comfort, and the low-risk appeal Lexus buyers expect.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(88,60,14,12,33,'BMW 328i Sport Line 2015',2015,16900.00,81200,'Automatic','A sporty entry-luxury sedan that stays attractive to buyers who want a premium badge and fun driving feel on a realistic budget.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(89,61,15,12,31,'BMW X3 xDrive28i 2014',2014,18900.00,88400,'Automatic','A luxury compact SUV that remains a sought-after option for buyers stepping up from mainstream crossovers.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(90,62,14,12,34,'BMW 528i Executive 2014',2014,14900.00,96200,'Automatic','A larger premium sedan that gives buyers executive-car comfort and presence without crossing into high monthly-payment territory.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(91,63,15,14,27,'BMW X5 xDrive40i 2021',2021,46900.00,33100,'Automatic','A premium SUV with strong buyer pull, upscale features, and the kind of curb appeal that keeps luxury inventory moving.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(92,64,14,12,32,'Mercedes-Benz C 300 2015',2015,18900.00,76900,'Automatic','A luxury sedan that continues to attract buyers looking for status, style, and a comfortable everyday ride under twenty thousand.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(93,65,14,12,30,'Mercedes-Benz CLA 250 2017',2017,19900.00,68200,'Automatic','A style-led compact luxury sedan that stays relevant with younger buyers who want premium branding at a lower entry point.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(94,66,14,12,34,'Mercedes-Benz E 350 2013',2013,15900.00,94100,'Automatic','A classic comfort-focused Mercedes that remains attractive to buyers who prioritize ride quality and premium cabin feel.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(95,64,14,12,36,'Mercedes-Benz C 300 4MATIC 2016',2016,19800.00,72800,'Automatic','A desirable all-wheel-drive luxury sedan for buyers who want a premium badge without stepping into brand-new pricing.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(96,67,15,12,28,'Mercedes-Benz GLC 300 2022',2022,42900.00,24400,'Automatic','A premium compact SUV with strong national demand, upscale comfort, and the kind of modern feel buyers expect at this price point.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(97,68,18,15,27,'Tesla Model 3 Long Range 2021',2021,28900.00,41300,'Automatic','A high-interest EV with a strong technology story, clean design, and broad demand among buyers moving into electric ownership.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(98,69,18,15,29,'Tesla Model Y Long Range 2022',2022,37900.00,29100,'Automatic','A highly searched electric crossover with daily practicality, current-market relevance, and the strong consumer pull Tesla still commands.','available','2026-04-12 23:14:24','2026-04-12 23:14:24'),(99,70,18,15,31,'Tesla Model S Dual Motor 2019',2019,44900.00,52300,'Automatic','A premium EV flagship that draws attention from buyers who want technology, speed, and status in one package.','available','2026-04-12 23:14:24','2026-04-12 23:14:24');
/*!40000 ALTER TABLE `cars` ENABLE KEYS */;

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `state_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cities_state_id_name_unique` (`state_id`,`name`),
  CONSTRAINT `cities_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cities`
--

/*!40000 ALTER TABLE `cities` DISABLE KEYS */;
INSERT INTO `cities` VALUES (27,18,'Los Angeles','2026-04-12 23:14:23','2026-04-12 23:14:23'),(28,18,'San Diego','2026-04-12 23:14:23','2026-04-12 23:14:23'),(29,19,'Dallas','2026-04-12 23:14:23','2026-04-12 23:14:23'),(30,19,'Houston','2026-04-12 23:14:23','2026-04-12 23:14:23'),(31,20,'Miami','2026-04-12 23:14:23','2026-04-12 23:14:23'),(32,20,'Orlando','2026-04-12 23:14:23','2026-04-12 23:14:23'),(33,21,'Atlanta','2026-04-12 23:14:23','2026-04-12 23:14:23'),(34,22,'Chicago','2026-04-12 23:14:23','2026-04-12 23:14:23'),(35,23,'Brooklyn','2026-04-12 23:14:23','2026-04-12 23:14:23'),(36,23,'New York City','2026-04-12 23:14:23','2026-04-12 23:14:23');
/*!40000 ALTER TABLE `cities` ENABLE KEYS */;

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `comments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `car_id` bigint(20) unsigned NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comments_user_id_foreign` (`user_id`),
  KEY `comments_car_id_foreign` (`car_id`),
  CONSTRAINT `comments_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE,
  CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comments`
--

/*!40000 ALTER TABLE `comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `comments` ENABLE KEYS */;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `favorites` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `car_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `favorites_user_id_car_id_unique` (`user_id`,`car_id`),
  KEY `favorites_car_id_foreign` (`car_id`),
  CONSTRAINT `favorites_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE,
  CONSTRAINT `favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorites`
--

/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;

--
-- Table structure for table `features`
--

DROP TABLE IF EXISTS `features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `features` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `features_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `features`
--

/*!40000 ALTER TABLE `features` DISABLE KEYS */;
INSERT INTO `features` VALUES (1,'a','2026-04-06 11:44:49','2026-04-06 11:44:49');
/*!40000 ALTER TABLE `features` ENABLE KEYS */;

--
-- Table structure for table `fuel_types`
--

DROP TABLE IF EXISTS `fuel_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fuel_types` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fuel_types_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fuel_types`
--

/*!40000 ALTER TABLE `fuel_types` DISABLE KEYS */;
INSERT INTO `fuel_types` VALUES (12,'Gasoline','2026-04-12 23:14:23','2026-04-12 23:14:23'),(13,'Diesel','2026-04-12 23:14:23','2026-04-12 23:14:23'),(14,'Hybrid','2026-04-12 23:14:23','2026-04-12 23:14:23'),(15,'Electric','2026-04-12 23:14:23','2026-04-12 23:14:23');
/*!40000 ALTER TABLE `fuel_types` ENABLE KEYS */;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;

--
-- Table structure for table `makers`
--

DROP TABLE IF EXISTS `makers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `makers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `makers_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `makers`
--

/*!40000 ALTER TABLE `makers` DISABLE KEYS */;
INSERT INTO `makers` VALUES (20,'Toyota','2026-04-12 23:14:23','2026-04-12 23:14:23'),(21,'Ford','2026-04-12 23:14:23','2026-04-12 23:14:23'),(22,'Volkswagen','2026-04-12 23:14:23','2026-04-12 23:14:23'),(23,'Lexus','2026-04-12 23:14:23','2026-04-12 23:14:23'),(24,'BMW','2026-04-12 23:14:23','2026-04-12 23:14:23'),(25,'Mercedes-Benz','2026-04-12 23:14:23','2026-04-12 23:14:23'),(26,'Tesla','2026-04-12 23:14:23','2026-04-12 23:14:23');
/*!40000 ALTER TABLE `makers` ENABLE KEYS */;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_04_05_000003_create_cars_table',2),(5,'2026_04_06_000004_normalize_car_inventory_schema',3),(6,'2026_04_06_000005_create_makers_table',3),(7,'2026_04_06_000006_create_car_types_table',3),(8,'2026_04_06_000007_create_fuel_types_table',3),(9,'2026_04_06_000008_create_states_table',3),(10,'2026_04_06_000009_create_cities_table',3),(11,'2026_04_06_000010_create_car_models_table',3),(12,'2026_04_06_000011_create_features_table',3),(13,'2026_04_06_000012_add_relationship_columns_to_cars_table',3),(14,'2026_04_06_000013_create_car_images_table',3),(15,'2026_04_06_000014_create_car_feature_table',3),(16,'2026_04_06_000015_migrate_existing_car_inventory_data',4),(17,'2026_04_06_000016_drop_legacy_car_columns_from_cars_table',4),(18,'2026_04_06_000017_optimize_car_images_primary_selection',5),(19,'2026_04_06_000018_add_username_and_is_admin_to_users_table',6),(20,'2026_04_06_000019_create_car_features_table',7),(21,'2026_04_06_000020_create_comments_table',8),(22,'2026_04_06_000021_create_favorites_table',8),(23,'2026_04_06_000022_add_availability_status_to_cars_table',9),(24,'2026_04_13_000023_create_visitor_logs_table',10);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('hsGMBKAGjojIUg46IOfzD1CTjviaoLfyfZrrBvA5',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRFpCY0NvOU45VHc2eFFJRTZ3VHpuQUUzZ25YZDBzY09kTTNkSzZrRyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi91c2VycyI7czo1OiJyb3V0ZSI7czoxNzoiYWRtaW4udXNlcnMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=',1775934241),('jAKTMZHYBFmbdHN8IBNwwIpVsQBqT4gV9RXPANm1',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoieUVTM053d1NHVm1ZUnhocmZZVU51WW1pRlJWMnNZOVhSTnhsMmhwUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1776028383),('JoWbtlt9hf3ngNmvD26Z8o1wgWuhzHOoR4tlJheO',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiVTZLYndaOWtkaHZSaGpiUkxKYW11ZkxyZ1lVeEJXTzRDYkJSb3N1TiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1775849364),('NKznCh0riNN4jtzNCdO1ZeJC7AeTz4D7uigRloSI',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoieW1wM3N2Snl2ZE05SUxGbFpsS1J0UEJXYmJ0MjlhakJIM0M3NXdFNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hYm91dCI7czo1OiJyb3V0ZSI7czo1OiJhYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1776035187),('sVCCYVYaq4liOjKylWBjy5tscVNGXCViTLuYC17G',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUVo4NzNxMTVjOE14NG94ZjNNUXVtdnF5b091T1JtZ1AzU1c3R0RoQyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jYXJzLzIzIjtzOjU6InJvdXRlIjtzOjk6ImNhcnMuc2hvdyI7fX0=',1775513773),('vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m',NULL,'127.0.0.1','Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Mobile Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoicG5USkV3YWVKYTRsU0pPSndnODN5UmU4WEFnaTY5SHBNak5NdXlhdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1776088047),('WJ9cNpE0b4NVfKyxtdzvSN9KkTBQWKRUkSzyMmjM',4,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUmtqd0VieW5nRGlJY1VZYjM2T0JjUW81TXllT1JoWlhKRmdUTVlLYiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDt9',1776039550),('ZtgMNCmbqAVSqDJVAycGqTc89Th7gyDSPqG1RqnM',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiRE45N3cxOTRaWGFlTWxDRFA1blZnZmN4a2Zmd2IwWldZWEtYTmxXNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9mb3Jnb3QtcGFzc3dvcmQiO3M6NToicm91dGUiO3M6MTY6InBhc3N3b3JkLnJlcXVlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1775590792);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;

--
-- Table structure for table `states`
--

DROP TABLE IF EXISTS `states`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `states` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `states_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `states`
--

/*!40000 ALTER TABLE `states` DISABLE KEYS */;
INSERT INTO `states` VALUES (18,'California','2026-04-12 23:14:23','2026-04-12 23:14:23'),(19,'Texas','2026-04-12 23:14:23','2026-04-12 23:14:23'),(20,'Florida','2026-04-12 23:14:23','2026-04-12 23:14:23'),(21,'Georgia','2026-04-12 23:14:23','2026-04-12 23:14:23'),(22,'Illinois','2026-04-12 23:14:23','2026-04-12 23:14:23'),(23,'New York','2026-04-12 23:14:23','2026-04-12 23:14:23');
/*!40000 ALTER TABLE `states` ENABLE KEYS */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'AutoSphere Admin','admin','admin@autosphere.test',NULL,'$2y$12$z2Y7c1rKIyNgPAnYEkOObOLv7wixJ05tSyWvaIxmO6F9vHcws/u..',1,'B5mpWUuVQuW2oa00KJtXTlxyctEmCMKSiDoryoZLlmuCg58aaPpJs1RsVISL','2026-04-06 11:42:32','2026-04-12 23:14:23'),(2,'JOVIS',NULL,'joj573466@gmail.com',NULL,'$2y$12$0FF/o93CCI6bwd1/4HMZzuRlb7OMRmd//fkgXU2idqfhyPqOKQ2kS',0,'C021V5pqoE0fZEYRxYuO7xqIA5weNStW8GglviG434p75Z9u9duc6onj52oo','2026-04-06 12:14:04','2026-04-06 12:14:04'),(3,'jooo',NULL,'swifthaulogistics@gmail.com',NULL,'$2y$12$wJcgovzWptOieYDnGe.VeOWtUtLz9wtzmDLOdunMz.Gb53G.GkyWG',0,NULL,'2026-04-12 22:56:06','2026-04-12 22:56:06'),(4,'samm',NULL,'exlogistics6@gmail.com',NULL,'$2y$12$vGc6z7OQ8EOazt621zDejOlA6cqQUGlzlftIMutTsDmu/PT/fraRK',0,NULL,'2026-04-12 23:12:32','2026-04-12 23:12:32');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;

--
-- Table structure for table `visitor_logs`
--

DROP TABLE IF EXISTS `visitor_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `visitor_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `method` varchar(10) NOT NULL,
  `path` varchar(255) NOT NULL,
  `full_url` text NOT NULL,
  `referer` text DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `visited_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `visitor_logs_user_id_foreign` (`user_id`),
  KEY `visitor_logs_visited_at_index` (`visited_at`),
  CONSTRAINT `visitor_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `visitor_logs`
--

/*!40000 ALTER TABLE `visitor_logs` DISABLE KEYS */;
INSERT INTO `visitor_logs` VALUES (1,NULL,'127.0.0.1','GET','/about','http://127.0.0.1:8000/about','http://127.0.0.1:8000/services','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','xXuFs94QQn1XyAtLLInhj6jrJlusqZiqDmYGX0Xr','2026-04-12 22:18:40','2026-04-12 22:18:40','2026-04-12 22:18:40'),(2,NULL,'127.0.0.1','GET','/about','http://127.0.0.1:8000/about','http://127.0.0.1:8000/about','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','xXuFs94QQn1XyAtLLInhj6jrJlusqZiqDmYGX0Xr','2026-04-12 22:18:42','2026-04-12 22:18:42','2026-04-12 22:18:42'),(3,NULL,'127.0.0.1','GET','/login','http://127.0.0.1:8000/login','http://127.0.0.1:8000/about','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','xXuFs94QQn1XyAtLLInhj6jrJlusqZiqDmYGX0Xr','2026-04-12 22:18:45','2026-04-12 22:18:45','2026-04-12 22:18:45'),(4,1,'127.0.0.1','GET','/admin/cars','http://127.0.0.1:8000/admin/cars','http://127.0.0.1:8000/login','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','ZiNL9MhF1AZsneV352Cxf6DknUxv86TJUonw3M3r','2026-04-12 22:19:01','2026-04-12 22:19:01','2026-04-12 22:19:01'),(5,1,'127.0.0.1','GET','/admin/visitor-logs','http://127.0.0.1:8000/admin/visitor-logs','http://127.0.0.1:8000/admin/cars','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','ZiNL9MhF1AZsneV352Cxf6DknUxv86TJUonw3M3r','2026-04-12 22:19:04','2026-04-12 22:19:04','2026-04-12 22:19:04'),(6,1,'127.0.0.1','GET','/admin/cars/create','http://127.0.0.1:8000/admin/cars/create','http://127.0.0.1:8000/admin/visitor-logs','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','ZiNL9MhF1AZsneV352Cxf6DknUxv86TJUonw3M3r','2026-04-12 22:19:42','2026-04-12 22:19:42','2026-04-12 22:19:42'),(7,1,'127.0.0.1','GET','/','http://127.0.0.1:8000','http://127.0.0.1:8000/admin/cars/create','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','ZiNL9MhF1AZsneV352Cxf6DknUxv86TJUonw3M3r','2026-04-12 22:24:10','2026-04-12 22:24:10','2026-04-12 22:24:10'),(8,1,'127.0.0.1','GET','/cars/24','http://127.0.0.1:8000/cars/24','http://127.0.0.1:8000/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','ZiNL9MhF1AZsneV352Cxf6DknUxv86TJUonw3M3r','2026-04-12 22:25:15','2026-04-12 22:25:15','2026-04-12 22:25:15'),(9,1,'127.0.0.1','GET','/contact','http://127.0.0.1:8000/contact','http://127.0.0.1:8000/cars/24','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','ZiNL9MhF1AZsneV352Cxf6DknUxv86TJUonw3M3r','2026-04-12 22:47:06','2026-04-12 22:47:06','2026-04-12 22:47:06'),(10,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000','http://127.0.0.1:8000/contact','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','5ZpmvWBXsa8Z7MPysb1xwiASHhgZNSrxNnf19vzQ','2026-04-12 22:54:56','2026-04-12 22:54:56','2026-04-12 22:54:56'),(11,NULL,'127.0.0.1','GET','/login','http://127.0.0.1:8000/login','http://127.0.0.1:8000/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','5ZpmvWBXsa8Z7MPysb1xwiASHhgZNSrxNnf19vzQ','2026-04-12 22:55:03','2026-04-12 22:55:03','2026-04-12 22:55:03'),(12,NULL,'127.0.0.1','GET','/register','http://127.0.0.1:8000/register','http://127.0.0.1:8000/login','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','5ZpmvWBXsa8Z7MPysb1xwiASHhgZNSrxNnf19vzQ','2026-04-12 22:55:07','2026-04-12 22:55:07','2026-04-12 22:55:07'),(13,NULL,'127.0.0.1','GET','/register','http://127.0.0.1:8000/register','http://127.0.0.1:8000/register','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','5ZpmvWBXsa8Z7MPysb1xwiASHhgZNSrxNnf19vzQ','2026-04-12 22:55:52','2026-04-12 22:55:52','2026-04-12 22:55:52'),(14,3,'127.0.0.1','GET','/','http://127.0.0.1:8000','http://127.0.0.1:8000/register','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','qOXcX69lHnIEUWBUto0QYtFI8vQSWtFf1l5rLPpI','2026-04-12 22:56:07','2026-04-12 22:56:07','2026-04-12 22:56:07'),(15,3,'127.0.0.1','GET','/contact','http://127.0.0.1:8000/contact','http://127.0.0.1:8000/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','qOXcX69lHnIEUWBUto0QYtFI8vQSWtFf1l5rLPpI','2026-04-12 23:01:41','2026-04-12 23:01:41','2026-04-12 23:01:41'),(16,3,'127.0.0.1','GET','/contact','http://127.0.0.1:8000/contact','http://127.0.0.1:8000/contact','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','qOXcX69lHnIEUWBUto0QYtFI8vQSWtFf1l5rLPpI','2026-04-12 23:02:03','2026-04-12 23:02:03','2026-04-12 23:02:03'),(17,3,'127.0.0.1','GET','/contact','http://127.0.0.1:8000/contact','http://127.0.0.1:8000/contact','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','qOXcX69lHnIEUWBUto0QYtFI8vQSWtFf1l5rLPpI','2026-04-12 23:03:59','2026-04-12 23:03:59','2026-04-12 23:03:59'),(18,3,'127.0.0.1','GET','/contact','http://127.0.0.1:8000/contact','http://127.0.0.1:8000/contact','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','qOXcX69lHnIEUWBUto0QYtFI8vQSWtFf1l5rLPpI','2026-04-12 23:08:18','2026-04-12 23:08:18','2026-04-12 23:08:18'),(19,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000','http://127.0.0.1:8000/contact','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','kSWPhZRRI6Dj9rGxxTDTpefcMkj3MX6XCj3O2sqs','2026-04-12 23:11:09','2026-04-12 23:11:09','2026-04-12 23:11:09'),(20,NULL,'127.0.0.1','GET','/login','http://127.0.0.1:8000/login','http://127.0.0.1:8000/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','kSWPhZRRI6Dj9rGxxTDTpefcMkj3MX6XCj3O2sqs','2026-04-12 23:11:14','2026-04-12 23:11:14','2026-04-12 23:11:14'),(21,NULL,'127.0.0.1','GET','/register','http://127.0.0.1:8000/register','http://127.0.0.1:8000/login','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','kSWPhZRRI6Dj9rGxxTDTpefcMkj3MX6XCj3O2sqs','2026-04-12 23:11:22','2026-04-12 23:11:22','2026-04-12 23:11:22'),(22,NULL,'127.0.0.1','GET','/register','http://127.0.0.1:8000/register','http://127.0.0.1:8000/register','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','kSWPhZRRI6Dj9rGxxTDTpefcMkj3MX6XCj3O2sqs','2026-04-12 23:11:39','2026-04-12 23:11:39','2026-04-12 23:11:39'),(23,4,'127.0.0.1','GET','/','http://127.0.0.1:8000','http://127.0.0.1:8000/register','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','WJ9cNpE0b4NVfKyxtdzvSN9KkTBQWKRUkSzyMmjM','2026-04-12 23:12:33','2026-04-12 23:12:33','2026-04-12 23:12:33'),(24,4,'127.0.0.1','GET','/','http://127.0.0.1:8000','http://127.0.0.1:8000/register','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','WJ9cNpE0b4NVfKyxtdzvSN9KkTBQWKRUkSzyMmjM','2026-04-12 23:16:22','2026-04-12 23:16:22','2026-04-12 23:16:22'),(25,4,'127.0.0.1','GET','/','http://127.0.0.1:8000','http://127.0.0.1:8000/register','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','WJ9cNpE0b4NVfKyxtdzvSN9KkTBQWKRUkSzyMmjM','2026-04-12 23:19:10','2026-04-12 23:19:10','2026-04-12 23:19:10'),(26,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000','http://127.0.0.1:8000/register','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m','2026-04-13 12:38:54','2026-04-13 12:38:54','2026-04-13 12:38:54'),(27,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000/?page=2','http://127.0.0.1:8000/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m','2026-04-13 12:40:09','2026-04-13 12:40:09','2026-04-13 12:40:09'),(28,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000/?location=&maker=Toyota&max_price=&min_price=','http://127.0.0.1:8000/?page=2','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m','2026-04-13 12:40:53','2026-04-13 12:40:53','2026-04-13 12:40:53'),(29,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000/?location=&maker=Toyota&max_price=&min_price=','http://127.0.0.1:8000/?page=2','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m','2026-04-13 12:42:43','2026-04-13 12:42:43','2026-04-13 12:42:43'),(30,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000/?location=&maker=Toyota&max_price=&min_price=','http://127.0.0.1:8000/?page=2','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m','2026-04-13 12:43:02','2026-04-13 12:43:02','2026-04-13 12:43:02'),(31,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000/?location=&maker=Toyota&max_price=&min_price=','http://127.0.0.1:8000/?page=2','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m','2026-04-13 12:43:54','2026-04-13 12:43:54','2026-04-13 12:43:54'),(32,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000/?location=&maker=Toyota&max_price=&min_price=','http://127.0.0.1:8000/?page=2','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m','2026-04-13 12:44:33','2026-04-13 12:44:33','2026-04-13 12:44:33'),(33,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000/?location=&maker=Toyota&max_price=&min_price=','http://127.0.0.1:8000/?page=2','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m','2026-04-13 12:45:12','2026-04-13 12:45:12','2026-04-13 12:45:12'),(34,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000/?location=&maker=Toyota&max_price=&min_price=','http://127.0.0.1:8000/?page=2','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m','2026-04-13 12:45:32','2026-04-13 12:45:32','2026-04-13 12:45:32'),(35,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000/?location=&maker=Toyota&max_price=&min_price=','http://127.0.0.1:8000/?page=2','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m','2026-04-13 12:45:50','2026-04-13 12:45:50','2026-04-13 12:45:50'),(36,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000','http://127.0.0.1:8000/?maker=Toyota&location=&min_price=&max_price=','Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Mobile Safari/537.36','vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m','2026-04-13 12:46:11','2026-04-13 12:46:11','2026-04-13 12:46:11'),(37,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000','http://127.0.0.1:8000/?maker=Toyota&location=&min_price=&max_price=','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m','2026-04-13 12:46:34','2026-04-13 12:46:34','2026-04-13 12:46:34'),(38,NULL,'127.0.0.1','GET','/','http://127.0.0.1:8000','http://127.0.0.1:8000/?maker=Toyota&location=&min_price=&max_price=','Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Mobile Safari/537.36','vGEBB8ssHNkaydAD3T6QGy1n8FdVUu99IUO2LW6m','2026-04-13 12:47:27','2026-04-13 12:47:27','2026-04-13 12:47:27');
/*!40000 ALTER TABLE `visitor_logs` ENABLE KEYS */;

--
-- Dumping routines for database 'autosphere'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-13 14:49:39
