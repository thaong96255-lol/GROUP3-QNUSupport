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
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="admin.css" />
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
        <span class="user-name">👤
          <?= htmlspecialchars($ho_ten) ?></span>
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
      <a href="quanlykhoa.php"> Quản lý khoa</a>
      <a href="lop.php"> Quản lý lớp</a>
      <a href="users.php"> Quản lý sinh viên</a>
      <a href="admin_support.php" class="active"> Quản lý yêu cầu hỗ trợ</a>
      <a href="lich_phong_add.php" class="active">Quản lý lịch phòng</a>
      <a href="admin_gui_thong_bao.php" class="active">Thông báo</a>
    </div>

    <!-- CONTENT -->
    <div class="content">
      <h2>
        Xin chào,
        <?= htmlspecialchars($ho_ten) ?>
      </h2>
      <p>
        Tài khoản:
        <?= htmlspecialchars($_SESSION['username']) ?>
      </p>
      <p>
        Quyền:
        <?= htmlspecialchars($role) ?>
      </p>

      <h2>Tổng quan hệ thống</h2>
      <div class="card-box">
        <div class="card">KHOA<br /><b>5</b></div>
        <div class="card">LỚP<br /><b>20</b></div>
        <div class="card">SINH VIÊN<br /><b>450</b></div>
        <div class="card">ADMIN KHOA<br /><b>20</b></div>
      </div>

      <div class="system-info">
        <h3>ℹ️ Thông tin hệ thống</h3>
        <ul>
          <li>
            Vai trò đăng nhập: <b><?= htmlspecialchars($role) ?></b>
          </li>
          <li>Năm học hiện tại: <b>2025 – 2026</b></li>
          <li>Trạng thái hệ thống: <b>Đang hoạt động</b></li>
        </ul>
      </div>

      <div class="recent-activity">
        <h3>🕒 Hoạt động gần đây</h3>
        <ul>
          <li>Thêm khoa Công nghệ thông tin</li>
          <li>Thêm lớp K64A – CNTT</li>
          <li>Import 120 sinh viên</li>
          <li>Admin khoa Kinh tế đăng nhập</li>
        </ul>
      </div>

      <div class="quick-action">
        <h3>⚡ Thao tác nhanh</h3>
        <ul>
          <li><a href="quanlykhoa.php">➕ Thêm khoa</a></li>
          <li><a href="lop.php">➕ Thêm lớp</a></li>
          <li><a href="users.php">➕ Thêm người dùng</a></li>
        </ul>
      </div>

      <div class="note">
        <h3>📌 Ghi chú</h3>
        <p>
          Super Admin có quyền quản lý toàn bộ khoa, lớp và người dùng trong
          hệ thống. Admin Khoa chỉ được quản lý dữ liệu thuộc khoa của mình.
        </p>
      </div>
    </div>
  </div>
</body>

</html>