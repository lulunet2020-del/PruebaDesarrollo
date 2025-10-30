<?php
/**
 * Clase para manejar la conexión a la base de datos.
 * Utiliza PDO para una conexión segura y manejable.
 */
class Database {
    private $host = 'localhost'; // Servidor de la base de datos
    private $db_name = 'api_usuarios_db'; // Nombre de la base de datos
    private $username = 'root'; // Usuario de la base de datos
    private $password = ''; // Contraseña de la base de datos
    public $conn;

    /**
     * Obtiene la conexión a la base de datos.
     * @return PDO|null Retorna el objeto de conexión si es exitoso, o null en caso de error.
     */
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            // Manejo de errores de conexión
            http_response_code(500); // Internal Server Error
            echo json_encode(["message" => "Error de conexión: " . $exception->getMessage()]);
            die(); // Detener la ejecución del script
        }
        return $this->conn;
    }
}
