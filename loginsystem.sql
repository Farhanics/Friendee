-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 28, 2026 at 05:00 PM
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
-- Database: `loginsystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `sender_email` varchar(100) NOT NULL,
  `reciever_email` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `sender_email`, `reciever_email`, `status`) VALUES
(45, 'drshahidimran@gmail.com', 'noman@gmail.com', 'Approve'),
(46, 'thisemailnois01@gmail.com', 'noman@gmail.com', 'Approve'),
(48, 'imrankhan@gmail.com', 'thisemailnois01@gmail.com', 'Approve'),
(49, 'imrankhan@gmail.com', 'noman@gmail.com', 'Approve'),
(51, 'imrankhan@gmail.com', 'drshahidimran@gmail.com', 'Pending'),
(52, 'imrankhan@gmail.com', 'elonmusk@gmail.com', 'Pending'),
(53, 'imrankhan@gmail.com', 'billgates@gmail.com', 'Pending'),
(54, 'imrankhan@gmail.com', 'donaldtrump@gmail.com', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE `signup` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `pic` varchar(100) NOT NULL,
  `phonenumber` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `signup`
--

INSERT INTO `signup` (`id`, `name`, `email`, `password`, `pic`, `phonenumber`) VALUES
(31, 'Farhan Arshad', 'thisemailnois01@gmail.com', '1', 'pics/Farhan.jpeg', '923074664488'),
(32, 'Noman Khan', 'noman@gmail.com', '1', 'pics/noman.jpeg', '923001090085'),
(33, 'Chomu', 'Chomu@gmail.com', '1', 'pics/chomu.jpeg', '923081196060'),
(34, 'Dr. Shahid Imran', 'drshahidimran@gmail.com', '1', 'pics/Dr.shahid.jpeg', '923070000000'),
(35, 'Elon Musk', 'elonmusk@gmail.com', '12', 'pics/elonmusk.webp', '923070000000'),
(36, 'Bill Gates', 'billgates@gmail.com', '1', 'pics/billgates.webp', '923070000000'),
(37, 'Donald Trump', 'donaldtrump@gmail.com', '1', 'pics/trump.webp', '923070000000'),
(38, 'Imran Khan', 'imrankhan@gmail.com', '1', 'pics/imrankhan.jpg', '923070000000');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `signup`
--
ALTER TABLE `signup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `signup`
--
ALTER TABLE `signup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
