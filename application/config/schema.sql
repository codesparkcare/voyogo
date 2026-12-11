-- Voyogo Database Schema

CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `role` VARCHAR(50) NOT NULL DEFAULT 'superadmin',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `flight_bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `booking_ref` VARCHAR(50) NOT NULL UNIQUE,
  `pnr` VARCHAR(20) DEFAULT NULL,
  `airline_name` VARCHAR(100) DEFAULT NULL,
  `airline_code` VARCHAR(10) DEFAULT NULL,
  `flight_number` VARCHAR(20) DEFAULT NULL,
  `origin` VARCHAR(100) DEFAULT NULL,
  `destination` VARCHAR(100) DEFAULT NULL,
  `departure_datetime` DATETIME DEFAULT NULL,
  `arrival_datetime` DATETIME DEFAULT NULL,
  `cabin_class` VARCHAR(50) DEFAULT 'Economy',
  `passenger_details` TEXT DEFAULT NULL,
  `contact_name` VARCHAR(100) DEFAULT NULL,
  `contact_email` VARCHAR(100) DEFAULT NULL,
  `contact_phone` VARCHAR(20) DEFAULT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `payment_id` VARCHAR(100) DEFAULT NULL,
  `order_id` VARCHAR(100) DEFAULT NULL,
  `payment_status` VARCHAR(20) DEFAULT 'Pending',
  `booking_status` VARCHAR(20) DEFAULT 'Confirmed',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `hotel_bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `booking_ref` VARCHAR(50) NOT NULL UNIQUE,
  `hotel_id` VARCHAR(50) DEFAULT NULL,
  `hotel_name` VARCHAR(255) DEFAULT NULL,
  `hotel_address` TEXT DEFAULT NULL,
  `hotel_image` TEXT DEFAULT NULL,
  `room_type` VARCHAR(100) DEFAULT NULL,
  `checkin_date` DATE DEFAULT NULL,
  `checkout_date` DATE DEFAULT NULL,
  `guests_count` INT DEFAULT 1,
  `rooms_count` INT DEFAULT 1,
  `primary_guest_name` VARCHAR(100) DEFAULT NULL,
  `guest_email` VARCHAR(100) DEFAULT NULL,
  `guest_phone` VARCHAR(20) DEFAULT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `payment_id` VARCHAR(100) DEFAULT NULL,
  `order_id` VARCHAR(100) DEFAULT NULL,
  `payment_status` VARCHAR(20) DEFAULT 'Pending',
  `booking_status` VARCHAR(20) DEFAULT 'Confirmed',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `enquiries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `message` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `email_settings` (
  `id` INT PRIMARY KEY DEFAULT 1,
  `smtp_host` VARCHAR(100) DEFAULT 'smtp.gmail.com',
  `smtp_port` INT DEFAULT 587,
  `smtp_user` VARCHAR(100) DEFAULT '',
  `smtp_pass` VARCHAR(255) DEFAULT '',
  `smtp_crypto` VARCHAR(10) DEFAULT 'tls',
  `from_email` VARCHAR(100) DEFAULT 'noreply@voyogo.com',
  `from_name` VARCHAR(100) DEFAULT 'Voyogo Travels',
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `razorpay_settings` (
  `id` INT PRIMARY KEY DEFAULT 1,
  `razorpay_key_id` VARCHAR(255) DEFAULT 'rzp_test_TlI3NkfGJYg33P',
  `razorpay_key_secret` VARCHAR(255) DEFAULT 'AXq2YdEmH8spM551Bo81621z',
  `merchant_name` VARCHAR(100) DEFAULT 'Voyogo Travels Hub',
  `theme_color` VARCHAR(20) DEFAULT '#1e40af',
  `currency` VARCHAR(10) DEFAULT 'INR',
  `environment` VARCHAR(20) DEFAULT 'test',
  `is_enabled` TINYINT(1) DEFAULT 1,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `flight_api_settings` (
  `id` INT PRIMARY KEY DEFAULT 1,
  `environment` VARCHAR(20) DEFAULT 'live',
  `live_client_id` VARCHAR(100) DEFAULT 'APISKYPLANETN',
  `live_password` VARCHAR(255) DEFAULT 'SUB@908#54961',
  `live_merchant_id` VARCHAR(50) DEFAULT '200',
  `live_api_key` VARCHAR(255) DEFAULT 'kXAY9yHARK',
  `live_browser_key` VARCHAR(255) DEFAULT '069ab7973ac12116ccc1802546ad52bf',
  `live_agent_code` VARCHAR(50) DEFAULT ' ',
  `live_utils_url` VARCHAR(255) DEFAULT 'https://apiutilsagents.akbartravelsonline.com',
  `live_flight_url` VARCHAR(255) DEFAULT 'https://apiagents.akbartravelsonline.com',
  `sandbox_client_id` VARCHAR(100) DEFAULT 'bitest',
  `sandbox_password` VARCHAR(255) DEFAULT 'staging@1',
  `sandbox_merchant_id` VARCHAR(50) DEFAULT '300',
  `sandbox_api_key` VARCHAR(255) DEFAULT 'kXAY9yHARK',
  `sandbox_browser_key` VARCHAR(255) DEFAULT 'ef20-925c-4489-bfeb-236c8b406f7e',
  `sandbox_agent_code` VARCHAR(50) DEFAULT ' ',
  `sandbox_utils_url` VARCHAR(255) DEFAULT 'https://b2bapiutils.benzyinfotech.com',
  `sandbox_flight_url` VARCHAR(255) DEFAULT 'https://b2bapiflights.benzyinfotech.com',
  `channel_id` VARCHAR(100) DEFAULT 'b2bIndiaDeals',
  `is_enabled` TINYINT(1) DEFAULT 1,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `flight_api_settings` (`id`, `environment`, `live_client_id`, `live_password`, `live_merchant_id`, `live_api_key`, `live_browser_key`, `live_agent_code`, `live_utils_url`, `live_flight_url`, `sandbox_client_id`, `sandbox_password`, `sandbox_merchant_id`, `sandbox_api_key`, `sandbox_browser_key`, `sandbox_agent_code`, `sandbox_utils_url`, `sandbox_flight_url`, `channel_id`, `is_enabled`)
VALUES (1, 'live', 'APISKYPLANETN', 'SUB@908#54961', '200', 'kXAY9yHARK', '069ab7973ac12116ccc1802546ad52bf', ' ', 'https://apiutilsagents.akbartravelsonline.com', 'https://apiagents.akbartravelsonline.com', 'bitest', 'staging@1', '300', 'kXAY9yHARK', 'ef20-925c-4489-bfeb-236c8b406f7e', ' ', 'https://b2bapiutils.benzyinfotech.com', 'https://b2bapiflights.benzyinfotech.com', 'b2bIndiaDeals', 1);

CREATE TABLE IF NOT EXISTS `hotel_api_settings` (
  `id` INT PRIMARY KEY DEFAULT 1,
  `environment` VARCHAR(20) DEFAULT 'live',
  `live_client_id` VARCHAR(100) DEFAULT 'APISKYPLANETN',
  `live_password` VARCHAR(255) DEFAULT 'SUB@908#54961',
  `live_merchant_id` VARCHAR(50) DEFAULT '200',
  `live_api_key` VARCHAR(255) DEFAULT 'kXAY9yHARK',
  `live_browser_key` VARCHAR(255) DEFAULT '069ab7973ac12116ccc1802546ad52bf',
  `live_agent_code` VARCHAR(50) DEFAULT ' ',
  `live_utils_url` VARCHAR(255) DEFAULT 'https://apiutilsagents.akbartravelsonline.com',
  `live_hotel_url` VARCHAR(255) DEFAULT 'https://travelportal.akbartravels.com',
  `live_itinerary_url` VARCHAR(255) DEFAULT 'https://apihotelsagents.akbartravelsonline.com',
  `live_booking_url` VARCHAR(255) DEFAULT 'https://apiagents.akbartravelsonline.com',
  `live_segment_id` VARCHAR(100) DEFAULT 'NewRevamp',
  `sandbox_client_id` VARCHAR(100) DEFAULT 'bitest',
  `sandbox_password` VARCHAR(255) DEFAULT 'staging@1',
  `sandbox_merchant_id` VARCHAR(50) DEFAULT '300',
  `sandbox_api_key` VARCHAR(255) DEFAULT 'kXAY9yHARK',
  `sandbox_browser_key` VARCHAR(255) DEFAULT 'caecd3cd30225512c1811070dce615c1',
  `sandbox_agent_code` VARCHAR(50) DEFAULT ' ',
  `sandbox_utils_url` VARCHAR(255) DEFAULT 'https://b2bapiutils.benzyinfotech.com',
  `sandbox_hotel_url` VARCHAR(255) DEFAULT 'https://travelportalapi.benzyinfotech.com',
  `sandbox_itinerary_url` VARCHAR(255) DEFAULT 'https://b2bapihotels.benzyinfotech.com',
  `sandbox_booking_url` VARCHAR(255) DEFAULT 'https://b2bapiflights.benzyinfotech.com',
  `sandbox_segment_id` VARCHAR(100) DEFAULT 'NewRevamp',
  `company_id` VARCHAR(50) DEFAULT '1',
  `gst_percentage` DECIMAL(5,2) DEFAULT '0.00',
  `tds_percentage` DECIMAL(5,2) DEFAULT '0.00',
  `channel_id` VARCHAR(100) DEFAULT 'b2bIndiaDeals',
  `is_enabled` TINYINT(1) DEFAULT 1,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `hotel_api_settings` (`id`, `environment`, `live_client_id`, `live_password`, `live_merchant_id`, `live_api_key`, `live_browser_key`, `live_agent_code`, `live_utils_url`, `live_hotel_url`, `live_itinerary_url`, `live_booking_url`, `live_segment_id`, `sandbox_client_id`, `sandbox_password`, `sandbox_merchant_id`, `sandbox_api_key`, `sandbox_browser_key`, `sandbox_agent_code`, `sandbox_utils_url`, `sandbox_hotel_url`, `sandbox_itinerary_url`, `sandbox_booking_url`, `sandbox_segment_id`, `channel_id`, `is_enabled`)
VALUES (1, 'live', 'APISKYPLANETN', 'SUB@908#54961', '200', 'kXAY9yHARK', '069ab7973ac12116ccc1802546ad52bf', ' ', 'https://apiutilsagents.akbartravelsonline.com', 'https://travelportal.akbartravels.com', 'https://apihotelsagents.akbartravelsonline.com', 'https://apiagents.akbartravelsonline.com', 'NewRevamp', 'bitest', 'staging@1', '300', 'kXAY9yHARK', 'caecd3cd30225512c1811070dce615c1', ' ', 'https://b2bapiutils.benzyinfotech.com', 'https://travelportalapi.benzyinfotech.com', 'https://b2bapihotels.benzyinfotech.com', 'https://b2bapiflights.benzyinfotech.com', 'NewRevamp', 'b2bIndiaDeals', 1);

CREATE TABLE IF NOT EXISTS `hotel_bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `booking_reference` VARCHAR(100) NOT NULL,
  `booking_ref` VARCHAR(100) DEFAULT NULL,
  `supplier_reference` VARCHAR(100) DEFAULT NULL,
  `transaction_id` VARCHAR(100) DEFAULT NULL,
  `tui` VARCHAR(255) DEFAULT NULL,
  `voucher_number` VARCHAR(100) DEFAULT NULL,
  `hotel_id` VARCHAR(100) NOT NULL,
  `hotel_name` VARCHAR(255) NOT NULL,
  `hotel_address` TEXT DEFAULT NULL,
  `hotel_image` TEXT DEFAULT NULL,
  `star_rating` INT DEFAULT 3,
  `room_type` VARCHAR(255) NOT NULL,
  `board_type` VARCHAR(255) DEFAULT NULL,
  `destination_city` VARCHAR(100) NOT NULL,
  `checkin_date` DATE NOT NULL,
  `checkout_date` DATE NOT NULL,
  `nights_count` INT DEFAULT 1,
  `rooms_count` INT DEFAULT 1,
  `adults_count` INT DEFAULT 2,
  `children_count` INT DEFAULT 0,
  `guests_count` INT DEFAULT 2,
  `lead_guest_title` VARCHAR(10) DEFAULT 'Mr',
  `lead_guest_name` VARCHAR(150) NOT NULL,
  `primary_guest_name` VARCHAR(150) DEFAULT NULL,
  `lead_guest_email` VARCHAR(150) NOT NULL,
  `guest_email` VARCHAR(150) DEFAULT NULL,
  `lead_guest_phone` VARCHAR(30) NOT NULL,
  `guest_phone` VARCHAR(30) DEFAULT NULL,
  `guest_details_json` LONGTEXT DEFAULT NULL,
  `special_requests` TEXT DEFAULT NULL,
  `total_amount` DECIMAL(10,2) DEFAULT '0.00',
  `tax_amount` DECIMAL(10,2) DEFAULT '0.00',
  `currency` VARCHAR(10) DEFAULT 'INR',
  `payment_id` VARCHAR(100) DEFAULT NULL,
  `payment_status` VARCHAR(50) DEFAULT 'paid',
  `booking_status` VARCHAR(50) DEFAULT 'confirmed',
  `booking_status_code` VARCHAR(10) DEFAULT 'B0',
  `cancellation_id` VARCHAR(100) DEFAULT NULL,
  `cancellation_remarks` TEXT DEFAULT NULL,
  `cancelled_at` DATETIME DEFAULT NULL,
  `cancellation_policy` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_hotel_booking_ref` (`booking_reference`),
  INDEX `idx_hotel_status` (`booking_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `api_logs` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `service_type` VARCHAR(50) NOT NULL,
  `action_name` VARCHAR(100) NOT NULL,
  `endpoint_url` TEXT NOT NULL,
  `request_method` VARCHAR(10) NOT NULL DEFAULT 'POST',
  `request_payload` LONGTEXT DEFAULT NULL,
  `response_payload` LONGTEXT DEFAULT NULL,
  `http_code` INT DEFAULT 200,
  `execution_time_ms` INT DEFAULT 0,
  `error_message` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(50) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_service_type` (`service_type`),
  INDEX `idx_action_name` (`action_name`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default Admin User (Password: admin123)
INSERT INTO `admin_users` (`username`, `password`, `email`, `role`)
SELECT 'admin', '$2y$10$cyNdwHuPyQQEtWob3FftDuNfhwqmMkmh5Li4i.bn2CfkgU0nLHEuO', 'admin@voyogo.com', 'superadmin'
FROM DUAL WHERE NOT EXISTS (SELECT * FROM `admin_users` WHERE `username` = 'admin');

-- Default Leads Manager User (Password: Leads@123*)
INSERT INTO `admin_users` (`username`, `password`, `email`, `role`)
SELECT 'leads', '$2y$10$w09dsm2Uj1yV3o7eZ.l1GuvlR1Qv79qj0U48uB1U66nE5t8l0309O', 'leads@voyogo.com', 'leads_manager'
FROM DUAL WHERE NOT EXISTS (SELECT * FROM `admin_users` WHERE `username` = 'leads');

-- Default Email Settings row
INSERT INTO `email_settings` (`id`, `smtp_host`, `smtp_port`, `smtp_user`, `smtp_pass`, `smtp_crypto`, `from_email`, `from_name`)
SELECT 1, 'smtp.gmail.com', 587, '', '', 'tls', 'noreply@voyogo.com', 'Voyogo Travels'
FROM DUAL WHERE NOT EXISTS (SELECT * FROM `email_settings` WHERE `id` = 1);

-- Default Razorpay Settings row
INSERT INTO `razorpay_settings` (`id`, `razorpay_key_id`, `razorpay_key_secret`, `merchant_name`, `theme_color`, `currency`, `environment`, `is_enabled`)
SELECT 1, 'rzp_test_TTVGSNKy0V1o7B', 'na1MTEQwpH6CFfHOVghZn2GO', 'Voyogo Travels', '#0d3470', 'INR', 'test', 1
FROM DUAL WHERE NOT EXISTS (SELECT * FROM `razorpay_settings` WHERE `id` = 1);

-- =====================================================
-- Franchise Module Schema (B2B Admin, Stores & Float)
-- =====================================================

CREATE TABLE IF NOT EXISTS `franchise_admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `franchise_stores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `agent_code` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `store_name` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `gst_number` varchar(30) DEFAULT NULL,
  `wallet_balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `agent_code` (`agent_code`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `franchise_wallet_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `store_id` int(11) NOT NULL,
  `transaction_type` enum('credit','debit') NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `previous_balance` decimal(12,2) NOT NULL,
  `new_balance` decimal(12,2) NOT NULL,
  `reference_type` varchar(50) NOT NULL,
  `reference_id` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_by` varchar(100) DEFAULT 'system',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_store_id` (`store_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `franchise_flight_bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `store_id` int(11) NOT NULL,
  `booking_ref` varchar(50) NOT NULL,
  `booking_type` varchar(20) DEFAULT 'regular',
  `pnr` varchar(50) DEFAULT NULL,
  `benzy_transaction_id` varchar(50) DEFAULT NULL,
  `benzy_tui` text DEFAULT NULL,
  `airline_name` varchar(100) DEFAULT NULL,
  `flight_number` varchar(50) DEFAULT NULL,
  `origin` varchar(10) NOT NULL,
  `destination` varchar(10) NOT NULL,
  `departure_datetime` datetime DEFAULT NULL,
  `hold_expires_at` datetime DEFAULT NULL,
  `hold_duration_minutes` int(11) DEFAULT 0,
  `passenger_details` longtext DEFAULT NULL,
  `base_fare` decimal(10,2) DEFAULT 0.00,
  `taxes` decimal(10,2) DEFAULT 0.00,
  `advance_amount` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `wallet_deducted` decimal(10,2) NOT NULL,
  `status` varchar(30) DEFAULT 'confirmed',
  `hold_confirmed_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_ref` (`booking_ref`),
  KEY `idx_fb_store_id` (`store_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `franchise_hotel_bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `store_id` int(11) NOT NULL,
  `booking_ref` varchar(50) NOT NULL,
  `hotel_id` varchar(50) DEFAULT NULL,
  `hotel_name` varchar(150) NOT NULL,
  `room_type` varchar(150) DEFAULT NULL,
  `checkin_date` date DEFAULT NULL,
  `checkout_date` date DEFAULT NULL,
  `primary_guest_name` varchar(100) NOT NULL,
  `guest_phone` varchar(20) DEFAULT NULL,
  `guest_email` varchar(100) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `wallet_deducted` decimal(10,2) NOT NULL,
  `status` varchar(30) DEFAULT 'confirmed',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_ref` (`booking_ref`),
  KEY `idx_hb_store_id` (`store_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `franchise_group_tours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `s_no` varchar(50) DEFAULT NULL,
  `tour_date` varchar(100) DEFAULT NULL,
  `tour_code` varchar(100) DEFAULT NULL,
  `country_name` varchar(255) DEFAULT NULL,
  `tour_amount` varchar(100) DEFAULT NULL,
  `confirmed` varchar(100) DEFAULT NULL,
  `grp_tkn` varchar(50) DEFAULT NULL,
  `need` varchar(50) DEFAULT NULL,
  `reminder_45` varchar(100) DEFAULT NULL,
  `reminder_30` varchar(100) DEFAULT NULL,
  `ticket_status` varchar(100) DEFAULT NULL,
  `visa_status` varchar(255) DEFAULT NULL,
  `handling_person` varchar(150) DEFAULT NULL,
  `travel_bag` varchar(150) DEFAULT NULL,
  `tour_manager` varchar(150) DEFAULT NULL,
  `month_group` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tour_code_idx` (`tour_code`),
  KEY `month_group_idx` (`month_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `franchise_enquiries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_name` varchar(191) NOT NULL,
  `mobile_number` varchar(50) NOT NULL,
  `email` varchar(191) DEFAULT NULL,
  `otp` varchar(20) DEFAULT NULL,
  `city` varchar(191) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `preferred_location` varchar(255) DEFAULT NULL,
  `own_business` varchar(50) DEFAULT 'No',
  `current_profession` varchar(191) DEFAULT NULL,
  `start_timeline` varchar(100) DEFAULT NULL,
  `previous_franchise` varchar(50) DEFAULT 'No',
  `association_member` varchar(50) DEFAULT 'No',
  `associations` text DEFAULT NULL,
  `hear_about_us` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'New',
  `admin_notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Default Franchise Admin: franchiseadmin / Admin@123*
INSERT INTO `franchise_admins` (`id`, `username`, `password`, `name`, `email`, `phone`, `status`, `created_at`, `updated_at`)
SELECT 1, 'franchiseadmin', '$2y$10$oe/Ylru3/s9Hvb8qGXDHQe8dMHlDAGrpEOKgK01BT8OWFAfBRjWV2', 'Franchise Master Admin', 'franchise@voyogo.com', '9876543210', 'active', NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT * FROM `franchise_admins` WHERE `username` = 'franchiseadmin');

-- =====================================================
-- Customer Users Schema (Firebase Phone OTP Authentication)
-- =====================================================

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `phone` VARCHAR(20) NOT NULL UNIQUE,
  `first_name` VARCHAR(100) DEFAULT NULL,
  `last_name` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `firebase_uid` VARCHAR(128) DEFAULT NULL,
  `status` ENUM('active','inactive') DEFAULT 'active',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_users_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Dedicated Leads & Service Enquiry Tables
-- =====================================================

CREATE TABLE IF NOT EXISTS `visa_enquiries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `user_location` VARCHAR(150) DEFAULT NULL,
  `destination_country` VARCHAR(150) NOT NULL,
  `purpose_of_travel` VARCHAR(100) DEFAULT 'Tourist',
  `travel_date` VARCHAR(50) DEFAULT NULL,
  `passengers` VARCHAR(50) DEFAULT '1 Traveler',
  `has_passport` VARCHAR(10) DEFAULT 'Yes',
  `passport_number` VARCHAR(50) DEFAULT NULL,
  `source_form` VARCHAR(100) DEFAULT 'Website Form',
  `status` ENUM('New', 'Contacted', 'Documents Received', 'Processed', 'Closed') DEFAULT 'New',
  `notes` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_visa_phone` (`phone`),
  INDEX `idx_visa_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `cab_enquiries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `trip_type` VARCHAR(50) DEFAULT 'One Way',
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `pickup_location` VARCHAR(255) NOT NULL,
  `drop_location` VARCHAR(255) DEFAULT NULL,
  `travel_date` VARCHAR(50) DEFAULT NULL,
  `pickup_time` VARCHAR(50) DEFAULT NULL,
  `return_date` VARCHAR(50) DEFAULT NULL,
  `return_time` VARCHAR(50) DEFAULT NULL,
  `passengers` VARCHAR(50) DEFAULT '1',
  `vehicle_type` VARCHAR(100) DEFAULT 'Sedan',
  `special_requirements` TEXT DEFAULT NULL,
  `status` ENUM('New', 'Contacted', 'Assigned', 'Completed', 'Cancelled') DEFAULT 'New',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_cab_phone` (`phone`),
  INDEX `idx_cab_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `holiday_enquiries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `user_location` VARCHAR(150) DEFAULT NULL,
  `destination` VARCHAR(150) NOT NULL,
  `travel_date` VARCHAR(50) DEFAULT NULL,
  `people_count` VARCHAR(50) DEFAULT '2 People (Couple)',
  `package_name` VARCHAR(255) DEFAULT NULL,
  `budget_range` VARCHAR(100) DEFAULT NULL,
  `special_requests` TEXT DEFAULT NULL,
  `status` ENUM('New', 'Quote Sent', 'Follow-up', 'Booked', 'Lost') DEFAULT 'New',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_holiday_phone` (`phone`),
  INDEX `idx_holiday_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `forex_enquiries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_type` VARCHAR(50) DEFAULT 'Buy Forex',
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `location_city` VARCHAR(100) DEFAULT NULL,
  `purpose_of_visit` VARCHAR(100) DEFAULT 'Tourism / Holiday',
  `currency` VARCHAR(20) DEFAULT 'USD',
  `product` VARCHAR(100) DEFAULT 'Foreign Currency Notes',
  `amount_inr` DECIMAL(12,2) DEFAULT NULL,
  `status` ENUM('New', 'Rate Confirmed', 'Payment Pending', 'Delivered', 'Cancelled') DEFAULT 'New',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_forex_phone` (`phone`),
  INDEX `idx_forex_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `cruise_enquiries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `user_location` VARCHAR(150) DEFAULT NULL,
  `destination` VARCHAR(150) NOT NULL,
  `travel_date` VARCHAR(50) DEFAULT NULL,
  `travelers` VARCHAR(50) DEFAULT '2 Travelers',
  `budget_per_person` VARCHAR(100) DEFAULT NULL,
  `cabin_type` VARCHAR(100) DEFAULT 'Interior Cabin',
  `cruise_line` VARCHAR(150) DEFAULT NULL,
  `special_notes` TEXT DEFAULT NULL,
  `status` ENUM('New', 'Cabin Held', 'Booked', 'Closed') DEFAULT 'New',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_cruise_phone` (`phone`),
  INDEX `idx_cruise_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Exclusive Deals Schema (Dynamic Admin Promotions)
-- =====================================================
CREATE TABLE IF NOT EXISTS `exclusive_deals` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `category` ENUM('HOT DEALS', 'FLIGHT', 'HOTEL', 'HOLIDAYS', 'VISA') NOT NULL DEFAULT 'HOT DEALS',
  `title` VARCHAR(255) NOT NULL,
  `subtitle` VARCHAR(255) DEFAULT NULL,
  `promo_code` VARCHAR(50) DEFAULT NULL,
  `discount_text` VARCHAR(100) DEFAULT NULL,
  `image_url` TEXT NOT NULL,
  `link_url` VARCHAR(255) DEFAULT '#',
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_category_status` (`category`, `status`),
  KEY `idx_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;





CREATE TABLE IF NOT EXISTS `holiday_packages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `route` varchar(255) NOT NULL,
  `price` varchar(100) NOT NULL,
  `image` varchar(500) NOT NULL,
  `category` varchar(100) DEFAULT 'International',
  `overview` text DEFAULT NULL,
  `highlights` text DEFAULT NULL,
  `itinerary` longtext DEFAULT NULL,
  `inclusions` text DEFAULT NULL,
  `exclusions` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `departure_date` varchar(100) DEFAULT '15 May 2026',
  `tax_note` varchar(150) DEFAULT 'Includes GST 5% & TCS 2%',
  `payment_policy` text DEFAULT NULL,
  `cancellation_policy` text DEFAULT NULL,
  `faqs` longtext DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT IGNORE INTO `holiday_packages` (`id`, `title`, `slug`, `duration`, `route`, `price`, `image`, `category`, `overview`, `highlights`, `itinerary`, `inclusions`, `exclusions`, `status`, `sort_order`, `created_at`, `updated_at`, `departure_date`, `tax_note`, `payment_policy`, `cancellation_policy`, `faqs`) VALUES
(1, 'Bali Tropical Escape', 'bali-tropical-escape', '5D & 4N', 'Kuta (3) → Ubud (2)', '₹74,000/-', 'assets/images/voyogo bali.png', 'International', 'Experience the magic of Bali with pristine beaches, lush rice terraces, ancient temples, and vibrant cultural performances across Kuta and Ubud.', 'Uluwatu Temple & Kecak Fire Dance\nUbud Monkey Forest & Tegalalang Rice Terraces\nNusa Penida Island Day Tour\nTanah Lot Sunset Experience', '[{\"day\":\"Day 1\",\"title\":\"Arrival in Bali & Transfer to Kuta\",\"description\":\"Arrive at Ngurah Rai International Airport, meet our representative, and transfer to your Kuta hotel. Evening at leisure.\"},{\"day\":\"Day 2\",\"title\":\"Nusa Penida Island Tour\",\"description\":\"Full-day speedboat excursion to Nusa Penida visiting Kelingking Beach, Angel Billabong, and Broken Beach.\"},{\"day\":\"Day 3\",\"title\":\"Uluwatu Temple & Kecak Dance\",\"description\":\"Morning water sports at Tanjung Benoa, followed by sunset at Uluwatu Cliff Temple and traditional Kecak Fire Dance.\"},{\"day\":\"Day 4\",\"title\":\"Transfer to Ubud & Sightseeing\",\"description\":\"Check out from Kuta and head to Ubud. Visit Tegalalang Rice Terraces, Bali Swing, and Ubud Art Market.\"},{\"day\":\"Day 5\",\"title\":\"Departure\",\"description\":\"Enjoy breakfast at the hotel and transfer to the airport for your return flight.\"}]', '4 Nights accommodation in 4-star hotels\nDaily breakfast\nAirport transfers & sightseeing in private AC vehicle\nEnglish-speaking driver/guide', 'International airfare\nVisa on arrival fees\nPersonal expenses & tips\nTravel insurance', 1, 1, '2026-12-05 07:51:52', '2026-12-05 07:51:52', '15 May 2026', 'Includes GST 5% & TCS 2%', NULL, NULL, NULL),
(2, 'China Imperial & Wonders', 'china-imperial-wonders', '8D & 7N', 'Beijing (4) → Shanghai (4)', '₹2,05,000/-', 'assets/images/voyogo china.png', 'International', 'Discover the ancient wonders of Beijing and the futuristic skyline of Shanghai on this curated 8-day China tour.', 'Great Wall of China (Mutianyu)\nForbidden City & Tiananmen Square\nBullet Train from Beijing to Shanghai\nThe Bund & Yu Garden', '[{\"day\":\"Day 1\",\"title\":\"Arrival in Beijing\",\"description\":\"Arrive in Beijing and transfer to your hotel.\"},{\"day\":\"Day 2\",\"title\":\"Tiananmen Square & Forbidden City\",\"description\":\"Explore imperial history at the Forbidden City and Temple of Heaven.\"},{\"day\":\"Day 3\",\"title\":\"Great Wall of China\",\"description\":\"Full-day excursion to the Great Wall with cable car ride.\"},{\"day\":\"Day 4\",\"title\":\"Summer Palace\",\"description\":\"Visit the Summer Palace and Olympic Park.\"},{\"day\":\"Day 5\",\"title\":\"Bullet Train to Shanghai\",\"description\":\"Board high-speed train to Shanghai and evening walk at The Bund.\"},{\"day\":\"Day 6\",\"title\":\"Shanghai City Tour\",\"description\":\"Visit Yu Garden, Jade Buddha Temple, and Nanjing Road.\"},{\"day\":\"Day 7\",\"title\":\"Zhujiajiao Water Town\",\"description\":\"Half-day tour to the ancient water town and Huangpu River cruise.\"},{\"day\":\"Day 8\",\"title\":\"Departure\",\"description\":\"Transfer to Shanghai Pudong Airport for your flight home.\"}]', '7 Nights 4-star hotel stay\nDaily breakfast & selected meals\nHigh-speed bullet train ticket\nAll sightseeing & transfers', 'International flights\nChina Visa fees\nPersonal expenses', 1, 2, '2026-12-05 07:51:52', '2026-12-05 07:51:52', '15 May 2026', 'Includes GST 5% & TCS 2%', NULL, NULL, NULL),
(7, 'Japan Cherry Blossom Wonders', 'japan-cherry-blossom-wonders', '8D & 7N', 'Tokyo (4) → Osaka (3)', '₹2,50,000/-', 'assets/images/voyogo japan.png', 'International', 'Experience Japan’s timeless blend of tradition and modernity from Tokyo’s neon streets to Kyoto’s shrines and Osaka’s food culture.', 'Mt. Fuji & Lake Ashi\nShinkansen Bullet Train\nKyoto Golden Pavilion & Fushimi Inari\nTokyo Asakusa & Shibuya', '[{\"day\":\"Day 1\",\"title\":\"Arrival in Tokyo\",\"description\":\"Arrive at Narita\\/Haneda and transfer to hotel.\"},{\"day\":\"Day 2\",\"title\":\"Tokyo City Tour\",\"description\":\"Asakusa Senso-ji Temple, Tokyo Skytree, and Shibuya Crossing.\"},{\"day\":\"Day 3\",\"title\":\"Mt. Fuji & Hakone\",\"description\":\"Full-day tour to Mt. Fuji 5th Station and Lake Ashi cruise.\"},{\"day\":\"Day 4\",\"title\":\"Tokyo Leisure\",\"description\":\"Free day for Akihabara or DisneySea.\"},{\"day\":\"Day 5\",\"title\":\"Bullet Train to Osaka\",\"description\":\"Ride Shinkansen to Osaka and visit Dotonbori.\"},{\"day\":\"Day 6\",\"title\":\"Kyoto Day Trip\",\"description\":\"Kinkaku-ji, Arashiyama Bamboo Grove, and Fushimi Inari.\"},{\"day\":\"Day 7\",\"title\":\"Nara & Osaka Castle\",\"description\":\"Visit Nara Deer Park and Osaka Castle.\"},{\"day\":\"Day 8\",\"title\":\"Departure\",\"description\":\"Transfer to Kansai Airport.\"}]', '7 Nights 4-star hotels\nDaily breakfast\nShinkansen ticket\nGuided sightseeing', 'International airfare\nJapan Visa\nPersonal expenses', 1, 7, '2026-12-05 07:51:52', '2026-12-05 07:51:52', '15 May 2026', 'Includes GST 5% & TCS 2%', NULL, NULL, NULL),
(8, 'Meghalaya Explorer', 'meghalaya-explorer', '5D & 4N', 'Shillong (2) → Cherrapunji (2)', '₹25,000/-', 'assets/images/voyogo meghalaya.png', 'Domestic', 'Explore the Abode of Clouds with living root bridges, crystal-clear Umngot River in Dawki, and misty waterfalls in Cherrapunji.', 'Dawki Crystal Clear River\nMawlynnong Cleanest Village\nDouble Decker Living Root Bridge\nNohkalikai Falls', '[{\"day\":\"Day 1\",\"title\":\"Guwahati to Shillong\",\"description\":\"Arrive in Guwahati, visit Umiam Lake en route to Shillong.\"},{\"day\":\"Day 2\",\"title\":\"Dawki & Mawlynnong\",\"description\":\"Day trip to Asia\\u2019s cleanest village and Dawki boating.\"},{\"day\":\"Day 3\",\"title\":\"Shillong to Cherrapunji\",\"description\":\"Visit Elephant Falls, Mawsmai Cave, and Nohkalikai Falls.\"},{\"day\":\"Day 4\",\"title\":\"Living Root Bridge Trek\",\"description\":\"Trek to Nongriat Double Decker Living Root Bridge.\"},{\"day\":\"Day 5\",\"title\":\"Departure\",\"description\":\"Transfer to Guwahati Airport.\"}]', '4 Nights hotel stay\nDaily breakfast\nPrivate SUV/Sedan for all transfers', 'Flights/Train tickets\nEntry fees & boating charges\nPersonal expenses', 1, 8, '2026-12-05 07:51:52', '2026-12-05 07:51:52', '15 May 2026', 'Includes GST 5% & TCS 2%', NULL, NULL, NULL);

-- --------------------------------------------------------

UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'KIX221026' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CAI241026' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'IXB111126' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DAD181126' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'NRT181126' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINMH201126' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CAI231126' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINMH101226' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SXR101226' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CAI161226' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'JAI100127' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'IXZ110127' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'IXC110127' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'AUH120127' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DAD130127' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINKUL140127' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'IXZ160127' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CAI170127' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'PRODMK190127' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'PAT050227' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DADSAI110227' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DEL150227' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'MNLBWN160227' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CAI170227' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'IXC180227' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CMB220227' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'IXZ130327' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'IXB150327' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CDG160327' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'AUH160327' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'KIX170327' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CAI200327' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'KIX200327' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DAD240327' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINKUL250327' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'PVG250327' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DADSAI070427' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DEL120427' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CMB190427' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CPH200427' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINKUL210427' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'NRT220427' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'NRT120527' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DAD120527' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'PVG200527' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'YVR200527' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINKUL200527' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINKUL200627' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DADSAI210627' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CMB120727' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINKUL220727' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CMB130827' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'NBO130827' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINKUL190827' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DADSAI210827' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'NBO100927' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CPH140927' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'NRT160927' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'IXB180927' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINKUL230927' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CDG100426' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DME220426' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'JFK110626' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINKUL210626' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'PRODMK120726' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DAD150726' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINKUL180726' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINMH130826' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SGN200826' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DPS230826' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'NBO160926' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'NRT170926' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CDG200926' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CPH210926' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DAD230926' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINKUL240926' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SGN101026' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DPS181026' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CDG181026' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'KIX221026' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINKUL231026' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CAI241026' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'PRODMK140926' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'HKG130126' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'DAD191125' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SINMH211125' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'SYD260426' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'JFK030926' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'TST110926' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'PVG160926' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'PVG170726' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'PVG211126' AND (`pdf_url` IS NULL OR `pdf_url` = '');
UPDATE `franchise_group_tours` SET `pdf_url` = 'https://drive.google.com/file/d/1sp_wPCV92vJFo9Zx9_vmURYdqpv7xaeS/view?usp=sharing' WHERE `tour_code` = 'CPT170426' AND (`pdf_url` IS NULL OR `pdf_url` = '');
