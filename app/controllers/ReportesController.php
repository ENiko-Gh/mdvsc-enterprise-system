<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Controlador de Reportes
 * Ubicación: app/controllers/ReportesController.php
 */

require_once APP_PATH . '/core/Controller.php';

class ReportesController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->requireAuth();
        $this->checkPermission([ROLE_ADMIN, ROLE_GESTOR]);
        $this->db = Database::getInstance();
    }

    public function index()
    {
        $this->loadView('reportes/index', ['title' => 'Reportes']);
    }

    public function citas()
    {
        $fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
        $fecha_fin    = $_GET['fecha_fin']    ?? date('Y-m-t');

        try {
            $resumen = $this->db->query(
                "SELECT estado_cita AS estado, COUNT(*) AS total FROM citas
                 WHERE fecha_cita BETWEEN :fi AND :ff
                 GROUP BY estado_cita ORDER BY total DESC"
            )->bind(':fi', $fecha_inicio)->bind(':ff', $fecha_fin)->fetchAll();

            $detalle = $this->db->query(
                "SELECT c.id_cita, c.fecha_cita AS fecha, c.hora_inicio AS hora, c.estado_cita AS estado,
                        COALESCE(p.nombre,'') AS paciente_nombre,
                        COALESCE(p.apellido,'') AS paciente_apellido,
                        COALESCE(t.nombre,'') AS terapeuta_nombre,
                        COALESCE(t.apellido,'') AS terapeuta_apellido,
                        COALESCE(s.nombre,'') AS servicio
                 FROM citas c
                 LEFT JOIN personal   p ON c.id_personal  = p.id_personal
                 LEFT JOIN terapeutas t ON c.id_terapeuta = t.id_terapeuta
                 LEFT JOIN servicios  s ON c.id_servicio  = s.id_servicio
                 WHERE c.fecha_cita BETWEEN :fi AND :ff
                 ORDER BY c.fecha_cita DESC, c.hora_inicio DESC LIMIT 500"
            )->bind(':fi', $fecha_inicio)->bind(':ff', $fecha_fin)->fetchAll();
        } catch (Exception $e) {
            $resumen = [];
            $detalle = [];
        }

        $this->loadView('reportes/citas', [
            'title'        => 'Reporte de Citas',
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin'    => $fecha_fin,
            'resumen'      => $resumen ?? [],
            'detalle'      => $detalle ?? [],
            'total'        => array_sum(array_column($resumen ?? [], 'total')),
        ]);
    }

    public function ingresos()
    {
        $mes = $_GET['mes'] ?? date('Y-m');
        $partes = explode('-', $mes);
        $anio   = $partes[0] ?? date('Y');
        $mes_n  = $partes[1] ?? date('m');
        $fecha_inicio = "$anio-$mes_n-01";
        $fecha_fin    = date('Y-m-t', strtotime($fecha_inicio));

        try {
            $por_dia = $this->db->query(
                "SELECT DATE(fecha_cita) AS dia, COUNT(*) AS total_citas,
                        SUM(estado_cita='completada') AS completadas,
                        SUM(estado_cita='cancelada')  AS canceladas
                 FROM citas WHERE fecha_cita BETWEEN :fi AND :ff
                 GROUP BY DATE(fecha_cita) ORDER BY dia ASC"
            )->bind(':fi', $fecha_inicio)->bind(':ff', $fecha_fin)->fetchAll();

            $por_servicio = $this->db->query(
                "SELECT COALESCE(s.nombre,'Sin servicio') AS servicio, COUNT(*) AS total
                 FROM citas c
                 LEFT JOIN servicios s ON c.id_servicio = s.id_servicio
                 WHERE c.fecha_cita BETWEEN :fi AND :ff AND c.estado_cita = 'completada'
                 GROUP BY s.nombre ORDER BY total DESC"
            )->bind(':fi', $fecha_inicio)->bind(':ff', $fecha_fin)->fetchAll();
        } catch (Exception $e) {
            $por_dia = [];
            $por_servicio = [];
        }

        $this->loadView('reportes/ingresos', [
            'title'        => 'Reporte de Ingresos',
            'mes'          => $mes,
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin'    => $fecha_fin,
            'por_dia'      => $por_dia ?? [],
            'por_servicio' => $por_servicio ?? [],
        ]);
    }

    // Alias 'pacientes' apunta a Personal — ambos nombres funcionan
    public function pacientes()
    {
        $this->Personal();
    }

    public function Personal()
    {
        try {
            $estadisticas = $this->db->query(
                "SELECT COUNT(*) AS total,
                        SUM(estado_personal='activo')   AS activos,
                        SUM(estado_personal='inactivo') AS inactivos,
                        SUM(estado_personal='dado_alta') AS dados_alta
                 FROM personal"
            )->fetch();

            $por_discapacidad = $this->db->query(
                "SELECT COALESCE(tipo_discapacidad,'Sin especificar') AS tipo,
                        COUNT(*) AS total,
                        ROUND(COUNT(*)*100.0/(SELECT COUNT(*) FROM personal WHERE estado_personal='activo'),2) AS porcentaje
                 FROM personal WHERE estado_personal='activo'
                 GROUP BY tipo_discapacidad ORDER BY total DESC"
            )->fetchAll();

            $por_severidad = $this->db->query(
                "SELECT COALESCE(nivel_severidad,'Sin especificar') AS nivel,
                        COUNT(*) AS total
                 FROM personal WHERE estado_personal='activo'
                 GROUP BY nivel_severidad ORDER BY total DESC"
            )->fetchAll();

            $por_genero = $this->db->query(
                "SELECT genero, COUNT(*) AS total
                 FROM personal WHERE estado_personal='activo'
                 GROUP BY genero"
            )->fetchAll();
        } catch (Exception $e) {
            $estadisticas    = ['total' => 0, 'activos' => 0, 'inactivos' => 0, 'dados_alta' => 0];
            $por_discapacidad = [];
            $por_severidad   = [];
            $por_genero      = [];
        }

        $this->loadView('reportes/Personal', [
            'title'            => 'Reporte de Personal',
            'estadisticas'     => $estadisticas,
            'por_discapacidad' => $por_discapacidad,
            'por_severidad'    => $por_severidad,
            'por_genero'       => $por_genero,
        ]);
    }
}
