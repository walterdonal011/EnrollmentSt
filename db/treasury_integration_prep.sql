-- Prepare database for treasury payment integration

-- --------------------------------------------------------

--
-- Table structure for table `treasury_payments`
-- This table will store payment records from the treasury system
--

CREATE TABLE `treasury_payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `enrollment_id` (`enrollment_id`),
  KEY `student_number` (`student_number`),
  KEY `payment_status` (`payment_status`),
  KEY `payment_date` (`payment_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_schedules`
-- This table will store installment schedules
--

CREATE TABLE `payment_schedules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `enrollment_id` (`enrollment_id`),
  KEY `student_number` (`student_number`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_installments`
-- This table will store individual installment records
--

CREATE TABLE `payment_installments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `payment_schedule_id` (`payment_schedule_id`),
  KEY `enrollment_id` (`enrollment_id`),
  KEY `status` (`status`),
  KEY `due_date` (`due_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Add foreign key constraints for treasury integration
--

ALTER TABLE `treasury_payments`
  ADD CONSTRAINT `treasury_payments_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollment_certificates` (`id`) ON DELETE CASCADE;

ALTER TABLE `payment_schedules`
  ADD CONSTRAINT `payment_schedules_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollment_certificates` (`id`) ON DELETE CASCADE;

ALTER TABLE `payment_installments`
  ADD CONSTRAINT `payment_installments_ibfk_1` FOREIGN KEY (`payment_schedule_id`) REFERENCES `payment_schedules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payment_installments_ibfk_2` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollment_certificates` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payment_installments_ibfk_3` FOREIGN KEY (`payment_id`) REFERENCES `treasury_payments` (`id`) ON DELETE SET NULL;

-- --------------------------------------------------------

--
-- Add payment status column to enrollment_certificates if not exists
--

ALTER TABLE `enrollment_certificates` 
ADD COLUMN `payment_status` enum('unpaid','partial','paid') NOT NULL DEFAULT 'unpaid' AFTER `status`;

-- --------------------------------------------------------

--
-- Add payment verification timestamp to enrollment_certificates
--

ALTER TABLE `enrollment_certificates` 
ADD COLUMN `payment_verified_at` timestamp NULL DEFAULT NULL AFTER `payment_status`;
