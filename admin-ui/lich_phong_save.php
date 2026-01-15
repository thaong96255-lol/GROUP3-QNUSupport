<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Truy cập không hợp lệ');
}

$phong_id    = (int) $_POST['phong_id'];
$ngay        = $_POST['ngay'];
$ca          = $_POST['ca'];
$gio_bd      = $_POST['gio_bat_dau'];
$gio_kt      = $_POST['gio_ket_thuc'];

$sql = "INSERT INTO lich_phong
        (phong_id, ngay, ca, gio_bat_dau, gio_ket_thuc)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->execute([$phong_id, $ngay, $ca, $gio_bd, $gio_kt]);

header("Location: lich_phong_add.php?success=1");
exit;
