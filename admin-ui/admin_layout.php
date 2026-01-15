<?php
// admin_layout.php
if (!isset($_SESSION)) {
    session_start();
}

$ho_ten = $_SESSION['ho_ten'] ?? $_SESSION['username'] ?? '';
$role   = $_SESSION['role'] ?? 'admin';
?>

<!-- HEADER -->
<div class="header">
    <div class="header-left">
        <span class="logo">🎓 QNU Support</span>
    </div>

    <div class="header-center">
        <span class="page-title">Quản lý hệ thống</span>
    </div>

    <div class="header-right">
        <div class="user-info">
            <span class="user-name">👤 <?= htmlspecialchars($ho_ten) ?></span>
            <span class="user-role"><?= htmlspecialchars($role) ?></span>
        </div>
        <a href="../logout.php" class="logout-btn"
            onclick="return confirm('Bạn có chắc muốn đăng xuất không?')">
            Đăng xuất
        </a>
    </div>
</div>

<div class="container">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="quanlykhoa.php">Quản lý khoa</a>
        <a href="lop.php">Quản lý lớp</a>
        <a href="users.php">Quản lý sinh viên</a>
        <a href="admin_support.php">Quản lý yêu cầu hỗ trợ</a>
        <a href="lich_phong_add.php">Quản lý lịch phòng</a>
    </div>

    <!-- CONTENT -->
    <div class="content">