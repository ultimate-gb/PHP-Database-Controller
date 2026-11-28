-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Temps de generació: 09-03-2022 a les 12:02:15
-- Versió del servidor: 10.4.11-MariaDB
-- Versió de PHP: 7.4.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de dades: `practicauf3`
--

-- --------------------------------------------------------

--
-- Estructura de la taula `cotxes`
--

CREATE TABLE `cotxes` (
  `id` int(11) NOT NULL,
  `nom` varchar(250) NOT NULL,
  `marca` int(11) NOT NULL,
  `tipus` int(11) NOT NULL,
  `preu` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de la taula `marques`
--

CREATE TABLE `marques` (
  `id` int(11) NOT NULL,
  `nom` varchar(250) NOT NULL,
  `fundador` varchar(250) NOT NULL,
  `president` varchar(250) NOT NULL,
  `seu_principal` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Bolcament de dades per a la taula `marques`
--

INSERT INTO `marques` (`id`, `nom`, `fundador`, `president`, `seu_principal`) VALUES
(1, 'Toyota', 'Kiichiro Toyoda', 'Akio Toyoda', 'Toyota, Aichi, Japón');

-- --------------------------------------------------------

--
-- Estructura de la taula `tipuscotxe`
--

CREATE TABLE `tipuscotxe` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Bolcament de dades per a la taula `tipuscotxe`
--

INSERT INTO `tipuscotxe` (`id`, `nom`) VALUES
(1, 'Hibrid'),
(2, 'Gasolina'),
(3, 'Diesel'),
(4, 'Pila d\'Hidrogen'),
(5, 'Electric');

--
-- Índexs per a les taules bolcades
--

--
-- Índexs per a la taula `cotxes`
--
ALTER TABLE `cotxes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tipus_tipusCotxe` (`tipus`),
  ADD KEY `fk_marca_marques_id` (`marca`);

--
-- Índexs per a la taula `marques`
--
ALTER TABLE `marques`
  ADD PRIMARY KEY (`id`);

--
-- Índexs per a la taula `tipuscotxe`
--
ALTER TABLE `tipuscotxe`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT per les taules bolcades
--

--
-- AUTO_INCREMENT per la taula `cotxes`
--
ALTER TABLE `cotxes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la taula `marques`
--
ALTER TABLE `marques`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT per la taula `tipuscotxe`
--
ALTER TABLE `tipuscotxe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restriccions per a les taules bolcades
--

--
-- Restriccions per a la taula `cotxes`
--
ALTER TABLE `cotxes`
  ADD CONSTRAINT `fk_marca_marques_id` FOREIGN KEY (`marca`) REFERENCES `marques` (`id`),
  ADD CONSTRAINT `fk_tipus_tipusCotxe` FOREIGN KEY (`tipus`) REFERENCES `tipuscotxe` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
