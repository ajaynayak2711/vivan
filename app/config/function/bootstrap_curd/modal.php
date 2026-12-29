<?php
global $bootstrap_crud_data, $page_filename;

$modal_id = rtrim($page_filename, '.php') . "_modal_id";
$form_id = rtrim($page_filename, '.php') . "_form_id";
$delete_modal_id = rtrim($page_filename, '.php') . "_delete_modal_id";
$delete_form_id = rtrim($page_filename, '.php') . "_delete_form_id";

$title_add = ($bootstrap_crud_data["heading"]["modal_form_heading_add"] ?? "Add") . " " . ($bootstrap_crud_data["heading"]["title"] ?? "");
$btn_add = $bootstrap_crud_data["heading"]["add_btn"] ?? "Save";
$form_columns = $bootstrap_crud_data['form_column'] ?? [];
?>

<div class="modal fade" id="<?= $modal_id ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable"> 
        
        <div class="modal-content border-0 shadow-lg rounded-4 animate__animated animate__zoomIn animate__faster">
            <?= formOpen(['id' => $form_id, 'class' => 'd-flex flex-column m-0 w-100', 'style' => 'max-height: 100%; overflow: hidden;']) ?>
            
            <div class="modal-header border-bottom-0 pb-3" style="background: var(--primary-gradient, linear-gradient(135deg, #0d6efd 0%, #0b67b1 100%)); color: white; border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                <h5 class="modal-title fw-bold fs-5" id="<?= $modal_id ?>Label">
                    <i class="bi bi-pencil-square me-2 opacity-75"></i><?= htmlspecialchars($title_add, ENT_QUOTES, 'UTF-8') ?>
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-4 bg-light flex-grow-1" style="overflow-y: auto; overflow-x: hidden;">
                <input type="hidden" name="add_bootstrap_crud_data" value='<?= htmlspecialchars(json_encode($bootstrap_crud_data), ENT_QUOTES, 'UTF-8') ?>'>
                <input type="hidden" name="id" value="">
                
                <div class="row g-3">
                <?php
                foreach ($form_columns as $column => $dt) {
                    $field_name_array = explode(".", $column);
                    $field_name = $field_name_array[1] ?? $field_name_array[0];
                    $type = $dt['type'] ?? 'text';
                    $label = $dt['label'] ?? ucfirst(str_replace('_', ' ', $field_name));
                    
                    $is_required = (preg_match('/\brequired\b/', (string)($dt['validation'] ?? ''))) ? '<span class="text-danger fw-bold ms-1 required-star">*</span>' : '';
                    $col_size = $dt['col'] ?? '12';
                    
                    $show_if_attr = '';
                    $conditional_class = '';
                    if (isset($dt['show_if'])) {
                        $conditional_class = ' conditional-field';
                        $show_if_attr = ' data-show-field="' . htmlspecialchars((string)($dt['show_if']['field'] ?? ''), ENT_QUOTES, 'UTF-8') . '" data-show-value="' . htmlspecialchars((string)($dt['show_if']['value'] ?? ''), ENT_QUOTES, 'UTF-8') . '" style="display:none;"';
                    }
                    ?>
                    
                    <div class="col-md-<?= $col_size ?><?= $conditional_class ?>" <?= $show_if_attr ?>>
                        <div class="form-group bg-white p-3 rounded-3 shadow-sm border border-light h-100">
                            
                            <label class="form-label fw-bold text-muted mb-2 small text-uppercase" style="letter-spacing: 0.5px;">
                                <?= $label ?> <?= $is_required ?>
                            </label>
                            
                            <div class="input-container">
                                <?php if ($type == 'select'): ?>
                                    <select name="<?= $field_name ?>" class="form-select border-secondary-subtle shadow-none">
                                        <option value="">Select <?= strip_tags($label) ?></option>
                                        <?php
                                        if (isset($dt['table'])) {
                                            $val_col = $dt['option_val'] ?? 'id';
                                            $label_col = $dt['option_label'] ?? 'name';
                                            $option_cond = $dt['option_condition'] ?? ''; 
                                            $db_options = select($dt['table'], $option_cond, "$val_col, $label_col");
                                            if (!empty($db_options)) {
                                                foreach ($db_options as $opt) {
                                                    $opt_val = htmlspecialchars((string)($opt[$val_col] ?? ''), ENT_QUOTES, 'UTF-8');
                                                    $opt_label = htmlspecialchars((string)($opt[$label_col] ?? ''), ENT_QUOTES, 'UTF-8');
                                                    echo '<option value="' . $opt_val . '">' . $opt_label . '</option>';
                                                }
                                            }
                                        } elseif (isset($dt['options']) && is_array($dt['options'])) {
                                            foreach ($dt['options'] as $val => $text) {
                                                if ($val === '') continue;
                                                echo '<option value="' . htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8') . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                <?php elseif ($type == 'textarea'): ?>
                                    <textarea name="<?= $field_name ?>" class="form-control border-secondary-subtle shadow-none" rows="<?= $dt['rows'] ?? 3 ?>"></textarea>
                                <?php elseif ($type == 'file'): ?>
                                    <input type="file" name="<?= $field_name ?>" class="form-control border-secondary-subtle shadow-none" accept="<?= htmlspecialchars((string)($dt['accept'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                <?php else:
                                    $extra_attrs = '';
                                    if (isset($dt['step'])) $extra_attrs .= ' step="' . htmlspecialchars((string)$dt['step'], ENT_QUOTES, 'UTF-8') . '"';
                                    if (isset($dt['min'])) $extra_attrs .= ' min="' . htmlspecialchars((string)$dt['min'], ENT_QUOTES, 'UTF-8') . '"';
                                    if (isset($dt['max'])) $extra_attrs .= ' max="' . htmlspecialchars((string)$dt['max'], ENT_QUOTES, 'UTF-8') . '"';
                                    $placeholder = $dt['placeholder'] ?? ('Enter ' . strip_tags($label));
                                ?>
                                    <input type="<?= htmlspecialchars((string)$type, ENT_QUOTES, 'UTF-8') ?>" name="<?= $field_name ?>" class="form-control border-secondary-subtle shadow-none" placeholder="<?= htmlspecialchars((string)$placeholder, ENT_QUOTES, 'UTF-8') ?>"<?= $extra_attrs ?>>
                                <?php endif; ?>
                            </div>
                            
                            <div class="view-mode-text d-none text-dark fs-6 fw-medium pb-2" style="word-break: break-word;"></div>
                            
                            <?php if (isset($dt['help_text'])): ?>
                                <div class="help-text-container text-muted small mt-2 opacity-75 fst-italic lh-sm">
                                    <i class="bi bi-info-circle me-1"></i><?= htmlspecialchars((string)$dt['help_text'], ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            <?php endif; ?>

                            <div class="text-danger small mt-2 error fw-medium" id="error_<?= $field_name ?>" style="min-height: 18px;"></div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            
            <div class="modal-footer border-top-0 pt-0 bg-light rounded-bottom-4" style="padding: 1rem 1.5rem;">
                <button type="button" class="btn btn-light border fw-semibold text-secondary px-4 rounded-pill shadow-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-custom text-white fw-bold px-5 rounded-pill">
                    <i class="bi bi-check2-circle me-2"></i><span><?= htmlspecialchars((string)$btn_add, ENT_QUOTES, 'UTF-8') ?></span>
                </button>
            </div>
            
            <?= formClose() ?>
        </div>
        
    </div>
</div>

<div class="modal fade" id="<?= $delete_modal_id ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4 animate__animated animate__headShake">
            
            <div class="modal-header border-bottom-0 pb-0 justify-content-center pt-4">
                <div class="bg-danger-subtle rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 70px; height: 70px;">
                    <i class="bi bi-exclamation-triangle text-danger fs-1"></i>
                </div>
            </div>

            <div class="modal-body text-center px-4 pt-3 pb-4">
                <h4 class="fw-bold text-dark mb-2">Delete Record?</h4>
                <p class="text-muted small mb-0">Are you sure you want to remove this item? This action is irreversible.</p>
            </div>

            <div class="modal-footer border-top-0 d-flex flex-column gap-2 p-4 pt-0">
                <?= formOpen(['id' => $delete_form_id, 'class' => 'w-100']) ?>
                    <input type="hidden" name="add_bootstrap_crud_data" value='<?= htmlspecialchars(json_encode($bootstrap_crud_data), ENT_QUOTES, 'UTF-8') ?>'>
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="action" value="delete"> 
                    
                    <button type="submit" class="btn btn-danger w-100 fw-bold rounded-pill py-2 shadow-sm">
                        <i class="bi bi-trash3 me-2"></i>Yes, Delete it
                    </button>
                <?= formClose() ?>
                
                <button type="button" class="btn btn-light border w-100 fw-semibold text-secondary rounded-pill py-2" data-bs-dismiss="modal">
                    No, Keep it
                </button>
            </div>
            
        </div>
    </div>
</div>