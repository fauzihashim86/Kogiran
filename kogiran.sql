-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               5.7.33 - MySQL Community Server (GPL)
-- Server OS:                    Win64
-- HeidiSQL Version:             11.2.0.6213
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for kogiran
CREATE DATABASE IF NOT EXISTS `kogiran` /*!40100 DEFAULT CHARACTER SET latin1 */;
USE `kogiran`;

-- Dumping structure for table kogiran.content
CREATE TABLE IF NOT EXISTS `content` (
  `content_desc` varchar(50) DEFAULT NULL,
  `content_en` text,
  `content_bm` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Dumping data for table kogiran.content: ~0 rows (approximately)
/*!40000 ALTER TABLE `content` DISABLE KEYS */;
INSERT INTO `content` (`content_desc`, `content_en`, `content_bm`) VALUES
	('about', '<p>NGO that focuses back on the basics of the philosophy of life, namely <b>education</b> and the essence along with it is <b>art</b> and <b>innovation</b>.</p>|\r\n<p>Plays a role in attracting and nurturing the interest of Statesmen and elevating a community to be competitive</p>\r\n', '<p>Merupakan sebuah Badan Bukan Kerajaan (NGO) yang mengfokuskan kepada asas falsafah hidup, iaitu <b>Pendidikan</b>, <b>Kesenian</b> dan <b>Inovasi</b>.</p>\r\n<p>Berperanan bagi menarik dan memupuk minat sebagai Negarawan dan memartabatkan sebuah komuniti untuk memiliki sifat berdaya saing.</p>');
/*!40000 ALTER TABLE `content` ENABLE KEYS */;

-- Dumping structure for table kogiran.menu
CREATE TABLE IF NOT EXISTS `menu` (
  `menu_id` int(11) NOT NULL AUTO_INCREMENT,
  `menu_sub_id` int(11) NOT NULL DEFAULT '0',
  `menu_name` varchar(50) DEFAULT NULL,
  `menu_ico` varchar(50) DEFAULT NULL,
  `menu_url` varchar(50) DEFAULT NULL,
  `menu_sort` int(11) DEFAULT NULL,
  `menu_status_id` int(11) DEFAULT '1',
  PRIMARY KEY (`menu_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

-- Dumping data for table kogiran.menu: ~9 rows (approximately)
/*!40000 ALTER TABLE `menu` DISABLE KEYS */;
INSERT INTO `menu` (`menu_id`, `menu_sub_id`, `menu_name`, `menu_ico`, `menu_url`, `menu_sort`, `menu_status_id`) VALUES
	(1, 0, 'Home', 'home', './', 1, 0),
	(2, 0, 'About', 'user', '#about', 2, 0),
	(3, 0, 'Contact', 'envelope', './#contact', 4, 0),
	(4, 0, 'Events', 'calendar-event', NULL, 3, 0),
	(5, 0, 'Gallery', '', 'gallery.php', 3, 0),
	(6, 0, 'Donate', 'donate-heart', NULL, 6, 0),
	(7, 0, 'Art', NULL, './?page=art', 1, 1),
	(8, 0, 'Education', NULL, './?page=education', 2, 1),
	(9, 0, 'Innovation', NULL, './?page=innovation', 3, 1);
/*!40000 ALTER TABLE `menu` ENABLE KEYS */;

-- Dumping structure for table kogiran.site
CREATE TABLE IF NOT EXISTS `site` (
  `site_id` int(11) NOT NULL AUTO_INCREMENT,
  `site_name` varchar(50) DEFAULT NULL,
  `site_subname` varchar(50) DEFAULT NULL,
  `site_account` varchar(50) DEFAULT NULL,
  `site_phone` varchar(50) DEFAULT NULL,
  `site_email` varchar(50) DEFAULT NULL,
  `site_address` text,
  PRIMARY KEY (`site_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

-- Dumping data for table kogiran.site: ~1 rows (approximately)
/*!40000 ALTER TABLE `site` DISABLE KEYS */;
INSERT INTO `site` (`site_id`, `site_name`, `site_subname`, `site_account`, `site_phone`, `site_email`, `site_address`) VALUES
	(1, 'KOGIRAN', 'PERTUBUHAN KOMUNITI GERAK NEGARA', '562085639055', '03-55240599  ', 'admin@kogiran.org', 'MD 03 EDC ARAS 6, \r\nBANGUNAN KUMPULAN MUARA, \r\nPERSIARAN PERBANDARAN SEKSYEN 14, \r\n40000 PETALING SELANGOR');
/*!40000 ALTER TABLE `site` ENABLE KEYS */;

-- Dumping structure for table kogiran.social
CREATE TABLE IF NOT EXISTS `social` (
  `social_id` int(11) NOT NULL AUTO_INCREMENT,
  `social_name` varchar(50) DEFAULT NULL,
  `social_icon` varchar(50) DEFAULT NULL,
  `social_url` varchar(150) DEFAULT NULL,
  `social_status_id` int(11) DEFAULT '1',
  PRIMARY KEY (`social_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

-- Dumping data for table kogiran.social: ~1 rows (approximately)
/*!40000 ALTER TABLE `social` DISABLE KEYS */;
INSERT INTO `social` (`social_id`, `social_name`, `social_icon`, `social_url`, `social_status_id`) VALUES
	(1, 'Facebook', 'icon-facebook', 'https://www.facebook.com/PertubuhanKomunitiGerakNegara', 1);
/*!40000 ALTER TABLE `social` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
