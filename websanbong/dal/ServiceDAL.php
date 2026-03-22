<?php
require_once __DIR__ . '/Database.php';

class ServiceDAL {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAllServices() {
        $query = "SELECT * FROM DichVu";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createService($madv, $tendv, $dongia) {
        $query = "INSERT INTO DichVu (MaDV, TenDV, DonGia) VALUES (:madv, :tendv, :dongia)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':madv', $madv);
        $stmt->bindParam(':tendv', $tendv);
        $stmt->bindParam(':dongia', $dongia);
        return $stmt->execute();
    }

    public function updateService($madv, $tendv, $dongia) {
        $query = "UPDATE DichVu SET TenDV = :tendv, DonGia = :dongia WHERE MaDV = :madv";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':tendv', $tendv);
        $stmt->bindParam(':dongia', $dongia);
        $stmt->bindParam(':madv', $madv);
        return $stmt->execute();
    }

    public function deleteService($madv) {
        $query = "DELETE FROM DichVu WHERE MaDV = :madv";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':madv', $madv);
        return $stmt->execute();
    }

    public function getBookingDetails($malich) {
        $query = "SELECT l.*, s.TenSan, k.HoTen, k.SDT FROM LichDat l JOIN SanBong s ON l.MaSan = s.MaSan JOIN KhachHang k ON l.MaKH = k.MaKH WHERE l.MaLich = :malich";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':malich', $malich);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getActiveBookings($date) {
        $query = "SELECT l.*, s.TenSan, k.HoTen FROM LichDat l JOIN SanBong s ON l.MaSan = s.MaSan JOIN KhachHang k ON l.MaKH = k.MaKH WHERE l.NgayDat = :date AND l.TrangThai = 'Đã đặt' ORDER BY l.GioBD";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':date', $date);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCartItems($malich) {
        $query = "SELECT c.MaCT, c.SoLuong, c.ThanhTien, d.TenDV, d.DonGia, c.MaDV FROM CT_HoaDon_DichVu c JOIN DichVu d ON c.MaDV = d.MaDV WHERE c.MaLich = :malich";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':malich', $malich);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addServiceToCart($malich, $madv, $soluong, $thanhtien) {
        $query = "INSERT INTO CT_HoaDon_DichVu (MaLich, MaDV, SoLuong, ThanhTien) VALUES (:malich, :madv, :soluong, :thanhtien)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':malich', $malich);
        $stmt->bindParam(':madv', $madv);
        $stmt->bindParam(':soluong', $soluong);
        $stmt->bindParam(':thanhtien', $thanhtien);
        return $stmt->execute();
    }
    
    public function removeCartItem($mact) {
        $query = "DELETE FROM CT_HoaDon_DichVu WHERE MaCT = :mact";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':mact', $mact);
        return $stmt->execute();
    }

    public function checkout($malich, $tongtiensan, $tongtiendv, $hinhthuctt) {
        try {
            $this->conn->beginTransaction();
            $query = "INSERT INTO HoaDon (MaLich, ThoiGianTT, HinhThucTT, TongTienSan, TongTienDV) VALUES (:malich, NOW(), :hinhthuctt, :tongtiensan, :tongtiendv)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':malich', $malich);
            $stmt->bindParam(':hinhthuctt', $hinhthuctt);
            $stmt->bindParam(':tongtiensan', $tongtiensan);
            $stmt->bindParam(':tongtiendv', $tongtiendv);
            $stmt->execute();

            $maHD = $this->conn->lastInsertId();

            $query2 = "UPDATE LichDat SET TrangThai = 'Đã thanh toán' WHERE MaLich = :malich";
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->bindParam(':malich', $malich);
            $stmt2->execute();

            $this->conn->commit();
            return $maHD;
        } catch(Exception $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return "ERROR: " . $e->getMessage();
        }
    }
}
?>
