-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 20, 2026 at 09:56 AM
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
-- Database: `smart_farming_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `crops`
--

CREATE TABLE `crops` (
  `id` int(11) NOT NULL,
  `crop_name` varchar(100) DEFAULT NULL,
  `planting_date` date DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `harvest_date` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `added_by` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `crops`
--

INSERT INTO `crops` (`id`, `crop_name`, `planting_date`, `duration`, `harvest_date`, `status`, `added_by`) VALUES
(1, 'MAIZE', '2026-04-29', 5, '2026-05-04', 'Growing', 'Admin'),
(4, 'BEANS', '2026-05-11', 6, '2026-05-17', 'Growing', 'DANIEL MOTONGORI'),
(5, 'PEAS', '2026-05-14', 90, '2026-08-12', 'Growing', 'EMMANUEL LENTIE'),
(6, 'PEAS', '2026-05-18', 90, '2026-08-16', 'Growing', 'DANIEL MWITA');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `department_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `department_name`) VALUES
(22, 'Crop Production'),
(24, 'Farm Machinery & Maintenance'),
(26, 'Finance'),
(23, 'Livestock Production'),
(27, 'Security'),
(25, 'SOIL & IRRIGATION');

-- --------------------------------------------------------

--
-- Table structure for table `finance_expenses`
--

