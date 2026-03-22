<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Chủ - Web Sân Bóng</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../public/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold text-dark">Xin chào, <span class="text-primary"><?= htmlspecialchars($_SESSION['user_name']) ?></span>!</h2>
            <p class="text-muted">Chào mừng trở lại hệ thống quản lý sân bóng.</p>
        </div>
        <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill shadow-sm">
            <i class="bi bi-person-badge"></i> <?= htmlspecialchars($_SESSION['user_role'] == 'QuanLy' ? 'Quản lý' : 'Nhân viên') ?>
        </span>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card bg-white h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-calendar-check fs-4"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-bold">Đặt Sân</h5>
                    </div>
                    <p class="card-text text-muted mb-4">Xem sơ đồ sân, thêm lịch đặt mới và quản lý khách hàng theo thời gian thực.</p>
                    <a href="booking.php" class="btn btn-outline-success fw-semibold w-100">Truy cập</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card bg-white h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-info text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-cart-plus fs-4"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-bold">Bán Hàng & Dịch Vụ</h5>
                    </div>
                    <p class="card-text text-muted mb-4">Gọi đồ uống, thuê bóng áo tập và thao tác thanh toán chốt ca đặt nhanh chóng.</p>
                    <a href="sales.php" class="btn btn-outline-info fw-semibold w-100">Truy cập</a>
                </div>
            </div>
        </div>

        <?php if ($_SESSION['user_role'] == 'QuanLy'): ?>
        <div class="col-md-4">
            <div class="card bg-white h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-danger text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-graph-up fs-4"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-bold">Doanh Thu Hệ Thống</h5>
                    </div>
                    <p class="card-text text-muted mb-4">Các báo cáo chi tiết thông lượng khách hàng, so sánh doanh thu dịch vụ và theo dõi báo cáo biểu đồ tháng.</p>
                    <a href="revenue.php" class="btn btn-outline-danger fw-semibold w-100">Truy cập Thống kê</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-white h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-map fs-4"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-bold">Bổ Sung Sân Mới</h5>
                    </div>
                    <p class="card-text text-muted mb-4">Các hoạt động mở rộng kinh doanh, cấu hình và tinh chỉnh quy mô hoạt động các sân đá bóng.</p>
                    <a href="pitches.php" class="btn btn-outline-primary fw-semibold w-100">Truy cập</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-white h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-warning text-dark rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-bold text-dark">Tài Khoản</h5>
                    </div>
                    <p class="card-text text-muted mb-4">Phân quyền, cấp lại mật khẩu và quản lý thông tin nhân viên toàn hệ thống.</p>
                    <a href="accounts.php" class="btn btn-outline-warning text-dark fw-semibold w-100">Truy cập</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card bg-white h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-secondary text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-box fs-4"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-bold">Danh Mục Kho</h5>
                    </div>
                    <p class="card-text text-muted mb-4">Cập nhật giá cả, tên món và quản lý hàng hóa, các loại dịch vụ tại sân.</p>
                    <a href="services.php" class="btn btn-outline-secondary fw-semibold w-100">Truy cập</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

