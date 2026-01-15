<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') != 'super_admin') {
    header("Location: login.php");
    exit();
}

include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

// Lấy dữ liệu từ form
$request_id = $_POST['request_id'] ?? null;
$phan_hoi   = $_POST['phan_hoi'] ?? '';

if (!$request_id || trim($phan_hoi) == '') {
    // Nếu thiếu dữ liệu -> trở về
    header("Location: admin_support.php");
    exit();
}

try {
    // Cập nhật phản hồi và trạng thái
    $sql = "UPDATE support_requests 
            SET phan_hoi = :phan_hoi, trang_thai = 'Đã xử lý', updated_at = NOW() 
            WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':phan_hoi' => $phan_hoi,
        ':id'       => $request_id
    ]);

    // Redirect về trang admin
    header("Location: admin_support.php");
    exit();
} catch (Exception $e) {
    echo "Lỗi khi lưu phản hồi: " . $e->getMessage();
}
