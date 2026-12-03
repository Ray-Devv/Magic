<?php

namespace Controllers\Router\Route;

use Controllers\MainController;
use Controllers\Router\Route;

class RouteDelCard extends Route {
    private MainController $controller;

    public function __construct(MainController $controller) {
        $this->controller = $controller;
    }

    public function get(array $params = []): void {
        // TODO suppression bdd
        $this->controller->index("Carte supprimée");
    }

    public function post(array $params = []): void {
        $this->get($params);
    }
}
