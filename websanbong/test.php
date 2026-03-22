<?php
require_once 'dal/Database.php';
$conn = (new Database())->getConnection();
$stmt = $conn->query("DESCRIBE HoaDon");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
