<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

$is_non_ajax = !empty($GLOBALS['setup_non_ajax']);
if (!$is_non_ajax && !headers_sent()) {
    header('Content-Type: application/json');
}

$payload = ['status' => false, 'errors' => [], 'message' => ''];

do {
    $missing_db = !empty($GLOBALS['setup_missing_db']);
    if (function_exists('isFrameworkInstalled') && isFrameworkInstalled() && !$missing_db) {
        $already_logged_in = function_exists('getLoginId') && (bool)getLoginId('user');
        $payload = [
            'status'   => true,
            'redirect' => $already_logged_in ? (APP_URL . 'dashboard') : (APP_URL . 'login'),
            'message'  => 'Framework is already installed.'
        ];
        break;
    }

    $response = ['status' => false, 'errors' => [], 'message' => ''];
    global $errors, $db_hostname, $db_username, $db_password;
    $errors = [];

    $company_name   = trim((string)($_POST['company_name'] ?? ''));
    $admin_username = trim((string)($_POST['admin_username'] ?? 'admin'));
    $admin_password = (string)($_POST['admin_password'] ?? 'admin123');

    // Automatically resolve local DB connection & admin email defaults
    $host = !empty($db_hostname) ? (string)$db_hostname : 'localhost';
    $user = !empty($db_username) ? (string)$db_username : 'root';
    $pass = isset($db_password) ? (string)$db_password : '';
    $admin_email = $admin_username !== '' ? (preg_replace('/[^a-zA-Z0-9._-]/', '', $admin_username) . '@localhost.local') : 'admin@localhost.local';

    if ($company_name === '' || strlen($company_name) < 2) {
        $response['errors']['company_name'] = 'Company Name must be at least 2 characters.';
    }
    if ($admin_username === '' || strlen($admin_username) < 3 || preg_match('/\s/', $admin_username)) {
        $response['errors']['admin_username'] = 'Admin Login ID must be at least 3 characters with no spaces.';
    }
    if (strlen($admin_password) < 4) {
        $response['errors']['admin_password'] = 'Admin Password must be at least 4 characters.';
    }

    // Optional Logo Upload
    $uploaded_logo = '';
    if (isset($_FILES['company_logo']) && is_array($_FILES['company_logo']) && ($_FILES['company_logo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['company_logo']['error'] === UPLOAD_ERR_OK) {
            $logo_path = handleCustomFileUpload($_FILES['company_logo'], ['png', 'jpg', 'jpeg', 'webp', 'svg'], 'company_logo', 'branding');
            if ($logo_path === null) {
                $errs = getErrors();
                $response['errors']['company_logo'] = $errs['company_logo'] ?? 'Invalid logo image file.';
            } else {
                $uploaded_logo = $logo_path;
            }
        } else {
            $response['errors']['company_logo'] = 'Failed to upload company logo.';
        }
    }

    if (!empty($response['errors'])) {
        $response['message'] = 'Please fix the highlighted fields.';
        $payload = $response;
        break;
    }

    // 1. Derive an available database name from Company Name (appending _1, _2, ... if taken)
    $db_err = null;
    $db_name = function_exists('generateAvailableDatabaseName')
        ? generateAvailableDatabaseName($host, $user, $pass, $company_name, $db_err)
        : null;
    if (empty($db_name)) {
        $response['message'] = 'MySQL Error: ' . ($db_err ?: 'Could not connect to MySQL server.');
        $payload = $response;
        break;
    }

    // 2. Create Database after user submits Admin Panel setup
    if (!ensureDatabaseExists($host, $user, $pass, $db_name, $db_err)) {
        $response['message'] = 'MySQL Error: ' . ($db_err ?: 'Could not create database.');
        $payload = $response;
        break;
    }

    // 3. Apply credentials to runtime globals
    $GLOBALS['db_hostname']  = $host;
    $GLOBALS['db_username']  = $user;
    $GLOBALS['db_password']  = $pass;
    $GLOBALS['db_name']      = $db_name;
    $GLOBALS['company_name'] = $company_name;
    $GLOBALS['company_logo'] = $uploaded_logo;

    // 4. Run Auto-Migrations and Seeders
    $mig = runAutoMigrations([
        'auto_create_db' => true,
        'admin_seed'     => [
            'name'     => $company_name . ' Admin',
            'username' => $admin_username,
            'email'    => $admin_email,
            'password' => $admin_password,
        ],
    ]);

    if (empty($mig['status'])) {
        $response['message'] = 'Auto-Migration Error: ' . ($mig['error'] ?? 'Migration failed.');
        $payload = $response;
        break;
    }

    // 5. Persist config.php
    if (!saveConfigFile($host, $user, $pass, $db_name, true, $company_name, $uploaded_logo)) {
        $response['message'] = 'Failed to write app/config/config.php. Please verify directory write permissions.';
        $payload = $response;
        break;
    }

    // 6. Log in the newly created admin user seamlessly
    $logged_in = false;
    $mysqli = @mysqli_connect($host, $user, $pass, $db_name);
    if ($mysqli) {
        $safe_user = mysqli_real_escape_string($mysqli, $admin_username);
        mysqli_close($mysqli);
        $users = select('users', "username='$safe_user'", '*', true);
        if (!empty($users[0])) {
            $u = $users[0];
            setLoginId($u['id'], 'user');
            foreach ($u as $k => $v) {
                if ($k !== 'password') {
                    setSession($k, $v, 'user');
                }
            }
            $logged_in = true;
        }
    }

    setMsg("{$company_name} Admin Panel is ready!", 0);
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }

    $payload = [
        'status'         => true,
        'redirect'       => $logged_in ? (APP_URL . 'dashboard') : (APP_URL . 'login'),
        'ran_migrations' => $mig['ran'] ?? [],
        'message'        => "{$company_name} Admin Panel is ready!"
    ];
} while (false);

echo json_encode($payload);
if ($is_non_ajax) {
    return;
}
exit;
