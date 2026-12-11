-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2026 at 08:04 AM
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
-- Database: `smart_event_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `promo_id` int(11) DEFAULT NULL,
  `booking_date` datetime DEFAULT current_timestamp(),
  `subtotal_amount` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `booking_status` enum('Pending','Confirmed','Cancelled') NOT NULL DEFAULT 'Pending'
) ;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`booking_id`, `user_id`, `promo_id`, `booking_date`, `subtotal_amount`, `discount_amount`, `total_amount`, `booking_status`) VALUES
(1, 2, NULL, '2026-12-10 17:18:34', 15.00, 0.00, 15.00, 'Confirmed'),
(2, 2, NULL, '2026-12-10 17:22:11', 15.00, 0.00, 15.00, 'Confirmed'),
(3, 2, NULL, '2026-12-10 17:28:45', 15.00, 0.00, 15.00, 'Confirmed'),
(4, 2, NULL, '2026-12-10 17:34:03', 15.00, 0.00, 15.00, 'Confirmed'),
(5, 2, NULL, '2026-12-10 17:42:06', 15.00, 0.00, 15.00, 'Confirmed'),
(6, 2, NULL, '2026-12-10 17:47:59', 15.00, 0.00, 15.00, 'Confirmed'),
(7, 2, NULL, '2026-12-10 17:55:13', 15.00, 0.00, 15.00, 'Confirmed'),
(8, 2, NULL, '2026-12-10 18:01:27', 50.00, 0.00, 50.00, 'Confirmed'),
(9, 2, NULL, '2026-12-11 04:59:17', 150.00, 0.00, 150.00, 'Confirmed'),
(10, 2, NULL, '2026-12-11 05:02:01', 15.00, 0.00, 15.00, 'Confirmed'),
(11, 2, NULL, '2026-12-11 05:03:34', 15.00, 0.00, 15.00, 'Confirmed'),
(12, 2, NULL, '2026-12-11 06:04:08', 20.00, 0.00, 20.00, 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `booking_detail`
--

CREATE TABLE `booking_detail` (
  `booking_detail_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `ticket_type_id` int(11) NOT NULL,
  `seat_id` int(11) DEFAULT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `qr_code_token` varchar(128) NOT NULL,
  `ticket_status` enum('Valid','Checked-In','Cancelled','Refunded') NOT NULL DEFAULT 'Valid'
) ;

--
-- Dumping data for table `booking_detail`
--

INSERT INTO `booking_detail` (`booking_detail_id`, `booking_id`, `ticket_type_id`, `seat_id`, `unit_price`, `qr_code_token`, `ticket_status`) VALUES
(1, 1, 1, NULL, 15.00, 'TKT-7DG2ORWHLBOJI2PX', 'Valid'),
(2, 2, 1, NULL, 15.00, 'TKT-RZO1AK26SYVBPTYG', 'Valid'),
(3, 3, 1, NULL, 15.00, 'TKT-T93IJ3SMDAOTEGNR', 'Valid'),
(4, 4, 1, NULL, 15.00, 'TKT-CILWOCFXOCQYFX8V', 'Valid'),
(5, 5, 1, NULL, 15.00, 'TKT-BCNGAJ4QOV3G1FUE', 'Checked-In'),
(6, 6, 1, 1, 15.00, 'TKT-RQAXWDHX7ZUJ84CB', 'Valid'),
(7, 7, 1, NULL, 15.00, 'TKT-OYEMVVFZXMF6VPGD', 'Checked-In'),
(8, 8, 2, NULL, 50.00, 'TKT-JDOP42EHTDCLZAYU', 'Valid'),
(9, 9, 2, NULL, 50.00, 'TKT-Q4NU25AM4RAPF7Z6', 'Valid'),
(10, 9, 2, NULL, 50.00, 'TKT-AAVISLNDKFIZ16K2', 'Valid'),
(11, 9, 2, NULL, 50.00, 'TKT-QDOX6WTQBPWWH48P', 'Valid'),
(12, 10, 1, NULL, 15.00, 'TKT-IUSJCNHDQ9OPMBEG', 'Checked-In'),
(13, 11, 1, NULL, 15.00, 'TKT-QJIHVMDKW1FVWXXG', 'Checked-In'),
(14, 12, 5, NULL, 20.00, 'TKT-IVWBLBYLDHFDB5KC', 'Checked-In');

