<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'QuanLy') {
    header("Location: dashboard.php");
    exit();
}

require_once __DIR__ . '/../bll/UserBLL.php';
$userBLL = new UserBLL();
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        $id = $_POST['id'] ?? '';
        
        if ($action == 'delete') {
            $res = $userBLL->deleteUser($id);
            $message = $res['message'];
            $messageType = $res['success'] ? 'success' : 'danger';
        } elseif ($action == 'save') {
            $isEdit = $_POST['is_edit'] == '1';
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? '';
            $hoten = $_POST['hoten'] ?? '';
            
            $res = $userBLL->saveUser($id, $password, $role, $hoten, $isEdit);
            $message = $res['message'];
            $messageType = $res['success'] ? 'success' : 'danger';
        }
    }
}

$users = $userBLL->getAllUsers();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Tài Khoản - Sân Bóng</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../public/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0"><i class="bi bi-people text-warning"></i> Quản Lý Tài Khoản</h2>
            <p class="text-muted mt-2">Xem danh sách, thêm, sửa, phân quyền người dùng (GD02).</p>
        </div>
        <button class="btn btn-primary fw-semibold shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#userModal" onclick="openCreateModal()">
            <i class="bi bi-person-plus-fill me-1"></i> Thêm Tài Khoản
        </button>
    </div>

    <?php if($message): ?>
        <div class="alert alert-<?= $messageType ?> alert-dismissible fade show shadow-sm border-0">
            <strong><?= $messageType == 'success' ? 'Thành công!' : 'Lỗi!' ?></strong> <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary">Tên Đăng Nhập (ID)</th>
                            <th class="py-3 text-secondary">Họ và Tên Nhân Viên</th>
                            <th class="py-3 text-secondary">Chức Vụ</th>
                            <th class="text-end px-4 py-3 text-secondary">Thao tác xử lý</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php foreach($users as $u): ?>
                        <tr>
                            <td class="px-4 py-3 fw-bold text-dark"><?= htmlspecialchars($u['ID']) ?></td>
                            <td class="py-3 fw-medium"><?= htmlspecialchars($u['HoTen']) ?></td>
                            <td class="py-3">
                                <?php if($u['Role'] == 'QuanLy'): ?>
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm"><i class="bi bi-shield-lock-fill me-1"></i> Quản Lý</span>
                                <?php else: ?>
                                    <span class="badge text-bg-light border px-3 py-2 rounded-pill shadow-sm"><i class="bi bi-person-fill me-1"></i> Nhân Viên</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end px-4 py-3">
                                <button class="btn btn-outline-primary btn-sm rounded-3 me-2" 
                                    onclick="openEditModal('<?= $u['ID'] ?>', '<?= htmlspecialchars($u['HoTen'], ENT_QUOTES) ?>', '<?= $u['Role'] ?>')" title="Cập nhật tài khoản">
                                    <i class="bi bi-pencil-square"></i> Sửa
                                </button>
                                <form action="accounts.php" method="POST" class="d-inline" onsubmit="return confirm('Toàn quyền truy cập của tài khoản này sẽ bị hủy bỏ. Bạn chắc chắn chứ?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $u['ID'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-3" <?= $_SESSION['user_id'] == $u['ID'] ? 'disabled title="Bạn không thể xóa chính mình"' : 'title="Xóa tài khoản"' ?>>
                                        <i class="bi bi-trash"></i> Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($users)): ?>
                        <tr><td colspan="4" class="text-center py-4 text-muted">Chưa có dữ liệu nào.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="userModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form action="accounts.php" method="POST" class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-dark text-white border-0 rounded-top-4 p-4">
        <h5 class="modal-title fw-semibold" id="modalTitle"><i class="bi bi-person-plus"></i> Thêm Tài Khoản Mới</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4 bg-light">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="is_edit" id="isEdit" value="0">
        
        <div class="mb-4">
            <label class="form-label fw-semibold text-dark">Tên Đăng Nhập (ID)</label>
            <input type="text" name="id" id="userId" class="form-control form-control-lg fs-6" required placeholder="VD: nv02...">
            <div class="form-text">Dùng để nhân viên đăng nhập, không thể thay đổi sau khi tạo.</div>
        </div>
        
        <div class="mb-4">
            <label class="form-label fw-semibold text-dark">Họ và Tên Nhân Viên</label>
            <input type="text" name="hoten" id="userHoTen" class="form-control form-control-lg fs-6" required placeholder="VD: Nguyễn Văn A...">
        </div>
        
        <div class="mb-4">
            <label class="form-label fw-semibold text-dark">Phân Quyền (Vai trò)</label>
            <select name="role" id="userRole" class="form-select form-select-lg fs-6 shadow-sm border-secondary" required>
                <option value="NhanVien">Nhân viên thông thường</option>
                <option value="QuanLy">Quản lý cấp cao</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold text-dark">Mật Khẩu Đăng Nhập <span id="pwdBadge" class="badge bg-warning text-dark d-none ms-2">Không đổi thì để trống</span></label>
            <input type="password" name="password" id="userPassword" class="form-control form-control-lg fs-6" placeholder="Nhập để đặt mật khẩu...">
        </div>
        
      </div>
      <div class="modal-footer border-0 bg-light rounded-bottom-4 px-4 pb-4 pt-2">
        <button type="button" class="btn btn-outline-secondary fw-semibold px-4" data-bs-dismiss="modal">Hủy Định Dạng</button>
        <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm"><i class="bi bi-clipboard-check me-1"></i> Lưu Dữ Liệu</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openCreateModal() {
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-person-plus"></i> Thêm Tài Khoản Mới';
    document.getElementById('isEdit').value = '0';
    document.getElementById('userId').value = '';
    document.getElementById('userId').readOnly = false;
    document.getElementById('userPassword').required = true;
    document.getElementById('pwdBadge').classList.add('d-none');
    document.getElementById('userHoTen').value = '';
    document.getElementById('userRole').value = 'NhanVien';
}

function openEditModal(id, hoten, role) {
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-person-gear"></i> Cập Nhật Sự Sửa Đổi';
    document.getElementById('isEdit').value = '1';
    document.getElementById('userId').value = id;
    document.getElementById('userId').readOnly = true;
    document.getElementById('userPassword').required = false;
    document.getElementById('pwdBadge').classList.remove('d-none');
    document.getElementById('userHoTen').value = hoten;
    document.getElementById('userRole').value = role;
    
    var myModal = new bootstrap.Modal(document.getElementById('userModal'));
    myModal.show();
}
</script>
</body>
</html>

