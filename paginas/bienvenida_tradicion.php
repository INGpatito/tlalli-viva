<?php
session_start();

if (isset($_SESSION["id_usuario"])) {
    header("Location: que_tradicion_eres.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¿Qué tradición eres? | TLALLI VIVA</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="pagina-bienvenida-tradicion">

    <main class="contenedor-tradicion">
        <h1>¿Qué tradición eres?</h1>

        <p>
            ¿Quieres saber qué tradición eres?
            Contesta el test y descúbrelo.
        </p>

        <p>Inicia sesión o crea tu cuenta para descubrirlo.</p>

        <a href="login.php?destino=que_tradicion_eres.php">
            Iniciar sesión
        </a>

        <a href="registro.php?destino=que_tradicion_eres.php">
            Registrarse
        </a>
    </main>

</body>
</html>