-- --------------------------------------------------------

--
-- Table structure for table `check_in_log`
--

CREATE TABLE `check_in_log` (
  `log_id` int(11) NOT NULL,
  `booking_detail_id` int(11) NOT NULL,
  `scanned_by_user_id` int(11) NOT NULL,
  `gate_name` varchar(100) NOT NULL,
  `scanned_at` datetime DEFAULT current_timestamp(),
  `scanned_result` enum('Admitted','Duplicate','Invalid','Cancelled') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `check_in_log`
--

INSERT INTO `check_in_log` (`log_id`, `booking_detail_id`, `scanned_by_user_id`, `gate_name`, `scanned_at`, `scanned_result`) VALUES
(1, 5, 3, 'Main Entrance Gate A', '2026-12-10 17:53:21', 'Admitted'),
(2, 7, 3, 'Main Entrance Gate A', '2026-12-10 17:55:58', 'Admitted'),
(3, 7, 3, 'Main Entrance Gate A', '2026-12-10 17:56:53', 'Duplicate'),
(4, 13, 3, 'Main Entrance Gate A', '2026-12-11 05:20:46', 'Admitted'),
(5, 12, 3, 'Main Entrance Gate A', '2026-12-11 05:38:23', 'Admitted'),
(6, 12, 3, 'Main Entrance Gate A', '2026-12-11 05:38:26', 'Admitted'),
(7, 14, 3, 'Main Entrance Gate A', '2026-12-11 06:04:24', 'Admitted');

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `event_id` int(11) NOT NULL,
  `organizer_id` int(11) NOT NULL,
  `venue_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `event_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `event_status` enum('Pending','Published','Archived','Cancelled') NOT NULL DEFAULT 'Pending'
) ;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`event_id`, `organizer_id`, `venue_id`, `title`, `description`, `category`, `event_date`, `start_time`, `end_time`, `event_status`) VALUES
(1, 1, 1, 'UTHM Tech Summit 2026', 'Annual software engineering & AI conference.', 'Conference', '2026-12-20', '09:00:00', '17:00:00', 'Published'),
(2, 1, 2, 'Laravel Workshop 2026', 'Hands-on web development bootcamp.', 'Workshop', '2026-12-25', '14:00:00', '18:00:00', 'Published'),
(3, 1, 1, 'AGM 2026', 'Annual university software engineering and database innovation showcase.', 'Conference', '2026-12-28', '09:00:00', '17:00:00', 'Published'),
(4, 1, 1, 'PIALA SUKAN FAKULTI', 'Annual university software engineering and database innovation showcase.', 'Sports', '2026-12-28', '09:00:00', '17:00:00', 'Published'),
(5, 1, 2, 'HACKATHON SUMMIT 2026', 'student\'s competition', 'Workshop', '2026-12-28', '09:00:00', '17:00:00', 'Published');

-- --------------------------------------------------------

--
-- Table structure for table `organizer`
--

