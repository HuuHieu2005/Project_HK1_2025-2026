<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bảng điều khiển Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      overflow-x: hidden;
    }

    /* Sidebar */
    .sidebar {
      width: 250px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      background: linear-gradient(180deg, #212529 0%, #343a40 100%);
      color: #fff;
      padding-top: 20px;
      box-shadow: 2px 0 8px rgba(0,0,0,0.15);
    }

    .sidebar h4 {
      text-align: center;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .sidebar a {
      display: flex;
      align-items: center;
      gap: 10px;
      color: #ddd;
      text-decoration: none;
      padding: 12px 25px;
      font-size: 15px;
      border-left: 4px solid transparent;
      transition: all 0.25s ease;
    }

    .sidebar a:hover {
      background-color: #495057;
      color: #fff;
      border-left: 4px solid #0d6efd;
      padding-left: 30px;
    }

    .sidebar a.active {
      background-color: #0d6efd;
      color: #fff;
      border-left: 4px solid #fff;
      font-weight: 600;
    }

    /* Main content */
    .content {
      margin-left: 260px;
      padding: 40px;
      transition: all 0.3s ease;
    }

    .content h2 {
      font-weight: 700;
      color: #0d6efd;
      margin-bottom: 15px;
    }

    .content p {
      color: #555;
      font-size: 16px;
    }

    .card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .footer {
      text-align: center;
      color: #999;
      font-size: 13px;
      margin-top: 50px;
    }
  </style>
</head>

<body>

  <div class="sidebar">
    <h4 class="mb-4">👑 BẢNG QUẢN TRỊ</h4>
    <a href="/products"><span>📦</span> Quản lý sản phẩm</a>
    <a href="/xacnhan"><span>🚚</span> Đơn hàng cần xác nhận</a>
    <a href="/Allorder"><span>📋</span> Trạng thái đơn hàng</a>
    <a href="/manageTK"><span>👤</span> Quản lý người dùng</a>
    <a href="/doanhthu"><span>💰</span> Doanh thu</a>
    <a href="/dangxuat" class="mt-3"><span>🚪</span> Đăng xuất</a>
  </div>

  <div class="content">
    <div class="card p-4">
      <h2>Chào mừng, Admin!</h2>
      <p>Hãy chọn một chức năng ở thanh bên trái để bắt đầu quản lý hệ thống của bạn.</p>
    </div>

    <div class="footer">© 2025 Quản trị hệ thống | Thiết kế bởi Hữu Hiệu</div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
