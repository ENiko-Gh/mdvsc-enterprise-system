<?php

/**
 * empleo_api.php — API Solicitudes de Empleo con CV
 * Ubicación: public/empleo_api.php
 */
ini_set('display_errors', 0);
error_reporting(0);
ob_start();

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_end_clean();
    exit;
}

// ── Config BD ────────────────────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'milagro_vida_db');
define('DB_USER', 'root');
define('DB_PASS', '');

$uploadDir = __DIR__ . '/uploads/cvs/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

function getDB()
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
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

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$ip     = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

try {
    $db = getDB();

    switch ($action) {

        // ── Postular con CV ────────────────────────────────────────────────
        case 'postular':
            $nombre      = trim($_POST['nombre']      ?? '');
            $apellido    = trim($_POST['apellido']    ?? '');
            $email       = trim($_POST['email']       ?? '');
            $telefono    = trim($_POST['telefono']    ?? '');
            $cargo       = trim($_POST['cargo']       ?? '');
            $experiencia = trim($_POST['experiencia'] ?? '');

            if (!$nombre || !$apellido || !$email || !$telefono || !$cargo)
                fail('Todos los campos obligatorios son requeridos.');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL))
                fail('Email inválido.');

            if (empty($_FILES['cv']) || $_FILES['cv']['error'] !== UPLOAD_ERR_OK)
                fail('Por favor adjunta tu CV en PDF.');

            $file  = $_FILES['cv'];
            $ftype = mime_content_type($file['tmp_name']);
            $fsize = $file['size'];

            if ($ftype !== 'application/pdf') fail('Solo se aceptan archivos PDF.');
            if ($fsize > 5 * 1024 * 1024)    fail('El archivo supera los 5 MB permitidos.');

            // Nombre único seguro
            $filename = preg_replace(
                '/[^a-z0-9_]/',
                '',
                strtolower($nombre) . '_' . strtolower($apellido)
            ) . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.pdf';

            if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename))
                fail('Error al guardar el archivo.');

            $stmt = $db->prepare(
                "INSERT INTO mdv_empleos
                 (nombre,apellido,email,telefono,cargo_aplica,experiencia,
                  cv_filename,cv_path,cv_size,ip_address)
                 VALUES (:n,:ap,:em,:tel,:cargo,:exp,:fname,:fpath,:fsize,:ip)"
            );
            $stmt->execute([
                ':n' => $nombre,
                ':ap' => $apellido,
                ':em' => $email,
                ':tel' => $telefono,
                ':cargo' => $cargo,
                ':exp' => $experiencia ?: null,
                ':fname' => $filename,
                ':fpath' => 'uploads/cvs/' . $filename,
                ':fsize' => $fsize,
                ':ip' => $ip,
            ]);
            ok(['message' => 'Solicitud enviada correctamente.', 'id' => $db->lastInsertId()]);
            break;

        // ── Listar solicitudes ─────────────────────────────────────────────
        case 'listar':
            $estado = trim($_GET['estado'] ?? '');
            $sql = "SELECT id,nombre,apellido,email,telefono,cargo_aplica,
                           cv_filename,cv_path,cv_size,estado,notas,
                           DATE_FORMAT(created_at,'%d/%m/%Y %H:%i') AS fecha
                    FROM mdv_empleos";
            $params = [];
            if ($estado) {
                $sql .= " WHERE estado = :e";
                $params[':e'] = $estado;
            }
            $sql .= " ORDER BY created_at DESC";
            $st = $db->prepare($sql);
            $st->execute($params);
            ok(['solicitudes' => $st->fetchAll()]);
            break;

        // ── Cambiar estado ─────────────────────────────────────────────────
        case 'cambiar_estado':
            $input  = json_decode(file_get_contents('php://input'), true) ?? [];
            $id     = (int)($input['id']    ?? 0);
            $estado = trim($input['estado'] ?? '');
            $notas  = trim($input['notas']  ?? '');
            $validos = ['pendiente', 'revisado', 'entrevista', 'rechazado', 'contratado'];
            if (!$id || !in_array($estado, $validos)) fail('Datos inválidos.');
            $db->prepare("UPDATE mdv_empleos SET estado=:e,notas=:n WHERE id=:id")
                ->execute([':e' => $estado, ':n' => $notas, ':id' => $id]);
            ok(['message' => 'Estado actualizado.']);
            break;

        // ── Eliminar solicitud ─────────────────────────────────────────────
        case 'eliminar':
            $input = json_decode(file_get_contents('php://input'), true) ?? [];
            $id    = (int)($input['id'] ?? 0);
            if (!$id) fail('ID inválido.');
            $row = $db->prepare("SELECT cv_path FROM mdv_empleos WHERE id=:id");
            $row->execute([':id' => $id]);
            $r = $row->fetch();
            if ($r && file_exists(__DIR__ . '/' . $r['cv_path'])) unlink(__DIR__ . '/' . $r['cv_path']);
            $db->prepare("DELETE FROM mdv_empleos WHERE id=:id")->execute([':id' => $id]);
            ok(['message' => 'Solicitud eliminada.']);
            break;

        default:
            fail('Acción no válida.');
    }
} catch (Exception $e) {
    fail($e->getMessage());
}
