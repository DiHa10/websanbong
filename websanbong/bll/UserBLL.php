<?php
require_once __DIR__ . '/../dal/UserDAL.php';

class UserBLL {
    private $userDAL;

    public function __construct() {
        $this->userDAL = new UserDAL();
    }

    public function login($id, $password) {
        if (empty($id) || empty($password)) {
            return ["success" => false, "message" => "Vui lòng nhập đầy đủ thông tin."];
        }
        $user = $this->userDAL->getUserByIdAndPassword($id, $password);
        if ($user) {
            return ["success" => true, "user" => $user];
        } else {
            return ["success" => false, "message" => "Sai tài khoản hoặc mật khẩu."];
        }
    }

    public function getAllUsers() {
        return $this->userDAL->getAllUsers();
    }

    public function saveUser($id, $password, $role, $hoten, $isEdit = false) {
        if (empty($id) || empty($role) || empty($hoten)) {
            return ["success" => false, "message" => "Thiếu thông tin bắt buộc."];
        }
        
        if ($isEdit) {
            $result = $this->userDAL->updateUser($id, $password, $role, $hoten);
            $msg = $result ? "Cập nhật thành công." : "Lỗi cập nhật. Vui lòng thử lại.";
        } else {
            if (empty($password)) {
                return ["success" => false, "message" => "Mật khẩu không được để trống khi tạo mới."];
            }
            // Check existence
            if ($this->userDAL->getUserById($id)) {
                return ["success" => false, "message" => "ID Tài khoản đã tồn tại."];
            }
            $result = $this->userDAL->createUser($id, $password, $role, $hoten);
            $msg = $result ? "Tạo tài khoản thành công." : "Lỗi tạo tài khoản.";
        }
        
        return ["success" => $result, "message" => $msg];
    }

    public function deleteUser($id) {
        // Prevent deleting oneself
        if ($_SESSION['user_id'] == $id) {
            return ["success" => false, "message" => "Không thể xóa tài khoản hiện đang sử dụng."];
        }
        $result = $this->userDAL->deleteUser($id);
        return ["success" => $result, "message" => $result ? "Đã xóa tài khoản." : "Lỗi xóa tài khoản."];
    }
}
?>
