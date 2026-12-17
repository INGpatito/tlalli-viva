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

require_once "../conexion.php";

if (empty($_SESSION["token_voces"])) {
    $_SESSION["token_voces"] = bin2hex(random_bytes(32));
}

$mensaje = "";

/* PROCESAR ACCIONES */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["token"]) ||
        !hash_equals($_SESSION["token_voces"], $_POST["token"])
    ) {
        die("Solicitud no válida.");
    }

    /* ELIMINAR TESTIMONIO */
    if ($_POST["accion"] === "eliminar") {

        $id_voz = (int) $_POST["id_voz"];

        $stmt = $conexion->prepare(
            "SELECT archivo_audio, fotografia
             FROM voces_comunidades
             WHERE id_voz = ?"
        );

        $stmt->bind_param("i", $id_voz);
        $stmt->execute();
        $archivo = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($archivo) {

            $stmt = $conexion->prepare(
                "DELETE FROM voces_comunidades WHERE id_voz = ?"
            );

            $stmt->bind_param("i", $id_voz);

            if ($stmt->execute()) {

                $ruta_audio = __DIR__ . "/../audios/" .
                    basename($archivo["archivo_audio"]);

                if (is_file($ruta_audio)) {
                    unlink($ruta_audio);
                }

                if (!empty($archivo["fotografia"])) {
                    $ruta_foto = __DIR__ . "/../imagenes/" .
                        basename($archivo["fotografia"]);

                    if (is_file($ruta_foto)) {
                        unlink($ruta_foto);
                    }
                }

                $mensaje = "El testimonio se eliminó correctamente.";

            } else {
                $mensaje = "No se pudo eliminar el testimonio.";
            }

            $stmt->close();

        } else {
            $mensaje = "No se encontró el testimonio.";
        }
    }

    /* AGREGAR TESTIMONIO */
    if ($_POST["accion"] === "agregar") {

        $id_comunidad = (int) $_POST["id_comunidad"];
        $nombre_persona = trim($_POST["nombre_persona"]);
        $titulo = trim($_POST["titulo"]);
        $descripcion = trim($_POST["descripcion"]);
        $transcripcion_espanol = trim($_POST["transcripcion_espanol"] ?? "");
        $tipo_relato = trim($_POST["tipo_relato"]);

        if (
            $id_comunidad <= 0 ||
            $nombre_persona === "" ||
            $titulo === "" ||
            $tipo_relato === ""
        ) {
            $mensaje = "Completa todos los campos obligatorios.";

        } elseif (
            !isset($_FILES["audio"]) ||
            $_FILES["audio"]["error"] !== UPLOAD_ERR_OK
        ) {
            $mensaje = "Debes seleccionar un archivo de audio válido.";

        } else {

            $tipos_audio = [
                "audio/mpeg" => "mp3",
                "audio/wav" => "wav",
                "audio/x-wav" => "wav",
                "audio/ogg" => "ogg",
                "application/ogg" => "ogg",
                "audio/mp4" => "m4a",
                "audio/x-m4a" => "m4a"
            ];

            $tipos_imagen = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime_audio = $finfo->file($_FILES["audio"]["tmp_name"]);

            if (
                !isset($tipos_audio[$mime_audio]) ||
                $_FILES["audio"]["size"] > 20 * 1024 * 1024
            ) {
                $mensaje = "El audio debe ser MP3, WAV, OGG o M4A y pesar máximo 20 MB.";

            } else {

                $carpeta_audio = __DIR__ . "/../audios/";

                if (!is_dir($carpeta_audio) || !is_writable($carpeta_audio)) {
                    $mensaje = "No se puede acceder a la carpeta de audios.";

                } else {

                    $archivo_audio = "voz_" .
                        bin2hex(random_bytes(8)) . "." .
                        $tipos_audio[$mime_audio];

                    $ruta_audio = $carpeta_audio . $archivo_audio;

                    if (move_uploaded_file(
                        $_FILES["audio"]["tmp_name"],
                        $ruta_audio
                    )) {

                        $archivo_fotografia = null;
                        $ruta_imagen = null;
                        $error_imagen = false;

                        if (
                            isset($_FILES["fotografia"]) &&
                            $_FILES["fotografia"]["error"] !== UPLOAD_ERR_NO_FILE
                        ) {

                            if ($_FILES["fotografia"]["error"] !== UPLOAD_ERR_OK) {
                                $error_imagen = true;

                            } else {

                                $mime_imagen = $finfo->file(
                                    $_FILES["fotografia"]["tmp_name"]
                                );

                                if (
                                    !isset($tipos_imagen[$mime_imagen]) ||
                                    $_FILES["fotografia"]["size"] > 5 * 1024 * 1024
                                ) {
                                    $error_imagen = true;

                                } else {

                                    $archivo_fotografia = "voz_" .
                                        bin2hex(random_bytes(8)) . "." .
                                        $tipos_imagen[$mime_imagen];

                                    $ruta_imagen = __DIR__ .
                                        "/../imagenes/" .
                                        $archivo_fotografia;

                                    if (!move_uploaded_file(
                                        $_FILES["fotografia"]["tmp_name"],
                                        $ruta_imagen
                                    )) {
                                        $error_imagen = true;
                                    }
                                }
                            }
                        }

                        if ($error_imagen) {

                            if (is_file($ruta_audio)) {
                                unlink($ruta_audio);
                            }

                            $mensaje = "La fotografía no es válida o no pudo guardarse.";

                        } else {

                            $sql = "INSERT INTO voces_comunidades
                                    (id_comunidad, nombre_persona, titulo,
                                     descripcion, tipo_relato, transcripcion_espanol,
                                     archivo_audio, fotografia)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

                            $stmt = $conexion->prepare($sql);

                            $stmt->bind_param(
                                "isssssss",
                                $id_comunidad,
                                $nombre_persona,
                                $titulo,
                                $descripcion,
                                $tipo_relato,
                                $transcripcion_espanol,
                                $archivo_audio,
                                $archivo_fotografia
                            );

                            if ($stmt->execute()) {
                                $mensaje = "¡Testimonio guardado correctamente!";
                            } else {

                                unlink($ruta_audio);

                                if ($ruta_imagen !== null &&
                                    is_file($ruta_imagen)) {
                                    unlink($ruta_imagen);
                                }

                                $mensaje = "No se pudo guardar el testimonio.";
                            }

                            $stmt->close();
                        }

                    } else {
                        $mensaje = "No se pudo guardar el archivo de audio.";
                    }
                }
            }
        }
    }

    /* EDITAR / REEMPLAZAR AUDIO DE UN TESTIMONIO */
    if ($_POST["accion"] === "editar_audio") {
        $id_voz = (int) ($_POST["id_voz"] ?? 0);

        if ($id_voz <= 0 || !isset($_FILES["nuevo_audio"]) ||
            $_FILES["nuevo_audio"]["error"] === UPLOAD_ERR_NO_FILE) {
            $mensaje = "Selecciona el nuevo archivo de audio.";
        } elseif ($_FILES["nuevo_audio"]["error"] !== UPLOAD_ERR_OK) {
            $mensaje = "Ocurrió un error al subir el audio.";
        } else {
            $tipos_audio_edicion = [
                "audio/mpeg" => "mp3",
                "audio/wav" => "wav",
                "audio/x-wav" => "wav",
                "audio/ogg" => "ogg",
                "application/ogg" => "ogg",
                "audio/mp4" => "m4a",
                "audio/x-m4a" => "m4a"
            ];

            $finfo_edicion = new finfo(FILEINFO_MIME_TYPE);
            $mime_edicion = $finfo_edicion->file($_FILES["nuevo_audio"]["tmp_name"]);

            if (!isset($tipos_audio_edicion[$mime_edicion]) ||
                $_FILES["nuevo_audio"]["size"] > 20 * 1024 * 1024) {
                $mensaje = "El audio debe ser MP3, WAV, OGG o M4A y pesar máximo 20 MB.";
            } else {
                $carpeta_audio_edicion = __DIR__ . "/../audios/";

                if (!is_dir($carpeta_audio_edicion) ||
                    !is_writable($carpeta_audio_edicion)) {
                    $mensaje = "No se puede acceder a la carpeta de audios.";
                } else {
                    $stmt = $conexion->prepare(
                        "SELECT archivo_audio FROM voces_comunidades WHERE id_voz = ?"
                    );
                    $stmt->bind_param("i", $id_voz);
                    $stmt->execute();
                    $registro_audio = $stmt->get_result()->fetch_assoc();
                    $stmt->close();

                    if (!$registro_audio) {
                        $mensaje = "No se encontró el testimonio.";
                    } else {
                        $nuevo_nombre_audio = "voz_" . bin2hex(random_bytes(8)) .
                            "." . $tipos_audio_edicion[$mime_edicion];
                        $ruta_nuevo_audio = $carpeta_audio_edicion . $nuevo_nombre_audio;

                        if (!move_uploaded_file(
                            $_FILES["nuevo_audio"]["tmp_name"],
                            $ruta_nuevo_audio
                        )) {
                            $mensaje = "No se pudo guardar el nuevo audio.";
                        } else {
                            $stmt = $conexion->prepare(
                                "UPDATE voces_comunidades SET archivo_audio = ? WHERE id_voz = ?"
                            );
                            $stmt->bind_param("si", $nuevo_nombre_audio, $id_voz);

                            if ($stmt->execute()) {
                                $mensaje = "El audio se actualizó correctamente.";

                                if (!empty($registro_audio["archivo_audio"])) {
                                    $ruta_audio_anterior = $carpeta_audio_edicion .
                                        basename($registro_audio["archivo_audio"]);
                                    if (is_file($ruta_audio_anterior)) {
                                        unlink($ruta_audio_anterior);
                                    }
                                }
                            } else {
                                unlink($ruta_nuevo_audio);
                                $mensaje = "No se pudo actualizar el audio.";
                            }
                            $stmt->close();
                        }
                    }
                }
            }
        }
    }
}

