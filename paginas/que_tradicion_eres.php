<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php?destino=que_tradicion_eres.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>¿Qué tradición eres? | TLALLI VIVA</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #173f32, #376b4d, #b28b45);
    min-height: 100vh;
    padding: 35px 15px;
    color: white;
}

.contenedor {
    max-width: 850px;
    margin: auto;
    padding: 35px;
    text-align: center;
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 22px;
    box-shadow: 0 10px 35px rgba(0,0,0,.25);
}

h1 {
    color: #f5d68b;
    font-size: 36px;
}

.introduccion {
    line-height: 1.7;
}

.progreso {
    height: 9px;
    background: rgba(255,255,255,.25);
    border-radius: 20px;
    margin: 25px 0;
    overflow: hidden;
}

#barra {
    height: 100%;
    width: 0;
    background: #f5d68b;
    transition: width .4s;
}

#numero {
    color: #f5d68b;
    font-weight: bold;
}

.pregunta {
    font-size: 23px;
    margin: 25px 0;
}

.opciones {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.opcion {
    padding: 22px 12px;
    border: 2px solid rgba(255,255,255,.35);
    border-radius: 16px;
    background: rgba(255,255,255,.12);
    color: white;
    cursor: pointer;
    font-size: 16px;
    transition: .25s;
}

.opcion:hover {
    background: rgba(245,214,139,.25);
    transform: translateY(-4px);
}

.opcion.seleccionada {
    border-color: #f5d68b;
    background: rgba(245,214,139,.3);
    box-shadow: 0 0 15px rgba(245,214,139,.35);
}

.icono {
    display: block;
    font-size: 38px;
    margin-bottom: 12px;
}

.boton {
    margin-top: 25px;
    padding: 14px 30px;
    border: none;
    border-radius: 30px;
    background: #e2b85b;
    color: #263b2e;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.boton:hover {
    transform: scale(1.05);
    background: #f5d68b;
}


#resultado {
    display: none;
    position: relative;
    overflow: hidden;
    padding: 25px 15px;
    border: 2px solid #f5d68b;
    border-radius: 22px;
    background: linear-gradient(145deg, #174332, #285b42, #174332);
    box-shadow: 0 0 25px rgba(245,214,139,.5);
}

#resultado.animar {
    animation: tarjetaRevelada 1.2s ease both;
}

@keyframes tarjetaRevelada {
    0% {
        opacity: 0;
        transform: scale(.5) rotate(-8deg);
    }
    65% {
        opacity: 1;
        transform: scale(1.06) rotate(2deg);
    }
    100% {
        opacity: 1;
        transform: scale(1) rotate(0);
    }
}

#resultado h1 {
    animation: brillo 1.5s infinite alternate;
}

#resultado h2 {
    animation: textoDorado 2s infinite alternate;
}

@keyframes textoDorado {
    from {
        text-shadow: 0 0 5px #f5d68b;
    }
    to {
        text-shadow: 0 0 15px #f5d68b, 0 0 30px #e2b85b;
    }
}

.confeti {
    position: absolute;
    top: -20px;
    width: 9px;
    height: 14px;
    animation: caer 3s linear forwards;
    pointer-events: none;
}

@keyframes caer {
    to {
        transform: translateY(650px) rotate(720deg);
        opacity: 0;
    }
}


#resultado h2 {
    color: #f5d68b;
    font-size: 30px;
}

@media(max-width: 600px) {
    .opciones {
        grid-template-columns: 1fr;
    }

    .contenedor {
        padding: 22px 15px;
    }

    h1 {
        font-size: 29px;
    }
}

/* ===== ANIMACIONES TLALLI VIVA ===== */

body {
    overflow-x: hidden;
    position: relative;
}

.contenedor {
    position: relative;
    z-index: 2;
    animation: aparecer .9s ease;
}

@keyframes aparecer {
    from {
        opacity: 0;
        transform: translateY(35px) scale(.96);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Luces flotantes */

body::before,
body::after {
    content: "✦   ✧    ✨    ✦    ✧";
    position: fixed;
    color: #ffe7a3;
    font-size: 25px;
    letter-spacing: 30px;
    white-space: nowrap;
    pointer-events: none;
    animation: luces 12s linear infinite;
    z-index: 1;
    opacity: .65;
}

body::before {
    top: 15%;
    left: -100%;
}

body::after {
    top: 75%;
    left: -100%;
    animation-delay: 6s;
}

@keyframes luces {
    from {
        transform: translateX(0) rotate(0deg);
    }
    to {
        transform: translateX(200vw) rotate(360deg);
    }
}

/* Brillo del título */

h1 {
    animation: brillo 2s ease-in-out infinite alternate;
}

@keyframes brillo {
    from {
        text-shadow: 0 0 5px #f5d68b;
    }
    to {
        text-shadow: 0 0 20px #ffe7a3,
                     0 0 35px #d6a83e;
    }
}

/* Movimiento de las respuestas */

.opcion {
    animation: flotar 3s ease-in-out infinite;
}

.opcion:nth-child(2) {
    animation-delay: .3s;
}

.opcion:nth-child(3) {
    animation-delay: .6s;
}

.opcion:nth-child(4) {
    animation-delay: .9s;
}

@keyframes flotar {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-5px);
    }
}

