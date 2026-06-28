-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 14, 2026 at 06:46 AM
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
-- Database: `ccms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `admin_name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(8, 'Super Admin', 'admin@ccms.com', '$2y$10$Tg8Fsg5OnW6UM.cX/DOHiOUyykqY.zuDia4CbmVNiuj3RKkwOmThC', '2026-02-19 04:09:35', '2026-02-19 04:09:35');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `complaint_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `category` enum('Infrastructure','Academic','Billing','Others') NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `priority` enum('High','Medium','Low') DEFAULT 'Medium',
  `is_anonymous` tinyint(1) DEFAULT 0,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `assigned_to` int(11) DEFAULT NULL,
  `identity_request_status` enum('none','requested','approved','rejected') DEFAULT 'none'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`complaint_id`, `student_id`, `category`, `title`, `description`, `priority`, `is_anonymous`, `status`, `created_at`, `assigned_to`, `identity_request_status`) VALUES
(2, 1, 'Infrastructure', 'TESTING OF complain', 'ASDFGHJKLBNM', 'Medium', 0, 'pending', '2026-02-27 07:16:45', NULL, 'none'),
(3, 1, 'Infrastructure', 'Class room fan is not working', 'SY BCA class one celling fan is not working, it\'s hot in the class.', 'Medium', 0, 'pending', '2026-02-27 08:57:45', NULL, 'none'),
(4, 9, 'Infrastructure', 'Need A/c', 'its hot in here, we need ac', 'Medium', 0, 'in_progress', '2026-02-27 11:02:44', 1, 'none'),
(5, 10, 'Infrastructure', 'canteen is not clean', 'not clean food ', 'Medium', 0, 'resolved', '2026-03-06 06:58:17', 1, 'none'),
(6, 1, 'Infrastructure', 'Bill receipt is not given ', 'Bill receipt is not given to our student of our class', 'Medium', 0, 'pending', '2026-03-12 15:21:05', 2, 'none'),
(7, 1, 'Infrastructure', 'Fan is not working properly', 'Fan is not working properly in new building', 'High', 1, 'in_progress', '2026-03-12 15:43:34', 2, 'approved'),
(8, 9, 'Academic', 'ABC', 'sdghgbdf dffgdfg', 'High', 1, 'escalated', '2026-03-12 16:05:36', 1, 'approved'),
(9, 1, 'Infrastructure', 'Class fan is not working', 'Class fan is not working properly.', 'High', 1, 'pending', '2026-03-13 05:57:23', 1, 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_assignments`
--

