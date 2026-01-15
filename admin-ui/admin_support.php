<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$ho_ten = $_SESSION['ho_ten'] ?? $_SESSION['username'];
$role   = $_SESSION['role'] ?? 'user';

include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

// Xử lý filter
$khoa_filter = $_GET['khoa'] ?? '';
$lop_filter = $_GET['lop'] ?? '';
$trangthai_filter = $_GET['trangthai'] ?? '';

// Lấy danh sách khoa/lop cho filter
$khoa_list = $conn->query("SELECT * FROM khoa")->fetchAll(PDO::FETCH_ASSOC);
$lop_list = $conn->query("SELECT * FROM lop")->fetchAll(PDO::FETCH_ASSOC);

// Query chính
$sql = "
    SELECT sr.*, u.ho_ten, k.ten_khoa, l.ten_lop
    FROM support_requests sr
    JOIN users u ON sr.user_id = u.id
    LEFT JOIN khoa k ON u.khoa_id = k.id
    LEFT JOIN lop l ON u.lop_id = l.id
    WHERE 1
";

$params = [];

if ($khoa_filter) {
    $sql .= " AND k.id = ?";
    $params[] = $khoa_filter;
}
if ($lop_filter) {
    $sql .= " AND l.id = ?";
    $params[] = $lop_filter;
}
if ($trangthai_filter) {
    $sql .= " AND sr.trang_thai = ?";
    $params[] = $trangthai_filter;
}

$sql .= " ORDER BY sr.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <title>Quản lý yêu cầu hỗ trợ</title>
    <link rel="stylesheet" href="admin.css" />
</head>

<body>
    <!-- HEADER -->
    <div class="header">
        <div class="header-left">
            <span class="logo">🎓 QNU Support</span>
        </div>

        <div class="header-center">
            <span class="page-title">Quản lý yêu cầu hỗ trợ</span>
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
            <a href="quanlykhoa.php"> Quản lý khoa</a>
            <a href="lop.php"> Quản lý lớp</a>
            <a href="users.php"> Quản lý sinh viên</a>
            <a href="admin_support.php" class="active"> Quản lý yêu cầu hỗ trợ</a>
            <a href="lich_phong_add.php" class="active">Quản lý lịch phòng</a>
            <a href="admin_gui_thong_bao.php" class="active">Thông báo</a>
        </div>

        <!-- CONTENT -->
        <div class="content">
            <h2>📨 Danh sách yêu cầu hỗ trợ</h2>

            <!-- FILTER -->
            <form method="get" style="margin-bottom:15px;">
                <select name="khoa">
                    <option value="">-- Chọn khoa --</option>
                    <?php foreach ($khoa_list as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= $k['id'] == $khoa_filter ? 'selected' : '' ?>><?= $k['ten_khoa'] ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="lop">
                    <option value="">-- Chọn lớp --</option>
                    <?php foreach ($lop_list as $l): ?>
                        <option value="<?= $l['id'] ?>" <?= $l['id'] == $lop_filter ? 'selected' : '' ?>><?= $l['ten_lop'] ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="trangthai">
                    <option value="">-- Trạng thái --</option>
                    <option value="Chờ xử lý" <?= $trangthai_filter == 'Chờ xử lý' ? 'selected' : '' ?>>Chờ xử lý</option>
                    <option value="Đã xử lý" <?= $trangthai_filter == 'Đã xử lý' ? 'selected' : '' ?>>Đã xử lý</option>
                </select>
                <button type="submit">Lọc</button>
            </form>

            <table border="1" cellpadding="10" cellspacing="0" width="100%" style="background:white;">
                <tr style="background:#f2f2f2">
                    <th>Sinh viên</th>
                    <th>Khoa</th>
                    <th>Lớp</th>
                    <th>Tiêu đề</th>
                    <th>Loại</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
                <?php if (count($rows) == 0): ?>
                    <tr>
                        <td colspan="7" align="center">Chưa có yêu cầu nào</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['ho_ten']) ?></td>
                        <td><?= htmlspecialchars($r['ten_khoa']) ?></td>
                        <td><?= htmlspecialchars($r['ten_lop']) ?></td>
                        <td><?= htmlspecialchars($r['tieu_de']) ?></td>
                        <td><?= htmlspecialchars($r['loai']) ?></td>
                        <td><?= htmlspecialchars($r['trang_thai']) ?></td>
                        <td>
                            <button onclick="openModal('modal-<?= $r['id'] ?>')">Xem / Trả lời</button>
                        </td>
                    </tr>

                    <!-- MODAL CHI TIẾT -->
                    <div id="modal-<?= $r['id'] ?>" class="modal">
                        <div class="modal-content" style="width:50%; margin:50px auto; padding:20px; border-radius:10px; background:white;">
                            <span class="close" onclick="closeModal('modal-<?= $r['id'] ?>')">&times;</span>
                            <h3><?= htmlspecialchars($r['tieu_de']) ?></h3>
                            <p><b>Sinh viên gửi:</b></p>
                            <p><?= nl2br(htmlspecialchars($r['noi_dung'])) ?></p>
                            <p><b>Loại:</b> <?= htmlspecialchars($r['loai']) ?></p>
                            <p><b>Trạng thái:</b> <?= htmlspecialchars($r['trang_thai']) ?></p>

                            <form method="post" action="admin_support_reply.php">
                                <input type="hidden" name="request_id" value="<?= $r['id'] ?>">
                                <label>Phản hồi admin:</label>
                                <textarea name="phan_hoi" rows="5"><?= htmlspecialchars($r['phan_hoi'] ?? '') ?></textarea>
                                <br><br>
                                <button type="submit" class="send-reply">Gửi phản hồi</button>
                            </form>
                        </div>
                    </div>

                <?php endforeach; ?>
            </table>
        </div>

        <style>
            /* Giữ nguyên header + sidebar, chỉ style modal & content */
            .modal {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1000;
            }

            .close {
                position: absolute;
                top: 10px;
                right: 15px;
                font-size: 20px;
                cursor: pointer;
            }

            textarea {
                width: 100%;
                padding: 10px;
                border-radius: 5px;
                border: 1px solid #ccc;
            }

            button.send-reply {
                background: #4CAF50;
                color: white;
                border: none;
                border-radius: 5px;
                padding: 8px 15px;
                cursor: pointer;
            }

            button.send-reply:hover {
                background: #45a049;
            }
        </style>

        <script>
            function openModal(id) {
                document.getElementById(id).style.display = 'block';
            }

            function closeModal(id) {
                document.getElementById(id).style.display = 'none';
            }
            window.onclick = function(e) {
                document.querySelectorAll('.modal').forEach(m => {
                    if (e.target == m) {
                        m.style.display = 'none';
                    }
                });
            }
        </script>

    </div>
</body>

</html>