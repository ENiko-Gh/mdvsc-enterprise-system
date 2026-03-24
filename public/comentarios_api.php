<?php

/**
 * comentarios_api.php
 * Sistema Milagro de Vida - Versión Completa Restaurada
 */

// Evitar que cualquier error de PHP ensucie la salida JSON
ini_set('display_errors', 0);
error_reporting(0);
ob_start();

// Manejador de excepciones para responder siempre en JSON
set_exception_handler(function (Throwable $e) {
    if (ob_get_length()) ob_end_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    exit;
});

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    if (ob_get_length()) ob_end_clean();
    exit;
}

// Configuración de Base de Datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'milagro_vida_db');
define('DB_USER', 'root');
define('DB_PASS', '');

function getDB()
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    return $pdo;
}

function ok($d)
{
    if (ob_get_length()) ob_end_clean();
    echo json_encode(['success' => true, 'data' => $d], JSON_UNESCAPED_UNICODE);
    exit;
}

function fail($m)
{
    if (ob_get_length()) ob_end_clean();
    echo json_encode(['success' => false, 'error' => $m], JSON_UNESCAPED_UNICODE);
    exit;
}

function clean($s, $max = 500)
{
    return mb_substr(htmlspecialchars(strip_tags(trim($s)), ENT_QUOTES, 'UTF-8'), 0, $max);
}

// Procesamiento de la petición
$input = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $input['action'] ?? ($_GET['action'] ?? '');
$ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

try {
    $db = getDB();

    switch ($action) {
        case 'test':
            ok(['conexion' => 'OK', 'tablas' => $db->query("SHOW TABLES LIKE 'mdv_%'")->fetchAll(PDO::FETCH_COLUMN)]);
            break;

        case 'get_stats':
            $v = $db->query("SELECT COUNT(*) FROM mdv_visitas")->fetchColumn();
            $l = $db->query("SELECT COALESCE(SUM(likes),0) FROM mdv_comentarios WHERE activo=1")->fetchColumn();
            $c = $db->query("SELECT COUNT(*) FROM mdv_comentarios WHERE activo=1")->fetchColumn();
            ok(['visits' => (int)$v, 'likes' => (int)$l, 'comments' => (int)$c]);
            break;

        case 'get_comments':
            $stmt = $db->prepare("SELECT id, nombre AS name, comentario AS text, calificacion AS rating, likes, verificado AS verified, created_at AS date FROM mdv_comentarios WHERE activo=1 ORDER BY created_at DESC");
            $stmt->execute();
            ok(['comments' => $stmt->fetchAll()]);
            break;

        case 'post_comment':
            $n = clean($input['name'] ?? '', 100);
            $e = clean($input['email'] ?? '', 150);
            $t = clean($input['text'] ?? '', 500);
            $r = (int)($input['rating'] ?? 5);

            if (!$n || !$t) fail('Nombre y comentario requeridos');

            // Inserción
            $ins = $db->prepare("INSERT INTO mdv_comentarios (nombre, email, comentario, calificacion, ip_address, activo) VALUES (?, ?, ?, ?, ?, 1)");
            $ins->execute([$n, $e ?: null, $t, $r, $ip]);

            $newId = $db->lastInsertId();

            // Recuperación (Aquí corregimos la variable $stmt_row)
            $stmt_row = $db->prepare("SELECT id, nombre AS name, comentario AS text, calificacion AS rating, likes, verificado AS verified, created_at AS date FROM mdv_comentarios WHERE id = ?");
            $stmt_row->execute([$newId]);
            $res = $stmt_row->fetch();

            ok(['comment' => $res]);
            break;

        case 'toggle_like':
            $cid = (int)($input['comment_id'] ?? 0);
            $db->prepare("UPDATE mdv_comentarios SET likes = likes + 1 WHERE id = ?")->execute([$cid]);
            ok(['success' => true]);
            break;

        case 'register_visit':
            $db->prepare("INSERT INTO mdv_visitas (ip_address, pagina) VALUES (?, 'landing')")->execute([$ip]);
            ok(['status' => 'ok']);
            break;

        default:
            fail('Acción no válida');
    }
} catch (Exception $e) {
    fail($e->getMessage());
}
