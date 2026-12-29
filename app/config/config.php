<?php
/**
 * VIVAN 1.0 - Open Source PHP CRUD Framework
 * Main Configuration File
 */

// Branding & Company Settings
global $company_name, $company_logo;
$company_name = 'Nandini Publication';
$company_logo = '';

// Database Credentials
global $db_hostname, $db_username, $db_password, $db_name, $is_installed;
$db_hostname  = 'localhost';
$db_username  = 'root';
$db_password  = '';
$db_name      = 'nandini_publication';
$is_installed = true;

// Application Settings
global $default_file, $app_url, $environment, $is_csrf;
$default_file = 'home.php'; // Default start & help page
$app_url      = ''; // Leave blank to auto-detect

// Security & Environment
$is_csrf     = true;
$environment = 'production'; // Options: 'development' or 'production'
