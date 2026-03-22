<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'QuanLy') {
    header("Location: dashboard.php");
    exit();
}

require_once __DIR__ . '/../bll/RevenueBLL.php';
$revenueBLL = new RevenueBLL();

$revByMonth = $revenueBLL->getRevenueByMonth();
$revByPitch = $revenueBLL->getRevenueByPitch();

// Chuẩn bị dữ liệu cho Chart.js
$chartData = array_reverse($revByMonth);
$labels = [];
$dataThuSan = [];
$dataThuDV = [];

foreach($chartData as $r) {
    if (!empty($r['Thang'])) {
        $labels[] = $r['Thang'];
        $dataThuSan[] = $r['DoanhThuSan'];
        $dataThuDV[] = $r['DoanhThuDV'];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo Cáo Doanh Thu - Sân Bóng</title>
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
            <h2 class="fw-bold mb-0"><i class="bi bi-graph-up-arrow text-danger"></i> Báo Cáo Doanh Thu Hệ Thống</h2>
            <p class="text-muted mt-2">Dữ liệu phân tích lợi nhuận theo nhiều chiều không gian (Chỉ dành cho Ban Quản Trị).</p>
        </div>
        <button class="btn btn-outline-danger fw-semibold shadow-sm px-4" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> In Báo Cáo
        </button>
    </div>

    <!-- Biểu Đồ Doanh Thu -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden bg-white">
                <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-bar-chart-fill text-primary"></i> Biểu Đồ Tăng Trưởng Doanh Thu Hàng Tháng (VND)</h5>
                </div>
                <div class="card-body px-4 pb-4 pt-2">
                    <canvas id="revenueChart" height="70"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden h-100">
                <div class="card-header bg-dark text-white border-0 py-3 px-4">
                    <h5 class="fw-bold mb-0"><i class="bi bi-calendar3"></i> Doanh Thu Theo Tháng</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Chu Kỳ (Tháng/Năm)</th>
                                    <th class="text-center">Tổng Hóa Đơn</th>
                                    <th class="text-end pe-4">Tổng Doanh Thu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $tongAll = 0; foreach($revByMonth as $m): $tongAll += $m['TongDoanhThu']; ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-dark fs-5"><?= htmlspecialchars($m['Thang']) ?></td>
                                    <td class="text-center"><span class="badge bg-secondary p-2"><?= $m['SoHoaDon'] ?> Bill</span></td>
                                    <td class="text-end pe-4 fw-bold d-flex flex-column align-items-end">
                                        <span class="text-danger fs-5"><?= number_format($m['TongDoanhThu'],0,',','.') ?>đ</span>
                                        <small class="text-muted fw-normal">Sân: <?= number_format($m['DoanhThuSan'],0,',','.') ?>đ | DV: <?= number_format($m['DoanhThuDV'],0,',','.') ?>đ</small>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($revByMonth)): ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted fst-italic">Chưa có giao dịch thực tế.</td></tr>
                                <?php else: ?>
                                <tr class="table-danger border-top border-danger">
                                    <td colspan="2" class="ps-4 fw-bold fs-5 text-dark text-end">TỔNG LŨY KẾ LỊCH SỬ:</td>
                                    <td class="text-end pe-4 fw-bolder fs-4 text-danger"><?= number_format($tongAll,0,',','.') ?> VND</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden h-100">
                <div class="card-header bg-success text-white border-0 py-3 px-4">
                    <h5 class="fw-bold mb-0"><i class="bi bi-map-fill"></i> Hiệu Quả Kinh Doanh Theo Sân</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Tên Sân</th>
                                    <th class="text-center">Số Cữ Thuê</th>
                                    <th class="text-end pe-4">Lợi Nhuận Trực Tiếp</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($revByPitch as $p): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-success fs-5"><?= htmlspecialchars($p['TenSan']) ?></div>
                                        <div class="text-muted small"><?= htmlspecialchars($p['LoaiSan']) ?></div>
                                    </td>
                                    <td class="text-center"><span class="badge bg-light text-dark border p-2"><?= $p['SoLuotThue'] ?> Lượt</span></td>
                                    <td class="text-end pe-4 fw-bold text-dark fs-5">
                                        <?= number_format($p['TongDoanhThu'],0,',','.') ?>đ
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($revByPitch)): ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted fst-italic">Không có chi tiết sân.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [
                {
                    label: 'Doanh Thu Dịch Vụ / Nước',
                    data: <?= json_encode($dataThuDV) ?>,
                    backgroundColor: 'rgba(59, 130, 246, 0.9)',
                    borderRadius: 4,
                },
                {
                    label: 'Doanh Thu Thuê Sân',
                    data: <?= json_encode($dataThuSan) ?>,
                    backgroundColor: 'rgba(16, 185, 129, 0.9)',
                    borderRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + new Intl.NumberFormat('vi-VN').format(context.raw) + ' đ';
                        }
                    }
                }
            },
            scales: {
                x: { stacked: true, grid: { display: false } },
                y: { 
                    stacked: true, 
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000000) return (value / 1000000) + ' Tr';
                            if (value >= 1000) return (value / 1000) + ' K';
                            return value;
                        }
                    }
                }
            }
        }
    });
</script>
</body>
</html>
