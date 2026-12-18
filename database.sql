-- ========================================================
-- Database: `jyportfolio_db`
-- Project: Dynamic PHP Portfolio CMS (Jaymie Margaret Tuble)
-- Compatible with: MySQL 5.7+, MySQL 8.x, MariaDB (XAMPP / phpMyAdmin)
-- ========================================================

CREATE DATABASE IF NOT EXISTS `jyportfolio_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `jyportfolio_db`;

-- --------------------------------------------------------
-- Table structure for `site_settings`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(50) NOT NULL UNIQUE,
  `setting_value` LONGTEXT,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('site_title', 'Jaymie Margaret Tuble | Portfolio'),
('site_description', 'Computer Science student at Western Mindanao State University, building web applications and database systems.'),
('nav_brand', 'Jaymie Margaret'),
('hero_name', 'Jaymie Margaret\nTuble'),
('hero_role', 'Web and database developer'),
('hero_lead', 'Computer Science student at Western Mindanao State University. I turn everyday paperwork, bookings and grade sheets into systems people can use.'),
('hero_cta_text', 'See my projects'),
('hero_resume_label', 'Download resume'),
('hero_resume_file', 'resume.docx'),
('hero_image', 'profile.png'),
('hero_image_alt', 'Portrait of Jaymie Margaret Tuble'),
('about_heading', 'From problem to working system.'),
('about_bio', 'I’m a BSCS student based in Zamboanga City who enjoys solving problems with clean code and careful database design.\n\nMy projects so far cover car wash operations, academic grading and life expectancy prediction.'),
('education_heading', 'Where I’m learning.'),
('skills_heading', 'What I work with.'),
('projects_heading', 'Things I’ve built.'),
('experience_heading', 'Beyond the code.'),
('contact_heading', 'Let’s work together.'),
('contact_text', 'I’m open to internship and OJT opportunities. Email me at'),
('contact_email', 'jaymiemargaret21@gmail.com'),
('footer_credit', '© 2026 Jaymie Margaret Tuble');

-- --------------------------------------------------------
-- Table structure for `portfolio_sections`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `portfolio_sections`;
CREATE TABLE `portfolio_sections` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `section_key` VARCHAR(50) NOT NULL UNIQUE,
  `title` VARCHAR(100) NOT NULL,
  `nav_label` VARCHAR(50) NOT NULL DEFAULT '',
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `portfolio_sections` (`id`, `section_key`, `title`, `nav_label`, `sort_order`, `is_active`) VALUES
(1, 'hero', 'Hero Banner', '', 1, 1),
(2, 'about', 'About Section', 'About', 2, 1),
(3, 'education', 'Education & Training', 'Education', 3, 1),
(4, 'skills', 'Skills & Tools', 'Skills', 4, 1),
(5, 'projects', 'Projects', 'Projects', 5, 1),
(6, 'experience', 'Experience', 'Experience', 6, 1),
(7, 'contact', 'Contact', 'Contact', 7, 1);

-- --------------------------------------------------------
-- Table structure for `social_links`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `social_links`;
CREATE TABLE `social_links` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `platform` VARCHAR(50) NOT NULL,
  `url` VARCHAR(255) NOT NULL,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `social_links` (`id`, `platform`, `url`, `sort_order`, `is_active`) VALUES
(1, 'GitHub', 'https://github.com/JyMargaret', 1, 1),
(2, 'LinkedIn', 'https://www.linkedin.com/in/jaymie-margaret-tuble-03b323361/', 2, 1);

-- --------------------------------------------------------
-- Table structure for `skills`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `skills`;
CREATE TABLE `skills` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `category` VARCHAR(100) NOT NULL,
  `items` TEXT NOT NULL,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `skills` (`id`, `category`, `items`, `sort_order`, `is_active`) VALUES
(1, 'Languages', 'PHP, Java, C++, JavaScript, Kotlin, Python, SQL', 1, 1),
(2, 'Web', 'HTML, CSS, Bootstrap, Laravel', 2, 1),
(3, 'Databases', 'MySQL, SQLite', 3, 1),
(4, 'Tools', 'Git, GitHub, VS Code, Android Studio, XAMPP', 4, 1),
(5, 'Practices', 'Agile, Waterfall, UI/UX design', 5, 1);

-- --------------------------------------------------------
-- Table structure for `education`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `education`;
CREATE TABLE `education` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `period` VARCHAR(80) NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `education` (`id`, `period`, `title`, `description`, `sort_order`, `is_active`) VALUES
(1, '2024 - 2028', 'BS Computer Science', 'Western Mindanao State University', 1, 1),
(2, '2022 – 2024', 'Senior High School', 'Zamboanga City High School MAIN', 2, 1),
(3, '2018 – 2022', 'Junior High School', 'Zamboanga City High School MAIN', 3, 1),
(4, '2011 – 2018', 'Elementary', 'Tugbungan Elementary School', 4, 1),
(5, 'Coursework', 'Core subjects', 'Software engineering, web and mobile development, database systems, data structures and algorithms, networking, cybersecurity, AI and machine learning', 5, 1),
(6, '2025', 'Training', 'Responsive Web Design (freeCodeCamp), DevFest (Google Developer Group)', 6, 1);

-- --------------------------------------------------------
-- Table structure for `experience`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `experience`;
CREATE TABLE `experience` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `period` VARCHAR(80) NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `experience` (`id`, `period`, `title`, `description`, `sort_order`, `is_active`) VALUES
(1, '2024 – 2026', 'Logistics and Finance, College Student Council', 'Planned and budgeted school events and tracked expenses.', 1, 1),
(2, 'Februrary 2024 - May 2024', 'Intern, Southern City Colleges', 'Developed and maintained web applications for the college.', 2, 1),
(3, 'Feb 2024', 'Intern, Tugbungan Barangay Hall', 'Handled administrative and financial records and organized document filing.', 3, 1),
(4, '2018 – 2024', 'Senior Crew Leader, Boy Scouts of the Philippines', 'Joined community cleanup drives and tree planting.', 4, 1);

-- --------------------------------------------------------
-- Table structure for `projects`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `language` VARCHAR(50) NOT NULL DEFAULT 'Other',
  `tech_stack` VARCHAR(255) DEFAULT '',
  `updated_label` VARCHAR(50) DEFAULT '',
  `code_url` VARCHAR(255) DEFAULT '',
  `live_url` VARCHAR(255) DEFAULT '',
  `image` LONGTEXT,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `projects` (`id`, `title`, `description`, `language`, `tech_stack`, `updated_label`, `code_url`, `live_url`, `image`, `sort_order`, `is_active`) VALUES
(1, 'SmartWash Car Wash Management System', 'Admin, employee and customer portals for bookings and service tracking, with a Chart.js analytics dashboard and email notifications.', 'PHP', 'PHP, MySQL, JavaScript', 'Mar 2026', 'https://github.com/JyMargaret/carwash', '', '', 1, 1),
(2, 'Grading Management System', 'Laravel app with admin, dean, faculty and student roles, a spreadsheet-style grade sheet, approval workflow and Excel export.', 'PHP', 'PHP (Laravel), MySQL', 'Feb 2026', 'https://github.com/JyMargaret/grading_management', '', '', 2, 1),
(3, 'World Life Expectancy Prediction', 'Data analysis and machine learning notebook, with a Django web app that serves predictions.', 'Python', 'Python, Django, Machine Learning', 'Jan 2026', 'https://github.com/JyMargaret/life_expectancy', '', '', 3, 1),
(4, 'MediFinder Pharmacy System', 'Team project: a frontend app for locating pharmacies, with Admin and Pharmacy roles built in vanilla JavaScript.', 'JavaScript', 'JavaScript, HTML, CSS', 'Dec 2025', 'https://github.com/Xylleee1/Team-1', '', '', 4, 1);

-- --------------------------------------------------------
-- Table structure for `contact_messages`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
