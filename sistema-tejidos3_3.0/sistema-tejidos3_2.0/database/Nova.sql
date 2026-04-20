CREATE DATABASE NOVA;
use NOVA;
drop table cliente;
CREATE TABLE cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE
);
select * from cliente;
ALTER TABLE cliente
ADD telefono VARCHAR(15) NOT NULL,
ADD contraseña VARCHAR(255) NOT NULL;

ALTER TABLE admin CHANGE contraseña password VARCHAR(255);

INSERT INTO admin (correo, password)
VALUES ('admin@nova.com', '$2y$10$jyC2xIdbbdMmDZRpXDvVZeAIHx43Yy1uQGonmuGRn/cSIZ1o6h9je');

SELECT * FROM cliente;

CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contraseña VARCHAR(255) NOT NULL
);



CREATE TABLE producto (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

CREATE TABLE hilo (
    id_hilo INT AUTO_INCREMENT PRIMARY KEY,
    color VARCHAR(50) NOT NULL,
    stock INT NOT NULL,
    marca VARCHAR(50) NOT NULL
);

CREATE TABLE pedido (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_producto INT NOT NULL,
    id_hilo INT NOT NULL,
    descripcion TEXT NOT NULL,
    cantidad INT NOT NULL,
    imagen TEXT,
    estado VARCHAR(50) DEFAULT 'Pendiente',
    token VARCHAR(50) UNIQUE,
    fecha_entrega DATE NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente),
    FOREIGN KEY (id_producto) REFERENCES producto(id_producto),
    FOREIGN KEY (id_hilo) REFERENCES hilo(id_hilo)
);