CREATE TABLE `organizer` (
  `organizer_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `org_name` varchar(150) NOT NULL,
  `contact_email` varchar(100) NOT NULL,
  `contact_phone` varchar(20) NOT NULL,
  `verification_status` enum('Pending','Verified','Rejected') NOT NULL DEFAULT 'Pending',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `organizer`
--

INSERT INTO `organizer` (`organizer_id`, `user_id`, `org_name`, `contact_email`, `contact_phone`, `verification_status`, `created_at`) VALUES
(1, 4, 'FSKTM Student Club (ITC)', 'itc@uthm.edu.my', '0137778888', 'Verified', '2026-12-08 01:14:27'),
(2, 2, 'UTHM Esports Club', 'esports@uthm.edu.my', '0123456789', 'Pending', '2026-12-08 01:14:27');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `payment_date` datetime DEFAULT current_timestamp(),
  `payment_status` enum('Pending','Completed','Failed','Refunded') NOT NULL DEFAULT 'Pending',
  `transaction_ref` varchar(100) NOT NULL
) ;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payment_id`, `booking_id`, `payment_method`, `amount_paid`, `payment_date`, `payment_status`, `transaction_ref`) VALUES
(1, 1, 'FPX Online Banking', 15.00, '2026-12-10 17:18:34', 'Completed', 'TXN-1796923114-690'),
(2, 2, 'FPX Online Banking', 15.00, '2026-12-10 17:22:11', 'Completed', 'TXN-1796923331-493'),
(3, 3, 'FPX Online Banking', 15.00, '2026-12-10 17:28:45', 'Completed', 'TXN-1796923725-390'),
(4, 4, 'FPX Online Banking', 15.00, '2026-12-10 17:34:03', 'Completed', 'TXN-1796924043-149'),
(5, 5, 'FPX Online Banking', 15.00, '2026-12-10 17:42:06', 'Completed', 'TXN-1796924526-334'),
(6, 6, 'FPX Online Banking', 15.00, '2026-12-10 17:47:59', 'Completed', 'TXN-1796924879-500'),
(7, 7, 'FPX Online Banking', 15.00, '2026-12-10 17:55:13', 'Completed', 'TXN-1796925313-876'),
(8, 8, 'FPX Online Banking', 50.00, '2026-12-10 18:01:27', 'Completed', 'TXN-1796925687-596'),
(9, 9, 'FPX Online Banking', 150.00, '2026-12-11 04:59:17', 'Completed', 'TXN-1796965157-947'),
(10, 10, 'FPX Online Banking', 15.00, '2026-12-11 05:02:01', 'Completed', 'TXN-1796965321-825'),
(11, 11, 'FPX Online Banking', 15.00, '2026-12-11 05:03:34', 'Completed', 'TXN-1796965414-832'),
(12, 12, 'FPX Online Banking', 20.00, '2026-12-11 06:04:08', 'Completed', 'TXN-1796969048-343');

-- --------------------------------------------------------

--
-- Table structure for table `promo_code`
--

