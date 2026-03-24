<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Modelo de Evaluación
 */

class EvaluacionModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Obtener evaluaciones de un Personal
     */
    public function getByPaciente($idPaciente)
    {
        $sql = "SELECT e.*,
                       CONCAT(t.nombre, ' ', t.apellido) as terapeuta_nombre
                FROM evaluaciones e
                INNER JOIN terapeutas t ON e.id_terapeuta = t.id_terapeuta
                WHERE e.id_paciente = :id
                ORDER BY e.fecha_evaluacion DESC";

        return $this->db->query($sql)->bind(':id', $idPaciente)->fetchAll();
    }

    /**
     * Obtener evaluación por ID
     */
    public function getById($id)
    {
        $sql = "SELECT e.* FROM evaluaciones e WHERE e.id_evaluacion = :id";
        return $this->db->query($sql)->bind(':id', $id)->fetch();
    }

    /**
     * Crear nueva evaluación
     */
    public function create($data)
    {
        $sql = "INSERT INTO evaluaciones (
                    id_paciente, id_terapeuta, fecha_evaluacion, tipo_evaluacion,
                    resultados, observaciones, recomendaciones
                ) VALUES (
                    :Personal, :terapeuta, :fecha, :tipo,
                    :resultados, :observaciones, :recomendaciones
                )";

        $this->db->query($sql)
            ->bind(':Personal', $data['id_paciente'])
            ->bind(':terapeuta', $data['id_terapeuta'])
            ->bind(':fecha', $data['fecha_evaluacion'])
            ->bind(':tipo', $data['tipo_evaluacion'])
            ->bind(':resultados', $data['resultados'] ?? null)
            ->bind(':observaciones', $data['observaciones'] ?? null)
            ->bind(':recomendaciones', $data['recomendaciones'] ?? null)
            ->execute();

        return $this->db->lastInsertId();
    }

    /**
     * Actualizar evaluación
     */
    public function update($id, $data)
    {
        $sql = "UPDATE evaluaciones SET
                id_terapeuta = :terapeuta, fecha_evaluacion = :fecha,
                tipo_evaluacion = :tipo, resultados = :resultados,
                observaciones = :observaciones, recomendaciones = :recomendaciones
                WHERE id_evaluacion = :id";

        return $this->db->query($sql)
            ->bind(':id', $id)
            ->bind(':terapeuta', $data['id_terapeuta'])
            ->bind(':fecha', $data['fecha_evaluacion'])
            ->bind(':tipo', $data['tipo_evaluacion'])
            ->bind(':resultados', $data['resultados'] ?? null)
            ->bind(':observaciones', $data['observaciones'] ?? null)
            ->bind(':recomendaciones', $data['recomendaciones'] ?? null)
            ->execute();
    }
}
