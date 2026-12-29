<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
$footer_role = function_exists('getSession') ? (int)getSession('user_role_id', 'user') : 0;
?>
            </main>
            <footer class="py-3 px-4 bg-white border-top mt-auto d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-muted small">
                <div>
                    <strong class="text-dark">VIVAN 1.0</strong> &bull; Created &amp; Published by <strong class="text-dark">VN WEB SOLUTION</strong>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span><i class="bi bi-filetype-php text-primary me-1"></i>PHP <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php if ($footer_role === 1): ?>
                        <a href="<?= APP_URL; ?>menu-builder" class="text-primary text-decoration-none fw-semibold">Menu Builder</a>
                    <?php endif; ?>
                    <a href="<?= APP_URL; ?>help" class="text-primary text-decoration-none fw-semibold">Help</a>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
