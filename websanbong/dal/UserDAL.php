<?php
require_once __DIR__ . '/Database.php';

class UserDAL {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getUserByIdAndPassword($id, $password) {
        $query = "SELECT * FROM Users WHERE ID = :id AND Password = :password";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':password', $password);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllUsers() {
        $query = "SELECT ID, Role, HoTen FROM Users";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getUserById($id) {
        $query = "SELECT ID, Role, HoTen FROM Users WHERE ID = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createUser($id, $password, $role, $hoten) {
        try {
            $query = "INSERT INTO Users (ID, Password, Role, HoTen) VALUES (:id, :password, :role, :hoten)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':hoten', $hoten);
            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    public function updateUser($id, $password, $role, $hoten) {
        try {
            if (!empty($password)) {
                $query = "UPDATE Users SET Password = :password, Role = :role, HoTen = :hoten WHERE ID = :id";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':password', $password);
            } else {
                $query = "UPDATE Users SET Role = :role, HoTen = :hoten WHERE ID = :id";
                $stmt = $this->conn->prepare($query);
            }
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':hoten', $hoten);
            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    public function deleteUser($id) {
        try {
            $query = "DELETE FROM Users WHERE ID = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }
}
?>
