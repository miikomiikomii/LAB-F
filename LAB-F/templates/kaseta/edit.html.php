<?php

/** @var \App\Model\Kaseta $kaseta */
/** @var \App\Service\Router $router */

$title = "Edit Kaset {$kaseta->getNazwa()} ({$kaseta->getId()})";
$bodyClass = "edit";

ob_start(); ?>
    <h1><?= $title ?></h1>
    <form action="<?= $router->generatePath('kaseta-edit') ?>" method="post" class="edit-form">
        <?php require __DIR__ . DIRECTORY_SEPARATOR . '_form.html.php'; ?>
        <input type="hidden" name="action" value="kaseta-edit">
        <input type="hidden" name="id" value="<?= $kaseta->getId() ?>">
    </form>

    <ul class="action-list">
        <li>
            <a href="<?= $router->generatePath('kaseta-index') ?>">Powrót</a></li>
        <li>
            <form action="<?= $router->generatePath('kaseta-delete') ?>" method="post">
                <input type="submit" value="Usuń" onclick="return confirm('Potwierdzasz usunięcie?')">
                <input type="hidden" name="action" value="kaseta-delete">
                <input type="hidden" name="id" value="<?= $kaseta->getId() ?>">
            </form>
        </li>
    </ul>

<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
