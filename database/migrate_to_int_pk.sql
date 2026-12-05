-- ============================================================================
-- Aurelia Hotel & Restaurant Management
-- Path 2 Migration: Normalize all 20 tables to INT UNSIGNED AUTO_INCREMENT PK
-- Target: if0_43514462_aurelia (MariaDB 11.8 / phpMyAdmin)
--
-- SAFETY:
--   1. Make sure you already downloaded your full .sql backup from phpMyAdmin.
--   2. Preserves ALL existing rows in users (3), staff (2), hr_documents (2),
--      menu_categories (7), menu_items (28), orders (2), order_items (6),
--      bills (2), bill_items (4), notifications (6), and app_settings (2).
--   3. Fixes customers.phone (INT -> VARCHAR(40)) and adds missing UI columns
--      to departments (location, staff_count, shift, description).
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

-- 1. app_settings (preserves 2 rows)
ALTER TABLE `app_settings`
  DROP PRIMARY KEY,
  ADD COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST,
  ADD UNIQUE KEY `uq_app_settings_key` (`setting_key`);

-- 2. users & sessions (preserves 3 users + password hashes/salts)
ALTER TABLE `sessions`
  DROP FOREIGN KEY `fk_sessions_user`,
  DROP PRIMARY KEY,
  DROP INDEX `idx_sessions_user_id`;

ALTER TABLE `users`
  DROP PRIMARY KEY,
  CHANGE COLUMN `id` `user_uid` VARCHAR(64) NOT NULL,
  ADD COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST,
  ADD UNIQUE KEY `uq_users_uid` (`user_uid`);

ALTER TABLE `sessions`
  ADD COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST,
  MODIFY COLUMN `user_id` INT UNSIGNED NOT NULL,
  ADD UNIQUE KEY `uq_sessions_token` (`token`),
  ADD KEY `idx_sessions_user_id` (`user_id`),
  ADD CONSTRAINT `fk_sessions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

-- 3. staff (preserves 2 rows: EMP-2026-01, EMP-2026-02)
ALTER TABLE `staff`
  DROP PRIMARY KEY,
  CHANGE COLUMN `id` `emp_code` VARCHAR(64) NOT NULL,
  ADD COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST,
  ADD UNIQUE KEY `uq_staff_emp_code` (`emp_code`);

-- 4. departments (0 rows; adds missing UI fields + INT AUTO_INCREMENT PK)
ALTER TABLE `departments`
  MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  ADD COLUMN `location` VARCHAR(150) DEFAULT NULL AFTER `head_name`,
  ADD COLUMN `staff_count` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `location`,
  ADD COLUMN `shift` VARCHAR(100) DEFAULT NULL AFTER `staff_count`,
  ADD COLUMN `description` TEXT DEFAULT NULL AFTER `shift`,
  ADD UNIQUE KEY `uq_departments_code` (`code`);

-- 5. customers (0 rows; adds AUTO_INCREMENT, fixes customer_code & phone types)
ALTER TABLE `customers`
  MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  MODIFY COLUMN `customer_code` VARCHAR(64) NOT NULL,
  MODIFY COLUMN `phone` VARCHAR(40) DEFAULT NULL;

-- 6. attendance_records (0 rows; INT PK + INT FK -> staff.id)
ALTER TABLE `attendance_records`
  DROP INDEX `uq_emp_att_date`,
  MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  MODIFY COLUMN `emp_id` INT UNSIGNED NOT NULL,
  ADD UNIQUE KEY `uq_emp_att_date` (`emp_id`, `att_date`),
  ADD CONSTRAINT `fk_attendance_staff` FOREIGN KEY (`emp_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

-- 7. holidays (0 rows)
ALTER TABLE `holidays`
  MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT;

-- 8. leave_categories (0 rows)
ALTER TABLE `leave_categories`
  MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  ADD UNIQUE KEY `uq_leave_category_name` (`name`);

