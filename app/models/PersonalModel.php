<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Modelo de Personal — corregido: area_trabajo → tipo_discapacidad
 * Ubicación: app/models/PersonalModel.php
 */
class PersonalModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll($filters = [], $page = 1, $perPage = 20)
    {
        $offset = ($page - 1) * $perPage;
        $where  = ["p.estado_personal = 'activo'"];
        $params = [];

        if (!empty($filters['search'])) {
            $where[]           = "(p.nombre LIKE :search OR p.apellido LIKE :search OR p.codigo_personal LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['area_trabajo'])) {
            $where[]       = "p.tipo_discapacidad = :tipo";
            $params[':tipo'] = $filters['area_trabajo'];
        }

        $whereClause = implode(' AND ', $where);
        $sql = "SELECT p.*,
                    COUNT(DISTINCT i.id_inscripcion) AS servicios_activos,
                    COUNT(DISTINCT c.id_cita)        AS total_citas,
                    MAX(c.fecha_cita)                AS ultima_cita
                FROM personal p
                LEFT JOIN inscripciones i ON p.id_personal = i.id_personal AND i.estado_inscripcion = 'activa'
                LEFT JOIN citas c         ON p.id_personal = c.id_personal
                WHERE $whereClause
                GROUP BY p.id_personal
                ORDER BY p.fecha_registro DESC
                LIMIT :limit OFFSET :offset";

        $query = $this->db->query($sql);
        foreach ($params as $key => $value) $query->bind($key, $value);
        $query->bind(':limit', $perPage, PDO::PARAM_INT)
            ->bind(':offset', $offset, PDO::PARAM_INT);
        return $query->fetchAll();
    }

    public function getAllActivos()
    {
        return $this->db->query(
            "SELECT id_personal, CONCAT(nombre,' ',apellido) AS nombre_completo, codigo_personal
             FROM personal WHERE estado_personal = 'activo' ORDER BY nombre, apellido"
        )->fetchAll();
    }

    public function getById($id)
    {
        return $this->db->query("SELECT p.* FROM personal p WHERE p.id_personal = :id")
            ->bind(':id', $id)->fetch();
    }

    public function getEstadisticas()
    {
        return $this->db->query(
            "SELECT COUNT(*) AS total_personal,
                    SUM(tipo_discapacidad IS NOT NULL AND tipo_discapacidad != '') AS con_discapacidad,
                    COUNT(DISTINCT tipo_discapacidad) AS tipos_discapacidad,
                    AVG(edad) AS edad_promedio,
                    SUM(genero = 'M') AS masculinos,
                    SUM(genero = 'F') AS femeninos
             FROM personal WHERE estado_personal = 'activo'"
        )->fetch();
    }

    public function getEstadisticasPersonal($idPersonal)
    {
        $r = $this->db->query(
            "SELECT COUNT(c.id_cita) AS total_citas,
                    SUM(c.estado_cita = 'completada') AS citas_completadas,
                    ROUND(SUM(c.estado_cita='completada')*100.0/NULLIF(COUNT(c.id_cita),0),2) AS porcentaje_asistencia,
                    MAX(c.fecha_cita) AS ultima_cita,
                    MIN(c.fecha_cita) AS primera_cita
             FROM citas c WHERE c.id_personal = :id"
        )->bind(':id', $idPersonal)->fetch();
        return $r ?: [
            'total_citas' => 0,
            'citas_completadas' => 0,
            'porcentaje_asistencia' => 0,
            'ultima_cita' => null,
            'primera_cita' => null
        ];
    }

    public function create($data)
    {
        $sql = "INSERT INTO personal (
                    codigo_personal, nombre, apellido, fecha_nacimiento, edad, genero,
                    tipo_sangre, alergias, telefono, email, direccion, ciudad, estado_usa,
                    codigo_postal, contacto_emergencia, telefono_emergencia, relacion_emergencia,
                    diagnostico_principal, tipo_discapacidad, nivel_severidad, fecha_diagnostico,
                    requiere_apoyo_24h, seguro_medico, numero_poliza, estado_personal
                ) VALUES (
                    :codigo, :nombre, :apellido, :fecha_nac, :edad, :genero,
                    :tipo_sangre, :alergias, :telefono, :email, :direccion, :ciudad, :estado_usa,
                    :cp, :contacto_emerg, :tel_emerg, :relacion_emerg,
                    :diagnostico, :tipo_disc, :severidad, :fecha_diag,
                    :apoyo_24h, :seguro, :poliza, 'activo'
                )";

        $this->db->query($sql)
            ->bind(':codigo',         $data['codigo_personal'])
            ->bind(':nombre',         $data['nombre'])
            ->bind(':apellido',       $data['apellido'])
            ->bind(':fecha_nac',      $data['fecha_nacimiento'])
            ->bind(':edad',           $data['edad'])
            ->bind(':genero',         $data['genero'])
            ->bind(':tipo_sangre',    $data['tipo_sangre']         ?? null)
            ->bind(':alergias',       $data['alergias']            ?? null)
            ->bind(':telefono',       $data['telefono'])
            ->bind(':email',          $data['email']               ?? null)
            ->bind(':direccion',      $data['direccion'])
            ->bind(':ciudad',         $data['ciudad'])
            ->bind(':estado_usa',     $data['estado_usa'])
            ->bind(':cp',             $data['codigo_postal']       ?? null)
            ->bind(':contacto_emerg', $data['contacto_emergencia'])
            ->bind(':tel_emerg',      $data['telefono_emergencia'])
            ->bind(':relacion_emerg', $data['relacion_emergencia'])
            ->bind(':diagnostico',    $data['diagnostico_principal'])
            ->bind(':tipo_disc',      $data['tipo_discapacidad']   ?? $data['area_trabajo'] ?? null)
            ->bind(':severidad',      $data['nivel_severidad']     ?? null)
            ->bind(':fecha_diag',     $data['fecha_diagnostico']   ?? null)
            ->bind(':apoyo_24h',      $data['requiere_apoyo_24h']  ?? 0)
            ->bind(':seguro',         $data['seguro_medico']       ?? null)
            ->bind(':poliza',         $data['numero_poliza']       ?? null)
            ->execute();

        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        return $this->db->query(
            "UPDATE personal SET
                nombre=:nombre, apellido=:apellido, fecha_nacimiento=:fecha_nac,
                edad=:edad, genero=:genero, tipo_sangre=:tipo_sangre,
                alergias=:alergias, telefono=:telefono, email=:email,
                direccion=:direccion, ciudad=:ciudad, estado_usa=:estado_usa,
                codigo_postal=:cp, contacto_emergencia=:contacto_emerg,
                telefono_emergencia=:tel_emerg, relacion_emergencia=:relacion_emerg,
                diagnostico_principal=:diagnostico, tipo_discapacidad=:tipo_disc,
                nivel_severidad=:severidad, seguro_medico=:seguro,
                numero_poliza=:poliza, notas_medicas=:notas
             WHERE id_personal=:id"
        )
            ->bind(':id',             $id)
            ->bind(':nombre',         $data['nombre'])
            ->bind(':apellido',       $data['apellido'])
            ->bind(':fecha_nac',      $data['fecha_nacimiento'])
            ->bind(':edad',           $data['edad'])
            ->bind(':genero',         $data['genero'])
            ->bind(':tipo_sangre',    $data['tipo_sangre']         ?? null)
            ->bind(':alergias',       $data['alergias']            ?? null)
            ->bind(':telefono',       $data['telefono'])
            ->bind(':email',          $data['email']               ?? null)
            ->bind(':direccion',      $data['direccion'])
            ->bind(':ciudad',         $data['ciudad'])
            ->bind(':estado_usa',     $data['estado_usa'])
            ->bind(':cp',             $data['codigo_postal']       ?? null)
            ->bind(':contacto_emerg', $data['contacto_emergencia'])
            ->bind(':tel_emerg',      $data['telefono_emergencia'])
            ->bind(':relacion_emerg', $data['relacion_emergencia'])
            ->bind(':diagnostico',    $data['diagnostico_principal'])
            ->bind(':tipo_disc',      $data['tipo_discapacidad']   ?? $data['area_trabajo'] ?? null)
            ->bind(':severidad',      $data['nivel_severidad']     ?? null)
            ->bind(':seguro',         $data['seguro_medico']       ?? null)
            ->bind(':poliza',         $data['numero_poliza']       ?? null)
            ->bind(':notas',          $data['notas_medicas']       ?? null)
            ->execute();
    }

    public function cambiarEstado($id, $estado)
    {
        return $this->db->query("UPDATE personal SET estado_personal=:estado WHERE id_personal=:id")
            ->bind(':id', $id)->bind(':estado', $estado)->execute();
    }

    public function delete($id)
    {
        return $this->db->query("DELETE FROM personal WHERE id_personal=:id")
            ->bind(':id', $id)->execute();
    }

    public function documentoExiste($numero_documento, $excludeId = null)
    {
        $sql   = "SELECT COUNT(*) AS total FROM personal WHERE numero_documento=:doc";
        $query = $this->db->query($sql)->bind(':doc', $numero_documento);
        if ($excludeId) {
            $query = $this->db->query($sql . " AND id_personal!=:id")
                ->bind(':doc', $numero_documento)->bind(':id', $excludeId);
        }
        $r = $query->fetch();
        return ($r['total'] ?? 0) > 0;
    }

    public function generateCodigo()
    {
        $year   = date('Y');
        $result = $this->db->query(
            "SELECT MAX(CAST(SUBSTRING(codigo_personal,10) AS UNSIGNED)) AS ultimo
             FROM personal WHERE codigo_personal LIKE 'PER-$year-%'"
        )->fetch();
        return sprintf('PER-%s-%03d', $year, ($result['ultimo'] ?? 0) + 1);
    }

    public function getEvaluaciones($idPersonal)
    {
        return $this->db->query(
            "SELECT e.*, CONCAT(t.nombre,' ',t.apellido) AS terapeuta
             FROM evaluaciones e
             INNER JOIN terapeutas t ON e.id_terapeuta = t.id_terapeuta
             WHERE e.id_personal = :id ORDER BY e.fecha_evaluacion DESC"
        )->bind(':id', $idPersonal)->fetchAll();
    }

    public function getTotalCount($filters = [])
    {
        $where  = ["p.estado_personal = 'activo'"];
        $params = [];
        if (!empty($filters['search'])) {
            $where[]           = "(p.nombre LIKE :search OR p.apellido LIKE :search OR p.codigo_personal LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        $query = $this->db->query("SELECT COUNT(*) AS total FROM personal p WHERE " . implode(' AND ', $where));
        foreach ($params as $k => $v) $query->bind($k, $v);
        return $query->fetch()['total'];
    }
}
