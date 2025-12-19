<?php

/** @var \App\Model\Kaseta $kaseta */
/** @var \App\Service\Router $router */

$title = "{$kaseta->getNazwa()} ({$kaseta->getId()})";
$bodyClass = 'show';

ob_start(); ?>
    <h1><?= $kaseta->getNazwa() ?></h1>
    <h2>Cena: <?= $kaseta->getCena() ?></h2>
    <article>
        <?= $kaseta->getOpis();?>
    </article>

    <ul class="action-list">
        <li> <a href="<?= $router->generatePath('kaseta-index') ?>">Powrót</a></li>
        <li><a href="<?= $router->generatePath('kaseta-edit', ['id'=> $kaseta->getId()]) ?>">Edytuj</a></li>
    </ul>
<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
