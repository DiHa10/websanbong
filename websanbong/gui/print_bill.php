<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if (!isset($_GET['id'])) {
    header("Location: invoices.php");
    exit();
}

require_once __DIR__ . '/../bll/InvoiceBLL.php';
$invoiceBLL = new InvoiceBLL();
$invoice = $invoiceBLL->getInvoiceById($_GET['id']);
$details = $invoiceBLL->getInvoiceDetails($_GET['id']);

if (!$invoice) {
    die("Không tìm thấy hóa đơn truy xuất!");
}

$start = strtotime($invoice['GioBatDau']);
$end = strtotime($invoice['GioKetThuc']);
$hours = ($end - $start) / 3600;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>In Hóa Đơn - <?= htmlspecialchars($invoice['MaHD']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #e0e0e0; margin-bottom: 3rem;}
        .receipt-wrapper { max-width: 650px; margin: 3rem auto; background: #fff; padding: 2.5rem; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
        .dashed-divider { border-top: 2px dashed #999; margin: 1.5rem 0; }
        .table-borderless td { padding: 0.25rem 0; }
        @media print {
            body { background: #fff; margin: 0; padding: 0; }
            .receipt-wrapper { box-shadow: none; border-radius: 0; padding: 0; margin: 0; max-width: 100%; border: none;}
            .no-print { display: none !important; }
        }
    </style>
</head>
<body onload="window.print();">
    <div class="container receipt-wrapper">
        <div class="text-center mb-4">
            <h2 class="fw-bold fs-3 mb-1">CỤM SÂN BÓNG 7 ELEVEN</h2>
            <p class="text-muted mb-0"><small>Số 1A, Đường Kỹ Thuật Số, Tp. Công Nghệ</small><br><strong>HÓA ĐƠN THANH TOÁN DỊCH VỤ / POS</strong></p>
        </div>
        
        <table class="table table-borderless table-sm mb-3">
            <tr>
                <td style="width: 40%;" class="text-muted">Mã Phiếu Thu:</td>
                <td class="fw-bold text-end fs-5 text-dark">#<?= htmlspecialchars($invoice['MaHD']) ?></td>
            </tr>
            <tr>
                <td class="text-muted">Hình thức TT:</td>
                <td class="fw-bold text-end">
                    <?= htmlspecialchars($invoice['HinhThucTT']) ?> 
                    <?php if($invoice['HinhThucTT'] == 'Tiền mặt'): ?> <i class="bi bi-cash"></i> <?php else: ?> <i class="bi bi-qr-code"></i> <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td class="text-muted">Thu ngân tạo / xuất:</td>
                <td class="fw-bold text-end"><?= htmlspecialchars($_SESSION['user_id']) ?> (<?= date('d/m/y H:i', strtotime($invoice['ThoiGianTT'])) ?>)</td>
            </tr>
            <tr>
                <td class="text-muted">Khách Hàng (<i class="bi bi-person"></i>):</td>
                <td class="fw-bold text-end"><?= htmlspecialchars($invoice['TenKhach']) ?> (SĐT: <?= htmlspecialchars($invoice['SDT']) ?>)</td>
            </tr>
        </table>
        
        <div class="dashed-divider"></div>

        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-geo-alt-fill"></i> NỘI DUNG SÂN: SÂN CHÍNH KHÁCH THUÊ</h6>
        <table class="table table-sm table-bordered border-dark border-opacity-25 mb-3">
            <thead class="bg-light text-dark">
                <tr><th>Sân / Loại</th><th class="text-center">Ngày/Khung Giờ</th><th class="text-end">Tiền Sân</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= htmlspecialchars($invoice['TenSan']) ?></td>
                    <td class="text-center">
                        <?php 
                        $hoursF = number_format($hours, 1);
                        echo date('H:i', $start) . ' - ' . date('H:i', $end) . '<br><small class="text-muted">('.$hoursF.' giờ)</small>'; 
                        ?>
                    </td>
                    <td class="text-end fw-bold align-middle"><?= number_format($invoice['TongTienSan'], 0, ',', '.') ?>đ</td>
                </tr>
            </tbody>
        </table>

        <?php if (!empty($details)): ?>
        <h6 class="fw-bold text-dark mb-3 mt-4"><i class="bi bi-basket-fill"></i> NỘI DUNG DỊCH VỤ: ĐỒ ƯỐNG / PHỤ CHỢ</h6>
        <table class="table table-sm table-bordered border-dark border-opacity-25 mb-4">
            <thead class="bg-light text-dark">
                <tr><th>Sản Phẩm</th><th class="text-center">SL</th><th class="text-end">Đơn Giá</th><th class="text-end">T.Tiền</th></tr>
            </thead>
            <tbody>
                <?php foreach($details as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['TenDV']) ?></td>
                    <td class="text-center"><?= $d['SoLuong'] ?></td>
                    <td class="text-end"><?= number_format($d['DonGia'], 0, ',', '.') ?>đ</td>
                    <td class="text-end fw-bold"><?= number_format($d['ThanhTien'], 0, ',', '.') ?>đ</td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" class="text-end text-muted">Cộng Dịch Vụ:</td>
                    <td class="text-end fw-bold fs-6"><?= number_format($invoice['TongTienDV'], 0, ',', '.') ?>đ</td>
                </tr>
            </tbody>
        </table>
        <?php else: ?>
        <p class="text-muted fst-italic small mb-4">- (Không quy sinh phát phụ phí hay dịch vụ khác) -</p>
        <?php endif; ?>

        <div class="dashed-divider"></div>

        <div class="d-flex justify-content-between align-items-center mb-3 mt-4 p-3 bg-light rounded-3 border">
            <h5 class="fw-bold mb-0 text-dark">TỔNG CỘNG THANH TOÁN (VNĐ)</h5>
            <h3 class="fw-bolder text-danger mb-0"><?= number_format($invoice['TongTienSan'] + $invoice['TongTienDV'], 0, ',', '.') ?></h3>
        </div>
        
        <div class="text-center text-muted mt-5">
            <p class="mb-1 text-dark fw-semibold">Cảm ơn quý khách đã tin cậy Sân Bóng 7 ELEVEN!</p>
            <small>Lịch đã chốt, tiền đã vào két. Chúc quý khách rèn luyện sức khỏe vui vẻ!<br>(Ký Tên Khách / Không Bắt Buộc)</small>
        </div>

        <div class="text-center no-print mt-5 pt-3 border-top">
            <button class="btn btn-primary btn-lg shadow px-4" onclick="window.print()">
                <i class="bi bi-printer me-2"></i> In Tờ Hóa Đơn Lại
            </button>
            <a href="invoices.php" class="btn btn-outline-secondary btn-lg ms-3 shadow-sm">Thoát & Trở Về Lịch Sử</a>
        </div>
    </div>
</body>
</html>
