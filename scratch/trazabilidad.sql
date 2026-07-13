-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 12-02-2026 a las 12:58:31
-- Versión del servidor: 10.4.7-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `trazabilidad`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actores`
--

CREATE TABLE `actores` (
  `id_actor` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` enum('PROVEEDOR','TRANSPORTISTA','OPERADOR','CLIENTE','REGULADOR','OTRO') COLLATE utf8mb4_unicode_ci NOT NULL,
  `correo` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `actores`
--

INSERT INTO `actores` (`id_actor`, `codigo`, `nombre`, `rol`, `correo`, `telefono`) VALUES
(1, 'ACT001', 'Proveedor Lácteos Andinos', 'PROVEEDOR', 'contacto@lacteosandinos.pe', '987654321'),
(2, 'ACT002', 'Transportes del Sur', 'TRANSPORTISTA', 'logistica@tds.pe', '912345678'),
(3, 'ACT003', 'Operador Planta Lima', 'OPERADOR', 'planta@agroandes.com', '923456789'),
(4, 'ACT004', 'Cliente Mayorista Arequipa', 'CLIENTE', 'ventas@mayoristaaqp.pe', '934567890'),
(5, 'ACT005', 'SUNAT Fiscalizador', 'REGULADOR', 'control@sunat.gob.pe', '945678901'),
(6, 'ACT006', 'Proveedor Envases SAC', 'PROVEEDOR', 'info@envases.pe', '956789012'),
(7, 'ACT007', 'Transportes del Norte', 'TRANSPORTISTA', 'contacto@tdn.pe', '967890123'),
(8, 'ACT008', 'Operador Planta Cusco', 'OPERADOR', 'planta@cusco.pe', '978901234'),
(9, 'ACT009', 'Cliente Minorista Trujillo', 'CLIENTE', 'ventas@minoristatrux.pe', '989012345'),
(10, 'ACT010', 'Ministerio de Salud', 'REGULADOR', 'control@minsa.gob.pe', '900123456');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id` int(11) NOT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `fecha` timestamp NULL DEFAULT current_timestamp(),
  `estado` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id`, `total`, `fecha`, `estado`) VALUES
