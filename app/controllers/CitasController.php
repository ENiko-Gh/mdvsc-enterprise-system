<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Controlador de Citas
 */

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/CitaModel.php';
require_once APP_PATH . '/models/PersonalModel.php';
require_once APP_PATH . '/models/TerapeutaModel.php';
require_once APP_PATH . '/models/ServicioModel.php';

class CitasController extends Controller
{
    private $citaModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->citaModel = $this->loadModel('CitaModel');
    }

    public function index()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR, ROLE_CONSULTA]);
        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        $citas = $this->citaModel->getByFecha($fecha);
        $data = ['title' => 'Citas', 'citas' => $citas, 'fecha' => $fecha];
        $this->loadView('citas/index', $data);
    }

    public function ver()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR, ROLE_CONSULTA]);
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('index.php?controller=citas&action=index');
        $cita = $this->citaModel->getById($id);
        if (!$cita) {
            $_SESSION['error'] = 'Cita no encontrada';
            $this->redirect('index.php?controller=citas&action=index');
        }
        $data = ['title' => 'Detalle de Cita', 'cita' => $cita];
        $this->loadView('citas/ver', $data);
    }

    public function crear()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        $personalModel = $this->loadModel('PersonalModel');
        $terapeutaModel = $this->loadModel('TerapeutaModel');
        $servicioModel = $this->loadModel('ServicioModel');

        $data = [
            'title' => 'Nueva Cita',
            'Personal' => $personalModel->getAllActivos(),
            'terapeutas' => $terapeutaModel->getAllActivos(),
            'servicios' => $servicioModel->getAllActivos()
        ];
        $this->loadView('citas/crear', $data);
    }

    public function guardar()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=citas&action=crear');
        }
        $datos = $this->sanitizarDatosCita($_POST);
        // Generar código si no viene
        if (empty($datos['codigo_cita'])) {
            $datos['codigo_cita'] = $this->citaModel->generateCodigo();
        }
        $id = $this->citaModel->create($datos);
        if ($id) {
            $_SESSION['success'] = 'Cita creada correctamente';
            $this->redirect('index.php?controller=citas&action=ver&id=' . $id);
        } else {
            $_SESSION['error'] = 'Error al crear la cita';
            $this->redirect('index.php?controller=citas&action=crear');
        }
    }

    public function editar()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('index.php?controller=citas&action=index');
        $cita = $this->citaModel->getById($id);
        if (!$cita) {
            $_SESSION['error'] = 'Cita no encontrada';
            $this->redirect('index.php?controller=citas&action=index');
        }
        $personalModel = $this->loadModel('PersonalModel');
        $terapeutaModel = $this->loadModel('TerapeutaModel');
        $servicioModel = $this->loadModel('ServicioModel');

        $data = [
            'title' => 'Editar Cita',
            'cita' => $cita,
            'Personal' => $personalModel->getAllActivos(),
            'terapeutas' => $terapeutaModel->getAllActivos(),
            'servicios' => $servicioModel->getAllActivos()
        ];
        $this->loadView('citas/editar', $data);
    }

    public function actualizar()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=citas&action=index');
        }
        $id = $_POST['id_cita'] ?? null;
        if (!$id) $this->redirect('index.php?controller=citas&action=index');
        $datos = $this->sanitizarDatosCita($_POST);
        if ($this->citaModel->update($id, $datos)) {
            $_SESSION['success'] = 'Cita actualizada';
            $this->redirect('index.php?controller=citas&action=ver&id=' . $id);
        } else {
            $_SESSION['error'] = 'Error al actualizar';
            $this->redirect('index.php?controller=citas&action=editar&id=' . $id);
        }
    }

    public function cancelar()
    {
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        $id = $_GET['id'] ?? $_POST['id_cita'] ?? null;
        if ($id) {
            $this->citaModel->cambiarEstado($id, 'cancelada');
            $_SESSION['success'] = 'Cita cancelada';
        }
        $this->redirect('index.php?controller=citas&action=ver&id=' . $id);
    }

    public function eliminar()
    {
        $this->checkPermission([ROLE_ADMIN]);
        $id = $_GET['id'] ?? $_POST['id_cita'] ?? null;
        if ($id) {
            $this->citaModel->delete($id);
            $_SESSION['success'] = 'Cita eliminada';
        }
        $this->redirect('index.php?controller=citas&action=index');
    }

    private function sanitizarDatosCita($post)
    {
        return [
            'codigo_cita'      => $this->sanitize($post['codigo_cita'] ?? ''),
            // CAMBIO: Cambiamos 'id_paciente' por 'id_personal'
            'id_personal'      => $post['id_personal'] ?? $post['id_paciente'] ?? 0,
            'id_terapeuta'     => $post['id_terapeuta'] ?? 0,
            'id_servicio'      => $post['id_servicio'] ?? 0,
            // Asegúrate de incluir la instalación también
            'id_instalacion'   => $post['id_instalacion'] ?? $post['id_consultorio'] ?? 1,
            'fecha_cita'       => $post['fecha_cita'] ?? '',
            'hora_inicio'      => $post['hora_inicio'] ?? '',
            'hora_fin'         => $post['hora_fin'] ?? '',
            'modalidad'        => $this->sanitize($post['modalidad'] ?? 'Presencial'),
            'motivo_consulta'  => $this->sanitize($post['motivo_consulta'] ?? ''),
            'costo_sesion'     => $post['costo_sesion'] ?? 0,
            'pago_realizado'   => isset($post['pago_realizado']) ? 1 : 0,
            'metodo_pago'      => $this->sanitize($post['metodo_pago'] ?? ''),
            'observaciones'    => $this->sanitize($post['observaciones'] ?? '')
        ];
    }
}
