<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    $destino = "detalle_comunidad.php?id=" . (int)($_GET["id"] ?? 0);
    header("Location: login.php?destino=" . urlencode($destino));
    exit;
}

require_once "../conexion.php";

function limpiar($valor) {
    return htmlspecialchars((string)($valor ?? ""), ENT_QUOTES, "UTF-8");
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: comunidades.php");
    exit;
}

$idUsuario = (int)$_SESSION["id_usuario"];

if (empty($_SESSION["token_tlalli"])) {
    $_SESSION["token_tlalli"] = bin2hex(random_bytes(32));
}

$token = $_SESSION["token_tlalli"];

$tablas = [
    "comunidad" => ["comunidades", "id_comunidad"],
    "atractivo" => ["atractivos", "id_atractivo"],
    "artesania" => ["artesanias", "id_artesania"],
    "gastronomia" => ["gastronomia", "id_gastronomia"],
    "festividad" => ["festividades", "id_festividad"]
];

$mensaje = "";

// Procesar favoritos y reseñas
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $tipo = $_POST["tipo_elemento"] ?? "";
    $idElemento = filter_input(INPUT_POST, "id_elemento", FILTER_VALIDATE_INT);
    $accion = $_POST["accion"] ?? "";
    $tokenRecibido = $_POST["token"] ?? "";

    if (!hash_equals($token, $tokenRecibido)) {
        die("Solicitud no válida.");
    }

    if (!isset($tablas[$tipo]) || !$idElemento) {
        die("Elemento no válido.");
    }

    // Comprobar que el elemento pertenece a la comunidad actual
    [$tabla, $columna] = $tablas[$tipo];

    if ($tipo === "comunidad") {
        $verificar = $conexion->prepare(
            "SELECT id_comunidad FROM comunidades WHERE id_comunidad = ?"
        );
        $verificar->bind_param("i", $idElemento);
    } else {
        $verificar = $conexion->prepare(
            "SELECT $columna FROM $tabla
             WHERE $columna = ? AND id_comunidad = ?"
        );
        $verificar->bind_param("ii", $idElemento, $id);
    }

    $verificar->execute();
    $existe = $verificar->get_result()->num_rows > 0;
    $verificar->close();

    if (!$existe) {
        die("El elemento no pertenece a esta comunidad.");
    }

    if ($accion === "favorito") {

        $consulta = $conexion->prepare(
            "SELECT id_favorito FROM favoritos_tlalli
             WHERE id_usuario = ? AND tipo_elemento = ? AND id_elemento = ?"
        );
        $consulta->bind_param("isi", $idUsuario, $tipo, $idElemento);
        $consulta->execute();
        $favoritoExiste = $consulta->get_result()->num_rows > 0;
        $consulta->close();

        if ($favoritoExiste) {
            $consulta = $conexion->prepare(
                "DELETE FROM favoritos_tlalli
                 WHERE id_usuario = ? AND tipo_elemento = ? AND id_elemento = ?"
            );
            $consulta->bind_param("isi", $idUsuario, $tipo, $idElemento);
            $consulta->execute();
            $consulta->close();
        } else {
            $consulta = $conexion->prepare(
                "INSERT IGNORE INTO favoritos_tlalli
                 (id_usuario, tipo_elemento, id_elemento)
                 VALUES (?, ?, ?)"
            );
            $consulta->bind_param("isi", $idUsuario, $tipo, $idElemento);
            $consulta->execute();
            $consulta->close();
        }

    } elseif ($accion === "resena") {

        $calificacion = filter_input(INPUT_POST, "calificacion", FILTER_VALIDATE_INT);
        $comentario = trim($_POST["comentario"] ?? "");

        if (!$calificacion || $calificacion < 1 || $calificacion > 5) {
            $mensaje = "Selecciona una calificación de 1 a 5 estrellas.";
        } elseif ($comentario === "" || mb_strlen($comentario) > 1000) {
            $mensaje = "Escribe un comentario de hasta 1000 caracteres.";
        } else {
            $consulta = $conexion->prepare(
                "INSERT IGNORE INTO resenas_tlalli
                 (id_usuario, tipo_elemento, id_elemento, calificacion, comentario)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $consulta->bind_param(
                "isiis",
                $idUsuario,
                $tipo,
                $idElemento,
                $calificacion,
                $comentario
            );
            $consulta->execute();

            if ($consulta->affected_rows > 0) {
                $mensaje = "¡Tu reseña se publicó correctamente!";
            } else {
                $mensaje = "Ya publicaste una reseña para este elemento.";
            }

            $consulta->close();
        }
    }

    if ($accion === "favorito" || ($accion === "resena" && $mensaje === "")) {
        header("Location: detalle_comunidad.php?id=" . $id);
        exit;
    }
}

