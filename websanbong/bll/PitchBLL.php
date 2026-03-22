<?php
require_once __DIR__ . '/../dal/PitchDAL.php';

class PitchBLL {
    private $pitchDAL;

    public function __construct() {
        $this->pitchDAL = new PitchDAL();
    }

    public function getAllPitches() {
        return $this->pitchDAL->getAllPitches();
    }

    public function savePitch($masan, $tensan, $loaisan, $isEdit) {
        if (empty($masan) || empty($tensan)) {
            return ["success" => false, "message" => "Mã sân và Tên sân không được để trống."];
        }
        if ($isEdit) {
            $res = $this->pitchDAL->updatePitch($masan, $tensan, $loaisan);
            return ["success" => $res, "message" => $res ? "Cập nhật thông tin sân bóng thành công." : "Có lỗi xảy ra."];
        } else {
            try {
                $res = $this->pitchDAL->createPitch($masan, $tensan, $loaisan);
                return ["success" => $res, "message" => $res ? "Đã thêm mới sân bóng." : "Mã sân có thể đã bị trùng."];
            } catch (Exception $e) {
                return ["success" => false, "message" => "Mã sân bóng đã tồn tại."];
            }
        }
    }

    public function deletePitch($masan) {
        try {
            $res = $this->pitchDAL->deletePitch($masan);
            return ["success" => $res, "message" => $res ? "Đã xóa sân bóng khỏi hệ thống." : "Lỗi không xác định."];
        } catch (Exception $e) {
            return ["success" => false, "message" => "Không thể xóa: Sân bóng này đã có dữ liệu lịch đặt sân lưu trữ trong hệ thống."];
        }
    }
}
?>
