<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bảng điều khiển Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      body {
          background-color: #f8f9fa;
      }
      .sidebar {
          width: 250px;
          height: 100vh;
          background-color: #343a40;
          color: white;
          position: fixed;
          top: 0;
          left: 0;
          padding-top: 20px;
      }
      .sidebar a {
          color: white;
          text-decoration: none;
          display: block;
          padding: 10px 20px;
      }
      .sidebar a:hover {
          background-color: #495057;
      }
      .content {
          margin-left: 260px;
          padding: 20px;
      }
  </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center mb-4">Quản trị</h4>
    <a href="/admin/products">📦 Quản lý sản phẩm</a>
    <a href="/admin/orders">🧾 Quản lý đơn hàng</a>
    <a href="/admin/users">👤 Quản lý người dùng</a>
    <a href="/logout">🚪 Đăng xuất</a>
</div>

<div class="content">
    <h2>Chào mừng, Admin!</h2>
    <p>Chọn một chức năng ở thanh bên trái để bắt đầu quản lý hệ thống.</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
