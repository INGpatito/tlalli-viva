<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["rol"] !== "administrador") {
    echo "No tienes permiso para acceder a esta sección.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Administrador | TLALLI VIVA</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<div class="panel-layout">

    <aside class="panel-menu">

        <div class="panel-marca">
            <h2>TLALLI VIVA</h2>
            <p>Raíces, cultura y tradición</p>
        </div>

        <h3>Administración</h3>

        <a href="../index.php">⌂ Página principal</a>
        <a href="panel_administrador.php">▦ Resumen general</a>
        <a href="usuarios.php">♙ Consultar usuarios</a>
        <a href="resenas.php">☆ Consultar reseñas</a>
        <a href="administrar_voces.php">♫ Administrar voces</a>

        <a href="cerrar_sesion.php" class="cerrar-panel">
            Cerrar sesión
        </a>

    </aside>

    <main class="panel-contenido">

        <div class="panel-superior">
            <div>
                <h1>Panel del administrador</h1>
                <p>Supervisión de TLALLI VIVA</p>
            </div>

            <span class="panel-etiqueta">Administrador</span>
        </div>

        <section class="panel-bienvenida">
            <h2>
                ¡Bienvenido,
                <?php echo htmlspecialchars($_SESSION["nombre"]); ?>!
            </h2>

            <p>
                Desde aquí puedes consultar la información
                de los usuarios, revisar las reseñas y
                administrar los testimonios de las comunidades.
            </p>
        </section>

        <h2 class="panel-titulo-seccion">
            Herramientas de administración
        </h2>

        <div class="panel-tarjetas">

            <a href="usuarios.php" class="panel-tarjeta">
                <div class="panel-icono">👥</div>
                <h3>Consultar usuarios</h3>
                <p>
                    Consulta la información de las personas
                    registradas en TLALLI VIVA.
                </p>
            </a>

            <a href="resenas.php" class="panel-tarjeta">
                <div class="panel-icono">💬</div>
                <h3>Consultar reseñas</h3>
                <p>
                    Revisa las calificaciones, comentarios
                    y autores de las reseñas.
                </p>
            </a>

            <a href="administrar_voces.php" class="panel-tarjeta">
                <div class="panel-icono">🎙️</div>
                <h3>Administrar voces</h3>
                <p>
                    Agrega testimonios y audios de los
                    habitantes de nuestras comunidades.
                </p>
            </a>

        </div>

        <div class="panel-nota">
            Este espacio está destinado exclusivamente
            a la supervisión y administración de contenidos
            de TLALLI VIVA.
        </div>

    </main>

</div>

</body>
</html>
