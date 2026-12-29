<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
afterLogin();

$company_title    = function_exists('getCompanyName') ? getCompanyName() : 'Admin Panel';
$current_role     = (int)getSession('user_role_id', 'user');
$current_username = (string)(getSession('username', 'user') ?: 'Admin');
$current_route    = rtrim((string)($GLOBALS['page_filename'] ?? ''), '.php');
$custom_menus     = function_exists('getActiveCustomMenus') ? getActiveCustomMenus() : [];

if (!function_exists('sidebarActive')) {
    function sidebarActive(string $current_route, string $target_route): string
    {
        return ($current_route === $target_route)
            ? 'active bg-primary text-white shadow-sm'
            : 'text-dark hover-nav';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'Admin', ENT_QUOTES, 'UTF-8'); ?> | <?= htmlspecialchars($company_title, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="icon" href="<?= APP_URL; ?>favicon.ico" type="image/x-icon" />

    <link href="<?= APP_URL; ?>assets/css/font.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/bootstrap-icons.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/animate.min.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/toastr.min.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/dataTables.bootstrap5.min.css" rel="stylesheet" />

    <style>
        :root {
            --bg-color: #f4f7fa;
            --surface-color: #ffffff;
            --primary-accent: #0b67b1;
            --primary-gradient: linear-gradient(135deg, #0d6efd 0%, #0b67b1 100%);
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }
        body {
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            margin: 0;
        }
        .admin-shell {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 260px;
            background: #ffffff;
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .admin-main {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .admin-topbar {
            background: #ffffff;
            border-bottom: 1px solid var(--border-color);
            padding: 0.85rem 1.5rem;
        }
        .card-custom {
            background-color: var(--surface-color);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(11, 103, 177, 0.04);
        }
        .stat-icon { color: var(--primary-accent); }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.6rem 0.9rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .sidebar-link.hover-nav:hover {
            background-color: #eff6ff;
            color: #0b67b1 !important;
        }
        .btn-custom {
            background: var(--primary-gradient);
            color: #ffffff;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.22);
        }
        .btn-custom:hover, .btn-custom:focus {
            transform: translateY(-1px);
            color: #ffffff;
            box-shadow: 0 8px 16px rgba(13, 110, 253, 0.3);
        }
        .btn-outline-custom {
            background-color: #ffffff;
            color: var(--primary-accent);
            border: 1px solid #bfdbfe;
            transition: all 0.2s ease;
        }
        .btn-outline-custom:hover {
            background-color: #eff6ff;
            border-color: var(--primary-accent);
            color: var(--primary-accent);
        }
        @media (max-width: 991.98px) {
            .admin-sidebar.desktop-sidebar { display: none; }
        }
    </style>

    <script src="<?= APP_URL; ?>assets/js/jquery-3.6.0.min.js"></script>
    <script src="<?= APP_URL; ?>assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?= APP_URL; ?>assets/js/toastr.min.js"></script>
    <script src="<?= APP_URL; ?>assets/js/jquery.dataTables.min.js"></script>
    <script src="<?= APP_URL; ?>assets/js/dataTables.bootstrap5.min.js"></script>
</head>
<body>
    <?php
    $renderSidebarNav = function () use ($current_route, $current_role, $custom_menus) {
        ob_start();
        ?>
        <div class="p-3 border-bottom">
            <a href="<?= APP_URL; ?>dashboard" class="text-decoration-none d-block">
                <?php $logo_size = 'md'; include __DIR__ . '/logo.php'; ?>
            </a>
        </div>

        <div class="p-3 flex-grow-1 overflow-auto">
            <div class="text-uppercase text-muted fw-bold mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 0.6px;">Main Menu</div>
            <div class="d-flex flex-column gap-1 mb-4">
                <a href="<?= APP_URL; ?>dashboard" class="sidebar-link <?= sidebarActive($current_route, 'dashboard'); ?>">
                    <i class="bi bi-speedometer2"></i><span>Dashboard</span>
                </a>
                <a href="<?= APP_URL; ?>categories" class="sidebar-link <?= sidebarActive($current_route, 'categories'); ?>">
                    <i class="bi bi-tags"></i><span>Categories</span>
                </a>
                <a href="<?= APP_URL; ?>products" class="sidebar-link <?= sidebarActive($current_route, 'products'); ?>">
                    <i class="bi bi-box-seam"></i><span>Products</span>
                </a>
                <?php if ($current_role === 1): ?>
                <a href="<?= APP_URL; ?>users" class="sidebar-link <?= sidebarActive($current_route, 'users'); ?>">
                    <i class="bi bi-people"></i><span>Users</span>
                </a>
                <?php endif; ?>
                <a href="<?= APP_URL; ?>settings" class="sidebar-link <?= sidebarActive($current_route, 'settings'); ?>">
                    <i class="bi bi-gear"></i><span>Settings</span>
                </a>
            </div>

            <?php if (!empty($custom_menus)): ?>
                <div class="text-uppercase text-muted fw-bold mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 0.6px;">Custom Modules</div>
                <div class="d-flex flex-column gap-1 mb-3">
                    <?php foreach ($custom_menus as $cm): ?>
                        <?php
                        $cm_slug = (string)($cm['slug'] ?? '');
                        $cm_name = (string)($cm['menu_name'] ?? $cm_slug);
                        $cm_icon = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($cm['icon'] ?? 'bi-table')) ?: 'bi-table';
                        ?>
                        <a href="<?= APP_URL . htmlspecialchars($cm_slug, ENT_QUOTES, 'UTF-8'); ?>" class="sidebar-link <?= sidebarActive($current_route, $cm_slug); ?>">
                            <i class="bi <?= htmlspecialchars($cm_icon, ENT_QUOTES, 'UTF-8'); ?>"></i>
                            <span class="text-truncate"><?= htmlspecialchars($cm_name, ENT_QUOTES, 'UTF-8'); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Bottom Pinned Menu: Menu Builder + Help + Logout -->
        <div class="p-3 border-top bg-light">
            <div class="text-uppercase text-muted fw-bold mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 0.6px;">Builder &amp; Help</div>
            <div class="d-flex flex-column gap-1">
                <?php if ($current_role === 1): ?>
                <a href="<?= APP_URL; ?>menu-builder" class="sidebar-link <?= sidebarActive($current_route, 'menu-builder'); ?>">
                    <i class="bi bi-plus-square-dotted text-primary"></i>
                    <span class="flex-grow-1">Menu Builder</span>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.65rem;">No-Code</span>
                </a>
                <?php endif; ?>
                <a href="<?= APP_URL; ?>help" class="sidebar-link <?= sidebarActive($current_route, 'help'); ?>">
                    <i class="bi bi-question-circle"></i><span>Help</span>
                </a>
                <a href="<?= APP_URL; ?>logout" class="sidebar-link text-danger hover-nav mt-1">
                    <i class="bi bi-box-arrow-right"></i><span>Logout</span>
                </a>
            </div>
        </div>
        <?php
        return ob_get_clean();
    };
    $sidebar_html = $renderSidebarNav();
    ?>

    <div class="admin-shell">
        <aside class="admin-sidebar desktop-sidebar">
            <?= $sidebar_html; ?>
        </aside>

        <!-- Mobile Offcanvas Sidebar -->
        <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileAdminSidebar" style="width: 260px;">
            <div class="offcanvas-body p-0 d-flex flex-column h-100">
                <?= $sidebar_html; ?>
            </div>
        </div>

        <div class="admin-main">
            <header class="admin-topbar d-flex justify-content-between align-items-center mb-4 sticky-top">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm btn-outline-primary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileAdminSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h5 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($page_title ?? 'Dashboard', ENT_QUOTES, 'UTF-8'); ?></h5>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2">
                        <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($current_username, ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>
            </header>

            <?= getMsg(); ?>
            <main class="flex-grow-1 pb-4">
