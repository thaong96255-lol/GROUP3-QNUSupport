<?php
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

$id = $_POST['id'];
$tieu_de = $_POST['tieu_de'];
$noi_dung = $_POST['noi_dung'];

$file_sql = "";
$params = [$tieu_de, $noi_dung];

if (!empty($_FILES['file_dinh_kem']['name'])) {
    $dir = $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/uploads/thongbao/';
    $file = time() . '_' . $_FILES['file_dinh_kem']['name'];
    move_uploaded_file($_FILES['file_dinh_kem']['tmp_name'], $dir . $file);

    $file_sql = ", file_dinh_kem=?";
    $params[] = $file;
}

$params[] = $id;

$sql = "
    UPDATE thong_bao
    SET tieu_de=?, noi_dung=?, created_at=NOW()
    $file_sql
    WHERE id=?
";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

header("Location: admin_gui_thong_bao.php");
