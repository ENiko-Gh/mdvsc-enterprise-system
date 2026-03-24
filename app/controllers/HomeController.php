<?php

/**
 * HomeController - Redirige a usuarios autenticados al dashboard,
 * y a los no autenticados a la página de inicio pública.
 */
require_once APP_PATH . '/core/Controller.php';

class HomeController extends Controller
{
    public function index()
    {
        // Si el usuario ya inició sesión, redirigir al dashboard
        if (isset($_SESSION['user_id']) || isset($_SESSION['usuario_id'])) {
            header('Location: index.php?controller=dashboard&action=index');
            exit;
        }

        // Si no hay sesión, incluir la página de inicio pública
        $landingPath = PUBLIC_PATH . '/landing.php';
        if (file_exists($landingPath)) {
            require_once $landingPath;
            exit;
        }

        // Si no existe landing.php, mostrar error
        die('Error: landing.php no encontrado en ' . PUBLIC_PATH);
    }
}
