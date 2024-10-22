-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2024 at 04:21 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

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

CREATE TABLE `accounts` (
  `Acc_ID` int(11) NOT NULL,
  `Username` varchar(16) NOT NULL,
  `Password` varchar(200) NOT NULL,
  `Forgot_Pass` int(11) NOT NULL,
  `Status` varchar(20) NOT NULL,
  `Acc_Type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`Acc_ID`, `Username`, `Password`, `Forgot_Pass`, `Status`, `Acc_Type`) VALUES
(7, 'AA', '$2y$10$/Gqf55N39lpHr8fJ43oZRuLUx/S.K6bQd9PT3d82nanK6Afn.eiZO', 0, 'Offline', 'Mechanic'),
(27, 'amw_admin', '$2y$10$TOm4tWGyfIY5kiIgmSjgvO95Vo1Yte55DlvsuKW76zUAOxfiid.p.', 0, 'Offline', 'Admin'),
(29, 'sample', '$2y$10$W5LZ2PEbzmZ34oTFogvjOufPawM/BzW1dj/bACReVzImrfXlKTEYm', 0, 'Online', 'CarOwner'),
(30, 'test', '$2y$10$pmvvM9IFdKigOs9aiTOlhe3VUv/1wJW8P1tcT/tOApLrzyDfDgY/.', 0, 'Online', 'CarOwner'),
(31, 'vinz', '$2y$10$wltkbRsFU5iDlo7nUjCdOeCAIliGtfaPSS8KXsW4TPlSOyNI1Puum', 0, 'Online', 'CarOwner');

-- --------------------------------------------------------

--
-- Table structure for table `admin_credentials`
--

CREATE TABLE `admin_credentials` (
  `Admin_ID` int(11) NOT NULL,
  `Acc_ID` int(11) NOT NULL,
  `F_Name` varchar(150) NOT NULL,
  `L_Name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_credentials`
--

INSERT INTO `admin_credentials` (`Admin_ID`, `Acc_ID`, `F_Name`, `L_Name`) VALUES
(6, 27, 'Anita', 'MaxWynn');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `Appointment_ID` int(11) NOT NULL,
  `Date` date NOT NULL,
  `Time` time NOT NULL,
  `Mech_ID` int(11) DEFAULT NULL,
  `Car_ID` int(11) NOT NULL,
  `Type` varchar(150) NOT NULL,
  `Service_ID` int(11) NOT NULL,
  `Status` varchar(20) NOT NULL,
  `Feedback` varchar(250) DEFAULT NULL,
  `Location` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`Appointment_ID`, `Date`, `Time`, `Mech_ID`, `Car_ID`, `Type`, `Service_ID`, `Status`, `Feedback`, `Location`) VALUES
(1, '2024-10-17', '13:00:00', 7, 1, 'Appointment', 4, 'Pending', NULL, NULL),
(2, '2024-10-17', '14:30:00', 7, 3, 'HomeService', 3, 'Pending', NULL, NULL),
(3, '2024-10-17', '16:00:00', 7, 2, 'Appointment', 5, 'Pending', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `car_information`
--

CREATE TABLE `car_information` (
  `Car_ID` int(11) NOT NULL,
  `CarOwner_ID` int(11) NOT NULL,
  `Brand` varchar(150) NOT NULL,
  `Model` varchar(150) NOT NULL,
  `Year` int(11) NOT NULL,
  `Plate_Num` varchar(10) NOT NULL,
  `Fuel_Type` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `car_information`
--

INSERT INTO `car_information` (`Car_ID`, `CarOwner_ID`, `Brand`, `Model`, `Year`, `Plate_Num`, `Fuel_Type`) VALUES
(1, 2, 'Honda', 'Civic', 2009, 'AAA 123', 'Unleaded'),
(2, 2, 'Toyota', 'Corolla Altis', 2019, 'AAB 123', 'Unleaded'),
(3, 2, 'Lamborghini', 'Urus ', 2023, 'AAC 123', 'Premium'),
(5, 4, 'Chevrolet', 'T10 (S10) Pickup 4WD', 1991, 'FUCK-123', 'gasol'),
(6, 3, 'Kia', 'Rio', 2001, 'ABC-123', 'Diesel');

-- --------------------------------------------------------

--
-- Table structure for table `car_owner_credentials`
--

CREATE TABLE `car_owner_credentials` (
  `CarOwner_ID` int(11) NOT NULL,
  `Acc_ID` int(11) NOT NULL,
  `F_Name` varchar(150) NOT NULL,
  `L_Name` varchar(150) NOT NULL,
  `Phone_Number` varchar(15) DEFAULT NULL,
  `Pfp` varchar(200) DEFAULT NULL,
  `Address` varchar(100) DEFAULT NULL,
  `Landmark` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `car_owner_credentials`
--

INSERT INTO `car_owner_credentials` (`CarOwner_ID`, `Acc_ID`, `F_Name`, `L_Name`, `Phone_Number`, `Pfp`, `Address`, `Landmark`) VALUES
(2, 29, 'Sample', 'Sample', '2147483647', 'sample', '45-E Youngland Camp 7 Baguio City', NULL),
(3, 30, 'vinz', 'test', '09123412341', 'sample', NULL, NULL),
(4, 31, 'vinz', 'vinz', '09123412342', 'sample', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `car_services`
--

CREATE TABLE `car_services` (
  `Service_ID` int(11) NOT NULL,
  `Service_Desc` varchar(150) NOT NULL,
  `Service_Fee` int(11) NOT NULL,
  `Home_Service` tinyint(1) NOT NULL,
  `Service_Icon` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `car_services`
--

INSERT INTO `car_services` (`Service_ID`, `Service_Desc`, `Service_Fee`, `Home_Service`, `Service_Icon`) VALUES
(1, 'Oil Change', 500, 1, NULL),
(2, 'Brake Work', 1000, 0, NULL),
(3, 'Tire Change', 500, 1, NULL),
(4, 'Air Filter', 1000, 0, NULL),
(5, 'Tire Balancing', 500, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `mechanic_credentials`
--

CREATE TABLE `mechanic_credentials` (
  `Mech_ID` int(11) NOT NULL,
  `Acc_ID` int(11) NOT NULL,
  `F_Name` varchar(150) NOT NULL,
  `L_Name` varchar(150) NOT NULL,
  `Phone_Number` varchar(15) DEFAULT NULL,
  `Status` varchar(20) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `Specialty` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mechanic_credentials`
--

INSERT INTO `mechanic_credentials` (`Mech_ID`, `Acc_ID`, `F_Name`, `L_Name`, `Phone_Number`, `Status`, `Address`, `Specialty`) VALUES
(7, 7, 'JJ', 'JJ', '123456789', 'Off Duty', 'Tublay, Benguet', 'Electrical');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`Acc_ID`),
  ADD UNIQUE KEY `Username` (`Username`);

