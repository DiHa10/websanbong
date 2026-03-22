<?php
require_once __DIR__ . '/Database.php';

class BookingDAL {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAllPitches() {
        $query = "SELECT * FROM SanBong";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCustomerByPhone($sdt) {
        $query = "SELECT * FROM KhachHang WHERE SDT = :sdt";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':sdt', $sdt);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createCustomer($hoten, $sdt, $email) {
        $query = "INSERT INTO KhachHang (HoTen, SDT, Email) VALUES (:hoten, :sdt, :email)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':hoten', $hoten);
        $stmt->bindParam(':sdt', $sdt);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $this->conn->lastInsertId();
    }

    public function checkOverlap($masan, $ngay, $giobd, $giokt) {
        $query = "SELECT * FROM LichDat WHERE MaSan = :masan AND NgayDat = :ngay AND TrangThai != 'Đã hủy' 
                  AND ((GioBD < :giokt AND GioKT > :giobd))";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':masan', $masan);
        $stmt->bindParam(':ngay', $ngay);
        $stmt->bindParam(':giobd', $giobd);
        $stmt->bindParam(':giokt', $giokt);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function createBooking($masan, $makh, $ngaydat, $giobd, $giokt, $dongia) {
        $query = "INSERT INTO LichDat (MaSan, MaKH, NgayDat, GioBD, GioKT, TrangThai, DonGiaThucTe) 
                  VALUES (:masan, :makh, :ngaydat, :giobd, :giokt, 'Đã đặt', :dongia)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':masan', $masan);
        $stmt->bindParam(':makh', $makh);
        $stmt->bindParam(':ngaydat', $ngaydat);
        $stmt->bindParam(':giobd', $giobd);
        $stmt->bindParam(':giokt', $giokt);
        $stmt->bindParam(':dongia', $dongia);
        return $stmt->execute();
    }

    public function getBookings($date) {
        $query = "SELECT l.*, s.TenSan, k.HoTen as TenKH, k.SDT 
                  FROM LichDat l 
                  JOIN SanBong s ON l.MaSan = s.MaSan 
                  JOIN KhachHang k ON l.MaKH = k.MaKH 
                  WHERE l.NgayDat = :date ORDER BY l.GioBD";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':date', $date);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function cancelBooking($malich) {
        $query = "UPDATE LichDat SET TrangThai = 'Đã hủy' WHERE MaLich = :malich";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':malich', $malich);
        return $stmt->execute();
    }
}
?>
