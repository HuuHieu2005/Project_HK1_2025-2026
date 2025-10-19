<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng nhập</title>
  <link rel="stylesheet" href="style_auth.css">
</head>
<body>
  <?php
require_once __DIR__ . "/../Controller/UserController.php";
  login($pdo);
  ?>
  <section class="auth-section">
    <div class="auth-container">
      <h2>Đăng nhập</h2>
      <form class="auth-form" id="loginForm" method="post">
        <input type="email" id="loginEmail" name="email" placeholder="Email">
        <input type="password" id="loginPassword"  name="password" placeholder="Mật khẩu">
        <button type="submit">Đăng nhập</button>
        <?php
        if(isset($_SESSION['err3']))
        {
          echo htmlspecialchars($_SESSION['err3']);
              unset($_SESSION['err3']); 

        }
        ?>
        <div class="switch">
          Chưa có tài khoản? <a href="/dangki">Đăng ký</a>
        </div>
      </form>
    </div>
  </section>

  <script src="login.js"></script>
</body>
</html>
