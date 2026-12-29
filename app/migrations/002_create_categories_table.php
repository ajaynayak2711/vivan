<?php
/**
 * VIVAN 1.0 - Migration 002: Categories Table
 * Provided by VN Web Solution
 */

if (!defined('APP_FOLDER')) exit('No direct script access allowed');

return [
    'name'        => '002_create_categories_table',
    'description' => 'Creates the categories table for the Bootstrap CRUD demo.',
    'up' => function (mysqli $db): bool {
        $sql = "CREATE TABLE IF NOT EXISTS `categories` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(120) NOT NULL,
            `slug` VARCHAR(120) NOT NULL,
            `description` TEXT NULL,
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `created_by` INT NULL DEFAULT NULL,
            `updated_by` INT NULL DEFAULT NULL,
            `created_at` DATETIME NULL DEFAULT NULL,
            `updated_at` DATETIME NULL DEFAULT NULL,
            `deleted_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        return (bool) mysqli_query($db, $sql);
    },
    'seed' => function (mysqli $db): void {
        $res = @mysqli_query($db, "SELECT COUNT(*) AS cnt FROM `categories`");
        if (!$res || is_bool($res)) return;
        $row = mysqli_fetch_assoc($res);
        mysqli_free_result($res);
        if ((int)($row['cnt'] ?? 0) > 0) return;

        $now = date('Y-m-d H:i:s');
        $samples = [
            ['Web Modules', 'web-modules', 'Reusable web components and admin starters.', 1],
            ['Mobile Kits', 'mobile-kits', 'Companion APIs and mobile UI starter templates.', 1],
            ['ERP Plugins', 'erp-plugins', 'Accounting, inventory, and reporting extensions.', 1],
            ['Developer Tools', 'developer-tools', 'Open source developer utilities.', 1],
        ];

        $stmt = mysqli_prepare(
            $db,
            "INSERT INTO `categories` (`name`, `slug`, `description`, `is_active`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, 1, 1, ?, ?)"
        );
        if ($stmt) {
            foreach ($samples as $item) {
                mysqli_stmt_bind_param($stmt, 'sssiss', $item[0], $item[1], $item[2], $item[3], $now, $now);
                @mysqli_stmt_execute($stmt);
            }
            mysqli_stmt_close($stmt);
        }
    },
];
