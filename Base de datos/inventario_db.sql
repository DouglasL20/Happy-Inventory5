-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2025 at 02:55 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventario_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categoria`
--

CREATE TABLE `categoria` (
  `id` int(11) NOT NULL,
  `nombre_categoria` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categoria`
--

INSERT INTO `categoria` (`id`, `nombre_categoria`) VALUES
(1, 'Escritura'),
(2, 'Papel'),
(3, 'Archivo'),
(4, 'Artistica'),
(5, 'Consumibles');

-- --------------------------------------------------------

--
-- Table structure for table `impresiones_config`
--

CREATE TABLE `impresiones_config` (
  `id` int(11) NOT NULL,
  `precio_por_impresion` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `impresiones_config`
--

INSERT INTO `impresiones_config` (`id`, `precio_por_impresion`) VALUES
(1, 4.00);

-- --------------------------------------------------------

--
-- Table structure for table `impresiones_diarias`
--

CREATE TABLE `impresiones_diarias` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `impresiones` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `impresiones_diarias`
--

INSERT INTO `impresiones_diarias` (`id`, `fecha`, `impresiones`) VALUES
(1, '2025-11-01', 350),
(3, '2025-11-03', 1250),
(4, '2025-11-04', 1550),
(5, '2025-11-05', 1550),
(6, '2025-11-06', 750),
(7, '2025-11-07', 650),
(8, '2025-11-08', 950),
(9, '2025-11-09', 1050),
(10, '2025-11-10', 1150),
(11, '2025-11-11', 350),
(12, '2025-11-12', 850),
(13, '2025-11-13', 1250),
(14, '2025-11-14', 1550),
(15, '2025-11-15', 950),
(16, '2025-11-16', 650),
(17, '2025-11-17', 1050),
(18, '2025-11-18', 1150),
(19, '2025-11-19', 1250),
(20, '2025-11-20', 850),
(21, '2025-12-07', 412),
(24, '2025-12-02', 33),
(57, '2025-10-01', 1250),
(58, '2025-10-02', 1500),
(59, '2025-10-03', 1000),
(60, '2025-10-04', 1250),
(61, '2025-10-05', 1800),
(62, '2025-10-06', 1900),
(63, '2025-10-07', 2000),
(64, '2025-10-08', 2150),
(65, '2025-10-09', 2000),
(66, '2025-10-10', 1600),
(67, '2025-10-11', 2500),
(68, '2025-10-12', 1700),
(69, '2025-10-13', 3000),
(70, '2025-10-14', 2200),
(71, '2025-10-15', 2500),
(72, '2025-10-16', 3500),
(73, '2025-10-17', 2800),
(74, '2025-10-18', 1250),
(75, '2025-10-19', 4000),
(76, '2025-10-20', 3200),
(77, '2025-10-21', 2500),
(78, '2025-10-22', 1850),
(79, '2025-10-23', 2700),
(80, '2025-10-24', 2000),
(81, '2025-10-25', 1950),
(82, '2025-10-26', 2300),
(83, '2025-10-27', 2400),
(84, '2025-10-28', 1750),
(85, '2025-10-29', 2600),
(86, '2025-10-30', 2000),
(87, '2025-10-31', 3100);

-- --------------------------------------------------------

--
-- Table structure for table `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `codigo` varchar(255) DEFAULT NULL,
  `nombre` varchar(60) NOT NULL,
  `categoria` int(11) DEFAULT NULL,
  `precio` int(30) NOT NULL,
  `cantidad` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `productos`
--

INSERT INTO `productos` (`id`, `codigo`, `nombre`, `categoria`, `precio`, `cantidad`) VALUES
(30, '0003', 'lechuga', 1, 1, 4),
(32, '0002', 'cebolla', 1, 1, 11),
(47, 'xxxx', 'sc', 1, 23, 6),
(48, 'rtt', 'grone', 1, 6, 78),
(49, 'e', 'd', 1, 3, 4);

-- --------------------------------------------------------

--
-- Table structure for table `productosvendidos`
--

CREATE TABLE `productosvendidos` (
  `id` int(11) NOT NULL,
  `id_venta` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `nombre_producto` varchar(100) NOT NULL,
  `precio_unitario` float NOT NULL,
  `cantidad_vendida` int(100) NOT NULL,
  `fecha_venta` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `productosvendidos`
--

INSERT INTO `productosvendidos` (`id`, `id_venta`, `id_producto`, `nombre_producto`, `precio_unitario`, `cantidad_vendida`, `fecha_venta`) VALUES
(157, 500, 30, 'Lechuga', 1, 12, '2025-10-01 00:00:00'),
(158, 501, 30, 'Lechuga', 1, 13, '2025-10-02 00:00:00'),
(159, 502, 30, 'Lechuga', 1, 18, '2025-10-03 00:00:00'),
(160, 503, 30, 'Lechuga', 1, 19, '2025-10-04 00:00:00'),
(161, 504, 30, 'Lechuga', 1, 23, '2025-10-05 00:00:00'),
(162, 505, 30, 'Lechuga', 1, 25, '2025-10-06 00:00:00'),
(163, 506, 30, 'Lechuga', 1, 26, '2025-10-07 00:00:00'),
(164, 507, 30, 'Lechuga', 1, 27, '2025-10-08 00:00:00'),
(165, 508, 30, 'Lechuga', 1, 28, '2025-10-09 00:00:00'),
(166, 509, 30, 'Lechuga', 1, 29, '2025-10-10 00:00:00'),
(167, 510, 30, 'Lechuga', 1, 30, '2025-10-11 00:00:00'),
(168, 511, 30, 'Lechuga', 1, 26, '2025-10-12 00:00:00'),
(169, 512, 30, 'Lechuga', 1, 28, '2025-10-13 00:00:00'),
(170, 513, 30, 'Lechuga', 1, 32, '2025-10-14 00:00:00'),
(171, 514, 30, 'Lechuga', 1, 33, '2025-10-15 00:00:00'),
(172, 515, 30, 'Lechuga', 1, 34, '2025-10-16 00:00:00'),
(173, 516, 30, 'Lechuga', 1, 33, '2025-10-17 00:00:00'),
(174, 517, 30, 'Lechuga', 1, 35, '2025-10-18 00:00:00'),
(175, 518, 30, 'Lechuga', 1, 36, '2025-10-19 00:00:00'),
(176, 519, 30, 'Lechuga', 1, 40, '2025-10-20 00:00:00'),
(177, 520, 30, 'Lechuga', 1, 41, '2025-10-21 00:00:00'),
(178, 521, 30, 'Lechuga', 1, 42, '2025-10-22 00:00:00'),
(179, 522, 30, 'Lechuga', 1, 43, '2025-10-23 00:00:00'),
(180, 523, 30, 'Lechuga', 1, 44, '2025-10-24 00:00:00'),
(181, 524, 30, 'Lechuga', 1, 40, '2025-10-25 00:00:00'),
(182, 525, 30, 'Lechuga', 1, 46, '2025-10-26 00:00:00'),
(183, 526, 30, 'Lechuga', 1, 47, '2025-10-27 00:00:00'),
(184, 527, 30, 'Lechuga', 1, 47, '2025-10-28 00:00:00'),
(185, 528, 30, 'Lechuga', 1, 49, '2025-10-29 00:00:00'),
(186, 529, 30, 'Lechuga', 1, 47, '2025-10-30 00:00:00'),
(187, 530, 30, 'Lechuga', 1, 54, '2025-10-31 00:00:00'),
(188, 531, 30, 'lechuga', 1, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) NOT NULL,
  `nombre_rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `nombre_rol`) VALUES
