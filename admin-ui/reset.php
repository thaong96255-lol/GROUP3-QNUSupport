<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Lấy thông tin user từ session
$ho_ten = $_SESSION['ho_ten'] ?? $_SESSION['username'];
$role = $_SESSION['role'] ?? 'user';
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Cấp lại mật khẩu</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>
    <!-- HEADER -->
    <div class="header">
        <div class="header-left">
            <span class="logo">🎓 QNU Support</span>
        </div>

        <div class="header-center">
            <span class="page-title">Admin Dashboard</span>
        </div>

        <div class="header-right">
            <div class="user-info">
                <span class="user-name">👤 <?= htmlspecialchars($ho_ten) ?></span>
                <span class="user-role"><?= htmlspecialchars($role) ?></span>
            </div>
            <a href="../logout.php" class="logout-btn" onclick="return confirm('Bạn có chắc muốn đăng xuất không?')">
                Đăng xuất
            </a>
        </div>
    </div>

    <div class="container">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <a href="index.php">🏠 Trang chủ</a>
            <a href="quanlykhoa.php">🏫 Quản lý khoa</a>
            <a href="lop.php">📘 Quản lý lớp</a>
            <a href="users.php">👨‍🎓 Quản lý người dùng</a>
        </div>

        <!-- CONTENT -->
        <div class="content">
            <h2>Cấp lại mật khẩu</h2>

            <p>Sinh viên: <b>Nguyễn Văn A</b></p>
            <p>Mật khẩu mới: <b>123456</b></p>

            <button onclick="alert('Đã cấp lại mật khẩu thành công!')">
                Xác nhận
            </button>

            <br><br>
            <a href="users.php">⬅ Quay lại</a>
        </div>
    </div>
</body>

</html>