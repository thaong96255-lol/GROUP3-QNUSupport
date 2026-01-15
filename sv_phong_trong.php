<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<?php include 'sv_layout.php'; ?>
<style>
    .page-container {
        max-width: 1100px;
        margin: 40px auto;
        padding: 0 20px;
        font-family: 'Segoe UI', sans-serif;
    }

    /* CARD CHÍNH */
    .lookup-card {
        background: #ffffff;
        border-radius: 22px;
        padding: 30px;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.08);
    }

    /* HEADER */
    .lookup-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .lookup-header h2 {
        margin: 0;
        color: #0b3c78;
    }

    .lookup-header p {
        margin-top: 6px;
        color: #666;
        font-size: 14px;
    }

    .lookup-icon {
        font-size: 46px;
    }

    /* FORM */
    .lookup-form {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        align-items: end;
    }

    .input-box label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        color: #444;
    }

    .input-box input,
    .input-box select {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        border: 1px solid #ddd;
        font-size: 14px;
    }

    /* BUTTON */
    .btn-search {
        padding: 13px;
        background: linear-gradient(90deg, #0b3c78, #1e63c5);
        color: white;
        border: none;
        border-radius: 14px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-search:hover {
        opacity: 0.9;
    }

    /* KẾT QUẢ */
    .result-section {
        margin-top: 35px;
    }

    .result-section h3 {
        margin-bottom: 15px;
        color: #333;
    }

    .room-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
        gap: 15px;
    }

    .room-card-item {
        background: #f3f6ff;
        padding: 16px;
        border-radius: 16px;
        text-align: center;
        font-weight: 600;
        color: #0b3c78;
        transition: 0.2s;
    }

    .room-card-item:hover {
        background: #e5ecff;
        transform: translateY(-3px);
    }

    .room-icon {
        display: block;
        font-size: 26px;
        margin-bottom: 6px;
    }

    .empty-result {
        padding: 20px;
        background: #f9f9f9;
        border-radius: 14px;
        color: #999;
        font-style: italic;
    }

    /* MOBILE */
    @media(max-width: 768px) {
        .lookup-form {
            grid-template-columns: 1fr;
        }
    }
</style>
<?php
// KẾT NỐI DB (PDO)
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

// LẤY DANH SÁCH TÒA
$toa = $conn->query("SELECT * FROM toa_nha")->fetchAll(PDO::FETCH_ASSOC);

$ds_phong = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ngay   = $_POST['ngay'];
    $ca     = $_POST['ca'];
    $toa_id = $_POST['toa_id'];

    $sql = "
        SELECT * FROM phong_hoc
        WHERE toa_id = :toa
        AND id NOT IN (
            SELECT phong_id FROM lich_phong
            WHERE ngay = :ngay AND ca = :ca
        )
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':toa'  => $toa_id,
        ':ngay' => $ngay,
        ':ca'   => $ca
    ]);

    $ds_phong = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!-- ===== NỘI DUNG TRANG ===== -->
<div class="page-container">

    <div class="lookup-card">
        <div class="lookup-header">
            <div>
                <h2>Tra cứu phòng học trống</h2>
                <p>Hệ thống hỗ trợ tìm nhanh phòng học chưa được sử dụng</p>
            </div>
            <div class="lookup-icon"></div>
        </div>

        <form method="post" class="lookup-form">
            <div class="input-box">
                <label>Ngày</label>
                <input type="date" name="ngay" required>
            </div>

            <div class="input-box">
                <label>Ca học</label>
                <select name="ca">
                    <option>Sáng</option>
                    <option>Chiều</option>
                    <option>Tối</option>
                </select>
            </div>

            <div class="input-box">
                <label>Tòa nhà</label>
                <select name="toa_id">
                    <?php foreach ($toa as $t) { ?>
                        <option value="<?= $t['id'] ?>">
                            <?= $t['ten_toa'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <button class="btn-search">
                🔍 Tra cứu
            </button>
        </form>

        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST') { ?>
            <div class="result-section">
                <h3>Kết quả tra cứu</h3>

                <?php if ($ds_phong) { ?>
                    <div class="room-grid">
                        <?php foreach ($ds_phong as $p) { ?>
                            <div class="room-card-item">
                                <span class="room-icon">📘</span>
                                <span class="room-name"><?= $p['ten_phong'] ?></span>
                            </div>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <div class="empty-result">
                        ❌ Không có phòng trống phù hợp
                    </div>
                <?php } ?>
            </div>
        <?php } ?>

    </div>
</div>


<?php include 'sv_footer.php'; ?>