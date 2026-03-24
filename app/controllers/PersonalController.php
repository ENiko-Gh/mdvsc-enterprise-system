<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Controlador de Personal
 */

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/PersonalModel.php';

class PersonalController extends Controller
{
    private $personalModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->personalModel = $this->loadModel('PersonalModel');
    }

    /**
     * Listado de personal
     */
    public function index()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR, ROLE_CONSULTA]);

        $filters = [];
        if (!empty($_GET['search'])) {
            $filters['search'] = $_GET['search'];
        }
        $personal = $this->personalModel->getAll($filters);
        $data = [
            'title' => 'Personal',
            'personal' => $personal
        ];
        $this->loadView('personal/index', $data);
    }

    /**
     * Ver detalle de un miembro del personal
     */
    public function ver()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR, ROLE_CONSULTA]);

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('index.php?controller=personal&action=index');
        }

        $personal = $this->personalModel->getById($id);
        if (!$personal) {
            $_SESSION['error'] = 'Personal no encontrado';
            $this->redirect('index.php?controller=personal&action=index');
        }

        $data = [
            'title' => 'Detalle de Personal',
            'personal' => $personal
        ];
        $this->loadView('personal/ver', $data);
    }

    /**
     * Formulario para nuevo personal
     */
    public function crear()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);

        $data = ['title' => 'Nuevo Personal'];
        $this->loadView('personal/crear', $data);
    }

    /**
     * Guardar nuevo personal
     */
    public function guardar()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=personal&action=crear');
        }

        $datos = $this->sanitizarDatosPersonal($_POST);

        // Generar código automático si no viene
        if (empty($datos['codigo_personal'])) {
            $datos['codigo_personal'] = $this->personalModel->generateCodigo();
        }

        $id = $this->personalModel->create($datos);
        if ($id) {
            $_SESSION['success'] = 'Personal creado correctamente';
            $this->redirect('index.php?controller=personal&action=ver&id=' . $id);
        } else {
            $_SESSION['error'] = 'Error al crear el personal';
            $this->redirect('index.php?controller=personal&action=crear');
        }
    }

    /**
     * Formulario para editar personal
     */
    public function editar()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('index.php?controller=personal&action=index');
        }

        $personal = $this->personalModel->getById($id);
        if (!$personal) {
            $_SESSION['error'] = 'Personal no encontrado';
            $this->redirect('index.php?controller=personal&action=index');
        }

        $data = [
            'title' => 'Editar Personal',
            'personal' => $personal
        ];
        $this->loadView('personal/editar', $data);
    }

    /**
     * Actualizar datos de personal
     */
    public function actualizar()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=personal&action=index');
        }

        $id = $_POST['id_personal'] ?? null;
        if (!$id) {
            $this->redirect('index.php?controller=personal&action=index');
        }

        $datos = $this->sanitizarDatosPersonal($_POST);

        if ($this->personalModel->update($id, $datos)) {
            $_SESSION['success'] = 'Personal actualizado correctamente';
            $this->redirect('index.php?controller=personal&action=ver&id=' . $id);
        } else {
            $_SESSION['error'] = 'Error al actualizar el personal';
            $this->redirect('index.php?controller=personal&action=editar&id=' . $id);
        }
    }

    /**
     * Eliminar personal (solo admin)
     */
    public function eliminar()
    {
        $this->checkPermission([ROLE_ADMIN]);

        $id = $_GET['id'] ?? $_POST['id_personal'] ?? null;
        if ($id) {
            $this->personalModel->delete($id);
            $_SESSION['success'] = 'Personal eliminado correctamente';
        }
        $this->redirect('index.php?controller=personal&action=index');
    }

    /**
     * Sanitizar datos del personal
     */
    private function sanitizarDatosPersonal($post)
    {
        return [
            'codigo_personal'   => $this->sanitize($post['codigo_personal'] ?? ''),
            'nombre'            => $this->sanitize($post['nombre'] ?? ''),
            'apellido'          => $this->sanitize($post['apellido'] ?? ''),
            'fecha_nacimiento'  => $post['fecha_nacimiento'] ?? '',
            'edad'              => $post['edad'] ?? 0,
            'genero'            => $post['genero'] ?? '',
            'telefono'          => $this->sanitize($post['telefono'] ?? ''),
            'email'             => $this->sanitize($post['email'] ?? ''),
            'direccion'         => $this->sanitize($post['direccion'] ?? ''),
            'ciudad'            => $this->sanitize($post['ciudad'] ?? ''),
            'estado_usa'        => $this->sanitize($post['estado_usa'] ?? ''),
            'area_trabajo' => $this->sanitize($post['area_trabajo'] ?? ''),
            'diagnostico_principal' => $this->sanitize($post['diagnostico_principal'] ?? ''),
            'contacto_emergencia' => $this->sanitize($post['contacto_emergencia'] ?? ''),
            'telefono_emergencia' => $this->sanitize($post['telefono_emergencia'] ?? '')
        ];
    }
}
