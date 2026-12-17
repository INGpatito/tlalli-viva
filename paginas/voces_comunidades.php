<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

require_once "../conexion.php";

$sql = "SELECT v.*, c.nombre AS nombre_comunidad
        FROM voces_comunidades v
        INNER JOIN comunidades c
        ON v.id_comunidad = c.id_comunidad
        ORDER BY v.fecha_publicacion DESC";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voces de nuestras comunidades | Tlalli Viva</title>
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
        <a href="mapa_cultural.php">Mapa cultural</a>
        <a href="contacto.php">Contacto</a>
    </nav>
</header>

<main class="seccion-comunidades">

    <h2>Voces de nuestras comunidades</h2>

    <p class="descripcion-seccion">
        Escucha las historias, recuerdos y conocimientos
        de quienes mantienen vivas nuestras raíces.
    </p>

    <?php if ($resultado && $resultado->num_rows > 0): ?>

       <div class="contenedor-comunidades contenedor-voces">
            <?php while ($voz = $resultado->fetch_assoc()): ?>

        
                    
<div class="tarjeta-voz tarjeta-voz-doble">

    <div class="voz-columna">

        <?php if (!empty($voz["fotografia"])): ?>
            <img
                src="../imagenes/<?php echo htmlspecialchars($voz["fotografia"]); ?>"
                alt="Fotografía del testimonio"
            >
        <?php endif; ?>

        <div class="contenido-tarjeta">

            <h3>
                <?php echo htmlspecialchars($voz["titulo"]); ?>
            </h3>

            <p>
                <?php echo htmlspecialchars($voz["descripcion"]); ?>
            </p>

            <p>
                <strong>Persona:</strong>
                <?php echo htmlspecialchars($voz["nombre_persona"]); ?>
            </p>

            <p>
                <strong>Comunidad:</strong>
                <?php echo htmlspecialchars($voz["nombre_comunidad"]); ?>
            </p>

            <?php if (!empty($voz["tipo_relato"])): ?>
                <p>
                    <strong>Tipo de relato:</strong>
                    <?php echo htmlspecialchars($voz["tipo_relato"]); ?>
                </p>
            <?php endif; ?>

            <audio controls>
                <?php
                $extension = strtolower(pathinfo($voz["archivo_audio"], PATHINFO_EXTENSION));
                $tipo_audio = "audio/mpeg";

                if ($extension === "m4a") {
                    $tipo_audio = "audio/mp4";
                } elseif ($extension === "wav") {
                    $tipo_audio = "audio/wav";
                } elseif ($extension === "ogg") {
                    $tipo_audio = "audio/ogg";
                }
                ?>

                <source
                    src="../audios/<?php echo htmlspecialchars($voz["archivo_audio"]); ?>"
                    type="<?php echo $tipo_audio; ?>"
                >

                Tu navegador no permite reproducir este audio.
            </audio>

        </div>
    </div>

    <div class="transcripcion-voz">
        <h3>Transcripción en español</h3>

        <?php if (!empty($voz["transcripcion_espanol"])): ?>
            <p>
                <?php echo nl2br(htmlspecialchars($voz["transcripcion_espanol"])); ?>
            </p>
        <?php else: ?>
            <p>La transcripción estará disponible próximamente.</p>
        <?php endif; ?>
    </div>

</div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <p class="descripcion-seccion">
            Próximamente encontrarás aquí los testimonios
            de nuestros habitantes y artesanos.
        </p>

    <?php endif; ?>

</main>

<footer>
    <p>© 2026 Tlalli Viva | Cultura y tradición de Tianguistenco</p>
</footer>

</body>
</html>