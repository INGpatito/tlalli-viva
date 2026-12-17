<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$nombre = $_SESSION["nombre"];
$rol = $_SESSION["rol"];

if (!in_array($rol, ["dueno", "administrador", "usuario"], true)) {
    die("Acceso no autorizado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administración | Tlalli Viva</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

<header class="encabezado">
    <div class="logo">
        <h1>TLALLI VIVA</h1>
        <p>Panel de administración</p>
    </div>

    <nav>
        <a href="../index.php">Ver sitio web</a>
        <a href="cerrar_sesion.php">Cerrar sesión</a>
    </nav>
</header>

<main class="seccion-comunidades">

    <h2>¡Bienvenido, <?php echo htmlspecialchars($nombre); ?>!</h2>

    <p class="descripcion-seccion">
        Has iniciado sesión correctamente en TLALLI VIVA.
    </p>

    <div class="tarjeta-comunidad">
        <div class="contenido-tarjeta">
            <h3>Tu cuenta</h3>

            <p>
                <strong>Nombre:</strong>
                <?php echo htmlspecialchars($nombre); ?>
            </p>

            <p>
                <strong>Rol:</strong>
                <?php echo htmlspecialchars($rol); ?>
            </p>
        </div>
    </div>

</main>

<footer>
    <p>© 2026 Tlalli Viva | Cultura y tradición de Tianguistenco</p>
</footer>

</body>
</html>
