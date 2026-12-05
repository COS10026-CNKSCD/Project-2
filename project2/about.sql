-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 04, 2026 at 05:48 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cgroup_project2_about_test`
--

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `member_no` int(11) NOT NULL,
  `member_name` varchar(100) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `member_role` text NOT NULL,
  `quote_vi` text NOT NULL,
  `quote_en` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`member_no`, `member_name`, `student_id`, `member_role`, `quote_vi`, `quote_en`) VALUES
(1, 'Trần Hồng Vy Ái', '106391519', 'Code development and GitHub management; responsible for coordinating the final submission', 'Khi đời cho bạn những quả chanh, hãy vắt chúng vào mắt kẻ thù của bạn!', 'When life gives you lemons, squeeze them into the eyes of your enemies!'),
(2, 'Tống Mỹ Thanh Ngân', '106216298', 'Code development and testing; responsible for checking functionality and fixing issues.', 'Khi mọi chuyện đều không suôn sẻ, cứ rẽ trái thôi!', 'When nothing goes right, go left!'),
(3, 'Trần Bảo Ngọc', '106390804', 'Code development and documentation; responsible for reviewing and improving project content.', 'Học thật nhanh, làm thật giỏi, cút thật lẹ!', 'Learn fast, work smart, get out quick!'),
(4, 'Hứa Triều Vĩ', '106393243', 'Code development and testing; responsible for reviewing the final project and providing feedback.', 'Biết rằng mình phải chết cũng chính là biết rằng mình phải sống.', 'Memento mori.');

-- --------------------------------------------------------

--
-- Table structure for table `member_contributions`
--

CREATE TABLE `member_contributions` (
  `member_no` int(11) NOT NULL,
  `project_no` tinyint(4) NOT NULL,
  `contribution` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member_contributions`
--

INSERT INTO `member_contributions` (`member_no`, `project_no`, `contribution`) VALUES
(1, 1, 'Responsible for the development, testing, and styling of index.html page.'),
(1, 2, 'Built the shared PHP includes (header, navigation, footer), converted the Home and About pages to PHP, and built the HR login and logout with sessions.'),
(2, 1, 'Responsible for the development, testing, and styling of the about.html page.'),
(2, 2, 'Developed the EOI application system using PHP and MySQL, designed the EOI table, configured the shared database connection, and implemented server-side validation, input sanitisation and prepared statements.'),
(3, 1, 'Responsible for the development, testing, and styling of jobs.html page.'),
(3, 2, 'Responsible for the development, testing, and styling of the dynamic jobs.php page, designing the jobs database tables, and implementing secure keyword search using PHP and MySQL.'),
(4, 1, 'Responsible for the development, testing, and styling of apply.html page.'),
(4, 2, 'Built the HR management page (manage.php) and its page-specific stylesheet (styles/manage.css), including EOI search, sorting, status updates, and deletion by job reference.');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `project_no` tinyint(4) NOT NULL,
  `project_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`project_no`, `project_name`) VALUES
(1, 'Project Part 1'),
(2, 'Project Part 2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`member_no`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `member_contributions`
--
ALTER TABLE `member_contributions`
  ADD PRIMARY KEY (`member_no`,`project_no`),
  ADD KEY `project_no` (`project_no`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`project_no`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `member_contributions`
--
ALTER TABLE `member_contributions`
  ADD CONSTRAINT `member_contributions_ibfk_1` FOREIGN KEY (`member_no`) REFERENCES `members` (`member_no`) ON DELETE CASCADE,
  ADD CONSTRAINT `member_contributions_ibfk_2` FOREIGN KEY (`project_no`) REFERENCES `projects` (`project_no`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
