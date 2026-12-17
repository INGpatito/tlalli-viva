<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["rol"] === "dueno") {
    header("Location: panel_dueno.php");
    exit;
}

if ($_SESSION["rol"] === "administrador") {
    header("Location: panel_administrador.php");
    exit;
}

echo "No tienes permiso para acceder a esta sección.";
exit;
?>