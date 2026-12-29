<?php
global $bootstrap_crud_data, $app_url, $page_filename;

$i = 0; $main_table_alias = "";
if (isset($bootstrap_crud_data['tables']) && is_array($bootstrap_crud_data['tables'])) {
    foreach($bootstrap_crud_data['tables'] as $alias => $table){
        if($i == 0) $main_table_alias = $alias;
        $i++;
    }
} else {
    $main_table_alias = $bootstrap_crud_data['tables'] ?? '';
}

$title_add = ($bootstrap_crud_data["heading"]["modal_form_heading_add"] ?? "Add") . " " . ($bootstrap_crud_data["heading"]["title"] ?? "");
$title_update = ($bootstrap_crud_data["heading"]["modal_form_heading_update"] ?? "Update") . " " . ($bootstrap_crud_data["heading"]["title"] ?? "");
$btn_add = $bootstrap_crud_data["heading"]["add_btn"] ?? "Save";
$btn_update = $bootstrap_crud_data["heading"]["update_btn"] ?? "Update";

$form_columns = $bootstrap_crud_data['form_column'] ?? [];
$show_columns = $bootstrap_crud_data['show_column_table'] ?? [];

$js_validation = [];
foreach ($form_columns as $col => $dt) {
    $field_name = explode(".", $col)[1] ?? explode(".", $col)[0];
    if (isset($dt['validation']) && preg_match('/required/', (string)$dt['validation'])) {
        $js_validation[$field_name] = [
            'label' => $dt['label'] ?? ucfirst(str_replace('_', ' ', $field_name)),
            'type'  => $dt['type'] ?? 'text'
        ];
    }
}
?>
<script>
    $(document).ready(function() {
		
        function handleConditionals() {
            var form = $('#<?= rtrim($page_filename, ".php") . "_form_id"; ?>');
            form.find('.conditional-field').each(function() {
                var fieldName = $(this).data('show-field');
                var reqValue = $(this).data('show-value');
                var actualValue = form.find('[name="' + fieldName + '"]').val();
                
                if (actualValue == reqValue) {
                    $(this).slideDown(200);
                } else {
                    $(this).slideUp(200);
                    $(this).find('input, select, textarea').val('');
                    $(this).find('.error').text('');
                }
            });
        }
        
        $('#<?= rtrim($page_filename, ".php") . "_form_id"; ?>').on('change', 'select, input', function() {
            handleConditionals();
        });

		// --- 1. INITIALIZE DATATABLE ---
        var data_table = $('#<?= rtrim($page_filename, '.php') . "_table_id"; ?>').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "<?= $app_url.rtrim($page_filename, '.php').'/datatable'; ?>",
                "type": "POST",
                "data": function(d) {
                    var crudForm = $('#<?= rtrim($page_filename, ".php") . "_form_id"; ?>');
                    d.add_bootstrap_crud_data = crudForm.find('input[name="add_bootstrap_crud_data"]').val();
                    d.csrf_token = crudForm.find('input[name="csrf_token"]').val();
                }
            },
            "columns": [
                <?php foreach($show_columns as $column){
                    if (preg_match('/^(.*?)\s+AS\s+([a-zA-Z0-9_]+)$/i', trim((string)$column), $matches)) {
                        $col_name = trim($matches[2]);
                    } else {
                        $col_arr = explode(".", (string)$column);
                        $col_name = $col_arr[1] ?? $col_arr[0];
                        if(isset($col_arr[1]) && $main_table_alias != $col_arr[0]) $col_name .= "_".$col_arr[0];
                    }
                    echo '{ "data": "'.$col_name.'" },';
                } ?>
                
                <?php if (($bootstrap_crud_data['action']['view'] ?? false) || ($bootstrap_crud_data['action']['edit'] ?? true) || ($bootstrap_crud_data['action']['delete'] ?? true)): ?>
                { "data": "action_buttons", "orderable": false, "className": "text-center" }
                <?php endif; ?>
            ],
            
            "initComplete": function() {
                var api = this.api();
                var typingTimer;                
                var doneTypingInterval = 800;   

                $('.dataTables_filter input')
                    .off('.DT')
                    .on('keyup', function(e) {
                        var searchValue = this.value;
                        clearTimeout(typingTimer);
                        typingTimer = setTimeout(function() {
                            api.search(searchValue).draw();
                        }, doneTypingInterval);
                    })
                    .on('keydown', function () {
                        clearTimeout(typingTimer);
                    });
            }
        });

        // --- 2. ADD / EDIT / VIEW MODAL OPEN ---
        $('#<?= rtrim($page_filename, ".php") . "_modal_id"; ?>').on('show.bs.modal', function (e) {
            var form = $('#<?= rtrim($page_filename, ".php") . "_form_id"; ?>');
            form[0].reset();
            $(".error").html(""); 
            $('.current-file-text').remove(); 
            
            var target = $(e.relatedTarget);
            var id = target.data('id');
            var action = target.data('action');
            form.find('input[name="id"]').val(id || "");
            
            var modalTitle = $(this).find('.modal-title');
            var submitBtnText = form.find('button[type="submit"] span');
            var submitButtonElement = form.find('button[type="submit"]');
            var cancelButtonElement = form.find('.btn-light[data-bs-dismiss="modal"]');

            if(action == 'add') {
                modalTitle.html('<i class="bi bi-plus-circle me-2 opacity-75"></i><?= htmlspecialchars($title_add, ENT_QUOTES, 'UTF-8'); ?>');
                submitBtnText.text('<?= htmlspecialchars($btn_add, ENT_QUOTES, 'UTF-8'); ?>');
                submitButtonElement.show();
                cancelButtonElement.text('Cancel');
                
                // Show Inputs, Hide View Text
                form.find('.input-container').removeClass('d-none');
                form.find('.help-text-container').removeClass('d-none');
                form.find('.required-star').removeClass('d-none');
                form.find('.view-mode-text').addClass('d-none');
                
                setTimeout(handleConditionals, 100);
            } else if(action == 'edit' || action == 'view') {
                
                // --- VIEW MODE UI CHANGES ---
                if(action == 'view') {
                    modalTitle.html('<i class="bi bi-eye me-2 opacity-75"></i>View Details');
                    submitButtonElement.hide(); 
                    cancelButtonElement.text('Close'); 
                    
                    // Hide Inputs and Errors, Show View Text
                    form.find('.input-container').addClass('d-none');
                    form.find('.help-text-container').addClass('d-none');
                    form.find('.required-star').addClass('d-none');
                    form.find('.error').addClass('d-none');
                    form.find('.view-mode-text').removeClass('d-none').html('<i class="spinner-border spinner-border-sm text-secondary"></i> Loading...');
                } else {
                // --- EDIT MODE UI CHANGES ---
                    modalTitle.html('<i class="bi bi-pencil-square me-2 opacity-75"></i><?= htmlspecialchars($title_update, ENT_QUOTES, 'UTF-8'); ?>');
                    submitBtnText.text('<?= htmlspecialchars($btn_update, ENT_QUOTES, 'UTF-8'); ?>');
                    submitButtonElement.show();
                    cancelButtonElement.text('Cancel');
                    
                    // Show Inputs, Hide View Text
                    form.find('.input-container').removeClass('d-none');
                    form.find('.help-text-container').removeClass('d-none');
                    form.find('.required-star').removeClass('d-none');
                    form.find('.error').removeClass('d-none');
                    form.find('.view-mode-text').addClass('d-none');
                }
                
                $.ajax({
                    url: "<?= $app_url.rtrim($page_filename, '.php').'/edit'; ?>",
                    type: 'POST',
                    data: {
                        add_bootstrap_crud_data: form.find('input[name="add_bootstrap_crud_data"]').val(),
                        id: id,
                        csrf_token: form.find('input[name="csrf_token"]').val()
                    },
                    dataType: 'json',
                    success: function(res) {
                        if (res.status) {
                            $.each(res.data, function(key, value) {
                                 var field = form.find('[name="'+key+'"]');
                                 var viewText = field.closest('.form-group').find('.view-mode-text');
                                 
                                 if(field.attr('type') !== 'file') {
                                     field.val(value);
                                     
                                     if(field.is('select')) {
                                         var optionText = field.find('option[value="'+value+'"]').text();
                                         if (optionText) {
                                             viewText.text(optionText);
                                         } else {
                                             viewText.html('<span class="text-muted fst-italic">Not specified</span>');
                                         }
                                     } else if (field.is('textarea')) {
                                         if (value) {
                                             viewText.text(value).css('white-space', 'pre-wrap');
                                         } else {
                                             viewText.html('<span class="text-muted fst-italic">No content</span>');
                                         }
                                     } else {
                                         if (value !== null && value !== undefined && String(value) !== '') {
                                             viewText.text(value);
                                         } else {
                                             viewText.html('<span class="text-muted fst-italic">Empty</span>');
                                         }
                                     }
                                 }
                                 else if(value) {
                                     var displayFileName = String(value).split('/').pop();
                                     var safeVal = $('<div>').text(value).html();
                                     var safeName = $('<div>').text(displayFileName).html();
                                     var fileHtml = '<div class="current-file-text mt-2 p-2 bg-light border rounded shadow-sm d-inline-block w-100"><small class="text-dark fw-bold d-flex align-items-center"><i class="bi bi-cloud-arrow-down-fill text-primary fs-4 me-2"></i> <span>Current File:<br><a href="<?= $app_url ?>uploads/'+safeVal+'" download="'+safeName+'" class="text-decoration-none text-primary" title="Click to Download">'+safeName+'</a></span></small></div>';
                                     
                                     if(action !== 'view') {
                                         field.after(fileHtml);
                                     }
                                     viewText.html(fileHtml);
                                 } else {
                                     viewText.html('<span class="text-muted fst-italic">No file uploaded</span>');
                                 }
                            });
                            setTimeout(handleConditionals, 100);
                        }
                    }
                });
            }
        });

        // --- 3. DELETE MODAL OPEN ---
        $('#<?= rtrim($page_filename, ".php") . "_delete_modal_id"; ?>').on('show.bs.modal', function (e) {
            var target = $(e.relatedTarget);
            $('#<?= rtrim($page_filename, ".php") . "_delete_form_id"; ?> input[name="id"]').val(target.data('id'));
        });

        // --- 4. FORM SUBMISSION ---
        $("#<?= rtrim($page_filename, '.php') . '_form_id'; ?>").submit(function(e) {
            e.preventDefault();
            $(".error").html(""); 

            var form = $(this);
            var isEdit = form.find('input[name="id"]').val() !== "";
            var rules = <?= json_encode($js_validation); ?>;
            var hasError = false;

            $.each(rules, function(fieldName, ruleData) {
                var input = form.find('[name="' + fieldName + '"]');
                if(input.length === 0) return true; 
                
                if (input.closest('.conditional-field').css('display') === 'none') return true;
                
                var val = input.val();
                if (isEdit && (ruleData.type === 'password' || ruleData.type === 'file')) return true;

                if (!val || val.trim() === '') {
                    $('#error_' + fieldName).text(ruleData.label + ' is required.');
                    hasError = true;
                }
            });

            if (hasError) return false; 

            var btn = form.find('button[type="submit"]');
            var btnText = btn.html();
            btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-2"></i>Processing...');

            $.ajax({
                url: form.attr('action') || "<?= $app_url.rtrim($page_filename, '.php'); ?>",
                type: 'POST',
                data: new FormData(this),
                processData: false, contentType: false, dataType: 'json',
                success: function(res) {
                    btn.prop('disabled', false).html(btnText);
                    if (res.status) {                        
                        $('#<?= rtrim($page_filename, ".php") . "_modal_id"; ?>').modal('hide');
                        toastr.success("Records saved successfully.");
                        data_table.ajax.reload(null, false); 
                    } else {
                        if (res.data && res.data.errors) {
                            for (let f in res.data.errors) $("#error_" + f).text(res.data.errors[f]);
                        }
                        if (res.message) {
                            toastr.error(res.message);
                        }
                    }
                },
                error: function() {
                    btn.prop('disabled', false).html(btnText);
                    toastr.error("Server error occurred.");
                }
            });
        });

        // --- 5. DELETE SUBMISSION ---
        $("#<?= rtrim($page_filename, '.php') . '_delete_form_id'; ?>").submit(function(e) {
            e.preventDefault();
            var btn = $(this).find('button[type="submit"]');
            var btnText = btn.html();
            btn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-2"></i>Deleting...');

            $.ajax({
                url: "<?= $app_url.rtrim($page_filename, '.php'); ?>",
                type: 'POST',
                data: new FormData(this),
                processData: false, contentType: false, dataType: 'json',
                success: function(res) {
                    btn.prop('disabled', false).html(btnText);
                    if (res.status) {
                        $('#<?= rtrim($page_filename, ".php") . "_delete_modal_id"; ?>').modal('hide');
                        toastr.warning("Record deleted successfully.");
                        data_table.ajax.reload(null, false);
                    } else toastr.error(res.message || "Failed to delete.");
                }
            });
        });

        // --- 6. STATUS TOGGLE ACTION ---
        $('#<?= rtrim($page_filename, '.php') . "_table_id"; ?> tbody').on('change', '.status-toggle', function() {
            var checkbox = $(this);
            var id = checkbox.data('id');
            var table = checkbox.data('table');
            var column = checkbox.data('column');
            var current_status = checkbox.is(':checked') ? 0 : 1; 

            checkbox.prop('disabled', true); 

            $.ajax({
                url: "<?= $app_url.rtrim($page_filename, '.php'); ?>",
                type: 'POST',
                data: {
                    action: 'toggle_status',
                    id: id,
                    table: table,
                    column: column,
                    current_status: current_status,
                    csrf_token: $('input[name="csrf_token"]').val()
                },
                dataType: 'json',
                success: function(res) {
                    checkbox.prop('disabled', false);
                    if (res.status) {
                        toastr.success(res.message);
                    } else {
                        checkbox.prop('checked', !checkbox.is(':checked')); 
                        toastr.error(res.message || "Failed to update status.");
                    }
                },
                error: function() {
                    checkbox.prop('disabled', false);
                    checkbox.prop('checked', !checkbox.is(':checked')); 
                    toastr.error("Server error occurred.");
                }
            });
        });
    });
</script>