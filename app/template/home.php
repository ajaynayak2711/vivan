<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

global $db_name;
$is_logged_in = function_exists('getLoginId') && (bool)getLoginId('user');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIVAN 1.0 | Created &amp; Published by VN WEB SOLUTION</title>
    <link rel="icon" href="<?= APP_URL; ?>favicon.ico" type="image/x-icon" />

    <link href="<?= APP_URL; ?>assets/css/font.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/bootstrap-icons.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/animate.min.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/toastr.min.css" rel="stylesheet" />

    <style>
        :root {
            --bg-color: #f4f7fa;
            --surface-color: #ffffff;
            --primary-accent: #0b67b1;
            --primary-gradient: linear-gradient(135deg, #0d6efd 0%, #0b67b1 100%);
            --text-main: #1e293b;
            --border-color: #e2e8f0;
        }
        body {
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
        }
        .navbar-public {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(11, 103, 177, 0.05);
        }
        .btn-custom {
            background: var(--primary-gradient);
            color: #ffffff;
            border: none;
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.25);
            transition: all 0.2s ease;
        }
        .btn-custom:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(13, 110, 253, 0.34);
        }
        .feature-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .feature-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px -8px rgba(11, 103, 177, 0.14);
        }
        .nav-pills .nav-link { color: #64748b; }
        .nav-pills .nav-link.active {
            background: var(--primary-gradient);
            color: #ffffff;
        }
    </style>

    <script src="<?= APP_URL; ?>assets/js/jquery-3.6.0.min.js"></script>
    <script src="<?= APP_URL; ?>assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?= APP_URL; ?>assets/js/toastr.min.js"></script>
</head>
<body>
    <?= getMsg(); ?>
    <nav class="navbar navbar-expand-lg navbar-public py-3 sticky-top">
        <div class="container">
            <a class="navbar-brand text-decoration-none" href="<?= APP_URL; ?>">
                <span class="d-inline-flex align-items-center gap-2 text-decoration-none">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm flex-shrink-0"
                          style="width: 38px; height: 38px; background: var(--primary-gradient, linear-gradient(135deg, #0d6efd 0%, #0b67b1 100%));">
                        <i class="bi bi-layers-fill"></i>
                    </span>
                    <span class="lh-sm">
                        <span class="fw-bold text-dark d-block" style="font-size: 1.05rem;">VIVAN 1.0</span>
                        <span class="text-muted d-block" style="font-size: 0.7rem;">VN WEB SOLUTION</span>
                    </span>
                </span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="publicNavbar">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 mt-3 mt-lg-0">
                    <a href="#framework-help" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold">
                        <i class="bi bi-question-circle me-1 text-primary"></i>Help Guide
                    </a>
                    <?php if ($is_logged_in): ?>
                        <a href="<?= APP_URL; ?>dashboard" class="btn btn-sm btn-custom rounded-pill px-4">
                            <i class="bi bi-speedometer2 me-1"></i>Admin Panel
                        </a>
                        <a href="<?= APP_URL; ?>logout" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </a>
                    <?php else: ?>
                        <a href="<?= APP_URL; ?>login" class="btn btn-sm btn-custom rounded-pill px-4">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Admin Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <header class="py-5">
        <div class="container py-2">
            <div class="row align-items-center g-4">
                <div class="col-lg-8 animate__animated animate__fadeInUp">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2">
                            <i class="bi bi-unlock-fill me-1"></i>VIVAN 1.0 &bull; Open Source (MIT)
                        </span>
                        <span class="badge bg-white text-dark border rounded-pill px-3 py-2">
                            <i class="bi bi-filetype-php text-primary me-1"></i>PHP 8.4 &amp; 8.5 Ready (Running <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8'); ?>)
                        </span>
                    </div>
                    <h1 class="display-5 fw-bold mb-3">
                        VIVAN 1.0<br>
                        <span class="text-primary">Created &amp; Published by VN WEB SOLUTION</span>
                    </h1>
                    <p class="lead text-muted mb-4" style="max-width: 680px;">
                        Create database tables, admin menus, and full Bootstrap 5 DataTables CRUD pages without writing code using the built-in <strong>Menu Builder</strong>, backed by automatic startup migrations.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <?php if ($is_logged_in): ?>
                            <a href="<?= APP_URL; ?>dashboard" class="btn btn-custom px-4 py-3">
                                <i class="bi bi-speedometer2 me-2"></i>Open Admin Dashboard
                            </a>
                        <?php else: ?>
                            <a href="<?= APP_URL; ?>login" class="btn btn-custom px-4 py-3">
                                <i class="bi bi-shield-lock-fill me-2"></i>Login to Admin Panel
                            </a>
                        <?php endif; ?>
                        <a href="#framework-help" class="btn btn-light border fw-semibold px-4 py-3 rounded-3">
                            <i class="bi bi-journal-code me-2 text-primary"></i>Read Help Guide
                        </a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card p-4 shadow-sm">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-check2-all text-primary me-2"></i>System Status</h6>
                        <ul class="list-unstyled small mb-3">
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Created By</span>
                                <span class="fw-bold text-dark">VN WEB SOLUTION</span>
                            </li>
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Software</span>
                                <span class="fw-bold text-primary">VIVAN 1.0</span>
                            </li>
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Database</span>
                                <span class="fw-bold text-dark"><?= htmlspecialchars((string)$db_name, ENT_QUOTES, 'UTF-8'); ?></span>
                            </li>
                            <li class="d-flex justify-content-between py-2">
                                <span class="text-muted">PHP Version</span>
                                <span class="fw-bold text-dark"><?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8'); ?></span>
                            </li>
                        </ul>
                        <a href="<?= APP_URL; ?><?= $is_logged_in ? 'dashboard' : 'login'; ?>" class="btn btn-sm btn-outline-primary w-100 rounded-pill fw-semibold">
                            <?= $is_logged_in ? 'Go to Dashboard' : 'Sign In to Admin Panel'; ?> &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <div class="feature-card p-4 h-100">
                        <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px;">
                            <i class="bi bi-magic fs-4"></i>
                        </div>
                        <h5 class="fw-bold">No-Code Menu Builder</h5>
                        <p class="text-muted small mb-0">Enter a menu name and fields—tables, sidebar links, and live CRUD pages are created automatically.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card p-4 h-100">
                        <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px;">
                            <i class="bi bi-database-check fs-4"></i>
                        </div>
                        <h5 class="fw-bold">Auto-Migration Engine</h5>
                        <p class="text-muted small mb-0">Automatically executes pending table migrations from <code>app/migrations/</code> whenever the app starts.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card p-4 h-100">
                        <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px;">
                            <i class="bi bi-grid-1x2-fill fs-4"></i>
                        </div>
                        <h5 class="fw-bold">Bootstrap 5 CRUD</h5>
                        <p class="text-muted small mb-0">Server-side DataTables search, sort, Add/View/Edit/Soft-Delete modals, CSRF protection &amp; PHP 8.4/8.5 support.</p>
                    </div>
                </div>
            </div>

            <div class="feature-card p-4 mt-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
                    <div>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 mb-2">
                            <i class="bi bi-shield-check me-1"></i>Security &amp; Protection Built-In
                        </span>
                        <h5 class="fw-bold mb-0 text-dark">Built-in Protections Used in VIVAN 1.0</h5>
                    </div>
                    <span class="text-muted small">Active by default across forms, routes, uploads &amp; database queries</span>
                </div>
                <div class="row g-3 small">
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1"><i class="bi bi-shield-lock text-primary me-1"></i>CSRF Protection</div>
                            <div class="text-muted">Every POST and AJAX request is guarded with cryptographic <code>random_bytes(32)</code> session tokens verified via <code>hash_equals()</code>.</div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1"><i class="bi bi-code-slash text-primary me-1"></i>XSS &amp; Output Escaping</div>
                            <div class="text-muted">Inputs are sanitized via <code>xssClean()</code> and template outputs are escaped with UTF-8 <code>htmlspecialchars(..., ENT_QUOTES)</code>.</div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1"><i class="bi bi-key text-primary me-1"></i>Password &amp; Session Security</div>
                            <div class="text-muted">Passwords use <code>password_hash()</code> / <code>password_verify()</code>, and logout clears session data, cookies, and server session state.</div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1"><i class="bi bi-person-check text-primary me-1"></i>Role-Based Access Control</div>
                            <div class="text-muted">Pages and AJAX endpoints enforce authentication and Admin/Staff/User role permissions via <code>afterLogin()</code> &amp; <code>requireAjaxAuth()</code>.</div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1"><i class="bi bi-database-lock text-primary me-1"></i>SQL &amp; Soft-Delete Safety</div>
                            <div class="text-muted"><code>utf8mb4</code> MySQLi escaping, integer ID casting, prepared migrations, audit columns, and <code>deleted_at</code> soft-delete protection.</div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-bold text-dark mb-1"><i class="bi bi-folder-lock text-primary me-1"></i>Upload, Folder &amp; Log Protection</div>
                            <div class="text-muted">Extension-allowlisted uploads with <code>403</code> folder guards, <code>app/.htaccess</code> deny rules, <code>APP_FOLDER</code> checks &amp; daily error logs.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <?php include __DIR__ . '/include/help_docs.php'; ?>

    <footer class="py-4 mt-4 bg-white border-top">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-muted small">
            <div>
                <strong class="text-dark">VIVAN 1.0</strong> &bull; Created &amp; Published by <strong class="text-dark">VN WEB SOLUTION</strong> (MIT Open Source)
            </div>
            <div>
                Supports PHP 8.4 &amp; PHP 8.5 &bull; <a href="<?= APP_URL; ?>login" class="text-primary text-decoration-none fw-semibold">Admin Panel</a>
            </div>
        </div>
    </footer>
</body>
</html>
