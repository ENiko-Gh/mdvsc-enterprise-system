<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Modelo de Terapeuta — corregido según DESCRIBE terapeutas
 * Columnas reales: cedula, nombre, apellido, fecha_nacimiento, telefono, email,
 *                  direccion, id_especialidad, licencia_profesional,
 *                  fecha_contratacion, salario, estado, foto_perfil
 * Columnas que NO existen: codigo_terapeuta, genero, numero_licencia,
 *                           horario_trabajo, observaciones
 * Ubicación: app/models/TerapeutaModel.php
 */
class TerapeutaModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll($filters = [], $page = 1, $perPage = 20)
    {
        $offset = ($page - 1) * $perPage;
        $where  = ["t.estado = 'activo'"];
        $params = [];

        if (!empty($filters['search'])) {
            $where[]           = "(t.nombre LIKE :search OR t.apellido LIKE :search OR t.cedula LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $whereClause = implode(' AND ', $where);
        $sql = "SELECT t.*,
                    COUNT(DISTINCT c.id_cita)  AS citas_hoy,
                    COUNT(DISTINCT ca.id_cita) AS citas_pendientes
                FROM terapeutas t
                LEFT JOIN citas c  ON t.id_terapeuta = c.id_terapeuta
                    AND c.fecha_cita = CURDATE()
                    AND c.estado_cita IN ('programada','confirmada','en_progreso')
                LEFT JOIN citas ca ON t.id_terapeuta = ca.id_terapeuta
                    AND ca.fecha_cita >= CURDATE()
                    AND ca.estado_cita IN ('programada','confirmada')
                WHERE $whereClause
                GROUP BY t.id_terapeuta
                ORDER BY t.nombre ASC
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
            "SELECT id_terapeuta, CONCAT(nombre,' ',apellido) AS nombre_completo
             FROM terapeutas WHERE estado = 'activo' ORDER BY nombre, apellido"
        )->fetchAll();
    }

    public function getById($id)
    {
        return $this->db->query("SELECT t.* FROM terapeutas t WHERE t.id_terapeuta = :id")
            ->bind(':id', $id)->fetch();
    }

    public function create($data)
    {
        $sql = "INSERT INTO terapeutas (
                    cedula, nombre, apellido, fecha_nacimiento,
                    telefono, email, direccion,
                    licencia_profesional, fecha_contratacion, salario, estado
                ) VALUES (
                    :cedula, :nombre, :apellido, :fecha_nac,
                    :telefono, :email, :direccion,
                    :licencia, :fecha_cont, :salario, 'activo'
                )";

        $this->db->query($sql)
            ->bind(':cedula',    $data['cedula']               ?? $data['codigo_terapeuta'] ?? '')
            ->bind(':nombre',    $data['nombre'])
            ->bind(':apellido',  $data['apellido'])
            ->bind(':fecha_nac', $data['fecha_nacimiento']     ?? null)
            ->bind(':telefono',  $data['telefono']             ?? null)
            ->bind(':email',     $data['email']                ?? null)
            ->bind(':direccion', $data['direccion']            ?? null)
            ->bind(':licencia',  $data['licencia_profesional'] ?? $data['numero_licencia'] ?? null)
            ->bind(':fecha_cont', $data['fecha_contratacion']   ?? date('Y-m-d'))
            ->bind(':salario',   $data['salario']              ?? null)
            ->execute();

        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        return $this->db->query(
            "UPDATE terapeutas SET
                nombre=:nombre, apellido=:apellido, fecha_nacimiento=:fecha_nac,
                telefono=:telefono, email=:email, direccion=:direccion,
                licencia_profesional=:licencia, fecha_contratacion=:fecha_cont,
                salario=:salario
             WHERE id_terapeuta=:id"
        )
            ->bind(':id',        $id)
            ->bind(':nombre',    $data['nombre'])
            ->bind(':apellido',  $data['apellido'])
            ->bind(':fecha_nac', $data['fecha_nacimiento']     ?? null)
            ->bind(':telefono',  $data['telefono']             ?? null)
            ->bind(':email',     $data['email']                ?? null)
            ->bind(':direccion', $data['direccion']            ?? null)
            ->bind(':licencia',  $data['licencia_profesional'] ?? $data['numero_licencia'] ?? null)
            ->bind(':fecha_cont', $data['fecha_contratacion']   ?? date('Y-m-d'))
            ->bind(':salario',   $data['salario']              ?? null)
            ->execute();
    }

    public function cambiarEstado($id, $estado)
    {
        return $this->db->query("UPDATE terapeutas SET estado=:estado WHERE id_terapeuta=:id")
            ->bind(':id', $id)->bind(':estado', $estado)->execute();
    }

    public function delete($id)
    {
        return $this->db->query("DELETE FROM terapeutas WHERE id_terapeuta=:id")
            ->bind(':id', $id)->execute();
    }

    public function generateCodigo()
    {
        // terapeutas no tiene codigo_terapeuta — usa cedula como identificador único
        // Este método retorna un placeholder; el formulario debe pedir la cédula real
        return '';
    }

    public function getAgenda($idTerapeuta, $fecha)
    {
        return $this->db->query(
            "SELECT c.hora_inicio, c.hora_fin, c.estado_cita,
                    p.nombre AS paciente_nombre, p.apellido AS paciente_apellido,
                    s.nombre AS servicio
             FROM citas c
             INNER JOIN personal   p ON c.id_personal  = p.id_personal
             INNER JOIN servicios  s ON c.id_servicio  = s.id_servicio
             WHERE c.id_terapeuta = :id AND c.fecha_cita = :fecha
             ORDER BY c.hora_inicio"
        )->bind(':id', $idTerapeuta)->bind(':fecha', $fecha)->fetchAll();
    }

    public function getTotalCount($filters = [])
    {
        $where  = ["estado = 'activo'"];
        $params = [];
        if (!empty($filters['search'])) {
            $where[]           = "(nombre LIKE :search OR apellido LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        $query = $this->db->query(
            "SELECT COUNT(*) AS total FROM terapeutas WHERE " . implode(' AND ', $where)
        );
        foreach ($params as $k => $v) $query->bind($k, $v);
        return $query->fetch()['total'];
    }
}
