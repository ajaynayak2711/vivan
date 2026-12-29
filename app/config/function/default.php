<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

/**
 * Map a URL string to an internal file path for routing.
 * @param string $arg1 The URL path.
 * @param string $arg2 The internal file path.
 */
if (!function_exists('url')) {
    function url(string $arg1, string $arg2)
    {
        global $appurls;
        global $appfiles;
        
        if (!is_array($appurls)) $appurls = [];
        if (!is_array($appfiles)) $appfiles = [];

        if (in_array($arg1, $appurls)) {
            $index = array_search($arg1, $appurls);
            $appurls[$index] = $arg1;
            $appfiles[$index] = $arg2;
        } elseif (in_array($arg2, $appfiles)) {
            $index = array_search($arg2, $appfiles);
            $appurls[$index] = $arg1;
            $appfiles[$index] = $arg2;
        } else {
            $appurls[] = $arg1;
            $appfiles[] = $arg2;
        }
    }
}

/**
 * Check if an array contains duplicate values.
 * @param array $array The array to check.
 * @return bool True if duplicates exist, false otherwise.
 */
if (!function_exists('isDuplicateArray')) {
    function isDuplicateArray(array $array): bool
    {
        return count($array) !== count(array_unique($array));
    }
}

/**
 * Recursively sanitize data to prevent Cross-Site Scripting (XSS) attacks.
 * @param mixed $data The string or array of strings to be cleaned.
 * @return mixed The sanitized data.
 */
if (!function_exists('xssClean')) {
    function xssClean($data)
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = xssClean($value);
            }
            return $data;
        } else {
            // Ensure the input is treated as a string before regex operations
            $data = (string) $data;
            $data = htmlspecialchars($data, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $data = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', "", $data);
            $data = preg_replace('/on\w+="[^"]*"/i', "", $data);
            $data = preg_replace('/javascript:/i', "", $data);
            $data = preg_replace('/<iframe\b[^>]*>(.*?)<\/iframe>/is', "", $data);
            return trim($data);
        }
    }
}

/**
 * Safely redirect the user to a specific route or the previous page.
 * @param string $page The route to redirect to (optional).
 */
if (!function_exists('redirect')) {
    function redirect(string $page = "")
    {
        global $app_url;
        $page = trim($page);
        
        if ($page === "" || $page === "/") {
            // Safely fallback to the app URL if HTTP_REFERER is missing (e.g., direct URL access)
            $referer = $_SERVER['HTTP_REFERER'] ?? $app_url;
            header("Location: " . $referer);
        } else {
            header("Location: " . $app_url . $page);
        }
        exit();
    }
}

/**
 * Convert an English word into its plural form.
 * @param string $word The singular word.
 * @return string The pluralized word.
 */
if (!function_exists('pluralize')) {
    function pluralize(string $word): string
    {
        $irregular = [
            "man" => "men", 
            "woman" => "women", 
            "child" => "children", 
            "foot" => "feet", 
            "tooth" => "teeth", 
            "mouse" => "mice"
        ];
        
        // Make the check case-insensitive
        $lower_word = strtolower($word);
        if (array_key_exists($lower_word, $irregular)) {
            return $irregular[$lower_word];
        }

        // Added the 'i' flag for case-insensitive regex matching
        if (preg_match('/(s|sh|ch|x|z)$/i', $word)) {
            return $word . "es";
        } elseif (preg_match('/y$/i', $word)) {
            return substr($word, 0, -1) . "ies";
        } else {
            return $word . "s";
        }
    }
}

/**
 * Custom File Upload Function
 * Uploads to the root directory's /uploads/ folder (or a specified subfolder) and secures it.
 * @param array $file The $_FILES['fieldname'] array
 * @param array $allowed_extensions Array of allowed extensions (Leave empty [] for ANY file type)
 * @param string $field_name The name of the input field (for error reporting)
 * @param string $folder_name Custom folder name inside uploads/ (e.g., 'fonts' or table name)
 * @return string|null Returns the folder/filename on success, or null on failure.
 */
