<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

if (!isset($_GET['id'])) {
    header("Location: thong_bao.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM thong_bao WHERE id = ?");
$stmt->execute([$id]);
$tb = $stmt->fetch();

if (!$tb) {
    echo "Thông báo không tồn tại";
    exit();
}
?>
<?php include 'sv_layout.php'; ?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($tb['tieu_de']) ?></title>

    <style>
        body {
            background: #f4f6fb;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        .sv-wrapper {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .notify-card {
            background: #ffffff;
            padding: 32px;
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.08);
        }

        .notify-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .notify-header h2 {
            margin: 0;
            color: #0b3c78;
            font-size: 26px;
            line-height: 1.3;
        }

        .badge {
            padding: 7px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: bold;
            color: #fff;
            white-space: nowrap;
        }

        .urgent {
            background: linear-gradient(90deg, #e53935, #ff7043);
        }

        .normal {
            background: linear-gradient(90deg, #43a047, #66bb6a);
        }

        .notify-meta {
            display: flex;
            gap: 35px;
            margin: 18px 0;
            color: #555;
            font-size: 14px;
        }

        .notify-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .notify-content {
            margin-top: 22px;
            line-height: 1.75;
            font-size: 15.5px;
            color: #333;
        }

        .notify-file {
            margin-top: 28px;
            padding: 16px 18px;
            background: #f3f6ff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .notify-file a {
            color: #1e63c5;
            font-weight: 600;
            text-decoration: none;
            word-break: break-all;
        }

        .notify-file a:hover {
            text-decoration: underline;
        }

        .notify-actions {
            margin-top: 35px;
            text-align: right;
        }

        .btn-back {
            padding: 9px 22px;
            background: #0b3c78;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-back:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>

    <div class="sv-wrapper">

        <div class="notify-card">

            <div class="notify-header">
                <h2><?= htmlspecialchars($tb['tieu_de']) ?></h2>

                <span class="badge <?= $tb['muc_do'] === 'Khẩn' ? 'urgent' : 'normal' ?>">
                    <?= htmlspecialchars($tb['muc_do']) ?>
                </span>
            </div>

            <div class="notify-meta">
                <span>📌 <b>Loại:</b> <?= htmlspecialchars($tb['loai']) ?></span>
                <span>🕒 <b>Ngày gửi:</b> <?= date('d/m/Y H:i', strtotime($tb['created_at'])) ?></span>
            </div>

            <hr>

            <div class="notify-content">
                <?= nl2br(htmlspecialchars($tb['noi_dung'])) ?>
            </div>

            <?php if (!empty($tb['file_dinh_kem'])): ?>
                <div class="notify-file">
                    📎 <b>Tệp đính kèm:</b>
                    <a href="/qnu_support/uploads/thongbao/<?= htmlspecialchars($tb['file_dinh_kem']) ?>" target="_blank">
                        <?= htmlspecialchars($tb['file_dinh_kem']) ?>
                    </a>
                </div>
            <?php endif; ?>


            <div class="notify-actions">
                <a href="thong_bao.php" class="btn-back">⬅ Quay lại danh sách</a>
            </div>

        </div>

    </div>

</body>

</html>