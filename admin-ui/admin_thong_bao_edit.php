<?php
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM thong_bao WHERE id=?");
$stmt->execute([$id]);
$tb = $stmt->fetch();
?>

<style>
    body {
        background: #f4f6fb;
        font-family: 'Segoe UI', Tahoma, sans-serif;
    }

    .edit-wrapper {
        max-width: 800px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .edit-card {
        background: #fff;
        padding: 30px;
        border-radius: 18px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
    }

    .edit-card h2 {
        margin-bottom: 25px;
        color: #0b3c78;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        color: #333;
    }

    input[type="text"],
    textarea {
        width: 100%;
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid #d0d7e2;
        font-size: 14px;
        transition: 0.2s;
    }

    input[type="text"]:focus,
    textarea:focus {
        outline: none;
        border-color: #1e63c5;
        box-shadow: 0 0 0 3px rgba(30, 99, 197, 0.15);
    }

    .file-info {
        font-size: 14px;
        margin-top: 8px;
        color: #555;
    }

    .file-info a {
        color: #1e63c5;
        text-decoration: none;
        font-weight: 600;
    }

    .file-info a:hover {
        text-decoration: underline;
    }

    .actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 30px;
    }

    .btn-back {
        text-decoration: none;
        color: #555;
        font-weight: 600;
    }

    .btn-submit {
        background: linear-gradient(90deg, #1e63c5, #3f8efc);
        border: none;
        padding: 10px 22px;
        color: white;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-submit:hover {
        opacity: 0.9;
    }
</style>

<div class="edit-wrapper">
    <div class="edit-card">

        <h2>✏️ Chỉnh sửa & Gửi lại thông báo</h2>

        <form method="post" action="admin_gui_thong_bao_update.php" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?= $tb['id'] ?>">

            <div class="form-group">
                <label>Tiêu đề</label>
                <input type="text" name="tieu_de" value="<?= htmlspecialchars($tb['tieu_de']) ?>" required>
            </div>

            <div class="form-group">
                <label>Nội dung</label>
                <textarea name="noi_dung" rows="7" required><?= htmlspecialchars($tb['noi_dung']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Đính kèm file mới (nếu muốn thay)</label>
                <input type="file" name="file_dinh_kem">

                <?php if ($tb['file_dinh_kem']): ?>
                    <div class="file-info">
                        📎 File hiện tại:
                        <a href="../uploads/thongbao/<?= $tb['file_dinh_kem'] ?>" target="_blank">
                            <?= $tb['file_dinh_kem'] ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="actions">
                <a href="admin_gui_thong_bao.php" class="btn-back">⬅ Quay lại</a>
                <button type="submit" class="btn-submit">💾 Cập nhật & Gửi lại</button>
            </div>

        </form>

    </div>
</div>