<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

/* LẤY THÔNG BÁO */
$ds = $conn->query("
    SELECT id, tieu_de, loai, muc_do, created_at
    FROM thong_bao
    ORDER BY created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'sv_layout.php'; ?>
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

    .sv-wrapper h2 {
        margin-bottom: 20px;
        color: #0b3c78;
    }

    .tb-card {
        background: #fff;
        padding: 18px 22px;
        border-radius: 14px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: 0.2s;
    }

    .tb-card:hover {
        transform: translateY(-2px);
    }

    .tb-left h4 {
        margin: 0 0 5px;
        color: #222;
    }

    .tb-meta {
        font-size: 13px;
        color: #666;
    }

    .badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        color: #fff;
    }

    .urgent {
        background: linear-gradient(90deg, #e53935, #ff7043);
    }

    .normal {
        background: linear-gradient(90deg, #43a047, #66bb6a);
    }

    a {
        text-decoration: none;
    }
</style>

<div class="sv-wrapper">

    <h2>🔔 Thông báo mới</h2>

    <?php foreach ($ds as $tb): ?>
        <a href="thong_bao_chi_tiet.php?id=<?= $tb['id'] ?>">
            <div class="tb-card">

                <div class="tb-left">
                    <h4><?= htmlspecialchars($tb['tieu_de']) ?></h4>
                    <div class="tb-meta">
                        📌 <?= htmlspecialchars($tb['loai']) ?> |
                        🕒 <?= date('d/m/Y H:i', strtotime($tb['created_at'])) ?>
                    </div>
                </div>

                <span class="badge <?= $tb['muc_do'] == 'Khẩn' ? 'urgent' : 'normal' ?>">
                    <?= htmlspecialchars($tb['muc_do']) ?>
                </span>

            </div>
        </a>
    <?php endforeach; ?>

</div>