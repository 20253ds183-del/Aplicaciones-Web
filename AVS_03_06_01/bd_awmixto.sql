-- bd_awmixto.sql
-- Base de datos de la practica AVS.03.06.01 Inicio de sesion para usuarios.
-- Se importa en phpMyAdmin: pestaña Importar, elegir este archivo y dar en Importar.
-- Incluye las 4 tablas de la Imagen 3: categorias, productos, perfil y usuarios.

CREATE DATABASE IF NOT EXISTS bd_awmixto
CHARACTER SET utf8 COLLATE utf8_general_ci;

USE bd_awmixto;

-- Tabla perfil: los tipos de usuario que existen.
CREATE TABLE IF NOT EXISTS perfil (
    id_perfil INT(8) NOT NULL AUTO_INCREMENT,
    descripcion VARCHAR(50) NOT NULL,
    PRIMARY KEY (id_perfil)
) ENGINE=InnoDB;

-- Tabla categorias (de la practica anterior).
CREATE TABLE IF NOT EXISTS categorias (
    id_categoria INT(8) NOT NULL AUTO_INCREMENT,
    descripcion VARCHAR(30) NOT NULL,
    PRIMARY KEY (id_categoria)
) ENGINE=InnoDB;

-- Tabla productos (de la practica anterior).
CREATE TABLE IF NOT EXISTS productos (
    id_producto INT(11) NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(30) NOT NULL,
    precio DOUBLE NOT NULL,
    stock INT(100) NOT NULL,
    foto_p VARCHAR(100) DEFAULT NULL,
    categoria_id INT(11) NOT NULL,
    PRIMARY KEY (id_producto),
    FOREIGN KEY (categoria_id) REFERENCES categorias (id_categoria)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Tabla usuarios: clave_u es el nombre de usuario con el que se entra,
-- contra_u guarda la contrasena con sha1 (40 caracteres, cabe justo
-- en el varchar(40) de la tabla), perfil_id dice si es administrador
-- o usuario normal, y foto_u guarda el nombre de la foto de perfil.
CREATE TABLE IF NOT EXISTS usuarios (
    id_u INT(8) NOT NULL AUTO_INCREMENT,
    clave_u VARCHAR(30) NOT NULL,
    correo_u VARCHAR(30) NOT NULL,
    contra_u VARCHAR(40) NOT NULL,
    perfil_id INT(2) NOT NULL,
    foto_u VARCHAR(100) DEFAULT NULL,
    PRIMARY KEY (id_u),
    UNIQUE KEY clave_u (clave_u),
    FOREIGN KEY (perfil_id) REFERENCES perfil (id_perfil)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Datos de ejemplo para perfil.
INSERT INTO perfil (id_perfil, descripcion) VALUES
(1, 'Administrador'),
(2, 'Usuario')
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);

-- Datos de ejemplo para categorias.
INSERT INTO categorias (id_categoria, descripcion) VALUES
(1, 'Electronica'),
(2, 'Hogar'),
(3, 'Ropa')
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);

-- Datos de ejemplo para productos.
INSERT INTO productos (id_producto, nombre, precio, stock, foto_p, categoria_id) VALUES
(1, 'Laptop HP 15', 12999, 10, 'laptop.jpg', 1),
(2, 'Silla de oficina', 1899, 15, 'silla.jpg', 2),
(3, 'Audifonos Bluetooth', 799, 25, 'audifonos.jpg', 1)
ON DUPLICATE KEY UPDATE
    nombre = VALUES(nombre),
    precio = VALUES(precio),
    stock = VALUES(stock);

-- Datos de ejemplo para usuarios.
-- admin / admin123 (sha1) es el administrador.
-- cristian / 1234 (sha1) es un usuario normal.
INSERT INTO usuarios (id_u, clave_u, correo_u, contra_u, perfil_id, foto_u) VALUES
(1, 'admin', 'admin@mixto.com', 'f865b53623b121fd34ee5426c792e5c33af8c227', 1, NULL),
(2, 'cristian', 'cristian@mixto.com', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', 2, NULL)
ON DUPLICATE KEY UPDATE
    correo_u = VALUES(correo_u),
    contra_u = VALUES(contra_u),
    perfil_id = VALUES(perfil_id);
