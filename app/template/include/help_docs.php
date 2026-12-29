<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
global $db_name;
?>
<section id="framework-help" class="py-4">
    <div class="container-fluid px-lg-4">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" style="border: 1px solid #e2e8f0 !important;">
            <div class="card-header bg-white border-bottom p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 mb-2">
                        <i class="bi bi-code-square me-1"></i>VIVAN 1.0 &bull; VN WEB SOLUTION Help &amp; Usage Guide
                    </span>
                    <h3 class="fw-bold mb-1 text-dark">How to Use VIVAN 1.0 (VN WEB SOLUTION)</h3>
                    <p class="text-muted small mb-0">
                        Created &amp; Published by <strong>VN WEB SOLUTION</strong>. Simple step-by-step guidance for non-IT users and full technical documentation for IT developers.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-primary px-3 py-2 rounded-pill fw-semibold help-jump-btn" data-tab="tab-nonit">
                        <i class="bi bi-person-heart me-1"></i>Non-IT User Guide
                    </button>
                    <button type="button" class="btn btn-outline-secondary px-3 py-2 rounded-pill fw-semibold help-jump-btn" data-tab="tab-overview">
                        <i class="bi bi-code-slash me-1"></i>IT / Developer Guide
                    </button>
                    <?php if (function_exists('getLoginId') && getLoginId('user')): ?>
                        <a href="<?= APP_URL; ?>dashboard" class="btn btn-custom px-4 py-2 rounded-pill">
                            <i class="bi bi-speedometer2 me-1"></i>Go to Dashboard
                        </a>
                    <?php else: ?>
                        <a href="<?= APP_URL; ?>login" class="btn btn-custom px-4 py-2 rounded-pill">
                            <i class="bi bi-shield-lock me-1"></i>Open Admin Panel
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-body p-4 bg-white">
                <ul class="nav nav-pills gap-2 mb-4 pb-3 border-bottom" id="vivanHelpTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill fw-semibold px-3" id="tab-nonit" data-bs-toggle="pill" data-bs-target="#pane-nonit" type="button" role="tab">
                            <i class="bi bi-person-check me-1"></i>1. Easy Guide (Non-IT)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill fw-semibold px-3" id="tab-nocode" data-bs-toggle="pill" data-bs-target="#pane-nocode" type="button" role="tab">
                            <i class="bi bi-magic me-1"></i>2. Menu Builder Guide
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill fw-semibold px-3" id="tab-overview" data-bs-toggle="pill" data-bs-target="#pane-overview" type="button" role="tab">
                            <i class="bi bi-diagram-3 me-1"></i>3. Structure &amp; Config (IT)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill fw-semibold px-3" id="tab-migrations" data-bs-toggle="pill" data-bs-target="#pane-migrations" type="button" role="tab">
                            <i class="bi bi-database-up me-1"></i>4. Auto-Migrations (IT)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill fw-semibold px-3" id="tab-crud" data-bs-toggle="pill" data-bs-target="#pane-crud" type="button" role="tab">
                            <i class="bi bi-table me-1"></i>5. Bootstrap CRUD Code (IT)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill fw-semibold px-3" id="tab-helpers" data-bs-toggle="pill" data-bs-target="#pane-helpers" type="button" role="tab">
                            <i class="bi bi-tools me-1"></i>6. DB &amp; Helpers (IT)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill fw-semibold px-3" id="tab-security" data-bs-toggle="pill" data-bs-target="#pane-security" type="button" role="tab">
                            <i class="bi bi-shield-check me-1"></i>7. Security &amp; Protections
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="vivanHelpTabContent">
                    <!-- TAB 1: EASY GUIDE FOR NON-IT USERS -->
                    <div class="tab-pane fade show active" id="pane-nonit" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-8">
                                <h5 class="fw-bold text-dark mb-2">Simple Guide for Everyday Users (No Technical Knowledge Needed)</h5>
                                <p class="text-muted small mb-3">
                                    You do not need any programming or database knowledge to use this Admin Panel. Follow these simple steps:
                                </p>
                                <div class="list-group list-group-flush border rounded-3">
                                    <div class="list-group-item py-3">
                                        <div class="fw-bold text-dark"><i class="bi bi-1-circle-fill text-primary me-2"></i>Log In to the Admin Panel</div>
                                        <div class="text-muted small">Click <strong>Open Admin Panel</strong>, enter your Username and Password, and click <strong>Login to Dashboard</strong>. You will see your summary numbers and recent items right away.</div>
                                    </div>
                                    <div class="list-group-item py-3">
                                        <div class="fw-bold text-dark"><i class="bi bi-2-circle-fill text-primary me-2"></i>Add, View, Edit, Search &amp; Delete Records</div>
                                        <div class="text-muted small">Open any menu on the left (such as <strong>Categories</strong>, <strong>Products</strong>, <strong>Users</strong>, or your custom pages). Use the top-right <strong>Add</strong> button to create a new entry, type in the <strong>Search</strong> box to filter instantly, click action buttons to <strong>View</strong>, <strong>Edit</strong>, or <strong>Delete</strong>, or flip switches to mark items Active/Inactive.</div>
                                    </div>
                                    <div class="list-group-item py-3">
                                        <div class="fw-bold text-dark"><i class="bi bi-3-circle-fill text-primary me-2"></i>Create New Pages Yourself (Without Coding)</div>
                                        <div class="text-muted small">Need a new section like <em>Customers</em>, <em>Employees</em>, or <em>Expenses</em>? Click <strong>Menu Builder</strong> in the bottom of the left menu or in the page footer, type the Menu Name, add the fields you want (Text, Number, Date, Email, Dropdown, File, etc.), and click <strong>Create Menu</strong>. Your new page appears in the left menu immediately.</div>
                                    </div>
                                    <div class="list-group-item py-3">
                                        <div class="fw-bold text-dark"><i class="bi bi-4-circle-fill text-primary me-2"></i>Update Admin Panel Name, Logo &amp; Password</div>
                                        <div class="text-muted small">Click <strong>Settings</strong> in the left menu to change your Admin Panel name, upload your logo, edit your profile email/name, or change your login password.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="p-4 rounded-4 bg-light border h-100">
                                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-lightbulb text-primary me-2"></i>Quick Tips</h6>
                                    <ul class="small text-muted ps-3 mb-3">
                                        <li class="mb-2"><strong>Zero Coding Required:</strong> Create new menus and add extra columns anytime from <strong>Menu Builder</strong>.</li>
                                        <li class="mb-2"><strong>Safe Actions:</strong> Deleting a record asks for confirmation first so you do not remove data by mistake.</li>
                                        <li class="mb-2"><strong>User Roles:</strong> Only <strong>Admin</strong> users can manage Users and Menu Builder; Staff see only their daily work menus.</li>
                                        <li class="mb-0"><strong>For IT Team:</strong> Developers can switch to tabs <strong>3–7</strong> for code templates, database helpers, auto-migrations, and security details.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: NO-CODE MENU BUILDER -->
                    <div class="tab-pane fade" id="pane-nocode" role="tabpanel">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-7">
                                <h5 class="fw-bold text-dark mb-2">Create Menus, MySQL Tables &amp; CRUD Pages Without Code</h5>
                                <p class="text-muted small mb-3">
                                    Inside the Admin Panel sidebar (bottom section) or footer, click <strong>Menu Builder</strong>. You do not need to write SQL or PHP manually:
                                </p>
                                <div class="list-group list-group-flush border rounded-3 mb-3">
                                    <div class="list-group-item py-3">
                                        <div class="fw-bold text-dark">1. Enter Menu Name &amp; Icon</div>
                                        <div class="text-muted small">Type any module name (for example <code>Employees</code> or <code>Invoices</code>). A clean URL slug and MySQL table name are generated automatically.</div>
                                    </div>
                                    <div class="list-group-item py-3">
                                        <div class="fw-bold text-dark">2. Add Your Fields</div>
                                        <div class="text-muted small">Add fields with types like <code>Text</code>, <code>Number</code>, <code>Decimal</code>, <code>Email</code>, <code>Date</code>, <code>Textarea</code>, <code>Dropdown</code>, <code>Toggle Switch</code>, or <code>File Upload</code>, and mark required or table-visible columns.</div>
                                    </div>
                                    <div class="list-group-item py-3">
                                        <div class="fw-bold text-dark">3. Automatic Table, Migration &amp; Direct Link</div>
                                        <div class="text-muted small">Clicking <strong>Create Menu</strong> automatically creates the SQL table, saves a migration in <code>app/migrations/</code>, adds the menu to the sidebar, and gives you the direct URL (e.g. <code><?= APP_URL; ?>employees</code>).</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <div class="p-4 rounded-4 bg-light border">
                                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-stars text-primary me-2"></i>What Gets Generated Automatically</h6>
                                    <ul class="small text-muted mb-3 ps-3">
                                        <li class="mb-2">MySQL table with <code>id</code> + your custom columns + audit columns (<code>created_at</code>, <code>updated_at</code>, <code>deleted_at</code>).</li>
                                        <li class="mb-2">Portable PHP migration file in <code>app/migrations/</code>.</li>
                                        <li class="mb-2">Sidebar navigation item under <strong>Custom Modules</strong>.</li>
                                        <li class="mb-2">Server-side DataTables page with Search, Add, View, Edit, Status Toggle, and Soft Delete modals.</li>
                                        <li>Ability to add extra columns anytime via <strong>+ Add Column</strong>.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: ARCHITECTURE & CONFIG -->
                    <div class="tab-pane fade" id="pane-overview" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-folder2-open text-primary me-2"></i>Folder Structure</h5>
                                <pre class="bg-dark text-light p-3 rounded-3 small mb-0" style="line-height: 1.6;"><code>framework/ (VIVAN 1.0 Root)
