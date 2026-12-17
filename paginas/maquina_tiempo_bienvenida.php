<?php
session_start();

if (isset($_SESSION["id_usuario"])) {
    header("Location: maquina_tiempo.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Máquina del Tiempo | Tlalli Viva</title>
    <link rel="stylesheet" href="../css/estilos.css">

    <style>
        .contenedor-bienvenida-tiempo {
            max-width: 1150px;
            margin: 45px auto;
            padding: 25px;
            background: #f5f1e8;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,.12);
            text-align: center;
        }

        .portada-tiempo {
            width: 100%;
            height: 430px;
            object-fit: cover;
            border-radius: 15px;
            display: block;
        }

        .contenido-bienvenida-tiempo {
            padding: 20px 15px 15px;
        }

        .contenido-bienvenida-tiempo h2 {
            color: #405b3c;
            font-size: 34px;
            margin-bottom: 15px;
        }

        .contenido-bienvenida-tiempo p {
            color: #555;
            font-size: 19px;
            margin-bottom: 30px;
        }

        .botones-tiempo a {
            display: inline-block;
            margin: 8px;
            padding: 15px 28px;
            background: #bd9137;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
        }

        .botones-tiempo a:hover {
            background: #9e7629;
        }

        @media(max-width: 600px) {
            .portada-tiempo {
                height: 230px;
            }

            .contenido-bienvenida-tiempo h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<main class="contenedor-bienvenida-tiempo">

    <img
        src="../imagenes/maquina-tiempo-portada.webp"
        alt="Tianguistenco antes y ahora"
        class="portada-tiempo"
    >

    <div class="contenido-bienvenida-tiempo">

        <h2>La Máquina del Tiempo</h2>

        <p>
            El Tianguistenco de antes está aquí.
            ¡Inicia sesión para verlo!
        </p>

        <div class="botones-tiempo">
            <a href="login.php?destino=maquina_tiempo.php">Iniciar sesión</a>
            <a href="registro.php?destino=maquina_tiempo.php">Crear cuenta</a>
        </div>

    </div>

</main>

</body>
</html>
