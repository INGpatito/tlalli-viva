<?php
session_start();
require_once "../conexion.php";

// Configurar el enlace de la cuenta según el tipo de usuario
$enlaceCuenta = "login.php";
$textoCuenta = "Iniciar sesión";

if (isset($_SESSION["id_usuario"])) {
    if ($_SESSION["rol"] === "dueno") {
        $enlaceCuenta = "panel_dueno.php";
        $textoCuenta = "Panel del dueño";
    } elseif ($_SESSION["rol"] === "administrador") {
        $enlaceCuenta = "panel_administrador.php";
        $textoCuenta = "Panel del administrador";
    } else {
        $enlaceCuenta = "panel.php";
        $textoCuenta = "Mi cuenta";
    }
}

$sql = "SELECT id_comunidad, nombre, descripcion, ubicacion, imagen
        FROM comunidades
        ORDER BY nombre ASC";

$resultado = $conexion->query($sql);

if (!$resultado) {
    die("Error al consultar comunidades: " . $conexion->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Comunidades | TLALLI VIVA</title>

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
    <a href="voces_bienvenida.php">Voces de nuestras comunidades</a>
    <a href="maquina_tiempo_bienvenida.php">La máquina del tiempo</a>
    <a href="cultura.php">Cultura</a>
    <a href="gastronomia.php">Gastronomía</a>
    <a href="contacto.php">Contacto</a>
    <a href="<?php echo htmlspecialchars($enlaceCuenta); ?>" class="btn-login">
        <?php echo htmlspecialchars($textoCuenta); ?>
    </a>

    <?php if (isset($_SESSION["id_usuario"])): ?>
        <a href="cerrar_sesion.php">Cerrar sesión</a>
    <?php endif; ?>
</nav>

</header>

<main class="seccion-comunidades">

    <div class="introduccion-comunidades">
        <span class="etiqueta-comunidades">NUESTRO TERRITORIO</span>

        <h2>Conoce nuestras comunidades</h2>

        <p class="descripcion-seccion">
            Descubre la riqueza cultural, historia, tradiciones y
            costumbres de las comunidades de Santiago Tianguistenco.
        </p>
        <div style="text-align:center; margin: 20px 0 30px;">
    <a href="mapa_cultural.php" class="boton">
        📍 Explorar mapa cultural
    </a>
</div>
    </div>

    <div class="contenedor-comunidades">

        <?php if ($resultado->num_rows > 0): ?>

            <?php while ($comunidad = $resultado->fetch_assoc()): ?>

                <article class="tarjeta-comunidad">

                    <?php if (!empty($comunidad["imagen"])): ?>

                        <div class="imagen-comunidad">
                            <img
                                src="../<?php echo htmlspecialchars(ltrim($comunidad["imagen"], "/")); ?>"
                                alt="<?php echo htmlspecialchars($comunidad["nombre"]); ?>"
                            >
                        </div>

                    <?php else: ?>

                        <div class="imagen-comunidad imagen-pendiente">
                            <span>🌿</span>
                            <p>Fotografía próximamente</p>
                        </div>

                    <?php endif; ?>

                    <div class="contenido-tarjeta">

                        <h3>
                            <?php echo htmlspecialchars($comunidad["nombre"]); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars(
                                $comunidad["descripcion"] ?? ""
                            ); ?>
                        </p>

                        <span class="ubicacion-comunidad">
                            📍 <?php echo htmlspecialchars(
                                $comunidad["ubicacion"] ?? ""
                            ); ?>
                        </span>

                        <a
                            href="detalle_comunidad.php?id=<?php echo (int)$comunidad["id_comunidad"]; ?>"
                            class="boton-conocer"
                        >
                            Conocer más →
                        </a>

                    </div>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No hay comunidades registradas actualmente.</p>

        <?php endif; ?>

    </div>

</main>

<footer>
    <p>© 2026 TLALLI VIVA | Cultura y tradición de Tianguistenco</p>
</footer>

</body>
</html>

<?php
$resultado->free();
$conexion->close();
?>
