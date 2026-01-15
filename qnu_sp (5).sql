-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th1 15, 2026 lúc 09:57 AM
-- Phiên bản máy phục vụ: 10.4.22-MariaDB
-- Phiên bản PHP: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `qnu_sp`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khoa`
--

CREATE TABLE `khoa` (
  `id` int(11) NOT NULL,
  `ma_khoa` varchar(20) NOT NULL,
  `ten_khoa` varchar(100) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Đang đổ dữ liệu cho bảng `khoa`
--

INSERT INTO `khoa` (`id`, `ma_khoa`, `ten_khoa`, `mo_ta`, `created_at`) VALUES
(1, '', 'Tài chính – Ngân hàng 1', 'Nguyễn Văn Anh', '2026-01-13 10:18:46'),
(2, '105113', 'Công nghệ thông tin', 'Trần Thị Lành', '2026-01-13 10:22:13'),
(3, '19630', 'Kinh tế', 'Hồ Văn Linh', '2026-01-13 10:24:44'),
(4, '116321', 'QTKD', 'Nguyen Thi Hien', '2026-01-14 10:39:43'),
(5, '1023513', 'Sư phạm', 'Minh Nguyệt', '2026-01-15 14:28:59');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_phong`
--

CREATE TABLE `lich_phong` (
  `id` int(11) NOT NULL,
  `phong_id` int(11) NOT NULL,
  `ngay` date NOT NULL,
  `ca` enum('Sáng','Chiều','Tối') NOT NULL,
  `gio_bat_dau` time DEFAULT NULL,
  `gio_ket_thuc` time DEFAULT NULL,
  `loai` enum('Chính khóa','Học bù','Sự kiện') DEFAULT 'Chính khóa',
  `ghi_chu` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Đang đổ dữ liệu cho bảng `lich_phong`
--

INSERT INTO `lich_phong` (`id`, `phong_id`, `ngay`, `ca`, `gio_bat_dau`, `gio_ket_thuc`, `loai`, `ghi_chu`) VALUES
(1, 61, '2026-01-13', 'Sáng', '07:00:00', '20:45:00', 'Chính khóa', NULL),
(2, 61, '2026-01-13', 'Sáng', '01:43:00', '11:43:00', 'Chính khóa', NULL),
(3, 61, '2026-01-15', 'Sáng', '11:45:00', '12:45:00', 'Chính khóa', NULL),
(4, 61, '2026-01-15', 'Sáng', '11:51:00', '10:51:00', 'Chính khóa', NULL),
(5, 61, '2026-01-15', 'Sáng', '07:00:00', '09:40:00', 'Chính khóa', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_dung_phong`
--

CREATE TABLE `lich_su_dung_phong` (
  `id` int(11) NOT NULL,
  `phong_id` int(11) NOT NULL,
  `ngay` date NOT NULL,
  `ca` enum('Sáng','Chiều','Tối') NOT NULL,
  `gio_bat_dau` time NOT NULL,
  `gio_ket_thuc` time NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lop`
--

CREATE TABLE `lop` (
  `id` int(11) NOT NULL,
  `ten_lop` varchar(100) NOT NULL,
  `khoa_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Đang đổ dữ liệu cho bảng `lop`
--

INSERT INTO `lop` (`id`, `ten_lop`, `khoa_id`, `created_at`) VALUES
(2, 'CNTT46A', 2, '2026-01-13 11:39:22'),
(3, 'Kế toán doanh nghiệp', 4, '2026-01-14 10:40:03'),
(4, 'Sư phạm Toán học K46', 5, '2026-01-15 14:29:25'),
(5, 'Sư phạm Tin học K46', 5, '2026-01-15 14:29:37'),
(6, 'Sư phạm Vật lý K46', 5, '2026-01-15 14:29:50');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phong_hoc`
--

CREATE TABLE `phong_hoc` (
  `id` int(11) NOT NULL,
  `toa_id` int(11) NOT NULL,
  `tang` int(11) NOT NULL,
  `ten_phong` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Đang đổ dữ liệu cho bảng `phong_hoc`
--

INSERT INTO `phong_hoc` (`id`, `toa_id`, `tang`, `ten_phong`) VALUES
(61, 1, 1, '101'),
(62, 1, 1, '102'),
(63, 1, 1, '103'),
(64, 1, 1, '104'),
(65, 1, 1, '105'),
(66, 1, 1, '106'),
(67, 1, 1, '107'),
(68, 1, 1, '108'),
(69, 1, 1, '109'),
(70, 1, 1, '110'),
(71, 1, 2, '201'),
(72, 1, 2, '202'),
(73, 1, 2, '203'),
(74, 1, 2, '204'),
(75, 1, 2, '205'),
(76, 1, 2, '206'),
(77, 1, 2, '207'),
(78, 1, 2, '208'),
(79, 1, 2, '209'),
(80, 1, 2, '210'),
(81, 1, 3, '301'),
(82, 1, 3, '302'),
(83, 1, 3, '303'),
(84, 1, 3, '304'),
(85, 1, 3, '305'),
(86, 1, 3, '306'),
(87, 1, 3, '307'),
(88, 1, 3, '308'),
(89, 1, 3, '309'),
(90, 1, 3, '310'),
(91, 2, 1, '101'),
(92, 2, 1, '102'),
(93, 2, 1, '103'),
(94, 2, 1, '104'),
(95, 2, 1, '105'),
(96, 2, 1, '106'),
(97, 2, 1, '107'),
(98, 2, 1, '108'),
(99, 2, 1, '109'),
(100, 2, 1, '110'),
(101, 2, 2, '201'),
(102, 2, 2, '202'),
(103, 2, 2, '203'),
(104, 2, 2, '204'),
(105, 2, 2, '205'),
(106, 2, 2, '206'),
(107, 2, 2, '207'),
(108, 2, 2, '208'),
(109, 2, 2, '209'),
(110, 2, 2, '210'),
(111, 2, 3, '301'),
(112, 2, 3, '302'),
(113, 2, 3, '303'),
(114, 2, 3, '304'),
(115, 2, 3, '305'),
(116, 2, 3, '306'),
(117, 2, 3, '307'),
(118, 2, 3, '308'),
(119, 2, 3, '309'),
(120, 2, 3, '310');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `support_requests`
--

CREATE TABLE `support_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tieu_de` varchar(255) NOT NULL,
  `noi_dung` text NOT NULL,
  `loai` enum('Học vụ','Học phí','Cơ sở vật chất','Khác') NOT NULL,
  `trang_thai` enum('Chờ xử lý','Đang xử lý','Đã xử lý') DEFAULT 'Chờ xử lý',
  `created_at` datetime DEFAULT current_timestamp(),
  `phan_hoi` text DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Đang đổ dữ liệu cho bảng `support_requests`
--

INSERT INTO `support_requests` (`id`, `user_id`, `tieu_de`, `noi_dung`, `loai`, `trang_thai`, `created_at`, `phan_hoi`, `updated_at`) VALUES
(1, 9, 'Thắc mắc điểm', 'Cần xem lại điểm quá trình', 'Học vụ', 'Đã xử lý', '2026-01-13 15:31:04', 'zc', '2026-01-14 01:01:00'),
(2, 9, 'Thắc mắc điểm', 'Cần xem lại điểm quá trình', 'Học vụ', 'Đã xử lý', '2026-01-13 15:31:08', 'Oke em', '2026-01-14 01:00:55'),
(3, 9, 'Thắc mắc điểm', 'Cần xem lại điểm quá trình', 'Học vụ', 'Đã xử lý', '2026-01-13 15:31:37', NULL, '2026-01-14 01:00:51'),
(4, 9, '11', '11', 'Học vụ', 'Đã xử lý', '2026-01-13 15:38:52', NULL, '2026-01-14 01:00:51'),
(5, 9, 'Thắc mắc điểm quân sự', 'Em muốn biết điểm quá trình', 'Học vụ', 'Đã xử lý', '2026-01-13 23:42:09', 'Em lên phòng 81 tòa 15T gặp cô để biết chi tiết hơn nhé.', '2026-01-15 14:34:57'),
(6, 9, '11111111111111', 'aaaaaaaaaaaaaa', 'Học phí', 'Đã xử lý', '2026-01-14 01:02:00', 'Cô đã xem thông báo và điều chỉnh lại\r\n', '2026-01-14 01:15:32');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thong_bao`
--

CREATE TABLE `thong_bao` (
  `id` int(11) NOT NULL,
  `tieu_de` varchar(255) DEFAULT NULL,
  `noi_dung` text DEFAULT NULL,
  `loai` enum('Công văn','Nghỉ học','Thi cử','Khác') DEFAULT NULL,
  `pham_vi` enum('toan_truong','khoa') DEFAULT NULL,
  `khoa_id` int(11) DEFAULT NULL,
  `ngay_gui` datetime DEFAULT current_timestamp(),
  `nguoi_gui` int(11) DEFAULT NULL,
  `file_dinh_kem` varchar(255) DEFAULT NULL,
  `muc_do` varchar(20) NOT NULL DEFAULT 'Bình thường',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Đang đổ dữ liệu cho bảng `thong_bao`
--

INSERT INTO `thong_bao` (`id`, `tieu_de`, `noi_dung`, `loai`, `pham_vi`, `khoa_id`, `ngay_gui`, `nguoi_gui`, `file_dinh_kem`, `muc_do`, `created_at`) VALUES
(1, 'a11111', 'à1', 'Công văn', 'toan_truong', NULL, '2026-01-14 07:31:51', NULL, '1768350711_LPT.pdf', 'Bình thường', '2026-01-14 09:39:30'),
(2, 'TH', 'à', 'Công văn', 'toan_truong', NULL, '2026-01-14 07:32:08', NULL, '1768350728_LPT.pdf', 'Bình thường', '2026-01-14 07:32:08'),
(3, '123', '12', 'Công văn', 'toan_truong', NULL, '2026-01-14 13:32:03', NULL, NULL, 'Bình thường', '2026-01-14 13:32:03'),
(4, 'thoong bao doi lich hoc ki 2', 'xem file sau', 'Công văn', 'toan_truong', NULL, '2026-01-14 14:01:42', NULL, '1768374102_2-CTĐT SP Tin hoc_ 2022.pdf', 'Bình thường', '2026-01-14 14:01:42');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thong_bao_da_xem`
--

CREATE TABLE `thong_bao_da_xem` (
  `thong_bao_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `da_xem` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `toa_nha`
--

CREATE TABLE `toa_nha` (
  `id` int(11) NOT NULL,
  `ten_toa` varchar(20) NOT NULL,
  `so_tang` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Đang đổ dữ liệu cho bảng `toa_nha`
--

INSERT INTO `toa_nha` (`id`, `ten_toa`, `so_tang`) VALUES
(1, 'A1', 3),
(2, 'A2', 3),
(3, 'A3', 3),
(4, 'A4', 3),
(5, 'A5', 3),
(6, 'A6', 3),
(7, 'A7', 3),
(8, 'A8', 3);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `mssv` varchar(20) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `ho_ten` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin_khoa','user','super_admin') DEFAULT 'user',
  `khoa_id` int(11) DEFAULT NULL,
  `lop_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `mssv`, `username`, `password`, `ho_ten`, `email`, `role`, `khoa_id`, `lop_id`, `created_at`) VALUES
(2, NULL, 'admin1', 'admin123', NULL, NULL, 'super_admin', NULL, NULL, '2026-01-13 00:30:54'),
(3, '4651130023', 'abc', '$2y$10$Z8KX0fjPkQ5h7zVVEYYh2.TTyMOBix/sWVFvUcsZR5DOTeHvhcrZS', 'Lê Phương Thảo', NULL, 'user', 2, 2, '2026-01-13 10:47:09'),
(9, '4551120021', '4551120021', '090905', 'Lan Ngọc', NULL, 'user', 2, 2, '2026-01-13 11:00:49'),
(10, '4651130101', 'sv0101', '123456', 'Nguyễn Văn A', NULL, 'user', 2, 2, '2026-01-13 11:57:35'),
(11, '4651130102', 'sv0102', '123456', 'Trần Thị B', NULL, 'user', 2, 2, '2026-01-13 11:57:35'),
(12, '4651130103', 'sv0103', '123456', 'Lê Văn C', NULL, 'user', 2, 2, '2026-01-13 11:57:35'),
(13, '4651130104', 'sv0104', '123456', 'Phạm Thị D', NULL, 'user', 2, 2, '2026-01-13 11:57:35'),
(14, '4555123', '4555123', '123456', 'Lê Phương Thảo', 'phuongthaontp05@gmail.com', 'user', 2, 2, '2026-01-14 10:28:19'),
(16, '455123', '455123', '$2y$10$hpZ2dA47ErPBx/svPqZPOOhtQbjLpg9fXvyALYvW25..UgFshF9/m', 'Hà Mỹ Linh', 'lethiphucthinhlop9a2@gmail.com', 'user', 4, 3, '2026-01-14 13:22:11');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `khoa`
--
ALTER TABLE `khoa`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `lich_phong`
--
ALTER TABLE `lich_phong`
  ADD PRIMARY KEY (`id`),
  ADD KEY `phong_id` (`phong_id`);

--
-- Chỉ mục cho bảng `lich_su_dung_phong`
--
ALTER TABLE `lich_su_dung_phong`
  ADD PRIMARY KEY (`id`),
  ADD KEY `phong_id` (`phong_id`);

--
-- Chỉ mục cho bảng `lop`
--
ALTER TABLE `lop`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_lop_khoa` (`khoa_id`);

--
-- Chỉ mục cho bảng `phong_hoc`
--
ALTER TABLE `phong_hoc`
  ADD PRIMARY KEY (`id`),
  ADD KEY `toa_id` (`toa_id`);

--
-- Chỉ mục cho bảng `support_requests`
--
ALTER TABLE `support_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `thong_bao_da_xem`
--
ALTER TABLE `thong_bao_da_xem`
  ADD PRIMARY KEY (`thong_bao_id`,`user_id`);

--
-- Chỉ mục cho bảng `toa_nha`
--
ALTER TABLE `toa_nha`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `mssv` (`mssv`),
  ADD KEY `khoa_id` (`khoa_id`),
  ADD KEY `lop_id` (`lop_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `khoa`
--
ALTER TABLE `khoa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `lich_phong`
--
ALTER TABLE `lich_phong`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `lich_su_dung_phong`
--
ALTER TABLE `lich_su_dung_phong`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `lop`
--
ALTER TABLE `lop`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `phong_hoc`
--
ALTER TABLE `phong_hoc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT cho bảng `support_requests`
--
ALTER TABLE `support_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `toa_nha`
--
ALTER TABLE `toa_nha`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `lich_phong`
--
ALTER TABLE `lich_phong`
  ADD CONSTRAINT `lich_phong_ibfk_1` FOREIGN KEY (`phong_id`) REFERENCES `phong_hoc` (`id`);

--
-- Các ràng buộc cho bảng `lich_su_dung_phong`
--
ALTER TABLE `lich_su_dung_phong`
  ADD CONSTRAINT `lich_su_dung_phong_ibfk_1` FOREIGN KEY (`phong_id`) REFERENCES `phong_hoc` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `lop`
--
ALTER TABLE `lop`
  ADD CONSTRAINT `fk_lop_khoa` FOREIGN KEY (`khoa_id`) REFERENCES `khoa` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `lop_ibfk_1` FOREIGN KEY (`khoa_id`) REFERENCES `khoa` (`id`);

--
-- Các ràng buộc cho bảng `phong_hoc`
--
ALTER TABLE `phong_hoc`
  ADD CONSTRAINT `phong_hoc_ibfk_1` FOREIGN KEY (`toa_id`) REFERENCES `toa_nha` (`id`);

--
-- Các ràng buộc cho bảng `support_requests`
--
ALTER TABLE `support_requests`
  ADD CONSTRAINT `support_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Các ràng buộc cho bảng `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`khoa_id`) REFERENCES `khoa` (`id`),
  ADD CONSTRAINT `users_ibfk_2` FOREIGN KEY (`lop_id`) REFERENCES `lop` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
