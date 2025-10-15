-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 22, 2025 at 05:07 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.0.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `superhero_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `powers`
--

CREATE TABLE `powers` (
  `id` int(11) NOT NULL,
  `power_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `powers`
--

INSERT INTO `powers` (`id`, `power_name`) VALUES
(1, 'Thunder'),
(2, 'Hammer'),
(3, 'Technology'),
(4, 'Flying'),
(5, 'Strength'),
(6, 'Laser Eyes'),
(7, 'Martial Arts'),
(8, 'Intelligence'),
(9, 'Lasso'),
(10, 'Shield'),
(11, 'sarung'),
(12, 'kaen sarung'),
(13, 'aku bisa berbohong'),
(14, 'ea'),
(15, 'kolla inii'),
(16, 'bisa hiber'),
(17, 'punyab nyak mantan');

-- --------------------------------------------------------

--
-- Table structure for table `superheroes`
--

CREATE TABLE `superheroes` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `real_name` varchar(100) DEFAULT NULL,
  `origin` varchar(100) DEFAULT NULL,
  `team_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `superheroes`
--

INSERT INTO `superheroes` (`id`, `name`, `real_name`, `origin`, `team_id`) VALUES
(8, 'Iron Man', 'Tony Stark', 'California', 4),
(9, 'Wolverine', 'Logan', 'Canada', 5),
(10, 'Storm', 'Ororo Munroe', 'Kenya', 5),
(11, 'Hulk', 'Bruce Banner', 'Dayton', 4),
(12, 'Thor', 'Thor Odinson', 'Asgard', 4),
(13, 'Iron Man', 'Tony Stark', 'Earth', 4),
(14, 'Superman', 'Clark Kent', 'Krypton', 6),
(15, 'Batman', 'Bruce Wayne', 'Earth', 6),
(16, 'Wonder Woman', 'Diana Prince', 'Themyscira', 6),
(18, 'adi', 'adi maulana', 'burgenville', 8),
(19, 'Thor', 'Thor Odinson', 'Asgard', 4),
(20, 'Iron Man', 'Tony Stark', 'Earth', 4),
(21, 'Superman', 'Clark Kent', 'Krypton', 6),
(22, 'Batman', 'Bruce Wayne', 'Earth', 6),
(23, 'Wonder Woman', 'Diana Prince', 'Themyscira', 6);

-- --------------------------------------------------------

--
-- Table structure for table `superhero_powers`
--

CREATE TABLE `superhero_powers` (
  `superhero_id` int(11) NOT NULL,
  `power_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `superhero_powers`
--

INSERT INTO `superhero_powers` (`superhero_id`, `power_id`) VALUES
(8, 12),
(9, 13),
(10, 14),
(11, 15),
(12, 1),
(12, 2),
(13, 3),
(13, 4),
(14, 4),
(14, 5),
(14, 6),
(15, 7),
(15, 8),
(16, 5),
(16, 9),
(16, 10),
(18, 17),
(19, 1),
(19, 2),
(20, 3),
(20, 4),
(21, 4),
(21, 5),
(21, 6),
(22, 7),
(22, 8),
(23, 5),
(23, 9),
(23, 10);

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` int(11) NOT NULL,
  `team_name` varchar(100) NOT NULL,
  `base_location` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`id`, `team_name`, `base_location`) VALUES
(4, 'Avengers', 'New York'),
(5, 'X-Men', 'Xavier School'),
(6, 'Justice League', 'Metropolis'),
(7, 'api', 'initalkshow'),
(8, 'plpp', 'muhammdiyah');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'admin'),
(2, 'hilman', '202cb962ac59075b964b07152d234b70', 'user'),
(3, 'qwe', '76d80224611fc919a5d54f0ff9fba446', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `powers`
--
ALTER TABLE `powers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `superheroes`
--
ALTER TABLE `superheroes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `team_id` (`team_id`);

--
-- Indexes for table `superhero_powers`
--
ALTER TABLE `superhero_powers`
  ADD PRIMARY KEY (`superhero_id`,`power_id`),
  ADD KEY `power_id` (`power_id`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `powers`
--
ALTER TABLE `powers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `superheroes`
--
ALTER TABLE `superheroes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `superheroes`
--
ALTER TABLE `superheroes`
  ADD CONSTRAINT `superheroes_ibfk_1` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`);

--
-- Constraints for table `superhero_powers`
--
ALTER TABLE `superhero_powers`
  ADD CONSTRAINT `superhero_powers_ibfk_1` FOREIGN KEY (`superhero_id`) REFERENCES `superheroes` (`id`),
  ADD CONSTRAINT `superhero_powers_ibfk_2` FOREIGN KEY (`power_id`) REFERENCES `powers` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
