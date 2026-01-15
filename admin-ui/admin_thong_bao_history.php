<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/qnu_support/config/db.php';

$ds = $conn->query("
    SELECT * FROM thong_bao
    ORDER BY created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
