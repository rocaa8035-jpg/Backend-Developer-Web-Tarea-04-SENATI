#Crear la base de datos
CREATE DATABASE bdlogin;

# Usar la base de datos
USE bdlogin;

# Crear una tabla para los usuarios
CREATE TABLE usuarios
(
id_usuario INT PRIMARY KEY AUTO_INCREMENT,
usuario    VARCHAR(100) UNIQUE KEY NOT NULL,
clave      VARCHAR(100) NOT NULL,
nombres    VARCHAR(100) NOT NULL,
apellidos  VARCHAR(100) NOT NULL,
email      VARCHAR(100) NOT NULL
);