<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id  = $_SESSION['user_id'];
$tieu_de  = trim($_POST['tieu_de'] ?? '');
$noi_dung = trim($_POST['noi_dung'] ?? '');
$loai     = $_POST['loai'] ?? '';

if ($tieu_de === '' || $noi_dung === '' || $loai === '') {
    header("Location: create_support.php?error=1");
    exit();
}

$sql = "INSERT INTO support_requests 
        (user_id, tieu_de, noi_dung, loai, trang_thai)
        VALUES (:user_id, :tieu_de, :noi_dung, :loai, 'Chờ xử lý')";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ':user_id'  => $user_id,
    ':tieu_de'  => $tieu_de,
    ':noi_dung' => $noi_dung,
    ':loai'     => $loai
]);

header("Location: create_support.php?success=1");
exit();
