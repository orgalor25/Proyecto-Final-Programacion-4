-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-12-2026 a las 07:23:43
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
-- Base de datos: `zoologico`
--
CREATE DATABASE IF NOT EXISTS `zoologico` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `zoologico`;

DELIMITER $$
--
-- Procedimientos
--
DROP PROCEDURE IF EXISTS `sp_actualizar_perfil`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_actualizar_perfil` (IN `p_usuario` VARCHAR(30), IN `p_nombre` VARCHAR(50), IN `p_apellido` VARCHAR(50), IN `p_email` VARCHAR(100), IN `p_telefono` VARCHAR(20))   BEGIN
  UPDATE usuarios SET nombre = p_nombre, apellido = p_apellido,
         email = p_email, telefono = p_telefono
  WHERE usuario = p_usuario;
END$$

DROP PROCEDURE IF EXISTS `sp_cambiar_password`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_cambiar_password` (IN `p_usuario` VARCHAR(30), IN `p_password` VARCHAR(255))   BEGIN
  UPDATE usuarios SET password = p_password WHERE usuario = p_usuario;
END$$

DROP PROCEDURE IF EXISTS `sp_eliminar_alimentacion`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_eliminar_alimentacion` (IN `p_id` INT)   BEGIN
  DELETE FROM alimentacion WHERE id_alimentacion = p_id;
END$$

DROP PROCEDURE IF EXISTS `sp_eliminar_animal`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_eliminar_animal` (IN `p_id` INT)   BEGIN
  DELETE FROM animales WHERE id_animal = p_id;
END$$

DROP PROCEDURE IF EXISTS `sp_eliminar_cuidador`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_eliminar_cuidador` (IN `p_id` INT)   BEGIN
  DELETE FROM cuidadores WHERE id_cuidador = p_id;
END$$

DROP PROCEDURE IF EXISTS `sp_eliminar_habitat`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_eliminar_habitat` (IN `p_id` INT)   BEGIN
  DELETE FROM habitats WHERE id_habitat = p_id;
END$$

DROP PROCEDURE IF EXISTS `sp_eliminar_usuario`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_eliminar_usuario` (IN `p_usuario` VARCHAR(30))   BEGIN
  DELETE FROM usuarios WHERE usuario = p_usuario AND rol <> 'admin';
END$$

DROP PROCEDURE IF EXISTS `sp_estadisticas`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_estadisticas` ()   BEGIN
  SELECT
    (SELECT COUNT(*) FROM animales)   AS animales,
    (SELECT COUNT(*) FROM habitats)   AS habitats,
    (SELECT COUNT(*) FROM cuidadores) AS cuidadores,
    (SELECT COUNT(*) FROM animales WHERE estado_salud <> 'sano') AS en_cuidado,
    (SELECT IFNULL(SUM(cantidad_kg),0) FROM alimentacion) AS kg_diarios;
END$$

DROP PROCEDURE IF EXISTS `sp_guardar_alimentacion`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_guardar_alimentacion` (IN `p_id` INT, IN `p_animal` INT, IN `p_alimento` VARCHAR(80), IN `p_cantidad` DECIMAL(6,2), IN `p_hora` TIME)   BEGIN
  IF p_id = 0 THEN
    INSERT INTO alimentacion (id_animal, alimento, cantidad_kg, hora)
    VALUES (p_animal, p_alimento, p_cantidad, p_hora);
  ELSE
    UPDATE alimentacion SET id_animal = p_animal, alimento = p_alimento,
           cantidad_kg = p_cantidad, hora = p_hora
    WHERE id_alimentacion = p_id;
  END IF;
END$$

DROP PROCEDURE IF EXISTS `sp_guardar_animal`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_guardar_animal` (IN `p_id` INT, IN `p_nombre` VARCHAR(50), IN `p_especie` VARCHAR(80), IN `p_sexo` CHAR(1), IN `p_fecha` DATE, IN `p_estado` VARCHAR(20), IN `p_habitat` INT, IN `p_cuidador` INT)   BEGIN
  IF p_id = 0 THEN
    INSERT INTO animales (nombre, especie, sexo, fecha_nacimiento, estado_salud, id_habitat, id_cuidador)
    VALUES (p_nombre, p_especie, p_sexo, p_fecha, p_estado, NULLIF(p_habitat,0), NULLIF(p_cuidador,0));
  ELSE
    UPDATE animales SET nombre = p_nombre, especie = p_especie, sexo = p_sexo,
           fecha_nacimiento = p_fecha, estado_salud = p_estado,
           id_habitat = NULLIF(p_habitat,0), id_cuidador = NULLIF(p_cuidador,0)
    WHERE id_animal = p_id;
  END IF;
