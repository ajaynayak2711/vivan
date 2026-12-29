<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

beforeLogin();
$company_title = function_exists('getCompanyName') ? getCompanyName() : 'Admin Panel';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?= htmlspecialchars($company_title, ENT_QUOTES, 'UTF-8'); ?></title>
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
        .login-card {
            background-color: var(--surface-color);
            border: 1px solid var(--border-color);
            border-top: 4px solid var(--primary-accent);
            border-radius: 16px;
            box-shadow: 0 15px 35px -5px rgba(11, 103, 177, 0.12);
        }
        .btn-custom {
            background: var(--primary-gradient);
            color: #ffffff;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            transition: all 0.2s ease;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.25);
        }
        .btn-custom:hover {
            transform: translateY(-1px);
            color: #ffffff;
            box-shadow: 0 8px 16px rgba(13, 110, 253, 0.35);
        }
        .form-control:focus {
            border-color: var(--primary-accent);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.18);
        }
        .input-group-text {
            background-color: #f8fafc;
            border-color: #dee2e6;
        }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100 justify-content-center p-3">
    <div class="login-card animate__animated animate__fadeInUp p-4 p-md-5" style="width: 100%; max-width: 440px;">
        <div class="text-center mb-4">
            <a class="text-decoration-none d-inline-block" href="<?= APP_URL; ?>">
                <?php $logo_size = 'lg'; include __DIR__ . '/include/logo.php'; ?>
            </a>
            <p class="text-muted small mt-2 fw-medium mb-0">Sign In to Admin Panel</p>
        </div>

        <?= getMsg(); ?>

        <?= formOpen(['id' => 'ajaxLoginForm']); ?>
            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">Login ID (Username)</label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text border-end-0"><i class="bi bi-person text-primary"></i></span>
                    <input type="text" name="username" class="form-control border-start-0 ps-0" placeholder="Enter username" autocomplete="username">
                </div>
                <div class="text-danger small mt-1" id="err_username" style="font-weight: 500;"></div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-dark">Password</label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text border-end-0"><i class="bi bi-lock text-primary"></i></span>
                    <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="••••••••" autocomplete="current-password">
                </div>
                <div class="text-danger small mt-1" id="err_password" style="font-weight: 500;"></div>
            </div>

            <button type="submit" id="loginBtn" class="btn btn-custom w-100 py-2">
                <i class="bi bi-shield-lock-fill me-2"></i>Login to Dashboard
            </button>
        <?= formClose(); ?>

        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top small">
            <a href="<?= APP_URL; ?>" class="text-decoration-none text-primary fw-semibold">
                <i class="bi bi-book me-1"></i>Start &amp; Help Guide
            </a>
            <span class="text-muted">VIVAN 1.0 &bull; VN WEB SOLUTION</span>
        </div>
    </div>

    <script src="<?= APP_URL; ?>assets/js/jquery-3.6.0.min.js"></script>
    <script src="<?= APP_URL; ?>assets/js/toastr.min.js"></script>
    <script>
        $(document).ready(function () {
            <?php if (!empty($_GET['logged_out'])): ?>
            toastr.info('You have been logged out safely.');
            <?php endif; ?>

            $('#ajaxLoginForm').on('submit', function (e) {
                e.preventDefault();
                var form = $(this);
                $('.text-danger').text('');
                var btn = $('#loginBtn');
                var originalText = btn.html();
                btn.html('<i class="spinner-border spinner-border-sm me-2"></i>Authenticating...').prop('disabled', true);

                $.ajax({
                    url: window.location.href,
                    type: 'POST',
                    data: form.serialize(),
                    dataType: 'json',
                    success: function (response) {
                        btn.html(originalText).prop('disabled', false);
                        if (response.status === 'success') {
                            window.location.href = '<?= APP_URL; ?>dashboard';
                        } else if (response.errors) {
                            $.each(response.errors, function (field, message) {
                                $('#err_' + field).text(message);
                            });
                        } else if (response.message) {
                            toastr.error(response.message);
                        }
                    },
                    error: function () {
                        btn.html(originalText).prop('disabled', false);
                        toastr.error('A server error occurred. Please check your database settings.');
                    }
                });
            });
        });
    </script>
</body>
</html>
