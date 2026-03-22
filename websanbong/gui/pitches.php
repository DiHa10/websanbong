<?php
session_start();
// Chức năng Phân quyền quản trị viên chỉ có chức năng thêm sân
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'QuanLy') {
    header("Location: dashboard.php");
    exit();
}

require_once __DIR__ . '/../bll/PitchBLL.php';
$pitchBLL = new PitchBLL();
$message = ''; $messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $masan = $_POST['masan'] ?? '';
    if ($action == 'delete') {
        $res = $pitchBLL->deletePitch($masan);
        $message = $res['message']; $messageType = $res['success'] ? 'success' : 'danger';
    } elseif ($action == 'save') {
        $isEdit = $_POST['is_edit'] == '1';
        $res = $pitchBLL->savePitch($masan, $_POST['tensan'], $_POST['loaisan'], $isEdit);
        $message = $res['message']; $messageType = $res['success'] ? 'success' : 'danger';
    }
}
$pitches = $pitchBLL->getAllPitches();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Cơ Sở Sân Bóng</title>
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
            <h2 class="fw-bold mb-0"><i class="bi bi-map text-primary"></i> Quản Lý Danh Sách Sân Bóng</h2>
            <p class="text-muted mt-2">Tính năng độc quyền chỉ dành cho Quản Trị Viên (Thêm/Sửa/Xóa cấu hình sân).</p>
        </div>
        <button class="btn btn-primary fw-semibold shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#pitchModal" onclick="openCreateModal()">
            <i class="bi bi-plus-lg me-1"></i> Thêm Sân Mới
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
                        <th class="px-4 py-3 text-secondary">Mã Sân</th>
                        <th class="py-3 text-secondary">Tên Sân Khai Báo</th>
                        <th class="py-3 text-secondary">Hạng Sân (Sức chứa)</th>
                        <th class="text-end px-4 py-3 text-secondary">Thao tác QTV</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php foreach($pitches as $p): ?>
                    <tr>
                        <td class="px-4 py-3 fw-bold text-dark"><?= htmlspecialchars($p['MaSan']) ?></td>
                        <td class="py-3 fw-medium text-success"><?= htmlspecialchars($p['TenSan']) ?></td>
                        <td class="py-3 fw-semibold text-primary">
                            <?php if(strpos($p['LoaiSan'], '5vs5') !== false): ?>
                                <span class="badge bg-secondary p-2 shadow-sm rounded-pill"><i class="bi bi-people-fill"></i> <?= htmlspecialchars($p['LoaiSan']) ?> (150K/h)</span>
                            <?php elseif(strpos($p['LoaiSan'], '7vs7') !== false): ?>
                                <span class="badge bg-info p-2 shadow-sm rounded-pill text-dark"><i class="bi bi-people-fill"></i> <?= htmlspecialchars($p['LoaiSan']) ?> (400K/h)</span>
                            <?php else: ?>
                                <span class="badge bg-danger p-2 shadow-sm rounded-pill"><i class="bi bi-people-fill"></i> <?= htmlspecialchars($p['LoaiSan']) ?> (800K/h)</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end px-4 py-3">
                            <button class="btn btn-outline-secondary btn-sm rounded-3 me-2" 
                                onclick="openEditModal('<?= $p['MaSan'] ?>', '<?= htmlspecialchars($p['TenSan'], ENT_QUOTES) ?>', '<?= $p['LoaiSan'] ?>')">
                                <i class="bi bi-pencil-square"></i> Cấu hình
                            </button>
                            <form action="pitches.php" method="POST" class="d-inline" onsubmit="return confirm('Bạn chắc chắn muốn xóa sân này khỏi Danh sách cho thuê?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="masan" value="<?= $p['MaSan'] ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">
                                    <i class="bi bi-trash"></i> Xóa sân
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

<div class="modal fade" id="pitchModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form action="pitches.php" method="POST" class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-primary text-white border-0 rounded-top-4 p-4">
        <h5 class="modal-title fw-semibold" id="modalTitle">Thêm Sân Bóng Mới</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4 bg-light">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="is_edit" id="isEdit" value="0">
        <div class="mb-4">
            <label class="form-label fw-semibold text-dark">Mã Sân (VD: S07)</label>
            <input type="text" name="masan" id="masan" class="form-control form-control-lg fs-6" required placeholder="Nhập mã định danh sân">
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold text-dark">Tên Sân Phục Vụ (VD: Sân 7)</label>
            <input type="text" name="tensan" id="tensan" class="form-control form-control-lg fs-6" required placeholder="Nhập tên sân hiển thị">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold text-dark">Hạng sức chứa</label>
            <select name="loaisan" id="loaisan" class="form-select form-select-lg fs-6 border-secondary" required>
                <option value="Sân 5vs5">Sân 5vs5 (Nhỏ)</option>
                <option value="Sân 7vs7">Sân 7vs7 (Vừa)</option>
                <option value="Sân 11vs11">Sân 11vs11 (Lớn)</option>
            </select>
        </div>
      </div>
      <div class="modal-footer border-0 bg-light rounded-bottom-4 px-4 pb-4 pt-2">
        <button type="button" class="btn btn-outline-secondary fw-semibold px-4" data-bs-dismiss="modal">Hủy</button>
        <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm">Lưu Thông Tin Sân</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openCreateModal() {
    document.getElementById('modalTitle').innerText = 'Thêm Cơ Sở Sân Mới';
    document.getElementById('isEdit').value = '0';
    document.getElementById('masan').value = '';
    document.getElementById('masan').readOnly = false;
    document.getElementById('tensan').value = '';
    document.getElementById('loaisan').value = 'Sân 5vs5';
}
function openEditModal(masan, tensan, loaisan) {
    document.getElementById('modalTitle').innerText = 'Cập Nhật Cấu Hình Sân';
    document.getElementById('isEdit').value = '1';
    document.getElementById('masan').value = masan;
    document.getElementById('masan').readOnly = true;
    document.getElementById('tensan').value = tensan;
    document.getElementById('loaisan').value = loaisan;
    var myModal = new bootstrap.Modal(document.getElementById('pitchModal'));
    myModal.show();
}
</script>
</body>
</html>

