<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

if (!function_exists('createBootstrapCrud')) {
    function createBootstrapCrud(array $arg_data): void
    {
        $crud_data = [
            "class" => [
                "table_responsive_class" => "table-responsive", 
                "table_class" => "table", 
                "tr_head_class" => "", 
                "td_head_class" => "", 
                "tr_body_class" => "", 
                "td_body_class" => "", 
                "tr_foot" => false, 
                "tr_foot_class" => "", 
                "td_foot_class" => "", 
                "main_modal_class" => "modal fade", 
                "modal_header_class" => "modal-header", 
                "modal_body_class" => "modal-body", 
                "modal_footer_class" => "modal-footer", 
                "modal_button_class" => "btn btn-primary", 
                "modal_close_button_class" => "btn btn-secondary", 
                "modal_form_column_class" => "col-md-6"
            ],
            "heading" => [
                "title" => "", 
                "update_modal" => "Update", 
                "add_modal" => "Add", 
                "add_btn" => "Add", 
                "add_btn_url" => "", // NEW: Allows Add button to redirect to another page
                "update_btn" => "Update", 
                "close_btn" => "Close", 
                "modal_form_heading_add" => "Add", 
                "modal_form_heading_update" => "Update"
            ],
            "tables" => [],
            "form_column" => [],
            "show_column_table" => [],
            "action" => [
                "edit" => true,
                "delete" => true,
                "custom" => [] // NEW: Allows adding custom action buttons (like View/Print)
            ]
        ];
        
        global $bootstrap_crud_data;
        $bootstrap_crud_data = array_replace_recursive($crud_data, $arg_data);
    }
}

// ... Keep your existing getBootstrapTable, getBootstrapScript, etc. below ...
if (!function_exists('getBootstrapTable')) {
    function getBootstrapTable(): string { ob_start(); require_once __DIR__ . '/bootstrap_curd/table.php'; return ob_get_clean(); }
}
if (!function_exists('getBootstrapScript')) {
    function getBootstrapScript(): string { ob_start(); require_once __DIR__ . '/bootstrap_curd/script.php'; return ob_get_clean(); }
}
if (!function_exists('getBootstrapModal')) {
    function getBootstrapModal(): string { ob_start(); require_once __DIR__ . '/bootstrap_curd/modal.php'; return ob_get_clean(); }
}
if (!function_exists('getBootstrapPostAjaxCode')) {
    function getBootstrapPostAjaxCode(): void { require_once __DIR__ . '/bootstrap_curd/ajax.php'; }
}
?>