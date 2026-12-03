<?php

namespace Controllers\Router;

use Controllers\CardController;
use Controllers\MainController;
use Controllers\Router\Route\RouteAddCard;
use Controllers\Router\Route\RouteAddExtension;
use Controllers\Router\Route\RouteDelCard;
use Controllers\Router\Route\RouteEditCard;
use Controllers\Router\Route\RouteIndex;
use Controllers\Router\Route\RouteLogin;
use Controllers\Router\Route\RouteLogs;
use Twig\Environment;

class Router {
    private array $routeList = [];
    private array $ctrlList = [];
    private string $action_key;

    public function __construct(Environment $twig, string $name_of_action_key = "action") {
        $this->action_key = $name_of_action_key;
        $this->createControllerList($twig);
        $this->createRouteList();
    }

    private function createControllerList(Environment $twig): void {
        $this->ctrlList = [
            "main" => new MainController($twig),
            "card" => new CardController($twig)
        ];
    }

    private function createRouteList(): void {
        $this->routeList = [
            "index" => new RouteIndex($this->ctrlList["main"]),
            "add-card" => new RouteAddCard($this->ctrlList["card"]),
            "edit-card" => new RouteEditCard($this->ctrlList["card"]),
            "del-card" => new RouteDelCard($this->ctrlList["main"]),
            "add-card-extension" => new RouteAddExtension($this->ctrlList["card"]),
            "logs" => new RouteLogs($this->ctrlList["main"]),
            "login" => new RouteLogin($this->ctrlList["main"])
        ];
    }

    public function routing(array $get, array $post): void {
        $action = $get[$this->action_key] ?? "index";

        // action inconnue -> index
        if (!isset($this->routeList[$action])) {
            $action = "index";
        }

        $route = $this->routeList[$action];

        if (!empty($post)) {
            $route->action($post, 'POST');
        } else {
            $route->action($get, 'GET');
        }
    }
}
