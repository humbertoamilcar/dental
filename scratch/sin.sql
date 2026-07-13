
CREATE TABLE `medida` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(100) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



/* 4) Crear tabla detalle_temp */
CREATE TABLE `detalle_temp` (
  `id` int(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_producto` int(20) UNSIGNED NOT NULL,
  `id_usuarios` int(20) UNSIGNED NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `cantidad` int NOT NULL,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sub_total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* Tabla `actores` */
CREATE TABLE `actores` (
  `id_actor` int(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(50) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `rol` enum('PROVEEDOR','TRANSPORTISTA','OPERADOR','CLIENTE','REGULADOR','OTRO') NOT NULL,
  `correo` varchar(200) DEFAULT NULL,
  `telefono` varchar(40) DEFAULT NULL,
  PRIMARY KEY (`id_actor`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* Tabla `empresas` */
CREATE TABLE `empresas` (
  `id_empresa` int(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `razon_social` varchar(200) NOT NULL,
  `ruc` varchar(20) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(150) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_empresa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* Tabla `escaneos_publicos` */
CREATE TABLE `escaneos_publicos` (
  `id_escaneo` int(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo_lote` varchar(64) NOT NULL,
  `escaneado_en` datetime NOT NULL,
  `dispositivo` varchar(80) DEFAULT NULL,
  `latitud` decimal(9,6) DEFAULT NULL,
  `longitud` decimal(9,6) DEFAULT NULL,
  `ciudad` varchar(100) DEFAULT NULL,
  `pais` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_escaneo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* Tabla `eventos_trazabilidad` */
CREATE TABLE `eventos_trazabilidad` (
  `id_evento` int(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_lote` int(20) UNSIGNED NOT NULL,
  `id_unidad_serie` int(20) UNSIGNED DEFAULT NULL,
  `id_tipo_evento` tinyint(3) UNSIGNED NOT NULL,
  `ocurrido_en` datetime NOT NULL,
  `id_ubicacion` int(20) UNSIGNED NOT NULL,
  `id_actor` int(20) UNSIGNED NOT NULL,
  `cantidad` decimal(18,6) DEFAULT NULL,
  `unidad_medida` varchar(16) DEFAULT NULL,
  `metadatos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadatos`)),
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_evento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* Tabla `evidencias_evento` */
CREATE TABLE `evidencias_evento` (
  `id_evidencia` int(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_evento` int(20) UNSIGNED NOT NULL,
  `url_archivo` varchar(500) NOT NULL,
  `tipo_mime` varchar(100) DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_evidencia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* Tabla `lotes` */
CREATE TABLE `lotes` (
  `id_lote` int(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_producto` int(20) UNSIGNED NOT NULL,
  `codigo_lote` varchar(64) NOT NULL,
  `fecha_fabricacion` date DEFAULT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_lote`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* Tabla `productos` */
CREATE TABLE `productos` (
  `id` int(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_empresa` int(20) UNSIGNED NOT NULL,
  `gtin` varchar(14) DEFAULT NULL,
  `sku` varchar(64) DEFAULT NULL,
  `nombre` varchar(200) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `p_unit` decimal(5,2) DEFAULT NULL,
  `id_medida` int(11) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `estado` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* Tabla `rol` */
CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(50) DEFAULT NULL,
  `logo` varchar(20) DEFAULT NULL,
  `estado` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_rol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* Tabla `tipos_evento` */
CREATE TABLE `tipos_evento` (
  `id_tipo_evento` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `descripcion` varchar(200) NOT NULL,
  `publico` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_tipo_evento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* Tabla `ubicaciones` */
CREATE TABLE `ubicaciones` (
  `id_ubicacion` int(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(50) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `tipo` enum('PLANTA','ALMACEN','TIENDA','VEHICULO','CLIENTE','OTRO') NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `latitud` decimal(9,6) DEFAULT NULL,
  `longitud` decimal(9,6) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_ubicacion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* Tabla `unidades_serie` */
CREATE TABLE `unidades_serie` (
  `id_unidad_serie` int(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_lote` int(20) UNSIGNED NOT NULL,
  `codigo_serie` varchar(64) NOT NULL,
  PRIMARY KEY (`id_unidad_serie`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* Tabla `usuarios` */
CREATE TABLE `usuarios` (
  `id_usuario` int(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_empresa` int(20) UNSIGNED NOT NULL,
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
  `creado_en` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `compras` (
  `id_compra` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_empresa` bigint(20) UNSIGNED NOT NULL,
  `fecha_compra` datetime NOT NULL,
  `proveedor` varchar(200) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `estado` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_compra`),
  KEY `id_empresa` (`id_empresa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `detalle` (
  `id_detalle` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_compra` bigint(20) UNSIGNED NOT NULL,
  `id_producto` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `sub_total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_detalle`),
  KEY `id_compra` (`id_compra`),
  KEY `id_producto` (`id_producto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

