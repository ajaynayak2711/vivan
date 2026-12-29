<?php
/**
 * VIVAN 1.0 - Migration 001: Users Table
 * Provided by VN Web Solution
 */

if (!defined('APP_FOLDER')) exit('No direct script access allowed');

return [
    'name'        => '001_create_users_table',
    'description' => 'Creates the users table for Admin Panel login, roles, and user management.',
    'up' => function (mysqli $db): bool {
        $sql = "CREATE TABLE IF NOT EXISTS `users` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(100) NOT NULL,
            `username` VARCHAR(60) NOT NULL,
            `email` VARCHAR(120) NOT NULL,
            `password` VARCHAR(255) NOT NULL,
            `user_role_id` TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '1=Admin, 2=Staff, 3=User',
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `created_by` INT NULL DEFAULT NULL,
            `updated_by` INT NULL DEFAULT NULL,
            `created_at` DATETIME NULL DEFAULT NULL,
            `updated_at` DATETIME NULL DEFAULT NULL,
            `deleted_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_users_username` (`username`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        return (bool) mysqli_query($db, $sql);
    },
    'seed' => function (mysqli $db, array $admin_seed = []): void {
        if (function_exists('ensureAdminAccountSeeded')) {
            ensureAdminAccountSeeded($db, $admin_seed);
        }
    },
];
