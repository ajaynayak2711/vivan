<?php
if (!defined('APP_FOLDER')) exit('No direct script access allowed');

$menu = $GLOBALS['active_custom_menu'] ?? null;
if (empty($menu)) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit();
}

$page_title = (string)$menu['menu_name'];
include "include/header.php";

$fields = getCustomMenuFields((int)$menu['id']);
$crud_data = buildCustomMenuCrudData($menu, $fields);
createBootstrapCrud($crud_data);
?>

<div class="container-fluid px-lg-4">
    <?= getBootstrapTable(); ?>
    <?= getBootstrapModal(); ?>
</div>

<?= getBootstrapScript(); ?>

<?php include "include/footer.php"; ?>
