-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 29-04-2026 a las 10:00:44
-- Versión del servidor: 12.2.2-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `dental`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `accesos_pacientes`
--

CREATE TABLE `accesos_pacientes` (
  `id` int(11) NOT NULL,
  `id_paciente` int(11) NOT NULL,
  `fecha_acceso` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Volcado de datos para la tabla `accesos_pacientes`
--

INSERT INTO `accesos_pacientes` (`id`, `id_paciente`, `fecha_acceso`) VALUES
(1, 11, '2026-04-28 06:18:27'),
(2, 11, '2026-04-28 19:56:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caja_chica_ingresos`
--

CREATE TABLE `caja_chica_ingresos` (
  `id` int(11) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `fecha` date NOT NULL,
  `creado_en` timestamp NULL DEFAULT current_timestamp(),
  `tipo` varchar(20) DEFAULT 'Ingreso'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Volcado de datos para la tabla `caja_chica_ingresos`
--

INSERT INTO `caja_chica_ingresos` (`id`, `monto`, `descripcion`, `fecha`, `creado_en`, `tipo`) VALUES
(1, 320.00, 'PAGO DE LUZ RECIBO 0125', '2026-04-28', '2026-04-28 05:47:05', 'Gasto'),
(2, 120.00, 'PAGO DE AGUA RECIBO 000231', '2026-04-28', '2026-04-28 06:32:28', 'Gasto');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id` int(11) NOT NULL,
  `id_paciente` int(11) NOT NULL,
  `id_odontologo` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  `estado` varchar(50) DEFAULT 'Pendiente',
  `creado_en` timestamp NULL DEFAULT current_timestamp(),
  `atencion` varchar(50) DEFAULT 'Pendiente',
  `creado_por` varchar(150) DEFAULT 'Administrador',
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id`, `id_paciente`, `id_odontologo`, `fecha`, `hora`, `motivo`, `estado`, `creado_en`, `atencion`, `creado_por`, `fecha_registro`) VALUES
(1, 9, 1, '2026-04-29', '10:30:00', '', 'Confirmada', '2026-04-27 00:21:18', 'Atendido', 'Administrador', '2026-04-26 20:24:46'),
(2, 1, 1, '2026-04-30', '07:00:00', 'Final test after Dashboard visit.', 'Pendiente', '2026-04-27 01:24:46', 'Pendiente', 'HUMBERTO AMILCAR QUISPE TICONA (ADMINISTRADOR)', '2026-04-26 20:24:46'),
(3, 1, 1, '2026-04-30', '08:00:00', '', 'Pendiente', '2026-04-27 01:26:51', 'No Atendido', 'HUMBERTO AMILCAR QUISPE TICONA (ADMINISTRADOR)', '2026-04-26 20:26:51'),
(4, 2, 2, '2026-04-30', '12:30:00', '', 'Confirmada', '2026-04-27 01:29:20', 'Pendiente', 'HUMBERTO AMILCAR QUISPE TICONA (ADMINISTRADOR)', '2026-04-26 20:29:20'),
(5, 10, 2, '2026-05-01', '10:30:00', '', 'Confirmada', '2026-04-27 01:37:14', 'Pendiente', 'HUMBERTO AMILCAR QUISPE TICONA (ADMINISTRADOR)', '2026-04-26 20:37:14'),
(6, 3, 10, '2026-05-07', '09:30:00', '', 'Confirmada', '2026-04-27 01:37:31', 'Pendiente', 'HUMBERTO AMILCAR QUISPE TICONA (ADMINISTRADOR)', '2026-04-26 20:37:31'),
(7, 9, 2, '2026-05-02', '09:00:00', '', 'Confirmada', '2026-04-27 02:36:16', 'Pendiente', 'HUMBERTO AMILCAR QUISPE TICONA (ADMINISTRADOR)', '2026-04-26 21:36:16'),
(8, 3, 1, '2026-04-21', '09:00:00', 'Revision', 'Confirmada', '2026-04-21 14:30:13', 'Atendido', 'Humberto Amilcar', '2026-04-20 20:10:12'),
(9, 4, 1, '2026-04-20', '09:00:00', 'Revision', 'Confirmada', '2026-04-20 14:30:13', 'Atendido', 'Humberto Amilcar', '2026-04-20 20:10:12'),
(10, 4, 1, '2026-04-20', '09:30:00', 'Revision', 'Confirmada', '2026-04-20 14:30:13', 'No Atendido', 'Humberto Amilcar', '2026-04-20 20:10:12'),
(11, 6, 1, '2026-04-22', '10:30:00', 'Revision', 'Confirmada', '2026-04-20 14:30:13', 'Pendiente', 'Humberto Amilcar', '2026-04-20 20:10:12'),
(12, 12, 10, '2026-04-28', '16:00:00', '', 'Confirmada', '2026-04-27 03:03:18', 'Pendiente', 'HUMBERTO AMILCAR QUISPE TICONA (ADMINISTRADOR)', '2026-04-26 22:03:18'),
(13, 12, 2, '2026-05-08', '10:00:00', '', 'Pendiente', '2026-04-28 04:37:57', 'Pendiente', 'Alejandro Dylan QUISPE APAPZA (Paciente)', '2026-04-27 23:37:57'),
(14, 12, 2, '2026-05-09', '09:30:00', '', 'Pendiente', '2026-04-28 04:59:21', 'Pendiente', 'HUMBERTO AMILCAR QUISPE TICONA (ADMINISTRADOR)', '2026-04-27 23:59:21'),
(15, 3, 5, '2026-05-02', '10:30:00', '', 'Pendiente', '2026-04-28 06:29:42', 'Pendiente', 'HUMBERTO AMILCAR QUISPE TICONA (ADMINISTRADOR)', '2026-04-28 01:29:42'),
(16, 11, 5, '2026-05-06', '10:30:00', '', 'Pendiente', '2026-04-28 11:19:21', 'Pendiente', 'Humberto Amilcar QUISPE TICONA (Paciente)', '2026-04-28 06:19:21'),
(17, 3, 7, '2026-05-01', '09:00:00', '', 'Pendiente', '2026-04-28 20:27:37', 'Pendiente', 'HUMBERTO AMILCAR QUISPE TICONA (ADMINISTRADOR)', '2026-04-28 15:27:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion`
--

CREATE TABLE `configuracion` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `ruc` varchar(20) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `mensaje` varchar(255) DEFAULT NULL,
  `anio_fiscal` int(11) DEFAULT 2026,
  `logo` varchar(255) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Volcado de datos para la tabla `configuracion`
--

INSERT INTO `configuracion` (`id`, `nombre`, `ruc`, `telefono`, `direccion`, `mensaje`, `anio_fiscal`, `logo`) VALUES
(1, 'CLINICA DENTAL SONRISITAS', '20562312458', '+51 956124578', 'Av Alto Alianza 2710', 'Gracias por elegirnos, Ud esta atendido en buenas manos.', 2026, 'Assets/img/empresa/logo_empresa_1777432256.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `odontogramas`
--

CREATE TABLE `odontogramas` (
  `id` int(11) NOT NULL,
  `id_paciente` int(11) NOT NULL,
  `id_cita` int(11) DEFAULT NULL,
  `datos_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `odontogramas`
--

INSERT INTO `odontogramas` (`id`, `id_paciente`, `id_cita`, `datos_json`, `creado_en`) VALUES
(1, 7, NULL, '[{\"diente\":\"11\",\"cara\":\"5\",\"estado\":\"1\",\"tipo\":\"1\"},{\"diente\":\"12\",\"cara\":\"1\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"12\",\"cara\":\"2\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"12\",\"cara\":\"3\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"12\",\"cara\":\"4\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"12\",\"cara\":\"5\",\"estado\":\"7\",\"tipo\":\"1\"}]', '2026-04-26 22:57:39'),
(2, 11, NULL, '[{\"diente\":\"2\",\"cara\":\"5\",\"estado\":\"1\",\"tipo\":\"1\"},{\"diente\":\"4\",\"cara\":\"9\",\"estado\":\"3\",\"tipo\":\"1\"},{\"diente\":\"5\",\"cara\":\"9\",\"estado\":\"3\",\"tipo\":\"1\"},{\"diente\":\"7\",\"cara\":\"9\",\"estado\":\"3\",\"tipo\":\"1\"},{\"diente\":\"8\",\"cara\":\"8\",\"estado\":\"8\",\"tipo\":\"1\"},{\"diente\":\"9\",\"cara\":\"8\",\"estado\":\"8\",\"tipo\":\"1\"},{\"diente\":\"11\",\"cara\":\"10\",\"estado\":\"6\",\"tipo\":\"1\"},{\"diente\":\"12\",\"cara\":\"10\",\"estado\":\"6\",\"tipo\":\"1\"},{\"diente\":\"13\",\"cara\":\"10\",\"estado\":\"6\",\"tipo\":\"1\"},{\"diente\":\"24\",\"cara\":\"8\",\"estado\":\"8\",\"tipo\":\"1\"},{\"diente\":\"25\",\"cara\":\"8\",\"estado\":\"8\",\"tipo\":\"1\"}]', '2026-04-26 23:05:10'),
(3, 12, NULL, '[{\"diente\":\"1\",\"cara\":\"6\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"1\",\"cara\":\"7\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"5\",\"cara\":\"5\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"6\",\"cara\":\"1\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"6\",\"cara\":\"5\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"9\",\"cara\":\"2\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"9\",\"cara\":\"4\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"9\",\"cara\":\"5\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"13\",\"cara\":\"1\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"13\",\"cara\":\"2\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"13\",\"cara\":\"3\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"13\",\"cara\":\"4\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"13\",\"cara\":\"5\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"14\",\"cara\":\"1\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"14\",\"cara\":\"2\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"14\",\"cara\":\"3\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"14\",\"cara\":\"4\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"14\",\"cara\":\"5\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"15\",\"cara\":\"2\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"15\",\"cara\":\"3\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"15\",\"cara\":\"5\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"16\",\"cara\":\"6\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"16\",\"cara\":\"7\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"17\",\"cara\":\"6\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"17\",\"cara\":\"7\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"22\",\"cara\":\"10\",\"estado\":\"6\",\"tipo\":\"1\"},{\"diente\":\"23\",\"cara\":\"10\",\"estado\":\"6\",\"tipo\":\"1\"},{\"diente\":\"24\",\"cara\":\"10\",\"estado\":\"6\",\"tipo\":\"1\"},{\"diente\":\"25\",\"cara\":\"10\",\"estado\":\"6\",\"tipo\":\"1\"},{\"diente\":\"26\",\"cara\":\"10\",\"estado\":\"6\",\"tipo\":\"1\"},{\"diente\":\"27\",\"cara\":\"10\",\"estado\":\"6\",\"tipo\":\"1\"},{\"diente\":\"32\",\"cara\":\"6\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"32\",\"cara\":\"7\",\"estado\":\"4\",\"tipo\":\"1\"}]', '2026-04-26 23:13:10'),
(4, 3, NULL, '[{\"diente\":\"1\",\"cara\":\"6\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"1\",\"cara\":\"7\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"2\",\"cara\":\"6\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"2\",\"cara\":\"7\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"3\",\"cara\":\"6\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"3\",\"cara\":\"7\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"4\",\"cara\":\"5\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"5\",\"cara\":\"5\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"6\",\"cara\":\"1\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"7\",\"cara\":\"3\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"8\",\"cara\":\"9\",\"estado\":\"3\",\"tipo\":\"1\"},{\"diente\":\"9\",\"cara\":\"9\",\"estado\":\"3\",\"tipo\":\"1\"},{\"diente\":\"10\",\"cara\":\"5\",\"estado\":\"2\",\"tipo\":\"1\"},{\"diente\":\"12\",\"cara\":\"10\",\"estado\":\"6\",\"tipo\":\"1\"},{\"diente\":\"13\",\"cara\":\"10\",\"estado\":\"6\",\"tipo\":\"1\"},{\"diente\":\"15\",\"cara\":\"6\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"15\",\"cara\":\"7\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"16\",\"cara\":\"6\",\"estado\":\"4\",\"tipo\":\"1\"},{\"diente\":\"16\",\"cara\":\"7\",\"estado\":\"4\",\"tipo\":\"1\"}]', '2026-04-26 23:17:30'),
(5, 4, NULL, '[{\"diente\":\"8\",\"cara\":\"5\",\"estado\":\"1\",\"tipo\":\"1\"},{\"diente\":\"10\",\"cara\":\"1\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"10\",\"cara\":\"2\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"10\",\"cara\":\"3\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"10\",\"cara\":\"4\",\"estado\":\"7\",\"tipo\":\"1\"},{\"diente\":\"10\",\"cara\":\"5\",\"estado\":\"7\",\"tipo\":\"1\"}]', '2026-04-29 01:38:09'),
(6, 10, NULL, '[{\"diente\":\"9\",\"cara\":\"5\",\"estado\":\"1\",\"tipo\":\"1\"}]', '2026-04-29 02:06:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `id` int(11) NOT NULL,
  `dni` varchar(20) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(150) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `historial_medico` text DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `creado_en` timestamp NULL DEFAULT current_timestamp(),
  `foto` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id`, `dni`, `password`, `nombres`, `apellidos`, `telefono`, `correo`, `direccion`, `fecha_nacimiento`, `historial_medico`, `estado`, `creado_en`, `foto`) VALUES
(1, '10000001', NULL, 'Carlos', 'Gomez Rojas', '987654321', 'carlos@example.com', NULL, '1984-01-20', NULL, 1, '2026-04-26 22:55:50', 'default.png'),
(2, '10000002', NULL, 'Maria', 'Fernandez Soto', '987654322', 'maria@example.com', NULL, '1984-01-20', NULL, 1, '2026-04-26 22:55:50', 'default.png'),
(3, '10000003', NULL, 'Jorge', 'Martinez Silva', '987654323', 'jorge@example.com', NULL, '1984-01-20', NULL, 1, '2026-04-26 22:55:50', 'default.png'),
(4, '10000004', NULL, 'Lucia', 'Torres Diaz', '987654324', 'lucia@example.com', NULL, '1984-01-20', NULL, 1, '2026-04-26 22:55:50', 'default.png'),
(5, '10000005', NULL, 'Pedro', 'Ramirez Castro', '987654325', 'pedro@example.com', NULL, '1984-01-20', NULL, 1, '2026-04-26 22:55:50', 'default.png'),
(6, '10000006', NULL, 'Ana', 'Gutierrez Lopez', '987654326', 'ana@example.com', NULL, '1984-01-20', NULL, 1, '2026-04-26 22:55:50', 'default.png'),
(7, '10000007', NULL, 'Luis', 'Vargas Mendoza', '987654327', 'luis@example.com', NULL, '1984-01-20', NULL, 1, '2026-04-26 22:55:50', 'default.png'),
(8, '10000008', NULL, 'Elena', 'Morales Ortiz', '987654328', 'elena@example.com', NULL, '1984-01-20', NULL, 1, '2026-04-26 22:55:50', 'default.png'),
(9, '10000009', NULL, 'Miguel', 'Ramos Flores', '987654329', 'miguel@example.com', NULL, '1984-01-20', NULL, 1, '2026-04-26 22:55:50', 'default.png'),
(10, '10000010', NULL, 'Sofia', 'Chavez Quispe', '987654330', 'sofia@example.com', NULL, '1984-01-20', NULL, 1, '2026-04-26 22:55:50', 'default.png'),
(11, '42776034', '1cb30718933a9d71e2a3651101ec2ea89e17eb9163ee9a10402f3be27cecc791', 'Humberto Amilcar', 'QUISPE TICONA', '903503047', 'humbertoamilcar@gmail.com', 'AV ALTO ALIANZA 2710', '1980-10-27', 'NINGUNA', 1, '2026-04-26 23:04:09', 'default.png'),
(12, '79109171', '762a8c0e4cf321269bd3b57b650de9335314b4b5bcd4b0481aac97ed4cb2fd17', 'Alejandro Dylan', 'QUISPE APAPZA', '910101420', 'alejandrodylanqa@gmail.com', 'AV ALTO ALIANZA 2710', '2015-05-16', 'Ninguna', 1, '2026-04-26 23:11:51', '1777352726-page-pricing-basic.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id` int(11) NOT NULL,
  `id_paciente` int(11) NOT NULL,
  `id_cita` int(11) DEFAULT NULL,
  `monto` decimal(10,2) NOT NULL,
  `metodo_pago` enum('Efectivo','Tarjeta','Transferencia','Otro') DEFAULT 'Efectivo',
  `fecha_pago` datetime NOT NULL,
  `estado` enum('Pendiente','Completado','Anulado') DEFAULT 'Completado',
  `creado_en` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`id`, `id_paciente`, `id_cita`, `monto`, `metodo_pago`, `fecha_pago`, `estado`, `creado_en`) VALUES
(1, 11, NULL, 200.00, 'Efectivo', '2026-04-26 18:05:00', 'Completado', '2026-04-26 23:05:25'),
(2, 12, NULL, 1200.00, 'Efectivo', '2026-04-26 18:13:00', 'Completado', '2026-04-26 23:13:07'),
(3, 12, NULL, 200.00, 'Efectivo', '2026-04-26 18:15:00', 'Completado', '2026-04-26 23:15:23'),
(4, 11, NULL, 1000.00, 'Efectivo', '2026-04-26 21:20:00', 'Completado', '2026-04-27 02:20:35'),
(5, 12, NULL, 500.00, 'Efectivo', '2026-04-28 00:22:00', 'Completado', '2026-04-28 05:22:21'),
(6, 12, NULL, 200.00, 'Efectivo', '2026-04-28 00:27:00', 'Completado', '2026-04-28 05:27:25'),
(7, 11, NULL, 300.00, 'Efectivo', '2026-04-28 00:46:00', 'Completado', '2026-04-28 05:46:28'),
(8, 9, NULL, 300.00, 'Efectivo', '2026-04-28 01:31:00', 'Completado', '2026-04-28 06:31:31'),
(9, 4, NULL, 200.00, 'Efectivo', '2026-04-28 20:38:00', 'Completado', '2026-04-29 01:38:39'),
(10, 11, NULL, 100.00, 'Efectivo', '2026-04-28 21:33:00', 'Completado', '2026-04-29 02:33:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proformas`
--

CREATE TABLE `proformas` (
  `id` int(11) NOT NULL,
  `id_paciente` int(11) NOT NULL,
  `monto_total` decimal(10,2) NOT NULL,
  `creado_en` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `proformas`
--

INSERT INTO `proformas` (`id`, `id_paciente`, `monto_total`, `creado_en`) VALUES
(1, 12, 8260.00, '2026-04-28 05:22:00'),
(2, 8, 5280.00, '2026-04-28 05:39:36'),
(3, 11, 6500.00, '2026-04-28 05:46:00'),
(4, 9, 1500.00, '2026-04-28 06:31:13'),
(5, 7, 800.00, '2026-04-28 22:05:19'),
(6, 4, 210.00, '2026-04-29 01:36:49'),
(7, 3, 3700.00, '2026-04-29 01:40:01'),
(8, 10, 60.00, '2026-04-29 02:06:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rayos_x`
--

CREATE TABLE `rayos_x` (
  `id` int(11) NOT NULL,
  `id_paciente` int(11) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `ruta` varchar(500) NOT NULL,
  `descripcion` varchar(255) DEFAULT '',
  `fecha_subida` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Volcado de datos para la tabla `rayos_x`
--

INSERT INTO `rayos_x` (`id`, `id_paciente`, `nombre_archivo`, `ruta`, `descripcion`, `fecha_subida`) VALUES
(1, 11, 'rx_11_1777255908.jpg', 'Assets/img/rayosx/rx_11_1777255908.jpg', '', '2026-04-26 21:11:48'),
(2, 11, 'rx_11_1777256054.jpg', 'Assets/img/rayosx/rx_11_1777256054.jpg', '', '2026-04-26 21:14:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL,
  `descripcion` varchar(50) DEFAULT NULL,
  `logo` varchar(20) DEFAULT NULL,
  `estado` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `descripcion`, `logo`, `estado`) VALUES
(1, 'ADMINISTRADOR', 'admin.png', 1),
(2, 'CLIENTE', 'client.png', 1),
(3, 'USUARIO', 'user.png', 1),
(4, 'OPERADOR', 'operador.png', 1),
(5, 'ODONTOLOGO', 'odontologo.png', 1),
(6, 'PACIENTE', 'paciente.png', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id` int(11) NOT NULL,
  `servicio` varchar(150) NOT NULL,
  `monto` decimal(10,2) NOT NULL DEFAULT 0.00,
  `descripcion` varchar(255) DEFAULT '',
  `estado` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id`, `servicio`, `monto`, `descripcion`, `estado`) VALUES
(1, 'Amalgama', 60.00, '', 1),
(2, 'Caries', 40.00, '', 1),
(3, 'Endodoncia', 300.00, '', 1),
(4, 'Ausente', 50.00, '', 1),
(5, 'Resina', 80.00, '', 1),
(6, 'Implante', 1200.00, '', 1),
(7, 'Sellante', 30.00, '', 1),
(8, 'Corona', 500.00, '', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_acceso`
--

CREATE TABLE `solicitudes_acceso` (
  `id` int(11) NOT NULL,
  `dni` varchar(20) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `estado` int(11) DEFAULT 0,
  `creado_en` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` bigint(20) UNSIGNED NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `documento` varchar(20) NOT NULL,
  `foto` varchar(100) DEFAULT NULL,
  `celular` varchar(20) DEFAULT NULL,
  `correo` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` int(11) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `ingresos` int(11) DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombres`, `apellidos`, `documento`, `foto`, `celular`, `correo`, `password`, `rol`, `activo`, `ingresos`, `creado_en`) VALUES
(1, 'HUMBERTO AMILCAR', 'QUISPE TICONA', '42776034', '1.png', '999000111', 'humbertoamilcar@gmail.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 1, 1, 508, '2025-08-17 00:07:58'),
(2, 'Mária', 'López', '23456789', '2.png', '988000111', 'maria.lopez@agroandes.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 4, 1, 57, '2025-08-17 00:07:58'),
(3, 'Carlos', 'Sánchez', '34567890', '3.png', '977000111', 'carlos.sanchez@frutassol.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 3, 1, 96, '2025-08-17 00:07:58'),
(4, 'Lucía', 'Fernández', '45678901', '4.png', '966000111', 'lucia.fernandez@frutassol.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 2, 1, 296, '2025-08-17 00:07:58'),
(5, 'Pedro', 'Ramírez', '56789012', '5.png', '955000111', 'pedro.ramirez@pacifico.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 4, 1, 397, '2025-08-17 00:07:58'),
(6, 'Ana', 'Torres', '67890123', '6.png', '944000111', 'ana.torres@pacifico.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 2, 1, 235, '2025-08-17 00:07:58'),
(7, 'José', 'Castro', '78901234', '7.png', '933000111', 'jose.castro@lacteossi.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 1, 1, 169, '2025-08-17 00:07:58'),
(8, 'Elena', 'García', '89012345', '8.png', '922000111', 'elena.garcia@cafeamazon.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 3, 1, 317, '2025-08-17 00:07:58'),
(9, 'Miguel', 'Hernández', '90123456', '9.png', '911000111', 'miguel.hernandez@textilesinca.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 2, 0, 169, '2025-08-17 00:07:58'),
(10, 'Laura', 'Martínez', '01234567', '10.png', '900000111', 'laura.martinez@bebidas.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 1, 1, 98, '2025-08-17 00:07:58'),
(11, 'Magna', 'Apaza Canaza', '70070699', '120.png', '951462613', 'srtangls@gmail.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 1, 1, 255, '2025-09-28 22:43:19'),
(12, 'Alejandro Dylan', 'QUISPE APAZA', '95612451', '12.png', '962135478', 'humbertoamilcarqt@gmail.com', '423a2d91b863827b74b3a533ad61decf0255be482860235e7d768def91627bd3', 1, 1, 38, '2025-09-29 00:36:35'),
(13, 'Carlos', 'Gomez Rojas', '10000001', NULL, '965123584', 'carlos@example.com', 'dfa73f9264a72c077893423f8b32c476cc359b753af2e8934decfd7d135ec2e1', 6, 1, NULL, '2026-04-26 22:55:50'),
(14, 'Maria', 'Fernandez Soto', '10000002', NULL, NULL, 'maria@example.com', '910f04f0efb681c1639130fd1a3e0de1f0e27398d24a46d7f8b5232f2da7e042', 6, 1, NULL, '2026-04-26 22:55:50'),
(15, 'Jorge', 'Martinez Silva', '10000003', NULL, NULL, 'jorge@example.com', '50f16d5b9b76d75c11c9d08515457a6a57d91152094617dfaccc5889478572fc', 6, 1, NULL, '2026-04-26 22:55:50'),
(16, 'Lucia', 'Torres Diaz', '10000004', NULL, NULL, 'lucia@example.com', 'a90eaf8401e9bebb4b1a55a477be89be4e339a7a42ed1a119935eb02921e4ff8', 6, 1, NULL, '2026-04-26 22:55:50'),
(17, 'Pedro', 'Ramirez Castro', '10000005', NULL, NULL, 'pedro@example.com', 'c7526bf5ddd9f7b6a7fb96b76fa440b01d0da9115b65509e04e0680ff4a086a2', 6, 1, NULL, '2026-04-26 22:55:50'),
(18, 'Ana', 'Gutierrez Lopez', '10000006', NULL, NULL, 'ana@example.com', 'cc7ac666cfa9c30aaa99e1728a8997dd22f56ce09307897f614d79dd00a02ae9', 6, 1, NULL, '2026-04-26 22:55:50'),
(19, 'Luis', 'Vargas Mendoza', '10000007', NULL, NULL, 'luis@example.com', 'c69279bf3a7d436c6dc06a0df22f31b13818b3d4f61f21deea2b776ddc2fcc4a', 6, 1, NULL, '2026-04-26 22:55:50'),
(20, 'Elena', 'Morales Ortiz', '10000008', NULL, NULL, 'elena@example.com', 'd531e80f0aa2eb3b5bf6ac426a8052d44a7fdc78e88eaefb2d0829b29a34d438', 6, 1, NULL, '2026-04-26 22:55:50'),
(21, 'Miguel', 'Ramos Flores', '10000009', NULL, NULL, 'miguel@example.com', '24f521070068b12703ad8a00e45139d693d093ccce348a2de3b9e821b40df9f7', 6, 1, NULL, '2026-04-26 22:55:50'),
(22, 'Sofia', 'Chavez Quispe', '10000010', NULL, NULL, 'sofia@example.com', '444c5c92bcac7776ace378a6591d01f5939df2c7383ddac63a6aa0a5e19f48b9', 6, 1, NULL, '2026-04-26 22:55:50');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `accesos_pacientes`
--
ALTER TABLE `accesos_pacientes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_paciente` (`id_paciente`);

--
-- Indices de la tabla `caja_chica_ingresos`
--
ALTER TABLE `caja_chica_ingresos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `odontogramas`
--
ALTER TABLE `odontogramas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `proformas`
--
ALTER TABLE `proformas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_paciente` (`id_paciente`);

--
-- Indices de la tabla `rayos_x`
--
ALTER TABLE `rayos_x`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_paciente` (`id_paciente`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `solicitudes_acceso`
--
ALTER TABLE `solicitudes_acceso`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dni` (`dni`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `documento` (`documento`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD UNIQUE KEY `celular` (`celular`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `accesos_pacientes`
--
ALTER TABLE `accesos_pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `caja_chica_ingresos`
--
ALTER TABLE `caja_chica_ingresos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `odontogramas`
--
ALTER TABLE `odontogramas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `proformas`
--
ALTER TABLE `proformas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `rayos_x`
--
ALTER TABLE `rayos_x`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `solicitudes_acceso`
--
ALTER TABLE `solicitudes_acceso`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `accesos_pacientes`
--
ALTER TABLE `accesos_pacientes`
  ADD CONSTRAINT `1` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `proformas`
--
ALTER TABLE `proformas`
  ADD CONSTRAINT `1` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `rayos_x`
--
ALTER TABLE `rayos_x`
  ADD CONSTRAINT `1` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
