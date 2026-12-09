CREATE DATABASE IF NOT EXISTS deadpool_tienda
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE deadpool_tienda;

-- 1. Tabla de Usuarios (con roles y borrado lógico)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('usuario', 'admin') NOT NULL DEFAULT 'usuario',
    baneado TINYINT(1) NOT NULL DEFAULT 0,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabla de Categorías de Merchandising
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL UNIQUE,
    descripcion VARCHAR(255) DEFAULT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabla de Productos (vinculada a Categorías)
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    nombre VARCHAR(120) NOT NULL,
    descripcion TEXT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    imagen VARCHAR(255) NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_productos_categoria
        FOREIGN KEY (categoria_id) REFERENCES categorias(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 4. Tabla de Pedidos (vinculada a Usuarios)
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    estado ENUM('Pendiente', 'En preparación', 'Enviado', 'Entregado', 'Cancelado') NOT NULL DEFAULT 'Pendiente',
    direccion_envio VARCHAR(255) NOT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pedidos_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 5. Tabla de Detalle de Pedido (vinculada a Pedidos y Productos)
CREATE TABLE IF NOT EXISTS detalle_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detalle_pedido
        FOREIGN KEY (pedido_id) REFERENCES pedidos(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_detalle_producto
        FOREIGN KEY (producto_id) REFERENCES productos(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Datos iniciales de Categorías
INSERT INTO categorias (nombre, descripcion) VALUES
('Figuras Coleccionables', 'Estatuas, réplicas y figuras articuladas escala 1/6 y 1/12.'),
('Indumentaria', 'Remeras, buzos y gorras oficiales de Deadpool & Wolverine.'),
('Cómics y Arte', 'Ediciones especiales, tomos recopilatorios y pósters.'),
('Accesorios', 'Tazas, llaveros, réplicas y artículos de escritorio.');

-- Datos iniciales de Productos
INSERT INTO productos (categoria_id, nombre, descripcion, precio, stock, imagen) VALUES
(1, 'Figura Deadpool Escala 1/6', 'Figura articulada de 30 cm con katanas metálicas, pistolas y manos intercambiables.', 89900.00, 10, 'https://placehold.co/600x400/111111/e50914?text=Figura+Deadpool+1/6'),
(1, 'Figura Wolverine Traje Amarillo', 'Edición coleccionista con garras de adamantium y cabeza alternativa sin máscara.', 94500.00, 8, 'https://placehold.co/600x400/111111/f5c518?text=Figura+Wolverine'),
(1, 'Funko Pop Dogpool Edición Especial', 'Figura vinilo oficial de Dogpool con gafas de combate.', 28500.00, 15, 'https://placehold.co/600x400/111111/e50914?text=Funko+Dogpool'),
(2, 'Remera Best Bubs Algodón Premium', 'Remera negra 100% algodón peinado con estampa frontal de Deadpool y Wolverine.', 24900.00, 20, 'https://placehold.co/600x400/111111/f5c518?text=Remera+Best+Bubs'),
(2, 'Buzo Hoodie TVA Oficial', 'Buzo frizado con capucha y logo bordado de la Autoridad de Variación Temporal.', 48000.00, 12, 'https://placehold.co/600x400/111111/e50914?text=Buzo+TVA'),
(3, 'Cómic Deadpool & Wolverine: Guerra Multiversal', 'Tomo tapa dura a todo color con 160 páginas e ilustraciones inéditas.', 19500.00, 25, 'https://placehold.co/600x400/111111/f5c518?text=Comic+Especial'),
(4, 'Taza Cerámica Chimichanga Club', 'Taza térmica de 350 ml apta para microondas con diseño exclusivo.', 12500.00, 30, 'https://placehold.co/600x400/111111/e50914?text=Taza+Chimichangas'),
(4, 'Llavero Metálico Katanas y Garras', 'Llavero doble de aleación metálica con acabado mate resistente.', 8900.00, 40, 'https://placehold.co/600x400/111111/f5c518?text=Llavero+Metalico');

INSERT INTO usuarios (usuario, nombre, email, password_hash, rol) VALUES ('admin_tomas', 'Tomás Admin', 'admin@deadpool.com', '$2y$10$sI7uOud9/e.qgj1xfb0q6OnTJqAE485okKsnEZav59j35avbeAxXS', 'admin');
INSERT INTO usuarios (usuario, nombre, email, password_hash, rol) VALUES ('wade_wilson', 'Wade Wilson', 'wade@deadpool.com', '$2y$10$ltoTdEmTyGAudZ9s3i7um.llMX.SRVSEqKUbaoqN4DfIpy7qT6vi2', 'usuario');
INSERT INTO usuarios (usuario, nombre, email, password_hash, rol) VALUES ('logan_howlett', 'Logan Howlett', 'logan@deadpool.com', '$2y$10$L/yt602b/EvsiSUoK7aziOmo5E4TP/WzN4hJrS3odC4KOBdl5/0HK', 'usuario');