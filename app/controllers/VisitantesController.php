<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Controlador de Visitantes (formulario web)
 */

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/VisitanteModel.php';

class VisitantesController extends Controller
{
    private $visitanteModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]); // solo admin y gestor pueden ver visitantes
        $this->visitanteModel = $this->loadModel('VisitanteModel');
    }

    /**
     * Listado de visitantes
     */
    public function index()
    {
        $filters = [];
        if (!empty($_GET['search'])) {
            $filters['search'] = $_GET['search'];
        }
        if (!empty($_GET['estado'])) {
            $filters['estado'] = $_GET['estado'];
        }
        $page = $_GET['page'] ?? 1;
        $perPage = 20;

        $visitantes = $this->visitanteModel->getAll($filters, $page, $perPage);
        $total = $this->visitanteModel->getTotalCount($filters);
        $totalPages = ceil($total / $perPage);

        $data = [
            'title' => 'Visitantes',
            'visitantes' => $visitantes,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'filters' => $filters
        ];
        $this->loadView('visitantes/index', $data);
    }

    /**
     * Ver detalle de un visitante
     */
    public function ver()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('index.php?controller=visitantes&action=index');
        }
        $visitante = $this->visitanteModel->getById($id);
        if (!$visitante) {
            $_SESSION['error'] = 'Visitante no encontrado';
            $this->redirect('index.php?controller=visitantes&action=index');
        }
        $data = [
            'title' => 'Detalle de Visitante',
            'visitante' => $visitante
        ];
        $this->loadView('visitantes/ver', $data);
    }

    /**
     * Formulario para editar estado y notas (solo admin/gestor)
     */
    public function editar()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('index.php?controller=visitantes&action=index');
        }
        $visitante = $this->visitanteModel->getById($id);
        if (!$visitante) {
            $_SESSION['error'] = 'Visitante no encontrado';
            $this->redirect('index.php?controller=visitantes&action=index');
        }
        $data = [
            'title' => 'Editar Visitante',
            'visitante' => $visitante
        ];
        $this->loadView('visitantes/editar', $data);
    }

    /**
     * Actualizar estado y notas
     */
    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=visitantes&action=index');
        }
        $id = $_POST['id'] ?? null;
        if (!$id) {
            $this->redirect('index.php?controller=visitantes&action=index');
        }

        $datos = [
            'estado' => $this->sanitize($_POST['estado'] ?? 'pendiente'),
            'notas_internas' => $this->sanitize($_POST['notas_internas'] ?? '')
        ];

        if ($this->visitanteModel->update($id, $datos)) {
            $_SESSION['success'] = 'Visitante actualizado correctamente';
        } else {
            $_SESSION['error'] = 'Error al actualizar';
        }
        $this->redirect('index.php?controller=visitantes&action=ver&id=' . $id);
    }

    /**
     * Eliminar visitante (solo admin)
     */
    public function eliminar()
    {
        $this->checkPermission([ROLE_ADMIN]);
        $id = $_GET['id'] ?? $_POST['id'] ?? null;
        if ($id) {
            $this->visitanteModel->delete($id);
            $_SESSION['success'] = 'Visitante eliminado';
        }
        $this->redirect('index.php?controller=visitantes&action=index');
    }
}
