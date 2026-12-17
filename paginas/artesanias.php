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

$sql = "SELECT a.*, c.nombre AS comunidad
        FROM artesanias a
        INNER JOIN comunidades c
        ON a.id_comunidad = c.id_comunidad
        ORDER BY a.nombre ASC";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artesanías | Tlalli Viva</title>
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
        <a href="gastronomia.php">Gastronomía</a>
        <a href="artesanias.php">Artesanías</a>
        <a href="contacto.php">Contacto</a>
        <a href="<?php echo htmlspecialchars($enlaceCuenta); ?>" class="btn-login">
            <?php echo htmlspecialchars($textoCuenta); ?>
        </a>
        <a href="cerrar_sesion.php">Cerrar sesión</a>
    </nav>
</header>

<main class="seccion-comunidades">

    <h2>Artesanías de nuestra tierra</h2>

    <p class="descripcion-seccion">
        Conoce el talento de nuestros artesanos,
        sus materiales y las técnicas tradicionales
        que mantienen viva nuestra identidad.
    </p>

    <div class="contenedor-comunidades">

        <?php if ($resultado && $resultado->num_rows > 0) { ?>

            <?php while ($artesania = $resultado->fetch_assoc()) { ?>

                <article class="tarjeta-comunidad">

                    <div class="contenido-tarjeta">

                        <h3>
                            <?php echo htmlspecialchars($artesania["nombre"]); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($artesania["descripcion"] ?? ""); ?>
                        </p>

                        <p>
                            <strong>Materiales:</strong><br>
                            <?php echo htmlspecialchars($artesania["materiales"] ?? "No registrados"); ?>
                        </p>

                        <p>
                            <strong>Proceso de elaboración:</strong><br>
                            <?php echo htmlspecialchars($artesania["proceso_elaboracion"] ?? "No registrado"); ?>
                        </p>

                        <span>
                            📍 <?php echo htmlspecialchars($artesania["comunidad"]); ?>
                        </span>

                    </div>

                </article>

            <?php } ?>

        <?php } else { ?>

            <p>
                Próximamente encontrarás aquí las artesanías
                tradicionales de nuestras comunidades.
            </p>

        <?php } ?>

    </div>

</main>

<footer>
    <p>© 2026 Tlalli Viva | Cultura y tradición de Tianguistenco</p>
</footer>

</body>
</html>
