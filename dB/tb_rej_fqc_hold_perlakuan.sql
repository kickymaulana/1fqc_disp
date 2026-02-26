-- phpMyAdmin SQL Dump
-- version 3.2.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Oct 01, 2019 at 03:34 PM
-- Server version: 5.1.41
-- PHP Version: 5.3.1

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `db_produksi_all`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_rej_fqc_hold_perlakuan`
--

CREATE TABLE IF NOT EXISTS `tb_rej_fqc_hold_perlakuan` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `id_qrcode` varchar(50) NOT NULL,
  `item_reject` varchar(50) NOT NULL,
  `id_opt_fqc` varchar(50) NOT NULL,
  `id_opt_dept` varchar(50) NOT NULL,
  `dept` varchar(50) NOT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `checker` varchar(15) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `tb_rej_fqc_hold_perlakuan`
--

INSERT INTO `tb_rej_fqc_hold_perlakuan` (`id`, `id_qrcode`, `item_reject`, `id_opt_fqc`, `id_opt_dept`, `dept`, `tanggal_input`, `checker`) VALUES
(1, '123', 'OK', 'rika', '', '', '2019-10-01 15:30:23', 'FQC1'),
(2, '4433', 'SPRAY KILAP-SH', 'rika', '', 'spray_halus', '2019-10-01 15:31:09', 'FQC1');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
