<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Modelo de Usuario
 */

class UserModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Autenticar usuario
     */
    public function authenticate($username, $password)
    {
        $sql = "SELECT u.*, t.nombre, t.apellido 
                FROM usuarios_sistema u
                LEFT JOIN terapeutas t ON u.id_terapeuta = t.id_terapeuta
                WHERE u.username = :username AND u.activo = 1";

        $user = $this->db->query($sql)
            ->bind(':username', $username)
            ->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $this->updateLastAccess($user['id_usuario']);
            return $user;
        }

        return false;
    }

    /**
     * Obtener usuario por ID
     */
    public function getById($id)
    {
        $sql = "SELECT u.*, t.nombre, t.apellido, t.email as terapeuta_email
                FROM usuarios_sistema u
                LEFT JOIN terapeutas t ON u.id_terapeuta = t.id_terapeuta
                WHERE u.id_usuario = :id";

        return $this->db->query($sql)->bind(':id', $id)->fetch();
    }

    /**
     * Obtener todos los usuarios
     */
    public function getAll()
    {
        $sql = "SELECT u.*, t.nombre as terapeuta_nombre, t.apellido as terapeuta_apellido,
                CASE 
                    WHEN u.ultimo_acceso >= DATE_SUB(NOW(), INTERVAL 30 MINUTE) THEN 'En línea'
                    ELSE 'Desconectado'
                END as estado_sesion
                FROM usuarios_sistema u
                LEFT JOIN terapeutas t ON u.id_terapeuta = t.id_terapeuta
                ORDER BY u.fecha_creacion DESC";

        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Crear nuevo usuario
     */
    public function create($data)
    {
        $sql = "INSERT INTO usuarios_sistema 
                    (username, password_hash, email, nombre_completo, rol, id_terapeuta, activo)
                VALUES 
                    (:username, :password_hash, :email, :nombre_completo, :rol, :id_terapeuta, :activo)";

        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

        $this->db->query($sql)
            ->bind(':username',        $data['username'])
            ->bind(':password_hash',   $passwordHash)
            ->bind(':email',           $data['email'])
            ->bind(':nombre_completo', $data['nombre_completo'])
            ->bind(':rol',             $data['rol'])
            ->bind(':id_terapeuta',    $data['id_terapeuta'] ?? null)
            ->bind(':activo',          $data['activo'] ?? 1)
            ->execute();

        return $this->db->lastInsertId();
    }

    /**
     * Actualizar datos de usuario (sin contraseña)
     */
    public function update($id, $data)
    {
        $sql = "UPDATE usuarios_sistema SET
                    username          = :username,
                    email             = :email,
                    nombre_completo   = :nombre_completo,
                    rol               = :rol,
                    activo            = :activo,
                    id_terapeuta      = :id_terapeuta,
                    fecha_modificacion = NOW()
                WHERE id_usuario = :id";

        return $this->db->query($sql)
            ->bind(':username',        $data['username'])
            ->bind(':email',           $data['email'])
            ->bind(':nombre_completo', $data['nombre_completo'])
            ->bind(':rol',             $data['rol'])
            ->bind(':activo',          $data['activo'])
            ->bind(':id_terapeuta',    $data['id_terapeuta'] ?? null)
            ->bind(':id',              $id)
            ->execute();
    }

    /**
     * Cambiar estado activo (1 = activo, 0 = suspendido/revocado)
     */
    public function setActivo($id, $activo)
    {
        $sql = "UPDATE usuarios_sistema 
                SET activo = :activo, fecha_modificacion = NOW()
                WHERE id_usuario = :id";

        return $this->db->query($sql)
            ->bind(':activo', $activo)
            ->bind(':id',     $id)
            ->execute();
    }

    /**
     * Eliminar usuario permanentemente
     */
    public function delete($id)
    {
        $sql = "DELETE FROM usuarios_sistema WHERE id_usuario = :id";

        return $this->db->query($sql)
            ->bind(':id', $id)
            ->execute();
    }

    /**
     * Cambiar contraseña
     */
    public function changePassword($userId, $newPassword)
    {
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios_sistema 
                SET password_hash = :password_hash, fecha_modificacion = NOW()
                WHERE id_usuario = :id";

        return $this->db->query($sql)
            ->bind(':password_hash', $passwordHash)
            ->bind(':id',            $userId)
            ->execute();
    }

    /**
     * Verificar si username existe
     */
    public function usernameExists($username, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) as count FROM usuarios_sistema WHERE username = :username";

        if ($excludeId) {
            $sql .= " AND id_usuario != :exclude_id";
        }

        $query = $this->db->query($sql)->bind(':username', $username);

        if ($excludeId) {
            $query->bind(':exclude_id', $excludeId);
        }

        $result = $query->fetch();
        return $result['count'] > 0;
    }

    /**
     * Actualizar último acceso
     */
    private function updateLastAccess($userId)
    {
        $sql = "UPDATE usuarios_sistema SET ultimo_acceso = NOW() WHERE id_usuario = :id";
        $this->db->query($sql)->bind(':id', $userId)->execute();
    }

    /**
     * Estadísticas para el dashboard de usuarios
     */
    public function getStats()
    {
        $sql = "SELECT
                    COUNT(*)                           AS total,
                    SUM(activo = 1)                    AS activos,
                    SUM(activo = 0)                    AS inactivos,
                    SUM(rol = 'administrador')          AS admins,
                    SUM(rol = 'gestor')                 AS gestores,
                    SUM(rol = 'consulta')               AS consulta,
                    SUM(ultimo_acceso >= DATE_SUB(NOW(), INTERVAL 30 MINUTE)) AS en_linea
                FROM usuarios_sistema";

        return $this->db->query($sql)->fetch();
    }
}
