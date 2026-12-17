<?php

mysqli_report(MYSQLI_REPORT_OFF);

$obtenerEnv = static function (string $clave, string $porDefecto = ""): string {
    $valor = getenv($clave);
    if ($valor !== false && $valor !== "") {
        return $valor;
    }
    if (isset($_ENV[$clave]) && $_ENV[$clave] !== "") {
        return (string)$_ENV[$clave];
    }
    if (isset($_SERVER[$clave]) && $_SERVER[$clave] !== "") {
        return (string)$_SERVER[$clave];
    }
    return $porDefecto;
};

$servidor = $obtenerEnv("DB_HOST", "localhost");
$puerto = (int)$obtenerEnv("DB_PORT", "3306");
$usuario = $obtenerEnv("DB_USER", "root");
$contrasena = $obtenerEnv("DB_PASSWORD", "");
$basedatos = $obtenerEnv("DB_NAME", "tlalli_viva");
$sslModeUrl = "";

$urlBd = $obtenerEnv("DATABASE_URL");
if ($urlBd === "") {
    $urlBd = $obtenerEnv("MYSQL_URL");
}

if ($urlBd !== "") {
    $partes = parse_url($urlBd);
    if (is_array($partes)) {
        if (!empty($partes["host"])) {
            $servidor = $partes["host"];
        }
        if (!empty($partes["port"])) {
            $puerto = (int)$partes["port"];
        }
        if (array_key_exists("user", $partes)) {
            $usuario = rawurldecode($partes["user"]);
        }
        if (array_key_exists("pass", $partes)) {
            $contrasena = rawurldecode($partes["pass"]);
        }
        if (!empty($partes["path"])) {
            $nombreRuta = ltrim($partes["path"], "/");
            if ($nombreRuta !== "") {
                $basedatos = $nombreRuta;
            }
        }
        if (!empty($partes["query"])) {
            parse_str($partes["query"], $consultaUrl);
            if (!empty($consultaUrl["ssl-mode"])) {
                $sslModeUrl = (string)$consultaUrl["ssl-mode"];
            } elseif (!empty($consultaUrl["sslmode"])) {
                $sslModeUrl = (string)$consultaUrl["sslmode"];
            }
        }
    }
}

$dbSsl = strtolower(trim($obtenerEnv("DB_SSL")));
$dbSslCa = trim($obtenerEnv("DB_SSL_CA"));
$dbSslVerify = strtolower(trim($obtenerEnv("DB_SSL_VERIFY")));

$usarSsl = in_array($dbSsl, ["true", "1", "required", "on"], true)
    || ($sslModeUrl !== "" && strtoupper($sslModeUrl) !== "DISABLED")
    || $dbSslCa !== "";

$conexion = mysqli_init();
if (!$conexion) {
    error_log("Error al inicializar MySQLi.");
    if (PHP_SAPI !== "cli" && !headers_sent()) {
        http_response_code(503);
    }
    die("No se pudo conectar con la base de datos. Verifica la configuración del servidor.");
}

$conexion->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);

if ($usarSsl) {
    $rutaCa = null;
    $caPersonalizado = false;

    if ($dbSslCa !== "") {
        $caPersonalizado = true;
        if (strpos($dbSslCa, "-----BEGIN") === 0) {
            $contenidoCa = str_replace(["\\r\\n", "\\n", "\r\n"], "\n", $dbSslCa);
            $rutaTemporal = rtrim(sys_get_temp_dir(), "/\\") . "/tlalli_mysql_ca.pem";
            if (!is_file($rutaTemporal) || @file_get_contents($rutaTemporal) !== $contenidoCa) {
                @file_put_contents($rutaTemporal, $contenidoCa);
            }
            $rutaCa = $rutaTemporal;
        } elseif (is_file($dbSslCa)) {
            $rutaCa = $dbSslCa;
        }
    } elseif (is_file("/etc/ssl/certs/ca-certificates.crt")) {
        $rutaCa = "/etc/ssl/certs/ca-certificates.crt";
    }

    $conexion->ssl_set(null, null, $rutaCa, null, null);

    $banderas = MYSQLI_CLIENT_SSL;
    $omitirVerificacion = in_array($dbSslVerify, ["false", "0"], true)
        || (!$caPersonalizado && !in_array($dbSslVerify, ["true", "1"], true));

    if ($omitirVerificacion && defined("MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT")) {
        $banderas |= MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT;
    }

    $conectado = @$conexion->real_connect(
        $servidor,
        $usuario,
        $contrasena,
        $basedatos,
        $puerto,
        null,
        $banderas
    );
} else {
    $conectado = @$conexion->real_connect(
        $servidor,
        $usuario,
        $contrasena,
        $basedatos,
        $puerto
    );
}

if (!$conectado || $conexion->connect_errno) {
    error_log("Error de conexión MySQL: " . $conexion->connect_error);
    if (PHP_SAPI !== "cli" && !headers_sent()) {
        http_response_code(503);
    }
    die("No se pudo conectar con la base de datos. Verifica la configuración del servidor.");
}

$conexion->set_charset("utf8mb4");
