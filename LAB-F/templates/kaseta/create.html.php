<?php

/** @var \App\Model\Kaseta $kaseta */
/** @var \App\Service\Router $router */

$title = 'Create Kaseta';
$bodyClass = "edit";

ob_start(); ?>
    <h1>Create Kaseta</h1>
    <form action="<?= $router->generatePath('kaseta-create') ?>" method="post" class="edit-form">
        <?php require __DIR__ . DIRECTORY_SEPARATOR . '_form.html.php'; ?>
        <input type="hidden" name="action" value="kaseta-create">
    </form>

    <a href="<?= $router->generatePath('kaseta-index') ?>">Powrót</a>
<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';

