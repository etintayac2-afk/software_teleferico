-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-10-2025 a las 19:49:23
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
-- Base de datos: `bdteleferico`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alerta_evento`
--

CREATE TABLE `alerta_evento` (
  `alerta_id` int(11) NOT NULL,
  `tipo` enum('Mantenimiento','Bloqueo','Marcha','Falla','Otro') NOT NULL,
  `estacion_id` int(11) DEFAULT NULL,
  `linea_id` int(11) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `severidad` enum('Baja','Media','Alta','Crítica') DEFAULT 'Media',
  `fecha_inicio` datetime DEFAULT NULL,
  `fecha_fin` datetime DEFAULT NULL,
  `notificar_24h` tinyint(1) DEFAULT 0,
  `notificar_1h` tinyint(1) DEFAULT 0,
  `creado_por` int(11) DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alternativa_estacion`
--

CREATE TABLE `alternativa_estacion` (
  `id` int(11) NOT NULL,
  `origen_id` int(11) NOT NULL,
  `alternativa_id` int(11) NOT NULL,
  `distancia_m` decimal(8,2) DEFAULT NULL,
  `tiempo_estimado_min` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cola_config`
--

CREATE TABLE `cola_config` (
  `estacion_id` int(11) NOT NULL,
  `tipo_modelo` enum('M/M/1','M/M/s') DEFAULT 'M/M/1',
  `ventanillas` int(11) DEFAULT 1,
  `mu` decimal(10,5) NOT NULL,
  `ventana_seg` int(11) DEFAULT 300,
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cola_config`
--

INSERT INTO `cola_config` (`estacion_id`, `tipo_modelo`, `ventanillas`, `mu`, `ventana_seg`, `actualizado_en`) VALUES
(1, 'M/M/1', 1, 2.40000, 300, '2025-10-21 16:43:06'),
(2, 'M/M/s', 2, 2.00000, 300, '2025-10-21 16:43:06'),
(3, 'M/M/1', 1, 1.80000, 300, '2025-10-21 16:43:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cola_estado`
--

CREATE TABLE `cola_estado` (
  `estacion_id` int(11) NOT NULL,
  `lambda` decimal(10,5) DEFAULT NULL,
  `mu` decimal(10,5) DEFAULT NULL,
  `ventanillas` int(11) DEFAULT NULL,
  `wait_est_min` decimal(6,2) DEFAULT NULL,
  `ocupacion_pct` decimal(5,2) DEFAULT NULL,
  `pronostico_30_min` decimal(6,2) DEFAULT NULL,
  `pronostico_60_min` decimal(6,2) DEFAULT NULL,
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cola_medicion`
--

CREATE TABLE `cola_medicion` (
  `medicion_id` bigint(20) NOT NULL,
  `estacion_id` int(11) NOT NULL,
  `ts_inicio` datetime NOT NULL,
  `ts_fin` datetime NOT NULL,
  `llegadas` int(11) NOT NULL,
  `atendidos` int(11) NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estacion`
--

CREATE TABLE `estacion` (
  `estacion_id` int(11) NOT NULL,
  `linea_id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `latitud` decimal(10,7) DEFAULT NULL,
  `longitud` decimal(10,7) DEFAULT NULL,
  `altitud_m` decimal(8,2) DEFAULT NULL,
  `capacidad_max` int(11) DEFAULT 1000,
  `estado` enum('Operativa','Mantenimiento','Bloqueada','Parada') DEFAULT 'Operativa',
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estacion`
--

INSERT INTO `estacion` (`estacion_id`, `linea_id`, `nombre`, `latitud`, `longitud`, `altitud_m`, `capacidad_max`, `estado`, `actualizado_en`) VALUES
(1, 1, 'Estación Central', -17.3895000, -66.1568000, NULL, 1200, 'Operativa', '2025-10-21 16:43:06'),
(2, 1, 'Estación Cementerio', -17.3850000, -66.1500000, NULL, 1000, 'Operativa', '2025-10-21 20:45:08'),
(3, 2, 'Estación Mirador', -17.4000000, -66.1600000, NULL, 1100, 'Operativa', '2025-10-21 20:45:34'),
(4, 2, 'Estacion Cotahuma', -17.3850000, -66.1500000, NULL, 1000, 'Operativa', '2025-10-21 20:47:11'),
(5, 2, 'Estacion Sopocachi', NULL, NULL, NULL, 1000, 'Operativa', '2025-10-21 20:47:11'),
(6, 2, 'Estacion del Libertador', NULL, NULL, NULL, 1000, 'Operativa', '2025-10-21 20:48:56'),
(7, 3, 'Estacion 6 de Marzo', NULL, NULL, NULL, 1000, 'Operativa', '2025-10-21 20:48:56'),
(8, 3, 'Estacion Faro Murillo', -17.3850000, -66.1500000, NULL, 1000, 'Operativa', '2025-10-21 20:52:05'),
(9, 3, 'Estacion El Prado', NULL, NULL, NULL, 1000, 'Operativa', '2025-10-21 20:52:05'),
(10, 1, 'Estacion 16 de julio', NULL, NULL, NULL, 1000, 'Operativa', '2025-10-21 20:53:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `linea`
--

CREATE TABLE `linea` (
  `linea_id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `color` varchar(20) DEFAULT NULL,
  `estado` enum('Normal','Servicio reducido','Parada') DEFAULT 'Normal',
  `motivo_estado` varchar(255) DEFAULT NULL,
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `linea`
--

INSERT INTO `linea` (`linea_id`, `nombre`, `color`, `estado`, `motivo_estado`, `actualizado_en`) VALUES
(1, 'Línea Roja', 'Rojo', 'Normal', NULL, '2025-10-21 16:43:06'),
(2, 'Línea Amarilla', 'Amarillo', 'Normal', NULL, '2025-10-21 16:43:06'),
(3, 'Línea Morada', 'Morada', 'Normal', NULL, '2025-10-21 20:41:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificacion`
--

CREATE TABLE `notificacion` (
  `notificacion_id` bigint(20) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `tipo` enum('Mantenimiento','Bloqueo','ETA','Ocupacion','Sugerencia','Otro') DEFAULT NULL,
  `mensaje` text DEFAULT NULL,
  `enviada_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `leida` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ocupacion_tiempo_real`
--

CREATE TABLE `ocupacion_tiempo_real` (
  `id` bigint(20) NOT NULL,
  `estacion_id` int(11) NOT NULL,
  `personas_actuales` int(11) NOT NULL,
  `capacidad` int(11) NOT NULL,
  `porcentaje` decimal(5,2) GENERATED ALWAYS AS (`personas_actuales` / `capacidad` * 100) STORED,
  `ts` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `regla_negocio`
--

CREATE TABLE `regla_negocio` (
  `regla_id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `condicion` varchar(255) NOT NULL,
  `accion` varchar(255) NOT NULL,
  `prioridad` int(11) DEFAULT 1,
  `activo` tinyint(1) DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `regla_negocio`
--

INSERT INTO `regla_negocio` (`regla_id`, `nombre`, `condicion`, `accion`, `prioridad`, `activo`, `creado_en`) VALUES
(1, 'Esperar', 'ETA <= 5 AND estado <= \"Normal\"', 'Conviene esperar', 1, 1, '2025-10-21 16:43:06'),
(2, 'Cambiar', 'ETA > 10 OR estado = \"Crítica\"', 'Conviene cambiar', 1, 1, '2025-10-21 16:43:06'),
(3, 'Alternativa', 'estado >= \"Alta\"', 'Mostrar estaciones alternativas', 1, 1, '2025-10-21 16:43:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reporte_incidente`
--

CREATE TABLE `reporte_incidente` (
  `reporte_id` bigint(20) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `estacion_id` int(11) DEFAULT NULL,
  `categoria` enum('Bloqueo','Mantenimiento','Falla técnica','Emergencia','Otro') NOT NULL,
  `descripcion` text DEFAULT NULL,
  `foto_url` varchar(255) DEFAULT NULL,
  `latitud` decimal(10,7) DEFAULT NULL,
  `longitud` decimal(10,7) DEFAULT NULL,
  `estado` enum('Pendiente','En revisión','Resuelto') DEFAULT 'Pendiente',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reporte_incidente`
--

INSERT INTO `reporte_incidente` (`reporte_id`, `usuario_id`, `estacion_id`, `categoria`, `descripcion`, `foto_url`, `latitud`, `longitud`, `estado`, `creado_en`) VALUES
(1, 3, NULL, 'Otro', 'estan bloqueando el prado (Verdadero)', '', NULL, NULL, 'Pendiente', '2025-10-21 19:54:34'),
(2, 1, NULL, 'Mantenimiento', 'mantenimiento linea morada del 10 de junio al 24 de junio', '', NULL, NULL, 'Pendiente', '2025-10-21 20:02:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `suscripcion_alerta`
--

CREATE TABLE `suscripcion_alerta` (
  `usuario_id` int(11) NOT NULL,
  `linea_id` int(11) NOT NULL,
  `estacion_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `usuario_id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `rol` enum('Usuario','Operador','Administrador') DEFAULT 'Usuario',
  `preferencias` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`preferencias`)),
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `password_hash` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`usuario_id`, `nombre`, `email`, `rol`, `preferencias`, `creado_en`, `password_hash`) VALUES
(1, 'admin', NULL, 'Administrador', NULL, '2025-10-21 19:16:00', '$2y$10$A8qGVed/in4epmqoQ3iTy.YX4O.VPelaMIcaN3KB6ipqhHaY5NMnG'),
(3, 'Joel', 'joel.cruzch2016@gmail.com', 'Usuario', NULL, '2025-10-21 19:46:22', '$2y$10$gx9Qi7zyltusKHdBzPy79uTzwr/E.4FsLXCvuhmDv122dj9DXxj/e');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alerta_evento`
--
ALTER TABLE `alerta_evento`
  ADD PRIMARY KEY (`alerta_id`),
  ADD KEY `linea_id` (`linea_id`),
  ADD KEY `estacion_id` (`estacion_id`),
  ADD KEY `creado_por` (`creado_por`);

--
-- Indices de la tabla `alternativa_estacion`
--
ALTER TABLE `alternativa_estacion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `origen_id` (`origen_id`),
  ADD KEY `alternativa_id` (`alternativa_id`);

--
-- Indices de la tabla `cola_config`
--
ALTER TABLE `cola_config`
  ADD PRIMARY KEY (`estacion_id`);

--
-- Indices de la tabla `cola_estado`
--
ALTER TABLE `cola_estado`
  ADD PRIMARY KEY (`estacion_id`);

--
-- Indices de la tabla `cola_medicion`
--
ALTER TABLE `cola_medicion`
  ADD PRIMARY KEY (`medicion_id`),
  ADD KEY `estacion_id` (`estacion_id`);

--
-- Indices de la tabla `estacion`
--
ALTER TABLE `estacion`
  ADD PRIMARY KEY (`estacion_id`),
  ADD KEY `linea_id` (`linea_id`);

--
-- Indices de la tabla `linea`
--
ALTER TABLE `linea`
  ADD PRIMARY KEY (`linea_id`);

--
-- Indices de la tabla `notificacion`
--
ALTER TABLE `notificacion`
  ADD PRIMARY KEY (`notificacion_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `ocupacion_tiempo_real`
--
ALTER TABLE `ocupacion_tiempo_real`
  ADD PRIMARY KEY (`id`),
  ADD KEY `estacion_id` (`estacion_id`);

--
-- Indices de la tabla `regla_negocio`
--
ALTER TABLE `regla_negocio`
  ADD PRIMARY KEY (`regla_id`);

--
-- Indices de la tabla `reporte_incidente`
--
ALTER TABLE `reporte_incidente`
  ADD PRIMARY KEY (`reporte_id`),
  ADD KEY `estacion_id` (`estacion_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `suscripcion_alerta`
--
ALTER TABLE `suscripcion_alerta`
  ADD PRIMARY KEY (`usuario_id`,`linea_id`,`estacion_id`),
  ADD KEY `linea_id` (`linea_id`),
  ADD KEY `estacion_id` (`estacion_id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`usuario_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alerta_evento`
--
ALTER TABLE `alerta_evento`
  MODIFY `alerta_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `alternativa_estacion`
--
ALTER TABLE `alternativa_estacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cola_medicion`
--
ALTER TABLE `cola_medicion`
  MODIFY `medicion_id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estacion`
--
ALTER TABLE `estacion`
  MODIFY `estacion_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `linea`
--
ALTER TABLE `linea`
  MODIFY `linea_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `notificacion`
--
ALTER TABLE `notificacion`
  MODIFY `notificacion_id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ocupacion_tiempo_real`
--
ALTER TABLE `ocupacion_tiempo_real`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `regla_negocio`
--
ALTER TABLE `regla_negocio`
  MODIFY `regla_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `reporte_incidente`
--
ALTER TABLE `reporte_incidente`
  MODIFY `reporte_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `usuario_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alerta_evento`
--
ALTER TABLE `alerta_evento`
  ADD CONSTRAINT `alerta_evento_ibfk_1` FOREIGN KEY (`linea_id`) REFERENCES `linea` (`linea_id`),
  ADD CONSTRAINT `alerta_evento_ibfk_2` FOREIGN KEY (`estacion_id`) REFERENCES `estacion` (`estacion_id`),
  ADD CONSTRAINT `alerta_evento_ibfk_3` FOREIGN KEY (`creado_por`) REFERENCES `usuario` (`usuario_id`);

--
-- Filtros para la tabla `alternativa_estacion`
--
ALTER TABLE `alternativa_estacion`
  ADD CONSTRAINT `alternativa_estacion_ibfk_1` FOREIGN KEY (`origen_id`) REFERENCES `estacion` (`estacion_id`),
  ADD CONSTRAINT `alternativa_estacion_ibfk_2` FOREIGN KEY (`alternativa_id`) REFERENCES `estacion` (`estacion_id`);

--
-- Filtros para la tabla `cola_config`
--
ALTER TABLE `cola_config`
  ADD CONSTRAINT `cola_config_ibfk_1` FOREIGN KEY (`estacion_id`) REFERENCES `estacion` (`estacion_id`);

--
-- Filtros para la tabla `cola_estado`
--
ALTER TABLE `cola_estado`
  ADD CONSTRAINT `cola_estado_ibfk_1` FOREIGN KEY (`estacion_id`) REFERENCES `estacion` (`estacion_id`);

--
-- Filtros para la tabla `cola_medicion`
--
ALTER TABLE `cola_medicion`
  ADD CONSTRAINT `cola_medicion_ibfk_1` FOREIGN KEY (`estacion_id`) REFERENCES `estacion` (`estacion_id`);

--
-- Filtros para la tabla `estacion`
--
ALTER TABLE `estacion`
  ADD CONSTRAINT `estacion_ibfk_1` FOREIGN KEY (`linea_id`) REFERENCES `linea` (`linea_id`);

--
-- Filtros para la tabla `notificacion`
--
ALTER TABLE `notificacion`
  ADD CONSTRAINT `notificacion_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`);

--
-- Filtros para la tabla `ocupacion_tiempo_real`
--
ALTER TABLE `ocupacion_tiempo_real`
  ADD CONSTRAINT `ocupacion_tiempo_real_ibfk_1` FOREIGN KEY (`estacion_id`) REFERENCES `estacion` (`estacion_id`);

--
-- Filtros para la tabla `reporte_incidente`
--
ALTER TABLE `reporte_incidente`
  ADD CONSTRAINT `reporte_incidente_ibfk_1` FOREIGN KEY (`estacion_id`) REFERENCES `estacion` (`estacion_id`),
  ADD CONSTRAINT `reporte_incidente_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`);

--
-- Filtros para la tabla `suscripcion_alerta`
--
ALTER TABLE `suscripcion_alerta`
  ADD CONSTRAINT `suscripcion_alerta_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`),
  ADD CONSTRAINT `suscripcion_alerta_ibfk_2` FOREIGN KEY (`linea_id`) REFERENCES `linea` (`linea_id`),
  ADD CONSTRAINT `suscripcion_alerta_ibfk_3` FOREIGN KEY (`estacion_id`) REFERENCES `estacion` (`estacion_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
