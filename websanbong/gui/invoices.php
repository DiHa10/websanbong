<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../bll/InvoiceBLL.php';
$invoiceBLL = new InvoiceBLL();
$invoices = $invoiceBLL->getAllInvoices();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch Sử Hóa Đơn</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container mt-5 mb-5 pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0"><i class="bi bi-receipt-cutoff text-warning"></i> Lịch Sử Giao Dịch Hóa Đơn</h2>
            <p class="text-muted mt-2">Tra cứu lại toàn bộ các hóa đơn dịch vụ đã xuất trên hệ thống máy POS.</p>
        </div>
    </div>

    <div class="card shadow-lg border-0 rounded-4 overflow-hidden bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Thẻ Hóa Đơn</th>
                            <th class="text-center">K.Xuất Bill</th>
                            <th class="text-center">Ca Thi Đấu</th>
                            <th class="text-end">Chi Phí Sân</th>
                            <th class="text-end">Tiền DV</th>
                            <th class="text-end">TỔNG CỘNG</th>
                            <th class="text-end pe-4 text-nowrap">Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($invoices as $iv): $tong = $iv['TongTienSan'] + $iv['TongTienDV']; ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark fs-6">#<?= htmlspecialchars($iv['MaHD']) ?></div>
                                <div class="text-muted small"><i class="bi bi-person"></i> <?= htmlspecialchars($iv['TenKhach']) ?></div>
                            </td>
                            <td class="text-center text-muted fw-semibold">
                                <?= date('d/m/Y', strtotime($iv['ThoiGianTT'])) ?>
                                <br>
                                <small><?= date('H:i', strtotime($iv['ThoiGianTT'])) ?></small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary mb-1"><?= htmlspecialchars($iv['TenSan']) ?></span><br>
                                <small class="text-muted fw-bold"><?= date('H:i', strtotime($iv['GioBatDau'])) ?> - <?= date('H:i', strtotime($iv['GioKetThuc'])) ?></small>
                            </td>
                            <td class="text-end text-muted"><?= number_format($iv['TongTienSan'], 0, ',', '.') ?>đ</td>
                            <td class="text-end text-muted"><?= number_format($iv['TongTienDV'], 0, ',', '.') ?>đ</td>
                            <td class="text-end fw-bolder text-danger fs-5"><?= number_format($tong, 0, ',', '.') ?>đ</td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="print_bill.php?id=<?= $iv['MaHD'] ?>" class="btn btn-outline-primary shadow-sm btn-sm rounded-pill px-3 fw-semibold">
                                    <i class="bi bi-printer"></i> In Lại
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($invoices)): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted fst-italic">Chưa có bất kỳ dữ liệu hóa đơn nào.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
