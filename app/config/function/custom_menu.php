<?php
/**
 * VIVAN 1.0 - Branding & Dynamic No-Code Menu / Table Helpers
 */

if (!defined('APP_FOLDER')) exit('No direct script access allowed');

/**
 * Get the configured company name with safe fallback.
 */
if (!function_exists('getCompanyName')) {
    function getCompanyName(): string
    {
        global $company_name;
        $name = trim((string)($company_name ?? ''));
        return $name !== '' ? $name : 'VIVAN 1.0';
    }
}

/**
 * Get the relative upload path of the configured company logo if it exists on disk.
 */
if (!function_exists('getCompanyLogoPath')) {
    function getCompanyLogoPath(): string
    {
        global $company_logo;
        $logo = ltrim(trim((string)($company_logo ?? '')), '/\\');
        if ($logo === '') {
            return '';
        }

        $root = defined('ROOT_PATH') ? rtrim((string)ROOT_PATH, '/\\') : rtrim(dirname(__DIR__, 3), '/\\');
        $full = $root . '/uploads/' . $logo;
        return file_exists($full) ? 'uploads/' . $logo : '';
    }
}

/**
 * Convert a menu name into a URL-safe slug (lowercase letters, numbers, hyphens).
 */
if (!function_exists('slugifyMenuName')) {
    function slugifyMenuName(string $name): string
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
        $slug = trim($slug, '-');
        if ($slug === '' || preg_match('/^[0-9]/', $slug)) {
            $slug = 'menu-' . ($slug !== '' ? $slug : 'item');
        }
        return substr($slug, 0, 60);
    }
}

/**
 * Convert a label/slug into a valid SQL identifier (table or column name).
 */
if (!function_exists('sanitizeIdentifier')) {
    function sanitizeIdentifier(string $name, string $prefix = 'col_'): string
    {
        $id = strtolower(trim($name));
        $id = preg_replace('/[^a-z0-9]+/', '_', $id) ?? '';
        $id = trim($id, '_');
        if ($id === '' || preg_match('/^[0-9]/', $id)) {
            $id = $prefix . ($id !== '' ? $id : 'item');
        }
        return substr($id, 0, 60);
    }
}

/**
 * Check whether a menu slug or table name conflicts with built-in routes or core tables.
 */
if (!function_exists('isReservedMenuOrTable')) {
    function isReservedMenuOrTable(string $slug, string $table_name): bool
    {
        $reserved = [
            'home', 'setup', 'login', 'logout', 'dashboard', 'categories', 'products',
            'users', 'settings', 'help', 'menu-builder', 'menu_builder', 'menus',
            'custom_crud', 'custom-crud', 'custom_menus', 'custom_menu_fields',
            'migrations', 'app_settings', '404', '500', 'uploads', 'assets', 'app', 'index'
        ];
        return in_array($slug, $reserved, true) || in_array($table_name, $reserved, true);
    }
}

/**
 * Map a Menu Builder field type to its MySQL column definition.
 */
if (!function_exists('getSqlColumnDefinition')) {
    function getSqlColumnDefinition(string $field_type): string
    {
        switch ($field_type) {
            case 'number':
                return 'INT NULL DEFAULT NULL';
            case 'decimal':
                return 'DECIMAL(12,2) NULL DEFAULT NULL';
            case 'date':
                return 'DATE NULL DEFAULT NULL';
            case 'textarea':
                return 'TEXT NULL';
            case 'toggle':
                return 'TINYINT(1) NOT NULL DEFAULT 1';
            case 'email':
            case 'select':
                return 'VARCHAR(150) NULL DEFAULT NULL';
            case 'file':
            case 'text':
            default:
                return 'VARCHAR(255) NULL DEFAULT NULL';
        }
    }
}

/**
 * Fetch all active dynamically created menus for the sidebar & Menu Builder.
 *
 * @return array<int, array<string, mixed>>
 */
