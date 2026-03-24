<?php
// fix_otros_usuarios.php - ¡ELIMINAR DESPUÉS!
require_once __DIR__ . '/../config/config.php';
require_once APP_PATH . '/core/Database.php';

$db = Database::getInstance();

$usuarios = [
    ['username' => 'gestor1',   'password' => 'gestor123'],
    ['username' => 'consulta1', 'password' => 'consulta123'],
];

foreach ($usuarios as $user) {
    $hash = password_hash($user['password'], PASSWORD_DEFAULT);
    $sql = "UPDATE usuarios_sistema SET password_hash = :hash WHERE username = :username";
    $db->query($sql)
        ->bind(':hash', $hash)
        ->bind(':username', $user['username'])
        ->execute();
    echo "Contraseña actualizada para {$user['username']}<br>";
}
echo "¡Elimina este archivo ahora!";
