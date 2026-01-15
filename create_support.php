<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

$conn = new mysqli("localhost", "root", "", "qnu_sp");

$sql = "SELECT * FROM support_requests 
        WHERE user_id = $user_id 
        ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<?php include 'sv_layout.php'; ?>

<div class="page-container">



    <div class="dashboard">

        <!-- FORM GỬI YÊU CẦU -->
        <section class="card form-card">
            <h2>Gửi yêu cầu mới</h2>
            <form method="post" action="store_support.php">
                <div class="form-group">
                    <label>Tiêu đề</label>
                    <input type="text" name="tieu_de" placeholder="Nhập tiêu đề" required>
                </div>
                <div class="form-group">
                    <label>Loại yêu cầu</label>
                    <select name="loai">
                        <option>Học vụ</option>
                        <option>Học phí</option>
                        <option>Cơ sở vật chất</option>
                        <option>Khác</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nội dung</label>
                    <textarea name="noi_dung" rows="5" placeholder="Mô tả chi tiết..." required></textarea>
                </div>
                <button type="submit" class="btn-submit">Gửi yêu cầu</button>
            </form>
        </section>

        <!-- LỊCH SỬ YÊU CẦU -->
        <section class="card history-card">
            <h2>Lịch sử yêu cầu</h2>

            <?php if ($result->num_rows == 0) { ?>
                <p class="no-request">Bạn chưa gửi yêu cầu nào.</p>
            <?php } ?>

            <div class="history-list">
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <div class="history-item">
                        <div class="item-header" onclick="toggleReply(this)">
                            <div>
                                <b><?= htmlspecialchars($row['tieu_de']) ?></b>
                                <small>Loại: <?= $row['loai'] ?></small>
                            </div>
                            <span class="badge <?= $row['trang_thai'] == 'Đã phản hồi' ? 'done' : 'waiting' ?>">
                                <?= $row['trang_thai'] ?>
                            </span>
                        </div>
                        <div class="item-body">
                            <p><b>Nội dung của bạn:</b> <?= nl2br(htmlspecialchars($row['noi_dung'])) ?></p>
                            <?php if (!empty($row['phan_hoi'])) { ?>
                                <div class="reply-content">
                                    <b>Phản hồi từ Admin:</b>
                                    <p><?= nl2br(htmlspecialchars($row['phan_hoi'])) ?></p>
                                </div>
                            <?php } else { ?>
                                <div class="reply-content waiting-text">
                                    Chờ phản hồi từ Admin...
                                </div>
                            <?php } ?>

                        </div>
                    </div>
                <?php } ?>
            </div>

        </section>

    </div>
</div>

<style>
    /* PAGE CONTAINER */
    .page-container {
        max-width: 1200px;
        margin: 30px auto;
        padding: 0 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* HEADER */
    .page-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .page-header h1 {
        font-size: 28px;
        color: #1E1E2F;
    }

    .page-header p {
        color: #666;
    }

    /* DASHBOARD LAYOUT */
    .dashboard {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 25px;
    }

    @media(max-width: 900px) {
        .dashboard {
            grid-template-columns: 1fr;
        }
    }

    /* CARD */
    .card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        padding: 25px;
        transition: transform 0.2s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    /* FORM */
    .form-card h2 {
        margin-bottom: 15px;
        color: #333;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        color: #555;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #ddd;
        font-size: 14px;
    }

    textarea {
        resize: vertical;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        background: #0b3c78;
        color: white;
        font-weight: bold;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-submit:hover {
        background: #0b3c78;
    }

    /* HISTORY */
    .history-card h2 {
        margin-bottom: 15px;
    }

    .no-request {
        color: #888;
        font-style: italic;
    }

    .history-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .history-item {
        border-radius: 12px;
        background: #f9f9fb;
        overflow: hidden;
        border-left: 5px solid #0b3c78;
        transition: 0.2s;
    }

    .history-item:hover {
        background: #f0f4ff;
    }

    .item-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 15px;
        cursor: pointer;
    }

    .item-header div b {
        font-size: 16px;
    }

    .item-body {
        padding: 0 15px 15px 15px;
        display: none;
        /* Collapsed by default */
    }

    .reply-content {
        background: #eef5ff;
        padding: 10px;
        border-radius: 8px;
        margin-top: 8px;
    }

    .waiting-text {
        color: #888;
        font-style: italic;
    }

    /* BADGE */
    .badge {
        padding: 5px 12px;
        border-radius: 50px;
        color: white;
        font-weight: 600;
        font-size: 12px;
    }

    .badge.done {
        background: linear-gradient(90deg, #0f69d7, #545bda);
    }

    .badge.waiting {
        background: linear-gradient(90deg, #554cd1, #60adec);
    }
</style>

<script>
    // Accordion function
    function toggleReply(header) {
        const body = header.nextElementSibling;
        if (body.style.display === "block") {
            body.style.display = "none";
        } else {
            body.style.display = "block";
        }
    }
</script>

<?php include 'sv_footer.php'; ?>