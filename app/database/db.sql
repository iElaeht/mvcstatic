CREATE DATABASE tiendaperu;

USE tiendaperu;

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clasificacion ENUM(
        'Equipo',
        'Accesorio',
        'Consumible'
    ) NOT NULL,
    marca VARCHAR(30) NOT NULL,
    descripcion VARCHAR(100) NOT NULL,
    garantia TINYINT NOT NULL DEFAULT 12,
    ingreso DATE NOT NULL,
    cantidad SMALLINT NOT NULL,
    created DATETIME NOT NULL DEFAULT NOW() COMMENT 'Campo calculado fecha y hora',
    updated DATETIME NULL COMMENT 'Se agrega al detectar un cambio'
) ENGINE = INNODB;
/* INNODB (RELACIONAL - JOIN ), MYISAM (Veloz no relacional) */

INSERT INTO
    productos (
        clasificacion,
        marca,
        descripcion,
        garantia,
        ingreso,
        cantidad
    )
VALUES (
        'Equipo',
        'Epson',
        'Impresora L200',
        24,
        '2025-10-05',
        10
    ),
    (
        'Accesorio',
        'Logitech',
        'Teclado USB negro',
        12,
        '2025-11-01',
        20
    ),
    (
        'Consumible',
        'Canon',
        'Pixma 190 Yellow',
        6,
        '2025-09-10',
        5
    );

DROP TABLE proveedor;
CREATE TABLE proveedor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    razonSocial VARCHAR(120) NOT NULL,
    ruc CHAR(11) NULL,
    telefono CHAR(9) NULL,
    origen ENUM('N', 'E') NOT NULL DEFAULT 'N',
    contacto VARCHAR(50) NOT NULL,
    confianza TINYINT NOT NULL DEFAULT 1,
    created DATETIME NOT NULL DEFAULT NOW() COMMENT 'Campo calculado fecha y hora',
    updated DATETIME NULL COMMENT 'Se agrega al detectar un cambio'
) ENGINE = INNODB;

INSERT INTO
    proveedor (
        razonSocial,
        ruc,
        telefono,
        origen,
        contacto
    )
VALUES (
        'Tecnologías Globales S.A.C.',
        '20123456789',
        '987654321',
        'N',
        'Juan Avalos'
    );

SELECT * FROM proveedor;

SELECT
    id,
    clasificacion,
    marca,
    descripcion,
    garantia,
    ingreso,
    cantidad
FROM productos
ORDER BY id DESC;