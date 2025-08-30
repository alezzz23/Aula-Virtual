<?php
/**
 * Configuración de conexión a base de datos para Docker
 * Este archivo utiliza variables de entorno para la configuración
 */

class ConexionDocker {
    public static function Conectar() {
        // Obtener configuración desde variables de entorno
        $servidor = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?? 'database';
        $nombre_bd = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?? 'aula_virtual';
        $usuario = $_ENV['DB_USER'] ?? getenv('DB_USER') ?? 'root';
        $password = $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?? 'aulavirtual123';
        $puerto = $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?? '3306';
        
        // Opciones de conexión PDO
        $opciones = array(
            PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4',
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true
        );
        
        try {
            $dsn = "mysql:host={$servidor};port={$puerto};dbname={$nombre_bd};charset=utf8mb4";
            $conexion = new PDO($dsn, $usuario, $password, $opciones);
            
            // Log de conexión exitosa (solo en desarrollo)
            if (($_ENV['APP_DEBUG'] ?? getenv('APP_DEBUG')) === 'true') {
                error_log("Conexión exitosa a la base de datos: {$nombre_bd} en {$servidor}:{$puerto}");
            }
            
            return $conexion;
        } catch (PDOException $e) {
            // Log del error
            error_log("Error de conexión a la base de datos: " . $e->getMessage());
            
            // En producción, mostrar mensaje genérico
            if (($_ENV['APP_ENV'] ?? getenv('APP_ENV')) === 'production') {
                die("Error de conexión a la base de datos. Contacte al administrador.");
            } else {
                die("Error de conexión: " . $e->getMessage());
            }
        }
    }
    
    /**
     * Método para obtener conexión MySQLi (compatibilidad con código existente)
     */
    public static function ConectarMySQLi() {
        $servidor = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?? 'database';
        $nombre_bd = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?? 'aula_virtual';
        $usuario = $_ENV['DB_USER'] ?? getenv('DB_USER') ?? 'root';
        $password = $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?? 'aulavirtual123';
        $puerto = $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?? '3306';
        
        try {
            $conexion = new mysqli($servidor, $usuario, $password, $nombre_bd, $puerto);
            
            if ($conexion->connect_error) {
                throw new Exception("Error de conexión: " . $conexion->connect_error);
            }
            
            $conexion->set_charset("utf8mb4");
            
            return $conexion;
        } catch (Exception $e) {
            error_log("Error de conexión MySQLi: " . $e->getMessage());
            
            if (($_ENV['APP_ENV'] ?? getenv('APP_ENV')) === 'production') {
                die("Error de conexión a la base de datos. Contacte al administrador.");
            } else {
                die("Error de conexión MySQLi: " . $e->getMessage());
            }
        }
    }
    
    /**
     * Método para verificar la conexión
     */
    public static function verificarConexion() {
        try {
            $conexion = self::Conectar();
            $stmt = $conexion->query("SELECT 1");
            return $stmt !== false;
        } catch (Exception $e) {
            return false;
        }
    }
}

// Alias para compatibilidad con código existente
class Conexion extends ConexionDocker {}
?>