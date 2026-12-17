<?php
session_start();
header("Content-Type: application/json; charset=utf-8");

// Evitar que las advertencias se mezclen con la respuesta JSON
ini_set("display_errors", "0");
ini_set("log_errors", "1");

function responder($datos, $codigo = 200) {
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SESSION["id_usuario"])) {
    responder(["error" => "Debes iniciar sesión para usar el asistente."], 401);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responder(["error" => "Método no permitido."], 405);
}

$apiKey = getenv("GEMINI_API_KEY") ?: ($_ENV["GEMINI_API_KEY"] ?? "");
if ($apiKey === "" && file_exists(__DIR__ . "/../gemini_config.php")) {
    require_once __DIR__ . "/../gemini_config.php";
    if (defined("GEMINI_API_KEY")) {
        $apiKey = (string)GEMINI_API_KEY;
    }
}

if ($apiKey === "") {
    responder(["error" => "El asistente de IA aún no tiene configurada la variable GEMINI_API_KEY."], 500);
}

require_once "../conexion.php";

$datos = json_decode(file_get_contents("php://input"), true);

if (!is_array($datos)) {
    responder(["error" => "No se recibieron datos válidos."], 400);
}

$mensaje = trim($datos["mensaje"] ?? "");
$id_dialecto = (int)($datos["lengua"] ?? 0);

if ($mensaje === "" || mb_strlen($mensaje) > 1500) {
    responder(["error" => "Escribe un mensaje de hasta 1500 caracteres."], 400);
}

if ($id_dialecto <= 0) {
    responder(["error" => "Selecciona una lengua."], 400);
}

// Consultar la lengua seleccionada
$stmt = $conexion->prepare(
    "SELECT nombre, variante, descripcion
     FROM dialectos WHERE id_dialecto = ?"
);

$stmt->bind_param("i", $id_dialecto);
$stmt->execute();

$lengua = $stmt->get_result()->fetch_assoc();

if (!$lengua) {
    responder(["error" => "No se encontró la lengua seleccionada."], 404);
}

// Obtener exclusivamente palabras validadas
$stmt = $conexion->prepare(
    "SELECT palabra, traduccion_espanol, pronunciacion,
            ejemplo, traduccion_ejemplo, categoria, fuente
     FROM palabras_dialectos
     WHERE id_dialecto = ? AND validada = 1"
);

$stmt->bind_param("i", $id_dialecto);
$stmt->execute();

$resultado = $stmt->get_result();
$palabras = [];

while ($fila = $resultado->fetch_assoc()) {
    $palabras[] = $fila;
}

$contexto = json_encode($palabras, JSON_UNESCAPED_UNICODE);

$instrucciones = "
Eres el asistente educativo de TLALLI VIVA.
Tu función es enseñar con paciencia y explicaciones sencillas.

Lengua seleccionada: {$lengua['nombre']}.
Variante registrada: {$lengua['variante']}.

Vocabulario validado disponible:
{$contexto}

REGLAS IMPORTANTES:
1. Responde en español, de manera amable y sencilla.
2. No inventes palabras, traducciones, pronunciaciones ni frases.
3. Solo puedes enseñar vocabulario de la lengua seleccionada que aparezca en la lista validada.
4. Si piden una traducción que no aparece en la lista, explica que todavía no contamos con ese dato verificado.
5. No mezcles variantes ni otras lenguas.
6. Puedes explicar cómo estudiar y proponer ejercicios en español.
7. Nunca afirmes que una palabra está validada si no aparece en la lista.
8. No inventes fuentes ni atribuyas información sin evidencia.
";

$contenido = [
    "systemInstruction" => [
        "parts" => [
            ["text" => $instrucciones]
        ]
    ],
    "contents" => [
        [
            "role" => "user",
            "parts" => [
                ["text" => $mensaje]
            ]
        ]
    ],
    "generationConfig" => [
        "temperature" => 0.3,
        "maxOutputTokens" => 700
    ]
];

$modelo = getenv("GEMINI_MODEL") ?: "gemini-3.5-flash-lite";
$url = "https://generativelanguage.googleapis.com/v1beta/models/" . rawurlencode($modelo) . ":generateContent";

$ch = curl_init($url);

if ($ch === false) {
    responder(["error" => "No se pudo iniciar la conexión con Gemini."], 500);
}

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "x-goog-api-key: " . $apiKey
    ],
    CURLOPT_POSTFIELDS => json_encode($contenido, JSON_UNESCAPED_UNICODE),
    CURLOPT_TIMEOUT => 60
]);

$respuesta = curl_exec($ch);
$error_curl = curl_error($ch);
$codigo_http = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// En PHP 8.5 se libera el objeto al dejar de utilizarlo
unset($ch);

if ($respuesta === false) {
    responder([
        "error" => "No se pudo conectar con Gemini: " . $error_curl
    ], 500);
}

$resultado_api = json_decode($respuesta, true);

if ($codigo_http < 200 || $codigo_http >= 300) {
    responder([
        "error" => $resultado_api["error"]["message"]
            ?? "Error al consultar Gemini. Código: " . $codigo_http
    ], 500);
}

$texto = $resultado_api["candidates"][0]["content"]["parts"][0]["text"] ?? "";

if ($texto === "") {
    responder([
        "error" => "Gemini no devolvió una respuesta. Inténtalo nuevamente."
    ], 500);
}

responder(["respuesta" => $texto]);
