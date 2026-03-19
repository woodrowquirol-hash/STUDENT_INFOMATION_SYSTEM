-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 11, 2026 at 01:41 AM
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
-- Database: `student_information_system`
--
CREATE DATABASE IF NOT EXISTS `student_information_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `student_information_system`;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` int(11) UNSIGNED NOT NULL,
  `full_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `university_code` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `full_name`, `email`, `password`, `university_code`, `created_at`) VALUES
(1, '', 'woodrowquirol@gmail.com', '$2y$10$8LASq73tq84W1OYGNNfVIeW3S/woPW.C.ZbajVTloZUVjNtHwNUhS', '', '2026-02-28 03:33:09'),
(2, '', 'hannahlucero@gmail.com', '$2y$10$qImOUmJamjLXAs55ge7jz.Ug0nPH96ZP8Ezf8ZzMk6znG3SVQrs7C', '', '2026-02-28 04:51:56'),
(3, '', 'ww@gmail.com', '$2y$10$9BIqUj0f.cKUOUd4bkkEtOmqenHleL.9XQodah7LTdfQ2XwV/1bzm', '', '2026-02-28 08:47:14'),
(4, '', 'kent@gmail.com', '$2y$10$0bI34RZ6FKU4IEJrrvLEyuei7rJFkKhD64eOIg7SvW3Li7ISNi.t6', '', '2026-02-28 09:36:54'),
(5, 'HANNAH LUCERO', 'hannahlucero0@gmail.com', '$2y$10$6iuPkLLgRhuq9a0IwwAnJ.Xbh/qA95olRA/Ll0IfmBzPDCldN.6FC', '', '2026-03-04 03:06:09'),
(6, '', '', '$2y$10$SOtZVEPN7BqwbMQL1D.tN.9QbZINFpXM4dH7PnlfqsJBvBzml8u46', '', '2026-03-08 12:31:06'),
(7, 'dsfsfsfs', 'ggg@gmail.com', '$2y$10$rU7cMN./j54CdpU/gK.BJ.Nlt5lYWrD6VgYQeYwMv4qDOtcJvhcZG', 'UNI2026', '2026-03-08 12:48:41'),
(8, 'banana', 'banana@gmail.com', '$2y$10$jiiboPfq0GCAwInuUaHXseMTQ1pNWpZjy0fNrDZZizhUr52qAcx06', 'UNI2026', '2026-03-08 12:51:32');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id` int(11) UNSIGNED NOT NULL,
  `student_number` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `full_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `gender` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `birthdate` date NOT NULL,
  `department` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `course` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `year_level` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `section` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `student_status` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_number`, `full_name`, `gender`, `birthdate`, `department`, `course`, `year_level`, `section`, `student_status`, `email`, `password`, `created_at`) VALUES
