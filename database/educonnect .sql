-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 23, 2025 at 12:22 AM
-- Server version: 8.0.36-0ubuntu0.20.04.1
-- PHP Version: 8.1.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `educonnect`
--

-- --------------------------------------------------------

--
-- Table structure for table `assignment`
--

CREATE TABLE `assignment` (
  `id` int NOT NULL,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `description` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `teacher_id` int NOT NULL,
  `class_id` int NOT NULL,
  `deadline` datetime NOT NULL,
  `file` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `assignment`
--

INSERT INTO `assignment` (`id`, `title`, `description`, `teacher_id`, `class_id`, `deadline`, `file`, `created_at`, `updated_at`) VALUES
(1, 'dawitt', 'kffffffal ddjjjnjn', 1, 1, '2025-01-08 13:26:12', 'file/test', '2025-01-08 21:29:13', '2025-01-08 21:29:13'),
(3, 'dawitt', 'kffffffal ddjjjnjn', 1, 1, '2025-01-08 13:26:12', 'file/test', '2025-01-08 21:29:13', '2025-01-08 21:29:13'),
(4, 'kkm', 'jjj', 3, 1, '2025-01-21 18:26:00', 'uploads/1737300414_assignment_file', '2025-01-19 15:26:54', '2025-01-19 15:26:54'),
(5, 'rrr', 'cff', 3, 1, '2025-01-09 18:40:00', 'uploads/1737301222_assignment_file.docx', '2025-01-19 15:40:22', '2025-01-19 15:40:22'),
(6, 'mmnmlllrrrrrrr', 'nnnn', 3, 2, '2025-01-08 20:58:00', 'uploads/1737309512_assignment_file.docx', '2025-01-19 17:58:32', '2025-01-19 17:58:32');

-- --------------------------------------------------------

--
-- Table structure for table `assignment_submission`
--

CREATE TABLE `assignment_submission` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `assignment_id` int NOT NULL,
  `file_url` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `assignment_submission`
--

INSERT INTO `assignment_submission` (`id`, `user_id`, `assignment_id`, `file_url`, `created_at`, `updated_at`) VALUES
(2, 2, 6, 'uploads/submission_67893890a525d5.98150177.docx', '2025-01-16 16:49:20', '2025-01-16 16:49:20'),
(3, 4, 6, 'uploads/submission_67893890a525d5.98150177.docx', '2025-01-16 16:49:20', '2025-01-16 16:49:20'),
(4, 2, 5, 'uploads/submission_678f4bf3141869.94988338.docx', '2025-01-21 07:25:39', '2025-01-21 07:25:39');

-- --------------------------------------------------------

--
-- Table structure for table `class`
--

CREATE TABLE `class` (
  `id` int NOT NULL,
  `class_name` varchar(20) NOT NULL,
  `teacher_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `class`
--

INSERT INTO `class` (`id`, `class_name`, `teacher_id`, `created_at`, `updated_at`) VALUES
(1, '1st year', 3, '2025-01-05 06:40:01', '2025-01-05 06:40:01'),
(2, '2nd year', 3, '2025-01-05 06:40:01', '2025-01-05 06:40:01'),
(4, '3rd year', 3, '2025-01-22 17:09:39', '2025-01-22 17:09:39');

-- --------------------------------------------------------

--
-- Table structure for table `discussion`
--

CREATE TABLE `discussion` (
  `id` int NOT NULL,
  `class_id` int NOT NULL,
  `user_id` int NOT NULL,
  `message` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `discussion`
--

INSERT INTO `discussion` (`id`, `class_id`, `user_id`, `message`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'hello here', '2025-01-20 09:40:28', '2025-01-20 09:40:28'),
(2, 1, 3, 'uhuhuh', '2025-01-20 10:17:20', '2025-01-20 10:17:20'),
(3, 1, 3, 'uhuhuh', '2025-01-20 10:17:41', '2025-01-20 10:17:41'),
(4, 1, 4, 'hello herefo', '2025-01-20 09:40:28', '2025-01-20 09:40:28'),
(10, 1, 3, 'uhuhuh', '2025-01-20 10:31:56', '2025-01-20 10:31:56'),
(11, 1, 3, 'uhuhuhkknknk', '2025-01-20 10:32:03', '2025-01-20 10:32:03'),
(12, 2, 3, 'uhuhuh', '2025-01-20 12:53:40', '2025-01-20 12:53:40'),
(13, 1, 2, 'again', '2025-01-20 18:28:27', '2025-01-20 18:28:27'),
(14, 1, 2, 'vfgfg', '2025-01-21 07:26:07', '2025-01-21 07:26:07');

-- --------------------------------------------------------

--
-- Table structure for table `grade`
--

CREATE TABLE `grade` (
  `id` int NOT NULL,
  `assignment_submission_id` int NOT NULL,
  `grade` int NOT NULL,
  `feedback` varchar(1000) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `grade`
--

INSERT INTO `grade` (`id`, `assignment_submission_id`, `grade`, `feedback`, `created_at`, `updated_at`) VALUES
(3, 2, 29, 'good job', '2025-01-20 14:01:24', '2025-01-20 14:01:24'),
(6, 3, 30, '111kjnjnj', '2025-01-20 16:52:35', '2025-01-20 16:52:35'),
(7, 4, 3, '', '2025-01-22 21:20:39', '2025-01-22 21:20:39');

-- --------------------------------------------------------

--
-- Table structure for table `resource`
--

CREATE TABLE `resource` (
  `id` int NOT NULL,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `file_url` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `class_id` int NOT NULL,
  `uploaded_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `resource`
--

INSERT INTO `resource` (`id`, `title`, `file_url`, `class_id`, `uploaded_by`, `created_at`, `updated_at`) VALUES
(1, 'titbhbk4', 'uploads/resource_1737567365_1eb14afae8467754', 1, 3, '2025-01-19 18:55:16', '2025-01-19 18:55:16'),
(2, 'knkkjjjjkkj', 'uploads/resource_1737568099_51e78a491130edf0.docx', 1, 3, '2025-01-19 19:43:49', '2025-01-19 19:43:49'),
(3, 'hjjjh', 'uploads/resource_1737568351_e0c44c7cb529c820.docx', 4, 3, '2025-01-22 17:52:31', '2025-01-22 17:52:31'),
(4, 'mnjnk', 'uploads/resource_1737568542_be5f97f8948316df.docx', 4, 3, '2025-01-22 17:55:42', '2025-01-22 17:55:42'),
(7, 'mhrheljkn', 'uploads/resource_1737579631_83d295d2569642f0.docx', 4, 3, '2025-01-22 21:00:31', '2025-01-22 21:00:31'),
(8, 'mnkjnk', 'uploads/resource_1737580106_b7096d6ee2aa49d2.docx', 4, 3, '2025-01-22 21:08:26', '2025-01-22 21:08:26');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `class` int DEFAULT NULL,
  `role` enum('teacher','student','administrator','') NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `first_name`, `last_name`, `class`, `role`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'abebe', 'admin', NULL, 'administrator', 'abekebe@gmail.com', '$2y$10$jvP3mOUjD.3/YG3YoHBJTen5Dn4/VY3GJbm7QFcRYsGYw5ppQsyoO', '2025-01-05 06:38:46', '2025-01-05 06:38:46'),
(2, 'dawit', 'kal', 1, 'student', 'dave@gmail.com', '$2y$10$jvP3mOUjD.3/YG3YoHBJTen5Dn4/VY3GJbm7QFcRYsGYw5ppQsyoO', '2025-01-06 20:34:35', '2025-01-06 20:34:35'),
(3, 'abebe', 'kebede', NULL, 'teacher', 'abekebe1@gmail.com', '$2y$10$jvP3mOUjD.3/YG3YoHBJTen5Dn4/VY3GJbm7QFcRYsGYw5ppQsyoO', '2025-01-05 06:38:46', '2025-01-05 06:38:46'),
(4, 'dawit', 'kalhgygyg', 1, 'student', 'dave1@gmail.com', '$2y$10$jvP3mOUjD.3/YG3YoHBJTen5Dn4/VY3GJbm7QFcRYsGYw5ppQsyoO', '2025-01-06 20:34:35', '2025-01-06 20:34:35'),
(15, 'abebe', 'teacher', NULL, 'teacher', 'abekebe91@gmail.com', '$2y$10$jvP3mOUjD.3/YG3YoHBJTen5Dn4/VY3GJbm7QFcRYsGYw5ppQsyoO', '2025-01-05 06:38:46', '2025-01-05 06:38:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assignment`
--
ALTER TABLE `assignment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assignment_class` (`class_id`),
  ADD KEY `assignment_teacher` (`teacher_id`);

--
-- Indexes for table `assignment_submission`
--
ALTER TABLE `assignment_submission`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assignment_submission_assignment` (`assignment_id`),
  ADD KEY `assignment_submission_user` (`user_id`);

--
-- Indexes for table `class`
--
ALTER TABLE `class`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_class_teacher_user` (`teacher_id`);

--
-- Indexes for table `discussion`
--
ALTER TABLE `discussion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `discussion_user` (`user_id`),
  ADD KEY `discussion_class` (`class_id`);

--
-- Indexes for table `grade`
--
ALTER TABLE `grade`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grade_assignment_submission` (`assignment_submission_id`);

--
-- Indexes for table `resource`
--
ALTER TABLE `resource`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resource_class` (`class_id`),
  ADD KEY `resource_teacher_user` (`uploaded_by`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_student_class` (`class`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assignment`
--
ALTER TABLE `assignment`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `assignment_submission`
--
ALTER TABLE `assignment_submission`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `class`
--
ALTER TABLE `class`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `discussion`
--
ALTER TABLE `discussion`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `grade`
--
ALTER TABLE `grade`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `resource`
--
ALTER TABLE `resource`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assignment`
--
ALTER TABLE `assignment`
  ADD CONSTRAINT `assignment_class` FOREIGN KEY (`class_id`) REFERENCES `class` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `assignment_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `assignment_submission`
--
ALTER TABLE `assignment_submission`
  ADD CONSTRAINT `assignment_submission_assignment` FOREIGN KEY (`assignment_id`) REFERENCES `assignment` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `assignment_submission_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `class`
--
ALTER TABLE `class`
  ADD CONSTRAINT `fk_class_teacher_user` FOREIGN KEY (`teacher_id`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `discussion`
--
ALTER TABLE `discussion`
  ADD CONSTRAINT `discussion_class` FOREIGN KEY (`class_id`) REFERENCES `class` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `discussion_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `grade`
--
ALTER TABLE `grade`
  ADD CONSTRAINT `grade_assignment_submission` FOREIGN KEY (`assignment_submission_id`) REFERENCES `assignment_submission` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `resource`
--
ALTER TABLE `resource`
  ADD CONSTRAINT `resource_class` FOREIGN KEY (`class_id`) REFERENCES `class` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `resource_teacher_user` FOREIGN KEY (`uploaded_by`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_student_class` FOREIGN KEY (`class`) REFERENCES `class` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
