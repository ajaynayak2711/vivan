<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
requireAjaxAuth();

header('Content-Type: application/json');
$action = (string)($_POST['action'] ?? 'create_menu');

if ($action === 'create_menu') {
    $menu_name = trim((string)($_POST['menu_name'] ?? ''));
    $raw_slug  = trim((string)($_POST['slug'] ?? ''));
    $icon      = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($_POST['icon'] ?? 'bi-table')) ?: 'bi-table';
    $raw_fields = $_POST['fields'] ?? [];

    $errors = [];
    if ($menu_name === '' || strlen($menu_name) < 2) {
        $errors['menu_name'] = 'Menu Name must be at least 2 characters.';
    }

    $slug = slugifyMenuName($raw_slug !== '' ? $raw_slug : $menu_name);
    $table_name = sanitizeIdentifier($slug, 'tbl_');

    if (isReservedMenuOrTable($slug, $table_name)) {
        $errors['slug'] = "The name '{$slug}' is reserved. Please pick another name.";
    }

    if (empty($errors)) {
        $existing_slug = select('custom_menus', "slug = '{$slug}'", 'id');
        if (!empty($existing_slug)) {
            $errors['slug'] = "A menu with slug '{$slug}' already exists.";
        }
        $existing_tbl = select('custom_menus', "table_name = '{$table_name}'", 'id');
        if (!empty($existing_tbl)) {
            $errors['slug'] = "A table named '{$table_name}' already exists.";
        }
    }

    $parsed_fields = [];
    $seen_cols = [];
    $reserved_cols = ['id', 'created_by', 'updated_by', 'created_at', 'updated_at', 'deleted_at', 'action_buttons', 'csrf_token', 'add_bootstrap_crud_data', 'action'];
    $allowed_types = ['text', 'number', 'decimal', 'email', 'date', 'textarea', 'select', 'toggle', 'file'];

    if (is_array($raw_fields)) {
        foreach ($raw_fields as $idx => $f) {
            if (!is_array($f)) continue;
            $label = trim((string)($f['label'] ?? ''));
            if ($label === '') continue;

            $col_name = sanitizeIdentifier($label, 'field_');
            if (in_array($col_name, $reserved_cols, true) || isset($seen_cols[$col_name])) {
                $col_name .= '_' . ((int)$idx + 1);
            }
            $seen_cols[$col_name] = true;

            $type = (string)($f['type'] ?? 'text');
            if (!in_array($type, $allowed_types, true)) {
                $type = 'text';
            }

            $parsed_fields[] = [
                'field_label'   => $label,
                'column_name'   => $col_name,
                'field_type'    => $type,
                'options_text'  => trim((string)($f['options'] ?? '')),
                'is_required'   => !empty($f['required']) ? 1 : 0,
                'show_in_table' => !empty($f['show_in_table']) ? 1 : 0,
                'col_width'     => in_array($type, ['textarea', 'file'], true) ? 12 : 6,
                'sort_order'    => count($parsed_fields) + 1,
            ];
        }
    }

    if (empty($parsed_fields)) {
        $errors['fields'] = 'Please provide at least one valid field name.';
    }

    if (!empty($errors)) {
        echo json_encode(['status' => false, 'errors' => $errors, 'message' => 'Please fix the highlighted fields.']);
        exit;
    }

    $tbl_err = null;
    if (!createDynamicMenuTableAndMigration($table_name, $parsed_fields, $tbl_err)) {
        echo json_encode(['status' => false, 'message' => $tbl_err ?: 'Failed to create SQL table.']);
        exit;
    }

    $menu_id = insert('custom_menus', [
        'menu_name'  => xssClean($menu_name),
        'slug'       => $slug,
        'table_name' => $table_name,
        'icon'       => $icon,
        'is_active'  => 1,
    ]);

    if (!$menu_id) {
        echo json_encode(['status' => false, 'message' => 'Table created, but failed to save menu metadata.']);
        exit;
    }

    foreach ($parsed_fields as $pf) {
        insert('custom_menu_fields', [
            'custom_menus_id' => (int)$menu_id,
            'field_label'     => xssClean($pf['field_label']),
            'column_name'     => $pf['column_name'],
            'field_type'      => $pf['field_type'],
            'options_text'    => xssClean($pf['options_text']),
            'is_required'     => $pf['is_required'],
            'show_in_table'   => $pf['show_in_table'],
            'col_width'       => $pf['col_width'],
            'sort_order'      => $pf['sort_order'],
        ]);
    }

    $link = APP_URL . $slug;
    echo json_encode([
        'status'  => true,
        'menu_id' => (int)$menu_id,
        'slug'    => $slug,
        'table'   => $table_name,
        'link'    => $link,
        'message' => "Menu '{$menu_name}' and table '{$table_name}' created!"
    ]);
    exit;
}

if ($action === 'add_field') {
    $menu_id = (int)($_POST['menu_id'] ?? 0);
    $label   = trim((string)($_POST['field_label'] ?? ''));
    $type    = (string)($_POST['field_type'] ?? 'text');
    $opts    = trim((string)($_POST['options_text'] ?? ''));
    $req     = !empty($_POST['is_required']) ? 1 : 0;
    $show    = !empty($_POST['show_in_table']) ? 1 : 0;

    $menu = selectById('custom_menus', $menu_id);
    if (empty($menu) || $label === '') {
        echo json_encode(['status' => false, 'message' => 'Invalid menu or field label.']);
        exit;
    }

    $allowed_types = ['text', 'number', 'decimal', 'email', 'date', 'textarea', 'select', 'toggle', 'file'];
    if (!in_array($type, $allowed_types, true)) $type = 'text';

    $col_name = sanitizeIdentifier($label, 'field_');
    $reserved_cols = ['id', 'created_by', 'updated_by', 'created_at', 'updated_at', 'deleted_at', 'action_buttons'];
    if (in_array($col_name, $reserved_cols, true)) {
        $col_name .= '_val';
    }

    $col_err = null;
    if (!addColumnToDynamicTable((string)$menu['table_name'], $col_name, $type, $col_err)) {
        echo json_encode(['status' => false, 'message' => $col_err ?: 'Failed to alter table.']);
        exit;
    }

    $existing_fields = getCustomMenuFields($menu_id);
    insert('custom_menu_fields', [
        'custom_menus_id' => $menu_id,
        'field_label'     => xssClean($label),
        'column_name'     => $col_name,
        'field_type'      => $type,
        'options_text'    => xssClean($opts),
        'is_required'     => $req,
        'show_in_table'   => $show,
        'col_width'       => in_array($type, ['textarea', 'file'], true) ? 12 : 6,
        'sort_order'      => count($existing_fields) + 1,
    ]);

    echo json_encode(['status' => true, 'message' => "Column '{$label}' added to {$menu['menu_name']}!"]);
    exit;
}

if ($action === 'delete_menu') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0 && softDeleteById('custom_menus', $id)) {
        echo json_encode(['status' => true, 'message' => 'Menu removed from navigation.']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Failed to delete menu.']);
    }
    exit;
}

echo json_encode(['status' => false, 'message' => 'Unknown action.']);
exit;
