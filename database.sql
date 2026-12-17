-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 01:57 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blooddonation`
--

-- --------------------------------------------------------

--
-- Table structure for table `donor`
--

CREATE TABLE `donor` (
  `donor_id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `weight` int(11) DEFAULT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `contact` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donor`
--

INSERT INTO `donor` (`donor_id`, `name`, `age`, `weight`, `blood_group`, `city`, `contact`) VALUES
(0, '', 0, NULL, '', '', ''),
(1, 'Aditi', 20, NULL, 'A+', 'Mumbai', '9876543210'),
(2, 'Aaradhya', 25, NULL, 'B+', 'Mumbai', '9123456780'),
(309, 'Riya Jadhav', 20, 55, 'B+', 'Thane', '9137963622'),
(1784, 'Kirti Rai', 19, 52, 'A-', 'Ratnagiri ', '2796541387'),
(4150, 'Nandini Jadhav ', 50, 65, 'B+', 'Thane', '8879242939'),
(9206, 'Jiya Jadhav', 20, 47, 'B+', 'Thane', '9137963622');

-- --------------------------------------------------------

--
-- Table structure for table `hospital`
--

CREATE TABLE `hospital` (
  `hospital_id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `contact` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospital`
--

INSERT INTO `hospital` (`hospital_id`, `name`, `city`, `contact`) VALUES
(1, 'City Hospital', 'Mumbai', '9800000001'),
(2, 'Care Hospital', 'Thane', '9800000002'),
(3, 'Apollo Hospital', 'Ratnagiri', '9800000003');

-- --------------------------------------------------------

--
-- Table structure for table `match`
--

CREATE TABLE `match` (
  `match_id` int(11) NOT NULL,
  `donor_id` int(11) DEFAULT NULL,
  `request_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `match`
--

INSERT INTO `match` (`match_id`, `donor_id`, `request_id`, `date`) VALUES
(1, 1, 3153, '2026-04-10'),
(2, 1, 4555, '2026-04-10');

-- --------------------------------------------------------

--
-- Table structure for table `request`
--

CREATE TABLE `request` (
  `request_id` int(11) NOT NULL,
  `patient_name` varchar(50) DEFAULT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `urgency_level` varchar(10) DEFAULT NULL,
  `hospital_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `request`
--

INSERT INTO `request` (`request_id`, `patient_name`, `blood_group`, `city`, `urgency_level`, `hospital_id`) VALUES
(1111, 'Test Patient', 'A-', 'Ratnagiri', 'High', 0),
(3153, 'payal', 'A+', 'Mumbai', 'Medium', 0),
(4555, 'Sujata', 'A+', 'Mumbai', 'High', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(10) DEFAULT 'donor'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`) VALUES
(1, 'Raj', 'rajnair@gmail.com', '$2y$10$ThB3Eeea1k5bMo7KcqaWUe.OX42zbTl9ZY0q1Ovim5rYA9cSRKji.', 'user'),
(8, 'Admin', 'admin@blood.com', '$2y$10$cLhy34bPxpg9g32l.el5IuCmRpBl2uRyk2qYt27hh9tIqd4aNLk4C', 'admin'),
(9, 'surbhi', 'surbhi@gmail.com', '$2y$10$1l6Kj8HZxy.7fq9BSZaTeuj6TpIr2yLPpV53rqdLUQDxgMn5izX2O', 'user'),
(10, 'sujata', 'sujata@gmail.com', '$2y$10$AcE2dCBI/hRhNA/Zy2PYfu70wIDlFXsPzNgWr25RjN6Zm3pKgjYT.', 'user'),
(11, 'payal', 'payal@gmail.com', '$2y$10$7jQe5O6lE6oPg6fjY.AJIO3SuwkhpNrqPFcFbn4wWuHeMSwWdHiwS', 'user'),
(12, 'Swati', 'swati@gmail.com', '$2y$10$pymeBW6tJ5WhzxFqh4rTW.FyHHpuxzD35KO0gI6z1RYMqJl8KL1QO', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `donor`
--
ALTER TABLE `donor`
  ADD PRIMARY KEY (`donor_id`);

--
-- Indexes for table `hospital`
--
ALTER TABLE `hospital`
  ADD PRIMARY KEY (`hospital_id`);

--
-- Indexes for table `match`
--
ALTER TABLE `match`
  ADD PRIMARY KEY (`match_id`),
  ADD KEY `donor_id` (`donor_id`),
  ADD KEY `request_id` (`request_id`);

--
-- Indexes for table `request`
--
ALTER TABLE `request`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `hospital` (`hospital_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `match`
--
ALTER TABLE `match`
  MODIFY `match_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `match`
--
ALTER TABLE `match`
  ADD CONSTRAINT `match_ibfk_1` FOREIGN KEY (`donor_id`) REFERENCES `donor` (`donor_id`),
  ADD CONSTRAINT `match_ibfk_2` FOREIGN KEY (`request_id`) REFERENCES `request` (`request_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
