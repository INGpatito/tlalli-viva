<?php
if (getenv("ALLOW_SETUP_SCRIPTS") !== "true") {
    http_response_code(403);
    die("Script de configuración deshabilitado por seguridad.");
}

require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = "Alondra";
    $apellido = "Bernal";
    $correo = "bernalalondra57@gmail.com";
    $usuario = "alondra";
    $contrasena = $_POST["contrasena"] ?? "";

    if (strlen($contrasena) < 8) {
        $mensaje = "La contraseña debe tener al menos 8 caracteres.";
    } else {

        $verificar = $conexion->prepare(
            "SELECT id_usuario FROM usuarios
             WHERE nombre_usuario = ? OR correo = ?"
        );

        $verificar->bind_param("ss", $usuario, $correo);
        $verificar->execute();
        $resultado = $verificar->get_result();

        if ($resultado->num_rows > 0) {

            $mensaje = "El usuario o correo ya está registrado.";

        } else {

            $hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $id_rol = 2;
            $estado = "activo";

            $insertar = $conexion->prepare(
                "INSERT INTO usuarios
                (id_rol, nombre, apellido, correo,
                 nombre_usuario, contrasena, estado)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $insertar->bind_param(
                "issssss",
                $id_rol,
                $nombre,
                $apellido,
                $correo,
                $usuario,
                $hash,
                $estado
            );

            if ($insertar->execute()) {
                $mensaje = "Cuenta de Alondra creada correctamente.";
            } else {
                $mensaje = "Error al crear la cuenta: " . $insertar->error;
            }

            $insertar->close();
        }

        $verificar->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear administrador</title>
</head>
<body>

<h1>Crear cuenta de administrador</h1>

<p><?php echo htmlspecialchars($mensaje); ?></p>

<form method="POST">
    <label>Contraseña para Alondra:</label>
    <input type="password" name="contrasena"
           minlength="8" required>

    <button type="submit">Crear cuenta</button>
</form>

</body>
</html>
