-- phpMyAdmin SQL Dump
-- version 2.11.6
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: May 07, 2025 at 04:56 AM
-- Server version: 5.0.51
-- PHP Version: 5.2.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `flood_alert`
--

-- --------------------------------------------------------

--
-- Table structure for table `dam_admin`
--

CREATE TABLE `dam_admin` (
  `username` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `dam_admin`
--

INSERT INTO `dam_admin` (`username`, `password`) VALUES
('admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `dam_alert`
--

CREATE TABLE `dam_alert` (
  `id` int(11) NOT NULL,
  `damid` int(11) NOT NULL,
  `dam` varchar(30) NOT NULL,
  `height` double NOT NULL,
  `dtime` timestamp NOT NULL default CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `dam_alert`
--

INSERT INTO `dam_alert` (`id`, `damid`, `dam`, `height`, `dtime`) VALUES
(1, 2, 'Mullai Periyar', 162, '2023-05-17 06:02:28'),
(2, 1, 'Mettur Dam', 107, '2023-05-17 06:02:33'),
(3, 1, 'Mettur Dam', 114, '2023-05-17 06:04:34'),
(4, 2, 'Mullai Periyar', 170, '2023-05-17 06:14:22'),
(5, 1, 'Mettur Dam', 110, '2023-05-18 19:08:55'),
(6, 1, 'Mettur Dam', 111, '2024-05-05 20:33:23'),
(7, 1, 'Mettur Dam', 110, '2024-05-05 20:39:36'),
(8, 2, 'Mullai Periyar', 168, '2024-05-05 20:47:56'),
(9, 2, 'Mullai Periyar', 162, '2024-05-05 20:49:44'),
(10, 2, 'Mullai Periyar', 167, '2024-05-05 20:50:41'),
(11, 1, 'Mettur Dam', 107, '2024-05-05 20:51:31'),
(12, 1, 'Mettur Dam', 110, '2024-05-05 20:51:43'),
(13, 2, 'Mullai Periyar', 169, '2024-05-05 20:55:56'),
(14, 1, 'Mettur Dam', 107, '2024-05-05 20:59:32'),
(15, 1, 'Mettur Dam', 106, '2024-05-05 21:04:13'),
(16, 1, 'Mettur Dam', 113, '2024-05-05 21:05:20'),
(17, 1, 'Mettur Dam', 111, '2024-05-05 21:10:51'),
(18, 2, 'Mullai Periyar', 162, '2024-05-05 21:20:23'),
(19, 2, 'Mullai Periyar', 167, '2024-05-05 21:25:52'),
(20, 1, 'Mettur Dam', 110, '2024-05-05 21:29:58'),
(21, 1, 'Mettur Dam', 110, '2024-05-05 21:33:28'),
(22, 1, 'Mettur Dam', 108, '2024-05-05 21:37:46'),
(23, 1, 'Mettur Dam', 107, '2024-05-05 21:38:04'),
(24, 2, 'Mullai Periyar', 168, '2024-05-05 21:40:22'),
(25, 1, 'Mettur Dam', 111, '2024-05-05 21:42:16'),
(26, 2, 'Mullai Periyar', 165, '2025-05-01 07:26:49'),
(27, 2, 'Mullai Periyar', 164, '2025-05-01 07:27:05');

-- --------------------------------------------------------

--
-- Table structure for table `dam_data`
--

CREATE TABLE `dam_data` (
  `id` int(11) NOT NULL,
  `bcode` varchar(20) collate utf8_unicode_ci NOT NULL,
  `uname` varchar(20) collate utf8_unicode_ci NOT NULL,
  `pass` varchar(20) collate utf8_unicode_ci NOT NULL,
  `value1` varchar(20) collate utf8_unicode_ci NOT NULL,
  `page1` int(11) NOT NULL,
  `mobile` bigint(20) NOT NULL,
  `dam_level` int(11) NOT NULL,
  `rain_level` int(11) NOT NULL,
  `temp_min` int(11) NOT NULL,
  `temp_max` int(11) NOT NULL,
  `humidity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `dam_data`
--

INSERT INTO `dam_data` (`id`, `bcode`, `uname`, `pass`, `value1`, `page1`, `mobile`, `dam_level`, `rain_level`, `temp_min`, `temp_max`, `humidity`) VALUES
(1, 'C296', 'sanjai', '1234', '', 0, 9894442716, 11, 30, 30, 40, 60);

-- --------------------------------------------------------

--
-- Table structure for table `dam_details`
--

CREATE TABLE `dam_details` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `mobile` bigint(20) NOT NULL,
  `email` varchar(40) NOT NULL,
  `location` varchar(50) NOT NULL,
  `photo` varchar(50) NOT NULL,
  `height` double NOT NULL,
  `storage` double NOT NULL,
  `av_height` double NOT NULL,
  `sms_st` int(11) NOT NULL,
  `name1` varchar(20) NOT NULL,
  `mobile1` bigint(20) NOT NULL,
  `name2` varchar(20) NOT NULL,
  `mobile2` bigint(20) NOT NULL,
  `name3` varchar(20) NOT NULL,
  `mobile3` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `dam_details`
--

INSERT INTO `dam_details` (`id`, `name`, `mobile`, `email`, `location`, `photo`, `height`, `storage`, `av_height`, `sms_st`, `name1`, `mobile1`, `name2`, `mobile2`, `name3`, `mobile3`) VALUES
(1, 'Mettur Dam', 9638527415, '', 'Mettur', 'D1mettur dam.jpg', 120, 94.4, 118, 1, 'Gugan', 8952263321, 'Shahul', 9963758424, 'Vijay', 7542258655),
(2, 'Mullai Periyar', 8952452232, '', 'Kerala', 'D2mullaperiyar dam.jpg', 176, 10.56, 175, 1, 'Vignesh', 8574151526, 'Arjun', 9647755125, 'Sathish', 8874555412);

-- --------------------------------------------------------

--
-- Table structure for table `dam_user`
--

CREATE TABLE `dam_user` (
  `id` int(11) NOT NULL,
  `name` varchar(20) collate utf8_unicode_ci NOT NULL,
  `mobile` bigint(20) NOT NULL,
  `email` varchar(40) collate utf8_unicode_ci NOT NULL,
  `uname` varchar(20) collate utf8_unicode_ci NOT NULL,
  `pass` varchar(20) collate utf8_unicode_ci NOT NULL,
  `user` varchar(20) collate utf8_unicode_ci NOT NULL,
  `status` int(11) NOT NULL,
  `dam_id` int(11) NOT NULL,
  `name2` varchar(20) collate utf8_unicode_ci NOT NULL,
  `mobile2` bigint(20) NOT NULL,
  `name3` varchar(20) collate utf8_unicode_ci NOT NULL,
  `mobile3` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `dam_user`
--

INSERT INTO `dam_user` (`id`, `name`, `mobile`, `email`, `uname`, `pass`, `user`, `status`, `dam_id`, `name2`, `mobile2`, `name3`, `mobile3`) VALUES
(1, 'Dharun', 9894442716, 'dharun@gmail.com', 'dharun', '1234', 'sanjai', 1, 1, '', 0, '', 0);
