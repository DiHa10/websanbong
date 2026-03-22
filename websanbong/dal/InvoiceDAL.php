<?php
require_once __DIR__ . '/Database.php';

class InvoiceDAL {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAllInvoices() {
        $query = "SELECT h.*, l.NgayDat, l.GioBD AS GioBatDau, l.GioKT AS GioKetThuc, s.TenSan, k.HoTen AS TenKhach 
                  FROM HoaDon h
                  JOIN LichDat l ON h.MaLich = l.MaLich
                  JOIN SanBong s ON l.MaSan = s.MaSan
                  JOIN KhachHang k ON l.MaKH = k.MaKH
                  ORDER BY h.ThoiGianTT DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getInvoiceById($maHD) {
        $query = "SELECT h.*, l.NgayDat, l.GioBD AS GioBatDau, l.GioKT AS GioKetThuc, s.TenSan, k.HoTen AS TenKhach, k.SDT
                  FROM HoaDon h
                  JOIN LichDat l ON h.MaLich = l.MaLich
                  JOIN SanBong s ON l.MaSan = s.MaSan
                  JOIN KhachHang k ON l.MaKH = k.MaKH
                  WHERE h.MaHD = :maHD";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':maHD', $maHD);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getInvoiceDetails($maHD) {
        $queryHD = "SELECT MaLich FROM HoaDon WHERE MaHD = :maHD";
        $stmtHD = $this->conn->prepare($queryHD);
        $stmtHD->bindParam(':maHD', $maHD);
        $stmtHD->execute();
        $hd = $stmtHD->fetch(PDO::FETCH_ASSOC);
        
        if (!$hd) return [];

        $query = "SELECT ct.*, d.TenDV, d.DonGia 
                  FROM CT_HoaDon_DichVu ct
                  JOIN DichVu d ON ct.MaDV = d.MaDV
                  WHERE ct.MaLich = :maLich";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':maLich', $hd['MaLich']);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