// Consultar comunidad
$consulta = $conexion->prepare(
    "SELECT * FROM comunidades WHERE id_comunidad = ?"
);
$consulta->bind_param("i", $id);
$consulta->execute();
$comunidad = $consulta->get_result()->fetch_assoc();
$consulta->close();

if (!$comunidad) {
    die("La comunidad solicitada no existe.");
}

// Consultar las cuatro secciones
$consulta = $conexion->prepare(
    "SELECT a.*, c.nombre AS categoria
     FROM atractivos a
     LEFT JOIN categorias c ON a.id_categoria = c.id_categoria
     WHERE a.id_comunidad = ?
     ORDER BY a.nombre ASC"
);
$consulta->bind_param("i", $id);
$consulta->execute();
$atractivos = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();

$consulta = $conexion->prepare(
    "SELECT * FROM artesanias WHERE id_comunidad = ? ORDER BY nombre ASC"
);
$consulta->bind_param("i", $id);
$consulta->execute();
$artesanias = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();

$consulta = $conexion->prepare(
    "SELECT * FROM gastronomia WHERE id_comunidad = ? ORDER BY nombre ASC"
);
$consulta->bind_param("i", $id);
$consulta->execute();
$gastronomia = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();

$consulta = $conexion->prepare(
    "SELECT * FROM festividades WHERE id_comunidad = ? ORDER BY fecha_inicio ASC"
);
$consulta->bind_param("i", $id);
$consulta->execute();
$festividades = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();

