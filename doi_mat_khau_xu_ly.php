<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

if (isset($_POST['submit'])) {
    // 1. Kiểm tra session (giả sử bạn lưu id người dùng vào $_SESSION['user_id'] khi đăng nhập)
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $old_pw  = $_POST['old_password'];
    $new_pw  = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // 2. Kiểm tra khớp mật khẩu mới
    if ($new_pw !== $confirm) {
        echo "<script>alert('Mật khẩu mới nhập lại không khớp!'); window.history.back();</script>";
        exit();
    }

    try {
        // 3. Truy vấn lấy mật khẩu hiện tại (so sánh text thuần)
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = :id");
        $stmt->execute(['id' => $user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $user['password'] === $old_pw) {
            // 4. Cập nhật mật khẩu mới
            $update = $conn->prepare("UPDATE users SET password = :new_pw WHERE id = :id");
            $update->execute([
                'new_pw' => $new_pw,
                'id'     => $user_id
            ]);

            echo "<script>
                    alert('Đổi mật khẩu thành công!');
                    window.location.href = 'sv_index.php';
                  </script>";
        } else {
            echo "<script>alert('Mật khẩu cũ không chính xác!'); window.history.back();</script>";
        }
    } catch (PDOException $e) {
        die("Lỗi hệ thống: " . $e->getMessage());
    }
}
