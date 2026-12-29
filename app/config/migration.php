<?php
/**
 * VIVAN 1.0 - Auto-Migration & Database Installer Engine
 * Provided free by VN Web Solution (https://vnwebsolution.in)
 * Compatible with PHP 8.4 & PHP 8.5
 */

if (!defined('APP_FOLDER')) exit('No direct script access allowed');

if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_OFF);
}

/**
 * Determine whether the framework has completed first-time database setup.
 */
if (!function_exists('isFrameworkInstalled')) {
    function isFrameworkInstalled(): bool
    {
        global $is_installed, $db_name;
        return !empty($is_installed) && is_string($db_name) && trim($db_name) !== '';
    }
}

/**
 * Validate a MySQL database identifier safely.
 */
if (!function_exists('isValidDatabaseName')) {
    function isValidDatabaseName(string $name): bool
    {
        return preg_match('/^[a-zA-Z0-9_]{1,64}$/', $name) === 1;
    }
}

/**
 * Test connecting to the MySQL server (without selecting a specific database).
 */
if (!function_exists('testMysqlServerConnection')) {
    function testMysqlServerConnection(string $host, string $user, string $pass, ?string &$error = null): ?mysqli
    {
        $error = null;
        try {
            $mysqli = @mysqli_connect($host, $user, $pass);
            if (!$mysqli) {
                $error = mysqli_connect_error() ?: 'Unable to connect to MySQL server.';
                return null;
            }
            @mysqli_set_charset($mysqli, 'utf8mb4');
            return $mysqli;
        } catch (Throwable $e) {
            $error = $e->getMessage();
            return null;
        }
    }
}

/**
 * Test whether the configured database already exists on MySQL without creating it.
 */
if (!function_exists('databaseExists')) {
    function databaseExists(string $host, string $user, string $pass, string $db_name, ?string &$error = null, ?int &$errno = null): bool
    {
        $error = null;
        $errno = null;
        if (!isValidDatabaseName($db_name)) {
            $errno = 1049;
            $error = 'Invalid or missing database name.';
            return false;
        }

        try {
            $mysqli = @mysqli_connect($host, $user, $pass, $db_name);
            if (!$mysqli) {
                $errno = mysqli_connect_errno();
                $error = mysqli_connect_error() ?: 'Database connection failed.';
                return false;
            }
            mysqli_close($mysqli);
            return true;
        } catch (Throwable $e) {
            $errno = (int)$e->getCode();
            $error = $e->getMessage();
            return false;
        }
    }
}

/**
 * Generate an available MySQL database name from the company name, appending _1, _2, ... if taken.
 */
if (!function_exists('generateAvailableDatabaseName')) {
    function generateAvailableDatabaseName(string $host, string $user, string $pass, string $company_name, ?string &$error = null): ?string
    {
        $error = null;
        $base = strtolower(trim($company_name));
        $base = preg_replace('/[^a-z0-9]+/', '_', $base) ?? '';
        $base = trim($base, '_');
        if ($base === '' || preg_match('/^[0-9]/', $base)) {
            $base = 'app_' . ($base !== '' ? $base : 'db');
        }
        $base = substr($base, 0, 56);

        $server = testMysqlServerConnection($host, $user, $pass, $error);
        if (!$server) {
            return null;
        }

        $existing = [];
        $listed = false;
        $res = @mysqli_query($server, 'SHOW DATABASES');
        if ($res && !is_bool($res)) {
            $listed = true;
            while ($row = mysqli_fetch_row($res)) {
                if (isset($row[0])) {
                    $existing[strtolower((string)$row[0])] = true;
                }
            }
            mysqli_free_result($res);
        }
        mysqli_close($server);

        $isTaken = static function (string $name) use ($listed, $existing, $host, $user, $pass): bool {
            if ($listed) {
                return isset($existing[strtolower($name)]);
            }
            return databaseExists($host, $user, $pass, $name);
        };

        if (!$isTaken($base)) {
            return $base;
        }

        $counter = 1;
        do {
            $candidate = $base . '_' . $counter;
            $counter++;
        } while ($isTaken($candidate));

        return $candidate;
    }
}

/**
 * Ensure the configured database exists, creating it if missing.
 */
