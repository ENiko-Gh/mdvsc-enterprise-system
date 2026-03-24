<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Modelo de Servicios — corregido: eliminado campo 'observaciones' que no existe
 * Columnas reales: id_servicio, codigo_servicio, nombre, descripcion, tipo_servicio,
 *                  duracion_minutos, costo, requiere_autorizacion, capacidad_maxima,
 *                  id_especialidad, ubicacion, estado, fecha_creacion, fecha_modificacion
 * Ubicación: app/models/ServicioModel.php
 */
class ServicioModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll($filters = [], $page = 1, $perPage = 20)
    {
        $offset = ($page - 1) * $perPage;
        $where  = ["estado = 'activo'"];
        $params = [];

        if (!empty($filters['search'])) {
            $where[]           = "(nombre LIKE :search OR descripcion LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['tipo_servicio'])) {
            $where[]      = "tipo_servicio = :tipo";
            $params[':tipo'] = $filters['tipo_servicio'];
        }

        $whereClause = implode(' AND ', $where);
        $sql = "SELECT * FROM servicios WHERE $whereClause ORDER BY nombre LIMIT :limit OFFSET :offset";

        $query = $this->db->query($sql);
        foreach ($params as $k => $v) $query->bind($k, $v);
        $query->bind(':limit', $perPage, PDO::PARAM_INT)
            ->bind(':offset', $offset, PDO::PARAM_INT);
        return $query->fetchAll();
    }

    public function getAllActivos()
    {
        return $this->db->query(
            "SELECT id_servicio, nombre, tipo_servicio, costo
             FROM servicios WHERE estado = 'activo' ORDER BY nombre"
        )->fetchAll();
    }

    public function getById($id)
    {
        return $this->db->query("SELECT * FROM servicios WHERE id_servicio = :id")
            ->bind(':id', $id)->fetch();
    }

    public function create($data)
    {
        return $this->db->query(
            "INSERT INTO servicios
                (nombre, descripcion, tipo_servicio, costo, duracion_minutos,
                 capacidad_maxima, requiere_autorizacion, ubicacion, estado)
             VALUES
                (:nombre, :descripcion, :tipo, :costo, :duracion,
                 :capacidad, :autorizacion, :ubicacion, 'activo')"
        )
            ->bind(':nombre',       $data['nombre'])
            ->bind(':descripcion',  $data['descripcion']         ?? null)
            ->bind(':tipo',         $data['tipo_servicio'])
            ->bind(':costo',        $data['costo']               ?? 0)
            ->bind(':duracion',     $data['duracion_minutos']    ?? 60)
            ->bind(':capacidad',    $data['capacidad_maxima']    ?? 1)
            ->bind(':autorizacion', $data['requiere_autorizacion'] ?? 0)
            ->bind(':ubicacion',    $data['ubicacion']           ?? null)
            ->execute();
    }

    public function update($id, $data)
    {
        return $this->db->query(
            "UPDATE servicios SET
                nombre=:nombre, descripcion=:descripcion, tipo_servicio=:tipo,
                costo=:costo, duracion_minutos=:duracion, capacidad_maxima=:capacidad,
                requiere_autorizacion=:autorizacion, ubicacion=:ubicacion
             WHERE id_servicio=:id"
        )
            ->bind(':id',           $id)
            ->bind(':nombre',       $data['nombre'])
            ->bind(':descripcion',  $data['descripcion']         ?? null)
            ->bind(':tipo',         $data['tipo_servicio'])
            ->bind(':costo',        $data['costo']               ?? 0)
            ->bind(':duracion',     $data['duracion_minutos']    ?? 60)
            ->bind(':capacidad',    $data['capacidad_maxima']    ?? 1)
            ->bind(':autorizacion', $data['requiere_autorizacion'] ?? 0)
            ->bind(':ubicacion',    $data['ubicacion']           ?? null)
            ->execute();
    }

    public function cambiarEstado($id, $estado)
    {
        return $this->db->query("UPDATE servicios SET estado=:estado WHERE id_servicio=:id")
            ->bind(':id', $id)->bind(':estado', $estado)->execute();
    }

    public function delete($id)
    {
        return $this->db->query("DELETE FROM servicios WHERE id_servicio=:id")
            ->bind(':id', $id)->execute();
    }

    public function generateCodigo()
    {
        $year   = date('Y');
        $result = $this->db->query(
            "SELECT MAX(CAST(SUBSTRING(codigo_servicio,5) AS UNSIGNED)) AS ultimo
             FROM servicios WHERE codigo_servicio LIKE 'SRV-$year-%'"
        )->fetch();
        return sprintf('SRV-%s-%03d', $year, ($result['ultimo'] ?? 0) + 1);
    }

    public function getTotalCount($filters = [])
    {
        $where  = ["estado = 'activo'"];
        $params = [];
        if (!empty($filters['search'])) {
            $where[]           = "(nombre LIKE :search OR descripcion LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        $query = $this->db->query(
            "SELECT COUNT(*) AS total FROM servicios WHERE " . implode(' AND ', $where)
        );
        foreach ($params as $k => $v) $query->bind($k, $v);
        return $query->fetch()['total'];
    }
}
