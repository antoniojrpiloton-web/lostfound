-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               9.1.0 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for boracay_lf
DROP DATABASE IF EXISTS `boracay_lf`;
CREATE DATABASE IF NOT EXISTS `boracay_lf` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `boracay_lf`;

-- Dumping structure for table boracay_lf.audit_logs
DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `organization_id` bigint unsigned DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditable_type` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `auditable_id` bigint unsigned DEFAULT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  KEY `audit_logs_organization_id_created_at_index` (`organization_id`,`created_at`),
  KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`),
  KEY `audit_logs_action_created_at_index` (`action`,`created_at`),
  CONSTRAINT `audit_logs_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.audit_logs: ~98 rows (approximately)
DELETE FROM `audit_logs`;
INSERT INTO `audit_logs` (`id`, `user_id`, `organization_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `deleted_at`) VALUES
	(1, 1, NULL, 'auth.registered_via_google', 'App\\Models\\User', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 07:16:02', NULL),
	(2, 1, NULL, 'auth.login', 'App\\Models\\User', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 07:16:02', NULL),
	(3, 1, NULL, 'auth.logout', 'App\\Models\\User', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 07:16:23', NULL),
	(4, 2, NULL, 'auth.registered_via_google', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 07:16:32', NULL),
	(5, 2, NULL, 'auth.login', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 07:16:32', NULL),
	(6, 2, NULL, 'auth.logout', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 07:18:02', NULL),
	(7, 2, NULL, 'auth.login', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 07:19:03', NULL),
	(8, 2, NULL, 'user.identity_submitted', 'App\\Models\\User', 2, NULL, '{"identity_id_type": "Driver\'s License", "identity_id_number_last4": "4484", "identity_verification_status": "pending"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 07:24:28', NULL),
	(9, 2, NULL, 'user.identity_approved', 'App\\Models\\User', 2, '{"identity_verification_status": "pending"}', '{"identity_verification_status": "verified"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 07:25:22', NULL),
	(10, 2, NULL, 'masterdata.setting_updated', 'App\\Models\\SystemSetting', 5, '{"key": "matching.image_enabled", "value": {"value": false}}', '{"key": "matching.image_enabled", "value": {"value": true}}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 07:28:26', NULL),
	(11, 2, NULL, 'masterdata.setting_updated', 'App\\Models\\SystemSetting', 6, '{"key": "matching.visual_search_enabled", "value": {"value": false}}', '{"key": "matching.visual_search_enabled", "value": {"value": true}}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 07:28:29', NULL),
	(12, 2, NULL, 'masterdata.setting_updated', 'App\\Models\\SystemSetting', 22, '{"key": "notifications.email_enabled", "value": {"value": false}}', '{"key": "notifications.email_enabled", "value": {"value": true}}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 07:28:33', NULL),
	(13, 2, NULL, 'masterdata.setting_updated', 'App\\Models\\SystemSetting', 5, '{"key": "matching.image_enabled", "value": {"value": false}}', '{"key": "matching.image_enabled", "value": {"value": true}}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 08:00:02', NULL),
	(14, 2, NULL, 'masterdata.setting_updated', 'App\\Models\\SystemSetting', 6, '{"key": "matching.visual_search_enabled", "value": {"value": false}}', '{"key": "matching.visual_search_enabled", "value": {"value": true}}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 08:00:27', NULL),
	(15, 2, NULL, 'masterdata.setting_updated', 'App\\Models\\SystemSetting', 22, '{"key": "notifications.email_enabled", "value": {"value": false}}', '{"key": "notifications.email_enabled", "value": {"value": true}}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 08:00:32', NULL),
	(16, 2, NULL, 'masterdata.setting_updated', 'App\\Models\\SystemSetting', 23, '{"key": "translation.content_enabled", "value": {"value": true}}', '{"key": "translation.content_enabled", "value": {"value": false}}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 08:02:27', NULL),
	(17, 2, NULL, 'masterdata.setting_updated', 'App\\Models\\SystemSetting', 18, '{"key": "claims.require_verified_user", "value": {"value": true}}', '{"key": "claims.require_verified_user", "value": {"value": false}}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 08:05:46', NULL),
	(18, 2, NULL, 'masterdata.setting_updated', 'App\\Models\\SystemSetting', 18, '{"key": "claims.require_verified_user", "value": {"value": false}}', '{"key": "claims.require_verified_user", "value": {"value": true}}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 08:05:48', NULL),
	(19, 2, NULL, 'masterdata.setting_updated', 'App\\Models\\SystemSetting', 17, '{"key": "detection.yolo_confidence_threshold", "value": {"value": 0.4}}', '{"key": "detection.yolo_confidence_threshold", "value": {"value": 0.8}}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 08:05:57', NULL),
	(20, 2, NULL, 'masterdata.setting_updated', 'App\\Models\\SystemSetting', 23, '{"key": "translation.content_enabled", "value": {"value": false}}', '{"key": "translation.content_enabled", "value": {"value": true}}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 08:06:03', NULL),
	(21, 2, NULL, 'auth.login', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 12:13:34', NULL),
	(22, 2, NULL, 'auth.logout', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 12:36:56', NULL),
	(23, 1, NULL, 'auth.login', 'App\\Models\\User', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 12:53:31', NULL),
	(24, 1, NULL, 'auth.logout', 'App\\Models\\User', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 13:04:29', NULL),
	(25, 2, NULL, 'auth.login', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 13:06:03', NULL),
	(26, 2, NULL, 'rbac.user_permission_granted', 'App\\Models\\User', 1, NULL, '{"enabled": true, "user_id": 1, "permission": "analytics.view"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 13:32:49', NULL),
	(27, 2, NULL, 'system.backup_created', NULL, NULL, NULL, '{"output": "Database backup created: C:\\\\wamp64\\\\www\\\\boracay\\\\storage\\\\app/private/backups\\\\boracay_lf_20261203_214347.sql (121788 bytes)"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-03 13:43:47', NULL),
	(28, 3, NULL, 'auth.registered_via_google', 'App\\Models\\User', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:20:04', NULL),
	(29, 3, NULL, 'auth.login', 'App\\Models\\User', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:20:04', NULL),
	(30, 3, NULL, 'auth.logout', 'App\\Models\\User', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:31:11', NULL),
	(31, 2, NULL, 'auth.login', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:31:19', NULL),
	(32, 4, 2, 'claim.submitted', 'App\\Models\\Claim', 1, NULL, '{"reference_no": "BLF-C-2026-000001", "evidence_count": 0, "item_report_id": 7}', NULL, NULL, '2026-12-04 03:34:32', NULL),
	(33, 4, 2, 'claim.submitted', 'App\\Models\\Claim', 2, NULL, '{"reference_no": "BLF-C-2026-000002", "evidence_count": 0, "item_report_id": 14}', NULL, NULL, '2026-12-04 03:34:36', NULL),
	(34, 2, 2, 'claim.approved', 'App\\Models\\Claim', 2, '{"status": "submitted"}', '{"status": "approved", "pickup_mode": "station_pickup", "pickup_location": null, "turnover_scheduled_at": null}', NULL, NULL, '2026-12-04 03:34:39', NULL),
	(35, 2, 2, 'recovery.recorded', 'App\\Models\\ItemRecovery', 1, NULL, '{"id_type": "Philippine National ID", "claim_id": 2, "id_last4": "4821", "item_report_id": 14}', NULL, NULL, '2026-12-04 03:34:41', NULL),
	(36, 2, 2, 'recovery.confirmed', 'App\\Models\\ItemRecovery', 1, NULL, '{"claim_id": 2, "item_report_id": 14, "competing_claims_closed": 0}', NULL, NULL, '2026-12-04 03:34:41', NULL),
	(37, 2, NULL, 'auth.logout', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:35:03', NULL),
	(38, 3, NULL, 'auth.login', 'App\\Models\\User', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:35:45', NULL),
	(39, 3, NULL, 'user.identity_submitted', 'App\\Models\\User', 3, NULL, '{"identity_id_type": "Driver\'s License", "identity_id_number_last4": "4484", "identity_verification_status": "pending"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:35:58', NULL),
	(40, 3, NULL, 'auth.logout', 'App\\Models\\User', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:36:51', NULL),
	(41, 2, NULL, 'auth.login', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:36:58', NULL),
	(42, 2, NULL, 'user.identity_approved', 'App\\Models\\User', 3, '{"identity_verification_status": "pending"}', '{"identity_verification_status": "verified"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:37:08', NULL),
	(43, 2, NULL, 'auth.logout', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:37:22', NULL),
	(44, 3, NULL, 'auth.login', 'App\\Models\\User', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:37:29', NULL),
	(45, 3, 1, 'claim.submitted', 'App\\Models\\Claim', 3, NULL, '{"reference_no": "BLF-C-2026-000003", "evidence_count": 0, "item_report_id": 3}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:40:00', NULL),
	(46, 6, NULL, 'auth.registered_via_google', 'App\\Models\\User', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 03:40:45', NULL),
	(47, 6, NULL, 'auth.login', 'App\\Models\\User', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 03:40:45', NULL),
	(48, 3, NULL, 'auth.logout', 'App\\Models\\User', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:40:47', NULL),
	(49, 2, NULL, 'auth.login', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:40:55', NULL),
	(50, 6, NULL, 'user.identity_submitted', 'App\\Models\\User', 6, NULL, '{"identity_id_type": "Passport", "identity_id_number_last4": "dfgsdfg", "identity_verification_status": "pending"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 03:46:35', NULL),
	(51, 2, NULL, 'user.identity_approved', 'App\\Models\\User', 6, '{"identity_verification_status": "pending"}', '{"identity_verification_status": "verified"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:46:44', NULL),
	(52, 6, 1, 'claim.submitted', 'App\\Models\\Claim', 4, NULL, '{"reference_no": "BLF-C-2026-000004", "evidence_count": 0, "item_report_id": 3}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 03:47:08', NULL),
	(53, 2, 1, 'claim.info_requested', 'App\\Models\\Claim', 4, '{"status": "submitted"}', '{"status": "info_requested"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:48:01', NULL),
	(54, 6, 1, 'claim.info_provided', 'App\\Models\\Claim', 4, '{"status": "info_requested"}', '{"status": "under_review"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 03:48:27', NULL),
	(55, 2, 1, 'claim.info_requested', 'App\\Models\\Claim', 4, '{"status": "under_review"}', '{"status": "info_requested"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:49:12', NULL),
	(56, 6, 1, 'claim.info_provided', 'App\\Models\\Claim', 4, '{"status": "info_requested"}', '{"status": "under_review"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 03:49:27', NULL),
	(57, 2, 1, 'claim.approved', 'App\\Models\\Claim', 4, '{"status": "under_review"}', '{"status": "approved", "pickup_mode": "station_pickup", "pickup_location": "rtgwefgsdfg", "turnover_scheduled_at": "2026-12-11T11:49"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:49:48', NULL),
	(58, 2, 1, 'recovery.recorded', 'App\\Models\\ItemRecovery', 2, NULL, '{"id_type": "gjfghjdghj", "claim_id": 4, "id_last4": "1998", "item_report_id": 3}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:50:15', NULL),
	(59, 2, 1, 'recovery.confirmed', 'App\\Models\\ItemRecovery', 2, NULL, '{"claim_id": 4, "item_report_id": 3, "competing_claims_closed": 1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:50:16', NULL),
	(60, 2, 3, 'image.manual_review_decided', 'App\\Models\\ItemImage', 13, '{"validation_status": "review"}', '{"remarks": null, "validation_status": "overridden"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 03:52:46', NULL),
	(61, 2, 1, 'claim.claimant_contacted', 'App\\Models\\Claim', 3, NULL, '{"channel": "phone_call", "message": "HGHFDGH", "channel_label": "Phone Call"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 04:08:15', NULL),
	(62, 2, 1, 'claim.claimant_contacted', 'App\\Models\\Claim', 3, NULL, '{"channel": "sms", "message": "HDGHDFGH", "channel_label": "SMS / Text Message"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 04:08:23', NULL),
	(63, 2, 1, 'claim.claimant_contacted', 'App\\Models\\Claim', 4, NULL, '{"channel": "phone_call", "message": "BHDFHFGH", "channel_label": "Phone Call"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 04:11:23', NULL),
	(64, 6, 1, 'claim.submitted', 'App\\Models\\Claim', 5, NULL, '{"reference_no": "BLF-C-2026-000005", "evidence_count": 0, "item_report_id": 12}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 04:12:10', NULL),
	(65, 6, 1, 'claim.withdrawn', 'App\\Models\\Claim', 5, '{"status": "submitted"}', '{"status": "withdrawn"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 04:16:13', NULL),
	(66, 6, NULL, 'auth.login', 'App\\Models\\User', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 09:31:51', NULL),
	(67, 6, NULL, 'auth.logout', 'App\\Models\\User', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 09:31:59', NULL),
	(68, 6, NULL, 'auth.login', 'App\\Models\\User', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 09:32:04', NULL),
	(69, 2, NULL, 'auth.login', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-04 13:06:25', NULL),
	(70, 2, NULL, 'auth.login', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 04:54:06', NULL),
	(71, 2, NULL, 'auth.logout', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 05:20:58', NULL),
	(72, 6, NULL, 'auth.login', 'App\\Models\\User', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 05:21:08', NULL),
	(73, 6, NULL, 'auth.logout', 'App\\Models\\User', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 05:21:45', NULL),
	(74, 7, NULL, 'auth.registered_via_google', 'App\\Models\\User', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 05:22:00', NULL),
	(75, 7, NULL, 'auth.login', 'App\\Models\\User', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 05:22:00', NULL),
	(76, 7, NULL, 'auth.logout', 'App\\Models\\User', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 05:22:47', NULL),
	(77, 2, NULL, 'auth.login', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 05:23:00', NULL),
	(78, 2, NULL, 'auth.logout', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 05:25:33', NULL),
	(79, 3, NULL, 'auth.login', 'App\\Models\\User', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 11:55:07', NULL),
	(80, 6, NULL, 'auth.login', 'App\\Models\\User', 6, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-08 12:01:05', NULL),
	(81, 3, NULL, 'auth.logout', 'App\\Models\\User', 3, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 12:01:13', NULL),
	(82, 2, NULL, 'auth.login', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 12:01:19', NULL),
	(83, 6, 1, 'claim.submitted', 'App\\Models\\Claim', 6, NULL, '{"reference_no": "BLF-C-2026-000006", "evidence_count": 0, "item_report_id": 12}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-08 12:01:39', NULL),
	(84, 2, 1, 'claim.info_requested', 'App\\Models\\Claim', 6, '{"status": "submitted"}', '{"status": "info_requested"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 12:02:22', NULL),
	(85, 6, 1, 'claim.info_provided', 'App\\Models\\Claim', 6, '{"status": "info_requested"}', '{"status": "under_review"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-08 12:06:50', NULL),
	(86, 2, 1, 'claim.info_requested', 'App\\Models\\Claim', 6, '{"status": "under_review"}', '{"status": "info_requested"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 12:10:08', NULL),
	(87, 2, 1, 'claim.info_requested', 'App\\Models\\Claim', 6, '{"status": "info_requested"}', '{"status": "info_requested"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 12:16:55', NULL),
	(88, 6, 1, 'claim.info_provided', 'App\\Models\\Claim', 6, '{"status": "info_requested"}', '{"status": "under_review"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-08 12:20:18', NULL),
	(89, 2, 1, 'claim.approved', 'App\\Models\\Claim', 6, '{"status": "under_review"}', '{"status": "approved", "pickup_mode": "station_pickup", "pickup_location": null, "turnover_scheduled_at": "2026-12-09T20:25"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 12:25:20', NULL),
	(90, 2, 1, 'recovery.recorded', 'App\\Models\\ItemRecovery', 3, NULL, '{"id_type": "PhilSys / National ID", "claim_id": 6, "id_last4": "1998", "item_report_id": 12}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 12:26:05', NULL),
	(91, 2, 1, 'recovery.confirmed', 'App\\Models\\ItemRecovery', 3, NULL, '{"claim_id": 6, "item_report_id": 12, "competing_claims_closed": 0}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 12:26:05', NULL),
	(92, 6, 3, 'claim.submitted', 'App\\Models\\Claim', 7, NULL, '{"reference_no": "BLF-C-2026-000007", "evidence_count": 0, "item_report_id": 13}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-08 12:30:27', NULL),
	(93, 2, 3, 'claim.approved', 'App\\Models\\Claim', 7, '{"status": "submitted"}', '{"status": "approved", "pickup_mode": "station_pickup", "pickup_location": null, "turnover_scheduled_at": "2026-12-09T20:31"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 12:31:50', NULL),
	(94, 2, 3, 'claim.rejected', 'App\\Models\\Claim', 7, '{"status": "approved"}', '{"status": "rejected", "decision_remarks": "Wrong item upon physical inspection — claimant confirmed the item is not theirs (honest mistake)."}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 12:41:31', NULL),
	(95, 6, 3, 'claim.submitted', 'App\\Models\\Claim', 8, NULL, '{"reference_no": "BLF-C-2026-000008", "evidence_count": 0, "item_report_id": 13}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-08 12:47:51', NULL),
	(96, 2, 3, 'claim.info_requested', 'App\\Models\\Claim', 8, '{"status": "submitted"}', '{"status": "info_requested"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 12:48:30', NULL),
	(97, 2, 3, 'claim.info_requested', 'App\\Models\\Claim', 8, '{"status": "info_requested"}', '{"status": "info_requested"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 12:50:52', NULL),
	(98, 6, 3, 'claim.info_provided', 'App\\Models\\Claim', 8, '{"status": "info_requested"}', '{"status": "under_review"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-08 12:51:38', NULL),
	(99, 2, NULL, 'auth.login', 'App\\Models\\User', 2, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-12-08 23:56:10', NULL);

-- Dumping structure for table boracay_lf.barangays
DROP TABLE IF EXISTS `barangays`;
CREATE TABLE IF NOT EXISTS `barangays` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `municipality` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Malay',
  `province` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aklan',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `barangays_code_unique` (`code`),
  KEY `barangays_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.barangays: ~3 rows (approximately)
DELETE FROM `barangays`;
INSERT INTO `barangays` (`id`, `code`, `name`, `municipality`, `province`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'BRGY-BALABAG', 'Balabag', 'Malay', 'Aklan', 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(2, 'BRGY-MANOCMANOC', 'Manoc-Manoc', 'Malay', 'Aklan', 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(3, 'BRGY-YAPAK', 'Yapak', 'Malay', 'Aklan', 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL);

-- Dumping structure for table boracay_lf.cache
DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.cache: ~10 rows (approximately)
DELETE FROM `cache`;
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
	('boracay-lost-and-found-cache-424f74a6a7ed4d4ed4761507ebcd209a6ef0937b', 'i:2;', 1796774222),
	('boracay-lost-and-found-cache-424f74a6a7ed4d4ed4761507ebcd209a6ef0937b:timer', 'i:1796774222;', 1796774222),
	('boracay-lost-and-found-cache-blf.master.barangays.v2', 'a:3:{i:0;a:9:{s:2:"id";i:1;s:4:"code";s:12:"BRGY-BALABAG";s:4:"name";s:7:"Balabag";s:12:"municipality";s:5:"Malay";s:8:"province";s:5:"Aklan";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:1;a:9:{s:2:"id";i:2;s:4:"code";s:15:"BRGY-MANOCMANOC";s:4:"name";s:11:"Manoc-Manoc";s:12:"municipality";s:5:"Malay";s:8:"province";s:5:"Aklan";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:2;a:9:{s:2:"id";i:3;s:4:"code";s:10:"BRGY-YAPAK";s:4:"name";s:5:"Yapak";s:12:"municipality";s:5:"Malay";s:8:"province";s:5:"Aklan";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}}', 1796777770),
	('boracay-lost-and-found-cache-blf.master.categories.v2', 'a:19:{i:0;a:9:{s:2:"id";i:1;s:9:"parent_id";N;s:4:"slug";s:11:"electronics";s:6:"labels";s:43:"{"en": "Electronics", "fil": "Elektroniks"}";s:9:"is_active";i:1;s:10:"sort_order";i:10;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:1;a:9:{s:2:"id";i:2;s:9:"parent_id";i:1;s:4:"slug";s:13:"mobile-phones";s:6:"labels";s:43:"{"en": "Mobile Phones", "fil": "Cellphone"}";s:9:"is_active";i:1;s:10:"sort_order";i:11;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:2;a:9:{s:2:"id";i:3;s:9:"parent_id";i:1;s:4:"slug";s:19:"cameras-action-cams";s:6:"labels";s:48:"{"en": "Cameras & Action Cams", "fil": "Kamera"}";s:9:"is_active";i:1;s:10:"sort_order";i:12;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:3;a:9:{s:2:"id";i:4;s:9:"parent_id";i:1;s:4:"slug";s:15:"audio-wearables";s:6:"labels";s:68:"{"en": "Earphones & Smartwatches", "fil": "Earphones at Smartwatch"}";s:9:"is_active";i:1;s:10:"sort_order";i:13;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:4;a:9:{s:2:"id";i:5;s:9:"parent_id";i:1;s:4:"slug";s:15:"laptops-tablets";s:6:"labels";s:54:"{"en": "Laptops & Tablets", "fil": "Laptop at Tablet"}";s:9:"is_active";i:1;s:10:"sort_order";i:14;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:5;a:9:{s:2:"id";i:6;s:9:"parent_id";N;s:4:"slug";s:12:"wallets-bags";s:6:"labels";s:48:"{"en": "Wallets & Bags", "fil": "Pitaka at Bag"}";s:9:"is_active";i:1;s:10:"sort_order";i:20;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:6;a:9:{s:2:"id";i:7;s:9:"parent_id";i:6;s:4:"slug";s:14:"wallets-purses";s:6:"labels";s:43:"{"en": "Wallets & Purses", "fil": "Pitaka"}";s:9:"is_active";i:1;s:10:"sort_order";i:21;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:7;a:9:{s:2:"id";i:8;s:9:"parent_id";i:6;s:4:"slug";s:14:"backpacks-bags";s:6:"labels";s:60:"{"en": "Backpacks & Dry Bags", "fil": "Backpack at Dry Bag"}";s:9:"is_active";i:1;s:10:"sort_order";i:22;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:8;a:9:{s:2:"id";i:9;s:9:"parent_id";i:6;s:4:"slug";s:7:"luggage";s:6:"labels";s:46:"{"en": "Luggage & Suitcases", "fil": "Maleta"}";s:9:"is_active";i:1;s:10:"sort_order";i:23;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:9;a:9:{s:2:"id";i:10;s:9:"parent_id";N;s:4:"slug";s:13:"ids-documents";s:6:"labels";s:51:"{"en": "IDs & Documents", "fil": "ID at Dokumento"}";s:9:"is_active";i:1;s:10:"sort_order";i:30;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:10;a:9:{s:2:"id";i:11;s:9:"parent_id";i:10;s:4:"slug";s:14:"government-ids";s:6:"labels";s:49:"{"en": "Government IDs", "fil": "ID ng Gobyerno"}";s:9:"is_active";i:1;s:10:"sort_order";i:31;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:11;a:9:{s:2:"id";i:12;s:9:"parent_id";i:10;s:4:"slug";s:9:"passports";s:6:"labels";s:77:"{"en": "Passports & Travel Documents", "fil": "Pasaporte at Travel Document"}";s:9:"is_active";i:1;s:10:"sort_order";i:32;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:12;a:9:{s:2:"id";i:13;s:9:"parent_id";i:10;s:4:"slug";s:10:"bank-cards";s:6:"labels";s:57:"{"en": "ATM & Credit Cards", "fil": "ATM at Credit Card"}";s:9:"is_active";i:1;s:10:"sort_order";i:33;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:13;a:9:{s:2:"id";i:14;s:9:"parent_id";N;s:4:"slug";s:20:"personal-accessories";s:6:"labels";s:58:"{"en": "Personal Accessories", "fil": "Personal na Gamit"}";s:9:"is_active";i:1;s:10:"sort_order";i:40;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:14;a:9:{s:2:"id";i:15;s:9:"parent_id";i:14;s:4:"slug";s:15:"jewelry-watches";s:6:"labels";s:52:"{"en": "Jewelry & Watches", "fil": "Alahas at Relo"}";s:9:"is_active";i:1;s:10:"sort_order";i:41;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:15;a:9:{s:2:"id";i:16;s:9:"parent_id";i:14;s:4:"slug";s:7:"eyewear";s:6:"labels";s:59:"{"en": "Eyeglasses & Sunglasses", "fil": "Salamin sa Mata"}";s:9:"is_active";i:1;s:10:"sort_order";i:42;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:16;a:9:{s:2:"id";i:17;s:9:"parent_id";i:14;s:4:"slug";s:4:"keys";s:6:"labels";s:51:"{"en": "Keys & Keycards", "fil": "Susi at Keycard"}";s:9:"is_active";i:1;s:10:"sort_order";i:43;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:17;a:9:{s:2:"id";i:18;s:9:"parent_id";N;s:4:"slug";s:18:"clothing-beachwear";s:6:"labels";s:60:"{"en": "Clothing & Beachwear", "fil": "Damit at Pang-beach"}";s:9:"is_active";i:1;s:10:"sort_order";i:50;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:18;a:9:{s:2:"id";i:19;s:9:"parent_id";N;s:4:"slug";s:6:"others";s:6:"labels";s:33:"{"en": "Others", "fil": "Iba pa"}";s:9:"is_active";i:1;s:10:"sort_order";i:99;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}}', 1796777770),
	('boracay-lost-and-found-cache-blf.master.locations.v2', 'a:13:{i:0;a:12:{s:2:"id";i:5;s:11:"barangay_id";i:1;s:15:"organization_id";i:4;s:4:"name";s:38:"Boracay Tourist Assistance Center Area";s:4:"type";s:8:"landmark";s:11:"description";N;s:8:"latitude";s:10:"11.9640000";s:9:"longitude";s:11:"121.9261000";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:1;a:12:{s:2:"id";i:4;s:11:"barangay_id";i:1;s:15:"organization_id";i:1;s:4:"name";s:13:"Bulabog Beach";s:4:"type";s:5:"beach";s:11:"description";N;s:8:"latitude";s:10:"11.9647000";s:9:"longitude";s:11:"121.9308000";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:2;a:12:{s:2:"id";i:7;s:11:"barangay_id";i:2;s:15:"organization_id";i:2;s:4:"name";s:17:"Cagban Jetty Port";s:4:"type";s:4:"port";s:11:"description";N;s:8:"latitude";s:10:"11.9396000";s:9:"longitude";s:11:"121.9467000";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:3;a:12:{s:2:"id";i:13;s:11:"barangay_id";i:3;s:15:"organization_id";i:3;s:4:"name";s:16:"CityMall Boracay";s:4:"type";s:10:"commercial";s:11:"description";N;s:8:"latitude";s:10:"11.9789000";s:9:"longitude";s:11:"121.9175000";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:4;a:12:{s:2:"id";i:3;s:11:"barangay_id";i:1;s:15:"organization_id";i:1;s:4:"name";s:17:"D\'Mall de Boracay";s:4:"type";s:10:"commercial";s:11:"description";N;s:8:"latitude";s:10:"11.9628000";s:9:"longitude";s:11:"121.9267000";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:5;a:12:{s:2:"id";i:12;s:11:"barangay_id";i:3;s:15:"organization_id";i:3;s:4:"name";s:13:"Diniwid Beach";s:4:"type";s:5:"beach";s:11:"description";N;s:8:"latitude";s:10:"11.9765000";s:9:"longitude";s:11:"121.9114000";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:6;a:12:{s:2:"id";i:11;s:11:"barangay_id";i:3;s:15:"organization_id";i:3;s:4:"name";s:17:"Ilig-Iligan Beach";s:4:"type";s:5:"beach";s:11:"description";N;s:8:"latitude";s:10:"11.9888000";s:9:"longitude";s:11:"121.9267000";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:7;a:12:{s:2:"id";i:10;s:11:"barangay_id";i:3;s:15:"organization_id";i:3;s:4:"name";s:16:"Puka Shell Beach";s:4:"type";s:5:"beach";s:11:"description";N;s:8:"latitude";s:10:"11.9953000";s:9:"longitude";s:11:"121.9126000";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:8;a:12:{s:2:"id";i:1;s:11:"barangay_id";i:1;s:15:"organization_id";i:1;s:4:"name";s:20:"Station 1 Beachfront";s:4:"type";s:5:"beach";s:11:"description";N;s:8:"latitude";s:10:"11.9690000";s:9:"longitude";s:11:"121.9212000";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:9;a:12:{s:2:"id";i:2;s:11:"barangay_id";i:1;s:15:"organization_id";i:1;s:4:"name";s:20:"Station 2 Beachfront";s:4:"type";s:5:"beach";s:11:"description";N;s:8:"latitude";s:10:"11.9615000";s:9:"longitude";s:11:"121.9255000";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:10;a:12:{s:2:"id";i:6;s:11:"barangay_id";i:2;s:15:"organization_id";i:2;s:4:"name";s:20:"Station 3 Beachfront";s:4:"type";s:5:"beach";s:11:"description";N;s:8:"latitude";s:10:"11.9535000";s:9:"longitude";s:11:"121.9304000";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:11;a:12:{s:2:"id";i:8;s:11:"barangay_id";i:2;s:15:"organization_id";i:2;s:4:"name";s:20:"Tambisaan Jetty Port";s:4:"type";s:4:"port";s:11:"description";N;s:8:"latitude";s:10:"11.9451000";s:9:"longitude";s:11:"121.9502000";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:12;a:12:{s:2:"id";i:9;s:11:"barangay_id";i:2;s:15:"organization_id";i:2;s:4:"name";s:14:"Tulubhan Beach";s:4:"type";s:5:"beach";s:11:"description";N;s:8:"latitude";s:10:"11.9524000";s:9:"longitude";s:11:"121.9435000";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}}', 1796777770),
	('boracay-lost-and-found-cache-blf.master.organizations.v2', 'a:4:{i:0;a:11:{s:2:"id";i:3;s:4:"type";s:12:"barangay_lgu";s:4:"code";s:9:"LGU-YAPAK";s:4:"name";s:52:"Boracay Police Assistance Booth - Puka & North Beach";s:13:"contact_email";N;s:13:"contact_phone";N;s:7:"address";s:60:"Puka Shell Beach / North Coast, Boracay Island, Malay, Aklan";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:1;a:11:{s:2:"id";i:1;s:4:"type";s:12:"barangay_lgu";s:4:"code";s:11:"LGU-BALABAG";s:4:"name";s:57:"Boracay Police Assistance Booth - Station 1 & 2 (Central)";s:13:"contact_email";N;s:13:"contact_phone";N;s:7:"address";s:53:"White Beach Station 1-2, Boracay Island, Malay, Aklan";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:2;a:11:{s:2:"id";i:2;s:4:"type";s:12:"barangay_lgu";s:4:"code";s:14:"LGU-MANOCMANOC";s:4:"name";s:52:"Boracay Police Assistance Booth - Station 3 & Cagban";s:13:"contact_email";N;s:13:"contact_phone";N;s:7:"address";s:71:"White Beach Station 3 / Cagban Jetty Port, Boracay Island, Malay, Aklan";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}i:3;a:11:{s:2:"id";i:4;s:4:"type";s:14:"police_station";s:4:"code";s:14:"PNP-MALAY-BTAC";s:4:"name";s:66:"Malay Municipal Police Station - Boracay Tourist Assistance Center";s:13:"contact_email";N;s:13:"contact_phone";N;s:7:"address";s:39:"Main Road, Boracay Island, Malay, Aklan";s:9:"is_active";i:1;s:10:"created_at";s:19:"2026-12-03 15:24:14";s:10:"updated_at";s:19:"2026-12-03 15:24:14";s:10:"deleted_at";N;}}', 1796777770),
	('boracay-lost-and-found-cache-blf.master.settings.v2', 'a:23:{s:15:"match.min_score";a:1:{s:5:"value";d:0.55;}s:16:"match.high_score";a:1:{s:5:"value";d:0.75;}s:29:"match.date_window_before_days";a:1:{s:5:"value";i:2;}s:28:"match.date_window_after_days";a:1:{s:5:"value";i:90;}s:22:"matching.image_enabled";a:1:{s:5:"value";b:1;}s:30:"matching.visual_search_enabled";a:1:{s:5:"value";b:1;}s:32:"matching.visual_search_min_score";a:1:{s:5:"value";d:0.64;}s:13:"match.weights";a:8:{s:4:"date";d:0.1;s:5:"brand";d:0.1;s:5:"color";d:0.1;s:5:"model";d:0.05;s:8:"category";d:0.2;s:8:"location";d:0.1;s:9:"item_name";d:0.15;s:11:"description";d:0.2;}s:26:"image_validation.fail_mode";a:1:{s:5:"value";s:6:"review";}s:38:"image_validation.blur_reject_threshold";a:1:{s:5:"value";i:80;}s:38:"image_validation.blur_review_threshold";a:1:{s:5:"value";i:120;}s:36:"image_validation.dark_mean_threshold";a:1:{s:5:"value";i:45;}s:38:"image_validation.bright_mean_threshold";a:1:{s:5:"value";i:220;}s:40:"image_validation.object_reject_threshold";a:1:{s:5:"value";d:0.35;}s:40:"image_validation.object_review_threshold";a:1:{s:5:"value";d:0.55;}s:22:"detection.yolo_enabled";a:1:{s:5:"value";b:0;}s:35:"detection.yolo_confidence_threshold";a:1:{s:5:"value";d:0.4;}s:28:"claims.require_verified_user";a:1:{s:5:"value";b:0;}s:32:"claims.max_verification_attempts";a:1:{s:5:"value";i:3;}s:23:"disposal.retention_days";a:1:{s:5:"value";i:180;}s:36:"institutions.admins_can_manage_staff";a:1:{s:5:"value";b:1;}s:27:"notifications.email_enabled";a:1:{s:5:"value";b:1;}s:27:"translation.content_enabled";a:1:{s:5:"value";b:1;}}', 1796777754),
	('boracay-lost-and-found-cache-c1dfd96eea8cc2b62785275bca38ac261256e278', 'i:1;', 1796734131),
	('boracay-lost-and-found-cache-c1dfd96eea8cc2b62785275bca38ac261256e278:timer', 'i:1796734131;', 1796734131),
	('boracay-lost-and-found-cache-spatie.permission.cache', 'a:3:{s:5:"alias";a:8:{s:1:"a";s:2:"id";s:1:"b";s:3:"key";s:1:"c";s:4:"name";s:1:"d";s:10:"guard_name";s:1:"e";s:5:"group";s:1:"f";s:11:"description";s:1:"r";s:5:"roles";s:1:"j";s:5:"scope";}s:11:"permissions";a:35:{i:0;a:7:{s:1:"a";i:1;s:1:"b";s:13:"public.browse";s:1:"c";s:22:"Browse Public Listings";s:1:"d";s:3:"web";s:1:"e";s:6:"public";s:1:"f";N;s:1:"r";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:1;a:7:{s:1:"a";i:2;s:1:"b";s:13:"report.create";s:1:"c";s:27:"Submit Lost or Found Report";s:1:"d";s:3:"web";s:1:"e";s:7:"reports";s:1:"f";N;s:1:"r";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:2;a:7:{s:1:"a";i:3;s:1:"b";s:15:"report.view_own";s:1:"c";s:16:"View Own Reports";s:1:"d";s:3:"web";s:1:"e";s:7:"reports";s:1:"f";N;s:1:"r";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:3;a:7:{s:1:"a";i:4;s:1:"b";s:23:"report.encode_on_behalf";s:1:"c";s:36:"Encode Reports on Behalf of Walk-ins";s:1:"d";s:3:"web";s:1:"e";s:7:"reports";s:1:"f";N;s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:4;a:7:{s:1:"a";i:5;s:1:"b";s:15:"report.view_org";s:1:"c";s:25:"View Organization Reports";s:1:"d";s:3:"web";s:1:"e";s:7:"reports";s:1:"f";N;s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:5;a:7:{s:1:"a";i:6;s:1:"b";s:17:"report.update_org";s:1:"c";s:44:"Update Pre-Verification Organization Reports";s:1:"d";s:3:"web";s:1:"e";s:7:"reports";s:1:"f";N;s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:6;a:7:{s:1:"a";i:7;s:1:"b";s:13:"report.verify";s:1:"c";s:26:"Verify and Publish Reports";s:1:"d";s:3:"web";s:1:"e";s:7:"reports";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}i:7;a:7:{s:1:"a";i:8;s:1:"b";s:13:"report.reject";s:1:"c";s:14:"Reject Reports";s:1:"d";s:3:"web";s:1:"e";s:7:"reports";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}i:8;a:7:{s:1:"a";i:9;s:1:"b";s:22:"report.photo_exception";s:1:"c";s:34:"Approve Found Item Photo Exception";s:1:"d";s:3:"web";s:1:"e";s:7:"reports";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}i:9;a:7:{s:1:"a";i:10;s:1:"b";s:12:"image.review";s:1:"c";s:21:"Review Flagged Images";s:1:"d";s:3:"web";s:1:"e";s:6:"images";s:1:"f";N;s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:10;a:7:{s:1:"a";i:11;s:1:"b";s:10:"match.view";s:1:"c";s:17:"View Item Matches";s:1:"d";s:3:"web";s:1:"e";s:7:"matches";s:1:"f";N;s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:11;a:7:{s:1:"a";i:12;s:1:"b";s:12:"match.review";s:1:"c";s:31:"Confirm or Dismiss Item Matches";s:1:"d";s:3:"web";s:1:"e";s:7:"matches";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}i:12;a:7:{s:1:"a";i:13;s:1:"b";s:12:"claim.create";s:1:"c";s:22:"Submit Ownership Claim";s:1:"d";s:3:"web";s:1:"e";s:6:"claims";s:1:"f";N;s:1:"r";a:1:{i:0;i:4;}}i:13;a:7:{s:1:"a";i:14;s:1:"b";s:14:"claim.view_own";s:1:"c";s:15:"View Own Claims";s:1:"d";s:3:"web";s:1:"e";s:6:"claims";s:1:"f";N;s:1:"r";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:14;a:7:{s:1:"a";i:15;s:1:"b";s:14:"claim.view_org";s:1:"c";s:24:"View Organization Claims";s:1:"d";s:3:"web";s:1:"e";s:6:"claims";s:1:"f";N;s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:15;a:7:{s:1:"a";i:16;s:1:"b";s:19:"claim.evidence_view";s:1:"c";s:27:"View Private Claim Evidence";s:1:"d";s:3:"web";s:1:"e";s:6:"claims";s:1:"f";N;s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:16;a:7:{s:1:"a";i:17;s:1:"b";s:18:"claim.request_info";s:1:"c";s:36:"Request Additional Claim Information";s:1:"d";s:3:"web";s:1:"e";s:6:"claims";s:1:"f";N;s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:17;a:7:{s:1:"a";i:18;s:1:"b";s:13:"claim.approve";s:1:"c";s:14:"Approve Claims";s:1:"d";s:3:"web";s:1:"e";s:6:"claims";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}i:18;a:7:{s:1:"a";i:19;s:1:"b";s:12:"claim.reject";s:1:"c";s:13:"Reject Claims";s:1:"d";s:3:"web";s:1:"e";s:6:"claims";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}i:19;a:7:{s:1:"a";i:20;s:1:"b";s:14:"claim.complete";s:1:"c";s:15:"Complete Claims";s:1:"d";s:3:"web";s:1:"e";s:6:"claims";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}i:20;a:7:{s:1:"a";i:21;s:1:"b";s:15:"recovery.record";s:1:"c";s:30:"Draft Recovery Turnover Record";s:1:"d";s:3:"web";s:1:"e";s:10:"recoveries";s:1:"f";N;s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:21;a:7:{s:1:"a";i:22;s:1:"b";s:16:"recovery.confirm";s:1:"c";s:30:"Confirm Physical Item Recovery";s:1:"d";s:3:"web";s:1:"e";s:10:"recoveries";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}i:22;a:7:{s:1:"a";i:23;s:1:"b";s:14:"custody.manage";s:1:"c";s:27:"Manage Item Custody Records";s:1:"d";s:3:"web";s:1:"e";s:7:"custody";s:1:"f";N;s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:23;a:7:{s:1:"a";i:24;s:1:"b";s:13:"disposal.view";s:1:"c";s:30:"View Disposal Monitoring Queue";s:1:"d";s:3:"web";s:1:"e";s:9:"disposals";s:1:"f";N;s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:24;a:7:{s:1:"a";i:25;s:1:"b";s:16:"disposal.propose";s:1:"c";s:21:"Propose Item Disposal";s:1:"d";s:3:"web";s:1:"e";s:9:"disposals";s:1:"f";N;s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:25;a:7:{s:1:"a";i:26;s:1:"b";s:16:"disposal.approve";s:1:"c";s:32:"Approve and Record Item Disposal";s:1:"d";s:3:"web";s:1:"e";s:9:"disposals";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}i:26;a:7:{s:1:"a";i:27;s:1:"b";s:12:"staff.invite";s:1:"c";s:25:"Invite Organization Staff";s:1:"d";s:3:"web";s:1:"e";s:13:"organizations";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}i:27;a:7:{s:1:"a";i:28;s:1:"b";s:12:"staff.manage";s:1:"c";s:25:"Manage Organization Staff";s:1:"d";s:3:"web";s:1:"e";s:13:"organizations";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}i:28;a:7:{s:1:"a";i:29;s:1:"b";s:19:"organization.manage";s:1:"c";s:20:"Manage Organizations";s:1:"d";s:3:"web";s:1:"e";s:13:"organizations";s:1:"f";N;s:1:"r";a:1:{i:0;i:1;}}i:29;a:7:{s:1:"a";i:30;s:1:"b";s:17:"masterdata.manage";s:1:"c";s:31:"Manage Categories and Barangays";s:1:"d";s:3:"web";s:1:"e";s:10:"masterdata";s:1:"f";N;s:1:"r";a:1:{i:0;i:1;}}i:30;a:7:{s:1:"a";i:31;s:1:"b";s:15:"location.manage";s:1:"c";s:16:"Manage Locations";s:1:"d";s:3:"web";s:1:"e";s:10:"masterdata";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}i:31;a:7:{s:1:"a";i:32;s:1:"b";s:15:"settings.manage";s:1:"c";s:22:"Manage System Settings";s:1:"d";s:3:"web";s:1:"e";s:8:"settings";s:1:"f";N;s:1:"r";a:1:{i:0;i:1;}}i:32;a:7:{s:1:"a";i:33;s:1:"b";s:14:"analytics.view";s:1:"c";s:28:"View Dashboard and Analytics";s:1:"d";s:3:"web";s:1:"e";s:9:"analytics";s:1:"f";N;s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:33;a:7:{s:1:"a";i:34;s:1:"b";s:15:"export.generate";s:1:"c";s:28:"Generate CSV and PDF Exports";s:1:"d";s:3:"web";s:1:"e";s:9:"analytics";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}i:34;a:7:{s:1:"a";i:35;s:1:"b";s:10:"audit.view";s:1:"c";s:15:"View Audit Logs";s:1:"d";s:3:"web";s:1:"e";s:5:"audit";s:1:"f";N;s:1:"r";a:2:{i:0;i:1;i:1;i:2;}}}s:5:"roles";a:4:{i:0;a:6:{s:1:"a";i:1;s:1:"b";s:20:"platform_super_admin";s:1:"c";s:28:"Platform Super Administrator";s:1:"d";s:3:"web";s:1:"j";s:8:"platform";s:1:"f";s:59:"System-wide administration across all Boracay institutions.";}i:1;a:6:{s:1:"a";i:2;s:1:"b";s:17:"institution_admin";s:1:"c";s:25:"Institution Administrator";s:1:"d";s:3:"web";s:1:"j";s:12:"organization";s:1:"f";s:90:"Verifies reports, decides claims, confirms recoveries, and manages institution operations.";}i:2;a:6:{s:1:"a";i:3;s:1:"b";s:17:"institution_staff";s:1:"c";s:17:"Institution Staff";s:1:"d";s:3:"web";s:1:"j";s:12:"organization";s:1:"f";s:75:"Encodes reports, manages custody, and assists with institutional workflows.";}i:3;a:6:{s:1:"a";i:4;s:1:"b";s:11:"public_user";s:1:"c";s:11:"Public User";s:1:"d";s:3:"web";s:1:"j";s:6:"public";s:1:"f";s:55:"Authenticated resident, tourist, finder, or item owner.";}}}', 1796817626);

-- Dumping structure for table boracay_lf.cache_locks
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.cache_locks: ~0 rows (approximately)
DELETE FROM `cache_locks`;

-- Dumping structure for table boracay_lf.categories
DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint unsigned DEFAULT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `labels` json NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_parent_id_is_active_sort_order_index` (`parent_id`,`is_active`,`sort_order`),
  CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.categories: ~19 rows (approximately)
DELETE FROM `categories`;
INSERT INTO `categories` (`id`, `parent_id`, `slug`, `labels`, `is_active`, `sort_order`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, NULL, 'electronics', '{"en": "Electronics", "fil": "Elektroniks"}', 1, 10, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(2, 1, 'mobile-phones', '{"en": "Mobile Phones", "fil": "Cellphone"}', 1, 11, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(3, 1, 'cameras-action-cams', '{"en": "Cameras & Action Cams", "fil": "Kamera"}', 1, 12, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(4, 1, 'audio-wearables', '{"en": "Earphones & Smartwatches", "fil": "Earphones at Smartwatch"}', 1, 13, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(5, 1, 'laptops-tablets', '{"en": "Laptops & Tablets", "fil": "Laptop at Tablet"}', 1, 14, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(6, NULL, 'wallets-bags', '{"en": "Wallets & Bags", "fil": "Pitaka at Bag"}', 1, 20, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(7, 6, 'wallets-purses', '{"en": "Wallets & Purses", "fil": "Pitaka"}', 1, 21, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(8, 6, 'backpacks-bags', '{"en": "Backpacks & Dry Bags", "fil": "Backpack at Dry Bag"}', 1, 22, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(9, 6, 'luggage', '{"en": "Luggage & Suitcases", "fil": "Maleta"}', 1, 23, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(10, NULL, 'ids-documents', '{"en": "IDs & Documents", "fil": "ID at Dokumento"}', 1, 30, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(11, 10, 'government-ids', '{"en": "Government IDs", "fil": "ID ng Gobyerno"}', 1, 31, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(12, 10, 'passports', '{"en": "Passports & Travel Documents", "fil": "Pasaporte at Travel Document"}', 1, 32, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(13, 10, 'bank-cards', '{"en": "ATM & Credit Cards", "fil": "ATM at Credit Card"}', 1, 33, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(14, NULL, 'personal-accessories', '{"en": "Personal Accessories", "fil": "Personal na Gamit"}', 1, 40, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(15, 14, 'jewelry-watches', '{"en": "Jewelry & Watches", "fil": "Alahas at Relo"}', 1, 41, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(16, 14, 'eyewear', '{"en": "Eyeglasses & Sunglasses", "fil": "Salamin sa Mata"}', 1, 42, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(17, 14, 'keys', '{"en": "Keys & Keycards", "fil": "Susi at Keycard"}', 1, 43, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(18, NULL, 'clothing-beachwear', '{"en": "Clothing & Beachwear", "fil": "Damit at Pang-beach"}', 1, 50, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(19, NULL, 'others', '{"en": "Others", "fil": "Iba pa"}', 1, 99, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL);

-- Dumping structure for table boracay_lf.claims
DROP TABLE IF EXISTS `claims`;
CREATE TABLE IF NOT EXISTS `claims` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_report_id` bigint unsigned NOT NULL,
  `lost_report_id` bigint unsigned DEFAULT NULL,
  `claimant_user_id` bigint unsigned NOT NULL,
  `ownership_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `distinguishing_details` text COLLATE utf8mb4_unicode_ci,
  `contact_phone_enc` text COLLATE utf8mb4_unicode_ci,
  `alternate_contact_enc` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'submitted',
  `attempt_number` int unsigned NOT NULL DEFAULT '1',
  `completed_item_key` bigint unsigned GENERATED ALWAYS AS (if((`status` = _utf8mb4'completed'),`item_report_id`,NULL)) STORED,
  `turnover_scheduled_at` timestamp NULL DEFAULT NULL,
  `pickup_mode` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pickup_location` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `decided_by` bigint unsigned DEFAULT NULL,
  `decided_at` timestamp NULL DEFAULT NULL,
  `decision_remarks` text COLLATE utf8mb4_unicode_ci,
  `verification_checklist` json DEFAULT NULL,
  `verification_score` tinyint unsigned DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `claims_reference_no_unique` (`reference_no`),
  UNIQUE KEY `claims_completed_item_unique` (`completed_item_key`),
  KEY `claims_lost_report_id_foreign` (`lost_report_id`),
  KEY `claims_decided_by_foreign` (`decided_by`),
  KEY `claims_item_report_id_status_index` (`item_report_id`,`status`),
  KEY `claims_claimant_user_id_status_index` (`claimant_user_id`,`status`),
  CONSTRAINT `claims_claimant_user_id_foreign` FOREIGN KEY (`claimant_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `claims_decided_by_foreign` FOREIGN KEY (`decided_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `claims_item_report_id_foreign` FOREIGN KEY (`item_report_id`) REFERENCES `item_reports` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `claims_lost_report_id_foreign` FOREIGN KEY (`lost_report_id`) REFERENCES `item_reports` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_claims_status` CHECK ((`status` in (_utf8mb4'submitted',_utf8mb4'under_review',_utf8mb4'info_requested',_utf8mb4'approved',_utf8mb4'rejected',_utf8mb4'completed',_utf8mb4'cancelled',_utf8mb4'withdrawn')))
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.claims: ~8 rows (approximately)
DELETE FROM `claims`;
INSERT INTO `claims` (`id`, `reference_no`, `item_report_id`, `lost_report_id`, `claimant_user_id`, `ownership_description`, `distinguishing_details`, `contact_phone_enc`, `alternate_contact_enc`, `status`, `attempt_number`, `turnover_scheduled_at`, `pickup_mode`, `pickup_location`, `decided_by`, `decided_at`, `decision_remarks`, `verification_checklist`, `verification_score`, `submitted_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'BLF-C-2026-000001', 7, NULL, 4, 'Dark tortoiseshell Ray-Ban Wayfarer sunglasses left near Station 3 table.', 'Tiny scratch near right temple hinge and slightly loose left screw.', NULL, NULL, 'submitted', 1, NULL, NULL, NULL, NULL, NULL, NULL, '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, '2026-12-04 03:34:32', '2026-12-04 03:34:32', '2026-12-04 03:34:32', NULL),
	(2, 'BLF-C-2026-000002', 14, NULL, 4, 'Navy leather Muji passport sleeve with boarding pass stub inside.', 'Contains Cebu Pacific boarding pass for flight 5J-901 under Maria Santos.', NULL, NULL, 'completed', 1, NULL, 'station_pickup', NULL, 2, '2026-12-04 03:34:39', 'Verified ID and boarding pass details match.', '{"ownership_match": false, "evidence_verified": false, "identity_verified": true, "distinguishing_match": false}', 25, '2026-12-04 03:34:36', '2026-12-04 03:34:36', '2026-12-04 03:34:41', NULL),
	(3, 'BLF-C-2026-000003', 3, NULL, 3, 'ghjyherghfghhjewrtgdfgdfhfhrtwert', 'dfghdfghfgh', NULL, NULL, 'rejected', 1, NULL, NULL, NULL, 2, '2026-12-04 03:50:16', 'Item returned to verified owner.', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, '2026-12-04 03:40:00', '2026-12-04 03:40:00', '2026-12-04 03:50:16', NULL),
	(4, 'BLF-C-2026-000004', 3, NULL, 6, 'ererhgdfgwdhrtukjfg nertgwertwetywetyery', 'erhfgqeefdgsdfgsdg\n\n[Additional Response]: basta akoa na\n\n[Additional Response]: Akoa lage na.. huhuhuhuhu', NULL, NULL, 'completed', 1, '2026-12-11 03:49:00', 'station_pickup', 'rtgwefgsdfg', 2, '2026-12-04 03:49:48', 'gdfgsdf', '{"ownership_match": true, "evidence_verified": false, "identity_verified": true, "distinguishing_match": true}', 75, '2026-12-04 03:47:08', '2026-12-04 03:47:08', '2026-12-04 03:50:15', NULL),
	(5, 'BLF-C-2026-000005', 12, NULL, 6, 'FDHERGW EHEFGF RHDFGDFGHDF FHGDFGHDFG', 'DFHGHDFGH', 'eyJpdiI6Im44eVgxNjUvdjAyQWRwSWxEV2VwOGc9PSIsInZhbHVlIjoibzRGN2dheXdmN3c0Vk1mbFkrNkFRQT09IiwibWFjIjoiMTgzNzc5YzQxZDhlMmZlNGE1NTAyZjQyNTczZjM1N2IzMmQ5NmQ0MDE0N2EwY2YzNTU4MTQ0MTdiYmFiMDI1ZCIsInRhZyI6IiJ9', 'eyJpdiI6IjlrTDZwR01xd1lnSVM5MkcyYXhXSnc9PSIsInZhbHVlIjoiZ0Q5R3paV1RrQmh6ajVMM3NIZzVJUT09IiwibWFjIjoiNzA1NjlhYjc2ZDljYWQ1MDY3ZTdkNTMwNmU5YmEyZWE3ZGVhYzE3Nzk1N2FiNDFhMzMzMmY5NWQzMjgzMDUyNiIsInRhZyI6IiJ9', 'withdrawn', 1, NULL, NULL, NULL, NULL, NULL, NULL, '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, '2026-12-04 04:12:10', '2026-12-04 04:12:10', '2026-12-04 04:16:13', NULL),
	(6, 'BLF-C-2026-000006', 12, NULL, 6, 'Proof of Ownership Description *', 'Private Distinguishing Characteristics *\n\n[Additional Response]: naay gisi sa kilid po\n\n[Additional Response]: AHAHHAHAHHA.. thank you po', 'eyJpdiI6IkZwVjF2L3M5MHhoSTg2M2xhMjh1QUE9PSIsInZhbHVlIjoiL1Q1RGhlTk9qbXFqejVWVzNsSVI5Zz09IiwibWFjIjoiMjRhNzFmMDlmNTdiZDFlZDQ5YTM4NjQyMDRjZjliY2ZlNWUxMmMwYTM4YWNmMDNjMzI4NmYxMDNjOWNkNmJhMyIsInRhZyI6IiJ9', 'eyJpdiI6IkVyQmJ5dWpOMmx2c2tTTDlxc04rUVE9PSIsInZhbHVlIjoiMU5lNkp4ZjJERCtzeG0yNjBaQk92dz09IiwibWFjIjoiNTY0OGJmNWVkZTcyNzFhNmJlMmY0ZDUzZjQ1Mzk0ZmU4YzE1OWIxMDIwZjA3YTY1OTg5NDk2OTFkNGE1YzU0MCIsInRhZyI6IiJ9', 'completed', 2, '2026-12-09 12:25:00', 'station_pickup', NULL, 2, '2026-12-08 12:25:20', NULL, '{"ownership_match": true, "evidence_verified": true, "identity_verified": true, "distinguishing_match": true}', 100, '2026-12-08 12:01:39', '2026-12-08 12:01:39', '2026-12-08 12:26:05', NULL),
	(7, 'BLF-C-2026-000007', 13, NULL, 6, 'In-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.', 'asdffasdfasdfawerqwrtewteyt', 'eyJpdiI6InJMeG55UEJRVSsyRGk4dFp2UUEwOHc9PSIsInZhbHVlIjoiN0hpWVFraGo4eDF0K1dBRGJWSkZndz09IiwibWFjIjoiZGI0YWQ4NWVmMWE3ZDJkMWY1ZTQ3OTU3YWU1Y2E2MmMxMzNjODRkMGEzNjgxZWRmZmZiNzZhNWFiZWI3NWIzOSIsInRhZyI6IiJ9', 'eyJpdiI6IkJxTG10aTJCZXR5MWJ0WHptQlVGeVE9PSIsInZhbHVlIjoiT0ZUQTNIMmtTSmQvamF0ZUs2M1Budz09IiwibWFjIjoiZmE0NDhjYjgxYzBlOGI3YTdlZmZmZmY1ZWUyMmUzYmY1M2E3MTJmNGEyNDVlYmI5NjU4ZDY1ZTFmZTA4OTA0YyIsInRhZyI6IiJ9', 'rejected', 1, '2026-12-09 12:31:00', 'station_pickup', NULL, 2, '2026-12-08 12:41:31', 'Wrong item upon physical inspection — claimant confirmed the item is not theirs (honest mistake).', '{"ownership_match": false, "evidence_verified": false, "identity_verified": true, "distinguishing_match": false}', 25, '2026-12-08 12:30:27', '2026-12-08 12:30:27', '2026-12-08 12:41:31', NULL),
	(8, 'BLF-C-2026-000008', 13, NULL, 6, 'twerterrt\r\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\r\nProof of Ownership Description *\r\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\r\nProof of Ownership Description *\r\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\r\nProof of Ownership Description *', 'In-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\r\nProof of Ownership Description *\r\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\r\nProof of Ownership Description *\n\n[Additional Response]: may hiwa po sa gilid po', NULL, NULL, 'under_review', 2, NULL, NULL, NULL, NULL, NULL, NULL, '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, '2026-12-08 12:47:51', '2026-12-08 12:47:51', '2026-12-08 12:51:38', NULL);

-- Dumping structure for table boracay_lf.claim_evidence
DROP TABLE IF EXISTS `claim_evidence`;
CREATE TABLE IF NOT EXISTS `claim_evidence` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `claim_id` bigint unsigned NOT NULL,
  `private_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` int unsigned NOT NULL,
  `sha256` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `claim_evidence_claim_id_foreign` (`claim_id`),
  CONSTRAINT `claim_evidence_claim_id_foreign` FOREIGN KEY (`claim_id`) REFERENCES `claims` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.claim_evidence: ~2 rows (approximately)
DELETE FROM `claim_evidence`;
INSERT INTO `claim_evidence` (`id`, `claim_id`, `private_path`, `original_name`, `mime`, `size`, `sha256`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 6, 'claim-evidence/private/6/14c16392-989b-409c-8df1-fb2aba907286.png', 'download (8).png', 'image/png', 863344, 'afdfe1fb9917dd02aa89c0a9946b04748984c0b519ab663a6c5d787b33763ed9', 'Additional information response', '2026-12-08 12:06:50', '2026-12-08 12:06:50', NULL),
	(2, 6, 'claim-evidence/private/6/abada6e0-0de3-4378-b63a-d8136464ffbe.pdf', 'ADSSU_Executive_Process_DSS_Brief_FY2026.pdf', 'application/pdf', 1351428, 'eeb7f39f3b73ba0effec1474b0677ff475f89458d01db9203930860f5ccd9c65', 'Additional information response', '2026-12-08 12:20:18', '2026-12-08 12:20:18', NULL);

-- Dumping structure for table boracay_lf.claim_histories
DROP TABLE IF EXISTS `claim_histories`;
CREATE TABLE IF NOT EXISTS `claim_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `claim_id` bigint unsigned NOT NULL,
  `action` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `changed_by` bigint unsigned DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `claim_histories_changed_by_foreign` (`changed_by`),
  KEY `claim_histories_claim_id_created_at_index` (`claim_id`,`created_at`),
  CONSTRAINT `claim_histories_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `claim_histories_claim_id_foreign` FOREIGN KEY (`claim_id`) REFERENCES `claims` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.claim_histories: ~33 rows (approximately)
DELETE FROM `claim_histories`;
INSERT INTO `claim_histories` (`id`, `claim_id`, `action`, `from_status`, `to_status`, `changed_by`, `remarks`, `created_at`, `deleted_at`) VALUES
	(1, 1, 'submitted', NULL, 'submitted', 4, 'Claim submitted for institutional review (Attempt 1 of 3).', '2026-12-04 03:34:32', NULL),
	(2, 2, 'submitted', NULL, 'submitted', 4, 'Claim submitted for institutional review (Attempt 1 of 3).', '2026-12-04 03:34:36', NULL),
	(3, 2, 'approved', 'submitted', 'approved', 2, 'Verified ID and boarding pass details match. Owner to claim directly at the Police Station.', '2026-12-04 03:34:39', NULL),
	(4, 2, 'completed', 'approved', 'completed', 2, 'Physical item turnover confirmed and claim completed.', '2026-12-04 03:34:41', NULL),
	(5, 3, 'submitted', NULL, 'submitted', 3, 'Claim submitted for institutional review (Attempt 1 of 3).', '2026-12-04 03:40:00', NULL),
	(6, 4, 'submitted', NULL, 'submitted', 6, 'Claim submitted for institutional review (Attempt 1 of 3).', '2026-12-04 03:47:08', NULL),
	(7, 4, 'info_requested', 'submitted', 'info_requested', 2, 'Submit additional infor po', '2026-12-04 03:48:01', NULL),
	(8, 4, 'info_provided', 'info_requested', 'under_review', 6, 'basta akoa na', '2026-12-04 03:48:27', NULL),
	(9, 4, 'info_requested', 'under_review', 'info_requested', 2, 'AHHAHAHAHAHAH..bahala kaw', '2026-12-04 03:49:12', NULL),
	(10, 4, 'info_provided', 'info_requested', 'under_review', 6, 'Akoa lage na.. huhuhuhuhu', '2026-12-04 03:49:27', NULL),
	(11, 4, 'approved', 'under_review', 'approved', 2, 'gdfgsdf Owner to claim directly at the Police Station.', '2026-12-04 03:49:48', NULL),
	(12, 4, 'completed', 'approved', 'completed', 2, 'Physical item turnover confirmed and claim completed.', '2026-12-04 03:50:16', NULL),
	(13, 3, 'rejected', 'submitted', 'rejected', 2, 'Automatically closed: item returned to verified owner.', '2026-12-04 03:50:16', NULL),
	(14, 3, 'claimant_contacted', 'rejected', 'rejected', 2, '[Phone Call] HGHFDGH', '2026-12-04 04:08:15', NULL),
	(15, 3, 'claimant_contacted', 'rejected', 'rejected', 2, '[SMS / Text Message] HDGHDFGH', '2026-12-04 04:08:23', NULL),
	(16, 4, 'claimant_contacted', 'completed', 'completed', 2, '[Phone Call] BHDFHFGH', '2026-12-04 04:11:23', NULL),
	(17, 5, 'submitted', NULL, 'submitted', 6, 'Claim submitted for institutional review (Attempt 1 of 3).', '2026-12-04 04:12:10', NULL),
	(18, 5, 'withdrawn', 'submitted', 'withdrawn', 6, 'Claim withdrawn by claimant.', '2026-12-04 04:16:13', NULL),
	(19, 6, 'submitted', NULL, 'submitted', 6, 'Claim submitted for institutional review (Attempt 2 of 3).', '2026-12-08 12:01:39', NULL),
	(20, 6, 'info_requested', 'submitted', 'info_requested', 2, 'another infor', '2026-12-08 12:02:22', NULL),
	(21, 6, 'info_provided', 'info_requested', 'under_review', 6, 'naay gisi sa kilid po', '2026-12-08 12:06:50', NULL),
	(22, 6, 'info_requested', 'under_review', 'info_requested', 2, 'Another palatandaan po?', '2026-12-08 12:10:08', NULL),
	(23, 6, 'info_requested', 'info_requested', 'info_requested', 2, 'HAHAHAHAHAH', '2026-12-08 12:16:55', NULL),
	(24, 6, 'info_provided', 'info_requested', 'under_review', 6, 'AHAHHAHAHHA.. thank you po', '2026-12-08 12:20:18', NULL),
	(25, 6, 'approved', 'under_review', 'approved', 2, 'Owner to claim directly at the Police Station.', '2026-12-08 12:25:20', NULL),
	(26, 6, 'completed', 'approved', 'completed', 2, 'Physical item turnover confirmed and claim completed.', '2026-12-08 12:26:05', NULL),
	(27, 7, 'submitted', NULL, 'submitted', 6, 'Claim submitted for institutional review (Attempt 1 of 3).', '2026-12-08 12:30:27', NULL),
	(28, 7, 'approved', 'submitted', 'approved', 2, 'Owner to claim directly at the Police Station.', '2026-12-08 12:31:50', NULL),
	(29, 7, 'rejected', 'approved', 'rejected', 2, 'Wrong item upon physical inspection — claimant confirmed the item is not theirs (honest mistake).', '2026-12-08 12:41:31', NULL),
	(30, 8, 'submitted', NULL, 'submitted', 6, 'Claim submitted for institutional review (Attempt 2 of 3).', '2026-12-08 12:47:51', NULL),
	(31, 8, 'info_requested', 'submitted', 'info_requested', 2, 'higfdgsdf', '2026-12-08 12:48:30', NULL),
	(32, 8, 'info_requested', 'info_requested', 'info_requested', 2, 'Another info po maam', '2026-12-08 12:50:52', NULL),
	(33, 8, 'info_provided', 'info_requested', 'under_review', 6, 'may hiwa po sa gilid po', '2026-12-08 12:51:38', NULL);

-- Dumping structure for table boracay_lf.failed_jobs
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.failed_jobs: ~0 rows (approximately)
DELETE FROM `failed_jobs`;

-- Dumping structure for table boracay_lf.image_embeddings
DROP TABLE IF EXISTS `image_embeddings`;
CREATE TABLE IF NOT EXISTS `image_embeddings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_image_id` bigint unsigned NOT NULL,
  `item_report_id` bigint unsigned NOT NULL,
  `model_version` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dimensions` smallint unsigned NOT NULL,
  `vector` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `image_embeddings_item_image_id_unique` (`item_image_id`),
  KEY `image_embeddings_item_report_id_model_version_index` (`item_report_id`,`model_version`),
  CONSTRAINT `image_embeddings_item_image_id_foreign` FOREIGN KEY (`item_image_id`) REFERENCES `item_images` (`id`) ON DELETE CASCADE,
  CONSTRAINT `image_embeddings_item_report_id_foreign` FOREIGN KEY (`item_report_id`) REFERENCES `item_reports` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.image_embeddings: ~15 rows (approximately)
DELETE FROM `image_embeddings`;
INSERT INTO `image_embeddings` (`id`, `item_image_id`, `item_report_id`, `model_version`, `dimensions`, `vector`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 1, 1, 'ViT-B-32:laion2b_s34b_b79k', 512, '[0.00882, -0.12965, 0.068233, 0.00388, -0.044543, -0.018259, 0.045379, -0.01678, 0.023039, 0.020151, 0.01555, 0.01954, -0.032291, 0.046226, 0.044951, 0.055667, -0.074692, -0.033773, -0.066373, -0.072957, -0.014453, 0.006514, 0.044353, 0.009422, 0.030042, -0.025112, -0.043374, 0.004158, 0.014997, -0.011885, 0.079557, 0.000254, 0.055097, 0.001957, 0.007613, -0.056718, -0.014151, 0.035779, 0.000847, 0.042372, 0.009074, 0.047158, -0.032249, -0.028753, 0.084383, -0.000611, 0.095959, -0.044415, -0.026714, -0.025018, 0.007071, 0.004668, 0.001661, 0.01327, -0.094184, -0.087851, 0.007609, 0.025067, 0.06523, -0.005388, -0.142263, 0.040626, -0.072306, 0.021183, 0.045664, -0.01112, 0.069838, 0.076592, -0.033084, -0.001217, -0.04115, -0.054527, 0.018241, -0.063748, 0.069683, 0.01249, -0.014054, 0.011415, 0.037314, -0.00673, 0.006096, -0.049711, -0.018276, -0.028685, -0.021518, 0.010703, 0.032723, 0.019165, -0.055826, -0.014348, -0.011648, -0.037114, 0.010633, 0.03387, -0.01995, 0.018377, 0.005238, 0.025569, 0.048997, 0.005415, 0.01538, 0.046936, 0.008213, -0.018738, 0.011711, -0.005081, -0.002275, -0.015276, -0.02661, 0.0032, 0.057153, -0.000039, 0.008691, 0.004147, -0.01741, 0.015189, -0.026909, 0.040937, -0.006933, -0.002956, -0.031307, -0.023994, 0.023424, -0.017146, -0.024697, -0.038881, 0.019754, -0.010689, -0.006147, -0.009071, 0.03976, -0.045561, 0.017561, 0.014706, 0.003253, 0.016594, 0.013059, -0.011397, -0.031487, 0.034103, -0.063772, 0.007268, 0.030964, 0.015292, -0.07615, -0.067002, 0.000072, -0.019, 0.018178, -0.025731, -0.001454, 0.008524, 0.317033, -0.027075, 0.000058, 0.10209, -0.009238, 0.006424, 0.009474, 0.013774, 0.027008, 0.011466, 0.031749, 0.025537, 0.054528, 0.08901, -0.025482, 0.017971, 0.074292, -0.010647, 0.05662, 0.06814, 0.093232, 0.013594, 0.03152, -0.054495, 0.045453, 0.043454, 0.025568, 0.020192, 0.018691, -0.001412, -0.029357, 0.049596, 0.010968, -0.039826, 0.079779, 0.046783, -0.010414, 0.036001, -0.036089, -0.079649, 0.051479, 0.025119, 0.021124, 0.050033, -0.040452, 0.006274, 0.000172, -0.011446, 0.010052, -0.019183, 0.010094, -0.01358, -0.00408, -0.044928, -0.046563, 0.017313, 0.023285, 0.007401, -0.021386, 0.047212, -0.015664, 0.005804, 0.032366, 0.04181, 0.00609, -0.029659, 0.056213, -0.047825, 0.016549, 0.002434, -0.006135, -0.002188, 0.055861, -0.003027, -0.005976, 0.026538, -0.041234, 0.012811, 0.025743, 0.017438, 0.007479, 0.076818, -0.013142, 0.003055, 0.007232, 0.000748, 0.017286, -0.003656, -0.020782, -0.037449, -0.005334, -0.029484, 0.005682, 0.099458, -0.010235, -0.193192, -0.011412, 0.04506, 0.101322, -0.01741, -0.042647, -0.041186, -0.009656, -0.022101, -0.035589, -0.021551, 0.000849, -0.086497, 0.011581, -0.010849, 0.000699, 0.00591, 0.037096, 0.025063, 0.020729, 0.030444, 0.005946, -0.022993, 0.067012, -0.017257, 0.033089, 0.013405, 0.007983, -0.036124, -0.007261, 0.011472, -0.04681, -0.099954, 0.065446, 0.016595, -0.017094, 0.102156, -0.024076, -0.023428, 0.067742, 0.012195, 0.055297, 0.004246, -0.020931, 0.006056, 0.007011, 0.02427, 0.022086, 0.065811, -0.01631, 0.014098, 0.073929, -0.018043, -0.011498, -0.008454, 0.05012, -0.033768, -0.043381, 0.003277, -0.050866, -0.315518, 0.016908, -0.003357, 0.007253, 0.086217, 0.026531, -0.017322, 0.004729, 0.048021, 0.041236, -0.009473, -0.02986, 0.035931, -0.009718, 0.016021, -0.010517, 0.015195, 0.043769, -0.023938, 0.053807, -0.009215, 0.012994, -0.030428, -0.043289, 0.025616, 0.014593, 0.008835, -0.009867, 0.013545, 0.018021, 0.003578, -0.016847, 0.015732, -0.027124, -0.02684, -0.007841, -0.014889, -0.040239, 0.015525, -0.031305, 0.002584, -0.175732, 0.004732, 0.018386, 0.003713, -0.0205, -0.008519, -0.068787, 0.024693, 0.004814, 0.057167, 0.048345, 0.077718, -0.032003, 0.031596, -0.035402, 0.027972, -0.029052, 0.028904, -0.030896, -0.022463, -0.012474, -0.030855, 0.016468, 0.045177, 0.018372, 0.027691, 0.056914, 0.01764, 0.126061, -0.020875, 0.037578, -0.021299, -0.020912, -0.00194, 0.049124, 0.057431, -0.020084, 0.067627, -0.011364, 0.00096, -0.040931, -0.015957, 0.063867, 0.034418, 0.011857, 0.005272, -0.002301, 0.000889, 0.08572, 0.010797, -0.008741, 0.009931, 0.004486, 0.044224, 0.026034, 0.075281, -0.014865, 0.013485, -0.005383, 0.071745, -0.041846, 0.015765, 0.027333, 0.044659, 0.045101, -0.020052, 0.017337, -0.053093, 0.036901, 0.039793, 0.023118, -0.032249, -0.004309, -0.106305, -0.034224, 0.025052, -0.016073, 0.030724, -0.018524, -0.01154, -0.020158, -0.053021, -0.014807, 0.109284, -0.012093, -0.042697, -0.043572, 0.011838, -0.015788, -0.00261, -0.021581, -0.018385, 0.017076, -0.044617, -0.059606, 0.063542, -0.066542, -0.021046, 0.011872, 0.021384, -0.016835, -0.036369, 0.017487, 0.01049, -0.03651, 0.012381, 0.015224, 0.049386, 0.005023, -0.024698, 0.043933, 0.046713, 0.015509, -0.005327, 0.021124, 0.044317, -0.021825, 0.011816, -0.054693, -0.007335, 0.003981, 0.006501, -0.009042, -0.003435, -0.114086, 0.021177, 0.021783, -0.037552, 0.047128, -0.004482, 0.005246, -0.017158, -0.016642, 0.025956, 0.02306, 0.034568, -0.004307, -0.00428, -0.032088, -0.029266, 0.080093, 0.014586, -0.074159, -0.009276, -0.064956, -0.006182, -0.007365, 0.065138, 0.040326, -0.006806, -0.064794, -0.010323, 0.057901, 0.032227, -0.052856, 0.065875, 0.029233, 0.019364, -0.004833, -0.059062, 0.008251, 0.01954, 0.004319, -0.02141]', '2026-12-04 03:33:28', '2026-12-04 03:33:28', NULL),
	(2, 2, 2, 'ViT-B-32:laion2b_s34b_b79k', 512, '[0.020163, -0.147145, 0.085475, 0.019387, -0.048627, -0.02092, 0.031647, -0.007348, 0.030257, 0.016076, 0.010491, 0.020686, -0.026755, 0.056179, 0.054445, 0.077176, -0.071597, -0.038954, -0.068571, -0.07306, -0.025035, -0.001288, 0.040695, 0.012527, 0.033429, -0.010543, -0.046885, -0.002443, 0.025084, -0.023378, 0.066634, 0.014345, 0.055961, -0.000192, -0.004088, -0.053878, -0.001972, 0.028499, -0.016921, 0.039007, 0.017428, 0.065734, -0.039436, -0.032575, 0.07716, 0.002536, 0.078954, -0.04358, -0.01674, -0.019553, 0.003681, 0.003431, 0.000512, 0.014745, -0.075571, -0.085215, 0.021764, 0.012031, 0.068621, -0.01053, -0.141689, 0.02733, -0.078405, 0.026999, 0.047664, 0.004673, 0.072732, 0.051631, -0.039843, -0.001407, -0.04162, -0.047881, 0.02178, -0.037217, 0.070021, 0.017794, -0.015018, 0.015013, 0.027027, -0.01118, 0.018528, -0.058289, -0.02832, -0.038884, -0.027855, -0.00628, 0.034939, 0.013013, -0.043337, 0.000473, -0.000867, -0.031203, 0.009476, 0.018888, -0.019734, 0.013171, -0.003621, 0.009727, 0.041572, -0.000756, 0.024478, 0.053092, 0.024938, -0.028955, 0.004838, -0.020646, 0.01567, -0.006822, -0.034535, 0.010077, 0.069389, 0.023422, 0.011035, 0.009263, -0.019757, 0.012431, -0.024804, 0.04518, -0.0122, 0.002824, -0.046114, -0.016888, 0.015179, -0.016107, -0.024072, -0.034398, 0.014997, -0.02507, -0.009658, -0.014683, 0.036987, -0.047242, 0.019762, 0.016067, 0.00533, 0.022556, 0.003779, -0.004808, -0.022761, 0.020655, -0.043579, 0.002487, 0.028857, 0.01558, -0.094834, -0.065133, 0.009272, -0.022737, 0.015319, -0.040167, -0.020613, 0.009415, 0.320172, -0.032667, 0.029156, 0.092298, 0.004164, 0.026795, 0.005687, 0.017596, 0.028434, 0.006821, 0.023302, 0.048013, 0.05475, 0.092233, -0.00553, 0.018664, 0.070859, -0.018834, 0.055079, 0.071814, 0.10414, 0.01805, 0.020376, -0.077206, 0.047658, 0.040978, 0.014751, 0.016355, -0.001429, 0.021101, -0.042849, 0.045976, 0.004392, -0.039931, 0.07168, 0.045226, -0.018349, 0.038243, -0.033337, -0.05517, 0.054268, 0.019256, 0.033037, 0.051515, -0.03117, 0.003116, -0.008533, 0.010096, 0.025435, 0.007586, -0.009933, -0.008215, -0.012671, -0.041237, -0.042399, 0.00824, 0.019826, 0.011724, -0.035944, 0.04126, -0.007985, -0.002482, 0.023495, 0.037845, 0.003056, -0.018365, 0.050878, -0.036275, 0.000142, 0.006287, 0.003482, 0.012415, 0.055783, -0.02085, -0.013994, 0.024062, -0.048713, 0.017958, 0.020423, 0.025321, 0.009963, 0.074049, -0.028042, -0.00871, 0.003862, 0.008672, 0.007773, 0.006463, -0.023011, -0.032039, 0.003585, -0.02735, 0.015583, 0.09512, -0.012328, -0.165523, -0.009782, 0.032463, 0.101577, -0.036945, -0.053782, -0.041647, -0.006011, -0.034322, -0.038295, -0.004587, -0.023115, -0.080787, -0.003867, -0.015171, 0.002835, 0.004109, 0.034328, 0.037106, 0.02648, 0.025985, 0.009227, -0.021231, 0.097939, -0.013207, 0.02628, 0.003758, 0.013318, -0.031926, -0.001713, 0.017164, -0.031586, -0.08121, 0.057376, 0.003328, -0.02036, 0.102017, -0.013389, -0.025335, 0.073828, 0.010803, 0.045219, 0.011844, -0.031009, 0.005502, -0.005421, 0.031843, 0.025651, 0.047255, -0.009679, 0.001788, 0.083643, -0.019451, -0.020567, -0.008755, 0.041243, -0.029607, -0.042022, 0.014857, -0.04826, -0.31853, 0.020461, -0.006464, 0.01228, 0.065739, 0.033428, -0.014518, 0.000414, 0.069879, 0.035858, -0.004027, -0.013919, 0.034706, -0.008779, 0.020287, -0.009564, 0.024839, 0.068459, -0.023928, 0.054364, -0.013362, 0.020855, -0.02169, -0.049714, 0.030831, 0.021024, -0.000518, -0.010384, 0.013982, 0.019797, 0.003304, 0.002492, 0.023771, -0.035366, -0.013516, -0.01074, -0.006823, -0.037698, 0.007193, -0.02812, -0.012489, -0.158897, -0.016264, 0.008904, 0.011871, 0.000648, -0.003513, -0.04919, 0.047841, 0.01113, 0.054571, 0.051788, 0.065841, -0.029995, 0.0249, -0.025956, 0.032343, -0.030233, 0.012874, -0.039439, -0.038608, -0.005501, -0.037208, 0.005699, 0.03204, 0.018998, 0.022683, 0.033597, -0.014083, 0.116312, -0.025187, 0.044552, -0.018295, -0.033371, 0.002585, 0.048285, 0.051334, -0.019689, 0.058283, -0.010021, -0.003298, -0.034567, -0.002938, 0.07185, 0.022798, 0.001235, -0.00804, -0.013859, 0.000996, 0.080347, -0.000127, -0.001586, 0.021366, -0.005524, 0.038148, 0.017183, 0.068985, -0.02471, 0.00046, 0.011867, 0.080015, -0.053137, 0.005761, 0.027873, 0.055555, 0.047126, -0.003965, 0.000074, -0.058834, 0.048854, 0.034475, 0.02292, -0.04332, -0.010544, -0.101718, -0.039753, 0.022887, -0.022089, 0.034338, -0.016232, 0.015773, -0.010355, -0.067482, -0.021373, 0.100867, -0.01446, -0.041609, -0.048256, 0.015327, -0.015129, 0.001782, -0.020542, -0.019549, 0.017688, -0.039593, -0.04552, 0.057729, -0.069079, -0.025055, 0.017223, 0.037744, -0.02049, -0.046847, 0.04019, 0.00988, -0.025312, 0.011356, 0.017588, 0.063821, 0.015357, -0.022662, 0.044233, 0.043185, 0.014862, 0.011418, 0.008004, 0.041571, -0.033364, 0.00528, -0.058991, -0.010635, -0.002424, 0.009248, -0.017949, -0.004525, -0.095433, 0.028649, 0.025474, -0.0361, 0.054972, -0.008403, -0.015477, -0.025536, -0.017237, -0.000445, 0.01328, 0.044506, -0.014899, 0.001656, -0.027629, -0.031241, 0.085236, 0.026132, -0.097447, -0.00174, -0.065496, -0.006003, -0.010635, 0.076721, 0.038605, -0.005559, -0.08412, -0.028029, 0.052027, 0.042246, -0.05787, 0.056999, 0.043008, 0.019308, -0.005984, -0.054052, -0.00048, 0.024736, -0.008588, -0.026678]', '2026-12-04 03:33:28', '2026-12-04 03:33:28', NULL),
	(3, 3, 3, 'ViT-B-32:laion2b_s34b_b79k', 512, '[0.056865, 0.069092, 0.071771, 0.030352, -0.022375, -0.005398, -0.02324, 0.00753, -0.001747, -0.055586, 0.054385, 0.03855, -0.023752, 0.084392, 0.005176, -0.009562, -0.105753, 0.017773, 0.028961, 0.025731, -0.011171, 0.065929, 0.026996, -0.002307, 0.02076, -0.032471, 0.02253, 0.020008, 0.011873, 0.015569, 0.041511, 0.016931, 0.0363, -0.001037, 0.040497, 0.005835, -0.074755, 0.010628, -0.010181, 0.004517, -0.021931, -0.003935, 0.012248, 0.018739, 0.0414, -0.042557, 0.040811, -0.011635, 0.007559, -0.022371, 0.02809, 0.01825, -0.029329, -0.039175, 0.053931, -0.060341, 0.001511, 0.050717, 0.045524, 0.007167, -0.054627, 0.001112, -0.040299, -0.024941, -0.061025, 0.019974, 0.013388, 0.025105, 0.015471, 0.030215, -0.027353, -0.020061, 0.020438, 0.045126, -0.031783, -0.028654, 0.093921, 0.009415, 0.025813, 0.042235, 0.032488, 0.036648, -0.01118, 0.023294, 0.062868, 0.010489, 0.024813, 0.007263, 0.024379, 0.019225, 0.003907, -0.038192, -0.0288, 0.015551, 0.015218, -0.023264, -0.020315, 0.001512, 0.057419, 0.013051, 0.02211, 0.010097, -0.000967, 0.020826, 0.003964, 0.022173, -0.000213, -0.061385, 0.002546, 0.009061, 0.013527, -0.011682, -0.015213, -0.001057, 0.063101, 0.050637, -0.022872, -0.035087, 0.042016, -0.033746, 0.031328, -0.037599, -0.015012, 0.011167, 0.032297, 0.027289, -0.018864, -0.031862, 0.015993, 0.004663, 0.066963, -0.034277, -0.002554, 0.018557, -0.006021, 0.042066, 0.022115, 0.005511, 0.046074, -0.003229, 0.014158, -0.010727, -0.01397, 0.021422, -0.045174, -0.017393, -0.075977, 0.00568, -0.008479, -0.048204, -0.056731, 0.030873, 0.360369, 0.036915, -0.043168, -0.010904, 0.012496, -0.010259, 0.025601, 0.02951, -0.013344, 0.028594, 0.05016, -0.055324, 0.074922, 0.098784, -0.019115, -0.054751, -0.001972, 0.010656, 0.0634, 0.047581, 0.027923, 0.030898, 0.009373, -0.132838, -0.020946, -0.031544, -0.094, 0.008126, 0.065123, -0.044441, 0.002067, -0.006756, -0.044498, -0.023489, 0.045808, 0.017586, 0.000357, -0.034459, 0.050805, -0.095207, 0.038451, 0.012812, 0.007959, 0.027107, 0.022469, 0.037665, -0.00224, 0.00171, -0.077602, 0.083968, -0.014785, -0.024294, -0.047597, 0.011214, 0.003781, 0.020349, -0.063311, 0.023247, 0.001525, 0.014924, -0.034067, -0.003004, -0.050262, 0.003603, 0.015828, 0.012019, 0.005375, -0.065817, -0.025118, -0.009268, 0.004348, -0.001557, 0.020108, 0.004582, 0.004474, -0.008306, -0.006083, -0.006402, 0.016696, 0.035505, -0.028159, 0.055572, -0.027557, -0.006216, 0.035859, 0.017498, 0.010889, 0.040202, -0.003135, 0.034485, -0.005625, -0.051652, 0.007194, 0.023443, -0.051749, -0.076171, -0.022503, -0.0269, 0.017706, 0.032088, -0.058315, -0.027372, -0.07241, -0.050702, -0.013111, 0.051637, -0.009427, -0.029591, -0.056478, -0.114555, -0.009035, 0.086795, 0.01203, 0.01548, -0.01628, -0.038102, 0.015553, -0.018501, -0.061567, -0.06657, 0.002745, 0.010679, 0.032006, -0.009735, -0.025112, -0.033264, -0.012847, -0.028021, -0.007161, 0.024053, -0.008344, 0.003521, -0.012419, -0.005079, -0.014995, 0.015924, -0.018514, -0.006712, 0.048053, -0.00218, 0.039182, -0.010704, 0.041111, 0.064962, -0.027677, -0.028445, 0.068983, 0.022578, 0.029989, -0.010692, 0.015009, 0.009853, 0.015304, -0.068124, -0.102996, -0.361491, 0.024781, 0.033275, 0.026216, 0.131426, 0.020246, -0.000487, 0.032495, -0.007699, 0.005206, -0.023283, -0.032601, 0.005728, 0.040214, 0.046045, 0.015129, -0.043969, -0.088847, -0.006163, 0.054618, 0.025995, -0.019175, 0.001142, -0.01721, 0.043276, 0.00647, 0.002912, 0.051337, -0.003411, 0.047498, -0.027721, -0.031164, 0.018002, -0.059966, 0.011078, -0.029567, 0.008697, 0.010235, 0.009175, 0.030988, 0.04805, -0.140247, -0.059604, 0.059278, -0.026908, -0.046296, -0.0443, -0.042427, -0.022893, 0.031759, 0.005501, -0.013223, -0.033948, -0.045302, 0.060082, 0.001192, 0.034624, 0.021006, -0.006179, -0.021801, -0.012048, -0.015444, 0.019885, -0.001981, 0.020755, -0.006751, 0.080972, -0.001497, 0.027305, -0.021021, -0.013586, 0.030754, 0.021159, -0.021345, -0.031087, 0.008126, 0.023645, -0.066247, 0.016393, 0.002813, 0.052063, 0.002745, 0.003559, 0.066664, -0.033008, 0.011301, 0.056715, -0.098933, 0.011133, -0.048817, -0.024567, 0.005743, 0.039984, -0.042808, -0.015667, 0.07276, 0.010584, -0.043791, 0.007999, 0.001179, 0.103443, -0.008506, -0.0555, 0.047643, 0.005551, 0.145966, 0.041756, 0.021332, -0.013024, 0.009125, -0.02332, 0.01728, -0.03999, -0.043993, -0.060491, 0.049883, 0.050475, -0.030032, 0.050664, -0.020712, -0.004448, 0.030875, -0.029324, -0.011685, 0.090267, -0.024084, 0.04658, 0.029495, 0.006426, 0.000047, 0.031116, 0.084647, 0.037171, 0.01054, -0.01927, 0.001946, -0.01795, -0.009193, -0.050264, -0.066839, 0.013344, -0.059783, 0.014104, -0.039329, 0.004742, -0.041412, -0.003089, 0.008493, 0.018947, -0.006056, 0.041621, 0.043278, 0.048642, 0.001665, -0.006537, 0.003174, 0.031448, 0.031922, -0.005749, 0.016745, 0.025757, -0.013551, -0.017708, 0.011392, -0.025132, -0.016203, -0.011887, 0.006629, 0.137113, 0.032773, 0.005548, 0.014838, -0.025729, -0.004747, -0.055756, 0.058244, -0.030447, 0.01432, -0.044592, 0.020884, -0.032668, 0.022238, -0.026457, -0.047897, -0.003378, 0.030181, 0.025068, -0.015738, 0.053187, 0.02255, 0.046108, -0.025726, 0.006019, 0.0517, 0.033973, 0.041428, 0.049875, -0.051823, -0.034293, -0.023504, -0.037397, 0.007697, -0.014967, -0.006437, -0.039895]', '2026-12-04 03:33:28', '2026-12-04 03:33:28', NULL),
	(4, 4, 4, 'ViT-B-32:laion2b_s34b_b79k', 512, '[0.036193, 0.04677, 0.012729, 0.012441, -0.013304, 0.02392, -0.016031, 0.00162, 0.01138, -0.064927, 0.04866, 0.033469, -0.024671, 0.063666, -0.003544, 0.002937, -0.091916, 0.005964, 0.024876, 0.03843, -0.000347, 0.085065, 0.004405, -0.001106, 0.014934, -0.018393, 0.036228, 0.024911, -0.007582, 0.007864, 0.038069, 0.011421, 0.029484, 0.003047, 0.025051, 0.024425, -0.057377, 0.016446, -0.011696, -0.01394, -0.008114, -0.002361, 0.004618, 0.016897, 0.034722, -0.034028, 0.029561, -0.011917, 0.010603, -0.035978, 0.02285, 0.033228, -0.042511, -0.039352, 0.031529, -0.04339, -0.000101, 0.043606, 0.029279, -0.003031, -0.024408, -0.003421, -0.025875, -0.028507, -0.057521, 0.017787, 0.02044, -0.024561, 0.016034, 0.026356, -0.022689, -0.033604, 0.019584, 0.060908, -0.040756, -0.048016, 0.088352, 0.005873, 0.025357, 0.050212, 0.027972, 0.026116, -0.010447, 0.019405, 0.060071, -0.006019, 0.026082, 0.018562, 0.008131, 0.033706, -0.002057, -0.044589, -0.007461, 0.014728, 0.027326, -0.025658, -0.029402, -0.009866, 0.045533, 0.019472, 0.02239, 0.014851, -0.006886, 0.043035, -0.008718, 0.031644, 0.010052, -0.076611, 0.019261, 0.00961, -0.012192, -0.011402, -0.02595, -0.014552, 0.04904, 0.08287, -0.019936, -0.042084, 0.045723, 0.006472, 0.01542, -0.027534, -0.018956, 0.008865, 0.037193, 0.019106, -0.01652, -0.012437, 0.011926, 0.023835, 0.067423, -0.016761, -0.005531, 0.023634, 0.00008, 0.022404, 0.041143, 0.009195, 0.033446, -0.023208, 0.042383, -0.009281, -0.015472, 0.016327, -0.007959, -0.034355, -0.082016, -0.018194, -0.013643, -0.032349, -0.063168, 0.034577, 0.379077, 0.037087, -0.027474, -0.003508, 0.012895, -0.000205, 0.013414, 0.039955, -0.006506, 0.037406, 0.052875, -0.043517, 0.049094, 0.114048, -0.009223, -0.049397, -0.013772, 0.007762, 0.068211, 0.030094, 0.024905, 0.038996, 0.020014, -0.136347, -0.015179, -0.026049, -0.176087, 0.04022, 0.048048, -0.046774, -0.006999, -0.027575, -0.035917, -0.015611, 0.041344, 0.01681, 0.00369, -0.022339, 0.058378, -0.090645, 0.038314, 0.02057, 0.002149, 0.01321, 0.027515, 0.043903, -0.00808, 0.003505, -0.102609, 0.108615, -0.026642, -0.005235, -0.032675, 0.020693, -0.013236, 0.016648, -0.070346, 0.026091, -0.006762, 0.012523, -0.025572, 0.015327, -0.054358, -0.004163, 0.028651, 0.004987, -0.000383, -0.062248, -0.032493, -0.008806, -0.002771, 0.011612, 0.035283, 0.010227, -0.007952, -0.004588, -0.008082, -0.011887, 0.010206, 0.049159, -0.031178, 0.051318, -0.019511, -0.013778, 0.058721, 0.031724, 0.014356, 0.037301, 0.031186, 0.047688, 0.017729, -0.065619, 0.002609, 0.035574, -0.046442, -0.081161, -0.026435, -0.026002, 0.0122, 0.032132, -0.059051, -0.02273, -0.061449, -0.045639, 0.020491, 0.052726, -0.005582, -0.001255, -0.057589, -0.095177, -0.030026, 0.097788, 0.00926, -0.00934, -0.01842, -0.027663, 0, -0.017341, -0.036158, -0.070051, 0.015661, 0.02532, 0.03572, -0.014293, -0.029257, -0.046775, -0.007409, -0.010042, -0.013018, 0.042312, -0.005461, -0.013721, -0.006004, -0.002346, -0.008686, 0.031618, -0.024115, 0.004245, 0.021128, 0.020685, 0.030023, -0.028561, 0.036003, 0.059141, -0.041484, -0.038543, 0.042771, 0.020329, 0.007863, -0.022213, 0.013768, 0.00529, 0.014792, -0.058554, -0.094269, -0.379863, 0.014756, 0.031148, 0.004418, 0.131031, 0.025321, 0.003576, 0.024999, -0.003821, 0.004587, -0.032755, -0.041521, -0.004683, 0.0286, 0.032041, 0.022391, -0.017494, -0.076905, 0.001257, 0.056217, 0.007123, -0.014118, 0.010246, -0.018197, 0.026992, 0.01285, 0.009167, 0.041538, -0.008182, 0.034168, -0.018513, -0.032085, 0.013665, -0.072842, -0.001869, -0.034848, 0.02049, 0.016697, -0.006988, 0.023849, 0.043973, -0.11629, -0.067711, 0.012692, -0.047814, -0.032656, -0.038898, -0.037206, -0.014774, 0.02012, -0.017942, -0.020626, -0.033015, -0.056398, 0.043093, 0.003256, 0.027309, 0.037083, -0.01122, -0.032897, -0.007438, -0.006636, 0.027719, -0.003342, -0.000691, -0.006509, 0.06788, 0.018308, -0.016763, -0.021762, -0.020434, 0.037155, 0.039987, -0.042468, -0.030306, 0.004041, 0.012114, -0.059555, 0.001053, -0.000953, 0.052166, -0.000135, 0.003323, 0.063377, -0.01541, 0.008757, 0.052011, -0.064445, 0.020114, -0.071014, -0.016073, 0.011777, 0.034885, -0.048365, -0.018651, 0.066514, 0.008334, -0.036467, 0.025001, 0.00182, 0.086617, -0.021179, -0.053478, 0.039494, -0.015996, 0.164546, 0.033101, 0.021186, -0.021221, 0.027783, -0.031377, 0.014619, -0.041254, -0.04716, -0.028415, 0.064166, 0.046939, -0.026199, 0.019921, -0.006651, -0.005783, 0.051811, -0.005784, -0.008068, 0.073547, -0.021054, 0.04395, 0.011585, 0.011089, -0.004038, 0.0237, 0.066796, 0.019588, 0.018267, -0.007633, -0.021132, -0.019219, -0.002622, -0.05358, -0.063292, -0.006295, -0.081263, 0.011182, -0.019817, -0.010643, -0.030759, -0.009621, 0.008971, 0.036055, 0.022757, 0.045634, 0.039496, 0.045805, 0.020568, -0.003016, 0.008519, 0.01568, 0.007763, 0.003367, 0.00789, 0.027447, -0.015291, 0.020643, 0.02253, -0.014297, -0.016337, -0.011976, 0.00645, 0.10639, 0.018197, 0.004941, -0.003592, -0.030992, -0.003029, -0.05485, 0.05085, -0.003481, 0.012908, -0.045393, 0.048337, -0.018239, 0.028022, -0.011595, -0.042674, -0.007517, 0.010802, 0.017183, -0.005496, 0.060287, 0.024835, 0.043319, -0.036624, 0.018001, 0.050175, 0.042984, 0.045836, 0.009595, -0.043564, -0.040519, -0.018611, -0.057429, -0.009316, -0.012854, -0.018361, -0.04819]', '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(5, 5, 5, 'ViT-B-32:laion2b_s34b_b79k', 512, '[0.014934, -0.063075, 0.047074, -0.011613, 0.012396, -0.022037, -0.018457, -0.02974, -0.029618, 0.041698, -0.022793, 0.002711, 0.003056, -0.020931, -0.00409, 0.053246, -0.101205, -0.008724, -0.007784, 0.002852, -0.0194, -0.083743, 0.027015, 0.014596, -0.016238, -0.115367, -0.046585, 0.005956, 0.021888, 0.063208, 0.137292, -0.017503, 0.00561, 0.038191, -0.023151, -0.088626, -0.047188, 0.000871, 0.002538, 0.026396, -0.030511, 0.013748, -0.003626, 0.023332, 0.01762, -0.007769, 0.040964, 0.001497, -0.055612, -0.001413, 0.00415, 0.029349, 0.001748, 0.028137, -0.080081, 0.014029, -0.004401, -0.023299, -0.007972, -0.049981, -0.030649, -0.047754, -0.021819, 0.04028, -0.02281, -0.011608, 0.041699, 0.080464, -0.071856, -0.023337, -0.03524, 0.034895, 0.014162, -0.056743, 0.040978, -0.034902, 0.064503, 0.009025, 0.047859, -0.008916, -0.046969, 0.036008, -0.045404, -0.00864, 0.029641, 0.014176, 0.068057, -0.055402, 0.009477, 0.024687, -0.017021, 0.001733, -0.021739, -0.015947, 0.010273, -0.000392, -0.040938, 0.000965, 0.012897, 0.047176, 0.01828, 0.025699, 0.033274, -0.002777, 0.010768, 0.02493, 0.007315, 0.052, -0.045521, 0.054627, 0.031227, 0.002756, -0.055096, -0.009909, 0.017638, 0.03749, 0.045017, -0.00826, 0.009821, -0.061499, 0.021447, 0.000823, 0.004469, 0.035263, 0.02239, 0.035035, -0.017636, -0.021555, 0.014546, -0.01421, 0.038689, -0.062806, 0.063757, -0.004637, -0.021981, -0.045727, -0.030802, 0.046574, 0.045625, -0.044626, -0.001948, 0.033773, -0.010957, 0.030496, -0.043057, -0.022161, -0.027802, 0.06553, 0.02784, -0.023184, 0.005175, -0.044253, 0.332281, 0.016386, -0.0053, 0.035933, 0.010136, 0.025794, -0.016544, -0.036852, 0.013569, 0.027528, 0.007182, -0.010402, -0.037765, 0.00099, -0.042091, -0.037249, -0.009885, -0.000552, 0.020879, 0.011926, 0.076779, 0.035766, 0.011065, 0.101321, 0.059876, 0.004766, -0.048857, 0.009068, -0.030161, -0.018983, 0.036942, 0.016934, 0.01235, -0.036063, 0.043542, 0.018269, -0.030951, 0.053963, -0.004522, -0.137958, -0.063625, 0.033436, 0.050364, 0.066148, -0.026278, 0.048419, -0.020443, -0.061639, 0.016848, -0.152014, 0.00244, -0.017648, -0.008511, -0.029684, -0.023477, 0.030472, -0.020029, -0.061874, -0.012669, -0.080143, -0.033242, 0.021055, 0.003472, 0.029538, 0.027044, -0.039972, 0.02331, 0.023364, 0.005413, -0.029204, 0.022985, -0.071206, -0.03202, -0.039754, -0.006165, 0.007573, -0.021102, 0.002209, 0.084032, 0.00087, 0.026962, -0.011874, -0.01297, 0.0249, -0.034429, 0.014838, -0.008341, 0.020588, 0.013449, -0.024648, -0.009466, -0.00812, 0.024383, 0.042258, -0.037487, -0.112943, 0.080346, -0.001417, 0.048738, 0.013508, -0.025228, -0.035207, -0.025356, -0.004642, 0.017026, 0.014503, -0.06799, -0.084893, -0.025548, 0.00992, -0.002751, -0.023505, 0.041961, -0.02798, -0.000567, 0.015012, 0.006918, -0.009111, -0.075688, -0.043112, -0.033971, 0.030134, -0.046765, -0.023351, 0.010676, 0.038275, -0.019314, -0.034204, 0.000623, 0.004379, 0.002237, 0.004725, 0.019717, -0.017188, 0.054542, -0.03277, 0.02065, -0.049584, 0.061698, -0.020352, 0.006333, -0.000274, -0.04112, -0.000799, -0.100869, -0.02877, 0.024397, 0.042971, 0.021156, -0.049477, -0.034467, -0.004553, 0.03995, 0.034045, -0.023138, -0.330594, 0.009022, 0.05967, 0.044729, 0.078825, 0.045632, 0.036243, -0.021566, -0.048155, -0.001617, -0.034499, -0.035472, -0.051036, -0.022684, 0.00966, 0.029349, 0.002118, 0.016388, -0.021908, 0.038014, 0.033087, -0.006478, 0.01133, -0.03165, 0.011262, -0.001261, -0.023661, 0.038766, 0.016885, 0.027733, -0.003778, -0.070076, -0.023702, 0.000352, -0.00116, -0.045138, 0.02082, 0.034497, -0.066124, -0.007502, 0.055981, -0.026232, 0.039305, -0.031687, -0.000213, 0.030894, 0.038974, -0.10072, 0.002234, 0.008851, 0.035284, 0.005082, -0.006484, -0.051544, 0.05787, -0.016066, -0.006986, 0.01079, -0.002006, -0.075263, -0.008945, 0.001751, -0.050916, -0.044774, 0.125125, 0.002995, 0.02691, 0.029922, 0.00437, 0.049081, 0.007447, -0.002446, 0.012676, 0.019025, -0.039556, -0.00881, 0.040536, -0.037325, 0.069316, 0.008636, 0.017952, -0.018067, -0.020506, 0.011782, -0.048896, 0.003739, -0.006451, -0.090449, -0.002888, 0.096986, 0.025176, 0.005904, 0.021248, -0.028293, 0.042889, 0.015256, 0.005417, -0.001168, 0.010828, -0.02962, 0.023722, -0.008762, 0.000197, 0.032249, -0.028795, -0.076388, -0.03564, -0.006124, -0.005536, -0.089305, 0.030613, -0.001251, -0.016476, -0.008479, -0.095618, -0.049115, 0.040554, 0.048755, 0.04303, -0.022995, -0.033576, -0.051101, -0.035423, -0.049289, 0.202093, 0.02328, -0.022911, 0.004732, -0.038039, 0.009072, -0.018974, 0.018298, 0.018815, -0.008513, -0.086616, 0.033946, -0.008508, -0.008924, -0.031568, -0.051282, -0.007032, -0.02653, 0.052156, 0.022788, 0.003557, -0.04442, 0.046839, -0.007313, -0.015429, -0.039651, 0.025029, 0.038955, 0.038103, -0.054203, 0.087224, -0.06746, -0.002612, 0.031613, 0.061611, 0.008994, 0.005313, 0.019984, -0.032764, -0.079963, -0.017002, -0.007687, 0.008622, 0.034419, 0.006215, 0.073923, 0.037387, 0.030654, -0.018721, 0.021966, -0.015264, 0.025702, -0.021487, -0.023187, 0.022005, -0.002783, -0.031057, 0.020943, -0.000477, 0.0349, 0.027517, -0.025638, -0.004181, 0.003728, 0.05476, 0.019472, 0.023134, -0.069614, -0.003513, -0.006271, -0.035424, 0.032199, 0.050756, 0.004572, -0.040674, 0.008323, -0.030913, 0.029222, 0.029346, 0.015217, -0.053705]', '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(6, 6, 6, 'ViT-B-32:laion2b_s34b_b79k', 512, '[-0.00425, -0.075835, 0.040602, -0.033611, 0.022543, -0.004466, -0.023447, -0.029871, -0.019901, 0.061236, -0.01397, 0.0113, -0.002184, -0.024932, -0.012084, 0.069535, -0.086584, -0.016109, -0.023875, -0.010117, -0.012757, -0.088945, 0.020962, 0.008444, -0.027316, -0.122872, -0.048, 0.015622, 0.031627, 0.070998, 0.124757, -0.037446, 0.000696, 0.022238, -0.03626, -0.090618, -0.041445, -0.029824, -0.010332, 0.013985, -0.026322, 0.029626, -0.006355, 0.031701, 0.006592, -0.001142, 0.041078, -0.0149, -0.063171, 0.004683, 0.006696, -0.004881, 0.003051, 0.025567, -0.075794, 0.009937, -0.009548, -0.022867, 0.002338, -0.029682, -0.035578, -0.037699, -0.021809, 0.041988, -0.004161, -0.000643, 0.043209, 0.045572, -0.065378, -0.021003, -0.032933, 0.028777, 0.009578, -0.047204, 0.051986, -0.076047, 0.025408, 0.017757, 0.035998, -0.020727, -0.040235, 0.027647, -0.049476, -0.005367, 0.031702, 0.008912, 0.062738, -0.046657, -0.005069, 0.051173, -0.006138, -0.012937, -0.022749, -0.013248, -0.006915, -0.013012, -0.05, -0.01255, 0.005865, 0.028003, 0.031222, 0.026354, 0.027463, 0.007184, 0.01812, 0.019658, 0.009408, 0.059867, -0.048609, 0.044514, 0.029555, 0.009178, -0.046803, -0.012341, 0.000528, 0.043647, 0.024973, 0.014079, 0.008942, -0.022394, 0.01021, 0.008926, 0.001124, 0.039968, 0.005638, 0.034432, -0.025396, -0.023702, -0.004362, -0.003844, 0.025567, -0.052794, 0.052856, -0.006008, -0.002731, -0.036989, -0.033601, 0.050216, 0.054508, -0.048867, 0.010102, 0.01774, 0.008887, 0.042734, -0.049201, -0.031861, -0.034965, 0.060992, 0.005687, -0.025249, -0.015283, -0.037356, 0.371885, 0.03094, -0.006598, 0.022114, 0.012031, 0.017371, -0.015208, -0.031069, 0.027391, 0.028649, 0.006905, -0.018135, -0.046895, -0.0103, -0.02655, -0.01959, -0.029057, -0.009747, 0.034606, 0.00791, 0.073138, 0.025645, 0.001841, 0.07058, 0.057049, 0.038478, -0.040946, 0.016546, -0.042724, -0.003159, 0.029036, 0.012696, 0.014892, -0.014024, 0.050804, 0.027511, -0.022388, 0.036276, -0.026004, -0.139598, -0.044844, 0.045039, 0.056671, 0.076123, -0.015971, 0.037797, -0.029177, -0.044616, 0.029994, -0.143105, 0.0185, -0.01213, -0.029312, -0.015319, -0.021463, 0.05752, -0.025495, -0.055352, -0.023766, -0.060919, -0.026187, 0.00907, -0.004744, 0.022773, 0.038908, -0.021989, 0.029993, 0.038145, -0.016399, -0.01891, 0.021873, -0.051462, -0.012269, -0.040651, -0.008665, 0.028592, -0.043082, 0.010508, 0.065879, 0.009961, 0.016178, -0.016031, -0.009071, 0.02707, -0.011451, 0.015044, -0.00513, 0.013691, 0.015785, -0.026378, -0.007084, -0.017751, 0.019986, 0.042604, -0.035084, -0.111786, 0.096857, 0.029321, 0.036376, 0.004902, -0.044938, -0.0329, -0.039601, 0.00856, 0.019808, 0.012596, -0.091846, -0.067838, -0.018283, 0.02497, -0.02906, -0.002142, 0.034402, -0.045664, -0.014376, 0.02253, 0.013287, 0.011536, -0.064825, -0.038279, -0.028417, 0.022476, -0.051208, -0.003113, 0.01228, 0.015182, -0.021115, -0.006612, 0.006111, 0.001483, 0.009454, -0.000775, 0.008003, -0.013551, 0.051426, -0.044502, 0.01857, -0.031458, 0.053882, -0.019771, -0.010086, 0.002216, -0.040232, -0.013222, -0.103679, -0.044251, 0.004545, 0.044893, 0.049612, -0.061525, -0.037091, -0.006217, 0.039026, 0.051176, 0.00384, -0.369042, 0.000423, 0.059087, 0.065884, 0.077032, 0.050283, 0.039085, -0.036449, -0.037639, -0.00004, -0.045807, -0.031056, -0.061414, -0.037515, 0.012534, 0.019025, 0.021006, 0.014457, -0.004293, 0.049943, 0.014589, 0.001366, 0.005079, -0.037467, 0.002925, -0.001076, -0.028357, 0.032757, 0.02337, 0.020041, -0.012233, -0.049984, -0.034541, -0.00223, -0.007654, -0.069732, 0.033343, 0.051036, -0.04591, -0.014183, 0.045627, -0.026939, 0.028882, -0.019018, -0.01848, 0.027502, 0.034494, -0.053336, 0.023501, 0.005481, 0.009705, 0.005839, -0.00777, -0.056071, 0.034622, -0.034593, 0.0052, 0.025695, 0.007579, -0.084266, 0.002626, 0.035794, -0.045319, -0.022016, 0.099653, -0.003064, 0.026651, 0.024876, -0.001386, 0.041898, 0.000561, 0.011874, -0.001068, -0.007275, -0.030312, -0.007492, 0.040073, -0.022749, 0.057181, -0.00027, 0.015787, -0.029919, -0.018337, 0.005468, -0.032384, 0.005766, -0.012461, -0.101808, 0.011464, 0.064851, 0.017943, 0.001171, 0.018748, -0.026646, 0.046151, 0.005465, 0.002317, -0.000981, 0.02356, -0.004021, 0.009228, -0.014531, -0.00959, 0.03741, -0.017811, -0.075529, -0.046512, -0.001527, -0.01304, -0.074389, 0.025622, -0.010781, -0.010806, -0.010457, -0.089186, -0.045999, 0.03884, 0.040475, 0.040714, -0.030775, -0.010304, -0.029466, -0.040078, -0.06994, 0.202502, 0.023278, -0.033345, 0.001771, -0.022269, 0.006591, -0.047414, 0.006562, 0.026274, -0.012425, -0.087489, 0.017048, -0.003555, 0.007628, -0.031621, -0.031963, -0.013844, 0.010629, 0.046151, 0.043442, 0.00153, -0.039037, 0.046133, -0.003034, -0.00726, -0.018619, 0.013448, 0.025814, 0.022244, -0.0418, 0.075013, -0.034827, 0.007793, 0.013374, 0.070258, 0.000606, 0.028546, 0.019232, 0.002198, -0.071505, -0.012722, -0.016646, -0.006205, 0.050148, -0.0101, 0.066029, 0.040567, 0.017905, -0.005966, 0.038633, -0.032846, 0.012307, 0.007792, -0.030412, 0.024782, 0.015824, -0.013865, 0.021001, 0.017104, -0.038425, 0.037364, -0.009682, -0.008675, 0.01357, 0.024239, 0.015897, 0.018658, -0.081948, -0.00378, 0.003512, -0.020319, 0.007754, 0.042799, 0.004487, -0.05005, 0.025895, -0.045787, 0.017819, 0.026545, 0.018513, -0.064473]', '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(7, 7, 7, 'ViT-B-32:laion2b_s34b_b79k', 512, '[0.070841, -0.043507, 0.101363, -0.004966, 0.034248, -0.038392, -0.000142, 0.021491, -0.005165, 0.007423, 0.028169, -0.042957, 0.023746, -0.000746, 0.036909, -0.000605, -0.065396, -0.0131, -0.055826, -0.028991, -0.038705, -0.003826, -0.037818, -0.008043, 0.018072, -0.036285, 0.025043, -0.039696, 0.034023, 0.037789, 0.033657, -0.013585, -0.003695, -0.024989, 0.037656, 0.000129, -0.019864, 0.008527, 0.00499, 0.049321, 0.004286, -0.014422, 0.019731, -0.003482, 0.002773, -0.03828, 0.010808, 0.014089, -0.003907, -0.021038, 0.03, -0.031167, 0.005429, 0.044285, -0.077211, -0.071573, -0.014332, -0.045325, 0.019379, 0.010685, -0.097453, -0.042772, -0.042992, 0.034035, -0.042311, 0.006236, -0.024792, 0.01889, -0.001955, -0.04182, -0.029419, 0.0395, 0.051273, 0.034514, -0.000872, 0.038447, -0.040073, 0.008872, -0.002516, 0.036713, 0.043527, -0.01414, -0.011962, 0.036691, 0.024004, 0.046267, -0.029061, -0.042405, 0.001162, -0.05062, -0.003271, 0.002993, -0.010376, 0.01838, -0.052969, 0.014221, -0.019695, 0.01979, 0.008834, -0.021362, -0.031016, -0.009789, -0.00484, -0.009812, 0.021183, -0.004175, 0.050097, 0.049049, -0.056451, 0.048424, -0.019795, -0.047985, -0.043312, 0.007201, 0.049168, 0.020163, 0.011979, 0.006358, -0.013669, 0.056929, 0.018806, 0.042395, 0.000362, 0.019655, -0.048387, 0.028459, -0.02564, 0.002447, 0.022608, 0.025106, 0.004979, -0.000021, -0.003495, 0.033901, 0.009066, 0.097775, -0.028525, 0.025348, -0.050821, -0.000654, -0.021278, 0.019279, 0.002023, 0.019923, -0.063125, -0.081073, -0.02869, 0.048088, -0.060805, 0.009512, 0.001255, -0.03941, 0.406149, 0.010916, -0.002396, 0.027866, 0.007441, 0.018401, 0.044869, -0.010166, 0.002719, 0.072357, -0.005439, -0.024794, -0.000305, 0.053422, 0.02492, -0.029766, 0.062363, -0.013189, 0.032686, 0.012201, -0.02141, 0.017914, 0.019038, -0.094986, -0.010099, -0.023897, 0.008473, -0.060605, -0.026739, -0.037069, -0.033137, 0.045209, -0.014994, -0.034729, 0.050146, 0.022411, -0.019147, -0.045334, 0.063865, -0.116817, -0.040135, 0.013391, 0.052359, 0.043548, -0.011829, 0.082132, 0.049883, -0.032292, 0.061051, -0.029344, 0.021049, -0.044409, 0.031641, -0.037552, -0.012115, -0.023375, 0.018358, -0.042109, -0.026164, 0.00886, 0.04571, -0.054279, -0.013014, 0.046208, 0.029502, -0.002332, 0.040214, -0.054228, 0.048777, -0.028252, -0.012089, 0.000285, -0.01059, 0.035565, 0.00395, -0.002464, 0.010518, 0.009303, -0.010789, -0.019946, 0.022648, 0.07149, -0.043624, 0.007747, -0.010229, 0.01808, -0.006631, 0.0581, 0.043718, -0.027768, -0.05116, -0.015979, -0.008529, 0.020426, 0.015184, -0.12008, -0.055832, -0.069394, 0.029883, -0.030181, -0.042084, -0.029485, -0.007723, 0.007739, -0.01156, 0.02126, 0.052101, -0.020001, -0.031949, -0.060665, 0.013431, 0.020789, -0.013376, 0.019881, 0.004219, 0.01862, 0.039692, -0.056621, -0.08334, -0.072386, -0.02849, 0.041705, -0.02132, -0.028032, 0.005314, 0.044853, 0.022375, -0.018458, 0.059209, -0.015627, -0.015665, 0.017766, -0.014839, -0.006201, 0.014778, -0.009807, 0.016811, 0.016175, 0.009465, -0.015701, 0.016752, 0.052882, 0.037471, 0.025708, 0.026957, -0.063271, 0.001939, 0.025593, 0.096274, -0.010359, -0.054978, 0.000694, 0.088038, -0.020008, -0.023828, -0.404579, 0.015414, 0.00501, 0.007753, 0.077067, -0.016803, 0.029012, 0.001864, 0.062274, 0.025232, 0.034027, -0.028969, -0.015637, 0.019695, 0.000379, -0.022661, 0.008727, -0.022626, 0.048324, 0.050706, 0.045951, 0.019111, 0.014379, -0.019521, 0.017731, 0.003845, -0.006762, 0.026332, -0.003117, 0.025342, -0.003927, 0.022906, 0.036855, -0.024667, -0.006785, 0.035202, -0.027516, 0.018466, 0.000852, 0.042727, 0.032102, -0.052589, -0.033394, 0.003155, 0.015999, -0.005886, 0.021998, -0.089879, -0.02231, 0.025557, 0.051536, -0.0105, 0.050896, -0.000098, 0.037965, 0.003554, -0.008213, -0.032554, -0.023954, -0.051058, 0.054528, 0.060449, -0.054834, 0.046744, 0.035116, -0.005151, 0.04518, 0.033956, 0.028207, 0.030156, 0.00403, 0.020143, -0.009298, 0.031132, 0.051092, 0.019183, 0.009169, -0.035361, 0.051694, 0.013517, 0.010916, 0.011344, 0.012133, 0.04653, -0.00122, -0.005677, -0.00208, -0.084618, -0.041266, -0.033367, -0.020144, 0.061124, -0.016101, 0.008823, 0.026692, -0.023476, 0.034519, 0.004667, -0.002776, -0.023328, 0.030368, -0.001898, 0.013881, 0.004378, 0.000749, 0.064816, 0.029309, 0.02024, -0.042059, -0.007054, -0.058067, -0.009258, -0.057473, -0.010184, -0.079257, -0.033945, -0.005425, -0.019538, 0.040352, -0.007661, -0.036244, 0.000116, 0.009488, 0.010073, 0.011602, -0.003832, -0.013368, -0.067549, 0.00357, -0.002171, -0.012001, 0.005073, 0.005544, 0.003488, 0.011635, -0.01235, -0.050956, 0.006217, 0.034563, -0.073828, 0.007844, -0.065218, 0.002665, -0.028765, 0.047593, -0.047217, 0.010146, 0.020101, -0.033883, 0.031187, 0.017879, 0.072441, -0.011398, 0.00042, -0.044603, -0.065449, 0.030546, 0.040024, -0.018673, -0.023318, -0.028764, -0.03272, -0.042364, 0.025248, 0.011212, 0.008764, 0.00439, -0.07394, 0.097017, 0.025967, 0.056113, 0.056155, -0.031954, -0.02405, -0.031525, 0.029492, -0.005167, -0.048493, -0.039507, -0.05222, -0.017413, -0.004847, -0.059447, -0.15646, -0.054816, -0.016279, 0.041753, -0.022274, 0.051829, 0.002413, -0.03247, -0.048022, -0.073624, -0.015464, 0.006894, -0.026759, -0.011449, 0.019636, 0.025142, -0.003295, 0.058511, -0.025185, 0.021837, 0.024692, 0.017414]', '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(8, 8, 8, 'ViT-B-32:laion2b_s34b_b79k', 512, '[0.054906, 0.03155, 0.064102, -0.003691, 0.059665, -0.020798, -0.005629, 0.015385, 0.002359, -0.00486, 0.023217, -0.05663, 0.005969, -0.002638, 0.030633, 0.008922, -0.053553, -0.00702, -0.028006, -0.020162, -0.024209, 0.004753, -0.03296, -0.002664, 0.013614, -0.025142, 0.041, -0.0397, 0.020384, 0.053618, 0.005586, -0.028475, -0.008215, -0.036513, 0.024977, -0.000196, 0.015155, -0.001112, 0.005268, 0.028582, 0.026108, -0.014803, 0.034521, -0.013087, 0.002447, -0.029007, 0.002112, 0.010245, 0.010046, -0.01458, 0.055274, -0.052767, 0.001125, 0.058361, -0.109249, -0.059719, -0.002384, -0.06133, 0.016344, 0.011115, -0.080795, -0.022831, -0.042527, 0.033534, -0.019388, 0.039393, -0.030017, -0.023851, -0.001198, -0.041001, -0.024905, 0.028995, 0.062868, 0.050836, 0.020368, 0.032128, -0.033375, 0.008441, 0.02746, 0.029069, 0.033999, -0.031048, 0.021548, 0.03067, 0.017406, 0.056533, -0.040539, -0.024975, 0.013854, -0.046011, -0.011654, 0.004204, -0.001345, 0.011227, -0.045863, 0.031219, -0.011102, 0.00743, 0.02357, -0.017951, -0.038027, -0.009215, -0.005264, -0.008705, 0.00527, 0.002232, 0.070879, 0.03378, -0.026577, 0.018763, -0.056563, -0.04344, -0.033897, 0.004933, 0.041067, 0.056115, 0.002132, 0.000432, -0.011127, 0.03493, 0.009249, 0.045691, -0.016227, 0.012038, -0.038707, 0.031621, -0.049878, 0.008349, 0.025736, 0.0454, -0.007467, 0.009745, -0.006051, 0.017357, 0.028247, 0.064678, -0.008352, 0.032142, -0.01799, -0.015142, -0.004566, 0.035481, 0.00608, 0.040859, -0.034871, -0.08176, -0.027038, 0.047441, -0.057371, 0.02245, 0.000741, -0.030062, 0.413391, 0.022927, -0.010512, 0.017988, 0.004147, 0.011619, 0.029243, 0.006845, 0.007843, 0.058501, -0.001432, -0.026644, -0.016614, 0.045096, 0.056188, -0.03933, 0.068989, -0.012304, 0.021758, 0.01129, -0.014134, 0.021869, 0.022195, -0.081924, -0.031906, -0.016058, -0.076451, -0.049126, -0.039985, -0.039303, -0.017612, 0.064004, -0.004391, 0.000148, 0.048524, 0.024134, -0.021558, -0.033131, 0.049071, -0.095223, -0.05215, 0.02047, 0.040167, 0.007352, -0.004252, 0.075282, 0.048246, -0.025994, 0.029534, 0.01141, 0.014585, -0.028826, 0.037765, -0.028422, -0.026637, -0.029531, 0.013422, -0.021171, -0.029897, 0.022748, 0.04705, -0.057722, -0.037506, 0.014716, 0.041492, -0.003298, 0.021082, -0.060769, 0.021479, -0.038408, -0.031335, -0.003016, 0.001918, 0.026079, 0.016775, -0.005087, 0.016598, 0.014379, -0.007689, -0.002859, 0.019116, 0.051974, -0.023348, -0.000118, -0.015376, 0.021465, -0.022777, 0.050752, 0.033249, -0.020488, -0.035752, -0.029143, -0.012566, -0.005677, 0.027455, -0.143448, -0.064121, -0.072247, 0.064062, -0.013262, -0.015229, -0.024996, 0.026514, 0.028054, 0.000761, 0.005169, 0.060973, -0.010491, -0.029972, -0.037139, -0.007525, 0.050469, -0.025375, 0.025859, 0.008218, 0.021334, 0.021121, -0.041109, -0.090789, -0.049898, -0.013993, 0.051952, -0.023148, -0.017358, 0.008725, 0.017657, 0.022402, -0.016524, 0.068185, -0.023741, -0.01205, 0.027174, -0.011721, -0.006022, 0.025257, -0.018576, 0.009315, 0.00905, -0.005744, -0.013743, -0.004329, 0.040358, 0.038382, 0.014178, 0.025519, -0.058928, -0.004907, 0.006199, 0.15994, -0.026399, -0.072298, 0.000919, 0.111463, -0.006634, -0.017135, -0.411721, 0.000864, -0.011432, -0.002062, 0.07371, -0.019065, 0.050609, 0.002333, 0.042619, 0.036069, 0.04391, -0.041418, -0.022893, 0.024036, -0.011843, -0.012221, 0.000824, -0.009941, 0.040583, 0.037527, 0.038484, 0.020134, 0.024495, 0.00104, 0.00003, -0.01463, -0.018241, 0.007348, -0.016837, 0.017051, 0.003812, 0.038803, 0.0268, -0.031435, -0.013122, 0.045825, -0.034846, 0.003452, -0.010971, 0.035847, 0.008469, -0.022947, -0.056583, -0.048975, 0.001659, 0.02102, 0.020295, -0.074601, -0.010984, 0.04197, 0.035734, -0.016677, 0.048155, 0.003898, 0.029225, 0.004715, 0.00101, -0.013356, -0.040805, -0.06979, 0.060792, 0.058814, -0.023076, 0.062853, 0.018282, 0.00661, 0.025467, 0.055104, -0.019318, -0.003816, 0.018287, 0.017235, -0.017148, 0.011988, 0.068035, 0.009509, 0.002808, -0.021868, 0.043906, 0.007353, 0.011281, -0.011072, -0.009458, 0.026943, 0.020701, 0.015998, 0.014617, -0.08538, -0.018682, -0.028215, 0.000688, 0.067941, -0.033037, 0.00184, 0.043998, -0.028542, 0.001879, 0.02757, 0.005317, -0.019288, 0.015643, -0.01344, 0.014909, -0.013623, -0.004942, 0.062637, 0.028966, 0.025465, -0.03478, 0.013072, -0.072225, -0.012393, -0.04059, -0.000221, -0.082655, -0.003576, -0.010399, -0.006721, 0.033382, -0.010604, -0.040014, -0.012913, 0.024329, 0.006178, -0.006953, -0.003465, -0.027686, -0.091727, 0.012492, -0.018093, -0.018934, -0.018208, -0.005518, 0.021178, 0.016261, -0.035151, -0.033755, 0.044504, 0.025216, -0.059337, 0.018751, -0.067711, 0.012945, -0.018297, 0.030836, -0.048834, -0.003455, 0.010929, -0.022086, 0.046835, 0.0238, 0.077829, -0.030328, 0.027904, -0.059958, -0.018736, 0.014991, 0.012759, -0.023934, -0.038842, -0.012216, -0.026744, -0.019632, 0.07202, 0.03416, 0.004519, -0.011339, -0.058494, 0.091676, 0.017987, 0.034884, 0.040897, -0.017764, 0.005753, 0.006541, 0.012827, 0.014255, -0.05271, -0.035293, -0.060778, -0.011006, -0.010982, -0.073824, -0.149003, -0.05014, 0.001866, 0.043367, -0.006994, 0.051106, -0.018653, -0.037418, -0.045987, -0.070087, 0.004085, 0.031935, -0.025347, -0.043603, 0.014578, 0.033935, 0.021123, 0.034652, -0.022196, 0.021257, 0.022462, 0.030871]', '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(9, 9, 9, 'ViT-B-32:laion2b_s34b_b79k', 512, '[0.019132, -0.032542, -0.005652, 0.007278, -0.026408, -0.015312, 0.024968, -0.048791, -0.024996, 0.0087, 0.008462, -0.01075, 0.086946, 0.003872, -0.032696, -0.029632, -0.062126, -0.065242, -0.030932, -0.012171, -0.00012, -0.022873, -0.037153, -0.007979, 0.019751, -0.094772, -0.013972, 0.001689, 0.061813, -0.011061, 0.079691, -0.007655, 0.008161, 0.032927, -0.00209, -0.041219, 0.001653, -0.026161, 0.026087, -0.002306, -0.019341, -0.016994, 0.068921, 0.024499, 0.024075, -0.0188, 0.004191, -0.056952, -0.011964, 0.007888, 0.013173, 0.034498, 0.007263, 0.001995, -0.021042, 0.030499, -0.005766, 0.013762, 0.044958, 0.020533, -0.159475, -0.024054, -0.004525, -0.030179, 0.004458, 0.023788, 0.012781, 0.060183, -0.048229, 0.016239, -0.022197, -0.009592, -0.041392, 0.005423, 0.017176, -0.046869, -0.040674, 0.006125, 0.05157, 0.003485, -0.033877, 0.023212, -0.030204, -0.012991, -0.014988, -0.001169, 0.047492, -0.058527, -0.031609, -0.038707, -0.009402, -0.036367, -0.005882, -0.013538, 0.029938, 0.028909, -0.015023, 0.004105, -0.025521, -0.009651, 0.011485, 0.002549, 0.044217, -0.024807, 0.031581, 0.008246, 0.083441, 0.072478, -0.000383, 0.044729, 0.04659, 0.007033, -0.030884, 0.01697, 0.048796, -0.015492, 0.00881, 0.012783, 0.001583, -0.033668, -0.007261, 0.019341, -0.015936, -0.010132, -0.010677, 0.038182, 0.056906, -0.007819, -0.007594, -0.002954, -0.022273, -0.024896, 0.059022, 0.05143, 0.019327, 0.025089, 0.006461, 0.025102, -0.004509, -0.016765, -0.028439, -0.030066, -0.025195, 0.012907, -0.019638, 0.035425, -0.001434, 0.035056, 0.025377, -0.013147, 0.023841, 0.006126, 0.380802, 0.004218, -0.000402, 0.043304, -0.030808, 0.006088, 0.014018, -0.016861, 0.003306, 0.004474, -0.002364, -0.019222, -0.02884, 0.051596, -0.095271, 0.009814, 0.01668, 0.003012, 0.009769, 0.022149, 0.06154, -0.003529, -0.03736, 0.112903, -0.00587, 0.038354, -0.184004, -0.002386, -0.044847, -0.017159, -0.019182, 0.059373, -0.028624, 0.006477, -0.02382, 0.030656, -0.019048, 0.015815, -0.001896, -0.143091, 0.037871, -0.017618, -0.042431, 0.022655, 0.011809, 0.011103, 0.002976, -0.050245, 0.001261, -0.098194, 0.032792, 0.031079, -0.02707, -0.040348, -0.00708, -0.016125, 0.025464, -0.020318, -0.017957, -0.035253, 0.002948, 0.007983, 0.04642, 0.050319, -0.007314, -0.009082, 0.027099, 0.035231, 0.013357, -0.007379, -0.064307, 0.03886, 0.056097, 0.013577, 0.028749, -0.013331, -0.037777, 0.011571, 0.046027, -0.006601, -0.00623, -0.006419, 0.004812, -0.000664, -0.020803, -0.01204, -0.031973, 0.033593, -0.038747, -0.005755, 0.017291, -0.063818, 0.04013, -0.014558, -0.012699, -0.166134, 0.01379, 0.046667, 0.102155, -0.005868, -0.003411, -0.022258, 0.016105, -0.037665, -0.017583, 0.004921, -0.051977, -0.078805, -0.017032, 0.010175, 0.011417, -0.025702, 0.01667, 0.060697, -0.025216, -0.023925, 0.04982, -0.040749, 0.000169, 0.004096, -0.00852, 0.006619, -0.026822, -0.024824, 0.009332, 0.04605, -0.007822, 0.017207, -0.032406, 0.087075, -0.024161, -0.030276, -0.033531, -0.021263, 0.027996, 0.030422, 0.028548, -0.000359, -0.034284, -0.005746, 0.026359, -0.017104, -0.009756, -0.014556, 0.030693, 0.030723, -0.005627, 0.027736, 0.147977, -0.014797, -0.040433, 0.018128, -0.049791, -0.016325, -0.046588, -0.378969, -0.001067, 0.037343, -0.01461, 0.025033, 0.030326, 0.007761, -0.00063, -0.080694, -0.042839, 0.036421, -0.026699, -0.046437, 0.032787, 0.002682, 0.006186, 0.127998, -0.060236, -0.010989, 0.100496, -0.007453, 0.008433, 0.018958, 0.01645, 0.011197, -0.014006, -0.046744, 0.050757, 0.01532, -0.009046, 0.007667, -0.099242, 0.002376, -0.026507, -0.042753, -0.010821, -0.01734, -0.025022, -0.050585, 0.018754, -0.014659, -0.07857, 0.025641, -0.010261, 0.006948, -0.018562, 0.024317, -0.051435, -0.009032, -0.010479, -0.007664, 0.012441, -0.045143, 0.007184, -0.00057, 0.011655, 0.008787, -0.010357, 0.006408, -0.003112, -0.001403, 0.003362, 0.017032, -0.047489, 0.089839, -0.037751, -0.003759, 0.067824, -0.003844, 0.002146, 0.004428, 0.007722, 0.001326, -0.009538, -0.013673, -0.025978, 0.010149, -0.043329, 0.063401, 0.006895, 0.005086, 0.005146, -0.009986, 0.021127, -0.016825, -0.020738, 0.022394, 0.013327, 0.026605, 0.034732, 0.002824, 0.027611, -0.011769, -0.044093, 0.004316, -0.014513, -0.01038, -0.025529, -0.027481, -0.027999, 0.043676, -0.015971, 0.008664, 0.011868, 0.047128, 0.093189, 0.006097, -0.002237, -0.008127, -0.094171, 0.008191, 0.005918, 0.005299, 0.046984, -0.067588, -0.010214, 0.039816, -0.021404, 0.028662, 0.015252, 0.023398, -0.023371, 0.013508, -0.023383, 0.125856, -0.011183, -0.034334, 0.05783, -0.053431, -0.023554, 0.063637, 0.057064, 0.011367, -0.0391, -0.002834, 0.029914, 0.006321, -0.082019, 0.023106, -0.028916, 0.048104, -0.058697, -0.002267, 0.024994, 0.012187, -0.014584, 0.019838, 0.010872, 0.0159, -0.104785, 0.023494, 0.023477, 0.051594, -0.007998, 0.02745, -0.050586, 0.011332, 0.03838, -0.022365, 0.042737, 0.037491, -0.027094, -0.004849, -0.025219, 0.006381, 0.020901, -0.032541, -0.049727, 0.042786, 0.021751, 0.027835, -0.029707, -0.067812, 0.021257, -0.01674, 0.023471, -0.077345, -0.026871, 0.024474, 0.003614, -0.012723, -0.027761, 0.023046, -0.030589, -0.017056, -0.021545, -0.006082, -0.022273, 0.01746, 0.015395, -0.029104, -0.067256, -0.033772, 0.038409, -0.01271, -0.008086, -0.009043, -0.053991, -0.00329, -0.032021, 0.061006, 0.023155, -0.025661, 0.021768, 0.013578]', '2026-12-04 03:33:30', '2026-12-04 03:33:30', NULL),
	(10, 10, 10, 'ViT-B-32:laion2b_s34b_b79k', 512, '[0.009642, -0.226517, 0.070226, 0.025127, -0.030922, 0.008549, 0.010015, -0.002661, 0.003087, -0.013092, 0.022537, -0.05294, -0.002101, 0.041957, 0.034383, 0.022956, -0.10988, -0.022649, -0.035129, -0.014781, -0.055562, 0.026386, 0.01174, -0.002744, 0.047532, -0.078578, -0.007583, -0.017579, -0.047913, 0.001123, 0.015608, -0.046737, 0.03617, -0.021628, -0.014683, -0.001229, -0.026769, 0.057845, 0.034741, 0.054686, 0.018674, 0.016092, 0.035411, 0.006158, 0.027031, -0.01088, 0.054943, -0.055919, -0.012277, -0.031982, 0.009121, 0.041526, 0.013633, 0.029375, -0.039853, -0.063627, 0.01455, -0.003479, -0.025013, -0.016858, -0.15342, -0.004941, -0.033788, 0.01508, -0.011252, 0.009256, 0.011808, 0.130736, -0.033806, -0.024946, -0.022573, 0.027775, -0.01035, -0.004797, -0.010061, -0.069992, 0.058646, 0.042182, -0.024132, -0.017263, 0.019453, -0.01894, 0.008418, 0.056575, -0.015686, 0.075247, 0.038222, 0.028529, -0.008426, 0.01913, -0.022419, 0.033879, 0.018807, -0.01854, -0.035924, -0.000259, -0.047513, 0.019048, 0.004224, -0.005037, -0.037757, 0.043358, 0.005258, 0.014256, -0.003151, 0.040185, 0.080386, 0.043875, 0.016089, 0.027031, 0.01958, -0.002916, -0.021361, 0.016403, 0.009788, 0.048257, -0.014071, -0.002717, -0.004157, 0.00053, 0.000867, -0.027293, 0.008837, -0.009121, -0.0106, 0.019616, 0.001673, -0.002714, 0.033612, 0.004028, 0.034004, -0.000431, 0.023194, 0.030237, -0.035448, -0.003653, -0.002822, 0.021797, -0.00062, 0.037074, -0.019645, -0.022691, -0.020402, 0.019936, -0.056639, -0.042125, 0.026695, -0.033263, -0.005017, -0.068301, -0.015484, -0.013096, 0.371226, -0.03448, -0.004088, 0.073824, 0.00126, 0.045721, -0.013385, 0.043253, 0.031451, 0.013363, -0.006157, 0.032205, 0.005037, 0.093539, -0.033514, 0.008158, -0.040711, -0.039918, -0.012609, 0.035823, -0.002735, 0.027433, 0.05208, -0.105383, -0.001351, 0.041514, -0.009187, -0.01539, -0.030467, 0.061257, -0.017433, 0.048422, -0.000684, -0.035997, 0.015314, 0.010593, 0.044479, 0.036915, -0.014848, -0.044447, -0.019685, 0.008002, 0.013011, 0.035111, -0.025284, 0.037468, -0.031248, 0.011024, 0.02305, -0.019856, 0.048012, -0.015179, -0.000199, -0.010478, -0.03053, 0.017525, 0.017993, -0.018921, -0.008484, -0.018564, -0.013723, 0.049279, -0.020907, 0.064073, 0.00398, -0.058799, 0.053956, -0.062239, -0.007152, -0.018866, 0.019034, 0.044737, 0.009662, -0.019935, -0.009459, 0.009515, -0.046931, 0.001629, 0.006857, 0.032941, -0.030768, 0.022864, -0.030373, 0.003251, 0.015619, 0.00343, 0.026215, 0.014717, -0.030334, 0.020814, -0.069278, -0.058097, -0.010337, 0.038689, -0.026652, -0.131347, -0.006196, -0.047764, 0.085098, 0.031395, -0.060366, -0.022615, -0.028267, -0.041505, -0.055669, 0.0118, -0.058727, -0.024029, 0.024519, -0.061729, 0.01831, -0.032857, 0.008561, 0.023816, -0.031646, -0.00995, -0.017696, -0.048014, 0.006254, -0.028237, 0.031561, 0.001203, -0.037364, -0.027706, -0.007666, -0.057867, -0.015017, 0.019356, -0.018893, 0.021656, 0.023647, -0.000914, -0.036728, -0.006285, -0.036461, 0.057559, 0.033819, 0.017394, -0.049324, 0.022003, -0.024296, -0.080135, -0.015113, 0.016353, 0.002578, -0.012648, 0.022178, 0.001372, -0.11983, 0.018059, -0.032502, -0.017113, -0.005196, -0.052383, -0.077301, -0.368938, 0.035986, 0.033447, -0.008175, 0.041884, -0.003876, -0.023066, 0.019583, 0.064111, -0.045276, -0.044491, -0.016006, -0.022017, 0.010658, 0.000446, 0.013315, 0.011579, -0.027404, -0.00813, 0.034745, 0.03903, 0.008147, 0.014849, -0.011676, 0.065832, 0.039792, -0.009842, 0.084376, 0.009749, -0.056826, 0.016688, -0.044928, 0.003972, 0.030178, 0.026527, 0.034118, 0.024983, 0.00565, -0.024242, -0.026634, 0.089794, -0.109545, 0.022289, 0.032193, 0.010754, -0.018206, -0.016514, 0.018471, 0.018234, -0.040562, -0.002274, 0.049945, 0.046782, -0.041455, -0.008024, -0.01023, 0.02489, -0.020081, 0.024584, -0.005814, -0.00016, 0.020655, -0.01222, -0.027093, 0.033033, 0.001, 0.024938, 0.003762, -0.017625, 0.011967, -0.013292, 0.018548, 0.009701, 0.045903, 0.011252, 0.027913, 0.051967, 0.004435, -0.003796, 0.008402, 0.033302, -0.032075, -0.007269, 0.021115, 0.000261, 0.006198, 0.008087, 0.041605, -0.001531, 0.025906, -0.02332, 0.008242, 0.029866, -0.003506, 0.029573, -0.004532, 0.082112, -0.002931, -0.034995, 0.013572, 0.083392, -0.033223, -0.023071, 0.00949, 0.001528, 0.078343, 0.025467, -0.014842, -0.034078, -0.006094, -0.034445, -0.019404, 0.007955, 0.014923, -0.103163, 0.015246, 0.000422, 0.004372, -0.019796, -0.034421, 0.030433, -0.015992, 0.004169, 0.021984, 0.169936, 0.001684, -0.006343, 0.003967, -0.040266, -0.034558, -0.028495, 0.02082, 0.016223, 0.03123, 0.006874, -0.058082, -0.040871, 0.001866, -0.021238, -0.072089, 0.004906, -0.037006, -0.042339, 0.033515, 0.058862, -0.048286, 0.008777, 0.007728, -0.00341, -0.018836, 0.007508, 0.046783, 0.034804, -0.045529, -0.040088, -0.042109, 0.036264, 0.001391, 0.0196, -0.037457, -0.043933, 0.030552, 0.028521, 0.010376, 0.026549, -0.080048, 0.006405, -0.01603, 0.140635, -0.00449, -0.003555, -0.035769, -0.018241, -0.002197, -0.037414, -0.001306, -0.01815, -0.029244, -0.011806, -0.03167, -0.01627, 0.00695, -0.044437, -0.046082, -0.0307, -0.011457, 0.052444, 0.016798, 0.042923, -0.014466, -0.021239, -0.093517, 0.00104, 0.031879, 0.002766, -0.033406, 0.003617, 0.040616, -0.014217, -0.039956, -0.054018, -0.051824, -0.017047, 0.024211, -0.02498]', '2026-12-04 03:33:30', '2026-12-04 03:33:30', NULL),
	(11, 11, 11, 'ViT-B-32:laion2b_s34b_b79k', 512, '[-0.014105, -0.231897, 0.061778, 0.008814, -0.029312, 0.023899, 0.013439, -0.011882, 0.005775, -0.000017, 0.017083, -0.062997, -0.008173, 0.033766, 0.033434, 0.025291, -0.096168, -0.018129, -0.032193, -0.022563, -0.052594, 0.025673, 0.01989, -0.008449, 0.041568, -0.064123, 0.000482, -0.017977, -0.048373, 0.003415, 0.018193, -0.057863, 0.041018, -0.030081, -0.013744, 0.007444, -0.024084, 0.039054, 0.039145, 0.031086, 0.035325, 0.020586, 0.038619, 0.003098, 0.026757, -0.006058, 0.031219, -0.051952, -0.016532, -0.026691, 0.018223, -0.009302, 0.007961, 0.043793, -0.034575, -0.064379, 0.023435, -0.001925, -0.032398, -0.021986, -0.132408, -0.002615, -0.039954, 0.027457, 0.000604, 0.012755, 0.023107, 0.086287, -0.046056, -0.022266, -0.022235, 0.01462, -0.015378, -0.004674, -0.010607, -0.091127, 0.066431, 0.030448, -0.008758, -0.022484, 0.009072, -0.028768, -0.001037, 0.043833, -0.02645, 0.059446, 0.027982, 0.035415, -0.013588, 0.017811, -0.02588, 0.028403, 0.026656, -0.024031, -0.043891, 0.008366, -0.039318, 0.008884, -0.00344, 0.001133, -0.040319, 0.042371, -0.019414, 0.040306, -0.01254, 0.028771, 0.07917, 0.034009, 0.022803, 0.015271, 0.008081, -0.000652, -0.000305, 0.012815, 0.012322, 0.070212, -0.018499, 0.002239, -0.009944, 0.010242, -0.002089, -0.032075, 0.005338, 0.000705, -0.01589, 0.011695, -0.007652, -0.000614, 0.036676, 0.017075, 0.031366, 0.01467, 0.021377, 0.032392, -0.018054, 0.001169, -0.003859, 0.028117, 0.013137, 0.02079, -0.005655, 0.002806, -0.01941, 0.013264, -0.055329, -0.061566, 0.030626, -0.043594, -0.01027, -0.055373, -0.006459, -0.003394, 0.397443, -0.017415, 0.000448, 0.056732, -0.011496, 0.053945, -0.033248, 0.047425, 0.028542, 0.006664, -0.016909, 0.036867, 0.004833, 0.087643, -0.003476, 0.026472, -0.048511, -0.034848, -0.010335, 0.021914, -0.001781, 0.020995, 0.044021, -0.115247, -0.008671, 0.061424, 0.019017, -0.013935, -0.027589, 0.071777, -0.022475, 0.027629, 0.003475, -0.018038, 0.004581, 0.011097, 0.046021, 0.030111, -0.0245, -0.046488, -0.01351, 0.011385, 0.008013, 0.021313, -0.012723, 0.029529, -0.026932, 0.019911, 0.009188, -0.05583, 0.037409, -0.017398, -0.008519, -0.001194, -0.041308, 0.029572, 0.016237, 0.001842, -0.009455, -0.01171, 0.000479, 0.055168, -0.024187, 0.049419, -0.00931, -0.049433, 0.053742, -0.071729, -0.015381, -0.019423, 0.013588, 0.05292, 0.021622, -0.025566, -0.002194, 0.020283, -0.049115, 0.000487, 0.020255, 0.03235, -0.022399, 0.011018, -0.021979, -0.006061, 0.025277, 0.008829, 0.023567, 0.019023, -0.038844, -0.002749, -0.07748, -0.048459, -0.02743, 0.037758, -0.019364, -0.119848, -0.007507, -0.036061, 0.084543, 0.017011, -0.048272, -0.02228, -0.005885, -0.019089, -0.052527, 0.002239, -0.055826, -0.020227, 0.023863, -0.040543, -0.002158, -0.022877, 0.007092, 0.02007, -0.022468, 0.00354, -0.012182, -0.035354, 0.012533, -0.017928, 0.048249, -0.005805, -0.03875, -0.0104, -0.009776, -0.058442, -0.022307, -0.006615, -0.012489, 0.030076, 0.016471, -0.004661, -0.02839, 0.003985, -0.030677, 0.057439, 0.048017, 0.02211, -0.051497, 0.035825, -0.027193, -0.07355, -0.02132, -0.004035, 0.016901, -0.016434, 0.011308, 0.000085, -0.127507, -0.000283, -0.030014, -0.01986, -0.009391, -0.043938, -0.059974, -0.394748, 0.036844, 0.021614, -0.001193, 0.036012, 0.002072, -0.020689, 0.024878, 0.06174, -0.048523, -0.044074, -0.012737, -0.019568, 0.009224, 0.003068, 0.025019, 0.036203, -0.017473, -0.004273, 0.035352, 0.027384, 0.021994, 0.010405, -0.018062, 0.059396, 0.032918, -0.006178, 0.062704, -0.005779, -0.077604, 0.02481, -0.036946, 0.001315, 0.019318, 0.019316, 0.03845, 0.013725, -0.009184, -0.020038, -0.029281, 0.051723, -0.095966, 0.005404, -0.000485, 0.012856, -0.014652, -0.020444, 0.051243, 0.04215, -0.031765, -0.020498, 0.050171, 0.05797, -0.04913, -0.02772, -0.023819, 0.013571, -0.008351, 0.026586, -0.012726, 0.002195, 0.041905, -0.014279, -0.025472, 0.019789, -0.004262, 0.021976, 0.00771, -0.054467, 0.015348, -0.021434, 0.027166, 0.022444, 0.017669, 0.018849, 0.027527, 0.043315, 0.031145, -0.023405, 0.01368, 0.030723, -0.039688, -0.016653, 0.00082, 0.012532, 0.011939, 0.016089, 0.054165, 0.001353, 0.030248, -0.012451, -0.008499, 0.028239, 0.001873, 0.017956, -0.004079, 0.076896, 0.003186, -0.023316, 0.020665, 0.065647, -0.044577, -0.022751, 0.004862, -0.009789, 0.062935, 0.012503, -0.001592, -0.037863, 0.017569, -0.027871, -0.007138, 0.019887, 0.01657, -0.090131, -0.008582, 0.000572, 0.014364, -0.031717, -0.01165, 0.048254, -0.015756, 0.008983, 0.031286, 0.176568, -0.013692, -0.000281, -0.02353, -0.018518, -0.035646, -0.052707, 0.005351, 0.007765, 0.041163, 0.003517, -0.09534, -0.029291, 0.012445, -0.017171, -0.058025, -0.007241, -0.010588, -0.057885, 0.0322, 0.029315, -0.048347, -0.000987, 0.003412, 0.007961, -0.001406, 0.008815, 0.040893, 0.029338, -0.024794, -0.055377, -0.008139, 0.026736, -0.017317, 0.013949, -0.025123, -0.041737, 0.038262, 0.053404, 0.034937, 0.044126, -0.0744, 0.00991, -0.006805, 0.132938, -0.017015, 0.001551, -0.055061, -0.005719, 0.011157, -0.011344, -0.009273, -0.009768, -0.029519, -0.018992, -0.020873, -0.001008, 0.001453, -0.029002, -0.02444, -0.013219, -0.011108, 0.043675, 0.018871, 0.036813, -0.037181, -0.010413, -0.083543, 0.014321, 0.022645, 0.011131, -0.039655, 0.008379, 0.037385, 0.001246, -0.023239, -0.089991, -0.06767, -0.008691, 0.03264, -0.017182]', '2026-12-04 03:33:30', '2026-12-04 03:33:30', NULL),
	(12, 12, 12, 'ViT-B-32:laion2b_s34b_b79k', 512, '[0.020978, -0.159852, 0.044513, -0.02234, 0.012098, 0.000856, 0.033049, 0.013898, -0.026097, 0.012995, -0.032651, -0.013734, 0.032923, -0.020419, -0.005394, -0.025596, -0.067504, 0.026019, -0.029588, 0.0183, -0.040916, 0.013422, 0.003483, -0.008666, 0.0008, -0.067673, -0.020468, -0.0583, 0.02799, 0.05049, 0.056958, 0.008938, 0.059961, -0.032899, 0.051976, 0.016965, -0.027383, -0.079824, 0.008178, 0.058832, -0.024762, -0.032604, 0.035006, -0.028623, 0.015524, -0.012046, 0.000695, -0.027608, 0.010791, -0.016735, -0.011081, -0.035601, -0.000006, 0.0435, -0.031673, -0.052809, 0.022775, -0.01727, 0.002049, -0.003375, -0.010407, 0.000686, -0.032164, 0.024939, -0.032886, -0.003198, 0.012026, -0.022672, 0.010431, 0.027617, -0.041793, -0.040224, 0.042853, -0.041032, 0.012225, -0.003339, 0.082306, -0.023446, -0.048648, 0.057695, -0.003422, 0.017759, 0.037407, 0.002944, -0.016664, 0.03332, -0.040686, -0.055533, -0.049929, -0.064776, -0.01247, -0.023666, -0.068585, 0.003463, 0.011207, 0.056732, 0.067383, 0.015962, 0.058416, 0.017322, -0.024659, -0.024496, 0.001033, -0.023647, 0.044125, 0.030451, 0.019816, -0.03742, -0.010169, 0.019329, 0.089225, -0.002598, -0.014392, 0.000836, 0.003693, 0.03856, -0.02099, -0.048061, -0.039808, -0.060776, 0.013857, -0.035899, 0.047192, -0.000149, -0.066383, -0.056596, -0.013209, -0.015848, 0.014496, 0.01883, 0.05286, -0.021164, 0.006917, 0.014296, 0.00988, -0.000019, -0.014317, -0.071322, -0.035098, 0.034648, -0.051279, 0.035192, 0.017961, 0.001594, -0.02995, 0.046362, -0.008134, -0.009624, 0.006972, 0.004171, 0.009325, -0.002437, 0.375514, -0.011642, -0.03262, 0.022038, 0.007637, 0.010029, 0.023414, 0.001433, -0.019689, 0.00062, -0.009875, -0.014666, -0.048483, 0.071223, -0.001189, -0.006083, 0.010905, -0.031183, 0.010739, 0.031988, 0.020644, 0.039982, -0.013046, -0.052493, 0.025438, 0.061282, -0.044879, 0.021834, -0.045217, -0.024794, 0.015795, 0.017701, -0.029932, -0.01218, 0.021712, 0.019728, -0.009469, 0.008528, 0.020053, -0.093008, -0.045851, 0.012378, 0.032814, -0.017037, -0.013053, 0.028847, -0.005137, 0.016345, -0.019326, -0.038725, 0.008879, 0.034253, -0.003984, -0.03442, -0.008182, -0.046152, -0.032488, -0.038387, -0.022122, -0.003285, 0.009567, -0.006646, -0.031045, -0.016678, 0.025929, -0.084031, 0.017967, -0.059092, -0.050365, 0.007169, -0.022305, -0.003804, -0.02335, 0.036672, -0.016358, -0.021826, 0.009521, -0.020416, -0.021026, -0.022717, 0.004821, 0.019628, -0.074738, 0.042977, -0.032683, 0.017385, -0.007962, -0.013669, 0.035974, -0.06386, 0.01143, 0.004986, -0.0019, 0.058457, -0.008356, -0.105967, -0.005844, -0.009668, 0.115655, -0.046056, -0.046777, -0.041799, -0.063373, -0.031769, -0.054855, -0.021249, 0.076765, -0.079358, -0.001405, -0.026443, 0.017314, -0.007435, -0.035242, -0.005511, -0.006628, 0.02201, 0.06146, -0.002687, -0.008031, -0.027, 0.005969, -0.00463, 0.013187, 0.028635, 0.021555, 0.022903, -0.007192, 0.089806, -0.027118, 0.069218, 0.000399, 0.068691, 0.025207, 0.012407, 0.013961, -0.009873, 0.025425, 0.010531, 0.006067, 0.045083, 0.073649, -0.029042, 0.01232, 0.0758, -0.036189, 0.04206, -0.013712, -0.007679, -0.073103, -0.055259, -0.086233, -0.055533, -0.016802, 0.038341, -0.064272, -0.37437, -0.015328, 0.060328, 0.024799, 0.012477, -0.077364, -0.01201, 0.045161, -0.086541, 0.014148, 0.006773, 0.009099, 0.002743, 0.018031, -0.035069, 0.020361, -0.094037, 0.079631, -0.017625, 0.030693, -0.005214, -0.003418, -0.016758, -0.001823, -0.018706, -0.017462, 0.020415, -0.010647, 0.027688, 0.017757, 0.018841, -0.018188, 0.024866, -0.003563, -0.028326, 0.03472, -0.05186, 0.052856, 0.002946, 0.065532, 0.058659, -0.105997, -0.022148, 0.062693, -0.001636, 0.006719, -0.014552, -0.06297, -0.002666, 0.040826, 0.013309, 0.036425, 0.018518, -0.030893, 0.028017, -0.023972, 0.01787, -0.02534, 0.032279, -0.008875, -0.005677, 0.005041, -0.013699, -0.001779, 0.017963, 0.015949, -0.026288, -0.021822, 0.009611, 0.002792, 0.035672, 0.027592, -0.000788, -0.002595, 0.035616, 0.053086, 0.057787, 0.015832, 0.046012, 0.039141, 0.011393, 0.024292, -0.019775, -0.018773, 0.013142, -0.030822, -0.030994, -0.027468, 0.008689, 0.07061, 0.00827, 0.01531, 0.008253, -0.008461, 0.080347, 0.040695, -0.015386, 0.002417, -0.006426, 0.005153, -0.006881, 0.027913, -0.004796, -0.001285, -0.033342, 0.07983, -0.015854, 0.032849, 0.030924, -0.010475, -0.043296, -0.018801, -0.05668, 0.005741, -0.057736, 0.006459, 0.042796, -0.083576, 0.035046, 0.044217, -0.005148, -0.026901, -0.025565, 0.050842, 0.156452, -0.0048, -0.005377, -0.00164, -0.029213, 0.011991, 0.001459, 0.065356, -0.009336, 0.022384, -0.048811, 0.043339, -0.011385, -0.004362, 0.024737, -0.121999, 0.03303, -0.095758, -0.043746, 0.028982, 0.026219, -0.011828, -0.017224, 0.015807, 0.018797, -0.039382, 0.029378, 0.061917, -0.03917, 0.020221, -0.033598, 0.000541, 0.045668, 0.035046, -0.038429, -0.034589, -0.001039, 0.048596, 0.030382, -0.007775, 0.013989, 0.037011, 0.025288, -0.023303, -0.040039, -0.033891, -0.000926, 0.061992, -0.063758, -0.03626, -0.062954, 0.021001, -0.009335, -0.01458, 0.024116, 0.03367, 0.026432, -0.01815, -0.043972, -0.127386, -0.019992, 0.017729, 0.022177, -0.045751, 0.059491, -0.015559, 0.007524, 0.008241, 0.012446, 0.062296, -0.051876, -0.058552, -0.019559, 0.043751, 0.014229, 0.013276, -0.047828, -0.012258, 0.015309, 0.003001, -0.009655]', '2026-12-04 03:33:30', '2026-12-04 03:33:30', NULL),
	(13, 13, 13, 'ViT-B-32:laion2b_s34b_b79k', 512, '[0.036762, 0.154752, 0.075661, -0.023394, -0.044767, 0.009079, -0.008772, 0.015916, -0.017848, -0.022466, 0.061388, 0.007856, 0.037771, 0.019455, 0.024032, 0.0048, -0.080168, 0.005427, -0.001588, 0.000639, 0.021622, 0.014446, -0.01821, -0.032823, 0.021236, -0.008087, -0.005792, 0.012346, -0.007442, 0.063135, 0.096991, 0.011965, 0.034724, -0.025755, 0.03025, -0.001301, -0.035227, -0.002939, 0.001888, 0.043506, -0.00656, -0.030744, 0.081451, 0.010916, 0.05455, 0.012327, 0.057562, -0.006364, -0.03748, 0.060331, -0.004903, 0.054483, -0.030175, 0.016049, 0.063899, -0.006634, -0.011484, 0.086929, 0.082244, 0.039764, -0.110741, -0.027547, -0.037208, -0.040147, 0.01596, -0.025994, 0.06368, 0.065135, 0.039312, 0.033016, -0.045985, 0.025372, 0.031703, -0.005143, 0.025054, -0.033349, 0.008696, -0.005454, -0.05858, -0.032959, -0.023795, 0.011579, 0.020373, -0.040369, 0.027137, -0.065533, 0.007333, -0.015509, 0.060909, -0.060544, -0.041904, 0.012976, 0.005144, 0.020855, -0.047159, 0.012525, -0.057703, 0.005885, -0.011372, 0.039411, 0.022692, 0.011501, 0.028292, -0.050417, -0.021806, 0.02845, 0.058322, 0.069787, -0.018417, 0.042481, 0.003513, 0.001327, -0.000617, -0.009151, -0.029508, 0.043887, 0.020455, -0.018591, 0.011205, -0.049539, -0.027216, 0.004297, 0.000377, -0.033848, -0.015199, 0.076495, -0.034884, -0.056674, 0.011121, 0.008665, 0.018442, -0.017437, -0.014698, -0.004743, 0.029735, -0.017725, -0.034226, -0.009378, 0.033458, 0.014771, 0.020191, -0.018495, -0.033306, 0.039809, -0.023978, -0.013419, -0.018534, 0.040501, 0.062688, 0.014864, -0.006366, 0.033813, 0.33356, -0.03268, 0.028893, -0.04449, 0.000403, 0.034171, -0.030193, 0.005798, 0.015593, 0.026855, 0.035092, -0.007986, 0.003071, -0.021122, -0.054, 0.005437, -0.002953, 0.014524, 0.004383, 0.016224, 0.031907, 0.017366, 0.034226, -0.032081, 0.008689, -0.032504, -0.12567, -0.027384, -0.020502, 0.001694, -0.00289, 0.025984, 0.001581, -0.051341, 0.056318, -0.017256, -0.028819, -0.022112, -0.037252, -0.032094, -0.064623, 0.005638, 0.024837, 0.066978, -0.015267, -0.013075, -0.016633, 0.009154, 0.030716, -0.013778, -0.017404, 0.00302, -0.002203, -0.02782, 0.01208, 0.008332, -0.033631, -0.038865, 0.091321, -0.037032, -0.021528, 0.018043, -0.07011, 0.02424, 0.019787, 0.036137, -0.010066, -0.010321, -0.00897, -0.004771, 0.046258, 0.079464, 0.011564, 0.059235, 0.010623, 0.004274, -0.013963, -0.022495, -0.079062, -0.006173, -0.030606, -0.047007, -0.031227, -0.016102, -0.014314, -0.04367, -0.00862, 0.010226, 0.055701, -0.056825, -0.010187, -0.102761, -0.006063, 0.058286, -0.038538, -0.067168, 0.040607, 0.000541, 0.159341, 0.052991, -0.043534, -0.045993, -0.032132, -0.022145, 0.006326, 0.013118, -0.087667, -0.104382, -0.000712, -0.02249, 0.003424, -0.033216, 0.039814, -0.019346, -0.044112, -0.018292, 0.015981, -0.047009, -0.149841, -0.04574, 0.016195, -0.016002, 0.00235, 0.041844, -0.020854, -0.01539, -0.037891, 0.071256, -0.035263, 0.038444, -0.032281, -0.018603, 0.010481, -0.013458, 0.022988, -0.044448, 0.054864, -0.007526, 0.014894, -0.050484, 0.001097, 0.000457, -0.066974, 0.02754, -0.007318, -0.037049, 0.01818, -0.009302, 0.007847, -0.020258, -0.008011, -0.023205, -0.025003, -0.073279, -0.015913, -0.333201, 0.031585, 0.009113, -0.012229, 0.150918, -0.002879, -0.017092, 0.033906, 0.030294, 0.001594, 0.009793, -0.024903, -0.019879, 0.005537, 0.006478, 0.021006, 0.028406, -0.025029, -0.023314, 0.075242, 0.019216, 0.003707, -0.007925, -0.028883, -0.012786, 0.063173, 0.011585, 0.018886, -0.002126, -0.007989, -0.01518, 0.005274, 0.01147, -0.002275, -0.006371, 0.070374, 0.017232, 0.032771, -0.050983, -0.019197, 0.042034, -0.029792, 0.082413, -0.017504, -0.008636, -0.011556, -0.052287, -0.092697, 0.002458, 0.006785, 0.020928, 0.027489, -0.000335, -0.012619, 0.048834, 0.020948, 0.015868, 0.043122, 0.020963, -0.010119, -0.026499, 0.056903, -0.043539, 0.021394, 0.018923, 0.022803, 0.002393, -0.040743, 0.01082, 0.054938, 0.051264, -0.015313, 0.046735, -0.005146, -0.043941, 0.089691, -0.004434, -0.0322, 0.072494, 0.037641, 0.01169, 0.001339, 0.03482, -0.040902, -0.026764, 0.003996, 0.00217, -0.032444, -0.001101, -0.017738, 0.062535, -0.016963, 0.039299, 0.023807, 0.006162, 0.029198, -0.006409, -0.092419, -0.038238, 0.059694, 0.056813, -0.051539, -0.036009, 0.045275, 0.002366, 0.070299, 0.034993, -0.026133, 0.000479, -0.026555, -0.040983, 0.002024, -0.010679, -0.01297, -0.046312, -0.004719, 0.07124, -0.009078, -0.003254, 0.004611, -0.022274, -0.05778, -0.046726, 0.049306, 0.073677, 0.008638, -0.029946, 0.055988, 0.049305, -0.037325, 0.090011, 0.024818, -0.02822, 0.029114, -0.049882, 0.034672, -0.03871, -0.036217, 0.003847, -0.032717, 0.025179, -0.00535, 0.011822, 0.063267, 0.015368, -0.038018, 0.019041, 0.045896, 0.025254, -0.005685, 0.007794, 0.009977, -0.006801, 0.013871, -0.014947, -0.023943, 0.023628, 0.018924, 0.010483, -0.000731, 0.003491, -0.034137, 0.023173, -0.016086, -0.030574, -0.059701, 0.014012, -0.003148, 0.135578, 0.009162, -0.005998, 0.039255, -0.000689, -0.012271, -0.037186, 0.087001, -0.038812, -0.065804, -0.023835, -0.018017, -0.008698, 0.031799, -0.059613, -0.003999, 0.012858, -0.086482, 0.042044, 0.024004, 0.076708, 0.013742, -0.028715, 0.015798, -0.05237, 0.04918, 0.006312, 0.018865, 0.068714, -0.022174, 0.027942, 0.010239, -0.021654, -0.00135, -0.023719, 0.032407, -0.028495]', '2026-12-04 03:33:31', '2026-12-04 03:33:31', NULL),
	(14, 14, 14, 'ViT-B-32:laion2b_s34b_b79k', 512, '[0.073686, 0.132281, 0.091947, 0.035873, -0.015073, 0.005144, -0.030287, 0.018723, 0.020791, -0.074925, 0.013873, 0.00809, -0.003931, 0.024101, 0.004789, 0.002929, -0.115458, -0.032061, 0.009507, 0.021178, -0.027557, 0.058441, -0.016963, 0.00597, 0.007044, -0.084254, 0.012554, 0.019675, -0.023242, 0.00829, 0.048168, 0.007362, 0.032148, 0.034423, 0.014123, -0.010138, -0.015012, 0.036065, -0.03538, -0.024227, -0.034662, -0.006464, 0.023353, -0.006955, 0.040291, -0.023645, 0.032524, -0.032545, 0.008233, -0.009468, -0.00965, 0.078522, -0.014638, -0.064691, 0.106092, -0.074354, -0.03698, -0.003677, 0.071108, 0.023428, -0.077066, 0.021399, -0.025767, -0.003848, -0.023697, 0.007534, -0.009469, 0.096721, -0.022661, 0.032, -0.027363, -0.018411, -0.00147, 0.072708, -0.038391, -0.035386, 0.038386, 0.040849, -0.006979, -0.009518, -0.017145, 0.019009, 0.013831, 0.000884, 0.016695, 0.024038, 0.057703, -0.015053, -0.028053, 0.025048, -0.028857, -0.019833, -0.027703, 0.046371, 0.033571, 0.008069, -0.041536, -0.013095, 0.014199, 0.014631, 0.004443, 0.046864, 0.044856, -0.039281, -0.000015, 0.049026, 0.064681, -0.019632, -0.008194, 0.044353, 0.019436, -0.017168, -0.005535, -0.01048, 0.075771, 0.035578, -0.014033, -0.003812, 0.00317, 0.008588, -0.031905, -0.06119, -0.005966, -0.035312, 0.058931, 0.010859, -0.034284, -0.025392, 0.056442, -0.011811, 0.08822, -0.007711, -0.002186, 0.042013, -0.016484, 0.048083, -0.022938, 0.019299, 0.019811, 0.041088, 0.002158, -0.010025, -0.02113, 0.031324, -0.015242, 0.000087, -0.061256, 0.037932, -0.013802, -0.018763, -0.024428, -0.008147, 0.343805, 0.042572, -0.013289, 0.014877, 0.005761, -0.009403, 0.016789, -0.004723, -0.010323, 0.044443, 0.025232, -0.034362, 0.036851, 0.056319, -0.060173, -0.073435, -0.032338, -0.018738, 0.024545, 0.017256, 0.007349, 0.043736, 0.008598, -0.16124, -0.001377, 0.016697, -0.077575, 0.02927, 0.057172, -0.023732, 0.022481, 0.003978, -0.010671, 0.019355, 0.04145, 0.033439, 0.012032, 0.001428, -0.00545, -0.085308, 0.077357, 0.061803, 0.037653, 0.065202, -0.012261, 0.018897, -0.032016, -0.009508, -0.038238, 0.071963, -0.0437, -0.026105, -0.024037, -0.018154, -0.002424, -0.003535, -0.036468, 0.031992, 0.00669, 0.02985, -0.030631, 0.027494, -0.024518, 0.016712, 0.003509, -0.006286, 0.030096, -0.048206, -0.000862, -0.001474, -0.020165, 0.002518, 0.011283, 0.000898, 0.027039, 0.004968, 0.004064, -0.00768, -0.008307, 0.055892, -0.032796, 0.026237, 0.021793, -0.027816, -0.000208, -0.005776, 0.030461, 0.03316, 0.003701, 0.018581, -0.010309, -0.050432, 0.008174, 0.051285, -0.054194, -0.116178, -0.018236, -0.037071, 0.005678, 0.017427, -0.086158, -0.027384, -0.049873, -0.089275, 0.000111, 0.022633, -0.051111, 0.000252, -0.026892, -0.111534, -0.021926, 0.06057, 0.020569, 0.016998, -0.022714, -0.054679, 0.02411, -0.04025, -0.115798, -0.053319, 0.015212, 0.032265, -0.008574, -0.010011, 0.003872, 0.001833, -0.039545, -0.04978, -0.011756, -0.046341, -0.002447, 0.008505, 0.014648, -0.006901, -0.039959, 0.026647, -0.011244, 0.036803, 0.029853, -0.007745, 0.03275, -0.011085, 0.02538, 0.058567, -0.022278, -0.030971, 0.025186, 0.001665, 0.009559, -0.0233, 0.017716, 0.008263, -0.018964, -0.039116, -0.117316, -0.344161, -0.015761, -0.007745, 0.001188, 0.125983, 0.018233, 0.023849, 0.018198, 0.007067, 0.015408, -0.023336, -0.034502, 0.024855, 0.006964, 0.038225, -0.011861, 0.010661, -0.126761, 0.008873, 0.082638, 0.042713, -0.02487, 0.009912, 0.000661, 0.007597, 0.025635, -0.013262, 0.042644, -0.003116, 0.040422, 0.024166, -0.024873, 0.00454, -0.01992, 0.00201, -0.005052, 0.03822, 0.02976, -0.00718, 0.025815, 0.087293, -0.121156, 0.023552, 0.008725, 0.000022, -0.039479, -0.00223, -0.022526, -0.035068, -0.009855, -0.021041, -0.002425, -0.002179, -0.010834, 0.082422, 0.029683, 0.006314, -0.015263, 0.020233, -0.019459, -0.002035, 0.043072, 0.020281, -0.004352, 0.042516, -0.017615, 0.016427, 0.011882, 0.02072, -0.037001, 0.026824, 0.015048, 0.00957, 0.004945, -0.044609, -0.021076, 0.04851, -0.042498, 0.017136, -0.00615, 0.054678, -0.010767, 0.002894, 0.054529, -0.034166, -0.031383, 0.020733, -0.018974, 0.048892, -0.020049, -0.038069, 0.04126, 0.021536, -0.069827, -0.005143, 0.049483, 0.011734, -0.069287, -0.043481, -0.005295, 0.09027, -0.022412, -0.03108, 0.064344, 0.013211, 0.136299, 0.062653, -0.009867, -0.027388, -0.016538, -0.047683, -0.002369, -0.013942, -0.007995, -0.069137, 0.053204, 0.02144, 0.024116, 0.02727, -0.016621, -0.006819, 0.002954, -0.024227, 0.034458, 0.088988, -0.028948, -0.020031, 0.013713, 0.040105, 0.006869, 0.01679, 0.064253, 0.012556, 0.008097, -0.015625, -0.020181, -0.028331, -0.021457, -0.011505, -0.062358, -0.017486, -0.056031, 0.015821, -0.012515, 0.000981, 0.00181, 0.011312, 0.00086, -0.004837, 0.019931, -0.019758, 0.038853, 0.029043, -0.004398, -0.017377, 0.019466, 0.022743, -0.004406, -0.001745, -0.024509, 0.008185, -0.032155, 0.021447, -0.018338, 0.005159, -0.030721, -0.012575, -0.015645, 0.16444, 0.030928, 0.018787, -0.006036, -0.026204, -0.00181, -0.032588, 0.060186, -0.029223, 0.044279, -0.01302, 0.014255, -0.036315, 0.035866, 0.003973, -0.120729, -0.019895, 0.009124, 0.033153, -0.029943, 0.016865, 0.03787, 0.032001, -0.006777, 0.01452, 0.055397, 0.01319, 0.039345, 0.065607, -0.028652, -0.019922, -0.07178, -0.009491, 0.009889, 0.003768, -0.00711, -0.023282]', '2026-12-04 03:33:31', '2026-12-04 03:33:31', NULL),
	(15, 15, 15, 'ViT-B-32:laion2b_s34b_b79k', 512, '[0.010997, -0.11008, 0.116486, 0.011645, -0.016606, -0.019147, 0.046941, 0.022139, -0.007703, -0.025246, -0.013705, -0.033237, 0.044089, 0.021047, -0.021247, 0.019393, -0.092803, 0.006662, -0.019132, -0.030473, -0.040145, 0.055571, -0.003646, 0.034243, 0.012263, 0.002413, -0.018655, 0.03108, -0.019296, -0.029322, 0.030901, -0.00203, 0.037779, -0.012387, -0.011433, -0.009362, 0.008923, 0.006581, 0.045073, 0.045613, -0.012207, 0.016135, 0.019201, -0.011829, 0.011487, -0.019161, 0.068108, -0.048252, 0.032966, -0.011832, 0.011579, 0.021179, 0.010303, 0.03709, 0.00399, -0.03812, 0.011429, 0.039323, 0.055844, 0.001656, -0.083248, 0.013619, 0.000659, 0.013858, 0.022002, -0.037105, -0.030078, 0.164175, 0.004161, -0.004969, -0.031826, 0.001995, 0.011554, 0.019281, 0.028908, -0.014459, 0.026347, 0.019244, 0.00405, -0.008146, 0.005645, 0.013254, 0.052814, -0.047816, -0.034125, 0.031313, 0.061945, -0.020012, -0.086172, -0.003274, -0.000482, 0.006701, 0.001607, 0.084126, 0.044593, -0.004859, -0.046732, -0.048369, 0.033297, -0.00006, -0.021742, 0.028815, 0.03331, -0.012452, -0.035472, 0.049992, 0.005309, 0.003054, -0.019422, 0.024973, 0.026421, 0.003199, -0.003211, 0.036453, 0.04409, 0.070349, 0.013255, -0.006241, -0.003114, -0.003494, -0.027838, -0.023431, -0.01908, -0.016482, -0.02631, -0.007461, 0.023659, 0.039905, 0.01278, 0.015352, 0.019355, -0.057435, 0.043191, -0.018678, -0.010478, 0.059176, 0.005235, 0.039664, -0.025637, 0.021108, -0.059893, -0.003304, -0.002803, 0.035237, -0.049692, 0.059141, -0.019219, 0.021728, 0.005079, -0.018112, -0.022076, -0.009513, 0.366399, -0.026583, 0.033411, 0.029577, 0.016184, -0.030343, -0.00992, 0.002412, 0.012017, 0.01812, 0.031608, 0.007723, -0.009291, 0.054473, 0.017004, -0.008894, 0.023194, -0.005704, 0.057531, 0.045493, 0.027756, 0.00014, 0.002996, -0.156057, 0.014957, 0.033789, 0.089234, 0.003973, -0.029383, -0.039147, -0.008049, 0.037836, -0.020956, -0.060247, 0.060897, 0.024115, 0.024999, 0.033324, -0.020768, -0.030374, -0.025427, -0.001918, -0.002203, 0.044024, 0.005319, 0.042364, -0.035659, 0.020118, 0.056699, -0.054575, -0.04328, -0.017934, -0.02052, -0.010178, 0.005181, -0.01774, -0.016434, 0.06093, -0.06423, -0.01634, -0.027312, -0.026988, -0.007001, 0.080234, -0.030981, -0.09741, 0.038592, -0.088656, -0.034742, -0.020393, -0.026947, -0.045728, 0.023565, 0.044946, -0.011492, -0.006535, -0.043526, 0.007151, 0.040665, 0.014242, 0.033161, 0.006943, -0.036831, 0.012327, -0.033674, 0.018487, 0.018074, -0.044397, 0.099723, -0.018051, -0.046706, -0.00168, 0.022126, 0.015746, -0.019732, -0.139639, -0.005869, -0.019231, 0.014518, -0.002243, -0.043052, -0.031884, -0.003498, -0.053553, 0.049314, -0.013366, -0.044157, -0.017177, 0.009876, -0.035622, -0.032275, -0.012312, 0.026399, -0.005764, -0.048854, -0.002239, -0.012416, 0.022495, -0.032138, -0.054242, 0.019808, 0.043381, -0.003797, -0.026329, -0.000111, 0.040849, -0.034997, 0.015804, 0.042084, -0.017268, 0.046304, -0.005266, -0.025449, -0.000171, 0.019013, -0.013893, 0.014799, 0.021324, 0.025743, 0.019683, 0.009439, 0.003612, -0.005595, -0.007652, -0.013253, -0.031488, 0.014086, 0.058531, -0.206201, 0.002118, -0.034129, 0.007351, 0.045649, 0.00328, -0.126976, -0.364543, 0.031612, 0.010842, -0.029514, 0.017629, -0.004666, -0.016769, 0.027923, -0.009734, 0.022834, 0.024054, -0.010085, -0.032409, 0.003845, -0.033718, -0.013015, -0.029181, -0.046969, -0.009084, 0.011964, 0.023781, 0.022454, 0.019944, -0.040201, 0.011587, -0.006929, 0.021902, 0.007176, 0.023375, 0.025279, -0.025124, 0.026676, -0.026847, -0.003682, 0.109729, 0.0015, 0.004424, -0.032755, 0.010796, 0.023554, 0.024129, -0.109192, 0.032996, 0.052941, 0.0493, 0.018221, 0.018988, -0.050152, -0.029249, -0.046209, 0.055481, 0.051574, -0.008267, 0.026493, -0.019218, -0.045683, -0.011054, -0.030791, -0.01131, 0.025282, 0.005768, 0.078026, -0.041068, -0.01831, 0.00265, 0.026811, 0.091585, 0.02476, 0.007641, 0.043148, -0.047834, 0.033635, -0.006537, 0.081117, 0.026911, -0.003474, 0.010769, -0.019208, 0.016336, 0.019563, -0.019891, -0.01034, 0.028072, 0.050221, -0.0112, 0.008717, 0.006326, -0.062145, 0.036636, 0.027725, -0.037003, 0.047058, 0.048421, 0.014646, 0.068759, 0.04452, 0.060226, -0.001542, 0.005007, -0.024775, 0.029372, 0.003411, 0.016486, 0.062944, -0.028909, -0.009889, -0.005605, 0.027309, -0.012514, -0.051354, -0.0309, -0.023063, -0.044412, 0.033604, -0.057802, -0.005387, 0.029652, 0.008175, 0.031563, -0.013049, -0.03855, -0.014266, -0.031243, 0.002552, 0.081171, -0.021196, -0.059798, -0.03114, 0.011848, 0.015979, -0.020725, -0.005269, 0.034364, 0.048742, -0.033378, -0.003907, -0.035403, 0.008839, 0.014742, -0.024296, 0.013692, 0.007766, -0.01178, -0.034102, 0.01756, -0.007257, 0.000184, 0.091867, 0.008026, -0.03402, 0.014072, 0.021236, 0.038264, -0.008092, -0.040371, -0.017164, -0.018347, 0.069568, 0.02306, -0.036497, 0.06693, -0.006274, 0.010687, -0.000155, 0.045614, -0.053993, 0.027345, -0.012731, 0.095098, 0.021524, -0.042073, 0.037846, 0.037112, 0.013983, -0.015888, 0.11889, -0.045262, 0.013771, 0.062463, 0.012147, -0.044258, 0.026342, 0.015702, -0.005044, -0.030322, -0.030582, 0.039873, -0.084071, 0.046324, 0.073524, -0.003882, -0.031954, 0.001629, 0.056473, 0.035577, -0.012216, -0.001199, -0.026263, 0.007594, -0.009997, -0.035433, -0.007254, 0.006121, 0.018728, 0.017614]', '2026-12-04 03:33:31', '2026-12-04 03:33:31', NULL);

-- Dumping structure for table boracay_lf.item_custody_records
DROP TABLE IF EXISTS `item_custody_records`;
CREATE TABLE IF NOT EXISTS `item_custody_records` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_report_id` bigint unsigned NOT NULL,
  `organization_id` bigint unsigned NOT NULL,
  `from_organization_id` bigint unsigned DEFAULT NULL,
  `action` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `received_from` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recorded_by` bigint unsigned DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `item_custody_records_organization_id_foreign` (`organization_id`),
  KEY `item_custody_records_from_organization_id_foreign` (`from_organization_id`),
  KEY `item_custody_records_recorded_by_foreign` (`recorded_by`),
  KEY `item_custody_records_item_report_id_recorded_at_index` (`item_report_id`,`recorded_at`),
  CONSTRAINT `item_custody_records_from_organization_id_foreign` FOREIGN KEY (`from_organization_id`) REFERENCES `organizations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `item_custody_records_item_report_id_foreign` FOREIGN KEY (`item_report_id`) REFERENCES `item_reports` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_custody_records_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_custody_records_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_item_custody_records_action` CHECK ((`action` in (_utf8mb4'received',_utf8mb4'transferred',_utf8mb4'released',_utf8mb4'disposed')))
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.item_custody_records: ~11 rows (approximately)
DELETE FROM `item_custody_records`;
INSERT INTO `item_custody_records` (`id`, `item_report_id`, `organization_id`, `from_organization_id`, `action`, `received_from`, `recorded_by`, `recorded_at`, `remarks`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 1, 1, NULL, 'received', 'Boracay Desk Officer', 1, '2026-12-04 03:33:28', 'Demo custody record.', '2026-12-04 03:33:28', '2026-12-04 03:33:28', NULL),
	(2, 3, 1, NULL, 'received', 'Boracay Desk Officer', 1, '2026-12-04 03:33:28', 'Demo custody record.', '2026-12-04 03:33:28', '2026-12-04 03:33:28', NULL),
	(3, 5, 3, NULL, 'received', 'Boracay Desk Officer', 1, '2026-12-04 03:33:29', 'Demo custody record.', '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(4, 7, 2, NULL, 'received', 'Boracay Desk Officer', 1, '2026-12-04 03:33:29', 'Demo custody record.', '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(5, 9, 2, NULL, 'received', 'Boracay Desk Officer', 1, '2026-12-04 03:33:30', 'Demo custody record.', '2026-12-04 03:33:30', '2026-12-04 03:33:30', NULL),
	(6, 10, 1, NULL, 'received', 'Boracay Desk Officer', 1, '2026-12-04 03:33:30', 'Demo custody record.', '2026-12-04 03:33:30', '2026-12-04 03:33:30', NULL),
	(7, 12, 1, NULL, 'received', 'Boracay Desk Officer', 1, '2026-12-04 03:33:30', 'Demo custody record.', '2026-12-04 03:33:30', '2026-12-04 03:33:30', NULL),
	(8, 13, 3, NULL, 'received', 'Boracay Desk Officer', 1, '2026-12-04 03:33:31', 'Demo custody record.', '2026-12-04 03:33:31', '2026-12-04 03:33:31', NULL),
	(9, 14, 2, NULL, 'received', 'Boracay Desk Officer', 1, '2026-12-04 03:33:31', 'Demo custody record.', '2026-12-04 03:33:31', '2026-12-04 03:33:31', NULL),
	(10, 15, 1, NULL, 'received', 'Boracay Desk Officer', 1, '2026-12-04 03:33:31', 'Demo custody record.', '2026-12-04 03:33:31', '2026-12-04 03:33:31', NULL),
	(11, 14, 2, NULL, 'released', 'Maria Santos', 2, '2026-12-04 03:34:41', 'Released to verified claimant (ID: Philippine National ID ****4821).', '2026-12-04 03:34:41', '2026-12-04 03:34:41', NULL),
	(12, 3, 1, NULL, 'released', 'DyTech', 2, '2026-12-04 03:50:15', 'Released to verified claimant (ID: gjfghjdghj ****1998).', '2026-12-04 03:50:16', '2026-12-04 03:50:16', NULL),
	(13, 12, 1, NULL, 'released', 'DyTech', 2, '2026-12-08 12:26:05', 'Released to verified claimant (ID: PhilSys / National ID ****1998).', '2026-12-08 12:26:05', '2026-12-08 12:26:05', NULL);

-- Dumping structure for table boracay_lf.item_disposals
DROP TABLE IF EXISTS `item_disposals`;
CREATE TABLE IF NOT EXISTS `item_disposals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_report_id` bigint unsigned NOT NULL,
  `organization_id` bigint unsigned NOT NULL,
  `eligible_on` date NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'eligible',
  `method` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proposed_by` bigint unsigned DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `disposed_on` date DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `item_disposals_item_report_id_unique` (`item_report_id`),
  KEY `item_disposals_proposed_by_foreign` (`proposed_by`),
  KEY `item_disposals_approved_by_foreign` (`approved_by`),
  KEY `item_disposals_organization_id_status_index` (`organization_id`,`status`),
  KEY `item_disposals_eligible_on_status_index` (`eligible_on`,`status`),
  CONSTRAINT `item_disposals_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `item_disposals_item_report_id_foreign` FOREIGN KEY (`item_report_id`) REFERENCES `item_reports` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_disposals_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_disposals_proposed_by_foreign` FOREIGN KEY (`proposed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_item_disposals_status` CHECK ((`status` in (_utf8mb4'eligible',_utf8mb4'proposed',_utf8mb4'approved',_utf8mb4'completed',_utf8mb4'cancelled')))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.item_disposals: ~0 rows (approximately)
DELETE FROM `item_disposals`;
INSERT INTO `item_disposals` (`id`, `item_report_id`, `organization_id`, `eligible_on`, `status`, `method`, `proposed_by`, `approved_by`, `approved_at`, `disposed_on`, `remarks`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 12, 1, '2026-12-04', 'eligible', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-04 03:34:42', '2026-12-04 03:34:42', NULL);

-- Dumping structure for table boracay_lf.item_disposal_documents
DROP TABLE IF EXISTS `item_disposal_documents`;
CREATE TABLE IF NOT EXISTS `item_disposal_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_disposal_id` bigint unsigned NOT NULL,
  `private_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `item_disposal_documents_item_disposal_id_foreign` (`item_disposal_id`),
  CONSTRAINT `item_disposal_documents_item_disposal_id_foreign` FOREIGN KEY (`item_disposal_id`) REFERENCES `item_disposals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.item_disposal_documents: ~0 rows (approximately)
DELETE FROM `item_disposal_documents`;

-- Dumping structure for table boracay_lf.item_images
DROP TABLE IF EXISTS `item_images`;
CREATE TABLE IF NOT EXISTS `item_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_report_id` bigint unsigned NOT NULL,
  `private_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `public_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mime` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` int unsigned NOT NULL,
  `width` int unsigned DEFAULT NULL,
  `height` int unsigned DEFAULT NULL,
  `sha256` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `validation_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'review',
  `validation_result` json DEFAULT NULL,
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `item_images_reviewed_by_foreign` (`reviewed_by`),
  KEY `item_images_item_report_id_is_primary_index` (`item_report_id`,`is_primary`),
  KEY `item_images_validation_status_index` (`validation_status`),
  CONSTRAINT `item_images_item_report_id_foreign` FOREIGN KEY (`item_report_id`) REFERENCES `item_reports` (`id`) ON DELETE CASCADE,
  CONSTRAINT `item_images_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_item_images_validation_status` CHECK ((`validation_status` in (_utf8mb4'passed',_utf8mb4'review',_utf8mb4'rejected',_utf8mb4'overridden')))
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.item_images: ~15 rows (approximately)
DELETE FROM `item_images`;
INSERT INTO `item_images` (`id`, `item_report_id`, `private_path`, `public_path`, `mime`, `size`, `width`, `height`, `sha256`, `validation_status`, `validation_result`, `reviewed_by`, `reviewed_at`, `is_primary`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 1, 'item-images/private/1/e9c19273-f75a-4e9b-a82e-ac4305d2d7ce.jpg', 'item-images/public/1/1d67fa92-4174-4d42-9725-df839ae7da63.jpg', 'image/jpeg', 773805, 1200, 896, 'b45c76cb1c1c108a319e8df3f0ffb34aa0c9fabbacd91c7b158729c8925c67a1', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:26', '2026-12-04 03:33:26', NULL),
	(2, 2, 'item-images/private/2/fa1aa56b-86c4-4ae7-8ff1-0a5021c3ba00.jpg', 'item-images/public/2/63e836a5-58c7-4688-b48e-c457a6dcfdfb.jpg', 'image/jpeg', 145858, 1104, 824, '4156c42ada7ca945a7e8e7392919ad22441ac3cc9b8be0944e11f500229f24ca', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:28', '2026-12-04 03:33:28', NULL),
	(3, 3, 'item-images/private/3/07918a0c-6924-416f-b1d8-950c8d7aa1c3.jpg', 'item-images/public/3/fed9211d-947a-48a6-b075-8b3e11e48e46.jpg', 'image/jpeg', 647710, 1200, 896, '853d58798061e8ab0113b1054bbfc2001ed78805d32033852d2d4b0e4af49aed', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:28', '2026-12-04 03:33:28', NULL),
	(4, 4, 'item-images/private/4/714e17f0-14ca-4970-b79b-4c7651c201a6.jpg', 'item-images/public/4/bd2cac10-625f-4f00-8a77-3719db11a7ba.jpg', 'image/jpeg', 103936, 1104, 824, 'f7a27a013542dba3e33c69c4d01cf60d7cc703b4510ab84a497aac8714889752', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:28', '2026-12-04 03:33:28', NULL),
	(5, 5, 'item-images/private/5/22346098-e5e5-4917-8a69-498bce326554.jpg', 'item-images/public/5/8d1e5b11-0d9f-478d-b3e5-04e51ae09c04.jpg', 'image/jpeg', 635116, 1024, 1024, 'c6d5942e7c42521bc2ffc3e154e0b572cdcd905b6656231c9cf4f2aa5a611a5c', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(6, 6, 'item-images/private/6/85c99494-bbe2-4432-a061-968c1fb0b91d.jpg', 'item-images/public/6/9c9db390-0f2d-4920-adbd-8f1f48ad03cd.jpg', 'image/jpeg', 89459, 942, 942, '46d9fe8483d025af977dc6648d828fadd484fdbffbe6fc9a9934aadc3bfbc593', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(7, 7, 'item-images/private/7/7eb5bcfe-c26a-4870-864e-01b95b0f6178.jpg', 'item-images/public/7/e138f7b6-21a2-4b4a-9aa8-43e6af489e50.jpg', 'image/jpeg', 683709, 1200, 896, '73ed6fab2a7d94dc3f33ea0d46a585ed6822763429060a8970a82000915ea3e2', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(8, 8, 'item-images/private/8/0786ac52-a70a-4153-aa47-8734f996139c.jpg', 'item-images/public/8/f4233d7e-2f4e-4bf1-916b-1005c8ecfa5f.jpg', 'image/jpeg', 108708, 1104, 824, '6d29b17b64a3fcd1f1ed080c979f10ed6ded98774b0daef5b8533abb308a196e', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(9, 9, 'item-images/private/9/eb0ceddd-7b21-4ae5-91f9-75d3cef6f1c9.jpg', 'item-images/public/9/c25d5e8d-8dd5-469a-beea-26a68f8baa62.jpg', 'image/jpeg', 765914, 1024, 1024, '4f999143627e34a3e58fa316ec6189d95f1cde28f1591abb304e983e4629e2a2', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(10, 10, 'item-images/private/10/c99746d8-38a2-478a-bcba-61c33707484f.jpg', 'item-images/public/10/95bba848-f08b-45c3-86a1-cd66af770174.jpg', 'image/jpeg', 696727, 1200, 896, '86dc9bdcdaeea9191801930fedf7c53894c233f5fcfdf87d3546486617a1495b', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:30', '2026-12-04 03:33:30', NULL),
	(11, 11, 'item-images/private/11/d8765491-59fb-42df-9a94-8de80f5ca406.jpg', 'item-images/public/11/fab2be99-2a6a-4bed-892a-27bf22addd46.jpg', 'image/jpeg', 110504, 1104, 824, 'ceb2af2470cc2639bef4436305bf618d26a02540b5206c43300abcbdfdfbf5e9', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:30', '2026-12-04 03:33:30', NULL),
	(12, 12, 'item-images/private/12/852df3d8-a00b-4d5f-a5c2-69f62d47fefa.jpg', 'item-images/public/12/d42dce1b-4f92-44a5-b615-be123104cb0e.jpg', 'image/jpeg', 755694, 1200, 896, 'b3fa62eddc2dc80c00b7ea9a2e267298c0013dc79c231d1ff714007e3ddffbe3', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:30', '2026-12-04 03:33:30', NULL),
	(13, 13, 'item-images/private/13/6e9b50ef-bf31-47be-a86a-78f0631a6e6a.jpg', 'item-images/public/13/a0ba8d92-3128-4cbf-8693-7ee322bacb47.jpg', 'image/jpeg', 792662, 1200, 896, '5074f735363facb7a5e0da2f3f7ac5c506fdcc0d0001ad8352b73cced16aee3f', 'overridden', '{"verdict": "review", "messages": ["Image sharpness is borderline and requires manual review."], "manual_review_remarks": null}', 2, '2026-12-04 03:52:46', 1, '2026-12-04 03:33:30', '2026-12-04 03:52:46', NULL),
	(14, 14, 'item-images/private/14/bdf9c14c-2fa6-46f9-aea9-2ea574d96970.jpg', 'item-images/public/14/1895bce5-a91b-4a8f-b27e-6f97aba62b84.jpg', 'image/jpeg', 809293, 1200, 896, '31aedba30483cafe5159fef131bed18a020e38ab8566093febac686998e30381', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:31', '2026-12-04 03:33:31', NULL),
	(15, 15, 'item-images/private/15/54a06791-edd2-4997-bdfb-6d07c3dbdfc7.jpg', 'item-images/public/15/56333b7a-3c56-43ea-8575-7a290909ff5c.jpg', 'image/jpeg', 677816, 1200, 896, 'a751a127a3e6b90b6321e2695f7e915d23cd72acb226f30c7ff7accd8a3774d2', 'passed', '{"source": "demo_seeder", "status": "passed"}', NULL, NULL, 1, '2026-12-04 03:33:31', '2026-12-04 03:33:31', NULL);

-- Dumping structure for table boracay_lf.item_matches
DROP TABLE IF EXISTS `item_matches`;
CREATE TABLE IF NOT EXISTS `item_matches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lost_report_id` bigint unsigned NOT NULL,
  `found_report_id` bigint unsigned NOT NULL,
  `score` decimal(5,4) NOT NULL,
  `factors` json NOT NULL,
  `algorithm_version` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'meta-v1',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'suggested',
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `review_remarks` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `item_matches_pair_unique` (`lost_report_id`,`found_report_id`),
  KEY `item_matches_found_report_id_foreign` (`found_report_id`),
  KEY `item_matches_reviewed_by_foreign` (`reviewed_by`),
  KEY `item_matches_status_score_index` (`status`,`score`),
  CONSTRAINT `item_matches_found_report_id_foreign` FOREIGN KEY (`found_report_id`) REFERENCES `item_reports` (`id`) ON DELETE CASCADE,
  CONSTRAINT `item_matches_lost_report_id_foreign` FOREIGN KEY (`lost_report_id`) REFERENCES `item_reports` (`id`) ON DELETE CASCADE,
  CONSTRAINT `item_matches_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_item_matches_status` CHECK ((`status` in (_utf8mb4'suggested',_utf8mb4'possible',_utf8mb4'dismissed')))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.item_matches: ~3 rows (approximately)
DELETE FROM `item_matches`;
INSERT INTO `item_matches` (`id`, `lost_report_id`, `found_report_id`, `score`, `factors`, `algorithm_version`, `status`, `reviewed_by`, `reviewed_at`, `review_remarks`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 4, 3, 0.8625, '{"date": 1, "brand": 1, "color": 1, "image": 0.9505, "model": 1, "category": 1, "location": 0.6, "item_name": 1, "description": 0.3656}', 'meta-v1+img:ViT-B-32:laion2b_s34b_b79k', 'suggested', NULL, NULL, NULL, '2026-12-04 03:33:33', '2026-12-04 03:33:33', NULL),
	(2, 6, 5, 0.8799, '{"date": 1, "brand": 1, "color": 1, "image": 0.9518, "model": 1, "category": 1, "location": 0.6, "item_name": 1, "description": 0.4797}', 'meta-v1+img:ViT-B-32:laion2b_s34b_b79k', 'suggested', NULL, NULL, NULL, '2026-12-04 03:33:46', '2026-12-04 03:58:26', NULL),
	(3, 8, 7, 0.8391, '{"date": 1, "brand": 1, "color": 1, "image": 0.9304, "model": 1, "category": 1, "location": 0.6, "item_name": 1, "description": 0.2433}', 'meta-v1+img:ViT-B-32:laion2b_s34b_b79k', 'suggested', NULL, NULL, NULL, '2026-12-04 03:33:48', '2026-12-04 03:58:26', NULL);

-- Dumping structure for table boracay_lf.item_recoveries
DROP TABLE IF EXISTS `item_recoveries`;
CREATE TABLE IF NOT EXISTS `item_recoveries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_report_id` bigint unsigned NOT NULL,
  `claim_id` bigint unsigned NOT NULL,
  `organization_id` bigint unsigned NOT NULL,
  `claimant_user_id` bigint unsigned NOT NULL,
  `received_by_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_type` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_last4` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `turnover_at` timestamp NOT NULL,
  `processed_by` bigint unsigned DEFAULT NULL,
  `confirmed_by` bigint unsigned DEFAULT NULL,
  `verification_outcome` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `item_recoveries_item_report_id_unique` (`item_report_id`),
  UNIQUE KEY `item_recoveries_claim_id_unique` (`claim_id`),
  KEY `item_recoveries_organization_id_foreign` (`organization_id`),
  KEY `item_recoveries_claimant_user_id_foreign` (`claimant_user_id`),
  KEY `item_recoveries_processed_by_foreign` (`processed_by`),
  KEY `item_recoveries_confirmed_by_foreign` (`confirmed_by`),
  CONSTRAINT `item_recoveries_claim_id_foreign` FOREIGN KEY (`claim_id`) REFERENCES `claims` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_recoveries_claimant_user_id_foreign` FOREIGN KEY (`claimant_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_recoveries_confirmed_by_foreign` FOREIGN KEY (`confirmed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `item_recoveries_item_report_id_foreign` FOREIGN KEY (`item_report_id`) REFERENCES `item_reports` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_recoveries_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_recoveries_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.item_recoveries: ~3 rows (approximately)
DELETE FROM `item_recoveries`;
INSERT INTO `item_recoveries` (`id`, `item_report_id`, `claim_id`, `organization_id`, `claimant_user_id`, `received_by_name`, `id_type`, `id_last4`, `turnover_at`, `processed_by`, `confirmed_by`, `verification_outcome`, `remarks`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 14, 2, 2, 4, 'Maria Santos', 'Philippine National ID', '4821', '2026-12-04 03:34:41', 2, 2, 'verified', 'Released to verified owner at Balabag desk.', '2026-12-04 03:34:41', '2026-12-04 03:34:41', NULL),
	(2, 3, 4, 1, 6, 'DyTech', 'gjfghjdghj', '1998', '2026-12-04 03:50:15', 2, 2, 'verified', 'gfhjfghjgjfgj', '2026-12-04 03:50:15', '2026-12-04 03:50:15', NULL),
	(3, 12, 6, 1, 6, 'DyTech', 'PhilSys / National ID', '1998', '2026-12-08 12:26:05', 2, 2, 'verified', 'fsdfsdf', '2026-12-08 12:26:05', '2026-12-08 12:26:05', NULL);

-- Dumping structure for table boracay_lf.item_reports
DROP TABLE IF EXISTS `item_reports`;
CREATE TABLE IF NOT EXISTS `item_reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reporter_user_id` bigint unsigned DEFAULT NULL,
  `encoded_by` bigint unsigned DEFAULT NULL,
  `handling_organization_id` bigint unsigned DEFAULT NULL,
  `custody_organization_id` bigint unsigned DEFAULT NULL,
  `category_id` bigint unsigned NOT NULL,
  `item_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `distinguishing_features` text COLLATE utf8mb4_unicode_ci,
  `occurred_date` date NOT NULL,
  `occurred_time` time DEFAULT NULL,
  `barangay_id` bigint unsigned DEFAULT NULL,
  `location_id` bigint unsigned DEFAULT NULL,
  `location_details` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reward_offered` tinyint(1) NOT NULL DEFAULT '0',
  `reward_details` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_preferences` json DEFAULT NULL,
  `contact_phone_enc` text COLLATE utf8mb4_unicode_ci,
  `finder_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `finder_contact_enc` text COLLATE utf8mb4_unicode_ci,
  `reporter_id_type` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reporter_id_last4` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reporter_id_verified` tinyint(1) NOT NULL DEFAULT '0',
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `verification_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `item_status` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `custody_stage` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booth_location` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `station_transferred_at` timestamp NULL DEFAULT NULL,
  `is_confidential` tinyint(1) NOT NULL DEFAULT '0',
  `is_public` tinyint(1) NOT NULL DEFAULT '0',
  `photo_exception_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_exception_by` bigint unsigned DEFAULT NULL,
  `verified_by` bigint unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `received_at` timestamp NULL DEFAULT NULL,
  `source_locale` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en',
  `search_text` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `item_reports_reference_no_unique` (`reference_no`),
  KEY `item_reports_encoded_by_foreign` (`encoded_by`),
  KEY `item_reports_barangay_id_foreign` (`barangay_id`),
  KEY `item_reports_location_id_foreign` (`location_id`),
  KEY `item_reports_photo_exception_by_foreign` (`photo_exception_by`),
  KEY `item_reports_verified_by_foreign` (`verified_by`),
  KEY `item_reports_public_filter_idx` (`is_public`,`type`,`item_status`,`occurred_date`),
  KEY `item_reports_handling_verif_idx` (`handling_organization_id`,`verification_status`),
  KEY `item_reports_custody_status_idx` (`custody_organization_id`,`item_status`),
  KEY `item_reports_cat_brgy_idx` (`category_id`,`barangay_id`),
  KEY `item_reports_reporter_type_idx` (`reporter_user_id`,`type`),
  KEY `item_reports_custody_stage_index` (`custody_stage`),
  FULLTEXT KEY `item_reports_search_text_fulltext` (`search_text`),
  CONSTRAINT `item_reports_barangay_id_foreign` FOREIGN KEY (`barangay_id`) REFERENCES `barangays` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_reports_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_reports_custody_organization_id_foreign` FOREIGN KEY (`custody_organization_id`) REFERENCES `organizations` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_reports_encoded_by_foreign` FOREIGN KEY (`encoded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `item_reports_handling_organization_id_foreign` FOREIGN KEY (`handling_organization_id`) REFERENCES `organizations` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_reports_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `item_reports_photo_exception_by_foreign` FOREIGN KEY (`photo_exception_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `item_reports_reporter_user_id_foreign` FOREIGN KEY (`reporter_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `item_reports_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_item_reports_item_status` CHECK ((`item_status` in (_utf8mb4'open',_utf8mb4'resolved',_utf8mb4'closed',_utf8mb4'awaiting_turnover',_utf8mb4'in_custody',_utf8mb4'claim_pending',_utf8mb4'returned',_utf8mb4'disposal_pending',_utf8mb4'disposed'))),
  CONSTRAINT `chk_item_reports_type` CHECK ((`type` in (_utf8mb4'lost',_utf8mb4'found'))),
  CONSTRAINT `chk_item_reports_verification_status` CHECK ((`verification_status` in (_utf8mb4'pending',_utf8mb4'verified',_utf8mb4'needs_revision',_utf8mb4'rejected',_utf8mb4'withdrawn')))
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.item_reports: ~15 rows (approximately)
DELETE FROM `item_reports`;
INSERT INTO `item_reports` (`id`, `reference_no`, `type`, `reporter_user_id`, `encoded_by`, `handling_organization_id`, `custody_organization_id`, `category_id`, `item_name`, `description`, `brand`, `model`, `color`, `distinguishing_features`, `occurred_date`, `occurred_time`, `barangay_id`, `location_id`, `location_details`, `reward_offered`, `reward_details`, `contact_preferences`, `contact_phone_enc`, `finder_name`, `finder_contact_enc`, `reporter_id_type`, `reporter_id_last4`, `reporter_id_verified`, `remarks`, `verification_status`, `item_status`, `custody_stage`, `booth_location`, `station_transferred_at`, `is_confidential`, `is_public`, `photo_exception_reason`, `photo_exception_by`, `verified_by`, `verified_at`, `rejection_reason`, `received_at`, `source_locale`, `search_text`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'BLF-F-2026-000001', 'found', NULL, 1, 1, 1, 2, 'Blue Titanium iPhone 15 Pro', 'Blue Titanium iPhone 15 Pro inside a clear protective case found near Station 2 beachfront.', 'Apple', 'iPhone 15 Pro', 'Blue', NULL, '2026-11-30', NULL, 1, NULL, NULL, 0, NULL, NULL, NULL, 'Boracay Desk Officer', NULL, NULL, NULL, 0, NULL, 'verified', 'in_custody', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:24', NULL, '2026-12-04 03:33:24', 'en', 'blf f 2026 000001 blue titanium iphone 15 pro blue titanium iphone 15 pro inside a clear protective case found near station 2 beachfront apple iphone 15 pro blue balabag mobile phones cellphone', '2026-12-04 03:33:24', '2026-12-04 03:33:25', NULL),
	(2, 'BLF-L-2026-000001', 'lost', 1, 1, 1, NULL, 2, 'Blue Titanium iPhone 15 Pro', 'Lost my Blue Titanium iPhone 15 Pro around Balabag beach area earlier today. Please contact me if found.', 'Apple', 'iPhone 15 Pro', 'Blue', NULL, '2026-12-04', NULL, 1, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 'verified', 'open', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:28', NULL, NULL, 'en', 'blf l 2026 000001 blue titanium iphone 15 pro lost my blue titanium iphone 15 pro around balabag beach area earlier today please contact me if found apple iphone 15 pro blue balabag mobile phones cellphone', '2026-12-04 03:33:28', '2026-12-04 03:33:28', NULL),
	(3, 'BLF-F-2026-000002', 'found', NULL, 1, 1, 1, 7, 'Black Leather Bifold Wallet', 'Classic black leather bifold wallet found on a bench along D-Mall walkway.', 'Coach', 'Bifold', 'Black', NULL, '2026-12-03', NULL, 1, NULL, NULL, 0, NULL, NULL, NULL, 'Boracay Desk Officer', NULL, NULL, NULL, 0, NULL, 'verified', 'returned', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:28', NULL, '2026-12-04 03:33:28', 'en', 'blf f 2026 000002 black leather bifold wallet classic black leather bifold wallet found on a bench along d mall walkway coach bifold black balabag wallets purses pitaka', '2026-12-04 03:33:28', '2026-12-04 03:50:16', NULL),
	(4, 'BLF-L-2026-000002', 'lost', 1, 1, 1, NULL, 7, 'Black Leather Bifold Wallet', 'Lost my Black Leather Bifold Wallet around Balabag beach area earlier today. Please contact me if found.', 'Coach', 'Bifold', 'Black', NULL, '2026-12-03', NULL, 1, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 'verified', 'open', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:28', NULL, NULL, 'en', 'blf l 2026 000002 black leather bifold wallet lost my black leather bifold wallet around balabag beach area earlier today please contact me if found coach bifold black balabag wallets purses pitaka', '2026-12-04 03:33:28', '2026-12-04 03:33:28', NULL),
	(5, 'BLF-F-2026-000003', 'found', NULL, 1, 3, 3, 3, 'GoPro Hero 12 Action Camera with Yellow Grip', 'Black GoPro action camera attached to a bright yellow floating hand grip found near Puka Beach.', 'GoPro', 'Hero 12 Black', 'Black', NULL, '2026-12-04', NULL, 3, NULL, NULL, 0, NULL, NULL, NULL, 'Boracay Desk Officer', NULL, NULL, NULL, 0, NULL, 'verified', 'in_custody', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:29', NULL, '2026-12-04 03:33:29', 'en', 'blf f 2026 000003 gopro hero 12 action camera with yellow grip black gopro action camera attached to a bright yellow floating hand grip found near puka beach gopro hero 12 black black yapak cameras action cams kamera', '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(6, 'BLF-L-2026-000003', 'lost', 1, 1, 3, NULL, 3, 'GoPro Hero 12 Action Camera with Yellow Grip', 'Lost my GoPro Hero 12 Action Camera with Yellow Grip around Yapak beach area earlier today. Please contact me if found.', 'GoPro', 'Hero 12 Black', 'Black', NULL, '2026-12-03', NULL, 3, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 'verified', 'open', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:29', NULL, NULL, 'en', 'blf l 2026 000003 gopro hero 12 action camera with yellow grip lost my gopro hero 12 action camera with yellow grip around yapak beach area earlier today please contact me if found gopro hero 12 black black yapak cameras action cams kamera', '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(7, 'BLF-F-2026-000004', 'found', NULL, 1, 2, 2, 16, 'Tortoiseshell Wayfarer Sunglasses', 'Dark tortoiseshell Wayfarer sunglasses left at a beachfront table near Station 3.', 'Ray-Ban', 'Wayfarer', 'Brown', NULL, '2026-12-02', NULL, 2, NULL, NULL, 0, NULL, NULL, NULL, 'Boracay Desk Officer', NULL, NULL, NULL, 0, NULL, 'verified', 'claim_pending', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:29', NULL, '2026-12-04 03:33:29', 'en', 'blf f 2026 000004 tortoiseshell wayfarer sunglasses dark tortoiseshell wayfarer sunglasses left at a beachfront table near station 3 ray ban wayfarer brown manoc manoc eyeglasses sunglasses salamin sa mata', '2026-12-04 03:33:29', '2026-12-04 03:34:32', NULL),
	(8, 'BLF-L-2026-000004', 'lost', 1, 1, 2, NULL, 16, 'Tortoiseshell Wayfarer Sunglasses', 'Lost my Tortoiseshell Wayfarer Sunglasses around Manoc-Manoc beach area earlier today. Please contact me if found.', 'Ray-Ban', 'Wayfarer', 'Brown', NULL, '2026-12-01', NULL, 2, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 'verified', 'open', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:29', NULL, NULL, 'en', 'blf l 2026 000004 tortoiseshell wayfarer sunglasses lost my tortoiseshell wayfarer sunglasses around manoc manoc beach area earlier today please contact me if found ray ban wayfarer brown manoc manoc eyeglasses sunglasses salamin sa mata', '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(9, 'BLF-F-2026-000005', 'found', NULL, 1, 2, 2, 8, 'Ocean Blue 10L Waterproof Dry Bag', 'Ocean-blue 10L waterproof dry bag with black buckle straps found at Cagban Jetty Port waiting area.', 'Naturehike', '10L Dry Bag', 'Blue', NULL, '2026-12-02', NULL, 2, NULL, NULL, 0, NULL, NULL, NULL, 'Boracay Desk Officer', NULL, NULL, NULL, 0, NULL, 'verified', 'in_custody', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:29', NULL, '2026-12-04 03:33:29', 'en', 'blf f 2026 000005 ocean blue 10l waterproof dry bag ocean blue 10l waterproof dry bag with black buckle straps found at cagban jetty port waiting area naturehike 10l dry bag blue manoc manoc backpacks dry bags backpack at dry bag', '2026-12-04 03:33:29', '2026-12-04 03:33:29', NULL),
	(10, 'BLF-F-2026-000006', 'found', NULL, 1, 1, 1, 4, 'White AirPods Pro with Navy Case', 'White wireless earbuds inside charging case with navy silicone cover found near White Beach Station 1.', 'Apple', 'AirPods Pro 2', 'White', NULL, '2026-11-29', NULL, 1, NULL, NULL, 0, NULL, NULL, NULL, 'Boracay Desk Officer', NULL, NULL, NULL, 0, NULL, 'verified', 'in_custody', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:30', NULL, '2026-12-04 03:33:30', 'en', 'blf f 2026 000006 white airpods pro with navy case white wireless earbuds inside charging case with navy silicone cover found near white beach station 1 apple airpods pro 2 white balabag earphones smartwatches earphones at smartwatch', '2026-12-04 03:33:30', '2026-12-04 03:33:30', NULL),
	(11, 'BLF-L-2026-000005', 'lost', 1, 1, 1, NULL, 4, 'White AirPods Pro with Navy Case', 'Lost my White AirPods Pro with Navy Case around Balabag beach area earlier today. Please contact me if found.', 'Apple', 'AirPods Pro 2', 'White', NULL, '2026-12-03', NULL, 1, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 'verified', 'open', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:30', NULL, NULL, 'en', 'blf l 2026 000005 white airpods pro with navy case lost my white airpods pro with navy case around balabag beach area earlier today please contact me if found apple airpods pro 2 white balabag earphones smartwatches earphones at smartwatch', '2026-12-04 03:33:30', '2026-12-04 03:33:30', NULL),
	(12, 'BLF-F-2026-000007', 'found', NULL, 1, 1, 1, 15, 'Black G-Shock Digital Sports Watch', 'Matte black G-Shock watch found near Station 1 volleyball court.', 'Casio', 'G-Shock GA-2100', 'Black', NULL, '2026-05-23', NULL, 1, NULL, NULL, 0, NULL, NULL, NULL, 'Boracay Desk Officer', NULL, NULL, NULL, 0, NULL, 'verified', 'returned', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:30', NULL, '2026-05-23 03:34:42', 'en', 'blf f 2026 000007 black g shock digital sports watch matte black g shock watch found near station 1 volleyball court casio g shock ga 2100 black balabag jewelry watches alahas at relo', '2026-12-04 03:33:30', '2026-12-08 12:26:05', NULL),
	(13, 'BLF-F-2026-000008', 'found', NULL, 1, 3, 3, 17, 'Resort Keycard & House Keys on Blue Lanyard', 'Keychain with RFID hotel keycard and two brass keys on a blue woven lanyard found at CityMall Boracay.', 'Generic', NULL, 'Blue', NULL, '2026-12-03', NULL, 3, NULL, NULL, 0, NULL, NULL, NULL, 'Boracay Desk Officer', NULL, NULL, NULL, 0, NULL, 'verified', 'claim_pending', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:30', NULL, '2026-12-04 03:33:30', 'en', 'blf f 2026 000008 resort keycard house keys on blue lanyard keychain with rfid hotel keycard and two brass keys on a blue woven lanyard found at citymall boracay generic blue yapak keys keycards susi at keycard', '2026-12-04 03:33:30', '2026-12-08 12:47:51', NULL),
	(14, 'BLF-F-2026-000009', 'found', NULL, 1, 2, 2, 12, 'Navy Leather Passport Holder', 'Navy leather travel passport sleeve found near Cagban Port terminal counter.', 'Muji', NULL, 'Navy', NULL, '2026-11-29', NULL, 2, NULL, NULL, 0, NULL, NULL, NULL, 'Boracay Desk Officer', NULL, NULL, NULL, 0, NULL, 'verified', 'returned', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:31', NULL, '2026-12-04 03:33:31', 'en', 'blf f 2026 000009 navy leather passport holder navy leather travel passport sleeve found near cagban port terminal counter muji navy manoc manoc passports travel documents pasaporte at travel document', '2026-12-04 03:33:31', '2026-12-04 03:34:41', NULL),
	(15, 'BLF-F-2026-000010', 'found', NULL, 1, 1, 1, 5, 'Silver 14-inch Ultrabook Laptop', 'Silver aluminum 14-inch laptop left inside a cafe booth near D-Mall Boracay.', 'Apple', 'MacBook Pro 14', 'Silver', NULL, '2026-11-30', NULL, 1, NULL, NULL, 0, NULL, NULL, NULL, 'Boracay Desk Officer', NULL, NULL, NULL, 0, NULL, 'verified', 'in_custody', NULL, NULL, NULL, 0, 1, NULL, NULL, 1, '2026-12-04 03:33:31', NULL, '2026-12-04 03:33:31', 'en', 'blf f 2026 000010 silver 14 inch ultrabook laptop silver aluminum 14 inch laptop left inside a cafe booth near d mall boracay apple macbook pro 14 silver balabag laptops tablets laptop at tablet', '2026-12-04 03:33:31', '2026-12-04 03:33:31', NULL);

-- Dumping structure for table boracay_lf.jobs
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.jobs: ~0 rows (approximately)
DELETE FROM `jobs`;

-- Dumping structure for table boracay_lf.job_batches
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.job_batches: ~0 rows (approximately)
DELETE FROM `job_batches`;

-- Dumping structure for table boracay_lf.locations
DROP TABLE IF EXISTS `locations`;
CREATE TABLE IF NOT EXISTS `locations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `barangay_id` bigint unsigned NOT NULL,
  `organization_id` bigint unsigned DEFAULT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `locations_barangay_id_name_unique` (`barangay_id`,`name`),
  KEY `locations_organization_id_foreign` (`organization_id`),
  KEY `locations_is_active_index` (`is_active`),
  CONSTRAINT `locations_barangay_id_foreign` FOREIGN KEY (`barangay_id`) REFERENCES `barangays` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `locations_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.locations: ~13 rows (approximately)
DELETE FROM `locations`;
INSERT INTO `locations` (`id`, `barangay_id`, `organization_id`, `name`, `type`, `description`, `latitude`, `longitude`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 1, 1, 'Station 1 Beachfront', 'beach', NULL, 11.9690000, 121.9212000, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(2, 1, 1, 'Station 2 Beachfront', 'beach', NULL, 11.9615000, 121.9255000, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(3, 1, 1, 'D\'Mall de Boracay', 'commercial', NULL, 11.9628000, 121.9267000, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(4, 1, 1, 'Bulabog Beach', 'beach', NULL, 11.9647000, 121.9308000, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(5, 1, 4, 'Boracay Tourist Assistance Center Area', 'landmark', NULL, 11.9640000, 121.9261000, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(6, 2, 2, 'Station 3 Beachfront', 'beach', NULL, 11.9535000, 121.9304000, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(7, 2, 2, 'Cagban Jetty Port', 'port', NULL, 11.9396000, 121.9467000, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(8, 2, 2, 'Tambisaan Jetty Port', 'port', NULL, 11.9451000, 121.9502000, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(9, 2, 2, 'Tulubhan Beach', 'beach', NULL, 11.9524000, 121.9435000, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(10, 3, 3, 'Puka Shell Beach', 'beach', NULL, 11.9953000, 121.9126000, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(11, 3, 3, 'Ilig-Iligan Beach', 'beach', NULL, 11.9888000, 121.9267000, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(12, 3, 3, 'Diniwid Beach', 'beach', NULL, 11.9765000, 121.9114000, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(13, 3, 3, 'CityMall Boracay', 'commercial', NULL, 11.9789000, 121.9175000, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL);

-- Dumping structure for table boracay_lf.migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.migrations: ~24 rows (approximately)
DELETE FROM `migrations`;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_11_23_165635_create_notifications_table', 1),
	(5, '2026_11_23_165636_add_profile_and_google_fields_to_users_table', 1),
	(6, '2026_11_23_165638_create_roles_and_permissions_tables', 1),
	(7, '2026_11_23_165639_create_organizations_and_barangays_tables', 1),
	(8, '2026_11_23_165641_create_locations_and_categories_tables', 1),
	(9, '2026_11_23_165643_create_item_reports_and_images_tables', 1),
	(10, '2026_11_23_165644_create_item_matches_and_status_histories_tables', 1),
	(11, '2026_11_23_165646_create_claims_and_evidence_tables', 1),
	(12, '2026_11_23_165648_create_recoveries_custody_and_disposals_tables', 1),
	(13, '2026_11_23_165649_create_audit_settings_and_supporting_tables', 1),
	(14, '2026_11_23_212541_create_image_embeddings_table', 1),
	(15, '2026_11_23_214826_create_translations_table', 1),
	(16, '2026_11_24_102051_widen_algorithm_version_on_item_matches_table', 1),
	(17, '2026_11_24_171310_make_barangay_id_nullable_on_item_reports_table', 1),
	(18, '2026_11_24_172615_add_booth_station_custody_tracking_columns', 1),
	(19, '2026_11_29_123604_upgrade_rbac_to_spatie_permission_tables', 1),
	(20, '2026_11_29_132033_add_soft_deletes_to_all_tables', 1),
	(22, '2026_12_03_000001_add_identity_verification_and_verification_attempts', 2),
	(23, '2026_12_04_115854_add_walkin_reporter_id_to_item_reports_table', 3),
	(24, '2026_12_04_120554_add_contact_fields_to_claims_table', 4),
	(25, '2026_12_08_195914_disable_pre_claim_online_identity_verification', 5);

-- Dumping structure for table boracay_lf.model_has_permissions
DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.model_has_permissions: ~0 rows (approximately)
DELETE FROM `model_has_permissions`;
INSERT INTO `model_has_permissions` (`permission_id`, `model_type`, `model_id`) VALUES
	(33, 'App\\Models\\User', 1);

-- Dumping structure for table boracay_lf.model_has_roles
DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.model_has_roles: ~1 rows (approximately)
DELETE FROM `model_has_roles`;
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
	(1, 'App\\Models\\User', 2);

-- Dumping structure for table boracay_lf.notifications
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.notifications: ~34 rows (approximately)
DELETE FROM `notifications`;
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
	('0a60a779-4a61-4943-b6b9-666ffd47f946', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 1, '{"event":"match.identified","title":"Possible Similar Item Found (BLF-L-2026-000004)","body":"A similar found item (\\"Tortoiseshell Wayfarer Sunglasses\\", 84% match) was detected for your lost report \\"Tortoiseshell Wayfarer Sunglasses\\". Review the found item and submit an ownership claim if it is yours.","action_url":"http:\\/\\/boracay.dev.com\\/items\\/BLF-F-2026-000004","meta":{"match_id":3,"lost_report_id":8,"found_report_id":7,"score":84}}', NULL, '2026-12-04 03:33:48', '2026-12-04 03:33:48'),
	('14bb541f-971f-4c77-8792-786f81b4cbab', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.info_requested","title":"Additional Information Requested (BLF-C-2026-000008)","body":"Additional ownership information is needed for your claim on \\"Resort Keycard & House Keys on Blue Lanyard\\". Reviewer remarks: higfdgsdf Please sign in and submit your response.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/SzxOOWUzB7MuViJR1XheQ3tHKDn298IAOLhdVNVqKfzUghNyxp2Arlm_OAssy_yy","meta":{"claim_id":8,"remarks":"higfdgsdf","mail_summary":{"Claim Reference":"BLF-C-2026-000008","Found Item":"Resort Keycard & House Keys on Blue Lanyard (BLF-F-2026-000008)","Current Status":"Info Requested","Custody Institution":"Boracay Police Assistance Booth - Puka & North Beach"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:47 PM","message":"Ownership Proof: twerterrt\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description * | Distinguishing Details: In-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:48 PM","message":"higfdgsdf"}]}}', NULL, '2026-12-08 12:48:30', '2026-12-08 12:48:30'),
	('17afac6b-5ba4-4717-a287-396a23e3d51c', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 2, '{"event":"claim.submitted_staff","title":"New Ownership Claim (BLF-C-2026-000008)","body":"DyTech submitted an ownership claim for \\"Resort Keycard & House Keys on Blue Lanyard\\" (BLF-F-2026-000008) and it is ready for verification.","action_url":"http:\\/\\/boracay.dev.com\\/admin\\/claims\\/SzxOOWUzB7MuViJR1XheQ3tHKDn298IAOLhdVNVqKfzUghNyxp2Arlm_OAssy_yy","meta":{"claim_id":8,"report_id":13,"mail_summary":{"Claim Reference":"BLF-C-2026-000008","Found Item":"Resort Keycard & House Keys on Blue Lanyard (BLF-F-2026-000008)","Current Status":"Submitted","Custody Institution":"Boracay Police Assistance Booth - Puka & North Beach"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:47 PM","message":"Ownership Proof: twerterrt\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description * | Distinguishing Details: In-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *"}]}}', NULL, '2026-12-08 12:47:51', '2026-12-08 12:47:51'),
	('1ef6de86-6971-46b9-b31d-2358d8102ad3', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.submitted","title":"Claim Submitted (BLF-C-2026-000008)","body":"Your ownership claim for \\"Resort Keycard & House Keys on Blue Lanyard\\" has been submitted for institutional verification.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/SzxOOWUzB7MuViJR1XheQ3tHKDn298IAOLhdVNVqKfzUghNyxp2Arlm_OAssy_yy","meta":{"claim_id":8,"mail_summary":{"Claim Reference":"BLF-C-2026-000008","Found Item":"Resort Keycard & House Keys on Blue Lanyard (BLF-F-2026-000008)","Current Status":"Submitted","Custody Institution":"Boracay Police Assistance Booth - Puka & North Beach"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:47 PM","message":"Ownership Proof: twerterrt\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description * | Distinguishing Details: In-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *"}]}}', NULL, '2026-12-08 12:47:51', '2026-12-08 12:47:51'),
	('285df1a4-d886-4c78-9cd4-fce4497ede43', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.rejected","title":"Claim Rejected (BLF-C-2026-000007)","body":"Your ownership claim was not approved. Remarks: Wrong item upon physical inspection \\u2014 claimant confirmed the item is not theirs (honest mistake).","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/jUKHkbRXTE5-x3eLLBMJu5d8weziftbnGBm3vz9DT0BWu13Z3mpXv2RLPAnEmQts","meta":{"claim_id":7,"mail_summary":{"Claim Reference":"BLF-C-2026-000007","Found Item":"Resort Keycard & House Keys on Blue Lanyard (BLF-F-2026-000008)","Current Status":"Rejected","Custody Institution":"Boracay Police Assistance Booth - Puka & North Beach","Scheduled Turnover":"December 09, 2026 08:31 PM"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:30 PM","message":"Ownership Proof: In-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release. | Distinguishing Details: asdffasdfasdfawerqwrtewteyt"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Claim Approved","timestamp":"Dec 08, 2026 08:31 PM","message":"Owner to claim directly at the Police Station."},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Claim Rejected","timestamp":"Dec 08, 2026 08:41 PM","message":"Wrong item upon physical inspection \\u2014 claimant confirmed the item is not theirs (honest mistake)."}]}}', NULL, '2026-12-08 12:41:31', '2026-12-08 12:41:31'),
	('2dad63c3-df30-4b1a-9861-d4da9e0e2247', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 4, '{"event":"item.recovered","title":"Item Recovery Confirmed (BLF-F-2026-000009)","body":"The physical turnover of \\"Navy Leather Passport Holder\\" has been confirmed. Thank you for using Boracay Lost and Found.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/Hy5vSNDuqiUCDGxlFTksinG13pbm3-8Fuq9c8Ul06WpFBhvim2JN3IF1FPkvG2Aj","meta":{"recovery_id":1}}', NULL, '2026-12-04 03:34:41', '2026-12-04 03:34:41'),
	('37aab6fc-f4f1-481f-8cbc-c49f859a499b', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.approved","title":"Claim Approved (BLF-C-2026-000006)","body":"Your ownership claim has been approved. Because unclaimed items remain secured at the station, please visit the Police Station with a valid ID to complete physical turnover.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/40-hshwMUBgxyeqVkMYvDYrP34ylZbOJlsrf-43jWpedRIlt-wNmkbxZwdDjhNgp","meta":{"claim_id":6,"pickup_mode":"station_pickup","pickup_location":null,"mail_summary":{"Claim Reference":"BLF-C-2026-000006","Found Item":"Black G-Shock Digital Sports Watch (BLF-F-2026-000007)","Current Status":"Approved","Custody Institution":"Boracay Police Assistance Booth - Station 1 & 2 (Central)","Scheduled Turnover":"December 09, 2026 08:25 PM"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:01 PM","message":"Ownership Proof: Proof of Ownership Description * | Distinguishing Details: Private Distinguishing Characteristics *"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:02 PM","message":"another infor"},{"sender":"DyTech (Claimant)","action":"Claimant Response","timestamp":"Dec 08, 2026 08:06 PM","message":"naay gisi sa kilid po"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:10 PM","message":"Another palatandaan po?"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:16 PM","message":"HAHAHAHAHAH"},{"sender":"DyTech (Claimant)","action":"Claimant Response","timestamp":"Dec 08, 2026 08:20 PM","message":"AHAHHAHAHHA.. thank you po"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Claim Approved","timestamp":"Dec 08, 2026 08:25 PM","message":"Owner to claim directly at the Police Station."}]}}', NULL, '2026-12-08 12:25:20', '2026-12-08 12:25:20'),
	('3c015878-d6f9-45d8-930a-4f4b0d707f1b', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.info_requested","title":"Additional Information Requested (BLF-C-2026-000006)","body":"Additional ownership information is needed for your claim on \\"Black G-Shock Digital Sports Watch\\". Reviewer remarks: HAHAHAHAHAH Please sign in and submit your response.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/40-hshwMUBgxyeqVkMYvDYrP34ylZbOJlsrf-43jWpedRIlt-wNmkbxZwdDjhNgp","meta":{"claim_id":6,"remarks":"HAHAHAHAHAH","mail_summary":{"Claim Reference":"BLF-C-2026-000006","Found Item":"Black G-Shock Digital Sports Watch (BLF-F-2026-000007)","Current Status":"Info Requested","Custody Institution":"Boracay Police Assistance Booth - Station 1 & 2 (Central)"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:01 PM","message":"Ownership Proof: Proof of Ownership Description * | Distinguishing Details: Private Distinguishing Characteristics *"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:02 PM","message":"another infor"},{"sender":"DyTech (Claimant)","action":"Claimant Response","timestamp":"Dec 08, 2026 08:06 PM","message":"naay gisi sa kilid po"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:10 PM","message":"Another palatandaan po?"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:16 PM","message":"HAHAHAHAHAH"}]}}', NULL, '2026-12-08 12:16:55', '2026-12-08 12:16:55'),
	('4243f7ff-40b7-4266-b1b3-23c99d423752', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"user.identity_verified","title":"Identity Verified","body":"Your Valid ID has been verified. You may now submit ownership claims on found items.","action_url":"http:\\/\\/boracay.dev.com\\/my-verification","meta":[]}', NULL, '2026-12-04 03:46:44', '2026-12-04 03:46:44'),
	('49453698-0026-473c-bf7c-d3b7aaffacc8', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.info_provided","title":"Additional Information Submitted (BLF-C-2026-000006)","body":"We received your additional details for \\"Black G-Shock Digital Sports Watch\\". Your claim is now back under institutional review.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/40-hshwMUBgxyeqVkMYvDYrP34ylZbOJlsrf-43jWpedRIlt-wNmkbxZwdDjhNgp","meta":{"claim_id":6}}', NULL, '2026-12-08 12:06:50', '2026-12-08 12:06:50'),
	('4a8322a3-6476-42e1-9253-6cf4ad882329', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 3, '{"event":"claim.station_contact","title":"Police Station Message for Claim BLF-C-2026-000003 (Phone Call)","body":"HGHFDGH","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/NVaUhfDcWu4Z5Lo0qz7YL5Gez3fDyDVpcP6NRupZR95LLBOQf5_9vt_H83oYNghr","meta":{"claim_id":3,"channel":"phone_call"}}', NULL, '2026-12-04 04:08:15', '2026-12-04 04:08:15'),
	('5104092a-527e-40c3-83af-926e65f8b75f', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 3, '{"event":"claim.station_contact","title":"Police Station Message for Claim BLF-C-2026-000003 (SMS \\/ Text Message)","body":"HDGHDFGH","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/NVaUhfDcWu4Z5Lo0qz7YL5Gez3fDyDVpcP6NRupZR95LLBOQf5_9vt_H83oYNghr","meta":{"claim_id":3,"channel":"sms"}}', '2026-12-08 11:55:27', '2026-12-04 04:08:23', '2026-12-08 11:55:27'),
	('57eab238-a4c1-4ce7-ae6b-512c388a1e88', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.station_contact","title":"Police Station Message for Claim BLF-C-2026-000004 (Phone Call)","body":"BHDFHFGH","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/LQGNDF2ukZy0lLzYe-QZzvv00fVBQPCorpy-NIY5WVM31NZEaGorTlbpRc41Ht2w","meta":{"claim_id":4,"channel":"phone_call"}}', NULL, '2026-12-04 04:11:23', '2026-12-04 04:11:23'),
	('625093f5-f1f8-4b72-a9bb-35bdb15ccf47', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.info_provided","title":"Additional Information Submitted (BLF-C-2026-000006)","body":"We received your additional details for \\"Black G-Shock Digital Sports Watch\\". Your claim is now back under institutional review.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/40-hshwMUBgxyeqVkMYvDYrP34ylZbOJlsrf-43jWpedRIlt-wNmkbxZwdDjhNgp","meta":{"claim_id":6,"mail_summary":{"Claim Reference":"BLF-C-2026-000006","Found Item":"Black G-Shock Digital Sports Watch (BLF-F-2026-000007)","Current Status":"Under Review","Custody Institution":"Boracay Police Assistance Booth - Station 1 & 2 (Central)"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:01 PM","message":"Ownership Proof: Proof of Ownership Description * | Distinguishing Details: Private Distinguishing Characteristics *"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:02 PM","message":"another infor"},{"sender":"DyTech (Claimant)","action":"Claimant Response","timestamp":"Dec 08, 2026 08:06 PM","message":"naay gisi sa kilid po"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:10 PM","message":"Another palatandaan po?"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:16 PM","message":"HAHAHAHAHAH"},{"sender":"DyTech (Claimant)","action":"Claimant Response","timestamp":"Dec 08, 2026 08:20 PM","message":"AHAHHAHAHHA.. thank you po"}]}}', NULL, '2026-12-08 12:20:18', '2026-12-08 12:20:18'),
	('66bf02a6-c2ac-4fd3-ac8d-0a728167a5ae', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 4, '{"event":"claim.approved","title":"Claim Approved (BLF-C-2026-000002)","body":"Your ownership claim has been approved. Because unclaimed items remain secured at the station, please visit the Police Station with a valid ID to complete physical turnover.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/Hy5vSNDuqiUCDGxlFTksinG13pbm3-8Fuq9c8Ul06WpFBhvim2JN3IF1FPkvG2Aj","meta":{"claim_id":2,"pickup_mode":"station_pickup","pickup_location":null}}', NULL, '2026-12-04 03:34:39', '2026-12-04 03:34:39'),
	('66bf2071-0940-4cbd-9dfd-fe81bc53229e', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 2, '{"event":"user.identity_verified","title":"Identity Verified","body":"Your Valid ID has been verified. You may now submit ownership claims on found items.","action_url":"http:\\/\\/boracay.dev.com\\/my-verification","meta":[]}', NULL, '2026-12-03 07:25:22', '2026-12-03 07:25:22'),
	('697353d1-9556-40f9-9d50-8f608fd1f77f', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.info_requested","title":"Additional Information Requested (BLF-C-2026-000008)","body":"Additional ownership information is needed for your claim on \\"Resort Keycard & House Keys on Blue Lanyard\\". Reviewer remarks: Another info po maam Please sign in and submit your response.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/SzxOOWUzB7MuViJR1XheQ3tHKDn298IAOLhdVNVqKfzUghNyxp2Arlm_OAssy_yy","meta":{"claim_id":8,"remarks":"Another info po maam","mail_subject":"Claim BLF-C-2026-000008 \\u2014 Resort Keycard & House Keys on Blue Lanyard","mail_thread_id":"<claim-blf-c-2026-000008@boracay.dev.com>","mail_summary":{"Claim Reference":"BLF-C-2026-000008","Found Item":"Resort Keycard & House Keys on Blue Lanyard (BLF-F-2026-000008)","Current Status":"Info Requested","Custody Institution":"Boracay Police Assistance Booth - Puka & North Beach"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:47 PM","message":"Ownership Proof: twerterrt\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description * | Distinguishing Details: In-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:48 PM","message":"higfdgsdf"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:50 PM","message":"Another info po maam"}]}}', NULL, '2026-12-08 12:50:52', '2026-12-08 12:50:52'),
	('7ca08026-78d8-4817-b987-e80ad86366d9', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 3, '{"event":"user.identity_verified","title":"Identity Verified","body":"Your Valid ID has been verified. You may now submit ownership claims on found items.","action_url":"http:\\/\\/boracay.dev.com\\/my-verification","meta":[]}', NULL, '2026-12-04 03:37:08', '2026-12-04 03:37:08'),
	('858165d1-1a52-4ef2-ae8d-0b2939225c74', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"item.recovered","title":"Item Recovery Confirmed (BLF-F-2026-000007)","body":"The physical turnover of \\"Black G-Shock Digital Sports Watch\\" has been confirmed. Thank you for using Boracay Lost and Found.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/40-hshwMUBgxyeqVkMYvDYrP34ylZbOJlsrf-43jWpedRIlt-wNmkbxZwdDjhNgp","meta":{"recovery_id":3,"mail_summary":{"Claim Reference":"BLF-C-2026-000006","Found Item":"Black G-Shock Digital Sports Watch (BLF-F-2026-000007)","Current Status":"Completed","Custody Institution":"Boracay Police Assistance Booth - Station 1 & 2 (Central)","Scheduled Turnover":"December 09, 2026 08:25 PM","Received By":"DyTech","Verified ID (Venue)":"PhilSys \\/ National ID ****1998"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:01 PM","message":"Ownership Proof: Proof of Ownership Description * | Distinguishing Details: Private Distinguishing Characteristics *"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:02 PM","message":"another infor"},{"sender":"DyTech (Claimant)","action":"Claimant Response","timestamp":"Dec 08, 2026 08:06 PM","message":"naay gisi sa kilid po"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:10 PM","message":"Another palatandaan po?"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:16 PM","message":"HAHAHAHAHAH"},{"sender":"DyTech (Claimant)","action":"Claimant Response","timestamp":"Dec 08, 2026 08:20 PM","message":"AHAHHAHAHHA.. thank you po"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Claim Approved","timestamp":"Dec 08, 2026 08:25 PM","message":"Owner to claim directly at the Police Station."},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Item Released","timestamp":"Dec 08, 2026 08:26 PM","message":"Physical item turnover confirmed and claim completed."}]}}', NULL, '2026-12-08 12:26:05', '2026-12-08 12:26:05'),
	('86389725-78a0-4b04-b1cd-7c411c209b80', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 1, '{"event":"match.identified","title":"Possible Similar Item Found (BLF-L-2026-000003)","body":"A similar found item (\\"GoPro Hero 12 Action Camera with Yellow Grip\\", 88% match) was detected for your lost report \\"GoPro Hero 12 Action Camera with Yellow Grip\\". Review the found item and submit an ownership claim if it is yours.","action_url":"http:\\/\\/boracay.dev.com\\/items\\/BLF-F-2026-000003","meta":{"match_id":2,"lost_report_id":6,"found_report_id":5,"score":88}}', NULL, '2026-12-04 03:33:46', '2026-12-04 03:33:46'),
	('9dd71e26-8f2d-443d-8635-6b5ac632e3e4', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 4, '{"event":"claim.submitted","title":"Claim Submitted (BLF-C-2026-000001)","body":"Your ownership claim for \\"Tortoiseshell Wayfarer Sunglasses\\" has been submitted for institutional verification.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/i-s_byrSqiDl_6s-DMKTurYhlaTWxkpyT-5gve2aEs2HZLFQ6XFDut84G9XDM7NX","meta":{"claim_id":1}}', NULL, '2026-12-04 03:34:32', '2026-12-04 03:34:32'),
	('a6e61c4e-7014-4dd6-93a9-6d1231431ace', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.submitted","title":"Claim Submitted (BLF-C-2026-000006)","body":"Your ownership claim for \\"Black G-Shock Digital Sports Watch\\" has been submitted for institutional verification.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/40-hshwMUBgxyeqVkMYvDYrP34ylZbOJlsrf-43jWpedRIlt-wNmkbxZwdDjhNgp","meta":{"claim_id":6}}', NULL, '2026-12-08 12:01:39', '2026-12-08 12:01:39'),
	('aa644b8b-c9df-4e6a-a668-925cb7b06260', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 1, '{"event":"match.identified","title":"Possible Similar Item Found (BLF-L-2026-000002)","body":"A similar found item (\\"Black Leather Bifold Wallet\\", 86% match) was detected for your lost report \\"Black Leather Bifold Wallet\\". Review the found item and submit an ownership claim if it is yours.","action_url":"http:\\/\\/boracay.dev.com\\/items\\/BLF-F-2026-000002","meta":{"match_id":1,"lost_report_id":4,"found_report_id":3,"score":86}}', NULL, '2026-12-04 03:33:34', '2026-12-04 03:33:34'),
	('c112bffc-eb1f-416e-9487-ec5df14403d3', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.submitted","title":"Claim Submitted (BLF-C-2026-000007)","body":"Your ownership claim for \\"Resort Keycard & House Keys on Blue Lanyard\\" has been submitted for institutional verification.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/jUKHkbRXTE5-x3eLLBMJu5d8weziftbnGBm3vz9DT0BWu13Z3mpXv2RLPAnEmQts","meta":{"claim_id":7,"mail_summary":{"Claim Reference":"BLF-C-2026-000007","Found Item":"Resort Keycard & House Keys on Blue Lanyard (BLF-F-2026-000008)","Current Status":"Submitted","Custody Institution":"Boracay Police Assistance Booth - Puka & North Beach"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:30 PM","message":"Ownership Proof: In-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release. | Distinguishing Details: asdffasdfasdfawerqwrtewteyt"}]}}', NULL, '2026-12-08 12:30:27', '2026-12-08 12:30:27'),
	('c365352f-f7cd-45cc-b832-19d1f30a049d', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.approved","title":"Claim Approved (BLF-C-2026-000007)","body":"Your ownership claim has been approved. Because unclaimed items remain secured at the station, please visit the Police Station with a valid ID to complete physical turnover.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/jUKHkbRXTE5-x3eLLBMJu5d8weziftbnGBm3vz9DT0BWu13Z3mpXv2RLPAnEmQts","meta":{"claim_id":7,"pickup_mode":"station_pickup","pickup_location":null,"mail_summary":{"Claim Reference":"BLF-C-2026-000007","Found Item":"Resort Keycard & House Keys on Blue Lanyard (BLF-F-2026-000008)","Current Status":"Approved","Custody Institution":"Boracay Police Assistance Booth - Puka & North Beach","Scheduled Turnover":"December 09, 2026 08:31 PM"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:30 PM","message":"Ownership Proof: In-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release. | Distinguishing Details: asdffasdfasdfawerqwrtewteyt"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Claim Approved","timestamp":"Dec 08, 2026 08:31 PM","message":"Owner to claim directly at the Police Station."}]}}', NULL, '2026-12-08 12:31:50', '2026-12-08 12:31:50'),
	('d1bf03b5-c79b-4229-a15e-922f9794a507', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.submitted","title":"Claim Submitted (BLF-C-2026-000004)","body":"Your ownership claim for \\"Black Leather Bifold Wallet\\" has been submitted for institutional verification.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/LQGNDF2ukZy0lLzYe-QZzvv00fVBQPCorpy-NIY5WVM31NZEaGorTlbpRc41Ht2w","meta":{"claim_id":4}}', NULL, '2026-12-04 03:47:08', '2026-12-04 03:47:08'),
	('d3cd7b53-e2f2-49d3-a517-d9af57d49ea4', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.info_provided","title":"Additional Information Submitted (BLF-C-2026-000008)","body":"We received your additional details for \\"Resort Keycard & House Keys on Blue Lanyard\\". Your claim is now back under institutional review.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/SzxOOWUzB7MuViJR1XheQ3tHKDn298IAOLhdVNVqKfzUghNyxp2Arlm_OAssy_yy","meta":{"claim_id":8,"mail_subject":"Claim BLF-C-2026-000008 \\u2014 Resort Keycard & House Keys on Blue Lanyard","mail_thread_id":"<claim-blf-c-2026-000008@boracay.dev.com>","mail_summary":{"Claim Reference":"BLF-C-2026-000008","Found Item":"Resort Keycard & House Keys on Blue Lanyard (BLF-F-2026-000008)","Current Status":"Under Review","Custody Institution":"Boracay Police Assistance Booth - Puka & North Beach"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:47 PM","message":"Ownership Proof: twerterrt\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description * | Distinguishing Details: In-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:48 PM","message":"higfdgsdf"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:50 PM","message":"Another info po maam"},{"sender":"DyTech (Claimant)","action":"Claimant Response","timestamp":"Dec 08, 2026 08:51 PM","message":"may hiwa po sa gilid po"}]}}', '2026-12-08 12:56:25', '2026-12-08 12:51:38', '2026-12-08 12:56:25'),
	('d9afb0e7-188d-4ffa-8abb-23b72b01d1c7', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"item.recovered","title":"Item Recovery Confirmed (BLF-F-2026-000002)","body":"The physical turnover of \\"Black Leather Bifold Wallet\\" has been confirmed. Thank you for using Boracay Lost and Found.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/LQGNDF2ukZy0lLzYe-QZzvv00fVBQPCorpy-NIY5WVM31NZEaGorTlbpRc41Ht2w","meta":{"recovery_id":2}}', NULL, '2026-12-04 03:50:16', '2026-12-04 03:50:16'),
	('ddd73353-d54f-4e61-822b-496e48645a2e', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.approved","title":"Claim Approved (BLF-C-2026-000004)","body":"Your ownership claim has been approved. Because unclaimed items remain secured at the station, please visit the Police Station with a valid ID to complete physical turnover.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/LQGNDF2ukZy0lLzYe-QZzvv00fVBQPCorpy-NIY5WVM31NZEaGorTlbpRc41Ht2w","meta":{"claim_id":4,"pickup_mode":"station_pickup","pickup_location":"rtgwefgsdfg"}}', NULL, '2026-12-04 03:49:48', '2026-12-04 03:49:48'),
	('e4cfee28-84d1-47ea-87a2-bcefbf8b0531', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.submitted","title":"Claim Submitted (BLF-C-2026-000005)","body":"Your ownership claim for \\"Black G-Shock Digital Sports Watch\\" has been submitted for institutional verification.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/UP7xTYhlKZlxfCEywnN6BtfGWoEy8vQtPI0sxQ0TR0tS1ZZOQIBWBkbDZy97xkJU","meta":{"claim_id":5}}', NULL, '2026-12-04 04:12:10', '2026-12-04 04:12:10'),
	('f34c25d4-502f-4e04-8aa0-7c0ef0c5b5d0', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 6, '{"event":"claim.info_requested","title":"Additional Information Requested (BLF-C-2026-000006)","body":"Additional ownership information is needed for your claim on \\"Black G-Shock Digital Sports Watch\\". Reviewer remarks: Another palatandaan po? Please sign in and submit your response.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/40-hshwMUBgxyeqVkMYvDYrP34ylZbOJlsrf-43jWpedRIlt-wNmkbxZwdDjhNgp","meta":{"claim_id":6,"remarks":"Another palatandaan po?","mail_summary":{"Claim Reference":"BLF-C-2026-000006","Found Item":"Black G-Shock Digital Sports Watch (BLF-F-2026-000007)","Current Status":"Info Requested","Custody Institution":"Boracay Police Assistance Booth - Station 1 & 2 (Central)"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:01 PM","message":"Ownership Proof: Proof of Ownership Description * | Distinguishing Details: Private Distinguishing Characteristics *"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:02 PM","message":"another infor"},{"sender":"DyTech (Claimant)","action":"Claimant Response","timestamp":"Dec 08, 2026 08:06 PM","message":"naay gisi sa kilid po"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:10 PM","message":"Another palatandaan po?"}]}}', NULL, '2026-12-08 12:10:08', '2026-12-08 12:10:08'),
	('fa589dc5-2d5b-493c-8c8b-67cdb249d8a5', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 3, '{"event":"claim.submitted","title":"Claim Submitted (BLF-C-2026-000003)","body":"Your ownership claim for \\"Black Leather Bifold Wallet\\" has been submitted for institutional verification.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/NVaUhfDcWu4Z5Lo0qz7YL5Gez3fDyDVpcP6NRupZR95LLBOQf5_9vt_H83oYNghr","meta":{"claim_id":3}}', NULL, '2026-12-04 03:40:00', '2026-12-04 03:40:00'),
	('fd654e4f-aef2-42ea-928a-abc8ec700a41', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 4, '{"event":"claim.submitted","title":"Claim Submitted (BLF-C-2026-000002)","body":"Your ownership claim for \\"Navy Leather Passport Holder\\" has been submitted for institutional verification.","action_url":"http:\\/\\/boracay.dev.com\\/my-claims\\/Hy5vSNDuqiUCDGxlFTksinG13pbm3-8Fuq9c8Ul06WpFBhvim2JN3IF1FPkvG2Aj","meta":{"claim_id":2}}', NULL, '2026-12-04 03:34:36', '2026-12-04 03:34:36'),
	('fe0023fb-dbf7-4dc6-8612-e2b83329e051', 'App\\Notifications\\SystemEventNotification', 'App\\Models\\User', 2, '{"event":"claim.info_provided_staff","title":"Claimant Responded to Info Request (BLF-C-2026-000008)","body":"DyTech submitted additional information for \\"Resort Keycard & House Keys on Blue Lanyard\\": may hiwa po sa gilid po","action_url":"http:\\/\\/boracay.dev.com\\/admin\\/claims\\/SzxOOWUzB7MuViJR1XheQ3tHKDn298IAOLhdVNVqKfzUghNyxp2Arlm_OAssy_yy","meta":{"claim_id":8,"evidence_count":0,"mail_subject":"Claim BLF-C-2026-000008 \\u2014 Resort Keycard & House Keys on Blue Lanyard","mail_thread_id":"<claim-blf-c-2026-000008@boracay.dev.com>","mail_summary":{"Claim Reference":"BLF-C-2026-000008","Found Item":"Resort Keycard & House Keys on Blue Lanyard (BLF-F-2026-000008)","Current Status":"Under Review","Custody Institution":"Boracay Police Assistance Booth - Puka & North Beach"},"conversation":[{"sender":"DyTech (Claimant)","action":"Claim Submitted","timestamp":"Dec 08, 2026 08:47 PM","message":"Ownership Proof: twerterrt\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description * | Distinguishing Details: In-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *\\r\\nIn-Person ID Verification at Pickup Venue: No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.\\r\\nProof of Ownership Description *"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:48 PM","message":"higfdgsdf"},{"sender":"Boracay Island L&FS (Institution Reviewer)","action":"Info Requested","timestamp":"Dec 08, 2026 08:50 PM","message":"Another info po maam"},{"sender":"DyTech (Claimant)","action":"Claimant Response","timestamp":"Dec 08, 2026 08:51 PM","message":"may hiwa po sa gilid po"}]}}', NULL, '2026-12-08 12:51:38', '2026-12-08 12:51:38');

-- Dumping structure for table boracay_lf.notification_deliveries
DROP TABLE IF EXISTS `notification_deliveries`;
CREATE TABLE IF NOT EXISTS `notification_deliveries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `notification_id` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `channel` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notification_type` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'queued',
  `attempts` tinyint unsigned NOT NULL DEFAULT '0',
  `error` text COLLATE utf8mb4_unicode_ci,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notification_deliveries_user_id_status_index` (`user_id`,`status`),
  KEY `notification_deliveries_notification_id_index` (`notification_id`),
  CONSTRAINT `notification_deliveries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_notification_deliveries_status` CHECK ((`status` in (_utf8mb4'queued',_utf8mb4'sent',_utf8mb4'failed')))
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.notification_deliveries: ~64 rows (approximately)
DELETE FROM `notification_deliveries`;
INSERT INTO `notification_deliveries` (`id`, `notification_id`, `user_id`, `channel`, `notification_type`, `status`, `attempts`, `error`, `sent_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, NULL, 2, 'database', 'user.identity_verified', 'sent', 1, NULL, '2026-12-03 07:25:22', '2026-12-03 07:25:22', '2026-12-03 07:25:22', NULL),
	(2, NULL, 1, 'database', 'match.identified', 'sent', 1, NULL, '2026-12-04 03:33:46', '2026-12-04 03:33:33', '2026-12-04 03:33:46', NULL),
	(3, NULL, 1, 'mail', 'match.identified', 'sent', 1, NULL, '2026-12-04 03:33:46', '2026-12-04 03:33:46', '2026-12-04 03:33:46', NULL),
	(4, NULL, 1, 'database', 'match.identified', 'sent', 1, NULL, '2026-12-04 03:33:48', '2026-12-04 03:33:46', '2026-12-04 03:33:48', NULL),
	(5, NULL, 1, 'mail', 'match.identified', 'sent', 1, NULL, '2026-12-04 03:33:48', '2026-12-04 03:33:48', '2026-12-04 03:33:48', NULL),
	(6, NULL, 1, 'database', 'match.identified', 'sent', 1, NULL, '2026-12-04 03:33:49', '2026-12-04 03:33:48', '2026-12-04 03:33:49', NULL),
	(7, NULL, 1, 'mail', 'match.identified', 'sent', 1, NULL, '2026-12-04 03:33:49', '2026-12-04 03:33:49', '2026-12-04 03:33:49', NULL),
	(8, NULL, 4, 'database', 'claim.submitted', 'sent', 1, NULL, '2026-12-04 03:34:36', '2026-12-04 03:34:32', '2026-12-04 03:34:36', NULL),
	(9, NULL, 4, 'mail', 'claim.submitted', 'sent', 1, NULL, '2026-12-04 03:34:36', '2026-12-04 03:34:36', '2026-12-04 03:34:36', NULL),
	(10, NULL, 4, 'database', 'claim.submitted', 'sent', 1, NULL, '2026-12-04 03:34:39', '2026-12-04 03:34:36', '2026-12-04 03:34:39', NULL),
	(11, NULL, 4, 'mail', 'claim.submitted', 'sent', 1, NULL, '2026-12-04 03:34:39', '2026-12-04 03:34:39', '2026-12-04 03:34:39', NULL),
	(12, NULL, 4, 'database', 'claim.approved', 'sent', 1, NULL, '2026-12-04 03:34:41', '2026-12-04 03:34:39', '2026-12-04 03:34:41', NULL),
	(13, NULL, 4, 'mail', 'claim.approved', 'sent', 1, NULL, '2026-12-04 03:34:41', '2026-12-04 03:34:41', '2026-12-04 03:34:41', NULL),
	(14, NULL, 4, 'database', 'item.recovered', 'sent', 1, NULL, '2026-12-04 03:34:42', '2026-12-04 03:34:41', '2026-12-04 03:34:42', NULL),
	(15, NULL, 4, 'mail', 'item.recovered', 'sent', 1, NULL, '2026-12-04 03:34:42', '2026-12-04 03:34:42', '2026-12-04 03:34:42', NULL),
	(16, NULL, 3, 'database', 'user.identity_verified', 'sent', 1, NULL, '2026-12-04 03:37:13', '2026-12-04 03:37:08', '2026-12-04 03:37:13', NULL),
	(17, NULL, 3, 'mail', 'user.identity_verified', 'sent', 1, NULL, '2026-12-04 03:37:13', '2026-12-04 03:37:13', '2026-12-04 03:37:13', NULL),
	(18, NULL, 3, 'database', 'claim.submitted', 'sent', 1, NULL, '2026-12-04 03:40:06', '2026-12-04 03:40:00', '2026-12-04 03:40:06', NULL),
	(19, NULL, 3, 'mail', 'claim.submitted', 'sent', 1, NULL, '2026-12-04 03:40:06', '2026-12-04 03:40:06', '2026-12-04 03:40:06', NULL),
	(20, NULL, 6, 'database', 'user.identity_verified', 'sent', 1, NULL, '2026-12-04 03:46:50', '2026-12-04 03:46:44', '2026-12-04 03:46:50', NULL),
	(21, NULL, 6, 'mail', 'user.identity_verified', 'sent', 1, NULL, '2026-12-04 03:46:50', '2026-12-04 03:46:50', '2026-12-04 03:46:50', NULL),
	(22, NULL, 6, 'database', 'claim.submitted', 'sent', 1, NULL, '2026-12-04 03:47:12', '2026-12-04 03:47:08', '2026-12-04 03:47:12', NULL),
	(23, NULL, 6, 'mail', 'claim.submitted', 'sent', 1, NULL, '2026-12-04 03:47:12', '2026-12-04 03:47:12', '2026-12-04 03:47:12', NULL),
	(24, NULL, 6, 'database', 'claim.approved', 'sent', 1, NULL, '2026-12-04 03:49:53', '2026-12-04 03:49:48', '2026-12-04 03:49:53', NULL),
	(25, NULL, 6, 'mail', 'claim.approved', 'sent', 1, NULL, '2026-12-04 03:49:53', '2026-12-04 03:49:53', '2026-12-04 03:49:53', NULL),
	(26, NULL, 6, 'database', 'item.recovered', 'sent', 1, NULL, '2026-12-04 03:50:21', '2026-12-04 03:50:16', '2026-12-04 03:50:21', NULL),
	(27, NULL, 6, 'mail', 'item.recovered', 'sent', 1, NULL, '2026-12-04 03:50:21', '2026-12-04 03:50:21', '2026-12-04 03:50:21', NULL),
	(28, NULL, 3, 'database', 'claim.station_contact', 'sent', 1, NULL, '2026-12-04 04:08:15', '2026-12-04 04:08:15', '2026-12-04 04:08:15', NULL),
	(29, NULL, 3, 'database', 'claim.station_contact', 'sent', 1, NULL, '2026-12-04 04:08:23', '2026-12-04 04:08:23', '2026-12-04 04:08:23', NULL),
	(30, NULL, 6, 'database', 'claim.station_contact', 'sent', 1, NULL, '2026-12-04 04:11:23', '2026-12-04 04:11:23', '2026-12-04 04:11:23', NULL),
	(31, NULL, 6, 'database', 'claim.submitted', 'sent', 1, NULL, '2026-12-04 04:12:16', '2026-12-04 04:12:10', '2026-12-04 04:12:16', NULL),
	(32, NULL, 6, 'mail', 'claim.submitted', 'sent', 1, NULL, '2026-12-04 04:12:16', '2026-12-04 04:12:16', '2026-12-04 04:12:16', NULL),
	(33, NULL, 6, 'database', 'claim.submitted', 'sent', 1, NULL, '2026-12-08 12:01:53', '2026-12-08 12:01:39', '2026-12-08 12:01:53', NULL),
	(34, NULL, 6, 'mail', 'claim.submitted', 'sent', 1, NULL, '2026-12-08 12:01:53', '2026-12-08 12:01:53', '2026-12-08 12:01:53', NULL),
	(35, NULL, 6, 'database', 'claim.info_provided', 'sent', 1, NULL, '2026-12-08 12:06:54', '2026-12-08 12:06:50', '2026-12-08 12:06:54', NULL),
	(36, NULL, 6, 'mail', 'claim.info_provided', 'sent', 1, NULL, '2026-12-08 12:06:54', '2026-12-08 12:06:54', '2026-12-08 12:06:54', NULL),
	(37, NULL, 6, 'database', 'claim.info_requested', 'sent', 1, NULL, '2026-12-08 12:10:13', '2026-12-08 12:10:08', '2026-12-08 12:10:13', NULL),
	(38, NULL, 6, 'mail', 'claim.info_requested', 'sent', 1, NULL, '2026-12-08 12:10:13', '2026-12-08 12:10:13', '2026-12-08 12:10:13', NULL),
	(39, NULL, 6, 'database', 'claim.info_requested', 'sent', 1, NULL, '2026-12-08 12:16:59', '2026-12-08 12:16:55', '2026-12-08 12:16:59', NULL),
	(40, NULL, 6, 'mail', 'claim.info_requested', 'sent', 1, NULL, '2026-12-08 12:16:59', '2026-12-08 12:16:59', '2026-12-08 12:16:59', NULL),
	(41, NULL, 6, 'database', 'claim.info_provided', 'sent', 1, NULL, '2026-12-08 12:20:23', '2026-12-08 12:20:18', '2026-12-08 12:20:23', NULL),
	(42, NULL, 6, 'mail', 'claim.info_provided', 'sent', 1, NULL, '2026-12-08 12:20:23', '2026-12-08 12:20:23', '2026-12-08 12:20:23', NULL),
	(43, NULL, 6, 'database', 'claim.approved', 'sent', 1, NULL, '2026-12-08 12:25:25', '2026-12-08 12:25:20', '2026-12-08 12:25:25', NULL),
	(44, NULL, 6, 'mail', 'claim.approved', 'sent', 1, NULL, '2026-12-08 12:25:25', '2026-12-08 12:25:25', '2026-12-08 12:25:25', NULL),
	(45, NULL, 6, 'database', 'item.recovered', 'sent', 1, NULL, '2026-12-08 12:26:09', '2026-12-08 12:26:05', '2026-12-08 12:26:09', NULL),
	(46, NULL, 6, 'mail', 'item.recovered', 'sent', 1, NULL, '2026-12-08 12:26:09', '2026-12-08 12:26:09', '2026-12-08 12:26:09', NULL),
	(47, NULL, 6, 'database', 'claim.submitted', 'sent', 1, NULL, '2026-12-08 12:30:31', '2026-12-08 12:30:27', '2026-12-08 12:30:31', NULL),
	(48, NULL, 6, 'mail', 'claim.submitted', 'sent', 1, NULL, '2026-12-08 12:30:31', '2026-12-08 12:30:31', '2026-12-08 12:30:31', NULL),
	(49, NULL, 6, 'database', 'claim.approved', 'sent', 1, NULL, '2026-12-08 12:32:02', '2026-12-08 12:31:50', '2026-12-08 12:32:02', NULL),
	(50, NULL, 6, 'mail', 'claim.approved', 'sent', 1, NULL, '2026-12-08 12:32:02', '2026-12-08 12:32:02', '2026-12-08 12:32:02', NULL),
	(51, NULL, 6, 'database', 'claim.rejected', 'sent', 1, NULL, '2026-12-08 12:41:35', '2026-12-08 12:41:31', '2026-12-08 12:41:35', NULL),
	(52, NULL, 6, 'mail', 'claim.rejected', 'sent', 1, NULL, '2026-12-08 12:41:35', '2026-12-08 12:41:35', '2026-12-08 12:41:35', NULL),
	(53, '1ef6de86-6971-46b9-b31d-2358d8102ad3', 6, 'database', 'claim.submitted', 'sent', 1, NULL, '2026-12-08 12:47:51', '2026-12-08 12:47:51', '2026-12-08 12:47:51', NULL),
	(54, '1ef6de86-6971-46b9-b31d-2358d8102ad3', 6, 'mail', 'claim.submitted', 'sent', 1, NULL, '2026-12-08 12:47:57', '2026-12-08 12:47:51', '2026-12-08 12:47:57', NULL),
	(55, '17afac6b-5ba4-4717-a287-396a23e3d51c', 2, 'database', 'claim.submitted_staff', 'sent', 1, NULL, '2026-12-08 12:47:51', '2026-12-08 12:47:51', '2026-12-08 12:47:51', NULL),
	(56, '17afac6b-5ba4-4717-a287-396a23e3d51c', 2, 'mail', 'claim.submitted_staff', 'sent', 1, NULL, '2026-12-08 12:47:59', '2026-12-08 12:47:51', '2026-12-08 12:47:59', NULL),
	(57, '14bb541f-971f-4c77-8792-786f81b4cbab', 6, 'database', 'claim.info_requested', 'sent', 1, NULL, '2026-12-08 12:48:30', '2026-12-08 12:48:30', '2026-12-08 12:48:30', NULL),
	(58, '14bb541f-971f-4c77-8792-786f81b4cbab', 6, 'mail', 'claim.info_requested', 'sent', 1, NULL, '2026-12-08 12:48:34', '2026-12-08 12:48:30', '2026-12-08 12:48:34', NULL),
	(59, '697353d1-9556-40f9-9d50-8f608fd1f77f', 6, 'database', 'claim.info_requested', 'sent', 1, NULL, '2026-12-08 12:50:52', '2026-12-08 12:50:52', '2026-12-08 12:50:52', NULL),
	(60, '697353d1-9556-40f9-9d50-8f608fd1f77f', 6, 'mail', 'claim.info_requested', 'sent', 1, NULL, '2026-12-08 12:50:56', '2026-12-08 12:50:52', '2026-12-08 12:50:56', NULL),
	(61, 'd3cd7b53-e2f2-49d3-a517-d9af57d49ea4', 6, 'database', 'claim.info_provided', 'sent', 1, NULL, '2026-12-08 12:51:38', '2026-12-08 12:51:38', '2026-12-08 12:51:38', NULL),
	(62, 'd3cd7b53-e2f2-49d3-a517-d9af57d49ea4', 6, 'mail', 'claim.info_provided', 'sent', 1, NULL, '2026-12-08 12:51:43', '2026-12-08 12:51:38', '2026-12-08 12:51:43', NULL),
	(63, 'fe0023fb-dbf7-4dc6-8612-e2b83329e051', 2, 'database', 'claim.info_provided_staff', 'sent', 1, NULL, '2026-12-08 12:51:38', '2026-12-08 12:51:38', '2026-12-08 12:51:38', NULL),
	(64, 'fe0023fb-dbf7-4dc6-8612-e2b83329e051', 2, 'mail', 'claim.info_provided_staff', 'sent', 1, NULL, '2026-12-08 12:51:44', '2026-12-08 12:51:38', '2026-12-08 12:51:44', NULL);

-- Dumping structure for table boracay_lf.organizations
DROP TABLE IF EXISTS `organizations`;
CREATE TABLE IF NOT EXISTS `organizations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `organizations_code_unique` (`code`),
  KEY `organizations_type_is_active_index` (`type`,`is_active`),
  CONSTRAINT `chk_organizations_type` CHECK ((`type` in (_utf8mb4'barangay_lgu',_utf8mb4'police_station')))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.organizations: ~4 rows (approximately)
DELETE FROM `organizations`;
INSERT INTO `organizations` (`id`, `type`, `code`, `name`, `contact_email`, `contact_phone`, `address`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'barangay_lgu', 'LGU-BALABAG', 'Boracay Police Assistance Booth - Station 1 & 2 (Central)', NULL, NULL, 'White Beach Station 1-2, Boracay Island, Malay, Aklan', 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(2, 'barangay_lgu', 'LGU-MANOCMANOC', 'Boracay Police Assistance Booth - Station 3 & Cagban', NULL, NULL, 'White Beach Station 3 / Cagban Jetty Port, Boracay Island, Malay, Aklan', 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(3, 'barangay_lgu', 'LGU-YAPAK', 'Boracay Police Assistance Booth - Puka & North Beach', NULL, NULL, 'Puka Shell Beach / North Coast, Boracay Island, Malay, Aklan', 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(4, 'police_station', 'PNP-MALAY-BTAC', 'Malay Municipal Police Station - Boracay Tourist Assistance Center', NULL, NULL, 'Main Road, Boracay Island, Malay, Aklan', 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL);

-- Dumping structure for table boracay_lf.organization_barangay
DROP TABLE IF EXISTS `organization_barangay`;
CREATE TABLE IF NOT EXISTS `organization_barangay` (
  `organization_id` bigint unsigned NOT NULL,
  `barangay_id` bigint unsigned NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`organization_id`,`barangay_id`),
  KEY `organization_barangay_barangay_id_is_default_index` (`barangay_id`,`is_default`),
  CONSTRAINT `organization_barangay_barangay_id_foreign` FOREIGN KEY (`barangay_id`) REFERENCES `barangays` (`id`) ON DELETE CASCADE,
  CONSTRAINT `organization_barangay_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.organization_barangay: ~6 rows (approximately)
DELETE FROM `organization_barangay`;
INSERT INTO `organization_barangay` (`organization_id`, `barangay_id`, `is_default`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14'),
	(2, 2, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14'),
	(3, 3, 1, '2026-12-03 07:24:14', '2026-12-03 07:24:14'),
	(4, 1, 0, '2026-12-03 07:24:14', '2026-12-03 07:24:14'),
	(4, 2, 0, '2026-12-03 07:24:14', '2026-12-03 07:24:14'),
	(4, 3, 0, '2026-12-03 07:24:14', '2026-12-03 07:24:14');

-- Dumping structure for table boracay_lf.organization_invitations
DROP TABLE IF EXISTS `organization_invitations`;
CREATE TABLE IF NOT EXISTS `organization_invitations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `organization_id` bigint unsigned DEFAULT NULL,
  `role_id` bigint unsigned NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `invited_by` bigint unsigned DEFAULT NULL,
  `expires_at` timestamp NOT NULL,
  `accepted_at` timestamp NULL DEFAULT NULL,
  `accepted_user_id` bigint unsigned DEFAULT NULL,
  `revoked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `organization_invitations_token_hash_unique` (`token_hash`),
  KEY `organization_invitations_organization_id_foreign` (`organization_id`),
  KEY `organization_invitations_role_id_foreign` (`role_id`),
  KEY `organization_invitations_invited_by_foreign` (`invited_by`),
  KEY `organization_invitations_accepted_user_id_foreign` (`accepted_user_id`),
  KEY `organization_invitations_email_expires_at_index` (`email`,`expires_at`),
  CONSTRAINT `organization_invitations_accepted_user_id_foreign` FOREIGN KEY (`accepted_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `organization_invitations_invited_by_foreign` FOREIGN KEY (`invited_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `organization_invitations_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `organization_invitations_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.organization_invitations: ~0 rows (approximately)
DELETE FROM `organization_invitations`;

-- Dumping structure for table boracay_lf.organization_memberships
DROP TABLE IF EXISTS `organization_memberships`;
CREATE TABLE IF NOT EXISTS `organization_memberships` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `organization_id` bigint unsigned DEFAULT NULL,
  `org_key` bigint unsigned GENERATED ALWAYS AS (coalesce(`organization_id`,0)) STORED,
  `role_id` bigint unsigned NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `invited_by` bigint unsigned DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `org_memberships_user_org_unique` (`user_id`,`org_key`),
  KEY `organization_memberships_role_id_foreign` (`role_id`),
  KEY `organization_memberships_invited_by_foreign` (`invited_by`),
  KEY `organization_memberships_approved_by_foreign` (`approved_by`),
  KEY `organization_memberships_organization_id_status_index` (`organization_id`,`status`),
  CONSTRAINT `organization_memberships_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `organization_memberships_invited_by_foreign` FOREIGN KEY (`invited_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `organization_memberships_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `organization_memberships_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `organization_memberships_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_org_memberships_status` CHECK ((`status` in (_utf8mb4'pending',_utf8mb4'active',_utf8mb4'suspended',_utf8mb4'revoked')))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.organization_memberships: ~0 rows (approximately)
DELETE FROM `organization_memberships`;
INSERT INTO `organization_memberships` (`id`, `user_id`, `organization_id`, `role_id`, `status`, `invited_by`, `approved_by`, `approved_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 2, NULL, 1, 'active', NULL, NULL, '2026-12-03 07:24:36', '2026-12-03 07:24:36', '2026-12-03 07:24:36', NULL);

-- Dumping structure for table boracay_lf.password_reset_tokens
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.password_reset_tokens: ~0 rows (approximately)
DELETE FROM `password_reset_tokens`;

-- Dumping structure for table boracay_lf.permissions
DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'web',
  `group` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_key_unique` (`key`),
  UNIQUE KEY `permissions_key_guard_name_unique` (`key`,`guard_name`),
  KEY `permissions_group_index` (`group`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.permissions: ~35 rows (approximately)
DELETE FROM `permissions`;
INSERT INTO `permissions` (`id`, `key`, `name`, `guard_name`, `group`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'public.browse', 'Browse Public Listings', 'web', 'public', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(2, 'report.create', 'Submit Lost or Found Report', 'web', 'reports', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(3, 'report.view_own', 'View Own Reports', 'web', 'reports', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(4, 'report.encode_on_behalf', 'Encode Reports on Behalf of Walk-ins', 'web', 'reports', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(5, 'report.view_org', 'View Organization Reports', 'web', 'reports', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(6, 'report.update_org', 'Update Pre-Verification Organization Reports', 'web', 'reports', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(7, 'report.verify', 'Verify and Publish Reports', 'web', 'reports', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(8, 'report.reject', 'Reject Reports', 'web', 'reports', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(9, 'report.photo_exception', 'Approve Found Item Photo Exception', 'web', 'reports', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(10, 'image.review', 'Review Flagged Images', 'web', 'images', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(11, 'match.view', 'View Item Matches', 'web', 'matches', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(12, 'match.review', 'Confirm or Dismiss Item Matches', 'web', 'matches', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(13, 'claim.create', 'Submit Ownership Claim', 'web', 'claims', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(14, 'claim.view_own', 'View Own Claims', 'web', 'claims', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(15, 'claim.view_org', 'View Organization Claims', 'web', 'claims', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(16, 'claim.evidence_view', 'View Private Claim Evidence', 'web', 'claims', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(17, 'claim.request_info', 'Request Additional Claim Information', 'web', 'claims', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(18, 'claim.approve', 'Approve Claims', 'web', 'claims', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(19, 'claim.reject', 'Reject Claims', 'web', 'claims', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(20, 'claim.complete', 'Complete Claims', 'web', 'claims', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(21, 'recovery.record', 'Draft Recovery Turnover Record', 'web', 'recoveries', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(22, 'recovery.confirm', 'Confirm Physical Item Recovery', 'web', 'recoveries', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(23, 'custody.manage', 'Manage Item Custody Records', 'web', 'custody', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(24, 'disposal.view', 'View Disposal Monitoring Queue', 'web', 'disposals', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(25, 'disposal.propose', 'Propose Item Disposal', 'web', 'disposals', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(26, 'disposal.approve', 'Approve and Record Item Disposal', 'web', 'disposals', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(27, 'staff.invite', 'Invite Organization Staff', 'web', 'organizations', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(28, 'staff.manage', 'Manage Organization Staff', 'web', 'organizations', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(29, 'organization.manage', 'Manage Organizations', 'web', 'organizations', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(30, 'masterdata.manage', 'Manage Categories and Barangays', 'web', 'masterdata', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(31, 'location.manage', 'Manage Locations', 'web', 'masterdata', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(32, 'settings.manage', 'Manage System Settings', 'web', 'settings', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(33, 'analytics.view', 'View Dashboard and Analytics', 'web', 'analytics', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(34, 'export.generate', 'Generate CSV and PDF Exports', 'web', 'analytics', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(35, 'audit.view', 'View Audit Logs', 'web', 'audit', NULL, '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL);

-- Dumping structure for table boracay_lf.reference_sequences
DROP TABLE IF EXISTS `reference_sequences`;
CREATE TABLE IF NOT EXISTS `reference_sequences` (
  `prefix` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` smallint unsigned NOT NULL,
  `last_number` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`prefix`,`year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.reference_sequences: ~3 rows (approximately)
DELETE FROM `reference_sequences`;
INSERT INTO `reference_sequences` (`prefix`, `year`, `last_number`, `created_at`, `updated_at`, `deleted_at`) VALUES
	('BLF-C', 2026, 8, '2026-12-04 03:34:32', '2026-12-08 12:47:51', NULL),
	('BLF-F', 2026, 10, '2026-12-04 03:33:24', '2026-12-04 03:33:31', NULL),
	('BLF-L', 2026, 5, '2026-12-04 03:33:28', '2026-12-04 03:33:30', NULL);

-- Dumping structure for table boracay_lf.report_status_histories
DROP TABLE IF EXISTS `report_status_histories`;
CREATE TABLE IF NOT EXISTS `report_status_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_report_id` bigint unsigned NOT NULL,
  `dimension` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_status` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_status` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `changed_by` bigint unsigned DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `related_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `related_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `report_status_histories_changed_by_foreign` (`changed_by`),
  KEY `report_status_histories_item_report_id_created_at_index` (`item_report_id`,`created_at`),
  KEY `report_status_histories_related_type_related_id_index` (`related_type`,`related_id`),
  CONSTRAINT `report_status_histories_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `report_status_histories_item_report_id_foreign` FOREIGN KEY (`item_report_id`) REFERENCES `item_reports` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_report_status_histories_dimension` CHECK ((`dimension` in (_utf8mb4'verification',_utf8mb4'item')))
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.report_status_histories: ~28 rows (approximately)
DELETE FROM `report_status_histories`;
INSERT INTO `report_status_histories` (`id`, `item_report_id`, `dimension`, `from_status`, `to_status`, `changed_by`, `remarks`, `related_type`, `related_id`, `created_at`, `deleted_at`) VALUES
	(1, 1, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:28', NULL),
	(2, 2, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:28', NULL),
	(3, 3, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:28', NULL),
	(4, 4, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:29', NULL),
	(5, 5, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:29', NULL),
	(6, 6, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:29', NULL),
	(7, 7, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:29', NULL),
	(8, 8, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:29', NULL),
	(9, 9, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:30', NULL),
	(10, 10, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:30', NULL),
	(11, 11, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:30', NULL),
	(12, 12, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:30', NULL),
	(13, 13, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:31', NULL),
	(14, 14, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:31', NULL),
	(15, 15, 'verification', 'pending', 'verified', 1, 'Verified demo report with photo.', NULL, NULL, '2026-12-04 03:33:31', NULL),
	(16, 7, 'item', 'in_custody', 'claim_pending', 4, 'Ownership claim BLF-C-2026-000001 submitted (Attempt 1).', 'App\\Models\\Claim', 1, '2026-12-04 03:34:32', NULL),
	(17, 14, 'item', 'in_custody', 'claim_pending', 4, 'Ownership claim BLF-C-2026-000002 submitted (Attempt 1).', 'App\\Models\\Claim', 2, '2026-12-04 03:34:36', NULL),
	(18, 14, 'item', 'claim_pending', 'returned', 2, 'Item physically returned to verified owner (Maria Santos).', 'App\\Models\\ItemRecovery', 1, '2026-12-04 03:34:41', NULL),
	(19, 12, 'item', 'in_custody', 'disposal_pending', NULL, 'Flagged eligible for disposal after retention period.', NULL, NULL, '2026-12-04 03:34:42', NULL),
	(20, 3, 'item', 'in_custody', 'claim_pending', 3, 'Ownership claim BLF-C-2026-000003 submitted (Attempt 1).', 'App\\Models\\Claim', 3, '2026-12-04 03:40:00', NULL),
	(21, 3, 'item', 'claim_pending', 'returned', 2, 'Item physically returned to verified owner (DyTech).', 'App\\Models\\ItemRecovery', 2, '2026-12-04 03:50:16', NULL),
	(22, 12, 'item', 'disposal_pending', 'claim_pending', 6, 'Ownership claim BLF-C-2026-000005 submitted (Attempt 1).', 'App\\Models\\Claim', 5, '2026-12-04 04:12:10', NULL),
	(23, 12, 'item', 'claim_pending', 'in_custody', 6, 'Reverted to in custody after no active claims remained.', 'App\\Models\\Claim', 5, '2026-12-04 04:16:13', NULL),
	(24, 12, 'item', 'in_custody', 'claim_pending', 6, 'Ownership claim BLF-C-2026-000006 submitted (Attempt 2).', 'App\\Models\\Claim', 6, '2026-12-08 12:01:39', NULL),
	(25, 12, 'item', 'claim_pending', 'returned', 2, 'Item physically returned to verified owner (DyTech).', 'App\\Models\\ItemRecovery', 3, '2026-12-08 12:26:05', NULL),
	(26, 13, 'item', 'in_custody', 'claim_pending', 6, 'Ownership claim BLF-C-2026-000007 submitted (Attempt 1).', 'App\\Models\\Claim', 7, '2026-12-08 12:30:27', NULL),
	(27, 13, 'item', 'claim_pending', 'in_custody', 2, 'Reverted to in custody after no active claims remained.', 'App\\Models\\Claim', 7, '2026-12-08 12:41:31', NULL),
	(28, 13, 'item', 'in_custody', 'claim_pending', 6, 'Ownership claim BLF-C-2026-000008 submitted (Attempt 2).', 'App\\Models\\Claim', 8, '2026-12-08 12:47:51', NULL);

-- Dumping structure for table boracay_lf.roles
DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'web',
  `scope` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_key_unique` (`key`),
  UNIQUE KEY `roles_key_guard_name_unique` (`key`,`guard_name`),
  KEY `roles_scope_index` (`scope`),
  CONSTRAINT `chk_roles_scope` CHECK ((`scope` in (_utf8mb4'platform',_utf8mb4'organization',_utf8mb4'public')))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.roles: ~4 rows (approximately)
DELETE FROM `roles`;
INSERT INTO `roles` (`id`, `key`, `name`, `guard_name`, `scope`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'platform_super_admin', 'Platform Super Administrator', 'web', 'platform', 'System-wide administration across all Boracay institutions.', '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(2, 'institution_admin', 'Institution Administrator', 'web', 'organization', 'Verifies reports, decides claims, confirms recoveries, and manages institution operations.', '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(3, 'institution_staff', 'Institution Staff', 'web', 'organization', 'Encodes reports, manages custody, and assists with institutional workflows.', '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL),
	(4, 'public_user', 'Public User', 'web', 'public', 'Authenticated resident, tourist, finder, or item owner.', '2026-12-03 07:24:14', '2026-12-03 07:24:14', NULL);

-- Dumping structure for table boracay_lf.role_has_permissions
DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.role_has_permissions: ~87 rows (approximately)
DELETE FROM `role_has_permissions`;
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
	(1, 1),
	(2, 1),
	(3, 1),
	(4, 1),
	(5, 1),
	(6, 1),
	(7, 1),
	(8, 1),
	(9, 1),
	(10, 1),
	(11, 1),
	(12, 1),
	(14, 1),
	(15, 1),
	(16, 1),
	(17, 1),
	(18, 1),
	(19, 1),
	(20, 1),
	(21, 1),
	(22, 1),
	(23, 1),
	(24, 1),
	(25, 1),
	(26, 1),
	(27, 1),
	(28, 1),
	(29, 1),
	(30, 1),
	(31, 1),
	(32, 1),
	(33, 1),
	(34, 1),
	(35, 1),
	(1, 2),
	(2, 2),
	(3, 2),
	(4, 2),
	(5, 2),
	(6, 2),
	(7, 2),
	(8, 2),
	(9, 2),
	(10, 2),
	(11, 2),
	(12, 2),
	(14, 2),
	(15, 2),
	(16, 2),
	(17, 2),
	(18, 2),
	(19, 2),
	(20, 2),
	(21, 2),
	(22, 2),
	(23, 2),
	(24, 2),
	(25, 2),
	(26, 2),
	(27, 2),
	(28, 2),
	(31, 2),
	(33, 2),
	(34, 2),
	(35, 2),
	(1, 3),
	(2, 3),
	(3, 3),
	(4, 3),
	(5, 3),
	(6, 3),
	(10, 3),
	(11, 3),
	(14, 3),
	(15, 3),
	(16, 3),
	(17, 3),
	(21, 3),
	(23, 3),
	(24, 3),
	(25, 3),
	(33, 3),
	(1, 4),
	(2, 4),
	(3, 4),
	(13, 4),
	(14, 4);

-- Dumping structure for table boracay_lf.sessions
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.sessions: ~3 rows (approximately)
DELETE FROM `sessions`;
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('UYKImlRs80dchOyjJ1gToWalMPIBrG7zLB0eiswD', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJmalFFNmwxT2ZHV0tNT2o0WWc0WVhGYjZGTWx2dDdnS1VuVDJCdFEzIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvaWlwbS1kc3MuZGV2LmNvbVwvZHNzXC9ub3RpZmljYXRpb25zXC91bnJlYWQifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2lpcG0tZHNzLmRldi5jb21cL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1796774190),
	('xb4HuJFt0Tf1Nvi88r16cyItAmlHOx76xG499pku', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiI5c2FTalZWeTNxZmJaU2FuY2RCNUNXZWM2NUREOTNlc1JWT1huUlVvIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2JvcmFjYXkuZGV2LmNvbVwvYWRtaW5cL2NsYWltc1wvaS1zX2J5clNxaURsXzZzLURNS1R1cllobGFUV3hrcHlULTVndmUyYUVzMkhaTEZRNlhGRHV0ODRHOVhETTdOWCIsInJvdXRlIjoiYWRtaW4uY2xhaW1zLnNob3cifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6Mn0=', 1796774421);

-- Dumping structure for table boracay_lf.system_settings
DROP TABLE IF EXISTS `system_settings`;
CREATE TABLE IF NOT EXISTS `system_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` json DEFAULT NULL,
  `group` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `system_settings_key_unique` (`key`),
  KEY `system_settings_updated_by_foreign` (`updated_by`),
  KEY `system_settings_group_index` (`group`),
  CONSTRAINT `system_settings_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.system_settings: ~23 rows (approximately)
DELETE FROM `system_settings`;
INSERT INTO `system_settings` (`id`, `key`, `value`, `group`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'match.min_score', '{"value": 0.55}', 'matching', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(2, 'match.high_score', '{"value": 0.75}', 'matching', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(3, 'match.date_window_before_days', '{"value": 2}', 'matching', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(4, 'match.date_window_after_days', '{"value": 90}', 'matching', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(5, 'matching.image_enabled', '{"value": true}', 'matching', 2, '2026-12-03 06:32:59', '2026-12-03 08:00:02', NULL),
	(6, 'matching.visual_search_enabled', '{"value": true}', 'matching', 2, '2026-12-03 06:32:59', '2026-12-03 08:00:27', NULL),
	(7, 'matching.visual_search_min_score', '{"value": 0.64}', 'matching', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(8, 'match.weights', '{"date": 0.1, "brand": 0.1, "color": 0.1, "model": 0.05, "category": 0.2, "location": 0.1, "item_name": 0.15, "description": 0.2}', 'matching', NULL, '2026-12-03 06:32:59', '2026-12-03 07:55:51', NULL),
	(9, 'image_validation.fail_mode', '{"value": "review"}', 'image_validation', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(10, 'image_validation.blur_reject_threshold', '{"value": 80}', 'image_validation', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(11, 'image_validation.blur_review_threshold', '{"value": 120}', 'image_validation', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(12, 'image_validation.dark_mean_threshold', '{"value": 45}', 'image_validation', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(13, 'image_validation.bright_mean_threshold', '{"value": 220}', 'image_validation', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(14, 'image_validation.object_reject_threshold', '{"value": 0.35}', 'image_validation', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(15, 'image_validation.object_review_threshold', '{"value": 0.55}', 'image_validation', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(16, 'detection.yolo_enabled', '{"value": false}', 'detection', NULL, '2026-12-03 06:32:59', '2026-12-04 04:18:45', NULL),
	(17, 'detection.yolo_confidence_threshold', '{"value": 0.4}', 'detection', 2, '2026-12-03 06:32:59', '2026-12-03 08:08:54', NULL),
	(18, 'claims.require_verified_user', '{"value": false}', 'claims', 2, '2026-12-03 06:32:59', '2026-12-08 11:59:28', NULL),
	(19, 'claims.max_verification_attempts', '{"value": 3}', 'claims', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(20, 'disposal.retention_days', '{"value": 180}', 'disposal', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(21, 'institutions.admins_can_manage_staff', '{"value": true}', 'institutions', NULL, '2026-12-03 06:32:59', '2026-12-03 06:32:59', NULL),
	(22, 'notifications.email_enabled', '{"value": true}', 'notifications', 2, '2026-12-03 06:32:59', '2026-12-03 08:00:32', NULL),
	(23, 'translation.content_enabled', '{"value": true}', 'localization', 2, '2026-12-03 06:32:59', '2026-12-03 08:06:03', NULL);

-- Dumping structure for table boracay_lf.translations
DROP TABLE IF EXISTS `translations`;
CREATE TABLE IF NOT EXISTS `translations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `translatable_type` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `translatable_id` bigint unsigned NOT NULL,
  `field` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `locale` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `source_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `translated_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `provider` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `translations_unique_target` (`translatable_type`,`translatable_id`,`field`,`locale`),
  KEY `translations_morph_idx` (`translatable_type`,`translatable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.translations: ~23 rows (approximately)
DELETE FROM `translations`;
INSERT INTO `translations` (`id`, `translatable_type`, `translatable_id`, `field`, `locale`, `source_hash`, `translated_text`, `provider`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'text', 0, 'c887f134c26ea8310e1fb4bd6fbab7b6', 'ko', 'c887f134c26ea8310e1fb4bd6fbab7b640393bd1b556e62691c7a442be92ec2a', '주 내용으로 건너뛰기', 'google_free', '2026-12-03 07:24:12', '2026-12-03 07:24:12', NULL),
	(2, 'text', 0, 'fbaaed5880ccd743c9652e4c9687a73b', 'ko', 'fbaaed5880ccd743c9652e4c9687a73ba40711d644515cdcd19eb30e3bf84555', '보라카이 분실물 센터', 'google_free', '2026-12-03 07:24:16', '2026-12-03 07:24:16', NULL),
	(3, 'text', 0, '849af174c5b12dfa88182220b80a3056', 'ko', '849af174c5b12dfa88182220b80a305693774a7d81561f83a11390184cc811c1', 'KO', 'google_free', '2026-12-03 07:24:25', '2026-12-03 07:24:25', NULL),
	(4, 'text', 0, 'ba118bf7fc9c1aedc1edb28a0aa86e0b', 'ko', 'ba118bf7fc9c1aedc1edb28a0aa86e0b43b681f222af6616e13c43be87815b06', '영어', 'google_free', '2026-12-03 07:24:27', '2026-12-03 07:24:27', NULL),
	(5, 'text', 0, 'e8a6062c5c37291ed3c80c0f2e0b035e', 'ko', 'e8a6062c5c37291ed3c80c0f2e0b035e27d014ed476d26cdca9ede7da0eb73af', '필리핀식', 'google_free', '2026-12-03 07:24:29', '2026-12-03 07:24:29', NULL),
	(6, 'text', 0, '30f959f34501d524b06cf98b3711cdff', 'ko', '30f959f34501d524b06cf98b3711cdffea10a6479a316cf2c030362e8d274740', '한국어 (Korean)', 'google_free', '2026-12-03 07:24:32', '2026-12-03 07:24:32', NULL),
	(7, 'text', 0, '4df4ce91fa85211f4559b5adc4d29cd3', 'ko', '4df4ce91fa85211f4559b5adc4d29cd31a7f6a421117f6c4323bb048de673b29', '中文 (중국어)', 'google_free', '2026-12-03 07:24:34', '2026-12-03 07:24:34', NULL),
	(8, 'text', 0, '6da707c478f800a1b4c4fb6eac67f61d', 'ko', '6da707c478f800a1b4c4fb6eac67f61d1046ecf2f3f297b1785ceb926e69c559', '日本語 (일본어)', 'google_free', '2026-12-03 07:24:39', '2026-12-03 07:24:39', NULL),
	(9, 'text', 0, 'b785e11e822c061a3a5368c55fbeb3f4', 'ko', 'b785e11e822c061a3a5368c55fbeb3f436766ef1e9b3448a605083d0b06ecddb', 'Español (스페인어)', 'google_free', '2026-12-03 07:24:41', '2026-12-03 07:24:41', NULL),
	(10, 'text', 0, '15ffb80c57c72a001fd52c613d33d845', 'ko', '15ffb80c57c72a001fd52c613d33d84503d72949f9f05cdddaf4d5bfb6a465f8', '보라카이섬 L&FS', 'google_free', '2026-12-03 07:24:44', '2026-12-03 07:24:44', NULL),
	(11, 'text', 0, '11c4c9beeb1da7ae675245ac0a3d3169', 'ko', '11c4c9beeb1da7ae675245ac0a3d3169314b5dda77e49f9dfa5956e350d70771', 'ID 인증', 'google_free', '2026-12-03 07:24:47', '2026-12-03 07:24:47', NULL),
	(12, 'text', 0, '33c8e8de41c3a35124251370e2a36e4d', 'ko', '33c8e8de41c3a35124251370e2a36e4d589f8789d80630abbbeceb933d3fb58f', '미인증', 'google_free', '2026-12-03 07:24:50', '2026-12-03 07:24:50', NULL),
	(13, 'text', 0, 'd7ddb81d27bfaa5471ea3d223dfdb4ac', 'ko', 'd7ddb81d27bfaa5471ea3d223dfdb4ac701895522fb5e053f70a50e300eafbe2', '아클란주 말라이, 보라카이섬', 'google_free', '2026-12-03 07:24:53', '2026-12-03 07:24:53', NULL),
	(14, 'text', 0, '5410cc62dd5b04f6e8e8ee3db65625e4', 'ko', '5410cc62dd5b04f6e8e8ee3db65625e46eda89a9f843c72b72c16ea54323eaa8', '키워드를 사용하거나 분실물 사진을 업로드하여 보라카이섬 명소 및 역에서 확인된 분실물을 검색하세요.', 'google_free', '2026-12-03 07:24:57', '2026-12-03 07:24:57', NULL),
	(15, 'text', 0, '1b67e71c0bb5de7e7c25a4cd8ffc94e8', 'ko', '1b67e71c0bb5de7e7c25a4cd8ffc94e8506893d62e694c777e88ce70bb8ce1d7', '전체 매장', 'google_free', '2026-12-03 07:25:00', '2026-12-03 07:25:00', NULL),
	(16, 'text', 0, 'ed4632f8c679a4850b5a7e98edcc5787', 'ko', 'ed4632f8c679a4850b5a7e98edcc578764c4aa0bcadf696af47373f8c63450b5', '찾은 아이템만', 'google_free', '2026-12-03 07:25:02', '2026-12-03 07:25:02', NULL),
	(17, 'text', 0, '74aeb8678b8f85658c1ba5598743f995', 'ko', '74aeb8678b8f85658c1ba5598743f9951629de25fd06d8e80d1976b19cef28c7', '분실물만 해당', 'google_free', '2026-12-03 07:25:04', '2026-12-03 07:25:04', NULL),
	(18, 'text', 0, '781e537bf65fccb44ac728a8bc14f322', 'ko', '781e537bf65fccb44ac728a8bc14f3225afa5192f952ccba4d73862bff682419', '카메라 사용(YOLO)', 'google_free', '2026-12-03 07:25:09', '2026-12-03 07:25:09', NULL),
	(19, 'text', 0, '71362705fa70602f50d2bd57a0bc305f', 'ko', '71362705fa70602f50d2bd57a0bc305f1db60d453e8bf48188de0ed575dfe339', '파일 드래그 및 드롭 파일 은 여기', 'google_free', '2026-12-03 07:25:14', '2026-12-03 07:25:14', NULL),
	(20, 'text', 0, 'dbb5026f3e72c4843e46270d6ff94f7a', 'ko', 'dbb5026f3e72c4843e46270d6ff94f7ae45cf12339180c31ef561d7215a5bd57', '아이템 사진 1~5장(JPG, PNG, WEBP, 각 사진 최대 5MB)을 끌어다 놓으세요.', 'google_free', '2026-12-03 07:25:23', '2026-12-03 07:25:23', NULL),
	(21, 'text', 0, '38557d6f36f3f0ae5e96c6f4b34371d6', 'ko', '38557d6f36f3f0ae5e96c6f4b34371d636f5c1470f96fbd67447d5ed23fc7401', '분실물 확인 완료 항목만 검색', 'google_free', '2026-12-03 07:25:41', '2026-12-03 07:25:41', NULL),
	(22, 'text', 0, 'be02f7f795727dc413dfc67aa3d995a4', 'ko', 'be02f7f795727dc413dfc67aa3d995a4747a1d8065079da34125659a5b7bf858', '스캔 및 일치 항목 찾기', 'google_free', '2026-12-03 07:25:46', '2026-12-03 07:25:46', NULL),
	(23, 'text', 0, '6b46cb7814332a7a874fd73ab59f7de1', 'ko', '6b46cb7814332a7a874fd73ab59f7de1549a3f868569cf30234e33bd1584c73b', '결과 지우기', 'google_free', '2026-12-03 07:25:50', '2026-12-03 07:25:50', NULL);

-- Dumping structure for table boracay_lf.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `google_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `locale` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `identity_verification_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unverified',
  `identity_id_type` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `identity_id_number_last4` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `identity_document_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `identity_submitted_at` timestamp NULL DEFAULT NULL,
  `identity_verified_by` bigint unsigned DEFAULT NULL,
  `identity_verified_at` timestamp NULL DEFAULT NULL,
  `identity_rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_google_id_unique` (`google_id`),
  KEY `users_status_index` (`status`),
  KEY `users_identity_verified_by_foreign` (`identity_verified_by`),
  CONSTRAINT `users_identity_verified_by_foreign` FOREIGN KEY (`identity_verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_users_status` CHECK ((`status` in (_utf8mb4'active',_utf8mb4'suspended')))
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.users: ~7 rows (approximately)
DELETE FROM `users`;
INSERT INTO `users` (`id`, `google_id`, `name`, `email`, `avatar_url`, `locale`, `status`, `identity_verification_status`, `identity_id_type`, `identity_id_number_last4`, `identity_document_path`, `identity_submitted_at`, `identity_verified_by`, `identity_verified_at`, `identity_rejection_reason`, `last_login_at`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, '107670567766627012177', 'ANTONIO JR PILOTON', 'alpiloton@adssu.edu.ph', 'https://lh3.googleusercontent.com/a/ACg8ocKDf0cwUyl9AYEjOcxlfUAz-VJVshrb1kSYbtElhgSQ4C_ilsU=s96-c', 'en', 'active', 'unverified', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-03 12:53:31', '2026-12-03 07:16:02', NULL, 'pFOHAdoPI334QTGSRybLdcuF86Igc4YuhWwo3oz0IYka74E8klStBP2Oszgl', '2026-12-03 07:16:02', '2026-12-03 12:53:31', NULL),
	(2, '111780749876608043517', 'Boracay Island L&FS', 'boracaylostandfoundsystem@gmail.com', 'https://lh3.googleusercontent.com/a/ACg8ocLF-GNdxeDK6dvjWanDcCqx1BHPffAarTEWf3cL9fz8yuGXKw=s96-c', 'en', 'active', 'verified', 'Driver\'s License', '4484', 'user-verifications/2/4c0a82a4-813e-41b1-aa13-73c1432d116b.jpg', '2026-12-03 07:24:28', 2, '2026-12-03 07:25:22', NULL, '2026-12-08 23:56:10', '2026-12-03 07:16:32', NULL, 'mhrbcJjSzrdWCWaYFgPWMDO3098sitveBmJicN4si3jESln4zuRHFPEmMiQ1', '2026-12-03 07:16:32', '2026-12-08 23:56:10', NULL),
	(3, '112090857259724913006', 'ANTONIO JR. PILOTON', 'antoniojrpiloton@gmail.com', 'https://lh3.googleusercontent.com/a/ACg8ocKkyDZe64PBZKwzpp0RZycR0EkIrvLozpRb9PuWO14e-MU6Upk=s96-c', 'en', 'active', 'verified', 'Driver\'s License', '4484', 'user-verifications/3/68d6dc13-d08a-4ba3-a9ec-e8f2ad9efbe4.webp', '2026-12-04 03:35:58', 2, '2026-12-04 03:37:08', NULL, '2026-12-08 11:55:07', '2026-12-04 03:20:04', NULL, 'svIzXULIP5buSGkuoYG96KMqnvlyVy622g7ZRqPKlOHagoepEqUnayH39kEt', '2026-12-04 03:20:04', '2026-12-08 11:55:07', NULL),
	(4, 'demo-public-1', 'Maria Santos', 'maria.santos@example.com', NULL, 'en', 'active', 'verified', 'Philippine National ID', '4821', NULL, NULL, 2, '2026-12-02 03:34:32', NULL, NULL, NULL, NULL, NULL, '2026-12-04 03:34:32', '2026-12-04 03:34:32', NULL),
	(5, 'demo-public-2', 'Kenji Tanaka', 'kenji.tanaka@example.com', NULL, 'en', 'active', 'pending', 'Passport', '7390', 'user-verifications/5/demo-id.jpg', '2026-12-04 00:34:32', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-04 03:34:32', '2026-12-04 03:34:32', NULL),
	(6, '109712363337127066789', 'DyTech', 'dytech98@gmail.com', 'https://lh3.googleusercontent.com/a/ACg8ocJUJDi_i5pzs5u7JtSUzVT23fDhzW2OZtRJfYcT18slRdol3g=s96-c', 'en', 'active', 'verified', 'Passport', 'dfgsdfg', 'user-verifications/6/db446e96-f254-4833-8523-4a341b07edba.webp', '2026-12-04 03:46:35', 2, '2026-12-04 03:46:44', NULL, '2026-12-08 12:01:05', '2026-12-04 03:40:45', NULL, 'eOAgsJWU3CJgQnr6pwnfCK6XTIKpIWbc8bVq1EGdhevFseyyngzBQuassiRE', '2026-12-04 03:40:45', '2026-12-08 12:01:05', NULL),
	(7, '114932588017819793526', 'ANTONIO JR. PILOTON', 'apiloton@ssct.edu.ph', 'https://lh3.googleusercontent.com/a/ACg8ocL3wAymfBAhWbSdEodGOmAd_GQYm5owScFjk3IjUnV-AxNh7o8=s96-c', 'en', 'active', 'unverified', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 05:22:00', '2026-12-08 05:22:00', NULL, 'EBEu2uphMT1NCug3ji4eTaN1cUSv3fPz216peZwGxV7JWa7AkKDfekEAWduz', '2026-12-08 05:22:00', '2026-12-08 05:22:00', NULL);

-- Dumping structure for table boracay_lf.verification_attempts
DROP TABLE IF EXISTS `verification_attempts`;
CREATE TABLE IF NOT EXISTS `verification_attempts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `claim_id` bigint unsigned DEFAULT NULL,
  `item_report_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `attempt_number` int unsigned NOT NULL DEFAULT '1',
  `action` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `checklist` json DEFAULT NULL,
  `score` tinyint unsigned DEFAULT NULL,
  `verified_by` bigint unsigned DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `attempted_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `verification_attempts_user_id_foreign` (`user_id`),
  KEY `verification_attempts_verified_by_foreign` (`verified_by`),
  KEY `verification_attempts_item_report_id_user_id_index` (`item_report_id`,`user_id`),
  KEY `verification_attempts_claim_id_attempted_at_index` (`claim_id`,`attempted_at`),
  CONSTRAINT `verification_attempts_claim_id_foreign` FOREIGN KEY (`claim_id`) REFERENCES `claims` (`id`) ON DELETE CASCADE,
  CONSTRAINT `verification_attempts_item_report_id_foreign` FOREIGN KEY (`item_report_id`) REFERENCES `item_reports` (`id`) ON DELETE CASCADE,
  CONSTRAINT `verification_attempts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `verification_attempts_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table boracay_lf.verification_attempts: ~26 rows (approximately)
DELETE FROM `verification_attempts`;
INSERT INTO `verification_attempts` (`id`, `claim_id`, `item_report_id`, `user_id`, `attempt_number`, `action`, `status`, `checklist`, `score`, `verified_by`, `remarks`, `attempted_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 7, 4, 1, 'claim_submitted', 'submitted', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'Claim submitted by claimant (Attempt 1 of 3).', '2026-12-04 03:34:32', '2026-12-04 03:34:32', '2026-12-04 03:34:32'),
	(2, 2, 14, 4, 1, 'claim_submitted', 'submitted', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'Claim submitted by claimant (Attempt 1 of 3).', '2026-12-04 03:34:36', '2026-12-04 03:34:36', '2026-12-04 03:34:36'),
	(3, 2, 14, 4, 1, 'approved', 'approved', '{"ownership_match": false, "evidence_verified": false, "identity_verified": true, "distinguishing_match": false}', 25, 2, 'Verified ID and boarding pass details match. Owner to claim directly at the Police Station.', '2026-12-04 03:34:39', '2026-12-04 03:34:39', '2026-12-04 03:34:39'),
	(4, 3, 3, 3, 1, 'claim_submitted', 'submitted', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'Claim submitted by claimant (Attempt 1 of 3).', '2026-12-04 03:40:00', '2026-12-04 03:40:00', '2026-12-04 03:40:00'),
	(5, 4, 3, 6, 1, 'claim_submitted', 'submitted', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'Claim submitted by claimant (Attempt 1 of 3).', '2026-12-04 03:47:08', '2026-12-04 03:47:08', '2026-12-04 03:47:08'),
	(6, 4, 3, 6, 1, 'info_requested', 'info_requested', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, 2, 'Submit additional infor po', '2026-12-04 03:48:01', '2026-12-04 03:48:01', '2026-12-04 03:48:01'),
	(7, 4, 3, 6, 1, 'info_provided', 'under_review', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'basta akoa na', '2026-12-04 03:48:27', '2026-12-04 03:48:27', '2026-12-04 03:48:27'),
	(8, 4, 3, 6, 1, 'info_requested', 'info_requested', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, 2, 'AHHAHAHAHAHAH..bahala kaw', '2026-12-04 03:49:12', '2026-12-04 03:49:12', '2026-12-04 03:49:12'),
	(9, 4, 3, 6, 1, 'info_provided', 'under_review', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'Akoa lage na.. huhuhuhuhu', '2026-12-04 03:49:27', '2026-12-04 03:49:27', '2026-12-04 03:49:27'),
	(10, 4, 3, 6, 1, 'approved', 'approved', '{"ownership_match": true, "evidence_verified": false, "identity_verified": true, "distinguishing_match": true}', 75, 2, 'gdfgsdf Owner to claim directly at the Police Station.', '2026-12-04 03:49:48', '2026-12-04 03:49:48', '2026-12-04 03:49:48'),
	(11, 5, 12, 6, 1, 'claim_submitted', 'submitted', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'Claim submitted by claimant (Attempt 1 of 3).', '2026-12-04 04:12:10', '2026-12-04 04:12:10', '2026-12-04 04:12:10'),
	(12, 5, 12, 6, 1, 'withdrawn', 'withdrawn', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'Claim withdrawn by claimant.', '2026-12-04 04:16:13', '2026-12-04 04:16:13', '2026-12-04 04:16:13'),
	(13, 6, 12, 6, 2, 'claim_submitted', 'submitted', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'Claim submitted by claimant (Attempt 2 of 3).', '2026-12-08 12:01:39', '2026-12-08 12:01:39', '2026-12-08 12:01:39'),
	(14, 6, 12, 6, 2, 'info_requested', 'info_requested', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, 2, 'another infor', '2026-12-08 12:02:22', '2026-12-08 12:02:22', '2026-12-08 12:02:22'),
	(15, 6, 12, 6, 2, 'info_provided', 'under_review', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'naay gisi sa kilid po', '2026-12-08 12:06:50', '2026-12-08 12:06:50', '2026-12-08 12:06:50'),
	(16, 6, 12, 6, 2, 'info_requested', 'info_requested', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, 2, 'Another palatandaan po?', '2026-12-08 12:10:08', '2026-12-08 12:10:08', '2026-12-08 12:10:08'),
	(17, 6, 12, 6, 2, 'info_requested', 'info_requested', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, 2, 'HAHAHAHAHAH', '2026-12-08 12:16:55', '2026-12-08 12:16:55', '2026-12-08 12:16:55'),
	(18, 6, 12, 6, 2, 'info_provided', 'under_review', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'AHAHHAHAHHA.. thank you po', '2026-12-08 12:20:18', '2026-12-08 12:20:18', '2026-12-08 12:20:18'),
	(19, 6, 12, 6, 2, 'approved', 'approved', '{"ownership_match": true, "evidence_verified": true, "identity_verified": true, "distinguishing_match": true}', 100, 2, 'Owner to claim directly at the Police Station.', '2026-12-08 12:25:20', '2026-12-08 12:25:20', '2026-12-08 12:25:20'),
	(20, 7, 13, 6, 1, 'claim_submitted', 'submitted', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'Claim submitted by claimant (Attempt 1 of 3).', '2026-12-08 12:30:27', '2026-12-08 12:30:27', '2026-12-08 12:30:27'),
	(21, 7, 13, 6, 1, 'approved', 'approved', '{"ownership_match": true, "evidence_verified": false, "identity_verified": true, "distinguishing_match": true}', 75, 2, 'Owner to claim directly at the Police Station.', '2026-12-08 12:31:50', '2026-12-08 12:31:50', '2026-12-08 12:31:50'),
	(22, 7, 13, 6, 1, 'rejected', 'rejected', '{"ownership_match": false, "evidence_verified": false, "identity_verified": true, "distinguishing_match": false}', 25, 2, 'Wrong item upon physical inspection — claimant confirmed the item is not theirs (honest mistake).', '2026-12-08 12:41:31', '2026-12-08 12:41:31', '2026-12-08 12:41:31'),
	(23, 8, 13, 6, 2, 'claim_submitted', 'submitted', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'Claim submitted by claimant (Attempt 2 of 3).', '2026-12-08 12:47:51', '2026-12-08 12:47:51', '2026-12-08 12:47:51'),
	(24, 8, 13, 6, 2, 'info_requested', 'info_requested', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, 2, 'higfdgsdf', '2026-12-08 12:48:30', '2026-12-08 12:48:30', '2026-12-08 12:48:30'),
	(25, 8, 13, 6, 2, 'info_requested', 'info_requested', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, 2, 'Another info po maam', '2026-12-08 12:50:52', '2026-12-08 12:50:52', '2026-12-08 12:50:52'),
	(26, 8, 13, 6, 2, 'info_provided', 'under_review', '{"evidence_attached": false, "identity_verified": true, "lost_report_linked": false}', NULL, NULL, 'may hiwa po sa gilid po', '2026-12-08 12:51:38', '2026-12-08 12:51:38', '2026-12-08 12:51:38');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