// Mostrar favoritos, calificaciones y reseñas de un elemento
function mostrarInteracciones($conexion, $tipo, $idElemento, $idUsuario, $token) {

    $consulta = $conexion->prepare(
        "SELECT id_favorito FROM favoritos_tlalli
         WHERE id_usuario = ? AND tipo_elemento = ? AND id_elemento = ?"
    );
    $consulta->bind_param("isi", $idUsuario, $tipo, $idElemento);
    $consulta->execute();
    $esFavorito = $consulta->get_result()->num_rows > 0;
    $consulta->close();

    $consulta = $conexion->prepare(
        "SELECT AVG(calificacion) AS promedio, COUNT(*) AS total
         FROM resenas_tlalli
         WHERE tipo_elemento = ? AND id_elemento = ?"
    );
    $consulta->bind_param("si", $tipo, $idElemento);
    $consulta->execute();
    $resumen = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    $consulta = $conexion->prepare(
        "SELECT id_resena FROM resenas_tlalli
         WHERE id_usuario = ? AND tipo_elemento = ? AND id_elemento = ?"
    );
    $consulta->bind_param("isi", $idUsuario, $tipo, $idElemento);
    $consulta->execute();
    $yaReseno = $consulta->get_result()->num_rows > 0;
    $consulta->close();

    ?>
    <div class="interacciones-tlalli">

        <form method="POST">
            <input type="hidden" name="token" value="<?php echo limpiar($token); ?>">
            <input type="hidden" name="tipo_elemento" value="<?php echo limpiar($tipo); ?>">
            <input type="hidden" name="id_elemento" value="<?php echo (int)$idElemento; ?>">
            <input type="hidden" name="accion" value="favorito">

            <button type="submit" class="boton-favorito">
                <?php echo $esFavorito ? "♥ Quitar de favoritos" : "♡ Agregar a favoritos"; ?>
            </button>
        </form>

        <p>
            <strong>Calificación:</strong>
            <?php
            if ($resumen["total"] > 0) {
                echo str_repeat("★", (int)round($resumen["promedio"]));
                echo " " . number_format((float)$resumen["promedio"], 1) . "/5";
                echo " (" . (int)$resumen["total"] . " reseñas)";
            } else {
                echo "Todavía no hay calificaciones.";
            }
            ?>
        </p>

        <?php if (!$yaReseno): ?>
            <form method="POST" class="formulario-resena">
                <input type="hidden" name="token" value="<?php echo limpiar($token); ?>">
                <input type="hidden" name="tipo_elemento" value="<?php echo limpiar($tipo); ?>">
                <input type="hidden" name="id_elemento" value="<?php echo (int)$idElemento; ?>">
                <input type="hidden" name="accion" value="resena">

                <label>Tu calificación:</label>
                <select name="calificacion" required>
                    <option value="">Selecciona estrellas</option>
                    <option value="1">★☆☆☆☆ - 1 estrella</option>
                    <option value="2">★★☆☆☆ - 2 estrellas</option>
                    <option value="3">★★★☆☆ - 3 estrellas</option>
                    <option value="4">★★★★☆ - 4 estrellas</option>
                    <option value="5">★★★★★ - 5 estrellas</option>
                </select>

                <label>Escribe tu reseña:</label>
                <textarea name="comentario" maxlength="1000" required></textarea>

                <button type="submit">Publicar reseña</button>
            </form>
        <?php else: ?>
            <p>Ya publicaste una reseña para este elemento.</p>
        <?php endif; ?>

        <div class="lista-resenas">
            <h4>Opiniones de los usuarios</h4>
            <?php
            $consulta = $conexion->prepare(
                "SELECT r.calificacion, r.comentario, r.fecha_resena,
                        u.nombre_usuario
                 FROM resenas_tlalli r
                 INNER JOIN usuarios u ON r.id_usuario = u.id_usuario
                 WHERE r.tipo_elemento = ? AND r.id_elemento = ?
                 ORDER BY r.fecha_resena DESC"
            );
            $consulta->bind_param("si", $tipo, $idElemento);
            $consulta->execute();
            $opiniones = $consulta->get_result();

            if ($opiniones->num_rows > 0):
                while ($opinion = $opiniones->fetch_assoc()):
                    ?>
                    <article class="opinion-tlalli">
                        <strong><?php echo limpiar($opinion["nombre_usuario"]); ?></strong>
                        <p><?php echo str_repeat("★", (int)$opinion["calificacion"]); ?></p>
                        <p><?php echo nl2br(limpiar($opinion["comentario"])); ?></p>
                        <small><?php echo limpiar($opinion["fecha_resena"]); ?></small>
                    </article>
                    <?php
                endwhile;
            else:
                echo "<p>Aún no hay reseñas.</p>";
            endif;

            $consulta->close();
            ?>
        </div>

    </div>
    <?php
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo limpiar($comunidad["nombre"]); ?> | TLALLI VIVA</title>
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
        <a href="panel.php">Mi cuenta</a>
        <a href="cerrar_sesion.php">Cerrar sesión</a>
    </nav>
</header>

<main class="detalle-comunidad">

    <?php if ($mensaje !== ""): ?>
        <p class="mensaje-vacio"><?php echo limpiar($mensaje); ?></p>
    <?php endif; ?>

    <section class="presentacion-comunidad">
        <span class="etiqueta-comunidades">CONOCE NUESTRAS RAÍCES</span>
        <h1><?php echo limpiar($comunidad["nombre"]); ?></h1>
        <p><?php echo limpiar($comunidad["descripcion"]); ?></p>
        <span>📍 <?php echo limpiar($comunidad["ubicacion"]); ?></span>

        <?php if (!empty($comunidad["imagen"])): ?>
            <img src="../<?php echo limpiar(ltrim($comunidad["imagen"], "/")); ?>"
                 alt="<?php echo limpiar($comunidad["nombre"]); ?>">
        <?php endif; ?>

        <?php
        mostrarInteracciones(
            $conexion,
            "comunidad",
            $id,
            $idUsuario,
            $token
        );
        ?>
    </section>

    <section class="contenido-cultural">

        <h2>Atractivos turísticos</h2>
        <?php if ($atractivos): ?>
            <div class="rejilla-cultural">
                <?php foreach ($atractivos as $item): ?>
                    <article class="tarjeta-cultural">
                        <?php if (!empty($item["imagen"])): ?>
                            <img src="../<?php echo limpiar(ltrim($item["imagen"], "/")); ?>"
                                 alt="<?php echo limpiar($item["nombre"]); ?>">
                        <?php endif; ?>
                        <div class="contenido-cultural-tarjeta">
                            <h3><?php echo limpiar($item["nombre"]); ?></h3>
                            <span class="categoria-cultural"><?php echo limpiar($item["categoria"] ?? "Atractivo"); ?></span>
                            <p><?php echo limpiar($item["descripcion"]); ?></p>
                            <p>📍 <?php echo limpiar($item["ubicacion"]); ?></p>
                            <?php mostrarInteracciones($conexion, "atractivo", $item["id_atractivo"], $idUsuario, $token); ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="sin-contenido">Próximamente agregaremos información sobre los atractivos de esta comunidad.</p>
        <?php endif; ?>

        <h2>Artesanías</h2>
        <?php if ($artesanias): ?>
            <div class="rejilla-cultural">
                <?php foreach ($artesanias as $item): ?>
                    <article class="tarjeta-cultural">
                        <?php if (!empty($item["imagen"])): ?>
                            <img src="../<?php echo limpiar(ltrim($item["imagen"], "/")); ?>"
                                 alt="<?php echo limpiar($item["nombre"]); ?>">
                        <?php endif; ?>
                        <div class="contenido-cultural-tarjeta">
                            <h3><?php echo limpiar($item["nombre"]); ?></h3>
                            <p><?php echo limpiar($item["descripcion"]); ?></p>
                            <p><strong>Materiales:</strong> <?php echo limpiar($item["materiales"]); ?></p>
                            <p><strong>Elaboración:</strong> <?php echo limpiar($item["proceso_elaboracion"]); ?></p>
                            <?php mostrarInteracciones($conexion, "artesania", $item["id_artesania"], $idUsuario, $token); ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="sin-contenido">Próximamente agregaremos información sobre las artesanías de esta comunidad.</p>
        <?php endif; ?>

        <h2>Gastronomía</h2>
        <?php if ($gastronomia): ?>
            <div class="rejilla-cultural">
                <?php foreach ($gastronomia as $item): ?>
                    <article class="tarjeta-cultural">
                        <?php if (!empty($item["imagen"])): ?>
                            <img src="../<?php echo limpiar(ltrim($item["imagen"], "/")); ?>"
                                 alt="<?php echo limpiar($item["nombre"]); ?>">
                        <?php endif; ?>
                        <div class="contenido-cultural-tarjeta">
                            <h3><?php echo limpiar($item["nombre"]); ?></h3>
                            <p><?php echo limpiar($item["descripcion"]); ?></p>
                            <p><strong>Ingredientes:</strong> <?php echo limpiar($item["ingredientes"]); ?></p>
                            <p><strong>Preparación:</strong> <?php echo limpiar($item["preparacion"]); ?></p>
                            <?php mostrarInteracciones($conexion, "gastronomia", $item["id_gastronomia"], $idUsuario, $token); ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="sin-contenido">Próximamente agregaremos información gastronómica de esta comunidad.</p>
        <?php endif; ?>

        <h2>Festividades y tradiciones</h2>
        <?php if ($festividades): ?>
            <div class="rejilla-cultural">
                <?php foreach ($festividades as $item): ?>
                    <article class="tarjeta-cultural">
                        <?php if (!empty($item["imagen"])): ?>
                            <img src="../<?php echo limpiar(ltrim($item["imagen"], "/")); ?>"
                                 alt="<?php echo limpiar($item["nombre"]); ?>">
                        <?php endif; ?>
                        <div class="contenido-cultural-tarjeta">
                            <h3><?php echo limpiar($item["nombre"]); ?></h3>
                            <p><?php echo limpiar($item["descripcion"]); ?></p>
                            <p><strong>Fecha de inicio:</strong> <?php echo limpiar($item["fecha_inicio"]); ?></p>
                            <p><strong>Fecha de término:</strong> <?php echo limpiar($item["fecha_fin"]); ?></p>
                            <p>📍 <?php echo limpiar($item["ubicacion"]); ?></p>
                            <?php mostrarInteracciones($conexion, "festividad", $item["id_festividad"], $idUsuario, $token); ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="sin-contenido">Próximamente agregaremos información sobre las festividades de esta comunidad.</p>
        <?php endif; ?>

    </section>
<a href="mapa_cultural.php" class="boton-regresar">
    ← Volver al mapa cultural
</a>
    <a href="comunidades.php" class="boton-conocer">← Regresar a las comunidades</a>

</main>

<footer>
    <p>© 2026 TLALLI VIVA | Cultura y tradición de Tianguistenco</p>
</footer>

</body>
</html>

<?php
$conexion->close();
?>
