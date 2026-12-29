<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

// Ensure MySQLi does not throw unhandled exceptions in PHP 8.1+ / 8.2 / 8.4
if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_OFF);
}

/**
 * Fetch multiple records from a database table.
 * @param bool $include_deleted Set to true to fetch soft-deleted records.
 */
if (!function_exists('select')) {
    function select($table_name, $condition = "", $field_name = "*", $include_deleted = false)
    {
        global $db_hostname, $db_username, $db_password, $db_name;
        try {
            $mysqli = @mysqli_connect($db_hostname, $db_username, $db_password, $db_name);
            if (!$mysqli) return [];
            @mysqli_set_charset($mysqli, 'utf8mb4');
            
            // Auto-hide soft-deleted records
            $del_cond = $include_deleted ? "" : "deleted_at IS NULL";
            
            if ($condition != "") {
                $condition = "WHERE ($condition)" . ($del_cond ? " AND $del_cond" : "");
            } else {
                $condition = $del_cond ? "WHERE $del_cond" : "";
            }
                
            $qry = "SELECT $field_name FROM $table_name $condition";
            $res = mysqli_query($mysqli, $qry);
            
            $data = [];
            if ($res && !is_bool($res)) {
                while ($row = mysqli_fetch_assoc($res)) {
                    $data[] = $row;
                }
                mysqli_free_result($res);
            }
            
            mysqli_close($mysqli);
            return $data;
        } catch (Throwable $e) {
            if (function_exists('systemLogger')) {
                systemLogger("Database select error: " . $e->getMessage());
            }
            return [];
        }
    }
}

/**
 * Fetch a single record from a database table by its ID.
 */
if (!function_exists('selectById')) {
    function selectById($table_name, $id, $field_name = "*", $include_deleted = false)
    {
        global $db_hostname, $db_username, $db_password, $db_name;
        try {
            $mysqli = @mysqli_connect($db_hostname, $db_username, $db_password, $db_name);
            if (!$mysqli) return [];
            @mysqli_set_charset($mysqli, 'utf8mb4');
            
            $id = (int)$id;
            $del_cond = $include_deleted ? "" : " AND deleted_at IS NULL";
            
            $qry = "SELECT $field_name FROM $table_name WHERE id = $id $del_cond";
            $res = mysqli_query($mysqli, $qry);
            
            $row = false;
            if ($res && !is_bool($res)) {
                $row = mysqli_fetch_assoc($res);
                mysqli_free_result($res);
            }
            
            mysqli_close($mysqli);
            return is_array($row) ? $row : [];
        } catch (Throwable $e) {
            if (function_exists('systemLogger')) {
                systemLogger("Database selectById error: " . $e->getMessage());
            }
            return [];
        }
    }
}

/**
 * Insert a single record or multiple records into a table.
 * @param bool $with_audit Set to false to skip auto-adding created_at/updated_at.
 */
if (!function_exists('insert')) {
    function insert($table_name, $data, $with_audit = true)
    {
        global $db_hostname, $db_username, $db_password, $db_name;
        try {
            $mysqli = @mysqli_connect($db_hostname, $db_username, $db_password, $db_name);
            if (!$mysqli) return false;
            @mysqli_set_charset($mysqli, 'utf8mb4');
            
            $multi = isset($data[0]) && is_array($data[0]);
            $fields = "";
            $values_arr = [];
            
            $current_time = date('Y-m-d H:i:s');
            $user_id = function_exists('getLoginId') && getLoginId('user') ? getLoginId('user') : 1;

            if ($multi) {
                // Multiple rows (Batch Insert)
                if ($with_audit) {
                    foreach ($data as &$r) {
                        if (!isset($r['created_at'])) $r['created_at'] = $current_time;
                        if (!isset($r['updated_at'])) $r['updated_at'] = $current_time;
                        if (!isset($r['created_by'])) $r['created_by'] = $user_id;
                        if (!isset($r['updated_by'])) $r['updated_by'] = $user_id;
                    }
                    unset($r); // Break reference
                }
                
                $fields = implode(", ", array_keys($data[0]));
                foreach ($data as $row) {
                    $row_values = [];
                    foreach ($row as $v) {
                        // Safely handle NULL values for PHP 8.1+ / 8.2 / 8.4
                        if ($v === null) {
                            $row_values[] = "NULL";
                        } else {
                            $row_values[] = "'" . mysqli_real_escape_string($mysqli, (string)$v) . "'";
                        }
                    }
                    $values_arr[] = "(" . implode(", ", $row_values) . ")";
                }
            } else {
                // Single row
                if ($with_audit) {
                    if (!isset($data['created_at'])) $data['created_at'] = $current_time;
                    if (!isset($data['updated_at'])) $data['updated_at'] = $current_time;
                    if (!isset($data['created_by'])) $data['created_by'] = $user_id;
                    if (!isset($data['updated_by'])) $data['updated_by'] = $user_id;
                }

                $fields = implode(", ", array_keys($data));
                $row_values = [];
                foreach ($data as $v) {
                    // Safely handle NULL values for PHP 8.1+ / 8.2 / 8.4
                    if ($v === null) {
                        $row_values[] = "NULL";
                    } else {
                        $row_values[] = "'" . mysqli_real_escape_string($mysqli, (string)$v) . "'";
                    }
                }
                $values_arr[] = "(" . implode(", ", $row_values) . ")";
            }
            
            $qry = "INSERT INTO $table_name ($fields) VALUES " . implode(", ", $values_arr);

            $flag = false;
            if (mysqli_query($mysqli, $qry)) {
                $flag = ($multi) ? true : mysqli_insert_id($mysqli);
            }
                
            mysqli_close($mysqli);
            return $flag;
        } catch (Throwable $e) {
            if (function_exists('systemLogger')) {
                systemLogger("Database insert error: " . $e->getMessage());
            }
            return false;
        }
    }
}

