<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Lấy thông tin user
$ho_ten = $_SESSION['ho_ten'] ?? $_SESSION['username'];
$role = $_SESSION['role'] ?? 'user';

// Lấy danh sách phòng
$phong = $conn->query("
    SELECT phong_hoc.id, ten_phong, ten_toa
    FROM phong_hoc
    JOIN toa_nha ON phong_hoc.toa_id = toa_nha.id
")->fetchAll(PDO::FETCH_ASSOC);

// 🔹 LẤY DANH SÁCH LỊCH PHÒNG (PHẦN BẠN THIẾU)
$lich_phong = $conn->query("
    SELECT l.id, t.ten_toa, p.ten_phong, l.ngay, l.ca,
           l.gio_bat_dau, l.gio_ket_thuc
    FROM lich_su_dung_phong l
    JOIN phong_hoc p ON l.phong_id = p.id
    JOIN toa_nha t ON p.toa_id = t.id
    ORDER BY l.ngay DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <title>Quản lý lịch phòng</title>
    <link rel="stylesheet" href="admin.css" />
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <div class="header-left">
            <span class="logo">🎓 QNU Support</span>
        </div>

        <div class="header-center">
            <span class="page-title">Quản lý lịch phòng</span>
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
            <a href="index.php">Trang chủ</a>
            <a href="quanlykhoa.php">Quản lý khoa</a>
            <a href="lop.php">Quản lý lớp</a>
            <a href="users.php">Quản lý người dùng</a>
            <a href="admin_support.php">Quản lý yêu cầu hỗ trợ</a>
            <a href="lich_phong_add.php" class="active">Quản lý lịch phòng</a>
        </div>

        <!-- CONTENT -->
        <div class="content">

            <h2>➕ Thêm lịch sử dụng phòng</h2>

            <form method="post" action="lich_phong_save.php" class="form-box">
                <label>Phòng học</label>
                <select name="phong_id" required>
                    <option value="">-- Chọn phòng --</option>
                    <?php foreach ($phong as $p) { ?>
                        <option value="<?= $p['id'] ?>">
                            <?= $p['ten_toa'] . ' - ' . $p['ten_phong'] ?>
                        </option>
                    <?php } ?>
                </select>

                <label>Ngày sử dụng</label>
                <input type="date" name="ngay" required>

                <label>Ca học</label>
                <select name="ca" required>
                    <option>Sáng</option>
                    <option>Chiều</option>
                    <option>Tối</option>
                </select>

                <label>Giờ bắt đầu</label>
                <input type="time" name="gio_bat_dau" required>

                <label>Giờ kết thúc</label>
                <input type="time" name="gio_ket_thuc" required>

                <button type="submit">💾 Lưu lịch phòng</button>
            </form>

            <hr>

            <h2>📥 Import lịch phòng từ Excel</h2>

            <form method="post" action="lich_phong_import.php" enctype="multipart/form-data">
                <input type="file" name="excel_file" accept=".xlsx,.xls" required>
                <button type="submit">📤 Import Excel</button>
            </form>

            <hr>

            <h2>📅 Danh sách lịch sử dụng phòng</h2>

            <table class="table">
                <tr>
                    <th>Tòa</th>
                    <th>Phòng</th>
                    <th>Ngày</th>
                    <th>Ca</th>
                    <th>Giờ</th>
                    <th>Thao tác</th>
                </tr>

                <?php foreach ($lich_phong as $lp) { ?>
                    <tr>
                        <td><?= $lp['ten_toa'] ?></td>
                        <td><?= $lp['ten_phong'] ?></td>
                        <td><?= $lp['ngay'] ?></td>
                        <td><?= $lp['ca'] ?></td>
                        <td><?= $lp['gio_bat_dau'] ?> - <?= $lp['gio_ket_thuc'] ?></td>
                        <td>
                            <a href="lich_phong_xoa.php?id=<?= $lp['id'] ?>"
                                onclick="return confirm('Xóa lịch này?')">❌ Xóa</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>

        </div>
    </div>

</body>

</html>