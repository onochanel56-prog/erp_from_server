-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 21, 2026 at 08:01 AM
-- Server version: 8.0.45-0ubuntu0.24.04.1
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lth_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_tickets`
--

CREATE TABLE `admin_tickets` (
  `id` int NOT NULL,
  `request_id` int NOT NULL,
  `admin_id` int DEFAULT NULL,
  `task_status` enum('New','In Progress','Completed') DEFAULT 'New',
  `remark` text,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `approval_logs`
--

CREATE TABLE `approval_logs` (
  `id` int NOT NULL,
  `request_id` int NOT NULL,
  `approver_id` int NOT NULL,
  `step_level` int NOT NULL,
  `action` enum('Approve','Reject') NOT NULL,
  `comment` text,
  `token` varchar(100) DEFAULT NULL,
  `action_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `approval_requests`
--

CREATE TABLE `approval_requests` (
  `id` int NOT NULL,
  `ticket_no` varchar(20) NOT NULL,
  `requester_id` int NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `details` text,
  `file_path` varchar(255) DEFAULT NULL,
  `current_level` int DEFAULT '1',
  `status` enum('Pending','Approved','Rejected','Completed') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `approver_settings`
--

CREATE TABLE `approver_settings` (
  `id` int NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `step_level` int DEFAULT NULL,
  `approver_id` int DEFAULT NULL,
  `approval_type` enum('Sequential','Parallel_AND','Parallel_OR') DEFAULT 'Sequential'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lth_competency_master`
--

CREATE TABLE `lth_competency_master` (
  `id` int NOT NULL,
  `part_type` varchar(10) COLLATE utf8mb4_general_ci NOT NULL COMMENT '1.1, 1.2, 1.3, 2',
  `target_level` varchar(50) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'R1-R3, R4, R5-R6, ALL',
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `expect_level` int DEFAULT '4',
  `max_score` int DEFAULT '10',
  `status` enum('active','inactive') COLLATE utf8mb4_general_ci DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lth_evaluations_v5`
--

CREATE TABLE `lth_evaluations_v5` (
  `id` int NOT NULL,
  `emp_id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `emp_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `evaluator_id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `evaluator_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `p1_max` float DEFAULT '0',
  `p1_actual` float DEFAULT '0',
  `p2_max` float DEFAULT '0',
  `p2_actual` float DEFAULT '0',
  `net_score` float DEFAULT '0',
  `net_score_30` float DEFAULT '0',
  `net_score_60` float DEFAULT '0',
  `net_score_90` float DEFAULT '0',
  `status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `ceo_remark` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lth_evaluation_items_v5`
--

CREATE TABLE `lth_evaluation_items_v5` (
  `id` int NOT NULL,
  `evaluation_id` int NOT NULL,
  `part_section` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'ເຊັ່ນ: 1.1, 1.2, 1.3, 2, 3',
  `title` text COLLATE utf8mb4_unicode_ci,
  `expected_result` text COLLATE utf8mb4_unicode_ci,
  `expect_level` float DEFAULT '0',
  `actual_level` float DEFAULT NULL,
  `max_score` float DEFAULT '0',
  `actual_score` float DEFAULT '0',
  `track_30_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `track_30_comment` text COLLATE utf8mb4_unicode_ci,
  `track_30_score` float DEFAULT NULL,
  `track_30_max_score` float DEFAULT '0',
  `track_30_actual_score` float DEFAULT '0',
  `track_60_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `track_60_comment` text COLLATE utf8mb4_unicode_ci,
  `track_60_score` float DEFAULT NULL,
  `track_60_max_score` float DEFAULT '0',
  `track_60_actual_score` float DEFAULT '0',
  `track_90_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `track_90_comment` text COLLATE utf8mb4_unicode_ci,
  `track_90_score` float DEFAULT NULL,
  `track_90_max_score` float DEFAULT '0',
  `track_90_actual_score` float DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lth_position_competencies`
--

CREATE TABLE `lth_position_competencies` (
  `id` int NOT NULL,
  `division` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `r_level` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `competency_id` int NOT NULL,
  `expect_level` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_data`
--

CREATE TABLE `sales_data` (
  `id` int NOT NULL,
  `invoice_no` varchar(50) DEFAULT NULL,
  `sale_man` varchar(100) DEFAULT NULL,
  `customer_id` varchar(100) DEFAULT NULL,
  `customer_name` text,
  `phone` varchar(50) DEFAULT NULL,
  `invoice_date` date DEFAULT NULL,
  `brand_id` varchar(50) DEFAULT NULL,
  `item_type_id` varchar(50) DEFAULT NULL,
  `item_code` varchar(100) DEFAULT NULL,
  `model_id` text,
  `color_id` varchar(100) DEFAULT NULL,
  `phone_imei` varchar(50) DEFAULT NULL,
  `phone_imei2` varchar(50) DEFAULT NULL,
  `phone_imei3` varchar(50) DEFAULT NULL,
  `price` double DEFAULT NULL,
  `discount` double DEFAULT NULL,
  `discount_type` varchar(50) DEFAULT NULL,
  `qty_order` int DEFAULT NULL,
  `net_price` double DEFAULT NULL,
  `vat_amount` double DEFAULT NULL,
  `total_price` double DEFAULT NULL,
  `location_id` varchar(50) DEFAULT NULL,
  `redeem_point` int DEFAULT NULL,
  `promotion_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `staff_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `branch` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `profile_pic` longtext COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_tickets`
--
ALTER TABLE `admin_tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_id` (`request_id`);

--
-- Indexes for table `approval_logs`
--
ALTER TABLE `approval_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_id` (`request_id`);

--
-- Indexes for table `approval_requests`
--
ALTER TABLE `approval_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_no` (`ticket_no`);

--
-- Indexes for table `approver_settings`
--
ALTER TABLE `approver_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lth_competency_master`
--
ALTER TABLE `lth_competency_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lth_evaluations_v5`
--
ALTER TABLE `lth_evaluations_v5`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lth_evaluation_items_v5`
--
ALTER TABLE `lth_evaluation_items_v5`
  ADD PRIMARY KEY (`id`),
  ADD KEY `evaluation_id` (`evaluation_id`);

--
-- Indexes for table `lth_position_competencies`
--
ALTER TABLE `lth_position_competencies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_data`
--
ALTER TABLE `sales_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_tickets`
--
ALTER TABLE `admin_tickets`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `approval_logs`
--
ALTER TABLE `approval_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `approval_requests`
--
ALTER TABLE `approval_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `approver_settings`
--
ALTER TABLE `approver_settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lth_competency_master`
--
ALTER TABLE `lth_competency_master`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lth_evaluations_v5`
--
ALTER TABLE `lth_evaluations_v5`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lth_evaluation_items_v5`
--
ALTER TABLE `lth_evaluation_items_v5`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lth_position_competencies`
--
ALTER TABLE `lth_position_competencies`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_data`
--
ALTER TABLE `sales_data`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_tickets`
--
ALTER TABLE `admin_tickets`
  ADD CONSTRAINT `admin_tickets_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `approval_requests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `approval_logs`
--
ALTER TABLE `approval_logs`
  ADD CONSTRAINT `approval_logs_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `approval_requests` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
