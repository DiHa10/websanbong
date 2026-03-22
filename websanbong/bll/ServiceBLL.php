<?php
require_once __DIR__ . '/../dal/ServiceDAL.php';

class ServiceBLL {
    private $serviceDAL;

    public function __construct() {
        $this->serviceDAL = new ServiceDAL();
    }

    public function getAllServices() {
        return $this->serviceDAL->getAllServices();
    }

    public function saveService($madv, $tendv, $dongia, $isEdit) {
        if (empty($madv) || empty($tendv) || empty($dongia)) {
            return ["success" => false, "message" => "Thiếu thông tin mặt hàng."];
        }
        if ($isEdit) {
            $res = $this->serviceDAL->updateService($madv, $tendv, $dongia);
            return ["success" => $res, "message" => $res ? "Cập nhật thành công." : "Có lỗi xảy ra."];
        } else {
            $res = $this->serviceDAL->createService($madv, $tendv, $dongia);
            return ["success" => $res, "message" => $res ? "Đã thêm mới dịch vụ." : "Mã dịch vụ có thể đã bị trùng."];
        }
    }

    public function deleteService($madv) {
        $res = $this->serviceDAL->deleteService($madv);
        return ["success" => $res, "message" => $res ? "Đã xóa mặt hàng khỏi kho." : "Lỗi: Không thể xóa dịch vụ đã được khách hàng sử dụng."];
    }

    public function getActiveBookings($date) {
        if (empty($date)) $date = date('Y-m-d');
        return $this->serviceDAL->getActiveBookings($date);
    }
    
    public function getBookingDetails($malich) {
        return $this->serviceDAL->getBookingDetails($malich);
    }

    public function getCartItems($malich) {
        return $this->serviceDAL->getCartItems($malich);
    }

    public function addItemToCart($malich, $madv, $soluong, $dongia) {
        if (empty($malich) || empty($madv) || $soluong <= 0) {
            return ["success" => false, "message" => "Vui lòng chỉ định đúng số lượng & mặt hàng."];
        }
        $thanhtien = $soluong * $dongia;
        $res = $this->serviceDAL->addServiceToCart($malich, $madv, $soluong, $thanhtien);
        return ["success" => $res, "message" => $res ? "Đã thêm vào giỏ." : "Lỗi hệ thống ghi nhận."];
    }
    
    public function removeItemFromCart($mact) {
        $res = $this->serviceDAL->removeCartItem($mact);
        return ["success" => $res, "message" => $res ? "Đã hủy bỏ món khỏi giỏ." : "Lỗi xác thực."];
    }

    public function checkoutBooking($malich, $hinhthuctt) {
        $booking = $this->getBookingDetails($malich);
        if (!$booking || $booking['TrangThai'] != 'Đã đặt') {
            return ["success" => false, "message" => "Ca đặt này có thể đã được hủy hoặc tính tiền từ trước."];
        }

        $items = $this->getCartItems($malich);
        $tongdv = 0;
        foreach($items as $item) {
            $tongdv += $item['ThanhTien'];
        }

        $tongtiensan = $booking['DonGiaThucTe'];

        $res = $this->serviceDAL->checkout($malich, $tongtiensan, $tongdv, $hinhthuctt);
        if (is_string($res) && strpos($res, 'ERROR:') === 0) {
            return ["success" => false, "message" => "Gặp lỗi hệ thống thanh toán: " . $res, "MaHD" => 0];
        }
        return ["success" => !!$res, "message" => "Thanh toán thành công! Trạng thái sân đã cập nhật.", "MaHD" => $res];
    }
}
?>