if (!function_exists('handleCustomFileUpload')) {
    function handleCustomFileUpload($file, $allowed_extensions = [], $field_name = 'file', $folder_name = '') {
        if (!isset($file) || !is_array($file) || !isset($file['error']) || $file['error'] != UPLOAD_ERR_OK) {
            return null;
        }

        // Set path to the application ROOT directory
        $root_dir = defined('ROOT_PATH') ? rtrim((string)ROOT_PATH, '/\\') : rtrim(dirname(__DIR__, 3), '/\\');
        $upload_dir = $root_dir . '/uploads/';

        // If a custom folder name is passed, append it to the upload directory
        if (!empty($folder_name)) {
            // Clean the folder name to prevent directory traversal security risks
            $folder_name = preg_replace("/[^a-zA-Z0-9_-]/", "", (string)$folder_name);
            $upload_dir .= $folder_name . '/';
        }

        // Create the uploads folder (and subfolder) if it doesn't exist
        if (!is_dir($upload_dir)) {
            @mkdir($upload_dir, 0755, true);
        }

        // Create an index.html file to prevent directory listing (Security)
        $index_file = $upload_dir . 'index.html';
        if (!file_exists($index_file)) {
            $html_content = '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><h1>Directory access is forbidden.</h1></body></html>';
            @file_put_contents($index_file, $html_content);
        }

        // Validate Extension
        $raw_name = (string)($file['name'] ?? '');
        $ext = strtolower(pathinfo($raw_name, PATHINFO_EXTENSION));
        if (!empty($allowed_extensions) && !in_array($ext, $allowed_extensions)) {
            if (function_exists('setError')) {
                setError($field_name, "Invalid file type. Allowed: " . implode(', ', $allowed_extensions));
            }
            return null;
        }

        // Clean filename and move
        $filename = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "", basename($raw_name));
        $tmp_name = (string)($file['tmp_name'] ?? '');
        
        if (!empty($tmp_name) && move_uploaded_file($tmp_name, $upload_dir . $filename)) {
            return !empty($folder_name) ? $folder_name . '/' . $filename : $filename;
        } else {
            if (function_exists('setError')) {
                setError($field_name, "Server error: Failed to move file.");
            }
            return null;
        }
    }
}

/**
 * Generate HTML <option> tags dynamically from a database table OR a static array.
 * @param string|array $source The database table name (string) OR a key-value array.
 * @param mixed $selected_val The value that should be marked as "selected".
 * @param string $condition Optional SQL condition (if using a table).
 * @param string $val_col The column name for the value (if using a table, default 'id').
 * @param string $label_col The column name for the label (if using a table, default 'name').
 * @return string The generated HTML options.
 */
if (!function_exists('getDropdownOptions')) {
    function getDropdownOptions($source, $selected_val = null, $condition = "", $val_col = 'id', $label_col = 'name') {
        $html = "";
        
        // SCENARIO 1: The source is a static array (e.g., ["1" => "MCQ"])
        if (is_array($source)) {
            foreach ($source as $val => $label) {
                $val_safe = htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
                $label_safe = htmlspecialchars((string)$label, ENT_QUOTES, 'UTF-8');
                
                $selected = ($selected_val !== null && (string)$selected_val === (string)$val) ? "selected" : "";
                $html .= "<option value=\"{$val_safe}\" {$selected}>{$label_safe}</option>\n";
            }
        } 
        // SCENARIO 2: The source is a Database Table name
        else if (is_string($source) && !empty($source)) {
            // Fetch using your existing database select() helper
            $records = select($source, $condition, "$val_col, $label_col");
            
            if (!empty($records)) {
                foreach ($records as $row) {
                    $raw_val = $row[$val_col] ?? '';
                    $raw_label = $row[$label_col] ?? '';
                    $val_safe = htmlspecialchars((string)$raw_val, ENT_QUOTES, 'UTF-8');
                    $label_safe = htmlspecialchars((string)$raw_label, ENT_QUOTES, 'UTF-8');
                    
                    $selected = ($selected_val !== null && (string)$selected_val === (string)$raw_val) ? "selected" : "";
                    $html .= "<option value=\"{$val_safe}\" {$selected}>{$label_safe}</option>\n";
                }
            }
        }
        
        return $html;
    }
}

if (!function_exists('encodeId')) {
    function encodeId($id) {
        // Obfuscate the ID with salt and make it URL-safe
        return strtr(base64_encode("vivan_" . $id . "_vnws"), '+/=', '-_~');
    }
}

if (!function_exists('decodeId')) {
    function decodeId($hash) {
        if (!$hash) return 0;
        // Reverse the URL-safe encoding and extract the ID
        $decoded = base64_decode(strtr((string)$hash, '-_~', '+/='));
        return (int) str_replace(["vivan_", "_vnws", "exam_", "_plus"], "", (string)$decoded);
    }
}
?>