if (!function_exists('ensureDatabaseExists')) {
    function ensureDatabaseExists(string $host, string $user, string $pass, string $db_name, ?string &$error = null): bool
    {
        $error = null;
        if (!isValidDatabaseName($db_name)) {
            $error = 'Database name may only contain letters, numbers, and underscores (max 64 characters).';
            return false;
        }

        $mysqli = testMysqlServerConnection($host, $user, $pass, $error);
        if (!$mysqli) {
            return false;
        }

        $sql = "CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
        $ok = (bool) mysqli_query($mysqli, $sql);
        if (!$ok) {
            $error = mysqli_error($mysqli) ?: 'Failed to create database.';
        }

        mysqli_close($mysqli);
        return $ok;
    }
}

/**
 * Get sorted list of migration file paths from app/migrations/*.php.
 *
 * @return array<int, string>
 */
if (!function_exists('getMigrationFiles')) {
    function getMigrationFiles(): array
    {
        $dir = APP_FOLDER . '/' . MIGRATION_FOLDER;
        if (!is_dir($dir)) {
            return [];
        }

        $files = glob($dir . '/*.php');
        if (!is_array($files)) {
            return [];
        }

        sort($files, SORT_STRING);
        return $files;
    }
}

/**
 * Ensure at least one admin user exists in the users table.
 */
