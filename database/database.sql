-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-12-2026 a las 00:13:54
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `deadpool_tienda`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `activo`, `creado_en`) VALUES
(1, 'Figuras Coleccionables', 'Estatuas, réplicas y figuras articuladas escala 1/6 y 1/12.', 1, '2026-12-09 04:17:25'),
(2, 'Indumentaria', 'Remeras, buzos y gorras oficiales de Deadpool & Wolverine.', 1, '2026-12-09 04:17:25'),
(3, 'Cómics y Arte', 'Ediciones especiales, tomos recopilatorios y pósters.', 1, '2026-12-09 04:17:25'),
(4, 'Accesorios', 'Tazas, llaveros, réplicas y artículos de escritorio.', 1, '2026-12-09 04:17:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedido`
--

CREATE TABLE `detalle_pedido` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_pedido`
--

INSERT INTO `detalle_pedido` (`id`, `pedido_id`, `producto_id`, `cantidad`, `precio_unitario`) VALUES
(1, 1, 3, 1, 28500.00),
(2, 1, 1, 2, 89900.00),
(3, 2, 8, 1, 8900.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `estado` enum('Pendiente','En preparación','Enviado','Entregado','Cancelado') NOT NULL DEFAULT 'Pendiente',
  `direccion_envio` varchar(255) NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `usuario_id`, `total`, `estado`, `direccion_envio`, `creado_en`) VALUES
(1, 2, 208300.00, 'Entregado', 'av san martin', '2026-12-09 20:27:46'),
(2, 1, 8900.00, 'En preparación', 'av san martin', '2026-12-09 20:48:21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `descripcion` text NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `imagen` varchar(255) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `categoria_id`, `nombre`, `descripcion`, `precio`, `stock`, `imagen`, `activo`, `creado_en`) VALUES
(1, 1, 'Figura Deadpool Escala 1/6', 'Figura articulada de 30 cm con katanas metálicas, pistolas y manos intercambiables.', 89900.00, 8, 'https://i.ibb.co/bgT4MZvf/Figura-Deadpool-Escala-16.jpg', 1, '2026-12-09 04:17:25'),
(2, 1, 'Figura Wolverine Traje Amarillo', 'Edición coleccionista con garras de adamantium y cabeza alternativa sin máscara.', 94500.00, 8, 'https://i.ibb.co/RpwY7dSC/Figura-Wolverine.jpg', 1, '2026-12-09 04:17:25'),
(3, 1, 'Funko Pop Dogpool Edición Especial', 'Figura vinilo oficial de Dogpool con gafas de combate.', 28500.00, 14, 'https://i.ibb.co/SX15DkxV/Funko-pop-dogpool.webp', 1, '2026-12-09 04:17:25'),
(4, 2, 'Remera Best Bubs Algodón Premium', 'Remera negra 100% algodón peinado con estampa frontal de Deadpool y Wolverine.', 24900.00, 20, 'https://i.ibb.co/yt1VHvP/Remera-best-bubs.webp', 1, '2026-12-09 04:17:25'),
(5, 2, 'Buzo Hoodie TVA Oficial', 'Buzo frizado con capucha y logo bordado de la Autoridad de Variación Temporal.', 48000.00, 12, 'https://i.ibb.co/G46nWXhj/Buzo-Hoodie.webp', 1, '2026-12-09 04:17:25'),
(6, 3, 'Cómic Deadpool & Wolverine: Guerra Multiversal', 'Tomo tapa dura a todo color con 160 páginas e ilustraciones inéditas.', 19500.00, 25, 'https://i.ibb.co/ync9186f/Comic-deadpool-wolverine.webp', 1, '2026-12-09 04:17:25'),
(7, 4, 'Taza Deadpool Cerámica', 'Taza térmica de 350 ml apta para microondas con diseño exclusivo.', 12500.00, 30, 'https://i.ibb.co/rnSsNqt/Taza-deadpool-ceramica.webp', 1, '2026-12-09 04:17:25'),
(8, 4, 'Llavero Metálico Katanas y Garras', 'Llavero doble de aleación metálica con acabado mate resistente.', 8900.00, 39, 'https://i.ibb.co/603RqM5f/Llavero-metalico.jpg', 1, '2026-12-09 04:17:25'),
(9, 4, 'Katana Replica', 'Esta es una katana replica de deadpool', 25.00, 15, 'https://placehold.co/600x400/111111/f5c518?text=Katana+Replica', 0, '2026-12-09 20:46:35');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('usuario','admin') NOT NULL DEFAULT 'usuario',
  `baneado` tinyint(1) NOT NULL DEFAULT 0,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `nombre`, `email`, `password_hash`, `rol`, `baneado`, `creado_en`) VALUES
(1, 'admin_tomas', 'Tomás Admin', 'admin@deadpool.com', '$2y$10$sI7uOud9/e.qgj1xfb0q6OnTJqAE485okKsnEZav59j35avbeAxXS', 'admin', 0, '2026-12-09 04:24:41'),
(2, 'wade_wilson', 'Wade Wilson', 'wade@deadpool.com', '$2y$10$ltoTdEmTyGAudZ9s3i7um.llMX.SRVSEqKUbaoqN4DfIpy7qT6vi2', 'usuario', 0, '2026-12-09 04:24:41'),
(3, 'logan_howlett', 'Logan Howlett', 'logan@deadpool.com', '$2y$10$L/yt602b/EvsiSUoK7aziOmo5E4TP/WzN4hJrS3odC4KOBdl5/0HK', 'usuario', 0, '2026-12-09 04:24:41'),
(4, 'Pruebafan', 'Prueba Fan123', 'prueba@deadpool.com', '$2y$10$6TYtFqEIZVgdvgQzw8svxeKtEiPk4KQ14a823iIRNrEg/mzb3MIsK', 'usuario', 0, '2026-12-09 19:40:15');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_detalle_pedido` (`pedido_id`),
  ADD KEY `fk_detalle_producto` (`producto_id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pedidos_usuario` (`usuario_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_productos_categoria` (`categoria_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD CONSTRAINT `fk_detalle_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_pedidos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_productos_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