CREATE TABLE `finance_expenses` (
  `id` int(11) NOT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `usage_reason` text DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `finance_payments`
--

CREATE TABLE `finance_payments` (
  `id` int(11) NOT NULL,
  `worker_name` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `finance_penalties`
--

CREATE TABLE `finance_penalties` (
  `id` int(11) NOT NULL,
  `worker_name` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `finance_penalties`
--

INSERT INTO `finance_penalties` (`id`, `worker_name`, `amount`, `reason`, `created_at`) VALUES
(1, 'FELIX KIBET', 1500.00, 'gadget break', '2026-05-19 13:33:56'),
(2, 'DANIEL MOTONGORI', 1000.00, 'theft', '2026-05-19 13:50:09');

-- --------------------------------------------------------

--
-- Table structure for table `finance_sales`
--

CREATE TABLE `finance_sales` (
  `id` int(11) NOT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `source` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `finance_sales`
--

INSERT INTO `finance_sales` (`id`, `amount`, `source`, `department`, `created_at`) VALUES
(1, 1500.00, 'bean sales', 'Crop Production', '2026-05-19 06:53:00'),
(2, 1200.00, 'bean sales', 'Crop Production', '2026-05-19 07:08:32');

-- --------------------------------------------------------

--
-- Table structure for table `irrigation`
--

CREATE TABLE `irrigation` (
  `id` int(11) NOT NULL,
  `crop_name` varchar(100) DEFAULT NULL,
  `soil_moisture` int(11) DEFAULT NULL,
  `pump_status` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `weather_condition` varchar(100) DEFAULT NULL,
  `recommendation` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `irrigation`
--

INSERT INTO `irrigation` (`id`, `crop_name`, `soil_moisture`, `pump_status`, `created_at`, `weather_condition`, `recommendation`) VALUES
(1, 'MAIZE', 23, 'ON', '2026-05-10 18:42:27', NULL, NULL),
(2, 'MAIZE', 70, 'OFF', '2026-05-10 18:42:47', NULL, NULL),
(3, 'MAIZE', 67, 'OFF', '2026-05-10 19:00:59', 'API error', 'Soil moisture is sufficient. No irrigation needed.'),
(4, 'BANANA', 34, 'ON', '2026-05-10 19:11:41', 'API error', 'Soil is dry. Irrigation activated.'),
(5, 'BEANS', 54, 'OFF', '2026-05-11 10:32:04', 'API error', 'Soil moisture is sufficient. No irrigation needed.'),
(6, 'PEAS', 30, 'ON', '2026-05-19 13:52:37', 'API error', 'Soil is dry. Irrigation activated.');

-- --------------------------------------------------------

--
-- Table structure for table `livestock`
--

CREATE TABLE `livestock` (
  `id` int(11) NOT NULL,
  `animal_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `livestock`
--

INSERT INTO `livestock` (`id`, `animal_name`, `description`, `created_at`) VALUES
(1, 'SHEEP', 'for commercial purposes ', '2026-05-14 06:05:11'),
(2, 'GOAT', 'commercial ', '2026-05-14 07:24:17'),
(3, 'PIG', 'commercial', '2026-05-19 13:44:24');

-- --------------------------------------------------------

--
-- Table structure for table `livestock_reports`
--

CREATE TABLE `livestock_reports` (
  `id` int(11) NOT NULL,
  `member_name` varchar(100) DEFAULT NULL,
  `animal_name` varchar(100) DEFAULT NULL,
  `report` text DEFAULT NULL,
  `report_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `livestock_reports`
--

INSERT INTO `livestock_reports` (`id`, `member_name`, `animal_name`, `report`, `report_date`) VALUES
(1, 'FELIX KIBET', 'GOAT', 'feed\r\n', '2026-05-14 14:35:40'),
(2, 'FELIX KIBET', 'GOAT', 'FEED', '2026-05-14 14:48:16'),
(3, 'FELIX KIBET', 'GOAT', 'DEHORNING ', '2026-05-19 13:55:56');

-- --------------------------------------------------------

--
-- Table structure for table `machinery_reports`
--

CREATE TABLE `machinery_reports` (
  `id` int(11) NOT NULL,
  `member_name` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `machine_section` varchar(100) DEFAULT NULL,
  `machine_role` varchar(100) DEFAULT NULL,
  `activity` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `machinery_reports`
--

INSERT INTO `machinery_reports` (`id`, `member_name`, `department`, `machine_section`, `machine_role`, `activity`, `created_at`) VALUES
(1, 'LINUS MWITA ', 'Farm Machinery & Maintenance', 'Transport', 'Tractor Operator', 'first land cultivation ', '2026-05-14 15:35:19');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `activity` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `machinery_section` varchar(255) DEFAULT NULL,
  `machinery_role` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `fullname`, `department`, `activity`, `created_at`, `machinery_section`, `machinery_role`) VALUES
(1, 'EMMANUEL LENTIE', 'Crop Production', '\r\n        Added crop:\r\n        PEAS\r\n        | Harvest Date:\r\n        2026-08-12\r\n        ', '2026-05-14 14:47:08', NULL, NULL),
(2, 'FELIX KIBET', 'Livestock Production', '\r\n    Animal:\r\n    GOAT\r\n    | Report:\r\n    FEED\r\n    ', '2026-05-14 14:48:16', NULL, NULL),
(3, 'LINUS MWITA ', 'Farm Machinery & Maintenance', 'REPAIR', '2026-05-15 13:29:41', '', ''),
(4, 'JOSEPH KIMANI', 'Finance', 'crop sales', '2026-05-19 06:14:10', NULL, NULL),
(5, 'Admin', 'Finance', 'Paid worker DANIEL MWITA KES 1500', '2026-05-19 06:23:46', NULL, NULL),
(6, 'Admin', 'Finance', 'Recorded sale of KES 1500 from CROP', '2026-05-19 06:29:07', NULL, NULL),
(7, 'Admin', 'Finance', 'Recorded sale of KES 1500 from CROP', '2026-05-19 06:29:11', NULL, NULL),
(8, 'DANIEL MWITA', 'Crop Production', '\r\n        Added crop:\r\n        PEAS\r\n        | Harvest Date:\r\n        2026-08-16\r\n        ', '2026-05-19 13:51:30', NULL, NULL),
(9, 'FELIX KIBET', 'Livestock Production', '\r\n    Animal:\r\n    GOAT\r\n    | Report:\r\n    DEHORNING \r\n    ', '2026-05-19 13:55:56', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `salary_payments`
--

CREATE TABLE `salary_payments` (
  `id` int(11) NOT NULL,
  `employee_name` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_date` datetime DEFAULT NULL,
  `paid_by` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salary_payments`
--

INSERT INTO `salary_payments` (`id`, `employee_name`, `department`, `amount`, `payment_date`, `paid_by`) VALUES
(1, 'DANIEL MWITA ', 'CROP PRODUCTION', 1000.00, '2026-05-18 09:23:31', 'JOSEPH KIMANI'),
(2, 'DANIEL MOTONGORI', 'Livestock Production', 1000.00, '2026-05-19 00:00:00', 'JOSEPH KIMANI');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'farmer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `gender` varchar(20) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'offline',
  `animal` varchar(100) DEFAULT NULL,
  `machinery_section` varchar(255) DEFAULT NULL,
  `machinery_role` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `role`, `created_at`, `gender`, `department`, `status`, `animal`, `machinery_section`, `machinery_role`) VALUES
(10, 'Admin', 'motongoridaniel1@gmail.com', '31e7fc4b0b278c4542924c86038b53cf', 'admin', '2026-05-12 11:50:44', 'Male', 'Administration', 'online', NULL, NULL, NULL),
(21, 'DANIEL MWITA', 'mwitadanio12@gmail.com', 'c92a10324374fac681719d63979d00fe', 'user', '2026-05-13 03:49:44', 'Male', 'Crop Production', 'offline', '', NULL, NULL),
(22, 'DANIEL MOTONGORI', 'motongoridaniel16@gmail.com', '07811dc6c422334ce36a09ff5cd6fe71', 'user', '2026-05-13 05:16:40', 'Male', 'Livestock Production', 'offline', 'SHEEP', NULL, NULL),
(25, 'JOSEPH KIMANI', 'kimanijosephndungu254224@gmail.com', '07811dc6c422334ce36a09ff5cd6fe71', 'member', '2026-05-14 07:15:34', NULL, 'CROP PRODUCTION', 'offline', '', NULL, NULL),
(30, 'FELIX KIBET', 'onlineke2@gmail.com', 'c92a10324374fac681719d63979d00fe', 'member', '2026-05-14 14:21:30', 'Male', 'Livestock Production', 'offline', 'GOAT', NULL, NULL),
(31, 'EMMANUEL LENTIE', 'emmanuellentie254@gmail.com', 'c92a10324374fac681719d63979d00fe', 'member', '2026-05-14 14:25:16', 'Male', 'Crop Production', 'offline', '', NULL, NULL),
(32, 'LINUS MWITA ', 'mwitansoto347@gmail.com', 'c92a10324374fac681719d63979d00fe', 'member', '2026-05-14 15:33:19', 'Male', 'Farm Machinery & Maintenance', 'offline', '', NULL, NULL),
(33, 'JOSEPH KIMANI', 'kimanijosephndungu224254@gmail.com', 'c92a10324374fac681719d63979d00fe', 'member', '2026-05-18 07:20:06', 'Male', 'Finance', 'offline', '', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `crops`
--
ALTER TABLE `crops`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `department_name` (`department_name`);

--
-- Indexes for table `finance_expenses`
--
ALTER TABLE `finance_expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `finance_payments`
--
ALTER TABLE `finance_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `finance_penalties`
--
ALTER TABLE `finance_penalties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `finance_sales`
--
ALTER TABLE `finance_sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `irrigation`
--
ALTER TABLE `irrigation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `livestock`
--
ALTER TABLE `livestock`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `livestock_reports`
--
ALTER TABLE `livestock_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `machinery_reports`
--
ALTER TABLE `machinery_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_payments`
--
ALTER TABLE `salary_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `crops`
--
ALTER TABLE `crops`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `finance_expenses`
--
ALTER TABLE `finance_expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `finance_payments`
--
ALTER TABLE `finance_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `finance_penalties`
--
ALTER TABLE `finance_penalties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `finance_sales`
--
ALTER TABLE `finance_sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `irrigation`
--
ALTER TABLE `irrigation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `livestock`
--
ALTER TABLE `livestock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `livestock_reports`
--
ALTER TABLE `livestock_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `machinery_reports`
--
ALTER TABLE `machinery_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `salary_payments`
--
ALTER TABLE `salary_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
