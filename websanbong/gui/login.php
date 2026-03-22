<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

require_once __DIR__ . '/../bll/UserBLL.php';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $userBLL = new UserBLL();
    $result = $userBLL->login($id, $password);
    
    if ($result['success']) {
        $_SESSION['user_id'] = $result['user']['ID'];
        $_SESSION['user_role'] = $result['user']['Role'];
        $_SESSION['user_name'] = $result['user']['HoTen'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error_msg = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập hệ thống - Web Sân Bóng</title>
    <!-- Google Fonts cho phông chữ đẹp và không lỗi C# -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../public/css/style.css">
    
</head>
<body class="login-page-bg">
<div class="login-box">
    <h3 class="text-center mb-4">Quản Lý Sân Bóng</h3>
    <?php if(!empty($error_msg)): ?>
        <div class="alert alert-danger" style="border-radius: 8px;"><?= htmlspecialchars($error_msg) ?></div>
    <?php endif; ?>
    <form action="login.php" method="POST">
        <div class="mb-4">
            <label class="form-label text-muted fw-semibold">Tên đăng nhập</label>
            <input type="text" name="id" class="form-control" required autofocus placeholder="Nhập ID...">
        </div>
        <div class="mb-4">
            <label class="form-label text-muted fw-semibold">Mật khẩu</label>
            <input type="password" name="password" class="form-control" required placeholder="Nhập Mật khẩu...">
        </div>
        <button type="submit" class="btn btn-primary w-100 mt-2">Đăng Nhập</button>
    </form>
</div>
</body>
</html>

