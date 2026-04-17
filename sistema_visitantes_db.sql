-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-04-2026 a las 18:26:36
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
-- Base de datos: `sistema_visitantes_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `despacho`
--

CREATE TABLE `despacho` (
  `id_despacho` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `despacho`
--

INSERT INTO `despacho` (`id_despacho`, `nombre`) VALUES
(1, 'Gerencia'),
(2, 'Recursos Humanos'),
(3, 'Sistemas'),
(4, 'Legal'),
(5, 'Fiscalía 1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `persona`
--

CREATE TABLE `persona` (
  `id_persona` int(11) NOT NULL,
  `dni` varchar(15) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `persona`
--

INSERT INTO `persona` (`id_persona`, `dni`, `nombre_completo`) VALUES
(1, '12345678', 'Maria Meza'),
(2, '98765432', 'Gustavo Becker'),
(3, '65432198', 'Javier Silva'),
(4, '98741562', 'Miguel Vallejos'),
(9001, '11111111', 'Ana Martinez Fernandez'),
(9002, '22222222', 'Carlos Ruiz Silva'),
(9003, '33333333', 'Maria Gomez Chavez'),
(9004, '44444444', 'Luis Torres Peña');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(50) DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `rol`) VALUES
(1, 'admin', '1234', 'admin');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `visita`
--

CREATE TABLE `visita` (
  `id_visita` int(11) NOT NULL,
  `id_persona` int(11) NOT NULL,
  `id_despacho` int(11) NOT NULL,
  `persona_visitada` varchar(100) NOT NULL,
  `fecha` date NOT NULL,
  `hora_entrada` time NOT NULL,
  `hora_salida` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `visita`
--

INSERT INTO `visita` (`id_visita`, `id_persona`, `id_despacho`, `persona_visitada`, `fecha`, `hora_entrada`, `hora_salida`) VALUES
(1, 1, 5, 'Juan Perez', '2026-04-17', '01:02:49', '10:55:00'),
(2, 2, 5, 'Juan Perez', '2026-04-17', '01:17:06', '10:55:03'),
(3, 3, 2, 'Claudia Cosme', '2026-04-17', '01:21:12', '10:55:02'),
(4, 1, 5, 'Juan Perez', '2026-04-17', '01:22:10', '10:55:04'),
(5, 1, 5, 'Juan Perez', '2026-04-17', '01:27:31', '10:40:45'),
(6, 4, 3, 'Ing. Carlos Mendoza', '2026-04-17', '10:54:41', '10:55:05'),
(7, 9001, 1, 'Director de Área', '2026-04-01', '08:30:00', '09:45:00'),
(8, 9002, 2, 'Asistente General', '2026-04-05', '10:15:00', '11:30:00'),
(9, 9003, 1, 'Lic. Ana Torres', '2026-04-10', '14:00:00', '15:20:00'),
(10, 9004, 2, 'Dr. Luis Alcantara', '2026-04-15', '09:00:00', '10:30:00'),
(11, 9001, 1, 'Director de Área', '2026-04-16', '11:00:00', '12:15:00'),
(12, 9004, 1, 'Director de Área', '2026-04-17', '08:00:00', '08:45:00'),
(13, 9002, 2, 'Asistente General', '2026-04-17', '08:45:00', '11:07:46'),
(14, 9003, 1, 'Lic. Ana Torres', '2026-04-17', '09:30:00', '11:07:45');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `despacho`
--
ALTER TABLE `despacho`
  ADD PRIMARY KEY (`id_despacho`);

--
-- Indices de la tabla `persona`
--
ALTER TABLE `persona`
  ADD PRIMARY KEY (`id_persona`),
  ADD UNIQUE KEY `dni` (`dni`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `visita`
--
ALTER TABLE `visita`
  ADD PRIMARY KEY (`id_visita`),
  ADD KEY `id_persona` (`id_persona`),
  ADD KEY `id_despacho` (`id_despacho`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `despacho`
--
ALTER TABLE `despacho`
  MODIFY `id_despacho` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `persona`
--
ALTER TABLE `persona`
  MODIFY `id_persona` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9005;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `visita`
--
ALTER TABLE `visita`
  MODIFY `id_visita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `visita`
--
ALTER TABLE `visita`
  ADD CONSTRAINT `visita_ibfk_1` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`),
  ADD CONSTRAINT `visita_ibfk_2` FOREIGN KEY (`id_despacho`) REFERENCES `despacho` (`id_despacho`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
