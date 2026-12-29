<?php
/**
 * VIVAN 1.0 - Core Framework Bootloader & Dynamic Router
 * Provided free by VN Web Solution (https://vnwebsolution.in)
 * Compatible with PHP 8.4 & PHP 8.5
 */

if (!defined('APP_FOLDER')) exit('No direct script access allowed');

/**
 * 1. AUTO-LOAD FUNCTIONS
 */
$functions_directory = APP_FOLDER . '/' . CONFIG_FOLDER . '/' . FUNCTION_FOLDER . '/*.php';
$function_files = glob($functions_directory);
if (is_array($function_files)) {
    foreach ($function_files as $function_file) {
        if (file_exists($function_file)) {
            require_once($function_file);
        }
    }
}

/**
 * 2. INITIALIZE CORE CONSTANTS
 */
global $default_file, $app_url;
if (empty($default_file)) {
    die("Error: Please set your default file configuration in config.php.");
}

if (!defined('APP_URL_CONFIGURED')) {
    define('APP_URL_CONFIGURED', is_string($app_url) ? $app_url : '');
}

if (empty($app_url)) {
    $is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443)
        || (strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
    $scheme = $is_https ? 'https' : ($_SERVER['REQUEST_SCHEME'] ?? 'http');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script_name = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));
    $base_path = str_replace('index.php', '', $script_name);
    if ($base_path === '' || substr($base_path, -1) !== '/') {
        $base_path .= '/';
    }
    $app_url = $scheme . '://' . $host . $base_path;
}
define('DEFAULT_FILE', $default_file);
define('APP_URL', $app_url);

/**
 * 3. LOAD AUTO-MIGRATION ENGINE
 */
$migration_engine_path = APP_FOLDER . '/' . CONFIG_FOLDER . '/migration.php';
if (file_exists($migration_engine_path)) {
    require_once($migration_engine_path);
}

/**
 * 4. DYNAMIC ROUTING & URL MAPPING
 */
global $appurls, $appfiles;
$appurls = is_array($appurls) ? $appurls : [];
$appfiles = is_array($appfiles) ? $appfiles : [];

$template_files = glob(APP_FOLDER . '/' . TEMPLATE_FOLDER . '/*.php');
if (is_array($template_files)) {
    foreach ($template_files as $file) {
        $filename = pathinfo($file, PATHINFO_FILENAME);
        url($filename, $filename . '.php');
    }
}

$url_config_path = APP_FOLDER . '/' . CONFIG_FOLDER . '/url.php';
if (file_exists($url_config_path)) {
    require_once($url_config_path);
}

if (isDuplicateArray($appurls)) die("Error: URL names cannot be redeclared.");
if (isDuplicateArray($appfiles)) die("Error: File names cannot be redeclared.");

/**
 * 5. PATH RESOLUTION (PATH_INFO + REQUEST_URI FALLBACK)
 */
global $page_filename, $page_vars;
$page_vars = [];

$path_info = trim((string)($_SERVER['PATH_INFO'] ?? ''), '/');
if ($path_info === '' && !empty($_SERVER['REQUEST_URI'])) {
    $req_path = (string)(parse_url((string)$_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');
    $base_dir = rtrim(str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? ''))), '/');
    if ($base_dir !== '' && $base_dir !== '/' && strpos($req_path, $base_dir) === 0) {
        $req_path = substr($req_path, strlen($base_dir));
    }
    $req_path = trim($req_path, '/');
    if ($req_path !== '' && $req_path !== 'index.php') {
        if (strpos($req_path, 'index.php/') === 0) {
            $req_path = substr($req_path, strlen('index.php/'));
        }
        $path_info = trim($req_path, '/');
    }
}

$request_url_path = $path_info !== '' ? explode('/', $path_info) : [''];

/**
 * 6. DATABASE AVAILABILITY / FIRST-TIME SETUP CHECK & AUTO-MIGRATION ON START
 */
$needs_setup = false;
$missing_db_reason = false;

if (function_exists('isFrameworkInstalled') && !isFrameworkInstalled()) {
    $needs_setup = true;
} elseif (function_exists('runAutoMigrations')) {
    // Never create a missing database silently; ask the user via /setup first
    $mig_check = runAutoMigrations(['auto_create_db' => false]);
    if (!empty($mig_check['missing_db'])) {
        $needs_setup = true;
        $missing_db_reason = true;
    }
}

$GLOBALS['setup_missing_db'] = $missing_db_reason;

