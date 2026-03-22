<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold fs-4" href="dashboard.php">Sân Bóng <span class="text-success">7 ELEVEN</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto ms-4">
        <li class="nav-item">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active fw-semibold' : '' ?>" href="dashboard.php">TỔNG QUAN</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'booking.php' ? 'active fw-semibold' : '' ?>" href="booking.php">ĐẶT SÂN</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'sales.php' ? 'active fw-semibold' : '' ?>" href="sales.php">BÁN HÀNG</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'invoices.php' ? 'active fw-semibold' : '' ?>" href="invoices.php">HÓA ĐƠN</a>
        </li>
        <?php if ($_SESSION['user_role'] == 'QuanLy'): ?>
        <li class="nav-item">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'revenue.php' ? 'active fw-semibold' : '' ?>" href="revenue.php">DOANH THU</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'pitches.php' ? 'active fw-semibold' : '' ?>" href="pitches.php">CƠ SỞ SÂN</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active fw-semibold' : '' ?>" href="services.php">KHO DỊCH VỤ</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'accounts.php' ? 'active fw-semibold' : '' ?>" href="accounts.php">TÀI KHOẢN</a>
        </li>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center">
        <span class="text-light me-4">
            <i class="bi bi-person-circle fs-5 align-middle me-1"></i> 
            <span class="align-middle fw-medium"><?= htmlspecialchars($_SESSION['user_name']) ?></span> 
        </span>
        <a href="logout.php" class="btn btn-danger btn-sm px-3 fw-semibold rounded-pill">Đăng Xuất</a>
      </div>
    </div>
  </div>
</nav>

