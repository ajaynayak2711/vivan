<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

/**
 * Add a validation error message for a specific form field.
 */
if (!function_exists('setError')) {
    function setError(string $field, string $message): void
    {
        global $errors;
        if (!is_array($errors)) $errors = [];
        $errors[$field] = $message;
    }
}

/**
 * Retrieve all current validation errors.
 */
if (!function_exists('getErrors')) {
    function getErrors(): array
    {
        global $errors;
        return is_array($errors) ? $errors : [];
    }
}

/**
 * Run a set of validation rules against a specific POST variable.
 */
if (!function_exists('validationSet')) {
    function validationSet(string $field, string $label, string $rules): void
    {
        $value = isset($_POST[$field]) && is_scalar($_POST[$field]) ? (string)$_POST[$field] : '';
        $rule_array = explode('|', $rules);

        foreach ($rule_array as $rule) {
            $param = null;
            if (strpos($rule, ':') !== false) {
                $parts = explode(':', $rule, 2);
                $rule = $parts[0];
                $param = $parts[1] ?? null;
            }

            switch ($rule) {
                case "required":
                    if (trim($value) === '') setError($field, "$label is required.");
                    break;
                    
                // Conditionally Required
                case "required_if":
                    if ($param !== null) {
                        $parts = explode(',', (string)$param);
                        $dep_field = $parts[0] ?? '';
                        $dep_value = $parts[1] ?? '';
                        if ($dep_field !== '' && isset($_POST[$dep_field]) && (string)$_POST[$dep_field] === (string)$dep_value) {
                            if (trim($value) === '') setError($field, "$label is required.");
                        }
                    }
                    break;
                    
                // No Spaces Allowed
                case "no_space":
                    if ($value !== '' && preg_match('/\s/', $value)) {
                        setError($field, "$label must not contain spaces.");
                    }
                    break;
                    
                // Plain Small Letters Only
                case "lowercase":
                    if ($value !== '' && !preg_match('/^[a-z]+$/', $value)) {
                        setError($field, "$label must contain only plain small letters.");
                    }
                    break;
                    
                // Password Strong
                case "password_strong":
                    if ($value !== '' && !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/', $value)) {
                        setError($field, "$label must contain at least 1 uppercase letter, 1 lowercase letter, and 1 number.");
                    }
                    break;

                case "email":
                    if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) 
                        setError($field, "$label must be a valid email address.");
                    break;

                case "numeric":
                    if ($value !== '' && !is_numeric($value)) 
                        setError($field, "$label must be a numeric value.");
                    break;

                case "integer":
                    if ($value !== '' && filter_var($value, FILTER_VALIDATE_INT) === false) 
                        setError($field, "$label must be a whole integer.");
                    break;

                case "min":
                    if ($param !== null && strlen($value) < (int)$param) 
                        setError($field, "$label must be at least $param characters long.");
                    break;

                case "max":
                    if ($param !== null && strlen($value) > (int)$param) 
                        setError($field, "$label must not exceed $param characters.");
                    break;

                case "unique":
                    if ($value !== '' && $param !== null) {
                        $params = explode('.', (string)$param);
                        $table = $params[0] ?? '';
                        $column = $params[1] ?? '';
                        $ignore_id = isset($params[2]) ? (int)$params[2] : 0;
                        
                        // Automatically ignore current row ID during updates
                        if ($ignore_id === 0 && !empty($_POST['id'])) {
                            $ignore_id = (int)$_POST['id'];
                        }
                        
                        if ($table !== '' && $column !== '') {
                            global $db_hostname, $db_username, $db_password, $db_name;
                            try {
                                $mysqli = @mysqli_connect($db_hostname, $db_username, $db_password, $db_name);
                                if ($mysqli) {
                                    $safe_value = mysqli_real_escape_string($mysqli, $value);
                                    mysqli_close($mysqli);
                                    
                                    $condition = "$column='$safe_value'";
                                    if ($ignore_id > 0) $condition .= " AND id != $ignore_id";
                                    
                                    if (countRec($table, $condition) > 0) {
                                        setError($field, "$label already exists in our system.");
                                    }
                                }
                            } catch (Throwable $e) {}
                        }
                    }
                    break;
            }
        }
    }
}
?>