if ($needs_setup) {
    $is_setup_route = ($request_url_path[0] === 'setup');
    if (!$is_setup_route) {
        $is_ajax_req = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower((string)$_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' || $is_ajax_req) {
            http_response_code(503);
            header('Content-Type: application/json');
            echo json_encode([
                'status'         => false,
                'setup_required' => true,
                'missing_db'     => $missing_db_reason,
                'redirect'       => APP_URL . 'setup',
                'message'        => 'Admin Panel setup required. Please visit /setup.'
            ]);
            exit();
        }
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Location: ' . APP_URL . 'setup');
        exit();
    }
} else {
    // Prevent re-running /setup once configured and database exists
    if ($request_url_path[0] === 'setup') {
        $target = (function_exists('getLoginId') && getLoginId('user'))
            ? (APP_URL . 'dashboard')
            : APP_URL;
        $is_ajax_req = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower((string)$_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        if ($is_ajax_req) {
            header('Content-Type: application/json');
            echo json_encode([
                'status'   => true,
                'redirect' => $target,
                'message'  => 'Framework is already installed.'
            ]);
            exit();
        }
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Location: ' . $target);
        exit();
    }
}

/**
 * 7. ROUTE RESOLUTION & 404 HANDLING
 */
$is_dynamic_menu = false;
if (empty($path_info)) {
    $page_filename = $default_file;
} elseif (!empty($request_url_path[0]) && in_array($request_url_path[0], $appurls, true)) {
    $index = array_search($request_url_path[0], $appurls, true);
    $page_filename = $appfiles[$index];
    if (count($request_url_path) > 1) {
        $page_vars = array_slice($request_url_path, 1);
    }
} elseif (!empty($request_url_path[0]) && function_exists('findCustomMenuBySlug') && ($custom_menu = findCustomMenuBySlug($request_url_path[0]))) {
    $GLOBALS['active_custom_menu'] = $custom_menu;
    $page_filename = $custom_menu['slug'] . '.php';
    $is_dynamic_menu = true;
    if (count($request_url_path) > 1) {
        $page_vars = array_slice($request_url_path, 1);
    }
} else {
    $page_filename = 'trigger_404_error.php';
}

$page_path = $is_dynamic_menu
    ? APP_FOLDER . '/' . TEMPLATE_FOLDER . '/custom_crud.php'
    : APP_FOLDER . '/' . TEMPLATE_FOLDER . "/$page_filename";

if (!file_exists($page_path)) {
    http_response_code(404);
    $error_404_page = APP_FOLDER . '/' . TEMPLATE_FOLDER . '/404.php';
    if (file_exists($error_404_page)) {
        require_once($error_404_page);
    } else {
        echo "<h1>404 - Page Not Found</h1><p>The resource you are looking for does not exist.</p>";
    }
    exit();
}

/**
 * 8. REQUEST HANDLING (GET vs POST vs AJAX)
 */
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (function_exists('ensureSession')) ensureSession();

    global $is_csrf;
    if (!empty($is_csrf)) {
        $token = (string)($_POST['csrf_token'] ?? '');
        $session_token = (string)($_SESSION['csrf_token'] ?? '');
        if ($session_token === '' || $token === '' || !hash_equals($session_token, $token)) {
            $is_ajax_req = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
                && strtolower((string)$_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
            http_response_code(403);
            if ($is_ajax_req) {
                header('Content-Type: application/json');
                echo json_encode([
                    'status' => false,
                    'message' => 'CSRF token validation failed. Please refresh the page.'
                ]);
                exit();
            }
            die("Error 403: CSRF token validation failed. Please refresh the page.");
        }
    }

    $ajax_path = $is_dynamic_menu
        ? APP_FOLDER . '/' . REQUEST_FOLDER . '/ajax/custom_crud.php'
        : APP_FOLDER . '/' . REQUEST_FOLDER . '/ajax/' . $page_filename;
    $normal_path = $is_dynamic_menu
        ? APP_FOLDER . '/' . REQUEST_FOLDER . '/custom_crud.php'
        : APP_FOLDER . '/' . REQUEST_FOLDER . '/' . $page_filename;
    $is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower((string)$_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

    if ($is_ajax) {
        if (file_exists($ajax_path)) {
            require_once($ajax_path);
        } else {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(['status' => false, 'message' => 'AJAX handler not found.']);
        }
    } else {
        if (file_exists($normal_path)) {
            require_once($normal_path);
        } else {
            require_once($page_path);
        }
    }
} else {
    require_once($page_path);
}
