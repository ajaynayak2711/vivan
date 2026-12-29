<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

/**
 * Safely start a session if one is not already active.
 */
if (!function_exists('ensureSession')) {
    function ensureSession()
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
    }
}

/**
 * Set a session variable within a specific group.
 */
if (!function_exists('setSession')) {
    function setSession($name, $value, $group = 'user')
    {
        ensureSession();
        $_SESSION[$group][$name] = $value;
    }
}

/**
 * Get a session variable from a specific group.
 */
if (!function_exists('getSession')) {
    function getSession($name, $group = 'user')
    {
        ensureSession();
        return $_SESSION[$group][$name] ?? false;
    }
}

/**
 * Delete a specific session variable from a group.
 */
if (!function_exists('deleteSession')) {
    function deleteSession($name, $group = 'user')
    {
        ensureSession();
        if (isset($_SESSION[$group][$name])) {
            unset($_SESSION[$group][$name]);
        }
    }
}

/**
 * Delete an entire session group.
 */
if (!function_exists('deleteAllSession')) {
    function deleteAllSession($group = 'user')
    {
        ensureSession();
        if (isset($_SESSION[$group])) {
            unset($_SESSION[$group]);
        }
    }
}

/**
 * Set a Toastr flash message.
 * @param string $msg The message to display.
 * @param int $error_type 0 for Success, 1 for Error.
 */
if (!function_exists('setMsg')) {
    function setMsg($msg, $error_type = 0)
    {
        ensureSession();
        // Added UTF-8 strictly for maximum XSS protection and string casting for PHP 8.2 / 8.4
        $msg_safe = htmlspecialchars((string)$msg, ENT_QUOTES, 'UTF-8');
        
        if ($error_type == 0) {
            $_SESSION['msg'] = "<script>toastr.success('{$msg_safe}');</script>";
        } else {
            $_SESSION['msg'] = "<script>toastr.error('{$msg_safe}');</script>";
        }
    }
}

/**
 * Retrieve and clear the current flash message.
 */
if (!function_exists('getMsg')) {
    function getMsg(): string
    {
        ensureSession();
        $msg = $_SESSION['msg'] ?? '';
        if (isset($_SESSION['msg'])) {
            unset($_SESSION['msg']);
        }
        return $msg;
    }
}

/**
 * Set the authenticated user's ID into the session.
 */
if (!function_exists('setLoginId')) {
    function setLoginId($id, $group = 'user')
    {
        ensureSession();
        $_SESSION[$group][$group . '_id'] = $id;
    }
}

/**
 * Get the authenticated user's ID.
 */
if (!function_exists('getLoginId')) {
    function getLoginId($group = 'user')
    {
        ensureSession();
        return $_SESSION[$group][$group . '_id'] ?? false;
    }
}

/**
 * CENTRALIZED PERMISSIONS MATRIX
 * Defines which roles can access which physical page files.
 * Role IDs: 1 = Admin, 2 = Staff, 3 = User
 */
if (!function_exists('getPagePermissions')) {
    function getPagePermissions($page_name) {
        if (!empty($GLOBALS['active_custom_menu'])) {
            return [1, 2]; // Dynamically generated menus are accessible to Admin & Staff
        }

        $permissions = [
            'dashboard.php'    => [1, 2, 3], // All authenticated roles
            'categories.php'   => [1, 2],    // Admin & Staff
            'products.php'     => [1, 2],    // Admin & Staff
            'menu-builder.php' => [1],       // Admin Only
            'users.php'        => [1],       // Admin Only
            'settings.php'     => [1, 2, 3], // All authenticated roles
            'help.php'         => [1, 2, 3], // All authenticated roles
        ];
        
        // If a page isn't explicitly listed above, restrict it to Admin only for safety.
        return $permissions[$page_name] ?? [1];
    }
}

/**
 * Secure a page by requiring the user to be logged in and checking permissions.
 */
if (!function_exists('afterLogin')) {
    function afterLogin($group = 'user', $redirect = 'login', $msg = "Please login first.")
    {
        global $page_filename; // Auto-detect the current page from settings.php
        ensureSession();
        
        // 1. Check Login
        if (!isset($_SESSION[$group][$group . '_id'])) {
            setMsg($msg, 1);
            redirect($redirect);
        }

        // 2. Dynamic Permission Check
        $user_role = (int)($_SESSION[$group]['user_role_id'] ?? 0);
        $allowed_roles = getPagePermissions($page_filename);
        
        // If user's role is not allowed for this specific file, kick them back
        if (!in_array($user_role, $allowed_roles, true) && $page_filename !== 'dashboard.php') {
            setMsg("Access Denied: You do not have permission to view this page.", 1);
            redirect('dashboard'); 
        }
    }
}

/**
 * Enforce authentication and role permissions inside AJAX endpoints.
 */
if (!function_exists('requireAjaxAuth')) {
    function requireAjaxAuth($group = 'user'): void
    {
        global $page_filename;
        ensureSession();

        if (!isset($_SESSION[$group][$group . '_id'])) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode([
                'status'  => false,
                'message' => 'Session expired or unauthorized. Please log in again.'
            ]);
            exit;
        }

        $user_role = (int)($_SESSION[$group]['user_role_id'] ?? 0);
        $allowed_roles = getPagePermissions($page_filename);
        if (!in_array($user_role, $allowed_roles, true)) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode([
                'status'  => false,
                'message' => 'Access Denied: Insufficient permissions.'
            ]);
            exit;
        }
    }
}

/**
 * Prevent logged-in users from accessing guest pages (like the login page).
 */
if (!function_exists('beforeLogin')) {
    function beforeLogin($group = 'user', $redirect = 'dashboard', $msg = "You are already logged in.")
    {
        ensureSession();
        if (isset($_SESSION[$group][$group . '_id'])) {
            setMsg($msg, 1);
            redirect($redirect);
        }
    }
}

/**
 * Generate and retrieve a CSRF Security Token.
 */
if (!function_exists('csrfToken')) {
    function csrfToken(): string
    {
        ensureSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

/**
 * Generate a secure HTML form opening tag with an automatic CSRF token.
 */
if (!function_exists('formOpen')) {
    function formOpen(array $attributes = []): string
    {
        global $is_csrf, $page_filename, $app_url;
        ensureSession();
        
        $attr_str = '';
        foreach ($attributes as $key => $val) {
            $attr_str .= ' ' . htmlspecialchars((string)$key, ENT_QUOTES, 'UTF-8') . '="' . htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8') . '"';
        }        
        
        $form = '<form method="post" enctype="multipart/form-data"' . $attr_str . '>';
        
        if (!empty($is_csrf)) {
            $form .= '<input type="hidden" name="csrf_token" value="' . csrfToken() . '" />';
        }
        
        return $form;
    }
}

/**
 * Generate a closing HTML form tag.
 */
if (!function_exists('formClose')) {
    function formClose(): string
    {
        return '</form>';
    }
}

/**
 * Securely completely destroy the session and log the user out.
 */
if (!function_exists('logout')) {
    function logout($redirect_to = 'login')
    {
        // 1. Ensure session is active
        ensureSession();

        // 2. Unset absolutely everything in the session array
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_unset();
        }

        // 3. Destroy the session cookie in the browser
        if (ini_get("session.use_cookies") && !headers_sent()) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // 4. Physically destroy the session file on the server
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        // 5. Redirect back to the login page with logout confirmation flag
        $separator = (strpos((string)$redirect_to, '?') !== false) ? '&' : '?';
        redirect($redirect_to . ($redirect_to === 'login' ? $separator . 'logged_out=1' : ''));
    }
}
?>