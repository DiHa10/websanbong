<?php
require_once __DIR__ . '/Database.php';

class PitchDAL {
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

    public function createPitch($masan, $tensan, $loaisan) {
        $query = "INSERT INTO SanBong (MaSan, TenSan, LoaiSan) VALUES (:masan, :tensan, :loaisan)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':masan', $masan);
        $stmt->bindParam(':tensan', $tensan);
        $stmt->bindParam(':loaisan', $loaisan);
        return $stmt->execute();
    }

    public function updatePitch($masan, $tensan, $loaisan) {
        $query = "UPDATE SanBong SET TenSan = :tensan, LoaiSan = :loaisan WHERE MaSan = :masan";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':tensan', $tensan);
        $stmt->bindParam(':loaisan', $loaisan);
        $stmt->bindParam(':masan', $masan);
        return $stmt->execute();
    }

    public function deletePitch($masan) {
        $query = "DELETE FROM SanBong WHERE MaSan = :masan";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':masan', $masan);
        return $stmt->execute();
    }
}
?>
