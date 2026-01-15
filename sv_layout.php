<?php

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$mssv   = $_SESSION['username']; // hoặc mssv
$ho_ten = $_SESSION['ho_ten'];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>QNU Support - Sinh viên</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        /* ===== HEADER ===== */
        .header {
            height: 60px;
            background: #0b3c78;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .header .logo {
            font-size: 20px;
            font-weight: bold;
        }

        .header .user {
            font-size: 14px;
        }

        .header a {
            color: #fff;
            text-decoration: none;
            margin-left: 15px;
        }

        /* ===== LAYOUT ===== */
        .container {
            display: flex;
            min-height: calc(100vh - 60px);
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 230px;
            background: #ffffff;
            border-right: 1px solid #ddd;
            padding-top: 10px;
        }

        .sidebar a {
            display: block;
            padding: 14px 20px;
            color: #333;
            text-decoration: none;
            border-left: 4px solid transparent;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #e7f1ff;
            border-left: 4px solid #0d6efd;
            color: #0d6efd;
        }

        /* ===== CONTENT ===== */
        .content {
            flex: 1;
            padding: 25px;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <div class="logo">
            <a href="sv_index.php" class="logo-link">🎓 QNU Support</a>
        </div>


        <div class="user">
            <?= htmlspecialchars($mssv) ?> |
            <?= htmlspecialchars($ho_ten) ?>
            <a href="logout.php" onclick="return confirm('Đăng xuất?')">Đăng xuất</a>
        </div>
    </div>

    <div class="container">

        <!-- SIDEBAR -->
        <div class="sidebar">
            <a href="doi_mat_khau.php">💬 Đổi mật khẩu </a>
            <a href="sv_phong_trong.php">🏫 Tra cứu phòng trống</a>
            <a href="create_support.php">📝 Gửi yêu cầu hỗ trợ</a>
            <a href="thong_bao.php">🔔 Thông báo Admin</a>
        </div>

        <!-- CONTENT -->
        <div class="content">