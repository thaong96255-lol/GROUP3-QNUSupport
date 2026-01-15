<?php
session_start();
require_once "../config/db.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// 1. Kiểm tra rỗng
if (empty($username) || empty($password)) {
    header("Location: ../login.php?error=empty");
    exit();
}

// 2. Truy vấn user
$sql = "SELECT * FROM users 
        WHERE username = :username 
        AND password = :password
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->execute([
    'username' => $username,
    'password' => $password
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// 3. Kiểm tra đăng nhập
if (!$user) {
    header("Location: ../login.php?error=invalid");
    exit();
}

// 4. Lưu session
$_SESSION['user_id']  = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['ho_ten']   = $user['ho_ten'];
$_SESSION['mssv']     = $user['mssv'];  // <- thêm dòng này
$_SESSION['role']     = $user['role'];


// 5. PHÂN QUYỀN + ĐIỀU HƯỚNG
switch ($user['role']) {

    case 'super_admin':
        header("Location: ../admin-ui/quanlykhoa.php");
        break;

    case 'admin':
        header("Location: ../dashboarkhoa.php");
        break;

    case 'user':
        header("Location: ../sv_index.php");
        break;

    default:
        // role không hợp lệ
        session_destroy();
        header("Location: ../login.php?error=invalid");
}

exit();
