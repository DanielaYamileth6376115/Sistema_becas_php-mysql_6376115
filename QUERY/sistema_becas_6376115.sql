CREATE DATABASE sistema_becas_6376115;

USE sistema_becas_6376115;

CREATE TABLE tipos_beca (
    id_tipo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    monto_mensual DECIMAL(10,2) NOT NULL,
    cupo_anual INT NOT NULL,
    activo TINYINT(1) DEFAULT 1
);

CREATE TABLE aspirantes (
    id_aspirante INT AUTO_INCREMENT PRIMARY KEY,
    dui VARCHAR(10) UNIQUE NOT NULL,
    nombres VARCHAR(60) NOT NULL,
    apellidos VARCHAR(60) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    sexo CHAR(1) NOT NULL,
    telefono VARCHAR(9) NOT NULL,
    correo VARCHAR(100),
    institucion_estudio VARCHAR(100) NOT NULL,
    promedio DECIMAL(4,2) NOT NULL,
    ingreso_familiar DECIMAL(7,2) NOT NULL,
    id_tipo INT,
    FOREIGN KEY (id_tipo) REFERENCES tipos_beca(id_tipo)
);

INSERT INTO tipos_beca (id_tipo, nombre, monto_mensual, cupo_anual, activo) VALUES 
(1, 'Técnica', 50.00, 30, 1),
(2, 'Universitaria', 100.00, 20, 1),
(3, 'Complementaria', 30.00, 50, 1),
(4, 'Excelencia', 150.00, 10, 1);

DROP TABLE IF EXISTS aspirantes;
DROP TABLE IF EXISTS tipos_beca;

select * from aspirantes;

DELETE FROM aspirantes WHERE id_aspirante = 3