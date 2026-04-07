-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-04-2026 a las 02:47:43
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
-- Base de datos: `clase_2`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `nombre`, `apellido`, `telefono`, `correo`, `password`) VALUES
(1, 'laura ', 'silva', '04129938290', 'silvaerian04120412@gmail.com', '$2y$10$eHo/J5SVAcwBXiEULvuGWOi0ZGfF0DkYlizu4FirYLZd9OoPunU6m'),
(2, 'francibel', 'serven', '04124647509', 'nunezerian09@gmail.com', '$2y$10$uk7xH05qD/zwvEjv.trrCOSRV6nHWkhRRwxGHYoMyowqyDj.K4Oz.'),
(5, 'erian', 'silva', '04129938290', 'edens@gmail.com', '$2y$10$cEnmb9..TP4Q3LJlg9kz2eFsyxqxOPXHk0VMEK9Y5gtGVYWD38AxO'),
(6, 'eriann', 'silvas', '04129938291', 'edens1@gmail.com', '$2y$10$fePiAsZN50mciWUt8.1MXurTXpIioXFbHBmCWjDxG8ZmCOLkUS3d.'),
(7, 'eriannn', 'silvas', '04129938299', 'edens2@gmail.com', '$2y$10$mmGfVd4BzOuTq20P/paCSu80l2FrAKCA7rTwJPj7u.RCTX05Nh0nO'),
(8, 'eriannnn', 'silvass', '04129938295', 'edens3@gmail.com', '$2y$10$MoUX11HkDsDT2msNV/kP4u24mJftfwRJBoUjYMIyq2oWZ33fXAumy'),
(10, 'erian', 'silva', '04124056125', 'edensmm@gmail.com', '$2y$10$F0l7kMjqRCrIKqKnvFT5ueiinSGWJRUmuRjSWczk3DUOVBXtvYoxi');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