/* Aparición de cada pregunta */

.pregunta {
    animation: preguntaEntrada .6s ease;
}

@keyframes preguntaEntrada {
    from {
        opacity: 0;
        transform: translateX(35px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Botones con brillo */

.boton {
    box-shadow: 0 0 12px rgba(245,214,139,.4);
    transition: all .3s ease;
}

.boton:hover {
    box-shadow: 0 0 25px #f5d68b;
    transform: scale(1.08);
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}

/* TARJETA CULTURAL PERSONALIZADA */

.marca-tarjeta {
    color: #f5d68b;
    font-size: 22px;
    font-weight: bold;
    letter-spacing: 5px;
}

.frase-tarjeta {
    color: #ffffff;
    font-size: 12px;
    letter-spacing: 3px;
    margin-top: 25px;
}

.ilustracion-resultado {
    font-size: 85px;
    margin: 15px auto;
    animation: iconoFlotante 2s ease-in-out infinite;
    filter: drop-shadow(0 0 15px #f5d68b);
}

@keyframes iconoFlotante {
    0%, 100% {
        transform: translateY(0) rotate(-5deg);
    }
    50% {
        transform: translateY(-12px) rotate(5deg);
    }
}

#resultado h2 {
    color: #f5d68b;
    font-size: 30px;
    margin: 15px 0;
}

#resultado #descripcionResultado {
    max-width: 550px;
    margin: 15px auto;
    line-height: 1.8;
    font-size: 16px;
}

.decoracion-tarjeta {
    color: #f5d68b;
    font-size: 25px;
    letter-spacing: 8px;
    margin: 25px 0;
}

.firma-tarjeta {
    color: #f5d68b;
    font-style: italic;
    font-size: 14px;
    margin-bottom: 25px;
}
.encabezado-quiz {
    background: #263d2c;
    padding: 20px 6%;
    margin: -35px -15px 30px;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 22px;
}

.encabezado-quiz a {
    color: white;
    text-decoration: none;
    font-size: 14px;
}

.encabezado-quiz a:hover {
    color: #f5d68b;
}
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</head>

<body>

<header class="encabezado-quiz">
    <a href="../index.php">Inicio</a>
    <a href="comunidades.php">Comunidades</a>
    <a href="maquina_tiempo_bienvenida.php">La máquina del tiempo</a>
    <a href="cultura.php">Cultura</a>
    <a href="artesanias.php">Artesanías</a>
    <a href="gastronomia.php">Gastronomía</a>
    <a href="festividades.php">Festividades</a>
    <a href="voces_comunidades.php">Voces de nuestras comunidades</a>
    <a href="que_tradicion_eres.php">¿Qué tradición eres?</a>
    <a href="contacto.php">Contacto</a>
    <a href="cerrar_sesion.php">Cerrar sesión</a>
</header>

<div class="contenedor">
    <div id="inicio">
        <h1>✨ ¿Qué tradición eres? ✨</h1>

        <p class="introduccion">
            Descubre qué aspecto de la riqueza cultural
            de Santiago Tianguistenco representa tu personalidad.
        </p>

        <p>Responde 7 preguntas y descubre tu esencia cultural.</p>

        <button class="boton" onclick="iniciarTest()">
            Descubrir mi tradición
        </button>
    </div>

    <div id="test" style="display:none;">

        <p id="numero"></p>

        <div class="progreso">
            <div id="barra"></div>
        </div>

        <h2 class="pregunta" id="pregunta"></h2>

        <div class="opciones" id="opciones"></div>

        <button class="boton" id="siguiente" onclick="siguientePregunta()" disabled>
            Siguiente
        </button>

    </div>

   
<div id="resultado">

    <p class="marca-tarjeta">✦ TLALLI VIVA ✦</p>

    <p class="frase-tarjeta">MI ESENCIA CULTURAL ES...</p>

    <div class="ilustracion-resultado" id="iconoResultado">
        ✨
    </div>

    <h2 id="tituloResultado"></h2>

    <p id="descripcionResultado"></p>

    <div class="decoracion-tarjeta">✦ ✧ ✦ ✧ ✦</div>

    <p class="firma-tarjeta">
        La riqueza de nuestras comunidades vive en ti.
    </p>

    <button class="boton" onclick="location.reload()">
        Volver a jugar
    </button>
<div class="botones-compartir">
    <button class="boton" onclick="descargarTarjeta()">
        
        📥 Descargar mi tarjeta
    </button>

    <button class="boton" onclick="compartirTarjeta()">
        📲 Compartir
    </button>
</div>
</div>

</div>

<script>

const preguntas = [
{
    texto: "Cuando visitas una comunidad, ¿qué te llama más la atención?",
    opciones: [
        ["🏛️", "Conocer su historia y sus costumbres", "guardian"],
        ["🌽", "Probar sus platillos tradicionales", "sabores"],
        ["🎉", "Descubrir sus fiestas y celebraciones", "fiestas"],
        ["🧵", "Observar sus artesanías y textiles", "artesano"]
    ]
},
{
    texto: "En una celebración tradicional, ¿qué disfrutarías más?",
    opciones: [
        ["📜", "Escuchar las historias de los mayores", "guardian"],
        ["🍲", "Compartir comida típica", "sabores"],
        ["💃", "Disfrutar la música y las danzas", "fiestas"],
        ["🎨", "Admirar los adornos y trabajos hechos a mano", "artesano"]
    ]
},
{
    texto: "Si pudieras aprender algo de una comunidad, ¿qué elegirías?",
    opciones: [
        ["📖", "Sus leyendas y tradiciones", "guardian"],
        ["🥘", "Sus recetas familiares", "sabores"],
        ["🥁", "Sus danzas y celebraciones", "fiestas"],
        ["🪡", "Sus técnicas artesanales", "artesano"]
    ]
},
{
    texto: "¿Qué recuerdo te gustaría llevarte de Tianguistenco?",
    opciones: [
        ["🏘️", "Una historia que nunca había escuchado", "guardian"],
        ["🌮", "El sabor de un alimento tradicional", "sabores"],
        ["🎊", "La alegría de una fiesta del pueblo", "fiestas"],
        ["🧶", "Una pieza elaborada por un artesano", "artesano"]
    ]
},
{
    texto: "Si participaras en una actividad cultural, ¿cuál escogerías?",
    opciones: [
        ["📚", "Recopilar relatos de las comunidades", "guardian"],
        ["👩‍🍳", "Preparar alimentos tradicionales", "sabores"],
        ["🎶", "Participar en una danza o celebración", "fiestas"],
        ["🧵", "Crear una pieza artesanal", "artesano"]
    ]
},
{
    texto: "¿Qué te gustaría compartir con las nuevas generaciones?",
    opciones: [
        ["🌳", "La memoria y las costumbres de nuestros pueblos", "guardian"],
        ["🍞", "Los sabores que forman parte de nuestra historia", "sabores"],
        ["🎭", "La emoción de nuestras festividades", "fiestas"],
        ["🪡", "El valor del trabajo hecho a mano", "artesano"]
    ]
},
{
    texto: "¿Qué harías para mantener viva la cultura de Tianguistenco?",
    opciones: [
        ["📜", "Conservar y transmitir nuestras historias", "guardian"],
        ["🌽", "Compartir nuestra gastronomía", "sabores"],
        ["🎉", "Participar y apoyar las celebraciones", "fiestas"],
        ["🧶", "Promover las artesanías y los oficios", "artesano"]
    ]
}
];


const resultados = {
    guardian: {
        icono: "🏛️",
        titulo: "Guardián de las tradiciones",
        descripcion: "Aprecias la memoria, la historia y las costumbres. Mantener vivas las raíces de nuestras comunidades es importante para ti."
    },
    sabores: {
        icono: "🌽",
        titulo: "Explorador de sabores",
        descripcion: "Te encanta descubrir la riqueza gastronómica y compartir los sabores que forman parte de nuestra cultura."
    },
    fiestas: {
        icono: "🎉",
        titulo: "Amante de las fiestas",
        descripcion: "La música, las danzas y las celebraciones te llenan de alegría. Disfrutas las tradiciones que unen a nuestras comunidades."
    },
    artesano: {
        icono: "🧵",
        titulo: "Artesano de corazón",
        descripcion: "Te inspira la creatividad y aprecias el trabajo, la dedicación y los conocimientos de nuestros artesanos."
    }
};


let preguntaActual = 0;
let seleccion = null;
let puntuacion = {
    guardian: 0,
    sabores: 0,
    fiestas: 0,
    artesano: 0
};

function iniciarTest() {
    document.getElementById("inicio").style.display = "none";
    document.getElementById("test").style.display = "block";
    mostrarPregunta();
}

function mostrarPregunta() {
    seleccion = null;

    const pregunta = preguntas[preguntaActual];

    document.getElementById("numero").textContent =
        "Pregunta " + (preguntaActual + 1) + " de " + preguntas.length;

    document.getElementById("barra").style.width =
        ((preguntaActual + 1) / preguntas.length * 100) + "%";

    document.getElementById("pregunta").textContent = pregunta.texto;

    const opciones = document.getElementById("opciones");
    opciones.innerHTML = "";

    pregunta.opciones.forEach((opcion, indice) => {
        const tarjeta = document.createElement("button");
        tarjeta.type = "button";
        tarjeta.className = "opcion";

        const icono = document.createElement("span");
        icono.className = "icono";
        icono.textContent = opcion[0];

        const texto = document.createElement("span");
        texto.textContent = opcion[1];

        tarjeta.appendChild(icono);
        tarjeta.appendChild(texto);

        tarjeta.onclick = function() {
            document.querySelectorAll(".opcion").forEach(o => {
                o.classList.remove("seleccionada");
            });

            tarjeta.classList.add("seleccionada");
            seleccion = indice;

            document.getElementById("siguiente").disabled = false;
        };

        opciones.appendChild(tarjeta);
    });

    document.getElementById("siguiente").textContent =
        preguntaActual === preguntas.length - 1
        ? "Descubrir mi resultado"
        : "Siguiente";

    document.getElementById("siguiente").disabled = true;
}

function siguientePregunta() {
    if (seleccion === null) return;

    const respuesta = preguntas[preguntaActual].opciones[seleccion];

    puntuacion[respuesta[2]]++;

    preguntaActual++;

    if (preguntaActual < preguntas.length) {
        mostrarPregunta();
    } else {
        mostrarResultado();
    }
}


function mostrarResultado() {
    let ganador = Object.keys(puntuacion).reduce((a, b) =>
        puntuacion[a] >= puntuacion[b] ? a : b
    );

    document.getElementById("test").style.display = "none";

    const tarjeta = document.getElementById("resultado");
    tarjeta.style.display = "block";
    tarjeta.classList.remove("animar");

    document.getElementById("tituloResultado").textContent =
        resultados[ganador].titulo;
        document.getElementById("iconoResultado").textContent =
    resultados[ganador].icono;

    document.getElementById("descripcionResultado").textContent =
        resultados[ganador].descripcion;

    void tarjeta.offsetWidth;
    tarjeta.classList.add("animar");

    lanzarConfeti();
}

function lanzarConfeti() {
    const tarjeta = document.getElementById("resultado");

    const colores = ["#f5d68b", "#ffffff", "#d9a441", "#80c69b", "#e88d67"];

    for (let i = 0; i < 90; i++) {
        const pieza = document.createElement("span");

        pieza.className = "confeti";
        pieza.style.left = Math.random() * 100 + "%";
        pieza.style.backgroundColor =
            colores[Math.floor(Math.random() * colores.length)];

        pieza.style.animationDelay = Math.random() * 1.5 + "s";
        pieza.style.animationDuration = (2 + Math.random() * 2) + "s";

        tarjeta.appendChild(pieza);

        setTimeout(() => pieza.remove(), 5000);
    }
}
function descargarTarjeta() {
    const tarjeta = document.getElementById("resultado");

    html2canvas(tarjeta, {
        backgroundColor: "#315b3a",
        scale: 2
    }).then(function(canvas) {
        const enlace = document.createElement("a");
        enlace.download = "Mi-tradicion-TLALLI-VIVA.png";
        enlace.href = canvas.toDataURL("image/png");
        enlace.click();
    });
}
async function compartirTarjeta() {
    const tarjeta = document.getElementById("resultado");

    const canvas = await html2canvas(tarjeta, {
        backgroundColor: "#315b3a",
        scale: 2
    });

    canvas.toBlob(async function(blob) {
        const archivo = new File(
            [blob],
            "Mi-tradicion-TLALLI-VIVA.png",
            { type: "image/png" }
        );

        if (navigator.canShare && navigator.canShare({ files: [archivo] })) {
            try {
                await navigator.share({
                    files: [archivo],
                    title: "Mi esencia cultural",
                    text: "¡Descubre qué tradición eres en TLALLI VIVA!"
                });
            } catch (error) {
                console.log("Compartir cancelado");
            }
        } else {
            alert("Tu navegador no permite compartir imágenes directamente. Descarga tu tarjeta y compártela desde tu dispositivo.");
        }
    }, "image/png");
}
</script>

</body>
</html>
