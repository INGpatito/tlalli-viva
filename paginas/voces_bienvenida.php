<?php
session_start();

if (isset($_SESSION["id_usuario"])) {
    header("Location: voces_comunidades.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voces de nuestras comunidades | Tlalli Viva</title>
    <link rel="stylesheet" href="../css/estilos.css">

    <style>
        .bienvenida-voces {
            max-width: 950px;
            margin: 45px auto;
            padding: 30px;
            text-align: center;
            background: #f5f1e8;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,.12);
        }

        .bienvenida-voces img {
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            border-radius: 16px;
        }

        .bienvenida-voces h2 {
            color: #405b3c;
            font-size: 30px;
            margin: 25px 0 15px;
        }

        .bienvenida-voces p {
            font-size: 19px;
            color: #444;
            line-height: 1.7;
        }

        .botones-voces {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .botones-voces a {
            padding: 13px 28px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            background: #b58b32;
            color: white;
        }

        .botones-voces a:hover {
            background: #405b3c;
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

<main class="bienvenida-voces">

    <img src="../imagenes/voces.jpg"
         alt="Tradiciones y vida de nuestra comunidad">

    <h2>Voces de nuestras comunidades</h2>

    <p>
        Si quieres escuchar el relato sobre nuestra comunidad,
        ¡inicia sesión ya!
    </p>

    <div class="botones-voces">
        <a href="login.php?destino=voces_comunidades.php">Iniciar sesión</a>
        <a href="registro.php?destino=voces_comunidades.php">Crear cuenta</a>
    </div>

</main>

<footer>
    <p>© 2026 Tlalli Viva | Cultura y tradición de Tianguistenco</p>
</footer>

</body>
</html>