-- 9. leave_requests (0 rows; INT PK + INT FK -> staff.id)
ALTER TABLE `leave_requests`
  MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  MODIFY COLUMN `emp_id` INT UNSIGNED NOT NULL,
  ADD KEY `idx_leave_requests_emp_id` (`emp_id`),
  ADD CONSTRAINT `fk_leave_requests_staff` FOREIGN KEY (`emp_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

-- 10. salary_grades (0 rows)
ALTER TABLE `salary_grades`
  MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  ADD UNIQUE KEY `uq_salary_grade_name` (`grade_name`);

-- 11. payroll_records (0 rows; INT PK + INT FK -> staff.id)
ALTER TABLE `payroll_records`
  MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  MODIFY COLUMN `emp_id` INT UNSIGNED NOT NULL,
  ADD KEY `idx_payroll_emp_id` (`emp_id`),
  ADD CONSTRAINT `fk_payroll_staff` FOREIGN KEY (`emp_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

-- 12. hr_documents (preserves 2 rows; maps staff_id FK -> staff.id)
ALTER TABLE `hr_documents`
  DROP PRIMARY KEY,
  CHANGE COLUMN `id` `doc_code` VARCHAR(64) NOT NULL,
  CHANGE COLUMN `emp_id` `emp_code` VARCHAR(64) NOT NULL,
  ADD COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST,
  ADD COLUMN `staff_id` INT UNSIGNED DEFAULT NULL AFTER `doc_code`,
  ADD UNIQUE KEY `uq_hr_doc_code` (`doc_code`),
  ADD KEY `idx_hr_doc_staff_id` (`staff_id`);

UPDATE `hr_documents` d
LEFT JOIN `staff` s ON d.`emp_code` = s.`emp_code`
SET d.`staff_id` = s.`id`;

ALTER TABLE `hr_documents`
  ADD CONSTRAINT `fk_hr_docs_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE SET NULL;

-- 13. menu_categories (7 rows) & menu_items (preserves 28 rows + links category_id)
ALTER TABLE `menu_categories`
  MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `menu_items`
  DROP PRIMARY KEY,
  CHANGE COLUMN `id` `item_code` VARCHAR(64) NOT NULL,
  ADD COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST,
  ADD COLUMN `category_id` INT UNSIGNED DEFAULT NULL AFTER `name`,
  ADD UNIQUE KEY `uq_menu_item_code` (`item_code`),
  ADD KEY `idx_menu_items_cat_id` (`category_id`);

UPDATE `menu_items` mi
JOIN `menu_categories` mc ON mi.`category` = mc.`name`
SET mi.`category_id` = mc.`id`;

ALTER TABLE `menu_items`
  ADD CONSTRAINT `fk_menu_items_category` FOREIGN KEY (`category_id`) REFERENCES `menu_categories` (`id`) ON DELETE SET NULL;

-- 14. orders (2 rows) & order_items (preserves 6 rows + remaps FKs to INT)
ALTER TABLE `order_items`
  DROP FOREIGN KEY `fk_order_items_order`,
  DROP INDEX `idx_order_items_order_id`,
  CHANGE COLUMN `order_id` `legacy_order_id` VARCHAR(64) NOT NULL,
  CHANGE COLUMN `menu_item_id` `legacy_menu_item_id` VARCHAR(64) DEFAULT NULL,
  MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `orders`
  DROP PRIMARY KEY,
  CHANGE COLUMN `id` `legacy_id` VARCHAR(64) NOT NULL,
  ADD COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST;

ALTER TABLE `order_items`
  ADD COLUMN `order_id` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `id`,
  ADD COLUMN `menu_item_id` INT UNSIGNED DEFAULT NULL AFTER `order_id`;

UPDATE `order_items` oi
JOIN `orders` o ON oi.`legacy_order_id` = o.`legacy_id`
SET oi.`order_id` = o.`id`;

UPDATE `order_items` oi
LEFT JOIN `menu_items` mi ON oi.`legacy_menu_item_id` = mi.`item_code`
SET oi.`menu_item_id` = mi.`id`;

ALTER TABLE `orders`
  DROP COLUMN `legacy_id`;

ALTER TABLE `order_items`
  DROP COLUMN `legacy_order_id`,
  DROP COLUMN `legacy_menu_item_id`,
  ADD KEY `idx_order_items_order_id` (`order_id`),
  ADD KEY `idx_order_items_menu_item_id` (`menu_item_id`),
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_menu` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE SET NULL;

-- 15. bills (2 rows) & bill_items (preserves 4 rows + remaps FKs to INT)
ALTER TABLE `bill_items`
  DROP FOREIGN KEY `fk_bill_items_bill`,
  DROP INDEX `idx_bill_items_bill_id`,
  CHANGE COLUMN `bill_id` `legacy_bill_id` VARCHAR(64) NOT NULL,
  MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `bills`
  DROP PRIMARY KEY,
  CHANGE COLUMN `id` `legacy_id` VARCHAR(64) NOT NULL,
  CHANGE COLUMN `linked_order_id` `legacy_linked_order` VARCHAR(64) DEFAULT NULL,
  ADD COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST,
  ADD COLUMN `linked_order_id` INT UNSIGNED DEFAULT NULL AFTER `status`;

UPDATE `bills` b
LEFT JOIN `orders` o ON b.`legacy_linked_order` = o.`order_number`
SET b.`linked_order_id` = o.`id`;

ALTER TABLE `bill_items`
  ADD COLUMN `bill_id` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `id`;

UPDATE `bill_items` bi
JOIN `bills` b ON bi.`legacy_bill_id` = b.`legacy_id`
SET bi.`bill_id` = b.`id`;

ALTER TABLE `bills`
  DROP COLUMN `legacy_id`,
  DROP COLUMN `legacy_linked_order`,
  ADD KEY `idx_bills_linked_order` (`linked_order_id`),
  ADD CONSTRAINT `fk_bills_order` FOREIGN KEY (`linked_order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL;

ALTER TABLE `bill_items`
  DROP COLUMN `legacy_bill_id`,
  ADD KEY `idx_bill_items_bill_id` (`bill_id`),
  ADD CONSTRAINT `fk_bill_items_bill` FOREIGN KEY (`bill_id`) REFERENCES `bills` (`id`) ON DELETE CASCADE;

-- 16. notifications (preserves 6 rows)
ALTER TABLE `notifications`
  DROP PRIMARY KEY,
  CHANGE COLUMN `id` `notif_code` VARCHAR(64) NOT NULL,
  ADD COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST,
  ADD UNIQUE KEY `uq_notifications_code` (`notif_code`);
