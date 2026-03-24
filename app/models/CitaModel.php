<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Modelo de Cita - Versión Corregida
 */

class CitaModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Obtener citas por fecha (Usado por el Index del Controlador)
     */
    public function getByFecha($fecha)
    {
        $sql = "SELECT c.*, 
                       CONCAT(p.nombre, ' ', p.apellido) as Personal,
                       p.codigo_personal as codigo_paciente,
                       CONCAT(t.nombre, ' ', t.apellido) as terapeuta,
                       s.nombre as servicio,
                       i.nombre as instalacion,
                       c.modalidad
                FROM citas c
                INNER JOIN personal p ON c.id_personal = p.id_personal
                INNER JOIN terapeutas t ON c.id_terapeuta = t.id_terapeuta
                INNER JOIN servicios s ON c.id_servicio = s.id_servicio
                INNER JOIN instalaciones i ON c.id_instalacion = i.id_instalacion
                WHERE c.fecha_cita = :fecha
                ORDER BY c.hora_inicio";

        return $this->db->query($sql)->bind(':fecha', $fecha)->fetchAll();
    }

    /**
     * Crear nueva cita
     */
    public function create($data)
    {
        // Mapeo de IDs para compatibilidad
        $id_personal = $data['id_personal'] ?? $data['id_paciente'] ?? null;
        $id_instalacion = $data['id_instalacion'] ?? $data['id_consultorio'] ?? 1;

        if (!$id_personal) return false;

        if (empty($data['codigo_cita'])) {
            $data['codigo_cita'] = $this->generateCodigo();
        }

        $sql = "INSERT INTO citas (
                    codigo_cita, id_personal, id_terapeuta, id_servicio, id_instalacion,
                    fecha_cita, hora_inicio, hora_fin, duracion_minutos, estado_cita,
                    modalidad, motivo_consulta, costo_sesion, pago_realizado, metodo_pago,
                    observaciones
                ) VALUES (
                    :codigo, :personal, :terapeuta, :servicio, :instalacion,
                    :fecha, :hora_inicio, :hora_fin, :duracion, :estado,
                    :modalidad, :motivo, :costo, :pagado, :metodo,
                    :observaciones
                )";

        return $this->db->query($sql)
            ->bind(':codigo', $data['codigo_cita'])
            ->bind(':personal', $id_personal)
            ->bind(':terapeuta', $data['id_terapeuta'])
            ->bind(':servicio', $data['id_servicio'])
            ->bind(':instalacion', $id_instalacion)
            ->bind(':fecha', $data['fecha_cita'])
            ->bind(':hora_inicio', $data['hora_inicio'])
            ->bind(':hora_fin', $data['hora_fin'])
            ->bind(':duracion', $data['duracion_minutos'] ?? null)
            ->bind(':estado', $data['estado_cita'] ?? 'programada')
            ->bind(':modalidad', $data['modalidad'] ?? 'Presencial')
            ->bind(':motivo', $data['motivo_consulta'] ?? null)
            ->bind(':costo', $data['costo_sesion'] ?? 0)
            ->bind(':pagado', $data['pago_realizado'] ?? 0)
            ->bind(':metodo', $data['metodo_pago'] ?? null)
            ->bind(':observaciones', $data['observaciones'] ?? null)
            ->execute() ? $this->db->lastInsertId() : false;
    }

    /**
     * Generar código de cita
     */
    public function generateCodigo()
    {
        $fecha = date('Ymd');
        $sql = "SELECT COUNT(*) as total FROM citas WHERE DATE(fecha_cita) = CURDATE()";
        $result = $this->db->query($sql)->fetch();
        $siguiente = ($result['total'] ?? 0) + 1;
        return 'CIT-' . $fecha . '-' . str_pad($siguiente, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Obtener cita por ID
     */
    public function getById($id)
    {
        $sql = "SELECT c.*, 
                       CONCAT(p.nombre, ' ', p.apellido) as personal_nombre,
                       CONCAT(t.nombre, ' ', t.apellido) as terapeuta_nombre,
                       s.nombre as servicio_nombre
                FROM citas c
                INNER JOIN personal p ON c.id_personal = p.id_personal
                INNER JOIN terapeutas t ON c.id_terapeuta = t.id_terapeuta
                INNER JOIN servicios s ON c.id_servicio = s.id_servicio
                WHERE c.id_cita = :id";

        return $this->db->query($sql)->bind(':id', $id)->fetch();
    }
} // Llave final de la clase