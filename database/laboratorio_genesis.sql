-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 25-04-2026 a las 02:56:59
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
-- Base de datos: `laboratorio_genesis`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `examen`
--

CREATE TABLE `examen` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo_examen_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `examen`
--

INSERT INTO `examen` (`id`, `nombre`, `tipo_examen_id`) VALUES
(1, 'Hematología Completa', 1),
(2, 'Biometría', 1),
(3, 'Glicemia', 2),
(4, 'Urea', 2),
(5, 'Hepatitis B', 3),
(6, 'Uroanálisis', 4),
(7, 'Coproánalisis', 5),
(8, 'Urocultivo', 6),
(9, 'Toxoplasmosis IGG', 7),
(10, 'VSG', 1),
(11, 'Tiempo de Protombina', 1),
(12, 'Tiempo de Tromboplastina', 1),
(13, 'Fibrinógeno', 1),
(14, 'GRUPO SANGUÍNEO', 1),
(15, 'CREATININA', 2),
(16, 'Ácido Úrico', 2),
(17, 'TGO', 2),
(18, 'TGP', 2),
(19, 'Bilirrubina T/F', 2),
(20, 'Proteínas T/F', 2),
(21, 'Colesterol', 2),
(22, 'Triglicéridos', 2),
(23, 'Perfil Lipídico', 2),
(24, 'Amilasa', 2),
(25, 'GGTP', 2),
(26, 'LDH', 2),
(28, 'Calcio', 2),
(29, 'Fosforo', 2),
(30, 'Electrolitos (Na/K)', 2),
(31, 'HIV', 3),
(32, 'VDRL', 3),
(33, 'PCR', 3),
(34, 'RA Test', 3),
(35, 'ASLO', 3),
(36, 'Hepatitis B (HBsAg) ', 3),
(37, 'AntiCore (Anti HBc T)', 3),
(38, 'HCV', 3),
(39, 'DEPUR. CREATININA 24H', 4),
(40, 'DEPUR. UREA 24H', 4),
(41, 'ORINA CASUAL (A.U. / CREAT./ CALCIO)', 4),
(42, 'ORINA 24H (A.U. / CREAT. / CALCIO)', 4),
(43, 'HCG', 3),
(44, 'MAGNESIO', 2),
(45, 'CLORO', 2),
(46, 'CPK TOTAL', 2),
(47, 'CKMB', 2),
(48, 'GLICOLAB', 2),
(49, 'Sangre Oculta', 1),
(50, 'Uroanálisis', 4),
(51, 'Heces', 5),
(52, 'Azucares Reductores', 5),
(53, 'Sudan III', 5),
(54, 'PH en Heces', 5),
(55, 'Leucograma Fecal', 5),
(56, 'Glóbulos Rojos en Heces', 5),
(57, 'Tiempo TPT + INR', 1),
(58, 'Glicemia Postpandrial', 2),
(59, 'Glicemia 4 Horas', 2),
(60, 'Glicemia 3 Horas', 2),
(61, 'Glicemia 2 Horas', 2),
(62, 'Glicemia 1 Hora', 2),
(63, 'Índice Hematimétrico', 1),
(64, 'Creatinina 24H Orina', 4),
(65, 'Creatinina Orina Parcial', 4),
(66, 'Fosfatasas Alcalinas', 2),
(67, 'Calcio Iónico', 2),
(68, 'Hierro', 2),
(69, 'Hemoglobina Glicosilada', 1),
(70, 'Antígenos Febriles', 2),
(71, 'Proteinurea Orina 24H', 4),
(72, 'AFP', 7),
(73, 'ANTI CCP', 7),
(74, 'ANTI TPO', 7),
(75, 'Anticuerpos Antinucleares (ANA)', 7),
(76, 'Antitiroglobulina', 7),
(77, 'Beta HCG', 7),
(78, 'CA-125', 7),
(79, 'CA-15-3', 7),
(80, 'CA-19-9', 7),
(81, 'CEA', 7),
(82, 'CHAGAS', 7),
(83, 'CMV IGM', 7),
(84, 'CMV IGG', 7),
(85, 'CORTISOL', 7),
(86, 'DHEAS-S', 7),
(87, 'ESTRADIOL', 7),
(88, 'ESTRIOL', 7),
(89, 'FACTOR REMATOIDEO IGM', 7),
(90, 'FERRITINA', 7),
(91, 'FSH', 7),
(94, 'HELICOBACTER PYLORI IGM', 7),
(95, 'HELICOBACTER PYLORI IGM', 7),
(96, 'HIV 4TA GENERACIÓN', 7),
(97, 'INSULINA', 7),
(98, 'LH', 7),
(99, 'PCR ULTRASENSIBLE', 7),
(100, 'PROGESTERONA', 7),
(101, 'PROLACTINA', 7),
(102, 'PSA TOTAL', 7),
(103, 'PSA LIBRE', 7),
(104, 'PSA TOTAL', 7),
(105, 'RUBEOLA IGG', 7),
(106, 'RUBEOLA IGM', 7),
(107, 'T3 LIBRE', 7),
(108, 'T4 LIBRE', 7),
(109, 'TESTOSTERONA TOTAL', 7),
(110, 'TESTOSTERONA LIBRE', 7),
(113, 'IGE TOTAL', 7),
(114, 'TOXOPLASMOSIS IGM', 7),
(115, 'TOXOPLASMOSIS IGG', 7),
(116, 'TSH', 7),
(117, 'EVB IGM', 7),
(118, 'EVB IGG', 7),
(119, 'VITAMINA D (250H)', 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `examen_indicacion`
--

CREATE TABLE `examen_indicacion` (
  `examen_id` int(11) NOT NULL,
  `indicacion_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `examen_indicacion`
--

INSERT INTO `examen_indicacion` (`examen_id`, `indicacion_id`) VALUES
(1, 16),
(2, 16),
(3, 1),
(3, 2),
(4, 1),
(4, 2),
(5, 16),
(6, 10),
(6, 12),
(7, 16),
(8, 10),
(8, 12),
(8, 15),
(9, 16),
(10, 16),
(11, 16),
(12, 16),
(13, 16),
(14, 16),
(15, 1),
(15, 2),
(16, 1),
(17, 1),
(18, 1),
(20, 1),
(20, 16),
(21, 1),
(22, 1),
(23, 1),
(24, 16),
(25, 16),
(26, 1),
(28, 16),
(29, 16),
(30, 16),
(31, 16),
(32, 16),
(33, 16),
(34, 16),
(35, 2),
(36, 16),
(37, 2),
(38, 2),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 16),
(44, 16),
(45, 16),
(46, 4),
(47, 4),
(48, 1),
(49, 14),
(50, 10),
(50, 11),
(51, 9),
(52, 9),
(53, 9),
(54, 16),
(55, 9),
(56, 14),
(57, 16),
(58, 17),
(59, 17),
(60, 17),
(61, 17),
(62, 17),
(63, 16),
(64, 1),
(65, 1),
(66, 1),
(67, 1),
(68, 1),
(69, 1),
(69, 2),
(70, 16),
(71, 1),
(72, 1),
(73, 16),
(74, 16),
(75, 16),
(76, 16),
(77, 16),
(78, 16),
(79, 16),
(80, 16),
(81, 16),
(82, 16),
(83, 16),
(84, 16),
(85, 16),
(86, 2),
(87, 6),
(88, 16),
(89, 4),
(90, 1),
(91, 16),
(94, 6),
(95, 6),
(96, 16),
(97, 1),
(98, 16),
(99, 6),
(100, 16),
(101, 16),
(102, 3),
(103, 3),
(104, 3),
(105, 16),
(106, 16),
(107, 16),
(108, 16),
(109, 16),
(110, 16),
(113, 16),
(114, 16),
(115, 16),
(116, 16),
(117, 16),
(118, 16),
(119, 16);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `indicacion`
--

CREATE TABLE `indicacion` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `indicacion`
--

INSERT INTO `indicacion` (`id`, `descripcion`) VALUES
(1, '- Ayuno de 8 horas.'),
(2, '- No haber ingerido bebidas alcohólicas por lo menos 72 horas antes.'),
(3, '- Abstinencia sexual de al menos 72 horas antes.'),
(4, '- No realizar actividades físicas. '),
(5, '- Mantenerse en reposo mientras espera la próxima toma de muestra.'),
(6, '- No tomar antibióticos por lo menos 48 horas antes de la toma o recolección de muestra.'),
(7, '- Después de la primera toma de muestra debe esperar el tiempo que el personal le indique para la próxima toma.'),
(8, '- Debe tomar la solución glucosada que el personal le entregue.'),
(9, '- Recolectar de varias partes de la muestra de heces, colocar el moco o sangre, si lo hubiere, en un recolector de heces.'),
(10, '- LLevar la muestra al Laboratorio antes de 1 hora.'),
(11, '- Lavar los genitales con agua y jabón.'),
(12, '- Lavarse bien los genitales externos 3 veces ,con agua y jabón. No secar. Si es mujer, debe separar los labios mayores y abrir las piernas antes de orinar.\r\n- Tomar la muestra preferiblemente a primera de la mañana. Descartar la primera parte del chorro y recolectar del chorro medio en un envase estéril para orina.'),
(13, '- NO debe haber recibido masaje prostático el dia anterior al examen.\r\n- Abstenerse de la eyaculación durante al menos 48 horas antes de la extracción sanguínea.\r\n- No estar sondeado.\r\n- No haberse realizado citoscopia o biopsia 48 horas antes.'),
(14, '- No ingerir carnes rojas y vegetales crudos (como brócoli, nabo, rábano) ni medicamentos que contengan hierro, por lo menos durante tres (3) días antes de tomar la muestra.\r\n- Puede ingerir pastas, huevos, pan, cereales, salvado, maíz, queso, pollo bien cocido, atún enlatado. Esta dieta reduce los falsos positivos.\r\n- Tomar la muestra en un recipiente limpio.\r\n- No colocar supositorios de glicerina.'),
(15, '- Conservar la muestra en nevera hasta llevarla al Laboratorio y transportarla con hielo a su alrededor. '),
(16, '- No requiere ninguna indicación especial. Debe seguir las instrucciones del médico tratante.'),
(17, '- Esperar en reposo la toma de muestra');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id`, `cedula`, `nombre`, `email`, `telefono`, `estado`) VALUES
(4, '30302607', 'Albert Hernandez', 'ah1998flaco@gmail.com', NULL, 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resultados`
--

CREATE TABLE `resultados` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `examen_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `archivo_pdf` varchar(255) NOT NULL,
  `fecha_subida` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `resultados`
--

INSERT INTO `resultados` (`id`, `paciente_id`, `nombre_archivo`, `examen_id`, `fecha`, `archivo_pdf`, `fecha_subida`) VALUES
(7, 4, 'resultado_4_6999d2bf5ddda0.52443572.jpg', 0, '0000-00-00', '', '2026-02-21 15:43:59');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_examen`
--

CREATE TABLE `tipo_examen` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `dias_entrega` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_examen`
--

INSERT INTO `tipo_examen` (`id`, `nombre`, `dias_entrega`) VALUES
(1, 'HEMATOLOGÍA', 1),
(2, 'QUÍMICA', 1),
(3, 'SEROLOGÍA', 1),
(4, 'ORINA', 1),
(5, 'HECES', 1),
(6, 'CULTIVOS', 3),
(7, 'ESPECIALES', 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','usuario') NOT NULL DEFAULT 'usuario'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id`, `nombre`, `apellido`, `email`, `password`, `rol`) VALUES
(1, 'Admin', 'Sistema', 'admin@sistema.com', 'admin1234', 'admin');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `examen`
--
ALTER TABLE `examen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tipo_examen_id` (`tipo_examen_id`);

--
-- Indices de la tabla `examen_indicacion`
--
ALTER TABLE `examen_indicacion`
  ADD PRIMARY KEY (`examen_id`,`indicacion_id`),
  ADD KEY `indicacion_id` (`indicacion_id`);

--
-- Indices de la tabla `indicacion`
--
ALTER TABLE `indicacion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cedula` (`cedula`);

--
-- Indices de la tabla `resultados`
--
ALTER TABLE `resultados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`);

--
-- Indices de la tabla `tipo_examen`
--
ALTER TABLE `tipo_examen`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `examen`
--
ALTER TABLE `examen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT de la tabla `indicacion`
--
ALTER TABLE `indicacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `resultados`
--
ALTER TABLE `resultados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tipo_examen`
--
ALTER TABLE `tipo_examen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `examen`
--
ALTER TABLE `examen`
  ADD CONSTRAINT `examen_ibfk_1` FOREIGN KEY (`tipo_examen_id`) REFERENCES `tipo_examen` (`id`);

--
-- Filtros para la tabla `examen_indicacion`
--
ALTER TABLE `examen_indicacion`
  ADD CONSTRAINT `examen_indicacion_ibfk_1` FOREIGN KEY (`examen_id`) REFERENCES `examen` (`id`),
  ADD CONSTRAINT `examen_indicacion_ibfk_2` FOREIGN KEY (`indicacion_id`) REFERENCES `indicacion` (`id`);

--
-- Filtros para la tabla `resultados`
--
ALTER TABLE `resultados`
  ADD CONSTRAINT `resultados_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
