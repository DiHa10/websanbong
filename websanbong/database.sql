CREATE DATABASE IF NOT EXISTS `websanbong` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `websanbong`;

-- Bảng Users
CREATE TABLE IF NOT EXISTS `Users` (
    `ID` VARCHAR(50) PRIMARY KEY,
    `Password` VARCHAR(255) NOT NULL,
    `Role` VARCHAR(50) NOT NULL,
    `HoTen` VARCHAR(100) NOT NULL
);

-- Bảng KhachHang
CREATE TABLE IF NOT EXISTS `KhachHang` (
    `MaKH` INT AUTO_INCREMENT PRIMARY KEY,
    `HoTen` VARCHAR(100) NOT NULL,
    `SDT` VARCHAR(20) NOT NULL UNIQUE,
    `Email` VARCHAR(100)
);

-- Bảng SanBong
CREATE TABLE IF NOT EXISTS `SanBong` (
    `MaSan` VARCHAR(20) PRIMARY KEY,
    `TenSan` VARCHAR(100) NOT NULL,
    `LoaiSan` VARCHAR(50) -- Ví dụ: Sân 5, Sân 7
);

-- Bảng DichVu
CREATE TABLE IF NOT EXISTS `DichVu` (
    `MaDV` VARCHAR(20) PRIMARY KEY,
    `TenDV` VARCHAR(100) NOT NULL,
    `DonGia` INT NOT NULL
);

-- Bảng LichDat
CREATE TABLE IF NOT EXISTS `LichDat` (
    `MaLich` INT AUTO_INCREMENT PRIMARY KEY,
    `MaSan` VARCHAR(20) NOT NULL,
    `MaKH` INT NOT NULL,
    `NgayDat` DATE NOT NULL,
    `GioBD` TIME NOT NULL,
    `GioKT` TIME NOT NULL,
    `TrangThai` VARCHAR(50) DEFAULT 'Đã đặt', -- Đã đặt, Đã hủy, Đã thanh toán
    `DonGiaThucTe` INT NOT NULL,
    FOREIGN KEY (`MaSan`) REFERENCES `SanBong`(`MaSan`),
    FOREIGN KEY (`MaKH`) REFERENCES `KhachHang`(`MaKH`)
);

-- Bảng chi tiết dịch vụ trong ca đặt
CREATE TABLE IF NOT EXISTS `CT_HoaDon_DichVu` (
    `MaCT` INT AUTO_INCREMENT PRIMARY KEY,
    `MaLich` INT NOT NULL,
    `MaDV` VARCHAR(20) NOT NULL,
    `SoLuong` INT NOT NULL,
    `ThanhTien` INT NOT NULL,
    FOREIGN KEY (`MaLich`) REFERENCES `LichDat`(`MaLich`),
    FOREIGN KEY (`MaDV`) REFERENCES `DichVu`(`MaDV`)
);

-- Bảng HoaDon
CREATE TABLE IF NOT EXISTS `HoaDon` (
    `MaHD` INT AUTO_INCREMENT PRIMARY KEY,
    `MaLich` INT NOT NULL,
    `ThoiGianTT` DATETIME NOT NULL,
    `HinhThucTT` VARCHAR(50) NOT NULL, -- Tiền mặt, Chuyển khoản
    `TongTienSan` INT NOT NULL,
    `TongTienDV` INT NOT NULL,
    FOREIGN KEY (`MaLich`) REFERENCES `LichDat`(`MaLich`)
);

-- Insert một số dữ liệu mẫu
INSERT IGNORE INTO `Users` (`ID`, `Password`, `Role`, `HoTen`) VALUES 
('admin', '123456', 'QuanLy', 'Quản trị viên'),
('nv01', '123456', 'NhanVien', 'Nhân viên 01');

INSERT IGNORE INTO `SanBong` (`MaSan`, `TenSan`, `LoaiSan`) VALUES 
('S01', 'Sân 1', 'Sân 5'),
('S02', 'Sân 2', 'Sân 5'),
('S03', 'Sân 3', 'Sân 7');

INSERT IGNORE INTO `DichVu` (`MaDV`, `TenDV`, `DonGia`) VALUES 
('DV01', 'Nước suối', 10000),
('DV02', 'Sting', 15000),
('DV03', 'Thuê áo tập', 20000);
