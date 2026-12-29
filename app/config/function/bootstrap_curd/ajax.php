<?php
global $page_filename, $page_vars;

// ==========================================
// ROUTING CHECK: Prevent overlapping requests!
// ==========================================
$is_datatable = isset($page_vars[0]) && $page_vars[0] == "datatable";
$is_edit_fetch = isset($page_vars[0]) && $page_vars[0] == "edit";
$is_delete = isset($_POST['action']) && $_POST['action'] == "delete";
$is_toggle = isset($_POST['action']) && $_POST['action'] == "toggle_status"; 

// ==========================================
// 1. ADD / UPDATE LOGIC
// ==========================================
if (isset($_POST['add_bootstrap_crud_data']) && !$is_datatable && !$is_edit_fetch && !$is_delete && !$is_toggle) {
    $response["status"] = false;
    $response["message"] = "";
    
    $raw_crud = (string)($_POST['add_bootstrap_crud_data'] ?? '');
    $bootstrap_crud_data = !empty($raw_crud) ? json_decode($raw_crud, true) : [];
    if (!is_array($bootstrap_crud_data)) $bootstrap_crud_data = [];

    $data = [];
    $form_columns = $bootstrap_crud_data["form_column"] ?? [];
    
    foreach ($form_columns as $field => $rw) {
        $field_name_array = explode(".", $field);
        $field_name = $field_name_array[1] ?? $field_name_array[0];
        $label = $rw['label'] ?? ucfirst(str_replace('_', ' ', $field_name));
        
        $value_to_insert = $_POST[$field_name] ?? '';
        $allowed_extensions = [];
        $ignore_field = false; 

        if (isset($rw['validation'])) {
            if (isset($rw['type']) && $rw['type'] == 'file') {
                $is_file_required = false;
                $rules = explode('|', (string)$rw['validation']);
                foreach ($rules as $rule) {
                    if ($rule === 'required') $is_file_required = true;
                    elseif (strpos($rule, 'allowed_types:') === 0) {
                        $allowed_extensions = explode(',', strtolower(substr($rule, 14)));
                    }
                }
                if ($is_file_required && empty($_POST['id']) && (!isset($_FILES[$field_name]) || $_FILES[$field_name]['error'] != UPLOAD_ERR_OK)) {
                    setError($field_name, "$label is required.");
                }
            } elseif (isset($rw['type']) && $rw['type'] == 'password') {
                if (strpos((string)$rw['validation'], 'required') !== false && empty($_POST['id']) && empty($_POST[$field_name])) {
                    setError($field_name, "$label is required.");
                }
                if (!empty($_POST[$field_name])) {
                    $pw_rules = trim(str_replace('required', '', (string)$rw['validation']), '|');
                    if (!empty($pw_rules)) {
                        validationSet($field_name, $label, $pw_rules);
                    }
                }
            } else {
                validationSet($field_name, $label, (string)$rw['validation']);
            }
        }

        $field_type = $rw['type'] ?? 'text';
        if ($value_to_insert === '' && (substr($field_name, -3) === '_id' || in_array($field_type, ['number', 'decimal', 'date', 'datetime-local'], true))) {
            $value_to_insert = null;
        }

        if (isset($rw['type']) && $rw['type'] == 'password') {
            if (!empty($_POST[$field_name])) {
                $value_to_insert = password_hash((string)$_POST[$field_name], PASSWORD_DEFAULT);
            } else {
                $ignore_field = true;
            }
        } else if (isset($rw['type']) && $rw['type'] == 'file') {
            if (isset($_FILES[$field_name]) && is_array($_FILES[$field_name]) && $_FILES[$field_name]['error'] == UPLOAD_ERR_OK) {
                $tables = $bootstrap_crud_data["tables"] ?? '';
                $table = is_array($tables) ? (array_values($tables)[0] ?? '') : $tables;
                $value_to_insert = handleCustomFileUpload($_FILES[$field_name], $allowed_extensions, $field_name, $table);
            } else {
                $ignore_field = true;
            }
        }

        if (!$ignore_field) {
            if (isset($field_name_array[1])) {
                $tabel_alias = $field_name_array[0];
                $data[$tabel_alias][$field_name] = $value_to_insert;
            } else {
                $data[$field_name] = $value_to_insert;
            }
        }
    }

    $errors = getErrors();
    if (empty($errors)) {
        $edit_id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
        $saved_ok = true;
        
        if (isset($bootstrap_crud_data["tables"]) && is_array($bootstrap_crud_data["tables"])) {
            foreach ($bootstrap_crud_data["tables"] as $alias => $table) {
                if (isset($data[$alias])) {
                    if ($edit_id > 0) {
                        if (!updateById($table, $data[$alias], $edit_id)) {
                            $saved_ok = false;
                        }
                        $response["$table"]["updated_id"] = $edit_id;
                    } else {
                        $ins_id = insert($table, $data[$alias]);
                        if ($ins_id === false) {
                            $saved_ok = false;
                        }
                        $response["$table"]["insert_id"] = $ins_id;
                    }
                }
            }
        } else {
            $table = $bootstrap_crud_data["tables"] ?? '';
            $insert_data = isset($data[$table]) ? $data[$table] : $data;
            
            if (!empty($table)) {
                if ($edit_id > 0) {
                    if (!updateById($table, $insert_data, $edit_id)) {
                        $saved_ok = false;
                    }
                    $response["updated_id"] = $edit_id;
                } else {
                    $ins_id = insert($table, $insert_data);
                    if ($ins_id === false) {
                        $saved_ok = false;
                    }
                    $response["insert_id"] = $ins_id;
                }
            }
        }
        if ($saved_ok) {
            $response["status"] = true;
        } else {
            $response["status"] = false;
            $response["message"] = "Database error: Unable to save record.";
        }
    } else {
        $response["data"] = ["errors" => $errors];
    }
    echo json_encode($response);
    die();
}

