-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 28, 2025 at 11:52 PM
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
-- Database: `etms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_info`
--

CREATE TABLE `admin_info` (
  `admin_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `admin_fname` varchar(100) NOT NULL,
  `admin_midinit` char(1) DEFAULT NULL,
  `admin_lname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_info`
--

INSERT INTO `admin_info` (`admin_id`, `user_id`, `admin_fname`, `admin_midinit`, `admin_lname`) VALUES
(1, 1, 'Maria', 'D', 'Santos'),
(2, 5, 'Irish', 'A', 'Villanueva'),
(8, 21, 'Gail', 'A', 'Garcia'),
(9, 25, 'Sara', 'B', 'Santos');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `attendance_status` enum('Present','Absent','Late') DEFAULT 'Present',
  `session_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`attendance_id`, `enrollment_id`, `attendance_date`, `attendance_status`, `session_time`) VALUES
(1, 1, '2025-11-01', 'Present', '09:00:00'),
(2, 2, '2025-11-05', 'Late', '13:05:00'),
(4, 4, '2025-11-08', 'Present', '08:00:00'),
(5, 1, '2025-10-27', 'Present', '09:00:00'),
(6, 1, '2025-10-27', 'Late', '09:00:00'),
(7, 1, '2025-10-27', 'Late', '09:00:00'),
(8, 1, '2025-10-27', 'Present', '09:00:00'),
(9, 1, '2025-10-27', 'Present', '09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `course_title` varchar(150) NOT NULL,
  `course_description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `admin_id`, `course_title`, `course_description`, `created_at`) VALUES
(1, 1, 'Effective Communication', 'Improve communication and interpersonal skills for better teamwork.', '2025-10-24 00:28:55'),
(2, 1, 'Time Management', 'Learn strategies for prioritizing tasks and managing work schedules efficiently.', '2025-10-24 00:28:55'),
(3, 2, 'Workplace Ethics', 'Understand professional conduct and ethics in corporate environments.', '2025-10-24 00:28:55');

-- --------------------------------------------------------

--
-- Table structure for table `employee_info`
--

CREATE TABLE `employee_info` (
  `employee_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `emp_fname` varchar(100) NOT NULL,
  `emp_midinit` char(1) DEFAULT NULL,
  `emp_lname` varchar(100) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_info`
--

INSERT INTO `employee_info` (`employee_id`, `user_id`, `emp_fname`, `emp_midinit`, `emp_lname`, `department`, `position`, `contact_number`) VALUES
(1, 3, 'Pollene', 'M', 'De Chavez', 'Sales', 'Representative', '09184561234'),
(2, 6, 'Reya', 'E', 'Espiritu', 'HR', 'Assistant', '09195551234'),
(6, 23, 'Reyniel', 'M', 'Delos Reyes', 'Recruitment', 'Recruitment Specialist', '09630007876'),
(7, 24, 'Kim', 'H', 'ALDA', 'Recruitment', 'Recruitment Specialist', '09630007875'),
(8, 27, 'Lira', 'C', 'Balmes', 'Recruitment', 'Recruitment Specialist', '09630007875');

-- --------------------------------------------------------

--
-- Table structure for table `employee_progress`
--

CREATE TABLE `employee_progress` (
  `progress_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `progress_percent` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `enrollment_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `session_id` int(11) NOT NULL,
  `enrollment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Enrolled','Completed','Cancelled') DEFAULT 'Enrolled'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`enrollment_id`, `employee_id`, `course_id`, `session_id`, `enrollment_date`, `status`) VALUES
(1, 1, 1, 1, '2025-10-24 00:28:55', 'Enrolled'),
(2, 1, 1, 3, '2025-10-24 00:28:55', 'Enrolled'),
(4, 2, 1, 4, '2025-10-24 00:28:55', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `report_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `generated_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `report_type` enum('Attendance','Progress','Training Summary') NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`report_id`, `admin_id`, `generated_date`, `report_type`, `description`) VALUES
(1, 1, '2025-10-24 00:28:55', 'Attendance', 'Attendance report for November sessions.'),
(2, 2, '2025-10-24 00:28:55', 'Progress', 'Employee progress summary for Q4 2025.'),
(3, 2, '2025-10-24 00:28:55', 'Training Summary', 'Summary of all sessions conducted by trainers.');

-- --------------------------------------------------------

--
-- Table structure for table `trainer_info`
--

CREATE TABLE `trainer_info` (
  `trainer_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `trainer_fname` varchar(100) NOT NULL,
  `trainer_midinit` char(1) DEFAULT NULL,
  `trainer_lname` varchar(100) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `trainer_email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainer_info`
--

INSERT INTO `trainer_info` (`trainer_id`, `user_id`, `trainer_fname`, `trainer_midinit`, `trainer_lname`, `contact_number`, `trainer_email`) VALUES
(1, 2, 'Ruzzle', 'T', 'Lopez', '09171234567', ''),
(2, 4, 'Kevin', 'J', 'Reyes', '09281234568', ''),
(3, 22, 'CZARA', 'J', 'ALDA', '09859905337', 'czarajoy@gmail.com'),
(4, 26, 'James', 'S', 'Villanueva', '0987907653', '');

-- --------------------------------------------------------

--
-- Table structure for table `training_sessions`
--

CREATE TABLE `training_sessions` (
  `session_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `session_title` varchar(150) NOT NULL,
  `session_date` date NOT NULL,
  `session_time` time NOT NULL,
  `status` enum('Scheduled','Completed','Cancelled') DEFAULT 'Scheduled'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `training_sessions`
--

INSERT INTO `training_sessions` (`session_id`, `course_id`, `trainer_id`, `session_title`, `session_date`, `session_time`, `status`) VALUES
(1, 1, 1, 'Communication Basics', '2025-11-01', '09:00:00', 'Scheduled'),
(3, 2, 2, 'Time Management Workshop', '2025-11-05', '13:00:00', 'Scheduled'),
(4, 3, 3, 'Corporate Ethics Seminars', '2025-11-08', '08:00:00', 'Scheduled');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','trainer','employee') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin@etms.com', 'admin123', 'admin', '2025-10-24 00:28:55', '2025-10-24 00:28:55'),
(2, 'trainer@etms.com', 'trainer123', 'trainer', '2025-10-24 00:28:55', '2025-10-24 00:28:55'),
(3, 'employee@etms.com', 'employee123', 'employee', '2025-10-24 00:28:55', '2025-10-24 00:28:55'),
(4, 'ruzzle@gmail.com', 'trainer456', 'trainer', '2025-10-24 00:28:55', '2025-10-24 00:28:55'),
(5, 'irishalda122@gmail.com', '$2y$10$O5HFfAAiBWqQchrJMfV8zu069p3dQ03RDKKCJsSw.JBQmH8QgSWTW', 'admin', '2025-10-24 00:28:55', '2025-10-25 10:33:30'),
(6, 'pj@yahoo.com', '$2y$10$6xyU4hjCALecfedOgSs9XO.hWlocGgvL3PieRx/Q9U2BaP8/Pp6vm', 'employee', '2025-10-24 00:28:55', '2025-10-25 10:34:57'),
(21, 'gail@gmail.com', '$2y$10$kaVG82qYZl1r3dT/xMqVqOjdAnbuvskarwafQ8qQmizJkp5dlm/U.', 'admin', '2025-10-24 04:21:51', '2025-10-24 04:21:51'),
(22, 'czarajoy@gmail.com', '$2y$10$gs/JaPAWwPzdZSzKZ8cfA.kBnFz1RdSzaPeUX4mPg7y5H4c14mRaG', 'trainer', '2025-10-24 05:50:37', '2025-10-24 05:50:37'),
(23, 'inyel@yahoo.com', '$2y$10$yhQenPaqVG2v8yQzC5.0ce04U3Qu2eH838JvnqSHnT1ww1rv9qT82', 'employee', '2025-10-24 05:56:35', '2025-10-24 05:56:35'),
(24, 'KIM@yahoo.com', '$2y$10$HqAnQ3S65xgif745X5SBsuWhJ6eYpuUPpyPSr.GroZrrjm2YWC4si', 'employee', '2025-10-26 06:08:02', '2025-10-26 06:08:02'),
(25, 'sara1@gmail.com', '$2y$10$XIYvWRKWqDK4y0hqCK2aI.gvlRoykjuMKCiOLLljCd259sRIa.kba', 'admin', '2025-10-27 05:22:02', '2025-10-27 05:22:02'),
(26, 'villanueva@gmail.com', '$2y$10$aZxfr9r.UkFsgKNHjoZGn.Vjxv1a8Sra3RwnV4kekK9USo1EBX/.G', 'trainer', '2025-10-27 05:43:14', '2025-10-27 05:43:14'),
(27, 'lira@yahoo.com', '$2y$10$hyXumFvOSLbuZ22WdSNb4er/AxBTA0kF8DAdKh7bzqmayrrkY2gOe', 'employee', '2025-10-27 17:39:46', '2025-10-27 17:39:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_info`
--
ALTER TABLE `admin_info`
  ADD PRIMARY KEY (`admin_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD KEY `enrollment_id` (`enrollment_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `employee_info`
--
ALTER TABLE `employee_info`
  ADD PRIMARY KEY (`employee_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `employee_progress`
--
ALTER TABLE `employee_progress`
  ADD PRIMARY KEY (`progress_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `session_id` (`session_id`),
  ADD KEY `fk_enrollments_course` (`course_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `trainer_info`
--
ALTER TABLE `trainer_info`
  ADD PRIMARY KEY (`trainer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `training_sessions`
--
ALTER TABLE `training_sessions`
  ADD PRIMARY KEY (`session_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `trainer_id` (`trainer_id`);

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
-- AUTO_INCREMENT for table `admin_info`
--
ALTER TABLE `admin_info`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `employee_info`
--
ALTER TABLE `employee_info`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `employee_progress`
--
ALTER TABLE `employee_progress`
  MODIFY `progress_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `trainer_info`
--
ALTER TABLE `trainer_info`
  MODIFY `trainer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `training_sessions`
--
ALTER TABLE `training_sessions`
  MODIFY `session_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_info`
--
ALTER TABLE `admin_info`
  ADD CONSTRAINT `admin_info_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`enrollment_id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin_info` (`admin_id`) ON DELETE SET NULL;

--
-- Constraints for table `employee_info`
--
ALTER TABLE `employee_info`
  ADD CONSTRAINT `employee_info_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `employee_progress`
--
ALTER TABLE `employee_progress`
  ADD CONSTRAINT `employee_progress_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employee_info` (`employee_id`);

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employee_info` (`employee_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`session_id`) REFERENCES `training_sessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_enrollments_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin_info` (`admin_id`) ON DELETE CASCADE;

--
-- Constraints for table `trainer_info`
--
ALTER TABLE `trainer_info`
  ADD CONSTRAINT `trainer_info_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `training_sessions`
--
ALTER TABLE `training_sessions`
  ADD CONSTRAINT `training_sessions_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `training_sessions_ibfk_2` FOREIGN KEY (`trainer_id`) REFERENCES `trainer_info` (`trainer_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