if (!function_exists('getActiveCustomMenus')) {
    function getActiveCustomMenus(): array
    {
        if (!function_exists('isFrameworkInstalled') || !isFrameworkInstalled()) {
            return [];
        }
        return select('custom_menus', 'is_active = 1', '*', false);
    }
}

/**
 * Look up an active dynamic menu by its URL slug.
 */
if (!function_exists('findCustomMenuBySlug')) {
    function findCustomMenuBySlug(string $slug): ?array
    {
        if (!function_exists('isFrameworkInstalled') || !isFrameworkInstalled()) {
            return null;
        }

        $clean_slug = strtolower(trim($slug));
        if ($clean_slug === '' || !preg_match('/^[a-z0-9_-]+$/', $clean_slug)) {
            return null;
        }

        global $db_hostname, $db_username, $db_password, $db_name;
        $mysqli = @mysqli_connect((string)$db_hostname, (string)$db_username, (string)$db_password, (string)$db_name);
        if (!$mysqli) {
            return null;
        }
        $safe_slug = mysqli_real_escape_string($mysqli, $clean_slug);
        mysqli_close($mysqli);

        $rows = select('custom_menus', "slug = '{$safe_slug}' AND is_active = 1", '*', false);
        return !empty($rows[0]) ? $rows[0] : null;
    }
}

/**
 * Fetch field definitions for a dynamic menu ordered by sort_order, id.
 *
 * @return array<int, array<string, mixed>>
 */
if (!function_exists('getCustomMenuFields')) {
    function getCustomMenuFields(int $menu_id): array
    {
        if ($menu_id <= 0) {
            return [];
        }
        return query(
            "SELECT * FROM `custom_menu_fields` WHERE `custom_menus_id` = {$menu_id} AND `deleted_at` IS NULL ORDER BY `sort_order` ASC, `id` ASC"
        );
    }
}

/**
 * Convert a dynamic menu and its fields into a createBootstrapCrud() configuration array.
 *
 * @param array<string, mixed> $menu
 * @param array<int, array<string, mixed>> $fields
 * @return array<string, mixed>
 */
