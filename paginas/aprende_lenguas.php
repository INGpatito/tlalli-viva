<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

require_once "../conexion.php";

// Obtener las lenguas registradas
$sql = "SELECT * FROM dialectos ORDER BY id_dialecto ASC";
$resultado_dialectos = $conexion->query($sql);

$id_dialecto = isset($_GET["lengua"])
    ? (int) $_GET["lengua"]
    : 0;

$dialecto = null;

// Consultar la lengua seleccionada
if ($id_dialecto > 0) {
    $stmt = $conexion->prepare(
        "SELECT * FROM dialectos WHERE id_dialecto = ?"
    );
    $stmt->bind_param("i", $id_dialecto);
    $stmt->execute();
    $dialecto = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Si no existe, seleccionar la primera lengua disponible
if (!$dialecto) {
    $stmt = $conexion->prepare(
        "SELECT * FROM dialectos ORDER BY id_dialecto ASC LIMIT 1"
    );
    $stmt->execute();
    $dialecto = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $id_dialecto = $dialecto ? (int)$dialecto["id_dialecto"] : 0;
}

// Obtener únicamente palabras validadas
$listaPalabras = [];
if ($id_dialecto > 0) {
    $stmt_palabras = $conexion->prepare(
        "SELECT * FROM palabras_dialectos
         WHERE id_dialecto = ? AND validada = 1
         ORDER BY palabra ASC"
    );
    $stmt_palabras->bind_param("i", $id_dialecto);
    $stmt_palabras->execute();
    $resultado_palabras = $stmt_palabras->get_result();
    while ($filaPalabra = $resultado_palabras->fetch_assoc()) {
        $listaPalabras[] = $filaPalabra;
    }
    $stmt_palabras->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Aprende lenguas originarias | Tlalli Viva</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #faf8f3;
    color: #514638;
}

.contenedor-lenguas {
    max-width: 1050px;
    margin: 35px auto;
    padding: 20px;
}

.encabezado-lenguas {
    text-align: center;
    margin-bottom: 30px;
}

.encabezado-lenguas h1 {
    color: #795044;
    font-size: 30px;
}

.encabezado-lenguas p {
    line-height: 1.7;
    max-width: 700px;
    margin: auto;
}

.selector-lenguas {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin: 25px 0;
}

.selector-lenguas a {
    text-decoration: none;
    padding: 12px 22px;
    border-radius: 25px;
    background: white;
    color: #795044;
    border: 1px solid #dfd2c5;
    font-weight: bold;
}

.selector-lenguas a.activo,
.selector-lenguas a:hover {
    background: #795044;
    color: white;
}

.info-lengua {
    text-align: center;
    background: white;
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 25px;
    border: 1px solid #e8dfd5;
}

.info-lengua h2 {
    color: #71805a;
    margin-top: 0;
}

.busqueda-lenguas {
    display: block;
    width: 100%;
    max-width: 450px;
    margin: 20px auto;
    padding: 12px 15px;
    border: 1px solid #dfd2c5;
    border-radius: 25px;
    font-size: 14px;
}

.rejilla-palabras {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
}

.tarjeta-palabra {
    background: white;
    padding: 18px;
    border: 1px solid #e8dfd5;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,.04);
}

.tarjeta-palabra h3 {
    color: #795044;
    font-size: 20px;
    margin-top: 0;
}

.tarjeta-palabra p {
    line-height: 1.5;
    font-size: 14px;
}

.categoria-palabra {
    color: #71805a;
    font-size: 12px;
    font-weight: bold;
}

.sin-palabras {
    text-align: center;
    padding: 30px;
    background: white;
    border-radius: 12px;
}

/* ASISTENTE DE APRENDIZAJE */

.asistente-lenguas {
    margin-top: 35px;
    padding: 25px;
    text-align: center;
    background: #eee9dd;
    border-radius: 14px;
    border: 1px solid #e8dfd5;
}

.asistente-lenguas h2 {
    color: #795044;
}

.conversacion-lenguas {
    background: white;
    border: 1px solid #e8dfd5;
    border-radius: 12px;
    padding: 15px;
    height: 300px;
    overflow-y: auto;
    text-align: left;
    margin: 20px 0;
}

.mensaje-ia,
.mensaje-usuario {
    padding: 12px 15px;
    border-radius: 12px;
    margin-bottom: 12px;
    line-height: 1.5;
    max-width: 85%;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.mensaje-ia {
    background: #f1eee5;
    color: #514638;
}

.mensaje-usuario {
    background: #795044;
    color: white;
    margin-left: auto;
}

.formulario-chat {
    display: flex;
    gap: 10px;
}

.formulario-chat input {
    flex: 1;
    min-width: 0;
    padding: 13px;
    border: 1px solid #dfd2c5;
    border-radius: 25px;
    font-size: 14px;
}

.formulario-chat button {
    background: #795044;
    color: white;
    border: none;
    border-radius: 25px;
    padding: 12px 22px;
    cursor: pointer;
}

.formulario-chat button:hover {
    background: #604035;
}

.formulario-chat button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.estado-chat {
    font-size: 13px;
    color: #71805a;
    min-height: 18px;
}

@media(max-width: 600px) {
    .encabezado-lenguas h1 {
        font-size: 24px;
    }

    .contenedor-lenguas {
        padding: 12px;
    }

    .asistente-lenguas {
        padding: 15px;
    }

    .formulario-chat {
        flex-direction: column;
    }

    .formulario-chat button {
        width: 100%;
    }

    .mensaje-ia,
    .mensaje-usuario {
        max-width: 95%;
    }
}
</style>
<link rel="stylesheet" href="../css/estilos.css">
</head>

<body>
   <a href="../index.php" style="
    display: inline-block;
    margin: 20px 0 10px 25px;
    padding: 10px 20px;
    background-color: #795548;
    color: white;
    border-radius: 25px;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    box-shadow: 0 2px 6px rgba(0,0,0,0.12);
    transition: 0.3s;
">
    ← Volver al inicio
</a>

<main class="contenedor-lenguas">

    <header class="encabezado-lenguas">
        <h1>Aprende lenguas originarias</h1>

        <p>
            Descubre y aprende las lenguas originarias de nuestra región.
            Conoce nuevas palabras, sus significados y expresiones
            que forman parte de nuestra riqueza cultural.
        </p>
    </header>

    <!-- SELECTOR DE LENGUAS -->

    <nav class="selector-lenguas">

        <?php if ($resultado_dialectos): ?>
            <?php while ($lengua = $resultado_dialectos->fetch_assoc()): ?>

                <a
                    href="aprende_lenguas.php?lengua=<?php echo (int)$lengua['id_dialecto']; ?>"
                    class="<?php echo $id_dialecto == $lengua['id_dialecto'] ? 'activo' : ''; ?>"
                >
                    <?php echo htmlspecialchars($lengua['nombre']); ?>
                </a>

            <?php endwhile; ?>
        <?php endif; ?>

    </nav>

    <!-- INFORMACIÓN DE LA LENGUA -->

    <section class="info-lengua">

        <?php if ($dialecto): ?>
            <h2>
                <?php echo htmlspecialchars($dialecto['nombre']); ?>
            </h2>

            <p>
                <strong>Variante:</strong>
                <?php echo htmlspecialchars($dialecto['variante'] ?? 'Por determinar'); ?>
            </p>

            <p>
                <?php echo htmlspecialchars($dialecto['descripcion'] ?? ''); ?>
            </p>
        <?php else: ?>
            <h2>Lenguas originarias</h2>
            <p>Próximamente agregaremos las lenguas registradas de nuestras comunidades.</p>
        <?php endif; ?>

    </section>

    <!-- BUSCADOR -->

    <input
        type="text"
        id="buscarPalabra"
        class="busqueda-lenguas"
        placeholder="Buscar una palabra..."
    >

    <!-- VOCABULARIO VALIDADO -->

    <section class="rejilla-palabras" id="listaPalabras">

        <?php if (count($listaPalabras) > 0): ?>

            <?php foreach ($listaPalabras as $palabra): ?>

                <article class="tarjeta-palabra">

                    <h3>
                        <?php echo htmlspecialchars($palabra['palabra']); ?>
                    </h3>

                    <p>
                        <strong>Español:</strong>
                        <?php echo htmlspecialchars($palabra['traduccion_espanol']); ?>
                    </p>

                    <?php if (!empty($palabra['pronunciacion'])): ?>
                        <p>
                            <strong>Pronunciación:</strong>
                            <?php echo htmlspecialchars($palabra['pronunciacion']); ?>
                        </p>
                    <?php endif; ?>

                    <?php if (!empty($palabra['ejemplo'])): ?>
                        <p>
                            <strong>Ejemplo:</strong>
                            <?php echo htmlspecialchars($palabra['ejemplo']); ?>
                        </p>
                    <?php endif; ?>

                    <?php if (!empty($palabra['traduccion_ejemplo'])): ?>
                        <p>
                            <strong>En español:</strong>
                            <?php echo htmlspecialchars($palabra['traduccion_ejemplo']); ?>
                        </p>
                    <?php endif; ?>

                    <?php if (!empty($palabra['categoria'])): ?>
                        <span class="categoria-palabra">
                            <?php echo htmlspecialchars($palabra['categoria']); ?>
                        </span>
                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

           <div class="sin-palabras">
    <h3>¡Comienza a aprender!</h3>
    <p>
        Nuestro tutor de inteligencia artificial está listo para acompañarte.
        Puedes hacer preguntas, practicar y descubrir más sobre esta lengua.
    </p>
</div>

        <?php endif; ?>

    </section>

    <!-- ASISTENTE DE INTELIGENCIA ARTIFICIAL -->

    <section class="asistente-lenguas">

        <h2>Asistente de aprendizaje con IA</h2>

        <p>
            ¡Hola! Estoy aquí para acompañarte en el aprendizaje
            de las lenguas originarias.
        </p>

        <div id="conversacion" class="conversacion-lenguas">

            <div class="mensaje-ia">
                ¡Bienvenido! Puedes preguntarme sobre la lengua seleccionada
                o pedirme ejercicios para aprender.
            </div>

        </div>

        <form id="formularioChat" class="formulario-chat">

            <input
                type="text"
                id="mensajeChat"
                placeholder="Escribe tu pregunta..."
                maxlength="1500"
                required
                autocomplete="off"
            >

            <button type="submit" id="botonEnviar">
                Enviar
            </button>

        </form>

        <p id="estadoChat" class="estado-chat"></p>

    </section>

</main>

<script>

// BUSCADOR DE PALABRAS

const buscador = document.getElementById("buscarPalabra");

buscador.addEventListener("input", function () {

    const texto = this.value.toLowerCase();

    document.querySelectorAll(".tarjeta-palabra").forEach(tarjeta => {

        tarjeta.style.display =
            tarjeta.textContent.toLowerCase().includes(texto)
                ? ""
                : "none";

    });

});


// CONEXIÓN CON GEMINI

const formulario = document.getElementById("formularioChat");
const entrada = document.getElementById("mensajeChat");
const conversacion = document.getElementById("conversacion");
const botonEnviar = document.getElementById("botonEnviar");
const estado = document.getElementById("estadoChat");

formulario.addEventListener("submit", async function(evento) {

    evento.preventDefault();

    const mensaje = entrada.value.trim();

    if (!mensaje) {
        return;
    }

    // Mostrar mensaje del visitante

    const mensajeUsuario = document.createElement("div");

    mensajeUsuario.className = "mensaje-usuario";
    mensajeUsuario.textContent = mensaje;

    conversacion.appendChild(mensajeUsuario);

    entrada.value = "";
    botonEnviar.disabled = true;

    estado.textContent = "El asistente está preparando tu respuesta...";

    conversacion.scrollTop = conversacion.scrollHeight;

    try {

        const respuesta = await fetch("api_chat.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({

                mensaje: mensaje,

                lengua: <?php echo (int)$id_dialecto; ?>

            })

        });

       
const textoRespuesta = await respuesta.text();

let datos;

try {
    datos = JSON.parse(textoRespuesta);
} catch (error) {
    throw new Error(
        "Respuesta del servidor: " + textoRespuesta.substring(0, 400)
    );
}

if (!respuesta.ok) {
    throw new Error(
        datos.error || "No se pudo obtener respuesta."
    );
}


        // Mostrar respuesta de Gemini

        const mensajeIA = document.createElement("div");

        mensajeIA.className = "mensaje-ia";
        mensajeIA.textContent = datos.respuesta;

        conversacion.appendChild(mensajeIA);

        estado.textContent = "";

    } catch (error) {

        estado.textContent = "Error: " + error.message;

    } finally {

        botonEnviar.disabled = false;
        entrada.focus();

        conversacion.scrollTop = conversacion.scrollHeight;

    }

});

</script>

</body>
</html>
