/*!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.8-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: hotel_db
-- ------------------------------------------------------
-- Server version	10.11.8-MariaDB-0ubuntu0.24.04.1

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
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action_type` varchar(50) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES
(1,NULL,'page_view','Vizualizare Pagina Principala','127.0.0.1','2026-01-07 14:16:25'),
(2,NULL,'page_view','Vizualizare Pagina Principala','127.0.0.1','2026-01-07 14:17:17'),
(3,NULL,'page_view','Vizualizare Pagina Principala','127.0.0.1','2026-01-07 14:24:41'),
(4,3,'login_success','Utilizatorul Chirilov.narcis@yahoo.ro s-a logat.','127.0.0.1','2026-01-07 14:40:43'),
(5,3,'logout','User ID 3 s-a delogat.','127.0.0.1','2026-01-07 14:57:46'),
(6,NULL,'login_failed','Încercare eșuată pentru: admin@hotel.ro','127.0.0.1','2026-01-07 15:04:35'),
(7,NULL,'contact_message','Mesaj nou de la Chirilov.narcis@yahoo.ro','127.0.0.1','2026-01-07 15:07:52'),
(8,NULL,'login_failed','Încercare eșuată pentru: Chirilov.narcis@yahoo.ro','127.0.0.1','2026-01-08 15:56:09'),
(9,3,'login_success','Utilizatorul Chirilov.narcis@yahoo.ro s-a logat.','127.0.0.1','2026-01-08 15:56:22'),
(10,3,'new_booking','Rezervare ID cameră: 1, User ID: 3','127.0.0.1','2026-01-08 15:58:00'),
(11,3,'new_booking','Rezervare ID cameră: 1, User ID: 3','127.0.0.1','2026-01-08 16:03:25'),
(12,3,'password_change_fail','Parolă actuală greșită','127.0.0.1','2026-01-08 16:08:14'),
(13,3,'password_change_success','Parola a fost schimbată','127.0.0.1','2026-01-08 16:08:26'),
(14,3,'logout','User ID 3 s-a delogat.','127.0.0.1','2026-01-08 16:08:30'),
(15,NULL,'login_failed','Încercare eșuată pentru: Chirilov.narcis@yahoo.ro','127.0.0.1','2026-01-08 16:08:34'),
(16,3,'login_success','Utilizatorul Chirilov.narcis@yahoo.ro s-a logat.','127.0.0.1','2026-01-08 16:08:39'),
(17,3,'new_booking','Rezervare ID cameră: 1, User ID: 3','127.0.0.1','2026-01-08 16:19:50'),
(18,3,'logout','User ID 3 s-a delogat.','127.0.0.1','2026-01-08 16:35:19'),
(19,3,'login_success','Utilizatorul Chirilov.narcis@yahoo.ro s-a logat.','127.0.0.1','2026-01-08 16:35:22'),
(20,3,'booking_update','Staff Chirilov Narcis a schimbat statusul rez. #1 in confirmed','127.0.0.1','2026-01-08 16:57:35'),
(21,3,'booking_update','Staff Chirilov Narcis a schimbat statusul rez. #1 in completed','127.0.0.1','2026-01-08 16:57:48'),
(22,3,'login_success','Utilizatorul Chirilov.narcis@yahoo.ro s-a logat.','127.0.0.1','2026-01-09 11:05:58'),
(23,3,'logout','User ID 3 s-a delogat.','127.0.0.1','2026-01-09 11:12:07'),
(24,1,'login_success','Utilizatorul admin@hotel.ro s-a logat.','127.0.0.1','2026-01-09 11:12:12'),
(25,1,'user_role_change','Admin Administrator a schimbat rolul userului #3 in client','127.0.0.1','2026-01-09 11:18:04'),
(26,3,'login_success','Utilizatorul Chirilov.narcis@yahoo.ro s-a logat.','127.0.0.1','2026-01-09 11:18:10'),
(27,1,'user_role_change','Admin Administrator a schimbat rolul userului #3 in staff','127.0.0.1','2026-01-09 11:18:14'),
(28,1,'user_role_change','Admin Administrator a schimbat rolul userului #3 in admin','127.0.0.1','2026-01-09 11:20:58'),
(29,1,'user_role_change','Admin Administrator a schimbat rolul userului #3 in client','127.0.0.1','2026-01-09 11:23:45'),
(30,1,'room_update','Actualizare camera ID 1','127.0.0.1','2026-01-09 11:27:28'),
(31,1,'room_update','Actualizare camera ID 1','127.0.0.1','2026-01-09 11:28:13'),
(32,1,'room_create','Admin a adaugat camera 102','127.0.0.1','2026-01-09 11:35:54'),
(33,1,'room_delete','Admin a sters camera ID 4','127.0.0.1','2026-01-09 11:41:44'),
(34,1,'room_create','Admin a adaugat camera 102','127.0.0.1','2026-01-09 11:43:00'),
(35,1,'room_delete','Admin a sters camera ID 5','127.0.0.1','2026-01-09 11:43:05'),
(36,1,'logout','User ID 1 s-a delogat.','127.0.0.1','2026-01-09 11:43:38'),
(37,1,'login_success','Utilizatorul admin@hotel.ro s-a logat.','127.0.0.1','2026-01-09 11:43:42'),
(38,1,'message_delete','Mesaj #1 sters de Administrator','127.0.0.1','2026-01-09 11:48:04'),
(39,3,'new_booking','Rezervare ID cameră: 2, User ID: 3','127.0.0.1','2026-01-09 12:02:36'),
(40,3,'new_booking','Rezervare ID cameră: 3, User ID: 3','127.0.0.1','2026-01-09 12:02:48'),
(41,1,'new_booking','Rezervare ID cameră: 2, User ID: 1','127.0.0.1','2026-01-09 12:03:11'),
(42,1,'login_success','Utilizatorul admin@hotel.ro s-a logat.','127.0.0.1','2026-01-09 13:31:58'),
(43,1,'login_success','Utilizatorul admin@hotel.ro s-a logat.','127.0.0.1','2026-01-09 15:04:05'),
(44,1,'room_create','Admin a adaugat camera 102','127.0.0.1','2026-01-09 15:04:23'),
(45,1,'contact_message','Mesaj nou de la Chirilov.narcis@yahoo.ro','127.0.0.1','2026-01-09 15:10:15'),
(46,1,'user_delete','Admin Administrator a sters userul #2','127.0.0.1','2026-01-09 15:12:15'),
(47,1,'booking_update','Staff Administrator a schimbat statusul rez. #4 in cancelled','127.0.0.1','2026-01-09 15:12:40'),
(48,1,'logout','User ID 1 s-a delogat.','127.0.0.1','2026-01-09 15:12:59'),
(49,NULL,'login_failed','Încercare eșuată pentru: client@hotel.ro','127.0.0.1','2026-01-09 15:13:14'),
(50,3,'login_success','Utilizatorul Chirilov.narcis@yahoo.ro s-a logat.','127.0.0.1','2026-01-09 15:13:18'),
(51,3,'logout','User ID 3 s-a delogat.','127.0.0.1','2026-01-09 15:13:24'),
(52,4,'login_success','Utilizatorul asd@asd.ro s-a logat.','127.0.0.1','2026-01-09 15:13:43'),
(53,1,'login_success','Utilizatorul admin@hotel.ro s-a logat.','127.0.0.1','2026-01-10 10:20:17'),
(54,1,'room_create','Admin a adaugat camera 123','127.0.0.1','2026-01-10 10:20:28'),
(55,1,'room_delete','Admin a sters camera ID 7','127.0.0.1','2026-01-10 10:28:53'),
(56,1,'user_role_change','Admin Administrator a schimbat rolul userului #3 in staff','127.0.0.1','2026-01-10 10:29:51'),
(57,3,'login_success','Utilizatorul Chirilov.narcis@yahoo.ro s-a logat.','127.0.0.1','2026-01-10 10:30:02'),
(58,1,'login_success','Utilizatorul admin@hotel.ro s-a logat.','127.0.0.1','2026-01-10 12:30:15'),
(59,1,'password_change_success','Parola a fost schimbată','127.0.0.1','2026-01-10 12:30:45'),
(60,5,'login_success','Utilizatorul staff@hotel.ro s-a logat.','127.0.0.1','2026-01-10 12:31:56'),
(61,1,'user_role_change','Admin Administrator a schimbat rolul userului #5 in staff','127.0.0.1','2026-01-10 12:32:05'),
(62,5,'logout','User ID 5 s-a delogat.','127.0.0.1','2026-01-10 12:33:04'),
(63,6,'login_success','Utilizatorul client@hotel.ro s-a logat.','127.0.0.1','2026-01-10 12:33:51'),
(64,1,'logout','User ID 1 s-a delogat.','127.0.0.1','2026-01-10 12:35:57'),
(65,3,'login_success','Utilizatorul Chirilov.narcis@yahoo.ro s-a logat.','127.0.0.1','2026-01-10 12:35:59'),
(66,3,'password_change_success','Parola a fost schimbată','127.0.0.1','2026-01-10 12:36:09');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled','completed') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_booking_user` (`user_id`),
  KEY `fk_booking_room` (`room_id`),
  CONSTRAINT `fk_booking_room` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_booking_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES
(1,3,1,'2026-01-14','2026-01-29',3750.00,'completed','2026-01-08 16:19:50'),
(2,3,2,'2026-01-10','2026-01-11',450.00,'pending','2026-01-09 12:02:36'),
(3,3,3,'2026-01-09','2026-01-10',850.00,'pending','2026-01-09 12:02:48'),
(4,1,2,'2026-01-13','2026-01-14',450.00,'cancelled','2026-01-09 12:03:11');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES
(2,'fasdf','Chirilov.narcis@yahoo.ro','sdfsdaf','asdfasdfas','2026-01-09 15:10:15');
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rooms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `room_number` varchar(10) NOT NULL,
  `type` enum('single','double','suite') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--

LOCK TABLES `rooms` WRITE;
/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
INSERT INTO `rooms` VALUES
(1,'101','single',260.00,'Cameră single confortabilă, ideală pentru călătorii de afaceri. Include Wi-Fi și mic dejun.','camera-single.jpg',1),
(2,'202','double',450.00,'Cameră dublă spațioasă cu vedere la oraș. Pat matrimonial și minibar inclus.','camera-double.jpg',1),
(3,'305','suite',850.00,'Apartament de lux cu jacuzzi și terasă privată. Servicii VIP incluse.','camera-suite.jpg',1),
(6,'102','double',1233.00,'fsdafsda','room_6960fcd7119de.jpg',1);
/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','client') NOT NULL DEFAULT 'client',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Administrator','admin@hotel.ro','$2y$10$1xW7K0iKyxBrRNsU9f5B/.pHwIawgTu99sheaVBB9hcjlP4910znW','admin','2026-01-07 14:14:59'),
(3,'Chirilov Narcis','Chirilov.narcis@yahoo.ro','$2y$10$ev6Qnw96gECF4KdV4JW64eUwbTlKeWRNH/teD.fS4vWR5awhkmzU6','staff','2026-01-07 14:39:47'),
(4,'asdf','asd@asd.ro','$2y$10$5NOveWw6sJinXvmYkl7CfuTPG8iMZj1AwdpBHXu6Q/aabiu9ZpBai','client','2026-01-09 15:13:40'),
(5,'Staff','staff@hotel.ro','$2y$10$ipxwbeq5odE7eEicBpys9.iwB0ezS/3iuur5bU4c/TWwkZ5ilz6.C','staff','2026-01-10 12:31:54'),
(6,'client','client@hotel.ro','$2y$10$Bwo1X/mUgKNzbQaQlgDWt.xnmedBGXhFzIyX/R43k9BH4bT.4O/.W','client','2026-01-10 12:33:42');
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

-- Dump completed on 2026-01-10 12:37:54
