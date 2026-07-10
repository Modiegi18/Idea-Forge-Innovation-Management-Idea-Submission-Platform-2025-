-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 10, 2026 at 12:30 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ideaforge2`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

DROP TABLE IF EXISTS `activity_log`;
CREATE TABLE IF NOT EXISTS `activity_log` (
  `activity_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `activity_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `points_earned` int DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `related_idea_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`activity_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_related_idea` (`related_idea_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`activity_id`, `user_id`, `activity_type`, `points_earned`, `description`, `related_idea_id`, `created_at`) VALUES
(1, 1, 'comment_posted', 2, 'Posted comment on idea', 7, '2025-11-07 01:43:30'),
(2, 1, 'idea_submitted', 10, 'Submitted idea: Green Commute Rewards Program', 17, '2025-11-07 10:45:42'),
(3, 1, 'idea_submitted', 10, 'Submitted idea: Career Fair with Parents: Building Bridges Beyond Graduation', 18, '2025-11-07 12:28:25'),
(4, 1, 'comment_posted', 2, 'Posted comment on idea', 18, '2025-11-07 12:30:37'),
(5, 1, 'idea_submitted', 10, 'Submitted idea: New gate on campus', 19, '2025-11-12 10:34:00');

-- --------------------------------------------------------

--
-- Table structure for table `badges`
--

DROP TABLE IF EXISTS `badges`;
CREATE TABLE IF NOT EXISTS `badges` (
  `badge_id` int NOT NULL AUTO_INCREMENT,
  `badge_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `badge_icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `criteria` text COLLATE utf8mb4_unicode_ci,
  `points_required` int DEFAULT '0',
  `badge_type` enum('achievement','milestone','special') COLLATE utf8mb4_unicode_ci DEFAULT 'achievement',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`badge_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `badges`
--

INSERT INTO `badges` (`badge_id`, `badge_name`, `badge_icon`, `description`, `criteria`, `points_required`, `badge_type`, `created_at`) VALUES
(1, 'First Idea', '💡', 'Submit your first idea', 'Submit 1 idea', 0, 'achievement', '2025-10-14 08:56:06'),
(2, 'Innovator', '🚀', 'Submit multiple ideas', 'Submit 5 ideas', 50, 'achievement', '2025-10-14 08:56:06'),
(3, 'Collaborator', '🤝', 'Collaborate on ideas', 'Join 3 collaborations', 30, 'achievement', '2025-10-14 08:56:06'),
(4, 'Top Contributor', '⭐', 'Reach high point threshold', 'Earn 500 points', 500, 'achievement', '2025-10-14 08:56:06'),
(5, 'Idea Champion', '🏅', 'Get an idea approved', 'Have 1 idea approved', 100, 'achievement', '2025-10-14 08:56:06'),
(6, 'Community Leader', '👑', 'Active community participation', 'Make 50 comments', 200, 'achievement', '2025-10-14 08:56:06');

-- --------------------------------------------------------

--
-- Table structure for table `collaborations`
--

DROP TABLE IF EXISTS `collaborations`;
CREATE TABLE IF NOT EXISTS `collaborations` (
  `collaboration_id` int NOT NULL AUTO_INCREMENT,
  `idea_id` int NOT NULL,
  `user_id` int NOT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'contributor',
  `status` enum('invited','accepted','declined') COLLATE utf8mb4_unicode_ci DEFAULT 'invited',
  `invited_by` int NOT NULL,
  `joined_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`collaboration_id`),
  UNIQUE KEY `unique_collaboration` (`idea_id`,`user_id`),
  KEY `invited_by` (`invited_by`),
  KEY `idx_idea_id` (`idea_id`),
  KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE IF NOT EXISTS `comments` (
  `comment_id` int NOT NULL AUTO_INCREMENT,
  `idea_id` int NOT NULL,
  `user_id` int NOT NULL,
  `parent_comment_id` int DEFAULT NULL,
  `comment_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_staff_comment` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`comment_id`),
  KEY `idx_idea_id` (`idea_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_parent_comment` (`parent_comment_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `idea_id`, `user_id`, `parent_comment_id`, `comment_text`, `is_staff_comment`, `created_at`, `updated_at`) VALUES
(1, 7, 1, NULL, 'i Love this ideas', 0, '2025-11-07 01:43:30', '2025-11-07 01:43:30'),
(2, 18, 1, NULL, 'i Love this ideas', 0, '2025-11-07 12:30:37', '2025-11-07 12:30:37');

-- --------------------------------------------------------

--
-- Table structure for table `ideas`
--

DROP TABLE IF EXISTS `ideas`;
CREATE TABLE IF NOT EXISTS `ideas` (
  `idea_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `expected_impact` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `implementation_approach` text COLLATE utf8mb4_unicode_ci,
  `campus` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_anonymous` tinyint(1) DEFAULT '0',
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `views_count` int DEFAULT '0',
  `total_votes` int DEFAULT '0',
  `total_comments` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `reviewed_by` int DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `review_notes` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`idea_id`),
  KEY `reviewed_by` (`reviewed_by`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_status` (`status`),
  KEY `idx_campus` (`campus`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ideas`
--

INSERT INTO `ideas` (`idea_id`, `user_id`, `title`, `description`, `expected_impact`, `implementation_approach`, `campus`, `is_anonymous`, `status`, `views_count`, `total_votes`, `total_comments`, `created_at`, `updated_at`, `reviewed_by`, `reviewed_at`, `review_notes`) VALUES
(1, 1, 'Smart Campus Energy Management System', 'Implement an AI-powered energy management system that monitors and optimizes electricity usage across all campus buildings. This would include smart sensors, automated lighting controls, and real-time energy consumption dashboards.', 'Reduce energy costs by 30% and decrease carbon footprint, aligning with sustainability goals.', '', 'Midrand Campus', 0, 'approved', 126, 45, 0, '2025-10-28 10:58:48', '2025-10-29 18:18:55', NULL, NULL, NULL),
(2, 2, 'Mobile Mental Health Support App', 'Develop a dedicated mobile app that provides 24/7 mental health resources, anonymous counseling booking, stress management tools, and wellness tracking for students.', 'Improve student wellbeing and reduce dropout rates due to mental health challenges.', 'none', 'Pretoria Campus', 0, '', 162, 1, 0, '2025-10-28 15:09:34', '2025-11-06 22:59:08', NULL, NULL, NULL),
(3, 2, 'Digital Skills Workshop Series', 'Launch a comprehensive series of free workshops covering emerging technologies like AI, blockchain, cloud computing, and cybersecurity for all students.', 'Enhance student employability and bridge the gap between academic learning and industry requirements.', 'none', 'Pretoria Campus', 0, 'approved', 164, 1, 0, '2025-10-28 15:09:41', '2025-11-06 22:58:52', NULL, '2025-11-05 13:04:55', ''),
(4, 2, 'Cross-Campus Collaboration Platform', 'Create an online platform that enables students from different campuses to collaborate on projects, share resources, and participate in virtual study groups.', 'Foster collaboration and knowledge sharing across all Eduvos campuses.', 'none', 'Pretoria Campus', 0, 'approved', 131, 1, 0, '2025-10-28 15:09:54', '2025-10-29 18:33:17', NULL, NULL, NULL),
(5, 2, 'Green Campus Initiative', 'A comprehensive sustainability program including recycling stations, composting facilities, solar panels on rooftops, and educational workshops on environmental conservation.', 'Create an eco-friendly campus environment and reduce operational costs.', 'none', 'Pretoria Campus', 0, 'approved', 189, 1, 0, '2025-10-28 15:10:04', '2025-11-07 06:51:11', NULL, '2025-11-05 06:44:51', ''),
(6, 1, 'Campus \"Green Pods\" & Community Gardens', 'This idea is to convert under-utilized outdoor spaces on campus into productive, relaxing \"green zones.\" It has two parts:\r\nInstall 4-5 outdoor, solar-powered study pods/benches. These pods would offer shade, comfortable seating, and USB charging ports, all running on 100% renewable energy. They provide a quiet, fresh-air alternative to the library.', 'This directly addresses sustainability goals, making the campus visibly greener and reducing its carbon footprint. It enhances student experience by providing much-needed alternative study and mental wellness spaces, reducing strain on indoor facilities. The community garden would foster collaboration, teach new skills, and the produce could be donated or used in the campus canteen.', 'Facilities management identifies 1-2 suitable locations for the garden (needs sun and water access) and 4-5 spots for the pods.\r\n\r\nObtain quotes for pre-built solar-powered benches/pods.\r\n\r\nPartner with the \"Green Team\" (student volunteers + a staff coordinator) to plan, plant, and maintain the garden.\r\n\r\nInitial budget needed for the pods, soil, tools, and seeds. The pods are a one-time capital cost, and the garden is low-cost to maintain.', 'Midrand', 0, 'approved', 0, 0, 0, '2025-10-31 11:32:50', '2025-10-31 11:40:26', NULL, '2025-10-31 11:40:26', ''),
(7, 5, 'EduvosNOW: The All-in-One Student & Staff Mobile App', 'This idea is to create a single, unified mobile application for all Eduvos students and staff. The app would integrate currently separate services into one dashboard:', 'This would dramatically improve the student experience by centralizing all critical information. It would reduce confusion and frustration, especially for new students. For staff, it would streamline communication and reduce the number of simple, repetitive email queries. It also provides a direct channel for campus-wide alerts, improving safety and engagement.', '1.	Phase 1 (Discovery): Survey students and staff to prioritize features. Audit existing system APIs (for timetables, results, etc.).\r\n2.	Phase 2 (Development): Develop a cross-platform (React Native or Flutter) app. Start with core features: Timetable, Results, and Notifications.\r\n3.	Phase 3 (Integration): Connect the app to existing Eduvos systems (e.g., Moodle/Blackboard, student records).', 'Cape Town – Tyger Valley Campus', 0, 'approved', 0, 1, 1, '2025-10-31 12:27:45', '2025-11-07 01:44:10', NULL, '2025-10-31 12:28:18', ''),
(8, 6, 'intercampus', 'we don\'t have inter campus collaborations', 'intercampus to take place to promote capture', 'cry members and stuff plan and organise intercampus twice or once a year', 'Bloemfontein Campus', 0, 'approved', 0, 0, 0, '2025-11-04 21:12:46', '2025-11-05 06:44:43', NULL, '2025-11-05 06:44:43', ''),
(9, 6, 'intercampus', 'we don\'t have inter campus collaborations', 'intercampus to take place to promote capture', 'cry members and stuff plan and organise intercampus twice or once a year', 'Bloemfontein Campus', 0, 'approved', 0, 0, 0, '2025-11-04 21:13:05', '2025-11-05 06:44:36', NULL, '2025-11-05 06:44:36', ''),
(10, 6, 'INTER', 'INTER', 'INTER', 'INTER', 'Bloemfontein Campus', 0, 'approved', 0, 1, 0, '2025-11-05 06:46:48', '2025-11-06 22:59:05', NULL, '2025-11-05 07:29:10', ''),
(11, 6, 'INTER', 'INTER', 'INTER', 'INTER', 'Bloemfontein Campus', 0, 'approved', 0, 0, 0, '2025-11-05 06:46:55', '2025-11-05 06:47:45', NULL, '2025-11-05 06:47:45', ''),
(12, 6, 'IDEA', 'IDEA', 'IDEA', 'IDEA', 'Bloemfontein Campus', 0, 'approved', 0, 0, 0, '2025-11-05 10:19:49', '2025-11-05 13:04:48', NULL, '2025-11-05 13:04:48', ''),
(15, 6, 'EduvosNOW: The All-in-One Student & Staff Mobile App', 'This idea is to create a single, unified mobile application for all Eduvos students and staff. The app would integrate currently separate services into one dashboard:\r\no	Personalized timetables\r\no	Academic results and module registration\r\no	Campus maps with lecture room navigation\r\no	A \"Helpdesk\" button to log IT or facilities tickets\r\no	Resource booking for library study rooms, pods, or lab computers\r\no	Push notifications for important deadlines, campus events, or emergency alerts. It would replace the need for students to check multiple different web portals.', 'This would dramatically improve the student experience by centralizing all critical information. It would reduce confusion and frustration, especially for new students. For staff, it would streamline communication and reduce the number of simple, repetitive email queries. It also provides a direct channel for campus-wide alerts, improving safety and engagement.', '1.	Phase 1 (Discovery): Survey students and staff to prioritize features. Audit existing system APIs (for timetables, results, etc.).\r\n2.	Phase 2 (Development): Develop a cross-platform (React Native or Flutter) app. Start with core features: Timetable, Results, and Notifications.\r\n3.	Phase 3 (Integration): Connect the app to existing Eduvos systems (e.g., Moodle/Blackboard, student records).\r\n4.	Phase 4 (Rollout): Beta test with one faculty, gather feedback, and then launch to all campuses. This would likely require a small, dedicated development team or an external vendor.', 'Bloemfontein Campus', 0, 'rejected', 0, 0, 0, '2025-11-06 10:12:08', '2025-11-07 11:46:28', NULL, '2025-11-07 11:46:28', ''),
(16, 6, 'EduvosNOW: The All-in-One Student & Staff Mobile App', 'This idea is to create a single, unified mobile application for all Eduvos students and staff. The app would integrate currently separate services into one dashboard:\r\no	Personalized timetables\r\no	Academic results and module registration\r\no	Campus maps with lecture room navigation\r\no	A \"Helpdesk\" button to log IT or facilities tickets\r\no	Resource booking for library study rooms, pods, or lab computers\r\no	Push notifications for important deadlines, campus events, or emergency alerts. It would replace the need for students to check multiple different web portals.', 'This would dramatically improve the student experience by centralizing all critical information. It would reduce confusion and frustration, especially for new students. For staff, it would streamline communication and reduce the number of simple, repetitive email queries. It also provides a direct channel for campus-wide alerts, improving safety and engagement.', '1.	Phase 1 (Discovery): Survey students and staff to prioritize features. Audit existing system APIs (for timetables, results, etc.).\r\n2.	Phase 2 (Development): Develop a cross-platform (React Native or Flutter) app. Start with core features: Timetable, Results, and Notifications.\r\n3.	Phase 3 (Integration): Connect the app to existing Eduvos systems (e.g., Moodle/Blackboard, student records).\r\n4.	Phase 4 (Rollout): Beta test with one faculty, gather feedback, and then launch to all campuses. This would likely require a small, dedicated development team or an external vendor.', 'Bloemfontein Campus', 0, 'approved', 0, 1, 0, '2025-11-06 10:12:13', '2025-11-07 12:30:12', NULL, '2025-11-07 11:46:19', ''),
(17, 1, 'Green Commute Rewards Program', 'Launch a rewards system for students and staff who use eco-friendly transport—walking, cycling, carpooling, or public transit. Participants log trips via an app and earn points redeemable for campus perks.', 'Reduces carbon footprint, promotes health, and builds a culture of sustainability.', 'Implementation Approach\r\nDevelop a mobile app or integrate with existing platforms.\r\nPartner with local transport services.\r\nUse QR codes or NFC for trip logging.', 'East London Campus', 0, 'approved', 0, 0, 0, '2025-11-07 10:45:42', '2025-11-07 11:42:53', NULL, NULL, NULL),
(18, 1, 'Career Fair with Parents: Building Bridges Beyond Graduation', 'Transform the annual career fair into a collaborative event by formally inviting parents and guardians to attend alongside students. The goal is to foster shared understanding of career pathways, industry expectations, and the evolving job market. Parents can attend breakout sessions, meet recruiters, and explore how to support their children’s career development.', '•	Strengthens family involvement in career planning.\r\n•	Enhances student confidence and preparedness through shared support.\r\n•	Builds trust and transparency between the institution, families, and industry partners.\r\n•	Encourages multi-generational learning and networking', '•	Add a “Parent Track” to the career fair with tailored sessions (e.g., “How to Support Your Child’s Career Journey”).\r\n•	Send formal invitations via email and student portals.\r\n•	Coordinate logistics for space, refreshments, and breakout rooms.\r\n•	Partner with career services, alumni, and industry reps to host panels and Q&A sessions.', 'Midrand', 0, 'approved', 0, 0, 1, '2025-11-07 12:28:25', '2025-11-07 12:30:37', NULL, '2025-11-07 12:29:28', ''),
(19, 1, 'New gate on campus', 'helping solving the security issues', 'all campuses', 'all campuses', 'Bedfordview Campus', 0, 'approved', 0, 0, 0, '2025-11-12 10:34:00', '2025-11-12 10:34:27', NULL, '2025-11-12 10:34:27', '');

-- --------------------------------------------------------

--
-- Table structure for table `idea_tags`
--

DROP TABLE IF EXISTS `idea_tags`;
CREATE TABLE IF NOT EXISTS `idea_tags` (
  `idea_tag_id` int NOT NULL AUTO_INCREMENT,
  `idea_id` int NOT NULL,
  `tag_id` int NOT NULL,
  `assigned_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idea_tag_id`),
  UNIQUE KEY `unique_idea_tag` (`idea_id`,`tag_id`),
  KEY `idx_idea_id` (`idea_id`),
  KEY `idx_tag_id` (`tag_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `idea_tags`
--

INSERT INTO `idea_tags` (`idea_tag_id`, `idea_id`, `tag_id`, `assigned_at`) VALUES
(1, 17, 2, '2025-11-07 10:45:42'),
(2, 17, 3, '2025-11-07 10:45:42'),
(3, 17, 5, '2025-11-07 10:45:42'),
(4, 18, 3, '2025-11-07 12:28:25'),
(5, 18, 6, '2025-11-07 12:28:25'),
(6, 19, 2, '2025-11-12 10:34:00');

-- --------------------------------------------------------

--
-- Table structure for table `idea_versions`
--

DROP TABLE IF EXISTS `idea_versions`;
CREATE TABLE IF NOT EXISTS `idea_versions` (
  `version_id` int NOT NULL AUTO_INCREMENT,
  `idea_id` int NOT NULL,
  `user_id` int NOT NULL,
  `version_number` int NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `changes_summary` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version_id`),
  KEY `user_id` (`user_id`),
  KEY `idx_idea_id` (`idea_id`),
  KEY `idx_version_number` (`version_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `notification_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `related_idea_id` int DEFAULT NULL,
  `related_user_id` int DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`),
  KEY `related_idea_id` (`related_idea_id`),
  KEY `related_user_id` (`related_user_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_is_read` (`is_read`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=186 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `user_id`, `notification_type`, `title`, `message`, `related_idea_id`, `related_user_id`, `is_read`, `created_at`) VALUES
(1, 1, 'welcome', 'Welcome to IdeaForge!', 'Thank you for joining our innovation community. Start by submitting your first idea!', NULL, NULL, 1, '2025-10-27 22:14:57'),
(2, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-27 22:22:41'),
(3, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-27 22:24:08'),
(4, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-28 08:29:04'),
(5, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-28 09:06:47'),
(6, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-28 10:52:54'),
(7, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-28 10:53:33'),
(8, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-28 10:59:51'),
(9, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-28 13:23:59'),
(10, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-28 13:34:25'),
(11, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-28 13:47:11'),
(12, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-28 14:52:33'),
(13, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-28 14:54:10'),
(14, 2, 'welcome', 'Welcome to IdeaForge!', 'Thank you for joining our innovation community. Start by submitting your first idea!', NULL, NULL, 1, '2025-10-28 15:06:43'),
(15, 1, 'vote_received', 'Your idea received a vote!', 'Dolly Smith voted on your idea: \"AI-Powered Project Assistant\"', 1, NULL, 1, '2025-10-28 15:17:44'),
(16, 2, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-29 11:52:58'),
(17, 3, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-10-29 15:10:20'),
(18, 2, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-10-29 16:42:42'),
(19, 2, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-10-29 16:47:41'),
(20, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-29 18:24:31'),
(21, 2, 'vote_received', 'Your idea received a vote!', 'Ipeleng Difero voted on your idea: \"Cross-Campus Collaboration Platform\"', 4, NULL, 0, '2025-10-29 18:33:17'),
(22, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-29 19:11:15'),
(23, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-29 20:41:48'),
(24, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-29 21:35:36'),
(25, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-29 21:42:15'),
(26, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-29 21:42:47'),
(27, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-30 08:32:37'),
(28, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-30 09:00:39'),
(29, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-30 09:01:26'),
(30, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-30 09:02:48'),
(31, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-30 09:08:21'),
(32, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-30 09:15:51'),
(35, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-30 09:45:18'),
(36, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-30 09:59:48'),
(37, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-30 10:07:53'),
(38, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-30 10:31:36'),
(39, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-30 10:34:14'),
(40, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-30 10:48:19'),
(41, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-30 10:49:59'),
(42, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-30 11:38:56'),
(43, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-30 11:40:15'),
(44, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-30 11:40:39'),
(45, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-30 19:06:01'),
(46, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-30 19:07:16'),
(47, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-30 21:08:13'),
(48, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-31 07:22:49'),
(49, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-31 07:33:10'),
(50, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-31 08:51:49'),
(51, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-31 09:14:46'),
(52, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-31 09:30:59'),
(53, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-31 09:32:18'),
(54, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-31 09:35:47'),
(55, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-31 09:48:27'),
(56, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-31 10:06:24'),
(57, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-31 10:30:21'),
(58, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-31 11:29:57'),
(59, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-31 11:30:11'),
(60, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-31 11:39:44'),
(61, 1, 'idea_approved', 'Idea Approved!', 'Your idea \"Campus \"Green Pods\" & Community Gardens\" has been approved and is now visible to everyone!', 6, NULL, 1, '2025-10-31 11:40:26'),
(62, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-10-31 11:40:45'),
(63, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-10-31 12:05:09'),
(64, 5, 'welcome', 'Welcome to IdeaForge!', 'Thank you for joining our innovation community. Start by submitting your first idea!', NULL, NULL, 0, '2025-10-31 12:26:26'),
(65, 5, 'idea_approved', 'Idea Approved!', 'Your idea \"EduvosNOW: The All-in-One Student & Staff Mobile App\" has been approved and is now visible to everyone!', 7, NULL, 0, '2025-10-31 12:28:18'),
(66, 5, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-10-31 12:30:17'),
(67, 6, 'welcome', 'Welcome to IdeaForge!', 'Thank you for joining our innovation community. Start by submitting your first idea!', NULL, NULL, 1, '2025-11-04 08:15:49'),
(68, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-04 18:59:12'),
(69, 6, 'teams_connected', 'Microsoft Teams Connected!', 'You will now receive IdeaForge notifications in your Teams channel.', NULL, NULL, 1, '2025-11-04 20:21:32'),
(70, 6, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-11-04 21:13:47'),
(71, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-04 21:36:10'),
(72, 6, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-11-04 21:36:38'),
(73, 6, 'idea_approved', 'Idea Approved!', 'Your idea \"intercampus\" has been approved and is now visible to everyone!', 9, NULL, 1, '2025-11-05 06:44:36'),
(74, 6, 'idea_approved', 'Idea Approved!', 'Your idea \"intercampus\" has been approved and is now visible to everyone!', 8, NULL, 1, '2025-11-05 06:44:43'),
(75, 2, 'idea_approved', 'Idea Approved!', 'Your idea \"Green Campus Initiative\" has been approved and is now visible to everyone!', 5, NULL, 0, '2025-11-05 06:44:51'),
(76, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-05 06:45:56'),
(77, 6, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-05 06:47:24'),
(78, 6, 'idea_approved', 'Idea Approved!', 'Your idea \"INTER\" has been approved and is now visible to everyone!', 11, NULL, 0, '2025-11-05 06:47:45'),
(79, 6, 'idea_approved', 'Idea Approved!', 'Your idea \"INTER\" has been approved and is now visible to everyone!', 10, NULL, 0, '2025-11-05 07:29:10'),
(80, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-05 07:29:39'),
(81, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-05 10:08:36'),
(82, 6, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-05 13:04:33'),
(83, 6, 'idea_approved', 'Idea Approved!', 'Your idea \"IDEA\" has been approved and is now visible!', 12, NULL, 0, '2025-11-05 13:04:48'),
(84, 2, 'idea_approved', 'Idea Approved!', 'Your idea \"Digital Skills Workshop Series\" has been approved and is now visible!', 3, NULL, 0, '2025-11-05 13:04:55'),
(85, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-05 13:05:09'),
(86, 6, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-05 13:14:30'),
(90, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-05 13:34:08'),
(91, 6, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-05 14:04:47'),
(92, 7, 'welcome', 'Welcome to IdeaForge!', 'Thank you for joining our innovation community. Start by submitting your first idea!', NULL, NULL, 0, '2025-11-05 14:06:03'),
(93, 7, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-05 19:27:06'),
(94, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-05 19:27:09'),
(95, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-05 20:04:34'),
(96, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-05 20:06:18'),
(97, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-05 20:34:31'),
(98, 6, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-05 21:31:28'),
(99, 7, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-05 21:31:42'),
(100, 7, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-05 21:45:14'),
(101, 7, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-06 09:36:53'),
(102, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-06 09:36:57'),
(103, 6, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-06 10:12:48'),
(104, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-06 10:14:27'),
(105, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-06 10:33:48'),
(106, 6, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-06 10:40:46'),
(107, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-06 10:40:55'),
(108, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-06 10:41:06'),
(109, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-11-06 11:37:09'),
(110, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-06 11:37:28'),
(111, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-06 12:43:37'),
(112, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-11-06 12:48:08'),
(113, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-06 12:54:11'),
(114, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-06 13:31:19'),
(115, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-11-06 13:33:16'),
(116, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-06 13:33:28'),
(117, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-06 14:00:46'),
(118, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-11-06 14:10:18'),
(119, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-06 14:26:38'),
(120, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-11-06 14:28:16'),
(121, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-06 14:38:38'),
(122, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-11-06 14:46:54'),
(123, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-06 15:09:28'),
(124, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-11-06 15:11:12'),
(125, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-06 15:42:32'),
(126, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-06 22:57:17'),
(127, 2, 'vote_received', 'Your idea received a vote!', 'Ipeleng Difero voted on your idea: \"Digital Skills Workshop Series\"', 3, NULL, 0, '2025-11-06 22:58:52'),
(128, 5, 'vote_received', 'Your idea received a vote!', 'Ipeleng Difero voted on your idea: \"EduvosNOW: The All-in-One Student & Staff Mobile App\"', 7, NULL, 0, '2025-11-06 22:58:59'),
(129, 6, 'vote_received', 'Your idea received a vote!', 'Ipeleng Difero voted on your idea: \"INTER\"', 10, NULL, 0, '2025-11-06 22:59:05'),
(130, 2, 'vote_received', 'Your idea received a vote!', 'Ipeleng Difero voted on your idea: \"Mobile Mental Health Support App\"', 2, NULL, 0, '2025-11-06 22:59:08'),
(131, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-11-06 23:00:04'),
(132, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-07 01:15:00'),
(133, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-11-07 01:16:16'),
(134, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-07 01:16:33'),
(135, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-07 01:22:45'),
(136, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 1, '2025-11-07 01:38:51'),
(137, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-07 01:41:24'),
(138, 5, 'new_comment', 'New Comment on Your Idea', 'Ipeleng Difero commented on \"EduvosNOW: The All-in-One Student & Staff Mobile App\"', 7, NULL, 0, '2025-11-07 01:43:30'),
(139, 5, 'vote_received', 'Your idea received a vote!', 'Ipeleng Difero voted on your idea: \"EduvosNOW: The All-in-One Student & Staff Mobile App\"', 7, NULL, 0, '2025-11-07 01:44:10'),
(140, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-07 06:50:00'),
(141, 2, 'vote_received', 'Your idea received a vote!', 'Ipeleng Difero voted on your idea: \"Green Campus Initiative\"', 5, NULL, 0, '2025-11-07 06:51:11'),
(142, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 1, '2025-11-07 06:53:10'),
(143, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 08:19:38'),
(144, 6, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 08:20:11'),
(145, 6, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 08:25:29'),
(146, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 08:46:15'),
(147, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 08:59:54'),
(148, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 09:01:21'),
(149, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 09:01:33'),
(150, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 09:14:27'),
(151, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 09:14:52'),
(152, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 09:22:29'),
(153, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 09:27:05'),
(154, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 09:48:42'),
(155, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 10:02:53'),
(156, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 10:03:58'),
(157, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 10:04:06'),
(158, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 10:31:55'),
(159, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 10:32:03'),
(160, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 10:32:17'),
(161, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 10:43:00'),
(162, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 10:43:20'),
(163, 1, 'idea_submitted', 'Idea Submitted Successfully!', 'Your idea \"Green Commute Rewards Program\" has been submitted and is pending review.', 17, NULL, 0, '2025-11-07 10:45:42'),
(164, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 10:46:04'),
(165, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 10:51:40'),
(166, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 10:53:49'),
(167, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 11:15:43'),
(168, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 11:38:35'),
(169, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 11:39:08'),
(170, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 11:43:06'),
(171, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 11:46:00'),
(172, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 11:46:04'),
(173, 6, 'idea_approved', 'Idea Approved!', 'Your idea \"EduvosNOW: The All-in-One Student & Staff Mobile App\" has been approved and is now visible!', 16, NULL, 0, '2025-11-07 11:46:19'),
(174, 6, 'idea_rejected', 'Idea Review Completed', 'Your idea \"EduvosNOW: The All-in-One Student & Staff Mobile App\" has been reviewed and unfortunately wasn\'t approved.', 15, NULL, 0, '2025-11-07 11:46:28'),
(175, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 12:26:29'),
(176, 1, 'idea_submitted', 'Idea Submitted Successfully!', 'Your idea \"Career Fair with Parents: Building Bridges Beyond Graduation\" has been submitted and is pending review.', 18, NULL, 0, '2025-11-07 12:28:25'),
(177, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-07 12:28:44'),
(178, 1, 'idea_approved', 'Idea Approved!', 'Your idea \"Career Fair with Parents: Building Bridges Beyond Graduation\" has been approved and is now visible!', 18, NULL, 0, '2025-11-07 12:29:28'),
(179, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-07 12:29:43'),
(180, 6, 'vote_received', 'Your idea received a vote!', 'Ipeleng Difero voted on your idea: \"EduvosNOW: The All-in-One Student & Staff Mobile App\"', 16, NULL, 0, '2025-11-07 12:30:12'),
(181, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-12 10:31:18'),
(182, 1, 'idea_submitted', 'Idea Submitted Successfully!', 'Your idea \"New gate on campus\" has been submitted and is pending review.', 19, NULL, 0, '2025-11-12 10:34:00'),
(183, 1, 'logout', 'See you soon!', 'You have successfully logged out of IdeaForge.', NULL, NULL, 0, '2025-11-12 10:34:09'),
(184, 1, 'idea_approved', 'Idea Approved!', 'Your idea \"New gate on campus\" has been approved and is now visible!', 19, NULL, 0, '2025-11-12 10:34:27'),
(185, 1, 'login', 'Welcome back!', 'You have successfully logged into IdeaForge.', NULL, NULL, 0, '2025-11-12 12:10:48');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `reset_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` timestamp NOT NULL,
  `used` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`reset_id`),
  KEY `idx_token` (`token`),
  KEY `idx_email` (`email`),
  KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `session_id` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `last_activity` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`session_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `strategic_tags`
--

DROP TABLE IF EXISTS `strategic_tags`;
CREATE TABLE IF NOT EXISTS `strategic_tags` (
  `tag_id` int NOT NULL AUTO_INCREMENT,
  `tag_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tag_color` varchar(7) COLLATE utf8mb4_unicode_ci DEFAULT '#4285f4',
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`tag_id`),
  UNIQUE KEY `tag_name` (`tag_name`),
  KEY `idx_tag_name` (`tag_name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `strategic_tags`
--

INSERT INTO `strategic_tags` (`tag_id`, `tag_name`, `tag_color`, `description`, `icon`, `is_active`, `created_at`) VALUES
(1, 'Digital Transformation', '#1a365d', 'Ideas that advance digital capabilities and technology integration', 'fas fa-digital-tachograph', 1, '2025-10-28 09:55:28'),
(2, 'Sustainability', '#10b981', 'Environmental and social sustainability initiatives', 'fas fa-leaf', 1, '2025-10-28 09:55:28'),
(3, 'Student Experience', '#ff6b35', 'Enhancing student learning, engagement, and campus life', 'fas fa-graduation-cap', 1, '2025-10-28 09:55:28'),
(4, 'Innovation & Research', '#7c3aed', 'Research initiatives and innovative approaches', 'fas fa-flask', 1, '2025-10-28 09:55:28'),
(5, 'Infrastructure', '#f59e0b', 'Campus facilities, technology, and operational improvements', 'fas fa-building', 1, '2025-10-28 09:55:28'),
(6, 'Community Engagement', '#ef4444', 'Partnerships and community outreach initiatives', 'fas fa-hands-helping', 1, '2025-10-28 09:55:28'),
(7, 'Cost Optimization', '#06b6d4', 'Efficiency improvements and cost reduction strategies', 'fas fa-chart-line', 1, '2025-10-28 09:55:28'),
(8, 'Quality Assurance', '#ec4899', 'Educational quality and process improvements', 'fas fa-award', 1, '2025-10-28 09:55:28');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
CREATE TABLE IF NOT EXISTS `tags` (
  `tag_id` int NOT NULL AUTO_INCREMENT,
  `tag_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tag_icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`tag_id`),
  UNIQUE KEY `tag_name` (`tag_name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`tag_id`, `tag_name`, `tag_icon`, `description`, `color`, `created_at`) VALUES
(1, 'Digital Transformation', 'code_icon', 'Ideas related to digital innovation and technology', '#0066cc', '2025-10-06 10:47:45'),
(2, 'Sustainability', 'leaf_icon', 'Environmental and sustainable development initiatives', '#28a745', '2025-10-06 10:47:45'),
(3, 'Student Experience', 'school_icon', 'Improving student life and learning experience', '#ffa500', '2025-10-06 10:47:45'),
(4, 'Collaboration', 'people_icon', 'Cross-campus and team collaboration ideas', '#6f42c1', '2025-10-06 10:47:45'),
(5, 'Infrastructure', 'building_icon', 'Campus facilities and infrastructure improvements', '#fd7e14', '2025-10-06 10:47:45'),
(6, 'Innovation', 'lightbulb_icon', 'Creative and innovative solutions', '#dc3545', '2025-10-06 10:47:45');

-- --------------------------------------------------------

--
-- Table structure for table `teams_integration`
--

DROP TABLE IF EXISTS `teams_integration`;
CREATE TABLE IF NOT EXISTS `teams_integration` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `teams_email` varchar(255) DEFAULT NULL,
  `teams_name` varchar(255) DEFAULT NULL,
  `webhook_url` varchar(512) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `teams_integration`
--

INSERT INTO `teams_integration` (`id`, `user_id`, `teams_email`, `teams_name`, `webhook_url`, `is_active`, `created_at`) VALUES
(2, 2, 'eduvosdavid@eduvos.com', 'eduvos david', 'https://ideaforge936.webhook.office.com/webhookb2/35e3abf4-4e2d-4fdf-ad69-a41a5681c2fd@daa62ed9-01b2-4eee-87b2-d418fc599521/IncomingWebhook/b9df99b348264dc8b9d002375f218cf9/f2a3ef18-0968-482e-8a59-06f4a93717dd/V2Rmedp0keyIyaYg6b97gNVsesjjmmrHsXoSuejqUoQlY1', 1, '2025-11-06 09:30:53'),
(3, 6, 'eduvosdavid@eduvos.com', 'eduvos david', 'https://ideaforge936.webhook.office.com/webhookb2/35e3abf4-4e2d-4fdf-ad69-a41a5681c2fd@daa62ed9-01b2-4eee-87b2-d418fc599521/IncomingWebhook/b9df99b348264dc8b9d002375f218cf9/f2a3ef18-0968-482e-8a59-06f4a93717dd/V2Rmedp0keyIyaYg6b97gNVsesjjmmrHsXoSuejqUoQlY1', 1, '2025-11-06 09:43:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_type` enum('student','lecturer','staff','admin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `campus` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `faculty` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `student_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `total_points` int DEFAULT '0',
  `rank_level` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Newcomer',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_campus` (`campus`),
  KEY `idx_user_type` (`user_type`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `email`, `password_hash`, `user_type`, `campus`, `faculty`, `student_number`, `profile_picture`, `bio`, `total_points`, `rank_level`, `is_active`, `created_at`, `last_login`) VALUES
(1, 'Ipeleng', 'Difero', 'ipeleng.difero@eduvos.com', '$2y$10$.02FXPvdZBz5pGrOabE36epj5DVj9cC7o2WorqmR8mOv8GCGgCoPK', 'student', 'Midrand', 'Information Technology', 'EDU2023001', NULL, NULL, 134, 'Intermediate', 1, '2025-10-27 22:14:57', '2025-11-12 12:10:48'),
(2, 'Thabo', 'Molefe', 'thabo.molefe@eduvos.com', '$2y$10$6wanWN4eQkDkKxU86/XmJe.Q.jkJ.kNFezTGBH60nmJMOd/BKl/y6', 'student', 'Pretoria', 'Business Management', 'EDU2023002', NULL, NULL, 100, 'Newcomer', 1, '2025-10-28 15:06:43', '2025-10-29 16:47:41'),
(3, 'Sarah', 'Johnson', 'sarah.johnson@eduvos.com', '$2y$10$piNdlUG0Xq8Cesq6.aGBsOz9VTtyLmVXifcq3VgvwgtX7/Cgay0i2', 'lecturer', 'Cape Town', 'Computer Science', NULL, NULL, NULL, 100, 'Newcomer', 1, '2025-10-29 15:09:30', '2025-10-29 15:10:20'),
(4, 'Michael', 'Chen', 'michael.chen@eduvos.com', '$2y$10$GlfifEbxPsAXHzYJn6XWzOFMPtcg8Jyc5iye9JYcHrM2xPjlHHedK', 'staff', 'Durban', NULL, NULL, NULL, NULL, 100, 'Newcomer', 1, '2025-10-14 08:56:06', NULL),
(5, 'Gojo', 'Difero', 'gojo@eduvos.com', '$2y$10$OZ4uJ3A7T.6oisjXD7p9D.zvyFwiS2mkrk0FOXLtF33jUFunwYUiS', 'student', 'Cape Town – Tyger Valley Campus', NULL, NULL, NULL, NULL, 0, 'Newcomer', 1, '2025-10-31 12:26:26', '2025-10-31 12:30:17'),
(6, 'eduvos', 'david', 'eduvosdavid@eduvos.com', '$2y$10$Po8QLzAq2aL1RjV8VDXvye8k4lxW1nZjMOfypyZo5j2bdFRKTyzDy', 'student', 'Bloemfontein Campus', NULL, NULL, NULL, NULL, 0, 'Newcomer', 1, '2025-11-04 08:15:49', '2025-11-07 08:20:11'),
(7, 'Master', 'Amps', 'amps@eduvos.com', '$2y$10$XFoZtnSN61Lq62pVe7qoTuhr5wm32i1YGqEvoxfC2jq7FVJaT9KwG', 'student', 'Midrand Campus', NULL, NULL, NULL, NULL, 0, 'Newcomer', 1, '2025-11-05 14:06:03', '2025-11-05 21:45:14');

-- --------------------------------------------------------

--
-- Table structure for table `user_badges`
--

DROP TABLE IF EXISTS `user_badges`;
CREATE TABLE IF NOT EXISTS `user_badges` (
  `user_badge_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `badge_id` int NOT NULL,
  `earned_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_badge_id`),
  UNIQUE KEY `unique_user_badge` (`user_id`,`badge_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_badge_id` (`badge_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

DROP TABLE IF EXISTS `votes`;
CREATE TABLE IF NOT EXISTS `votes` (
  `vote_id` int NOT NULL AUTO_INCREMENT,
  `idea_id` int NOT NULL,
  `user_id` int NOT NULL,
  `vote_type` enum('upvote','downvote') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`vote_id`),
  UNIQUE KEY `unique_user_vote` (`idea_id`,`user_id`),
  KEY `idx_idea_id` (`idea_id`),
  KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`vote_id`, `idea_id`, `user_id`, `vote_type`, `created_at`) VALUES
(1, 1, 2, 'upvote', '2025-10-28 15:17:44'),
(2, 4, 1, 'upvote', '2025-10-29 18:33:17'),
(3, 3, 1, 'upvote', '2025-11-06 22:58:52'),
(5, 10, 1, 'upvote', '2025-11-06 22:59:05'),
(6, 2, 1, 'upvote', '2025-11-06 22:59:08'),
(7, 7, 1, 'upvote', '2025-11-07 01:44:10'),
(8, 5, 1, 'upvote', '2025-11-07 06:51:11'),
(9, 16, 1, 'upvote', '2025-11-07 12:30:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ideas`
--
ALTER TABLE `ideas` ADD FULLTEXT KEY `idx_search` (`title`,`description`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `activity_log_ibfk_2` FOREIGN KEY (`related_idea_id`) REFERENCES `ideas` (`idea_id`) ON DELETE SET NULL;

--
-- Constraints for table `collaborations`
--
ALTER TABLE `collaborations`
  ADD CONSTRAINT `collaborations_ibfk_1` FOREIGN KEY (`idea_id`) REFERENCES `ideas` (`idea_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `collaborations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `collaborations_ibfk_3` FOREIGN KEY (`invited_by`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`idea_id`) REFERENCES `ideas` (`idea_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_3` FOREIGN KEY (`parent_comment_id`) REFERENCES `comments` (`comment_id`) ON DELETE CASCADE;

--
-- Constraints for table `ideas`
--
ALTER TABLE `ideas`
  ADD CONSTRAINT `ideas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ideas_ibfk_2` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `idea_tags`
--
ALTER TABLE `idea_tags`
  ADD CONSTRAINT `idea_tags_ibfk_1` FOREIGN KEY (`idea_id`) REFERENCES `ideas` (`idea_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `idea_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `strategic_tags` (`tag_id`) ON DELETE CASCADE;

--
-- Constraints for table `idea_versions`
--
ALTER TABLE `idea_versions`
  ADD CONSTRAINT `idea_versions_ibfk_1` FOREIGN KEY (`idea_id`) REFERENCES `ideas` (`idea_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `idea_versions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`related_idea_id`) REFERENCES `ideas` (`idea_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_3` FOREIGN KEY (`related_user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_badges`
--
ALTER TABLE `user_badges`
  ADD CONSTRAINT `user_badges_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_badges_ibfk_2` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`badge_id`) ON DELETE CASCADE;

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`idea_id`) REFERENCES `ideas` (`idea_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
