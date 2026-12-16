-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 16, 2026 lúc 07:14 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `hotel_db`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bookings`
--

CREATE TABLE `bookings` (
  `BookingID` int(11) NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `RoomType` varchar(100) NOT NULL,
  `CheckIn` date NOT NULL,
  `CheckOut` date NOT NULL,
  `Guests` int(11) NOT NULL,
  `SpecialRequest` text DEFAULT NULL,
  `Status` varchar(30) DEFAULT 'Pending',
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `CustomerID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `bookings`
--

INSERT INTO `bookings` (`BookingID`, `FullName`, `Phone`, `Email`, `RoomType`, `CheckIn`, `CheckOut`, `Guests`, `SpecialRequest`, `Status`, `CreatedAt`, `CustomerID`) VALUES
(1, 'Nguyễn Duy Toàn', '0368725756', 'nt318587@gmail.com', 'Deluxe', '2026-12-10', '2026-12-11', 1, '', 'Confirmed', '2026-12-09 05:15:02', NULL),
(2, 'Nguyễn Duy Toàn', '0368725756', 'nt862664@gmail.com', 'Suite', '2026-12-12', '2026-12-14', 1, '', 'Pending', '2026-12-09 05:17:03', NULL),
(3, 'Nguyễn Duy Toàn', '0368725756', 'nt318587@gmail.com', 'Superior', '2026-12-19', '2026-12-24', 1, '', 'Pending', '2026-12-09 05:19:52', NULL),
(4, 'Nguyễn Duy Toàn', '0368725756', 'nt318587@gmail.com', 'Superior', '2026-12-18', '2026-12-26', 1, '', 'Pending', '2026-12-16 06:10:26', NULL),
(5, 'Nguyễn Duy Toàn', '0368725756', 'nt318587@gmail.com', 'Superior', '2026-12-18', '2026-12-26', 1, '', 'Pending', '2026-12-16 06:10:34', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `customers`
--

CREATE TABLE `customers` (
  `CustomerID` int(11) NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Avatar` varchar(255) DEFAULT NULL,
  `RoleID` int(11) NOT NULL DEFAULT 2,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `customers`
--

INSERT INTO `customers` (`CustomerID`, `FullName`, `Username`, `Email`, `Password`, `Phone`, `Address`, `Avatar`, `RoleID`, `CreatedAt`) VALUES
(1, 'Nguyen Van An', 'nguyenvanan', 'an@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0987654321', 'Ha Noi', '', 2, '2026-12-09 05:50:03'),
(2, 'Tran Thi Binh', 'tranthibinh', 'binh@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0912345678', 'Hai Duong', '', 2, '2026-12-09 05:50:03'),
(3, 'Admin Hotel', 'admin', 'admin@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901234567', 'Ha Noi', '', 1, '2026-12-09 05:50:03'),
(4, 'dsfg', 'abc', 'abc@gmail.com', '$2y$10$IEXxG8pmxnMGZNBBaILRGeI1BWUGOpz3TWatWETeUxdsXknFdkE9C', '1234567890', 'sdfghs', 'Ảnh chụp màn hình 2026-10-03 213841.png', 2, '2026-12-16 06:07:56');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `rooms`
--

CREATE TABLE `rooms` (
  `RoomID` int(11) NOT NULL,
  `RoomNumber` varchar(30) NOT NULL,
  `RoomType` varchar(50) NOT NULL,
  `Price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `Capacity` int(11) NOT NULL DEFAULT 1,
  `Status` enum('Available','Occupied','Maintenance') NOT NULL DEFAULT 'Available',
  `Description` text DEFAULT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`BookingID`),
  ADD KEY `fk_booking_customer` (`CustomerID`);

--
-- Chỉ mục cho bảng `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`CustomerID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Chỉ mục cho bảng `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`RoomID`),
  ADD UNIQUE KEY `RoomNumber` (`RoomNumber`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `bookings`
--
ALTER TABLE `bookings`
  MODIFY `BookingID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `customers`
--
ALTER TABLE `customers`
  MODIFY `CustomerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `rooms`
--
ALTER TABLE `rooms`
  MODIFY `RoomID` int(11) NOT NULL AUTO_INCREMENT;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_booking_customer` FOREIGN KEY (`CustomerID`) REFERENCES `customers` (`CustomerID`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
