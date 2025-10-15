-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 29, 2025 at 07:23 AM
-- Server version: 5.7.31
-- PHP Version: 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `purchesh_memory`
--

-- --------------------------------------------------------

--
-- Table structure for table `ragistration`
--

DROP TABLE IF EXISTS `ragistration`;
CREATE TABLE IF NOT EXISTS `ragistration` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `activation_code` varchar(255) NOT NULL,
  `plan` varchar(255) NOT NULL DEFAULT 'free',
  `memory_size` varchar(255) NOT NULL DEFAULT '10',
  `used_memory` varchar(255) NOT NULL DEFAULT '0',
  `reg_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `purchesh_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `payment_id` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ragistration`
--

INSERT INTO `ragistration` (`id`, `fullname`, `email`, `password`, `activation_code`, `plan`, `memory_size`, `used_memory`, `reg_date`, `status`, `purchesh_date`, `expiry_date`, `payment_id`) VALUES
(1, 'ram', 'ram@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'rIJ@65', 'exclusive', '0', '10.48', '2025-01-14 16:57:12', 'active', '2025-01-22', '2025-02-21', 'pay_PmVyb1vc0DML97'),
(2, 'Dhiraj', 'dhiraj@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 't%t8@y', 'startar', '1034', '4.23', '2025-01-14 19:28:24', 'active', '2025-01-25', '2025-02-24', 'pay_Pnftup0fhX72lx'),
(3, 'Dhiraj Baghel', 'onlinenetcafebetul@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'w6dJ&t', 'free', '10', '0.41', '2025-01-21 09:28:58', 'active', NULL, NULL, 'pay_PmA1k8BBpTwkUG'),
(4, 'Dhiraj', 'narwares@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'H57y8H', 'free', '10', '0', '2025-01-24 22:17:21', 'active', NULL, NULL, NULL),
(5, 'Dhiraj', 'abc@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'e9akG6', 'free', '10', '0', '2025-01-24 23:49:21', 'active', NULL, NULL, NULL),
(6, 'naveen', 'naveen@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', '&G&K&^', 'free', '10', '0.34', '2025-01-24 23:58:38', 'active', NULL, NULL, NULL),
(7, 'whatsup', 'abc123@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', '#rH53e', 'free', '10', '9.95', '2025-01-27 08:32:18', 'active', NULL, NULL, NULL),
(8, 'facebook', 'facebook@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', '6e5@&D', 'free', '10', '0', '2025-01-27 14:53:50', 'active', NULL, NULL, NULL),
(9, 'instagram', 'i@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'H9F$54', 'startar', '1034', '0', '2025-01-27 15:31:37', 'active', '2025-01-27', '2025-02-26', 'pay_PoRcD87vCLiNle'),
(10, 'dummy', 'dummy@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', '#%J%#!', 'free', '10', '0', '2025-01-27 15:43:03', 'active', NULL, NULL, NULL),
(11, 'nick', 'nick@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'ake;F$', 'free', '10', '1.15', '2025-01-28 10:51:11', 'active', NULL, NULL, NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
