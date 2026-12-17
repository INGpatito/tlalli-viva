<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$enlaceCuenta = "panel.php";
$textoCuenta = "Mi cuenta";
if (($_SESSION["rol"] ?? "") === "dueno") {
    $enlaceCuenta = "panel_dueno.php";
    $textoCuenta = "Panel del dueño";
} elseif (($_SESSION["rol"] ?? "") === "administrador") {
    $enlaceCuenta = "panel_administrador.php";
    $textoCuenta = "Panel del administrador";
}

require_once "../conexion.php";

$sql = "SELECT f.*, c.nombre AS comunidad
        FROM festividades f
        INNER JOIN comunidades c
        ON f.id_comunidad = c.id_comunidad
        ORDER BY f.fecha_inicio ASC";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Festividades | Tlalli Viva</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

<header class="encabezado">
    <div class="logo">
        <h1>TLALLI VIVA</h1>
        <p>Raíces, cultura y tradición</p>
    </div>

    <nav>
        <a href="../index.php">Inicio</a>
        <a href="comunidades.php">Comunidades</a>
        <a href="cultura.php">Cultura</a>
        <a href="artesanias.php">Artesanías</a>
        <a href="gastronomia.php">Gastronomía</a>
        <a href="festividades.php">Festividades</a>
        <a href="contacto.php">Contacto</a>
        <a href="<?php echo htmlspecialchars($enlaceCuenta); ?>" class="btn-login">
            <?php echo htmlspecialchars($textoCuenta); ?>
        </a>
        <a href="cerrar_sesion.php">Cerrar sesión</a>
    </nav>
</header>

<main class="seccion-comunidades">

    <h2>Festividades y tradiciones</h2>

    <p class="descripcion-seccion">
        Conoce las celebraciones, fiestas patronales
        y costumbres que dan identidad a nuestras comunidades.
    </p>

    <div class="contenedor-comunidades">

        <?php if ($resultado && $resultado->num_rows > 0) { ?>

            <?php while ($festividad = $resultado->fetch_assoc()) { ?>

                <article class="tarjeta-comunidad">

                    <div class="contenido-tarjeta">

                        <h3>
                            <?php echo htmlspecialchars($festividad["nombre"]); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($festividad["descripcion"] ?? ""); ?>
                        </p>

                        <p>
                            <strong>Fecha de inicio:</strong>
                            <?php echo $festividad["fecha_inicio"] ?: "Por confirmar"; ?>
                        </p>

                        <p>
                            <strong>Fecha de término:</strong>
                            <?php echo $festividad["fecha_fin"] ?: "Por confirmar"; ?>
                        </p>

                        <span>
                            📍 <?php echo htmlspecialchars($festividad["comunidad"]); ?>
                        </span>

                    </div>

                </article>

            <?php } ?>

        <?php } else { ?>

            <p>
                Próximamente encontrarás aquí las festividades
                y tradiciones de nuestras comunidades.
            </p>

        <?php } ?>

    </div>

</main>

<footer>
    <p>© 2026 Tlalli Viva | Cultura y tradición de Tianguistenco</p>
</footer>

</body>
</html>
