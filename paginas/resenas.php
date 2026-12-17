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

// Token de seguridad
if (empty($_SESSION["token_resenas"])) {
    $_SESSION["token_resenas"] = bin2hex(random_bytes(32));
}

// Eliminar reseña: únicamente el dueño
if ($_SERVER["REQUEST_METHOD"] === "POST" && $rol === "dueno") {

    $id = filter_input(INPUT_POST, "id_resena", FILTER_VALIDATE_INT);
    $token = $_POST["token"] ?? "";

    if ($id && hash_equals($_SESSION["token_resenas"], $token)) {

        $consulta = $conexion->prepare(
            "DELETE FROM resenas_tlalli WHERE id_resena = ?"
        );

        $consulta->bind_param("i", $id);
        $consulta->execute();
        $consulta->close();
    }

    header("Location: resenas.php");
    exit;
}

// Consultar las nuevas reseñas y los datos de sus autores
$sql = "SELECT
            r.id_resena,
            r.tipo_elemento,
            r.id_elemento,
            r.calificacion,
            r.comentario,
            r.fecha_resena,
            u.nombre,
            u.apellido,
            u.nombre_usuario,
            COALESCE(
                c.nombre,
                a.nombre,
                ar.nombre,
                g.nombre,
                f.nombre,
                'Elemento no disponible'
            ) AS nombre_elemento
        FROM resenas_tlalli r
        INNER JOIN usuarios u
            ON r.id_usuario = u.id_usuario
        LEFT JOIN comunidades c
            ON r.tipo_elemento = 'comunidad'
            AND r.id_elemento = c.id_comunidad
        LEFT JOIN atractivos a
            ON r.tipo_elemento = 'atractivo'
            AND r.id_elemento = a.id_atractivo
        LEFT JOIN artesanias ar
            ON r.tipo_elemento = 'artesania'
            AND r.id_elemento = ar.id_artesania
        LEFT JOIN gastronomia g
            ON r.tipo_elemento = 'gastronomia'
            AND r.id_elemento = g.id_gastronomia
        LEFT JOIN festividades f
            ON r.tipo_elemento = 'festividad'
            AND r.id_elemento = f.id_festividad
        ORDER BY r.fecha_resena DESC";

$resultado = $conexion->query($sql);

if (!$resultado) {
    die("Error al consultar reseñas: " . $conexion->error);
}

$tipos = [
    "comunidad" => "Comunidad",
    "atractivo" => "Atractivo",
    "artesania" => "Artesanía",
    "gastronomia" => "Gastronomía",
    "festividad" => "Festividad"
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reseñas - TLALLI VIVA</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body class="pagina-admin-tabla">

<div class="contenido-admin">

    <div class="encabezado-admin">
        <h1>Reseñas de TLALLI VIVA</h1>

        <p>
            Bienvenido,
            <?php echo htmlspecialchars($_SESSION["nombre"]); ?>.
            Consulta las opiniones y experiencias de los usuarios.
        </p>
    </div>

    <div class="tarjeta-tabla">
        <div class="tabla-contenedor">

            <table class="tabla-panel">

                <thead>
                    <tr>
                        <th>Autor</th>
                        <th>Usuario</th>
                        <th>Lugar o sección</th>
                        <th>Tipo</th>
                        <th>Calificación</th>
                        <th>Comentario</th>
                        <th>Fecha</th>

                        <?php if ($rol === "dueno"): ?>
                            <th>Acciones</th>
                        <?php endif; ?>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($resultado->num_rows > 0): ?>

                        <?php while ($resena = $resultado->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars(
                                        $resena["nombre"] . " " . $resena["apellido"]
                                    ); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        $resena["nombre_usuario"]
                                    ); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        $resena["nombre_elemento"]
                                    ); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        $tipos[$resena["tipo_elemento"]]
                                        ?? $resena["tipo_elemento"]
                                    ); ?>
                                </td>

                                <td>
                                    <span class="calificacion-resena">
                                        <?php
                                        echo (int)$resena["calificacion"];
                                        ?>/5 ★
                                    </span>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        $resena["comentario"]
                                    ); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        $resena["fecha_resena"]
                                    ); ?>
                                </td>

                                <?php if ($rol === "dueno"): ?>

                                    <td class="panel-acciones">

                                        <form method="POST"
                                            onsubmit="return confirm('¿Deseas eliminar esta reseña?');">

                                            <input
                                                type="hidden"
                                                name="id_resena"
                                                value="<?php echo (int)$resena["id_resena"]; ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="token"
                                                value="<?php echo htmlspecialchars($_SESSION["token_resenas"]); ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="boton-desactivar">
                                                Eliminar
                                            </button>

                                        </form>

                                    </td>

                                <?php endif; ?>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="<?php echo $rol === "dueno" ? 8 : 7; ?>"
                                class="mensaje-vacio">
                                Todavía no hay reseñas registradas.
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
