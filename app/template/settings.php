<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
$page_title = "Settings";
include "include/header.php";

global $db_hostname, $db_name, $is_csrf;
$user_id      = getLoginId('user');
$current_user = selectById('users', $user_id, '*', true);
$cur_company  = function_exists('getCompanyName') ? getCompanyName() : 'VIVAN 1.0';
$cur_logo     = function_exists('getCompanyLogoPath') ? getCompanyLogoPath() : '';
?>
<div class="container" style="max-width: 760px;">
    <div class="card-custom p-4 p-md-5 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1" style="color: var(--text-main);">Settings &amp; Branding</h4>
                <p class="text-muted small mb-0">Update your company name, logo, administrator profile, and password.</p>
            </div>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2">
                VIVAN 1.0 &bull; VN WEB SOLUTION
            </span>
        </div>

        <?= formOpen(['id' => 'ajaxSettingsForm']); ?>
            <div class="p-3 rounded-3 mb-4 bg-light border">
                <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-building text-primary me-2"></i>Company Branding</h6>
                <div class="row g-3 align-items-center">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Company Name</label>
                        <input type="text" name="company_name" class="form-control" value="<?= htmlspecialchars($cur_company, ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="form-text small">Displayed as the Admin Panel name &amp; heading.</div>
                        <div class="text-danger small mt-1 fw-medium" id="err_company_name"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Company Logo (Optional)</label>
                        <input type="file" name="company_logo" class="form-control" accept=".png,.jpg,.jpeg,.webp,.svg">
                        <div class="text-danger small mt-1 fw-medium" id="err_company_logo"></div>
                    </div>
                    <?php if ($cur_logo !== ''): ?>
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-2 small text-muted">
                                <span>Current Logo:</span>
                                <img src="<?= APP_URL . htmlspecialchars($cur_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="Current Logo" class="border rounded bg-white p-1" style="max-height: 36px;">
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-dark">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-person-badge text-primary"></i></span>
                        <input type="text" name="name" class="form-control border-start-0 ps-0" value="<?= htmlspecialchars((string)($current_user['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="text-danger small mt-1 fw-medium" id="err_name"></div>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-dark">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-primary"></i></span>
                        <input type="text" name="username" class="form-control border-start-0 ps-0" value="<?= htmlspecialchars((string)($current_user['username'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="text-danger small mt-1 fw-medium" id="err_username"></div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-primary"></i></span>
                    <input type="email" name="email" class="form-control border-start-0 ps-0" value="<?= htmlspecialchars((string)($current_user['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="text-danger small mt-1 fw-medium" id="err_email"></div>
            </div>

            <hr class="my-4" style="border-color: var(--border-color);">

            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">Current Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-shield-lock text-primary"></i></span>
                    <input type="password" name="old_password" class="form-control border-start-0 ps-0" placeholder="Required to save changes">
                </div>
                <div class="text-danger small mt-1 fw-medium" id="err_old_password"></div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-dark">New Password (Optional)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-key text-primary"></i></span>
                    <input type="password" name="new_password" class="form-control border-start-0 ps-0" placeholder="Leave blank to keep current password">
                </div>
                <div class="text-danger small mt-1 fw-medium" id="err_new_password"></div>
            </div>

            <button type="submit" id="saveBtn" class="btn btn-custom w-100 py-2 rounded-3">
                <i class="bi bi-check2-circle me-2"></i>Save Changes
            </button>
        <?= formClose(); ?>
    </div>

    <div class="card-custom p-4 small text-muted">
        <h6 class="fw-bold text-dark mb-2"><i class="bi bi-info-circle text-primary me-2"></i>System Information</h6>
        <div class="row g-2">
            <div class="col-sm-6"><strong>Software:</strong> VIVAN 1.0 (MIT Open Source)</div>
            <div class="col-sm-6"><strong>Created &amp; Published by:</strong> VN WEB SOLUTION</div>
            <div class="col-sm-6"><strong>Database:</strong> <?= htmlspecialchars((string)$db_name, ENT_QUOTES, 'UTF-8'); ?> (<?= htmlspecialchars((string)$db_hostname, ENT_QUOTES, 'UTF-8'); ?>)</div>
            <div class="col-sm-6"><strong>PHP Version:</strong> <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="col-sm-6"><strong>CSRF Protection:</strong> <?= !empty($is_csrf) ? '<span class="text-success fw-semibold">Enabled</span>' : '<span class="text-warning fw-semibold">Disabled</span>'; ?></div>
            <div class="col-sm-6"><strong>Built-in Protections:</strong> XSS Filtering, Password Hashing, RBAC, Upload &amp; Folder Guards</div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#ajaxSettingsForm').on('submit', function (e) {
            e.preventDefault();
            $('.text-danger').text('');
            var btn = $('#saveBtn');
            var originalText = btn.html();
            btn.html('<i class="spinner-border spinner-border-sm me-2"></i>Saving...').prop('disabled', true);

            $.ajax({
                url: '<?= APP_URL; ?>settings',
                type: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (res) {
                    btn.html(originalText).prop('disabled', false);
                    if (res.status === 'success') {
                        toastr.success(res.message);
                        $('input[type="password"]').val('');
                        if (res.reload) {
                            setTimeout(function () { window.location.reload(); }, 900);
                        }
                    } else {
                        if (res.errors) {
                            $.each(res.errors, function (k, v) { $('#err_' + k).text(v); });
                        }
                        if (res.message) toastr.error(res.message);
                    }
                },
                error: function () {
                    btn.html(originalText).prop('disabled', false);
                    toastr.error('Server error occurred.');
                }
            });
        });
    });
</script>
<?php include "include/footer.php"; ?>