/**
 * Update records in a table based on a condition.
 * @param bool $with_audit Set to false to skip auto-adding updated_at.
 */
if (!function_exists('update')) {
    function update($table_name, $data, $condition = "", $with_audit = true)
    {
        global $db_hostname, $db_username, $db_password, $db_name;
        try {
            $mysqli = @mysqli_connect($db_hostname, $db_username, $db_password, $db_name);
            if (!$mysqli) return false;
            @mysqli_set_charset($mysqli, 'utf8mb4');
            
            // Auto-inject update metadata if $with_audit is true
            if ($with_audit) {
                if (!isset($data['updated_at'])) $data['updated_at'] = date('Y-m-d H:i:s');
                if (!isset($data['updated_by'])) {
                    $data['updated_by'] = function_exists('getLoginId') && getLoginId('user') ? getLoginId('user') : 1;
                }
            }

            $field_value = "";
            foreach ($data as $k => $v) {
                // Safely handle NULL values for PHP 8.1+ / 8.2 / 8.4
                if ($v === null) {
                    $field_value .= "$k=NULL, ";
                } else {
                    $v_safe = mysqli_real_escape_string($mysqli, (string)$v);
                    $field_value .= "$k='$v_safe', ";
                }
            }
            $field_value = rtrim($field_value, ', ');
            
            if ($condition != "") {
                $condition = "WHERE $condition";
            }
                
            $flag = mysqli_query($mysqli, "UPDATE $table_name SET $field_value $condition") ? true : false;
            
            mysqli_close($mysqli);
            return $flag;
        } catch (Throwable $e) {
            if (function_exists('systemLogger')) {
                systemLogger("Database update error: " . $e->getMessage());
            }
            return false;
        }
    }
}

/**
 * Update a specific record in a table by its ID.
 * @param bool $with_audit Set to false to skip auto-adding updated_at.
 */
if (!function_exists('updateById')) {
    function updateById($table_name, $data, $id, $with_audit = true)
    {
        $id = (int)$id;
        return update($table_name, $data, "id=$id", $with_audit);
    }
}

/**
 * Soft delete a record by its ID. 
 * AUTOMATICALLY sets deleted_at, and uses $with_audit=true for updated_at tracking.
 */
if (!function_exists('softDeleteById')) {
    function softDeleteById($table_name, $id)
    {
        $id = (int)$id;
        $data = [
            'deleted_at' => date('Y-m-d H:i:s')
        ];
        // Passes true to update() so updated_at and updated_by are auto-appended
        return update($table_name, $data, "id=$id", true); 
    }
}

/**
 * Delete a specific record from a table by its ID. (Hard Delete)
 */
if (!function_exists('deleteById')) {
    function deleteById($table_name, $id)
    {
        $id = (int)$id;
        return delete($table_name, "id=$id");
    }
}

/**
 * Delete records from a table based on a condition. (Hard Delete)
 */
if (!function_exists('delete')) {
    function delete($table_name, $condition = "")
    {
        global $db_hostname, $db_username, $db_password, $db_name;
        try {
            $mysqli = @mysqli_connect($db_hostname, $db_username, $db_password, $db_name);
            if (!$mysqli) return false;
            @mysqli_set_charset($mysqli, 'utf8mb4');

            if ($condition != "") {
                $condition = "WHERE $condition";
            }

            $flag = mysqli_query($mysqli, "DELETE FROM $table_name $condition") ? true : false;

            mysqli_close($mysqli);
            return $flag;
        } catch (Throwable $e) {
            if (function_exists('systemLogger')) {
                systemLogger("Database delete error: " . $e->getMessage());
            }
            return false;
        }
    }
}

/**
 * Execute a raw SQL query and return the fetched rows.
 */
