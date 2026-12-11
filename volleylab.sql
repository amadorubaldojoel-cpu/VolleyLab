-- VolleyLab - Base de datos
-- Importar en phpMyAdmin (pestaña "Importar") o con: mysql -u root < volleylab.sql

CREATE DATABASE IF NOT EXISTS volleylab CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE volleylab;

DROP TABLE IF EXISTS productos;
CREATE TABLE productos (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nombre        VARCHAR(100)  NOT NULL,
    descripcion   VARCHAR(255)  NOT NULL,
    caracteristicas VARCHAR(255) NOT NULL,
    categoria     VARCHAR(50)   NOT NULL,
    subcategoria  VARCHAR(50)   NOT NULL,
    precio        DECIMAL(8,2)  NOT NULL,
    precio_oferta DECIMAL(8,2)  NULL,
    etiqueta      ENUM('ninguna','destacado','rebaja','temporada') NOT NULL DEFAULT 'ninguna',
    imagen        VARCHAR(120)  NULL,
    emoji         VARCHAR(10)   NOT NULL DEFAULT '🏐'
);

DROP TABLE IF EXISTS inscripciones;
CREATE TABLE inscripciones (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    email       VARCHAR(120) NOT NULL,
    equipo      VARCHAR(100) NULL,
    posicion    VARCHAR(30)  NOT NULL,
    categoria   VARCHAR(20)  NOT NULL,
    comentarios TEXT NULL,
    fecha       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO productos
(nombre, descripcion, caracteristicas, categoria, subcategoria, precio, precio_oferta, etiqueta, imagen, emoji) VALUES
('Balón oficial Molten V5M2200', 'Balón tricolor para partido y entrenamiento.', 'Tamaño 5 · Cuero sintético suave · Uso en interiores', 'Balones', 'Competencia', 600.00, NULL, 'destacado', 'Balon.jfif', '🏐'),
('Tenis ASICS Upcourt 6', 'Calzado de voleibol con buen agarre y amortiguación.', 'Suela de goma antiderrapante · Ligero · Unisex', 'Calzado', 'Tenis de cancha', 1200.00, 999.00, 'rebaja', 'Tenis.jfif', '👟'),
('Red oficial Voit 9.5 m', 'Red reglamentaria para cancha de voleibol.', 'Largo 9.5 m · Banda superior reforzada · Incluye cuerdas', 'Equipo de cancha', 'Redes', 400.00, NULL, 'destacado', 'Red.jfif', '🥅'),
('Rodilleras de voleibol', 'Protección acolchada para rodillas en defensa.', 'Espuma de alta densidad · Talla ajustable · Par', 'Protección', 'Rodilleras', 250.00, 199.00, 'rebaja', NULL, '🦵'),
('Tobilleras deportivas', 'Soporte para tobillo en saltos y aterrizajes.', 'Elásticas · Transpirables · Par', 'Protección', 'Tobilleras', 180.00, NULL, 'ninguna', NULL, '🦶'),
('Playera de entrenamiento', 'Playera ligera de secado rápido.', 'Poliéster · Cuello redondo · Tallas CH a XG', 'Ropa', 'Playeras', 280.00, NULL, 'temporada', NULL, '👕'),
('Sudadera VolleyLab', 'Sudadera cálida para entrenar en clima fresco.', 'Algodón felpado · Capucha · Logo bordado', 'Ropa', 'Sudaderas', 520.00, 450.00, 'temporada', NULL, '🧥'),
('Mochila para balones', 'Mochila con espacio para dos balones y calzado.', 'Capacidad 30 L · Compartimento para tenis · Resistente al agua', 'Accesorios', 'Mochilas', 450.00, NULL, 'destacado', NULL, '🎒'),
('Bomba de aire con aguja', 'Bomba manual para inflar balones.', 'Doble acción · Incluye 2 agujas · Portátil', 'Accesorios', 'Inflado', 90.00, NULL, 'ninguna', NULL, '💨'),
('Calcetas deportivas (3 pares)', 'Calcetas acolchadas para alto rendimiento.', 'Algodón y poliéster · Refuerzo en talón y punta · Paquete de 3', 'Ropa', 'Calcetas', 150.00, 120.00, 'temporada', NULL, '🧦');
