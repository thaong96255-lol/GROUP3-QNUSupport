<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Truy cập không hợp lệ');
}

$id       = (int) $_POST['id'];
$tieu_de  = trim($_POST['tieu_de']);
$noi_dung = trim($_POST['noi_dung']);

if (!$id || $tieu_de === '' || $noi_dung === '') {
    die('Thiếu dữ liệu');
}

// XỬ LÝ FILE
$file_name = null;

if (!empty($_FILES['file_dinh_kem']['name'])) {
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/uploads/thongbao/';

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_name = time() . '_' . basename($_FILES['file_dinh_kem']['name']);
    move_uploaded_file($_FILES['file_dinh_kem']['tmp_name'], $upload_dir . $file_name);
}

// UPDATE
if ($file_name) {
    $sql = "UPDATE thong_bao 
            SET tieu_de = ?, noi_dung = ?, file_dinh_kem = ?, ngay_gui = NOW()
            WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$tieu_de, $noi_dung, $file_name, $id]);
} else {
    $sql = "UPDATE thong_bao 
            SET tieu_de = ?, noi_dung = ?, ngay_gui = NOW()
            WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$tieu_de, $noi_dung, $id]);
}

header("Location: /qnu_support/admin/admin_gui_thong_bao.php?updated=1");
exit;
