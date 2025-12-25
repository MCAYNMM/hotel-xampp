-- phpMyAdmin SQL Dump (modified for XAMPP)
-- Database: `hotel`
-- Host: 127.0.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET NAMES utf8mb4 */;

DROP DATABASE IF EXISTS `hotel`;
CREATE DATABASE `hotel` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `hotel`;

-- --------------------------------------------------------
-- Table structure for table `emp_login`
-- --------------------------------------------------------
CREATE TABLE `emp_login` (
  `empid` int(100) NOT NULL AUTO_INCREMENT,
  `Emp_Email` varchar(50) NOT NULL,
  `Emp_Password` varchar(50) NOT NULL,
  PRIMARY KEY (`empid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `emp_login` (`empid`, `Emp_Email`, `Emp_Password`) VALUES
(1, 'admin@hotel.com', '1234');

-- --------------------------------------------------------
-- Table structure for table `payment`
-- --------------------------------------------------------
CREATE TABLE `payment` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `Name` varchar(30) NOT NULL,
  `Email` varchar(30) NOT NULL,
  `RoomType` varchar(30) NOT NULL,
  `Bed` varchar(30) NOT NULL,
  `NoofRoom` int(30) NOT NULL,
  `cin` date NOT NULL,
  `cout` date NOT NULL,
  `noofdays` int(30) NOT NULL,
  `roomtotal` double(8,2) NOT NULL,
  `bedtotal` double(8,2) NOT NULL,
  `meal` varchar(30) NOT NULL,
  `mealtotal` double(8,2) NOT NULL,
  `finaltotal` double(8,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `payment`
(`id`, `Name`, `Email`, `RoomType`, `Bed`, `NoofRoom`, `cin`, `cout`, `noofdays`,
 `roomtotal`, `bedtotal`, `meal`, `mealtotal`, `finaltotal`)
VALUES
(1, 'Nguyen Van A', 'nguyenvana@gmail.com', 'Phong Don', 'Giuong Don', 1,
 '2025-01-01', '2025-01-03', 2, 1500000.00, 0.00, 'Chi phong', 0.00, 1500000.00);

-- --------------------------------------------------------
-- Table structure for table `room`
-- --------------------------------------------------------
CREATE TABLE `room` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `type` varchar(50) NOT NULL,
  `bedding` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `room` (`id`, `type`, `bedding`) VALUES
(1, 'Phong Cao Cap', 'Giuong Don'),
(2, 'Phong Cao Cap', 'Giuong Doi'),
(3, 'Phong Sang Trong', 'Giuong Don'),
(4, 'Phong Sang Trong', 'Giuong Doi'),
(5, 'Nha Nghi', 'Giuong Don');

-- --------------------------------------------------------
-- Table structure for table `roombook`
-- --------------------------------------------------------
CREATE TABLE `roombook` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `Name` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Country` varchar(30) NOT NULL,
  `Phone` varchar(30) NOT NULL,
  `RoomType` varchar(30) NOT NULL,
  `Bed` varchar(30) NOT NULL,
  `Meal` varchar(30) NOT NULL,
  `NoofRoom` varchar(30) NOT NULL,
  `cin` date NOT NULL,
  `cout` date NOT NULL,
  `nodays` int(50) NOT NULL,
  `stat` varchar(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `roombook`
(`id`, `Name`, `Email`, `Country`, `Phone`, `RoomType`, `Bed`, `Meal`,
 `NoofRoom`, `cin`, `cout`, `nodays`, `stat`)
VALUES
(1, 'Nguyen Van A', 'nguyenvana@gmail.com', 'Viet Nam', '0905123456',
 'Phong Don', 'Giuong Don', 'Chi phong', '1',
 '2025-01-01', '2025-01-03', 2, 'Da xac nhan');

-- --------------------------------------------------------
-- Table structure for table `signup`
-- --------------------------------------------------------
CREATE TABLE `signup` (
  `UserID` int(100) NOT NULL AUTO_INCREMENT,
  `Username` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Password` varchar(50) NOT NULL,
  PRIMARY KEY (`UserID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `signup` (`UserID`, `Username`, `Email`, `Password`) VALUES
(1, 'Nguyen Van B', 'nguyenvanb@gmail.com', '123');

-- --------------------------------------------------------
-- Table structure for table `staff`
-- --------------------------------------------------------
CREATE TABLE `staff` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  `work` varchar(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `staff` (`id`, `name`, `work`) VALUES
(1, 'Nguyen Minh Quan', 'Quan ly'),
(2, 'Tran Van Nam', 'Dau bep'),
(3, 'Le Thi Hoa', 'Le tan');

COMMIT;
