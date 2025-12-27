<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Sửa sản phẩm</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f5f7fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .form-container {
      max-width: 650px;
      margin: 40px auto;
      padding: 25px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }
    .form-control, .btn {
      border-radius: 8px;
    }
    .btn-primary {
      width: 100%;
      padding: 10px;
      font-size: 16px;
    }
    .current-image {
      margin-top: 10px;
    }
    .current-image img {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 4px;
      background: #fafafa;
    }
  </style>
</head>
<body>

<div class="form-container">
  <h2>Sửa sản phẩm</h2>
  <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
          <label class="form-label">Tên sản phẩm</label>
          <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" class="form-control" required>
      </div>

      <div class="mb-3">
          <label class="form-label">Giá</label>
          <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" class="form-control" required>
      </div>
       <div class="mb-3">
          <label class="form-label">Giá bán</label>
          <input type="number" step="0.01" 
       name="sale" 
       value="<?= htmlspecialchars($product['sale'] ?? '' ) ?>" 
       class="form-control" 
       required>

      </div>

      <div class="mb-3">
          <label class="form-label">Loại sản phẩm</label>
          <select name="category_id" class="form-control" required>
              <?php foreach ($categories as $cat): ?>
                  <option value="<?= $cat['id'] ?>" <?= $cat['id']==$product['category_id']?'selected':'' ?>>
                      <?= htmlspecialchars($cat['name']) ?>
                  </option>
              <?php endforeach; ?>
          </select>
      </div>

      <div class="mb-3">
          <label class="form-label">Số lượng</label>
          <input type="number" name="quantity" value="<?= $product['quantity'] ?>" class="form-control" required>
      </div>

      <!-- ✅ Mô tả sản phẩm -->
      <div class="mb-3">
          <label class="form-label">Mô tả sản phẩm</label>
          <textarea name="description" rows="4" class="form-control"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
      </div>

      <!-- ✅ Tình trạng -->
      <div class="mb-3">
          <label class="form-label">Tình trạng</label>
          <select name="status" class="form-control">
              <option value="đang kinh doanh" <?= ($product['status'] === 'đang kinh doanh') ? 'selected' : '' ?>>Đang kinh doanh</option>
              <option value="ngừng kinh doanh" <?= ($product['status'] === 'ngừng kinh doanh') ? 'selected' : '' ?>>Ngừng kinh doanh</option>
          </select>
      </div>

      <div class="mb-3">
          <label class="form-label">Ảnh hiện tại</label>
          <div class="current-image">
              <?php if (!empty($product['image_url'])): ?>
                  <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="Ảnh sản phẩm" width="150">
              <?php else: ?>
                  <p><i>Chưa có ảnh</i></p>
              <?php endif; ?>
          </div>
          <br>
          <input type="file" name="image" class="form-control">
      </div>

      <button type="submit" class="btn btn-primary">Lưu</button>
  </form>
</div>

</body>
</html>
