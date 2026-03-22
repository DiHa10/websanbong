<?php
require_once __DIR__ . '/../dal/BookingDAL.php';

class BookingBLL {
    private $bookingDAL;

    public function __construct() {
        $this->bookingDAL = new BookingDAL();
    }

    public function getAllPitches() {
        return $this->bookingDAL->getAllPitches();
    }

    public function getBookings($date) {
        if (empty($date)) $date = date('Y-m-d');
        return $this->bookingDAL->getBookings($date);
    }

    public function cancelBooking($malich) {
        if ($this->bookingDAL->cancelBooking($malich)) {
            return ["success" => true, "message" => "Hủy lịch đặt sân thành công."];
        } else {
            return ["success" => false, "message" => "Không thể hủy lịch, đã xảy ra lỗi."];
        }
    }

    public function bookPitch($masan, $hoten, $sdt, $ngaydat, $giobd, $giokt) {
        if (empty($masan) || empty($hoten) || empty($sdt) || empty($ngaydat) || empty($giobd) || empty($giokt)) {
            return ["success" => false, "message" => "Vui lòng điền đủ thông tin bắt buộc."];
        }
        if ($giobd >= $giokt) {
            return ["success" => false, "message" => "Thời gian bắt đầu phải nhỏ hơn thời gian kết thúc."];
        }

        $bookingTime = strtotime("$ngaydat $giobd");
        if ($bookingTime < time()) {
            return ["success" => false, "message" => "Khung giờ đá không hợp lệ: Không thể đặt lịch cho thời gian trong quá khứ."];
        }

        if ($this->bookingDAL->checkOverlap($masan, $ngaydat, $giobd, $giokt)) {
            return ["success" => false, "message" => "Sân đã có người đặt và bị trùng giờ!"];
        }

        $customer = $this->bookingDAL->getCustomerByPhone($sdt);
        if ($customer) {
            $makh = $customer['MaKH'];
        } else {
            $makh = $this->bookingDAL->createCustomer($hoten, $sdt, '');
        }

        $start = strtotime($giobd);
        $end = strtotime($giokt);
        $hours = ($end - $start) / 3600;
        
        $pitches = $this->getAllPitches();
        $rate = 150000; // Giá Sân 5vs5 mặc định
        foreach($pitches as $p) {
            if ($p['MaSan'] == $masan) {
                if ($p['LoaiSan'] == 'Sân 7vs7') $rate = 400000;
                if ($p['LoaiSan'] == 'Sân 11vs11') $rate = 800000;
            }
        }
        $dongia = intval($hours * $rate);

        if ($this->bookingDAL->createBooking($masan, $makh, $ngaydat, $giobd, $giokt, $dongia)) {
            return ["success" => true, "message" => "Đặt sân thành công!"];
        } else {
            return ["success" => false, "message" => "Lỗi hệ thống khi lưu lịch đặt."];
        }
    }
}
?>
