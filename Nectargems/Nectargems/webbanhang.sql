-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th7 07, 2025 lúc 03:20 PM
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
-- Cơ sở dữ liệu: `webbanhang`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietdonhang`
--

CREATE TABLE `chitietdonhang` (
  `idChiTiet` int(11) NOT NULL,
  `idSP` int(11) NOT NULL,
  `idDonHang` int(11) NOT NULL,
  `tenSP` varchar(255) NOT NULL,
  `giaSP` int(11) NOT NULL,
  `hinhSP` varchar(255) DEFAULT NULL,
  `soluong` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhang`
--

CREATE TABLE `donhang` (
  `idDonHang` int(11) NOT NULL,
  `idUser` int(11) NOT NULL,
  `tennguoinhan` varchar(100) NOT NULL,
  `diachi` varchar(255) NOT NULL,
  `sdt` varchar(20) NOT NULL,
  `ngaydat` datetime NOT NULL,
  `trangthai` varchar(50) NOT NULL,
  `lydo` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `inforuser`
--

CREATE TABLE `inforuser` (
  `STT` int(11) NOT NULL,
  `idUser` int(11) DEFAULT NULL,
  `tennguoinhan` varchar(100) DEFAULT NULL,
  `diachi` varchar(255) DEFAULT NULL,
  `sdt` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lienhe`
--

CREATE TABLE `lienhe` (
  `id` int(11) NOT NULL,
  `idUser` int(11) NOT NULL,
  `noidung` text DEFAULT NULL,
  `phanhoi` text DEFAULT NULL,
  `ngaygui` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loaisp`
--

CREATE TABLE `loaisp` (
  `idLSP` int(11) NOT NULL,
  `TenLoaisp` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `loaisp`
--

INSERT INTO `loaisp` (`idLSP`, `TenLoaisp`) VALUES
(1, 'Bông Tai'),
(2, 'Vòng Tay'),
(3, 'Vòng Cổ'),
(4, 'Nhẫn');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sanpham`
--

CREATE TABLE `sanpham` (
  `idSP` int(11) NOT NULL,
  `idLSP` int(11) NOT NULL,
  `TenSP` varchar(255) NOT NULL,
  `HinhanhSP` varchar(255) NOT NULL,
  `MotaSP` text NOT NULL,
  `GiaSP` decimal(12,2) NOT NULL,
  `SL` int(11) NOT NULL,
  `SoLanMua` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `sanpham`
--

INSERT INTO `sanpham` (`idSP`, `idLSP`, `TenSP`, `HinhanhSP`, `MotaSP`, `GiaSP`, `SL`, `SoLanMua`) VALUES
(1, 1, 'Bông tai bạc đính đá Disney', '../hinh/BÔNG TAI/Bông tai Bạc đính đá Disney (555.000dd)/anhdaidien.png', '', 555000.00, 195, 0),
(2, 1, 'Bông tai bạc đính đá Style', '../hinh/BÔNG TAI/Bông tai Bạc đính đá STYLE (790.000đ)/anhdaidien.png\r\n', '', 790000.00, 75, 0),
(3, 1, 'Bông tai vàng 14k đính đá synthetic', '../hinh/BÔNG TAI/Bông tai Vàng 14K Đính đá synthetic (6.833.000d)/anhdaidien.png', '', 6833000.00, 10, 0),
(4, 1, 'Bông tai Vàng 14K đính đá Tourmaline ', '../hinh/BÔNG TAI/Bông tai Vàng 14K đính đá Tourmaline (101.890.000d)/anhdaidien.png', '', 101890000.00, 2014, 0),
(5, 1, 'Bông tai Vàng 18K đính đá Citrine ', '../hinh/BÔNG TAI/Bông tai Vàng 18K đính đá Citrine (15.980.000dd)/anhdaidien.png', '', 15980000.00, 10, 0),
(6, 1, 'Bông tai Vàng 18K Đính đá Sapphire', '../hinh/BÔNG TAI/Bông tai Vàng 18K Đính đá Sapphire(13.450.000đ)/anhdaidien.png', '', 13450000.00, 55, 0),
(7, 1, 'Bông tai Vàng Trắng 14K đính đá Peridot Disney', '../hinh/BÔNG TAI/Bông tai Vàng Trắng 14K đính đá Peridot Disney (100.001.900d)/anhdaidien.png', '', 100001900.00, 23, 0),
(8, 1, 'Bông tai Vàng trắng 14K đính đá Sapphire', '../hinh/BÔNG TAI/Bông tai Vàng trắng 14K đính đá Sapphire (10.141.000d)/anhdaidien.png', '', 10141000.00, 44, 0),
(9, 1, 'Bông tai Vàng trắng 14K đính đá Tanzanite', '../hinh/BÔNG TAI/Bông tai Vàng trắng 14K đính đá Tanzanite (89.970.000d)/anhdaidien.png', '', 89970000.00, 56, 0),
(10, 1, 'Bông tai Vàng Trắng 14K Đính đá Topaz', '../hinh/BÔNG TAI/Bông tai Vàng Trắng 14K Đính đá Topaz (5.990.000đ)/anhdaidien.png', '', 5990000.00, 15, 0),
(11, 2, 'Vòng tay Kim cương Vàng trắng 14K', '../hinh/VÒNG TAY/Vòng tay Kim cương Vàng trắng 14K/anhdaidien.png', '', 120456000.00, 11, 0),
(12, 2, 'Vòng tay trẻ em Bạc đính đá Sythentic Disney ', '../hinh/VÒNG TAY/Vòng tay trẻ em Bạc đính đá Sythentic Disney (1.590.000d)/anhdaidien.png', '', 1590000.00, 56, 0),
(13, 2, 'Vòng tay Vàng 10K đính đá Synthetic', '../hinh/VÒNG TAY/Vòng tay Vàng 10K đính đá Synthetic( 33.950.000d)/anhdaidien.png', '', 33950000.00, 65, 0),
(14, 2, 'Vòng tay Vàng 14K Đính đá ECZ Disney', '../hinh/VÒNG TAY/Vòng tay Vàng 14K Đính đá ECZ Disney ( 21.450.000đ)/anhdaidien.png', '', 21450000.00, 5454, 0),
(15, 2, 'Vòng tay vàng 18K đính đá ruby', '../hinh/VÒNG TAY/Vòng tay vàng 18K đính đá ruby( 27.675.000đ)/anhdaidien.png', '', 27675000.00, 0, 0),
(16, 2, 'Vòng tay Vàng 18K đính Ngọc trai Southsea', '../hinh/VÒNG TAY/Vòng tay Vàng 18K đính Ngọc trai Southsea (23.850.000đ)/anhdaidien.png', '', 23850000.00, 0, 0),
(17, 2, 'Vòng tay Vàng Trắng 10K Đính đá ECZ', '../hinh/VÒNG TAY/Vòng tay Vàng Trắng 10K Đính đá ECZ( 23.510.000)/anhdaidien.png', '', 23510000.00, 0, 0),
(18, 2, 'vòng tay vàng trắng 14k đính đá ecz ', '../hinh/VÒNG TAY/vòng tay vàng trắng 14k đính đá ecz ( 18.950.000đ)/anhdaidien.png', '', 18950000.00, 0, 0),
(19, 2, 'Vòng tay Vàng Trắng 14K đính đá Topaz', '../hinh/VÒNG TAY/Vòng tay Vàng Trắng 14K đính đá Topaz (127.585.000 đ)/anhdaidien.png', '', 127585000.00, 0, 0),
(20, 2, 'Vòng tay Vàng trắng 14K đính Ngọc trai Akoya', '../hinh/VÒNG TAY/Vòng tay Vàng trắng 14K đính Ngọc trai Akoya/anhdaidien.png', '', 20156000.00, 0, 0),
(21, 3, 'Vòng cổ Bạc đính đá Disney', '../hinh/VÒNG CỔ/Vòng cổ Bạc đính đá Disney ( 659.000đ)/anhdaidien.png', '', 659000.00, 3, 12),
(22, 3, 'Vòng cổ cưới Vàng trắng 10K đính Ngọc trai Freshwater ', '../hinh/VÒNG CỔ/Vòng cổ cưới Vàng trắng 10K đính Ngọc trai Freshwater ( 59.990.000đ)/anhdaidien.png', '', 59990000.00, 4, 12),
(23, 3, 'Vòng cổ Vàng 10K Đính Ngọc trai Freshwater', '../hinh/VÒNG CỔ/Vòng cổ Vàng 10K Đính Ngọc trai Freshwater( 19.870.000đ/anhdaidien.png', '', 19870000.00, 4, 6),
(24, 3, 'Vòng cổ Vàng 14K đính Ngọc trai Freshwater', '../hinh/VÒNG CỔ/Vòng cổ Vàng 14K đính Ngọc trai Freshwater  (14.999.000đ)/anhdaidien.png', '', 14999000.00, 0, 0),
(25, 3, 'Vòng cổ Vàng Trắng 10K Đính đá ECZ', '../hinh/VÒNG CỔ/Vòng cổ Vàng Trắng 10K Đính đá ECZ( 17.890.000đ)/anhdaidien.png', '', 17890000.00, 12, 54),
(26, 3, 'Vòng cổ Vàng Trắng 10K Đính ngọc trai Akoya', '../hinh/VÒNG CỔ/Vòng cổ Vàng Trắng 10K Đính ngọc trai Akoya/anhdaidien.png', '', 13564000.00, 0, 0),
(27, 3, 'Vòng cổ Vàng Trắng 14K đính Ngọc trai Akoya', '../hinh/VÒNG CỔ/Vòng cổ Vàng Trắng 14K đính Ngọc trai Akoya( 50.563.000đ)/anhdaidien.png', '', 50563000.00, 0, 0),
(29, 3, 'Vòng cổ Vàng trắng 14K đính ngọc trai Tahiti', '../hinh/VÒNG CỔ/Vòng cổ Vàng trắng 14K đính ngọc trai Tahiti (17.500.000đ)/anhdaidien.png', '', 17500000.00, 0, 0),
(30, 3, 'Vòng ổ Vàng 14K đính ngọc trai Akoya', '../hinh/VÒNG CỔ/Vòng ổ Vàng 14K đính ngọc trai Akoya (11.380.000đ)/anhdaidien.png', '', 11380000.00, 0, 0),
(31, 4, 'Cặp nhẫn cưới Bạch kim đính Kim cương', '../hinh/NHẪN/Cặp nhẫn cưới Bạch kim đính Kim cương (24.678.000đ)/anhdaidien.png', '', 24678000.00, 7, 3),
(32, 4, 'Cặp nhẫn cưới Kim cương Vàng 18K', '../hinh/NHẪN/Cặp nhẫn cưới Kim cương Vàng 18K  (26.999.000)/anhdaidien.png', '', 26999000.00, 0, 0),
(33, 4, 'Nhẫn nam Vàng 14K đính đá Synthetic Marvel', '../hinh/NHẪN/Nhẫn nam Vàng 14K đính đá Synthetic Marvel(20.250.000đ)/anhdaidien.png', '', 20250000.00, 4, 6),
(34, 4, 'Nhẫn nam Vàng trắng 14K đính đá Topaz Marvel', '../hinh/NHẪN/Nhẫn nam Vàng trắng 14K đính đá Topaz Marvel (32.470.000Đ)/anhdaidien.png', '', 32470000.00, 0, 0),
(35, 4, 'Nhẫn Vàng 14K đính đá Citrine MANCODE', '../hinh/NHẪN/Nhẫn Vàng 14K đính đá Citrine MANCODE(18.780.000)/anhdaidien.png', '', 18780000.00, 0, 0),
(36, 4, 'Nhẫn Vàng 14K Đính đá Sapphire', '../hinh/NHẪN/Nhẫn Vàng 14K Đính đá Sapphire (6.750.000Đ)/anhdaidien.png', '', 6750000.00, 6, 8),
(37, 4, 'Nhẫn Vàng 14K Đính đá Sapphire', '../hinh/NHẪN/Nhẫn Vàng 14K Đính đá Sapphire (9.050.000đ)/anhdaidien.png', '', 9050000.00, 0, 0),
(38, 4, 'Nhẫn Vàng 18K đính đá Ruby', '../hinh/NHẪN/Nhẫn Vàng 18K đính đá Ruby (41.500.000đ)/anhdaidien.png', '', 41500000.00, 0, 0),
(39, 4, 'Nhẫn Vàng 18K đính đá Tsavorite', '../hinh/NHẪN/Nhẫn Vàng 18K đính đá Tsavorite (10.670.000đ)/anhdaidien.png', '', 10670000.00, 0, 0),
(40, 4, 'Nhẫn Vàng trắng 14K đính đá Topaz', '../hinh/NHẪN/Nhẫn Vàng trắng 14K đính đá Topaz (22.160.000)/anhdaidien.png', '', 22160000.00, 0, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tintuc`
--

CREATE TABLE `tintuc` (
  `id` int(11) NOT NULL,
  `tieude` varchar(200) NOT NULL,
  `noidung` text DEFAULT NULL,
  `ngaydang` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tintuc`
--

INSERT INTO `tintuc` (`id`, `tieude`, `noidung`, `ngaydang`) VALUES
(1, 'tin nổi bậc', 'Đây là nội', '2025-06-25'),
(2, 'Tin động trời', 'Nội dung của tin tức số 2 cực kỳ hấp dẫn.', '2025-06-25'),
(3, 'tin giật gân\r\n', 'Chi tiết tin tức thứ ba sẽ khiến bạn bất ngờ!', '2025-06-25');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user`
--

CREATE TABLE `user` (
  `idUser` int(11) NOT NULL,
  `HoTen` varchar(100) NOT NULL DEFAULT '',
  `Username` varchar(50) NOT NULL DEFAULT '',
  `Password` varchar(50) NOT NULL,
  `Email` varchar(255) NOT NULL DEFAULT '',
  `sdt` varchar(15) NOT NULL DEFAULT '0',
  `Diachi` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Đang đổ dữ liệu cho bảng `user`
--

INSERT INTO `user` (`idUser`, `HoTen`, `Username`, `Password`, `Email`, `sdt`, `Diachi`, `role`) VALUES
(4, 'Lê Văn Giang', 'Giang', 'Giang', 'Giangl9314@Gmai.com', '0367206610', 'bình xuân1', 'admin'),
(21, 'Quân', 'admin1', '1234', '', '0', '', 'admin');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD PRIMARY KEY (`idChiTiet`),
  ADD KEY `idDonHang` (`idDonHang`);

--
-- Chỉ mục cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`idDonHang`);

--
-- Chỉ mục cho bảng `inforuser`
--
ALTER TABLE `inforuser`
  ADD PRIMARY KEY (`STT`),
  ADD KEY `fk_user` (`idUser`);

--
-- Chỉ mục cho bảng `lienhe`
--
ALTER TABLE `lienhe`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `loaisp`
--
ALTER TABLE `loaisp`
  ADD PRIMARY KEY (`idLSP`);

--
-- Chỉ mục cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`idSP`),
  ADD KEY `phanloaisp` (`idLSP`);

--
-- Chỉ mục cho bảng `tintuc`
--
ALTER TABLE `tintuc`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`idUser`),
  ADD UNIQUE KEY `Username` (`Username`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  MODIFY `idChiTiet` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `idDonHang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT cho bảng `inforuser`
--
ALTER TABLE `inforuser`
  MODIFY `STT` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `lienhe`
--
ALTER TABLE `lienhe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `loaisp`
--
ALTER TABLE `loaisp`
  MODIFY `idLSP` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `idSP` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT cho bảng `tintuc`
--
ALTER TABLE `tintuc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `user`
--
ALTER TABLE `user`
  MODIFY `idUser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD CONSTRAINT `chitietdonhang_ibfk_1` FOREIGN KEY (`idDonHang`) REFERENCES `donhang` (`idDonHang`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `inforuser`
--
ALTER TABLE `inforuser`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`idUser`) REFERENCES `user` (`idUser`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD CONSTRAINT `phanloaisp` FOREIGN KEY (`idLSP`) REFERENCES `loaisp` (`idLSP`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
