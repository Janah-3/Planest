-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 21, 2024 at 09:49 AM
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
-- Database: `final_case13`
--

-- --------------------------------------------------------

--
-- Table structure for table `avatar`
--

CREATE TABLE `avatar` (
  `avatar_id` int(11) NOT NULL,
  `avatar_name` varchar(255) NOT NULL,
  `avatar_image` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `avatar`
--

INSERT INTO `avatar` (`avatar_id`, `avatar_name`, `avatar_image`) VALUES
(1, 'male', 'male.jpeg'),
(2, 'female', 'female.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category_name`) VALUES
(1, 'bug'),
(2, 'task'),
(3, 'improvement');

-- --------------------------------------------------------

--
-- Table structure for table `comment`
--

CREATE TABLE `comment` (
  `comment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `comment` longtext NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comment`
--

INSERT INTO `comment` (`comment_id`, `user_id`, `task_id`, `comment`, `user_name`, `created_at`) VALUES
(33, 9, 32, 'cool', 'Sama', '2024-08-14 02:02:37'),
(34, 9, 33, 'first comments', 'Sama', '2024-08-19 01:47:01'),
(35, 9, 33, 'second comment', 'Sama', '2024-08-19 01:47:11'),
(38, 9, 60, 'nicecc32', 'sama', '2024-08-21 07:21:47'),
(39, 9, 61, 'cool', 'sama', '2024-08-21 07:34:39');

-- --------------------------------------------------------

--
-- Table structure for table `plan`
--

CREATE TABLE `plan` (
  `plan_id` int(11) NOT NULL,
  `plan_name` varchar(255) NOT NULL,
  `members` int(11) NOT NULL,
  `price` float NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plan`
--

INSERT INTO `plan` (`plan_id`, `plan_name`, `members`, `price`, `description`) VALUES
(1, 'plan 1', 4, 100, 'For individuals or small teams just getting started with basic project management and task\r\n                tracking needs.'),
(2, 'plan 2', 6, 120, 'For larger teams with professional needs including customization, advanced support'),
(3, 'plan3', 10, 900, 'For large organizations needing comprehensive solutions with enterprise-grade features'),
(4, 'plan 4', 15, 1400, 'For growing teams needing more features like collaboration tools and integrations.');

-- --------------------------------------------------------

--
-- Table structure for table `priority`
--

CREATE TABLE `priority` (
  `priority_id` int(11) NOT NULL,
  `priority_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `priority`
--

INSERT INTO `priority` (`priority_id`, `priority_name`) VALUES
(1, 'Very High'),
(2, 'High'),
(3, 'Moderate'),
(4, 'Low'),
(5, 'Very Low');

-- --------------------------------------------------------

--
-- Table structure for table `project`
--

CREATE TABLE `project` (
  `project_id` int(11) NOT NULL,
  `project_name` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project`
--

INSERT INTO `project` (`project_id`, `project_name`, `user_id`) VALUES
(8, 'project seif', 9),
(10, 'test search', 9),
(11, 'test el create', 9),
(12, 'test create 2', 9),
(16, 'testinglast20', 9),
(17, 'test side', 9),
(19, 'new', 7),
(24, 'project 4', 11),
(25, 'project 4', 11),
(26, 'project1000', 11),
(29, 'testsama', 9),
(30, 'test sama', 9),
(32, 'testsama18', 9),
(33, 'refresh', 9);

-- --------------------------------------------------------

--
-- Table structure for table `project members`
--

CREATE TABLE `project members` (
  `promembers_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `project_id` int(11) NOT NULL,
  `member` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project members`
--

INSERT INTO `project members` (`promembers_id`, `user_id`, `project_id`, `member`) VALUES
(7, 10, 16, NULL),
(8, 11, 17, NULL),
(11, NULL, 19, 'one@gmail.com'),
(12, NULL, 19, 'two@gmail.com'),
(13, NULL, 19, 'three@gmail.com'),
(14, 10, 19, ''),
(15, 9, 19, ''),
(17, 12, 19, 'sasooooof@gmail.com'),
(19, NULL, 19, 'testtask@gmail.com'),
(21, NULL, 8, 'aa3@gmail.com'),
(27, NULL, 19, 'test13@gmail.com'),
(29, 16, 8, 'sasof3@yahoo.com'),
(46, NULL, 10, '4@gmail.com'),
(47, NULL, 10, 'duo@gmail.com'),
(48, NULL, 10, 'tre@gmail.com'),
(51, 15, 8, '');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`role_id`, `role_name`) VALUES
(1, 'leader'),
(2, 'member');

-- --------------------------------------------------------

--
-- Table structure for table `sprint`
--

CREATE TABLE `sprint` (
  `sprint_id` int(11) NOT NULL,
  `sprint_name` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `user_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `sprint_status_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sprint`
--

INSERT INTO `sprint` (`sprint_id`, `sprint_name`, `start_date`, `end_date`, `user_id`, `project_id`, `sprint_status_id`) VALUES
(14, 'test', '2024-08-07', '2024-08-08', 7, 8, 2),
(15, 'test18', '2024-08-08', '2024-08-16', 9, 8, 1),
(28, 'test create', '2024-08-15', '2024-08-16', 9, 8, 1),
(29, 'test321', '2024-08-16', '2024-08-17', 9, 8, 1),
(30, 'test awel project', '2024-08-16', '2024-08-17', 9, 8, 1),
(31, 'test 2 project', '2024-08-16', '2024-08-17', 9, 8, 1),
(32, 'test651651651', '2024-08-16', '2024-08-17', 9, 8, 1),
(33, 'testing1813', '2024-08-16', '2024-08-17', 9, 8, 1),
(34, 'project2', '2024-08-14', '2024-08-15', 9, 10, 1),
(35, 'test1990', '2024-08-15', '2024-08-16', 9, 8, 1),
(37, 'final', '2024-08-15', '2024-08-23', 9, 8, 1),
(38, 'create last sprint final', '2024-08-19', '2024-08-20', 9, 8, 1),
(41, 'sprint 5', '2024-08-01', '2024-08-25', 11, 16, 1),
(42, 'new', '2024-08-20', '2024-09-01', 7, 19, 1),
(43, '2', '2024-08-20', '2024-08-28', 7, 19, 1),
(44, '3', '2024-08-20', '2024-09-01', 7, 19, 1),
(47, 'today', '2024-08-21', '2024-09-04', 9, 8, 1),
(48, 'newwww', '2024-08-21', '2024-08-30', 9, 8, 2);

-- --------------------------------------------------------

--
-- Table structure for table `sprint_status`
--

CREATE TABLE `sprint_status` (
  `sprint_status_id` int(11) NOT NULL,
  `sprint_status_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sprint_status`
--

INSERT INTO `sprint_status` (`sprint_status_id`, `sprint_status_name`) VALUES
(1, 'To do'),
(2, 'In progress'),
(3, 'Done');

-- --------------------------------------------------------

--
-- Table structure for table `status`
--

CREATE TABLE `status` (
  `status_id` int(11) NOT NULL,
  `status_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `status`
--

INSERT INTO `status` (`status_id`, `status_name`) VALUES
(1, 'To do'),
(2, 'In progress'),
(3, 'Done');

-- --------------------------------------------------------

--
-- Table structure for table `task`
--

CREATE TABLE `task` (
  `task_id` int(11) NOT NULL,
  `descreption` longtext NOT NULL,
  `name` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `sprint_id` int(11) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `prio_id` int(11) NOT NULL,
  `reporter_id` int(11) NOT NULL,
  `assignee_id` int(11) DEFAULT NULL,
  `status_id` int(11) NOT NULL,
  `file` varchar(255) DEFAULT NULL,
  `assignee_email` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task`
--

INSERT INTO `task` (`task_id`, `descreption`, `name`, `start_date`, `end_date`, `sprint_id`, `cat_id`, `prio_id`, `reporter_id`, `assignee_id`, `status_id`, `file`, `assignee_email`, `label`) VALUES
(32, 'helloooo', 'testtt', '2024-08-07', '2024-08-08', 14, 2, 4, 9, 9, 3, 'last erd.png', 'saifmonim1313@gmail.com', 'IT'),
(33, 'tes', 'tes', '2024-08-14', '2024-08-15', 14, 2, 1, 7, 9, 2, 'erd.png', 'saifmonim1313@gmail.com', 'IT'),
(34, 'ay haga', 'ay haga', '2024-08-14', '2024-08-16', 14, 2, 1, 7, 9, 3, '2.jpg', 'saifmonim1313@gmail.com', 'Software'),
(35, 'test time', 'timeee', '2024-08-18', '2024-08-22', 14, 2, 3, 7, 9, 3, 'erd.png', 'saifmonim1313@gmail.com', 'IT'),
(36, 'very low', 'very low', '2024-08-19', '2024-08-21', 14, 3, 5, 7, 9, 3, 'golden.png', 'saifmonim1313@gmail.com', 'IT'),
(42, 'mlm', 'task508', '2024-08-03', '2024-08-07', 41, 3, 5, 11, 10, 1, '', ' ', 'marketing'),
(46, 'test', 'task form last2', '2024-08-22', '2024-08-25', 42, 1, 1, 7, 10, 1, '', ' ', 'IT'),
(47, 'test', 'image', '2024-08-22', '2024-08-24', 42, 1, 1, 7, 10, 1, 'Acrylic on Canvas.png', ' ', 'IT'),
(48, 'test', 'image2', '2024-08-22', '2024-08-25', 42, 1, 1, 7, 10, 1, 'bench2.jpg', ' ', 'IT'),
(49, 'test', 'file', '2024-08-23', '2024-08-25', 42, 1, 1, 7, 10, 1, 'Aquatic dreamscape.png', ' ', 'IT'),
(51, 'test out side', 'test out side', '2024-08-21', '2024-08-25', 42, 1, 1, 9, NULL, 1, '', 'one@gmail.com', 'IT'),
(52, '2024', 'test out side2020', '2024-08-22', '2024-08-24', 42, 1, 1, 9, NULL, 1, '', 'one@gmail.com', 'IT'),
(53, 'test', 'test out side202032032', '2024-08-22', '2024-08-24', 42, 1, 1, 9, 10, 1, 'Aquatic dreamscape.png', ' ', 'IT'),
(54, 'Test', 'test sasof', '2024-08-22', '2024-08-24', 42, 2, 5, 7, 12, 1, 'bench2.jpg', 'sasooooof@gmail.com ', 'IT'),
(55, 'habal', 'ay habaaal', '2024-08-22', '2024-08-24', 42, 3, 4, 12, NULL, 1, '', 'three@gmail.com', 'IT'),
(56, 'test', 'by me2020', '2024-08-22', '2024-08-24', 42, 1, 1, 9, NULL, 1, '', 'testtask@gmail.com', 'IT'),
(57, 'test', 'task1', '2024-08-21', '2024-08-22', 37, 1, 1, 9, NULL, 1, '', 'aa@gmail.com', 'IT'),
(58, 'test', 'task2', '2024-08-21', '2024-08-22', 37, 1, 1, 9, NULL, 1, '', 'aa2@gmail.com', 'IT'),
(59, 'testing', 'sasof', '2024-08-23', '2024-08-24', 47, 1, 1, 9, 16, 1, 'task 5.pdf', 'sasof3@yahoo.com ', 'IT'),
(60, 'test', 'suhaila', '2024-08-22', '2024-08-24', 48, 1, 1, 9, 15, 2, 'Acrylic on Canvas.png', 'suhailashaheen67@gmail.com ', 'IT'),
(61, 'test', 'sasof3', '2024-08-22', '2024-08-23', 48, 1, 1, 9, 16, 3, 'Aquatic dreamscape.png', 'sasof3@yahoo.com ', 'IT');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_phone` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `avatar_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `gender` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `user_name`, `user_email`, `user_phone`, `user_password`, `avatar_id`, `role_id`, `plan_id`, `gender`) VALUES
(7, 'seifmem3mm', 'saifmonim1313@gmail.com', '01121407873', '$2y$10$VNclRyS/3XJrbjJJWsXlteoJs18jrq/Eb7G80nBh7GG2t3YPTpGKO', 1, 2, 4, 'Male'),
(9, 'sama', 'saifmonim13@gmail.com', '01121407873', '$2y$10$WR6YdRf8sIYdmRwlbBt4FefSbpMEa0O5UUxKLybePCdFuuU38vLka', 2, 1, NULL, 'Female'),
(10, 'samahisham', 'samashaheenn776@gmail.com', '01121407873', '$2y$10$QKOPzy8YVH8hZEmunwhTo.7vodKG7IJC6bAw7SKPocPdmENLGPDW2', 2, 1, NULL, 'Female'),
(11, 'jana', 'jana.ayoub.004@gmail.com', '01019715441', '$2y$10$UDB1R73KnHQYfoyS4BpD0uY4.e5wNagv5hgIb/qmRcl1ziakCCnHO', 2, 1, 2, 'Female'),
(12, 'charles', 'sasooooof@gmail.com', '01121407873', '$2y$10$CSxnWrdDnJP3X4QvLrB0Yu/V8zLlcAQsWTGKF0hwXJUU7xbi3OPLq', 1, 1, NULL, 'Male'),
(15, 'suhaila', 'suhailashaheen67@gmail.com', '01121407873', '$2y$10$DLVjVUibv2ME28AqzaG1..Rn6JDptGKT.qBrVVXqYKIognib9qQhG', 2, 1, NULL, 'Female'),
(16, 'seif', 'sasof3@yahoo.com', '01121407873', '$2y$10$GvkciIPprF6jVE0UE2F8p.TF/.nKGbSjxL0nnyagBdFppyT9JMir2', 1, 1, NULL, 'Male');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `avatar`
--
ALTER TABLE `avatar`
  ADD PRIMARY KEY (`avatar_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `task_id` (`task_id`);

--
-- Indexes for table `plan`
--
ALTER TABLE `plan`
  ADD PRIMARY KEY (`plan_id`);

--
-- Indexes for table `priority`
--
ALTER TABLE `priority`
  ADD PRIMARY KEY (`priority_id`);

--
-- Indexes for table `project`
--
ALTER TABLE `project`
  ADD PRIMARY KEY (`project_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `project members`
--
ALTER TABLE `project members`
  ADD PRIMARY KEY (`promembers_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `sprint`
--
ALTER TABLE `sprint`
  ADD PRIMARY KEY (`sprint_id`),
  ADD KEY `project_id` (`project_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `sprint_status_id` (`sprint_status_id`);

--
-- Indexes for table `sprint_status`
--
ALTER TABLE `sprint_status`
  ADD PRIMARY KEY (`sprint_status_id`);

--
-- Indexes for table `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`status_id`);

--
-- Indexes for table `task`
--
ALTER TABLE `task`
  ADD PRIMARY KEY (`task_id`),
  ADD KEY `sprint_id` (`sprint_id`),
  ADD KEY `cat_id` (`cat_id`),
  ADD KEY `prio_id` (`prio_id`),
  ADD KEY `reporter_id` (`reporter_id`),
  ADD KEY `user_id` (`assignee_id`),
  ADD KEY `statues_id` (`status_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `plan_id` (`plan_id`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `avatar_id` (`avatar_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `avatar`
--
ALTER TABLE `avatar`
  MODIFY `avatar_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `comment`
--
ALTER TABLE `comment`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `plan`
--
ALTER TABLE `plan`
  MODIFY `plan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `priority`
--
ALTER TABLE `priority`
  MODIFY `priority_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `project`
--
ALTER TABLE `project`
  MODIFY `project_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `project members`
--
ALTER TABLE `project members`
  MODIFY `promembers_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sprint`
--
ALTER TABLE `sprint`
  MODIFY `sprint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `sprint_status`
--
ALTER TABLE `sprint_status`
  MODIFY `sprint_status_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `status`
--
ALTER TABLE `status`
  MODIFY `status_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `task`
--
ALTER TABLE `task`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comment`
--
ALTER TABLE `comment`
  ADD CONSTRAINT `comment_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `comment_ibfk_2` FOREIGN KEY (`task_id`) REFERENCES `task` (`task_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `project`
--
ALTER TABLE `project`
  ADD CONSTRAINT `project_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `project members`
--
ALTER TABLE `project members`
  ADD CONSTRAINT `project members_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `project` (`project_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `project members_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sprint`
--
ALTER TABLE `sprint`
  ADD CONSTRAINT `sprint_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `project` (`project_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `sprint_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `sprint_ibfk_3` FOREIGN KEY (`sprint_status_id`) REFERENCES `sprint_status` (`sprint_status_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `task`
--
ALTER TABLE `task`
  ADD CONSTRAINT `task_ibfk_1` FOREIGN KEY (`sprint_id`) REFERENCES `sprint` (`sprint_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `task_ibfk_2` FOREIGN KEY (`cat_id`) REFERENCES `category` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `task_ibfk_3` FOREIGN KEY (`prio_id`) REFERENCES `priority` (`priority_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `task_ibfk_4` FOREIGN KEY (`reporter_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `task_ibfk_5` FOREIGN KEY (`assignee_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `task_ibfk_6` FOREIGN KEY (`status_id`) REFERENCES `status` (`status_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`plan_id`) REFERENCES `plan` (`plan_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `role` (`role_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_ibfk_3` FOREIGN KEY (`avatar_id`) REFERENCES `avatar` (`avatar_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
