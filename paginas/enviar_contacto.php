<?php
require_once "../conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $asunto = trim($_POST["asunto"] ?? "");
    $mensaje = trim($_POST["mensaje"] ?? "");

    if ($nombre === "" || $correo === "" || $asunto === "" || $mensaje === "") {
        die("Todos los campos son obligatorios.");
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        die("El correo electrónico no es válido.");
    }

    $sql = "INSERT INTO mensajes_contacto
            (nombre, correo, asunto, mensaje)
            VALUES (?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssss", $nombre, $correo, $asunto, $mensaje);

    if ($stmt->execute()) {
        echo "<h2>¡Mensaje enviado correctamente!</h2>";
        echo "<p>Gracias por comunicarte con TLALLI VIVA.</p>";
        echo '<a href="contacto.php">Volver a contacto</a>';
    } else {
        echo "Error al guardar el mensaje: " . $conexion->error;
    }

    $stmt->close();

} else {
    header("Location: contacto.php");
    exit;
}
?>
