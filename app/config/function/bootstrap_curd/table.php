<?php
global $bootstrap_crud_data, $page_filename;

$table_id = rtrim($page_filename, '.php') . "_table_id";
$modal_id = rtrim($page_filename, '.php') . "_modal_id";
$title = $bootstrap_crud_data["heading"]["title"] ?? "Manage Records";
$add_btn_text = $bootstrap_crud_data["heading"]["add_btn"] ?? "Add New";

// Check if the Add button is enabled (Defaults to true)
$show_add = $bootstrap_crud_data['action']['add'] ?? true;
$show_columns = $bootstrap_crud_data['show_column_table'] ?? [];
?>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark d-flex align-items-center">
            <i class="bi bi-table me-2 opacity-75" style="color: var(--primary-accent, #0b67b1);"></i> <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>
        </h5>
        
        <?php if ($show_add): ?>
            <?php $add_btn_url = $bootstrap_crud_data["heading"]["add_btn_url"] ?? ""; ?>
            
            <?php if (!empty($add_btn_url)): ?>
                <a href="<?= htmlspecialchars($add_btn_url, ENT_QUOTES, 'UTF-8') ?>" class="btn text-white fw-semibold rounded-pill px-4 shadow-sm" style="background: linear-gradient(135deg, var(--primary, #0b67b1), #1a78c2); transition: all 0.3s ease;">
                    <i class="bi bi-plus-lg me-1"></i> <?= htmlspecialchars($add_btn_text, ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php else: ?>
                <button class="btn btn-custom text-white fw-semibold rounded-pill px-4" 
                        data-bs-toggle="modal" 
                        data-bs-target="#<?= $modal_id ?>" 
                        data-action="add">
                    <i class="bi bi-plus-lg me-1"></i> <?= htmlspecialchars($add_btn_text, ENT_QUOTES, 'UTF-8') ?>
                </button>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <div class="card-body px-4 pb-4 pt-0">
        <div class="table-responsive">
            <table id="<?= $table_id ?>" class="table table-hover align-middle border-top mb-0" style="width:100%">
                <thead class="table-light text-secondary small fw-bold text-uppercase" style="letter-spacing: 0.5px;">
                    <tr>
                        <?php
                        foreach ($show_columns as $column_label => $db_column) {
                            echo '<th class="border-0 py-3">' . htmlspecialchars((string)$column_label, ENT_QUOTES, 'UTF-8') . '</th>';
                        }
                        ?>
                        
                        <?php if (($bootstrap_crud_data['action']['view'] ?? false) || ($bootstrap_crud_data['action']['edit'] ?? true) || ($bootstrap_crud_data['action']['delete'] ?? true)): ?>
                        <th class="border-0 py-3 text-center" width="200px">Actions</th>
                        <?php endif; ?>
                        
                    </tr>
                </thead>
                <tbody class="border-top-0"></tbody>
            </table>
        </div>
    </div>
</div>

<style>
    table.dataTable.no-footer { border-bottom: none !important; }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: var(--primary-gradient, linear-gradient(135deg, #0d6efd 0%, #0b67b1 100%)) !important;
        color: white !important;
        border: none !important;
        border-radius: 50px !important;
        box-shadow: 0 4px 6px -1px rgba(13, 110, 253, 0.25) !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 50px !important;
        border: none !important;
    }
    .dataTables_wrapper .dataTables_filter input {
        border-radius: 50px;
        padding: 5px 15px;
        border: 1px solid #dee2e6;
        box-shadow: none;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: var(--primary-accent, #0b67b1);
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.2);
    }
@media (max-width: 768px) {
    .dataTables_wrapper .row { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 10px; }
    .dataTables_wrapper .dataTables_filter { float: none; text-align: center; }
    .dataTables_wrapper .dataTables_paginate { float: none; text-align: center; margin-top: 15px; }
}
</style>