END$$

DROP PROCEDURE IF EXISTS `sp_guardar_cuidador`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_guardar_cuidador` (IN `p_id` INT, IN `p_nombre` VARCHAR(50), IN `p_apellido` VARCHAR(50), IN `p_especialidad` VARCHAR(80), IN `p_telefono` VARCHAR(20), IN `p_turno` VARCHAR(10))   BEGIN
  IF p_id = 0 THEN
    INSERT INTO cuidadores (nombre, apellido, especialidad, telefono, turno)
    VALUES (p_nombre, p_apellido, p_especialidad, p_telefono, p_turno);
  ELSE
    UPDATE cuidadores SET nombre = p_nombre, apellido = p_apellido,
           especialidad = p_especialidad, telefono = p_telefono, turno = p_turno
    WHERE id_cuidador = p_id;
  END IF;
END$$

DROP PROCEDURE IF EXISTS `sp_guardar_habitat`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_guardar_habitat` (IN `p_id` INT, IN `p_nombre` VARCHAR(60), IN `p_tipo` VARCHAR(20), IN `p_capacidad` INT, IN `p_descripcion` VARCHAR(255))   BEGIN
  IF p_id = 0 THEN
    INSERT INTO habitats (nombre, tipo, capacidad, descripcion)
    VALUES (p_nombre, p_tipo, p_capacidad, p_descripcion);
  ELSE
    UPDATE habitats SET nombre = p_nombre, tipo = p_tipo,
           capacidad = p_capacidad, descripcion = p_descripcion
    WHERE id_habitat = p_id;
  END IF;
END$$

DROP PROCEDURE IF EXISTS `sp_listar_alimentacion`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_listar_alimentacion` ()   BEGIN
  SELECT al.*, a.nombre AS animal, a.especie
  FROM alimentacion al JOIN animales a ON a.id_animal = al.id_animal
  ORDER BY al.hora, a.nombre;
END$$

DROP PROCEDURE IF EXISTS `sp_listar_animales`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_listar_animales` ()   BEGIN
  SELECT a.*, h.nombre AS habitat, CONCAT(c.nombre,' ',c.apellido) AS cuidador
  FROM animales a
  LEFT JOIN habitats h   ON h.id_habitat  = a.id_habitat
  LEFT JOIN cuidadores c ON c.id_cuidador = a.id_cuidador
  ORDER BY a.nombre;
END$$

DROP PROCEDURE IF EXISTS `sp_listar_cuidadores`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_listar_cuidadores` ()   BEGIN
  SELECT c.*, COUNT(a.id_animal) AS animales_a_cargo
  FROM cuidadores c LEFT JOIN animales a ON a.id_cuidador = c.id_cuidador
  GROUP BY c.id_cuidador ORDER BY c.nombre;
END$$

DROP PROCEDURE IF EXISTS `sp_listar_habitats`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_listar_habitats` ()   BEGIN
  SELECT h.*, COUNT(a.id_animal) AS ocupacion
  FROM habitats h LEFT JOIN animales a ON a.id_habitat = h.id_habitat
  GROUP BY h.id_habitat ORDER BY h.nombre;
END$$

