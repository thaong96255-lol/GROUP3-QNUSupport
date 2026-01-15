<?php
$pdo = new PDO("mysql:host=localhost;dbname=qnu_sp;charset=utf8mb4", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

$khoa_id = $_GET['khoa_id'] ?? 0;
$stmt = $pdo->prepare("SELECT id, ten_lop FROM lop WHERE khoa_id = ?");
$stmt->execute([$khoa_id]);
echo json_encode($stmt->fetchAll());
