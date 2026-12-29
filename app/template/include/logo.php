<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

$brand_name = function_exists('getCompanyName') ? getCompanyName() : 'VIVAN 1.0';
$brand_logo = function_exists('getCompanyLogoPath') ? getCompanyLogoPath() : '';
$logo_size  = $logo_size ?? 'md'; // 'sm', 'md', 'lg'
$img_max_h  = $logo_size === 'lg' ? '48px' : ($logo_size === 'sm' ? '30px' : '38px');
?>
<span class="d-inline-flex align-items-center gap-2 text-decoration-none">
    <?php if ($brand_logo !== ''): ?>
        <img src="<?= APP_URL . htmlspecialchars($brand_logo, ENT_QUOTES, 'UTF-8'); ?>"
             alt="<?= htmlspecialchars($brand_name, ENT_QUOTES, 'UTF-8'); ?>"
             class="rounded-2"
             style="max-height: <?= $img_max_h; ?>; max-width: 140px; width: auto; object-fit: contain;">
    <?php else: ?>
        <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm flex-shrink-0"
              style="width: <?= $img_max_h; ?>; height: <?= $img_max_h; ?>; background: var(--primary-gradient, linear-gradient(135deg, #0d6efd 0%, #0b67b1 100%));">
            <i class="bi bi-layers-fill"></i>
        </span>
    <?php endif; ?>
    <span class="fw-bold text-dark lh-sm" style="font-size: <?= $logo_size === 'lg' ? '1.25rem' : '1.05rem'; ?>;">
        <?= htmlspecialchars($brand_name, ENT_QUOTES, 'UTF-8'); ?>
    </span>
</span>
