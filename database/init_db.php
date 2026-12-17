<?php
if (PHP_SAPI !== "cli") {
    http_response_code(403);
    die("Este script solo puede ejecutarse desde la línea de comandos.");
}

require_once __DIR__ . "/../conexion.php";

$ejecutarArchivoSql = static function (mysqli $conexion, string $ruta): void {
    $sql = file_get_contents($ruta);
    if ($sql === false) {
        throw new RuntimeException("No se pudo leer el archivo SQL: " . $ruta);
    }

    if (!$conexion->multi_query($sql)) {
        throw new RuntimeException("Error al ejecutar {$ruta}: " . $conexion->error);
    }

    do {
        if ($resultado = $conexion->store_result()) {
            $resultado->free();
        }
        if ($conexion->errno) {
            throw new RuntimeException("Error SQL en {$ruta}: " . $conexion->error);
        }
    } while ($conexion->more_results() && $conexion->next_result());

    if ($conexion->errno) {
        throw new RuntimeException("Error SQL final en {$ruta}: " . $conexion->error);
    }
};

$crearCuentaSiNoExiste = static function (
    mysqli $conexion,
    int $idRol,
    string $nombre,
    string $apellido,
    string $correo,
    string $usuario,
    string $contrasena
): void {
    if (strlen($contrasena) < 8) {
        return;
    }

    $verificar = $conexion->prepare(
        "SELECT id_usuario FROM usuarios WHERE nombre_usuario = ? OR correo = ? LIMIT 1"
    );
    $verificar->bind_param("ss", $usuario, $correo);
    $verificar->execute();
    $existe = $verificar->get_result()->num_rows > 0;
    $verificar->close();

    if ($existe) {
        return;
    }

    $hash = password_hash($contrasena, PASSWORD_DEFAULT);
    $estado = "activo";

    $insertar = $conexion->prepare(
        "INSERT INTO usuarios (id_rol, nombre, apellido, correo, nombre_usuario, contrasena, estado)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $insertar->bind_param("issssss", $idRol, $nombre, $apellido, $correo, $usuario, $hash, $estado);
    if (!$insertar->execute()) {
        throw new RuntimeException("No se pudo crear usuario {$usuario}: " . $insertar->error);
    }
    $insertar->close();
};

try {
    $ejecutarArchivoSql($conexion, __DIR__ . "/tlalli_viva.sql");

    $resRoles = $conexion->query("SELECT COUNT(*) AS total FROM roles");
    $filaRoles = $resRoles ? $resRoles->fetch_assoc() : ["total" => 0];
    if ($resRoles) {
        $resRoles->free();
    }

    if ((int)($filaRoles["total"] ?? 0) === 0) {
        $ejecutarArchivoSql($conexion, __DIR__ . "/seed.sql");
        echo "Datos iniciales de TLALLI VIVA insertados.\n";
    }

    $ownerPass = getenv("INITIAL_OWNER_PASSWORD") ?: "";
    if ($ownerPass !== "") {
        $crearCuentaSiNoExiste(
            $conexion,
            1,
            "Dueño",
            "Principal",
            "dueno@tlalliviva.com",
            "dueno",
            $ownerPass
        );
    }

    $adminPass = getenv("INITIAL_ADMIN_PASSWORD") ?: "";
    if ($adminPass !== "") {
        $crearCuentaSiNoExiste(
            $conexion,
            2,
            "Alondra",
            "Bernal",
            "bernalalondra57@gmail.com",
            "alondra",
            $adminPass
        );
    }

    echo "Base de datos TLALLI VIVA inicializada correctamente.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Error en init_db: " . $e->getMessage() . "\n");
    exit(1);
}
