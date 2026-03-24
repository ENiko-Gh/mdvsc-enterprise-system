<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Modelo de Visitante (formulario web)
 */

class VisitanteModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Obtener todos los visitantes con filtros y paginación
     */
    public function getAll($filters = [], $page = 1, $perPage = 20)
    {
        $offset = ($page - 1) * $perPage;
        $where = ["1=1"];
        $params = [];

        if (!empty($filters['search'])) {
            $where[] = "(nombre LIKE :search OR email LIKE :search OR telefono LIKE :search OR mensaje LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['estado'])) {
            $where[] = "estado = :estado";
            $params[':estado'] = $filters['estado'];
        }

        if (!empty($filters['fecha_desde'])) {
            $where[] = "DATE(fecha_registro) >= :desde";
            $params[':desde'] = $filters['fecha_desde'];
        }
        if (!empty($filters['fecha_hasta'])) {
            $where[] = "DATE(fecha_registro) <= :hasta";
            $params[':hasta'] = $filters['fecha_hasta'];
        }

        $whereClause = implode(' AND ', $where);

        $sql = "SELECT * FROM visitantes
                WHERE $whereClause
                ORDER BY 
                    CASE estado
                        WHEN 'pendiente' THEN 1
                        WHEN 'contactado' THEN 2
                        WHEN 'convertido' THEN 3
                        WHEN 'rechazado' THEN 4
                        ELSE 5
                    END,
                    fecha_registro DESC
                LIMIT :limit OFFSET :offset";

        $query = $this->db->query($sql);

        foreach ($params as $key => $value) {
            $query->bind($key, $value);
        }

        $query->bind(':limit', $perPage, PDO::PARAM_INT)
            ->bind(':offset', $offset, PDO::PARAM_INT);

        return $query->fetchAll();
    }

    /**
     * Obtener visitante por ID
     */
    public function getById($id)
    {
        $sql = "SELECT * FROM visitantes WHERE id = :id";
        return $this->db->query($sql)->bind(':id', $id)->fetch();
    }

    /**
     * Actualizar estado y notas internas
     */
    public function update($id, $data)
    {
        $sql = "UPDATE visitantes SET
                estado = :estado,
                notas_internas = :notas,
                fecha_actualizacion = NOW()
                WHERE id = :id";

        return $this->db->query($sql)
            ->bind(':id', $id)
            ->bind(':estado', $data['estado'])
            ->bind(':notas', $data['notas_internas'] ?? null)
            ->execute();
    }

    /**
     * Eliminar visitante (solo admin)
     */
    public function delete($id)
    {
        $sql = "DELETE FROM visitantes WHERE id = :id";
        return $this->db->query($sql)->bind(':id', $id)->execute();
    }

    /**
     * Contar visitantes pendientes
     */
    public function getPendientesCount()
    {
        $sql = "SELECT COUNT(*) as total FROM visitantes WHERE estado = 'pendiente'";
        $result = $this->db->query($sql)->fetch();
        return $result['total'] ?? 0;
    }
    /**
     * Obtener visitantes pendientes (para dashboard)
     */
    public function getPendientes($limit = 5)
    {
        $sql = "SELECT id, nombre, email, telefono, servicio_interes, fecha_registro
            FROM visitantes WHERE estado = 'pendiente'
            ORDER BY fecha_registro DESC LIMIT :limit";
        return $this->db->query($sql)->bind(':limit', $limit, PDO::PARAM_INT)->fetchAll();
    }

    /**
     * Obtener últimos visitantes (para dashboard)
     */
    public function getUltimos($limit = 5)
    {
        $sql = "SELECT id, nombre, email, telefono, servicio_interes, estado, fecha_registro
                FROM visitantes
                ORDER BY fecha_registro DESC
                LIMIT :limit";
        return $this->db->query($sql)->bind(':limit', $limit, PDO::PARAM_INT)->fetchAll();
    }

    /**
     * Obtener estadísticas de visitantes por estado
     */
    public function getEstadisticas()
    {
        $sql = "SELECT 
                estado,
                COUNT(*) as cantidad
                FROM visitantes
                GROUP BY estado";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Obtener conteo total para paginación
     */
    public function getTotalCount($filters = [])
    {
        $where = ["1=1"];
        $params = [];

        if (!empty($filters['search'])) {
            $where[] = "(nombre LIKE :search OR email LIKE :search OR telefono LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['estado'])) {
            $where[] = "estado = :estado";
            $params[':estado'] = $filters['estado'];
        }

        $whereClause = implode(' AND ', $where);
        $sql = "SELECT COUNT(*) as total FROM visitantes WHERE $whereClause";

        $query = $this->db->query($sql);
        foreach ($params as $key => $value) {
            $query->bind($key, $value);
        }

        $result = $query->fetch();
        return $result['total'];
    }
}
