<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

if (!isset($_GET['id'], $_GET['tt'])) {
    die("Thiếu dữ liệu");
}

$id = $_GET['id'];
$tt = $_GET['tt'];

$sql = "UPDATE support_requests 
        SET trang_thai = :tt 
        WHERE id = :id";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ':tt' => $tt,
    ':id' => $id
]);

header("Location: admin_support.php");
exit();
