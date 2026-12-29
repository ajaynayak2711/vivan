<?php
/**
 * VIVAN 1.0 - Migration 004: Custom Dynamic Menus & Fields Tables
 * Enables no-code menu + SQL table + CRUD creation from the Admin Panel.
 */

if (!defined('APP_FOLDER')) exit('No direct script access allowed');

return [
    'name'        => '004_create_custom_menus_table',
    'description' => 'Creates custom_menus and custom_menu_fields tables for no-code dynamic CRUD generation.',
    'up' => function (mysqli $db): bool {
        $sqlMenus = "CREATE TABLE IF NOT EXISTS `custom_menus` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `menu_name` VARCHAR(100) NOT NULL,
            `slug` VARCHAR(100) NOT NULL,
            `table_name` VARCHAR(100) NOT NULL,
            `icon` VARCHAR(60) NOT NULL DEFAULT 'bi-table',
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `created_by` INT NULL DEFAULT NULL,
            `updated_by` INT NULL DEFAULT NULL,
            `created_at` DATETIME NULL DEFAULT NULL,
            `updated_at` DATETIME NULL DEFAULT NULL,
            `deleted_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_custom_menus_slug` (`slug`),
            UNIQUE KEY `uniq_custom_menus_table` (`table_name`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        if (!mysqli_query($db, $sqlMenus)) {
            return false;
        }

        $sqlFields = "CREATE TABLE IF NOT EXISTS `custom_menu_fields` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `custom_menus_id` INT UNSIGNED NOT NULL,
            `field_label` VARCHAR(100) NOT NULL,
            `column_name` VARCHAR(64) NOT NULL,
            `field_type` VARCHAR(30) NOT NULL DEFAULT 'text',
            `options_text` TEXT NULL,
            `is_required` TINYINT(1) NOT NULL DEFAULT 0,
            `show_in_table` TINYINT(1) NOT NULL DEFAULT 1,
            `col_width` TINYINT UNSIGNED NOT NULL DEFAULT 6,
            `sort_order` INT NOT NULL DEFAULT 0,
            `created_by` INT NULL DEFAULT NULL,
            `updated_by` INT NULL DEFAULT NULL,
            `created_at` DATETIME NULL DEFAULT NULL,
            `updated_at` DATETIME NULL DEFAULT NULL,
            `deleted_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `idx_cmf_menu_id` (`custom_menus_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        return (bool) mysqli_query($db, $sqlFields);
    },
];
