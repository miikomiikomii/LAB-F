<?php
namespace App\Controller;

use App\Exception\NotFoundException;
use App\Model\Kaseta;
use App\Service\Router;
use App\Service\Templating;

class KasetaController
{
    public function indexAction(Templating $templating, Router $router): ?string
    {
        $kasety = Kaseta::findAll();
        $html = $templating->render('kaseta/index.html.php', [
            'kasety' => $kasety,
            'router' => $router,
        ]);
        return $html;
    }

    public function createAction(?array $requestKaseta, Templating $templating, Router $router): ?string
    {
        if ($requestKaseta) {
            $kaseta = Kaseta::fromArray($requestKaseta);
            // @todo missing validation
            $kaseta->save();

            $path = $router->generatePath('kaseta-index');
            $router->redirect($path);
            return null;
        } else {
            $kaseta = new Kaseta();
        }

        $html = $templating->render('kaseta/create.html.php', [
            'kaseta' => $kaseta,
            'router' => $router,
        ]);
        return $html;
    }

    public function editAction(int $kasetaId, ?array $requestKaseta, Templating $templating, Router $router): ?string
    {
        $kaseta = Kaseta::find($kasetaId);
        if (! $kaseta) {
            throw new NotFoundException("Missing kaseta with id $kasetaId");
        }

        if ($requestKaseta) {
            $kaseta->fill($requestKaseta);
            // @todo missing validation
            $kaseta->save();

            $path = $router->generatePath('kaseta-index');
            $router->redirect($path);
            return null;
        }

        $html = $templating->render('kaseta/edit.html.php', [
            'kaseta' => $kaseta,
            'router' => $router,
        ]);
        return $html;
    }

    public function showAction(int $kasetaId, Templating $templating, Router $router): ?string
    {
        $kaseta = Kaseta::find($kasetaId);
        if (! $kaseta) {
            throw new NotFoundException("Missing kaseta with id $kasetaId");
        }

        $html = $templating->render('kaseta/show.html.php', [
            'kaseta' => $kaseta,
            'router' => $router,
        ]);
        return $html;
    }

    public function deleteAction(int $kasetaId, Router $router): ?string
    {
        $kaseta = Kaseta::find($kasetaId);
        if (! $kaseta) {
            throw new NotFoundException("Missing kaseta with id $kasetaId");
        }

        $kaseta->delete();
        $path = $router->generatePath('kaseta-index');
        $router->redirect($path);
        return null;
    }
}
