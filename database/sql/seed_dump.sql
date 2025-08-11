-- MySQL schema & seed for Todo Tracker
-- Generated 2025-08-11 03:06:22 UTC

CREATE DATABASE IF NOT EXISTS `todo_tracker`;
USE `todo_tracker`;

-- core tables are created by Laravel migrations too; this dump covers app tables & Spatie permission
DROP TABLE IF EXISTS `role_has_permissions`;
DROP TABLE IF EXISTS `model_has_roles`;
DROP TABLE IF EXISTS `model_has_permissions`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `permissions`;
DROP TABLE IF EXISTS `tasks`;
DROP TABLE IF EXISTS `projects`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `personal_access_tokens`;
DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `email_verified_at` timestamp NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `projects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `est_days` int unsigned NOT NULL DEFAULT 0,
  `due_date` date NULL,
  `owner_id` bigint unsigned NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tasks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `est_days` int unsigned NOT NULL DEFAULT 0,
  `due_date` date NULL,
  `status` enum('todo','in_progress','blocked','done') NOT NULL DEFAULT 'todo',
  `priority` enum('P1','P2','P3') NOT NULL DEFAULT 'P2',
  `assigned_to` bigint unsigned NULL,
  `created_by` bigint unsigned NOT NULL,
  `completed_at` timestamp NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Spatie tables
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL DEFAULT 'web',
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL DEFAULT 'web',
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- seed admin user
INSERT INTO `users` (`id`,`name`,`email`,`password`,`created_at`,`updated_at`)
VALUES (1,'Admin','admin@example.com','$2y$10$Wl.8k6nS6lq5c8mH1e3iP.H9k30B8f3g8x2Ew5oD.6i9s5QH8N0sW','2025-08-11 03:06:22','2025-08-11 03:06:22');

-- seed roles & permissions
INSERT INTO `permissions` (`name`,`guard_name`) VALUES
('projects.view:any','web'),('projects.view:own','web'),('projects.create','web'),('projects.update:any','web'),('projects.delete:any','web'),
('tasks.view:any','web'),('tasks.view:own','web'),('tasks.create:any','web'),('tasks.create:own','web'),('tasks.assign:any','web'),
('tasks.update:any','web'),('tasks.update:own','web'),('tasks.complete:own','web'),
('team.manage','web'),('exports.run','web');

INSERT INTO `roles` (`name`,`guard_name`) VALUES
('Manager','web'),('Senior Front End','web'),('Senior Back End','web'),('Senior Mobile App','web'),
('Front End Developer','web'),('Back End Developer','web'),('UI/UX','web'),('Mobile App Developer','web'),('SEO','web');

-- grant all perms to admin-like roles (role_has_permissions)
INSERT INTO role_has_permissions (permission_id, role_id)
SELECT p.id, r.id FROM permissions p CROSS JOIN roles r
WHERE r.name IN ('Manager','Senior Front End','Senior Back End','Senior Mobile App');

-- grant own perms to contributor roles
INSERT INTO role_has_permissions (permission_id, role_id)
SELECT p.id, r.id FROM permissions p JOIN roles r
WHERE r.name IN ('Front End Developer','Back End Developer','UI/UX','Mobile App Developer','SEO')
AND p.name IN ('projects.view:own','tasks.view:own','tasks.create:own','tasks.update:own','tasks.complete:own','exports.run');

-- assign Manager role to admin user
INSERT INTO model_has_roles (role_id, model_type, model_id)
SELECT id, 'App\\Models\\User', 1 FROM roles WHERE name='Manager';
