<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../bll/BookingBLL.php';
$bookingBLL = new BookingBLL();

$message = ''; $messageType = '';
$selectedDate = $_GET['date'] ?? date('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'book') {
        $res = $bookingBLL->bookPitch(
            $_POST['masan'], $_POST['hoten'], $_POST['sdt'], 
            $_POST['ngaydat'], $_POST['giobd'], $_POST['giokt']
        );
        $message = $res['message'];
        $messageType = $res['success'] ? 'success' : 'danger';
        $selectedDate = $_POST['ngaydat'];
    } elseif ($_POST['action'] == 'cancel') {
        $res = $bookingBLL->cancelBooking($_POST['malich']);
        $message = $res['message'];
        $messageType = $res['success'] ? 'success' : 'danger';
        $selectedDate = $_POST['ngaydat'];
    }
}

$pitches = $bookingBLL->getAllPitches();
$bookings = $bookingBLL->getBookings($selectedDate);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Đặt Sân - Web Sân Bóng</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../public/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="fw-bold mb-0"><i class="bi bi-calendar-check text-success"></i> Quản Lý Lịch Đặt Sân</h2>
            <p class="text-muted mt-2">Xem trạng thái sân, tạo ca đặt mới hoặc hủy ca (GD03).</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <form action="booking.php" method="GET" class="d-flex align-items-center bg-white shadow-sm rounded-pill p-1 border">
                <input type="date" name="date" class="form-control border-0 bg-transparent ps-3 fw-semibold" value="<?= $selectedDate ?>" onchange="this.form.submit()">
            </form>
            <button class="btn btn-success fw-semibold shadow-sm px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#bookingModal">
                <i class="bi bi-calendar-plus"></i> Đặt Sân Mới
            </button>
        </div>
    </div>

    <?php if($message): ?>
        <div class="alert alert-<?= $messageType ?> alert-dismissible fade show shadow-sm border-0">
            <strong><?= $messageType == 'success' ? 'Thành công!' : 'Lỗi!' ?></strong> <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-5">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary">Giờ Thuê</th>
                            <th class="py-3 text-secondary">Sân Bóng</th>
                            <th class="py-3 text-secondary">Khách Hàng</th>
                            <th class="py-3 text-secondary">SĐT Liên Hệ</th>
                            <th class="py-3 text-secondary">Tạm Tính</th>
                            <th class="py-3 text-secondary">Trạng Thái</th>
                            <th class="text-end px-4 py-3 text-secondary">Xử lý</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php foreach($bookings as $b): ?>
                        <tr>
                            <td class="px-4 py-3 fw-bold text-success">
                                <?= date('H:i', strtotime($b['GioBD'])) ?> - <?= date('H:i', strtotime($b['GioKT'])) ?>
                            </td>
                            <td class="py-3 fw-semibold text-dark"><?= htmlspecialchars($b['TenSan']) ?></td>
                            <td class="py-3">
                                <div class="fw-medium"><?= htmlspecialchars($b['TenKH']) ?></div>
                            </td>
                            <td class="py-3 font-monospace text-muted"><?= htmlspecialchars($b['SDT']) ?></td>
                            <td class="py-3 fw-bold text-danger"><?= number_format($b['DonGiaThucTe'], 0, ',', '.') ?>đ</td>
                            <td class="py-3">
                                <?php if($b['TrangThai'] == 'Đã đặt'): ?>
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm badge-status"><i class="bi bi-clock-history"></i> Đã Đặt</span>
                                <?php elseif($b['TrangThai'] == 'Đã thanh toán'): ?>
                                    <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm badge-status"><i class="bi bi-check-circle"></i> Đã Thanh Toán</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm badge-status"><i class="bi bi-x-circle"></i> Đã Hủy</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end px-4 py-3">
                                <?php if($b['TrangThai'] == 'Đã đặt'): ?>
                                <a href="sales.php?malich=<?= $b['MaLich'] ?>" class="btn btn-outline-info btn-sm rounded-3 me-2" title="Thêm dịch vụ đồ uống/thanh toán">
                                    <i class="bi bi-cart"></i> Dịch Vụ
                                </a>
                                <form action="booking.php" method="POST" class="d-inline" onsubmit="return confirm('Xác nhận khách bùng kèo/hủy lịch sân này?');">
                                    <input type="hidden" name="action" value="cancel">
                                    <input type="hidden" name="malich" value="<?= $b['MaLich'] ?>">
                                    <input type="hidden" name="ngaydat" value="<?= $selectedDate ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-3" title="Hủy ca đặt này">
                                        <i class="bi bi-x-square"></i> Hủy Sân
                                    </button>
                                </form>
                                <?php else: ?>
                                <button class="btn btn-sm btn-light text-muted" disabled>Không có thao tác</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($bookings)): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted"><i class="bi bi-calendar-x fs-1 d-block mb-3 text-light"></i> Không có lịch đặt nào trong ngày xuất chiếu.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Đặt Sân Mới -->
