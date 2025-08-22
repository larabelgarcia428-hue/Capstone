-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 09, 2025 at 10:20 PM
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
-- Database: `sms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `equipment` varchar(255) NOT NULL,
  `model` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `operator` varchar(255) DEFAULT NULL,
  `ceis_rating` varchar(50) DEFAULT 'None',
  `date_acquired` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory_electronics`
--

CREATE TABLE `inventory_electronics` (
  `id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `equipment` varchar(255) NOT NULL,
  `model` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `operator` varchar(255) DEFAULT NULL,
  `ceis_rating` varchar(50) DEFAULT 'None',
  `date_acquired` datetime DEFAULT current_timestamp(),
  `section_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory_electronics`
--

INSERT INTO `inventory_electronics` (`id`, `qty`, `equipment`, `model`, `serial_number`, `status`, `remarks`, `operator`, `ceis_rating`, `date_acquired`, `section_name`) VALUES
(1, 232, '23', '2', '323', '232', '232', '2332', 'None', '2025-08-10 03:36:00', '');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_firearms`
--

CREATE TABLE `inventory_firearms` (
  `id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `equipment` varchar(255) NOT NULL,
  `model` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `operator` varchar(255) DEFAULT NULL,
  `ceis_rating` varchar(50) DEFAULT 'None',
  `date_acquired` datetime DEFAULT current_timestamp(),
  `section_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory_firearms`
--

INSERT INTO `inventory_firearms` (`id`, `qty`, `equipment`, `model`, `serial_number`, `status`, `remarks`, `operator`, `ceis_rating`, `date_acquired`, `section_name`) VALUES
(1, 232, '1', '23', '23', '232', '23', '23', '232', '2025-08-10 03:39:03', '');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_fixed_communication`
--

CREATE TABLE `inventory_fixed_communication` (
  `id` int(11) NOT NULL,
  `qty` int(11) DEFAULT 0,
  `equipment` varchar(255) DEFAULT NULL,
  `model` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `operator` varchar(255) DEFAULT NULL,
  `ceis_rating` varchar(255) DEFAULT NULL,
  `date_acquired` datetime DEFAULT current_timestamp(),
  `section_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory_fixed_communication`
--

INSERT INTO `inventory_fixed_communication` (`id`, `qty`, `equipment`, `model`, `serial_number`, `status`, `remarks`, `operator`, `ceis_rating`, `date_acquired`, `section_name`) VALUES
(1, 1, '1', '4', '44', '1', '1', '4', 'None', '2025-08-10 03:29:48', '');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_harris_radio`
--

CREATE TABLE `inventory_harris_radio` (
  `id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `equipment` varchar(255) NOT NULL,
  `model` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `operator` varchar(255) DEFAULT NULL,
  `ceis_rating` varchar(50) DEFAULT 'None',
  `date_acquired` datetime DEFAULT current_timestamp(),
  `section_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory_harris_radio`
--

INSERT INTO `inventory_harris_radio` (`id`, `qty`, `equipment`, `model`, `serial_number`, `status`, `remarks`, `operator`, `ceis_rating`, `date_acquired`, `section_name`) VALUES
(3, 232, '23', '2', '323', '232', '232', '2332', 'None', '2025-08-10 03:33:43', '');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_information_systems`
--

CREATE TABLE `inventory_information_systems` (
  `id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `equipment` varchar(255) NOT NULL,
  `model` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `operator` varchar(255) DEFAULT NULL,
  `ceis_rating` varchar(50) DEFAULT 'None',
  `date_acquired` datetime DEFAULT current_timestamp(),
  `section_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory_information_systems`
--

INSERT INTO `inventory_information_systems` (`id`, `qty`, `equipment`, `model`, `serial_number`, `status`, `remarks`, `operator`, `ceis_rating`, `date_acquired`, `section_name`) VALUES
(1, 232, '1', '23', '23', '232', '23', '23', '232', '2025-08-10 03:37:46', '');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_recapitulation`
--

CREATE TABLE `inventory_recapitulation` (
  `id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `equipment` varchar(255) NOT NULL,
  `model` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `operator` varchar(255) DEFAULT NULL,
  `ceis_rating` varchar(50) DEFAULT 'None',
  `date_acquired` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_info`
--

CREATE TABLE `system_info` (
  `id` int(30) NOT NULL,
  `meta_field` text NOT NULL,
  `meta_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_info`
--

INSERT INTO `system_info` (`id`, `meta_field`, `meta_value`) VALUES
(1, 'name', 'Database Comms Equipment | ICT Equipment'),
(6, 'short_name', 'DIS'),
(11, 'logo', 'uploads/logo-1753567267.png'),
(13, 'user_avatar', 'logo icon.png\r\n'),
(14, 'cover', 'one.JPG'),
(15, 'content', 'Array');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(50) NOT NULL,
  `firstname` varchar(250) NOT NULL,
  `middlename` text DEFAULT NULL,
  `lastname` varchar(250) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `avatar` text DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `role` tinyint(1) NOT NULL DEFAULT 2 COMMENT '1=Admin, 2=Staff'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `middlename`, `lastname`, `username`, `password`, `avatar`, `last_login`, `date_added`, `date_updated`, `role`) VALUES
(1, 'Admin', NULL, 'User', 'admin', '0192023a7bbd73250516f069df18b500', NULL, NULL, '2025-08-10 01:53:51', NULL, 1),
(2, 'Staff', NULL, 'User', 'staff', '0192023a7bbd73250516f069df18b500', NULL, NULL, '2025-08-10 01:53:51', NULL, 2);

-- --------------------------------------------------------

--
-- Table structure for table `user_meta`
--

CREATE TABLE `user_meta` (
  `user_id` int(30) NOT NULL,
  `meta_field` text NOT NULL,
  `meta_value` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_equipment` (`equipment`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_ceis_rating` (`ceis_rating`);

--
-- Indexes for table `inventory_electronics`
--
ALTER TABLE `inventory_electronics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_equipment` (`equipment`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_ceis_rating` (`ceis_rating`);

--
-- Indexes for table `inventory_firearms`
--
ALTER TABLE `inventory_firearms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_equipment` (`equipment`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_ceis_rating` (`ceis_rating`);

--
-- Indexes for table `inventory_fixed_communication`
--
ALTER TABLE `inventory_fixed_communication`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_harris_radio`
--
ALTER TABLE `inventory_harris_radio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_equipment` (`equipment`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_ceis_rating` (`ceis_rating`);

--
-- Indexes for table `inventory_information_systems`
--
ALTER TABLE `inventory_information_systems`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_equipment` (`equipment`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_ceis_rating` (`ceis_rating`);

--
-- Indexes for table `inventory_recapitulation`
--
ALTER TABLE `inventory_recapitulation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_equipment` (`equipment`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_ceis_rating` (`ceis_rating`);

--
-- Indexes for table `system_info`
--
ALTER TABLE `system_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `inventory_electronics`
--
ALTER TABLE `inventory_electronics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inventory_firearms`
--
ALTER TABLE `inventory_firearms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inventory_fixed_communication`
--
ALTER TABLE `inventory_fixed_communication`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inventory_harris_radio`
--
ALTER TABLE `inventory_harris_radio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `inventory_information_systems`
--
ALTER TABLE `inventory_information_systems`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inventory_recapitulation`
--
ALTER TABLE `inventory_recapitulation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
