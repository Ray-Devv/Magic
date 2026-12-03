<?php

namespace Controllers\Router\Route;

use Controllers\CardController;
use Controllers\Router\Route;

class RouteAddExtension extends Route {
    private CardController $controller;

    public function __construct(CardController $controller) {
        $this->controller = $controller;
    }

    public function get(array $params = []): void {
        $this->controller->displayAddExtension();
    }

    public function post(array $params = []): void {
        // TODO
        $this->controller->displayAddExtension();
    }
}
