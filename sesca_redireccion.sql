-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 26-06-2026 a las 12:14:11
-- Versión del servidor: 10.11.16-MariaDB-cll-lve
-- Versión de PHP: 8.4.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sesca_redireccion`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `urls`
--

CREATE TABLE `urls` (
  `id` int(11) NOT NULL,
  `long_url` text NOT NULL,
  `short_code` varchar(50) NOT NULL,
  `clicks` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Volcado de datos para la tabla `urls`
--

INSERT INTO `urls` (`id`, `long_url`, `short_code`, `clicks`, `created_at`) VALUES
(1, 'https://tecuidamos.mx/reportesc4/SESCA/reportes/novedades.php', 'novedadesop', 200, '2026-03-02 02:47:30'),
(2, 'https://tecuidamos.mx/reportesc4/SESCA/reportes/TQPM/turno_tqpm.php', 'tqpm-turnos', 558, '2026-03-02 02:55:41'),
(3, 'https://tecuidamos.mx/reportesc4/SESCA/reportes/TQPM/novedades_tqpm.php', 'novedades-tqpm', 1883, '2026-03-02 02:57:06'),
(4, 'https://tecuidamos.mx/reportesc4/SESCA/reportes/novedades_veracruz.php', 'novedadesopver', 21, '2026-03-02 02:59:12'),
(5, 'https://tecuidamos.mx/reportesc4/SESCA/reportes/centurion/novedades_centurion.php', 'novedadescenturion', 90, '2026-03-02 03:00:26'),
(6, 'https://tecuidamos.mx/reportesc4/SESCA/reportes/novedades_braskem.php', 'novedadesbi', 4, '2026-03-02 03:01:37'),
(8, 'https://goratrack.tecuidamos.mx/index.php?au=39A3DBE841D1F499CEDBC8F1EDC53DA2&m=true', 'paulette', 3, '2026-03-02 19:59:41'),
(9, 'https://drive.google.com/drive/folders/1sDRZw_WVFTpQeDdskxhtMsMbqP_0NVy8?usp=sharing', 'redes', 16, '2026-03-04 21:50:42'),
(10, 'https://drive.google.com/drive/folders/1nXPxtXD491_ANqpS8f7szlHevYNPyJcm?usp=drive_link', 'tamsa', 4, '2026-03-05 21:25:30'),
(11, 'https://docs.google.com/document/d/1b4fe8uiahqTgUgCR1L5S53xSsza6Zd2Bm144Oh6BALU/edit?tab=t.0', 'rfc', 25, '2026-03-07 05:02:30'),
(12, 'https://drive.google.com/file/d/17RLV3Flh9c2ZeuahM4sUW0aoKYKQDTuN/view?usp=sharing', 'cfdi', 16, '2026-03-07 05:11:23'),
(13, 'https://docs.google.com/document/d/1QUZm9R1ms4KIUrnfO6lzdzbEXEHNfRJHZc29q8_Wk6Y/edit?tab=t.0', 'sms', 22, '2026-03-10 00:59:06'),
(14, 'https://docs.google.com/spreadsheets/d/1w4RpFgmU-hJ1lXyjOUjtnzTP8W5olHJUKkYijFBwdOA/edit?gid=1796511623#gid=1796511623', 'telcel', 34, '2026-03-10 00:59:43'),
(15, 'https://goratrack.tecuidamos.mx/index.php?au=654126CA20576E0BB53440E735CDE6E4&m=true', 'teresa', 18, '2026-03-13 03:15:31'),
(16, 'https://tecuidamos.mx/reportesc4/herramientas/herramientas_administrativas.html', 'herramientas', 37, '2026-03-13 23:08:26'),
(17, 'https://www.mercadolibre.com.mx/cubot-kingkong-es-dual-sim-128-gb-negro-naranja-6-gb-ram/p/MLM41704802#polycard_client=search-desktop&search_layout=grid&position=1&type=product&tracking_id=d5b0a48c-2bdb-45fc-a545-4cc0fc7e8259&wid=MLM4036264226&sid=search', 'vSp3', 5, '2026-03-19 00:19:20'),
(18, 'https://goratrack.link/SESCA/reportes/TQPM/novedades/index.php', 'novedad-tqpm', 42, '2026-03-24 00:31:26'),
(19, 'https://drive.google.com/drive/folders/1d-Ow1uaGOqorlKYjHi4jJ6inkVaPduL1?usp=sharing', 'tamsa-adjuntos', 4, '2026-03-25 00:01:27'),
(20, 'https://drive.google.com/drive/folders/1ZY18lDZrS8PF0HEBmezfvZ_SDa1c-7Qn?usp=sharing', 'adjuntos-web', 17, '2026-03-25 16:20:27'),
(21, 'https://goratrack.link/SESCA/reportes/BRASKEM/novedades/index.php', 'novedad-BRASKEM', 21, '2026-03-25 18:23:50'),
(22, 'https://drive.google.com/drive/folders/1bxxaskX_RwRFg58krRNZpFJI09TH9boJ?usp=drive_link', 'nYJr', 7, '2026-03-27 00:38:37'),
(23, 'https://docs.google.com/document/d/1mawP9R4ASJ-90hPQIld-v1hwgB0owS1XW6AAn5h9sDQ/edit?usp=sharing', '777', 7, '2026-03-28 00:03:22'),
(24, 'https://goratrack.link/SESCA/formularios/personal/', 'actualizacion-datos', 139, '2026-04-01 18:09:17'),
(25, 'https://goratrack.link/SESCA/reportes/BRASKEM/novedades/admin/index.php', 'panelreportesbraskem', 47, '2026-04-06 20:10:55'),
(26, 'https://docs.google.com/document/d/1vqQ1tudJCmpyyvXQ9Df8IxVDj59RITQs3wgxOO3kQK8/edit?usp=sharing', '771', 5, '2026-04-11 00:35:15'),
(27, 'https://tecuidamos.mx/reportesc4/SESCA/reportes/CORONA/turno_corona.php', 'turno-corona', 15, '2026-04-17 20:08:41'),
(28, 'https://dashboard.tecuidamos.mx//mirror.php?token=15ba20553e81ed098c95f0d096a570fe', 'snow', 8, '2026-04-27 03:46:43'),
(29, 'https://tecuidamos.mx/reportesc4/herramientas/resguardo.html', 'resguardo', 6, '2026-05-01 01:11:05'),
(30, 'https://tecuidamos.mx/reportesc4/SESCA/reportes/equipamiento.php', 'equipamiento', 54, '2026-05-07 18:58:56'),
(31, 'https://goratrack.link/SESCA/reportes/TQPM/novedades/index_drone.php', 'celaje', 13, '2026-05-25 16:02:28'),
(32, 'https://keycloak.enviafacil.shop:8444/auth/realms/demo/protocol/openid-connect/auth?response_type=code&client_id=PaqueteriaCliente&redirect_uri=https%3A%2F%2Fcliente.enviafacil.shop%2Fenviafacil%2Finfo%2Findex.xhtml&state=91cbcdaa-f492-41f1-b42d-8c29ae54cfda&login=true&scope=openid', 'envios', 0, '2026-05-25 18:29:56'),
(33, 'https://tecuidamos.mx/reportesc4/SESCA/reportes/tamsa.php', 'turno-tamsa', 15, '2026-06-11 18:23:47'),
(34, 'https://drive.google.com/file/d/1_YZZTT8VZeKDdFqYT1zCopAUlM0A7_FW/view?usp=sharing', 'ptt', 1, '2026-06-24 01:09:19'),
(35, 'https://goratrack.link/SESCA/reportes/TQPM/novedades-sitio/', 'novedades-tqpmsitio', 3, '2026-06-24 18:11:31'),
(36, 'https://goratrack.link/SESCA/reportes/checklist/', 'checklist', 6, '2026-06-26 16:25:06');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `urls`
--
ALTER TABLE `urls`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `short_code` (`short_code`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `urls`
--
ALTER TABLE `urls`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
