<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');
$page_title = "Users";
include "include/header.php";

$crud_data = [
    "heading" => [
        "title"   => "Admin Users",
        "add_btn" => "Add User"
    ],
    "tables" => "users",
    "form_column" => [
        "name" => [
            "type"       => "text",
            "label"      => "Full Name",
            "validation" => "required|min:2|max:100",
            "col"        => "6"
        ],
        "username" => [
            "type"       => "text",
            "label"      => "Username",
            "validation" => "required|no_space|min:3|max:60|unique:users.username",
            "col"        => "6"
        ],
        "email" => [
            "type"       => "email",
            "label"      => "Email Address",
            "validation" => "required|email|max:120|unique:users.email",
            "col"        => "6"
        ],
        "user_role_id" => [
            "type"       => "select",
            "label"      => "Role",
            "options"    => [
                1 => "Admin",
                2 => "Staff",
                3 => "User"
            ],
            "validation" => "required",
            "col"        => "6"
        ],
        "password" => [
            "type"       => "password",
            "label"      => "Password",
            "validation" => "required|min:6",
            "col"        => "12",
            "help_text"  => "Minimum 6 characters. Leave blank while editing to keep the existing password."
        ]
    ],
    "show_column_table" => [
        "Name"     => "name",
        "Username" => "username",
        "Email"    => "email",
        "Role"     => "CASE user_role_id WHEN 1 THEN 'Admin' WHEN 2 THEN 'Staff' ELSE 'User' END AS role_name",
        "Active"   => "is_active",
        "Updated"  => "updated_at"
    ],
    "status_toggle" => [
        "is_active" => "users"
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
