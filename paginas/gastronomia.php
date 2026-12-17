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

$sql = "SELECT g.*, c.nombre AS comunidad
        FROM gastronomia g
        INNER JOIN comunidades c
        ON g.id_comunidad = c.id_comunidad
        ORDER BY g.nombre ASC";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gastronomía | Tlalli Viva</title>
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
        <a href="contacto.php">Contacto</a>
        <a href="<?php echo htmlspecialchars($enlaceCuenta); ?>" class="btn-login">
            <?php echo htmlspecialchars($textoCuenta); ?>
        </a>
        <a href="cerrar_sesion.php">Cerrar sesión</a>
    </nav>
</header>

<main class="seccion-comunidades">

    <h2>Sabores de nuestra tierra</h2>

    <p class="descripcion-seccion">
        Conoce la riqueza gastronómica y los platillos
        tradicionales de nuestras comunidades.
    </p>

    <div class="contenedor-comunidades">

        <?php if ($resultado && $resultado->num_rows > 0) { ?>

            <?php while ($platillo = $resultado->fetch_assoc()) { ?>

                <article class="tarjeta-comunidad">

                    <div class="contenido-tarjeta">

                        <h3>
                            <?php echo htmlspecialchars($platillo["nombre"]); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($platillo["descripcion"] ?? ""); ?>
                        </p>

                        <p>
                            <strong>Ingredientes:</strong><br>
                            <?php echo htmlspecialchars($platillo["ingredientes"] ?? "No registrados"); ?>
                        </p>

                        <p>
                            <strong>Preparación:</strong><br>
                            <?php echo htmlspecialchars($platillo["preparacion"] ?? "No registrada"); ?>
                        </p>

                        <span>
                            📍 <?php echo htmlspecialchars($platillo["comunidad"]); ?>
                        </span>

                    </div>

                </article>

            <?php } ?>

        <?php } else { ?>

            <p>
                Próximamente encontrarás aquí los sabores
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
