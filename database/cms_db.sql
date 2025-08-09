-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 08, 2025 at 03:43 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int(30) NOT NULL,
  `branch_code` varchar(50) NOT NULL,
  `street` text NOT NULL,
  `city` text NOT NULL,
  `state` text NOT NULL,
  `zip_code` varchar(50) NOT NULL,
  `country` text NOT NULL,
  `contact` varchar(100) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `branch_code`, `street`, `city`, `state`, `zip_code`, `country`, `contact`, `date_created`) VALUES
(1, 'vzTL0PqMogyOWhF', 'Branch 1 St., Quiapo', 'Manila', 'Metro Manila', '1001', 'Philippines', '+2 123 455 623', '2020-11-26 11:21:41'),
(3, 'KyIab3mYBgAX71t', 'SAmple', 'Cebu', 'Cebu', '6000', 'Philippines', '+1234567489', '2020-11-26 16:45:05'),
(4, 'dIbUK5mEh96f0Zc', 'Sample', 'Sample', 'Sample', '123456', 'Philippines', '123456', '2020-11-27 13:31:49');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(30) NOT NULL,
  `state_id` int(30) NOT NULL,
  `name` varchar(100) NOT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `state_id`, `name`, `postal_code`, `date_created`) VALUES
(1, 1, 'Ariana', NULL, '2025-04-08 10:41:30'),
(2, 1, 'Raoued', NULL, '2025-04-08 10:41:30'),
(3, 1, 'Sidi Thabet', '99776', '2025-04-08 10:41:30'),
(4, 1, 'Ettadhamen', '9679', '2025-04-08 10:41:30'),
(5, 1, 'Kalaat el-Andalous', '47171', '2025-04-08 10:41:30'),
(6, 1, 'La Soukra', '56825', '2025-04-08 10:41:30'),
(7, 1, 'Mnihla', '31500', '2025-04-08 10:41:30'),
(8, 2, 'Amdoun', '69183', '2025-04-08 10:41:30'),
(9, 2, 'Testour', '89463', '2025-04-08 10:41:30'),
(10, 2, 'Nefza', '54010', '2025-04-08 10:41:30'),
(11, 2, 'Béja Nord', '58475', '2025-04-08 10:41:30'),
(12, 2, 'Béja Sud', '32749', '2025-04-08 10:41:30'),
(13, 2, 'Goubellat', '75394', '2025-04-08 10:41:30'),
(14, 2, 'Medjez el Bab', '7264', '2025-04-08 10:41:30'),
(15, 2, 'Thibar', '18032', '2025-04-08 10:41:30'),
(16, 2, 'Teboursouk', '14373', '2025-04-08 10:41:30'),
(17, 3, 'Bou Mhel', '43530', '2025-04-08 10:41:30'),
(18, 3, 'El Mourouj', '94713', '2025-04-08 10:41:30'),
(19, 3, 'Hammam Chatt', '19563', '2025-04-08 10:41:30'),
(20, 3, 'Hammam Lif', '17085', '2025-04-08 10:41:30'),
(21, 3, 'Mornag', '88295', '2025-04-08 10:41:30'),
(22, 3, 'Megrine', '40001', '2025-04-08 10:41:30'),
(23, 3, 'Fouchena', '49749', '2025-04-08 10:41:30'),
(24, 3, 'Radès', '28881', '2025-04-08 10:41:30'),
(25, 3, 'Nouvelle Medina', '88381', '2025-04-08 10:41:30'),
(26, 3, 'Ben Arous', '67380', '2025-04-08 10:41:30'),
(27, 3, 'Ezzahra', '82910', '2025-04-08 10:41:30'),
(28, 3, 'Mohamadia', '30212', '2025-04-08 10:41:30'),
(29, 4, 'Jarzouna', '2461', '2025-04-08 10:41:30'),
(30, 4, 'Ras Jebel', '71050', '2025-04-08 10:41:30'),
(31, 4, 'Tinja', '60897', '2025-04-08 10:41:30'),
(32, 4, 'Bizerte Nord', '69010', '2025-04-08 10:41:30'),
(33, 4, 'Menzel Abderhaman', '44088', '2025-04-08 10:41:30'),
(34, 4, 'Menzel Bourguiba', '11364', '2025-04-08 10:41:30'),
(35, 4, 'Menzel Jemil', '43298', '2025-04-08 10:41:30'),
(36, 4, 'Rafraf', '51466', '2025-04-08 10:41:30'),
(37, 4, 'Mateur', '40489', '2025-04-08 10:41:30'),
(38, 4, 'Utique', '43355', '2025-04-08 10:41:30'),
(39, 4, 'Ghar el Melah', '3284', '2025-04-08 10:41:30'),
(40, 4, 'Sejenane', '21509', '2025-04-08 10:41:30'),
(41, 4, 'Bizerte Sud', '37142', '2025-04-08 10:41:30'),
(42, 4, 'Ghar El Melh', '69522', '2025-04-08 10:41:30'),
(43, 4, 'Joumine', '66616', '2025-04-08 10:41:30'),
(44, 4, 'Ghezala', '79648', '2025-04-08 10:41:30'),
(45, 4, 'Al Matlin', '78300', '2025-04-08 10:41:30'),
(46, 4, 'El Alia', '34352', '2025-04-08 10:41:30'),
(47, 5, 'El Hamma', '94402', '2025-04-08 10:41:30'),
(48, 5, 'Gabès Medina', '81167', '2025-04-08 10:41:30'),
(49, 5, 'Nouvelle Matmata', '19270', '2025-04-08 10:41:30'),
(50, 5, 'Matmata', '59934', '2025-04-08 10:41:30'),
(51, 5, 'Gabès Sud', '42791', '2025-04-08 10:41:30'),
(52, 5, 'Ghannouche', '69188', '2025-04-08 10:41:30'),
(53, 5, 'Mareth', '49594', '2025-04-08 10:41:30'),
(54, 5, 'El Metouia', '68114', '2025-04-08 10:41:30'),
(55, 5, 'Menzel Habib', '85626', '2025-04-08 10:41:30'),
(56, 5, 'Gabès Ouest', '88012', '2025-04-08 10:41:30'),
(57, 6, 'Sned', '37898', '2025-04-08 10:41:30'),
(58, 6, 'El Guettar', '80760', '2025-04-08 10:41:30'),
(59, 6, 'Redeyef', '36569', '2025-04-08 10:41:30'),
(60, 6, 'Moulares', '11498', '2025-04-08 10:41:30'),
(61, 6, 'El Ksar', '7381', '2025-04-08 10:41:30'),
(62, 6, 'Belkhir', '31408', '2025-04-08 10:41:30'),
(63, 6, 'Gafsa Nord', '18039', '2025-04-08 10:41:30'),
(64, 6, 'Gafsa Sud', '57437', '2025-04-08 10:41:30'),
(65, 6, 'Metlaoui', '4485', '2025-04-08 10:41:30'),
(66, 6, 'Sidi Aich', '22486', '2025-04-08 10:41:30'),
(67, 6, 'El Mdhilla', '95515', '2025-04-08 10:41:30'),
(68, 7, 'Balta Bou Aouene', '79409', '2025-04-08 10:41:30'),
(69, 7, 'Ghardimaou', '9333', '2025-04-08 10:41:30'),
(70, 7, 'Jendouba Nord', '34127', '2025-04-08 10:41:30'),
(71, 7, 'Oued Mliz', '36967', '2025-04-08 10:41:30'),
(72, 7, 'Tabarka', '37915', '2025-04-08 10:41:30'),
(73, 7, 'Ain Draham', '59060', '2025-04-08 10:41:30'),
(74, 7, 'Fernana', '48631', '2025-04-08 10:41:30'),
(75, 7, 'Jendouba', '57676', '2025-04-08 10:41:30'),
(76, 8, 'El Ala', '88672', '2025-04-08 10:41:30'),
(77, 8, 'Sbikha', '43329', '2025-04-08 10:41:30'),
(78, 8, 'Chebika', '62455', '2025-04-08 10:41:30'),
(79, 8, 'Nasrallah', '39321', '2025-04-08 10:41:30'),
(80, 8, 'Kairouan Nord', '62684', '2025-04-08 10:41:30'),
(81, 8, 'Bou Hajla', '64182', '2025-04-08 10:41:30'),
(82, 8, 'Haffouz', '87451', '2025-04-08 10:41:30'),
(83, 8, 'Hajeb El Ayoun', '52259', '2025-04-08 10:41:30'),
(84, 8, 'Oueslatia', '9911', '2025-04-08 10:41:30'),
(85, 8, 'Cherarda', '2269', '2025-04-08 10:41:30'),
(86, 8, 'Kairouan Sud', '78343', '2025-04-08 10:41:30'),
(87, 9, 'Sbeitla', '27358', '2025-04-08 10:41:30'),
(88, 9, 'Jediliane', '93541', '2025-04-08 10:41:30'),
(89, 9, 'Mejel Bel Abbes', '39324', '2025-04-08 10:41:30'),
(90, 9, 'Kasserine Sud', '15964', '2025-04-08 10:41:30'),
(91, 9, 'Haidra', '23378', '2025-04-08 10:41:30'),
(92, 9, 'El Ayoun', '42069', '2025-04-08 10:41:30'),
(93, 9, 'Feriana', '77209', '2025-04-08 10:41:30'),
(94, 9, 'Foussana', '15812', '2025-04-08 10:41:30'),
(95, 9, 'Hassi El Frid', '77937', '2025-04-08 10:41:30'),
(96, 9, 'Sbiba', '40645', '2025-04-08 10:41:30'),
(97, 9, 'Rohia', '95722', '2025-04-08 10:41:30'),
(98, 9, 'Thala', '21705', '2025-04-08 10:41:30'),
(99, 9, 'Ezzouhour', '63005', '2025-04-08 10:41:30'),
(100, 9, 'Kasserine Nord', '79408', '2025-04-08 10:41:30'),
(101, 10, 'Jemna', '93018', '2025-04-08 10:41:30'),
(102, 10, 'Kebili Nord', '93754', '2025-04-08 10:41:30'),
(103, 10, 'Souk El Ahad', '48405', '2025-04-08 10:41:30'),
(104, 10, 'El Golaa', '24050', '2025-04-08 10:41:30'),
(105, 10, 'Kebili Sud', '12825', '2025-04-08 10:41:30'),
(106, 10, 'Douz', '94623', '2025-04-08 10:41:30'),
(107, 10, 'El Faouar', '83112', '2025-04-08 10:41:30'),
(108, 11, 'Le Sers', '98851', '2025-04-08 10:41:30'),
(109, 11, 'Nebeur', '24947', '2025-04-08 10:41:30'),
(110, 11, 'El Kef Ouest', '65900', '2025-04-08 10:41:30'),
(111, 11, 'El Kef Est', '24149', '2025-04-08 10:41:30'),
(112, 11, 'Kalaat Sinane', '42197', '2025-04-08 10:41:30'),
(113, 11, 'Touiref', '70134', '2025-04-08 10:41:30'),
(114, 11, 'Dahmani', '76862', '2025-04-08 10:41:30'),
(115, 11, 'Menzel Salem', '88311', '2025-04-08 10:41:30'),
(116, 11, 'El Ksour', '7556', '2025-04-08 10:41:30'),
(117, 11, 'Jerissa', '85146', '2025-04-08 10:41:30'),
(118, 11, 'Tajerouine', '3608', '2025-04-08 10:41:30'),
(119, 11, 'Sakiet Sidi Youssef', '86567', '2025-04-08 10:41:30'),
(120, 11, 'Kalaa El Khasba', '59465', '2025-04-08 10:41:30'),
(121, 12, 'Salakta', '18880', '2025-04-08 10:41:30'),
(122, 12, 'Chorbane', '39965', '2025-04-08 10:41:30'),
(123, 12, 'Bou Merdes', '53590', '2025-04-08 10:41:30'),
(124, 12, 'Ouled Chamakh', '865', '2025-04-08 10:41:30'),
(125, 12, 'Hbira', '90184', '2025-04-08 10:41:30'),
(126, 12, 'Souassi', '46559', '2025-04-08 10:41:30'),
(127, 12, 'Ksour Essaf', '90415', '2025-04-08 10:41:30'),
(128, 12, 'Sidi Alouane', '37423', '2025-04-08 10:41:30'),
(129, 12, 'Zouila', '33589', '2025-04-08 10:41:30'),
(130, 12, 'Chebba', '7004', '2025-04-08 10:41:30'),
(131, 12, 'Mahdia', '28071', '2025-04-08 10:41:30'),
(132, 12, 'El Jem', '90543', '2025-04-08 10:41:30'),
(133, 12, 'Melloulèche', '69842', '2025-04-08 10:41:30'),
(134, 13, 'Oued Lill', '79842', '2025-04-08 10:41:30'),
(135, 13, 'Borj El Amri', '45238', '2025-04-08 10:41:30'),
(136, 13, 'El Battan', '8006', '2025-04-08 10:41:30'),
(137, 13, 'Manouba', '73787', '2025-04-08 10:41:30'),
(138, 13, 'Tebourba', '58270', '2025-04-08 10:41:30'),
(139, 13, 'Jedaida', '65891', '2025-04-08 10:41:30'),
(140, 13, 'Douar Hicher', '98685', '2025-04-08 10:41:30'),
(141, 13, 'Mornaguia', '76628', '2025-04-08 10:41:30'),
(142, 14, 'Ben Guerdane', '93076', '2025-04-08 10:41:30'),
(143, 14, 'Beni Khedache', '87712', '2025-04-08 10:41:30'),
(144, 14, 'Sidi Makhlouf', '77719', '2025-04-08 10:41:30'),
(145, 14, 'Medenine Sud', '39894', '2025-04-08 10:41:30'),
(146, 14, 'Midoun', '93235', '2025-04-08 10:41:30'),
(147, 14, 'Zarzis', '211', '2025-04-08 10:41:30'),
(148, 14, 'Houmet Essouk', '87739', '2025-04-08 10:41:30'),
(149, 14, 'Medenine Nord', '71946', '2025-04-08 10:41:30'),
(150, 14, 'Erriadh', '45044', '2025-04-08 10:41:30'),
(151, 14, 'Ajim', '23582', '2025-04-08 10:41:30'),
(152, 15, 'Zeramdine', '90081', '2025-04-08 10:41:30'),
(153, 15, 'Touza', '72262', '2025-04-08 10:41:30'),
(154, 15, 'Skanes', '57554', '2025-04-08 10:41:30'),
(155, 15, 'Sidi Ben Nour', '69265', '2025-04-08 10:41:30'),
(156, 15, 'Sahline', '91372', '2025-04-08 10:41:30'),
(157, 15, 'Lemta', '40679', '2025-04-08 10:41:30'),
(158, 15, 'Ksibet el Mediouni', '16860', '2025-04-08 10:41:30'),
(159, 15, 'Ksar Hellal', '43682', '2025-04-08 10:41:30'),
(160, 15, 'Jemmal', '36783', '2025-04-08 10:41:30'),
(161, 15, 'Ouardenine', '19192', '2025-04-08 10:41:30'),
(162, 15, 'Bekalta', '25010', '2025-04-08 10:41:30'),
(163, 15, 'Moknine', '48469', '2025-04-08 10:41:30'),
(164, 15, 'Monastir', '79530', '2025-04-08 10:41:30'),
(165, 15, 'Beni Hassane', '89603', '2025-04-08 10:41:30'),
(166, 15, 'Banbalah', '63295', '2025-04-08 10:41:30'),
(167, 15, 'Teboulba', '71752', '2025-04-08 10:41:30'),
(168, 15, 'Mesdour', '34364', '2025-04-08 10:41:30'),
(169, 15, 'Seïada', '1467', '2025-04-08 10:41:30'),
(170, 15, 'Menzel Kamel', '36654', '2025-04-08 10:41:30'),
(171, 16, 'El Maâmoura', '16824', '2025-04-08 10:41:30'),
(172, 16, 'Nabeul', '98957', '2025-04-08 10:41:30'),
(173, 16, 'Menzel Horr', '94689', '2025-04-08 10:41:30'),
(174, 16, 'Menzel Bouzelfa', '22325', '2025-04-08 10:41:30'),
(175, 16, 'Korbous', '74600', '2025-04-08 10:41:30'),
(176, 16, 'Korba', '32324', '2025-04-08 10:41:30'),
(177, 16, 'Kelibia', '14390', '2025-04-08 10:41:30'),
(178, 16, 'Bou Argoub', '53192', '2025-04-08 10:41:30'),
(179, 16, 'Dar Chaabane', '21167', '2025-04-08 10:41:30'),
(180, 16, 'Zaouiet Djedidi', '12571', '2025-04-08 10:41:30'),
(181, 16, 'Zriba', '56474', '2025-04-08 10:41:30'),
(182, 16, 'Azmour', '68299', '2025-04-08 10:41:30'),
(183, 16, 'Grombalia', '88777', '2025-04-08 10:41:30'),
(184, 16, 'El Mrezga', '86909', '2025-04-08 10:41:30'),
(185, 16, 'El Mida', '35460', '2025-04-08 10:41:30'),
(186, 16, 'El Haouaria', '26839', '2025-04-08 10:41:30'),
(187, 16, 'Tazerka', '50242', '2025-04-08 10:41:30'),
(188, 16, 'Takelsa', '83933', '2025-04-08 10:41:30'),
(189, 16, 'Soliman', '38856', '2025-04-08 10:41:30'),
(190, 16, 'Béni Khiar', '86266', '2025-04-08 10:41:30'),
(191, 16, 'Beni Khalled', '30228', '2025-04-08 10:41:30'),
(192, 16, 'Hammamet', '79705', '2025-04-08 10:41:30'),
(193, 16, 'Hammam El Ghezaz', '5744', '2025-04-08 10:41:30'),
(194, 16, 'Menzel Temime', '65294', '2025-04-08 10:41:30'),
(195, 17, 'Gremda', '76059', '2025-04-08 10:41:30'),
(196, 17, 'Sakiet Ezzit', '15923', '2025-04-08 10:41:30'),
(197, 17, 'Bir Ali Ben Khalifa', '40675', '2025-04-08 10:41:30'),
(198, 17, 'Mahras', '71208', '2025-04-08 10:41:30'),
(199, 17, 'Kerkenah', '40046', '2025-04-08 10:41:30'),
(200, 17, 'Sakiet Eddaier', '92353', '2025-04-08 10:41:30'),
(201, 17, 'El Amra', '21059', '2025-04-08 10:41:30'),
(202, 17, 'El Hencha', '95621', '2025-04-08 10:41:30'),
(203, 17, 'Ghraiba', '27275', '2025-04-08 10:41:30'),
(204, 17, 'Jebeniana', '72780', '2025-04-08 10:41:30'),
(205, 17, 'Mahras', '80683', '2025-04-08 10:41:30'),
(206, 17, 'Sfax Est', '27442', '2025-04-08 10:41:30'),
(207, 17, 'Sfax Ville', '3068', '2025-04-08 10:41:30'),
(208, 17, 'Agareb', '50568', '2025-04-08 10:41:30'),
(209, 17, 'Sfax Sud', '62077', '2025-04-08 10:41:30'),
(210, 17, 'Esskhira', '70037', '2025-04-08 10:41:30'),
(211, 17, 'Menzel Chaker', '9747', '2025-04-08 10:41:30'),
(212, 18, 'Mezzouna', '91645', '2025-04-08 10:41:30'),
(213, 18, 'Bir El Haffey', '60342', '2025-04-08 10:41:30'),
(214, 18, 'Mezzouna', '42156', '2025-04-08 10:41:30'),
(215, 18, 'Sidi Bouzid Ouest', '97139', '2025-04-08 10:41:30'),
(216, 18, 'Cebbala', '54048', '2025-04-08 10:41:30'),
(217, 18, 'Menzel Bouzaiene', '1143', '2025-04-08 10:41:30'),
(218, 18, 'Maknassy', '38778', '2025-04-08 10:41:30'),
(219, 18, 'Jilma', '79699', '2025-04-08 10:41:30'),
(220, 18, 'Regueb', '96734', '2025-04-08 10:41:30'),
(221, 18, 'Oued Haffouz', '69876', '2025-04-08 10:41:30'),
(222, 18, 'Souk Jedid', '27794', '2025-04-08 10:41:30'),
(223, 18, 'Ben Oun', '87844', '2025-04-08 10:41:30'),
(224, 18, 'Sidi Bouzid Est', '716', '2025-04-08 10:41:30'),
(225, 19, 'Bir Mcherga', '15883', '2025-04-08 10:41:30'),
(226, 19, 'Zaghouan', '8825', '2025-04-08 10:41:30'),
(227, 19, 'Saouef', '67948', '2025-04-08 10:41:30'),
(228, 19, 'El Fahs', '63058', '2025-04-08 10:41:30'),
(229, 19, 'Hammam Zriba', '46853', '2025-04-08 10:41:30'),
(230, 19, 'Ennadhour', '35576', '2025-04-08 10:41:30'),
(231, 20, 'Kalaa El Kebira', '697', '2025-04-08 10:41:30'),
(232, 20, 'Sidi Bou Ali', '9963', '2025-04-08 10:41:30'),
(233, 20, 'Sidi el Heni', '59722', '2025-04-08 10:41:30'),
(234, 20, 'Bou Ficha', '1945', '2025-04-08 10:41:30'),
(235, 20, 'Sousse Jaouhara', '29731', '2025-04-08 10:41:30'),
(236, 20, 'Sousse Ville', '89136', '2025-04-08 10:41:30'),
(237, 20, 'Port el Kantaoui', '80606', '2025-04-08 10:41:30'),
(238, 20, 'Msaken', '69373', '2025-04-08 10:41:30'),
(239, 20, 'Hergla', '97983', '2025-04-08 10:41:30'),
(240, 20, 'Hammam Sousse', '74234', '2025-04-08 10:41:30'),
(241, 20, 'Kalaa Essghira', '39759', '2025-04-08 10:41:30'),
(242, 20, 'Enfidha', '8121', '2025-04-08 10:41:30'),
(243, 20, 'Akouda', '77322', '2025-04-08 10:41:30'),
(244, 20, 'Kondar', '5879', '2025-04-08 10:41:30'),
(245, 20, 'Sousse Riadh', '44352', '2025-04-08 10:41:30'),
(246, 21, 'Remada', '53936', '2025-04-08 10:41:30'),
(247, 21, 'Dhehiba', '76090', '2025-04-08 10:41:30'),
(248, 21, 'Bir Lahmar', '73469', '2025-04-08 10:41:30'),
(249, 21, 'Tataouine Nord', '59265', '2025-04-08 10:41:30'),
(250, 21, 'Ghomrassen', '97781', '2025-04-08 10:41:30'),
(251, 21, 'Tataouine Sud', '96624', '2025-04-08 10:41:30'),
(252, 21, 'Smar', '21675', '2025-04-08 10:41:30'),
(253, 22, 'Tozeur', '10773', '2025-04-08 10:41:30'),
(254, 22, 'Hezoua', '78699', '2025-04-08 10:41:30'),
(255, 22, 'Tameghzah', '7395', '2025-04-08 10:41:30'),
(256, 22, 'Nefta', '45134', '2025-04-08 10:41:30'),
(257, 22, 'Degueche', '29312', '2025-04-08 10:41:30'),
(258, 22, 'Nefta', '79068', '2025-04-08 10:41:30'),
(259, 22, 'Chebika', '18738', '2025-04-08 10:41:30'),
(260, 23, 'El Kram', '64496', '2025-04-08 10:41:30'),
(261, 23, 'Ettahrir', '5914', '2025-04-08 10:41:30'),
(262, 23, 'Tunis', '79887', '2025-04-08 10:41:30'),
(263, 23, 'Essijoumi', '84635', '2025-04-08 10:41:30'),
(264, 23, 'Sidi Hassine', '90230', '2025-04-08 10:41:30'),
(265, 23, 'La Mohammedia', '43440', '2025-04-08 10:41:30'),
(266, 23, 'Sidi Bou Saïd', '98342', '2025-04-08 10:41:30'),
(267, 23, 'Lac 0', '31268', '2025-04-08 10:41:30'),
(268, 23, 'Lac 1', '51987', '2025-04-08 10:41:30'),
(269, 23, 'El Menzah', '52023', '2025-04-08 10:41:30'),
(270, 23, 'Bab Bhar', '28801', '2025-04-08 10:41:30'),
(271, 23, 'El Hrairia', '60917', '2025-04-08 10:41:30'),
(272, 23, 'Bab Souika', '24842', '2025-04-08 10:41:30'),
(273, 23, 'Carthage', '95760', '2025-04-08 10:41:30'),
(274, 23, 'Ezzouhour', '98856', '2025-04-08 10:41:30'),
(275, 23, 'Jebel Jelloud', '21553', '2025-04-08 10:41:30'),
(276, 23, 'Sidi El Bachir', '86881', '2025-04-08 10:41:30'),
(277, 23, 'Lac 2', '37167', '2025-04-08 10:41:30'),
(278, 23, 'La Goulette', '54306', '2025-04-08 10:41:30'),
(279, 23, 'El Omrane', '44349', '2025-04-08 10:41:30'),
(280, 23, 'El Omrane Superieur', '14746', '2025-04-08 10:41:30'),
(281, 23, 'El Ouerdia', '80348', '2025-04-08 10:41:30'),
(282, 23, 'El Kabbaria', '77072', '2025-04-08 10:41:30'),
(283, 23, 'La Medina', '43959', '2025-04-08 10:41:30'),
(284, 23, 'Cité El Khadra', '50351', '2025-04-08 10:41:30'),
(285, 23, 'La Marsa', '8288', '2025-04-08 10:41:30'),
(286, 23, 'Le Bardo', '69801', '2025-04-08 10:41:30'),
(287, 24, 'Bir Mcherga', '15883', '2025-04-08 10:41:30'),
(288, 24, 'Zaghouan', '8825', '2025-04-08 10:41:30'),
(289, 24, 'Saouef', '67948', '2025-04-08 10:41:30'),
(290, 24, 'El Fahs', '63058', '2025-04-08 10:41:30'),
(291, 24, 'Hammam Zriba', '46853', '2025-04-08 10:41:30'),
(292, 24, 'Ennadhour', '35576', '2025-04-08 10:41:30');

