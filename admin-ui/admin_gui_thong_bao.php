<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$ho_ten = $_SESSION['ho_ten'] ?? $_SESSION['username'];
$role   = $_SESSION['role'] ?? 'admin';

include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';
$ds = $conn->query("
    SELECT * FROM thong_bao
    ORDER BY created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Gửi thông báo</title>
    <link rel="stylesheet" href="admin.css">
</head>
<style>
    .sub-title {
        color: #666;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .notify-card {
        background: #ffffff;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        max-width: 900px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: #333;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px 12px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .form-group textarea {
        resize: vertical;
    }

    .form-actions {
        text-align: right;
        margin-top: 20px;
    }

    .btn-send {
        background: linear-gradient(90deg, #0b3c78, #1e63c5);
        color: white;
        padding: 10px 22px;
        border: none;
        border-radius: 10px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-send:hover {
        opacity: 0.9;
    }
</style>

<body>

    <!-- HEADER -->
    <div class="header">
        <div class="header-left">
            <span class="logo">🎓 QNU Support</span>
        </div>

        <div class="header-center">
            <span class="page-title">Gửi thông báo</span>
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

        <!-- ===== SIDEBAR (GIỮ NGUYÊN) ===== -->
        <!-- copy y nguyên sidebar bạn đang dùng -->

        <!-- ===== CONTENT (CHỈ PHẦN NÀY LÀ MỚI) ===== -->
        <div class="content">


            <div class="notify-card">
                <form method="post" action="admin_store_thong_bao.php" enctype="multipart/form-data">


                    <div class="form-row">
                        <div class="form-group">
                            <label>Tiêu đề thông báo</label>
                            <input type="text" name="tieu_de" placeholder="Ví dụ: Thông báo nghỉ học ngày 20/10" required>
                        </div>

                        <div class="form-group">
                            <label>Loại thông báo</label>
                            <select name="loai">
                                <option>Công văn</option>
                                <option>Nghỉ học</option>
                                <option>Thi cử</option>
                                <option>Khác</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Phạm vi gửi</label>
                            <select name="pham_vi">
                                <option value="toan_truong">Toàn trường</option>
                                <option value="khoa">Theo khoa</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Độ ưu tiên</label>
                            <select name="muc_do">
                                <option>Bình thường</option>
                                <option>Khẩn</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nội dung thông báo</label>
                        <textarea name="noi_dung" rows="6"
                            placeholder="Nhập nội dung chi tiết của thông báo..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Đính kèm file</label>
                        <input type="file" name="file_dinh_kem" accept=".pdf,.doc,.docx,.jpg,.png">
                        <small style="color:#666">
                            Cho phép: PDF, Word, JPG, PNG
                        </small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-send">
                            📤 Gửi thông báo
                        </button>
                    </div>

                </form>
            </div>
            <h2>📜 Lịch sử thông báo đã gửi</h2>

            <table border="1" width="100%" cellpadding="10" cellspacing="0">
                <tr style="background:#f2f2f2">
                    <th>Tiêu đề</th>
                    <th>Loại</th>
                    <th>Mức độ</th>
                    <th>Ngày gửi</th>
                    <th>Hành động</th>
                </tr>

                <?php foreach ($ds as $tb): ?>
                    <tr>
                        <td><?= htmlspecialchars($tb['tieu_de']) ?></td>
                        <td><?= htmlspecialchars($tb['loai']) ?></td>
                        <td>
                            <?php if ($tb['muc_do'] == 'Khẩn'): ?>
                                <span style="color:red;font-weight:bold">Khẩn</span>
                            <?php else: ?>
                                Bình thường
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($tb['created_at'])) ?></td>
                        <td>
                            <a href="admin_thong_bao_view.php?id=<?= $tb['id'] ?>">Xem</a> |
                            <a href="admin_thong_bao_edit.php?id=<?= $tb['id'] ?>">Sửa / Gửi lại</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>


        </div>
    </div>

</body>

</html>