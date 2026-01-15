<?php
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM thong_bao WHERE id=?");
$stmt->execute([$id]);
$tb = $stmt->fetch();
?>
<style>
    .notify-wrapper {
        max-width: 900px;
        margin: 40px auto;
        padding: 0 20px;
        font-family: 'Segoe UI', Tahoma, sans-serif;
    }

    .notify-card {
        background: #ffffff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .notify-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .notify-header h2 {
        margin: 0;
        color: #0b3c78;
        font-size: 24px;
    }

    .badge {
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: bold;
        color: white;
    }

    .badge.urgent {
        background: linear-gradient(90deg, #e53935, #ff7043);
    }

    .badge.normal {
        background: linear-gradient(90deg, #43a047, #66bb6a);
    }

    .notify-meta {
        display: flex;
        gap: 30px;
        margin: 15px 0;
        color: #555;
        font-size: 14px;
    }

    .notify-content {
        margin-top: 20px;
        line-height: 1.7;
        font-size: 15px;
        color: #333;
    }

    .notify-file {
        margin-top: 25px;
        padding: 15px;
        background: #f4f7ff;
        border-radius: 10px;
    }

    .notify-file a {
        margin-left: 10px;
        color: #1e63c5;
        font-weight: 600;
        text-decoration: none;
    }

    .notify-file a:hover {
        text-decoration: underline;
    }

    .notify-actions {
        text-align: right;
        margin-top: 30px;
    }

    .btn-back {
        padding: 8px 18px;
        background: #0b3c78;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-back:hover {
        opacity: 0.9;
    }
</style>
<div class="notify-wrapper">

    <div class="notify-card">

        <div class="notify-header">
            <h2><?= htmlspecialchars($tb['tieu_de']) ?></h2>

            <span class="badge <?= $tb['muc_do'] == 'Khẩn' ? 'urgent' : 'normal' ?>">
                <?= htmlspecialchars($tb['muc_do']) ?>
            </span>
        </div>

        <div class="notify-meta">
            <div><b>📌 Loại:</b> <?= htmlspecialchars($tb['loai']) ?></div>
            <div><b>🕒 Ngày gửi:</b> <?= date('d/m/Y H:i', strtotime($tb['created_at'])) ?></div>
        </div>

        <hr>

        <div class="notify-content">
            <?= nl2br(htmlspecialchars($tb['noi_dung'])) ?>
        </div>

        <?php if ($tb['file_dinh_kem']): ?>
            <div class="notify-file">
                <span>📎 Tệp đính kèm:</span>
                <a href="../uploads/thongbao/<?= $tb['file_dinh_kem'] ?>" target="_blank">
                    <?= $tb['file_dinh_kem'] ?>
                </a>
            </div>
        <?php endif; ?>

        <div class="notify-actions">
            <a href="admin_gui_thong_bao.php" class="btn-back">⬅ Quay lại</a>
        </div>

    </div>
</div>