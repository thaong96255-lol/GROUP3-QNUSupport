<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$ho_ten = $_SESSION['ho_ten'] ?? $_SESSION['username'];
$role = $_SESSION['role'] ?? 'user';

// --- Kết nối database ---
$host = 'localhost';
$db   = 'qnu_sp';
$user = 'root';
$pass = ''; // đổi theo password của bạn
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Kết nối DB thất bại: " . $e->getMessage());
}

// --- Xử lý thêm khoa ---
if (isset($_POST['them_khoa'])) {
    $ma_khoa = trim($_POST['ma_khoa']);
    $ten_khoa = trim($_POST['ten_khoa']);
    $thu_ki = trim($_POST['thu_ki']);

    if ($ma_khoa && $ten_khoa && $thu_ki) {
        // Kiểm tra trùng mã khoa
        $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM khoa WHERE ma_khoa = ?");
        $stmtCheck->execute([$ma_khoa]);
        if ($stmtCheck->fetchColumn() > 0) {
            $error = "Mã khoa đã tồn tại!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO khoa (ma_khoa, ten_khoa, mo_ta) VALUES (?, ?, ?)");
            $stmt->execute([$ma_khoa, $ten_khoa, $thu_ki]);
            $message = "Thêm khoa thành công!";
        }
    } else {
        $error = "Vui lòng nhập đủ thông tin.";
    }
}

// --- Xử lý xóa khoa ---
if (isset($_GET['xoa'])) {
    $idXoa = $_GET['xoa'];
    $stmt = $pdo->prepare("DELETE FROM khoa WHERE id = ?");
    $stmt->execute([$idXoa]);
    $message = "Xóa khoa thành công!";
}

// --- Xử lý sửa khoa ---
if (isset($_POST['sua_khoa'])) {
    $id = $_POST['id_khoa'];
    $ma_khoa = trim($_POST['ma_khoa']);
    $ten_khoa = trim($_POST['ten_khoa']);
    $thu_ki = trim($_POST['thu_ki']);

    if ($ma_khoa && $ten_khoa && $thu_ki) {
        // Kiểm tra trùng mã khoa (ngoại trừ chính bản ghi đang sửa)
        $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM khoa WHERE ma_khoa = ? AND id <> ?");
        $stmtCheck->execute([$ma_khoa, $id]);
        if ($stmtCheck->fetchColumn() > 0) {
            $error = "Mã khoa đã tồn tại!";
        } else {
            $stmt = $pdo->prepare("UPDATE khoa SET ma_khoa = ?, ten_khoa = ?, mo_ta = ? WHERE id = ?");
            $stmt->execute([$ma_khoa, $ten_khoa, $thu_ki, $id]);
            $message = "Cập nhật khoa thành công!";
        }
    } else {
        $error = "Vui lòng nhập đủ thông tin.";
    }
}

// --- Lấy dữ liệu để sửa nếu có ?sua=ID ---
$khoaChinhSua = null;
if (isset($_GET['sua'])) {
    $stmt = $pdo->prepare("SELECT * FROM khoa WHERE id = ?");
    $stmt->execute([$_GET['sua']]);
    $khoaChinhSua = $stmt->fetch();
}

// --- Lấy danh sách khoa ---
$stmt = $pdo->query("SELECT * FROM khoa ORDER BY id ASC");
$dsKhoa = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard - Quản lý Khoa</title>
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
            <a href="quanlykhoa.php"> Quản lý khoa</a>
            <a href="lop.php"> Quản lý lớp</a>
            <a href="users.php"> Quản lý sinh viên</a>
            <a href="admin_support.php" class="active"> Quản lý yêu cầu hỗ trợ</a>
            <a href="lich_phong_add.php" class="active">Quản lý lịch phòng</a>
            <a href="admin_gui_thong_bao.php" class="active">Thông báo</a>
        </div>

        <!-- CONTENT -->
        <div class="content">
            <h2>Quản lý Khoa</h2>

            <?php if (!empty($message)) : ?>
                <p style="color: green;"><?= $message ?></p>
            <?php endif; ?>
            <?php if (!empty($error)) : ?>
                <p style="color: red;"><?= $error ?></p>
            <?php endif; ?>

            <!-- Form thêm/sửa khoa -->
            <form method="post">
                <?php if ($khoaChinhSua) : ?>
                    <input type="hidden" name="id_khoa" value="<?= $khoaChinhSua['id'] ?>">
                <?php endif; ?>
                <input type="text" name="ma_khoa" placeholder="Mã khoa" value="<?= $khoaChinhSua['ma_khoa'] ?? '' ?>" required>
                <input type="text" name="ten_khoa" placeholder="Tên khoa" value="<?= $khoaChinhSua['ten_khoa'] ?? '' ?>" required>
                <input type="text" name="thu_ki" placeholder="Thư kí" value="<?= $khoaChinhSua['mo_ta'] ?? '' ?>" required>
                <?php if ($khoaChinhSua) : ?>
                    <button type="submit" name="sua_khoa">Cập nhật khoa</button>
                    <a href="quanlykhoa.php">Hủy</a>
                <?php else : ?>
                    <button type="submit" name="them_khoa">Thêm khoa</button>
                <?php endif; ?>
            </form>

            <!-- Danh sách khoa -->
            <h3>Danh sách Khoa</h3>
            <table border="1" cellpadding="8" cellspacing="0">
                <tr>
                    <th>STT</th>
                    <th>Mã khoa</th>
                    <th>Tên khoa</th>
                    <th>Thư kí</th>
                    <th>Hành động</th>
                </tr>
                <?php foreach ($dsKhoa as $index => $khoa) : ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($khoa['ma_khoa']) ?></td>
                        <td><?= htmlspecialchars($khoa['ten_khoa']) ?></td>
                        <td><?= htmlspecialchars($khoa['mo_ta']) ?></td>
                        <td>
                            <a href="?sua=<?= $khoa['id'] ?>">✏️ Sửa</a> |
                            <a href="?xoa=<?= $khoa['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa khoa này không?')">🗑️ Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>

</html>