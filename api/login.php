<?php
// Establece el encabezado de respuesta para indicar que el contenido es JSON
header("Content-Type: application/json");

// Lee el cuerpo de la solicitud (raw input), obtiene el contenido y lo decodifica de JSON a un array asociativo
$input = json_decode(file_get_contents("php://input"), true);

// Obtiene el email del input, o null si no existe
$username = $input["email"] ?? null;
// Obtiene la contraseña del input, o null si no existe
$password = $input["password"] ?? null;

// Define un array de usuarios válidos (simulación de base de datos)
$usuarios = [
    ["username" => "admin", "password" => "1234"], // Usuario admin
    ["username" => "user",  "password" => "abcd"]  // Usuario normal
];

// Inicializa la variable de validación como falsa
$valido = false;

// Recorre la lista de usuarios para verificar credenciales
foreach ($usuarios as $u) {
    // Comprueba si el usuario y la contraseña coinciden
    if ($u["username"] === $username && $u["password"] === $password) {
        // Si coinciden, marca como válido
        $valido = true;
        // Sale del bucle
        break;
    }
}

// Si las credenciales no son válidas
if (!$valido) {
    // Establece el código de respuesta HTTP a 401 (No autorizado)
    http_response_code(401);
    // Devuelve un mensaje de error en formato JSON
    echo json_encode(["error" => "Credenciales incorrectas"]);
    // Termina la ejecución del script
    exit;
}

// Genera un token simple codificando en Base64 el nombre de usuario y la marca de tiempo actual
$token = base64_encode($username . ":" . time());

// Devuelve la respuesta exitosa en formato JSON
echo json_encode([
    "status" => "ok",       // Estado de la operación
    "token" => $token,      // El token generado
    "user" => $username     // El nombre del usuario
]);
