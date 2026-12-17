-- Esquema de base de datos MySQL para TLALLI VIVA
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    estado ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_usuarios_rol FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS comunidades (
    id_comunidad INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    ubicacion VARCHAR(200),
    imagen VARCHAR(255),
    latitud DECIMAL(10,7),
    longitud DECIMAL(10,7)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS atractivos (
    id_atractivo INT AUTO_INCREMENT PRIMARY KEY,
    id_comunidad INT NOT NULL,
    id_categoria INT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    ubicacion VARCHAR(200),
    imagen VARCHAR(255),
    latitud DECIMAL(10,7),
    longitud DECIMAL(10,7),
    CONSTRAINT fk_atractivos_comunidad FOREIGN KEY (id_comunidad) REFERENCES comunidades(id_comunidad) ON DELETE CASCADE,
    CONSTRAINT fk_atractivos_categoria FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS artesanias (
    id_artesania INT AUTO_INCREMENT PRIMARY KEY,
    id_comunidad INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    materiales TEXT,
    proceso_elaboracion TEXT,
    imagen VARCHAR(255),
    CONSTRAINT fk_artesanias_comunidad FOREIGN KEY (id_comunidad) REFERENCES comunidades(id_comunidad) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS gastronomia (
    id_gastronomia INT AUTO_INCREMENT PRIMARY KEY,
    id_comunidad INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    ingredientes TEXT,
    preparacion TEXT,
    imagen VARCHAR(255),
    CONSTRAINT fk_gastronomia_comunidad FOREIGN KEY (id_comunidad) REFERENCES comunidades(id_comunidad) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS festividades (
    id_festividad INT AUTO_INCREMENT PRIMARY KEY,
    id_comunidad INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATE NULL,
    fecha_fin DATE NULL,
    ubicacion VARCHAR(200),
    imagen VARCHAR(255),
    CONSTRAINT fk_festividades_comunidad FOREIGN KEY (id_comunidad) REFERENCES comunidades(id_comunidad) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS favoritos_tlalli (
    id_favorito INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    tipo_elemento ENUM('comunidad', 'atractivo', 'artesania', 'gastronomia', 'festividad') NOT NULL,
    id_elemento INT NOT NULL,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_favorito (id_usuario, tipo_elemento, id_elemento),
    CONSTRAINT fk_favoritos_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS resenas_tlalli (
    id_resena INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    tipo_elemento ENUM('comunidad', 'atractivo', 'artesania', 'gastronomia', 'festividad') NOT NULL,
    id_elemento INT NOT NULL,
    calificacion TINYINT NOT NULL,
    comentario TEXT NOT NULL,
    fecha_resena TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_resena (id_usuario, tipo_elemento, id_elemento),
    CONSTRAINT fk_resenas_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS voces_comunidades (
    id_voz INT AUTO_INCREMENT PRIMARY KEY,
    id_comunidad INT NOT NULL,
    nombre_persona VARCHAR(150) NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT,
    tipo_relato VARCHAR(100),
    transcripcion_espanol TEXT,
    archivo_audio VARCHAR(255) NOT NULL,
    fotografia VARCHAR(255) NULL,
    fecha_publicacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_voces_comunidad FOREIGN KEY (id_comunidad) REFERENCES comunidades(id_comunidad) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS historia_lugares (
    id_lugar INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    fotografia_antigua VARCHAR(255) NOT NULL,
    fotografia_actual VARCHAR(255) NOT NULL,
    anio_antiguo VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS dialectos (
    id_dialecto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    variante VARCHAR(150),
    descripcion TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS palabras_dialectos (
    id_palabra INT AUTO_INCREMENT PRIMARY KEY,
    id_dialecto INT NOT NULL,
    palabra VARCHAR(150) NOT NULL,
    traduccion_espanol VARCHAR(200) NOT NULL,
    pronunciacion VARCHAR(150),
    ejemplo TEXT,
    traduccion_ejemplo TEXT,
    categoria VARCHAR(100),
    fuente VARCHAR(200),
    validada TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT fk_palabras_dialecto FOREIGN KEY (id_dialecto) REFERENCES dialectos(id_dialecto) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS mensajes_contacto (
    id_mensaje INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    asunto VARCHAR(200) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha_envio TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos iniciales de TLALLI VIVA
SET NAMES utf8mb4;

INSERT IGNORE INTO roles (id_rol, nombre_rol) VALUES
(1, 'dueno'),
(2, 'administrador'),
(3, 'usuario');

INSERT INTO comunidades (id_comunidad, nombre, descripcion, ubicacion, imagen, latitud, longitud) VALUES
(1, 'Santiago Tianguistenco', 'Cabecera municipal reconocida por su histórico tianguis de los martes, su arquitectura virreinal y su vibrante vida comercial y cultural.', 'Centro de Santiago Tianguistenco, Estado de México', 'imagenes/comunidad-santiago-tianguistenco.jpg', 19.1806000, -99.4682000),
(2, 'Guadalupe Yancuictlalpan (Gualupita)', 'Comunidad emblemática por su tradición textil artesanal en telar de cintura y de pedal, famosa por sus gabanes, sarapes y su mercado artesanal.', 'Guadalupe Yancuictlalpan, Santiago Tianguistenco, Estado de México', 'imagenes/comunidad-guadalupe-yancuictlalpan.jpg', 19.1932000, -99.4578000),
(3, 'San Nicolás Coatepec', 'Pueblo con profundas raíces agrícolas y artesanales que conserva el trueque tradicional, la alfarería, el trabajo en madera y el cultivo de maíz criollo.', 'San Nicolás Coatepec de las Bateas, Tianguistenco, Estado de México', 'imagenes/comunidad-san-nicolas-coatepec.jpg', 19.1465000, -99.4235000),
(4, 'San Lorenzo Huehuetitlán', 'Comunidad orgullosa de su legado textil en crochet y bordado, sus tamales tradicionales y su fiesta patronal dedicada a San Lorenzo Mártir.', 'San Lorenzo Huehuetitlán, Santiago Tianguistenco, Estado de México', 'imagenes/comunidad-san-lorenzo-huehuetitlan.jpg', 19.1674000, -99.4865000),
(5, 'San Pedro Tlaltizapán', 'Comunidad cercana a la ciénega reconocida por la elaboración de petates de tule, su gastronomía lacustre y la tradicional danza de los chinelos.', 'San Pedro Tlaltizapán, Santiago Tianguistenco, Estado de México', 'imagenes/comunidad-san-pedro-tlaltizapan.jpg', 19.2080000, -99.5010000),
(6, 'Santiago Tilapa', 'Pueblo de gran fervor festivo y tradición artesanal en textiles y cerámica, célebre por su danza de los arrieros y su feria anual.', 'Santiago Tilapa, Santiago Tianguistenco, Estado de México', 'imagenes/comunidad-santiago-tilapa.jpg', 19.1618000, -99.4420000);

INSERT INTO categorias (id_categoria, nombre) VALUES
(1, 'Patrimonio histórico'),
(2, 'Arquitectura religiosa'),
(3, 'Tradición comercial'),
(4, 'Naturaleza y paisaje');

INSERT INTO atractivos (id_atractivo, id_comunidad, id_categoria, nombre, descripcion, ubicacion, imagen, latitud, longitud) VALUES
(1, 1, 1, 'Palacio Municipal de Tianguistenco', 'Edificio cívico emblemático frente a la plaza principal que refleja la historia institucional y arquitectónica del municipio.', 'Plaza Libertad, Centro, Santiago Tianguistenco', 'imagenes/palacio-municipal.jpg', 19.1808000, -99.4685000),
(2, 1, 2, 'Parroquia de Santa María del Buen Suceso', 'Templo parroquial central de gran valor histórico y artístico que reúne a la comunidad en sus principales celebraciones.', 'Centro de Santiago Tianguistenco', 'imagenes/parroquia.jpg', 19.1812000, -99.4679000),
(3, 1, 3, 'Tianguis Tradicional de los Martes', 'Mercado semanal de origen ancestral donde convergen productores, artesanos y comerciantes de toda la región del Valle de Toluca.', 'Calles principales del Centro, Santiago Tianguistenco', 'imagenes/tianguis.jpg', 19.1795000, -99.4692000),
(4, 2, 3, 'Mercado Artesanal de Gualupita', 'Espacio tradicional donde familias artesanas exhiben y comercializan gabanes, sarapes, cobijas y prendas tejidas en lana.', 'Guadalupe Yancuictlalpan, Santiago Tianguistenco', 'imagenes/mercado-artesanal-gualupita.jpg', 19.1938000, -99.4572000),
(5, 2, 2, 'Templo de Nuestra Señora de Guadalupe', 'Recinto religioso representativo de Gualupita y punto de encuentro para su festividad decembrina.', 'Centro de Guadalupe Yancuictlalpan', 'imagenes/templo-guadalupe-yancuictlalpan.jpg', 19.1930000, -99.4581000),
(6, 3, 2, 'Parroquia de San Nicolás Tolentino', 'Iglesia comunitaria rodeada de tradición, historia y festividades que fortalecen la identidad de Coatepec.', 'San Nicolás Coatepec', 'imagenes/parroquia-coatepec.jpg', 19.1469000, -99.4238000),
(7, 3, 3, 'Trueque Ancestral de Coatepec', 'Práctica comunitaria viva donde se intercambian productos del campo, leña, alfarería y alimentos sin uso de moneda.', 'Plaza de San Nicolás Coatepec', 'imagenes/trueque-coatepec.jpg', 19.1461000, -99.4231000),
(8, 4, 2, 'Capilla de San Lorenzo Mártir', 'Templo tradicional que resguarda la devoción y memoria histórica de San Lorenzo Huehuetitlán.', 'Centro de San Lorenzo Huehuetitlán', 'imagenes/capilla-san-lorenzo.jpg', 19.1678000, -99.4861000),
(9, 5, 4, 'Ciénega de Chignahuapan', 'Humedal de gran valor ecológico e histórico ligado al alto Lerma y a la vida lacustre tradicional de San Pedro Tlaltizapán.', 'San Pedro Tlaltizapán', 'imagenes/cienaga-chignahuapan.jpg', 19.2115000, -99.5050000),
(10, 6, 2, 'Parroquia de Santiago Apóstol Tilapa', 'Templo principal de Santiago Tilapa, escenario de danzas tradicionales, procesiones y feria patronal.', 'Centro de Santiago Tilapa', 'imagenes/parroquia-tilapa.jpg', 19.1621000, -99.4424000);

INSERT INTO artesanias (id_artesania, id_comunidad, nombre, descripcion, materiales, proceso_elaboracion, imagen) VALUES
(1, 2, 'Gabanes de Lana', 'Prenda tradicional tejida a mano reconocida nacionalmente por su abrigo, durabilidad y diseños geométricos.', 'Lana virgen de borrego, tintes naturales y anilinas tradicionales', 'Lavado, cardado, hilado en malacate o rueca, teñido y tejido en telar de pedal.', 'imagenes/gabanes-gualupita.jpg'),
(2, 2, 'Sarapes Tradicionales', 'Textiles coloridos de gran tamaño elaborados por maestros tejedores de Guadalupe Yancuictlalpan.', 'Lana natural, hilo de algodón para urdimbre y tintes vegetales', 'Urdido de hilos, combinación de franjas de color y entrelazado en telar de madera.', 'imagenes/sarapes-gualupita.jpg'),
(3, 3, 'Alfarería de Barro', 'Piezas utilitarias y decorativas como cazuelas, jarros y ollas elaboradas con técnicas heredadas.', 'Barro local, arena fina y greta libre de plomo', 'Amasado del barro, moldeado en torno o a mano, secado al sol, bruñido y cocción en horno de leña.', 'imagenes/barro-coatepec.jpg'),
(4, 3, 'Talla en Madera', 'Bateas, cucharas, molinillos y figuras talladas por manos artesanas de Coatepec.', 'Madera de pino, oyamel y aile de aprovechamiento responsable', 'Selección y secado de madera, desbaste con gubias y formones, lijado fino y acabado natural.', 'imagenes/madera-coatepec.jpg'),
(5, 4, 'Tejido en Crochet', 'Carpeta, chales, prendas y ornamentos tejidos con gancho por mujeres artesanas de Huehuetitlán.', 'Hilo de algodón, estambre y ganchillos de acero', 'Planeación de puntadas y motivos florales, tejido continuo a mano y almidonado tradicional.', 'imagenes/crochet-huehuetitan.jpg'),
(6, 4, 'Textiles Bordados de Huehuetitlán', 'Prendas y servilletas bordadas con motivos florales y geométricos representativos de la región.', 'Manta de algodón, hilos de colores y tela cuadrillé', 'Trazado de diseño sobre tela, bordado en punto de cruz o relleno y remate artesanal.', 'imagenes/textiles-huehuetitan.jpg'),
(7, 5, 'Petates de Tule', 'Esteras tejidas con fibras lacustres de la ciénega, símbolo de la relación histórica con el agua.', 'Tule seco recolectado en la ciénega y agua para humedecer fibras', 'Corte y secado de tule, hidratación para flexibilizar tallos y tejido entrelazado en el suelo.', 'imagenes/petates-tlaltizapan.jpg'),
(8, 6, 'Cerámica del Mercado de Tilapa', 'Vasijas, macetas y piezas de cerámica tradicional con acabados pintados a mano.', 'Arcilla refinada, pigmentos minerales y esmaltes', 'Moldeado de piezas, primera quema, pintado artesanal y segunda cocción en horno.', 'imagenes/ceramica-mercado-tilapa.jpg'),
(9, 6, 'Textiles de Santiago Tilapa', 'Tejidos, fajas y prendas artesanales elaboradas con técnicas heredadas de generación en generación.', 'Hilos de lana, algodón y fibras teñidas', 'Preparación de urdimbre, tejido manual con motivos simbólicos y acabado de flecos.', 'imagenes/textiles-tilapa.jpg');

INSERT INTO gastronomia (id_gastronomia, id_comunidad, nombre, descripcion, ingredientes, preparacion, imagen) VALUES
(1, 1, 'Taco de Plaza', 'Ícono gastronómico de Tianguistenco que se disfruta en el tianguis de los martes con ingredientes frescos de la región.', 'Tortilla hecha a mano, barbacoa o chicharrón, nopales, pápalo, queso, cebolla y salsa de molcajete', 'Se calienta la tortilla recién hecha, se rellena con guisos tradicionales y se acompaña con quelites, nopales y salsa picante.', 'imagenes/taco-plaza.jpg'),
(2, 2, 'Atole Agrio', 'Bebida ancestral fermentada de maíz muy apreciada en celebraciones familiares y mañanas frías de Gualupita.', 'Maíz criollo, agua, piloncillo y canela', 'Se remoja y muele el maíz para dejarlo fermentar suavemente; luego se cuece a fuego lento moviendo con pala de madera hasta espesar.', 'imagenes/atole-agrio.jpg'),
(3, 2, 'Atole de Pinole', 'Bebida reconfortante de sabor tostado y dulce elaborada con harina de maíz tostado.', 'Maíz tostado molido (pinole), agua o leche, piloncillo y canela', 'Se disuelve el pinole en agua tibia, se incorpora a la olla hirviendo con canela y piloncillo y se cocina sin dejar de mover.', 'imagenes/atole-pinole.jpg'),
(4, 3, 'Maíz Criollo y Derivados', 'Platillos y antojitos elaborados con maíz de colores cultivado en las milpas de San Nicolás Coatepec.', 'Maíz criollo blanco, azul y rojo, cal alimentaria y agua', 'Nixtamalización tradicional en olla de barro, molienda en metate o molino y cocción en comal de barro.', 'imagenes/maiz-coatepec.jpg'),
(5, 4, 'Tamales Tradicionales de Huehuetitlán', 'Tamales esponjosos preparados para convivencias comunitarias, fiestas patronales y mañanas de plaza.', 'Masa de maíz nixtamalizado, manteca, hojas de maíz o milpa, salsa verde, mole o dulce', 'Se bate la masa hasta que esponje, se unta en hojas remojadas, se añade el guisado y se cuecen al vapor en vaporera.', 'imagenes/tamales-huehuetitlan.jpg'),
(6, 5, 'Pescado y Platillos de la Ciénega', 'Recetas tradicionales inspiradas en la cocina lacustre de San Pedro Tlaltizapán.', 'Pescado, hierbas de olor, chile guajillo, ajo, cebolla y nopales', 'Se limpia y condimenta el pescado con hierbas y chiles molidos, envolviéndolo o cocinándolo en comal o cazuela de barro.', 'imagenes/pescado-tlaltizapan.jpg');

INSERT INTO festividades (id_festividad, id_comunidad, nombre, descripcion, fecha_inicio, fecha_fin, ubicacion, imagen) VALUES
(1, 1, 'Fiesta Patronal de Santiago Apóstol', 'Celebración mayor de la cabecera municipal con procesiones, música tradicional, danzas y feria popular.', '2026-07-23', '2026-07-27', 'Centro de Santiago Tianguistenco', 'imagenes/fiesta-santiago-apostol.jpg'),
(2, 2, 'Fiesta de la Virgen de Guadalupe', 'Festividad devocional de Gualupita acompañada de mañanitas, tapetes, pirotecnia y música comunitaria.', '2026-12-11', '2026-12-13', 'Guadalupe Yancuictlalpan', 'imagenes/fiesta-virgen-guadalupe.jpg'),
(3, 4, 'Fiesta Patronal de San Lorenzo', 'Conmemoración patronal de Huehuetitlán con ofrendas florales, danzas y convivencia vecinal.', '2026-08-09', '2026-08-11', 'San Lorenzo Huehuetitlán', 'imagenes/fiesta-san-lorenzo.jpg'),
(4, 5, 'Danza de los Chinelos en Tlaltizapán', 'Comparsas llenas de color, música de banda y trajes bordados que recorren las calles de San Pedro Tlaltizapán.', '2026-06-28', '2026-06-30', 'San Pedro Tlaltizapán', 'imagenes/danza-chinelos-tlaltizapan.jpg'),
(5, 6, 'Danza de los Arrieros de Tilapa', 'Representación tradicional con música, indumentaria festiva y relatos de los antiguos caminos comerciales.', '2026-07-25', '2026-07-26', 'Santiago Tilapa', 'imagenes/danza-arrieros-tilapa.jpg'),
(6, 6, 'Feria Tradicional de Santiago Tilapa', 'Feria anual con gastronomía local, artesanías, juegos mecánicos y eventos culturales para toda la familia.', '2026-07-24', '2026-07-28', 'Centro de Santiago Tilapa', 'imagenes/feria-santiago-tilapa.jpg');

INSERT INTO historia_lugares (id_lugar, nombre, descripcion, fotografia_antigua, fotografia_actual, anio_antiguo) VALUES
(1, 'Fuente del Centro de Santiago Tianguistenco', 'Testigo de la vida cotidiana, los días de tianguis y las transformaciones urbanas del corazón de Tianguistenco.', 'fuente-tianguistenco-antigua.webp', 'fuente-tianguistenco-actual.webp', 'Mediados del siglo XX'),
(2, 'Iglesia de Guadalupe Yancuictlalpan', 'Vista histórica y actual del templo que ha acompañado por generaciones a las familias artesanas de Gualupita.', 'iglesia-gualupita-antigua.webp', 'iglesia-gualupita-actual.webp', 'Siglo XX'),
(3, 'Villa de San Nicolás Coatepec', 'Evolución del paisaje urbano y las calles tradicionales de San Nicolás Coatepec a lo largo del tiempo.', 'villa-coatepec-antigua.webp', 'villa-coatepec-actual.webp', 'Década de 1960'),
(4, 'Iglesia de San Lorenzo Huehuetitlán', 'Comparativa histórica del recinto religioso que simboliza la identidad y devoción de Huehuetitlán.', 'iglesia-huehuetitan-antigua.webp', 'iglesia-huehuetitan-actual.webp', 'Mediados del siglo XX'),
(5, 'Escuela Josefa Ortiz de Domínguez (Tlaltizapán)', 'Espacio educativo donde han estudiado múltiples generaciones de San Pedro Tlaltizapán.', 'escuela-josefa-tlaltizapan-antigua.webp', 'escuela-josefa-tlaltizapan-actual.webp', 'Siglo XX'),
(6, 'Escuela Benito Juárez (Santiago Tilapa)', 'Recuerdo arquitectónico de la formación escolar y la vida comunitaria en Santiago Tilapa.', 'escuela-benito-juarez-tilapa-antigua.webp', 'escuela-benito-juarez-tilapa-actual.webp', 'Siglo XX');

INSERT INTO voces_comunidades (id_voz, id_comunidad, nombre_persona, titulo, descripcion, tipo_relato, transcripcion_espanol, archivo_audio, fotografia) VALUES
(1, 1, 'Habitante de Santiago Tianguistenco', 'Memorias de nuestra tierra y tianguis', 'Relato oral sobre las costumbres, el comercio tradicional y la historia viva de Santiago Tianguistenco.', 'Tradiciones', 'En nuestras comunidades conservamos con orgullo la memoria de nuestros abuelos, el trabajo del campo, el tianguis de los martes y las fiestas que nos unen cada año.', 'relato_santiago_es.mp3', 'voz_28de294ff2de8742.jpg'),
(2, 2, 'Maestro tejedor de Gualupita', 'El arte del telar de lana', 'Testimonio sobre el aprendizaje del tejido de gabanes y sarapes en Guadalupe Yancuictlalpan.', 'Artesanías', 'Desde jóvenes aprendimos a preparar la lana y a trabajar en el telar de madera; cada prenda lleva el tiempo, el color y la historia de nuestra familia.', 'voz_35ffc6ca3c95da38.mp3', NULL),
(3, 3, 'Poblador de San Nicolás Coatepec', 'Costumbres del trueque y la milpa', 'Recuerdos sobre el intercambio de productos locales y la vida agrícola en Coatepec.', 'Recuerdos', 'El trueque ha sido siempre una forma de ayudarnos entre vecinos: se comparte lo que da la milpa y lo que hacen las manos de cada familia.', 'voz_9030a05ae8e8f05d.mp3', NULL),
(4, 5, 'Narrador de San Pedro Tlaltizapán', 'Historias junto a la ciénega', 'Relato comunitario sobre la vida alrededor de los petates de tule y las festividades del pueblo.', 'Festividades', 'Cuando llegan las fiestas patronales todo el pueblo participa con música, danzas y comida tradicional preparada en comunidad.', 'voz_d6d8f29094900605.mp3', NULL);

INSERT INTO dialectos (id_dialecto, nombre, variante, descripcion) VALUES
(1, 'Náhuatl', 'Variante del Centro / Altiplano Central', 'Lengua originaria con profunda huella en la toponimia, nombres de comunidades y vocabulario cotidiano de Tianguistenco.'),
(2, 'Otomí (Hñähñu)', 'Variante del Valle de Toluca', 'Lengua originaria de raíces ancestrales presente en la historia cultural y comunidades vecinas de la región.');

INSERT INTO palabras_dialectos (id_dialecto, palabra, traduccion_espanol, pronunciacion, ejemplo, traduccion_ejemplo, categoria, fuente, validada) VALUES
(1, 'Tlalli', 'Tierra', 'Tla-lli', 'Tlalli viva kiixnextia totlahtol.', 'Tlalli viva muestra nuestra palabra.', 'Naturaleza', 'Vocabulario cultural regional validado', 1),
(1, 'Tianquiztli', 'Mercado / Tianguis', 'Tian-quiz-tli', 'Tiyohuih ipan tianquiztli.', 'Vamos al mercado.', 'Comunidad', 'Toponimia y léxico histórico de Tianguistenco', 1),
(1, 'Atl', 'Agua', 'Atl', 'In atl kipalehuia in milli.', 'El agua ayuda a la milpa.', 'Naturaleza', 'Vocabulario cultural regional validado', 1),
(1, 'Calli', 'Casa', 'Ca-lli', 'Nocal kahki ipan altepetl.', 'Mi casa está en el pueblo.', 'Vida cotidiana', 'Vocabulario cultural regional validado', 1),
(1, 'Tlazohcamati', 'Gracias', 'Tla-zoh-ca-ma-ti', 'Tlazohcamati miak.', 'Muchas gracias.', 'Saludos y cortesía', 'Vocabulario cultural regional validado', 1),
(1, 'Cualli tonalli', 'Buenos días', 'Cua-lli to-na-lli', 'Cualli tonalli, notequihuan.', 'Buenos días, compañeros.', 'Saludos y cortesía', 'Vocabulario cultural regional validado', 1),
(2, 'Hai', 'Tierra', 'Jai', 'Ra hai di mädi.', 'La tierra nos da vida.', 'Naturaleza', 'Vocabulario otomí regional validado', 1),
(2, 'Dehe', 'Agua', 'De-je', 'Ra dehe xä mädi.', 'El agua es valiosa.', 'Naturaleza', 'Vocabulario otomí regional validado', 1),
(2, 'Ngu', 'Casa', 'Ngu', 'Ma ngu gä rä hnini.', 'Mi casa está en el pueblo.', 'Vida cotidiana', 'Vocabulario otomí regional validado', 1),
(2, 'Jamädi', 'Gracias', 'Ja-mä-di', 'Jamädi ndunthi.', 'Muchas gracias.', 'Saludos y cortesía', 'Vocabulario otomí regional validado', 1);