if (!function_exists('ensureAdminAccountSeeded')) {
    function ensureAdminAccountSeeded(mysqli $mysqli, array $admin_seed = []): void
    {
        $res = @mysqli_query($mysqli, "SELECT COUNT(*) AS cnt FROM `users`");
        if (!$res || is_bool($res)) {
            return;
        }
        $row = mysqli_fetch_assoc($res);
        mysqli_free_result($res);

        if ((int)($row['cnt'] ?? 0) > 0) {
            return;
        }

        $name     = trim((string)($admin_seed['name'] ?? 'Administrator'));
        $username = trim((string)($admin_seed['username'] ?? 'admin'));
        $email    = trim((string)($admin_seed['email'] ?? 'admin@example.com'));
        $password = (string)($admin_seed['password'] ?? 'admin123');

        if ($name === '') $name = 'Administrator';
        if ($username === '') $username = 'admin';
        if ($email === '') $email = 'admin@example.com';
        if ($password === '') $password = 'admin123';

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $now  = date('Y-m-d H:i:s');

        $stmt = mysqli_prepare(
            $mysqli,
            "INSERT INTO `users` (`name`, `username`, `email`, `password`, `user_role_id`, `is_active`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, 1, 1, 1, 1, ?, ?)"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssssss', $name, $username, $email, $hash, $now, $now);
            @mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}

/**
 * Automatically execute any pending migrations when the application starts.
 *
 * @param array{auto_create_db?: bool, admin_seed?: array<string, mixed>} $options
 * @return array{status: bool, missing_db?: bool, ran: array<int, string>, total: int, error?: string}
 */
if (!function_exists('runAutoMigrations')) {
    function runAutoMigrations(array $options = []): array
    {
        global $db_hostname, $db_username, $db_password, $db_name;

        $files = getMigrationFiles();
        $result = [
            'status' => true,
            'ran'    => [],
            'total'  => count($files),
        ];

        if (empty($db_name) || !isValidDatabaseName((string)$db_name)) {
            $result['status'] = false;
            $result['missing_db'] = true;
            $result['error'] = 'Invalid or missing database name.';
            return $result;
        }

        try {
            $mysqli = @mysqli_connect((string)$db_hostname, (string)$db_username, (string)$db_password, (string)$db_name);

            if (!$mysqli) {
                $errno = mysqli_connect_errno();
                if ($errno === 1049 && !empty($options['auto_create_db'])) {
                    $create_err = null;
                    if (ensureDatabaseExists((string)$db_hostname, (string)$db_username, (string)$db_password, (string)$db_name, $create_err)) {
                        $mysqli = @mysqli_connect((string)$db_hostname, (string)$db_username, (string)$db_password, (string)$db_name);
                    } else {
                        $result['status'] = false;
                        $result['missing_db'] = true;
                        $result['error'] = $create_err ?? 'Database creation failed.';
                        return $result;
                    }
                } else {
                    $result['status'] = false;
                    $result['missing_db'] = ($errno === 1049);
                    $result['error'] = mysqli_connect_error() ?: 'Database connection failed.';
                    return $result;
                }
            }

            if (!$mysqli) {
                $result['status'] = false;
                $result['error'] = mysqli_connect_error() ?: 'Unable to connect to database.';
                return $result;
            }

            @mysqli_set_charset($mysqli, 'utf8mb4');

            // Ensure migrations tracking table exists
            $create_migrations_sql = "CREATE TABLE IF NOT EXISTS `migrations` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `migration` VARCHAR(255) NOT NULL,
                `batch` INT UNSIGNED NOT NULL DEFAULT 1,
                `executed_at` DATETIME NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_migration` (`migration`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

            if (!mysqli_query($mysqli, $create_migrations_sql)) {
                $err = mysqli_error($mysqli);
                mysqli_close($mysqli);
                return ['status' => false, 'ran' => [], 'total' => count($files), 'error' => $err];
            }

            $executed = [];
            $max_batch = 0;
            $res = mysqli_query($mysqli, "SELECT `migration`, `batch` FROM `migrations`");
            if ($res && !is_bool($res)) {
                while ($row = mysqli_fetch_assoc($res)) {
                    $executed[(string)$row['migration']] = (int)$row['batch'];
                    if ((int)$row['batch'] > $max_batch) {
                        $max_batch = (int)$row['batch'];
                    }
                }
                mysqli_free_result($res);
            }

            $next_batch = $max_batch + 1;
            $admin_seed = is_array($options['admin_seed'] ?? null) ? $options['admin_seed'] : [];

            foreach ($files as $file) {
                $migration_name = pathinfo($file, PATHINFO_FILENAME);
                if (isset($executed[$migration_name])) {
                    continue;
                }

                $definition = require $file;
                if (!is_array($definition) || !isset($definition['up']) || !is_callable($definition['up'])) {
                    continue;
                }

                $ok = (bool) $definition['up']($mysqli);
                if (!$ok) {
                    $err = mysqli_error($mysqli) ?: "Migration {$migration_name} failed.";
                    if (function_exists('systemLogger')) {
                        systemLogger("Auto-Migration Error ({$migration_name}): " . $err);
                    }
                    mysqli_close($mysqli);
                    return [
                        'status' => false,
                        'ran'    => $result['ran'],
                        'total'  => count($files),
                        'error'  => $err,
                    ];
                }

                $now = date('Y-m-d H:i:s');
                $stmt = mysqli_prepare($mysqli, "INSERT INTO `migrations` (`migration`, `batch`, `executed_at`) VALUES (?, ?, ?)");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, 'sis', $migration_name, $next_batch, $now);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }

                if (isset($definition['seed']) && is_callable($definition['seed'])) {
                    $definition['seed']($mysqli, $admin_seed);
                }

                $result['ran'][] = $migration_name;
            }

            if (!empty($admin_seed)) {
                ensureAdminAccountSeeded($mysqli, $admin_seed);
            }

            mysqli_close($mysqli);
            return $result;
        } catch (Throwable $e) {
            if (function_exists('systemLogger')) {
                systemLogger("Auto-Migration Exception: " . $e->getMessage());
            }
            return [
                'status'     => false,
                'missing_db' => ((int)$e->getCode() === 1049),
                'ran'        => $result['ran'],
                'total'      => count($files),
                'error'      => $e->getMessage(),
            ];
        }
    }
}

/**
 * Retrieve detailed migration status for display on the Admin Dashboard.
 *
 * @return array<int, array{name: string, description: string, status: string, batch: int|null, executed_at: string|null}>
 */
if (!function_exists('getMigrationStatus')) {
    function getMigrationStatus(): array
    {
        global $db_hostname, $db_username, $db_password, $db_name;

        $files = getMigrationFiles();
        $executed = [];

        try {
            $mysqli = @mysqli_connect((string)$db_hostname, (string)$db_username, (string)$db_password, (string)$db_name);
            if ($mysqli) {
                $res = @mysqli_query($mysqli, "SELECT `migration`, `batch`, `executed_at` FROM `migrations`");
                if ($res && !is_bool($res)) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        $executed[(string)$row['migration']] = $row;
                    }
                    mysqli_free_result($res);
                }
                mysqli_close($mysqli);
            }
        } catch (Throwable $e) {
            // Return file status with pending fallback
        }

        $list = [];
        foreach ($files as $file) {
            $name = pathinfo($file, PATHINFO_FILENAME);
            $def = @include $file;
            $desc = is_array($def) ? (string)($def['description'] ?? '') : '';
            $info = $executed[$name] ?? null;

            $list[] = [
                'name'        => $name,
                'description' => $desc,
                'status'      => $info ? 'Executed' : 'Pending',
                'batch'       => $info ? (int)$info['batch'] : null,
                'executed_at' => $info ? (string)$info['executed_at'] : null,
            ];
        }

        return $list;
    }
}

/**
 * Persist database settings, branding, and installation flag to app/config/config.php.
 */
if (!function_exists('saveConfigFile')) {
    function saveConfigFile(
        string $host,
        string $user,
        string $pass,
        string $db_name,
        bool $installed = true,
        ?string $new_company_name = null,
        ?string $new_company_logo = null
    ): bool {
        global $default_file, $app_url, $environment, $is_csrf, $company_name, $company_logo;

        $cfg_company_name = $new_company_name !== null ? $new_company_name : (string)($company_name ?? 'VIVAN 1.0');
        $cfg_company_logo = $new_company_logo !== null ? $new_company_logo : (string)($company_logo ?? '');
        $cfg_default_file = !empty($default_file) ? (string)$default_file : 'home.php';
        $cfg_app_url      = defined('APP_URL_CONFIGURED') ? (string)APP_URL_CONFIGURED : '';
        $cfg_environment  = !empty($environment) ? (string)$environment : 'production';
        $cfg_is_csrf      = isset($is_csrf) ? (bool)$is_csrf : true;

        $content = "<?php\n"
            . "/**\n"
            . " * VIVAN 1.0 - Open Source PHP CRUD Framework\n"
            . " * Main Configuration File\n"
            . " */\n\n"
            . "// Branding & Company Settings\n"
            . "global \$company_name, \$company_logo;\n"
            . "\$company_name = " . var_export($cfg_company_name, true) . ";\n"
            . "\$company_logo = " . var_export($cfg_company_logo, true) . ";\n\n"
            . "// Database Credentials\n"
            . "global \$db_hostname, \$db_username, \$db_password, \$db_name, \$is_installed;\n"
            . "\$db_hostname  = " . var_export($host, true) . ";\n"
            . "\$db_username  = " . var_export($user, true) . ";\n"
            . "\$db_password  = " . var_export($pass, true) . ";\n"
            . "\$db_name      = " . var_export($db_name, true) . ";\n"
            . "\$is_installed = " . var_export($installed, true) . ";\n\n"
            . "// Application Settings\n"
            . "global \$default_file, \$app_url, \$environment, \$is_csrf;\n"
            . "\$default_file = " . var_export($cfg_default_file, true) . "; // Default start & help page\n"
            . "\$app_url      = " . var_export($cfg_app_url, true) . "; // Leave blank to auto-detect\n\n"
            . "// Security & Environment\n"
            . "\$is_csrf     = " . var_export($cfg_is_csrf, true) . ";\n"
            . "\$environment = " . var_export($cfg_environment, true) . "; // Options: 'development' or 'production'\n";

        $root_dir = defined('ROOT_PATH') ? rtrim((string)ROOT_PATH, '/\\') : rtrim(dirname(__DIR__, 2), '/\\');
        $config_path = $root_dir . '/' . APP_FOLDER . '/' . CONFIG_FOLDER . '/config.php';
        $written = @file_put_contents($config_path, $content, LOCK_EX) !== false;

        if ($written) {
            $GLOBALS['db_hostname']  = $host;
            $GLOBALS['db_username']  = $user;
            $GLOBALS['db_password']  = $pass;
            $GLOBALS['db_name']      = $db_name;
            $GLOBALS['is_installed'] = $installed;
            $GLOBALS['company_name'] = $cfg_company_name;
            $GLOBALS['company_logo'] = $cfg_company_logo;

            clearstatcache(true, $config_path);

            if (function_exists('opcache_invalidate')) {
                $real_config_path = realpath($config_path);
                if ($real_config_path !== false) {
                    @opcache_invalidate($real_config_path, true);
                }
                @opcache_invalidate($config_path, true);
            }

            $lock_path = $root_dir . '/' . APP_FOLDER . '/' . CONFIG_FOLDER . '/installed.lock';
            if ($installed) {
                $lock_data = json_encode([
                    'framework'    => defined('FRAMEWORK_NAME') ? FRAMEWORK_NAME : 'VIVAN',
                    'version'      => defined('FRAMEWORK_VERSION') ? FRAMEWORK_VERSION : '1.0',
                    'company_name' => $cfg_company_name,
                    'database'     => $db_name,
                    'php_version'  => PHP_VERSION,
                    'installed_at' => date('Y-m-d H:i:s'),
                ], JSON_PRETTY_PRINT);
                @file_put_contents($lock_path, $lock_data, LOCK_EX);
                clearstatcache(true, $lock_path);
            } elseif (file_exists($lock_path)) {
                @unlink($lock_path);
            }
        }

        return $written;
    }
}
