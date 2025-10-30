<?php
// Permitir el acceso desde cualquier origen
header("Access-Control-Allow-Origin: *");
// Establecer el tipo de contenido de la respuesta
header("Content-Type: application/json; charset=UTF-8");
// Permitir solo el método GET
header("Access-Control-Allow-Methods: GET");
// Establecer la fecha y hora por si acaso no está configurado en el servidor
date_default_timezone_set('America/Bogota');

// Incluir archivos de configuración y modelo
include_once '../config/database.php';
include_once '../models/Usuario.php';

// Validar que el método de la petición sea GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Método no permitido
    echo json_encode(["message" => "Método no permitido."]);
    exit();
}

// Inicializar la conexión a la base de datos
$database = new Database();
$db = $database->getConnection();

// Analizar la URL para determinar el endpoint
$request_uri = $_SERVER['REQUEST_URI'];
$uri_segments = explode('/', trim($request_uri, '/'));

// Buscar el segmento 'usuarios'
$usuarios_index = array_search('usuarios', $uri_segments);

if ($usuarios_index !== false && isset($uri_segments[$usuarios_index + 1]) && $uri_segments[$usuarios_index + 1] === 'recientes') {
    // Inicializar el objeto Usuario
    $usuario = new Usuario($db);

    try {
        $stmt = $usuario->getRecientes();
        $num = $stmt->rowCount();

        // Verificar si se encontraron usuarios
        if ($num > 0) {
            $usuarios_arr = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                // Extraer fila para evitar $row['nombre']
                extract($row);
                $usuario_item = array(
                    "id" => $id,
                    "nombre" => $nombre,
                    "email" => $email,
                    "fecha_registro" => $fecha_registro
                );
                array_push($usuarios_arr, $usuario_item);
            }
            // Código de respuesta - 200 OK
            http_response_code(200);
            // Mostrar los datos en formato JSON
            echo json_encode($usuarios_arr);
        } else {
            // Código de respuesta - 404 No encontrado
            http_response_code(404);
            // No se encontraron productos
            echo json_encode(["message" => "No se encontraron usuarios recientes."]);
        }
    } catch (PDOException $e) {
        // Manejar errores de la base de datos
        http_response_code(500); // Internal Server Error
        echo json_encode(["message" => "Error de la base de datos: " . $e->getMessage()]);
    }

} else {
    // Si la ruta no coincide
    http_response_code(404); // No encontrado
    echo json_encode(["message" => "Recurso no encontrado."]);
}

