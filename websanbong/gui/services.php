<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'QuanLy') {
    header("Location: dashboard.php");
    exit();
}

require_once __DIR__ . '/../bll/ServiceBLL.php';
$serviceBLL = new ServiceBLL();
$message = ''; $messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $madv = $_POST['madv'] ?? '';
    if ($action == 'delete') {
        $res = $serviceBLL->deleteService($madv);
        $message = $res['message']; $messageType = $res['success']?'success':'danger';
    } elseif ($action == 'save') {
        $isEdit = $_POST['is_edit'] == '1';
        $res = $serviceBLL->saveService($madv, $_POST['tendv'], $_POST['dongia'], $isEdit);
        $message = $res['message']; $messageType = $res['success']?'success':'danger';
    }
}
$services = $serviceBLL->getAllServices();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Danh Mục Dịch Vụ - Sân Bóng</title>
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
            <h2 class="fw-bold mb-0"><i class="bi bi-box text-secondary"></i> Kho Dịch Vụ</h2>
            <p class="text-muted mt-2">Danh mục hàng hóa bày bán tại sân (Nước, Thuê đồ) (GD05).</p>
        </div>
        <button class="btn btn-primary fw-semibold shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#svcModal" onclick="openCreateModal()">
            <i class="bi bi-plus-lg me-1"></i> Thêm Mặt Hàng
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
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4 py-3 text-secondary">Mã DV</th>
                        <th class="py-3 text-secondary">Tên Gọi Mặt Hàng</th>
                        <th class="py-3 text-secondary">Đơn Giá Niêm Yết (VND)</th>
                        <th class="text-end px-4 py-3 text-secondary">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php foreach($services as $s): ?>
                    <tr>
                        <td class="px-4 py-3 fw-bold text-dark"><?= htmlspecialchars($s['MaDV']) ?></td>
                        <td class="py-3 fw-medium text-primary"><?= htmlspecialchars($s['TenDV']) ?></td>
                        <td class="py-3 fw-semibold text-danger"><?= number_format($s['DonGia'], 0, ',', '.') ?>đ</td>
                        <td class="text-end px-4 py-3">
                            <button class="btn btn-outline-secondary btn-sm rounded-3 me-2" 
                                onclick="openEditModal('<?= $s['MaDV'] ?>', '<?= htmlspecialchars($s['TenDV'], ENT_QUOTES) ?>', '<?= $s['DonGia'] ?>')">
                                <i class="bi bi-pencil-square"></i> Sửa
                            </button>
                            <form action="services.php" method="POST" class="d-inline" onsubmit="return confirm('Bạn chắc chắn muốn xóa mặt hàng này?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="madv" value="<?= $s['MaDV'] ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">
                                    <i class="bi bi-trash"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="svcModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form action="services.php" method="POST" class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-dark text-white border-0 rounded-top-4 p-4">
        <h5 class="modal-title fw-semibold" id="modalTitle">Thêm Mặt Hàng Định Tuyến</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4 bg-light">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="is_edit" id="isEdit" value="0">
        <div class="mb-4">
            <label class="form-label fw-semibold text-dark">Mã Định Danh Hàng (Mã DV)</label>
            <input type="text" name="madv" id="madv" class="form-control form-control-lg fs-6" required placeholder="VD: NUOC_01">
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold text-dark">Tên Gọi Mặt Hàng</label>
            <input type="text" name="tendv" id="tendv" class="form-control form-control-lg fs-6" required placeholder="VD: Nước khoáng Lavie">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold text-dark">Đơn Giá (VND)</label>
            <input type="number" name="dongia" id="dongia" class="form-control form-control-lg fs-6" required placeholder="10000" min="0">
        </div>
      </div>
      <div class="modal-footer border-0 bg-light rounded-bottom-4 px-4 pb-4 pt-2">
        <button type="button" class="btn btn-outline-secondary fw-semibold px-4" data-bs-dismiss="modal">Hủy</button>
        <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm">Lưu Dữ Liệu</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openCreateModal() {
    document.getElementById('modalTitle').innerText = 'Thêm Mặt Hàng Định Tuyến Mới';
    document.getElementById('isEdit').value = '0';
    document.getElementById('madv').value = '';
    document.getElementById('madv').readOnly = false;
    document.getElementById('tendv').value = '';
    document.getElementById('dongia').value = '';
}
function openEditModal(madv, tendv, dongia) {
    document.getElementById('modalTitle').innerText = 'Cập Nhật Cấu Hình Chọn Món';
    document.getElementById('isEdit').value = '1';
    document.getElementById('madv').value = madv;
    document.getElementById('madv').readOnly = true;
    document.getElementById('tendv').value = tendv;
    document.getElementById('dongia').value = dongia;
    var myModal = new bootstrap.Modal(document.getElementById('svcModal'));
    myModal.show();
}
</script>
</body>
</html>

