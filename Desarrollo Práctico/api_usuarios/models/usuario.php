<?php
/**
 * Modelo para la entidad Usuario.
 * Contiene la lógica para las operaciones de la base de datos relacionadas con los usuarios.
 */
class Usuario {
    private $conn;
    private $table_name = "usuarios";

    // Propiedades del objeto
    public $id;
    public $nombre;
    public $email;
    public $fecha_registro;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Obtiene los usuarios registrados en los últimos 30 días.
     * @return PDOStatement Retorna un objeto con los resultados de la consulta.
     */
    public function getRecientes() {
        // Consulta SQL para seleccionar usuarios registrados en los últimos 30 días
        $query = "SELECT id, nombre, email, fecha_registro 
                  FROM " . $this->table_name . " 
                  WHERE fecha_registro >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                  ORDER BY fecha_registro DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }
}
