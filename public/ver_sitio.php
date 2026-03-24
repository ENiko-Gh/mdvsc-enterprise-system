<?php

/**
 * MILAGRO DE VIDA — ver_sitio.php
 * Cierra la sesión actual y redirige al landing público
 * Ubicación: public/ver_sitio.php
 */

session_start();

// Destruir la sesión completamente
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $p['path'],
        $p['domain'],
        $p['secure'],
        $p['httponly']
    );
}
session_destroy();

// Redirigir al landing
header('Location: http://localhost:8012/milagro_vida_sistema/public/landing.php');
exit;
