-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 19, 2025 at 04:52 AM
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
-- Database: `enrollment_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_schedules`
--

CREATE TABLE `academic_schedules` (
  `id` int(11) NOT NULL,
  `schedule_type` enum('Morning','Afternoon','Evening') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `description` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `academic_schedules`
--

INSERT INTO `academic_schedules` (`id`, `schedule_type`, `start_time`, `end_time`, `description`, `is_active`, `created_at`) VALUES
(1, 'Morning', '07:00:00', '12:00:00', 'Morning Schedule (7:00 AM - 12:00 PM)', 1, '2025-08-10 15:13:27'),
(2, 'Afternoon', '13:00:00', '18:30:00', 'Afternoon Schedule (1:00 PM - 6:30 PM)', 1, '2025-08-10 15:13:27'),
(3, 'Evening', '18:00:00', '22:00:00', 'Evening Schedule (6:00 PM - 10:00 PM)', 1, '2025-08-10 15:13:27'),
(1, 'Morning', '07:00:00', '12:00:00', 'Morning Schedule (7:00 AM - 12:00 PM)', 1, '2025-08-10 11:13:27'),
(2, 'Afternoon', '13:00:00', '18:30:00', 'Afternoon Schedule (1:00 PM - 6:30 PM)', 1, '2025-08-10 11:13:27'),
(3, 'Evening', '18:00:00', '22:00:00', 'Evening Schedule (6:00 PM - 10:00 PM)', 1, '2025-08-10 11:13:27'),
(1, 'Morning', '07:00:00', '12:00:00', 'Morning Schedule (7:00 AM - 12:00 PM)', 1, '2025-08-10 15:13:27'),
(2, 'Afternoon', '13:00:00', '18:30:00', 'Afternoon Schedule (1:00 PM - 6:30 PM)', 1, '2025-08-10 15:13:27'),
(3, 'Evening', '18:00:00', '22:00:00', 'Evening Schedule (6:00 PM - 10:00 PM)', 1, '2025-08-10 15:13:27'),
(1, 'Morning', '07:00:00', '12:00:00', 'Morning Schedule (7:00 AM - 12:00 PM)', 1, '2025-08-10 11:13:27'),
(2, 'Afternoon', '13:00:00', '18:30:00', 'Afternoon Schedule (1:00 PM - 6:30 PM)', 1, '2025-08-10 11:13:27'),
(3, 'Evening', '18:00:00', '22:00:00', 'Evening Schedule (6:00 PM - 10:00 PM)', 1, '2025-08-10 11:13:27'),
(1, 'Morning', '07:00:00', '12:00:00', 'Morning Schedule (7:00 AM - 12:00 PM)', 1, '2025-08-10 15:13:27'),
(2, 'Afternoon', '13:00:00', '18:30:00', 'Afternoon Schedule (1:00 PM - 6:30 PM)', 1, '2025-08-10 15:13:27'),
(3, 'Evening', '18:00:00', '22:00:00', 'Evening Schedule (6:00 PM - 10:00 PM)', 1, '2025-08-10 15:13:27'),
(1, 'Morning', '07:00:00', '12:00:00', 'Morning Schedule (7:00 AM - 12:00 PM)', 1, '2025-08-10 11:13:27'),
(2, 'Afternoon', '13:00:00', '18:30:00', 'Afternoon Schedule (1:00 PM - 6:30 PM)', 1, '2025-08-10 11:13:27'),
(3, 'Evening', '18:00:00', '22:00:00', 'Evening Schedule (6:00 PM - 10:00 PM)', 1, '2025-08-10 11:13:27');

-- --------------------------------------------------------

--
-- Table structure for table `admission_users`
--

CREATE TABLE `admission_users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `secret_question` varchar(100) NOT NULL,
  `secret_answer` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `temp_password` varchar(255) DEFAULT NULL,
  `notification` text DEFAULT NULL,
  `notification_read` tinyint(1) DEFAULT 0,
  `document_status` enum('pending','verified','rejected','partially_verified') DEFAULT 'pending' COMMENT 'Document verification status from registrar system',
  `tuition_status` enum('unpaid','partially_paid','paid') DEFAULT 'unpaid' COMMENT 'Tuition payment status from treasury system'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admission_users`
--

INSERT INTO `admission_users` (`id`, `email`, `first_name`, `middle_name`, `last_name`, `suffix`, `secret_question`, `secret_answer`, `password`, `created_at`, `status`, `temp_password`, `notification`, `notification_read`, `document_status`, `tuition_status`) VALUES
(1, 'test@gmail.com', 'Donal', 'Villaplana', 'Walter', '', 'mother_maiden', 'Villaplana', 'WALTER123', '2025-07-27 10:02:28', 'approved', NULL, NULL, 0, 'verified', 'unpaid'),
(2, 'walterdonal011@gmail.com', 'Donal May', 'Villaplana', 'Walter', '', 'first_pet', 'Tisoy', '$2y$10$wspJz3db95fijhrlnbiKRuMDZstyCn1JfgMZoZjC.yzdkb5n36Bty', '2025-07-27 10:07:14', 'approved', NULL, NULL, 0, 'verified', 'unpaid'),
(3, 'marolon@gmail.com', 'Marolon', '', 'Gane', '', 'birth_city', 'dasma', 'walter1234', '2025-08-13 08:05:41', 'approved', NULL, 'Your pre-enrollment for section BSIT-11M1 has been approved.', 0, 'verified', 'unpaid'),
(4, 'reyna.eran@gmail.com', 'Reyna', '', 'Eran', '', 'first_pet', 'mingming', '$2y$10$6ODvOf6Af3nP7CZ64.4KduGIEfSxkhNfyyJRfjsAhynQZ72H1ueMy', '2025-08-14 02:58:08', 'pending', NULL, NULL, 0, 'pending', 'unpaid'),
(5, 'marlon@gmail.com', 'Donal', '', 'Gane', '', 'first_pet', 'Coco', '$2y$10$U1O4.oqxkbmYL./1bViFLeWQzRQH4dv6HkNFrRx8tCFYQSw13lxcK', '2025-08-14 03:19:37', 'approved', NULL, 'Your pre-enrollment for section BSIT-11A1 has been approved.', 0, 'verified', 'unpaid');

-- --------------------------------------------------------

--
-- Table structure for table `applicants`
--

CREATE TABLE `applicants` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `desired_course` varchar(100) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `zip` varchar(10) DEFAULT NULL,
  `region` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `barangay` varchar(100) DEFAULT NULL,
  `landline` varchar(20) DEFAULT NULL,
  `cellphone` varchar(20) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `civil_status` varchar(20) DEFAULT NULL,
  `nationality` varchar(50) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `birthplace` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `religion` varchar(50) DEFAULT NULL,
  `is_transferee` tinyint(1) DEFAULT 0,
  `is_als_graduate` tinyint(1) DEFAULT 0,
  `is_returnee` tinyint(1) DEFAULT 0,
  `is_dts_student` tinyint(1) DEFAULT 0,
  `is_cross_enrollee` tinyint(1) DEFAULT 0,
  `is_foreign_student` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicants`
--

INSERT INTO `applicants` (`id`, `user_id`, `desired_course`, `last_name`, `first_name`, `middle_name`, `suffix`, `address`, `zip`, `region`, `province`, `city`, `barangay`, `landline`, `cellphone`, `gender`, `civil_status`, `nationality`, `birthdate`, `birthplace`, `email`, `religion`, `is_transferee`, `is_als_graduate`, `is_returnee`, `is_dts_student`, `is_cross_enrollee`, `is_foreign_student`, `created_at`) VALUES
(1, 1, 'Bachelor of Science in Information Technology', 'Walter', 'Donal', 'Villaplana', 'Jr.', 'Kung saan', '4102', 'IV-A', 'Cavite', 'Bacoor', 'Mambog 3', '1+2331233', '09064940603', 'Male', '', 'Filipino', '2025-08-05', 'Pasay', 'test@gmail.com', 'Protestant', 1, 0, 0, 0, 0, 0, '2025-08-03 20:52:59'),
(2, 2, 'Bachelor of Science in Information Technology', 'Walter', 'Donal', 'Villaplana', 'Jr.', 'Dasmariñas City Cavite', '4102', 'IV-A', 'Cavite', 'Bacoor', 'Mambog 3', '1+2331233', '09064940603', 'Male', '', 'Filipino', '2025-08-22', 'Santa Christina', 'walterdonal011@gmail.com', 'Roman Catholic', 0, 0, 0, 0, 0, 0, '2025-08-10 14:02:04'),
(3, 3, 'Bachelor Of Science In Hospitality Management', 'Gane', 'Marolon', 'Villaplana', '', 'Kung saan', '4102', 'IV-A', 'Cavite', 'Bacoor City', 'Mambog 3', '1+2231', '+63 906 494 0603', 'Male', '', 'Chinese', '2003-08-17', 'Pasay', 'Marolon@gmail.com', 'Other', 0, 0, 0, 0, 0, 0, '2025-08-13 08:08:14'),
(4, 5, 'Bachelor of Science in Information Technology', 'Gane', 'Marolon', 'Villaplana', '', 'Kung saan', '4102', 'IV-A', 'Cavite', 'Bacoor City', 'Mambog 3', '1+2231', '+63 906 494 0603', 'Male', '', 'American', '2008-07-14', 'Pasay', 'registrar@ncst.edu.ph', 'Mormon', 0, 0, 0, 0, 0, 0, '2025-08-14 03:23:44');

-- --------------------------------------------------------

--
-- Table structure for table `applicant_documents`
--

CREATE TABLE `applicant_documents` (
  `id` int(11) NOT NULL,
  `applicant_id` int(11) NOT NULL,
  `document_type_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_at` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicant_documents`
--

INSERT INTO `applicant_documents` (`id`, `applicant_id`, `document_type_id`, `file_path`, `uploaded_at`, `status`, `remarks`) VALUES
(1, 1, 1, 'manual_submission', '2025-08-04 00:53:43', 'verified', ''),
(2, 1, 2, 'manual_submission', '2025-08-04 00:53:53', 'verified', ''),
(3, 1, 3, 'manual_submission', '2025-08-04 00:54:00', 'verified', ''),
(4, 1, 5, 'manual_submission', '2025-08-04 00:54:06', 'verified', ''),
(5, 1, 7, 'manual_submission', '2025-08-04 00:54:09', 'verified', ''),
(6, 1, 8, 'manual_submission', '2025-08-04 00:54:11', 'verified', ''),
(7, 1, 9, 'manual_submission', '2025-08-04 00:54:13', 'verified', ''),
(8, 2, 1, 'manual_submission', '2025-08-10 18:03:28', 'verified', ''),
(9, 2, 2, 'manual_submission', '2025-08-10 18:03:31', 'verified', ''),
(10, 2, 3, 'manual_submission', '2025-08-10 18:03:35', 'verified', ''),
(11, 2, 5, 'manual_submission', '2025-08-10 18:03:37', 'verified', ''),
(12, 1, 4, 'manual_submission', '2025-08-13 15:50:44', 'pending', NULL),
(13, 1, 6, 'manual_submission', '2025-08-13 15:56:38', 'pending', NULL),
(14, 3, 1, 'manual_submission', '2025-08-13 18:30:49', 'verified', ''),
(15, 3, 3, 'manual_submission', '2025-08-13 18:30:57', 'verified', ''),
(16, 3, 5, 'manual_submission', '2025-08-13 18:31:00', 'verified', ''),
(17, 3, 2, 'manual_submission', '2025-08-13 18:31:10', 'verified', ''),
(18, 4, 1, 'manual_submission', '2025-08-14 11:25:53', 'verified', ''),
(19, 4, 3, 'manual_submission', '2025-08-14 11:25:57', 'verified', ''),
(20, 4, 5, 'manual_submission', '2025-08-14 11:25:59', 'verified', ''),
(21, 4, 2, 'manual_submission', '2025-08-14 11:26:02', 'verified', ''),
(22, 4, 4, 'manual_submission', '2025-08-14 11:26:04', 'verified', ''),
(23, 4, 6, 'manual_submission', '2025-08-14 11:26:22', 'verified', '');

-- --------------------------------------------------------

--
-- Table structure for table `applicant_education`
--

CREATE TABLE `applicant_education` (
  `id` int(11) NOT NULL,
  `applicant_id` int(11) NOT NULL,
  `level` enum('primary','secondary','tertiary') NOT NULL,
  `school_name` varchar(150) NOT NULL,
  `year_graduated` year(4) DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicant_education`
--

INSERT INTO `applicant_education` (`id`, `applicant_id`, `level`, `school_name`, `year_graduated`, `course`) VALUES
(1, 1, 'primary', 'Public School', '1905', NULL),
(2, 1, 'secondary', 'Public High School', '1907', NULL),
(3, 1, 'tertiary', '', '0000', ''),
(4, 2, 'primary', 'Public School', '0000', NULL),
(5, 2, 'secondary', 'Public High School', '0000', NULL),
(6, 2, 'tertiary', '', '0000', ''),
(7, 3, 'primary', 'Public School', '2013', NULL),
(8, 3, 'secondary', 'Public High School', '2016', NULL),
(9, 3, 'tertiary', 'Private College/University', '2027', '12313'),
(10, 4, 'primary', 'Private School', '1995', NULL),
(11, 4, 'secondary', 'Public High School', '1904', NULL),
(12, 4, 'tertiary', '', '0000', '');

-- --------------------------------------------------------

--
-- Table structure for table `applicant_educational_plan`
--

CREATE TABLE `applicant_educational_plan` (
  `id` int(11) NOT NULL,
  `applicant_id` int(11) NOT NULL,
  `plan_name` varchar(100) DEFAULT NULL,
  `academic_achievement` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicant_educational_plan`
--

INSERT INTO `applicant_educational_plan` (`id`, `applicant_id`, `plan_name`, `academic_achievement`) VALUES
(1, 1, 'BDO Life', 'Salutatorian'),
(2, 2, 'Sun Life Education Plan', 'Honorable Mention'),
(3, 3, 'CAP Pension Plan', 'Salutatorian'),
(4, 4, 'Insular Life', 'Honorable Mention');

-- --------------------------------------------------------

--
-- Table structure for table `applicant_family_ncst`
--

CREATE TABLE `applicant_family_ncst` (
  `id` int(11) NOT NULL,
  `applicant_id` int(11) NOT NULL,
  `is_ncst_student` tinyint(1) DEFAULT 0,
  `siblings` int(11) DEFAULT NULL,
  `is_ncst_employee` tinyint(1) DEFAULT 0,
  `relationship` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicant_family_ncst`
--

INSERT INTO `applicant_family_ncst` (`id`, `applicant_id`, `is_ncst_student`, `siblings`, `is_ncst_employee`, `relationship`) VALUES
(1, 1, 1, 2, 1, 'Uncle'),
(2, 2, 1, 1, 1, 'Uncle'),
(3, 3, 0, 0, 0, ''),
(4, 4, 1, 3, 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `applicant_parent`
--

CREATE TABLE `applicant_parent` (
  `id` int(11) NOT NULL,
  `applicant_id` int(11) NOT NULL,
  `type` enum('father','mother','guardian') NOT NULL,
  `family_name` varchar(50) DEFAULT NULL,
  `given_name` varchar(50) DEFAULT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `deceased` tinyint(1) DEFAULT 0,
  `maiden_family_name` varchar(50) DEFAULT NULL,
  `maiden_middle_name` varchar(50) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `landline` varchar(20) DEFAULT NULL,
  `mobile_no` varchar(20) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `relationship` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicant_parent`
--

INSERT INTO `applicant_parent` (`id`, `applicant_id`, `type`, `family_name`, `given_name`, `middle_name`, `deceased`, `maiden_family_name`, `maiden_middle_name`, `address`, `landline`, `mobile_no`, `occupation`, `relationship`) VALUES
(1, 1, 'father', '', '', '0', 1, NULL, NULL, '', '', '', '', NULL),
(2, 1, 'mother', '', '', '0', 1, '', '', '', '', '', '', NULL),
(3, 1, 'guardian', 'Walter', 'Ramil', '0', 0, NULL, NULL, 'Kung Saan', '12331223', '321132132312132', '132312132213', '321321123321'),
(4, 2, 'father', '', '', '0', 1, NULL, NULL, '', '', '', '', NULL),
(5, 2, 'mother', '', '', '0', 1, '', '', '', '', '', '', NULL),
(6, 2, 'guardian', 'Walter', 'Ramil', '0', 0, NULL, NULL, 'Kung Saan', '12331223', '321132132312132', '132312132213', 'bdfbdfb'),
(7, 3, 'father', '', '', '0', 1, NULL, NULL, '', '', '', '', NULL),
(8, 3, 'mother', '', '', '0', 1, '', '', '', '', '', '', NULL),
(9, 3, 'guardian', 'Walter', 'Ramil', '0', 0, NULL, NULL, 'Kung Saan', '0123123', '23123123', 'Logistics', 'Guardian'),
(10, 4, 'father', '', '', '0', 1, NULL, NULL, '', '', '', '', NULL),
(11, 4, 'mother', '', '', '0', 1, '', '', '', '', '', '', NULL),
(12, 4, 'guardian', 'Walter', 'Ramil', '0', 0, NULL, NULL, 'Kung Saan', '0123123', '23123123', 'Logistics', 'Guardian');

-- --------------------------------------------------------

--
-- Table structure for table `applicant_source`
--

CREATE TABLE `applicant_source` (
  `id` int(11) NOT NULL,
  `applicant_id` int(11) NOT NULL,
  `source` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicant_source`
--

INSERT INTO `applicant_source` (`id`, `applicant_id`, `source`) VALUES
(1, 1, 'Leaflets'),
(2, 2, 'Billboards/Streamers'),
(3, 3, 'Posters'),
(4, 4, 'Posters');

-- --------------------------------------------------------

--
-- Table structure for table `applicant_work`
--

CREATE TABLE `applicant_work` (
  `id` int(11) NOT NULL,
  `applicant_id` int(11) NOT NULL,
  `is_working` tinyint(1) DEFAULT 0,
  `work_position` varchar(100) DEFAULT NULL,
  `work_shifts` tinyint(1) DEFAULT 0,
  `employer` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicant_work`
--

INSERT INTO `applicant_work` (`id`, `applicant_id`, `is_working`, `work_position`, `work_shifts`, `employer`) VALUES
(1, 1, 1, 'IT Support', 1, 'Teleperformance'),
(2, 2, 1, 'IT Support', 1, 'Teleperformance'),
(3, 3, 0, '', 0, ''),
(4, 4, 1, 'IT Support', 0, 'Teleperformance');

-- --------------------------------------------------------

--
-- Table structure for table `approved_students`
--

CREATE TABLE `approved_students` (
  `id` int(11) NOT NULL,
  `admission_user_id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `default_password` varchar(255) NOT NULL,
  `password_changed` tinyint(1) NOT NULL DEFAULT 0,
  `student_type` enum('freshman','transferee') NOT NULL DEFAULT 'freshman',
  `approved_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved_by` int(11) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `approved_students`
--

INSERT INTO `approved_students` (`id`, `admission_user_id`, `student_id`, `default_password`, `password_changed`, `student_type`, `approved_at`, `approved_by`, `status`, `updated_at`, `deleted_at`) VALUES
(1, 1, '2025-00001', 'WALTER', 1, 'transferee', '2025-08-10 13:15:34', NULL, 'active', NULL, NULL),
(2, 2, '2025-00002', 'WALTER123', 1, 'freshman', '2025-08-10 14:35:39', 2, 'active', NULL, NULL),
(3, 3, '2025-00003', 'GANE', 1, 'freshman', '2025-08-13 10:50:48', 2, 'active', NULL, NULL),
(4, 5, '2025-00004', 'Marlon_123', 1, '', '2025-08-14 03:26:36', 2, 'active', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bsit_1y_1s_subjects`
--

CREATE TABLE `bsit_1y_1s_subjects` (
  `id` int(50) NOT NULL,
  `year_level` int(50) NOT NULL,
  `semester` int(50) NOT NULL,
  `course_code` varchar(20) NOT NULL DEFAULT 'BSIT',
  `subject_code` text NOT NULL,
  `subject_description` text NOT NULL,
  `units` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=eucjpms COLLATE=eucjpms_bin;

--
-- Dumping data for table `bsit_1y_1s_subjects`
--

INSERT INTO `bsit_1y_1s_subjects` (`id`, `year_level`, `semester`, `course_code`, `subject_code`, `subject_description`, `units`) VALUES
(9, 1, 1, 'BSIT', 'GE003C', 'Mathematics in the Modern World', 3),
(10, 1, 1, 'BSIT', 'GE005', 'Science,Technology & Society', 3),
(11, 1, 1, 'BSIT', 'GE007', 'Contemporary World', 3),
(12, 1, 1, 'BSIT', 'GELECT 004IT', 'Living in the IT Era', 3),
(13, 1, 1, 'BSIT', 'IT102', 'Computer Programming 1', 3),
(14, 1, 1, 'BSIT', 'IT101', 'Introduction to Computing', 3),
(15, 1, 1, 'BSIT', 'NCST 001', 'Nation Builders (NCST Culture 1)', 3),
(16, 1, 1, 'BSIT', 'NSTP 001', 'National Service Training Program', 0),
(17, 1, 1, 'BSIT', 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2);

-- --------------------------------------------------------

--
-- Table structure for table `bsit_1y_2s_subjects`
--

CREATE TABLE `bsit_1y_2s_subjects` (
  `id` int(50) NOT NULL,
  `year_level` int(50) NOT NULL,
  `semester` int(50) NOT NULL,
  `course_code` varchar(20) NOT NULL DEFAULT 'BSIT',
  `subject_code` text NOT NULL,
  `subject_description` text NOT NULL,
  `units` int(50) NOT NULL,
  `preReq` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=eucjpms COLLATE=eucjpms_bin;

--
-- Dumping data for table `bsit_1y_2s_subjects`
--

INSERT INTO `bsit_1y_2s_subjects` (`id`, `year_level`, `semester`, `course_code`, `subject_code`, `subject_description`, `units`, `preReq`) VALUES
(1, 1, 2, 'BSIT', 'GE004', 'Understanding the Self', 3, 0),
(2, 1, 2, 'BSIT', 'GE008', 'Art Appreciation', 3, 0),
(3, 1, 2, 'BSIT', 'GELECT', 'Reading Visual Art', 3, 0),
(4, 1, 2, 'BSIT', 'IT103', 'Computer Programming 2', 3, 0),
(5, 1, 2, 'BSIT', 'IT104', 'Web System Technologies 1', 3, 0),
(6, 1, 2, 'BSIT', 'IT105', 'Discrete Structure 1', 3, 0),
(7, 1, 2, 'BSIT', 'IT106', 'Networking 1', 3, 0),
(8, 1, 2, 'BSIT', 'NSTP002', 'Nation Builders (NCST Culture 2)', 3, 0),
(9, 1, 2, 'BSIT', 'PATHFIT 2', 'Physical Activities Towards Health & Fitness 2', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `bsit_2y_1s_subjects`
--

CREATE TABLE `bsit_2y_1s_subjects` (
  `id` int(50) NOT NULL,
  `year_level` int(50) NOT NULL,
  `semester` int(50) NOT NULL,
  `course_code` varchar(20) NOT NULL DEFAULT 'BSIT',
  `subject_code` text NOT NULL,
  `subject_description` text NOT NULL,
  `units` int(50) NOT NULL,
  `preReq` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=eucjpms COLLATE=eucjpms_bin;

--
-- Dumping data for table `bsit_2y_1s_subjects`
--

INSERT INTO `bsit_2y_1s_subjects` (`id`, `year_level`, `semester`, `course_code`, `subject_code`, `subject_description`, `units`, `preReq`) VALUES
(1, 2, 1, 'BSIT', 'GE002', 'Reading in Philippine History', 3, NULL),
(2, 2, 1, 'BSIT', 'GE006', 'Ethics', 3, NULL),
(3, 2, 1, 'BSIT', 'IT201', 'Information Management 1', 3, 0),
(4, 2, 1, 'BSIT', 'IT202', 'Interactive Media Design', 3, 0),
(5, 2, 1, 'BSIT', 'IT203', 'Integrative Programming Technologies 1', 3, 0),
(6, 2, 1, 'BSIT', 'IT204', 'Discrete Structure 2', 3, 0),
(7, 2, 1, 'BSIT', 'IT205', 'Data Structures and Algorithms', 3, 0),
(8, 2, 1, 'BSIT', 'IT206', 'Web System Technologies 2', 3, 0),
(9, 2, 1, 'BSIT', 'PATHFIT 3', 'Physical Activities Towards Health & Fitness 3', 2, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bsit_2y_2s_subjects`
--

CREATE TABLE `bsit_2y_2s_subjects` (
  `id` int(50) NOT NULL,
  `year_level` int(50) NOT NULL,
  `semester` int(50) NOT NULL,
  `course_code` varchar(20) NOT NULL DEFAULT 'BSIT',
  `subject_code` text NOT NULL,
  `subject_description` text NOT NULL,
  `units` int(50) NOT NULL,
  `preReq` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=eucjpms COLLATE=eucjpms_bin;

--
-- Dumping data for table `bsit_2y_2s_subjects`
--

INSERT INTO `bsit_2y_2s_subjects` (`id`, `year_level`, `semester`, `course_code`, `subject_code`, `subject_description`, `units`, `preReq`) VALUES
(1, 2, 2, 'BSIT', 'GE001D', 'Purposive Communication', 3, 0),
(2, 2, 2, 'BSIT', 'GELECT009-IT', 'The Entrepreneurial Mind', 3, 0),
(3, 2, 2, 'BSIT', 'IT207', 'Application Development and Emerging Technologies 1', 3, 0),
(4, 2, 2, 'BSIT', 'IT208', 'Object Oriented Programming ', 3, 0),
(5, 2, 2, 'BSIT', 'IT209', 'Platform Technologies', 3, 0),
(6, 2, 2, 'BSIT', 'IT209', 'Platform Technologies', 3, 0),
(7, 2, 2, 'BSIT', 'IT210', 'Human Computer Interaction 1', 3, 0),
(8, 2, 2, 'BSIT', 'IT211', 'Information Management 2', 3, 0),
(9, 2, 2, 'BSIT', 'NCST002', 'Nation Builders(NCST Culture 2)', 3, 0),
(10, 2, 2, 'BSIT', 'PATHFIT 4', 'Physical Activities Towards Health & Fitness 4', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `bsit_3y_1s_subjects`
--

CREATE TABLE `bsit_3y_1s_subjects` (
  `id` int(50) NOT NULL,
  `year_level` int(50) NOT NULL,
  `semester` int(50) NOT NULL,
  `subject_code` text NOT NULL,
  `subject_description` text NOT NULL,
  `units` int(50) NOT NULL,
  `preReq` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=eucjpms COLLATE=eucjpms_bin;

--
-- Dumping data for table `bsit_3y_1s_subjects`
--

INSERT INTO `bsit_3y_1s_subjects` (`id`, `year_level`, `semester`, `subject_code`, `subject_description`, `units`, `preReq`) VALUES
(1, 3, 1, 'IT301', 'Human Computer Interaction 2', 3, 0),
(2, 3, 1, 'IT302', 'Systems Integration and Architecture 1', 3, 0),
(3, 3, 1, 'IT302', 'Systems Integration and Architecture 1', 3, 0),
(4, 3, 1, 'IT303', 'Networking 2', 3, 0),
(5, 3, 1, 'IT304', 'Quantitative Method', 3, 0),
(6, 3, 1, 'IT305', 'Social Issues and Professional Practices', 3, 0),
(7, 3, 1, 'IT306', 'Integrative Programming Technologies 2', 3, 0);

-- --------------------------------------------------------

--
-- Table structure for table `bsit_3y_2s_subjects`
--

CREATE TABLE `bsit_3y_2s_subjects` (
  `id` int(50) NOT NULL,
  `year_level` int(50) NOT NULL,
  `semester` int(50) NOT NULL,
  `subject_code` text NOT NULL,
  `subject_description` text NOT NULL,
  `units` int(50) NOT NULL,
  `preReq` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=eucjpms COLLATE=eucjpms_bin;

--
-- Dumping data for table `bsit_3y_2s_subjects`
--

INSERT INTO `bsit_3y_2s_subjects` (`id`, `year_level`, `semester`, `subject_code`, `subject_description`, `units`, `preReq`) VALUES
(1, 3, 2, 'IT307', 'Networking 3', 3, 0),
(2, 3, 2, 'IT308', 'Systems Integration and Architecture 2', 3, 0),
(3, 3, 2, 'IT309', 'Mobile Systems and Application', 3, 0),
(4, 3, 2, 'IT310', 'Information Assurance and Security 1', 3, 0),
(5, 3, 2, 'IT311', 'IT Capstone Project 1', 3, 0),
(6, 3, 2, 'IT311', 'IT Capstone Project 1', 3, 0),
(7, 3, 2, 'NCST003', 'Nation Builders (NCST Culture 3)', 3, 0);

-- --------------------------------------------------------

--
-- Table structure for table `bsit_4y_1s_subjects`
--

CREATE TABLE `bsit_4y_1s_subjects` (
  `id` int(50) NOT NULL,
  `year_level` int(50) NOT NULL,
  `semester` int(50) NOT NULL,
  `subject_code` text NOT NULL,
  `subject_description` text NOT NULL,
  `units` int(50) NOT NULL,
  `preReq` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=eucjpms COLLATE=eucjpms_bin;

--
-- Dumping data for table `bsit_4y_1s_subjects`
--

INSERT INTO `bsit_4y_1s_subjects` (`id`, `year_level`, `semester`, `subject_code`, `subject_description`, `units`, `preReq`) VALUES
(1, 4, 1, 'GE009', 'Rizal\'s Life and Works', 3, 0),
(2, 4, 1, 'IT401', 'Information Assurance and Security 2', 3, 0),
(3, 4, 1, 'IT402', 'Technopreneurship', 3, 0),
(4, 4, 1, 'IT402', 'Technopreneurship', 3, 0),
(5, 4, 1, 'IT403', 'System Administration and Maintenance', 3, 0),
(6, 4, 1, 'IT404', 'IT Capstone Project 2', 3, 0),
(7, 4, 1, 'NCST004', 'Nation Builders (Culture 4)', 3, 0);

-- --------------------------------------------------------

--
-- Table structure for table `bsit_4y_2s_subjects`
--

CREATE TABLE `bsit_4y_2s_subjects` (
  `id` int(50) NOT NULL,
  `year_level` int(50) NOT NULL,
  `semester` int(50) NOT NULL,
  `subject_code` text NOT NULL,
  `subject_description` text NOT NULL,
  `units` int(50) NOT NULL,
  `preReq` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=eucjpms COLLATE=eucjpms_bin;

--
-- Dumping data for table `bsit_4y_2s_subjects`
--

INSERT INTO `bsit_4y_2s_subjects` (`id`, `year_level`, `semester`, `subject_code`, `subject_description`, `units`, `preReq`) VALUES
(1, 4, 2, 'IT404', 'IT Practicum (486 Hours)', 6, 0);

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=eucjpms COLLATE=eucjpms_bin;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_code`, `course_name`, `description`, `is_active`, `created_at`) VALUES
(1, 'BSIT', 'Bachelor of Science in Information Technology', 'BSIT program', 1, '2025-08-10 15:13:27'),
(2, 'CS', 'Bachelor Science in Computer Science', '', 1, '2025-08-14 02:41:56');

-- --------------------------------------------------------

--
-- Table structure for table `discounts`
--

CREATE TABLE `discounts` (
  `id` int(11) NOT NULL,
  `discount_name` varchar(100) NOT NULL,
  `discount_type` enum('Percentage','Fixed Amount') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `eligibility_criteria` text DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discounts`
--

INSERT INTO `discounts` (`id`, `discount_name`, `discount_type`, `discount_value`, `eligibility_criteria`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Academic Excellence Scholarship', 'Percentage', 25.00, 'Students with GPA 1.5 or better', 'Active', '2025-08-13 21:17:55', '2025-08-13 21:17:55'),
(2, 'Sibling Discount', 'Percentage', 10.00, 'Students with siblings enrolled in the same school', 'Active', '2025-08-13 21:17:55', '2025-08-13 21:17:55'),
(3, 'Early Payment Discount', 'Percentage', 5.00, 'Payment made before the deadline', 'Active', '2025-08-13 21:17:55', '2025-08-13 21:17:55'),
(4, 'Athletic Scholarship', 'Fixed Amount', 5000.00, 'Student athletes representing the school', 'Active', '2025-08-13 21:17:55', '2025-08-13 21:17:55'),
(5, 'Financial Aid Grant', 'Fixed Amount', 3000.00, 'Students with demonstrated financial need', 'Active', '2025-08-13 21:17:55', '2025-08-13 21:17:55');

-- --------------------------------------------------------

--
-- Table structure for table `document_types`
--

CREATE TABLE `document_types` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT 1,
  `for_transferee` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `document_types`
--

INSERT INTO `document_types` (`id`, `name`, `description`, `is_required`, `for_transferee`) VALUES
(1, 'Birth Certificate (PSA)', 'Upload original PSA birth certificate (PDF, JPG, PNG)', 1, 0),
(2, 'Form 138/Report Card', 'Upload original and photocopy of Form 138/Report Card', 1, 0),
(3, 'Good Moral Character Certificate', 'Upload original certificate with dry seal', 1, 0),
(4, 'High School Diploma', 'Upload photocopy of high school diploma', 0, 0),
(5, '2x2 ID Pictures', 'Upload 2x2 ID pictures with white background and name tag', 1, 0),
(6, 'Marriage Certificate', 'Upload photocopy of marriage certificate (if applicable)', 0, 0),
(7, 'Certificate of Transfer', 'Upload original and photocopy of certificate of transfer', 1, 1),
(8, 'Certificate of Grades', 'Upload original and photocopy of certificate of grades', 1, 1),
(9, '1x1 ID Pictures', 'Upload 1x1 ID pictures with white background', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `enrollment_certificates`
--

CREATE TABLE `enrollment_certificates` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL COMMENT 'Foreign key to approved_students table',
  `section_code` varchar(20) NOT NULL,
  `enrollment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `academic_year` varchar(20) NOT NULL DEFAULT '2025-2026',
  `semester` varchar(20) NOT NULL DEFAULT '1st Semester',
  `year_level` varchar(20) NOT NULL,
  `course_code` varchar(20) NOT NULL DEFAULT 'BSIT',
  `total_units` decimal(5,2) NOT NULL DEFAULT 0.00,
  `tuition_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `laboratory_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `miscellaneous_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `installment_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `payment_status` enum('unpaid','partial','paid') NOT NULL DEFAULT 'unpaid',
  `payment_verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment_certificates`
--

INSERT INTO `enrollment_certificates` (`id`, `student_id`, `section_code`, `enrollment_date`, `academic_year`, `semester`, `year_level`, `course_code`, `total_units`, `tuition_fee`, `laboratory_fee`, `miscellaneous_fee`, `installment_charge`, `total_fee`, `status`, `payment_status`, `payment_verified_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'BSIT-11A1', '2025-08-12 14:38:46', '2025-2026', '1st Semester', '1st Year', 'BSIT', 23.00, 23000.00, 2800.00, 4500.00, 1500.00, 31815.00, 'approved', '', NULL, '2025-08-12 09:09:10', '2025-08-14 02:43:56'),
(2, 1, 'BSIT-31E1', '2025-08-12 14:19:59', '2025-2026', '1st Semester', '3rd Year', 'BSIT', 18.00, 18000.00, 3600.00, 4500.00, 1555.00, 27655.00, 'approved', 'partial', NULL, '2025-08-12 14:19:59', '2025-08-14 00:19:02'),
(4, 3, 'BSIT-11M1', '2025-08-13 17:03:25', '2025-2026', '1st Semester', '1st Year', 'BSIT', 23.00, 23000.00, 2800.00, 4500.00, 1500.00, 31800.00, 'approved', 'unpaid', NULL, '2025-08-13 17:03:25', '2025-08-14 00:39:48'),
(5, 4, 'BSIT-11A1', '2025-08-14 03:29:11', '2025-2026', '1st Semester', '1st Year', 'BSIT', 23.00, 23000.00, 2800.00, 4500.00, 1500.00, 31800.00, 'approved', '', NULL, '2025-08-14 03:29:11', '2025-08-14 03:33:13');

-- --------------------------------------------------------

--
-- Table structure for table `enrollment_certificate_subjects`
--

CREATE TABLE `enrollment_certificate_subjects` (
  `id` int(11) NOT NULL,
  `certificate_id` int(11) NOT NULL COMMENT 'Foreign key to enrollment_certificates table',
  `subject_code` varchar(20) NOT NULL,
  `subject_description` varchar(255) NOT NULL,
  `units` decimal(3,1) NOT NULL,
  `type` varchar(10) NOT NULL DEFAULT 'Lec',
  `days` varchar(10) NOT NULL,
  `start_time` varchar(10) NOT NULL,
  `end_time` varchar(10) NOT NULL,
  `room` varchar(20) NOT NULL,
  `instructor` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment_certificate_subjects`
--

INSERT INTO `enrollment_certificate_subjects` (`id`, `certificate_id`, `subject_code`, `subject_description`, `units`, `type`, `days`, `start_time`, `end_time`, `room`, `instructor`, `created_at`) VALUES
(1, 1, 'GE003C', 'Mathematics in the Modern World', 3.0, 'Lec', 'MWF', '1:00PM', '2:00PM', '2301', 'CLAVERIA, JEREMY', '2025-08-12 09:09:10'),
(2, 1, 'GE005', 'Science, Technology & Society', 3.0, 'Lec', 'TTh', '1:00PM', '2:30PM', '2305', 'COMP. STUD. INSTRUCTOR 013', '2025-08-12 09:09:10'),
(3, 1, 'GE007', 'Contemporary World', 3.0, 'Lec', 'MWF', '2:00PM', '3:00PM', '2301', 'LINTAG, ISABELLA', '2025-08-12 09:09:10'),
(4, 1, 'GELECT 004IT', 'Living in the IT Era', 3.0, 'Lec', 'TTh', '2:30PM', '4:00PM', '4205', 'ANDAL, MARK LORENS', '2025-08-12 09:09:10'),
(5, 1, 'IT102', 'Computer Programming 1', 3.0, 'Lec', 'MWF', '3:00PM', '5:00PM', '1108', 'NADALA, JOHN ROBERT', '2025-08-12 09:09:10'),
(6, 1, 'IT101', 'Introduction to Computing', 3.0, 'Lec', 'TTh', '4:00PM', '6:30PM', '2301', 'EDPSYCOM 009', '2025-08-12 09:09:10'),
(7, 1, 'NCST 001', 'Nation Builders (NCST Culture 1)', 3.0, 'Lec', 'MWF', '5:00PM', '6:00PM', '4205', 'SANTOS, MARIA CLARA', '2025-08-12 09:09:10'),
(8, 1, 'NSTP 001', 'National Service Training Program', 0.0, 'Lec', 'S', '1:00PM', '5:00PM', 'FLT RM. 5', 'GRANADA, JANE HANNAH M.', '2025-08-12 09:09:10'),
(9, 1, 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2.0, 'Lec', 'MWF', '1:00PM', '2:00PM', '2310', 'CRUZ, ANTONIO', '2025-08-12 09:09:10'),
(10, 2, 'IT301', 'Software Engineering', 3.0, 'Lec', 'MWF', '6:00PM', '7:00PM', '2301', 'SANTOS, MARIA CLARA', '2025-08-12 14:19:59'),
(11, 2, 'IT302', 'Network Administration', 3.0, 'Lec', 'TTh', '6:00PM', '7:30PM', '2305', 'CRUZ, ANTONIO', '2025-08-12 14:19:59'),
(12, 2, 'IT303', 'Mobile App Development', 3.0, 'Lec', 'MWF', '7:00PM', '8:00PM', '2301', 'LOPEZ, ROBERTO', '2025-08-12 14:19:59'),
(13, 2, 'IT304', 'Quantitative Method', 3.0, 'Lec', 'TTh', '7:30PM', '9:00PM', '2304', 'LOPEZ, ROBERTO', '2025-08-12 14:19:59'),
(14, 2, 'IT305', 'Social Issues and Professional Practices', 3.0, 'Lec', 'MWF', '8:00PM', '9:00PM', '2306', 'TORRES, ELENA', '2025-08-12 14:19:59'),
(15, 2, 'IT306', 'Integrative Programming Technologies 2', 3.0, 'Lec', 'MWF', '9:00PM', '10:00PM', '2307', 'RAMIREZ, DIEGO', '2025-08-12 14:19:59'),
(34, 4, 'GE003C', 'Mathematics in the Modern World', 3.0, 'Lec', 'MWF', '7:00AM', '8:00AM', '2301', 'CLAVERIA, JEREMY', '2025-08-13 17:03:25'),
(35, 4, 'GE005', 'Science, Technology & Society', 3.0, 'Lec', 'TTh', '8:00AM', '9:30AM', '2305', 'COMP. STUD. INSTRUCTOR 013', '2025-08-13 17:03:25'),
(36, 4, 'GE007', 'Contemporary World', 3.0, 'Lec', 'MWF', '9:30AM', '10:30AM', '2301', 'LINTAG, ISABELLA', '2025-08-13 17:03:25'),
(37, 4, 'GELECT 004IT', 'Living in the IT Era', 3.0, 'Lec', 'TTh', '10:30AM', '12:00PM', '4205', 'ANDAL, MARK LORENS', '2025-08-13 17:03:25'),
(38, 4, 'IT102', 'Computer Programming 1', 3.0, 'Lec', 'MWF', '10:30AM', '11:30AM', '1108', 'NADALA, JOHN ROBERT', '2025-08-13 17:03:25'),
(39, 4, 'IT101', 'Introduction to Computing', 3.0, 'Lec', 'MWF', '8:00AM', '9:00AM', '2301', 'EDPSYCOM 009', '2025-08-13 17:03:25'),
(40, 4, 'NCST 001', 'Nation Builders (NCST Culture 1)', 3.0, 'Lec', 'S', '10:00AM', '11:30AM', '4205', 'SANTOS, MARIA CLARA', '2025-08-13 17:03:25'),
(41, 4, 'NSTP 001', 'National Service Training Program', 0.0, 'Lec', 'TTh', '7:00AM', '8:00AM', 'FLT RM. 5', 'GRANADA, JANE HANNAH M.', '2025-08-13 17:03:25'),
(42, 4, 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2.0, 'Lec', 'TTh', '9:30AM', '10:30AM', '2310', 'CRUZ, ANTONIO', '2025-08-13 17:03:25'),
(43, 5, 'GE003C', 'Mathematics in the Modern World', 3.0, 'Lec', 'MWF', '1:00PM', '2:00PM', '2301', 'CLAVERIA, JEREMY', '2025-08-14 03:29:11'),
(44, 5, 'GE005', 'Science, Technology & Society', 3.0, 'Lec', 'TTh', '3:30PM', '5:00PM', '2305', 'COMP. STUD. INSTRUCTOR 013', '2025-08-14 03:29:11'),
(45, 5, 'GE007', 'Contemporary World', 3.0, 'Lec', 'MWF', '5:00PM', '6:00PM', '2301', 'LINTAG, ISABELLA', '2025-08-14 03:29:11'),
(46, 5, 'GELECT 004IT', 'Living in the IT Era', 3.0, 'Lec', 'S', '4:00PM', '5:30PM', '4205', 'ANDAL, MARK LORENS', '2025-08-14 03:29:11'),
(47, 5, 'IT102', 'Computer Programming 1', 3.0, 'Lec', 'S', '2:30PM', '4:00PM', '1108', 'NADALA, JOHN ROBERT', '2025-08-14 03:29:11'),
(48, 5, 'IT101', 'Introduction to Computing', 3.0, 'Lec', 'TTh', '1:00PM', '3:30PM', '2301', 'EDPSYCOM 009', '2025-08-14 03:29:11'),
(49, 5, 'NCST 001', 'Nation Builders (NCST Culture 1)', 3.0, 'Lec', 'MWF', '2:30PM', '3:30PM', '4205', 'SANTOS, MARIA CLARA', '2025-08-14 03:29:11'),
(50, 5, 'NSTP 001', 'National Service Training Program', 0.0, 'Lec', 'TTh', '5:00PM', '6:00PM', 'FLT RM. 5', 'GRANADA, JANE HANNAH M.', '2025-08-14 03:29:11'),
(51, 5, 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2.0, 'Lec', 'MWF', '4:00PM', '5:00PM', '2310', 'CRUZ, ANTONIO', '2025-08-14 03:29:11');

-- --------------------------------------------------------

--
-- Table structure for table `enrollment_logs`
--

CREATE TABLE `enrollment_logs` (
  `id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment_logs`
--

INSERT INTO `enrollment_logs` (`id`, `enrollment_id`, `action`, `status`, `notes`, `created_at`) VALUES
(1, 1, 'final_enrollment', 'active', NULL, '2025-08-12 14:38:46');

-- --------------------------------------------------------

--
-- Table structure for table `enrollment_sections`
--

CREATE TABLE `enrollment_sections` (
  `id` int(11) NOT NULL,
  `section_code` varchar(20) NOT NULL,
  `section_name` varchar(100) NOT NULL,
  `course` varchar(20) NOT NULL DEFAULT 'BSIT',
  `year_level` int(1) NOT NULL,
  `semester` int(1) NOT NULL,
  `schedule_type` enum('Morning','Afternoon','Evening') NOT NULL,
  `schedule_number` int(1) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment_sections`
--

INSERT INTO `enrollment_sections` (`id`, `section_code`, `section_name`, `course`, `year_level`, `semester`, `schedule_type`, `schedule_number`, `is_active`, `created_at`) VALUES
(1, 'BSIT-11M1', 'BSIT - 11M1 (Morning Schedule)', 'BSIT', 1, 1, 'Morning', 1, 1, '2025-08-10 15:13:27'),
(2, 'BSIT-11M2', 'BSIT - 11M2 (Morning Schedule)', 'BSIT', 1, 1, 'Morning', 2, 1, '2025-08-10 15:13:27'),
(3, 'BSIT-11A1', 'BSIT - 11A1 (Afternoon Schedule)', 'BSIT', 1, 1, 'Afternoon', 1, 1, '2025-08-10 15:13:27'),
(4, 'BSIT-11A2', 'BSIT - 11A2 (Afternoon Schedule)', 'BSIT', 1, 1, 'Afternoon', 2, 1, '2025-08-10 15:13:27'),
(5, 'BSIT-11E1', 'BSIT - 11E1 (Evening Schedule)', 'BSIT', 1, 1, 'Evening', 1, 1, '2025-08-10 15:13:27'),
(6, 'BSIT-11E2', 'BSIT - 11E2 (Evening Schedule)', 'BSIT', 1, 1, 'Evening', 2, 1, '2025-08-10 15:13:27'),
(7, 'BSIT-21M1', 'BSIT - 21M1 (Morning Schedule)', 'BSIT', 2, 1, 'Morning', 1, 1, '2025-08-10 15:13:27'),
(8, 'BSIT-21M2', 'BSIT - 21M2 (Morning Schedule)', 'BSIT', 2, 1, 'Morning', 2, 1, '2025-08-10 15:13:27'),
(9, 'BSIT-21A1', 'BSIT - 21A1 (Afternoon Schedule)', 'BSIT', 2, 1, 'Afternoon', 1, 1, '2025-08-10 15:13:27'),
(10, 'BSIT-21A2', 'BSIT - 21A2 (Afternoon Schedule)', 'BSIT', 2, 1, 'Afternoon', 2, 1, '2025-08-10 15:13:27'),
(11, 'BSIT-21E1', 'BSIT - 21E1 (Evening Schedule)', 'BSIT', 2, 1, 'Evening', 1, 1, '2025-08-10 15:13:27'),
(12, 'BSIT-21E2', 'BSIT - 21E2 (Evening Schedule)', 'BSIT', 2, 1, 'Evening', 2, 1, '2025-08-10 15:13:27'),
(13, 'BSIT-31M1', 'BSIT - 31M1 (Morning Schedule)', 'BSIT', 3, 1, 'Morning', 1, 1, '2025-08-10 15:13:27'),
(14, 'BSIT-31M2', 'BSIT - 31M2 (Morning Schedule)', 'BSIT', 3, 1, 'Morning', 2, 1, '2025-08-10 15:13:27'),
(15, 'BSIT-31A1', 'BSIT - 31A1 (Afternoon Schedule)', 'BSIT', 3, 1, 'Afternoon', 1, 1, '2025-08-10 15:13:27'),
(16, 'BSIT-31A2', 'BSIT - 31A2 (Afternoon Schedule)', 'BSIT', 3, 1, 'Afternoon', 2, 1, '2025-08-10 15:13:27'),
(17, 'BSIT-31E1', 'BSIT - 31E1 (Evening Schedule)', 'BSIT', 3, 1, 'Evening', 1, 1, '2025-08-10 15:13:27'),
(18, 'BSIT-31E2', 'BSIT - 31E2 (Evening Schedule)', 'BSIT', 3, 1, 'Evening', 2, 1, '2025-08-10 15:13:27'),
(19, 'BSIT-41M1', 'BSIT - 41M1 (Morning Schedule)', 'BSIT', 4, 1, 'Morning', 1, 1, '2025-08-10 15:13:27'),
(20, 'BSIT-41M2', 'BSIT - 41M2 (Morning Schedule)', 'BSIT', 4, 1, 'Morning', 2, 1, '2025-08-10 15:13:27'),
(21, 'BSIT-41A1', 'BSIT - 41A1 (Afternoon Schedule)', 'BSIT', 4, 1, 'Afternoon', 1, 1, '2025-08-10 15:13:27'),
(22, 'BSIT-41A2', 'BSIT - 41A2 (Afternoon Schedule)', 'BSIT', 4, 1, 'Afternoon', 2, 1, '2025-08-10 15:13:27'),
(23, 'BSIT-41E1', 'BSIT - 41E1 (Evening Schedule)', 'BSIT', 4, 1, 'Evening', 1, 1, '2025-08-10 15:13:27'),
(24, 'BSIT-41E2', 'BSIT - 41E2 (Evening Schedule)', 'BSIT', 4, 1, 'Evening', 2, 1, '2025-08-10 15:13:27');

-- --------------------------------------------------------

--
-- Table structure for table `enrollment_subjects`
--

CREATE TABLE `enrollment_subjects` (
  `id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `subject_description` varchar(255) NOT NULL,
  `units` decimal(3,1) NOT NULL,
  `type` varchar(10) NOT NULL DEFAULT 'Lec',
  `days` varchar(10) NOT NULL,
  `start_time` varchar(10) NOT NULL,
  `end_time` varchar(10) NOT NULL,
  `room` varchar(20) NOT NULL,
  `instructor` varchar(100) NOT NULL,
  `is_enrollable` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment_subjects`
--

INSERT INTO `enrollment_subjects` (`id`, `section_id`, `subject_code`, `subject_description`, `units`, `type`, `days`, `start_time`, `end_time`, `room`, `instructor`, `is_enrollable`, `created_at`) VALUES
(1, 1, 'GE003C', 'Mathematics in the Modern World', 3.0, 'Lec', 'MWF', '7:00AM', '8:00AM', '2301', 'CLAVERIA, JEREMY', 1, '2025-08-10 15:13:27'),
(2, 1, 'GE005', 'Science, Technology & Society', 3.0, 'Lec', 'TTh', '8:00AM', '9:30AM', '2305', 'COMP. STUD. INSTRUCTOR 013', 1, '2025-08-10 15:13:27'),
(3, 1, 'GE007', 'Contemporary World', 3.0, 'Lec', 'MWF', '9:30AM', '10:30AM', '2301', 'LINTAG, ISABELLA', 1, '2025-08-10 15:13:27'),
(4, 1, 'GELECT 004IT', 'Living in the IT Era', 3.0, 'Lec', 'TTh', '10:30AM', '12:00PM', '4205', 'ANDAL, MARK LORENS', 1, '2025-08-10 15:13:27'),
(5, 1, 'IT102', 'Computer Programming 1', 3.0, 'Lec', 'MWF', '10:30AM', '11:30AM', '1108', 'NADALA, JOHN ROBERT', 1, '2025-08-10 15:13:27'),
(6, 1, 'IT101', 'Introduction to Computing', 3.0, 'Lec', 'MWF', '8:00AM', '9:00AM', '2301', 'EDPSYCOM 009', 1, '2025-08-10 15:13:27'),
(7, 1, 'NCST 001', 'Nation Builders (NCST Culture 1)', 3.0, 'Lec', 'S', '10:00AM', '11:30AM', '4205', 'SANTOS, MARIA CLARA', 1, '2025-08-10 15:13:27'),
(8, 1, 'NSTP 001', 'National Service Training Program', 0.0, 'Lec', 'TTh', '7:00AM', '8:00AM', 'FLT RM. 5', 'GRANADA, JANE HANNAH M.', 1, '2025-08-10 15:13:27'),
(9, 1, 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2.0, 'Lec', 'TTh', '9:30AM', '10:30AM', '2310', 'CRUZ, ANTONIO', 1, '2025-08-10 15:13:27'),
(10, 2, 'GE003C', 'Mathematics in the Modern World', 3.0, 'Lec', 'MWF', '7:00AM', '8:00AM', '2301', 'CLAVERIA, JEREMY', 1, '2025-08-10 15:13:27'),
(11, 2, 'GE005', 'Science, Technology & Society', 3.0, 'Lec', 'TTh', '8:30AM', '10:00AM', '2305', 'COMP. STUD. INSTRUCTOR 013', 1, '2025-08-10 15:13:27'),
(12, 2, 'GE007', 'Contemporary World', 3.0, 'Lec', 'MWF', '10:00AM', '11:00AM', '2301', 'LINTAG, ISABELLA', 1, '2025-08-10 15:13:27'),
(13, 2, 'GELECT 004IT', 'Living in the IT Era', 3.0, 'Lec', 'MWF', '8:00AM', '9:00AM', '4205', 'ANDAL, MARK LORENS', 1, '2025-08-10 15:13:27'),
(14, 2, 'IT102', 'Computer Programming 1', 3.0, 'Lec', 'MWF', '9:00AM', '10:00AM', '1108', 'NADALA, JOHN ROBERT', 1, '2025-08-10 15:13:27'),
(15, 2, 'IT101', 'Introduction to Computing', 3.0, 'Lec', 'TTh', '7:00AM', '8:30AM', '2301', 'EDPSYCOM 009', 1, '2025-08-10 15:13:27'),
(16, 2, 'NCST 001', 'Nation Builders (NCST Culture 1)', 3.0, 'Lec', 'TTh', '10:00AM', '11:30AM', '4205', 'SANTOS, MARIA CLARA', 1, '2025-08-10 15:13:27'),
(17, 2, 'NSTP 001', 'National Service Training Program', 0.0, 'Lec', 'MWF', '11:00AM', '12:00PM', 'FLT RM. 5', 'GRANADA, JANE HANNAH M.', 1, '2025-08-10 15:13:27'),
(18, 2, 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2.0, 'Lec', 'S', '10:00AM', '11:30AM', '2310', 'CRUZ, ANTONIO', 1, '2025-08-10 15:13:27'),
(19, 3, 'GE003C', 'Mathematics in the Modern World', 3.0, 'Lec', 'MWF', '1:00PM', '2:00PM', '2301', 'CLAVERIA, JEREMY', 1, '2025-08-10 15:13:27'),
(20, 3, 'GE005', 'Science, Technology & Society', 3.0, 'Lec', 'TTh', '3:30PM', '5:00PM', '2305', 'COMP. STUD. INSTRUCTOR 013', 1, '2025-08-10 15:13:27'),
(21, 3, 'GE007', 'Contemporary World', 3.0, 'Lec', 'MWF', '5:00PM', '6:00PM', '2301', 'LINTAG, ISABELLA', 1, '2025-08-10 15:13:27'),
(22, 3, 'GELECT 004IT', 'Living in the IT Era', 3.0, 'Lec', 'S', '4:00PM', '5:30PM', '4205', 'ANDAL, MARK LORENS', 1, '2025-08-10 15:13:27'),
(23, 3, 'IT102', 'Computer Programming 1', 3.0, 'Lec', 'S', '2:30PM', '4:00PM', '1108', 'NADALA, JOHN ROBERT', 1, '2025-08-10 15:13:27'),
(24, 3, 'IT101', 'Introduction to Computing', 3.0, 'Lec', 'TTh', '1:00PM', '3:30PM', '2301', 'EDPSYCOM 009', 1, '2025-08-10 15:13:27'),
(25, 3, 'NCST 001', 'Nation Builders (NCST Culture 1)', 3.0, 'Lec', 'MWF', '2:30PM', '3:30PM', '4205', 'SANTOS, MARIA CLARA', 1, '2025-08-10 15:13:27'),
(26, 3, 'NSTP 001', 'National Service Training Program', 0.0, 'Lec', 'TTh', '5:00PM', '6:00PM', 'FLT RM. 5', 'GRANADA, JANE HANNAH M.', 1, '2025-08-10 15:13:27'),
(27, 3, 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2.0, 'Lec', 'MWF', '4:00PM', '5:00PM', '2310', 'CRUZ, ANTONIO', 1, '2025-08-10 15:13:27'),
(28, 4, 'GE003C', 'Mathematics in the Modern World', 3.0, 'Lec', 'MWF', '1:00PM', '2:00PM', '2301', 'CLAVERIA, JEREMY', 1, '2025-08-10 15:13:27'),
(29, 4, 'GE005', 'Science, Technology & Society', 3.0, 'Lec', 'TTh', '4:00PM', '5:30PM', '2305', 'COMP. STUD. INSTRUCTOR 013', 1, '2025-08-10 15:13:27'),
(30, 4, 'GE007', 'Contemporary World', 3.0, 'Lec', 'MWF', '2:00PM', '3:00PM', '2301', 'LINTAG, ISABELLA', 1, '2025-08-10 15:13:27'),
(31, 4, 'GELECT 004IT', 'Living in the IT Era', 3.0, 'Lec', 'MWF', '5:30PM', '6:30PM', '4205', 'ANDAL, MARK LORENS', 1, '2025-08-10 15:13:27'),
(32, 4, 'IT102', 'Computer Programming 1', 3.0, 'Lec', 'TTh', '5:30PM', '6:30PM', '1108', 'NADALA, JOHN ROBERT', 1, '2025-08-10 15:13:27'),
(33, 4, 'IT101', 'Introduction to Computing', 3.0, 'Lec', 'TTh', '1:30PM', '4:00PM', '2301', 'EDPSYCOM 009', 1, '2025-08-10 15:13:27'),
(34, 4, 'NCST 001', 'Nation Builders (NCST Culture 1)', 3.0, 'Lec', 'MWF', '3:00PM', '4:00PM', '4205', 'SANTOS, MARIA CLARA', 1, '2025-08-10 15:13:27'),
(35, 4, 'NSTP 001', 'National Service Training Program', 0.0, 'Lec', 'S', '4:00PM', '5:30PM', 'FLT RM. 5', 'GRANADA, JANE HANNAH M.', 1, '2025-08-10 15:13:27'),
(36, 4, 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2.0, 'Lec', 'MWF', '4:30PM', '5:30PM', '2310', 'CRUZ, ANTONIO', 1, '2025-08-10 15:13:27'),
(37, 5, 'GE003C', 'Mathematics in the Modern World', 3.0, 'Lec', 'MWF', '6:00PM', '7:00PM', '2301', 'CLAVERIA, JEREMY', 1, '2025-08-10 15:13:27'),
(38, 5, 'GE005', 'Science, Technology & Society', 3.0, 'Lec', 'TTh', '6:00PM', '7:30PM', '2305', 'COMP. STUD. INSTRUCTOR 013', 1, '2025-08-10 15:13:27'),
(39, 5, 'GE007', 'Contemporary World', 3.0, 'Lec', 'MWF', '7:00PM', '8:00PM', '2301', 'LINTAG, ISABELLA', 1, '2025-08-10 15:13:27'),
(40, 5, 'GELECT 004IT', 'Living in the IT Era', 3.0, 'Lec', 'TTh', '7:30PM', '9:00PM', '4205', 'ANDAL, MARK LORENS', 1, '2025-08-10 15:13:27'),
(41, 5, 'IT102', 'Computer Programming 1', 3.0, 'Lec', 'MWF', '9:00PM', '10:00PM', '1108', 'NADALA, JOHN ROBERT', 1, '2025-08-10 15:13:27'),
(42, 5, 'IT101', 'Introduction to Computing', 3.0, 'Lec', 'MWF', '8:00PM', '9:00PM', '2301', 'EDPSYCOM 009', 1, '2025-08-10 15:13:27'),
(43, 5, 'NCST 001', 'Nation Builders (NCST Culture 1)', 3.0, 'Lec', 'TTh', '9:00PM', '10:00PM', '4205', 'SANTOS, MARIA CLARA', 1, '2025-08-10 15:13:27'),
(44, 5, 'NSTP 001', 'National Service Training Program', 0.0, 'Lec', 'S', '6:00PM', '7:30PM', 'FLT RM. 5', 'GRANADA, JANE HANNAH M.', 1, '2025-08-10 15:13:27'),
(45, 5, 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2.0, 'Lec', 'S', '7:30PM', '9:00PM', '2310', 'CRUZ, ANTONIO', 1, '2025-08-10 15:13:27'),
(46, 6, 'GE003C', 'Mathematics in the Modern World', 3.0, 'Lec', 'MWF', '6:00PM', '7:00PM', '2301', 'CLAVERIA, JEREMY', 1, '2025-08-10 15:13:27'),
(47, 6, 'GE005', 'Science, Technology & Society', 3.0, 'Lec', 'TTh', '6:00PM', '7:30PM', '2305', 'COMP. STUD. INSTRUCTOR 013', 1, '2025-08-10 15:13:27'),
(48, 6, 'GE007', 'Contemporary World', 3.0, 'Lec', 'MWF', '7:00PM', '8:00PM', '2301', 'LINTAG, ISABELLA', 1, '2025-08-10 15:13:27'),
(49, 6, 'GELECT 004IT', 'Living in the IT Era', 3.0, 'Lec', 'TTh', '7:30PM', '9:00PM', '4205', 'ANDAL, MARK LORENS', 1, '2025-08-10 15:13:27'),
(50, 6, 'IT102', 'Computer Programming 1', 3.0, 'Lec', 'MWF', '9:00PM', '10:00PM', '1108', 'NADALA, JOHN ROBERT', 1, '2025-08-10 15:13:27'),
(51, 6, 'IT101', 'Introduction to Computing', 3.0, 'Lec', 'MWF', '8:00PM', '9:00PM', '2301', 'EDPSYCOM 009', 1, '2025-08-10 15:13:27'),
(52, 6, 'NCST 001', 'Nation Builders (NCST Culture 1)', 3.0, 'Lec', 'TTh', '9:00PM', '10:00PM', '4205', 'SANTOS, MARIA CLARA', 1, '2025-08-10 15:13:27'),
(53, 6, 'NSTP 001', 'National Service Training Program', 0.0, 'Lec', 'S', '6:00PM', '7:30PM', 'FLT RM. 5', 'GRANADA, JANE HANNAH M.', 1, '2025-08-10 15:13:27'),
(54, 6, 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2.0, 'Lec', 'S', '7:30PM', '9:00PM', '2310', 'CRUZ, ANTONIO', 1, '2025-08-10 15:13:27'),
(55, 7, 'IT201', 'Data Structures and Algorithms', 3.0, 'Lec', 'MWF', '7:00AM', '8:00AM', '2301', 'INSTRUCTOR 1', 1, '2025-08-10 15:13:27'),
(56, 7, 'IT202', 'Database Management Systems', 3.0, 'Lec', 'TTh', '8:00AM', '9:30AM', '2305', 'INSTRUCTOR 2', 1, '2025-08-10 15:13:27'),
(57, 7, 'IT203', 'Web Development', 3.0, 'Lec', 'MWF', '9:30AM', '10:30AM', '2301', 'INSTRUCTOR 3', 1, '2025-08-10 15:13:27'),
(58, 8, 'IT201', 'Data Structures and Algorithms', 3.0, 'Lec', 'MWF', '7:00AM', '8:00AM', '2301', 'INSTRUCTOR 1', 1, '2025-08-10 15:13:27'),
(59, 8, 'IT202', 'Database Management Systems', 3.0, 'Lec', 'TTh', '8:30AM', '10:00AM', '2305', 'INSTRUCTOR 2', 1, '2025-08-10 15:13:27'),
(60, 8, 'IT203', 'Web Development', 3.0, 'Lec', 'MWF', '10:00AM', '11:00AM', '2301', 'INSTRUCTOR 3', 1, '2025-08-10 15:13:27'),
(61, 9, 'IT201', 'Data Structures and Algorithms', 3.0, 'Lec', 'MWF', '2:00PM', '3:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-10 15:13:27'),
(62, 9, 'IT202', 'Database Management Systems', 3.0, 'Lec', 'TTh', '2:30PM', '4:00PM', '2305', 'INSTRUCTOR 2', 1, '2025-08-10 15:13:27'),
(63, 9, 'IT203', 'Web Development', 3.0, 'Lec', 'MWF', '3:00PM', '4:00PM', '2301', 'INSTRUCTOR 3', 1, '2025-08-10 15:13:27'),
(64, 10, 'IT201', 'Data Structures and Algorithms', 3.0, 'Lec', 'MWF', '2:00PM', '3:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-10 15:13:27'),
(65, 10, 'IT202', 'Database Management Systems', 3.0, 'Lec', 'TTh', '2:30PM', '4:00PM', '2305', 'INSTRUCTOR 2', 1, '2025-08-10 15:13:27'),
(66, 10, 'IT203', 'Web Development', 3.0, 'Lec', 'MWF', '3:00PM', '4:00PM', '2301', 'INSTRUCTOR 3', 1, '2025-08-10 15:13:27'),
(67, 11, 'IT201', 'Data Structures and Algorithms', 3.0, 'Lec', 'MWF', '7:00PM', '8:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-10 15:13:27'),
(68, 11, 'IT202', 'Database Management Systems', 3.0, 'Lec', 'TTh', '7:30PM', '9:00PM', '2305', 'INSTRUCTOR 2', 1, '2025-08-10 15:13:27'),
(69, 11, 'IT203', 'Web Development', 3.0, 'Lec', 'MWF', '8:00PM', '9:00PM', '2301', 'INSTRUCTOR 3', 1, '2025-08-10 15:13:27'),
(70, 12, 'IT201', 'Data Structures and Algorithms', 3.0, 'Lec', 'MWF', '7:00PM', '8:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-10 15:13:27'),
(71, 12, 'IT202', 'Database Management Systems', 3.0, 'Lec', 'TTh', '7:30PM', '9:00PM', '2305', 'INSTRUCTOR 2', 1, '2025-08-10 15:13:27'),
(72, 12, 'IT203', 'Web Development', 3.0, 'Lec', 'MWF', '8:00PM', '9:00PM', '2301', 'INSTRUCTOR 3', 1, '2025-08-10 15:13:27'),
(73, 13, 'IT301', 'Software Engineering', 3.0, 'Lec', 'MWF', '7:00AM', '8:00AM', '2301', 'INSTRUCTOR 4', 1, '2025-08-10 15:13:27'),
(74, 13, 'IT302', 'Network Administration', 3.0, 'Lec', 'TTh', '8:00AM', '9:30AM', '2305', 'INSTRUCTOR 5', 1, '2025-08-10 15:13:27'),
(75, 13, 'IT303', 'Mobile App Development', 3.0, 'Lec', 'MWF', '9:30AM', '10:30AM', '2301', 'INSTRUCTOR 6', 1, '2025-08-10 15:13:27'),
(76, 19, 'IT401', 'IT Capstone Project 1', 3.0, 'Lec', 'MWF', '7:00AM', '8:00AM', '2301', 'INSTRUCTOR 7', 1, '2025-08-10 15:13:27'),
(77, 19, 'IT402', 'Technopreneurship', 3.0, 'Lec', 'TTh', '8:00AM', '9:30AM', '2305', 'INSTRUCTOR 8', 1, '2025-08-10 15:13:27'),
(78, 19, 'IT403', 'System Administration', 3.0, 'Lec', 'MWF', '9:30AM', '10:30AM', '2301', 'INSTRUCTOR 9', 1, '2025-08-10 15:13:27'),
(79, 14, 'IT301', 'Software Engineering', 3.0, 'Lec', 'MWF', '7:00AM', '8:00AM', '2301', 'INSTRUCTOR 4', 1, '2025-08-10 15:13:27'),
(80, 14, 'IT302', 'Network Administration', 3.0, 'Lec', 'TTh', '8:00AM', '9:30AM', '2305', 'INSTRUCTOR 5', 1, '2025-08-10 15:13:27'),
(81, 14, 'IT303', 'Mobile App Development', 3.0, 'Lec', 'MWF', '9:30AM', '10:30AM', '2301', 'INSTRUCTOR 6', 1, '2025-08-10 15:13:27'),
(82, 15, 'IT301', 'Software Engineering', 3.0, 'Lec', 'MWF', '4:00PM', '5:00PM', '2301', 'INSTRUCTOR 4', 1, '2025-08-10 15:13:27'),
(83, 15, 'IT302', 'Network Administration', 3.0, 'Lec', 'TTh', '1:00PM', '2:30PM', '2305', 'INSTRUCTOR 5', 1, '2025-08-10 15:13:27'),
(84, 15, 'IT303', 'Mobile App Development', 3.0, 'Lec', 'MWF', '5:00PM', '6:00PM', '2301', 'INSTRUCTOR 6', 1, '2025-08-10 15:13:27'),
(85, 16, 'IT301', 'Software Engineering', 3.0, 'Lec', 'MWF', '4:00PM', '5:00PM', '2301', 'INSTRUCTOR 4', 1, '2025-08-10 15:13:27'),
(86, 16, 'IT302', 'Network Administration', 3.0, 'Lec', 'TTh', '1:00PM', '2:30PM', '2305', 'INSTRUCTOR 5', 1, '2025-08-10 15:13:27'),
(87, 16, 'IT303', 'Mobile App Development', 3.0, 'Lec', 'MWF', '5:00PM', '6:00PM', '2301', 'INSTRUCTOR 6', 1, '2025-08-10 15:13:27'),
(88, 17, 'IT301', 'Software Engineering', 3.0, 'Lec', 'MWF', '6:00PM', '7:00PM', '2301', 'SANTOS, MARIA CLARA', 1, '2025-08-10 15:13:27'),
(89, 17, 'IT302', 'Network Administration', 3.0, 'Lec', 'TTh', '6:00PM', '7:30PM', '2305', 'CRUZ, ANTONIO', 1, '2025-08-10 15:13:27'),
(90, 17, 'IT303', 'Mobile App Development', 3.0, 'Lec', 'MWF', '7:00PM', '8:00PM', '2301', 'LOPEZ, ROBERTO', 1, '2025-08-10 15:13:27'),
(91, 18, 'IT301', 'Software Engineering', 3.0, 'Lec', 'MWF', '6:00PM', '7:00PM', '2301', 'INSTRUCTOR 4', 1, '2025-08-10 15:13:27'),
(92, 18, 'IT302', 'Network Administration', 3.0, 'Lec', 'TTh', '6:00PM', '7:30PM', '2305', 'INSTRUCTOR 5', 1, '2025-08-10 15:13:27'),
(93, 18, 'IT303', 'Mobile App Development', 3.0, 'Lec', 'MWF', '7:00PM', '8:00PM', '2301', 'INSTRUCTOR 6', 1, '2025-08-10 15:13:27'),
(94, 20, 'IT401', 'IT Capstone Project 1', 3.0, 'Lec', 'MWF', '7:00AM', '8:00AM', '2301', 'INSTRUCTOR 7', 1, '2025-08-10 15:13:27'),
(95, 20, 'IT402', 'Technopreneurship', 3.0, 'Lec', 'TTh', '8:00AM', '9:30AM', '2305', 'INSTRUCTOR 8', 1, '2025-08-10 15:13:27'),
(96, 20, 'IT403', 'System Administration', 3.0, 'Lec', 'MWF', '9:30AM', '10:30AM', '2301', 'INSTRUCTOR 9', 1, '2025-08-10 15:13:27'),
(97, 21, 'IT401', 'IT Capstone Project 1', 3.0, 'Lec', 'TTh', '1:00PM', '2:30PM', '2301', 'INSTRUCTOR 7', 1, '2025-08-10 15:13:27'),
(98, 21, 'IT402', 'Technopreneurship', 3.0, 'Lec', 'MWF', '5:00PM', '6:00PM', '2305', 'INSTRUCTOR 8', 1, '2025-08-10 15:13:27'),
(99, 21, 'IT403', 'System Administration', 3.0, 'Lec', 'TTh', '2:30PM', '4:00PM', '2301', 'INSTRUCTOR 9', 1, '2025-08-10 15:13:27'),
(100, 22, 'IT401', 'IT Capstone Project 1', 3.0, 'Lec', 'TTh', '1:00PM', '2:30PM', '2301', 'INSTRUCTOR 7', 1, '2025-08-10 15:13:27'),
(101, 22, 'IT402', 'Technopreneurship', 3.0, 'Lec', 'MWF', '5:00PM', '6:00PM', '2305', 'INSTRUCTOR 8', 1, '2025-08-10 15:13:27'),
(102, 22, 'IT403', 'System Administration', 3.0, 'Lec', 'TTh', '2:30PM', '4:00PM', '2301', 'INSTRUCTOR 9', 1, '2025-08-10 15:13:27'),
(103, 23, 'IT401', 'IT Capstone Project 1', 3.0, 'Lec', 'TTh', '6:00PM', '7:30PM', '2301', 'INSTRUCTOR 7', 1, '2025-08-10 15:13:27'),
(104, 23, 'IT402', 'Technopreneurship', 3.0, 'Lec', 'MWF', '7:00PM', '8:00PM', '2305', 'INSTRUCTOR 8', 1, '2025-08-10 15:13:27'),
(105, 23, 'IT403', 'System Administration', 3.0, 'Lec', 'TTh', '7:30PM', '9:00PM', '2301', 'INSTRUCTOR 9', 1, '2025-08-10 15:13:27'),
(106, 24, 'IT401', 'IT Capstone Project 1', 3.0, 'Lec', 'TTh', '6:00PM', '7:30PM', '2301', 'INSTRUCTOR 7', 1, '2025-08-10 15:13:27'),
(107, 24, 'IT402', 'Technopreneurship', 3.0, 'Lec', 'MWF', '7:00PM', '8:00PM', '2305', 'INSTRUCTOR 8', 1, '2025-08-10 15:13:27'),
(108, 24, 'IT403', 'System Administration', 3.0, 'Lec', 'TTh', '7:30PM', '9:00PM', '2301', 'INSTRUCTOR 9', 1, '2025-08-10 15:13:27'),
(163, 9, 'GE002', 'Reading in Philippine History', 3.0, 'Lec', 'MWF', '1:00PM', '2:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(164, 9, 'GE006', 'Ethics', 3.0, 'Lec', 'TTh', '1:00PM', '2:30PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(165, 9, 'IT204', 'Discrete Structure 2', 3.0, 'Lec', 'TTh', '4:00PM', '5:30PM', '2301', 'GARCIA, CARLOS', 1, '2025-08-12 13:03:27'),
(166, 9, 'IT205', 'Data Structures and Algorithms', 3.0, 'Lec', 'MWF', '4:00PM', '5:00PM', '2302', 'CRUZ, ANTONIO', 1, '2025-08-12 13:03:27'),
(167, 9, 'IT206', 'Web System Technologies 2', 3.0, 'Lec', 'MWF', '5:00PM', '6:00PM', '2303', 'REYES, PATRICIA', 1, '2025-08-12 13:03:27'),
(168, 9, 'PATHFIT 3', 'Physical Activities Towards Health & Fitness 3', 2.0, 'Lec', 'TTh', '5:30PM', '6:30PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(169, 10, 'GE002', 'Reading in Philippine History', 3.0, 'Lec', 'MWF', '1:00PM', '2:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(170, 10, 'GE006', 'Ethics', 3.0, 'Lec', 'TTh', '1:00PM', '2:30PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(171, 10, 'IT204', 'Discrete Structure 2', 3.0, 'Lec', 'TTh', '4:00PM', '5:30PM', '2301', 'GARCIA, CARLOS', 1, '2025-08-12 13:03:27'),
(172, 10, 'IT205', 'Data Structures and Algorithms', 3.0, 'Lec', 'MWF', '4:00PM', '5:00PM', '2302', 'CRUZ, ANTONIO', 1, '2025-08-12 13:03:27'),
(173, 10, 'IT206', 'Web System Technologies 2', 3.0, 'Lec', 'MWF', '5:00PM', '6:00PM', '2303', 'REYES, PATRICIA', 1, '2025-08-12 13:03:27'),
(174, 10, 'PATHFIT 3', 'Physical Activities Towards Health & Fitness 3', 2.0, 'Lec', 'TTh', '5:30PM', '6:30PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(175, 11, 'GE002', 'Reading in Philippine History', 3.0, 'Lec', 'MWF', '6:00PM', '7:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(176, 11, 'GE006', 'Ethics', 3.0, 'Lec', 'TTh', '6:00PM', '7:30PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(177, 11, 'IT204', 'Discrete Structure 2', 3.0, 'Lec', 'MWF', '9:00PM', '10:00PM', '2301', 'GARCIA, CARLOS', 1, '2025-08-12 13:03:27'),
(178, 11, 'IT205', 'Data Structures and Algorithms', 3.0, 'Lec', 'TTh', '9:00PM', '10:00PM', '2302', 'CRUZ, ANTONIO', 1, '2025-08-12 13:03:27'),
(179, 11, 'IT206', 'Web System Technologies 2', 3.0, 'Lec', 'S', '6:00PM', '7:30PM', '2303', 'REYES, PATRICIA', 1, '2025-08-12 13:03:27'),
(180, 11, 'PATHFIT 3', 'Physical Activities Towards Health & Fitness 3', 2.0, 'Lec', 'S', '7:30PM', '9:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(181, 12, 'GE002', 'Reading in Philippine History', 3.0, 'Lec', 'MWF', '6:00PM', '7:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(182, 12, 'GE006', 'Ethics', 3.0, 'Lec', 'TTh', '6:00PM', '7:30PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(183, 12, 'IT204', 'Discrete Structure 2', 3.0, 'Lec', 'MWF', '9:00PM', '10:00PM', '2301', 'GARCIA, CARLOS', 1, '2025-08-12 13:03:27'),
(184, 12, 'IT205', 'Data Structures and Algorithms', 3.0, 'Lec', 'TTh', '9:00PM', '10:00PM', '2302', 'CRUZ, ANTONIO', 1, '2025-08-12 13:03:27'),
(185, 12, 'IT206', 'Web System Technologies 2', 3.0, 'Lec', 'S', '6:00PM', '7:30PM', '2303', 'REYES, PATRICIA', 1, '2025-08-12 13:03:27'),
(186, 12, 'PATHFIT 3', 'Physical Activities Towards Health & Fitness 3', 2.0, 'Lec', 'S', '7:30PM', '9:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(187, 7, 'GE002', 'Reading in Philippine History', 3.0, 'Lec', 'MWF', '8:00AM', '9:00AM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(188, 7, 'GE006', 'Ethics', 3.0, 'Lec', 'TTh', '9:30AM', '11:00AM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(189, 7, 'IT204', 'Discrete Structure 2', 3.0, 'Lec', 'MWF', '10:30AM', '11:30AM', '2301', 'GARCIA, CARLOS', 1, '2025-08-12 13:03:27'),
(190, 7, 'IT205', 'Data Structures and Algorithms', 3.0, 'Lec', 'TTh', '11:00AM', '12:00PM', '2302', 'CRUZ, ANTONIO', 1, '2025-08-12 13:03:27'),
(191, 7, 'IT206', 'Web System Technologies 2', 3.0, 'Lec', 'S', '10:00AM', '11:30AM', '2303', 'REYES, PATRICIA', 1, '2025-08-12 13:03:27'),
(192, 7, 'PATHFIT 3', 'Physical Activities Towards Health & Fitness 3', 2.0, 'Lec', 'TTh', '7:00AM', '8:00AM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(193, 8, 'GE002', 'Reading in Philippine History', 3.0, 'Lec', 'MWF', '8:00AM', '9:00AM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(194, 8, 'GE006', 'Ethics', 3.0, 'Lec', 'TTh', '7:00AM', '8:30AM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(195, 8, 'IT204', 'Discrete Structure 2', 3.0, 'Lec', 'MWF', '9:00AM', '10:00AM', '2301', 'GARCIA, CARLOS', 1, '2025-08-12 13:03:27'),
(196, 8, 'IT205', 'Data Structures and Algorithms', 3.0, 'Lec', 'TTh', '10:00AM', '11:30AM', '2302', 'CRUZ, ANTONIO', 1, '2025-08-12 13:03:27'),
(197, 8, 'IT206', 'Web System Technologies 2', 3.0, 'Lec', 'MWF', '11:00AM', '12:00PM', '2303', 'REYES, PATRICIA', 1, '2025-08-12 13:03:27'),
(198, 8, 'PATHFIT 3', 'Physical Activities Towards Health & Fitness 3', 2.0, 'Lec', 'S', '10:00AM', '11:30AM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(199, 15, 'IT304', 'Quantitative Method', 3.0, 'Lec', 'TTh', '2:30PM', '4:00PM', '2304', 'LOPEZ, ROBERTO', 1, '2025-08-12 13:03:27'),
(200, 15, 'IT305', 'Social Issues and Professional Practices', 3.0, 'Lec', 'MWF', '3:00PM', '4:00PM', '2306', 'TORRES, ELENA', 1, '2025-08-12 13:03:27'),
(201, 15, 'IT306', 'Integrative Programming Technologies 2', 3.0, 'Lec', 'TTh', '4:00PM', '5:30PM', '2307', 'RAMIREZ, DIEGO', 1, '2025-08-12 13:03:27'),
(202, 16, 'IT304', 'Quantitative Method', 3.0, 'Lec', 'TTh', '2:30PM', '4:00PM', '2304', 'LOPEZ, ROBERTO', 1, '2025-08-12 13:03:27'),
(203, 16, 'IT305', 'Social Issues and Professional Practices', 3.0, 'Lec', 'MWF', '3:00PM', '4:00PM', '2306', 'TORRES, ELENA', 1, '2025-08-12 13:03:27'),
(204, 16, 'IT306', 'Integrative Programming Technologies 2', 3.0, 'Lec', 'TTh', '4:00PM', '5:30PM', '2307', 'RAMIREZ, DIEGO', 1, '2025-08-12 13:03:27'),
(205, 17, 'IT304', 'Quantitative Method', 3.0, 'Lec', 'TTh', '7:30PM', '9:00PM', '2304', 'LOPEZ, ROBERTO', 1, '2025-08-12 13:03:27'),
(206, 17, 'IT305', 'Social Issues and Professional Practices', 3.0, 'Lec', 'MWF', '8:00PM', '9:00PM', '2306', 'TORRES, ELENA', 1, '2025-08-12 13:03:27'),
(207, 17, 'IT306', 'Integrative Programming Technologies 2', 3.0, 'Lec', 'MWF', '9:00PM', '10:00PM', '2307', 'RAMIREZ, DIEGO', 1, '2025-08-12 13:03:27'),
(208, 18, 'IT304', 'Quantitative Method', 3.0, 'Lec', 'TTh', '7:30PM', '9:00PM', '2304', 'LOPEZ, ROBERTO', 1, '2025-08-12 13:03:27'),
(209, 18, 'IT305', 'Social Issues and Professional Practices', 3.0, 'Lec', 'MWF', '8:00PM', '9:00PM', '2306', 'TORRES, ELENA', 1, '2025-08-12 13:03:27'),
(210, 18, 'IT306', 'Integrative Programming Technologies 2', 3.0, 'Lec', 'MWF', '9:00PM', '10:00PM', '2307', 'RAMIREZ, DIEGO', 1, '2025-08-12 13:03:27'),
(211, 13, 'IT304', 'Quantitative Method', 3.0, 'Lec', 'MWF', '8:00AM', '9:00AM', '2304', 'LOPEZ, ROBERTO', 1, '2025-08-12 13:03:27'),
(212, 13, 'IT305', 'Social Issues and Professional Practices', 3.0, 'Lec', 'TTh', '9:30AM', '11:00AM', '2306', 'TORRES, ELENA', 1, '2025-08-12 13:03:27'),
(213, 13, 'IT306', 'Integrative Programming Technologies 2', 3.0, 'Lec', 'MWF', '10:30AM', '11:30AM', '2307', 'RAMIREZ, DIEGO', 1, '2025-08-12 13:03:27'),
(214, 14, 'IT304', 'Quantitative Method', 3.0, 'Lec', 'MWF', '8:00AM', '9:00AM', '2304', 'LOPEZ, ROBERTO', 1, '2025-08-12 13:03:27'),
(215, 14, 'IT305', 'Social Issues and Professional Practices', 3.0, 'Lec', 'TTh', '9:30AM', '11:00AM', '2306', 'TORRES, ELENA', 1, '2025-08-12 13:03:27'),
(216, 14, 'IT306', 'Integrative Programming Technologies 2', 3.0, 'Lec', 'MWF', '10:30AM', '11:30AM', '2307', 'RAMIREZ, DIEGO', 1, '2025-08-12 13:03:27'),
(217, 21, 'GE009', 'Rizal\'s Life and Works', 3.0, 'Lec', 'MWF', '4:00PM', '5:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(218, 21, 'IT404', 'IT Capstone Project 2', 3.0, 'Lec', 'MWF', '3:00PM', '4:00PM', '4204', 'REYES, PATRICIA', 1, '2025-08-12 13:03:27'),
(219, 21, 'NCST004', 'Nation Builders (Culture 4)', 3.0, 'Lec', 'TTh', '4:00PM', '5:30PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(220, 22, 'GE009', 'Rizal\'s Life and Works', 3.0, 'Lec', 'MWF', '4:00PM', '5:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(221, 22, 'IT404', 'IT Capstone Project 2', 3.0, 'Lec', 'MWF', '3:00PM', '4:00PM', '4204', 'REYES, PATRICIA', 1, '2025-08-12 13:03:27'),
(222, 22, 'NCST004', 'Nation Builders (Culture 4)', 3.0, 'Lec', 'TTh', '4:00PM', '5:30PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(223, 23, 'GE009', 'Rizal\'s Life and Works', 3.0, 'Lec', 'MWF', '6:00PM', '7:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(224, 23, 'IT404', 'IT Capstone Project 2', 3.0, 'Lec', 'MWF', '8:00PM', '9:00PM', '4204', 'REYES, PATRICIA', 1, '2025-08-12 13:03:27'),
(225, 23, 'NCST004', 'Nation Builders (Culture 4)', 3.0, 'Lec', 'MWF', '9:00PM', '10:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(226, 24, 'GE009', 'Rizal\'s Life and Works', 3.0, 'Lec', 'MWF', '6:00PM', '7:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(227, 24, 'IT404', 'IT Capstone Project 2', 3.0, 'Lec', 'MWF', '8:00PM', '9:00PM', '4204', 'REYES, PATRICIA', 1, '2025-08-12 13:03:27'),
(228, 24, 'NCST004', 'Nation Builders (Culture 4)', 3.0, 'Lec', 'MWF', '9:00PM', '10:00PM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(229, 19, 'GE009', 'Rizal\'s Life and Works', 3.0, 'Lec', 'MWF', '8:00AM', '9:00AM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(230, 19, 'IT404', 'IT Capstone Project 2', 3.0, 'Lec', 'TTh', '9:30AM', '11:00AM', '4204', 'REYES, PATRICIA', 1, '2025-08-12 13:03:27'),
(231, 19, 'NCST004', 'Nation Builders (Culture 4)', 3.0, 'Lec', 'MWF', '10:30AM', '11:30AM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(232, 20, 'GE009', 'Rizal\'s Life and Works', 3.0, 'Lec', 'MWF', '8:00AM', '9:00AM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27'),
(233, 20, 'IT404', 'IT Capstone Project 2', 3.0, 'Lec', 'TTh', '9:30AM', '11:00AM', '4204', 'REYES, PATRICIA', 1, '2025-08-12 13:03:27'),
(234, 20, 'NCST004', 'Nation Builders (Culture 4)', 3.0, 'Lec', 'MWF', '10:30AM', '11:30AM', '2301', 'INSTRUCTOR 1', 1, '2025-08-12 13:03:27');

-- --------------------------------------------------------

--
-- Table structure for table `fee_structures`
--

CREATE TABLE `fee_structures` (
  `id` int(11) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `year_level` varchar(20) NOT NULL,
  `tuition_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `miscellaneous_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `laboratory_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `installment_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_structures`
--

INSERT INTO `fee_structures` (`id`, `course_name`, `year_level`, `tuition_fee`, `miscellaneous_fee`, `laboratory_fee`, `installment_charge`, `total_fee`, `status`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Bachelor of Science in Computer Science', '1st Year', 25000.00, 5000.00, 3000.00, 1650.00, 34650.00, 'Active', 'Standard fee structure for Bachelor of Science in Computer Science - 1st Year', '2025-08-03 11:52:31', '2025-08-03 11:52:31'),
(2, 'Bachelor of Science in Computer Science', '2nd Year', 25000.00, 5000.00, 3500.00, 1675.00, 35175.00, 'Active', 'Standard fee structure for Bachelor of Science in Computer Science - 2nd Year', '2025-08-03 11:52:31', '2025-08-03 11:52:31'),
(3, 'Bachelor of Science in Computer Science', '3rd Year', 25000.00, 5000.00, 4000.00, 1700.00, 35700.00, 'Active', 'Standard fee structure for Bachelor of Science in Computer Science - 3rd Year', '2025-08-03 11:52:31', '2025-08-03 11:52:31'),
(4, 'Bachelor of Science in Computer Science', '4th Year', 25000.00, 5000.00, 4500.00, 1725.00, 36225.00, 'Active', 'Standard fee structure for Bachelor of Science in Computer Science - 4th Year', '2025-08-03 11:52:31', '2025-08-03 11:52:31'),
(5, 'Bachelor of Science in Information Technology', '1st Year', 23000.00, 4500.00, 2800.00, 1500.00, 31815.00, 'Active', 'Standard fee structure for Bachelor of Science in Information Technology - 1st Year', '2025-08-03 11:52:31', '2025-08-12 11:19:18'),
(6, 'Bachelor of Science in Information Technology', '2nd Year', 23000.00, 4500.00, 3200.00, 1535.00, 32235.00, 'Active', 'Standard fee structure for Bachelor of Science in Information Technology - 2nd Year', '2025-08-03 11:52:31', '2025-08-03 11:52:31'),
(7, 'Bachelor of Science in Information Technology', '3rd Year', 23000.00, 4500.00, 3600.00, 1555.00, 32655.00, 'Active', 'Standard fee structure for Bachelor of Science in Information Technology - 3rd Year', '2025-08-03 11:52:31', '2025-08-03 11:52:31'),
(8, 'Bachelor of Science in Information Technology', '4th Year', 23000.00, 4500.00, 4000.00, 1575.00, 33075.00, 'Active', 'Standard fee structure for Bachelor of Science in Information Technology - 4th Year', '2025-08-03 11:52:31', '2025-08-03 11:52:31');

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

CREATE TABLE `instructors` (
  `id` int(11) NOT NULL,
  `instructor_code` varchar(20) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructors`
--

INSERT INTO `instructors` (`id`, `instructor_code`, `last_name`, `first_name`, `middle_name`, `suffix`, `email`, `contact_no`, `department`, `specialization`, `is_active`, `created_at`) VALUES
(1, 'INS001', 'CLAVERIA', 'JEREMY', '', '', 'jeremy.claveria@ncst.edu.ph', '09123456789', 'Mathematics', 'Mathematics, Statistics', 1, '2025-08-10 15:13:27'),
(2, 'INS002', 'COMP. STUD. INSTRUCTOR', '013', '', '', 'cs.instructor013@ncst.edu.ph', '09123456790', 'Computer Studies', 'Computer Science, Programming', 1, '2025-08-10 15:13:27'),
(3, 'INS003', 'LINTAG', 'ISABELLA', '', '', 'isabella.lintag@ncst.edu.ph', '09123456791', 'Social Sciences', 'Contemporary World, History', 1, '2025-08-10 15:13:27'),
(4, 'INS004', 'ANDAL', 'MARK LORENS', '', '', 'mark.andal@ncst.edu.ph', '09123456792', 'Computer Studies', 'Information Technology, IT Era', 1, '2025-08-10 15:13:27'),
(5, 'INS005', 'NADALA', 'JOHN ROBERT', '', '', 'john.nadala@ncst.edu.ph', '09123456793', 'Computer Studies', 'Computer Programming, Software Development', 1, '2025-08-10 15:13:27'),
(6, 'INS006', 'EDPSYCOM', '009', '', '', 'edpsycom.009@ncst.edu.ph', '09123456794', 'Computer Studies', 'Introduction to Computing, Computer Fundamentals', 1, '2025-08-10 15:13:27'),
(7, 'INS007', 'GRANADA', 'JANE HANNAH', 'M.', '', 'jane.granada@ncst.edu.ph', '09123456795', 'Student Affairs', 'NSTP, Community Service', 1, '2025-08-10 15:13:27'),
(8, 'INS008', 'SANTOS', 'MARIA CLARA', '', '', 'maria.santos@ncst.edu.ph', '09123456796', 'Physical Education', 'Physical Education, Sports', 1, '2025-08-10 15:13:27'),
(9, 'INS009', 'CRUZ', 'ANTONIO', '', '', 'antonio.cruz@ncst.edu.ph', '09123456797', 'Computer Studies', 'Database Management, Systems Analysis', 1, '2025-08-10 15:13:27'),
(10, 'INS010', 'REYES', 'PATRICIA', '', '', 'patricia.reyes@ncst.edu.ph', '09123456798', 'Computer Studies', 'Web Development, UI/UX Design', 1, '2025-08-10 15:13:27'),
(11, 'INS011', 'GARCIA', 'CARLOS', '', '', 'carlos.garcia@ncst.edu.ph', '09123456799', 'Computer Studies', 'Network Administration, Cybersecurity', 1, '2025-08-10 15:13:27'),
(12, 'INS012', 'MARTINEZ', 'ANA LUCIA', '', '', 'ana.martinez@ncst.edu.ph', '09123456800', 'Computer Studies', 'Mobile App Development, Software Engineering', 1, '2025-08-10 15:13:27'),
(13, 'INS013', 'LOPEZ', 'ROBERTO', '', '', 'roberto.lopez@ncst.edu.ph', '09123456801', 'Mathematics', 'Quantitative Methods, Statistics', 1, '2025-08-10 15:13:27'),
(14, 'INS014', 'TORRES', 'ELENA', '', '', 'elena.torres@ncst.edu.ph', '09123456802', 'Computer Studies', 'Professional Practices, Ethics in IT', 1, '2025-08-10 15:13:27'),
(15, 'INS015', 'RAMIREZ', 'DIEGO', '', '', 'diego.ramirez@ncst.edu.ph', '09123456803', 'Computer Studies', 'Integrative Programming, Advanced Programming', 1, '2025-08-10 15:13:27'),
(1, 'INS001', 'CLAVERIA', 'JEREMY', '', '', 'jeremy.claveria@ncst.edu.ph', '09123456789', 'Mathematics', 'Mathematics, Statistics', 1, '2025-08-10 11:13:27'),
(2, 'INS002', 'COMP. STUD. INSTRUCTOR', '013', '', '', 'cs.instructor013@ncst.edu.ph', '09123456790', 'Computer Studies', 'Computer Science, Programming', 1, '2025-08-10 11:13:27'),
(3, 'INS003', 'LINTAG', 'ISABELLA', '', '', 'isabella.lintag@ncst.edu.ph', '09123456791', 'Social Sciences', 'Contemporary World, History', 1, '2025-08-10 11:13:27'),
(4, 'INS004', 'ANDAL', 'MARK LORENS', '', '', 'mark.andal@ncst.edu.ph', '09123456792', 'Computer Studies', 'Information Technology, IT Era', 1, '2025-08-10 11:13:27'),
(5, 'INS005', 'NADALA', 'JOHN ROBERT', '', '', 'john.nadala@ncst.edu.ph', '09123456793', 'Computer Studies', 'Computer Programming, Software Development', 1, '2025-08-10 11:13:27'),
(6, 'INS006', 'EDPSYCOM', '009', '', '', 'edpsycom.009@ncst.edu.ph', '09123456794', 'Computer Studies', 'Introduction to Computing, Computer Fundamentals', 1, '2025-08-10 11:13:27'),
(7, 'INS007', 'GRANADA', 'JANE HANNAH', 'M.', '', 'jane.granada@ncst.edu.ph', '09123456795', 'Student Affairs', 'NSTP, Community Service', 1, '2025-08-10 11:13:27'),
(8, 'INS008', 'SANTOS', 'MARIA CLARA', '', '', 'maria.santos@ncst.edu.ph', '09123456796', 'Physical Education', 'Physical Education, Sports', 1, '2025-08-10 11:13:27'),
(9, 'INS009', 'CRUZ', 'ANTONIO', '', '', 'antonio.cruz@ncst.edu.ph', '09123456797', 'Computer Studies', 'Database Management, Systems Analysis', 1, '2025-08-10 11:13:27'),
(10, 'INS010', 'REYES', 'PATRICIA', '', '', 'patricia.reyes@ncst.edu.ph', '09123456798', 'Computer Studies', 'Web Development, UI/UX Design', 1, '2025-08-10 11:13:27'),
(11, 'INS011', 'GARCIA', 'CARLOS', '', '', 'carlos.garcia@ncst.edu.ph', '09123456799', 'Computer Studies', 'Network Administration, Cybersecurity', 1, '2025-08-10 11:13:27'),
(12, 'INS012', 'MARTINEZ', 'ANA LUCIA', '', '', 'ana.martinez@ncst.edu.ph', '09123456800', 'Computer Studies', 'Mobile App Development, Software Engineering', 1, '2025-08-10 11:13:27'),
(13, 'INS013', 'LOPEZ', 'ROBERTO', '', '', 'roberto.lopez@ncst.edu.ph', '09123456801', 'Mathematics', 'Quantitative Methods, Statistics', 1, '2025-08-10 11:13:27'),
(14, 'INS014', 'TORRES', 'ELENA', '', '', 'elena.torres@ncst.edu.ph', '09123456802', 'Computer Studies', 'Professional Practices, Ethics in IT', 1, '2025-08-10 11:13:27'),
(15, 'INS015', 'RAMIREZ', 'DIEGO', '', '', 'diego.ramirez@ncst.edu.ph', '09123456803', 'Computer Studies', 'Integrative Programming, Advanced Programming', 1, '2025-08-10 11:13:27'),
(1, 'INS001', 'CLAVERIA', 'JEREMY', '', '', 'jeremy.claveria@ncst.edu.ph', '09123456789', 'Mathematics', 'Mathematics, Statistics', 1, '2025-08-10 15:13:27'),
(2, 'INS002', 'COMP. STUD. INSTRUCTOR', '013', '', '', 'cs.instructor013@ncst.edu.ph', '09123456790', 'Computer Studies', 'Computer Science, Programming', 1, '2025-08-10 15:13:27'),
(3, 'INS003', 'LINTAG', 'ISABELLA', '', '', 'isabella.lintag@ncst.edu.ph', '09123456791', 'Social Sciences', 'Contemporary World, History', 1, '2025-08-10 15:13:27'),
(4, 'INS004', 'ANDAL', 'MARK LORENS', '', '', 'mark.andal@ncst.edu.ph', '09123456792', 'Computer Studies', 'Information Technology, IT Era', 1, '2025-08-10 15:13:27'),
(5, 'INS005', 'NADALA', 'JOHN ROBERT', '', '', 'john.nadala@ncst.edu.ph', '09123456793', 'Computer Studies', 'Computer Programming, Software Development', 1, '2025-08-10 15:13:27'),
(6, 'INS006', 'EDPSYCOM', '009', '', '', 'edpsycom.009@ncst.edu.ph', '09123456794', 'Computer Studies', 'Introduction to Computing, Computer Fundamentals', 1, '2025-08-10 15:13:27'),
(7, 'INS007', 'GRANADA', 'JANE HANNAH', 'M.', '', 'jane.granada@ncst.edu.ph', '09123456795', 'Student Affairs', 'NSTP, Community Service', 1, '2025-08-10 15:13:27'),
(8, 'INS008', 'SANTOS', 'MARIA CLARA', '', '', 'maria.santos@ncst.edu.ph', '09123456796', 'Physical Education', 'Physical Education, Sports', 1, '2025-08-10 15:13:27'),
(9, 'INS009', 'CRUZ', 'ANTONIO', '', '', 'antonio.cruz@ncst.edu.ph', '09123456797', 'Computer Studies', 'Database Management, Systems Analysis', 1, '2025-08-10 15:13:27'),
(10, 'INS010', 'REYES', 'PATRICIA', '', '', 'patricia.reyes@ncst.edu.ph', '09123456798', 'Computer Studies', 'Web Development, UI/UX Design', 1, '2025-08-10 15:13:27'),
(11, 'INS011', 'GARCIA', 'CARLOS', '', '', 'carlos.garcia@ncst.edu.ph', '09123456799', 'Computer Studies', 'Network Administration, Cybersecurity', 1, '2025-08-10 15:13:27'),
(12, 'INS012', 'MARTINEZ', 'ANA LUCIA', '', '', 'ana.martinez@ncst.edu.ph', '09123456800', 'Computer Studies', 'Mobile App Development, Software Engineering', 1, '2025-08-10 15:13:27'),
(13, 'INS013', 'LOPEZ', 'ROBERTO', '', '', 'roberto.lopez@ncst.edu.ph', '09123456801', 'Mathematics', 'Quantitative Methods, Statistics', 1, '2025-08-10 15:13:27'),
(14, 'INS014', 'TORRES', 'ELENA', '', '', 'elena.torres@ncst.edu.ph', '09123456802', 'Computer Studies', 'Professional Practices, Ethics in IT', 1, '2025-08-10 15:13:27'),
(15, 'INS015', 'RAMIREZ', 'DIEGO', '', '', 'diego.ramirez@ncst.edu.ph', '09123456803', 'Computer Studies', 'Integrative Programming, Advanced Programming', 1, '2025-08-10 15:13:27'),
(1, 'INS001', 'CLAVERIA', 'JEREMY', '', '', 'jeremy.claveria@ncst.edu.ph', '09123456789', 'Mathematics', 'Mathematics, Statistics', 1, '2025-08-10 11:13:27'),
(2, 'INS002', 'COMP. STUD. INSTRUCTOR', '013', '', '', 'cs.instructor013@ncst.edu.ph', '09123456790', 'Computer Studies', 'Computer Science, Programming', 1, '2025-08-10 11:13:27'),
(3, 'INS003', 'LINTAG', 'ISABELLA', '', '', 'isabella.lintag@ncst.edu.ph', '09123456791', 'Social Sciences', 'Contemporary World, History', 1, '2025-08-10 11:13:27'),
(4, 'INS004', 'ANDAL', 'MARK LORENS', '', '', 'mark.andal@ncst.edu.ph', '09123456792', 'Computer Studies', 'Information Technology, IT Era', 1, '2025-08-10 11:13:27'),
(5, 'INS005', 'NADALA', 'JOHN ROBERT', '', '', 'john.nadala@ncst.edu.ph', '09123456793', 'Computer Studies', 'Computer Programming, Software Development', 1, '2025-08-10 11:13:27'),
(6, 'INS006', 'EDPSYCOM', '009', '', '', 'edpsycom.009@ncst.edu.ph', '09123456794', 'Computer Studies', 'Introduction to Computing, Computer Fundamentals', 1, '2025-08-10 11:13:27'),
(7, 'INS007', 'GRANADA', 'JANE HANNAH', 'M.', '', 'jane.granada@ncst.edu.ph', '09123456795', 'Student Affairs', 'NSTP, Community Service', 1, '2025-08-10 11:13:27'),
(8, 'INS008', 'SANTOS', 'MARIA CLARA', '', '', 'maria.santos@ncst.edu.ph', '09123456796', 'Physical Education', 'Physical Education, Sports', 1, '2025-08-10 11:13:27'),
(9, 'INS009', 'CRUZ', 'ANTONIO', '', '', 'antonio.cruz@ncst.edu.ph', '09123456797', 'Computer Studies', 'Database Management, Systems Analysis', 1, '2025-08-10 11:13:27'),
(10, 'INS010', 'REYES', 'PATRICIA', '', '', 'patricia.reyes@ncst.edu.ph', '09123456798', 'Computer Studies', 'Web Development, UI/UX Design', 1, '2025-08-10 11:13:27'),
(11, 'INS011', 'GARCIA', 'CARLOS', '', '', 'carlos.garcia@ncst.edu.ph', '09123456799', 'Computer Studies', 'Network Administration, Cybersecurity', 1, '2025-08-10 11:13:27'),
(12, 'INS012', 'MARTINEZ', 'ANA LUCIA', '', '', 'ana.martinez@ncst.edu.ph', '09123456800', 'Computer Studies', 'Mobile App Development, Software Engineering', 1, '2025-08-10 11:13:27'),
(13, 'INS013', 'LOPEZ', 'ROBERTO', '', '', 'roberto.lopez@ncst.edu.ph', '09123456801', 'Mathematics', 'Quantitative Methods, Statistics', 1, '2025-08-10 11:13:27'),
(14, 'INS014', 'TORRES', 'ELENA', '', '', 'elena.torres@ncst.edu.ph', '09123456802', 'Computer Studies', 'Professional Practices, Ethics in IT', 1, '2025-08-10 11:13:27'),
(15, 'INS015', 'RAMIREZ', 'DIEGO', '', '', 'diego.ramirez@ncst.edu.ph', '09123456803', 'Computer Studies', 'Integrative Programming, Advanced Programming', 1, '2025-08-10 11:13:27');

-- --------------------------------------------------------

--
-- Table structure for table `payment_installments`
--

CREATE TABLE `payment_installments` (
  `id` int(11) NOT NULL,
  `payment_schedule_id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `installment_number` int(2) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `due_date` date NOT NULL,
  `payment_date` timestamp NULL DEFAULT NULL,
  `status` enum('pending','paid','overdue','cancelled') NOT NULL DEFAULT 'pending',
  `payment_id` int(11) DEFAULT NULL,
  `late_fee` decimal(10,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_schedules`
--

CREATE TABLE `payment_schedules` (
  `id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `student_number` varchar(20) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `installment_amount` decimal(10,2) NOT NULL,
  `total_installments` int(2) NOT NULL,
  `payment_interval` enum('monthly','quarterly','semester') NOT NULL DEFAULT 'monthly',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('active','completed','cancelled') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_code` varchar(20) NOT NULL,
  `room_name` varchar(100) NOT NULL,
  `building` varchar(50) DEFAULT NULL,
  `floor` int(2) DEFAULT NULL,
  `capacity` int(3) DEFAULT NULL,
  `room_type` enum('Classroom','Laboratory','Computer Lab','Lecture Hall','Conference Room','Other') DEFAULT 'Classroom',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_code`, `room_name`, `building`, `floor`, `capacity`, `room_type`, `is_active`, `created_at`) VALUES
(1, '1108', 'Computer Laboratory 1', 'Main Building', 1, 30, 'Computer Lab', 1, '2025-08-10 15:13:27'),
(2, '2301', 'Classroom 2301', 'Main Building', 2, 40, 'Classroom', 1, '2025-08-10 15:13:27'),
(3, '2305', 'Classroom 2305', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(4, '2310', 'Classroom 2310', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 15:13:27'),
(5, '4205', 'Classroom 4205', 'Main Building', 4, 45, 'Classroom', 1, '2025-08-10 15:13:27'),
(6, 'FLT RM. 5', 'Flight Room 5', 'Main Building', 1, 25, 'Laboratory', 1, '2025-08-10 15:13:27'),
(7, '2302', 'Classroom 2302', 'Main Building', 2, 40, 'Classroom', 1, '2025-08-10 15:13:27'),
(8, '2303', 'Classroom 2303', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(9, '2304', 'Classroom 2304', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(10, '2306', 'Classroom 2306', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 15:13:27'),
(11, '2307', 'Classroom 2307', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 15:13:27'),
(12, '2308', 'Classroom 2308', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(13, '2309', 'Classroom 2309', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 15:13:27'),
(14, '4201', 'Classroom 4201', 'Main Building', 4, 40, 'Classroom', 1, '2025-08-10 15:13:27'),
(15, '4202', 'Classroom 4202', 'Main Building', 4, 40, 'Classroom', 1, '2025-08-10 15:13:27'),
(16, '4203', 'Classroom 4203', 'Main Building', 4, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(17, '4204', 'Classroom 4204', 'Main Building', 4, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(18, '4206', 'Classroom 4206', 'Main Building', 4, 40, 'Classroom', 1, '2025-08-10 15:13:27'),
(19, '4207', 'Classroom 4207', 'Main Building', 4, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(20, '4208', 'Classroom 4208', 'Main Building', 4, 30, 'Classroom', 1, '2025-08-10 15:13:27'),
(1, '1108', 'Computer Laboratory 1', 'Main Building', 1, 30, 'Computer Lab', 1, '2025-08-10 11:13:27'),
(2, '2301', 'Classroom 2301', 'Main Building', 2, 40, 'Classroom', 1, '2025-08-10 11:13:27'),
(3, '2305', 'Classroom 2305', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(4, '2310', 'Classroom 2310', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 11:13:27'),
(5, '4205', 'Classroom 4205', 'Main Building', 4, 45, 'Classroom', 1, '2025-08-10 11:13:27'),
(6, 'FLT RM. 5', 'Flight Room 5', 'Main Building', 1, 25, 'Laboratory', 1, '2025-08-10 11:13:27'),
(7, '2302', 'Classroom 2302', 'Main Building', 2, 40, 'Classroom', 1, '2025-08-10 11:13:27'),
(8, '2303', 'Classroom 2303', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(9, '2304', 'Classroom 2304', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(10, '2306', 'Classroom 2306', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 11:13:27'),
(11, '2307', 'Classroom 2307', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 11:13:27'),
(12, '2308', 'Classroom 2308', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(13, '2309', 'Classroom 2309', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 11:13:27'),
(14, '4201', 'Classroom 4201', 'Main Building', 4, 40, 'Classroom', 1, '2025-08-10 11:13:27'),
(15, '4202', 'Classroom 4202', 'Main Building', 4, 40, 'Classroom', 1, '2025-08-10 11:13:27'),
(16, '4203', 'Classroom 4203', 'Main Building', 4, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(17, '4204', 'Classroom 4204', 'Main Building', 4, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(18, '4206', 'Classroom 4206', 'Main Building', 4, 40, 'Classroom', 1, '2025-08-10 11:13:27'),
(19, '4207', 'Classroom 4207', 'Main Building', 4, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(20, '4208', 'Classroom 4208', 'Main Building', 4, 30, 'Classroom', 1, '2025-08-10 11:13:27'),
(1, '1108', 'Computer Laboratory 1', 'Main Building', 1, 30, 'Computer Lab', 1, '2025-08-10 15:13:27'),
(2, '2301', 'Classroom 2301', 'Main Building', 2, 40, 'Classroom', 1, '2025-08-10 15:13:27'),
(3, '2305', 'Classroom 2305', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(4, '2310', 'Classroom 2310', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 15:13:27'),
(5, '4205', 'Classroom 4205', 'Main Building', 4, 45, 'Classroom', 1, '2025-08-10 15:13:27'),
(6, 'FLT RM. 5', 'Flight Room 5', 'Main Building', 1, 25, 'Laboratory', 1, '2025-08-10 15:13:27'),
(7, '2302', 'Classroom 2302', 'Main Building', 2, 40, 'Classroom', 1, '2025-08-10 15:13:27'),
(8, '2303', 'Classroom 2303', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(9, '2304', 'Classroom 2304', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(10, '2306', 'Classroom 2306', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 15:13:27'),
(11, '2307', 'Classroom 2307', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 15:13:27'),
(12, '2308', 'Classroom 2308', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(13, '2309', 'Classroom 2309', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 15:13:27'),
(14, '4201', 'Classroom 4201', 'Main Building', 4, 40, 'Classroom', 1, '2025-08-10 15:13:27'),
(15, '4202', 'Classroom 4202', 'Main Building', 4, 40, 'Classroom', 1, '2025-08-10 15:13:27'),
(16, '4203', 'Classroom 4203', 'Main Building', 4, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(17, '4204', 'Classroom 4204', 'Main Building', 4, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(18, '4206', 'Classroom 4206', 'Main Building', 4, 40, 'Classroom', 1, '2025-08-10 15:13:27'),
(19, '4207', 'Classroom 4207', 'Main Building', 4, 35, 'Classroom', 1, '2025-08-10 15:13:27'),
(20, '4208', 'Classroom 4208', 'Main Building', 4, 30, 'Classroom', 1, '2025-08-10 15:13:27'),
(1, '1108', 'Computer Laboratory 1', 'Main Building', 1, 30, 'Computer Lab', 1, '2025-08-10 11:13:27'),
(2, '2301', 'Classroom 2301', 'Main Building', 2, 40, 'Classroom', 1, '2025-08-10 11:13:27'),
(3, '2305', 'Classroom 2305', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(4, '2310', 'Classroom 2310', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 11:13:27'),
(5, '4205', 'Classroom 4205', 'Main Building', 4, 45, 'Classroom', 1, '2025-08-10 11:13:27'),
(6, 'FLT RM. 5', 'Flight Room 5', 'Main Building', 1, 25, 'Laboratory', 1, '2025-08-10 11:13:27'),
(7, '2302', 'Classroom 2302', 'Main Building', 2, 40, 'Classroom', 1, '2025-08-10 11:13:27'),
(8, '2303', 'Classroom 2303', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(9, '2304', 'Classroom 2304', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(10, '2306', 'Classroom 2306', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 11:13:27'),
(11, '2307', 'Classroom 2307', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 11:13:27'),
(12, '2308', 'Classroom 2308', 'Main Building', 2, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(13, '2309', 'Classroom 2309', 'Main Building', 2, 30, 'Classroom', 1, '2025-08-10 11:13:27'),
(14, '4201', 'Classroom 4201', 'Main Building', 4, 40, 'Classroom', 1, '2025-08-10 11:13:27'),
(15, '4202', 'Classroom 4202', 'Main Building', 4, 40, 'Classroom', 1, '2025-08-10 11:13:27'),
(16, '4203', 'Classroom 4203', 'Main Building', 4, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(17, '4204', 'Classroom 4204', 'Main Building', 4, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(18, '4206', 'Classroom 4206', 'Main Building', 4, 40, 'Classroom', 1, '2025-08-10 11:13:27'),
(19, '4207', 'Classroom 4207', 'Main Building', 4, 35, 'Classroom', 1, '2025-08-10 11:13:27'),
(20, '4208', 'Classroom 4208', 'Main Building', 4, 30, 'Classroom', 1, '2025-08-10 11:13:27');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `subject_description` varchar(255) NOT NULL,
  `units` decimal(3,1) NOT NULL,
  `type` varchar(10) NOT NULL DEFAULT 'Lec',
  `course` varchar(20) NOT NULL DEFAULT 'BSIT',
  `year_level` int(1) NOT NULL,
  `semester` int(1) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_code`, `subject_description`, `units`, `type`, `course`, `year_level`, `semester`, `is_active`, `created_at`) VALUES
(1, 'GE003C', 'Mathematics in the Modern World', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(2, 'GE005', 'Science, Technology & Society', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(3, 'GE007', 'Contemporary World', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(4, 'GELECT 004IT', 'Living in the IT Era', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(5, 'IT101', 'Introduction to Computing', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(6, 'IT102', 'Computer Programming 1', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(7, 'NCST 001', 'Nation Builders (NCST Culture 1)', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(8, 'NSTP 001', 'National Service Training Program', 0.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(9, 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(10, 'GE004', 'Purposive Communication', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(11, 'GE006', 'Art Appreciation', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(12, 'GE008', 'Ethics', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(13, 'IT103', 'Computer Programming 2', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(14, 'IT104', 'Computer Hardware Fundamentals', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(15, 'IT105', 'Computer Networking 1', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(16, 'NCST 002', 'Nation Builders (NCST Culture 2)', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(17, 'PATHFIT 2', 'Physical Activities Towards Health & Fitness 2', 2.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(18, 'IT201', 'Database Management Systems', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(19, 'IT202', 'Systems Analysis and Design', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(20, 'IT203', 'Web Development', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(21, 'IT204', 'Computer Networking 2', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(22, 'IT205', 'Information Management', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(23, 'IT206', 'IT Elective 1', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(24, 'IT207', 'IT Elective 2', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(25, 'IT208', 'IT Elective 3', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(26, 'IT209', 'IT Elective 4', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(27, 'IT210', 'IT Elective 5', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(28, 'IT211', 'IT Elective 6', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(29, 'IT212', 'IT Elective 7', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(30, 'IT213', 'IT Elective 8', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(31, 'IT214', 'IT Elective 9', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(32, 'IT215', 'IT Elective 10', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(33, 'IT216', 'IT Elective 11', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(34, 'IT217', 'IT Elective 12', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(35, 'IT218', 'IT Elective 13', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(36, 'IT219', 'IT Elective 14', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(37, 'IT220', 'IT Elective 15', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(38, 'IT301', 'Software Engineering', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 15:13:27'),
(39, 'IT302', 'Network Administration', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 15:13:27'),
(40, 'IT303', 'Mobile App Development', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 15:13:27'),
(41, 'IT304', 'Quantitative Method', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 15:13:27'),
(42, 'IT305', 'Social Issues and Professional Practices', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 15:13:27'),
(43, 'IT306', 'Integrative Programming Technologies 2', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 15:13:27'),
(44, 'IT401', 'Capstone Project 1', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(45, 'IT402', 'Capstone Project 2', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(46, 'IT403', 'IT Elective 16', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(47, 'IT404', 'IT Elective 17', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(48, 'IT405', 'IT Elective 18', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(49, 'IT406', 'IT Elective 19', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(50, 'IT407', 'IT Elective 20', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(1, 'GE003C', 'Mathematics in the Modern World', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(2, 'GE005', 'Science, Technology & Society', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(3, 'GE007', 'Contemporary World', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(4, 'GELECT 004IT', 'Living in the IT Era', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(5, 'IT101', 'Introduction to Computing', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(6, 'IT102', 'Computer Programming 1', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(7, 'NCST 001', 'Nation Builders (NCST Culture 1)', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(8, 'NSTP 001', 'National Service Training Program', 0.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(9, 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(10, 'GE004', 'Purposive Communication', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(11, 'GE006', 'Art Appreciation', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(12, 'GE008', 'Ethics', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(13, 'IT103', 'Computer Programming 2', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(14, 'IT104', 'Computer Hardware Fundamentals', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(15, 'IT105', 'Computer Networking 1', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(16, 'NCST 002', 'Nation Builders (NCST Culture 2)', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(17, 'PATHFIT 2', 'Physical Activities Towards Health & Fitness 2', 2.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(18, 'IT201', 'Database Management Systems', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(19, 'IT202', 'Systems Analysis and Design', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(20, 'IT203', 'Web Development', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(21, 'IT204', 'Computer Networking 2', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(22, 'IT205', 'Information Management', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(23, 'IT206', 'IT Elective 1', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(24, 'IT207', 'IT Elective 2', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(25, 'IT208', 'IT Elective 3', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(26, 'IT209', 'IT Elective 4', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(27, 'IT210', 'IT Elective 5', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(28, 'IT211', 'IT Elective 6', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(29, 'IT212', 'IT Elective 7', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(30, 'IT213', 'IT Elective 8', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(31, 'IT214', 'IT Elective 9', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(32, 'IT215', 'IT Elective 10', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(33, 'IT216', 'IT Elective 11', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(34, 'IT217', 'IT Elective 12', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(35, 'IT218', 'IT Elective 13', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(36, 'IT219', 'IT Elective 14', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(37, 'IT220', 'IT Elective 15', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(38, 'IT301', 'Software Engineering', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 11:13:27'),
(39, 'IT302', 'Network Administration', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 11:13:27'),
(40, 'IT303', 'Mobile App Development', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 11:13:27'),
(41, 'IT304', 'Quantitative Method', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 11:13:27'),
(42, 'IT305', 'Social Issues and Professional Practices', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 11:13:27'),
(43, 'IT306', 'Integrative Programming Technologies 2', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 11:13:27'),
(44, 'IT401', 'Capstone Project 1', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27'),
(45, 'IT402', 'Capstone Project 2', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27'),
(46, 'IT403', 'IT Elective 16', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27'),
(47, 'IT404', 'IT Elective 17', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27'),
(48, 'IT405', 'IT Elective 18', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27'),
(49, 'IT406', 'IT Elective 19', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27'),
(50, 'IT407', 'IT Elective 20', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27'),
(1, 'GE003C', 'Mathematics in the Modern World', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(2, 'GE005', 'Science, Technology & Society', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(3, 'GE007', 'Contemporary World', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(4, 'GELECT 004IT', 'Living in the IT Era', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(5, 'IT101', 'Introduction to Computing', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(6, 'IT102', 'Computer Programming 1', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(7, 'NCST 001', 'Nation Builders (NCST Culture 1)', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(8, 'NSTP 001', 'National Service Training Program', 0.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(9, 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 15:13:27'),
(10, 'GE004', 'Purposive Communication', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(11, 'GE006', 'Art Appreciation', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(12, 'GE008', 'Ethics', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(13, 'IT103', 'Computer Programming 2', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(14, 'IT104', 'Computer Hardware Fundamentals', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(15, 'IT105', 'Computer Networking 1', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(16, 'NCST 002', 'Nation Builders (NCST Culture 2)', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(17, 'PATHFIT 2', 'Physical Activities Towards Health & Fitness 2', 2.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 15:13:27'),
(18, 'IT201', 'Database Management Systems', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(19, 'IT202', 'Systems Analysis and Design', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(20, 'IT203', 'Web Development', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(21, 'IT204', 'Computer Networking 2', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(22, 'IT205', 'Information Management', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(23, 'IT206', 'IT Elective 1', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(24, 'IT207', 'IT Elective 2', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(25, 'IT208', 'IT Elective 3', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(26, 'IT209', 'IT Elective 4', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(27, 'IT210', 'IT Elective 5', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(28, 'IT211', 'IT Elective 6', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(29, 'IT212', 'IT Elective 7', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(30, 'IT213', 'IT Elective 8', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(31, 'IT214', 'IT Elective 9', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(32, 'IT215', 'IT Elective 10', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(33, 'IT216', 'IT Elective 11', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(34, 'IT217', 'IT Elective 12', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(35, 'IT218', 'IT Elective 13', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(36, 'IT219', 'IT Elective 14', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(37, 'IT220', 'IT Elective 15', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 15:13:27'),
(38, 'IT301', 'Software Engineering', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 15:13:27'),
(39, 'IT302', 'Network Administration', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 15:13:27'),
(40, 'IT303', 'Mobile App Development', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 15:13:27'),
(41, 'IT304', 'Quantitative Method', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 15:13:27'),
(42, 'IT305', 'Social Issues and Professional Practices', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 15:13:27'),
(43, 'IT306', 'Integrative Programming Technologies 2', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 15:13:27'),
(44, 'IT401', 'Capstone Project 1', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(45, 'IT402', 'Capstone Project 2', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(46, 'IT403', 'IT Elective 16', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(47, 'IT404', 'IT Elective 17', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(48, 'IT405', 'IT Elective 18', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(49, 'IT406', 'IT Elective 19', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(50, 'IT407', 'IT Elective 20', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 15:13:27'),
(1, 'GE003C', 'Mathematics in the Modern World', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(2, 'GE005', 'Science, Technology & Society', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(3, 'GE007', 'Contemporary World', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(4, 'GELECT 004IT', 'Living in the IT Era', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(5, 'IT101', 'Introduction to Computing', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(6, 'IT102', 'Computer Programming 1', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(7, 'NCST 001', 'Nation Builders (NCST Culture 1)', 3.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(8, 'NSTP 001', 'National Service Training Program', 0.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(9, 'PATHFIT 1', 'Physical Activities Towards Health & Fitness 1', 2.0, 'Lec', 'BSIT', 1, 1, 1, '2025-08-10 11:13:27'),
(10, 'GE004', 'Purposive Communication', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(11, 'GE006', 'Art Appreciation', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(12, 'GE008', 'Ethics', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(13, 'IT103', 'Computer Programming 2', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(14, 'IT104', 'Computer Hardware Fundamentals', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(15, 'IT105', 'Computer Networking 1', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(16, 'NCST 002', 'Nation Builders (NCST Culture 2)', 3.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(17, 'PATHFIT 2', 'Physical Activities Towards Health & Fitness 2', 2.0, 'Lec', 'BSIT', 1, 2, 1, '2025-08-10 11:13:27'),
(18, 'IT201', 'Database Management Systems', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(19, 'IT202', 'Systems Analysis and Design', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(20, 'IT203', 'Web Development', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(21, 'IT204', 'Computer Networking 2', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(22, 'IT205', 'Information Management', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(23, 'IT206', 'IT Elective 1', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(24, 'IT207', 'IT Elective 2', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(25, 'IT208', 'IT Elective 3', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(26, 'IT209', 'IT Elective 4', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(27, 'IT210', 'IT Elective 5', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(28, 'IT211', 'IT Elective 6', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(29, 'IT212', 'IT Elective 7', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(30, 'IT213', 'IT Elective 8', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(31, 'IT214', 'IT Elective 9', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(32, 'IT215', 'IT Elective 10', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(33, 'IT216', 'IT Elective 11', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(34, 'IT217', 'IT Elective 12', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(35, 'IT218', 'IT Elective 13', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(36, 'IT219', 'IT Elective 14', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(37, 'IT220', 'IT Elective 15', 3.0, 'Lec', 'BSIT', 2, 1, 1, '2025-08-10 11:13:27'),
(38, 'IT301', 'Software Engineering', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 11:13:27'),
(39, 'IT302', 'Network Administration', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 11:13:27'),
(40, 'IT303', 'Mobile App Development', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 11:13:27'),
(41, 'IT304', 'Quantitative Method', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 11:13:27'),
(42, 'IT305', 'Social Issues and Professional Practices', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 11:13:27'),
(43, 'IT306', 'Integrative Programming Technologies 2', 3.0, 'Lec', 'BSIT', 3, 1, 1, '2025-08-10 11:13:27'),
(44, 'IT401', 'Capstone Project 1', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27'),
(45, 'IT402', 'Capstone Project 2', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27'),
(46, 'IT403', 'IT Elective 16', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27'),
(47, 'IT404', 'IT Elective 17', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27'),
(48, 'IT405', 'IT Elective 18', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27'),
(49, 'IT406', 'IT Elective 19', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27'),
(50, 'IT407', 'IT Elective 20', 3.0, 'Lec', 'BSIT', 4, 1, 1, '2025-08-10 11:13:27');

-- --------------------------------------------------------

--
-- Table structure for table `treasury_payments`
--

CREATE TABLE `treasury_payments` (
  `id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `student_number` varchar(20) NOT NULL,
  `payment_type` enum('full_payment','installment') NOT NULL,
  `payment_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','completed','failed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT NULL,
  `transaction_reference` varchar(100) DEFAULT NULL,
  `payment_date` timestamp NULL DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `installment_number` int(2) DEFAULT NULL,
  `total_installments` int(2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `treasury_payments`
--

INSERT INTO `treasury_payments` (`id`, `enrollment_id`, `student_number`, `payment_type`, `payment_amount`, `payment_status`, `payment_method`, `transaction_reference`, `payment_date`, `due_date`, `installment_number`, `total_installments`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, '2025-00001', 'installment', 3000.00, '', 'Cash', 'RCP-20250813-0001-1755119885', '2025-08-13 21:18:05', NULL, 1, 2, 'Payment processed by treasury. Remaining balance: ₱24,655.00', '2025-08-13 21:18:05', NULL),
(2, 2, '2025-00001', 'installment', 24655.00, 'pending', 'Cash', 'PENDING-RCP-20250813-0001-1755119885', '2025-08-13 21:18:05', '2025-09-13', 2, 2, 'Remaining balance from installment payment. Due in 30 days.', '2025-08-13 21:18:05', NULL),
(3, 2, '2025-00001', 'installment', 3000.00, '', 'Cash', 'RCP-20250813-0001-1755120039', '2025-08-13 21:20:39', NULL, 1, 2, 'Payment processed by treasury. Remaining balance: ₱24,655.00', '2025-08-13 21:20:39', NULL),
(4, 2, '2025-00001', 'installment', 24655.00, 'pending', 'Cash', 'PENDING-RCP-20250813-0001-1755120039', '2025-08-13 21:20:39', '2025-09-13', 2, 2, 'Remaining balance from installment payment. Due in 30 days.', '2025-08-13 21:20:39', NULL),
(5, 2, '2025-00001', 'installment', 3000.00, '', 'Cash', 'RCP-20250813-0001-1755120660', '2025-08-13 21:31:00', NULL, 1, 2, 'Payment processed by treasury. Remaining balance: ₱24,655.00', '2025-08-13 21:31:00', NULL),
(6, 2, '2025-00001', 'installment', 24655.00, 'pending', 'Cash', 'PENDING-RCP-20250813-0001-1755120660', '2025-08-13 21:31:00', '2025-09-13', 2, 2, 'Remaining balance from installment payment. Due in 30 days.', '2025-08-13 21:31:00', NULL),
(7, 2, '2025-00001', 'installment', 3000.00, '', 'Cash', 'RCP-20250814-0001-1755126037', '2025-08-13 23:00:37', NULL, 1, 2, 'Payment processed by treasury. Remaining balance: ₱24,655.00', '2025-08-13 23:00:37', NULL),
(8, 2, '2025-00001', 'installment', 24655.00, 'pending', 'Cash', 'PENDING-RCP-20250814-0001-1755126037', '2025-08-13 23:00:37', '2025-09-13', 2, 2, 'Remaining balance from installment payment. Due in 30 days.', '2025-08-13 23:00:37', NULL),
(9, 2, '2025-00001', 'installment', 3000.00, '', 'Cash', 'RCP-20250814-0001-1755126512', '2025-08-13 23:08:32', NULL, 1, 2, 'Payment processed by treasury. Remaining balance: ₱24,655.00', '2025-08-13 23:08:32', NULL),
(10, 2, '2025-00001', 'installment', 24655.00, 'pending', 'Cash', 'PENDING-RCP-20250814-0001-1755126512', '2025-08-13 23:08:32', '2025-09-13', 2, 2, 'Remaining balance from installment payment. Due in 30 days.', '2025-08-13 23:08:32', NULL),
(11, 2, '2025-00001', 'installment', 3000.00, '', 'Cash', 'RCP-20250814-0001-1755129772', '2025-08-14 00:02:52', NULL, 1, 2, 'Payment processed by treasury. Remaining balance: ₱24,655.00', '2025-08-14 00:02:52', NULL),
(12, 2, '2025-00001', 'installment', 24655.00, 'pending', 'Cash', 'PENDING-RCP-20250814-0001-1755129772', '2025-08-14 00:02:52', '2025-09-13', 2, 2, 'Remaining balance from installment payment. Due in 30 days.', '2025-08-14 00:02:52', NULL),
(13, 2, '2025-00001', 'installment', 3000.00, '', 'Cash', 'RCP-20250814-0001-1755130215', '2025-08-14 00:10:15', NULL, 1, 2, 'Payment processed by treasury. Remaining balance: ₱24,655.00', '2025-08-14 00:10:15', NULL),
(14, 2, '2025-00001', 'installment', 24655.00, 'pending', 'Cash', 'PENDING-RCP-20250814-0001-1755130215', '2025-08-14 00:10:15', '2025-09-13', 2, 2, 'Remaining balance from installment payment. Due in 30 days.', '2025-08-14 00:10:15', NULL),
(15, 2, '2025-00001', 'installment', 3000.00, '', 'Cash', 'RCP-20250814-0001-1755130321', '2025-08-14 00:12:01', NULL, 1, 2, 'Payment processed by treasury. Remaining balance: ₱24,655.00', '2025-08-14 00:12:01', NULL),
(16, 2, '2025-00001', 'installment', 24655.00, 'pending', 'Cash', 'PENDING-RCP-20250814-0001-1755130321', '2025-08-14 00:12:01', '2025-09-13', 2, 2, 'Remaining balance from installment payment. Due in 30 days.', '2025-08-14 00:12:01', NULL),
(17, 2, '2025-00001', 'installment', 3000.00, '', 'Cash', 'RCP-20250814-0001-1755130560', '2025-08-14 00:16:00', NULL, 1, 2, 'Payment processed by treasury. Remaining balance: ₱24,655.00', '2025-08-14 00:16:00', NULL),
(18, 2, '2025-00001', 'installment', 24655.00, 'pending', 'Cash', 'PENDING-RCP-20250814-0001-1755130560', '2025-08-14 00:16:00', '2025-09-13', 2, 2, 'Remaining balance from installment payment. Due in 30 days.', '2025-08-14 00:16:00', NULL),
(19, 2, '2025-00001', 'installment', 3000.50, '', 'Cash', 'RCP-20250814-0001-1755130742', '2025-08-14 00:19:02', NULL, 1, 2, 'Payment processed by treasury. Remaining balance: ₱24,654.50', '2025-08-14 00:19:02', NULL),
(20, 2, '2025-00001', 'installment', 24654.50, 'pending', 'Cash', 'PENDING-RCP-20250814-0001-1755130742', '2025-08-14 00:19:02', '2025-09-13', 2, 2, 'Remaining balance from installment payment. Due in 30 days.', '2025-08-14 00:19:02', NULL),
(21, 1, '2025-00002', 'installment', 5000.50, 'pending', 'Cash', 'RCP-20250814-0002-1755132096', '2025-08-14 00:41:36', NULL, 1, 2, 'Payment processed by treasury. Remaining balance: ₱26,799.50', '2025-08-14 00:41:36', NULL),
(22, 1, '2025-00002', 'installment', 26799.50, 'pending', 'Cash', 'PENDING-RCP-20250814-0002-1755132096', '2025-08-14 00:41:36', '2025-09-13', 2, 2, 'Remaining balance from installment payment. Due in 30 days.', '2025-08-14 00:41:36', NULL),
(23, 1, '2025-00002', 'installment', 5000.50, 'completed', 'Cash', 'RCP-20250814-0002-1755139436', '2025-08-14 02:43:56', NULL, 1, 2, 'Payment processed by treasury. Remaining balance: ₱26,799.50', '2025-08-14 02:43:56', NULL),
(24, 1, '2025-00002', 'installment', 26799.50, 'pending', 'Cash', 'PENDING-RCP-20250814-0002-1755139436', '2025-08-14 02:43:56', '2025-09-13', 2, 2, 'Remaining balance from installment payment. Due in 30 days.', '2025-08-14 02:43:56', NULL),
(25, 5, '2025-00004', 'installment', 3100.00, 'completed', 'Cash', 'RCP-20250814-0004-1755142393', '2025-08-14 03:33:13', NULL, 1, 2, 'Payment processed by treasury. Remaining balance: ₱28,700.00', '2025-08-14 03:33:13', NULL),
(26, 5, '2025-00004', 'installment', 28700.00, 'pending', 'Cash', 'PENDING-RCP-20250814-0004-1755142393', '2025-08-14 03:33:13', '2025-09-13', 2, 2, 'Remaining balance from installment payment. Due in 30 days.', '2025-08-14 03:33:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role_id` int(50) NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `student_id`, `username`, `password`, `role_id`, `updated_at`) VALUES
(1, NULL, 'admin@ncst.edu.ph', 'admin123', 1, '2025-07-20 17:53:54'),
(2, NULL, 'registrar@ncst.edu.ph', 'registrar123', 2, '2025-07-25 17:30:00'),
(5, NULL, 'treasury@ncst.edu.ph', 'treasury123', 3, '2025-08-14 04:49:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admission_users`
--
ALTER TABLE `admission_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_document_status` (`document_status`),
  ADD KEY `idx_tuition_status` (`tuition_status`);

--
-- Indexes for table `applicants`
--
ALTER TABLE `applicants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_applicant_user_id` (`user_id`);

--
-- Indexes for table `applicant_documents`
--
ALTER TABLE `applicant_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `applicant_id` (`applicant_id`),
  ADD KEY `document_type_id` (`document_type_id`);

--
-- Indexes for table `applicant_education`
--
ALTER TABLE `applicant_education`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_education_applicant_id` (`applicant_id`);

--
-- Indexes for table `applicant_educational_plan`
--
ALTER TABLE `applicant_educational_plan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_plan_applicant_id` (`applicant_id`);

--
-- Indexes for table `applicant_family_ncst`
--
ALTER TABLE `applicant_family_ncst`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_family_ncst_applicant_id` (`applicant_id`);

--
-- Indexes for table `applicant_parent`
--
ALTER TABLE `applicant_parent`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_parent_applicant_id` (`applicant_id`);

--
-- Indexes for table `applicant_source`
--
ALTER TABLE `applicant_source`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_source_applicant_id` (`applicant_id`);

--
-- Indexes for table `applicant_work`
--
ALTER TABLE `applicant_work`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_work_applicant_id` (`applicant_id`);

--
-- Indexes for table `approved_students`
--
ALTER TABLE `approved_students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bsit_1y_1s_subjects`
--
ALTER TABLE `bsit_1y_1s_subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_course_code` (`course_code`);

--
-- Indexes for table `bsit_1y_2s_subjects`
--
ALTER TABLE `bsit_1y_2s_subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_course_code` (`course_code`);

--
-- Indexes for table `bsit_2y_1s_subjects`
--
ALTER TABLE `bsit_2y_1s_subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_course_code` (`course_code`);

--
-- Indexes for table `bsit_2y_2s_subjects`
--
ALTER TABLE `bsit_2y_2s_subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_course_code` (`course_code`);

--
-- Indexes for table `bsit_3y_1s_subjects`
--
ALTER TABLE `bsit_3y_1s_subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bsit_3y_2s_subjects`
--
ALTER TABLE `bsit_3y_2s_subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bsit_4y_1s_subjects`
--
ALTER TABLE `bsit_4y_1s_subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bsit_4y_2s_subjects`
--
ALTER TABLE `bsit_4y_2s_subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_code` (`course_code`);

--
-- Indexes for table `discounts`
--
ALTER TABLE `discounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `document_types`
--
ALTER TABLE `document_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enrollment_certificates`
--
ALTER TABLE `enrollment_certificates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_student_id` (`student_id`),
  ADD KEY `idx_section_code` (`section_code`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `enrollment_certificate_subjects`
--
ALTER TABLE `enrollment_certificate_subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_certificate_id` (`certificate_id`),
  ADD KEY `idx_subject_code` (`subject_code`);

--
-- Indexes for table `enrollment_logs`
--
ALTER TABLE `enrollment_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enrollment_id` (`enrollment_id`),
  ADD KEY `action` (`action`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `enrollment_sections`
--
ALTER TABLE `enrollment_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `section_code` (`section_code`),
  ADD KEY `idx_section_code` (`section_code`),
  ADD KEY `idx_course_year` (`course`,`year_level`);

--
-- Indexes for table `enrollment_subjects`
--
ALTER TABLE `enrollment_subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_section_id` (`section_id`),
  ADD KEY `idx_subject_code` (`subject_code`);

--
-- Indexes for table `fee_structures`
--
ALTER TABLE `fee_structures`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_installments`
--
ALTER TABLE `payment_installments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_schedule_id` (`payment_schedule_id`),
  ADD KEY `enrollment_id` (`enrollment_id`),
  ADD KEY `status` (`status`),
  ADD KEY `due_date` (`due_date`),
  ADD KEY `payment_installments_ibfk_3` (`payment_id`);

--
-- Indexes for table `payment_schedules`
--
ALTER TABLE `payment_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enrollment_id` (`enrollment_id`),
  ADD KEY `student_number` (`student_number`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `treasury_payments`
--
ALTER TABLE `treasury_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enrollment_id` (`enrollment_id`),
  ADD KEY `student_number` (`student_number`),
  ADD KEY `payment_status` (`payment_status`),
  ADD KEY `payment_date` (`payment_date`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admission_users`
--
ALTER TABLE `admission_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `applicants`
--
ALTER TABLE `applicants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `applicant_documents`
--
ALTER TABLE `applicant_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `applicant_education`
--
ALTER TABLE `applicant_education`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `applicant_educational_plan`
--
ALTER TABLE `applicant_educational_plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `applicant_family_ncst`
--
ALTER TABLE `applicant_family_ncst`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `applicant_parent`
--
ALTER TABLE `applicant_parent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `applicant_source`
--
ALTER TABLE `applicant_source`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `applicant_work`
--
ALTER TABLE `applicant_work`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `approved_students`
--
ALTER TABLE `approved_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bsit_1y_1s_subjects`
--
ALTER TABLE `bsit_1y_1s_subjects`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `bsit_1y_2s_subjects`
--
ALTER TABLE `bsit_1y_2s_subjects`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `bsit_2y_1s_subjects`
--
ALTER TABLE `bsit_2y_1s_subjects`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `bsit_2y_2s_subjects`
--
ALTER TABLE `bsit_2y_2s_subjects`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `bsit_3y_1s_subjects`
--
ALTER TABLE `bsit_3y_1s_subjects`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `bsit_3y_2s_subjects`
--
ALTER TABLE `bsit_3y_2s_subjects`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `bsit_4y_1s_subjects`
--
ALTER TABLE `bsit_4y_1s_subjects`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `bsit_4y_2s_subjects`
--
ALTER TABLE `bsit_4y_2s_subjects`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `discounts`
--
ALTER TABLE `discounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `document_types`
--
ALTER TABLE `document_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `enrollment_certificates`
--
ALTER TABLE `enrollment_certificates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `enrollment_certificate_subjects`
--
ALTER TABLE `enrollment_certificate_subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `enrollment_logs`
--
ALTER TABLE `enrollment_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `enrollment_sections`
--
ALTER TABLE `enrollment_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `enrollment_subjects`
--
ALTER TABLE `enrollment_subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=235;

--
-- AUTO_INCREMENT for table `payment_installments`
--
ALTER TABLE `payment_installments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_schedules`
--
ALTER TABLE `payment_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `treasury_payments`
--
ALTER TABLE `treasury_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applicants`
--
ALTER TABLE `applicants`
  ADD CONSTRAINT `applicants_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `admission_users` (`id`);

--
-- Constraints for table `applicant_education`
--
ALTER TABLE `applicant_education`
  ADD CONSTRAINT `applicant_education_ibfk_1` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`);

--
-- Constraints for table `applicant_educational_plan`
--
ALTER TABLE `applicant_educational_plan`
  ADD CONSTRAINT `applicant_educational_plan_ibfk_1` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`);

--
-- Constraints for table `applicant_family_ncst`
--
ALTER TABLE `applicant_family_ncst`
  ADD CONSTRAINT `applicant_family_ncst_ibfk_1` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`);

--
-- Constraints for table `applicant_parent`
--
ALTER TABLE `applicant_parent`
  ADD CONSTRAINT `applicant_parent_ibfk_1` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`);

--
-- Constraints for table `applicant_source`
--
ALTER TABLE `applicant_source`
  ADD CONSTRAINT `applicant_source_ibfk_1` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`);

--
-- Constraints for table `applicant_work`
--
ALTER TABLE `applicant_work`
  ADD CONSTRAINT `applicant_work_ibfk_1` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`);

--
-- Constraints for table `bsit_1y_1s_subjects`
--
ALTER TABLE `bsit_1y_1s_subjects`
  ADD CONSTRAINT `fk_bsit_1y_1s_course` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`) ON UPDATE CASCADE;

--
-- Constraints for table `bsit_1y_2s_subjects`
--
ALTER TABLE `bsit_1y_2s_subjects`
  ADD CONSTRAINT `fk_bsit_1y_2s_course` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`) ON UPDATE CASCADE;

--
-- Constraints for table `bsit_2y_1s_subjects`
--
ALTER TABLE `bsit_2y_1s_subjects`
  ADD CONSTRAINT `fk_bsit_2y_1s_course` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`) ON UPDATE CASCADE;

--
-- Constraints for table `bsit_2y_2s_subjects`
--
ALTER TABLE `bsit_2y_2s_subjects`
  ADD CONSTRAINT `fk_bsit_2y_2s_course` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`) ON UPDATE CASCADE;

--
-- Constraints for table `enrollment_certificates`
--
ALTER TABLE `enrollment_certificates`
  ADD CONSTRAINT `enrollment_certificates_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `approved_students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `enrollment_certificate_subjects`
--
ALTER TABLE `enrollment_certificate_subjects`
  ADD CONSTRAINT `enrollment_certificate_subjects_ibfk_1` FOREIGN KEY (`certificate_id`) REFERENCES `enrollment_certificates` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `enrollment_subjects`
--
ALTER TABLE `enrollment_subjects`
  ADD CONSTRAINT `enrollment_subjects_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `enrollment_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_installments`
--
ALTER TABLE `payment_installments`
  ADD CONSTRAINT `payment_installments_ibfk_1` FOREIGN KEY (`payment_schedule_id`) REFERENCES `payment_schedules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payment_installments_ibfk_2` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollment_certificates` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payment_installments_ibfk_3` FOREIGN KEY (`payment_id`) REFERENCES `treasury_payments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payment_schedules`
--
ALTER TABLE `payment_schedules`
  ADD CONSTRAINT `payment_schedules_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollment_certificates` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `treasury_payments`
--
ALTER TABLE `treasury_payments`
  ADD CONSTRAINT `treasury_payments_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollment_certificates` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
