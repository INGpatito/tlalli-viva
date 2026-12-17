<?php
if (getenv("ALLOW_SETUP_SCRIPTS") !== "true") {
    http_response_code(403);
    die("Script de configuración deshabilitado por seguridad.");
}

require_once "../conexion.php";

$nombre = "Dueño";
$apellido = "Principal";
$correo = "dueno@tlalliviva.com";
$usuario = "dueno";

$contrasena = getenv("INITIAL_OWNER_PASSWORD") ?: "";
if (strlen($contrasena) < 8) {
    http_response_code(400);
    die("Define la variable INITIAL_OWNER_PASSWORD con al menos 8 caracteres.");
}

$id_rol = 1;

$verificar = $conexion->prepare(
    "SELECT id_usuario FROM usuarios
     WHERE nombre_usuario = ? OR correo = ?"
);

$verificar->bind_param("ss", $usuario, $correo);
$verificar->execute();

if ($verificar->get_result()->num_rows > 0) {
    die("Ya existe una cuenta con ese usuario o correo.");
}

$hash = password_hash($contrasena, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios
(id_rol, nombre, apellido, correo, nombre_usuario, contrasena)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "isssss",
    $id_rol,
    $nombre,
    $apellido,
    $correo,
    $usuario,
    $hash
);

if ($stmt->execute()) {
    echo "¡Cuenta de dueño creada correctamente!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$verificar->close();
?>
