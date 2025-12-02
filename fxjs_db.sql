CREATE DATABASE IF NOT EXISTS fxjs_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fxjs_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) DEFAULT 'img/avatar_default.png',
    biografia TEXT DEFAULT '',
    sitio_web VARCHAR(255) DEFAULT '',
    facebook VARCHAR(100) DEFAULT '',
    twitter VARCHAR(100) DEFAULT '',
    instagram VARCHAR(100) DEFAULT '',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultimo_acceso TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_nombre (nombre)
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    recurso_codigo VARCHAR(50) NOT NULL,
    fecha_agregado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_favorito (usuario_id, recurso_codigo),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS descargas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    recurso_codigo VARCHAR(50) NOT NULL,
    fecha_descargado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_descarga (usuario_id, recurso_codigo),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;