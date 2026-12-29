<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
requireAjaxAuth();

// Prevent deleting the currently signed-in user
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $target_id = (int)($_POST['id'] ?? 0);
    if ($target_id > 0 && $target_id === (int)getLoginId('user')) {
        header('Content-Type: application/json');
        echo json_encode([
            'status'  => false,
            'message' => 'You cannot delete your own currently logged-in account.'
        ]);
        exit;
    }
}

getBootstrapPostAjaxCode();