if (!function_exists('query')) {
    function query($qry)
    {
        global $db_hostname, $db_username, $db_password, $db_name;
        try {
            $mysqli = @mysqli_connect($db_hostname, $db_username, $db_password, $db_name);
            if (!$mysqli) return [];
            @mysqli_set_charset($mysqli, 'utf8mb4');
            
            $res = mysqli_query($mysqli, $qry);
            $data = [];
            
            if ($res && !is_bool($res)) {
                while ($row = mysqli_fetch_assoc($res)) {
                    $data[] = $row;
                }
                mysqli_free_result($res);
            }
            
            mysqli_close($mysqli);
            return $data;
        } catch (Throwable $e) {
            if (function_exists('systemLogger')) {
                systemLogger("Database query error: " . $e->getMessage());
            }
            return [];
        }
    }
}

/**
 * Count the total number of records in a table based on a condition.
 * Automatically excludes soft-deleted records unless $include_deleted is true.
 */
if (!function_exists('countRec')) {
    function countRec($table_name, $condition = "", $include_deleted = false)
    {
        global $db_hostname, $db_username, $db_password, $db_name;
        try {
            $mysqli = @mysqli_connect($db_hostname, $db_username, $db_password, $db_name);
            if (!$mysqli) return 0;
            @mysqli_set_charset($mysqli, 'utf8mb4');
            
            // Auto-hide soft-deleted records
            $del_cond = $include_deleted ? "" : "deleted_at IS NULL";
            
            if ($condition != "") {
                $condition = "WHERE ($condition)" . ($del_cond ? " AND $del_cond" : "");
            } else {
                $condition = $del_cond ? "WHERE $del_cond" : "";
            }
                
            $qry = "SELECT COUNT(*) AS total_rec FROM $table_name $condition";
            $res = mysqli_query($mysqli, $qry);
            
            $row = false;
            if ($res && !is_bool($res)) {
                $row = mysqli_fetch_assoc($res);
                mysqli_free_result($res);
            }
            
            mysqli_close($mysqli);
            return isset($row["total_rec"]) ? (int)$row["total_rec"] : 0;
        } catch (Throwable $e) {
            if (function_exists('systemLogger')) {
                systemLogger("Database countRec error: " . $e->getMessage());
            }
            return 0;
        }
    }
}

/**
 * Process an AJAX login request.
 */
if (!function_exists('ajaxLogin')) {
    function ajaxLogin($include_deleted = false)
    {
        header('Content-Type: application/json');
        $response = ['status' => 'error', 'errors' => [], 'message' => ''];
        
        global $errors; 
        $errors = []; 
        
        validationSet('username', 'Username', 'required');
        validationSet('password', 'Password', 'required');
        
        $errs = getErrors();
        
        if (empty($errs)) {
            global $db_hostname, $db_username, $db_password, $db_name;
            try {
                $mysqli = @mysqli_connect($db_hostname, $db_username, $db_password, $db_name);
                
                if (!$mysqli) {
                    $response['message'] = "Database connection failed.";
                    echo json_encode($response);
                    exit;
                }
                
                @mysqli_set_charset($mysqli, 'utf8mb4');
                // Cast to string safely for PHP 8.2 / 8.4 / 8.5
                $safe_username = mysqli_real_escape_string($mysqli, (string)($_POST['username'] ?? ''));
                mysqli_close($mysqli);
                
                // It will automatically ensure the user isn't soft-deleted!
                $user_data = select('users', "username='$safe_username'", '*', $include_deleted);
                
                if (!empty($user_data)) {
                    $user = $user_data[0];
                    if (isset($user['is_active']) && (int)$user['is_active'] === 0) {
                        $response['errors']['username'] = 'This account is inactive. Please contact administrator.';
                        echo json_encode($response);
                        exit;
                    }
                    $post_password = isset($_POST['password']) && is_scalar($_POST['password']) ? (string)$_POST['password'] : '';
                    $hash = isset($user['password']) ? (string)$user['password'] : '';
                    
                    if (!empty($hash) && password_verify($post_password, $hash)) {
                        setLoginId($user['id'], 'user');                    
                        
                        foreach ($user as $key => $value) {
                            if ($key !== 'password') {
                                setSession($key, $value, 'user');
                            }
                        }
                        
                        $panel_name = function_exists('getCompanyName') ? getCompanyName() : 'VIVAN 1.0';
                        setMsg("Welcome to {$panel_name} Admin Panel!", 0); 
                        $response['status'] = 'success';
                    } else {
                        $response['errors']['password'] = 'Invalid credentials.';
                    }
                } else {
                    $response['errors']['username'] = 'Invalid credentials.';
                }
            } catch (Throwable $e) {
                $response['message'] = "System error during authentication.";
                if (function_exists('systemLogger')) {
                    systemLogger("Login exception: " . $e->getMessage());
                }
            }
        } else {
            $response['errors'] = $errs;
        }
        
        echo json_encode($response);
        exit;
    }
}
?>