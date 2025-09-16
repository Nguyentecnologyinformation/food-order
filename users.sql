-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th9 16, 2025 lúc 08:24 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `food_order`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Test User', 'test@example.com', '$2y$10$QjzDh4LTJ1/tmB4tFknByuBoG6uDHXXdbzP7k6a4gQ1LFCvAKuZCO', '2025-09-14 10:09:38'),
(2, 'dgrxxxxdx', 'duc@gmail.com', '$2y$10$cHr1vSVvRl4M9g8/nVSH5e0.EqtUmbp4kaDmOYt9gvuUKq3Jxl1Gu', '2025-09-14 10:10:44'),
(3, 'Nguyễn Duy Anh', 'duyanh@gmail.com', '$2y$10$z/mTPPDpEhcQNA61MfQdFutPcxK6jQ5Dcu3rWkY6yffVH2D.yNXTa', '2025-09-14 10:25:05'),
(4, 'Ngô Gia Huy', 'ngohuy@gmail.com', '$2y$10$AkRWK72fw/h1bHBfqKl01Os.sujzJVAdkxuI0rsv6GkNxX2.LavJS', '2025-09-15 06:25:34'),
(5, 'admin', 'admin@gmail.com', '$2y$10$ENWzC0H9quX0xlKKFHI2x.vy1YRA34q1h6xzLd08LzY/eFd1EbJpO', '2025-09-15 06:26:43'),
(6, 'Nguyễn Duy Đức', 'ducdb@gmail.com', '$2y$10$gFvDizXVPEOv2.R0TaOiUuxEnWTFxXXgo6VeEvqSu080lUGxm2w9a', '2025-09-16 06:00:22');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
