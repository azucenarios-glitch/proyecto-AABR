-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-12-2026 a las 04:41:13
-- Versión del servidor: 10.11.16-MariaDB
-- Versión de PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `proyecto-aabr`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `ESTATUS` varchar(4) NOT NULL DEFAULT 'ALTA',
  `ID_ALUMNOS` int(11) NOT NULL,
  `MATRICULA` varchar(15) NOT NULL,
  `NOMBRE` varchar(30) NOT NULL,
  `APELLIDO_PATERNO` varchar(30) NOT NULL,
  `APELLIDO_MATERNO` varchar(30) NOT NULL,
  `CORREO` varchar(50) NOT NULL,
  `TELEFONO` varchar(35) NOT NULL,
  `DOMICILIO` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_bin;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`ESTATUS`, `ID_ALUMNOS`, `MATRICULA`, `NOMBRE`, `APELLIDO_PATERNO`, `APELLIDO_MATERNO`, `CORREO`, `TELEFONO`, `DOMICILIO`) VALUES
('ALTA', 1, '251250033', 'Azucena', 'Hernández', 'rios', 'azulzcn@gmail.com', '5566638548', 'rosales');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignatura`
--

CREATE TABLE `asignatura` (
  `ID_ASIGNATURA` int(11) NOT NULL,
  `ID_MATERIAS` int(11) NOT NULL,
  `ID_ALUMNOS` int(11) NOT NULL,
  `ID_PROFESORES` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_bin;

--
-- Volcado de datos para la tabla `asignatura`
--

INSERT INTO `asignatura` (`ID_ASIGNATURA`, `ID_MATERIAS`, `ID_ALUMNOS`, `ID_PROFESORES`) VALUES
(1, 1, 1, 3),
(2, 3, 1, 1),
(3, 3, 1, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calificaciones`
--

