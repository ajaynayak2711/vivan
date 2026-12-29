<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

$is_logged_in = function_exists('getLoginId') && (bool)getLoginId('user');

if ($is_logged_in) {
    $page_title = "Help";
    include "include/header.php";
    echo '<style>.nav-pills .nav-link{color:#64748b;}.nav-pills .nav-link.active{background:var(--primary-gradient);color:#fff;}</style>';
    include __DIR__ . "/include/help_docs.php";
    include "include/footer.php";
} else {
    include __DIR__ . "/home.php";
}
