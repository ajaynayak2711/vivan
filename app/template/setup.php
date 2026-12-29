<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

global $db_name, $company_name;
$missing_db = !empty($GLOBALS['setup_missing_db']);
$php_ok = version_compare(PHP_VERSION, '8.4.0', '>=');
$mysqli_ok = extension_loaded('mysqli');
$config_writable = is_writable(APP_FOLDER . '/' . CONFIG_FOLDER . '/config.php')
    || is_writable(APP_FOLDER . '/' . CONFIG_FOLDER);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel Setup | VIVAN 1.0 - VN WEB SOLUTION</title>
    <link rel="icon" href="<?= APP_URL; ?>favicon.ico" type="image/x-icon" />

    <link href="<?= APP_URL; ?>assets/css/font.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/bootstrap-icons.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/animate.min.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/toastr.min.css" rel="stylesheet" />

    <style>
        :root {
            --bg-color: #f4f7fa;
            --primary-accent: #0b67b1;
            --primary-gradient: linear-gradient(135deg, #0d6efd 0%, #0b67b1 100%);
            --border-color: #e2e8f0;
        }
        body {
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-color);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem 0;
        }
        .setup-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-top: 4px solid #0b67b1;
            border-radius: 16px;
            box-shadow: 0 15px 35px -10px rgba(11, 103, 177, 0.14);
        }
        .btn-custom {
            background: var(--primary-gradient);
            color: #ffffff;
            border: none;
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 6px 14px rgba(13, 110, 253, 0.25);
            transition: all 0.2s ease;
        }
        .btn-custom:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(13, 110, 253, 0.35);
        }
        .form-control:focus {
            border-color: var(--primary-accent);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.18);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="setup-card p-4 p-md-5 animate__animated animate__fadeInUp">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-2 shadow-sm"
                             style="width: 52px; height: 52px; background: var(--primary-gradient);">
                            <i class="bi bi-layers-fill fs-3"></i>
                        </div>
                        <h3 class="fw-bold mb-1">Admin Panel Setup</h3>
                        <p class="text-muted small mb-3">
                            Enter your Admin Panel name, optional logo, and admin login details to set up your Admin Panel.
                        </p>

                        <div class="d-flex justify-content-center flex-wrap gap-2">
                            <span class="badge rounded-pill <?= $php_ok ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-warning-subtle text-warning border'; ?> px-3 py-2">
                                <i class="bi <?= $php_ok ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> me-1"></i>
                                PHP <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8'); ?> (8.4 &amp; 8.5 Ready)
                            </span>
                            <span class="badge rounded-pill <?= $mysqli_ok ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-danger-subtle text-danger border'; ?> px-3 py-2">
                                <i class="bi <?= $mysqli_ok ? 'bi-check-circle-fill' : 'bi-x-circle-fill'; ?> me-1"></i>
                                MySQLi Ready
                            </span>
                            <span class="badge rounded-pill <?= $config_writable ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-danger-subtle text-danger border'; ?> px-3 py-2">
                                <i class="bi <?= $config_writable ? 'bi-check-circle-fill' : 'bi-x-circle-fill'; ?> me-1"></i>
                                Config Writable
                            </span>
                        </div>
                    </div>

                    <?php if ($missing_db): ?>
                        <div class="alert alert-info border-info-subtle small mb-3" role="alert">
                            <i class="bi bi-info-circle-fill me-1"></i>
                            Please complete the Admin Panel setup below to continue.
                        </div>
                    <?php endif; ?>

                    <div id="setupAlert" class="alert alert-danger d-none small" role="alert"></div>

                    <?= formOpen(['id' => 'vivanSetupForm', 'action' => APP_URL . 'setup']); ?>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Company Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-building text-primary"></i></span>
                                <input type="text" name="company_name" class="form-control" value="" placeholder="Enter your company or Admin Panel name" required>
                            </div>
                            <div class="form-text small">Used as your Admin Panel name &amp; heading.</div>
                            <div class="text-danger small mt-1" id="err_company_name"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Company Logo <span class="text-muted fw-normal">(Optional)</span></label>
                            <input type="file" name="company_logo" id="companyLogoInput" class="form-control" accept=".png,.jpg,.jpeg,.webp,.svg">
                            <div class="form-text small">Used in the Admin Panel sidebar, login screen, and header.</div>
                            <div class="text-danger small mt-1" id="err_company_logo"></div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Admin Login ID <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-person text-primary"></i></span>
                                    <input type="text" name="admin_username" class="form-control" value="admin" placeholder="admin" required>
                                </div>
                                <div class="text-danger small mt-1" id="err_admin_username"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Admin Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock text-primary"></i></span>
                                    <input type="password" name="admin_password" class="form-control" value="admin123" placeholder="Enter password" required>
                                </div>
                                <div class="text-danger small mt-1" id="err_admin_password"></div>
                            </div>
                        </div>

                        <button type="submit" id="setupSubmitBtn" class="btn btn-custom w-100 py-3 fs-6">
                            <i class="bi bi-rocket-takeoff-fill me-2"></i>Set Up &amp; Open Admin Panel
                        </button>
                    <?= formClose(); ?>

                    <div class="text-center mt-4 pt-3 border-top small text-muted">
                        <strong>VIVAN 1.0</strong> &bull; Created &amp; Published by <strong>VN WEB SOLUTION</strong> (MIT License)
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= APP_URL; ?>assets/js/jquery-3.6.0.min.js"></script>
    <script src="<?= APP_URL; ?>assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?= APP_URL; ?>assets/js/toastr.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#vivanSetupForm').on('submit', function (e) {
                e.preventDefault();
                var form = $(this);
                $('#setupAlert').addClass('d-none').text('');
                $('.text-danger[id^="err_"]').text('');

                var btn = $('#setupSubmitBtn');
                var orig = btn.html();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Setting up Admin Panel...');

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: new FormData(this),
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function (res) {
                        if (res && res.status) {
                            if (typeof toastr !== 'undefined') {
                                toastr.success(res.message || 'Setup complete!');
                            }
                            window.location.replace(res.redirect || '<?= APP_URL; ?>dashboard');
                        } else {
                            btn.prop('disabled', false).html(orig);
                            if (res && res.errors) {
                                $.each(res.errors, function (k, v) {
                                    $('#err_' + k).text(v);
                                });
                            }
                            if (res && res.message) {
                                $('#setupAlert').removeClass('d-none').text(res.message);
                            }
                        }
                    },
                    error: function (xhr) {
                        btn.prop('disabled', false).html(orig);
                        var msg = (xhr && xhr.responseJSON && xhr.responseJSON.message)
                            ? xhr.responseJSON.message
                            : 'Setup request failed. Please ensure MySQL is running and try again.';
                        $('#setupAlert').removeClass('d-none').text(msg);
                    }
                });
            });
        });
    </script>
</body>
</html>
