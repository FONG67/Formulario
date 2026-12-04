-- Ejecutar en phpMyAdmin / HeidiSQL (Laragon) o desde la consola de MySQL
CREATE DATABASE IF NOT EXISTS practica_php
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE practica_php;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  apellido VARCHAR(80) NOT NULL,
  correo VARCHAR(120) NOT NULL,
  telefono VARCHAR(20) DEFAULT NULL,
  mensaje TEXT DEFAULT NULL,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
