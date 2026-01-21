-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th1 21, 2026 lúc 09:43 AM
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
-- Cơ sở dữ liệu: `lab11_suppliers`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `supplier_name` varchar(120) NOT NULL,
  `tax_code` varchar(30) DEFAULT NULL,
  `contact_name` varchar(120) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `suppliers`
--

INSERT INTO `suppliers` (`id`, `supplier_name`, `tax_code`, `contact_name`, `phone`, `address`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Công ty TNHH Thiết bị Minh Phát', '0101234567', 'Nguyễn Văn Minh', '0909123456', 'Hà Nội', 1, '2026-01-21 14:42:19', NULL),
(2, 'Công ty CP Thương mại An Phú', '0202345678', 'Trần Thị Lan', '0912345678', 'Hải Phòng', 1, '2026-01-21 14:42:19', NULL),
(3, 'Nhà cung cấp Hoàng Long', '0303456789', 'Lê Hoàng Long', '0987654321', 'TP Hồ Chí Minh', 1, '2026-01-21 14:42:19', NULL),
(4, 'Công ty TNHH Dịch vụ Đại Việt', '0404567890', 'Phạm Quốc Việt', '0934567890', 'Đà Nẵng', 1, '2026-01-21 14:42:19', '2026-01-21 15:00:20'),
(5, 'Cửa hàng Phân phối Nam Á', '0505678901', 'Võ Thị Hạnh', '0978123456', 'Cần Thơ', 1, '2026-01-21 14:42:19', NULL);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tax_code` (`tax_code`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