--
-- Indexes for table `admin_credentials`
--
ALTER TABLE `admin_credentials`
  ADD PRIMARY KEY (`Admin_ID`) USING BTREE,
  ADD KEY `admin_acc` (`Acc_ID`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`Appointment_ID`),
  ADD KEY `appointment_mech` (`Mech_ID`),
  ADD KEY `appointment_owner` (`Car_ID`),
  ADD KEY `appointment_service` (`Service_ID`);

--
-- Indexes for table `car_information`
--
ALTER TABLE `car_information`
  ADD PRIMARY KEY (`Car_ID`),
  ADD KEY `car_owner` (`CarOwner_ID`);

--
-- Indexes for table `car_owner_credentials`
--
ALTER TABLE `car_owner_credentials`
  ADD PRIMARY KEY (`CarOwner_ID`),
  ADD UNIQUE KEY `Phone_Number` (`Phone_Number`),
  ADD KEY `owner_acc` (`Acc_ID`);

--
-- Indexes for table `car_services`
--
ALTER TABLE `car_services`
  ADD PRIMARY KEY (`Service_ID`);

--
-- Indexes for table `mechanic_credentials`
--
ALTER TABLE `mechanic_credentials`
  ADD PRIMARY KEY (`Mech_ID`),
  ADD UNIQUE KEY `Phone_Number` (`Phone_Number`),
  ADD KEY `mech_acc` (`Acc_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `Acc_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `admin_credentials`
--
ALTER TABLE `admin_credentials`
  MODIFY `Admin_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `Appointment_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `car_information`
--
ALTER TABLE `car_information`
  MODIFY `Car_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `car_owner_credentials`
--
ALTER TABLE `car_owner_credentials`
  MODIFY `CarOwner_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `car_services`
--
ALTER TABLE `car_services`
  MODIFY `Service_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mechanic_credentials`
--
ALTER TABLE `mechanic_credentials`
  MODIFY `Mech_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_credentials`
--
ALTER TABLE `admin_credentials`
  ADD CONSTRAINT `admin_acc` FOREIGN KEY (`Acc_ID`) REFERENCES `accounts` (`Acc_ID`);

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointment_car` FOREIGN KEY (`Car_ID`) REFERENCES `car_information` (`Car_ID`),
  ADD CONSTRAINT `appointment_mech` FOREIGN KEY (`Mech_ID`) REFERENCES `mechanic_credentials` (`Mech_ID`),
  ADD CONSTRAINT `appointment_service` FOREIGN KEY (`Service_ID`) REFERENCES `car_services` (`Service_ID`);

--
-- Constraints for table `car_information`
--
ALTER TABLE `car_information`
  ADD CONSTRAINT `car_owner` FOREIGN KEY (`CarOwner_ID`) REFERENCES `car_owner_credentials` (`CarOwner_ID`);

--
-- Constraints for table `car_owner_credentials`
--
ALTER TABLE `car_owner_credentials`
  ADD CONSTRAINT `owner_acc` FOREIGN KEY (`Acc_ID`) REFERENCES `accounts` (`Acc_ID`);

--
-- Constraints for table `mechanic_credentials`
--
ALTER TABLE `mechanic_credentials`
  ADD CONSTRAINT `mech_acc` FOREIGN KEY (`Acc_ID`) REFERENCES `accounts` (`Acc_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
