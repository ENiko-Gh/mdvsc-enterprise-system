<?php
/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Clase de Conexión a Base de Datos
 * 
 * Maneja la conexión PDO con MySQL y proporciona métodos helper
 */

class Database {
    private static $instance = null;
    private $pdo;
    private $stmt;
    
    /**
     * Constructor privado para Singleton
     */
    private function __construct() {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ];
            
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }
    
    /**
     * Obtener instancia única de la clase (Singleton)
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Obtener objeto PDO
     */
    public function getConnection() {
        return $this->pdo;
    }
    
    /**
     * Preparar consulta SQL
     */
    public function query($sql) {
        $this->stmt = $this->pdo->prepare($sql);
        return $this;
    }
    
    /**
     * Vincular valores a parámetros
     */
    public function bind($param, $value, $type = null) {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        $this->stmt->bindValue($param, $value, $type);
        return $this;
    }
    
    /**
     * Ejecutar consulta preparada
     */
    public function execute() {
        try {
            return $this->stmt->execute();
        } catch (PDOException $e) {
            if (DEBUG_MODE) {
                throw $e;
            }
            return false;
        }
    }
    
    /**
     * Obtener múltiples registros
     */
    public function fetchAll() {
        $this->execute();
        return $this->stmt->fetchAll();
    }
    
    /**
     * Obtener un solo registro
     */
    public function fetch() {
        $this->execute();
        return $this->stmt->fetch();
    }
    
    /**
     * Obtener conteo de registros
     */
    public function rowCount() {
        return $this->stmt->rowCount();
    }
    
    /**
     * Obtener ID del último registro insertado
     */
    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }
    
    /**
     * Iniciar transacción
     */
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }
    
    /**
     * Confirmar transacción
     */
    public function commit() {
        return $this->pdo->commit();
    }
    
    /**
     * Revertir transacción
     */
    public function rollBack() {
        return $this->pdo->rollBack();
    }
    
    /**
     * Ejecutar procedimiento almacenado con OUT params
     */
    public function callProcedure($procedureName, $params) {
        $placeholders = implode(',', array_fill(0, count($params), '?'));
        $sql = "CALL $procedureName($placeholders)";
        
        $this->stmt = $this->pdo->prepare($sql);
        
        foreach ($params as $index => $param) {
            $this->stmt->bindValue($index + 1, $param['value'], $param['type'] ?? PDO::PARAM_STR);
        }
        
        return $this->stmt->execute();
    }
    
    /**
     * Establecer variables de sesión MySQL
     */
    public function setSessionVariable($name, $value) {
        $sql = "SET @$name = :value";
        $this->query($sql)->bind(':value', $value)->execute();
    }
    
    /**
     * Obtener variable de sesión MySQL
     */
    public function getSessionVariable($name) {
        $sql = "SELECT @$name as value";
        $result = $this->query($sql)->fetch();
        return $result['value'] ?? null;
    }
    
    /**
     * Prevenir clonación del objeto
     */
    private function __clone() {}
    
    /**
     * Prevenir deserialización del objeto
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
?>