/* CONSULTAR COMUNIDADES */
$comunidades = $conexion->query(
    "SELECT id_comunidad, nombre
     FROM comunidades
     ORDER BY nombre"
);

/* CONSULTAR TESTIMONIOS REGISTRADOS */
$sql = "SELECT v.*, c.nombre AS nombre_comunidad
        FROM voces_comunidades v
        INNER JOIN comunidades c
        ON v.id_comunidad = c.id_comunidad
        ORDER BY v.fecha_publicacion DESC";

$voces = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar voces | TLALLI VIVA</title>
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
        <a href="panel_administrador.php">▦ Panel del administrador</a>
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
                <h1>Voces de nuestras comunidades</h1>
                <p>Administración de testimonios y relatos</p>
            </div>

            <span class="panel-etiqueta">Administrador</span>
        </div>

        <?php if (!empty($mensaje)): ?>
            <p class="mensaje">
                <?php echo htmlspecialchars($mensaje); ?>
            </p>
        <?php endif; ?>

        <section class="voces-admin-formulario">

            <h2>Agregar nuevo testimonio</h2>

            <p>
                Registra las historias, recuerdos y conocimientos
                de los habitantes de nuestras comunidades.
            </p>

            <form method="POST" enctype="multipart/form-data">

                <input type="hidden" name="token"
                       value="<?php echo htmlspecialchars($_SESSION["token_voces"]); ?>">

                <input type="hidden" name="accion" value="agregar">

                <div class="campo-login">
                    <label for="comunidad">Comunidad</label>
                    <select id="comunidad" name="id_comunidad" required>
                        <option value="">Selecciona una comunidad</option>

                        <?php while ($comunidad = $comunidades->fetch_assoc()): ?>
                            <option value="<?php echo $comunidad["id_comunidad"]; ?>">
                                <?php echo htmlspecialchars($comunidad["nombre"]); ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="campo-login">
                    <label for="nombre_persona">Nombre de la persona</label>
                    <input type="text" id="nombre_persona"
                           name="nombre_persona" maxlength="150" required>
                </div>

                <div class="campo-login">
                    <label for="titulo">Título del testimonio</label>
                    <input type="text" id="titulo" name="titulo"
                           maxlength="200" required>
                </div>

                <div class="campo-login">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion"
                              rows="5"></textarea>
                </div>

                <div class="campo-login">
                    <label for="transcripcion_espanol">Transcripción en español</label>
                    <textarea id="transcripcion_espanol"
                              name="transcripcion_espanol"
                              rows="6"
                              placeholder="Escribe aquí en español lo que se relata en el audio..."></textarea>
                    <small>Escribe la traducción o transcripción del audio en español.</small>
                </div>

                <div class="campo-login">
                    <label for="tipo_relato">Tipo de relato</label>
                    <select id="tipo_relato" name="tipo_relato" required>
                        <option value="">Selecciona una categoría</option>
                        <option value="Tradiciones">Tradiciones</option>
                        <option value="Artesanías">Artesanías</option>
                        <option value="Gastronomía">Gastronomía</option>
                        <option value="Recuerdos">Recuerdos</option>
                        <option value="Festividades">Festividades</option>
                        <option value="Otros">Otros</option>
                    </select>
                </div>

                <div class="campo-login">
                    <label for="audio">Archivo de audio</label>
                    <input type="file" id="audio" name="audio"
                           accept=".mp3,.wav,.ogg,.m4a,audio/*" required>
                    <small>MP3, WAV, OGG o M4A. Máximo 20 MB.</small>
                </div>

                <div class="campo-login">
                    <label for="fotografia">Fotografía (opcional)</label>
                    <input type="file" id="fotografia" name="fotografia"
                           accept="image/jpeg,image/png,image/webp">
                </div>

                <button type="submit" class="boton-login">
                    Guardar testimonio
                </button>

            </form>

        </section>

        <h2 class="panel-titulo-seccion">
            Testimonios registrados
        </h2>

        <div class="voces-admin-lista">

            <?php if ($voces && $voces->num_rows > 0): ?>

                <?php while ($voz = $voces->fetch_assoc()): ?>

                    <article class="voz-admin-item">

                        <?php if (!empty($voz["fotografia"])): ?>
                            <img
                                src="../imagenes/<?php echo rawurlencode(basename($voz["fotografia"])); ?>"
                                alt="Fotografía del testimonio"
                            >
                        <?php endif; ?>

                        <div class="voz-admin-contenido">

                            <h3>
                                <?php echo htmlspecialchars($voz["titulo"]); ?>
                            </h3>

                            <p>
                                <strong>Persona:</strong>
                                <?php echo htmlspecialchars($voz["nombre_persona"]); ?>
                            </p>

                            <p>
                                <strong>Comunidad:</strong>
                                <?php echo htmlspecialchars($voz["nombre_comunidad"]); ?>
                            </p>

                            <p>
                                <strong>Categoría:</strong>
                                <?php echo htmlspecialchars($voz["tipo_relato"]); ?>
                            </p>

                            <p>
                                <?php echo htmlspecialchars($voz["descripcion"]); ?>
                            </p>

                            <?php if (!empty($voz["transcripcion_espanol"])): ?>
                                <div class="transcripcion-voz">
                                    <h4>Transcripción en español</h4>
                                    <p><?php echo nl2br(htmlspecialchars($voz["transcripcion_espanol"])); ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($voz["archivo_audio"])): ?>
                                <?php
                                $extension = strtolower(
                                    pathinfo($voz["archivo_audio"], PATHINFO_EXTENSION)
                                );

                                $tipo_audio = "audio/mpeg";

                                if ($extension === "m4a") {
                                    $tipo_audio = "audio/mp4";
                                } elseif ($extension === "wav") {
                                    $tipo_audio = "audio/wav";
                                } elseif ($extension === "ogg") {
                                    $tipo_audio = "audio/ogg";
                                }
                                ?>

                                <audio controls>
                                    <source
                                        src="../audios/<?php echo rawurlencode(basename($voz["archivo_audio"])); ?>"
                                        type="<?php echo $tipo_audio; ?>"
                                    >
                                    Tu navegador no permite reproducir este audio.
                                </audio>
                            <?php else: ?>
                                <p>Este testimonio todavía no tiene un audio guardado. Puedes agregarlo aquí abajo.</p>
                            <?php endif; ?>

                            <form method="POST" enctype="multipart/form-data" style="margin: 15px 0;">
                                <input type="hidden" name="token"
                                       value="<?php echo htmlspecialchars($_SESSION["token_voces"]); ?>">
                                <input type="hidden" name="accion" value="editar_audio">
                                <input type="hidden" name="id_voz"
                                       value="<?php echo (int) $voz["id_voz"]; ?>">

                                <div class="campo-login">
                                    <label>Reemplazar archivo de audio</label>
                                    <input type="file" name="nuevo_audio"
                                           accept=".mp3,.wav,.ogg,.m4a,audio/*" required>
                                    <small>Selecciona el nuevo audio. El anterior se sustituirá.</small>
                                </div>
                                <button type="submit" class="boton-login">
                                    Actualizar audio
                                </button>
                            </form>

                            <form method="POST"
                                  onsubmit="return confirm('¿Seguro que deseas eliminar este testimonio? También se eliminarán sus archivos.');">

                                <input type="hidden" name="token"
                                       value="<?php echo htmlspecialchars($_SESSION["token_voces"]); ?>">

                                <input type="hidden" name="accion"
                                       value="eliminar">

                                <input type="hidden" name="id_voz"
                                       value="<?php echo (int) $voz["id_voz"]; ?>">

                                <button type="submit" class="boton-eliminar-voz">
                                    Eliminar testimonio
                                </button>

                            </form>

                        </div>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <p class="descripcion-seccion">
                    Todavía no hay testimonios registrados.
                </p>

            <?php endif; ?>

        </div>

    </main>

</div>

</body>
</html>
