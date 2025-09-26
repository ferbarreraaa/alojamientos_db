-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-09-2025 a las 08:16:45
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
-- Base de datos: `alojamientos_db`
--
CREATE DATABASE IF NOT EXISTS `alojamientos_db` DEFAULT CHARACTER SET utf8 COLLATE utf8_spanish_ci;
USE `alojamientos_db`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alojamientos`
--

CREATE TABLE `alojamientos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `alojamientos`
--

INSERT INTO `alojamientos` (`id`, `nombre`, `descripcion`, `imagen`, `precio`) VALUES
(1, 'EcoSurf', 'Los Cobanos Linda Vista', 'Captura de pantalla 2025-05-09 204810.png', 299.99),
(2, 'EcoSurf', 'A', 'Captura de pantalla 2025-03-23 231217.png', 299.93),
(3, 'EcoSurf', 'a', '', 12.99);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('usuario','admin','admin_usuario') DEFAULT 'usuario'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`) VALUES
(1, 'Fernando', 'sandofernan95@gmail.com', '$2y$10$LmibPS.zjr50lkmP8dfTOe19dA4GJ6.7fBiNKyathIkieotJKM9ne', 'usuario'),
(2, 'Fer', 'sandofernan1@gmail.com', '$2y$10$LmibPS.zjr50lkmP8dfTOe19dA4GJ6.7fBiNKyathIkieotJKM9ne', 'admin'),
(3, 'test', 'sando43@gmail.com', '$2y$10$LmibPS.zjr50lkmP8dfTOe19dA4GJ6.7fBiNKyathIkieotJKM9ne', 'admin_usuario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_alojamientos`
--

CREATE TABLE `usuario_alojamientos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `alojamiento_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `usuario_alojamientos`
--

INSERT INTO `usuario_alojamientos` (`id`, `usuario_id`, `alojamiento_id`) VALUES
(2, 2, 1),
(3, 2, 2),
(8, 2, 2),
(14, 3, 2),
(15, 3, 2),
(16, 2, 2),
(17, 2, 2),
(18, 1, 2);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alojamientos`
--
ALTER TABLE `alojamientos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `usuario_alojamientos`
--
ALTER TABLE `usuario_alojamientos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `alojamiento_id` (`alojamiento_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alojamientos`
--
ALTER TABLE `alojamientos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuario_alojamientos`
--
ALTER TABLE `usuario_alojamientos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `usuario_alojamientos`
--
ALTER TABLE `usuario_alojamientos`
  ADD CONSTRAINT `usuario_alojamientos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `usuario_alojamientos_ibfk_2` FOREIGN KEY (`alojamiento_id`) REFERENCES `alojamientos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