CREATE TABLE `promo_code` (
  `promo_id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `code` varchar(50) NOT NULL,
  `discount_type` enum('Percentage','Fixed') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `max_uses` int(11) NOT NULL,
  `uses_count` int(11) NOT NULL DEFAULT 0,
  `valid_from` datetime NOT NULL,
  `valid_until` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ;

--
-- Dumping data for table `promo_code`
--

INSERT INTO `promo_code` (`promo_id`, `event_id`, `code`, `discount_type`, `discount_value`, `max_uses`, `uses_count`, `valid_from`, `valid_until`, `is_active`) VALUES
(1, 1, 'UTHM20', 'Percentage', 20.00, 50, 0, '2026-12-01 00:00:00', '2026-12-19 23:59:59', 1),
(2, NULL, 'WELCOME5', 'Fixed', 5.00, 100, 0, '2026-12-01 00:00:00', '2026-12-31 23:59:59', 1);

-- --------------------------------------------------------

--
-- Table structure for table `seat`
--

CREATE TABLE `seat` (
  `seat_id` int(11) NOT NULL,
  `venue_id` int(11) NOT NULL,
  `section_code` varchar(20) NOT NULL,
  `row_label` varchar(10) NOT NULL,
  `seat_number` varchar(20) NOT NULL,
  `seat_category` enum('Standard','VIP','Accessible') NOT NULL DEFAULT 'Standard'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seat`
--

INSERT INTO `seat` (`seat_id`, `venue_id`, `section_code`, `row_label`, `seat_number`, `seat_category`) VALUES
(1, 1, 'VIP-A', 'A', '01', 'VIP'),
(2, 1, 'VIP-A', 'A', '02', 'VIP'),
(3, 1, 'STD-B', 'B', '01', 'Standard'),
(4, 1, 'ACC-C', 'C', '01', 'Accessible');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_type`
--

CREATE TABLE `ticket_type` (
  `ticket_type_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `tier_name` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_quota` int(11) NOT NULL,
  `available_quota` int(11) NOT NULL
) ;

--
-- Dumping data for table `ticket_type`
--

INSERT INTO `ticket_type` (`ticket_type_id`, `event_id`, `tier_name`, `price`, `total_quota`, `available_quota`) VALUES
(1, 1, 'Early Bird Student', 15.00, 100, 91),
(2, 1, 'VIP Pass', 50.00, 20, 16),
(3, 2, 'Standard Entry', 10.00, 40, 40),
(4, 4, 'General Entry', 15.00, 50, 50),
(5, 5, 'General Entry', 20.00, 50, 49);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_no` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('Attendee','Gate Staff','Admin') NOT NULL DEFAULT 'Attendee',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `full_name`, `email`, `phone_no`, `password_hash`, `role`, `created_at`) VALUES
(1, 'System Admin', 'admin@uthm.edu.my', '0111234567', '$2y$12$eImiTXuWVxfM37uY4JANjQ==', 'Admin', '2026-12-08 01:14:27'),
(2, 'Ahmad Daniel', 'daniel@student.uthm.edu.my', '0123456789', '$2y$12$eImiTXuWVxfM37uY4JANjQ==', 'Attendee', '2026-12-08 01:14:27'),
(3, 'Nurul Izzah (Gate)', 'gate1@uthm.edu.my', '0172223333', '$2y$12$eImiTXuWVxfM37uY4JANjQ==', 'Gate Staff', '2026-12-08 01:14:27'),
(4, 'Hafiz Organizer', 'hafiz@uthm.edu.my', '0137778888', '$2y$12$eImiTXuWVxfM37uY4JANjQ==', 'Attendee', '2026-12-08 01:14:27'),
(5, 'NUR AIN RASHIQA BINTI MOHD HAIRI', 'ainrashiqa@gmail.com', '0104575745', '$2y$12$YI3xHWKwcjlztU4HeQi.teScavHSsC0ag/wVIE3XAdSaLD8omLCpe', 'Attendee', '2026-12-11 05:58:36');

-- --------------------------------------------------------

--
-- Table structure for table `venue`
--

CREATE TABLE `venue` (
  `venue_id` int(11) NOT NULL,
  `venue_name` varchar(150) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `total_capacity` int(11) NOT NULL
) ;

--
-- Dumping data for table `venue`
--

INSERT INTO `venue` (`venue_id`, `venue_name`, `address`, `city`, `total_capacity`) VALUES
(1, 'Dewan Sultan Ibrahim (DSI)', 'Persiaran Tun Dr. Ismail, UTHM', 'Parit Raja', 1500),
(2, 'Auditorium FSKTM', 'Blok G3, FSKTM, UTHM', 'Parit Raja', 250);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `fk_booking_user` (`user_id`),
  ADD KEY `fk_booking_promo` (`promo_id`);

--
-- Indexes for table `booking_detail`
--
ALTER TABLE `booking_detail`
  ADD PRIMARY KEY (`booking_detail_id`),
  ADD UNIQUE KEY `qr_code_token` (`qr_code_token`),
  ADD KEY `fk_detail_booking` (`booking_id`),
  ADD KEY `fk_detail_ticket` (`ticket_type_id`),
  ADD KEY `fk_detail_seat` (`seat_id`);

--
-- Indexes for table `check_in_log`
--
ALTER TABLE `check_in_log`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `fk_log_detail` (`booking_detail_id`),
  ADD KEY `fk_log_staff` (`scanned_by_user_id`);

--
-- Indexes for table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`event_id`),
  ADD KEY `fk_event_organizer` (`organizer_id`),
  ADD KEY `fk_event_venue` (`venue_id`);

