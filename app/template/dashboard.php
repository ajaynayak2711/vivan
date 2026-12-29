<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
$page_title = "Dashboard";
include "include/header.php";

global $db_name;
$company_title    = function_exists('getCompanyName') ? getCompanyName() : 'Admin Panel';
$total_products   = countRec('products');
$total_categories = countRec('categories');
$total_custom     = countRec('custom_menus', 'is_active = 1');
$total_users      = countRec('users');
$migrations       = function_exists('getMigrationStatus') ? getMigrationStatus() : [];
$ran_count        = 0;
foreach ($migrations as $m) {
    if ($m['status'] === 'Executed') $ran_count++;
}

$recent_products = query(
    "SELECT p.id, p.name, p.sku, p.price, p.status, p.updated_at, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.categories_id
     WHERE p.deleted_at IS NULL
     ORDER BY p.id DESC
     LIMIT 5"
);
?>
<div class="container-fluid px-lg-4">
    <div class="card-custom p-4 mb-4 bg-white">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1">
                        VIVAN 1.0 &bull; Created &amp; Published by VN WEB SOLUTION
                    </span>
                    <span class="badge bg-light text-dark border rounded-pill px-3 py-1">
                        Database: <?= htmlspecialchars((string)$db_name, ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                    <span class="badge bg-light text-dark border rounded-pill px-3 py-1">
                        PHP <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>
                <h4 class="fw-bold mb-1"><?= htmlspecialchars($company_title, ENT_QUOTES, 'UTF-8'); ?> Admin Panel</h4>
                <p class="text-muted small mb-0">
                    Manage your categories, products, users, and custom modules from one place.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= APP_URL; ?>products" class="btn btn-outline-custom px-4 py-2 rounded-pill fw-semibold">
                    <i class="bi bi-box-seam me-1"></i>Products
                </a>
                <a href="<?= APP_URL; ?>help" class="btn btn-light border px-4 py-2 rounded-pill fw-semibold">
                    <i class="bi bi-question-circle me-1 text-primary"></i>Help
                </a>
            </div>
        </div>
    </div>

    <div class="row mb-4 g-3">
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-4 text-center h-100">
                <i class="bi bi-box-seam fs-1 stat-icon mb-2 d-block"></i>
                <div class="text-muted fw-bold text-uppercase small mb-1">Products</div>
                <div class="display-6 fw-bold text-dark"><?= $total_products; ?></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-4 text-center h-100">
                <i class="bi bi-tags fs-1 stat-icon mb-2 d-block"></i>
                <div class="text-muted fw-bold text-uppercase small mb-1">Categories</div>
                <div class="display-6 fw-bold text-dark"><?= $total_categories; ?></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-4 text-center h-100">
                <i class="bi bi-grid-1x2 fs-1 stat-icon mb-2 d-block"></i>
                <div class="text-muted fw-bold text-uppercase small mb-1">Custom Menus</div>
                <div class="display-6 fw-bold text-dark"><?= $total_custom; ?></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-custom p-4 text-center h-100">
                <i class="bi bi-database-check fs-1 stat-icon mb-2 d-block"></i>
                <div class="text-muted fw-bold text-uppercase small mb-1">Migrations (<?= $total_users; ?> Users)</div>
                <div class="display-6 fw-bold text-dark"><?= $ran_count; ?> / <?= count($migrations); ?></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-custom overflow-hidden h-100">
                <div class="bg-light border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 fw-bold"><i class="bi bi-box-seam text-primary me-2"></i>Recent Products</h6>
                    <a href="<?= APP_URL; ?>products" class="btn btn-sm btn-primary rounded-pill px-3">Manage CRUD</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted small">
                            <tr>
                                <th class="ps-4 border-0">Product</th>
                                <th class="border-0">Category</th>
                                <th class="border-0">Price</th>
                                <th class="border-0">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_products)): ?>
                                <?php foreach ($recent_products as $item): ?>
                                    <tr>
                                        <td class="ps-4 fw-medium">
                                            <?= htmlspecialchars((string)($item['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                                            <div class="small text-muted"><?= htmlspecialchars((string)($item['sku'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                                        </td>
                                        <td><?= htmlspecialchars((string)($item['category_name'] ?? 'Uncategorized'), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td>$<?= number_format((float)($item['price'] ?? 0), 2); ?></td>
                                        <td>
                                            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">
                                                <?= htmlspecialchars((string)($item['status'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted">No demo products found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-custom overflow-hidden h-100">
                <div class="bg-light border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 fw-bold"><i class="bi bi-database-up text-primary me-2"></i>Auto-Migration Status</h6>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">Auto on Start</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted small">
                            <tr>
                                <th class="ps-4 border-0">Migration</th>
                                <th class="border-0">Batch</th>
                                <th class="border-0">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($migrations)): ?>
                                <?php foreach ($migrations as $mig): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-semibold small text-dark"><?= htmlspecialchars($mig['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                                            <div class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($mig['description'], ENT_QUOTES, 'UTF-8'); ?></div>
                                        </td>
                                        <td class="small text-muted"><?= $mig['batch'] !== null ? '#' . (int)$mig['batch'] : '-'; ?></td>
                                        <td>
                                            <?php if ($mig['status'] === 'Executed'): ?>
                                                <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">Executed</span>
                                            <?php else: ?>
                                                <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">No migrations found in app/migrations/.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "include/footer.php"; ?>
