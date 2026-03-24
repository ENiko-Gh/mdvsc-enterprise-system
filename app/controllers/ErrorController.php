<?php
require_once APP_PATH . '/core/Controller.php';

class ErrorController extends Controller
{
    public function notFound()
    {
        http_response_code(404);
        echo "<h1>Error 404 - Página no encontrada</h1>";
        echo "<p>Lo sentimos, la página que buscas no existe.</p>";
        echo '<a href="' . APP_URL . '/public/index.php">Volver al inicio</a>';
        exit;
    }

    public function serverError()
    {
        http_response_code(500);
        echo "<h1>Error 500 - Error interno del servidor</h1>";
        echo "<p>Ha ocurrido un error. Por favor, intenta más tarde.</p>";
        exit;
    }
}
