<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | VIVAN 1.0 - VN WEB SOLUTION</title>
    <link href="<?= APP_URL; ?>assets/css/font.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/bootstrap-icons.css" rel="stylesheet" />
</head>
<body class="bg-light d-flex align-items-center justify-content-center p-3" style="min-height: 100vh; font-family: 'Poppins', system-ui, sans-serif;">
    <div class="text-center p-5 bg-white shadow-lg rounded-4 border-0" style="max-width: 500px;">
        <i class="bi bi-search text-primary" style="font-size: 4.5rem;"></i>
        <h1 class="display-1 fw-bold text-dark mt-2">404</h1>
        <h3 class="text-secondary mb-3">Page Not Found</h3>
        <p class="text-muted mb-4">The page you requested does not exist.</p>
        <a href="<?= APP_URL ?>" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm fw-bold">
            <i class="bi bi-house-door me-2"></i>Back to Home
        </a>
    </div>
</body>
</html>
