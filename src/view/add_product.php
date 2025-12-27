<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thêm sản phẩm</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php
require_once __DIR__ . '/../Model/bootstrap.php';
$stmt = $pdo->prepare("SELECT * FROM categories");
$stmt->execute();
$categories = $stmt->fetchAll();
?>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">➕ Thêm sản phẩm mới</h4>
    </div>
    <div class="card-body">

      <!-- Hiển thị thông báo (flash message) -->
      <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success">
          <?= $_SESSION['message']; ?>
        </div>
        <?php unset($_SESSION['message']); ?>
      <?php endif; ?>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
          <?= $_SESSION['error']; ?>
        </div>
        <?php unset($_SESSION['error']); ?>
      <?php endif; ?>

      <!-- Form thêm sản phẩm -->
      <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
          <label for="name" class="form-label">Tên sản phẩm</label>
          <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <div class="mb-3">
          <label for="price" class="form-label">Giá gốc (VNĐ)</label>
          <input type="number" class="form-control" id="price" name="price" required>
        </div>
         <div class="mb-3">
          <label for="price" class="form-label">Giá bán (VNĐ)</label>
          <input type="number" class="form-control" id="sale" name="sale" required>
        </div>

        <div class="mb-3">
          <label for="category" class="form-label">Loại sản phẩm</label>
          <select class="form-select" id="category" name="category_id" required>
            <option value="">-- Chọn loại --</option>
            <?php foreach ($categories as $category): ?>
              <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="quantity" class="form-label">Số lượng</label>
          <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
        </div>

        <!-- 📝 Mô tả sản phẩm -->
        <div class="mb-3">
          <label for="description" class="form-label">Mô tả sản phẩm</label>
          <textarea class="form-control" id="description" name="description" rows="4" placeholder="Nhập mô tả chi tiết về sản phẩm..."></textarea>
        </div>

        <!-- ⚙️ Trạng thái sản phẩm -->
        <div class="mb-3">
          <label for="status" class="form-label">Trạng thái kinh doanh</label>
          <select class="form-select" id="status" name="status" required>
            <option value="đang kinh doanh">Đang kinh doanh</option>
            <option value="ngừng kinh doanh">Ngừng kinh doanh</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="image" class="form-label">Ảnh sản phẩm</label>
          <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-success">Lưu sản phẩm</button>
        <a href="/admin" class="btn btn-secondary">Quay lại</a>
      </form>
    </div>
  </div>
</div>

</body>
</html>
