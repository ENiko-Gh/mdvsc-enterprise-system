<?php

/**
 * MILAGRO DE VIDA — Diagnóstico de columnas reales
 * Ejecutar: php diagnostico_tablas.php (desde la raíz)
 * Muestra las columnas exactas de personal, terapeutas y servicios
 */

$pdo = new PDO(
    'mysql:host=localhost;dbname=milagro_vida_db;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

foreach (['personal', 'terapeutas', 'servicios'] as $tabla) {
    echo "\n=== DESCRIBE $tabla ===\n";
    $cols = $pdo->query("SHOW COLUMNS FROM $tabla")->fetchAll();
    foreach ($cols as $c) {
        echo "  {$c['Field']}  ({$c['Type']})  NULL:{$c['Null']}  Default:{$c['Default']}\n";
    }
}
