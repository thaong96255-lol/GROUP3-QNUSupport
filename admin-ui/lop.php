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

// --- Lấy danh sách khoa để dropdown ---
$stmt = $pdo->query("SELECT id, ten_khoa FROM khoa ORDER BY ten_khoa ASC");
$dsKhoa = $stmt->fetchAll();

// --- Xử lý thêm lớp ---
if (isset($_POST['them_lop'])) {
    $ten_lop = trim($_POST['ten_lop']);
    $khoa_id = $_POST['khoa_id'];

    if ($ten_lop && $khoa_id) {
        $stmt = $pdo->prepare("INSERT INTO lop (ten_lop, khoa_id) VALUES (?, ?)");
        $stmt->execute([$ten_lop, $khoa_id]);
        $message = "Thêm lớp thành công!";
    } else {
        $error = "Vui lòng nhập đủ thông tin.";
    }
}

// --- Xử lý xóa lớp ---
if (isset($_GET['xoa'])) {
    $idXoa = $_GET['xoa'];
    $stmt = $pdo->prepare("DELETE FROM lop WHERE id = ?");
    $stmt->execute([$idXoa]);
    $message = "Xóa lớp thành công!";
}

// --- Xử lý sửa lớp ---
if (isset($_POST['sua_lop'])) {
    $id = $_POST['id_lop'];
    $ten_lop = trim($_POST['ten_lop']);
    $khoa_id = $_POST['khoa_id'];

    if ($ten_lop && $khoa_id) {
        $stmt = $pdo->prepare("UPDATE lop SET ten_lop = ?, khoa_id = ? WHERE id = ?");
        $stmt->execute([$ten_lop, $khoa_id, $id]);
        $message = "Cập nhật lớp thành công!";
    } else {
        $error = "Vui lòng nhập đủ thông tin.";
    }
}

// --- Lấy dữ liệu để sửa nếu có ?sua=ID ---
$lopChinhSua = null;
if (isset($_GET['sua'])) {
    $stmt = $pdo->prepare("SELECT * FROM lop WHERE id = ?");
    $stmt->execute([$_GET['sua']]);
    $lopChinhSua = $stmt->fetch();
}

// --- Lấy danh sách lớp với tên khoa ---
$stmt = $pdo->query("SELECT l.id, l.ten_lop, k.ten_khoa 
                     FROM lop l 
                     LEFT JOIN khoa k ON l.khoa_id = k.id 
                     ORDER BY l.id ASC");
$dsLop = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard - Quản lý Lớp</title>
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
            <h2>Quản lý Lớp</h2>

            <?php if (!empty($message)) : ?>
                <p style="color: green;"><?= $message ?></p>
            <?php endif; ?>
            <?php if (!empty($error)) : ?>
                <p style="color: red;"><?= $error ?></p>
            <?php endif; ?>

            <!-- Form thêm/sửa lớp -->
            <form method="post">
                <?php if ($lopChinhSua) : ?>
                    <input type="hidden" name="id_lop" value="<?= $lopChinhSua['id'] ?>">
                <?php endif; ?>
                <input type="text" name="ten_lop" placeholder="Tên lớp" value="<?= $lopChinhSua['ten_lop'] ?? '' ?>" required>
                <select name="khoa_id" required>
                    <option value="">Chọn khoa</option>
                    <?php foreach ($dsKhoa as $khoa) : ?>
                        <option value="<?= $khoa['id'] ?>" <?= ($lopChinhSua && $lopChinhSua['khoa_id'] == $khoa['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($khoa['ten_khoa']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($lopChinhSua) : ?>
                    <button type="submit" name="sua_lop">Cập nhật lớp</button>
                    <a href="lop.php">Hủy</a>
                <?php else : ?>
                    <button type="submit" name="them_lop">Thêm lớp</button>
                <?php endif; ?>
            </form>

            <!-- Danh sách lớp -->
            <h3>Danh sách Lớp</h3>
            <table border="1" cellpadding="8" cellspacing="0">
                <tr>
                    <th>STT</th>
                    <th>Tên lớp</th>
                    <th>Khoa</th>
                    <th>Hành động</th>
                </tr>
                <?php foreach ($dsLop as $index => $lop) : ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($lop['ten_lop']) ?></td>
                        <td><?= htmlspecialchars($lop['ten_khoa']) ?></td>
                        <td>
                            <a href="?sua=<?= $lop['id'] ?>">✏️ Sửa</a> |
                            <a href="?xoa=<?= $lop['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa lớp này không?')">🗑️ Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>

</html>