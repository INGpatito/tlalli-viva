<?php
session_start();
require_once "../conexion.php";

$enlaceCuenta = "login.php";
$textoCuenta = "Iniciar sesión";

if (isset($_SESSION["id_usuario"])) {
    if (($_SESSION["rol"] ?? "") === "dueno") {
        $enlaceCuenta = "panel_dueno.php";
        $textoCuenta = "Panel del dueño";
    } elseif (($_SESSION["rol"] ?? "") === "administrador") {
        $enlaceCuenta = "panel_administrador.php";
        $textoCuenta = "Panel del administrador";
    } else {
        $enlaceCuenta = "panel.php";
        $textoCuenta = "Mi cuenta";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto | Tlalli Viva</title>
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
        <?php if (isset($_SESSION["id_usuario"])): ?>
            <a href="cultura.php">Cultura</a>
            <a href="artesanias.php">Artesanías</a>
            <a href="gastronomia.php">Gastronomía</a>
            <a href="festividades.php">Festividades</a>
        <?php endif; ?>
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
    <h2>Contáctanos</h2>

    <p class="descripcion-seccion">
        ¿Tienes alguna duda, sugerencia o información que quieras compartir?
        Nos gustaría conocer tu opinión.
    </p>

    <div class="tarjeta-autenticacion tarjeta-contacto">
        <div class="contenido-tarjeta">
            <form action="enviar_contacto.php" method="POST">

               <div class="campo-login">
    <label for="nombre">Nombre completo</label>
    <input type="text" id="nombre" name="nombre"
           placeholder="Escribe tu nombre completo" required>
</div>

<div class="campo-login">
    <label for="correo">Correo electrónico</label>
    <input type="email" id="correo" name="correo"
           placeholder="ejemplo@correo.com" required>
</div>

<div class="campo-login">
    <label for="asunto">Asunto</label>
    <input type="text" id="asunto" name="asunto"
           placeholder="¿Sobre qué deseas escribir?" required>
</div>

<div class="campo-login">
    <label for="mensaje">Mensaje</label>
    <textarea id="mensaje" name="mensaje" rows="6"
              placeholder="Cuéntanos tus dudas o sugerencias..."
              required></textarea>
</div>

<button type="submit" class="boton-login">
    Enviar mensaje
</button>

            </form>
        </div>
    </div>
</main>

<footer>
    <p>© 2026 Tlalli Viva | Cultura y tradición de Tianguistenco</p>
</footer>

</body>
</html>
