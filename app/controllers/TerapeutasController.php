<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Controlador de Terapeutas
 */

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/TerapeutaModel.php';

class TerapeutasController extends Controller
{
    private $terapeutaModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->terapeutaModel = $this->loadModel('TerapeutaModel');
    }

    public function index()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR, ROLE_CONSULTA]);
        $filters = [];
        if (!empty($_GET['search'])) {
            $filters['search'] = $_GET['search'];
        }
        $terapeutas = $this->terapeutaModel->getAll($filters);
        $data = ['title' => 'Terapeutas', 'terapeutas' => $terapeutas];
        $this->loadView('terapeutas/index', $data);
    }

    public function ver()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR, ROLE_CONSULTA]);
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('index.php?controller=terapeutas&action=index');
        $terapeuta = $this->terapeutaModel->getById($id);
        if (!$terapeuta) {
            $_SESSION['error'] = 'Terapeuta no encontrado';
            $this->redirect('index.php?controller=terapeutas&action=index');
        }
        $data = ['title' => 'Detalle de Terapeuta', 'terapeuta' => $terapeuta];
        $this->loadView('terapeutas/ver', $data);
    }

    public function crear()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        $data = ['title' => 'Nuevo Terapeuta'];
        $this->loadView('terapeutas/crear', $data);
    }

    public function guardar()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=terapeutas&action=crear');
        }
        $datos = $this->sanitizarDatosTerapeuta($_POST);
        // Generar código
        if (empty($datos['codigo_terapeuta'])) {
            $datos['codigo_terapeuta'] = $this->terapeutaModel->generateCodigo();
        }
        $id = $this->terapeutaModel->create($datos);
        if ($id) {
            $_SESSION['success'] = 'Terapeuta creado correctamente';
            $this->redirect('index.php?controller=terapeutas&action=ver&id=' . $id);
        } else {
            $_SESSION['error'] = 'Error al crear el terapeuta';
            $this->redirect('index.php?controller=terapeutas&action=crear');
        }
    }

    public function editar()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('index.php?controller=terapeutas&action=index');
        $terapeuta = $this->terapeutaModel->getById($id);
        if (!$terapeuta) {
            $_SESSION['error'] = 'Terapeuta no encontrado';
            $this->redirect('index.php?controller=terapeutas&action=index');
        }
        $data = ['title' => 'Editar Terapeuta', 'terapeuta' => $terapeuta];
        $this->loadView('terapeutas/editar', $data);
    }

    public function actualizar()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=terapeutas&action=index');
        }
        $id = $_POST['id_terapeuta'] ?? null;
        if (!$id) $this->redirect('index.php?controller=terapeutas&action=index');
        $datos = $this->sanitizarDatosTerapeuta($_POST);
        if ($this->terapeutaModel->update($id, $datos)) {
            $_SESSION['success'] = 'Terapeuta actualizado';
            $this->redirect('index.php?controller=terapeutas&action=ver&id=' . $id);
        } else {
            $_SESSION['error'] = 'Error al actualizar';
            $this->redirect('index.php?controller=terapeutas&action=editar&id=' . $id);
        }
    }

    public function eliminar()
    {
        $this->checkPermission([ROLE_ADMIN]);
        $id = $_GET['id'] ?? $_POST['id_terapeuta'] ?? null;
        if ($id) {
            $this->terapeutaModel->delete($id);
            $_SESSION['success'] = 'Terapeuta eliminado';
        }
        $this->redirect('index.php?controller=terapeutas&action=index');
    }

    private function sanitizarDatosTerapeuta($post)
    {
        return [
            'codigo_terapeuta'  => $this->sanitize($post['codigo_terapeuta'] ?? ''),
            'nombre'            => $this->sanitize($post['nombre'] ?? ''),
            'apellido'          => $this->sanitize($post['apellido'] ?? ''),
            'fecha_nacimiento'  => $post['fecha_nacimiento'] ?? '',
            'genero'            => $post['genero'] ?? '',
            'telefono'          => $this->sanitize($post['telefono'] ?? ''),
            'email'             => $this->sanitize($post['email'] ?? ''),
            'direccion'         => $this->sanitize($post['direccion'] ?? ''),
            'especialidad'      => $this->sanitize($post['especialidad'] ?? ''),
            'numero_licencia'   => $this->sanitize($post['numero_licencia'] ?? ''),
            'fecha_contratacion' => $post['fecha_contratacion'] ?? '',
            'horario_trabajo'   => $this->sanitize($post['horario_trabajo'] ?? ''),
            'observaciones'     => $this->sanitize($post['observaciones'] ?? '')
        ];
    }
}