(1, 'Administrador'),
(2, 'Empleado');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `correo` varchar(60) NOT NULL,
  `contraseña` varchar(100) NOT NULL,
  `rol_id` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nombre`, `correo`, `contraseña`, `rol_id`) VALUES
(169, 'admi', 'admin@gmail.com', '$2y$10$sIjy58vxYeLk0ois1XM9b.ISI/VGfk5L0iTJn4qQn.3MUZaU.ERKm', 1),
(174, 'administrador', 'admin2@gmail.com', '$2y$10$6SC85wKLQRqembE.hTVdHOY47jXskZw6LCmOeO1Y9RxoeJMVJ13ai', 1),
(177, 'luis', 'juan3@gmail.com', '$2y$10$2oTGE55KBiFFj7Iz33gvw.4OSywPZ7rW8W/t80EMXxTxqLiy5Vmmy', 2),
(180, 'ne', 'nnn@gmail.com', '$2y$10$mIyvzI9uQjbZnC6dz3f8.OEmvxkTqU7lpUQZkyvabcVhjQGTOtF0G', 2);

-- --------------------------------------------------------

--
-- Table structure for table `uso_computadoras`
--

CREATE TABLE `uso_computadoras` (
  `id` int(10) UNSIGNED NOT NULL,
  `fecha_uso` date NOT NULL COMMENT 'Día en que se registró el uso de las computadoras',
  `horas_uso` decimal(6,2) NOT NULL DEFAULT 0.00 COMMENT 'Total de horas de uso registradas por el usuario en ese día (ej. 1.50)',
  `ingreso_generado` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Dinero total generado por esas horas (horas * precio por hora)',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Fecha y hora de la creación/inserción inicial del registro'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registro diario de horas de uso y ventas de computadoras';

-- --------------------------------------------------------

--
-- Table structure for table `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `total` int(100) NOT NULL,
  `fecha` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ventas`
--

INSERT INTO `ventas` (`id`, `total`, `fecha`) VALUES
(1, 1, '0000-00-00 00:00:00.000000'),
(2, 1, '0000-00-00 00:00:00.000000'),
(3, 4, '0000-00-00 00:00:00.000000'),
(4, 1, '2025-11-28 15:19:19.000000'),
(5, 2, '2025-11-28 15:39:50.000000'),
(6, 1, '2025-11-28 15:40:35.000000'),
(7, 4, '2025-12-05 22:15:56.000000'),
(8, 2, '2025-12-06 17:19:48.000000'),
(9, 1, '2025-12-06 18:39:06.000000'),
(10, 72, '2025-12-06 18:43:57.000000'),
(11, 25, '2025-11-01 10:00:00.000000'),
(12, 12, '2025-11-02 12:00:00.000000'),
(13, 45, '2025-11-03 15:00:00.000000'),
(14, 18, '2025-11-04 09:00:00.000000'),
(15, 50, '2025-11-05 11:00:00.000000'),
(16, 2, '2025-12-06 21:11:31.000000'),
(500, 12, '2025-10-01 00:00:00.000000'),
(501, 17, '2025-10-02 00:00:00.000000'),
(502, 18, '2025-10-03 00:00:00.000000'),
(503, 19, '2025-10-04 00:00:00.000000'),
(504, 23, '2025-10-05 00:00:00.000000'),
(505, 25, '2025-10-06 00:00:00.000000'),
(506, 26, '2025-10-07 00:00:00.000000'),
(507, 27, '2025-10-08 00:00:00.000000'),
(508, 28, '2025-10-09 00:00:00.000000'),
(509, 29, '2025-10-10 00:00:00.000000'),
(510, 30, '2025-10-11 00:00:00.000000'),
(511, 31, '2025-10-12 00:00:00.000000'),
(512, 31, '2025-10-13 00:00:00.000000'),
(513, 32, '2025-10-14 00:00:00.000000'),
(514, 33, '2025-10-15 00:00:00.000000'),
(515, 34, '2025-10-16 00:00:00.000000'),
(516, 34, '2025-10-17 00:00:00.000000'),
(517, 35, '2025-10-18 00:00:00.000000'),
(518, 39, '2025-10-19 00:00:00.000000'),
(519, 40, '2025-10-20 00:00:00.000000'),
(520, 41, '2025-10-21 00:00:00.000000'),
(521, 42, '2025-10-22 00:00:00.000000'),
(522, 43, '2025-10-23 00:00:00.000000'),
(523, 44, '2025-10-24 00:00:00.000000'),
(524, 45, '2025-10-25 00:00:00.000000'),
(525, 46, '2025-10-26 00:00:00.000000'),
(526, 47, '2025-10-27 00:00:00.000000'),
(527, 48, '2025-10-28 00:00:00.000000'),
(528, 50, '2025-10-29 00:00:00.000000'),
(529, 52, '2025-10-30 00:00:00.000000'),
(530, 54, '2025-10-31 00:00:00.000000'),
(531, 4, '2025-12-07 17:31:05.000000');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `impresiones_config`
--
ALTER TABLE `impresiones_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `impresiones_diarias`
--
ALTER TABLE `impresiones_diarias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fecha` (`fecha`);

--
-- Indexes for table `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria` (`categoria`);

--
-- Indexes for table `productosvendidos`
--
ALTER TABLE `productosvendidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pv_venta_final` (`id_venta`),
  ADD KEY `fk_pv_producto_final` (`id_producto`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rol_id` (`rol_id`);

--
-- Indexes for table `uso_computadoras`
--
ALTER TABLE `uso_computadoras`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_fecha_uso` (`fecha_uso`);

--
-- Indexes for table `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categoria`
--
ALTER TABLE `categoria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `impresiones_diarias`
--
ALTER TABLE `impresiones_diarias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `productosvendidos`
--
ALTER TABLE `productosvendidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=189;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=181;

--
-- AUTO_INCREMENT for table `uso_computadoras`
--
ALTER TABLE `uso_computadoras`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=532;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`categoria`) REFERENCES `categoria` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `productosvendidos`
--
ALTER TABLE `productosvendidos`
  ADD CONSTRAINT `fk_pv_producto_final` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`),
  ADD CONSTRAINT `fk_pv_venta_final` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
