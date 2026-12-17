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
