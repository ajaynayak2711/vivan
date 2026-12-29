<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
$page_title = "Products";
include "include/header.php";

$crud_data = [
    "heading" => [
        "title"   => "Products",
        "add_btn" => "Add Product"
    ],
    "tables" => [
        "p" => "products",
        "c" => "categories"
    ],
    "form_column" => [
        "p.categories_id" => [
            "type"             => "select",
            "label"            => "Category",
            "table"            => "categories",
            "option_val"       => "id",
            "option_label"     => "name",
            "option_condition" => "is_active = 1",
            "validation"       => "required",
            "col"              => "6"
        ],
        "p.name" => [
            "type"       => "text",
            "label"      => "Product Name",
            "validation" => "required|min:2|max:150",
            "col"        => "6"
        ],
        "p.sku" => [
            "type"       => "text",
            "label"      => "SKU Code",
            "validation" => "required|no_space|max:60",
            "col"        => "4",
            "placeholder" => "e.g. VIV-1001"
        ],
        "p.price" => [
            "type"       => "number",
            "label"      => "Price ($)",
            "validation" => "required|numeric",
            "step"       => "0.01",
            "min"        => "0",
            "col"        => "4"
        ],
        "p.status" => [
            "type"       => "select",
            "label"      => "Availability",
            "options"    => [
                "In Stock"     => "In Stock",
                "Out of Stock" => "Out of Stock",
                "Pre-Order"    => "Pre-Order"
            ],
            "validation" => "required",
            "col"        => "4"
        ],
        "p.attachment" => [
            "type"       => "file",
            "label"      => "Product Image / Spec",
            "validation" => "allowed_types:jpg,jpeg,png,webp,pdf",
            "accept"     => ".jpg,.jpeg,.png,.webp,.pdf",
            "col"        => "12",
            "help_text"  => "Optional image or PDF file (stored in /uploads/products/)."
        ],
        "p.description" => [
            "type"  => "textarea",
            "label" => "Description",
            "rows"  => "3",
            "col"   => "12"
        ]
    ],
    "show_column_table" => [
        "Product"      => "p.name",
        "Category"     => "c.name",
        "SKU"          => "p.sku",
        "Price ($)"    => "p.price",
        "Availability" => "p.status",
        "Featured"     => "p.is_featured",
        "Updated"      => "p.updated_at"
    ],
    "status_toggle" => [
        "p.is_featured" => "products"
    ],
    "format_date" => [
        "p.updated_at" => "d M Y"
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
