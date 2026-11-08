-- Empty schema. Contains no organization data, users, passwords or documents.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` enum('admin','editor','observer') NOT NULL,
  `failed_attempts` int DEFAULT '0',
  `locked_until` datetime DEFAULT NULL,
  `session_token` varchar(64) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `statuses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `color` varchar(20) NOT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `responsibles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `position` varchar(255) DEFAULT NULL,
  `contact_info` text,
  `status` enum('active','inactive') DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `counterparties` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `contact_info` text,
  `inn` varchar(16) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `login_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `login_time` datetime NOT NULL,
  `success` tinyint(1) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `login_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `audit_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `table_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `record_id` int DEFAULT NULL,
  `old_values` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `new_values` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_action` (`action`),
  KEY `idx_table_name` (`table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `calendar_tasks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `task_date` date NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_date` (`user_id`,`task_date`),
  CONSTRAINT `calendar_tasks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `record_locks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `journal` varchar(20) NOT NULL,
  `record_id` int NOT NULL,
  `user_id` int NOT NULL,
  `lock_time` datetime NOT NULL,
  `lock_expires` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_lock` (`journal`,`record_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `record_locks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `saved_filters` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `journal` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `criteria` text,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `saved_filters_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `attachments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `journal` varchar(20) NOT NULL,
  `record_id` int NOT NULL,
  `group_id` int DEFAULT NULL,
  `orig_name` varchar(255) NOT NULL,
  `stored_name` varchar(255) NOT NULL,
  `version` int NOT NULL,
  `uploaded_by` int DEFAULT NULL,
  `uploaded_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `uploaded_by` (`uploaded_by`),
  KEY `idx_record` (`journal`,`record_id`),
  KEY `idx_group` (`group_id`),
  CONSTRAINT `attachments_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `appeals` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` varchar(50) NOT NULL,
  `year` year NOT NULL,
  `reg_date` date NOT NULL,
  `applicant_info` text NOT NULL,
  `content` text NOT NULL,
  `resolution` text,
  `execution_note` text,
  `status_id` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_reg_no_year` (`reg_no`,`year`),
  KEY `status_id` (`status_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_appeals` (`applicant_info`,`content`,`resolution`,`execution_note`),
  CONSTRAINT `appeals_ibfk_1` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `appeals_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `appeals_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `incoming` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` int NOT NULL,
  `year` year NOT NULL,
  `reg_date` date NOT NULL,
  `counterparty_id` int NOT NULL,
  `ext_number` varchar(100) DEFAULT '',
  `ext_date` date DEFAULT NULL,
  `content` text NOT NULL,
  `responsible_id` int DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `execution_note` text,
  `status_id` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `counterparty_id` (`counterparty_id`),
  KEY `responsible_id` (`responsible_id`),
  KEY `status_id` (`status_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_incoming` (`content`,`execution_note`),
  CONSTRAINT `incoming_ibfk_1` FOREIGN KEY (`counterparty_id`) REFERENCES `counterparties` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `incoming_ibfk_2` FOREIGN KEY (`responsible_id`) REFERENCES `responsibles` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `incoming_ibfk_3` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `incoming_ibfk_4` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `incoming_ibfk_5` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `incoming_dtszn` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` int NOT NULL,
  `year` year NOT NULL,
  `reg_date` date NOT NULL,
  `counterparty_id` int NOT NULL,
  `ext_number` varchar(100) DEFAULT '',
  `ext_date` date DEFAULT NULL,
  `content` text NOT NULL,
  `responsible_id` int DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `execution_note` text,
  `status_id` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `counterparty_id` (`counterparty_id`),
  KEY `responsible_id` (`responsible_id`),
  KEY `status_id` (`status_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_incoming_dtszn` (`content`,`execution_note`),
  CONSTRAINT `incoming_dtszn_ibfk_1` FOREIGN KEY (`counterparty_id`) REFERENCES `counterparties` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `incoming_dtszn_ibfk_2` FOREIGN KEY (`responsible_id`) REFERENCES `responsibles` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `incoming_dtszn_ibfk_3` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `incoming_dtszn_ibfk_4` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `incoming_dtszn_ibfk_5` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `internal_docs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` int NOT NULL,
  `year` year NOT NULL,
  `reg_date` date NOT NULL,
  `content` text NOT NULL,
  `responsible_id` int DEFAULT NULL,
  `status_id` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `responsible_id` (`responsible_id`),
  KEY `status_id` (`status_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_internal` (`content`),
  CONSTRAINT `internal_docs_ibfk_1` FOREIGN KEY (`responsible_id`) REFERENCES `responsibles` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `internal_docs_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `internal_docs_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `internal_docs_ibfk_4` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `outgoing` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` int NOT NULL,
  `year` year NOT NULL,
  `reg_date` date NOT NULL,
  `counterparty_id` int NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `counterparty_id` (`counterparty_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_outgoing` (`content`),
  CONSTRAINT `outgoing_ibfk_1` FOREIGN KEY (`counterparty_id`) REFERENCES `counterparties` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `outgoing_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `outgoing_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `correspondence` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` int NOT NULL,
  `year` year NOT NULL,
  `reg_date` date NOT NULL,
  `counterparty_id` int NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `counterparty_id` (`counterparty_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_correspondence` (`content`),
  CONSTRAINT `correspondence_ibfk_1` FOREIGN KEY (`counterparty_id`) REFERENCES `counterparties` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `correspondence_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `correspondence_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` int NOT NULL,
  `year` year NOT NULL,
  `order_date` date NOT NULL,
  `subject` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_orders` (`subject`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `appeals_archive` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` varchar(50) NOT NULL,
  `year` year NOT NULL,
  `reg_date` date NOT NULL,
  `applicant_info` text NOT NULL,
  `content` text NOT NULL,
  `resolution` text,
  `execution_note` text,
  `status_id` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_reg_no_year` (`reg_no`,`year`),
  KEY `status_id` (`status_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_appeals` (`applicant_info`,`content`,`resolution`,`execution_note`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `incoming_archive` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` int NOT NULL,
  `year` year NOT NULL,
  `reg_date` date NOT NULL,
  `counterparty_id` int NOT NULL,
  `ext_number` varchar(100) DEFAULT '',
  `ext_date` date DEFAULT NULL,
  `content` text NOT NULL,
  `responsible_id` int DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `execution_note` text,
  `status_id` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `counterparty_id` (`counterparty_id`),
  KEY `responsible_id` (`responsible_id`),
  KEY `status_id` (`status_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_incoming` (`content`,`execution_note`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `incoming_dtszn_archive` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` int NOT NULL,
  `year` year NOT NULL,
  `reg_date` date NOT NULL,
  `counterparty_id` int NOT NULL,
  `ext_number` varchar(100) DEFAULT '',
  `ext_date` date DEFAULT NULL,
  `content` text NOT NULL,
  `responsible_id` int DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `execution_note` text,
  `status_id` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `counterparty_id` (`counterparty_id`),
  KEY `responsible_id` (`responsible_id`),
  KEY `status_id` (`status_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_incoming_dtszn` (`content`,`execution_note`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `internal_docs_archive` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` int NOT NULL,
  `year` year NOT NULL,
  `reg_date` date NOT NULL,
  `content` text NOT NULL,
  `responsible_id` int DEFAULT NULL,
  `status_id` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `responsible_id` (`responsible_id`),
  KEY `status_id` (`status_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_internal` (`content`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `outgoing_archive` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` int NOT NULL,
  `year` year NOT NULL,
  `reg_date` date NOT NULL,
  `counterparty_id` int NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `counterparty_id` (`counterparty_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_outgoing` (`content`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `correspondence_archive` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` int NOT NULL,
  `year` year NOT NULL,
  `reg_date` date NOT NULL,
  `counterparty_id` int NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `counterparty_id` (`counterparty_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_correspondence` (`content`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `orders_archive` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_no` int NOT NULL,
  `year` year NOT NULL,
  `order_date` date NOT NULL,
  `subject` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `year` (`year`,`reg_no`),
  FULLTEXT KEY `ft_orders` (`subject`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

SET FOREIGN_KEY_CHECKS=1;
