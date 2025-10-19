<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quản lý sản phẩm</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4 bg-light">

  <div class="container">
    <h2 class="mb-4">📦 Quản lý sản phẩm</h2>

    <!-- Nút thêm -->
    <!-- Nút thêm & Đăng xuất -->
    <div class="mb-3 d-flex justify-content-between">
      <a href="/insertProduct" class="btn btn-primary">+ Thêm sản phẩm</a>
      <a href="/dangxuat" class="btn btn-primary">🔒 Đăng xuất</a>
    </div>

    <!-- Bảng danh sách sản phẩm -->
    <table class="table table-bordered table-hover align-middle bg-white shadow-sm">
      <thead class="table-primary">
        <tr>
          <th>ID</th>
          <th>Ảnh</th>
          <th>Tên sản phẩm</th>
          <th>Loại</th>
          <th>Giá</th>
          <th>Số lượng</th>
           <th>tình trạng</th>
          <th>Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($products) {
          foreach ($products as $product) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($product['id']) . '</td>';
            echo '<td><img src="' . htmlspecialchars($product['image_url']) . '" width="60"></td>';
            echo '  <td>' . htmlspecialchars($product['product_name']) . '</td>';
            echo '<td>' . htmlspecialchars($product['category_name']) . '</td>';
            echo '  <td>' . number_format($product['price']) . '</td>';
            echo '  <td>' . number_format($product['stock_quantity']) . '</td>';
            echo '  <td>' . htmlspecialchars($product['status']) . '</td>';
            echo '    <td>';
            echo '
            <a href="/edit_form?id='.$product['id'].'" class="btn btn-warning btn-sm">✏ Sửa</a>';
            echo '<a href="/deleteProduct?id=' . $product['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Bạn có chắc muốn xóa sản phẩm này không?\');">🗑 Xóa</a>';
            echo '  </td>';
            echo ' </tr>';
          }
        }
        ?>
      </tbody>
    </table>
  </div>

</body>

</html>