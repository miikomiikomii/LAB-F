<?php

/** @var \App\Model\Kaseta[] $kasety */
/** @var \App\Service\Router $router */

$title = 'Kasety List';
$bodyClass = 'index';

ob_start(); ?>
    <h1>Lista kaset</h1>

    <a href="<?= $router->generatePath('kaseta-create') ?>">Dodaj nową pozycję</a>

    <ul class="index-list">
        <?php foreach ($kasety as $kaseta): ?>
            <li><h3><?= $kaseta->getNazwa() ?></h3> <h4>Cena: <?= $kaseta->getCena() ?></h4>
                <ul class="action-list">
                    <li><a href="<?= $router->generatePath('kaseta-show', ['id' => $kaseta->getId()]) ?>">Szczegóły</a></li>
                    <li><a href="<?= $router->generatePath('kaseta-edit', ['id' => $kaseta->getId()]) ?>">Edytuj</a></li>
                </ul>
            </li>
        <?php endforeach; ?>
    </ul>

<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
