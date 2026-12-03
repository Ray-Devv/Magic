<?php
require_once __DIR__ . '/vendor/autoload.php';
use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;
use Controllers\Router\Router;




$loader = new FilesystemLoader(__DIR__ . '/views');


$twig = new Environment($loader, [
    'debug' => true,
]);


$twig->addExtension(new DebugExtension());

$router = new Router($twig);
$router->routing($_GET, $_POST);

?>
