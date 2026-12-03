<?php

namespace Controllers\Router\Route;

use Controllers\CardController;
use Controllers\Router\Route;
use Exception;

class RouteEditCard extends Route {
    private CardController $controller;

    public function __construct(CardController $controller) {
        $this->controller = $controller;
    }

    public function get(array $params = []): void {
        try {
            $id = $this->getParam($params, "id", false);
            $this->controller->displayEditCard($id);
        } catch (Exception $e) {
            $this->controller->displayAddCard("Id de carte introuvable");
        }
    }

    public function post(array $params = []): void {
        // TODO
        $this->get($params);
    }
}