<div class="modal fade" id="bookingModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <form action="booking.php" method="POST" class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-success text-white border-0 rounded-top-4 p-4">
        <h5 class="modal-title fw-semibold"><i class="bi bi-calendar2-plus"></i> Đăng Ký Đặt Sân</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4 bg-light">
        <input type="hidden" name="action" value="book">
        
        <h6 class="fw-bold text-success mb-3 border-bottom pb-2">Thông tin Khách hàng</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold text-muted">Số Điện Thoại</label>
                <input type="text" name="sdt" class="form-control" required placeholder="Nhập để tìm hoặc tạo mới..." font-monospace>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold text-muted">Họ Tên Khách</label>
                <input type="text" name="hoten" class="form-control" required placeholder="Tên khách hàng liên hệ...">
            </div>
        </div>

        <h6 class="fw-bold text-success mb-3 mt-4 border-bottom pb-2">Chi tiết Lịch thuê</h6>
        <div class="row g-3">
            <div class="col-12 mb-3">
                <label class="form-label fw-semibold text-success"><i class="bi bi-diagram-3-fill"></i> Sơ Đồ Chọn Sân Bóng</label>
                <div class="row g-2">
                    <?php foreach($pitches as $idx => $p): ?>
                    <div class="col-4 mt-2">
                        <input type="radio" class="btn-check" name="masan" id="pitch_<?= $p['MaSan'] ?>" value="<?= $p['MaSan'] ?>" <?= $idx == 0 ? 'checked' : '' ?> required>
                        <label class="pitch-card w-100 h-100 d-flex flex-column align-items-center justify-content-center" for="pitch_<?= $p['MaSan'] ?>">
                            <div class="field-lines"></div>
                            <div class="field-line-center"></div>
                            <span class="fw-bold text-dark mt-1 position-relative" style="z-index: 2;"><?= htmlspecialchars($p['TenSan']) ?></span>
                            <small class="text-muted fw-semibold position-relative" style="z-index: 2; font-size:0.7rem;"><?= htmlspecialchars($p['LoaiSan']) ?></small>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold text-muted">Ngày Đá</label>
                <input type="date" name="ngaydat" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold text-muted">Giờ Bắt Đầu</label>
                <input type="time" name="giobd" class="form-control" value="17:00" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold text-muted">Giờ Kết Thúc</label>
                <input type="time" name="giokt" class="form-control" value="18:30" required>
            </div>
        </div>
        
      </div>
      <div class="modal-footer border-0 bg-light rounded-bottom-4 px-4 pb-4 pt-2">
        <button type="button" class="btn btn-outline-secondary fw-semibold px-4" data-bs-dismiss="modal">Thoát</button>
        <button type="submit" class="btn btn-success fw-bold px-4 shadow-sm"><i class="bi bi-file-earmark-check"></i> Xác Nhận Đặt Sân</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

