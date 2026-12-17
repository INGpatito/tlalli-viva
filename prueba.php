<?php
if (getenv("ALLOW_SETUP_SCRIPTS") !== "true") {
    http_response_code(403);
    die("Script de configuración deshabilitado por seguridad.");
}

require_once "conexion.php";

echo "¡Conexión exitosa con la base de datos TLALLI VIVA!";
