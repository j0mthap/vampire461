-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 01, 2025 at 09:54 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vampire_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `data`
--

CREATE TABLE `data` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `aircraft_no` varchar(10) NOT NULL,
  `problem` text NOT NULL,
  `fm_name` varchar(50) NOT NULL,
  `solution` text DEFAULT NULL,
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `data`
--

INSERT INTO `data` (`id`, `date`, `aircraft_no`, `problem`, `fm_name`, `solution`, `note`) VALUES
(10, '2025-07-29', '157', '- STRAP ASS. RH. BATT. ชำรุด (24-20-10)', 'name1', NULL, 'FCU เหลือ 0.5 ชม.'),
(11, '2025-08-01', '151', '- Harness ที่นั่งขวาชำรุด', 'name1', NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `loginfm`
--

CREATE TABLE `loginfm` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loginfm`
--

INSERT INTO `loginfm` (`id`, `name`, `password`) VALUES
(1, 'name1', '123');

-- --------------------------------------------------------

--
-- Table structure for table `loginmechanic`
--

CREATE TABLE `loginmechanic` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loginmechanic`
--

INSERT INTO `loginmechanic` (`id`, `name`, `password`) VALUES
(1, 'name2', '456');

-- --------------------------------------------------------

--
-- Table structure for table `record`
--

CREATE TABLE `record` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `aircraft_no` varchar(10) NOT NULL,
  `problem` text NOT NULL,
  `solution` text DEFAULT NULL,
  `mechanic_name` varchar(50) NOT NULL,
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `record`
--

INSERT INTO `record` (`id`, `date`, `aircraft_no`, `problem`, `solution`, `mechanic_name`, `note`) VALUES
(2, '2025-07-30', '151', '- RH GEN Fail', 'R/R GCU RH.', 'name2', ''),
(3, '2025-07-30', '159', '- จุดอัดไขล้อ Main RH. ไม่มี', 'ใส่จุกอัดไขเรียบร้อย', 'name2', ''),
(4, '2025-07-31', '153', '- LH. Tq. indictor ส่าย 2-3%', '- R/R Tq. Ind. LH.', 'name2', 'นำ Tq. Ind. มาจากเครื่อง 157 RH.'),
(5, '2025-07-31', '159', '- RH. Aileron control collumn หลวมคลอน (มากกว่า 30 ํ)', '- A/J Aileron cable ตามเกณฑ์ 145+-10\r\nวัดค่าความตึงด้วย cable tension', 'name2', 'cable tension S/N \r\n6635-00-530\r\ncalibrate \r\nเมื่อ 12 มี.ค. 68');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data`
--
ALTER TABLE `data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loginfm`
--
ALTER TABLE `loginfm`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `loginmechanic`
--
ALTER TABLE `loginmechanic`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `record`
--
ALTER TABLE `record`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data`
--
ALTER TABLE `data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `loginfm`
--
ALTER TABLE `loginfm`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `loginmechanic`
--
ALTER TABLE `loginmechanic`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `record`
--
ALTER TABLE `record`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
