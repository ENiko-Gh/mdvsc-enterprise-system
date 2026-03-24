<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Controlador de Comentarios del Landing
 * Muestra y modera los comentarios de mdv_comentarios
 * Ubicación: app/controllers/ComentariosController.php
 */

require_once APP_PATH . '/core/Controller.php';

class ComentariosController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->requireAuth();
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        // Conexión directa igual que comentarios_api.php
        try {
            $this->db = Database::getInstance();
        } catch (Exception $e) {
            $this->db = null;
        }
    }

    // ── Listado principal ─────────────────────────────────────────────────────
    public function index()
    {
        $filtro = $_GET['filtro'] ?? 'todos'; // todos | pendientes | aprobados
        $comentarios = $this->getComentarios($filtro);
        $stats       = $this->getStats();

        $this->loadView('comentarios/index', [
            'title'       => 'Comentarios del Sitio Web',
            'comentarios' => $comentarios,
            'stats'       => $stats,
            'filtro'      => $filtro,
        ]);
    }

    // ── Aprobar / activar comentario (AJAX) ───────────────────────────────────
    public function aprobar()
    {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) $this->jsonResponse(['success' => false, 'message' => 'ID inválido']);

        try {
            $pdo = $this->getPDO();
            $pdo->prepare("UPDATE mdv_comentarios SET activo = 1 WHERE id = ?")->execute([$id]);
            $this->logAction('UPDATE', 'mdv_comentarios', $id, 'Comentario aprobado');
            $this->jsonResponse(['success' => true, 'message' => 'Comentario aprobado']);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // ── Desactivar comentario (AJAX) ──────────────────────────────────────────
    public function desactivar()
    {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) $this->jsonResponse(['success' => false, 'message' => 'ID inválido']);

        try {
            $pdo = $this->getPDO();
            $pdo->prepare("UPDATE mdv_comentarios SET activo = 0 WHERE id = ?")->execute([$id]);
            $this->logAction('UPDATE', 'mdv_comentarios', $id, 'Comentario desactivado');
            $this->jsonResponse(['success' => true, 'message' => 'Comentario ocultado']);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // ── Marcar como verificado (AJAX) ─────────────────────────────────────────
    public function verificar()
    {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) $this->jsonResponse(['success' => false, 'message' => 'ID inválido']);

        try {
            $pdo = $this->getPDO();
            $pdo->prepare("UPDATE mdv_comentarios SET verificado = 1 WHERE id = ?")->execute([$id]);
            $this->logAction('UPDATE', 'mdv_comentarios', $id, 'Comentario verificado');
            $this->jsonResponse(['success' => true, 'message' => 'Comentario verificado']);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // ── Eliminar comentario (AJAX) ────────────────────────────────────────────
    public function eliminar()
    {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) $this->jsonResponse(['success' => false, 'message' => 'ID inválido']);

        try {
            $pdo = $this->getPDO();
            $pdo->prepare("DELETE FROM mdv_comentarios WHERE id = ?")->execute([$id]);
            $this->logAction('DELETE', 'mdv_comentarios', $id, 'Comentario eliminado');
            $this->jsonResponse(['success' => true, 'message' => 'Comentario eliminado']);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // ── Helpers privados ──────────────────────────────────────────────────────
    private function getPDO(): PDO
    {
        if ($this->db) return $this->db->getConnection();
        // Fallback directo
        static $pdo = null;
        if (!$pdo) {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        }
        return $pdo;
    }

    private function getComentarios(string $filtro): array
    {
        try {
            $pdo = $this->getPDO();
            $where = match ($filtro) {
                'activos'    => 'WHERE activo = 1',
                'inactivos'  => 'WHERE activo = 0',
                'verificados' => 'WHERE verificado = 1',
                default      => '',
            };
            $stmt = $pdo->query(
                "SELECT id, nombre, email, comentario, calificacion,
                        likes, activo, verificado, ip_address, created_at
                 FROM mdv_comentarios $where
                 ORDER BY created_at DESC"
            );
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }

    private function getStats(): array
    {
        try {
            $pdo = $this->getPDO();
            return $pdo->query(
                "SELECT COUNT(*) AS total,
                        SUM(activo=1) AS activos,
                        SUM(activo=0) AS inactivos,
                        SUM(verificado=1) AS verificados,
                        ROUND(AVG(calificacion),1) AS promedio_rating,
                        SUM(likes) AS total_likes
                 FROM mdv_comentarios"
            )->fetch();
        } catch (Exception $e) {
            return [
                'total' => 0,
                'activos' => 0,
                'inactivos' => 0,
                'verificados' => 0,
                'promedio_rating' => 0,
                'total_likes' => 0
            ];
        }
    }
}
