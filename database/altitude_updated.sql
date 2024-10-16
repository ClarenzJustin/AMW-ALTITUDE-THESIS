-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 16, 2024 at 09:48 AM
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
  `Forgot_Pass` int NOT NULL,
  `Status` varchar(20) NOT NULL,
  `Acc_Type` varchar(20) NOT NULL,
  PRIMARY KEY (`Acc_ID`),
  UNIQUE KEY `Username` (`Username`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`Acc_ID`, `Username`, `Password`, `Forgot_Pass`, `Status`, `Acc_Type`) VALUES
(7, 'AA', '$2y$10$/Gqf55N39lpHr8fJ43oZRuLUx/S.K6bQd9PT3d82nanK6Afn.eiZO', 0, 'Offline', 'Mechanic'),
(27, 'amw_admin', '$2y$10$TOm4tWGyfIY5kiIgmSjgvO95Vo1Yte55DlvsuKW76zUAOxfiid.p.', 0, 'Offline', 'Admin'),
(29, 'sample', '$2y$10$W5LZ2PEbzmZ34oTFogvjOufPawM/BzW1dj/bACReVzImrfXlKTEYm', 0, 'Online', 'CarOwner');

-- --------------------------------------------------------

--
-- Table structure for table `admin_credentials`
--

DROP TABLE IF EXISTS `admin_credentials`;
CREATE TABLE IF NOT EXISTS `admin_credentials` (
  `Admin_ID` int NOT NULL AUTO_INCREMENT,
  `Acc_ID` int NOT NULL,
  `F_Name` varchar(150) NOT NULL,
  `L_Name` varchar(150) NOT NULL,
  PRIMARY KEY (`Admin_ID`) USING BTREE,
  KEY `admin_acc` (`Acc_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin_credentials`
--

INSERT INTO `admin_credentials` (`Admin_ID`, `Acc_ID`, `F_Name`, `L_Name`) VALUES
(6, 27, 'Anita', 'MaxWynn');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE IF NOT EXISTS `appointments` (
  `Appointment_ID` int NOT NULL AUTO_INCREMENT,
  `Date` date NOT NULL,
  `Time` time NOT NULL,
  `Mech_ID` int NOT NULL,
  `Car_ID` int NOT NULL,
  `Type` varchar(150) NOT NULL,
  `Service_ID` int NOT NULL,
  `Status` varchar(20) NOT NULL,
  `Feedback` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`Appointment_ID`),
  KEY `appointment_mech` (`Mech_ID`),
  KEY `appointment_owner` (`Car_ID`),
  KEY `appointment_service` (`Service_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`Appointment_ID`, `Date`, `Time`, `Mech_ID`, `Car_ID`, `Type`, `Service_ID`, `Status`, `Feedback`) VALUES
(1, '2024-10-17', '13:00:00', 7, 1, 'Appointment', 4, 'Pending', NULL),
(2, '2024-10-17', '14:30:00', 7, 3, 'HomeService', 3, 'Pending', NULL),
(3, '2024-10-17', '16:00:00', 7, 2, 'Appointment', 5, 'Pending', NULL);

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
  KEY `car_owner` (`CarOwner_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `car_information`
--

INSERT INTO `car_information` (`Car_ID`, `CarOwner_ID`, `Brand`, `Model`, `Year`, `Plate_Num`, `Fuel_Type`) VALUES
(1, 2, 'Honda', 'Civic', 2009, 'AAA 123', 'Unleaded'),
(2, 2, 'Toyota', 'Corolla Altis', 2019, 'AAB 123', 'Unleaded'),
(3, 2, 'Lamborghini', 'Urus ', 2023, 'AAC 123', 'Premium');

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
  `Phone_Number` int NOT NULL,
  `Pfp` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `Address` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `Landmark` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`CarOwner_ID`),
  UNIQUE KEY `Phone_Number` (`Phone_Number`),
  KEY `owner_acc` (`Acc_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `car_owner_credentials`
--

INSERT INTO `car_owner_credentials` (`CarOwner_ID`, `Acc_ID`, `F_Name`, `L_Name`, `Phone_Number`, `Pfp`, `Address`, `Landmark`) VALUES
(2, 29, 'Sample', 'Sample', 2147483647, 'sample', '45-E Youngland Camp 7 Baguio City', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `car_services`
--

DROP TABLE IF EXISTS `car_services`;
CREATE TABLE IF NOT EXISTS `car_services` (
  `Service_ID` int NOT NULL AUTO_INCREMENT,
  `Service_Desc` varchar(150) NOT NULL,
  `Service_Fee` int NOT NULL,
  PRIMARY KEY (`Service_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `car_services`
--

INSERT INTO `car_services` (`Service_ID`, `Service_Desc`, `Service_Fee`) VALUES
(1, 'Oil Change', 500),
(2, 'Brake Work', 1000),
(3, 'Tire Change', 500),
(4, 'Air Filter', 1000),
(5, 'Tire Balancing', 500);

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
  `Phone_Number` int NOT NULL,
  `Status` varchar(20) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `Specialty` varchar(25) NOT NULL,
  PRIMARY KEY (`Mech_ID`),
  UNIQUE KEY `Phone_Number` (`Phone_Number`),
  KEY `mech_acc` (`Acc_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mechanic_credentials`
--

INSERT INTO `mechanic_credentials` (`Mech_ID`, `Acc_ID`, `F_Name`, `L_Name`, `Phone_Number`, `Status`, `Address`, `Specialty`) VALUES
(7, 7, 'JJ', 'JJ', 123456789, 'Off Duty', 'Tublay, Benguet', 'Electrical');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_credentials`
--
ALTER TABLE `admin_credentials`
  ADD CONSTRAINT `admin_acc` FOREIGN KEY (`Acc_ID`) REFERENCES `accounts` (`Acc_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT;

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
  ADD CONSTRAINT `car_owner` FOREIGN KEY (`CarOwner_ID`) REFERENCES `car_owner_credentials` (`CarOwner_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT;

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
