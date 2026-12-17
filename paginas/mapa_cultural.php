<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php?destino=mapa_cultural.php");
    exit;
}

require_once "../conexion.php";

// Consultar las comunidades con coordenadas
$sql = "SELECT id_comunidad, nombre, descripcion, ubicacion,
               imagen, latitud, longitud
        FROM comunidades
        WHERE latitud IS NOT NULL
        AND longitud IS NOT NULL";

$resultado = $conexion->query($sql);

$comunidades = [];

if ($resultado) {
    while ($fila = $resultado->fetch_assoc()) {
        $comunidades[] = $fila;
    }
}

// Consultar los atractivos culturales con coordenadas
$sql_atractivos = "SELECT id_atractivo, id_comunidad, nombre,
                          descripcion, ubicacion, imagen,
                          latitud, longitud
                   FROM atractivos
                   WHERE latitud IS NOT NULL
                   AND longitud IS NOT NULL";

$resultado_atractivos = $conexion->query($sql_atractivos);

$atractivos = [];

if ($resultado_atractivos) {
    while ($fila = $resultado_atractivos->fetch_assoc()) {
        $atractivos[] = $fila;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa Cultural | TLALLI VIVA</title>

    <link rel="stylesheet" href="../css/estilos.css">

    <!-- Leaflet -->
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        .contenedor-mapa {
            max-width: 1150px;
            margin: 35px auto;
            padding: 20px;
        }

        .encabezado-mapa {
            text-align: center;
            margin-bottom: 25px;
        }

        .encabezado-mapa h1 {
            color: #65452f;
            margin-bottom: 10px;
        }

        #mapa {
            width: 100%;
            height: 550px;
            border-radius: 15px;
            border: 2px solid #e5d9c9;
            z-index: 1;
        }

        .popup-comunidad {
            width: 210px;
        }

        .popup-comunidad img {
            width: 100%;
            height: 115px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .popup-comunidad h3 {
            color: #65452f;
            margin: 5px 0;
        }
.boton-detalle {
    display: inline-block;
    margin-top: 12px;
    padding: 10px 16px;
    background: #765239;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
    transition: background 0.3s;
}

.boton-detalle:hover {
    background: #543923;
}
        .boton-regresar {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 18px;
            background: #765239;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        
/* Diseño de dos paneles */
.explorador-mapa {
    display: grid;
    grid-template-columns: 360px 1fr;
    gap: 18px;
    align-items: stretch;
    margin-top: 20px;
}

.panel-informacion {
    background: white;
    border: 1px solid #e5d9c9;
    border-radius: 14px;
    padding: 20px;
    min-height: 550px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
}

.panel-informacion img {
    width: 100%;
    height: 240px;
    object-fit: cover;
    object-position: center;
    border-radius: 12px;
    margin-bottom: 18px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.12);
}

.panel-informacion h2 {
    color: #65452f;
    font-size: 23px;
    margin: 12px 0;
    line-height: 1.3;
}

.panel-informacion p {
    color: #555;
    line-height: 1.6;
}

.panel-mapa {
    min-width: 0;
}

.panel-mapa #mapa {
    height: 550px;
    width: 100%;
}

@media (max-width: 800px) {
    .explorador-mapa {
        grid-template-columns: 1fr;
    }

    .panel-informacion {
        min-height: auto;
    }

    .panel-mapa #mapa {
        height: 430px;
    }
}
@media (max-width: 600px) {
            #mapa {
                height: 430px;
            }

            .contenedor-mapa {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

<div class="contenedor-mapa">

    <a href="../index.php" class="boton-regresar">
        ← Volver al inicio
    </a>

    <div class="encabezado-mapa">
        <h1>Mapa Cultural de TLALLI VIVA</h1>
        <p>
            Explora las comunidades, sus tradiciones y su riqueza cultural.
        </p>
    </div>

   
<div class="explorador-mapa">

    <!-- Panel de información -->
    <div class="panel-informacion" id="panel-informacion">
        <h2>Explora TLALLI VIVA</h2>

        <p>
            Selecciona un punto del mapa para conocer
            más sobre nuestras comunidades y sus
            atractivos culturales.
        </p>
    </div>

    <!-- Panel del mapa -->
    <div class="panel-mapa">

        <div id="mapa"></div>

        <div class="leyenda-mapa">
            <div class="elemento-leyenda">
                <span class="punto-leyenda comunidad"></span>
                <span>Comunidades</span>
            </div>

            <div class="elemento-leyenda">
                <span class="punto-leyenda atractivo"></span>
                <span>Atractivos culturales</span>
            </div>
        </div>

    </div>

</div>


<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Crear mapa centrado en Tianguistenco
    const mapa = L.map('mapa').setView(
        [19.17, -99.46], 12
    );

    // Agregar mapa de OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(mapa);

    // Comunidades obtenidas desde MySQL
    const comunidades = <?php
        echo json_encode(
            $comunidades,
            JSON_UNESCAPED_UNICODE |
            JSON_HEX_TAG |
            JSON_HEX_APOS |
            JSON_HEX_QUOT |
            JSON_HEX_AMP
        );
    ?>;

    // Atractivos culturales obtenidos desde MySQL
    const atractivos = <?php
        echo json_encode(
            $atractivos,
            JSON_UNESCAPED_UNICODE |
            JSON_HEX_TAG |
            JSON_HEX_APOS |
            JSON_HEX_QUOT |
            JSON_HEX_AMP
        );
    ?>;

    const limites = [];
    const panelInformacion = document.getElementById('panel-informacion');
   function obtenerRuta(latitud, longitud) {

    if (!navigator.geolocation) {
        alert("Tu navegador no permite obtener la ubicación.");
        return;
    }

    alert("📍 Obteniendo tu ubicación...");

    navigator.geolocation.getCurrentPosition(
        function(posicion) {

            const origenLat = posicion.coords.latitude;
            const origenLon = posicion.coords.longitude;

            const destino = `${latitud},${longitud}`;

            const ruta = `https://www.google.com/maps/dir/${origenLat},${origenLon}/${destino}`;

            window.location.href = ruta;

        },
        function() {
            alert("No se pudo obtener tu ubicación. Permite el acceso a la ubicación en tu navegador.");
        }
    );
}
    function mostrarInicioPanel() {
    panelInformacion.innerHTML = `
        <h2>Explora TLALLI VIVA</h2>
        <p>
            Selecciona un punto del mapa para conocer
            más sobre nuestras comunidades y sus
            atractivos culturales.
        </p>
    `;
}

    function escaparHtml(valor) {
        return String(valor ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Agregar marcadores verdes de las comunidades
    comunidades.forEach(comunidad => {

        const latitud = parseFloat(comunidad.latitud);
        const longitud = parseFloat(comunidad.longitud);

        const marcador = L.circleMarker([latitud, longitud], {
            radius: 9,
            color: '#27632a',
            fillColor: '#4caf50',
            fillOpacity: 0.9,
            weight: 2
        }).addTo(mapa);

        const imagen = comunidad.imagen
            ? '../' + String(comunidad.imagen).replace(/^\/+/, '')
            : '';
        const imagenSegura = escaparHtml(imagen);
        const nombreSeguro = escaparHtml(comunidad.nombre);
        const descripcionSegura = escaparHtml(comunidad.descripcion || "");
        const ubicacionSegura = escaparHtml(comunidad.ubicacion || "");
        const idComunidad = parseInt(comunidad.id_comunidad, 10) || 0;

        const popup = `
            <div class="popup-comunidad">
                ${imagenSegura ? `<img src="${imagenSegura}" alt="${nombreSeguro}">` : ''}
                <h3>${nombreSeguro}</h3>
                <p>${descripcionSegura}</p>
                <small>${ubicacionSegura}</small>
            </div>
        `;

        marcador.on('click', () => {

    panelInformacion.innerHTML = `
        ${imagenSegura ? `<img src="${imagenSegura}" alt="${nombreSeguro}">` : ''}

        <h2>${nombreSeguro}</h2>

        <p>${descripcionSegura || "Sin descripción disponible."}</p>

        <p><strong>Ubicación:</strong></p>
        <p>${ubicacionSegura || "No disponible"}</p>

        <p><strong>Tipo:</strong> Comunidad</p>
        <button onclick="mostrarInicioPanel()" class="boton-detalle">
    ← Volver a explorar
</button>
        <a href="detalle_comunidad.php?id=${idComunidad}"
   class="boton-detalle">
    Ver más información </a>
    <button onclick="obtenerRuta(${latitud}, ${longitud})"
        class="boton-detalle">
    📍 Cómo llegar
</button>
    `;

});

        limites.push([latitud, longitud]);
    });

    // Agregar marcadores de los atractivos culturales
    atractivos.forEach(atractivo => {

        const latitud = parseFloat(atractivo.latitud);
        const longitud = parseFloat(atractivo.longitud);

       const marcador = L.circleMarker([latitud, longitud], {
    radius: 7,
    color: '#65452f',
    fillColor: '#a66b3f',
    fillOpacity: 0.9,
    weight: 2
}).addTo(mapa);

        const imagenRuta = atractivo.imagen
            ? '../' + String(atractivo.imagen).replace(/^\/+/, '')
            : '';
        const imagenSegura = escaparHtml(imagenRuta);
        const nombreSeguro = escaparHtml(atractivo.nombre);
        const descripcionSegura = escaparHtml(atractivo.descripcion || "");
        const ubicacionSegura = escaparHtml(atractivo.ubicacion || "");
        const idComunidad = parseInt(atractivo.id_comunidad, 10) || 0;

        let imagen = "";

        if (imagenSegura) {
            imagen = `<img src="${imagenSegura}"
                        alt="${nombreSeguro}">`;
        }

        const popup = `
            <div class="popup-comunidad">
                ${imagen}
                <h3>${nombreSeguro}</h3>
                <p>${descripcionSegura}</p>
                <small>${ubicacionSegura}</small>
            </div>
        `;

        marcador.on('click', () => {

    panelInformacion.innerHTML = `
        ${imagen}

        <h2>${nombreSeguro}</h2>

        <p>${descripcionSegura || "Sin descripción disponible."}</p>

        <p><strong>Ubicación:</strong></p>
        <p>${ubicacionSegura || "No disponible"}</p>

        <p><strong>Tipo:</strong> Atractivo cultural</p>
        <button onclick="mostrarInicioPanel()" class="boton-detalle">
    ← Volver a explorar
</button>
        <a href="detalle_comunidad.php?id=${idComunidad}"
   class="boton-detalle">
    Ver más información
</a>
<button onclick="obtenerRuta(${latitud}, ${longitud})"
        class="boton-detalle">
    📍 Cómo llegar
</button>
    `;

});

        limites.push([latitud, longitud]);
    });

    // Ajustar el mapa para mostrar todos los marcadores
    if (limites.length > 0) {
        mapa.fitBounds(limites, {
            padding: [35, 35]
        });
    }
</script>

</body>
</html>
