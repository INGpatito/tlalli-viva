<?php
session_start();

$enlacePanel = "paginas/login.php";
$textoEnlace = "Iniciar sesión";

if (isset($_SESSION["id_usuario"])) {

    if ($_SESSION["rol"] === "dueno") {
        $enlacePanel = "paginas/panel_dueno.php";
        $textoEnlace = "Panel del dueño";

    } elseif ($_SESSION["rol"] === "administrador") {
        $enlacePanel = "paginas/panel_administrador.php";
        $textoEnlace = "Panel del administrador";

    } else {
        $enlacePanel = "paginas/panel.php";
        $textoEnlace = "Mi cuenta";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tlalli Viva | Cultura y Tradición</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<header class="encabezado">

    <div class="logo">
        <h1>TLALLI VIVA</h1>
        <p>Raíces, cultura y tradición</p>
    </div>

  <nav>
    <a href="index.php">Inicio</a>
    <a href="paginas/comunidades.php">Comunidades</a>
    <a href="paginas/maquina_tiempo_bienvenida.php">La máquina del tiempo</a>

    <?php if (isset($_SESSION["id_usuario"])): ?>

        <a href="paginas/cultura.php">Cultura</a>
        <a href="paginas/artesanias.php">Artesanías</a>
        <a href="paginas/gastronomia.php">Gastronomía</a>
        <a href="paginas/festividades.php">Festividades</a>
        <a href="paginas/voces_comunidades.php">Voces de nuestras comunidades</a>
        <a href="paginas/aprende_lenguas.php">Aprende lenguas</a>
      

    <?php endif; ?> 
  <a href="paginas/bienvenida_tradicion.php">¿Qué tradición eres?</a>
    <a href="paginas/contacto.php">Contacto</a>

    <a href="<?php echo htmlspecialchars($enlacePanel); ?>" class="btn-login">
        <?php echo htmlspecialchars($textoEnlace); ?>
    </a>

    <?php if (isset($_SESSION["id_usuario"])): ?>
        <a href="paginas/cerrar_sesion.php">Cerrar sesión</a>
    <?php endif; ?>
</nav>

</header>

<main>

    <section class="portada">

        <div class="portada-contenido">

            <span>ESTADO DE MÉXICO</span>

            <h2>Descubre la riqueza cultural de Tianguistenco</h2>

            <p>
                Conoce sus comunidades, tradiciones, artesanías,
                gastronomía y el patrimonio que mantiene vivas
                nuestras raíces.
            </p>

            <a href="paginas/comunidades.php" class="boton">
                Explorar comunidades
            </a>

        </div>

    </section>

    <section class="introduccion">

        <h2>Bienvenidos a Tlalli Viva</h2>

        <p>
            Un espacio dedicado a preservar, compartir y promover
            la identidad cultural de las comunidades de
            Santiago Tianguistenco.
        </p>

    </section>

</main>

<footer>
    <p>© 2026 Tlalli Viva | Cultura y tradición de Tianguistenco</p>
</footer>

</body>
</html>