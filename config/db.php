<?php
$host = "localhost";
$dbname = "qnu_sp";
$user = "root";        // sửa nếu khác
$pass = "";            // sửa nếu có mật khẩu

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}
