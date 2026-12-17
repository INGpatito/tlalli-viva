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

$sql = "SELECT a.*, c.nombre AS comunidad,
        cat.nombre AS categoria
        FROM atractivos a
        INNER JOIN comunidades c
        ON a.id_comunidad = c.id_comunidad
        LEFT JOIN categorias cat
        ON a.id_categoria = cat.id_categoria
        ORDER BY a.nombre ASC";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cultura y patrimonio | Tlalli Viva</title>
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

    <h2>Cultura y patrimonio</h2>

    <p class="descripcion-seccion">
        Descubre los lugares y atractivos culturales
        que forman parte de nuestra identidad.
    </p>

    <div class="contenedor-comunidades">

        <?php if ($resultado && $resultado->num_rows > 0) { ?>

            <?php while ($atractivo = $resultado->fetch_assoc()) { ?>

                <article class="tarjeta-comunidad">

                    <div class="contenido-tarjeta">

                        <h3>
                            <?php echo htmlspecialchars($atractivo["nombre"]); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars(
                                $atractivo["descripcion"] ?? ""
                            ); ?>
                        </p>

                        <span>
                            📍 <?php echo htmlspecialchars($atractivo["comunidad"]); ?>
                        </span>

                        <p>
                            Categoría:
                            <?php echo htmlspecialchars($atractivo["categoria"] ?? "Sin categoría"); ?>
                        </p>

                    </div>

                </article>

            <?php } ?>

        <?php } else { ?>

            <p>
                Próximamente encontrarás aquí los atractivos culturales
                de nuestras comunidades.
            </p>

        <?php } ?>

    </div>

</main>

<footer>
    <p>© 2026 Tlalli Viva | Cultura y tradición de Tianguistenco</p>
</footer>

</body>
</html>
