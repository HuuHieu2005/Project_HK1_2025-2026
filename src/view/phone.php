<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shop Công Nghệ</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/bootstrap.php";


  ?>
  <!-- Navbar -->
  <header>
    <div class="container nav-main">
      <div class="logo">ShopCôngNghệ</div>
      <div class="search-box">
        <input type="text" placeholder="Bạn cần tìm gì...">
        <button><i class="bi bi-search"></i></button>
      </div>
      <div class="nav-links">
        <a href="#"><i class="bi bi-person"></i> Đăng nhập</a>
        <a href="#"><i class="bi bi-cart4"></i> Giỏ hàng</a>
      </div>
    </div>
  </header>

  <!-- Banner -->
  <div class="banner container">
    <div id="slide" class="slide">
      <img src="img/slide.png" alt="Slide 1">
    </div>
    <button id="prev" class="prev"><i class="bi bi-chevron-left"></i></button>
    <button id="next" class="next"><i class="bi bi-chevron-right"></i></button>
  </div>

  <!-- Danh mục -->
  <section class="container">
    <h2 class="section-title">Danh mục</h2>
    <div class="categories">
      <div class="category"><i class="bi bi-phone"></i> Điện thoại</div>
      <div class="category"><i class="bi bi-laptop"></i> <a href="laptop.php">Laptop</a></div>
      <div class="category"><i class="bi bi-earbuds"></i> Phụ kiện</div>
      <div class="category"><i class="bi bi-tv"></i> Gia dụng</div>
    </div>
  </section>

  <!-- Sản phẩm nổi bật -->
  <section class="container">
    <h2 class="section-title">Điện thoại hiện có</h2>

    <?php
    try {
      $sql = "SELECT p.id, p.name, p.price, i.image_url
FROM products p, product_images i
WHERE p.id = i.product_id and p.category_id=1;
";
      $stmt = $pdo->query($sql);
      $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
      die("Kết nối thất bại: " . $e->getMessage());
    }
    if ($products) {
      echo '<div class="products">';
      foreach ($products as $product) {
        echo '<div class="product">';
        echo '  <img src="' . htmlspecialchars($product['image_url']) . '" alt="">';
        echo '  <div class="product-info">';
        echo '    <h3>' . htmlspecialchars($product['name']) . '</h3>';
        echo '    <p>' . number_format($product['price']) . '</p>';
        echo '    <a href="#" class="btn-buy">Mua ngay</a>';
        echo '  </div>';
        echo '</div>'; // ✅ đóng product
      }
      echo '</div>'; // ✅ đóng products
    }

    ?>
  </section>

  <!-- Footer -->
  <footer>
    <p>© 2025 Shop Công Nghệ. All rights reserved.</p>
    <p>
      <a href="#">Facebook</a> |
      <a href="#">Instagram</a> |
      <a href="#">YouTube</a>
    </p>
  </footer>

</body>

</html>