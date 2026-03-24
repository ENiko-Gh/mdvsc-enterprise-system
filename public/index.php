<?php
session_start();

require_once __DIR__ . '/../config/config.php';
require_once APP_PATH . '/core/Database.php';
require_once APP_PATH . '/core/Controller.php';

/*
|--------------------------------------------------------------------------
| SI NO HAY CONTROLLER → LANDING
|--------------------------------------------------------------------------
*/

if (!isset($_GET['controller'])) {
    require_once __DIR__ . '/landing.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| MVC
|--------------------------------------------------------------------------
*/

$controller = $_GET['controller'];
$action = $_GET['action'] ?? 'index';

$controllerName = ucfirst($controller) . 'Controller';
$controllerFile = CONTROLLERS_PATH . '/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(404);
    die("Error 404 - Archivo no encontrado: $controllerFile");
}

require_once $controllerFile;

$controllerInstance = new $controllerName();

if (!method_exists($controllerInstance, $action)) {
    http_response_code(404);
    die("Error 404 - Método no encontrado");
}

$controllerInstance->$action();
