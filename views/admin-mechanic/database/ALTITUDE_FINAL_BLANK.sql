-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 12, 2024 at 05:39 PM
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
-- Table structure for table `accounts`
--

DROP TABLE IF EXISTS `accounts`;
CREATE TABLE IF NOT EXISTS `accounts` (
  `Acc_ID` int NOT NULL AUTO_INCREMENT,
  `Username` varchar(16) NOT NULL,
  `Password` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Status` varchar(20) NOT NULL,
  `Acc_Type` varchar(20) NOT NULL,
  PRIMARY KEY (`Acc_ID`),
  UNIQUE KEY `Username` (`Username`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`Acc_ID`, `Username`, `Password`, `Status`, `Acc_Type`) VALUES
(1, 'amw_admin', '$2y$10$TOm4tWGyfIY5kiIgmSjgvO95Vo1Yte55DlvsuKW76zUAOxfiid.p.', 'Offline', 'Admin');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE IF NOT EXISTS `appointments` (
  `Appointment_ID` int NOT NULL AUTO_INCREMENT,
  `Date` date NOT NULL,
  `Time` time NOT NULL,
  `Mech_ID` int DEFAULT NULL,
  `Car_ID` int NOT NULL,
  `Type` varchar(150) NOT NULL,
  `Service_ID` int NOT NULL,
  `Location` varchar(255) DEFAULT NULL,
  `Status` varchar(20) NOT NULL,
  `Feedback` varchar(250) DEFAULT NULL,
  `Estimated_Date` date DEFAULT NULL,
  PRIMARY KEY (`Appointment_ID`),
  KEY `appointment_mech` (`Mech_ID`),
  KEY `appointment_owner` (`Car_ID`),
  KEY `appointment_service` (`Service_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointment_logs`
--

DROP TABLE IF EXISTS `appointment_logs`;
CREATE TABLE IF NOT EXISTS `appointment_logs` (
  `Log_ID` int NOT NULL,
  `Plate_Num` varchar(255) NOT NULL,
  `Car_Info` varchar(255) NOT NULL,
  `Vehicle_Owner` varchar(255) NOT NULL,
  `Service` varchar(255) NOT NULL,
  `Mechanic` varchar(255) NOT NULL,
  `Date` varchar(255) NOT NULL,
  `Feedback` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`Log_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `car_information`
--

DROP TABLE IF EXISTS `car_information`;
CREATE TABLE IF NOT EXISTS `car_information` (
  `Car_ID` int NOT NULL AUTO_INCREMENT,
  `CarOwner_ID` int NOT NULL,
  `Brand` varchar(150) NOT NULL,
  `Model` varchar(150) NOT NULL,
  `Year` year NOT NULL,
  `Plate_Num` varchar(10) NOT NULL,
  `Fuel_Type` varchar(15) NOT NULL,
  PRIMARY KEY (`Car_ID`),
  KEY `car_carowner` (`CarOwner_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `car_owner_credentials`
--

DROP TABLE IF EXISTS `car_owner_credentials`;
CREATE TABLE IF NOT EXISTS `car_owner_credentials` (
  `CarOwner_ID` int NOT NULL AUTO_INCREMENT,
  `Acc_ID` int NOT NULL,
  `F_Name` varchar(150) NOT NULL,
  `L_Name` varchar(150) NOT NULL,
  `Phone_Number` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Address` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`CarOwner_ID`),
  UNIQUE KEY `Phone_Number` (`Phone_Number`),
  KEY `owner_acc` (`Acc_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `car_services`
--

DROP TABLE IF EXISTS `car_services`;
CREATE TABLE IF NOT EXISTS `car_services` (
  `Service_ID` int NOT NULL AUTO_INCREMENT,
  `Service_Desc` varchar(150) NOT NULL,
  `Service_Fee` float NOT NULL,
  `Home_Service` tinyint(1) NOT NULL,
  `Service_Icon` mediumblob,
  `Status` tinyint(1) NOT NULL,
  PRIMARY KEY (`Service_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `estimates`
--

DROP TABLE IF EXISTS `estimates`;
CREATE TABLE IF NOT EXISTS `estimates` (
  `Estimate_ID` int NOT NULL AUTO_INCREMENT,
  `CarOwner_ID` int NOT NULL,
  `Brand_Model` varchar(250) DEFAULT NULL,
  `Description` varchar(250) DEFAULT NULL,
  `Status` varchar(10) NOT NULL,
  `Image` mediumblob NOT NULL,
  `Pdf` mediumblob,
  PRIMARY KEY (`Estimate_ID`),
  KEY `fk_car_owner` (`CarOwner_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mechanic_credentials`
--

DROP TABLE IF EXISTS `mechanic_credentials`;
CREATE TABLE IF NOT EXISTS `mechanic_credentials` (
  `Mech_ID` int NOT NULL AUTO_INCREMENT,
  `Acc_ID` int NOT NULL,
  `F_Name` varchar(150) NOT NULL,
  `L_Name` varchar(150) NOT NULL,
  `Phone_Number` varchar(10) NOT NULL,
  `Status` varchar(20) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `Specialty` varchar(25) NOT NULL,
  PRIMARY KEY (`Mech_ID`),
  UNIQUE KEY `Phone_Number` (`Phone_Number`),
  KEY `mech_acc` (`Acc_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointment_car` FOREIGN KEY (`Car_ID`) REFERENCES `car_information` (`Car_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `appointment_mech` FOREIGN KEY (`Mech_ID`) REFERENCES `mechanic_credentials` (`Mech_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `appointment_service` FOREIGN KEY (`Service_ID`) REFERENCES `car_services` (`Service_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `car_information`
--
ALTER TABLE `car_information`
  ADD CONSTRAINT `car_carowner` FOREIGN KEY (`CarOwner_ID`) REFERENCES `car_owner_credentials` (`CarOwner_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `car_owner_credentials`
--
ALTER TABLE `car_owner_credentials`
  ADD CONSTRAINT `owner_acc` FOREIGN KEY (`Acc_ID`) REFERENCES `accounts` (`Acc_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `mechanic_credentials`
--
ALTER TABLE `mechanic_credentials`
  ADD CONSTRAINT `mech_acc` FOREIGN KEY (`Acc_ID`) REFERENCES `accounts` (`Acc_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
