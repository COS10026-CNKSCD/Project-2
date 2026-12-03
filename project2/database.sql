-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 03, 2026 at 02:56 PM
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
-- Database: `cgroup_project2`
--
CREATE DATABASE IF NOT EXISTS `cgroup_project2` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `cgroup_project2`;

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
(3, 'Trần Bảo Ngọc', '106390804', 'Code development and documentation; responsible for reviewing and improving project content.', 'Responsible for the development, testing, and styling of jobs.html page.', 'Responsible for the development, testing, and styling of the dynamic jobs.php page, designing the jobs database tables, and implementing secure keyword search using PHP and MySQL.', 'Học thật nhanh, làm thật giỏi, cút thật lẹ!', 'Learn fast, work smart, get out quick!'),
(4, 'Hứa Triều Vĩ', '106393243', 'Code development and testing; responsible for reviewing the final project and providing feedback.', 'Responsible for the development, testing, and styling of apply.html page.', 'Built the HR management page (manage.php) and its page-specific stylesheet (styles/manage.css), including EOI search, sorting, status updates, and deletion by job reference.', 'Biết rằng mình phải chết cũng chính là biết rằng mình phải sống.', 'Memento mori.');

-- --------------------------------------------------------

--
-- Table structure for table `eoi`
--

CREATE TABLE `eoi` (
  `EOInumber` int(11) NOT NULL,
  `job_reference` varchar(5) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` varchar(30) NOT NULL,
  `address` varchar(40) NOT NULL,
  `suburb` varchar(40) NOT NULL,
  `state` char(3) NOT NULL,
  `postcode` char(4) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `other_skills` text DEFAULT NULL,
  `status` enum('New','Current','Final') NOT NULL DEFAULT 'New'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `eoi_skills`
--

CREATE TABLE `eoi_skills` (
  `EOInumber` int(11) NOT NULL,
  `skill` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `job_reference` varchar(5) NOT NULL,
  `title` varchar(100) NOT NULL,
  `job_type` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(100) NOT NULL,
  `salary` varchar(80) NOT NULL,
  `reports_to` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`job_reference`, `title`, `job_type`, `description`, `location`, `salary`, `reports_to`) VALUES
('SOL01', 'Front-End Web Developer', 'FULL TIME', 'Develop and maintain responsive, accessible, and user-friendly websites that support our clean energy projects. Work with designers and back-end developers to create reliable digital experiences across different devices and browsers.', 'Melbourne, Australia', 'AUD $85,000-$105,000 / yr', 'Digital Technology Manager'),
('SOL02', 'Backend Developer', 'FULL TIME', 'Develop and maintain secure, reliable, and scalable server-side applications that support our clean energy projects. Work with databases, APIs, and front-end developers to deliver efficient digital solutions for customers and communities.', 'Melbourne, Australia', 'AUD $90,000 - $110,000 / yr', 'Backend Engineering Lead');

-- --------------------------------------------------------

--
-- Table structure for table `job_items`
--

CREATE TABLE `job_items` (
  `item_id` int(11) NOT NULL,
  `job_reference` varchar(5) NOT NULL,
  `item_type` varchar(50) NOT NULL,
  `item_text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_items`
--

INSERT INTO `job_items` (`item_id`, `job_reference`, `item_type`, `item_text`) VALUES
(1, 'SOL01', 'responsibility', 'Develop and maintain responsive web pages using HTML, CSS, and JavaScript.'),
(2, 'SOL01', 'responsibility', 'Translate approved designs into functional and accessible user interfaces.'),
(3, 'SOL01', 'responsibility', 'Collaborate with back-end developers to integrate APIs and dynamic content.'),
(4, 'SOL01', 'responsibility', 'Test, debug, and resolve cross-browser compatibility issues.'),
(5, 'SOL01', 'responsibility', 'Improve website performance, accessibility, and mobile usability.'),
(6, 'SOL01', 'essential', 'Strong knowledge of HTML5, CSS3, and JavaScript.'),
(7, 'SOL01', 'essential', 'Understanding of responsive web design and cross-browser compatibility.'),
(8, 'SOL01', 'essential', 'Familiarity with Git and version control workflows.'),
(9, 'SOL01', 'essential', 'Basic knowledge of web accessibility standards and testing.'),
(10, 'SOL01', 'essential', 'Good problem-solving, communication, and teamwork skills.'),
(11, 'SOL01', 'preferable', 'Experience with a front-end framework such as React or Vue.'),
(12, 'SOL01', 'preferable', 'Familiarity with REST APIs and front-end performance optimisation.'),
(13, 'SOL01', 'preferable', 'Interest in renewable energy and sustainable technology.'),
(14, 'SOL02', 'responsibility', 'Develop and maintain server-side applications using Node.js or Python.'),
(15, 'SOL02', 'responsibility', 'Design, develop, and maintain RESTful APIs for web applications.'),
(16, 'SOL02', 'responsibility', 'Design and optimise database queries to ensure efficient data management.'),
(17, 'SOL02', 'responsibility', 'Implement secure authentication, data validation, and error handling.'),
(18, 'SOL02', 'responsibility', 'Collaborate with front-end developers to integrate server-side functionality.'),
(19, 'SOL02', 'responsibility', 'Test, debug, and improve application performance, reliability, and scalability.'),
(20, 'SOL02', 'essential', 'Proficiency in at least one server-side programming language, such as JavaScript (with Node.js) or Python.'),
(21, 'SOL02', 'essential', 'Good understanding of relational databases, SQL, and database management.'),
(22, 'SOL02', 'essential', 'Experience developing and integrating RESTful APIs.'),
(23, 'SOL02', 'essential', 'Understanding of web security, authentication, and data validation.'),
(24, 'SOL02', 'essential', 'Familiarity with Git and version control workflows.'),
(25, 'SOL02', 'essential', 'Strong problem-solving, debugging, and teamwork skills.'),
(26, 'SOL02', 'preferable', 'Experience with cloud platforms such as AWS or Microsoft Azure.'),
(27, 'SOL02', 'preferable', 'Familiarity with Docker and containerised applications.'),
(28, 'SOL02', 'preferable', 'Knowledge of automated testing and continuous integration practices.'),
(29, 'SOL02', 'preferable', 'Interest in renewable energy and sustainable technology.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password_hash`) VALUES
(1, 'admin', '$2b$10$XT.G.XOyc8769pWVdc2kvelCkBmaNnQJeebAR1UKDmrgOnGdbJBLi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`member_no`);

--
-- Indexes for table `eoi`
--
ALTER TABLE `eoi`
  ADD PRIMARY KEY (`EOInumber`);

--
-- Indexes for table `eoi_skills`
--
ALTER TABLE `eoi_skills`
  ADD PRIMARY KEY (`EOInumber`,`skill`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_reference`);

--
-- Indexes for table `job_items`
--
ALTER TABLE `job_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `job_reference` (`job_reference`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `eoi`
--
ALTER TABLE `eoi`
  MODIFY `EOInumber` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_items`
--
ALTER TABLE `job_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `eoi_skills`
--
ALTER TABLE `eoi_skills`
  ADD CONSTRAINT `eoi_skills_ibfk_1` FOREIGN KEY (`EOInumber`) REFERENCES `eoi` (`EOInumber`) ON DELETE CASCADE;

--
-- Constraints for table `job_items`
--
ALTER TABLE `job_items`
  ADD CONSTRAINT `job_items_ibfk_1` FOREIGN KEY (`job_reference`) REFERENCES `jobs` (`job_reference`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
