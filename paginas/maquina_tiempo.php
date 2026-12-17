<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: maquina_tiempo_bienvenida.php");
    exit;
}

require_once "../conexion.php";

$sql = "SELECT * FROM historia_lugares ORDER BY id_lugar DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La máquina del tiempo | Tlalli Viva</title>
    <link rel="stylesheet" href="../css/estilos.css">

    <style>
        .maquina-tiempo {
            max-width: 1100px;
            margin: 40px auto;
            padding: 25px;
        }

        .encabezado-tiempo {
            text-align: center;
            margin-bottom: 35px;
        }

        .encabezado-tiempo h2 {
            color: #405b3c;
            font-size: 34px;
        }

        .comparador {
            position: relative;
            width: 100%;
            max-width: 950px;
           aspect-ratio: 3 / 2;
            margin: 25px auto;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,.2);
            background: #ddd;
        }

        .comparador img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .imagen-actual {
            z-index: 1;
        }

        .imagen-antigua {
            z-index: 2;
            clip-path: inset(0 50% 0 0);
        }

        .etiqueta-tiempo {
            position: absolute;
            top: 15px;
            z-index: 4;
            padding: 8px 14px;
            background: rgba(38,59,42,.9);
            color: white;
            border-radius: 8px;
            font-weight: bold;
        }

        .etiqueta-antes {
            left: 15px;
        }

        .etiqueta-ahora {
            right: 15px;
        }

        .control-tiempo {
            position: absolute;
            z-index: 5;
            bottom: 15px;
            left: 10%;
            width: 80%;
            accent-color: #b58b32;
            cursor: ew-resize;
        }

        .datos-historicos {
            background: #f5f1e8;
            padding: 25px;
            border-radius: 15px;
            margin-top: 25px;
            text-align: center;
        }

        .datos-historicos h3 {
            color: #405b3c;
        }

        @media(max-width: 600px) {
            .maquina-tiempo {
                padding: 12px;
            }

            .encabezado-tiempo h2 {
                font-size: 26px;
            }
        }
    </style>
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
        <a href="contacto.php">Contacto</a>
    </nav>
</header>

<main class="maquina-tiempo">

    <div class="encabezado-tiempo">
        <h2>Viaja al pasado</h2>
        <p>
            Descubre cómo han cambiado los lugares que forman
            parte de la historia de Tianguistenco.
        </p>
    </div>

    <?php if ($resultado && $resultado->num_rows > 0): ?>

        <?php while ($lugar = $resultado->fetch_assoc()): ?>

            <section class="datos-historicos">

                <h3>
                    <?php echo htmlspecialchars($lugar["nombre"]); ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($lugar["descripcion"]); ?>
                </p>

                <div class="comparador">

                    <img
                        class="imagen-actual"
                        src="../imagenes/<?php echo htmlspecialchars($lugar["fotografia_actual"]); ?>"
                        alt="Fotografía actual"
                    >

                    <img
                        class="imagen-antigua"
                        src="../imagenes/<?php echo htmlspecialchars($lugar["fotografia_antigua"]); ?>"
                        alt="Fotografía antigua"
                    >

                    <span class="etiqueta-tiempo etiqueta-antes">
                        ANTES
                    </span>

                    <span class="etiqueta-tiempo etiqueta-ahora">
                        AHORA
                    </span>

                    <input
                        type="range"
                        class="control-tiempo"
                        min="0"
                        max="100"
                        value="50"
                        aria-label="Desliza para comparar las fotografías"
                        oninput="
                            this.parentElement.querySelector('.imagen-antigua')
                            .style.clipPath =
                            'inset(0 ' + (100 - this.value) + '% 0 0)';
                        "
                    >

                </div>

                <?php if (!empty($lugar["anio_antiguo"])): ?>
                    <p>
                        <strong>Época antigua:</strong>
                        <?php echo htmlspecialchars($lugar["anio_antiguo"]); ?>
                    </p>
                <?php endif; ?>

            </section>

        <?php endwhile; ?>

    <?php else: ?>

        <p>Todavía no hay lugares históricos registrados.</p>

    <?php endif; ?>

</main>

<footer>
    <p>© 2026 Tlalli Viva | Cultura y tradición de Tianguistenco</p>
</footer>

</body>
</html>
