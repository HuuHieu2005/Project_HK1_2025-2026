<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng ký</title>
  <link rel="stylesheet" href="style_auth.css">
</head>
<body>
  
  <section class="auth-section">
    <div class="auth-container">
      <h2>Đăng ký</h2>
      <form class="auth-form" id="registerForm" method="post">
        <input type="text" id="fullName" name="fullName" placeholder="Họ và tên">
        <input type="email" id="email" name="email" placeholder="Email">
        <input type="password" id="password" name="password" placeholder="Mật khẩu">
        <input type="password" id="confirmPassword"  placeholder="Nhập lại mật khẩu">
        <button type="submit">Đăng ký</button>
        <div class="switch">
          Đã có tài khoản? <a href="/dangnhap">Đăng nhập</a>
        </div>
      </form>
    </div>
  </section>
 <?php
require_once __DIR__ . '/../Controller/UserController.php';
register($pdo);
?> 
  <script src="register.js"></script>
</body>
</html>
