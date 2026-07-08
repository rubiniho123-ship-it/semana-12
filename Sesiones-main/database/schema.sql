CREATE DATABASE IF NOT EXISTS sesiones_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_spanish_ci;

USE sesiones_db;

DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    rol VARCHAR(50) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO usuarios (usuario, password, nombre, rol) VALUES
('contabilidad', '$2y$10$03A8X6ahdtyMPcc1dcVfGOv0oogeagxoWQqJcqOySBLXzoJsGL2b.', 'Pilar Flores', 'Contabilidad'),
('rrhh',        '$2y$10$03A8X6ahdtyMPcc1dcVfGOv0oogeagxoWQqJcqOySBLXzoJsGL2b.', 'Carmen Rodriguez', 'Recursos Humanos'),
('Bar',         '$2y$10$N4BiGqLZewPlpay050JUdOBDEuPqBSTrehLNg1FK/aHlL60/R4Kie', 'Rodriguez', 'Mantenimiento');