if (!function_exists('buildCustomMenuCrudData')) {
    function buildCustomMenuCrudData(array $menu, array $fields): array
    {
        $menu_name  = (string)($menu['menu_name'] ?? 'Records');
        $table_name = (string)($menu['table_name'] ?? '');

        $form_column       = [];
        $show_column_table = [];
        $status_toggle     = [];

        foreach ($fields as $field) {
            $col   = (string)$field['column_name'];
            $label = (string)$field['field_label'];
            $type  = (string)($field['field_type'] ?? 'text');
            $req   = !empty($field['is_required']);
            $show  = !empty($field['show_in_table']);
            $width = (int)($field['col_width'] ?? 6);
            if ($width !== 12 && $width !== 4 && $width !== 6) {
                $width = 6;
            }

            $cfg = [
                'label' => $label,
                'col'   => (string)$width,
            ];

            switch ($type) {
                case 'number':
                    $cfg['type'] = 'number';
                    $cfg['step'] = '1';
                    $cfg['validation'] = $req ? 'required|integer' : 'integer';
                    break;
                case 'decimal':
                    $cfg['type'] = 'number';
                    $cfg['step'] = '0.01';
                    $cfg['validation'] = $req ? 'required|numeric' : 'numeric';
                    break;
                case 'email':
                    $cfg['type'] = 'email';
                    $cfg['validation'] = $req ? 'required|email' : 'email';
                    break;
                case 'date':
                    $cfg['type'] = 'date';
                    if ($req) $cfg['validation'] = 'required';
                    break;
                case 'textarea':
                    $cfg['type'] = 'textarea';
                    $cfg['rows'] = '3';
                    $cfg['col']  = '12';
                    if ($req) $cfg['validation'] = 'required';
                    break;
                case 'select':
                    $cfg['type'] = 'select';
                    $opts = [];
                    $raw_opts = explode(',', (string)($field['options_text'] ?? ''));
                    foreach ($raw_opts as $opt) {
                        $trimmed = trim($opt);
                        if ($trimmed !== '') {
                            $opts[$trimmed] = $trimmed;
                        }
                    }
                    if (empty($opts)) {
                        $opts = ['Active' => 'Active', 'Inactive' => 'Inactive'];
                    }
                    $cfg['options'] = $opts;
                    if ($req) $cfg['validation'] = 'required';
                    break;
                case 'toggle':
                    $cfg['type'] = 'select';
                    $cfg['options'] = [1 => 'Yes / Active', 0 => 'No / Inactive'];
                    if ($req) $cfg['validation'] = 'required';
                    $status_toggle[$col] = $table_name;
                    break;
                case 'file':
                    $cfg['type'] = 'file';
                    $cfg['validation'] = ($req ? 'required|' : '') . 'allowed_types:jpg,jpeg,png,webp,pdf,doc,docx';
                    $cfg['accept'] = '.jpg,.jpeg,.png,.webp,.pdf,.doc,.docx';
                    $cfg['col'] = '12';
                    break;
                case 'text':
                default:
                    $cfg['type'] = 'text';
                    if ($req) $cfg['validation'] = 'required';
                    break;
            }

            $form_column[$col] = $cfg;

            if ($show) {
                $show_column_table[$label] = $col;
            }
        }

        if (empty($show_column_table) && !empty($fields[0])) {
            $show_column_table[(string)$fields[0]['field_label']] = (string)$fields[0]['column_name'];
        }
        $show_column_table['Updated'] = 'updated_at';

        $crud_data = [
            'heading' => [
                'title'   => $menu_name,
                'add_btn' => 'Add ' . $menu_name,
            ],
            'tables'            => $table_name,
            'form_column'       => $form_column,
            'show_column_table' => $show_column_table,
            'format_date'       => [
                'updated_at' => 'd M Y',
            ],
            'action' => [
                'view'   => true,
                'edit'   => true,
                'delete' => true,
            ],
        ];

        if (!empty($status_toggle)) {
            $crud_data['status_toggle'] = $status_toggle;
        }

        return $crud_data;
    }
}

/**
 * Create the physical SQL table for a dynamic menu AND save an auto-migration file for portability.
 *
 * @param array<int, array<string, mixed>> $fields
 */
