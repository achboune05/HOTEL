-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3307
-- Tiempo de generación: 29-11-2026 a las 19:50:43
-- Versión del servidor: 11.4.9-MariaDB
-- Versión de PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `hotel`
--

DELIMITER $$
--
-- Procedimientos
--
DROP PROCEDURE IF EXISTS `010_getInvoice`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `010_getInvoice` (IN `var_reservation_id` INT)   BEGIN 
SELECT r.reservation_id, c.name, c.last_name, r.date_in,r.date_out,
JSON_EXTRACT(r.extras, '$.bar.total') AS bar,
JSON_EXTRACT(r.extras, '$.spa.total') AS spa,
JSON_EXTRACT(r.extras, '$.spa.total') + JSON_EXTRACT(r.extras, '$.bar.total') AS total

FROM `010_reservations` r
INNER JOIN `010_customer` c ON r.customer_id=c.customer_id
WHERE r.reservation_id=var_reservation_id;

END$$

DROP PROCEDURE IF EXISTS `010_getServiceTicket`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `010_getServiceTicket` (IN `var_reservation_id` INT, IN `var_service_id` VARCHAR(50))   BEGIN 
	SELECT t.* 
    FROM `010_reservations`  r,JSON_TABLE(JSON_EXTRACT(r.extras,CONCAT('$.', var_service_id, '.ticket')),'$[*]'
    	COLUMNS(
            ticket_id VARCHAR(50) PATH '$.ticket_id',
            datetime VARCHAR(10) PATH '$.datetim',
            total INT PATH '$.total'
            ))AS t
            
     WHERE r.reservation_id=var_reservation_id;

END$$

DROP PROCEDURE IF EXISTS `010_getServiceTicketDetail`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `010_getServiceTicketDetail` (IN `var_reservation_id` INT, IN `var_ticket_id` VARCHAR(10), IN `var_service` VARCHAR(50))   BEGIN 
    SELECT ticke.*
    FROM `010_reservations` r, 
    JSON_TABLE(
        JSON_EXTRACT(r.extras, CONCAT('$.', var_service, '.ticket[*]')),
        '$[*]' COLUMNS(
            ticket_id VARCHAR(10) PATH '$.ticket_id',
            datetim VARCHAR(55) PATH '$.datetim',
            total INT PATH '$.total',
            NESTED PATH '$.items[*]' COLUMNS(
                concept VARCHAR(100) PATH '$.concept',
                qty INT PATH '$.qty',
                unit_price DECIMAL(10,2) PATH '$.unit_price',
                subtotal DECIMAL(10,2) PATH '$.subtotal'
            )
        )
    ) AS ticke
    WHERE r.reservation_id = var_reservation_id 
    AND ticke.ticket_id = var_ticket_id COLLATE utf8mb4_general_ci;
END$$

DROP PROCEDURE IF EXISTS `getInvoice`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `getInvoice` (IN `var_reservation_id` INT)   BEGIN 
SELECT r.reservation_id, c.name, c.last_name, r.date_in,r.date_out,
JSON_EXTRACT(r.extras, '$.bar.total') AS bar,
JSON_EXTRACT(r.extras, '$.spa.total') AS spa,
JSON_EXTRACT(r.extras, '$.spa.total') + JSON_EXTRACT(r.extras, '$.bar.total') AS total

FROM reservations r
INNER JOIN customer c ON r.customer_id=c.customer_id
WHERE r.reservation_id=var_reservation_id;

END$$

DROP PROCEDURE IF EXISTS `getServiceTicket`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `getServiceTicket` (IN `var_reservation_id` INT, IN `var_service_id` VARCHAR(50))   BEGIN 
	SELECT t.* 
    FROM reservations  r,JSON_TABLE(JSON_EXTRACT(r.extras,CONCAT('$.', var_service_id, '.ticket')),'$[*]'
    	COLUMNS(
            ticket_id VARCHAR(50) PATH '$.ticket_id',
            datetime VARCHAR(10) PATH '$.datetim',
            total INT PATH '$.total'
            ))AS t
            
     WHERE r.reservation_id=var_reservation_id;

END$$

DROP PROCEDURE IF EXISTS `getServiceTicketDetail`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `getServiceTicketDetail` (IN `var_reservation_id` INT, IN `var_ticket_id` VARCHAR(10), IN `var_service` VARCHAR(50))   BEGIN 
    SELECT ticke.*
    FROM reservations r, 
    JSON_TABLE(
        JSON_EXTRACT(r.extras, CONCAT('$.', var_service, '.ticket[*]')),
        '$[*]' COLUMNS(
            ticket_id VARCHAR(10) PATH '$.ticket_id',
            datetim VARCHAR(55) PATH '$.datetim',
            total INT PATH '$.total',
            NESTED PATH '$.items[*]' COLUMNS(
                concept VARCHAR(100) PATH '$.concept',
                qty INT PATH '$.qty',
                unit_price DECIMAL(10,2) PATH '$.unit_price',
                subtotal DECIMAL(10,2) PATH '$.subtotal'
            )
        )
    ) AS ticke
    WHERE r.reservation_id = var_reservation_id 
    AND ticke.ticket_id = var_ticket_id COLLATE utf8mb4_general_ci;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `010_customer`