// ==========================================
// 2. SOFT DELETE LOGIC
// ==========================================
if ($is_delete) {
    $id = (int)($_POST['id'] ?? 0);
    $raw_crud = (string)($_POST['add_bootstrap_crud_data'] ?? '');
    $bootstrap_crud_data = !empty($raw_crud) ? json_decode($raw_crud, true) : [];
    if (!is_array($bootstrap_crud_data)) $bootstrap_crud_data = [];
    
    $tables = $bootstrap_crud_data["tables"] ?? '';
    $table = is_array($tables) ? (array_values($tables)[0] ?? '') : $tables;
    
    if (!empty($table) && $id > 0 && softDeleteById($table, $id)) {
        $response["status"] = true;
    } else {
        $response["status"] = false;
        $response["message"] = "Database error: Could not process deletion.";
    }
    echo json_encode($response);
    exit;
}

// ==========================================
// 3. DATATABLES FETCH LOGIC 
// ==========================================
if($is_datatable){
    $post_data = (string)($_POST['bootstrap_crud_data'] ?? $_POST['add_bootstrap_crud_data'] ?? '{}');
    $bootstrap_crud_data = json_decode($post_data, true);
    if (!is_array($bootstrap_crud_data)) $bootstrap_crud_data = [];

    $field_qry = $qry = "";
    $i = 0;
    $main_table_alias = "";
    
    if (!empty($bootstrap_crud_data['tables'])) {
        if (is_array($bootstrap_crud_data['tables'])) {
            foreach($bootstrap_crud_data['tables'] as $alias => $table){
                if($i == 0) { $main_table_alias = $alias; $qry .= " $table $alias "; }
                else { $qry .= " LEFT JOIN $table $alias ON $alias.id = $main_table_alias.{$table}_id "; }
                $i++;
            }
        } else {
            $main_table_alias = $bootstrap_crud_data['tables'];
            $qry = " " . $bootstrap_crud_data['tables'] . " ";
        }
    }

    if (empty($main_table_alias)) {
        echo json_encode(["draw" => 1, "recordsTotal" => 0, "recordsFiltered" => 0, "data" => []]);
        exit();
    }

    $show_columns = $bootstrap_crud_data['show_column_table'] ?? [];
    $columns = [];
    foreach($show_columns as $column){
        if (preg_match('/^(.*?)\s+AS\s+([a-zA-Z0-9_]+)$/i', trim($column), $matches)) {
            $raw_col = trim($matches[1]);
            $alias = trim($matches[2]);
            $columns[] = $raw_col; 
            $field_qry .= " $raw_col AS $alias, ";
        } elseif (strpos(trim($column), '(') !== false) {
            $columns[] = $column;
            $field_qry .= " $column, ";
        } else {
            $columns[] = $column;
            $column_name_array = explode(".", $column);
            $column_name = $column_name_array[1] ?? $column_name_array[0];
            
            if(isset($column_name_array[1]) && $main_table_alias != $column_name_array[0]){
                $field_qry .= " $column as ".$column_name_array[1].'_'.$column_name_array[0].", ";
            } else { 
                $field_qry .= " $column, "; 
            }   
        }
    }
    $field_qry = rtrim($field_qry, ", ");

    $where = " $main_table_alias.deleted_at IS NULL ";

    if (!empty($bootstrap_crud_data['condition'])) {
        $where .= " AND (" . $bootstrap_crud_data['condition'] . ") ";
    }
    
    // --- 1. GLOBAL SEARCH LOGIC ---
    if(!empty($_POST['search']['value'])) {
        global $db_hostname, $db_username, $db_password, $db_name;
        $search = "";
        try {
            $mysqli = @mysqli_connect($db_hostname, $db_username, $db_password, $db_name);
            if ($mysqli) {
                $search = mysqli_real_escape_string($mysqli, (string)$_POST['search']['value']);
                mysqli_close($mysqli);
            } else {
                $search = addslashes((string)$_POST['search']['value']); 
            }
        } catch (Throwable $e) {
            $search = addslashes((string)$_POST['search']['value']);
        }
        
        $search_where = "";
        foreach($columns as $col){
            $search_where .= " $col LIKE '%$search%' OR ";
        }
        $search_where = rtrim($search_where, " OR ");
        if (!empty($search_where)) {
            $where .= " AND ($search_where) ";
        }
    }

    // --- 2. COLUMN-SPECIFIC SEARCH LOGIC ---
    if (isset($_POST['columns']) && is_array($_POST['columns'])) {
        global $db_hostname, $db_username, $db_password, $db_name;
        $mysqli = null;
        try {
            $mysqli = @mysqli_connect($db_hostname, $db_username, $db_password, $db_name);
        } catch (Throwable $e) {}
        
        foreach ($_POST['columns'] as $i => $postColumn) {
            if (!empty($postColumn['search']['value'])) {
                if (isset($columns[$i])) {
                    $colExpr = $columns[$i];
                    
                    if ($mysqli) {
                        $colSearch = mysqli_real_escape_string($mysqli, (string)$postColumn['search']['value']);
                    } else {
                        $colSearch = addslashes((string)$postColumn['search']['value']);
                    }
                    
                    $where .= " AND ($colExpr LIKE '%$colSearch%') ";
                }
            }
        }
        
        if ($mysqli) {
            mysqli_close($mysqli);
        }
    }
      
    $query = "SELECT $main_table_alias.id, $field_qry FROM $qry WHERE $where ";
    
    $recordsTotal = countRec($qry, " $main_table_alias.deleted_at IS NULL ", true);
    $recordsFiltered = countRec($qry, $where, true);

    $orderColIdx = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
    $orderCol = $columns[$orderColIdx] ?? ($columns[0] ?? "$main_table_alias.id");
    $orderDir = (isset($_POST['order'][0]['dir']) && strtolower((string)$_POST['order'][0]['dir']) === 'desc') ? 'DESC' : 'ASC';
    $start = isset($_POST['start']) ? max(0, intval($_POST['start'])) : 0;
    $length = isset($_POST['length']) ? intval($_POST['length']) : 10;
    $limitSql = ($length > 0) ? " LIMIT $start, $length" : "";
    $query .= " ORDER BY $orderCol $orderDir" . $limitSql;
    
    $data = query($query);

    $file_cols = [];
    foreach (($bootstrap_crud_data['form_column'] ?? []) as $fc_key => $fc_cfg) {
        if (($fc_cfg['type'] ?? '') === 'file') {
            $fc_arr = explode('.', (string)$fc_key);
            $fc_name = $fc_arr[1] ?? $fc_arr[0];
            $file_cols[$fc_name] = true;
        }
    }

    foreach($data as $k => $row){
        $html_cols = [];

        if (!empty($bootstrap_crud_data['status_toggle']) && is_array($bootstrap_crud_data['status_toggle'])) {
            foreach ($bootstrap_crud_data['status_toggle'] as $toggle_col => $toggle_table) {
                $col_arr = explode(".", $toggle_col);
                $col_name = $col_arr[1] ?? $col_arr[0];
                if (isset($col_arr[1]) && $main_table_alias != $col_arr[0]) $col_name .= "_".$col_arr[0];
                
                if (isset($row[$col_name])) {
                    $checked = ($row[$col_name] == 1 || $row[$col_name] == 'true') ? 'checked' : '';
                    $col_toggle_name = $col_arr[1] ?? $col_arr[0];
                    $toggle_html = '<div class="form-check form-switch d-flex justify-content-center align-items-center mb-0">
                        <input class="form-check-input status-toggle shadow-none m-0" type="checkbox" role="switch" 
                            data-id="'.$row["id"].'" 
                            data-table="'.htmlspecialchars($toggle_table, ENT_QUOTES, 'UTF-8').'" 
                            data-column="'.htmlspecialchars($col_toggle_name, ENT_QUOTES, 'UTF-8').'" 
                            '.$checked.' style="cursor:pointer; width: 35px; height: 18px;">
                    </div>';
                    $data[$k][$col_name] = $toggle_html;
                    $html_cols[$col_name] = true;
                }
            }
        }
        
        if (!empty($bootstrap_crud_data['format_date']) && is_array($bootstrap_crud_data['format_date'])) {
            foreach ($bootstrap_crud_data['format_date'] as $date_col => $format) {
                $col_arr = explode(".", $date_col);
                $col_name = $col_arr[1] ?? $col_arr[0];
                if (isset($col_arr[1]) && $main_table_alias != $col_arr[0]) $col_name .= "_".$col_arr[0];
                
                if (!empty($row[$col_name]) && $row[$col_name] !== '0000-00-00 00:00:00' && $row[$col_name] !== '0000-00-00') {
                    $timestamp = strtotime((string)$row[$col_name]);
                    $data[$k][$col_name] = ($timestamp !== false) ? date($format, $timestamp) : '-';
                } else {
                    $data[$k][$col_name] = '-';
                }
            }
        }
		
        if (!empty($bootstrap_crud_data['format_bool']) && is_array($bootstrap_crud_data['format_bool'])) {
            foreach ($bootstrap_crud_data['format_bool'] as $bool_col => $labels) {
                $col_arr = explode(".", $bool_col);
                $col_name = $col_arr[1] ?? $col_arr[0];
                if (isset($col_arr[1]) && $main_table_alias != $col_arr[0]) $col_name .= "_".$col_arr[0];
                
                if (isset($row[$col_name])) {
                    $val = (int)$row[$col_name];
                    $data[$k][$col_name] = $val ? ($labels[1] ?? 'Yes') : ($labels[0] ?? 'No');
                }
            }
		}

        foreach ($data[$k] as $col_key => $col_val) {
            if (!isset($html_cols[$col_key]) && isset($file_cols[$col_key])) {
                if (!empty($col_val)) {
                    $safe_file = htmlspecialchars((string)$col_val, ENT_QUOTES, 'UTF-8');
                    $data[$k][$col_key] = '<a href="' . APP_URL . 'uploads/' . $safe_file . '" target="_blank" class="badge bg-primary-subtle text-primary text-decoration-none border border-primary-subtle"><i class="bi bi-paperclip me-1"></i>View File</a>';
                } else {
                    $data[$k][$col_key] = '<span class="text-muted small">-</span>';
                }
                $html_cols[$col_key] = true;
            } elseif (!isset($html_cols[$col_key]) && is_string($col_val)) {
                $data[$k][$col_key] = htmlspecialchars($col_val, ENT_QUOTES, 'UTF-8');
            }
        }

        $action_html = '<div class="d-flex justify-content-center align-items-center">';
        
        $show_view = $bootstrap_crud_data['action']['view'] ?? false;
        $show_edit = $bootstrap_crud_data['action']['edit'] ?? true;
        $show_delete = $bootstrap_crud_data['action']['delete'] ?? true;
        $custom_actions = $bootstrap_crud_data['action']['custom'] ?? [];
        
        if (is_array($custom_actions)) {
            foreach($custom_actions as $btn_html) {
                $enc_val = function_exists('encodeId') ? encodeId($row["id"]) : $row["id"];
                $btn_html = str_replace('{enc_id}', $enc_val, $btn_html);
                $action_html .= str_replace('{id}', $row["id"], $btn_html);
            }
        }
        
        if ($show_view) {
            $action_html .= '<button class="btn btn-sm btn-light text-info shadow-sm rounded-circle d-flex justify-content-center align-items-center ms-1" data-action="view" data-id="'.$row["id"].'" data-bs-toggle="modal" data-bs-target="#'.rtrim($page_filename, '.php').'_modal_id" title="View" style="width: 35px; height: 35px;"><i class="bi bi-eye fs-6"></i></button>';
        }
        
        if ($show_view && ($show_edit || $show_delete)) {
            $action_html .= '<span class="text-muted mx-2 fw-light" style="opacity: 0.5;">|</span>';
        }
        
        if ($show_edit) {
            $action_html .= '<button class="btn btn-sm btn-light text-primary shadow-sm rounded-circle d-flex justify-content-center align-items-center ms-1" data-action="edit" data-id="'.$row["id"].'" data-bs-toggle="modal" data-bs-target="#'.rtrim($page_filename, '.php').'_modal_id" title="Edit" style="width: 35px; height: 35px;"><i class="bi bi-pencil fs-6"></i></button>';
        }
        
        if ($show_edit && $show_delete) {
            $action_html .= '<span class="text-muted mx-2 fw-light" style="opacity: 0.5;">|</span>';
        }
        
        if ($show_delete) {
            $action_html .= '<button class="btn btn-sm btn-light text-danger shadow-sm rounded-circle d-flex justify-content-center align-items-center ms-1" data-action="delete" data-id="'.$row["id"].'" data-bs-toggle="modal" data-bs-target="#'.rtrim($page_filename, '.php').'_delete_modal_id" title="Delete" style="width: 35px; height: 35px;"><i class="bi bi-trash fs-6"></i></button>';
        }
        
        $action_html .= '</div>';
        $data[$k]['action_buttons'] = $action_html;
    }

    echo json_encode(["draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 1, "recordsTotal" => $recordsTotal, "recordsFiltered" => $recordsFiltered, "data" => $data]);
    exit();
}

// ==========================================
// 4. EDIT / VIEW MODAL FETCH LOGIC
// ==========================================
if($is_edit_fetch){
    $id = (int)($_POST['id'] ?? 0);
    $raw_crud = (string)($_POST['add_bootstrap_crud_data'] ?? '');
    $bootstrap_crud_data = !empty($raw_crud) ? json_decode($raw_crud, true) : [];
    if (!is_array($bootstrap_crud_data)) $bootstrap_crud_data = [];

    $field_qry = $qry = "";
    $i = 0; $main_table_alias = "";
    
    if (isset($bootstrap_crud_data['tables']) && is_array($bootstrap_crud_data['tables'])) {
        foreach($bootstrap_crud_data['tables'] as $alias => $table){
            if($i == 0) { $main_table_alias = $alias; $qry .= " $table $alias "; }
            else { $qry .= " LEFT JOIN $table $alias ON $alias.id = $main_table_alias.{$table}_id "; }
            $i++;
        }
    } else {
        $main_table_alias = $bootstrap_crud_data['tables'] ?? '';
        $qry = " " . $main_table_alias . " ";
    }

    $form_columns = $bootstrap_crud_data['form_column'] ?? [];
    foreach($form_columns as $column => $dt){
        $column_name_array = explode(".", $column);
        $column_name = $column_name_array[1] ?? $column_name_array[0];
        
        if (isset($dt['type']) && $dt['type'] == 'password') continue; 

        if(isset($column_name_array[1]) && $main_table_alias != $column_name_array[0]){
            $field_qry .= " $column as ".$column_name_array[1].'_'.$column_name_array[0].", ";
        } else { $field_qry .= " $column, "; }   
    }
    
    $query = "SELECT $main_table_alias.id, ".rtrim($field_qry, ", ")." FROM $qry WHERE $main_table_alias.id = $id";
    $data = query($query);
    
    echo json_encode(["status" => isset($data[0]), "data" => $data[0] ?? []]);
    exit();
}

// ==========================================
// 5. TOGGLE STATUS LOGIC
// ==========================================
if ($is_toggle) {
    $id = (int)($_POST['id'] ?? 0);
    $table = preg_replace('/[^a-zA-Z0-9_]/', '', (string)($_POST['table'] ?? ''));
    $column = preg_replace('/[^a-zA-Z0-9_]/', '', (string)($_POST['column'] ?? ''));
    $current_status = (int)($_POST['current_status'] ?? 0);
    $new_status = $current_status ? 0 : 1;
    
    if (!empty($table) && !empty($column) && $id > 0) {
        if (updateById($table, [$column => $new_status], $id, true)) {
            echo json_encode(["status" => true, "message" => "Status updated successfully."]);
        } else {
            echo json_encode(["status" => false, "message" => "Database error: Could not update status."]);
        }
    } else {
        echo json_encode(["status" => false, "message" => "Invalid parameters."]);
    }
    exit;
}
?>