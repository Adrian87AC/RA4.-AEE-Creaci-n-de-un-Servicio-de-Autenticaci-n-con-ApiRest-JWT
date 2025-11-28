<?php
// Establece el encabezado de respuesta para indicar que el contenido es JSON
header("Content-Type: application/json");

// Obtiene todos los encabezados de la solicitud HTTP
$headers = getallheaders();

// Verifica si el encabezado "Authorization" está presente
if (!isset($headers["Authorization"])) {
    // Si no está, establece el código de respuesta HTTP a 403 (Prohibido)
    http_response_code(403);
    // Devuelve un mensaje de error en formato JSON
    echo json_encode(["error" => "No autorizado"]);
    // Termina la ejecución del script
    exit;
}

// Extrae el token del encabezado eliminando el prefijo "Bearer "
$token = str_replace("Bearer ", "", $headers["Authorization"]);

// Decodifica el token de Base64
$decoded = base64_decode($token);

// Verifica si la decodificación falló o si el token no contiene el separador ":"
if (!$decoded || !str_contains($decoded, ":")) {
    // Si es inválido, establece el código de respuesta HTTP a 403
    http_response_code(403);
    // Devuelve un mensaje de error en formato JSON
    echo json_encode(["error" => "Token inválido"]);
    // Termina la ejecución del script
    exit;
}

// Separa el usuario y el timestamp del token decodificado
list($usuario, $timestamp) = explode(":", $decoded);

// Devuelve la respuesta con los datos del usuario en formato JSON
echo json_encode([
    "usuario" => $usuario,                  // Nombre del usuario
    "hora" => date("H:i:s"),                // Hora actual del servidor
    "mensaje" => "Bienvenido a la API protegida 🎉" // Mensaje de bienvenida
]);