CREATE TABLE `calificaciones` (
  `ID_CALIFICACION` int(11) NOT NULL,
  `ID_ALUMNOS` int(11) NOT NULL,
  `ID_MATERIAS` int(11) NOT NULL,
  `CALIFICACION` decimal(4,0) NOT NULL,
  `ID_UNIDAD` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_bin;

--
-- Volcado de datos para la tabla `calificaciones`
--

INSERT INTO `calificaciones` (`ID_CALIFICACION`, `ID_ALUMNOS`, `ID_MATERIAS`, `CALIFICACION`, `ID_UNIDAD`) VALUES
(1, 1, 1, 10, 1),
(2, 1, 3, 7, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupos`
--

CREATE TABLE `grupos` (
  `ID_GRUPOS` int(11) NOT NULL,
  `NOMBRE_GRUPO` varchar(20) NOT NULL,
  `TURNO` varchar(20) NOT NULL,
  `SEMESTRE` varchar(15) NOT NULL,
  `ESTATUS` varchar(4) NOT NULL DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_bin;

--
-- Volcado de datos para la tabla `grupos`
--

INSERT INTO `grupos` (`ID_GRUPOS`, `NOMBRE_GRUPO`, `TURNO`, `SEMESTRE`, `ESTATUS`) VALUES
(1, '4T1', 'Vespertino', '4', 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupo_alumnos`
--

CREATE TABLE `grupo_alumnos` (
  `ID_GRUPOS` int(11) NOT NULL,
  `ID_ALUMNOS` int(11) NOT NULL,
  `ESTATUS` varchar(4) NOT NULL DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_bin;

--
-- Volcado de datos para la tabla `grupo_alumnos`
--

INSERT INTO `grupo_alumnos` (`ID_GRUPOS`, `ID_ALUMNOS`, `ESTATUS`) VALUES
(1, 1, 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materias`
--

CREATE TABLE `materias` (
  `ID_MATERIAS` int(11) NOT NULL,
  `CLAVE_MATERIA` varchar(20) NOT NULL,
  `NOMBRE_MATERIA` varchar(30) NOT NULL,
  `CREDITOS` varchar(10) NOT NULL,
  `ESTATUS` varchar(4) NOT NULL DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_bin;

--
-- Volcado de datos para la tabla `materias`
--

INSERT INTO `materias` (`ID_MATERIAS`, `CLAVE_MATERIA`, `NOMBRE_MATERIA`, `CREDITOS`, `ESTATUS`) VALUES
(1, 'M1235', 'matemáticas', '1', 'ALTA'),
(2, 'M1235', 'matemáticas', '1', 'BAJA'),
(3, 'M1234', 'Español', '1', 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesores`
--

CREATE TABLE `profesores` (
  `ID_PROFESORES` int(11) NOT NULL,
  `CLAVE` varchar(20) NOT NULL,
  `NOMBRE` varchar(40) NOT NULL,
  `APELLIDO_PATERNO` varchar(30) NOT NULL,
  `APELLIDO_MATERNO` varchar(30) NOT NULL,
  `CORREO` varchar(50) NOT NULL,
  `TELEFONO` int(40) NOT NULL,
  `ESTATUS` varchar(4) NOT NULL DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_bin;

--
-- Volcado de datos para la tabla `profesores`
--

INSERT INTO `profesores` (`ID_PROFESORES`, `CLAVE`, `NOMBRE`, `APELLIDO_PATERNO`, `APELLIDO_MATERNO`, `CORREO`, `TELEFONO`, `ESTATUS`) VALUES
(1, '20060304', 'Max', 'Juárez', 'Hernández', 'maxhernandez@gmail.com', 2147483647, 'ALTA'),
(2, '20060304', 'Max', 'Juárez', 'Hernández', 'maxhernandez@gmail.com', 2147483647, 'ALTA'),
(3, '190503', 'Alex', 'Hernández', 'Juárez', 'L251250033@gamadero2.tecnm.mx', 2147483647, 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `puesto`
--

CREATE TABLE `puesto` (
  `ID_PUESTO` int(11) NOT NULL,
  `DESCRIPCION_PUESTO` varchar(50) NOT NULL,
  `STATUS_PUESTO` varchar(4) NOT NULL DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_bin;

--
-- Volcado de datos para la tabla `puesto`
--

INSERT INTO `puesto` (`ID_PUESTO`, `DESCRIPCION_PUESTO`, `STATUS_PUESTO`) VALUES
(1, 'Administrador', 'ALTA'),
(2, 'Maestro', 'ALTA'),
(3, 'Alumno', 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidad`
--

CREATE TABLE `unidad` (
  `ID_UNIDAD` int(11) NOT NULL,
  `ESTATUS` varchar(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_bin;

--
-- Volcado de datos para la tabla `unidad`
--

INSERT INTO `unidad` (`ID_UNIDAD`, `ESTATUS`) VALUES
(1, 'ALTA'),
(1, 'ALTA'),
(1, 'ALTA'),
(2, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `ID_USER` int(11) NOT NULL,
  `NOMBREUSER` varchar(40) NOT NULL,
  `PWUSER` varchar(50) NOT NULL,
  `PUESTO` int(11) NOT NULL,
  `ID_PROFESORES` int(11) DEFAULT NULL,
  `ID_ALUMNOS` int(11) DEFAULT NULL,
  `STATUS_USER` varchar(4) NOT NULL DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_bin;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`ID_USER`, `NOMBREUSER`, `PWUSER`, `PUESTO`, `ID_PROFESORES`, `ID_ALUMNOS`, `STATUS_USER`) VALUES
(1, 'maribel', 'b3bd9c94b6a2deb2da9ae0530ceae5d3e9736903', 1, NULL, NULL, 'ALTA'),
(2, 'Alma', 'e4759e778dfbc73ac3457756c9e51c6fba47d396', 1, NULL, NULL, 'ALTA'),
(3, 'nuru', 'c5dd77b62c3d716e562accb877d05472419e7a8f', 3, NULL, 1, 'ALTA'),
(4, 'Max', '636119d437c55865fdfd233411be0f44c80fc6d0', 2, 1, NULL, 'ALTA');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`ID_ALUMNOS`);

--
-- Indices de la tabla `asignatura`
--
ALTER TABLE `asignatura`
  ADD PRIMARY KEY (`ID_ASIGNATURA`);

--
-- Indices de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD PRIMARY KEY (`ID_CALIFICACION`);

--
-- Indices de la tabla `grupos`
--
ALTER TABLE `grupos`
  ADD PRIMARY KEY (`ID_GRUPOS`);

--
-- Indices de la tabla `materias`
--
ALTER TABLE `materias`
  ADD PRIMARY KEY (`ID_MATERIAS`);

--
-- Indices de la tabla `profesores`
--
ALTER TABLE `profesores`
  ADD PRIMARY KEY (`ID_PROFESORES`);

--
-- Indices de la tabla `puesto`
--
ALTER TABLE `puesto`
  ADD PRIMARY KEY (`ID_PUESTO`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`ID_USER`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `ID_ALUMNOS` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `asignatura`
--
ALTER TABLE `asignatura`
  MODIFY `ID_ASIGNATURA` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  MODIFY `ID_CALIFICACION` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `grupos`
--
ALTER TABLE `grupos`
  MODIFY `ID_GRUPOS` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `materias`
--
ALTER TABLE `materias`
  MODIFY `ID_MATERIAS` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `profesores`
--
ALTER TABLE `profesores`
  MODIFY `ID_PROFESORES` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `puesto`
--
ALTER TABLE `puesto`
  MODIFY `ID_PUESTO` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `ID_USER` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
