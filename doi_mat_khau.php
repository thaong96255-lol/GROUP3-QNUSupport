<?php
session_start();
// Bao gồm layout (Header + Sidebar đã mở sẵn thẻ div content)
include 'sv_layout.php';
?>

<style>
    /* CSS này chỉ dành riêng cho khung đổi mật khẩu bên trong vùng Content */
    .change-pw-container {
        display: flex;
        justify-content: center;
        padding-top: 20px;
    }

    .card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 400px;
    }

    .card h2 {
        text-align: center;
        color: #0b3c78;
        margin-top: 0;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #555;
    }

    input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 16px;
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #0d6efd;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: 0.3s;
    }

    button:hover {
        background-color: #0b3c78;
    }

    .back-link {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: #666;
        text-decoration: none;
        font-size: 14px;
    }
</style>

<div class="change-pw-container">
    <div class="card">
        <h2>Đổi Mật Khẩu</h2>
        <form action="doi_mat_khau_xu_ly.php" method="POST">
            <div class="form-group">
                <label>Mật khẩu cũ</label>
                <input type="password" name="old_password" placeholder="Nhập mật khẩu hiện tại" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu mới</label>
                <input type="password" name="new_password" placeholder="Nhập mật khẩu mới" required>
            </div>
            <div class="form-group">
                <label>Xác nhận mật khẩu mới</label>
                <input type="password" name="confirm_password" placeholder="Nhập lại mật khẩu mới" required>
            </div>
            <button type="submit" name="submit">Cập nhật mật khẩu</button>
            <a href="sv_index.php" class="back-link">← Quay lại trang chủ</a>
        </form>
    </div>
</div>

<?php

?>