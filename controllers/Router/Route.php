<?php

namespace Controllers\Router;

use Exception;

abstract class Route {

    public function action(array $params = [], string $method = 'GET'): void {
        if ($method === 'POST') {
            $this->post($params);
        } else {
            $this->get($params);
        }
    }

    protected function getParam(array $array, string $paramName, bool $canBeEmpty = true): string {
        if (!isset($array[$paramName])) {
            throw new Exception("Paramètre '" . $paramName . "' absent");
        }
        if (!$canBeEmpty && empty($array[$paramName])) {
            throw new Exception("Paramètre '" . $paramName . "' vide");
        }
        return $array[$paramName];
    }

    abstract public function get(array $params = []): void;

    abstract public function post(array $params = []): void;
}
