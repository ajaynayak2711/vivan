<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

// Support non-AJAX POST submission cleanly by reusing setup logic
$GLOBALS['setup_non_ajax'] = true;
ob_start();
require __DIR__ . '/ajax/setup.php';
$json = ob_get_clean();
unset($GLOBALS['setup_non_ajax']);
$res = json_decode((string)$json, true);

if (!empty($res['status'])) {
    $target = !empty($res['redirect']) ? (string)$res['redirect'] : (APP_URL . 'dashboard');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Location: ' . $target);
    exit();
} else {
    setMsg($res['message'] ?? 'Setup failed. Please check database settings.', 1);
    redirect('setup');
}
