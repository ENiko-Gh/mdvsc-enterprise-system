<?php
require_once APP_PATH . '/models/VisitanteModel.php';

class DashboardModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getEstadisticasGenerales()
    {
        $this->db->setSessionVariable('fecha_hoy', date('Y-m-d'));
        $sql = "SELECT 
                (SELECT COUNT(*) FROM personal WHERE estado_personal = 'activo') as total_pacientes,
                (SELECT COUNT(*) FROM terapeutas WHERE estado = 'activo') as total_terapeutas,
                (SELECT COUNT(*) FROM citas WHERE fecha_cita = @fecha_hoy AND estado_cita IN ('programada','confirmada','en_progreso')) as citas_hoy,
                (SELECT COUNT(*) FROM citas WHERE fecha_cita = @fecha_hoy AND estado_cita = 'completada') as citas_completadas_hoy,
                (SELECT COUNT(*) FROM servicios WHERE estado = 'activo') as servicios_activos,
                (SELECT COUNT(*) FROM inscripciones WHERE estado_inscripcion = 'activa') as inscripciones_activas";
        return $this->db->query($sql)->fetch();
    }

    public function getCitasHoy()
    {
        $sql = "SELECT c.*, CONCAT(p.nombre,' ',p.apellido) as Personal, p.codigo_personal as codigo_paciente,
                       CONCAT(t.nombre,' ',t.apellido) as terapeuta, s.nombre as servicio, i.nombre as instalacion
                FROM citas c
                INNER JOIN personal p ON c.id_personal = p.id_personal
                INNER JOIN terapeutas t ON c.id_terapeuta = t.id_terapeuta
                INNER JOIN servicios s ON c.id_servicio = s.id_servicio
                INNER JOIN instalaciones i ON c.id_instalacion = i.id_instalacion
                WHERE c.fecha_cita = CURDATE() AND c.estado_cita IN ('programada','confirmada','en_progreso')
                ORDER BY c.hora_inicio";
        return $this->db->query($sql)->fetchAll();
    }

    public function getProximasCitas($limit = 10)
    {
        $sql = "SELECT c.fecha_cita, c.hora_inicio, c.estado_cita,
                       CONCAT(p.nombre,' ',p.apellido) as Personal,
                       CONCAT(t.nombre,' ',t.apellido) as terapeuta,
                       s.nombre as servicio
                FROM citas c
                INNER JOIN personal p ON c.id_personal = p.id_personal
                INNER JOIN terapeutas t ON c.id_terapeuta = t.id_terapeuta
                INNER JOIN servicios s ON c.id_servicio = s.id_servicio
                WHERE c.fecha_cita BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                AND c.estado_cita IN ('programada','confirmada')
                ORDER BY c.fecha_cita, c.hora_inicio
                LIMIT :limit";
        return $this->db->query($sql)->bind(':limit', $limit, PDO::PARAM_INT)->fetchAll();
    }

    public function getEstadisticasAsistenciaMensual()
    {
        $sql = "SELECT DATE_FORMAT(fecha_cita, '%Y-%m') as mes,
                       COUNT(*) as total_citas,
                       SUM(CASE WHEN estado_cita = 'completada' THEN 1 ELSE 0 END) as completadas,
                       SUM(CASE WHEN estado_cita = 'cancelada' THEN 1 ELSE 0 END) as canceladas,
                       SUM(CASE WHEN estado_cita = 'no_asistio' THEN 1 ELSE 0 END) as inasistencias,
                       ROUND(SUM(CASE WHEN estado_cita = 'completada' THEN 1 ELSE 0 END)*100.0/COUNT(*),2) as porcentaje_asistencia
                FROM citas
                WHERE fecha_cita >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                GROUP BY DATE_FORMAT(fecha_cita, '%Y-%m')
                ORDER BY mes DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getServiciosMasDemandados($limit = 5)
    {
        $sql = "SELECT s.nombre as servicio, s.tipo_servicio,
                       COUNT(DISTINCT i.id_inscripcion) as inscripciones,
                       COUNT(c.id_cita) as citas_programadas,
                       SUM(CASE WHEN c.estado_cita = 'completada' THEN 1 ELSE 0 END) as sesiones_completadas
                FROM servicios s
                LEFT JOIN inscripciones i ON s.id_servicio = i.id_servicio AND i.estado_inscripcion = 'activa'
                LEFT JOIN citas c ON s.id_servicio = c.id_servicio
                WHERE s.estado = 'activo'
                GROUP BY s.id_servicio
                ORDER BY inscripciones DESC, sesiones_completadas DESC
                LIMIT :limit";
        return $this->db->query($sql)->bind(':limit', $limit, PDO::PARAM_INT)->fetchAll();
    }

    public function getDistribucionAreasTrabajo()
    {
        $sql = "SELECT
                    COALESCE(tipo_discapacidad, 'Sin especificar') AS area_trabajo,
                    COUNT(*) AS cantidad,
                    ROUND(COUNT(*) * 100.0 /
                        (SELECT COUNT(*) FROM personal WHERE estado_personal = 'activo'), 2
                    ) AS porcentaje
                FROM personal
                WHERE estado_personal = 'activo'
                GROUP BY tipo_discapacidad
                ORDER BY cantidad DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getOcupacionInstalaciones()
    {
        $sql = "SELECT * FROM v_ocupacion_instalaciones ORDER BY porcentaje_ocupacion DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getIngresosMes()
    {
        $fechaInicio = date('Y-m-01');
        $fechaFin = date('Y-m-t');
        $sqlTotal = "SELECT SUM(costo_sesion) as total FROM citas WHERE pago_realizado=1 AND fecha_cita BETWEEN :inicio AND :fin";
        $total = $this->db->query($sqlTotal)->bind(':inicio', $fechaInicio)->bind(':fin', $fechaFin)->fetch()['total'] ?? 0;
        $sqlSeguros = "SELECT SUM(costo_sesion) as seguros FROM citas WHERE pago_realizado=1 AND metodo_pago='Seguro' AND fecha_cita BETWEEN :inicio AND :fin";
        $seguros = $this->db->query($sqlSeguros)->bind(':inicio', $fechaInicio)->bind(':fin', $fechaFin)->fetch()['seguros'] ?? 0;
        return ['total' => $total, 'seguros' => $seguros, 'copagos' => $total - $seguros];
    }

    public function getAlertas()
    {
        $alertas = [];
        $citasPendientes = $this->db->query("SELECT COUNT(*) as count FROM citas WHERE fecha_cita BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 2 DAY) AND estado_cita='programada'")->fetch()['count'];
        if ($citasPendientes) $alertas[] = ['tipo' => 'warning', 'mensaje' => "$citasPendientes citas pendientes de confirmación", 'icono' => 'fa-calendar-check'];
        $evaluaciones = $this->db->query("SELECT COUNT(DISTINCT p.id_personal) as count FROM personal p LEFT JOIN evaluaciones e ON p.id_personal=e.id_personal AND e.fecha_evaluacion>=DATE_SUB(CURDATE(), INTERVAL 90 DAY) WHERE p.estado_personal='activo' AND e.id_evaluacion IS NULL")->fetch()['count'];
        if ($evaluaciones) $alertas[] = ['tipo' => 'info', 'mensaje' => "$evaluaciones Personal requieren evaluación trimestral", 'icono' => 'fa-clipboard-check'];
        $horarios = $this->db->query("SELECT COUNT(*) as count FROM horarios WHERE cupo_ocupado >= (cupo_maximo * 0.9) AND estado='activo'")->fetch()['count'];
        if ($horarios) $alertas[] = ['tipo' => 'warning', 'mensaje' => "$horarios horarios con ocupación >90%", 'icono' => 'fa-users'];
        return $alertas;
    }

    public function getActividadReciente($limit = 10)
    {
        $sql = "SELECT a.accion, a.tabla_afectada, a.descripcion, a.fecha_accion, u.nombre_completo as usuario
                FROM auditoria_logs a LEFT JOIN usuarios_sistema u ON a.id_usuario = u.id_usuario
                ORDER BY a.fecha_accion DESC LIMIT :limit";
        return $this->db->query($sql)->bind(':limit', $limit, PDO::PARAM_INT)->fetchAll();
    }

    // ========== MÉTODOS PARA VISITANTES ==========
    public function getVisitantesPendientes($limit = 5)
    {
        $visitanteModel = new VisitanteModel();
        return $visitanteModel->getPendientes($limit);
    }

    public function countVisitantesPendientes()
    {
        $visitanteModel = new VisitanteModel();
        return $visitanteModel->getPendientesCount();
    }
}
