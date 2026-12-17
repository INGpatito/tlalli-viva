<?php
session_start();
require_once "../conexion.php";

$error = "";
$mensaje = "";

// Validar que el destino sea una página interna permitida.
function destinoSeguro($destino) {
    $destino = preg_replace('#^paginas/#', '', trim((string)$destino));

    $paginasPermitidas = [
        "que_tradicion_eres.php",
        "mapa_cultural.php",
        "cultura.php",
        "artesanias.php",
        "gastronomia.php",
        "festividades.php",
        "voces_comunidades.php",
        "maquina_tiempo.php",
        "aprende_lenguas.php"
    ];

    if (in_array($destino, $paginasPermitidas, true)) {
        return $destino;
    }

    if (preg_match('/^detalle_comunidad\.php\?id=[1-9][0-9]*$/', $destino)) {
        return $destino;
    }

    return "";
}

$destino = destinoSeguro(
    $_POST["destino"] ?? $_GET["destino"] ?? ""
);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $nombre_usuario = trim($_POST["nombre_usuario"] ?? "");
    $contrasena = $_POST["contrasena"] ?? "";
    $confirmar = $_POST["confirmar"] ?? "";

    if (
        $nombre === "" || $apellido === "" ||
        $correo === "" || $nombre_usuario === "" ||
        $contrasena === "" || $confirmar === ""
    ) {
        $error = "Completa todos los campos.";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "Ingresa un correo electrónico válido.";

    } elseif (strlen($contrasena) < 8) {
        $error = "La contraseña debe tener al menos 8 caracteres.";

    } elseif ($contrasena !== $confirmar) {
        $error = "Las contraseñas no coinciden.";

    } else {

        // Comprobar que el correo y usuario no estén registrados.
        $sql = "SELECT id_usuario FROM usuarios
                WHERE correo = ? OR nombre_usuario = ?
                LIMIT 1";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ss", $correo, $nombre_usuario);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {

            $error = "El correo o nombre de usuario ya está registrado.";

        } else {

            // Todas las cuentas nuevas serán usuarios normales.
            $id_rol = 3;

            // Proteger la contraseña.
            $contrasena_segura = password_hash(
                $contrasena,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO usuarios
                    (id_rol, nombre, apellido, correo,
                     nombre_usuario, contrasena, estado)
                    VALUES (?, ?, ?, ?, ?, ?, 'activo')";

            $stmt_insertar = $conexion->prepare($sql);

            $stmt_insertar->bind_param(
                "isssss",
                $id_rol,
                $nombre,
                $apellido,
                $correo,
                $nombre_usuario,
                $contrasena_segura
            );

            if ($stmt_insertar->execute()) {

                $mensaje = "¡Tu cuenta se creó correctamente! Ya puedes iniciar sesión.";

            } else {

                $error = "No se pudo crear la cuenta. Inténtalo nuevamente.";
            }

            $stmt_insertar->close();
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Crear cuenta | TLALLI VIVA</title>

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
        <a href="login.php">Iniciar sesión</a>
    </nav>

</header>

<main class="seccion-comunidades">

    <h2>Crear una cuenta</h2>

    <p class="descripcion-seccion">
        Regístrate para descubrir la cultura y las tradiciones
        de nuestras comunidades.
    </p>

    <div class="tarjeta-autenticacion">

        <div class="contenido-tarjeta">

            <?php if ($error !== ""): ?>

                <p style="color:#b00020; text-align:center;">
                    <?php echo htmlspecialchars($error); ?>
                </p>

            <?php endif; ?>


            <?php if ($mensaje !== ""): ?>

                <p style="color:green; text-align:center;">
                    <?php echo htmlspecialchars($mensaje); ?>
                </p>

                <p style="text-align:center; margin-top:20px;">
                    <a
                        href="login.php<?php echo $destino !== '' ? '?destino=' . urlencode($destino) : ''; ?>"
                        style="color:#263d2c; font-weight:bold;"
                    >
                        Iniciar sesión
                    </a>
                </p>

            <?php else: ?>

              <form method="POST" action="registro.php">

    <input
        type="hidden"
        name="destino"
        value="<?php echo htmlspecialchars($destino); ?>"
    >

    <div class="campo-login">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre"
               maxlength="100" placeholder="Escribe tu nombre" required>
    </div>

    <div class="campo-login">
        <label for="apellido">Apellido</label>
        <input type="text" id="apellido" name="apellido"
               maxlength="100" placeholder="Escribe tu apellido" required>
    </div>

    <div class="campo-login">
        <label for="correo">Correo electrónico</label>
        <input type="email" id="correo" name="correo"
               maxlength="150" placeholder="ejemplo@correo.com" required>
    </div>

    <div class="campo-login">
        <label for="nombre_usuario">Nombre de usuario</label>
        <input type="text" id="nombre_usuario" name="nombre_usuario"
               maxlength="50" placeholder="Elige un nombre de usuario" required>
    </div>

    <div class="campo-login">
        <label for="contrasena">Contraseña</label>
        <input type="password" id="contrasena" name="contrasena"
               minlength="8" placeholder="Mínimo 8 caracteres" required>
    </div>

    <div class="campo-login">
        <label for="confirmar">Confirmar contraseña</label>
        <input type="password" id="confirmar" name="confirmar"
               minlength="8" placeholder="Repite tu contraseña" required>
    </div>

    <button type="submit" class="boton-login">
        Crear cuenta
    </button>

</form>
            <?php endif; ?>

            <p style="text-align:center; margin-top:20px;">
                ¿Ya tienes una cuenta?

                <a
                    href="login.php<?php echo $destino !== '' ? '?destino=' . urlencode($destino) : ''; ?>"
                    style="color:#263d2c; font-weight:bold;"
                >
                    Inicia sesión
                </a>
            </p>

        </div>

    </div>

</main>

<footer>
    <p>© 2026 TLALLI VIVA | Cultura y tradición de Tianguistenco</p>
</footer>

</body>
</html>

<?php
$conexion->close();
?>
