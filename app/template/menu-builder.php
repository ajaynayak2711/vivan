<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
$page_title = "Menu Builder";
include "include/header.php";

$existing_menus = select('custom_menus', '', '*', false);
foreach ($existing_menus as $idx => $em) {
    $existing_menus[$idx]['fields'] = getCustomMenuFields((int)$em['id']);
}
?>
<div class="container-fluid px-lg-4">
    <div id="builderSuccessBanner" class="alert alert-success border-0 shadow-sm rounded-3 d-none mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h6 class="fw-bold mb-1"><i class="bi bi-check-circle-fill me-2"></i>Menu, SQL Table &amp; Live CRUD Page Created!</h6>
                <div class="small">Your new module is ready at: <a id="createdMenuLink" href="#" class="fw-bold text-decoration-underline"></a></div>
            </div>
            <div class="d-flex gap-2">
                <button type="button" id="copyCreatedLinkBtn" class="btn btn-sm btn-light border fw-semibold">
                    <i class="bi bi-clipboard me-1"></i>Copy Link
                </button>
                <a id="openCreatedMenuBtn" href="#" class="btn btn-sm btn-primary fw-semibold">
                    Open Page &rarr;
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Create New Menu & Table Form -->
        <div class="col-xl-7">
            <div class="card-custom p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark"><i class="bi bi-magic text-primary me-2"></i>No-Code Menu &amp; Table Builder</h5>
                        <p class="text-muted small mb-0">Enter a menu name and add your fields. VIVAN 1.0 automatically creates the MySQL table, auto-migration, sidebar menu, and live Bootstrap CRUD page.</p>
                    </div>
                </div>

                <?= formOpen(['id' => 'menuBuilderForm', 'action' => APP_URL . 'menu-builder']); ?>
                    <input type="hidden" name="action" value="create_menu">

                    <div class="row g-3 mb-4">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-dark">Menu Name <span class="text-danger">*</span></label>
                            <input type="text" name="menu_name" id="menuNameInput" class="form-control" placeholder="e.g. Employees, Invoices, Tasks" required>
                            <div class="text-danger small mt-1" id="err_menu_name"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark">URL Slug / Table</label>
                            <input type="text" name="slug" id="menuSlugInput" class="form-control bg-light" placeholder="auto-generated">
                            <div class="text-danger small mt-1" id="err_slug"></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark">Icon</label>
                            <select name="icon" class="form-select">
                                <option value="bi-table">Table</option>
                                <option value="bi-people">People</option>
                                <option value="bi-briefcase">Briefcase</option>
                                <option value="bi-receipt">Receipt</option>
                                <option value="bi-journal-text">Journal</option>
                                <option value="bi-folder2-open">Folder</option>
                                <option value="bi-cart">Cart</option>
                                <option value="bi-check2-square">Checklist</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0 text-dark">Table Fields</h6>
                        <button type="button" id="addFieldRowBtn" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                            <i class="bi bi-plus-lg me-1"></i>Add Field
                        </button>
                    </div>

                    <div id="fieldsContainer" class="d-flex flex-column gap-2 mb-4"></div>
                    <div class="text-danger small mb-3" id="err_fields"></div>

                    <button type="submit" id="createMenuBtn" class="btn btn-custom w-100 py-2">
                        <i class="bi bi-database-add me-2"></i>Create Menu, Table &amp; Generate Link
                    </button>
                <?= formClose(); ?>
            </div>
        </div>

        <!-- Existing Dynamic Menus List -->
        <div class="col-xl-5">
            <div class="card-custom p-4 h-100">
                <h5 class="fw-bold mb-1 text-dark"><i class="bi bi-list-ul text-primary me-2"></i>Created Menus &amp; Links</h5>
                <p class="text-muted small mb-3">Click any link to open the live Bootstrap CRUD page, or add extra columns anytime.</p>

                <?php if (!empty($existing_menus)): ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($existing_menus as $menu): ?>
                            <?php
                            $slug = (string)$menu['slug'];
                            $link = APP_URL . $slug;
                            $fields = $menu['fields'] ?? [];
                            ?>
                            <div class="p-3 rounded-3 border bg-light">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <div class="fw-bold text-dark">
                                            <i class="bi <?= htmlspecialchars((string)$menu['icon'], ENT_QUOTES, 'UTF-8'); ?> text-primary me-1"></i>
                                            <?= htmlspecialchars((string)$menu['menu_name'], ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                        <div class="small text-muted">
                                            Table: <code><?= htmlspecialchars((string)$menu['table_name'], ENT_QUOTES, 'UTF-8'); ?></code>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                                            Open &rarr;
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-circle delete-menu-btn" data-id="<?= (int)$menu['id']; ?>" title="Delete Menu">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="input-group input-group-sm mb-2">
                                    <input type="text" class="form-control bg-white" value="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                    <button type="button" class="btn btn-outline-secondary copy-url-btn" data-url="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8'); ?>">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>

                                <div class="d-flex flex-wrap gap-1 align-items-center">
                                    <?php foreach ($fields as $fl): ?>
                                        <span class="badge bg-white text-dark border small fw-normal">
                                            <?= htmlspecialchars((string)$fl['field_label'], ENT_QUOTES, 'UTF-8'); ?>
                                            <span class="text-muted">(<?= htmlspecialchars((string)$fl['field_type'], ENT_QUOTES, 'UTF-8'); ?>)</span>
                                        </span>
                                    <?php endforeach; ?>
                                    <button type="button"
                                            class="btn btn-link btn-sm text-primary text-decoration-none p-0 ms-1 add-col-modal-btn"
                                            data-menu-id="<?= (int)$menu['id']; ?>"
                                            data-menu-name="<?= htmlspecialchars((string)$menu['menu_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                            data-bs-toggle="modal"
                                            data-bs-target="#addFieldModal">
                                        + Add Column
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted border rounded-3 bg-light">
                        <i class="bi bi-table fs-1 text-primary d-block mb-2 opacity-50"></i>
                        <div class="fw-semibold">No custom menus created yet</div>
                        <div class="small">Use the form on the left to build your first table and CRUD page without writing code.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add Column Modal -->
<div class="modal fade" id="addFieldModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <?= formOpen(['id' => 'addColumnForm', 'action' => APP_URL . 'menu-builder']); ?>
                <input type="hidden" name="action" value="add_field">
                <input type="hidden" name="menu_id" id="addFieldMenuId" value="">
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h6 class="modal-title fw-bold mb-0"><i class="bi bi-plus-circle me-2"></i>Add Column to <span id="addFieldMenuTitle"></span></h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Field Label <span class="text-danger">*</span></label>
                        <input type="text" name="field_label" class="form-control" placeholder="e.g. Phone Number" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Field Type</label>
                        <select name="field_type" id="modalFieldType" class="form-select">
                            <option value="text">Text</option>
                            <option value="number">Number (Integer)</option>
                            <option value="decimal">Decimal / Price</option>
                            <option value="email">Email</option>
                            <option value="date">Date</option>
                            <option value="textarea">Long Text (Textarea)</option>
                            <option value="select">Dropdown (Select)</option>
                            <option value="toggle">Yes/No Switch (Toggle)</option>
                            <option value="file">File Upload</option>
                        </select>
                    </div>
                    <div class="mb-3 d-none" id="modalOptionsGroup">
                        <label class="form-label small fw-bold">Dropdown Options (comma separated)</label>
                        <input type="text" name="options_text" class="form-control" placeholder="e.g. Pending, Approved, Rejected">
                    </div>
                    <div class="d-flex gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_required" value="1" id="modalReqCheck">
                            <label class="form-check-label small" for="modalReqCheck">Required</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="show_in_table" value="1" id="modalShowCheck" checked>
                            <label class="form-check-label small" for="modalShowCheck">Show in Table</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold px-4">Add Column</button>
                </div>
            <?= formClose(); ?>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    var fieldIndex = 0;

    function createFieldRow(defaultLabel, defaultType, defaultReq) {
        var idx = fieldIndex++;
        var html = '<div class="p-3 rounded-3 border bg-light field-row" data-idx="' + idx + '">' +
            '<div class="row g-2 align-items-end">' +
                '<div class="col-md-4">' +
                    '<label class="form-label small fw-semibold mb-1">Field Name</label>' +
                    '<input type="text" name="fields[' + idx + '][label]" class="form-control form-control-sm" value="' + (defaultLabel || '') + '" placeholder="e.g. Full Name" required>' +
                '</div>' +
                '<div class="col-md-3">' +
                    '<label class="form-label small fw-semibold mb-1">Type</label>' +
                    '<select name="fields[' + idx + '][type]" class="form-select form-select-sm field-type-select">' +
                        '<option value="text"' + (defaultType === 'text' ? ' selected' : '') + '>Text</option>' +
                        '<option value="number"' + (defaultType === 'number' ? ' selected' : '') + '>Number</option>' +
                        '<option value="decimal"' + (defaultType === 'decimal' ? ' selected' : '') + '>Decimal / Price</option>' +
                        '<option value="email"' + (defaultType === 'email' ? ' selected' : '') + '>Email</option>' +
                        '<option value="date"' + (defaultType === 'date' ? ' selected' : '') + '>Date</option>' +
                        '<option value="textarea"' + (defaultType === 'textarea' ? ' selected' : '') + '>Textarea</option>' +
                        '<option value="select"' + (defaultType === 'select' ? ' selected' : '') + '>Dropdown</option>' +
                        '<option value="toggle"' + (defaultType === 'toggle' ? ' selected' : '') + '>Toggle Switch</option>' +
                        '<option value="file"' + (defaultType === 'file' ? ' selected' : '') + '>File Upload</option>' +
                    '</select>' +
                '</div>' +
                '<div class="col-md-4 d-flex align-items-center gap-3 pb-1">' +
                    '<div class="form-check mb-0">' +
                        '<input class="form-check-input" type="checkbox" name="fields[' + idx + '][required]" value="1" ' + (defaultReq ? 'checked' : '') + '>' +
                        '<label class="form-check-label small">Required</label>' +
                    '</div>' +
                    '<div class="form-check mb-0">' +
                        '<input class="form-check-input" type="checkbox" name="fields[' + idx + '][show_in_table]" value="1" checked>' +
                        '<label class="form-check-label small">Show</label>' +
                    '</div>' +
                '</div>' +
                '<div class="col-md-1 text-end">' +
                    '<button type="button" class="btn btn-sm btn-outline-danger remove-field-btn" title="Remove"><i class="bi bi-x-lg"></i></button>' +
                '</div>' +
                '<div class="col-12 options-wrap d-none mt-2">' +
                    '<input type="text" name="fields[' + idx + '][options]" class="form-control form-control-sm" placeholder="Dropdown options separated by commas (e.g. Pending, Active, Closed)">' +
                '</div>' +
            '</div>' +
        '</div>';
        $('#fieldsContainer').append(html);
    }

    // Seed 2 starter rows so users see how easy it is
    createFieldRow('Title', 'text', true);
    createFieldRow('Status', 'toggle', false);

    $('#addFieldRowBtn').on('click', function () {
        createFieldRow('', 'text', false);
    });

    $('#fieldsContainer').on('click', '.remove-field-btn', function () {
        if ($('#fieldsContainer .field-row').length <= 1) {
            toastr.warning('At least one field is required.');
            return;
        }
        $(this).closest('.field-row').remove();
    });

    $('#fieldsContainer').on('change', '.field-type-select', function () {
        var wrap = $(this).closest('.field-row').find('.options-wrap');
        if ($(this).val() === 'select') wrap.removeClass('d-none');
        else wrap.addClass('d-none');
    });

    $('#modalFieldType').on('change', function () {
        if ($(this).val() === 'select') $('#modalOptionsGroup').removeClass('d-none');
        else $('#modalOptionsGroup').addClass('d-none');
    });

    var slugManuallyEdited = false;
    $('#menuSlugInput').on('input', function () { slugManuallyEdited = $(this).val().trim() !== ''; });
    $('#menuNameInput').on('input', function () {
        if (!slugManuallyEdited) {
            var s = $(this).val().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
            $('#menuSlugInput').val(s);
        }
    });

    $('#menuBuilderForm').on('submit', function (e) {
        e.preventDefault();
        $('.text-danger[id^="err_"]').text('');
        var btn = $('#createMenuBtn');
        var orig = btn.html();
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Creating Table &amp; Menu...');

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                btn.prop('disabled', false).html(orig);
                if (res.status) {
                    toastr.success(res.message);
                    $('#createdMenuLink').attr('href', res.link).text(res.link);
                    $('#openCreatedMenuBtn').attr('href', res.link);
                    $('#copyCreatedLinkBtn').attr('data-url', res.link);
                    $('#builderSuccessBanner').removeClass('d-none');
                    setTimeout(function () { window.location.reload(); }, 1800);
                } else {
                    if (res.errors) {
                        $.each(res.errors, function (k, v) { $('#err_' + k).text(v); });
                    }
                    if (res.message) toastr.error(res.message);
                }
            },
            error: function () {
                btn.prop('disabled', false).html(orig);
                toastr.error('Failed to create menu. Please try again.');
            }
        });
    });

    $('.add-col-modal-btn').on('click', function () {
        $('#addFieldMenuId').val($(this).data('menu-id'));
        $('#addFieldMenuTitle').text($(this).data('menu-name'));
    });

    $('#addColumnForm').on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                if (res.status) {
                    toastr.success(res.message);
                    window.location.reload();
                } else {
                    toastr.error(res.message || 'Could not add column.');
                }
            },
            error: function () { toastr.error('Server error adding column.'); }
        });
    });

    $('.delete-menu-btn').on('click', function () {
        if (!confirm('Remove this menu from the sidebar?')) return;
        var id = $(this).data('id');
        var csrf = $('#menuBuilderForm input[name="csrf_token"]').val();
        $.ajax({
            url: '<?= APP_URL; ?>menu-builder',
            type: 'POST',
            data: { action: 'delete_menu', id: id, csrf_token: csrf },
            dataType: 'json',
            success: function (res) {
                if (res.status) {
                    toastr.warning(res.message);
                    window.location.reload();
                } else {
                    toastr.error(res.message || 'Could not remove menu.');
                }
            }
        });
    });

    $(document).on('click', '.copy-url-btn, #copyCreatedLinkBtn', function () {
        var url = $(this).attr('data-url');
        if (url && navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(function () {
                toastr.success('Link copied: ' + url);
            });
        }
    });
});
</script>
<?php include "include/footer.php"; ?>
