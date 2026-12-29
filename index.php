<?php
/**
 * VIVAN 1.0 - Open Source PHP CRUD Framework
 * Provided free by VN Web Solution (https://vnwebsolution.in)
 * Compatible with PHP 8.4 & PHP 8.5
 */

// === 1. START OUTPUT BUFFERING ===
ob_start();

// 2. Define core framework and application constants
define('ROOT_PATH', __DIR__);
define('FRAMEWORK_NAME', 'VIVAN');
define('FRAMEWORK_VERSION', '1.0');
define('FRAMEWORK_AUTHOR', 'VN WEB SOLUTION');

define('APP_FOLDER', 'app');
define('CONFIG_FOLDER', 'config');
define('FUNCTION_FOLDER', 'function');
define('TEMPLATE_FOLDER', 'template');
define('REQUEST_FOLDER', 'request');
define('MIGRATION_FOLDER', 'migrations');
define('LOG_FOLDER', 'logs');

// 3. Load Main Configuration First
$main_config_file = ROOT_PATH . '/' . APP_FOLDER . '/' . CONFIG_FOLDER . '/config.php';
$install_lock_file = ROOT_PATH . '/' . APP_FOLDER . '/' . CONFIG_FOLDER . '/installed.lock';
require_once($main_config_file);

if (file_exists($install_lock_file)) {
    clearstatcache(true, $main_config_file);
    clearstatcache(true, $install_lock_file);
    $cfg_mtime = @filemtime($main_config_file) ?: 0;
    $lock_mtime = @filemtime($install_lock_file) ?: 0;

    $lock_raw = @file_get_contents($install_lock_file);
    $lock_info = is_string($lock_raw) ? json_decode($lock_raw, true) : null;
    $lock_db = is_array($lock_info) ? trim((string)($lock_info['database'] ?? '')) : '';
    $lock_company = is_array($lock_info) ? (string)($lock_info['company_name'] ?? '') : '';

    $cfg_differs_from_lock = empty($is_installed)
        || ($lock_db !== '' && $lock_db !== (string)($db_name ?? ''))
        || ($lock_company !== '' && $lock_company !== (string)($company_name ?? ''));

    if ($cfg_differs_from_lock && $lock_mtime >= $cfg_mtime) {
        $real_config_file = realpath($main_config_file) ?: $main_config_file;
        $still_cached = false;
        if (function_exists('opcache_invalidate')) {
            @opcache_invalidate($real_config_file, true);
            @opcache_invalidate($main_config_file, true);
            if (function_exists('opcache_is_script_cached')) {
                $still_cached = (bool)@opcache_is_script_cached($real_config_file);
            }
        }
        include($main_config_file);

        // Fallback if OPcache still served stale bytecode (e.g., restricted API)
        if ($still_cached && $lock_db !== '') {
            $is_installed = true;
            $db_name = $lock_db;
            if ($lock_company !== '') {
                $company_name = $lock_company;
            }
        }
    } elseif (empty($is_installed) && $cfg_mtime > $lock_mtime) {
        @unlink($install_lock_file);
    }
}

// 4. GLOBAL ERROR HANDLING ENGINE (PHP 8.4 & 8.5 Compatible)
global $environment;
if (isset($environment) && $environment === 'development') {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);

    if (!function_exists('systemLogger')) {
        function systemLogger(string $message): void
        {
            $log_dir = APP_FOLDER . '/' . LOG_FOLDER;
            if (!is_dir($log_dir)) {
                @mkdir($log_dir, 0777, true);
            }

            $date = date('Y-m-d');
            $time = date('H:i:s');
            $log_file = $log_dir . "/error-{$date}.log";
            $formatted_message = "[{$time}] {$message}" . PHP_EOL . str_repeat("-", 80) . PHP_EOL;

            @error_log($formatted_message, 3, $log_file);
        }
    }

    if (!function_exists('renderServerError')) {
        function renderServerError(): void
        {
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            $is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
                && strtolower((string)$_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

            http_response_code(500);

            if ($is_ajax) {
                header('Content-Type: application/json');
                echo json_encode([
                    'status' => false,
                    'message' => 'Internal Server Error (500). Please inspect app/logs/ for details.'
                ]);
                exit();
            }

            $error_page = APP_FOLDER . '/' . TEMPLATE_FOLDER . '/500.php';
            if (file_exists($error_page)) {
                require_once($error_page);
            } else {
                echo "<h1>500 - Internal Server Error</h1><p>Something went wrong. Please try again later.</p>";
            }
            exit();
        }
    }

    set_error_handler(function (int $errno, string $errstr, string $errfile, int $errline): bool {
        if (!(error_reporting() & $errno)) {
            return false;
        }

        $trace = (new Exception())->getTraceAsString();

        if (in_array($errno, [E_NOTICE, E_USER_NOTICE, E_DEPRECATED, E_USER_DEPRECATED], true)) {
            systemLogger("Notice/Deprecated [$errno]: $errstr in $errfile on line $errline\nTrace:\n" . $trace);
            return true;
        }

        systemLogger("Error [$errno]: $errstr in $errfile on line $errline\nTrace:\n" . $trace);
        renderServerError();
        return true;
    });

    set_exception_handler(function (Throwable $exception): void {
        systemLogger(
            "Exception: " . $exception->getMessage()
            . " in " . $exception->getFile()
            . " on line " . $exception->getLine()
            . "\nTrace:\n" . $exception->getTraceAsString()
        );
        renderServerError();
    });

    register_shutdown_function(function (): void {
        $error = error_get_last();
        $fatal_errors = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR];

        if ($error !== null && in_array($error['type'], $fatal_errors, true)) {
            $errorTypes = [
                E_ERROR         => 'E_ERROR (Fatal run-time error)',
                E_PARSE         => 'E_PARSE (Compile-time parse error)',
                E_CORE_ERROR    => 'E_CORE_ERROR (Fatal startup error)',
                E_COMPILE_ERROR => 'E_COMPILE_ERROR (Fatal compile-time error)',
                E_USER_ERROR    => 'E_USER_ERROR (User-triggered fatal error)'
            ];
            $errorTypeName = $errorTypes[$error['type']] ?? "UNKNOWN_FATAL_ERROR ({$error['type']})";
            $requestUri = $_SERVER['REQUEST_URI'] ?? 'Unknown / CLI';
            $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'Unknown';
            $peakMemory = round(memory_get_peak_usage(true) / 1048576, 2) . ' MB';

            $detailedMessage = "FATAL SHUTDOWN ERROR: $errorTypeName\n"
                . "Message: {$error['message']}\n"
                . "File: {$error['file']}\n"
                . "Line: {$error['line']}\n"
                . "Request: $requestMethod $requestUri\n"
                . "Peak Memory Usage: $peakMemory";

            systemLogger($detailedMessage);
            renderServerError();
        }
    });
}

// 5. Load Optional Helper Configurations
if (file_exists(APP_FOLDER . '/' . CONFIG_FOLDER . '/constant.php')) {
    require_once(APP_FOLDER . '/' . CONFIG_FOLDER . '/constant.php');
}
if (file_exists(APP_FOLDER . '/' . CONFIG_FOLDER . '/array.php')) {
    require_once(APP_FOLDER . '/' . CONFIG_FOLDER . '/array.php');
}

// 6. Boot the Framework Engine (Auto-Migrations & Router)
require_once(APP_FOLDER . '/' . CONFIG_FOLDER . '/settings.php');

// === 3. FLUSH THE BUFFER ===
if (ob_get_level() > 0) {
    ob_end_flush();
}
