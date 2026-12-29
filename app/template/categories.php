<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
$page_title = "Categories";
include "include/header.php";

$crud_data = [
    "heading" => [
        "title"   => "Categories",
        "add_btn" => "Add Category"
    ],
    "tables" => "categories",
    "form_column" => [
        "name" => [
            "type"       => "text",
            "label"      => "Category Name",
            "validation" => "required|min:2|max:120",
            "col"        => "6"
        ],
        "slug" => [
            "type"        => "text",
            "label"       => "Slug",
            "validation"  => "required|no_space|min:2|max:120",
            "col"         => "6",
            "placeholder" => "e.g. web-modules"
        ],
        "description" => [
            "type"  => "textarea",
            "label" => "Description",
            "rows"  => "3",
            "col"   => "12"
        ]
    ],
    "show_column_table" => [
        "Name"        => "name",
        "Slug"        => "slug",
        "Description" => "description",
        "Active"      => "is_active",
        "Updated"     => "updated_at"
    ],
    "status_toggle" => [
        "is_active" => "categories"
    ],
    "format_date" => [
        "updated_at" => "d M Y"
    ],
    "action" => [
        "view"   => true,
        "edit"   => true,
        "delete" => true
    ]
];

createBootstrapCrud($crud_data);
?>

<div class="container-fluid px-lg-4">
    <?= getBootstrapTable(); ?>
    <?= getBootstrapModal(); ?>
</div>

<?= getBootstrapScript(); ?>

<?php include "include/footer.php"; ?>
