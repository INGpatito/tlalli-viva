<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$rol = $_SESSION["rol"];

if ($rol !== "dueno" && $rol !== "administrador") {
    die("No tienes permiso para acceder.");
}

require_once "../conexion.php";

if (empty($_SESSION["token_usuarios"])) {
    $_SESSION["token_usuarios"] = bin2hex(random_bytes(32));
}

// Solo el dueño puede cambiar el estado de las cuentas
if ($_SERVER["REQUEST_METHOD"] === "POST" && $rol === "dueno") {

    $token = $_POST["token"] ?? "";
    if (!hash_equals($_SESSION["token_usuarios"], $token)) {
        die("Solicitud no válida.");
    }

    $id = filter_input(INPUT_POST, "id_usuario", FILTER_VALIDATE_INT);
    $estado = $_POST["estado"] ?? "";

    if ($id && in_array($estado, ["activo", "inactivo"], true)) {

        // Evitar que el dueño desactive su propia cuenta
        if ($id != $_SESSION["id_usuario"]) {

            $consulta = $conexion->prepare(
                "UPDATE usuarios SET estado = ? WHERE id_usuario = ?"
            );

            $consulta->bind_param("si", $estado, $id);
            $consulta->execute();
            $consulta->close();
        }
    }

    header("Location: usuarios.php");
    exit;
}

// Consultar usuarios
$sql = "SELECT id_usuario, nombre, apellido, correo,
               nombre_usuario, estado, fecha_registro
        FROM usuarios
        ORDER BY fecha_registro DESC";

$resultado = $conexion->query($sql);

if (!$resultado) {
    die("Error al consultar usuarios: " . $conexion->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios registrados - TLALLI VIVA</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body class="pagina-admin-tabla">

<div class="contenido-admin">

    <div class="encabezado-admin">
        <h1>Usuarios registrados</h1>
        <p>
            Bienvenido, <?php echo htmlspecialchars($_SESSION["nombre"]); ?>.
            Consulta y administra las cuentas de TLALLI VIVA.
        </p>
    </div>

    <div class="tarjeta-tabla">

        <div class="tabla-contenedor">

            <table class="tabla-panel">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Correo</th>
                        <th>Usuario</th>
                        <th>Estado</th>
                        <th>Fecha de registro</th>

                        <?php if ($rol === "dueno"): ?>
                            <th>Acciones</th>
                        <?php endif; ?>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($resultado->num_rows > 0): ?>

                        <?php while ($usuario = $resultado->fetch_assoc()): ?>

                            <tr>
                                <td><?php echo htmlspecialchars($usuario["nombre"]); ?></td>

                                <td><?php echo htmlspecialchars($usuario["apellido"]); ?></td>

                                <td><?php echo htmlspecialchars($usuario["correo"]); ?></td>

                                <td><?php echo htmlspecialchars($usuario["nombre_usuario"]); ?></td>

                                <td>
                                    <?php if ($usuario["estado"] === "activo"): ?>
                                        <span class="panel-estado">Activo</span>
                                    <?php else: ?>
                                        <span class="panel-estado estado-inactivo">Inactivo</span>
                                    <?php endif; ?>
                                </td>

                                <td><?php echo htmlspecialchars($usuario["fecha_registro"]); ?></td>

                                <?php if ($rol === "dueno"): ?>
                                    <td class="panel-acciones">

                                        <?php if ($usuario["id_usuario"] != $_SESSION["id_usuario"]): ?>

                                            <form method="POST">

                                                <input
                                                    type="hidden"
                                                    name="token"
                                                    value="<?php echo htmlspecialchars($_SESSION["token_usuarios"]); ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id_usuario"
                                                    value="<?php echo (int)$usuario["id_usuario"]; ?>"
                                                >

                                                <?php if ($usuario["estado"] === "activo"): ?>

                                                    <input type="hidden" name="estado" value="inactivo">
                                                    <button type="submit" class="boton-desactivar">
                                                        Desactivar
                                                    </button>

                                                <?php else: ?>

                                                    <input type="hidden" name="estado" value="activo">
                                                    <button type="submit" class="boton-activar">
                                                        Activar
                                                    </button>

                                                <?php endif; ?>

                                            </form>

                                        <?php else: ?>

                                            <span>Tu cuenta</span>

                                        <?php endif; ?>

                                    </td>
                                <?php endif; ?>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="<?php echo $rol === "dueno" ? 7 : 6; ?>" class="mensaje-vacio">
                                No hay usuarios registrados.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

    <?php if ($rol === "dueno"): ?>

        <a href="panel_dueno.php" class="regresar-admin">
            ← Regresar al panel del dueño
        </a>

    <?php else: ?>

        <a href="panel_administrador.php" class="regresar-admin">
            ← Regresar al panel del administrador
        </a>

    <?php endif; ?>

</div>

</body>
</html>

<?php
$resultado->free();
$conexion->close();
?>
