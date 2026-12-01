-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Isäntä: localhost
-- Luontiaika: 27.11.2026 klo 07:43
-- Palvelimen versio: 10.4.28-MariaDB
-- PHP-versio 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Tietokanta: `autonvuokraus`
--

-- --------------------------------------------------------

--
-- Rakenne taululle `asiakas`
--

CREATE TABLE `asiakas` (
  `id` int(11) NOT NULL,
  `etunimi` varchar(100) NOT NULL,
  `sukunimi` varchar(100) NOT NULL,
  `katuosoite` varchar(150) NOT NULL,
  `postitoimipaikka` varchar(100) NOT NULL,
  `puhelin` varchar(20) NOT NULL,
  `saika` date NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vedos taulusta `asiakas`
--

INSERT INTO `asiakas` (`id`, `etunimi`, `sukunimi`, `katuosoite`, `postitoimipaikka`, `puhelin`, `saika`, `email`) VALUES
(1, 'Liisa', 'Meikäläinen', 'Kotikatu 11 A 3', '00100 Helsinki', '0501234567', '2004-10-08', 'liisa.meikalainen@example.com'),
(2, 'Matti', 'Meikäläinen', 'Koivukuja 5', 'Vantaa', '0401234567', '1990-05-12', 'matti@example.com'),
(4, 'Mikko', 'Korhonen', 'Asematie 8', 'Kerava', '0403456789', '1995-02-14', 'mikko@example.com'),
(5, 'Anna', 'Laine', 'Puistokatu 3', 'Espoo', '0404567890', '1988-11-30', 'anna@example.com'),
(6, 'Janne', 'Nieminen', 'Metsätie 15', 'Vantaa', '0405678901', '1992-07-06', 'janne@example.com'),
(7, 'Teppo', 'Testaaja', 'Testaajankatu 1', 'Tesoma', '0401231231', '1960-12-12', 'teppo@example.fi'),
(12, 'Jamal', 'Jallu', 'Jallunkatu 3', 'Sipoo', '0501231233', '1980-05-15', 'jamal.jallu@example.fi'),
(14, 'Minni', 'Meikäläinen', 'Kukkuukuja 8', 'Vaasa', '1234567899', '1996-10-03', 'minni@example.fi');

-- --------------------------------------------------------

--
-- Rakenne taululle `auto`
--

CREATE TABLE `auto` (
  `id` int(11) NOT NULL,
  `rekno` varchar(10) NOT NULL,
  `valmistaja` varchar(100) NOT NULL,
  `malli` varchar(100) NOT NULL,
  `onkoautomaatti` tinyint(1) NOT NULL DEFAULT 0,
  `moottori` varchar(50) NOT NULL,
  `istumapaikat` int(11) NOT NULL,
  `hinta` decimal(6,2) NOT NULL,
  `onkovapaa` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vedos taulusta `auto`
--

INSERT INTO `auto` (`id`, `rekno`, `valmistaja`, `malli`, `onkoautomaatti`, `moottori`, `istumapaikat`, `hinta`, `onkovapaa`) VALUES
(1, 'ABC-313', 'Toyota', 'Corolla', 1, 'Hybridi', 5, 103.00, 1),
(2, 'XYZ-234', 'Skoda', 'Octavia', 1, 'Bensiini', 5, 55.00, 1),
(4, 'NOP-456', 'Ford', 'Focus', 0, 'Bensiini', 5, 45.00, 1),
(5, 'QRS-567', 'Toyota', 'Yaris', 1, 'Hybridi', 5, 48.00, 1),
(6, 'TUV-678', 'BMW', '320', 1, 'Diesel', 5, 79.00, 1),
(7, 'WXY-789', 'Nissan', 'Qashqai', 0, 'Bensiini', 5, 62.00, 1),
(8, 'ABC-999', 'Kia', 'Ceed', 1, 'Hybridi', 5, 52.00, 1),
(10, 'TZE-456', 'Toyota', 'Corolla', 0, 'Bensa', 5, 69.00, 1);

-- --------------------------------------------------------

--
-- Rakenne taululle `sopimus`
--

CREATE TABLE `sopimus` (
  `id` int(11) NOT NULL,
  `asiakasid` int(11) NOT NULL,
  `autoid` int(11) NOT NULL,
  `aloituspvm` date NOT NULL,
  `lopetuspvm` date NOT NULL,
  `palautettu` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vedos taulusta `sopimus`
--

INSERT INTO `sopimus` (`id`, `asiakasid`, `autoid`, `aloituspvm`, `lopetuspvm`, `palautettu`) VALUES
(2, 1, 1, '2026-11-29', '2026-11-30', '2026-11-25'),
(6, 6, 6, '2026-12-11', '2026-12-20', '2026-11-25'),
(7, 4, 5, '2026-12-01', '2026-12-31', '2026-11-25'),
(16, 12, 6, '2026-12-28', '2026-12-31', NULL),
(17, 5, 1, '2026-12-14', '2026-12-20', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeksit taulukolle `asiakas`
--
ALTER TABLE `asiakas`
  ADD PRIMARY KEY (`id`);

--
-- Indeksit taulukolle `auto`
--
ALTER TABLE `auto`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rekno` (`rekno`);

--
-- Indeksit taulukolle `sopimus`
--
ALTER TABLE `sopimus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asiakasid` (`asiakasid`),
  ADD KEY `autoid` (`autoid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `asiakas`
--
ALTER TABLE `asiakas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `auto`
--
ALTER TABLE `auto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `sopimus`
--
ALTER TABLE `sopimus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Rajoitteet vedostauluille
--

--
-- Rajoitteet taululle `sopimus`
--
ALTER TABLE `sopimus`
  ADD CONSTRAINT `sopimus_ibfk_1` FOREIGN KEY (`asiakasid`) REFERENCES `asiakas` (`id`),
  ADD CONSTRAINT `sopimus_ibfk_2` FOREIGN KEY (`autoid`) REFERENCES `auto` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
