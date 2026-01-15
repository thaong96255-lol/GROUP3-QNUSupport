<?php
session_start();

// Kiểm tra đăng nhập + quyền
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'super_admin') {
    header("Location: login.php");
    exit();
}

$ho_ten = $_SESSION['ho_ten'] ?? $_SESSION['username'];
$role   = $_SESSION['role'] ?? 'user';

// Kết nối DB
$pdo = new PDO(
    "mysql:host=localhost;dbname=qnu_sp;charset=utf8",
    "root",
    "",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$message = $error = "";

// Danh sách khoa
$dsKhoa = $pdo->query("SELECT id, ten_khoa FROM khoa")->fetchAll(PDO::FETCH_ASSOC);

// Thêm sinh viên
if (isset($_POST['submit'])) {
    $mssv    = trim($_POST['mssv']);
    $ho_ten_sv = trim($_POST['ho_ten']);
    $email   = trim($_POST['email']);
    $khoa_id = $_POST['khoa_id'];
    $lop_id  = $_POST['lop_id'];

    if (!$mssv || !$ho_ten_sv || !$khoa_id || !$lop_id) {
        $error = "Vui lòng nhập đầy đủ thông tin";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE mssv=?");
        $check->execute([$mssv]);

        if ($check->rowCount() > 0) {
            $error = "MSSV đã tồn tại";
        } else {
            // Mật khẩu mặc định = MSSV
            $password = password_hash($mssv, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO users (mssv, username, password, ho_ten, email, khoa_id, lop_id, role)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'user')
            ");
            $stmt->execute([
                $mssv,
                $mssv,
                $password,
                $ho_ten_sv,
                $email,
                $khoa_id,
                $lop_id
            ]);

            $message = "Tạo tài khoản thành công (MK mặc định là MSSV)";
        }
    }
}

// Danh sách sinh viên
$users = $pdo->query("
    SELECT u.mssv, u.username, u.ho_ten, k.ten_khoa, l.ten_lop
    FROM users u
    JOIN khoa k ON u.khoa_id = k.id
    JOIN lop l ON u.lop_id = l.id
    WHERE u.role = 'user'
    ORDER BY u.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý sinh viên</title>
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
            <a href="users.php" class="active">Quản lý sinh viên</a>
            <a href="admin_support.php">Quản lý yêu cầu hỗ trợ</a>
            <a href="lich_phong_add.php">Quản lý lịch phòng</a>
            <a href="admin_gui_thong_bao.php">Thông báo</a>
        </div>

        <!-- CONTENT -->
        <div class="content">

            <h2>➕ Thêm sinh viên</h2>

            <?php if ($message): ?><p style="color:green"><?= $message ?></p><?php endif; ?>
            <?php if ($error): ?><p style="color:red"><?= $error ?></p><?php endif; ?>

            <form method="post">
                <input name="mssv" placeholder="MSSV" required>
                <input name="ho_ten" placeholder="Họ tên" required>
                <input name="email" placeholder="Email">

                <select name="khoa_id" id="khoa" required>
                    <option value="">Chọn khoa</option>
                    <?php foreach ($dsKhoa as $k): ?>
                        <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['ten_khoa']) ?></option>
                    <?php endforeach; ?>
                </select>

                <select name="lop_id" id="lop" required>
                    <option value="">Chọn lớp</option>
                </select>

                <button name="submit">Tạo tài khoản</button>
            </form>

            <hr>

            <h2>📋 Danh sách sinh viên</h2>

            <table border="1" cellpadding="8" cellspacing="0" width="100%">
                <tr>
                    <th>MSSV</th>
                    <th>Họ tên</th>
                    <th>Username</th>
                    <th>Mật khẩu</th>
                    <th>Lớp</th>
                    <th>Khoa</th>
                </tr>

                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="6">Chưa có sinh viên</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['mssv']) ?></td>
                        <td><?= htmlspecialchars($u['ho_ten']) ?></td>
                        <td><?= htmlspecialchars($u['username']) ?></td>
                        <td>******</td>
                        <td><?= htmlspecialchars($u['ten_lop']) ?></td>
                        <td><?= htmlspecialchars($u['ten_khoa']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

        </div>
    </div>

    <script>
        document.getElementById('khoa').addEventListener('change', function() {
            fetch('get_lop.php?khoa_id=' + this.value)
                .then(res => res.json())
                .then(data => {
                    let lop = document.getElementById('lop');
                    lop.innerHTML = '<option value="">Chọn lớp</option>';
                    data.forEach(l => {
                        lop.innerHTML += `<option value="${l.id}">${l.ten_lop}</option>`;
                    });
                });
        });
    </script>

</body>

</html>