CREATE TABLE `complaint_assignments` (
  `assignment_id` int(11) NOT NULL,
  `complaint_id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `assigned_by` int(11) NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('assigned','in_progress','resolved') DEFAULT 'assigned'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaint_assignments`
--

INSERT INTO `complaint_assignments` (`assignment_id`, `complaint_id`, `faculty_id`, `assigned_by`, `assigned_at`, `status`) VALUES
(1, 4, 1, 0, '2026-03-02 15:54:06', 'in_progress'),
(2, 4, 1, 0, '2026-03-02 16:06:55', ''),
(3, 5, 1, 0, '2026-03-06 07:00:52', 'resolved'),
(4, 4, 1, 8, '2026-03-09 06:23:18', 'assigned'),
(5, 6, 2, 8, '2026-03-12 15:29:31', 'assigned'),
(6, 7, 2, 8, '2026-03-12 15:44:44', 'in_progress'),
(7, 8, 1, 8, '2026-03-12 16:06:06', ''),
(8, 9, 1, 8, '2026-03-13 05:57:52', 'assigned');

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `faculty_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `department` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`faculty_id`, `full_name`, `email`, `phone`, `department`, `password`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Priya', 'priya@college.com', '9876543210', 'BCA', '$2y$10$gH2Yh4jThEQPEJPw0Ztw5OgIN7aseTzKTbzBzhW55Ubaq4R6hdPDm', 'active', '2026-03-02 13:54:27', '2026-03-02 13:54:27'),
(2, 'Diksha Prabhu', 'diksha@college.com', '9876543211', 'BCA', '$2y$10$9xwoex8XjniyTuV5CZC0oOCayAAcyHTQGuAfAmy1Z4q62OZ0M9emy', 'active', '2026-03-12 15:28:19', '2026-03-12 15:28:19');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `admission_id` varchar(50) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `full_name`, `admission_id`, `department`, `email`, `phone`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Tuhin Ghorui', '2405034', 'cs', 'tuhinghorui553@gmail.com', '8767979421', '$2y$10$1YiMbUUkbwaHtbd3RqnOj.vowAMcKYZu/HRA8/5GwU2B6T6TgxOi.', '2026-02-09 17:39:49', '2026-02-09 17:39:49'),
(2, 'Jon banega don', '2405080', 'cs', 'jonbanagadon@gmail.com', '8767979426', '$2y$10$vujxuLSJKLVijxKxhqpnCuxYHjZKky.5wYjEYHDbBpRPcpgGDR8a2', '2026-02-09 18:05:02', '2026-02-09 18:05:02'),
(3, 'Modi', '2405099', 'cs', 'modi@gmail.com', '2345678910', '$2y$10$EOOBKSf/3K/5Z5i4KfsppeOMEiGVT1ackccjQ9rqhAgn2Lm5cZnEe', '2026-02-10 11:35:54', '2026-02-10 12:30:24'),
(4, 'Raghunandan gaude', '2405021', 'cs', 'raghunandangaude24@gmail.com', '6785943201', '$2y$10$lSnutJJSCO0LhKJEfX7wMenzf2GxHhp1XhFqIAJbf.Q8nGvnz.8nS', '2026-02-11 04:15:21', '2026-02-11 04:15:21'),
(5, '1234', '240503', 'cs', 'dom@gmail.com', '4567890321', '$2y$10$o8lnrTqZunatwVcEZofsP.mM8ZnMxfM4iI8VN19vrLEwVslvxx/1K', '2026-02-13 05:46:07', '2026-02-13 05:46:07'),
(6, 'Souham Naik', '2405031', 'cs', 'souhamnaik123@gmail.com', '6785943201', '$2y$10$WW3EBx9L7w0ntL6znd7wmOQfhu0slFOBJGSNcVTktDDMAa45ZqJ7W', '2026-02-19 05:24:47', '2026-02-19 05:24:47'),
(7, 'suraj rai', '2405033', 'cs', 'surajrai123@gmail.com', '0000000000', '$2y$10$9paL2dM0Ta2Q9hdAKP/Kc.iOyqItIn7WxUsvpS6PauCn/re32cbei', '2026-02-27 04:01:27', '2026-02-27 04:01:27'),
(8, '122344', '34354331', 'cs', '123334@dsfv', '1234567890', '$2y$10$t3mw7xPS6XCKean8rv//o.aYuSJJYTwxZV.w1qPw6qTmW0MGPJ9.O', '2026-02-27 05:50:05', '2026-02-27 05:50:05'),
(9, 'Gaurav', '2405012', 'cs', 'gaurav@gmail.com', '8765432190', '$2y$10$uujilM8hETrNrDFCalXHVOnQDntECoKCp1DeKy8sBEta34bpw0oR6', '2026-02-27 11:02:06', '2026-02-27 11:02:06'),
(10, 'Soham Goankar', '2405029', 'cs', 'sohomgoankar@gmail.com', '9876543256', '$2y$10$tPFw8K1DkhzfN8zaiDu7xOaRaffVx9HVFuIZahXOrhK/yRxwNN.2O', '2026-03-06 06:55:46', '2026-03-06 06:55:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`complaint_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `complaint_assignments`
--
ALTER TABLE `complaint_assignments`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `complaint_id` (`complaint_id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`faculty_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `complaint_assignments`
--
ALTER TABLE `complaint_assignments`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `faculty_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`);

--
-- Constraints for table `complaint_assignments`
--
ALTER TABLE `complaint_assignments`
  ADD CONSTRAINT `complaint_assignments_ibfk_1` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`complaint_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `complaint_assignments_ibfk_2` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
