<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>500 - Server Error | VIVAN 1.0 - VN WEB SOLUTION</title>
    <link href="<?= APP_URL; ?>assets/css/font.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?= APP_URL; ?>assets/css/bootstrap-icons.css" rel="stylesheet" />
</head>
<body class="bg-light d-flex align-items-center justify-content-center p-3" style="min-height: 100vh; font-family: 'Poppins', system-ui, sans-serif;">
    <div class="text-center p-5 bg-white shadow-lg rounded-4 border-0 border-top border-danger border-5" style="max-width: 500px;">
        <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 4.5rem;"></i>
        <h1 class="display-1 fw-bold text-dark mt-2">500</h1>
        <h3 class="text-secondary mb-3">System Error</h3>
        <p class="text-muted mb-4">Something went wrong on our end. Details have been logged to <code>app/logs/</code>.</p>
        <a href="<?= APP_URL ?>" class="btn btn-outline-danger rounded-pill px-4 py-2 shadow-sm fw-bold">
            <i class="bi bi-arrow-clockwise me-2"></i>Try Again
        </a>
    </div>
</body>
</html>