-- --------------------------------------------------------

--
-- Table structure for table `client_fees`
--

CREATE TABLE `client_fees` (
  `id` int(30) NOT NULL,
  `user_id` int(30) NOT NULL,
  `hd_fee` float DEFAULT 0,
  `return_hd_fee` float DEFAULT 0,
  `hd_extra_fees` float DEFAULT 0,
  `pudo_fee` float DEFAULT 0,
  `return_pudo_fee` float DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client_fees`
--

INSERT INTO `client_fees` (`id`, `user_id`, `hd_fee`, `return_hd_fee`, `hd_extra_fees`, `pudo_fee`, `return_pudo_fee`, `date_created`, `date_updated`) VALUES
(3, 6, 0.004, 1, 12, 12, 12, '2025-04-08 11:29:22', NULL),
(4, 7, 0.004, 1, 12, 12, 12, '2025-04-08 11:29:23', NULL),
(5, 8, 0.004, 1, 12, 12, 12, '2025-04-08 11:29:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `client_meta`
--

CREATE TABLE `client_meta` (
  `id` int(30) NOT NULL,
  `user_id` int(30) NOT NULL,
  `marker` varchar(50) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `tax_number` varchar(255) DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `mail` varchar(254) DEFAULT NULL,
  `rib` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `beneficiary_name` varchar(255) DEFAULT NULL,
  `max_weight` float DEFAULT 0,
  `dashboard_type` tinyint(1) DEFAULT 1,
  `withdraw_3_percent` tinyint(1) DEFAULT 0,
  `preferred_payment_methods` text DEFAULT NULL,
  `delivery_check` text DEFAULT NULL,
  `relay_points` text DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client_meta`
--

INSERT INTO `client_meta` (`id`, `user_id`, `marker`, `company_name`, `tax_number`, `contact_person`, `state`, `city`, `mail`, `rib`, `bank_name`, `beneficiary_name`, `max_weight`, `dashboard_type`, `withdraw_3_percent`, `preferred_payment_methods`, `delivery_check`, `relay_points`, `date_created`, `date_updated`) VALUES
(3, 6, NULL, 'ZEEZE', '12', 'DDD', '12', '123', 'BSM@gmail.com', '123456789', 'DFS', 'DSSSD', 12, 2, 1, 'Virement', '1', 'Array', '2025-04-08 11:29:22', NULL),
(4, 7, NULL, 'ZEEZE', '12', 'DDD', '12', '123', 'BSM@gmail.com', '123456789', 'DFS', 'DSSSD', 12, 2, 1, 'Virement', '1', 'Array', '2025-04-08 11:29:23', NULL),
(5, 8, NULL, 'ZEEZE', '12', 'DDD', '12', '123', 'BSM@gmail.com', '123456789', 'DFS', 'DSSSD', 12, 2, 1, 'Virement', '1', 'Array', '2025-04-08 11:29:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(30) NOT NULL,
  `client_id` int(30) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(254) DEFAULT NULL,
  `contact` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `city_id` int(30) NOT NULL,
  `state_id` int(30) NOT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(30) NOT NULL,
  `user_id` int(30) NOT NULL,
  `log_type` varchar(30) NOT NULL,
  `log_action` text NOT NULL,
  `log_details` text NOT NULL,
  `log_timestamp` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logs`
--

INSERT INTO `logs` (`id`, `user_id`, `log_type`, `log_action`, `log_details`, `log_timestamp`) VALUES
(1, 1, 'system', 'System initialization', 'Logs table created', '2025-04-04 21:47:47'),
(2, 1, 'login', 'Admin login', 'Administrator logged into the system', '2025-04-04 21:47:47');

-- --------------------------------------------------------

--
-- Table structure for table `manifests`
--

CREATE TABLE `manifests` (
  `id` int(30) NOT NULL,
  `manifest_code` varchar(50) NOT NULL,
  `driver_id` int(30) DEFAULT NULL,
  `vehicle_id` int(30) DEFAULT NULL,
  `route` text NOT NULL,
  `date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=draft, 1=active, 2=completed',
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `manifests`
--

INSERT INTO `manifests` (`id`, `manifest_code`, `driver_id`, `vehicle_id`, `route`, `date`, `notes`, `status`, `date_created`, `date_updated`) VALUES
(1, 'MNF-00001', NULL, 5, 'City Center to North District', '2024-11-28', 'Regular delivery route', 2, '2024-11-28 11:39:59', NULL),
(2, 'MNF-00002', NULL, 5, 'Downtown to East District', '2024-11-30', 'Express delivery', 2, '2024-11-30 13:21:24', NULL),
(3, 'MNF-00003', NULL, 5, 'South District to West District', '2024-12-04', 'Special handling required', 2, '2024-12-04 12:48:07', NULL),
(4, 'MNF-00004', NULL, 5, 'Multiple Districts Delivery', '2025-01-14', 'High priority deliveries', 1, '2025-01-14 13:25:52', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `manifest_items`
--

CREATE TABLE `manifest_items` (
  `id` int(30) NOT NULL,
  `manifest_id` int(30) NOT NULL,
  `parcel_id` int(30) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=collected, 1=in-transit, 2=delivered',
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `manifest_items`
--

INSERT INTO `manifest_items` (`id`, `manifest_id`, `parcel_id`, `status`, `date_created`) VALUES
(2, 2, 2, 2, '2025-04-07 19:24:44'),
(3, 3, 3, 2, '2025-04-07 19:24:44'),
(5, 4, 2, 1, '2025-04-07 19:24:44'),
(6, 4, 3, 1, '2025-04-07 19:24:44'),
(7, 4, 4, 1, '2025-04-07 19:24:44');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `message`, `created_at`) VALUES
(4, 1, 'hjvj', '2025-04-07 16:37:36');

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` int(30) NOT NULL,
  `transaction_id` int(30) DEFAULT NULL,
  `parcel_id` int(30) DEFAULT NULL,
  `name` varchar(128) DEFAULT NULL,
  `content` varchar(510) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `size_id` int(1) DEFAULT NULL,
  `weight` decimal(10,2) DEFAULT 0.00,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `package_sizes`
--

CREATE TABLE `package_sizes` (
  `id` int(1) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(200) NOT NULL,
  `max_weight` decimal(10,2) DEFAULT 0.00,
  `dimensions` varchar(50) DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `package_sizes`
--

INSERT INTO `package_sizes` (`id`, `name`, `description`, `max_weight`, `dimensions`, `date_created`) VALUES
(1, 'Small', 'Small package (10x10), Max 1Kg', 1.00, '10x10', '2025-04-07 20:10:49'),
(2, 'Medium', 'Medium package (20x20), Max 2Kg', 2.00, '20x20', '2025-04-07 20:10:49'),
(3, 'Large', 'Large package (30x30), Max 3Kg', 3.00, '30x30', '2025-04-07 20:10:49');

-- --------------------------------------------------------

--
-- Table structure for table `parcels`
--

CREATE TABLE `parcels` (
  `id` int(30) NOT NULL,
  `client_id` int(30) DEFAULT NULL,
  `transaction_id` int(30) DEFAULT NULL,
  `reference_number` varchar(100) NOT NULL,
  `sender_name` text NOT NULL,
  `sender_address` text NOT NULL,
  `sender_city` varchar(100) DEFAULT NULL,
  `sender_state` varchar(100) DEFAULT NULL,
  `sender_contact` text NOT NULL,
  `recipient_name` text NOT NULL,
  `recipient_address` text NOT NULL,
  `recipient_city` varchar(100) DEFAULT NULL,
  `recipient_state` varchar(100) DEFAULT NULL,
  `recipient_contact` text NOT NULL,
  `type` int(1) NOT NULL COMMENT '1 = Deliver, 2=Pickup',
  `delivery_type` varchar(50) DEFAULT 'Standard Delivery',
  `parcel_type` varchar(50) DEFAULT NULL,
  `from_branch_id` varchar(30) NOT NULL,
  `to_branch_id` varchar(30) NOT NULL,
  `weight` varchar(100) NOT NULL,
  `height` varchar(100) NOT NULL,
  `width` varchar(100) NOT NULL,
  `length` varchar(100) NOT NULL,
  `price` float NOT NULL,
  `status` int(2) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `priority` varchar(20) DEFAULT NULL,
  `special_instructions` text DEFAULT NULL,
  `is_return` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parcels`
--

INSERT INTO `parcels` (`id`, `client_id`, `transaction_id`, `reference_number`, `sender_name`, `sender_address`, `sender_city`, `sender_state`, `sender_contact`, `recipient_name`, `recipient_address`, `recipient_city`, `recipient_state`, `recipient_contact`, `type`, `delivery_type`, `parcel_type`, `from_branch_id`, `to_branch_id`, `weight`, `height`, `width`, `length`, `price`, `status`, `date_created`, `priority`, `special_instructions`, `is_return`) VALUES
(2, NULL, NULL, '1006088122460', 'John Smith', 'Sample', NULL, NULL, '+123456', 'Claire Blake', 'Sample', NULL, NULL, 'Sample', 2, 'Standard Delivery', NULL, '1', '3', '30kg', '12in', '12in', '15in', 2500, 4, '2020-11-26 16:46:03', NULL, NULL, 0),
(3, NULL, NULL, '1001329047574', 'John Smith', 'Sample', NULL, NULL, '+123456', 'Claire Blake', 'Sample', NULL, NULL, 'Sample', 2, 'Standard Delivery', NULL, '1', '3', '20Kg', '10in', '10in', '10in', 1500, 2, '2020-11-26 16:46:03', NULL, NULL, 0),
(4, NULL, NULL, '1003688795622', 'Claire Blake', 'Sample', NULL, NULL, '+123456', 'John Smith', 'Sample Address', NULL, NULL, '+12345', 2, 'Standard Delivery', NULL, '4', '1', '23kg', '12in', '12in', '15in', 1900, 0, '2020-11-27 13:52:14', NULL, NULL, 0),
(5, NULL, NULL, '897856905844', 'Claire Blake', 'Sample', NULL, NULL, '+123456', 'John Smith', 'Sample Address', NULL, NULL, '+12345', 2, 'Standard Delivery', NULL, '4', '1', '30kg', '10in', '10in', '10in', 1450, 0, '2020-11-27 13:52:14', NULL, NULL, 0),
(6, NULL, NULL, '505604168988', 'John Smith', 'Sample', NULL, NULL, '+123456', 'Sample', 'Sample', NULL, NULL, '+12345', 1, 'Standard Delivery', NULL, '1', '', '23kg', '12in', '12in', '15in', 25, 1, '2020-11-27 14:06:42', NULL, NULL, 0),
(7, NULL, NULL, 'TEST-RETURN-001', 'Test Sender', 'Test Sender Address', NULL, NULL, '+1234567890', 'Test Recipient', 'Test Recipient Address', NULL, NULL, '+0987654321', 1, 'Standard Delivery', NULL, '1', '2', '5kg', '10cm', '10cm', '10cm', 15, 9, '2025-04-08 12:03:52', NULL, NULL, 1),
(8, NULL, NULL, 'TEST-RETURN-001', 'Test Sender', 'Test Sender Address', NULL, NULL, '+1234567890', 'Test Recipient', 'Test Recipient Address', NULL, NULL, '+0987654321', 1, 'Standard Delivery', NULL, '1', '2', '5kg', '10cm', '10cm', '10cm', 15, 9, '2025-04-08 12:05:24', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `parcel_tracks`
--

CREATE TABLE `parcel_tracks` (
  `id` int(30) NOT NULL,
  `parcel_id` int(30) NOT NULL,
  `status` int(2) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parcel_tracks`
--

INSERT INTO `parcel_tracks` (`id`, `parcel_id`, `status`, `date_created`) VALUES
(1, 2, 1, '2020-11-27 09:53:27'),
(2, 3, 1, '2020-11-27 09:55:17'),
(3, 1, 1, '2020-11-27 10:28:01'),
(4, 1, 2, '2020-11-27 10:28:10'),
(5, 1, 3, '2020-11-27 10:28:16'),
(6, 1, 4, '2020-11-27 11:05:03'),
(7, 1, 5, '2020-11-27 11:05:17'),
(8, 1, 7, '2020-11-27 11:05:26'),
(9, 3, 2, '2020-11-27 11:05:41'),
(10, 6, 1, '2020-11-27 14:06:57');

-- --------------------------------------------------------

--
-- Table structure for table `relay_points`
--

CREATE TABLE `relay_points` (
  `id` int(30) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `city_id` int(30) NOT NULL,
  `state_id` int(30) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `contact_number` varchar(50) DEFAULT NULL,
  `opening_hours` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0 = inactive, 1 = active',
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` int(30) NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(10) DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `name`, `code`, `date_created`) VALUES
(1, 'Ariana', '12', '2025-04-08 10:41:30'),
(2, 'Béja', '31', '2025-04-08 10:41:30'),
(3, 'Ben Arous', '13', '2025-04-08 10:41:30'),
(4, 'Bizerte', '23', '2025-04-08 10:41:30'),
(5, 'Gabès', '81', '2025-04-08 10:41:30'),
(6, 'Gafsa', '71', '2025-04-08 10:41:30'),
(7, 'Jendouba', '32', '2025-04-08 10:41:30'),
(8, 'Kairouan', '41', '2025-04-08 10:41:30'),
(9, 'Kasserine', '42', '2025-04-08 10:41:30'),
(10, 'Kebili', '73', '2025-04-08 10:41:30'),
(11, 'Le Kef', '33', '2025-04-08 10:41:30'),
(12, 'Mahdia', '53', '2025-04-08 10:41:30'),
(13, 'Manouba', '14', '2025-04-08 10:41:30'),
(14, 'Médenine', '82', '2025-04-08 10:41:30'),
(15, 'Monastir', '52', '2025-04-08 10:41:30'),
(16, 'Nabeul', '21', '2025-04-08 10:41:30'),
(17, 'Sfax', '61', '2025-04-08 10:41:30'),
(18, 'Sidi Bouzid', '43', '2025-04-08 10:41:30'),
(19, 'Siliana', '34', '2025-04-08 10:41:30'),
(20, 'Sousse', '51', '2025-04-08 10:41:30'),
(21, 'Tataouine', '83', '2025-04-08 10:41:30'),
(22, 'Tozeur', '72', '2025-04-08 10:41:30'),
(23, 'Tunis', '11', '2025-04-08 10:41:30'),
(24, 'Zaghouan', '22', '2025-04-08 10:41:30');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(30) NOT NULL,
  `name` text NOT NULL,
  `email` varchar(200) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `cover_img` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `name`, `email`, `contact`, `address`, `cover_img`) VALUES
(1, 'Courier Management System', 'info@sample.comm', '+6948 8542 623', '2102  Caldwell Road, Rochester, New York, 14608', '');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(30) NOT NULL,
  `reference_number` varchar(100) NOT NULL,
  `client_id` int(30) DEFAULT NULL,
  `is_home_delivery` tinyint(1) DEFAULT 1,
  `is_exchange` tinyint(1) DEFAULT 0,
  `sender_name` varchar(255) NOT NULL,
  `sender_email` varchar(254) DEFAULT NULL,
  `sender_contact` varchar(255) NOT NULL,
  `sender_address` varchar(255) NOT NULL,
  `sender_state_id` int(30) NOT NULL,
  `sender_city_id` int(30) NOT NULL,
  `receiver_name` varchar(255) NOT NULL,
  `receiver_email` varchar(254) DEFAULT NULL,
  `receiver_contact` varchar(255) NOT NULL,
  `receiver_contact_2` varchar(255) DEFAULT NULL,
  `receiver_address` varchar(255) NOT NULL,
  `receiver_state_id` int(30) NOT NULL,
  `receiver_city_id` int(30) NOT NULL,
  `from_branch_id` int(30) DEFAULT NULL,
  `to_relay_point_id` int(30) DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=pending, 1=processed, 2=completed',
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(30) NOT NULL,
  `username` varchar(200) NOT NULL,
  `firstname` varchar(200) NOT NULL,
  `lastname` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password` text NOT NULL,
  `type` tinyint(1) NOT NULL DEFAULT 2 COMMENT '1 = admin, 2 = client, 3 = staff',
  `branch_id` int(30) DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `firstname`, `lastname`, `email`, `contact`, `address`, `password`, `type`, `branch_id`, `date_created`) VALUES
(1, '', 'Administrator', '', 'admin@admin.com', NULL, NULL, '0192023a7bbd73250516f069df18b500', 1, 0, '2020-11-26 10:57:04'),
(6, 'AZERTY', 'bassem', 'naser', 'admin@admin.com', '122', 'SDS', '0192023a7bbd73250516f069df18b500', 2, NULL, '2025-04-08 11:29:22'),
(7, 'AZERTY', 'bassem', 'naser', 'admin@admin.com', '122', 'SDS', '0192023a7bbd73250516f069df18b500', 2, NULL, '2025-04-08 11:29:23'),
(8, 'AZERTY', 'bassem', 'naser', 'admin@admin.com', '122', 'SDS', '0192023a7bbd73250516f069df18b500', 2, NULL, '2025-04-08 11:29:24');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` int(30) NOT NULL,
  `reference_number` varchar(100) NOT NULL,
  `vehicle_type` varchar(50) NOT NULL,
  `vehicle_model` varchar(50) NOT NULL,
  `plate_number` varchar(50) NOT NULL,
  `driver_id` int(30) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Active, 0 = Inactive',
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `reference_number`, `vehicle_type`, `vehicle_model`, `plate_number`, `driver_id`, `status`, `date_created`) VALUES
(5, 'VEH-8NCH14EVVY', 'aaaaaa', 'aaaaa', '123', 2, 1, '2025-04-04 23:49:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_city_state` (`state_id`);

--
-- Indexes for table `client_fees`
--
ALTER TABLE `client_fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_client_fees_user` (`user_id`);

--
-- Indexes for table `client_meta`
--
ALTER TABLE `client_meta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_client_meta_user` (`user_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_contact_client` (`client_id`),
  ADD KEY `fk_contact_city` (`city_id`),
  ADD KEY `fk_contact_state` (`state_id`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manifests`
--
ALTER TABLE `manifests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_manifest_driver` (`driver_id`),
  ADD KEY `fk_manifest_vehicle` (`vehicle_id`);

--
-- Indexes for table `manifest_items`
--
ALTER TABLE `manifest_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_manifest_item_manifest` (`manifest_id`),
  ADD KEY `fk_manifest_item_parcel` (`parcel_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_package_parcel` (`parcel_id`);

--
-- Indexes for table `package_sizes`
--
ALTER TABLE `package_sizes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parcels`
--
ALTER TABLE `parcels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_parcel_client` (`client_id`),
  ADD KEY `fk_parcel_transaction` (`transaction_id`);

--
-- Indexes for table `parcel_tracks`
--
ALTER TABLE `parcel_tracks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `relay_points`
--
ALTER TABLE `relay_points`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_relay_city` (`city_id`),
  ADD KEY `fk_relay_state` (`state_id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_transaction_client` (`client_id`),
  ADD KEY `fk_transaction_sender_state` (`sender_state_id`),
  ADD KEY `fk_transaction_sender_city` (`sender_city_id`),
  ADD KEY `fk_transaction_receiver_state` (`receiver_state_id`),
  ADD KEY `fk_transaction_receiver_city` (`receiver_city_id`),
  ADD KEY `fk_transaction_branch` (`from_branch_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=293;

--
-- AUTO_INCREMENT for table `client_fees`
--
ALTER TABLE `client_fees`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `client_meta`
--
ALTER TABLE `client_meta`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `manifests`
--
ALTER TABLE `manifests`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `manifest_items`
--
ALTER TABLE `manifest_items`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `package_sizes`
--
ALTER TABLE `package_sizes`
  MODIFY `id` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `parcels`
--
ALTER TABLE `parcels`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `parcel_tracks`
--
ALTER TABLE `parcel_tracks`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `relay_points`
--
ALTER TABLE `relay_points`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cities`
--
ALTER TABLE `cities`
  ADD CONSTRAINT `fk_city_state` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `client_fees`
--
ALTER TABLE `client_fees`
  ADD CONSTRAINT `fk_client_fees_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `client_meta`
--
ALTER TABLE `client_meta`
  ADD CONSTRAINT `fk_client_meta_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `fk_contact_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`),
  ADD CONSTRAINT `fk_contact_client` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_contact_state` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`);

--
-- Constraints for table `manifests`
--
ALTER TABLE `manifests`
  ADD CONSTRAINT `fk_manifest_driver` FOREIGN KEY (`driver_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_manifest_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `manifest_items`
--
ALTER TABLE `manifest_items`
  ADD CONSTRAINT `fk_manifest_item_manifest` FOREIGN KEY (`manifest_id`) REFERENCES `manifests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_manifest_item_parcel` FOREIGN KEY (`parcel_id`) REFERENCES `parcels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `packages`
--
ALTER TABLE `packages`
  ADD CONSTRAINT `fk_package_parcel` FOREIGN KEY (`parcel_id`) REFERENCES `parcels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `parcels`
--
ALTER TABLE `parcels`
  ADD CONSTRAINT `fk_parcel_client` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_parcel_transaction` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `relay_points`
--
ALTER TABLE `relay_points`
  ADD CONSTRAINT `fk_relay_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`),
  ADD CONSTRAINT `fk_relay_state` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_transaction_branch` FOREIGN KEY (`from_branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_transaction_client` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_transaction_receiver_city` FOREIGN KEY (`receiver_city_id`) REFERENCES `cities` (`id`),
  ADD CONSTRAINT `fk_transaction_receiver_state` FOREIGN KEY (`receiver_state_id`) REFERENCES `states` (`id`),
  ADD CONSTRAINT `fk_transaction_sender_city` FOREIGN KEY (`sender_city_id`) REFERENCES `cities` (`id`),
  ADD CONSTRAINT `fk_transaction_sender_state` FOREIGN KEY (`sender_state_id`) REFERENCES `states` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