(15, '321523', 'JOHN WOODROW QUIROL', 'Male', '2006-10-16', 'COT', 'BSIT', '2nd Year', 'BSIT-2A-DAY', 'Regular', 'woodrowquirol@gmail.com', '$2y$10$pVdau.HqtcRwekeqYeZiyeZkYaBvDOu2.e3aoQKyB3Ftb0rqg74AO', '2026-03-03 07:43:02'),
(17, '111', 'HANNAH LUCERO', 'Female', '2026-03-04', 'COT', 'BSIT', '2nd Year', 'BSIT-2A', 'Irregular', 'hannahlucero@gmail.com', '$2y$10$3vZzpoQSsz8kiB2dDyDKyewgpl92Y/m8SxWCANMLxdZDrxdHBNofy', '2026-03-04 03:05:03'),
(18, 'asd', 'ad', 'Male', '2026-03-05', 'COT', 'BSIT', '1st Year', 'BSIT-1A', 'Regular', 'ds@gmail.com', '$2y$10$i2t8c/xCmWLlMUH69O7snOBpXkAkvv.tENiqVOXaeDc9kqu38oREm', '2026-03-05 11:53:49'),
(22, '32162', 'ERICA COLASITO', 'Female', '2026-03-05', 'COT', 'BSIT', '2nd Year', 'BSIT-2A', 'Regular', 'colasito@gmail.com', '$2y$10$2cbq7O0M.4l/EIQHMpXDveLON7O8O8H7/iqEDCrukp8hMzgfmLI3i', '2026-03-05 14:07:44'),
(25, '1111', 'ww', 'Female', '2026-03-05', 'COT', 'BSIT', '2nd Year', 'BSIT-1A', 'Regular', 'e@gmail.com', '$2y$10$Y6v/PO7YYeMk8SbVMGJ5U..dvCq7wZ/2ws9UERBaO4EIyf6VY7H/6', '2026-03-05 14:34:34'),
(26, '22222', 'www', 'Male', '2026-03-05', 'COT', 'BSIT', '3rd Year', 'BSIT-2A', 'Regular', 'ww@gmail.com', '$2y$10$HNm5.ed8L1YEY/YouALlf.sfLq5BDyV58T3l8YXm3FOxSXethsLVy', '2026-03-05 14:38:41'),
(27, 'dad', 'dsds', 'Female', '2026-03-10', 'COT', 'BSIT', '1st Year', 'BSIT-1B', 'Irregular', 'dd@gmail.com', '$2y$10$3wBA0FOHTX0GBorbxuy/4uULKcGtxoXa8N7.rHAJisd88Ed8nlaQ.', '2026-03-08 09:50:43'),
(51, '232323', 'fsfssf', 'Male', '2026-03-08', 'COT', 'BSIT', '2nd Year', 'BSIT-1B', 'Regular', 'wowow@gmail.com', '$2y$10$JMQR263v9HlwwyTCHJT.n.jRhcxotYp2RIzb3ECSCOMhrClkPWh76', '2026-03-08 11:45:52'),
(52, '18181', 'wood', 'Male', '2026-03-08', 'COT', 'BSIT', '2nd Year', 'BSIT-1B', 'Regular', 'woos@gmail.com', '$2y$10$ra5iL8fyobr..UPhRaCDi.7CLgWv6UQivPOr/CP4jyijDjqTuIMFW', '2026-03-08 11:47:25'),
(53, '11111', 'ddd', 'Male', '2026-03-08', 'COT', 'BSIT', '2nd Year', 'BSIT-2A', 'Regular', 'q@gmail.com', '$2y$10$XJnGVWUigDU4zmiE1qo7ReBxfG8FbuE02SeKTtr5x6XFQu5rw1EJ.', '2026-03-08 12:05:26'),
(56, '12121', 'DOO', 'Male', '2026-03-10', 'COT', 'BSIT', '2nd Year', 'BSIT-2A-DAY', 'Regular', 'doo@gmail.com', '$2y$10$LQh2m9FrHYxkUxVyfnsGMeGDt7UY0VDSt0Cz7R1fqM9PEG965pfKK', '2026-03-10 11:07:51'),
(69, '43456', 'grgtrr', 'Male', '2026-03-11', 'COT', 'BSIT', '2nd Year', 'BSIT-2A-', 'Regular', 'g@gmail.com', '$2y$10$0np1OSyv3pU3T37XQZaQfubtUZ5FU1lUiJZ5Nj.mTGs2uDGb9sMie', '2026-03-10 21:56:18'),
(70, '3240895', 'Hannah Lucero', 'Female', '2006-04-21', 'COT', 'BSIT', '2nd Year', '2A-DAY', 'Regular', 'hannahlucero873@gmail.com', '$2y$10$v68VwrQoNLr56wByYB.Lv.7Mb4tIskzQHoiY49F282imSCbQ/N2PK', '2026-03-10 23:29:46'),
(71, '12345', 'Hannah Lucero', 'Male', '2006-04-21', 'COT', 'BSIT', '2nd Year', '2A-DAY', 'Irregular', 'hannah@gmail.com', '$2y$10$kiTq6AEE20N.LjV5BTh4iehvCZQs4cOD1m0vjCUbWprmIQwtiBcVa', '2026-03-11 00:22:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_number` (`student_number`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
