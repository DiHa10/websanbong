<?php
require_once __DIR__ . '/../dal/RevenueDAL.php';

class RevenueBLL {
    private $revenueDAL;
    
    public function __construct() {
        $this->revenueDAL = new RevenueDAL();
    }
    
    public function getRevenueByMonth() {
        return $this->revenueDAL->getRevenueByMonth();
    }
    
    public function getRevenueByPitch() {
        return $this->revenueDAL->getRevenueByPitch();
    }
}
?>
