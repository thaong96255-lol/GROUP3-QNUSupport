<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

// Lấy thông tin sinh viên
$mssv = $_SESSION['mssv'] ?? 'Chưa có MSSV';
$ho_ten = $_SESSION['ho_ten'] ?? 'Chưa có Họ tên';
?>


<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8" />
  <title>QNU Support</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: Arial, Helvetica, sans-serif;
    }

    body {
      margin: 0;
      background: #f4f7fb;
      color: #333;
    }

    /* ===== HEADER ===== */
    header {
      background: #0b3c78;
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    header h1 {
      margin: 0;
      cursor: pointer;
    }

    header .user-area {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    header .logout-btn {
      background: #f44336;
      color: white;
      border: none;
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      cursor: pointer;
    }

    header .logout-btn:hover {
      background: #d32f2f;
    }

    /* ===== HERO ===== */
    .hero {
      padding: 60px 20px;
      text-align: center;
      background: linear-gradient(135deg, #0b3c78, #1e6bd6);
      color: white;
    }

    .hero h2 {
      font-size: 36px;
      margin-bottom: 15px;
    }

    .hero p {
      font-size: 16px;
      max-width: 600px;
      margin: auto;
    }

    /* ===== FEATURES ===== */
    .features {
      padding: 60px 40px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
    }

    .feature-box {
      background: white;
      padding: 25px;
      border-radius: 14px;
      text-align: center;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .feature-box span {
      font-size: 34px;
      display: block;
      margin-bottom: 10px;
    }

    .feature-box h3 {
      margin-bottom: 8px;
      color: #0b3c78;
    }

    /* ===== CTA ===== */
    .cta {
      text-align: center;
      padding: 50px 20px;
    }

    .cta button {
      background: #0b3c78;
      color: white;
      border: none;
      padding: 14px 34px;
      font-size: 16px;
      border-radius: 30px;
      cursor: pointer;
    }

    .cta button:hover {
      background: #083061;
    }

    footer {
      text-align: center;
      padding: 20px;
      color: #777;
      font-size: 14px;
    }
  </style>
</head>

<body>
  <header>
    <h1>QNU Support</h1>
    <div class="user-area">
      <span> <?= htmlspecialchars($mssv) ?> | <?= htmlspecialchars($ho_ten) ?></span>
      <a href="logout.php" onclick="return confirm('Bạn có chắc muốn đăng xuất?')" class="logout-btn">Đăng xuất</a>
    </div>
  </header>




  <section class="hero">
    <h2>Xin chào đến với QNU Support</h2>
    <p>
      Nền tảng hỗ trợ sinh viên Đại học Quy Nhơn giúp kết nối – trao đổi – hỗ
      trợ học tập nhanh chóng
    </p>
  </section>

  <section class="features">

    <a href="doi_mat_khau.php" style="text-decoration:none;color:inherit">
      <div class="feature-box">
        <span>💬</span>
        <h3>Đổi mật khẩu</h3>
        <p>Sinh viên nên thay đổi mật khẩu định kì</p>
      </div>
    </a>
    <div class="feature-box" onclick="location.href='sv_phong_trong.php'">
      <span>🏫</span>
      <h3>Tra cứu phòng trống</h3>
      <p>Xem phòng học còn trống để học bù</p>
    </div>


    <a href="create_support.php" style="text-decoration:none;color:inherit">
      <div class="feature-box">
        <span>📁</span>
        <h3>Gửi yêu cầu hỗ trợ</h3>
        <p>Hỗ trợ gửi các yêu cầu như thắc mắc điểm thi, lịch thi,...</p>
      </div>
    </a>
    <a href="thong_bao.php" style="text-decoration:none;color:inherit">
      <div class="feature-box">
        <span>🔔</span>
        <h3>Thông báo admin</h3>
        <p>Nhận thông báo chính thức từ quản trị viên</p>
      </div>
    </a>



  </section>


  <footer>© 2026 QNU Support – Nền tảng hỗ trợ sinh viên</footer>
</body>

</html>