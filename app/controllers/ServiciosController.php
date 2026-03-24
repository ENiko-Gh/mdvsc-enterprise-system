<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Controlador de Servicios
 */

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/ServicioModel.php';

class ServiciosController extends Controller
{
    private $servicioModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->servicioModel = $this->loadModel('ServicioModel');
    }

    public function index()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR, ROLE_CONSULTA]);
        $filters = [];
        if (!empty($_GET['search'])) {
            $filters['search'] = $_GET['search'];
        }
        $servicios = $this->servicioModel->getAll($filters);
        $data = ['title' => 'Servicios', 'servicios' => $servicios];
        $this->loadView('servicios/index', $data);
    }

    public function ver()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR, ROLE_CONSULTA]);
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('index.php?controller=servicios&action=index');
        $servicio = $this->servicioModel->getById($id);
        if (!$servicio) {
            $_SESSION['error'] = 'Servicio no encontrado';
            $this->redirect('index.php?controller=servicios&action=index');
        }
        $data = ['title' => 'Detalle de Servicio', 'servicio' => $servicio];
        $this->loadView('servicios/ver', $data);
    }

    public function crear()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        $data = ['title' => 'Nuevo Servicio'];
        $this->loadView('servicios/crear', $data);
    }

    public function guardar()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=servicios&action=crear');
        }
        $datos = $this->sanitizarDatosServicio($_POST);
        $id = $this->servicioModel->create($datos);
        if ($id) {
            $_SESSION['success'] = 'Servicio creado correctamente';
            $this->redirect('index.php?controller=servicios&action=ver&id=' . $id);
        } else {
            $_SESSION['error'] = 'Error al crear el servicio';
            $this->redirect('index.php?controller=servicios&action=crear');
        }
    }

    public function editar()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('index.php?controller=servicios&action=index');
        $servicio = $this->servicioModel->getById($id);
        if (!$servicio) {
            $_SESSION['error'] = 'Servicio no encontrado';
            $this->redirect('index.php?controller=servicios&action=index');
        }
        $data = ['title' => 'Editar Servicio', 'servicio' => $servicio];
        $this->loadView('servicios/editar', $data);
    }

    public function actualizar()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=servicios&action=index');
        }
        $id = $_POST['id_servicio'] ?? null;
        if (!$id) $this->redirect('index.php?controller=servicios&action=index');
        $datos = $this->sanitizarDatosServicio($_POST);
        if ($this->servicioModel->update($id, $datos)) {
            $_SESSION['success'] = 'Servicio actualizado';
            $this->redirect('index.php?controller=servicios&action=ver&id=' . $id);
        } else {
            $_SESSION['error'] = 'Error al actualizar';
            $this->redirect('index.php?controller=servicios&action=editar&id=' . $id);
        }
    }

    public function eliminar()
    {
        $this->checkPermission([ROLE_ADMIN]);
        $id = $_GET['id'] ?? $_POST['id_servicio'] ?? null;
        if ($id) {
            $this->servicioModel->delete($id);
            $_SESSION['success'] = 'Servicio eliminado';
        }
        $this->redirect('index.php?controller=servicios&action=index');
    }

    private function sanitizarDatosServicio($post)
    {
        return [
            'nombre'               => $this->sanitize($post['nombre'] ?? ''),
            'descripcion'          => $this->sanitize($post['descripcion'] ?? ''),
            'tipo_servicio'        => $this->sanitize($post['tipo_servicio'] ?? ''),
            'costo_base'           => $post['costo_base'] ?? 0,
            'duracion_minutos'     => $post['duracion_minutos'] ?? 60,
            'capacidad_maxima'     => $post['capacidad_maxima'] ?? 1,
            'requiere_autorizacion' => isset($post['requiere_autorizacion']) ? 1 : 0,
            'observaciones'        => $this->sanitize($post['observaciones'] ?? '')
        ];
    }
}
