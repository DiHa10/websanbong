<?php
require_once __DIR__ . '/Database.php';

class RevenueDAL {
    private $conn;
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getRevenueByMonth() {
        $query = "SELECT DATE_FORMAT(ThoiGianTT, '%m/%Y') AS Thang, 
                         COUNT(MaHD) AS SoHoaDon, 
                         SUM(TongTienSan) AS DoanhThuSan, 
                         SUM(TongTienDV) AS DoanhThuDV, 
                         SUM(TongTienSan + TongTienDV) AS TongDoanhThu 
                  FROM HoaDon 
                  GROUP BY Thang 
                  ORDER BY MAX(ThoiGianTT) DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRevenueByPitch() {
        $query = "SELECT s.MaSan, s.TenSan, s.LoaiSan,
                         COUNT(h.MaHD) AS SoLuotThue,
                         SUM(h.TongTienSan) AS DoanhThuSan,
                         SUM(h.TongTienDV) AS DoanhThuDV,
                         SUM(h.TongTienSan + h.TongTienDV) AS TongDoanhThu
                  FROM HoaDon h
                  JOIN LichDat l ON h.MaLich = l.MaLich
                  JOIN SanBong s ON l.MaSan = s.MaSan
                  GROUP BY s.MaSan, s.TenSan, s.LoaiSan
                  ORDER BY TongDoanhThu DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
