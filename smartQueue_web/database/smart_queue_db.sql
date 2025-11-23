-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 01, 2025 at 06:06 PM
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
-- Database: `smart_queue_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `sti_employees`
--

CREATE TABLE `sti_employees` (
  `id` bigint(200) NOT NULL,
  `f_name` text NOT NULL,
  `l_name` text NOT NULL,
  `email` text NOT NULL,
  `username` text NOT NULL,
  `position` text NOT NULL,
  `password` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('is_deleted','is_archived','is_active') NOT NULL DEFAULT 'is_active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sti_employees`
--

INSERT INTO `sti_employees` (`id`, `f_name`, `l_name`, `email`, `username`, `position`, `password`, `created_at`, `updated_at`, `status`) VALUES
(1, 'Darren', 'De Castro', 'castro123@example.com', 'Dcastro', 'Admission', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', '2025-10-01 20:57:43', '2025-10-02 00:05:53', 'is_active'),
(2, 'Kratos', 'Legods', 'godofwar@gmail.com', 'Godofwar', 'Cashier', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', '2025-10-01 20:57:43', '2025-10-01 22:27:04', 'is_active'),
(3, 'Zander', 'Mercury', 'Mercury@example.com', 'Mercury_KS', 'Cashier', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', '2025-10-01 20:57:43', '2025-10-01 22:15:57', 'is_active'),
(4, 'Randy', 'Orton', 'thedogisdead@gmail.com', 'RKO', 'Cashier', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', '2025-10-01 20:57:43', '2025-10-02 00:05:39', 'is_active'),
(5, 'Kenia', 'OS', 'kenia@example.com', 'Kenia', 'Admission', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', '2025-10-01 20:57:43', '2025-10-01 23:19:47', 'is_active'),
(6, 'Kharen', 'Bez', 'kbez@example.com', 'kbhez', 'Admission', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', '2025-10-01 22:01:02', '2025-10-01 22:27:04', 'is_active');

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint(200) NOT NULL,
  `ticket_number` text NOT NULL,
  `service_type` text NOT NULL,
  `sub_service` text NOT NULL,
  `last_update` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `ticket_number`, `service_type`, `sub_service`, `last_update`, `status`) VALUES
(1, '001', 'Billing', 'Payment', '2025-10-01 20:40:42', 'Cancelled');

-- --------------------------------------------------------

--
-- Table structure for table `users_accounts`
--

CREATE TABLE `users_accounts` (
  `id` bigint(200) NOT NULL,
  `f_name` text NOT NULL,
  `l_name` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `datetime_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_accounts`
--

INSERT INTO `users_accounts` (`id`, `f_name`, `l_name`, `email`, `password`, `datetime_created`) VALUES
(26010325, 'John', 'Doe', 'johndoe@gmail.com', 'MTIz', '2025-10-01 19:58:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sti_employees`
--
ALTER TABLE `sti_employees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users_accounts`
--
ALTER TABLE `users_accounts`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sti_employees`
--
ALTER TABLE `sti_employees`
  MODIFY `id` bigint(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users_accounts`
--
ALTER TABLE `users_accounts`
  MODIFY `id` bigint(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26010326;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
