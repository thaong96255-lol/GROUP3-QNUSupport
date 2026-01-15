<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

$tieu_de  = $_POST['tieu_de'];
$loai     = $_POST['loai'];
$pham_vi  = $_POST['pham_vi'];
$muc_do   = $_POST['muc_do'];
$noi_dung = $_POST['noi_dung'];

$file_name = null;

/* ===== XỬ LÝ FILE ===== */
if (!empty($_FILES['file_dinh_kem']['name'])) {

    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/uploads/thongbao/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }



    // Tạo tên file không trùng
    $file_name = time() . '_' . basename($_FILES['file_dinh_kem']['name']);
    $target = $upload_dir . $file_name;

    move_uploaded_file($_FILES['file_dinh_kem']['tmp_name'], $target);
}

/* ===== LƯU DB ===== */
$sql = "INSERT INTO thong_bao
        (tieu_de, loai, pham_vi, muc_do, noi_dung, file_dinh_kem, created_at)
        VALUES (?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->execute([
    $tieu_de,
    $loai,
    $pham_vi,
    $muc_do,
    $noi_dung,
    $file_name
]);

header("Location: admin_gui_thong_bao.php?success=1");
exit();