(1, 4200.00, '2026-02-11 01:33:26', 1),
(2, 15300.00, '2026-02-11 11:54:44', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion`
--

CREATE TABLE `configuracion` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `ruc` varchar(20) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `configuracion`
--

INSERT INTO `configuracion` (`id`, `nombre`, `ruc`, `telefono`, `direccion`) VALUES
(1, 'MI EMPRESA', '00000000000', '000-000-000', 'Puno - Perú');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle`
--

CREATE TABLE `detalle` (
  `id_detalletemp` bigint(20) UNSIGNED NOT NULL,
  `id_producto` bigint(20) UNSIGNED NOT NULL,
  `id_usuarios` bigint(20) UNSIGNED NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sub_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_compras`
--

CREATE TABLE `detalle_compras` (
  `id` int(11) NOT NULL,
  `id_compra` int(11) DEFAULT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `sub_total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `detalle_compras`
--

INSERT INTO `detalle_compras` (`id`, `id_compra`, `id_producto`, `cantidad`, `precio`, `sub_total`) VALUES
(1, 1, 3, 1000, 4.20, 4200.00),
(2, 2, 6, 1000, 15.30, 15300.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_lote`
--

CREATE TABLE `detalle_lote` (
  `id_insumo_lote` bigint(20) UNSIGNED NOT NULL,
  `id_lote` int(11) DEFAULT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `sub_total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_lote`
--

INSERT INTO `detalle_lote` (`id_insumo_lote`, `id_lote`, `id_producto`, `cantidad`, `precio`, `sub_total`) VALUES
(1, 1, 2, 50, NULL, NULL),
(2, 1, 3, 30, NULL, NULL),
(3, 2, 4, 21, NULL, NULL),
(4, 3, 5, 10, NULL, NULL),
(5, 4, 6, 16, NULL, NULL),
(6, 5, 7, 5, NULL, NULL),
(7, 6, 8, 8, NULL, NULL),
(8, 7, 9, 13, NULL, NULL),
(9, 8, 10, 7, NULL, NULL),
(10, 9, 1, 7, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_temp`
--

CREATE TABLE `detalle_temp` (
  `id` int(11) NOT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `id_usuarios` int(11) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `descuento` decimal(10,2) DEFAULT 0.00,
  `sub_total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresas`
--

CREATE TABLE `empresas` (
  `id_empresa` bigint(20) UNSIGNED NOT NULL,
  `razon_social` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ruc` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` int(11) DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `empresas`
--

INSERT INTO `empresas` (`id_empresa`, `razon_social`, `ruc`, `direccion`, `telefono`, `correo`, `logo`, `estado`, `creado_en`) VALUES
(1, 'AgroAndes SAC', '20123456789', 'Av. Principal 123, Lima', '999111222', 'contacto@agroandes.com', 'logo1.png', 1, '2025-08-16 22:42:48'),
(2, 'Frutas del Sol SAC', '20234567890', 'Jr. Comercio 456, Arequipa', '988111222', 'ventas@frutassol.com', 'logo2.png', 1, '2025-08-16 22:42:48'),
(3, 'Pesquera Pacífico', '20345678901', 'Malecón 789, Callao', '977111222', 'info@pacifico.com', 'logo3.png', 1, '2025-08-16 22:42:48'),
(4, 'Lácteos Sierra', '20456789012', 'Carretera Central km 10, Junín', '966111222', 'ventas@lacteossi.com', 'logo4.png', 1, '2025-08-16 22:42:48'),
(5, 'Café Amazónico', '20567890123', 'Plaza de Armas 22, Amazonas', '955111222', 'info@cafeamazon.com', 'logo5.png', 1, '2025-08-16 22:42:48'),
(6, 'Textiles Inca', '20678901234', 'Av. Los Héroes 444, Cusco', '944111222', 'ventas@textilesinca.com', 'logo6.png', 1, '2025-08-16 22:42:48'),
(7, 'Bebidas Naturales', '20789012345', 'Jr. Salud 55, Piura', '933111222', 'ventas@bebidas.com', 'logo7.png', 1, '2025-08-16 22:42:48'),
(8, 'Farmagro SAC', '20890123456', 'Av. La Salud 900, Lima', '922111222', 'info@farmagro.com', 'logo8.png', 1, '2025-08-16 22:42:48'),
(9, 'Avícola El Gran Pollo', '20901234567', 'Jr. Libertad 123, Ica', '911111222', 'ventas@granpollo.com', 'logo9.png', 1, '2025-08-16 22:42:48'),
(10, 'Minera Andina', '21012345678', 'Av. Industrial 890, Cajamarca', '900111222', 'info@mineraandina.com', 'logo10.png', 1, '2025-08-16 22:42:48'),
(11, 'CEO-ADMINISTRADOR', '10427760346', 'Av. Alto Alianza 2710', '903503047', 'humbertoamilcar@gmail.com', 'ceo.png', 1, '2025-09-28 17:23:52'),
(12, 'Procter & Gamble', '02098765432', '1 P&G Plaza, Cincinnati, OH 45202, USA', '+1 800-746-7746', 'contact@pg.com', 'pg_logo.jpg', 1, '2025-09-28 18:37:00'),
(13, 'Nestlé S.A.', '02098765433', 'Avenue Nestlé 55, Vevey 1800, Switzerland', '+41 21 924 1111', 'contact@nestle.com', 'nestle_logo.jpg', 1, '2025-09-28 18:37:00'),
(14, 'Unilever', '02098765434', '20 Pacific Boulevard, London SW1Y 5HG, UK', '+44 20 8222 6000', 'contact@unilever.com', 'unilever_logo.jpg', 1, '2025-09-28 18:37:00'),
(15, 'Coca-Cola Company', '02098765435', '1 Coca-Cola Plaza, Atlanta, GA 30313, USA', '+1 800-438-2653', 'contact@coca-cola.com', 'coca_cola_logo.jpg', 1, '2025-09-28 18:37:00'),
(16, 'PepsiCo', '02098765436', '700 Anderson Hill Road, Purchase, NY 10577, USA', '+1 800-433-2652', 'contact@pepsico.com', 'pepsico_logo.jpg', 1, '2025-09-28 18:37:00'),
(17, 'Johnson & Johnson', '02098765437', '1 Johnson & Johnson Plaza, New Brunswick, NJ 08933, USA', '+1 800-526-3967', 'contact@jnj.com', 'jnj_logo.jpg', 1, '2025-09-28 18:37:00'),
(18, 'Kimberly-Clark', '02098765438', '2100 Riveredge Parkway, Atlanta, GA 30328, USA', '+1 770-504-2000', 'contact@kimberly-clark.com', 'kimberly_clark_logo.jpg', 1, '2025-09-28 18:37:00'),
(19, 'Mars, Inc.', '02098765439', '6885 Elm Street, McLean, VA 22101, USA', '+1 800-627-7852', 'contact@mars.com', 'mars_logo.jpg', 1, '2025-09-28 18:37:00'),
(20, 'LOréal Group', '02098765440', '14 Rue Royale, 75008 Paris, France', '+33 1 47 56 70 00', 'contact@loreal.com', 'loreal_logo.png', 1, '2025-09-28 18:37:00'),
(21, 'General Mills', '02098765441', '1 General Mills Boulevard, Minneapolis, MN 55112, USA', '+1 800-248-7310', 'contact@generalmills.com', 'general_mills_logo.jpg', 1, '2025-09-28 18:37:00'),
(22, 'Adidas', '26452312451', 'Calle 23 las vegas 1234', '+51 951362485', 'administrador@adidas.com', '20260112163523_b3fc974f.png', NULL, '2026-01-12 21:35:23'),
(23, 'MC-Donals', '36124578456', 'Yolu catalán', '+51 487956456', 'admin@mc-donals.com', '20260112165932_bfc36c70.png', 1, '2026-01-12 21:59:32');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `escaneos_publicos`
--

CREATE TABLE `escaneos_publicos` (
  `id_escaneo` bigint(20) UNSIGNED NOT NULL,
  `codigo_lote` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `escaneado_en` datetime NOT NULL,
  `dispositivo` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitud` decimal(9,6) DEFAULT NULL,
  `longitud` decimal(9,6) DEFAULT NULL,
  `ciudad` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pais` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `escaneos_publicos`
--

INSERT INTO `escaneos_publicos` (`id_escaneo`, `codigo_lote`, `escaneado_en`, `dispositivo`, `latitud`, `longitud`, `ciudad`, `pais`) VALUES
(1, 'LOTE-001', '2025-02-05 10:10:00', 'iPhone 14', -12.046400, -77.042800, 'Lima', 'Perú'),
(2, 'LOTE-002', '2025-02-06 11:15:00', 'Samsung S22', 40.416800, -3.703800, 'Madrid', 'España'),
(3, 'LOTE-003', '2025-02-06 12:30:00', 'Xiaomi Mi11', 34.052200, -118.243700, 'Los Ángeles', 'EE.UU.'),
(4, 'LOTE-004', '2025-02-07 09:45:00', 'Huawei P50', 48.856600, 2.352200, 'París', 'Francia'),
(5, 'LOTE-005', '2025-02-07 15:20:00', 'Motorola Edge', 51.507400, -0.127800, 'Londres', 'Reino Unido'),
(6, 'LOTE-006', '2025-02-08 08:00:00', 'iPad Pro', 35.689500, 139.691700, 'Tokio', 'Japón'),
(7, 'LOTE-007', '2025-02-08 17:40:00', 'Google Pixel 7', 52.520000, 13.405000, 'Berlín', 'Alemania'),
(8, 'LOTE-008', '2025-02-09 13:05:00', 'Samsung Tab S8', -34.603700, -58.381600, 'Buenos Aires', 'Argentina'),
(9, 'LOTE-009', '2025-02-09 19:25:00', 'iPhone 13 Mini', 19.432600, -99.133200, 'Ciudad de México', 'México'),
(10, 'LOTE-010', '2025-02-10 14:50:00', 'Redmi Note 12', 37.774900, -122.419400, 'San Francisco', 'EE.UU.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `eventos_trazabilidad`
--

CREATE TABLE `eventos_trazabilidad` (
  `id_evento` bigint(20) UNSIGNED NOT NULL,
  `id_lote` bigint(20) UNSIGNED NOT NULL,
  `id_unidad_serie` bigint(20) UNSIGNED DEFAULT NULL,
  `id_tipo_evento` tinyint(3) UNSIGNED NOT NULL,
  `ocurrido_en` datetime NOT NULL,
  `id_ubicacion` bigint(20) UNSIGNED NOT NULL,
  `id_actor` bigint(20) UNSIGNED NOT NULL,
  `cantidad` decimal(18,6) DEFAULT NULL,
  `unidad_medida` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadatos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadatos`)),
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `eventos_trazabilidad`
--

INSERT INTO `eventos_trazabilidad` (`id_evento`, `id_lote`, `id_unidad_serie`, `id_tipo_evento`, `ocurrido_en`, `id_ubicacion`, `id_actor`, `cantidad`, `unidad_medida`, `metadatos`, `creado_en`) VALUES
(1, 1, 1, 1, '2025-01-10 10:30:00', 1, 1, 100.000000, 'KG', '{\"temperatura\":4.5,\"humedad\":70}', '2025-08-16 22:45:42'),
(2, 2, 2, 2, '2025-01-12 14:00:00', 2, 2, 200.000000, 'L', '{\"notas\":\"mezcla inicial\"}', '2025-08-16 22:45:42'),
(3, 3, 3, 3, '2025-01-15 09:15:00', 3, 3, 50.000000, 'KG', '{\"temperatura\":5.0}', '2025-08-16 22:45:42'),
(4, 4, 4, 4, '2025-01-18 16:45:00', 4, 4, 75.000000, 'KG', '{\"inspeccion\":\"aprobado\"}', '2025-08-16 22:45:42'),
(5, 5, 5, 5, '2025-01-20 11:20:00', 5, 5, 120.000000, 'UN', '{\"cliente\":\"ABC Corp\"}', '2025-08-16 22:45:42'),
(6, 6, 6, 6, '2025-01-22 08:10:00', 6, 6, 30.000000, 'UN', '{\"motivo\":\"defecto\"}', '2025-08-16 22:45:42'),
(7, 7, 7, 1, '2025-01-25 13:30:00', 7, 7, 90.000000, 'KG', '{\"temperatura\":3.8}', '2025-08-16 22:45:42'),
(8, 8, 8, 2, '2025-01-28 15:40:00', 8, 8, 60.000000, 'L', '{\"observacion\":\"reprocesado\"}', '2025-08-16 22:45:42'),
(9, 9, 9, 3, '2025-01-30 10:05:00', 9, 9, 110.000000, 'KG', '{\"nota\":\"traslado a almacén\"}', '2025-08-16 22:45:42'),
(10, 10, 10, 5, '2025-02-01 12:25:00', 10, 10, 200.000000, 'UN', '{\"venta\":\"pedido #4521\"}', '2025-08-16 22:45:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evidencias_evento`
--

CREATE TABLE `evidencias_evento` (
  `id_evidencia` bigint(20) UNSIGNED NOT NULL,
  `id_evento` bigint(20) UNSIGNED NOT NULL,
  `url_archivo` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_mime` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `evidencias_evento`
--

INSERT INTO `evidencias_evento` (`id_evidencia`, `id_evento`, `url_archivo`, `tipo_mime`, `creado_en`) VALUES
(1, 1, '/evidencias/evento1_foto1.jpg', 'image/jpeg', '2025-08-16 22:45:59'),
(2, 2, '/evidencias/evento2_doc.pdf', 'application/pdf', '2025-08-16 22:45:59'),
(3, 3, '/evidencias/evento3_video.mp4', 'video/mp4', '2025-08-16 22:45:59'),
(4, 4, '/evidencias/evento4_foto2.png', 'image/png', '2025-08-16 22:45:59'),
(5, 5, '/evidencias/evento5_factura.pdf', 'application/pdf', '2025-08-16 22:45:59'),
(6, 6, '/evidencias/evento6_audio.mp3', 'audio/mpeg', '2025-08-16 22:45:59'),
(7, 7, '/evidencias/evento7_foto3.jpg', 'image/jpeg', '2025-08-16 22:45:59'),
(8, 8, '/evidencias/evento8_manual.pdf', 'application/pdf', '2025-08-16 22:45:59'),
(9, 9, '/evidencias/evento9_certificado.png', 'image/png', '2025-08-16 22:45:59'),
(10, 10, '/evidencias/evento10_foto4.jpg', 'image/jpeg', '2025-08-16 22:45:59');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lotes`
--

CREATE TABLE `lotes` (
  `id_lote` bigint(20) UNSIGNED NOT NULL,
  `id_producto` bigint(20) UNSIGNED NOT NULL,
  `codigo_lote` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_fabricacion` date DEFAULT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `lotes`
--

INSERT INTO `lotes` (`id_lote`, `id_producto`, `codigo_lote`, `fecha_fabricacion`, `fecha_vencimiento`, `creado_en`) VALUES
(1, 1, 'LOTE-001', '2024-01-15', '2025-01-15', '2025-08-16 22:42:48'),
(2, 2, 'LOTE-002', '2024-02-01', '2025-02-01', '2025-08-16 22:42:48'),
(3, 3, 'LOTE-003', '2024-02-20', '2025-02-20', '2025-08-16 22:42:48'),
(4, 4, 'LOTE-004', '2024-03-05', '2025-03-05', '2025-08-16 22:42:48'),
(5, 5, 'LOTE-005', '2024-03-18', '2025-03-18', '2025-08-16 22:42:48'),
(6, 6, 'LOTE-006', '2024-04-01', '2025-04-01', '2025-08-16 22:42:48'),
(7, 7, 'LOTE-007', '2024-04-15', '2025-04-15', '2025-08-16 22:42:48'),
(8, 8, 'LOTE-008', '2024-05-10', '2025-05-10', '2025-08-16 22:42:48'),
(9, 9, 'LOTE-009', '2024-05-25', '2025-05-25', '2025-08-16 22:42:48'),
(10, 10, 'LOTE-010', '2024-06-01', '2025-06-01', '2025-08-16 22:42:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medida`
--

CREATE TABLE `medida` (
  `id_medida` int(11) NOT NULL,
  `descripcion` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `medida`
--

INSERT INTO `medida` (`id_medida`, `descripcion`, `estado`) VALUES
(1, 'LITRO', 1),
(2, 'DOCENA', 1),
(3, 'KILO', 1),
(4, 'ARROBA', 1),
(5, 'CAJA DE 100 UNIDADES', 1),
(6, 'UNIDAD', 1),
(7, 'PAQUETE DE 12 UNIDADES', 1),
(8, 'PAQUETE DE 100 UNIDADES', 1),
(9, 'SACO DE 25 KILOS', 1),
(10, 'SACO DE 50 KILOS', 1),
(11, 'CAJA DE 50 UNIDADES', 1),
(12, 'CAJA DE 100 UNIDADES', 1),
(13, 'CAJA DE 20 KILO', 1),
(14, 'CAJA DE 50 KILOS', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` bigint(20) UNSIGNED NOT NULL,
  `id_empresa` bigint(20) UNSIGNED NOT NULL,
  `gtin` varchar(14) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sku` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombre` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `precio_compra` decimal(10,2) DEFAULT NULL,
  `id_medida` int(11) DEFAULT NULL,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `estado` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `id_empresa`, `gtin`, `sku`, `nombre`, `descripcion`, `precio_compra`, `id_medida`, `imagen`, `cantidad`, `estado`) VALUES
(1, 1, '7750000000012', 'SKU001', 'Papa Andina', 'Papa blanca seleccionada', 2.60, 10, 'papa.png', 1000, 1),
(2, 1, '7750000000029', 'SKU002', 'Maíz Amarillo', 'Grano seco de maíz amarillo', 10.30, 10, 'maiz.png', 1000, 1),
(3, 2, '7750000000036', 'SKU003', 'Mango Kent', 'Mango fresco exportación', 4.20, 5, 'mango.png', 1000, 1),
(4, 2, '7750000000043', 'SKU004', 'Uva Red Globe', 'Uva de mesa de exportación', 8.70, 14, 'uva.png', 1000, 1),
(5, 3, '7750000000050', 'SKU005', 'Atún en lata', 'Atún en aceite vegetal', 6.50, 7, 'atun.png', 1000, 1),
(6, 3, '7750000000067', 'SKU006', 'Harina de pescado', 'Harina para balanceados', 15.30, 1, 'harina.png', 1000, 1),
(7, 4, '7750000000074', 'SKU007', 'Leche evaporada', 'Leche entera evaporada', 8.70, 7, 'leche.png', 1000, 1),
(8, 5, '7750000000081', 'SKU008', 'Café tostado', 'Café orgánico amazónico', 16.90, 1, 'cafe.png', 1000, 1),
(9, 6, '7750000000098', 'SKU009', 'Camisa algodón', 'Camisa 100% algodón pima', 36.80, 1, 'camisa.png', 1000, 1),
(10, 7, '7750000000104', 'SKU010', 'Jugo de naranja', 'Bebida natural sin azúcar', 15.20, 7, 'jugo.png', 1000, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL,
  `descripcion` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `descripcion`, `logo`, `estado`) VALUES
(1, 'ADMINISTRADOR', 'admin.png', 1),
(2, 'CLIENTE', 'client.png', 1),
(3, 'USUARIO', 'user.png', 1),
(4, 'OPERADOR', 'operador.png', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_evento`
--

CREATE TABLE `tipos_evento` (
  `id_tipo_evento` tinyint(3) UNSIGNED NOT NULL,
  `codigo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `publico` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipos_evento`
--

INSERT INTO `tipos_evento` (`id_tipo_evento`, `codigo`, `descripcion`, `publico`) VALUES
(1, 'RECEPCION', 'Recepción de lote', 0),
(2, 'PROCESO', 'Transformación/Proceso', 0),
(3, 'TRASLADO', 'Traslado/Movimiento', 0),
(4, 'INSPECCION', 'Inspección/Control de calidad', 1),
(5, 'VENTA', 'Venta/Despacho', 1),
(6, 'DEVOLUCION', 'Devolución', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ubicaciones`
--

CREATE TABLE `ubicaciones` (
  `id_ubicacion` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('PLANTA','ALMACEN','TIENDA','VEHICULO','CLIENTE','OTRO') COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitud` decimal(9,6) DEFAULT NULL,
  `longitud` decimal(9,6) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ubicaciones`
--

INSERT INTO `ubicaciones` (`id_ubicacion`, `codigo`, `nombre`, `tipo`, `direccion`, `latitud`, `longitud`, `activo`) VALUES
(1, 'UB001', 'Planta Lima', 'PLANTA', 'Av. Industrial 101, Lima', -12.046374, -77.042793, 1),
(2, 'UB002', 'Almacén Sur', 'ALMACEN', 'Carretera Panamericana Sur Km 20', -12.200000, -76.950000, 1),
(3, 'UB003', 'Tienda Miraflores', 'TIENDA', 'Av. Pardo 456, Miraflores', -12.121000, -77.030000, 1),
(4, 'UB004', 'Vehículo 01', 'VEHICULO', 'Camión placa ABC-123', NULL, NULL, 1),
(5, 'UB005', 'Cliente Mayorista', 'CLIENTE', 'Jr. Comercio 789, Arequipa', -16.398890, -71.535000, 1),
(6, 'UB006', 'Puerto Callao', 'OTRO', 'Av. Portuaria s/n, Callao', -12.061000, -77.150000, 1),
(7, 'UB007', 'Tienda Cusco', 'TIENDA', 'Plaza de Armas, Cusco', -13.516667, -71.978056, 1),
(8, 'UB008', 'Almacén Norte', 'ALMACEN', 'Av. Grau 100, Piura', -5.200000, -80.633333, 1),
(9, 'UB009', 'Vehículo 02', 'VEHICULO', 'Camión placa XYZ-987', NULL, NULL, 1),
(10, 'UB010', 'Cliente Minorista', 'CLIENTE', 'Jr. Mercaderes 456, Trujillo', -8.111111, -79.028889, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidades_serie`
--

CREATE TABLE `unidades_serie` (
  `id_unidad_serie` bigint(20) UNSIGNED NOT NULL,
  `id_lote` bigint(20) UNSIGNED NOT NULL,
  `codigo_serie` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `unidades_serie`
--

INSERT INTO `unidades_serie` (`id_unidad_serie`, `id_lote`, `codigo_serie`) VALUES
(1, 1, 'SERIE-001'),
(2, 1, 'SERIE-002'),
(3, 1, 'SERIE-003'),
(4, 2, 'SERIE-004'),
(5, 2, 'SERIE-005'),
(6, 3, 'SERIE-006'),
(7, 3, 'SERIE-007'),
(8, 4, 'SERIE-008'),
(9, 5, 'SERIE-009'),
(10, 5, 'SERIE-010');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` bigint(20) UNSIGNED NOT NULL,
  `id_empresa` bigint(20) UNSIGNED NOT NULL,
  `nombres` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `documento` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `celular` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` int(11) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `ingresos` int(11) DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_empresa`, `nombres`, `apellidos`, `documento`, `foto`, `celular`, `correo`, `password`, `rol`, `activo`, `ingresos`, `creado_en`) VALUES
(1, 11, 'HUMBERTO AMILCAR', 'QUISPE TICONA', '42776034', '1.png', '999000111', 'humbertoamilcar@gmail.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 1, 1, 486, '2025-08-17 00:07:58'),
(2, 1, 'Mária', 'López', '23456789', '2.png', '988000111', 'maria.lopez@agroandes.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 4, 1, 57, '2025-08-17 00:07:58'),
(3, 2, 'Carlos', 'Sánchez', '34567890', '3.png', '977000111', 'carlos.sanchez@frutassol.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 3, 1, 96, '2025-08-17 00:07:58'),
(4, 2, 'Lucía', 'Fernández', '45678901', '4.png', '966000111', 'lucia.fernandez@frutassol.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 2, 1, 296, '2025-08-17 00:07:58'),
(5, 3, 'Pedro', 'Ramírez', '56789012', '5.png', '955000111', 'pedro.ramirez@pacifico.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 4, 1, 397, '2025-08-17 00:07:58'),
(6, 3, 'Ana', 'Torres', '67890123', '6.png', '944000111', 'ana.torres@pacifico.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 2, 1, 235, '2025-08-17 00:07:58'),
(7, 4, 'José', 'Castro', '78901234', '7.png', '933000111', 'jose.castro@lacteossi.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 1, 1, 169, '2025-08-17 00:07:58'),
(8, 5, 'Elena', 'García', '89012345', '8.png', '922000111', 'elena.garcia@cafeamazon.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 3, 1, 317, '2025-08-17 00:07:58'),
(9, 6, 'Miguel', 'Hernández', '90123456', '9.png', '911000111', 'miguel.hernandez@textilesinca.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 2, 0, 169, '2025-08-17 00:07:58'),
(10, 7, 'Laura', 'Martínez', '01234567', '10.png', '900000111', 'laura.martinez@bebidas.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 1, 1, 98, '2025-08-17 00:07:58'),
(11, 1, 'Magna', 'Apaza Canaza', '70070699', '120.png', '951462613', 'srtangls@gmail.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 1, 1, 255, '2025-09-28 22:43:19'),
(12, 1, 'Alejandro Dylan', 'QUISPE APAZA', '95612451', '12.png', '962135478', 'humbertoamilcarqt@gmail.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 1, 1, 38, '2025-09-29 00:36:35');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `actores`
--
ALTER TABLE `actores`
  ADD PRIMARY KEY (`id_actor`),
  ADD UNIQUE KEY `ux_actores_codigo` (`codigo`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle`
--
ALTER TABLE `detalle`
  ADD PRIMARY KEY (`id_detalletemp`),
  ADD KEY `idx_detalletemp_producto` (`id_producto`),
  ADD KEY `idx_detalletemp_usuario` (`id_usuarios`);

--
-- Indices de la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle_lote`
--
ALTER TABLE `detalle_lote`
  ADD PRIMARY KEY (`id_insumo_lote`),
  ADD UNIQUE KEY `ux_insumos_lote` (`id_lote`,`id_producto`),
  ADD KEY `id_lote_insumo` (`id_producto`);

--
-- Indices de la tabla `detalle_temp`
--
ALTER TABLE `detalle_temp`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `empresas`
--
ALTER TABLE `empresas`
  ADD PRIMARY KEY (`id_empresa`),
  ADD UNIQUE KEY `ruc` (`ruc`);

--
-- Indices de la tabla `lotes`
--
ALTER TABLE `lotes`
  ADD PRIMARY KEY (`id_lote`),
  ADD UNIQUE KEY `ux_lotes_codigo` (`codigo_lote`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `medida`
--
ALTER TABLE `medida`
  ADD PRIMARY KEY (`id_medida`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD UNIQUE KEY `ux_productos_sku` (`sku`),
  ADD UNIQUE KEY `ux_productos_gtin` (`gtin`),
  ADD KEY `id_empresa` (`id_empresa`),
  ADD KEY `idx_productos_medida` (`id_medida`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `tipos_evento`
--
ALTER TABLE `tipos_evento`
  ADD PRIMARY KEY (`id_tipo_evento`),
  ADD UNIQUE KEY `ux_tipos_evento_codigo` (`codigo`);

--
-- Indices de la tabla `ubicaciones`
--
ALTER TABLE `ubicaciones`
  ADD PRIMARY KEY (`id_ubicacion`),
  ADD UNIQUE KEY `ux_ubicaciones_codigo` (`codigo`);

--
-- Indices de la tabla `unidades_serie`
--
ALTER TABLE `unidades_serie`
  ADD PRIMARY KEY (`id_unidad_serie`),
  ADD UNIQUE KEY `ux_unidades_serie_codigo` (`codigo_serie`),
  ADD KEY `id_lote` (`id_lote`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `documento` (`documento`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD UNIQUE KEY `celular` (`celular`),
  ADD KEY `fk_usuarios_empresa` (`id_empresa`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `actores`
--
ALTER TABLE `actores`
  MODIFY `id_actor` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `detalle`
--
ALTER TABLE `detalle`
  MODIFY `id_detalletemp` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `detalle_lote`
--
ALTER TABLE `detalle_lote`
  MODIFY `id_insumo_lote` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `detalle_temp`
--
ALTER TABLE `detalle_temp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `empresas`
--
ALTER TABLE `empresas`
  MODIFY `id_empresa` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `lotes`
--
ALTER TABLE `lotes`
  MODIFY `id_lote` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `medida`
--
ALTER TABLE `medida`
  MODIFY `id_medida` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tipos_evento`
--
ALTER TABLE `tipos_evento`
  MODIFY `id_tipo_evento` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `ubicaciones`
--
ALTER TABLE `ubicaciones`
  MODIFY `id_ubicacion` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `unidades_serie`
--
ALTER TABLE `unidades_serie`
  MODIFY `id_unidad_serie` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle`
--
ALTER TABLE `detalle`
  ADD CONSTRAINT `fk_detalletemp_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detalletemp_usuario` FOREIGN KEY (`id_usuarios`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `lotes`
--
ALTER TABLE `lotes`
  ADD CONSTRAINT `lotes_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `unidades_serie`
--
ALTER TABLE `unidades_serie`
  ADD CONSTRAINT `unidades_serie_ibfk_1` FOREIGN KEY (`id_lote`) REFERENCES `lotes` (`id_lote`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