--

DROP TABLE IF EXISTS `010_customer`;
CREATE TABLE IF NOT EXISTS `010_customer` (
  `customer_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(55) NOT NULL,
  `last_name` varchar(55) NOT NULL,
  `email` varchar(55) NOT NULL,
  `phone` varchar(55) DEFAULT NULL,
  `city` varchar(55) DEFAULT NULL,
  `dni` varchar(55) NOT NULL,
  `is_banned` tinyint(1) DEFAULT 0,
  `vip_key` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`customer_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `dni` (`dni`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `010_customer`
--

INSERT INTO `010_customer` (`customer_id`, `name`, `last_name`, `email`, `phone`, `city`, `dni`, `is_banned`, `vip_key`) VALUES
(6, 'Maria', 'Josep', 'marialopez@gmai.com', '54445454', 'Barcelo', '24343434', 0, 1),
(7, 'Leiner', 'juwn', 'carlos@gmail.com', '434343', 'Valencia', '3434343', 0, 0),
(8, 'Ana', 'Achboune', 'anamanuel@gmail.com', '645112', 'Barcelo', '122222222', 1, 0),
(9, 'Pedro', 'Sánchez', 'pedro@gmail.com', '656789012', 'Bilbao', '56789012E', 0, 1),
(10, 'David', 'leiner', 'achoubne@gmail.com', '545464646', 'Alaior', '4343434343', 0, 0),
(11, 'Leiner', 'Xavier', 'leriner@gmaihig.com', '54545454', 'alaior', '34343434343', 0, 0),
(12, 'dfdf', 'AMLLAH', 'aachboune20744@fp.iesjoanramis.org', '54545454', 'Alaior', 'ddfd23434', 0, 0),
(13, 'Enrique', 'vizcaino', 'enrique@gmail.com', '645112219', 'Mahon', '41606572J', 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `010_hotels`
--

DROP TABLE IF EXISTS `010_hotels`;
CREATE TABLE IF NOT EXISTS `010_hotels` (
  `hotel_id` int(11) NOT NULL AUTO_INCREMENT,
  `hotel_name` varchar(55) DEFAULT NULL,
  `city` varchar(55) DEFAULT NULL,
  `address` varchar(55) DEFAULT NULL,
  `zip` varchar(55) DEFAULT NULL,
  `country` varchar(55) DEFAULT NULL,
  `phone` varchar(55) DEFAULT NULL,
  `email` varchar(55) DEFAULT NULL,
  `cif` varchar(55) DEFAULT NULL,
  `stars` varchar(1) DEFAULT NULL,
  PRIMARY KEY (`hotel_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `010_hotels`
--

INSERT INTO `010_hotels` (`hotel_id`, `hotel_name`, `city`, `address`, `zip`, `country`, `phone`, `email`, `cif`, `stars`) VALUES
(1, 'Hotel Solarium', 'Madrid', 'Calle Mayor 10', '28013', 'España', '912345678', 'hotelsolarium@gmail.com', 'A12345678', '4'),
(2, 'Hotel Marítimo', 'Barcelona', 'Avenida del Mar 5', '08003', 'España', '933210987', 'hotelmaritimo@gmail.com', 'B87654321', '3'),
(3, 'Villa Luna', 'Marbella', 'Calle de la Luna 2', '29600', 'España', '952987654', 'villaluna@gmail.com', 'C11223344', '5'),
(4, 'Hostal Playa Blanca', 'Valencia', 'Calle del Sol 7', '46001', 'España', '963123456', 'hostalplayablanca@gmail.com', 'D55667788', '2'),
(5, 'Hotel Central Sevilla', 'Sevilla', 'Plaza Nueva 1', '41001', 'España', '954654321', 'hotelcentralsevilla@gmail.com', 'E99887766', '3'),
(6, 'Bungalow Verde', 'Alicante', 'Calle Jardín 12', '03001', 'España', '965123987', 'bungalowverde@gmail.com', 'F22334455', '3'),
(7, 'Hotel Costa Dorada', 'Tarragona', 'Avenida Sol 20', '43001', 'España', '977456789', 'hotelcostadorada@gmail.com', 'G33445566', '4'),
(8, 'Villa del Mar', 'Málaga', 'Calle Acantilado 8', '29001', 'España', '951987654', 'villadelmar@gmail.com', 'H44556677', '5'),
(9, 'Hostal Buenavista', 'Granada', 'Calle Mirador 3', '18001', 'España', '958123456', 'hostalbuenavista@gmail.com', 'I55667788', '2'),
(10, 'Hotel Encanto', 'Bilbao', 'Calle Ría 15', '48001', 'España', '944987123', 'hotelencanto@gmail.com', 'J66778899', '3');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `010_reservations`
--

DROP TABLE IF EXISTS `010_reservations`;
CREATE TABLE IF NOT EXISTS `010_reservations` (
  `reservation_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `date_in` date DEFAULT NULL,
  `date_out` date DEFAULT NULL,
  `extras` longtext DEFAULT NULL CHECK (json_valid(`extras`)),
  PRIMARY KEY (`reservation_id`),
  KEY `customer_id` (`customer_id`),
  KEY `room_id` (`room_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `010_reservations`
--

INSERT INTO `010_reservations` (`reservation_id`, `customer_id`, `room_id`, `date_in`, `date_out`, `extras`) VALUES
(1, 3, 3, '2026-01-20', '2026-01-25', '{ \"bar\": {\r\n            \"total\": 34,\r\n            \"ticket\": {\r\n                \"b0001\": {\"total\": 34, \"datetime\": \"2026-05-21 13:45:00\",\r\n                \"items\": [\r\n                    {\"concept\": \"beer\",           \"qty\": 2, \"unit_price\": 3.00, \"subtotal\": 6.00},\r\n                    {\"concept\": \"bocadillo\",      \"qty\": 2, \"unit_price\": 4.00, \"subtotal\": 8.00},\r\n                    {\"concept\": \"patatas fritas\", \"qty\": 2, \"unit_price\": 3.00, \"subtotal\": 6.00},\r\n                    {\"concept\": \"agua\",           \"qty\": 7, \"unit_price\": 2.00, \"subtotal\": 14.00}\r\n                ]}\r\n            }\r\n        },\r\n        \"kayak\": {\r\n            \"total\": 60,\r\n            \"ticket\": {\r\n                \"k0001\": {\"total\": 60, \"datetime\": \"2026-05-21 10:00:00\",\r\n                \"items\": [\r\n                    {\"concept\": \"kayak_doble\", \"qty\": 2, \"unit_price\": 15.00, \"subtotal\": 30.00},\r\n                    {\"concept\": \"remo\",        \"qty\": 2, \"unit_price\": 5.00,  \"subtotal\": 10.00},\r\n                    {\"concept\": \"chaleco\",     \"qty\": 2, \"unit_price\": 10.00, \"subtotal\": 20.00}\r\n                ]}\r\n            }\r\n        },\r\n        \"spa\": {\r\n            \"total\": 80,\r\n            \"ticket\": {\r\n                \"s0001\": {\"total\": 80, \"datetime\": \"2026-05-21 16:00:00\",\r\n                \"items\": [\r\n                    {\"concept\": \"masaje_60min\", \"qty\": 1, \"unit_price\": 50.00, \"subtotal\": 50.00},\r\n                    {\"concept\": \"jacuzzi\",      \"qty\": 2, \"unit_price\": 15.00, \"subtotal\": 30.00}\r\n                ]}\r\n            }\r\n        }\r\n    }'),
(2, 3, 1, '2026-01-20', '2026-01-25', '{\r\n        \"kayak\": {\r\n            \"total\": 55,\r\n            \"ticket\": {\r\n                \"k0001\": {\"total\": 55, \"datetime\": \"2026-05-23 09:30:00\",\r\n                \"items\": [\r\n                    {\"concept\": \"kayak_doble\",  \"qty\": 1, \"unit_price\": 15.00, \"subtotal\": 15.00},\r\n                    {\"concept\": \"kayak_simple\", \"qty\": 2, \"unit_price\": 10.00, \"subtotal\": 20.00},\r\n                    {\"concept\": \"remo\",         \"qty\": 3, \"unit_price\": 5.00,  \"subtotal\": 15.00},\r\n                    {\"concept\": \"chaleco\",      \"qty\": 1, \"unit_price\": 5.00,  \"subtotal\": 5.00}\r\n                ]}\r\n            }\r\n        }\r\n}'),
(4, 6, 3, '2026-03-01', '2026-03-05', '{\r\n        \"bar\": {\r\n            \"total\": 18,\r\n            \"ticket\": {\r\n                \"b0001\": {\"total\": 18, \"datetime\": \"2026-05-24 11:00:00\",\r\n                \"items\": [\r\n                    {\"concept\": \"zumo_naranja\", \"qty\": 2, \"unit_price\": 3.00, \"subtotal\": 6.00},\r\n                    {\"concept\": \"tostada\",      \"qty\": 2, \"unit_price\": 3.00, \"subtotal\": 6.00},\r\n                    {\"concept\": \"cafe\",         \"qty\": 3, \"unit_price\": 2.00, \"subtotal\": 6.00}\r\n                ]}\r\n            }\r\n        }\r\n}'),
(5, 7, 4, '2026-04-10', '2026-04-12', '{\r\n        \"bar\": {\r\n            \"total\": 52,\r\n            \"ticket\": {\r\n                \"b0001\": {\"total\": 28, \"datetime\": \"2026-05-25 13:00:00\",\r\n                \"items\": [\r\n                    {\"concept\": \"sangria\",        \"qty\": 2, \"unit_price\": 6.00, \"subtotal\": 12.00},\r\n                    {\"concept\": \"patatas fritas\", \"qty\": 2, \"unit_price\": 3.00, \"subtotal\": 6.00},\r\n                    {\"concept\": \"bocadillo\",      \"qty\": 2, \"unit_price\": 5.00, \"subtotal\": 10.00}\r\n                ]},\r\n                \"b0002\": {\"total\": 24, \"datetime\": \"2026-05-25 21:00:00\",\r\n                \"items\": [\r\n                    {\"concept\": \"cerveza\", \"qty\": 4, \"unit_price\": 3.00, \"subtotal\": 12.00},\r\n                    {\"concept\": \"nachos\",  \"qty\": 1, \"unit_price\": 5.00, \"subtotal\": 5.00},\r\n                    {\"concept\": \"helado\",  \"qty\": 7, \"unit_price\": 1.00, \"subtotal\": 7.00}\r\n                ]}\r\n            }\r\n        },\r\n        \"spa\": {\r\n            \"total\": 90,\r\n            \"ticket\": {\r\n                \"s0001\": {\"total\": 90, \"datetime\": \"2026-05-25 15:30:00\",\r\n                \"items\": [\r\n                    {\"concept\": \"masaje_60min\", \"qty\": 1, \"unit_price\": 50.00, \"subtotal\": 50.00},\r\n                    {\"concept\": \"sauna\",        \"qty\": 2, \"unit_price\": 20.00, \"subtotal\": 40.00}\r\n                ]}\r\n            }\r\n        }\r\n}\r\n'),
(7, 3, 23, '2026-10-22', '2026-10-08', NULL),
(8, 2, 1, '2026-10-15', '2026-10-16', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `010_rooms`
--

DROP TABLE IF EXISTS `010_rooms`;
CREATE TABLE IF NOT EXISTS `010_rooms` (
  `room_id` int(11) NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `room_number` varchar(10) NOT NULL,
  `type` varchar(20) DEFAULT NULL,
  `price_per_night` decimal(10,2) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`room_id`),
  KEY `hotel_id` (`hotel_id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `010_rooms`
--

INSERT INTO `010_rooms` (`room_id`, `hotel_id`, `room_number`, `type`, `price_per_night`, `is_available`) VALUES
(1, 1, '10', 'individual', 50.00, 1),
(2, 1, '102', 'doble', 80.00, 1),
(3, 2, '201', 'suite', 150.00, 0),
(4, 2, '202', 'doble', 90.00, 1),
(5, 3, '301', 'suite', 200.00, 1),
(19, 1, '20', 'doble', 4.00, 1),
(20, 1, '22', 'chalet', 50.00, 1),
(21, 1, '22', 'chalet', 50.00, 1),
(23, 1, '22', 'chalet', 7.00, 1),
(25, 1, '13', 'individual', 50.00, 1),
(27, 1, '20', 'doble', 100.00, 1),
(29, 1, '20', 'doble', 100.00, 1),
(30, 1, '22', 'doble', 100.00, 1),
(31, 1, '26', 'individual', 33.00, 1),
(33, 1, '201', 'chalet', 40.00, 1),
(34, 1, '2002', 'chalet', 90.00, 1),
(35, 1, '209', 'chalet', 90.00, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `010_users`
--

DROP TABLE IF EXISTS `010_users`;
CREATE TABLE IF NOT EXISTS `010_users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `user` varchar(55) DEFAULT NULL,
  `pass` varchar(55) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  KEY `customer_id` (`customer_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `010_users`
--

INSERT INTO `010_users` (`user_id`, `user`, `pass`, `customer_id`) VALUES
(1, 'hotel', '1234', NULL),
(2, 'david', '1234', NULL),
(3, 'walid', '1234', NULL),
(4, 'Ayoub', '1234', 10),
(5, 'Leiner', '12345', 11),
(6, 'juanss', '1234', 12),
(7, 'enrique@gmail.com', 'dwesteacher', 13);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
