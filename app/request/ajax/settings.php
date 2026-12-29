<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
requireAjaxAuth();

header('Content-Type: application/json');
$response = ['status' => 'error', 'errors' => [], 'message' => ''];
global $errors, $db_hostname, $db_username, $db_password, $db_name, $company_logo;
$errors = [];

$user_id = (int)getLoginId('user');

validationSet('company_name', 'Company Name', 'required|min:2|max:120');
validationSet('name', 'Full Name', 'required|min:2|max:100');
validationSet('username', 'Username', "required|no_space|min:3|unique:users.username.{$user_id}");
validationSet('email', 'Email Address', "required|email|max:120|unique:users.email.{$user_id}");
validationSet('old_password', 'Current Password', 'required');

$new_logo = null;
if (isset($_FILES['company_logo']) && is_array($_FILES['company_logo']) && ($_FILES['company_logo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['company_logo']['error'] === UPLOAD_ERR_OK) {
        $uploaded = handleCustomFileUpload($_FILES['company_logo'], ['png', 'jpg', 'jpeg', 'webp', 'svg'], 'company_logo', 'branding');
        if ($uploaded !== null) {
            $new_logo = $uploaded;
        }
    } else {
        setError('company_logo', 'Failed to upload company logo.');
    }
}

$errs = getErrors();

if (empty($errs)) {
    $user = selectById('users', $user_id, '*', true);

    $old_pw  = (string)($_POST['old_password'] ?? '');
    $user_pw = isset($user['password']) ? (string)$user['password'] : '';

    if ($user && !empty($user_pw) && password_verify($old_pw, $user_pw)) {
        $update_data = [
            'name'     => xssClean($_POST['name'] ?? ''),
            'username' => xssClean($_POST['username'] ?? ''),
            'email'    => xssClean($_POST['email'] ?? ''),
        ];

        if (!empty($_POST['new_password'])) {
            $new_pw = (string)$_POST['new_password'];
            if (strlen($new_pw) < 6) {
                $response['errors']['new_password'] = 'New password must be at least 6 characters.';
                echo json_encode($response);
                exit;
            }
            $update_data['password'] = password_hash($new_pw, PASSWORD_DEFAULT);
        }

        if (updateById('users', $update_data, $user_id, true)) {
            $new_company_name = trim((string)($_POST['company_name'] ?? 'VIVAN 1.0'));
            $final_logo = $new_logo !== null ? $new_logo : (string)($company_logo ?? '');
            saveConfigFile((string)$db_hostname, (string)$db_username, (string)$db_password, (string)$db_name, true, $new_company_name, $final_logo);

            $response['status']  = 'success';
            $response['reload']  = true;
            $response['message'] = 'Settings updated successfully.';

            setSession('name', $update_data['name'], 'user');
            setSession('username', $update_data['username'], 'user');
            setSession('email', $update_data['email'], 'user');
        } else {
            $response['message'] = 'Database update failed.';
        }
    } else {
        $response['errors']['old_password'] = 'Incorrect current password.';
    }
} else {
    $response['errors'] = $errs;
}

echo json_encode($response);
exit;
