<?php
// Giao diện quản lý sản phẩm — File admin.php

echo <<<HTML
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>📦 Quản lý sản phẩm</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 40px 20px;
    }
    h2 {
      color: #0d6efd;
      font-weight: 700;
      margin-bottom: 25px;
      text-align: center;
    }
    .btn {
      border-radius: 8px;
      font-weight: 500;
      transition: all 0.25s ease;
    }
    .btn:hover {
      transform: translateY(-2px);
    }
    .btn-primary {
      background: linear-gradient(90deg, #007bff, #0dcaf0);
      border: none;
    }
    .btn-warning {
      background: #ffc107;
      border: none;
    }
    .btn-danger {
      background: #dc3545;
      border: none;
    }
    .table {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }
    .table thead {
      background: linear-gradient(90deg, #0d6efd, #0dcaf0);
      color: white;
    }
    .table-hover tbody tr:hover {
      background-color: #e9f3ff;
    }
    .product-img {
      border-radius: 8px;
      border: 1px solid #ddd;
      transition: transform 0.3s ease;
    }
    .product-img:hover {
      transform: scale(1.1);
    }
    footer {
      text-align: center;
      margin-top: 40px;
      color: #777;
      font-size: 13px;
    }
  </style>
</head>
<body>
HTML;

// =========================
// HIỂN THỊ THÔNG BÁO SESSION
// =========================

if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success text-center fw-bold">'
        . htmlspecialchars($_SESSION['success']) .
        '</div>';
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger text-center fw-bold">'
        . htmlspecialchars($_SESSION['error']) .
        '</div>';
    unset($_SESSION['error']);
}

if (isset($_SESSION["error_message"])) {
    echo '<div class="alert alert-danger text-center fw-bold">'
        . htmlspecialchars($_SESSION["error_message"]) .
        '</div>';
    unset($_SESSION["error_message"]);
}

// =========================
// BẮT ĐẦU NỘI DUNG TRANG
// =========================

echo <<<HTML
<div class="container">
  <h2>📦 Quản lý sản phẩm</h2>

  <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
    <div class="d-flex gap-2">
      <a href="/insertProduct" class="btn btn-primary">➕ Thêm sản phẩm</a>
      <a href="/admin" class="btn btn-secondary">🏠 Trang chủ</a>
    </div>
    <a href="/dangxuat" class="btn btn-danger">🔒 Đăng xuất</a>
  </div>

  <table class="table table-bordered table-hover align-middle bg-white">
      <thead>
        <tr class="text-center">
          <th>ID</th>
          <th>Ảnh</th>
          <th>Tên sản phẩm</th>
          <th>Loại</th>
          <th>Giá gốc</th>
          <th>Giá bán</th>
          <th>Số lượng</th>
          <th>Tình trạng</th>
          <th>Thao tác</th>
        </tr>
      </thead>
      <tbody>
HTML;

// =========================
// HIỂN THỊ DANH SÁCH SẢN PHẨM
// =========================

if (!empty($products)) {
    foreach ($products as $product) {

        echo '<tr>';
        echo '<td class="text-center">' . htmlspecialchars($product["id"]) . '</td>';

        echo '<td class="text-center">';
        if (!empty($product["image_url"])) {
            echo '<img src="' . htmlspecialchars($product["image_url"]) . '" width="60" class="product-img">';
        } else {
            echo '<span class="text-muted fst-italic">Không có ảnh</span>';
        }
        echo '</td>';

        echo '<td>' . htmlspecialchars($product["product_name"]) . '</td>';
        echo '<td>' . htmlspecialchars($product["category_name"]) . '</td>';
        echo '<td class="text-end">' . number_format($product["price"]) . '₫</td>';
        echo '<td class="text-end">' . number_format($product["sale"]) . '₫</td>';
        echo '<td class="text-center">' . number_format($product["stock_quantity"]) . '</td>';
        echo '<td class="text-center fw-bold">' . htmlspecialchars($product["status"]) . '</td>';

        echo '<td class="text-center">
                <a href="/edit_form?id=' . $product["id"] . '" class="btn btn-warning btn-sm">✏ Sửa</a>
                <a href="/deleteProduct?id=' . $product["id"] . '" class="btn btn-danger btn-sm"
                   onclick="return confirm(\'Bạn có chắc muốn xóa sản phẩm này không?\');">🗑 Xóa</a>
              </td>';

        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="9" class="text-center text-muted">Không có sản phẩm nào.</td></tr>';
}

echo <<<HTML
      </tbody>
  </table>

  <footer>© 2025 Quản lý sản phẩm | Thiết kế bởi Hữu Hiệu</footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
HTML;

?>
