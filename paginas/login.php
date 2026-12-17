<?php
session_start();
require_once "../conexion.php";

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

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = trim($_POST["usuario"] ?? "");
    $contrasena = $_POST["contrasena"] ?? "";

    $sql = "SELECT u.*, r.nombre_rol
            FROM usuarios u
            INNER JOIN roles r ON u.id_rol = r.id_rol
            WHERE u.nombre_usuario = ?
            LIMIT 1";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {

        $datos = $resultado->fetch_assoc();

        if (password_verify($contrasena, $datos["contrasena"])) {

            if ($datos["estado"] !== "activo") {
                $error = "Esta cuenta no está activa.";

            } else {

                session_regenerate_id(true);

                $_SESSION["id_usuario"] = $datos["id_usuario"];
                $_SESSION["nombre"] = $datos["nombre"];
                $_SESSION["rol"] = $datos["nombre_rol"];

                if ($datos["nombre_rol"] === "dueno") {
                    header("Location: panel_dueno.php");
                    exit;

                } elseif ($datos["nombre_rol"] === "administrador") {
                    header("Location: panel_administrador.php");
                    exit;

                } elseif ($destino !== "") {
                    header("Location: " . $destino);
                    exit;

                } else {
                    header("Location: panel.php");
                    exit;
                }
            }

        } else {
            $error = "Usuario o contraseña incorrectos.";
        }

    } else {
        $error = "Usuario o contraseña incorrectos.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Tlalli Viva</title>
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
        <a href="gastronomia.php">Gastronomía</a>
    <?php endif; ?>

    <a href="contacto.php">Contacto</a>
</nav>
</header>

<main class="seccion-comunidades">

    <h2>Bienvenido a Tlalli Viva</h2>
    <p class="descripcion-seccion">Ingresa a tu cuenta</p>

    <div class="tarjeta-autenticacion">
        <div class="contenido-tarjeta">

            <?php if ($error !== ""): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST" action="login.php">

                <input type="hidden" name="destino"
                       value="<?php echo htmlspecialchars($destino); ?>">

                <div class="campo-login">
    <label for="usuario">Nombre de usuario</label>
    <input
        type="text"
        id="usuario"
        name="usuario"
        placeholder="Escribe tu nombre de usuario"
        required
    >
</div>

<div class="campo-login">
    <label for="contrasena">Contraseña</label>
    <input
        type="password"
        id="contrasena"
        name="contrasena"
        placeholder="Escribe tu contraseña"
        required
    >
</div>

<button type="submit" class="boton-login">
    Iniciar sesión
</button>
            </form>

            <p style="text-align:center; margin-top:20px;">
                ¿No tienes una cuenta?
                <a href="registro.php<?php echo $destino !== '' ? '?destino=' . urlencode($destino) : ''; ?>"
   class="enlace-registro">
    Crear una cuenta
</a>
            </p>
<p style="text-align:center; margin-top:20px;">
    <a href="mapa_cultural.php" class="boton">
        📍 Explorar mapa cultural
    </a>
</p>
        </div>
    </div>
</main>

<footer>
    <p>© 2026 Tlalli Viva | Cultura y tradición de Tianguistenco</p>
</footer>

</body>
</html>
