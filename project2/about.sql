-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 09:11 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

USE `cgroup_project2`;

--
-- Database: `cgroup_project2`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `member_no` int(11) NOT NULL,
  `member_name` varchar(100) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `member_role` text NOT NULL,
  `p1_contribution` text NOT NULL,
  `p2_contribution` text NOT NULL,
  `quote_vi` text NOT NULL,
  `quote_en` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`member_no`, `member_name`, `student_id`, `member_role`, `p1_contribution`, `p2_contribution`, `quote_vi`, `quote_en`) VALUES
(1, 'Trần Hồng Vy Ái', '106391519', 'Code development and GitHub management; responsible for coordinating the final submission', 'Responsible for the development, testing, and styling of index.html page.', 'Built the shared PHP includes (header, navigation, footer), converted the Home and About pages to PHP, and built the HR login and logout with sessions.', 'Khi đời cho bạn những quả chanh, hãy vắt chúng vào mắt kẻ thù của bạn!', 'When life gives you lemons, squeeze them into the eyes of your enemies!'),
(2, 'Tống Mỹ Thanh Ngân', '106216298', 'Code development and testing; responsible for checking functionality and fixing issues.', 'Responsible for the development, testing, and styling of the about.html page.', 'Developed the EOI application system using PHP and MySQL, designed the EOI table, configured the shared database connection, and implemented server-side validation, input sanitisation and prepared statements.', 'Khi mọi chuyện đều không suôn sẻ, cứ rẽ trái thôi!', 'When nothing goes right, go left!'),
(3, 'Trần Bảo Ngọc', '106390804', 'Code development and documentation; responsible for reviewing and improving project content.', 'Responsible for the development, testing, and styling of jobs.html page.', 'TODO: Member 3 writes this', 'Học thật nhanh, làm thật giỏi, cút thật lẹ!', 'Learn fast, work smart, get out quick!'),
(4, 'Hứa Triều Vĩ', '106393243', 'Code development and testing; responsible for reviewing the final project and providing feedback.', 'Responsible for the development, testing, and styling of apply.html page.', 'Built the HR management page (manage.php) and its page-specific stylesheet (styles/manage.css), including EOI search, sorting, status updates, and deletion by job reference.', 'Biết rằng mình phải chết cũng chính là biết rằng mình phải sống.', 'Memento mori.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`member_no`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
