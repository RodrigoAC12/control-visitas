-- Borramos la BD anterior si existe para empezar limpios
DROP DATABASE IF EXISTS sistema_visitantes_db;

-- Creamos la nueva BD
CREATE DATABASE sistema_visitantes_db;
USE sistema_visitantes_db;

-- 1. Tabla de Usuarios (Para el Login que ya funciona)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(50) DEFAULT 'admin'
);
INSERT INTO usuarios (usuario, password) VALUES ('admin', '1234');

-- 2. Tabla Despacho (Punto 3 del requerimiento)
CREATE TABLE despacho (
    id_despacho INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);
-- Insertamos áreas de ejemplo para que aparezcan en el formulario
INSERT INTO despacho (nombre) VALUES ('Gerencia'), ('Recursos Humanos'), ('Sistemas'), ('Legal'), ('Fiscalía 1');

-- 3. Tabla Persona (Punto 3 del requerimiento)
CREATE TABLE persona (
    id_persona INT AUTO_INCREMENT PRIMARY KEY,
    dni VARCHAR(15) NOT NULL UNIQUE,
    nombre_completo VARCHAR(100) NOT NULL
);

-- 4. Tabla Visita (Punto 3 del requerimiento)
CREATE TABLE visita (
    id_visita INT AUTO_INCREMENT PRIMARY KEY,
    id_persona INT NOT NULL,
    id_despacho INT NOT NULL,
    persona_visitada VARCHAR(100) NOT NULL,
    fecha DATE NOT NULL,
    hora_entrada TIME NOT NULL,
    hora_salida TIME DEFAULT NULL,
    FOREIGN KEY (id_persona) REFERENCES persona(id_persona),
    FOREIGN KEY (id_despacho) REFERENCES despacho(id_despacho)
);