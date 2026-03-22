<?php
require_once __DIR__ . '/bll/BookingBLL.php';
require_once __DIR__ . '/bll/ServiceBLL.php';
require_once __DIR__ . '/dal/Database.php';

echo "--- BẮT ĐẦU TEST LUỒNG NGHIỆP VỤ ---\n";

try {
    $bookingBLL = new BookingBLL();
    $serviceBLL = new ServiceBLL();
    $db = new Database();
    $conn = $db->getConnection();

    $date = '2030-01-01'; 
    
    echo "1. Đặt sân...\n";
    $res = $bookingBLL->bookPitch('S01', 'Khach Test Auto', '0999888777', $date, '14:00', '15:30');
    print_r($res);

    if (!$res['success']) {
        die("Không thể đặt sân! Dừng test.\n");
    }

    $stmt = $conn->query("SELECT MaLich FROM LichDat ORDER BY MaLich DESC LIMIT 1");
    $latest = $stmt->fetch(PDO::FETCH_ASSOC);
    $malich = $latest['MaLich'];
    echo "\n=> Mã Lịch vừa tạo: $malich\n";

    echo "\n2. Thêm mặt hàng DV01 x2 vào giỏ hàng của Mã Lịch $malich...\n";
    $res2 = $serviceBLL->addItemToCart($malich, 'DV01', 2, 10000);
    print_r($res2);

    echo "\n3. Tiến hành Chốt Ca / Thanh Toán hóa đơn...\n";
    $res3 = $serviceBLL->checkoutBooking($malich, "Tiền mặt");
    print_r($res3);
    
    if ($res3['success'] == false) {
        echo "\n!!! PHÁT HIỆN LỖI THANH TOÁN !!!\n";
    } else {
        echo "\n=> Thanh toán thành công! Mã Hóa Đơn: " . $res3['MaHD'] . "\n";
    }

} catch (Exception $e) {
    echo "LỖI CHƯƠNG TRÌNH: " . $e->getMessage() . "\n";
}

echo "--- KẾT THÚC TEST ---\n";
?>
