<?php
// Lấy lỗi từ query string nếu có
$error = $_GET['error'] ?? null;
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng nhập - QNU Support</title>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap");

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Roboto", sans-serif;
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.45), rgba(0, 0, 0, 0.45)), url("https://sceneplus.vn/storage/photos/shares/CONG/CANH-QUAN/DH-QUY-NHON/bia1.webp") center/cover no-repeat fixed;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.97);
            padding: 50px 40px;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            width: 420px;
            text-align: center;
            backdrop-filter: blur(8px);
        }

        .logo {
            font-size: 48px;
            font-weight: 700;
            color: #0066cc;
            margin-bottom: 8px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
        }

        .school-name {
            font-size: 22px;
            color: #003366;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .subtitle {
            color: #0088cc;
            margin-bottom: 35px;
            font-size: 16px;
            line-height: 1.5;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 16px 20px;
            margin: 12px 0;
            border: 2px solid #a0d8ef;
            border-radius: 16px;
            font-size: 16px;
            background: #f0faff;
            transition: all 0.3s;
            color: #333;
        }

        input:focus {
            outline: none;
            border-color: #0066cc;
            background: white;
            box-shadow: 0 0 0 4px rgba(0, 102, 204, 0.15);
        }

        input::placeholder {
            color: #88c8e8;
        }

        button {
            width: 100%;
            padding: 16px;
            background: #0066cc;
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.3s;
            box-shadow: 0 8px 20px rgba(0, 102, 204, 0.3);
        }

        button:hover {
            background: #0055aa;
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0, 102, 204, 0.4);
        }

        .footer {
            margin-top: 35px;
            color: #0066cc;
            font-size: 14px;
        }

        .footer a {
            color: #0066cc;
            text-decoration: none;
            font-weight: 500;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        @media (max-width:480px) {
            .login-container {
                width: 90%;
                padding: 40px 25px;
                border-radius: 20px;
            }

            .logo {
                font-size: 42px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="logo">QNU Support</div>
        <div class="school-name">Trường Đại học Quy Nhơn</div>
        <p class="subtitle">Hệ thống hỗ trợ nội bộ</p>

        <form action="auth/login_process.php" method="post">
            <input type="text" name="username" placeholder="Tên đăng nhập" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <button type="submit">Đăng nhập</button>
        </form>

        <?php if ($error === 'empty'): ?>
            <p style="color:red; margin-top:15px;">⚠️ Nhập đủ thông tin</p>
        <?php elseif ($error === 'invalid'): ?>
            <p style="color:red; margin-top:15px;">❌ Sai tài khoản hoặc mật khẩu</p>
        <?php endif; ?>

        <div class="footer">
            <p>© 2026 QNU Chat. <a href="#">Liên hệ</a></p>
        </div>
    </div>
</body>

</html>