--
-- Indexes for table `organizer`
--
ALTER TABLE `organizer`
  ADD PRIMARY KEY (`organizer_id`),
  ADD UNIQUE KEY `contact_email` (`contact_email`),
  ADD KEY `fk_organizer_user` (`user_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD UNIQUE KEY `transaction_ref` (`transaction_ref`),
  ADD KEY `fk_payment_booking` (`booking_id`);

--
-- Indexes for table `promo_code`
--
ALTER TABLE `promo_code`
  ADD PRIMARY KEY (`promo_id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `fk_promo_event` (`event_id`);

--
-- Indexes for table `seat`
--
ALTER TABLE `seat`
  ADD PRIMARY KEY (`seat_id`),
  ADD KEY `fk_seat_venue` (`venue_id`);

--
-- Indexes for table `ticket_type`
--
ALTER TABLE `ticket_type`
  ADD PRIMARY KEY (`ticket_type_id`),
  ADD KEY `fk_ticket_event` (`event_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `venue`
--
ALTER TABLE `venue`
  ADD PRIMARY KEY (`venue_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_detail`
--
ALTER TABLE `booking_detail`
  MODIFY `booking_detail_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `check_in_log`
--
ALTER TABLE `check_in_log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `organizer`
--
ALTER TABLE `organizer`
  MODIFY `organizer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promo_code`
--
ALTER TABLE `promo_code`
  MODIFY `promo_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `seat`
--
ALTER TABLE `seat`
  MODIFY `seat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ticket_type`
--
ALTER TABLE `ticket_type`
  MODIFY `ticket_type_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `venue`
--
ALTER TABLE `venue`
  MODIFY `venue_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `fk_booking_promo` FOREIGN KEY (`promo_id`) REFERENCES `promo_code` (`promo_id`),
  ADD CONSTRAINT `fk_booking_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`);

--
-- Constraints for table `booking_detail`
--
ALTER TABLE `booking_detail`
  ADD CONSTRAINT `fk_detail_booking` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`booking_id`),
  ADD CONSTRAINT `fk_detail_seat` FOREIGN KEY (`seat_id`) REFERENCES `seat` (`seat_id`),
  ADD CONSTRAINT `fk_detail_ticket` FOREIGN KEY (`ticket_type_id`) REFERENCES `ticket_type` (`ticket_type_id`);

--
-- Constraints for table `check_in_log`
--
ALTER TABLE `check_in_log`
  ADD CONSTRAINT `fk_log_detail` FOREIGN KEY (`booking_detail_id`) REFERENCES `booking_detail` (`booking_detail_id`),
  ADD CONSTRAINT `fk_log_staff` FOREIGN KEY (`scanned_by_user_id`) REFERENCES `user` (`user_id`);

--
-- Constraints for table `event`
--
ALTER TABLE `event`
  ADD CONSTRAINT `fk_event_organizer` FOREIGN KEY (`organizer_id`) REFERENCES `organizer` (`organizer_id`),
  ADD CONSTRAINT `fk_event_venue` FOREIGN KEY (`venue_id`) REFERENCES `venue` (`venue_id`);

--
-- Constraints for table `organizer`
--
ALTER TABLE `organizer`
  ADD CONSTRAINT `fk_organizer_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `fk_payment_booking` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`booking_id`);

--
-- Constraints for table `promo_code`
--
ALTER TABLE `promo_code`
  ADD CONSTRAINT `fk_promo_event` FOREIGN KEY (`event_id`) REFERENCES `event` (`event_id`);

--
-- Constraints for table `seat`
--
ALTER TABLE `seat`
  ADD CONSTRAINT `fk_seat_venue` FOREIGN KEY (`venue_id`) REFERENCES `venue` (`venue_id`);

--
-- Constraints for table `ticket_type`
--
ALTER TABLE `ticket_type`
  ADD CONSTRAINT `fk_ticket_event` FOREIGN KEY (`event_id`) REFERENCES `event` (`event_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