DROP PROCEDURE IF EXISTS `sp_listar_usuarios`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_listar_usuarios` ()   BEGIN
  SELECT usuario, nombre, apellido, email, telefono, rol, fecha_registro
  FROM usuarios ORDER BY rol, usuario;
END$$

DROP PROCEDURE IF EXISTS `sp_obtener_usuario`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_obtener_usuario` (IN `p_usuario` VARCHAR(30))   BEGIN
  SELECT * FROM usuarios WHERE usuario = p_usuario;
END$$

DROP PROCEDURE IF EXISTS `sp_registrar_usuario`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_registrar_usuario` (IN `p_usuario` VARCHAR(30), IN `p_nombre` VARCHAR(50), IN `p_apellido` VARCHAR(50), IN `p_email` VARCHAR(100), IN `p_telefono` VARCHAR(20), IN `p_password` VARCHAR(255))   BEGIN
  INSERT INTO usuarios (usuario, nombre, apellido, email, telefono, password, rol)
  VALUES (p_usuario, p_nombre, p_apellido, p_email, p_telefono, p_password, 'usuario');
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alimentacion`
--

DROP TABLE IF EXISTS `alimentacion`;
CREATE TABLE `alimentacion` (
  `id_alimentacion` int(11) NOT NULL,
  `id_animal` int(11) NOT NULL,
  `alimento` varchar(80) NOT NULL,
  `cantidad_kg` decimal(6,2) NOT NULL,
  `hora` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alimentacion`
--

INSERT INTO `alimentacion` (`id_alimentacion`, `id_animal`, `alimento`, `cantidad_kg`, `hora`) VALUES
(1, 1, 'Carne de res', 7.00, '09:00:00'),
(2, 2, 'Carne de res', 5.50, '09:00:00'),
(3, 3, 'Heno y pasto', 9.00, '08:00:00'),
(4, 4, 'Frutas variadas', 0.80, '10:30:00'),
(5, 5, 'Carne de pollo', 4.00, '16:00:00'),
(6, 6, 'Pescado (arenque)', 8.00, '11:00:00'),
(7, 7, 'Pescado pequeño', 1.50, '12:00:00'),
(8, 8, 'Heno y granos', 12.00, '07:30:00'),
(9, 9, 'Hojas y vegetales', 0.30, '14:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `animales`
--

DROP TABLE IF EXISTS `animales`;
CREATE TABLE `animales` (
  `id_animal` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `especie` varchar(80) NOT NULL,
  `sexo` enum('M','H') NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `estado_salud` enum('sano','observacion','tratamiento') NOT NULL DEFAULT 'sano',
  `id_habitat` int(11) DEFAULT NULL,
  `id_cuidador` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `animales`
--

INSERT INTO `animales` (`id_animal`, `nombre`, `especie`, `sexo`, `fecha_nacimiento`, `estado_salud`, `id_habitat`, `id_cuidador`) VALUES
(1, 'Simba', 'León africano', 'M', '2018-05-14', 'sano', 2, 1),
(2, 'Nala', 'León africano', 'H', '2019-03-22', 'sano', 2, 1),
(3, 'Rayas', 'Cebra', 'H', '2020-07-01', 'observacion', 2, 2),
(4, 'Kiko', 'Mono capuchino', 'M', '2021-01-10', 'sano', 1, 2),
(5, 'Jade', 'Jaguar', 'H', '2017-11-30', 'tratamiento', 1, 1),
(6, 'Flipper', 'Delfín nariz de botella', 'M', '2015-08-19', 'sano', 3, 3),
(7, 'Pingo', 'Pingüino emperador', 'M', '2022-02-05', 'sano', 5, 3),
(8, 'Duna', 'Camello', 'H', '2016-06-12', 'sano', 4, 2),
(9, 'Rex', 'Iguana verde', 'M', '2021-09-09', 'observacion', 1, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuidadores`
--

DROP TABLE IF EXISTS `cuidadores`;
CREATE TABLE `cuidadores` (
  `id_cuidador` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `especialidad` varchar(80) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `turno` enum('manana','tarde','noche') NOT NULL DEFAULT 'manana'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cuidadores`
--

INSERT INTO `cuidadores` (`id_cuidador`, `nombre`, `apellido`, `especialidad`, `telefono`, `turno`) VALUES
(1, 'María', 'González', 'Grandes felinos', '6123-4567', 'manana'),
(2, 'Carlos', 'Rodríguez', 'Mamíferos herbívoros', '6234-5678', 'tarde'),
(3, 'Ana', 'Martínez', 'Fauna marina', '6345-6789', 'manana'),
(4, 'Luis', 'Pérez', 'Reptiles', '6456-7890', 'noche');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `habitats`
--

DROP TABLE IF EXISTS `habitats`;
CREATE TABLE `habitats` (
  `id_habitat` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `tipo` enum('selva','sabana','acuatico','desierto','polar','montana') NOT NULL,
  `capacidad` int(11) NOT NULL DEFAULT 1,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `habitats`
--

INSERT INTO `habitats` (`id_habitat`, `nombre`, `tipo`, `capacidad`, `descripcion`) VALUES
(1, 'Selva Tropical', 'selva', 12, 'Vegetación densa, alta humedad y cascada artificial.'),
(2, 'Sabana Africana', 'sabana', 20, 'Llanura abierta con pastizales y árboles de acacia.'),
(3, 'Acuario Marino', 'acuatico', 30, 'Piscinas de agua salada con control de temperatura.'),
(4, 'Zona Desértica', 'desierto', 8, 'Arena, rocas y temperaturas elevadas durante el día.'),
(5, 'Refugio Polar', 'polar', 10, 'Recinto climatizado bajo cero con agua helada.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `usuario` varchar(30) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','usuario') NOT NULL DEFAULT 'usuario',
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`usuario`, `nombre`, `apellido`, `email`, `telefono`, `password`, `rol`, `fecha_registro`) VALUES
('admin', 'Administrador', 'del Sistema', 'admin@zoologico.com', '6000-0000', '$2y$10$W9gzBEOdVkvJ.ODZd4WYTOgYQ5ZA3UhbaIJO16pNcjt1QTr1WpYT2', 'admin', '2026-12-11 22:55:18'),
('lulu34', 'Lulu', 'Smith', 'lulu3434@gmail.com', '333-333', '$2y$10$PjcwCBRXFqWtFXfVcuA5AufK8zIIyDWqE/dANpJvyzHJI6osSG.mG', 'usuario', '2026-12-12 00:05:30');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alimentacion`
--
ALTER TABLE `alimentacion`
  ADD PRIMARY KEY (`id_alimentacion`),
  ADD KEY `fk_alim_animal` (`id_animal`);

--
-- Indices de la tabla `animales`
--
ALTER TABLE `animales`
  ADD PRIMARY KEY (`id_animal`),
  ADD KEY `fk_animal_habitat` (`id_habitat`),
  ADD KEY `fk_animal_cuidador` (`id_cuidador`);

--
-- Indices de la tabla `cuidadores`
--
ALTER TABLE `cuidadores`
  ADD PRIMARY KEY (`id_cuidador`);

--
-- Indices de la tabla `habitats`
--
ALTER TABLE `habitats`
  ADD PRIMARY KEY (`id_habitat`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alimentacion`
--
ALTER TABLE `alimentacion`
  MODIFY `id_alimentacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `animales`
--
ALTER TABLE `animales`
  MODIFY `id_animal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `cuidadores`
--
ALTER TABLE `cuidadores`
  MODIFY `id_cuidador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `habitats`
--
ALTER TABLE `habitats`
  MODIFY `id_habitat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alimentacion`
--
ALTER TABLE `alimentacion`
  ADD CONSTRAINT `fk_alim_animal` FOREIGN KEY (`id_animal`) REFERENCES `animales` (`id_animal`) ON DELETE CASCADE;

--
-- Filtros para la tabla `animales`
--
ALTER TABLE `animales`
  ADD CONSTRAINT `fk_animal_cuidador` FOREIGN KEY (`id_cuidador`) REFERENCES `cuidadores` (`id_cuidador`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_animal_habitat` FOREIGN KEY (`id_habitat`) REFERENCES `habitats` (`id_habitat`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
