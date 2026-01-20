-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 20, 2026 at 03:16 PM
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
-- Database: `ci4_auth`
--

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `engineer_id` int(11) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `status` enum('open','in_progress','closed') DEFAULT 'open',
  `remarks` text DEFAULT NULL,
  `response` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `customer_id`, `engineer_id`, `title`, `description`, `status`, `remarks`, `response`, `created_at`, `updated_at`) VALUES
(1, 10, 8, 'internet issue', 'connection not working', 'in_progress', 'wait', '', '2026-01-19 05:45:41', '2026-01-20 13:54:28'),
(2, 10, 8, 'internet issue', 'poor connection', 'in_progress', 'check connection \r\n', '', '2026-01-19 06:11:55', '2026-01-20 13:56:45'),
(3, 10, 8, 'login issue', 'login issue', 'in_progress', NULL, '', '2026-01-19 06:32:42', '2026-01-19 08:36:58'),
(4, 10, 8, 'help', 'login issue', 'closed', NULL, '', '2026-01-19 07:02:50', '2026-01-19 08:36:48'),
(5, 10, 8, 'new issue', 'get it done', 'closed', NULL, 'done ', '2026-01-19 07:52:27', '2026-01-19 08:27:39'),
(6, 10, 8, 'server issue', 'database ?', 'closed', NULL, 'done', '2026-01-19 08:34:42', '2026-01-19 08:36:42'),
(7, 10, 8, 'connection error', 'network issue', 'closed', 'submmited ', 'done ', '2026-01-19 23:56:23', '2026-01-20 14:00:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
