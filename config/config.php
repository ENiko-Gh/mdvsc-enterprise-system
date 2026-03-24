<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Configuración de Base de Datos
 * 
 * Este archivo contiene la configuración de conexión a la base de datos MySQL
 */

// Configuración de la base de datos   local
define('DB_HOST', 'localhost');
define('DB_NAME', 'milagro_vida_db');
define('DB_USER', 'root');  // Cambiar según el rol del usuario
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuración de la base de datos en infinityfree
//define('DB_HOST', 'sql302.infinityfree.com');
//define('DB_NAME', 'if0_41229882_mdvcsllc');
//define('DB_USER', 'if0_41229882');
//define('DB_PASS', 'ns2OZBk47l');  // La que pusiste al crear la cuenta
//define('APP_URL', 'http://tusubdominio.infinityfreeapp.com');
//define('DEBUG_MODE', false);

// Configuración de la aplicación
define('APP_NAME', 'Milagro de Vida');
define('APP_URL', 'http://localhost:8012/milagro_vida_sistema');     //con base de datos local 
define('APP_VERSION', '1.0.0');

// Configuración de sesiones
define('SESSION_LIFETIME', 3600); // 1 hora en segundos

// Configuración de zona horaria
date_default_timezone_set('America/Denver'); // Mountain Time (New Mexico)

// Configuración de errores (cambiar a false en producción)
define('DEBUG_MODE', true);    //con base de datos local 

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Configuración de paths
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('VIEWS_PATH', APP_PATH . '/views');
define('MODELS_PATH', APP_PATH . '/models');
define('CONTROLLERS_PATH', APP_PATH . '/controllers');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// Configuración de seguridad
define('PASSWORD_HASH_ALGO', PASSWORD_BCRYPT);
define('PASSWORD_HASH_COST', 10);

// Roles de usuario
define('ROLE_ADMIN', 'administrador');
define('ROLE_GESTOR', 'gestor');
define('ROLE_CONSULTA', 'consulta');
