<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../bll/ServiceBLL.php';
$serviceBLL = new ServiceBLL();
$message = ''; $messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    if ($action == 'add_cart') {
        $res = $serviceBLL->addItemToCart($_POST['malich'], $_POST['madv'], $_POST['soluong'], $_POST['dongia']);
        $message = $res['message']; $messageType = $res['success'] ? 'success' : 'danger';
    } elseif ($action == 'remove_cart') {
        $res = $serviceBLL->removeItemFromCart($_POST['mact']);
        $message = $res['message']; $messageType = $res['success'] ? 'success' : 'danger';
    } elseif ($action == 'checkout') {
        $res = $serviceBLL->checkoutBooking($_POST['malich'], $_POST['hinhthuctt']);
        if ($res['success'] && !empty($res['MaHD'])) {
            header("Location: print_bill.php?id=" . $res['MaHD']);
            exit();
        }
        $message = $res['message']; $messageType = $res['success'] ? 'success' : 'danger';
    }
}

$selectedLich = $_GET['malich'] ?? $_POST['malich'] ?? '';
$todayBookings = $serviceBLL->getActiveBookings(date('Y-m-d'));
$services = $serviceBLL->getAllServices();

$cartItems = [];
$bookingInfo = null;
if (!empty($selectedLich)) {
    $bookingInfo = $serviceBLL->getBookingDetails($selectedLich);
    $cartItems = $serviceBLL->getCartItems($selectedLich);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bán Hàng Dịch Vụ - Sân Bóng</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../public/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container-fluid mt-4 px-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-0"><i class="bi bi-cart-plus text-info"></i> Bán Hàng Dịch Vụ  </h2>
        </div>
    </div>

    <?php if($message): ?>
        <div class="alert alert-<?= $messageType ?> alert-dismissible fade show shadow-sm border-0">
            <strong><?= $messageType == 'success' ? 'Thành công!' : 'Lỗi!' ?></strong> <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Vùng Tương tác Danh mục -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h5 class="fw-bold text-dark"><i class="bi bi-list-stars"></i> Danh sách Mặt Hàng</h5>
                </div>
                <div class="card-body px-4">
                    <?php if (empty($selectedLich)): ?>
                        <div class="alert alert-info border-0"><i class="bi bi-info-circle me-1"></i> Vui lòng chọn Ca Đặt Sân (bên phải) để tính tiền trước.</div>
                    <?php endif; ?>
                    
                    <div class="row g-3">
                        <?php foreach($services as $sv): ?>
                        <div class="col-md-6">
                            <form action="sales.php" method="POST" class="card h-100 border border-secondary border-opacity-25 rounded-3">
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <input type="hidden" name="action" value="add_cart">
                                    <input type="hidden" name="malich" value="<?= htmlspecialchars($selectedLich) ?>">
                                    <input type="hidden" name="madv" value="<?= $sv['MaDV'] ?>">
                                    <input type="hidden" name="dongia" value="<?= $sv['DonGia'] ?>">
                                    
                                    <h6 class="fw-bold text-primary mb-1"><?= htmlspecialchars($sv['TenDV']) ?></h6>
                                    <p class="text-danger fw-semibold mb-3"><?= number_format($sv['DonGia'],0,',','.') ?>đ</p>
                                    
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="soluong" class="form-control text-center bg-light" value="1" min="1" <?= empty($selectedLich) ? 'disabled' : '' ?>>
                                        <button type="submit" class="btn btn-primary fw-bold px-3" <?= empty($selectedLich) ? 'disabled' : '' ?>><i class="bi bi-plus-lg"></i> Thêm</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vùng Thanh toán POS -->
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 rounded-4 h-100 bg-white">
                <div class="card-header bg-light border-bottom-0 py-3 px-4 rounded-top-4">
                    <form action="sales.php" method="GET" class="d-flex align-items-center">
                        <label class="fw-bold text-dark me-3 text-nowrap"><i class="bi bi-journal-bookmark text-success fs-5 me-1 align-middle"></i> Chọn Ca Đặt Sân Tương Ứng:</label>
                        <select name="malich" class="form-select border-success shadow-sm fw-semibold" onchange="this.form.submit()">
                            <option value="">-- Chọn khách hàng / sân chưa thanh toán --</option>
                            <?php foreach($todayBookings as $bk): ?>
                                <option value="<?= $bk['MaLich'] ?>" <?= $selectedLich == $bk['MaLich'] ? 'selected' : '' ?>>
                                    [Sân] <?= htmlspecialchars($bk['TenSan']) ?> | <?= date('H:i', strtotime($bk['GioBD'])) ?> - Khách: <?= htmlspecialchars($bk['HoTen']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>
                
                <div class="card-body p-0 d-flex flex-column">
                    <?php if ($bookingInfo && $bookingInfo['TrangThai'] == 'Đã đặt'): ?>
                    
                    <!-- Khách hàng / Lịch Info -->
                    <div class="bg-light bg-opacity-50 px-4 py-3 border-bottom">
                        <p class="mb-1 text-muted fs-6">Khách hàng: <strong class="text-dark"><?= htmlspecialchars($bookingInfo['HoTen']) ?></strong> (<?= htmlspecialchars($bookingInfo['SDT']) ?>)</p>
                        <p class="mb-0 text-muted fs-6">Khung giờ: <strong class="text-success"><?= date('H:i', strtotime($bookingInfo['GioBD'])) ?> tới <?= date('H:i', strtotime($bookingInfo['GioKT'])) ?></strong> tại <strong class="text-dark"><?= htmlspecialchars($bookingInfo['TenSan']) ?></strong></p>
                    </div>

                    <!-- Giỏ hàng -->
                    <div class="flex-grow-1 overflow-auto" style="min-height: 250px;">
                        <table class="table table-borderless table-striped align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="ps-4">Tên Món</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end pe-4">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $tongThuDV = 0;
                                foreach($cartItems as $item): 
                                    $tongThuDV += $item['ThanhTien'];
                                ?>
                                <tr>
                                    <td class="ps-4 fw-medium text-dark">
                                        <form action="sales.php" method="POST" class="d-inline me-2" onsubmit="return confirm('Bỏ mặt hàng <?= htmlspecialchars($item['TenDV']) ?>?');">
                                            <input type="hidden" name="action" value="remove_cart">
                                            <input type="hidden" name="malich" value="<?= $selectedLich ?>">
                                            <input type="hidden" name="mact" value="<?= $item['MaCT'] ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-0" style="width: 20px; height: 20px; line-height: 18px;" title="Xóa"><i class="bi bi-x fs-6"></i></button>
                                        </form>
                                        <?= htmlspecialchars($item['TenDV']) ?>
                                    </td>
                                    <td class="text-center fw-bold">x<?= $item['SoLuong'] ?></td>
                                    <td class="text-end pe-4 fw-semibold text-danger"><?= number_format($item['ThanhTien'],0,',','.') ?> đ</td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($cartItems)): ?>
                                <tr><td colspan="3" class="text-center py-5 text-muted fst-italic">Khách chưa sử dụng dịch vụ gì thêm. <i class="bi bi-cart-x fs-3 d-block mt-2"></i></td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Tổng hợp chốt bill -->
                    <div class="bg-dark text-white p-4 rounded-bottom-4 shadow">
                        <div class="d-flex justify-content-between mb-2 fs-6">
                            <span>Tiền Thuê Sân (<i class="bi bi-clock"></i>)</span>
                            <span class="fw-bold"><?= number_format($bookingInfo['DonGiaThucTe'],0,',','.') ?> đ</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 fs-6">
                            <span>Tiền Dịch Vụ (<i class="bi bi-cup-straw"></i>)</span>
                            <span class="fw-bold text-info"><?= number_format($tongThuDV,0,',','.') ?> đ</span>
                        </div>
                        <div class="d-flex justify-content-between border-top border-secondary pt-3 mb-4 fs-4 fw-bold">
                            <span class="text-warning">Tổng Cần Thanh Toán</span>
                            <span class="text-warning text-end"><?= number_format($bookingInfo['DonGiaThucTe'] + $tongThuDV,0,',','.') ?> VND</span>
                        </div>
                        <form action="sales.php" method="POST" class="d-flex gap-3 mt-2" onsubmit="return confirm('Xác nhận hoàn tất thanh toán hóa đơn này?');">
                            <input type="hidden" name="action" value="checkout">
                            <input type="hidden" name="malich" value="<?= $selectedLich ?>">
                            <select name="hinhthuctt" class="form-select border-0 shadow-none fw-semibold" required style="max-width: 180px;">
                                <option value="Tiền mặt">Trả Tiền Mặt <i class="bi bi-cash"></i></option>
                                <option value="Chuyển khoản">Chuyển Khoản <i class="bi bi-qr-code"></i></option>
                            </select>
                            <button type="submit" class="btn btn-warning w-100 fw-bold fs-5 shadow-sm text-dark"><i class="bi bi-check2-circle"></i> CHỐT CA / THANH TOÁN</button>
                        </form>
                    </div>

                    <?php elseif($bookingInfo && $bookingInfo['TrangThai'] == 'Đã thanh toán'): ?>
                        <div class="p-5 text-center my-auto">
                            <i class="bi bi-patch-check-fill text-success" style="font-size: 5rem;"></i>
                            <h3 class="fw-bold text-success mt-3">Ca Đặt Đã Hoàn Tất</h3>
                            <p class="text-muted">Ca đặt này đã được thanh toán xong. Vui lòng chọn ca khác!</p>
                        </div>
                    <?php else: ?>
                        <div class="p-5 text-center my-auto opacity-50">
                            <i class="bi bi-receipt-cutoff text-secondary" style="font-size: 5rem;"></i>
                            <h3 class="fw-bold mt-3">POS Hệ Thống Thu Ngân</h3>
                            <p class="text-muted">Bạn cần chọn Ca đặt sân hợp lệ ở phía trên để tiến hành tính toán hóa đơn bán hàng.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

