<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Controlador Base
 * 
 * Clase base para todos los controladores del sistema
 */

class Controller
{

    /**
     * Cargar modelo
     */
    protected function loadModel($model)
    {
        $modelPath = MODELS_PATH . '/' . $model . '.php';

        if (file_exists($modelPath)) {
            require_once $modelPath;
            return new $model();
        } else {
            throw new Exception("Modelo no encontrado: $model");
        }
    }

    /**
     * Cargar vista
     */
    protected function loadView($view, $data = [])
    {
        extract($data);

        $viewPath = VIEWS_PATH . '/' . $view . '.php';

        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            throw new Exception("Vista no encontrada: $view");
        }
    }

    /**
     * Verificar si el usuario está autenticado
     */
    protected function requireAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . APP_URL . '/public/index.php?controller=auth&action=login');
            exit;
        }
    }

    /**
     * Verificar rol del usuario
     */
    protected function requireRole($allowedRoles)
    {
        $this->requireAuth();

        if (!is_array($allowedRoles)) {
            $allowedRoles = [$allowedRoles];
        }

        if (!in_array($_SESSION['user_role'], $allowedRoles)) {
            $this->loadView('layouts/error', [
                'title' => 'Acceso Denegado',
                'message' => 'No tiene permisos para acceder a esta sección'
            ]);
            exit;
        }
    }

    /**
     * Verificar permisos (alias de requireRole para compatibilidad)
     * @param array|string $allowedRoles
     */
    protected function checkPermission($allowedRoles)
    {
        $this->requireRole($allowedRoles);
    }

    /**
     * Redireccionar
     */
    protected function redirect($url)
    {
        header("Location: $url");
        exit;
    }

    /**
     * Devolver respuesta JSON
     */
    protected function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Sanitizar entrada de datos
     */
    protected function sanitize($data)
    {
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Validar datos POST
     */
    protected function validatePost($requiredFields)
    {
        $errors = [];

        foreach ($requiredFields as $field) {
            if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
                $errors[] = "El campo $field es requerido";
            }
        }

        return $errors;
    }

    /**
     * Generar token CSRF
     */
    protected function generateCSRFToken()
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Verificar token CSRF
     */
    protected function verifyCSRFToken($token)
    {
        if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            return false;
        }
        return true;
    }

    /**
     * Registrar acción en auditoría
     */
    protected function logAction($action, $table = null, $recordId = null, $description = null)
    {
        try {
            $db = Database::getInstance();

            // Establecer variable de usuario actual
            if (isset($_SESSION['user_id'])) {
                $db->setSessionVariable('usuario_actual', $_SESSION['user_id']);
            }

            $sql = "INSERT INTO auditoria_logs (id_usuario, accion, tabla_afectada, 
                    id_registro_afectado, descripcion, ip_address, user_agent) 
                    VALUES (:user_id, :action, :table, :record_id, :description, :ip, :user_agent)";

            $db->query($sql)
                ->bind(':user_id', $_SESSION['user_id'] ?? null)
                ->bind(':action', $action)
                ->bind(':table', $table)
                ->bind(':record_id', $recordId)
                ->bind(':description', $description)
                ->bind(':ip', $_SERVER['REMOTE_ADDR'])
                ->bind(':user_agent', $_SERVER['HTTP_USER_AGENT'])
                ->execute();
        } catch (Exception $e) {
            error_log("Error al registrar auditoría: " . $e->getMessage());
        }
    }

    /**
     * Formatear fecha para vista
     */
    protected function formatDate($date, $format = 'd/m/Y')
    {
        if (empty($date)) return '';
        $dateObj = new DateTime($date);
        return $dateObj->format($format);
    }

    /**
     * Formatear moneda
     */
    protected function formatCurrency($amount)
    {
        return '$' . number_format($amount, 2, '.', ',');
    }
}
