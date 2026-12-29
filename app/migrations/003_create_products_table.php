<?php
/**
 * VIVAN 1.0 - Migration 003: Products Table
 * Provided by VN Web Solution
 */

if (!defined('APP_FOLDER')) exit('No direct script access allowed');

return [
    'name'        => '003_create_products_table',
    'description' => 'Creates the products demo table joined with categories for relational Bootstrap CRUD.',
    'up' => function (mysqli $db): bool {
        $sql = "CREATE TABLE IF NOT EXISTS `products` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `categories_id` INT UNSIGNED NULL DEFAULT NULL,
            `name` VARCHAR(150) NOT NULL,
            `sku` VARCHAR(60) NOT NULL,
            `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            `status` VARCHAR(40) NOT NULL DEFAULT 'In Stock',
            `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
            `attachment` VARCHAR(255) NULL DEFAULT NULL,
            `description` TEXT NULL,
            `created_by` INT NULL DEFAULT NULL,
            `updated_by` INT NULL DEFAULT NULL,
            `created_at` DATETIME NULL DEFAULT NULL,
            `updated_at` DATETIME NULL DEFAULT NULL,
            `deleted_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `idx_products_categories_id` (`categories_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        return (bool) mysqli_query($db, $sql);
    },
    'seed' => function (mysqli $db): void {
        $res = @mysqli_query($db, "SELECT COUNT(*) AS cnt FROM `products`");
        if (!$res || is_bool($res)) return;
        $row = mysqli_fetch_assoc($res);
        mysqli_free_result($res);
        if ((int)($row['cnt'] ?? 0) > 0) return;

        $now = date('Y-m-d H:i:s');
        $samples = [
            [1, 'VIVAN Starter Admin Pack', 'VIV-1001', '0.00', 'In Stock', 1, 'Free open source Bootstrap 5 CRUD admin starter included with VIVAN 1.0.'],
            [4, 'Auto-Migration Runner', 'VIV-1002', '0.00', 'In Stock', 1, 'Zero-config PHP 8.4/8.5 database migration engine on startup.'],
            [3, 'Invoice & Ledger Module', 'VIV-2001', '49.00', 'In Stock', 0, 'Sample relational CRUD module demonstrating pricing and categories.'],
            [2, 'REST Auth Connector', 'VIV-2002', '29.00', 'Pre-Order', 1, 'Token authentication add-on compatible with mobile apps.'],
            [1, 'DataTables Export Kit', 'VIV-3001', '19.50', 'Out of Stock', 0, 'Example item showing status labels, search, and toggle switches.'],
        ];

        $stmt = mysqli_prepare(
            $db,
            "INSERT INTO `products` (`categories_id`, `name`, `sku`, `price`, `status`, `is_featured`, `description`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, ?, ?, ?, 1, 1, ?, ?)"
        );
        if ($stmt) {
            foreach ($samples as $item) {
                mysqli_stmt_bind_param($stmt, 'issssisss', $item[0], $item[1], $item[2], $item[3], $item[4], $item[5], $item[6], $now, $now);
                @mysqli_stmt_execute($stmt);
            }
            mysqli_stmt_close($stmt);
        }
    },
];
