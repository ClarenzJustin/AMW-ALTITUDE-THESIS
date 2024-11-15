-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 15, 2024 at 09:25 PM
-- Server version: 8.0.31
-- PHP Version: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `altitude`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE IF NOT EXISTS `appointments` (
  `Appointment_ID` int NOT NULL AUTO_INCREMENT,
  `Job_Order` int DEFAULT NULL,
  `Date` date NOT NULL,
  `Time` time NOT NULL,
  `Car_ID` int NOT NULL,
  `Type` varchar(150) NOT NULL,
  `Service_ID` int NOT NULL,
  `Location` varchar(255) DEFAULT NULL,
  `Status` varchar(20) NOT NULL,
  `Estimated_Date` date DEFAULT NULL,
  `Release_Date` date DEFAULT NULL,
  PRIMARY KEY (`Appointment_ID`),
  UNIQUE KEY `Job_Order` (`Job_Order`),
  KEY `appointment_owner` (`Car_ID`),
  KEY `appointment_service` (`Service_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`Appointment_ID`, `Job_Order`, `Date`, `Time`, `Car_ID`, `Type`, `Service_ID`, `Location`, `Status`, `Estimated_Date`, `Release_Date`) VALUES
(4, 119, '2024-11-13', '13:00:00', 4, 'ShopService', 1, 'Shop', 'Done', '2024-12-05', NULL),
(11, NULL, '2024-11-16', '14:30:00', 8, 'ShopService', 1, 'Shop', 'Pending', '2024-11-19', NULL),
(23, NULL, '2024-11-18', '10:00:00', 11, 'HomeService', 1, 'Bakakeng Sur Eaglecrest Phase 1', 'Pending', '2024-11-19', NULL),
(45, NULL, '2024-11-15', '15:00:00', 4, 'Home Service', 1, 'Youngland Camp 7 Baguio City', 'Pending', '2024-11-21', NULL);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointment_car` FOREIGN KEY (`Car_ID`) REFERENCES `car_information` (`Car_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `appointment_service` FOREIGN KEY (`Service_ID`) REFERENCES `car_services` (`Service_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
