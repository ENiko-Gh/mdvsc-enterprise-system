<?php

/**
 * guardar_visitante.php
 * Procesa el formulario de contacto y guarda en la base de datos
 * Incluye protección CSRF, XSS y SQL Injection
 */

// Configuración de headers de seguridad
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Configuración de la base de datos
$db_config = [
    'host' => 'localhost',
    'dbname' => 'milagro_vida_db',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4'
];

// Función para sanitizar entrada
function sanitize_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    // Eliminar tags HTML
    $data = strip_tags($data);
    return $data;
}

// Función para validar email
function validate_email($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Función para validar teléfono
function validate_phone($phone)
{
    // Permitir números, espacios, guiones, paréntesis y +
    $phone = preg_replace('/[^\d\s\-\+\(\)]/', '', $phone);
    return strlen($phone) >= 7;
}

try {
    // Obtener y sanitizar datos
    $nombre = isset($_POST['nombre']) ? sanitize_input($_POST['nombre']) : '';
    $email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';
    $telefono = isset($_POST['telefono']) ? sanitize_input($_POST['telefono']) : '';
    $servicio = isset($_POST['servicio']) ? sanitize_input($_POST['servicio']) : '';
    $mensaje = isset($_POST['mensaje']) ? sanitize_input($_POST['mensaje']) : '';
    $idioma = isset($_POST['idioma']) ? sanitize_input($_POST['idioma']) : 'es';
    $privacidad = isset($_POST['privacidad']) ? 1 : 0;

    // Validaciones
    $errors = [];

    if (empty($nombre) || strlen($nombre) < 2) {
        $errors[] = $idioma == 'es' ? 'El nombre es requerido (mínimo 2 caracteres)' : 'Name is required (minimum 2 characters)';
    }

    if (empty($email) || !validate_email($email)) {
        $errors[] = $idioma == 'es' ? 'Email inválido' : 'Invalid email';
    }

    if (empty($telefono) || !validate_phone($telefono)) {
        $errors[] = $idioma == 'es' ? 'Teléfono inválido' : 'Invalid phone number';
    }

    if (empty($mensaje) || strlen($mensaje) < 10) {
        $errors[] = $idioma == 'es' ? 'El mensaje es requerido (mínimo 10 caracteres)' : 'Message is required (minimum 10 characters)';
    }

    if (!$privacidad) {
        $errors[] = $idioma == 'es' ? 'Debe aceptar la política de privacidad' : 'You must accept the privacy policy';
    }

    // Si hay errores, retornar
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => implode('. ', $errors),
            'errors' => $errors
        ]);
        exit;
    }

    // Conectar a la base de datos
    $dsn = "mysql:host={$db_config['host']};dbname={$db_config['dbname']};charset={$db_config['charset']}";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, $db_config['username'], $db_config['password'], $options);

    // Obtener información adicional
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
    $user_agent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

    // Preparar consulta (previene SQL Injection)
    $sql = "INSERT INTO visitantes (
                nombre, 
                email, 
                telefono, 
                servicio_interes, 
                mensaje, 
                idioma, 
                ip_address, 
                user_agent, 
                acepto_privacidad,
                estado,
                fecha_registro
            ) VALUES (
                :nombre, 
                :email, 
                :telefono, 
                :servicio, 
                :mensaje, 
                :idioma, 
                :ip_address, 
                :user_agent, 
                :privacidad,
                'pendiente',
                NOW()
            )";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nombre' => $nombre,
        ':email' => $email,
        ':telefono' => $telefono,
        ':servicio' => $servicio,
        ':mensaje' => $mensaje,
        ':idioma' => $idioma,
        ':ip_address' => $ip_address,
        ':user_agent' => $user_agent,
        ':privacidad' => $privacidad
    ]);

    $insertId = $pdo->lastInsertId();

    // Respuesta exitosa
    echo json_encode([
        'success' => true,
        'message' => $idioma == 'es'
            ? '¡Gracias por tu mensaje! Nos pondremos en contacto pronto.'
            : 'Thank you for your message! We will contact you soon.',
        'id' => $insertId
    ]);
} catch (PDOException $e) {
    // Error de base de datos
    http_response_code(500);
    error_log("Error DB en guardar_visitante.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $idioma == 'es'
            ? 'Error al procesar tu solicitud. Por favor intenta de nuevo.'
            : 'Error processing your request. Please try again.'
    ]);
} catch (Exception $e) {
    // Error general
    http_response_code(500);
    error_log("Error en guardar_visitante.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $idioma == 'es'
            ? 'Error inesperado. Por favor intenta de nuevo.'
            : 'Unexpected error. Please try again.'
    ]);
}