├── index.php                  # Front controller, error logger &amp; boot
├── .htaccess                  # Clean URL rewriting
├── LICENSE                    # MIT Open Source License
├── assets/                    # Local Bootstrap 5, DataTables, Toastr, Icons
└── app/
    ├── config/
    │   ├── config.php         # Admin Panel branding, DB &amp; app settings
    │   ├── migration.php      # Auto-migration runner on startup
    │   ├── settings.php       # Router, dynamic menu resolver &amp; CSRF guard
    │   ├── url.php            # Optional custom route aliases
    │   └── function/          # database.php, session.php, validation.php,
    │                          # default.php, custom_menu.php &amp; boostrap_curd.php
    ├── migrations/            # Auto-executed PHP table migrations
    ├── template/              # Page views (auto-routed by filename)
    │   └── include/           # Blue sidebar header, footer, logo &amp; help docs
    ├── request/ajax/          # POST &amp; AJAX endpoints matching templates
    └── logs/                  # Daily production error logs</code></pre>
                            </div>
                            <div class="col-lg-6">
                                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-gear-wide-connected text-primary me-2"></i>Configuration &amp; Runtime</h5>
                                <div class="list-group list-group-flush border rounded-3 mb-3">
                                    <div class="list-group-item py-3">
                                        <div class="fw-bold text-dark">Admin Panel Branding</div>
                                        <div class="text-muted small">Update your Admin Panel name and logo anytime in <strong>Settings</strong>; they appear across Login, Sidebar, and the Dashboard heading.</div>
                                    </div>
                                    <div class="list-group-item py-3">
                                        <div class="fw-bold text-dark">Database Safety</div>
                                        <div class="text-muted small">If the configured MySQL database is unavailable, the application does not create it automatically—it asks you for confirmation first.</div>
                                    </div>
                                    <div class="list-group-item py-3">
                                        <div class="fw-bold text-dark">Auto-Migrations on Startup</div>
                                        <div class="text-muted small">Once connected, pending scripts in <code>app/migrations/</code> run automatically when the application starts.</div>
                                    </div>
                                </div>
                                <div class="alert alert-primary border-0 bg-primary-subtle text-dark small mb-0">
                                    <i class="bi bi-check-circle-fill text-primary me-1"></i>
                                    <strong>Active Config:</strong> Database <code><?= htmlspecialchars((string)($db_name ?? 'framework'), ENT_QUOTES, 'UTF-8'); ?></code> &bull;
                                    PHP <code><?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8'); ?></code> (Supports 8.4 &amp; 8.5)
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 3: AUTO-MIGRATIONS -->
                    <div class="tab-pane fade" id="pane-migrations" role="tabpanel">
                        <h5 class="fw-bold text-dark mb-2">Automatic Table Migrations on Startup</h5>
                        <p class="text-muted small mb-3">
                            Every time the application starts, <code>app/config/migration.php</code> scans <code>app/migrations/*.php</code> in alphabetical order and compares against the <code>migrations</code> table. Any pending migration runs automatically.
                        </p>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-light text-dark border">Example: app/migrations/005_create_tasks_table.php</span>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill copy-code-btn" data-target="code-migration">
                                <i class="bi bi-clipboard me-1"></i>Copy Code
                            </button>
                        </div>
                        <pre id="code-migration" class="bg-dark text-light p-3 rounded-3 small"><code>&lt;?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

return [
    'name'        =&gt; '005_create_tasks_table',
    'description' =&gt; 'Creates the tasks table for project tracking.',
    'up' =&gt; function (mysqli $db): bool {
        $sql = "CREATE TABLE IF NOT EXISTS `tasks` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `title` VARCHAR(150) NOT NULL,
            `priority` VARCHAR(30) NOT NULL DEFAULT 'Normal',
            `is_completed` TINYINT(1) NOT NULL DEFAULT 0,
            `created_by` INT NULL DEFAULT NULL,
            `updated_by` INT NULL DEFAULT NULL,
            `created_at` DATETIME NULL DEFAULT NULL,
            `updated_at` DATETIME NULL DEFAULT NULL,
            `deleted_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        return (bool) mysqli_query($db, $sql);
    },
];</code></pre>
                    </div>

                    <!-- TAB 4: BOOTSTRAP CRUD GUIDE -->
                    <div class="tab-pane fade" id="pane-crud" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h5 class="fw-bold text-dark mb-0">Manual Bootstrap 5 CRUD Page Example</h5>
                                <small class="text-muted">For custom joins or advanced logic beyond the No-Code Menu Builder.</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill copy-code-btn" data-target="code-crud">
                                <i class="bi bi-clipboard me-1"></i>Copy CRUD Template
                            </button>
                        </div>
                        <pre id="code-crud" class="bg-dark text-light p-3 rounded-3 small"><code>&lt;?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
$page_title = "Tasks";
include "include/header.php";

$crud_data = [
    "heading" =&gt; [
        "title"   =&gt; "Tasks",
        "add_btn" =&gt; "Add New Task"
    ],
    "tables" =&gt; "tasks",
    "form_column" =&gt; [
        "title" =&gt; ["type" =&gt; "text", "label" =&gt; "Task Title", "validation" =&gt; "required|min:3", "col" =&gt; "6"],
        "priority" =&gt; ["type" =&gt; "select", "label" =&gt; "Priority", "options" =&gt; ["Low" =&gt; "Low", "Normal" =&gt; "Normal", "High" =&gt; "High"], "validation" =&gt; "required", "col" =&gt; "6"],
    ],
    "show_column_table" =&gt; [
        "Title"     =&gt; "title",
        "Priority"  =&gt; "priority",
        "Completed" =&gt; "is_completed",
        "Updated"   =&gt; "updated_at"
    ],
    "status_toggle" =&gt; ["is_completed" =&gt; "tasks"],
    "format_date"   =&gt; ["updated_at" =&gt; "d M Y"],
    "action"        =&gt; ["view" =&gt; true, "edit" =&gt; true, "delete" =&gt; true]
];

createBootstrapCrud($crud_data);
?&gt;
&lt;div class="container-fluid px-lg-4"&gt;
    &lt;?= getBootstrapTable(); ?&gt;
    &lt;?= getBootstrapModal(); ?&gt;
&lt;/div&gt;
&lt;?= getBootstrapScript(); ?&gt;
&lt;?php include "include/footer.php"; ?&gt;</code></pre>
                    </div>

                    <!-- TAB 5: HELPERS & ROUTING -->
                    <div class="tab-pane fade" id="pane-helpers" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h6 class="fw-bold text-dark"><i class="bi bi-hdd-stack text-primary me-1"></i>Database Helpers (<code>database.php</code>)</h6>
                                <pre class="bg-dark text-light p-3 rounded-3 small"><code>$rows  = select('products', "status = 'In Stock'");
$item  = selectById('products', 5);
$id    = insert('products', ['name' =&gt; 'Starter Kit', 'price' =&gt; 0]);
updateById('products', ['price' =&gt; 19.99], $id);
softDeleteById('products', $id);
$total = countRec('products', "is_featured = 1");
$list  = query("SELECT * FROM products WHERE deleted_at IS NULL LIMIT 10");</code></pre>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold text-dark"><i class="bi bi-signpost-split text-primary me-1"></i>Routing, Validation &amp; Security</h6>
                                <pre class="bg-dark text-light p-3 rounded-3 small"><code>// Auto-route: app/template/my_page.php -&gt; <?= APP_URL; ?>my_page
// AJAX route: app/request/ajax/my_page.php -&gt; requireAjaxAuth();

echo formOpen(['id' =&gt; 'myForm']); // Auto CSRF hidden field
validationSet('email', 'Email', 'required|email|unique:users.email');
$errors = getErrors();
$clean  = xssClean($_POST['name'] ?? '');
setMsg('Saved successfully!', 0);</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 6: SECURITY & PROTECTIONS -->
                    <div class="tab-pane fade" id="pane-security" role="tabpanel">
                        <div class="mb-3">
                            <h5 class="fw-bold text-dark mb-1">Built-In Security &amp; Protection Features</h5>
                            <p class="text-muted small mb-0">
                                VIVAN 1.0 (Created &amp; Published by <strong>VN WEB SOLUTION</strong>) includes multiple layers of protection enabled across forms, routes, sessions, uploads, and database operations:
                            </p>
                        </div>
                        <div class="row g-3 small">
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 border bg-light h-100">
                                    <div class="fw-bold text-dark mb-1"><i class="bi bi-shield-lock text-primary me-1"></i>1. CSRF Protection</div>
                                    <div class="text-muted"><code>$is_csrf = true</code> automatically inserts a <code>random_bytes(32)</code> token inside <code>formOpen()</code> and verifies every POST &amp; AJAX request using timing-safe <code>hash_equals()</code> in <code>app/config/settings.php</code>.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 border bg-light h-100">
                                    <div class="fw-bold text-dark mb-1"><i class="bi bi-code-slash text-primary me-1"></i>2. XSS Protection &amp; Output Escaping</div>
                                    <div class="text-muted">User input can be cleaned with <code>xssClean()</code> (stripping scripts, event handlers, iframes &amp; <code>javascript:</code> URIs), and views encode output with <code>htmlspecialchars(..., ENT_QUOTES, 'UTF-8')</code>.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 border bg-light h-100">
                                    <div class="fw-bold text-dark mb-1"><i class="bi bi-person-badge text-primary me-1"></i>3. Session Auth &amp; Role-Based Access (RBAC)</div>
                                    <div class="text-muted"><code>afterLogin()</code>, <code>requireAjaxAuth()</code>, and <code>getPagePermissions()</code> enforce login and Admin/Staff/User role rules on pages and AJAX endpoints, while <code>logout()</code> clears session data and cookies.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 border bg-light h-100">
                                    <div class="fw-bold text-dark mb-1"><i class="bi bi-key text-primary me-1"></i>4. Strong Password Hashing &amp; Validation</div>
                                    <div class="text-muted">Passwords are stored with <code>password_hash(..., PASSWORD_DEFAULT)</code> and checked via <code>password_verify()</code>. Server-side rules (<code>required</code>, <code>email</code>, <code>unique</code>, <code>password_strong</code>, etc.) run via <code>validationSet()</code>.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 border bg-light h-100">
                                    <div class="fw-bold text-dark mb-1"><i class="bi bi-database-lock text-primary me-1"></i>5. SQL Safeguards &amp; Soft Deletes</div>
                                    <div class="text-muted">Database helpers use <code>utf8mb4</code>, integer ID casting, <code>mysqli_real_escape_string()</code>, prepared migrations, audit tracking (<code>created_by</code>/<code>updated_by</code>), and <code>deleted_at</code> soft-delete protection.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 border bg-light h-100">
                                    <div class="fw-bold text-dark mb-1"><i class="bi bi-folder-lock text-primary me-1"></i>6. Upload, Direct-Access &amp; Production Error Protection</div>
                                    <div class="text-muted"><code>handleCustomFileUpload()</code> validates extensions, sanitizes filenames, and places <code>403</code> <code>index.html</code> guards; <code>app/.htaccess</code> and <code>APP_FOLDER</code> checks block direct access; production errors log privately to <code>app/logs/</code>.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.help-jump-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var tabId = btn.getAttribute('data-tab');
            var tabEl = tabId ? document.getElementById(tabId) : null;
            if (tabEl && window.bootstrap && window.bootstrap.Tab) {
                window.bootstrap.Tab.getOrCreateInstance(tabEl).show();
                tabEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    });

    document.querySelectorAll('.copy-code-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-target');
            var el = document.getElementById(targetId);
            if (!el) return;
            var text = el.innerText;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function () {
                    if (window.toastr) toastr.success('Code snippet copied to clipboard!');
                });
            }
        });
    });
});
</script>
