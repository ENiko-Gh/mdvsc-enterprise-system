<?php
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/DashboardModel.php';

class DashboardController extends Controller
{
    private $dashboardModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->dashboardModel = $this->loadModel('DashboardModel');
    }

    public function index()
    {
        $data = [
            'title'            => 'Dashboard - ' . APP_NAME,
            'estadisticas'     => $this->dashboardModel->getEstadisticasGenerales(),
            'citas_hoy'        => $this->dashboardModel->getCitasHoy(),
            'proximas_citas'   => $this->dashboardModel->getProximasCitas(5),
            'alertas'          => $this->dashboardModel->getAlertas(),
            'actividad_reciente' => $this->dashboardModel->getActividadReciente(8),
        ];

        if ($_SESSION['user_role'] === ROLE_ADMIN) {
            $data['servicios_demandados']       = $this->dashboardModel->getServiciosMasDemandados(5);
            $data['distribucion_discapacidades'] = $this->dashboardModel->getDistribucionAreasTrabajo(); // método real
            $data['ingresos_mes']               = $this->dashboardModel->getIngresosMes();
        }

        if (in_array($_SESSION['user_role'], [ROLE_ADMIN, ROLE_GESTOR])) {
            $data['visitantes_pendientes']       = $this->dashboardModel->getVisitantesPendientes(5);
            $data['total_visitantes_pendientes'] = $this->dashboardModel->countVisitantesPendientes();
        }

        $this->loadView('dashboard/index', $data);
    }

    public function getEstadisticasGraficos()
    {
        $tipo = $_GET['tipo'] ?? 'asistencia';

        switch ($tipo) {
            case 'asistencia':
                $data = $this->dashboardModel->getEstadisticasAsistenciaMensual();
                break;
            case 'servicios':
                $data = $this->dashboardModel->getServiciosMasDemandados(10);
                break;
            case 'discapacidades':
                $data = $this->dashboardModel->getDistribucionAreasTrabajo(); // método real
                break;
            case 'ocupacion':
                $data = $this->dashboardModel->getOcupacionInstalaciones();
                break;
            default:
                $data = [];
        }

        $this->jsonResponse($data);
    }

    public function cvs()
    {
        // Solo admin y gestor pueden ver los CVs
        $this->requireRole([ROLE_ADMIN, ROLE_GESTOR]);

        $data = [
            'title' => 'CVs Recibidos - ' . APP_NAME,
        ];

        $this->loadView('dashboard/cvs', $data);
    }
}