if (!function_exists('createDynamicMenuTableAndMigration')) {
    function createDynamicMenuTableAndMigration(string $table_name, array $fields, ?string &$error = null): bool
    {
        $error = null;
        global $db_hostname, $db_username, $db_password, $db_name;

        $mysqli = @mysqli_connect((string)$db_hostname, (string)$db_username, (string)$db_password, (string)$db_name);
        if (!$mysqli) {
            $error = mysqli_connect_error() ?: 'Database connection failed.';
            return false;
        }
        @mysqli_set_charset($mysqli, 'utf8mb4');

        $col_lines = ["`id` INT UNSIGNED NOT NULL AUTO_INCREMENT"];
        foreach ($fields as $f) {
            $col_name = sanitizeIdentifier((string)$f['column_name']);
            $sql_type = getSqlColumnDefinition((string)($f['field_type'] ?? 'text'));
            $col_lines[] = "`{$col_name}` {$sql_type}";
        }
        $col_lines[] = "`created_by` INT NULL DEFAULT NULL";
        $col_lines[] = "`updated_by` INT NULL DEFAULT NULL";
        $col_lines[] = "`created_at` DATETIME NULL DEFAULT NULL";
        $col_lines[] = "`updated_at` DATETIME NULL DEFAULT NULL";
        $col_lines[] = "`deleted_at` DATETIME NULL DEFAULT NULL";
        $col_lines[] = "PRIMARY KEY (`id`)";

        $create_sql = "CREATE TABLE IF NOT EXISTS `{$table_name}` (\n    "
            . implode(",\n    ", $col_lines)
            . "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        if (!mysqli_query($mysqli, $create_sql)) {
            $error = mysqli_error($mysqli) ?: 'Failed to create SQL table.';
            mysqli_close($mysqli);
            return false;
        }

        // Persist a matching migration file in app/migrations/ and mark it executed
        $mig_dir = APP_FOLDER . '/' . MIGRATION_FOLDER;
        if (is_dir($mig_dir)) {
            $existing = glob($mig_dir . '/*_create_' . $table_name . '_table.php');
            if (empty($existing)) {
                $prefix = date('YmdHis');
                $mig_name = "{$prefix}_create_{$table_name}_table";
                $mig_file = "{$mig_dir}/{$mig_name}.php";

                $mig_php = "<?php\n"
                    . "if (!defined('APP_FOLDER')) exit('No direct script access allowed');\n\n"
                    . "return [\n"
                    . "    'name'        => " . var_export($mig_name, true) . ",\n"
                    . "    'description' => " . var_export("Auto-generated table for custom menu '{$table_name}'.", true) . ",\n"
                    . "    'up' => function (mysqli \$db): bool {\n"
                    . "        \$sql = " . var_export($create_sql, true) . ";\n"
                    . "        return (bool) mysqli_query(\$db, \$sql);\n"
                    . "    },\n"
                    . "];\n";

                if (@file_put_contents($mig_file, $mig_php, LOCK_EX) !== false) {
                    $now = date('Y-m-d H:i:s');
                    $batch = 1;
                    $res = @mysqli_query($mysqli, "SELECT COALESCE(MAX(`batch`), 0) AS max_b FROM `migrations`");
                    if ($res && !is_bool($res)) {
                        $r = mysqli_fetch_assoc($res);
                        $batch = ((int)($r['max_b'] ?? 0)) + 1;
                        mysqli_free_result($res);
                    }
                    $stmt = mysqli_prepare($mysqli, "INSERT IGNORE INTO `migrations` (`migration`, `batch`, `executed_at`) VALUES (?, ?, ?)");
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, 'sis', $mig_name, $batch, $now);
                        @mysqli_stmt_execute($stmt);
                        mysqli_stmt_close($stmt);
                    }
                }
            }
        }

        mysqli_close($mysqli);
        return true;
    }
}

/**
 * Add a new column dynamically to an existing custom menu table.
 */
if (!function_exists('addColumnToDynamicTable')) {
    function addColumnToDynamicTable(string $table_name, string $col_name, string $field_type, ?string &$error = null): bool
    {
        $error = null;
        global $db_hostname, $db_username, $db_password, $db_name;

        $mysqli = @mysqli_connect((string)$db_hostname, (string)$db_username, (string)$db_password, (string)$db_name);
        if (!$mysqli) {
            $error = mysqli_connect_error() ?: 'Database connection failed.';
            return false;
        }
        @mysqli_set_charset($mysqli, 'utf8mb4');

        $safe_table = sanitizeIdentifier($table_name, 'tbl_');
        $safe_col   = sanitizeIdentifier($col_name, 'col_');
        $sql_type   = getSqlColumnDefinition($field_type);

        $check = @mysqli_query($mysqli, "SHOW COLUMNS FROM `{$safe_table}` LIKE '{$safe_col}'");
        if ($check && !is_bool($check) && mysqli_num_rows($check) > 0) {
            mysqli_free_result($check);
            mysqli_close($mysqli);
            $error = "Column '{$safe_col}' already exists in table '{$safe_table}'.";
            return false;
        }
        if ($check && !is_bool($check)) {
            mysqli_free_result($check);
        }

        $sql = "ALTER TABLE `{$safe_table}` ADD COLUMN `{$safe_col}` {$sql_type}";
        $ok = (bool) mysqli_query($mysqli, $sql);
        if (!$ok) {
            $error = mysqli_error($mysqli) ?: 'Failed to add column.';
        }

        mysqli_close($mysqli);
        return $ok;
    }
}
