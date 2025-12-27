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
<?php
session_start();
if (!isset($_SESSION['id'])) {
  header("Location: /dangnhap"); // nếu chưa đăng nhập thì chuyển tới login
  exit;
}
?>

<body>
  <!-- Navbar -->
  <header>
    <div class="container nav-main">
      <div class="logo">ShopCôngNghệ</div>
      <div class="search-box">
        <form method="get" action="/user" style="display: flex;">
          <input type="text" name="keyword" placeholder="Bạn cần tìm gì..."
            value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>">
          <button type="submit"><i class="bi bi-search"></i></button>
        </form>
      </div>

      <div class="nav-links">
        <a href="/infor"><i class="bi bi-person-circle"></i></a>
        <a href="/cart"><i class="bi bi-cart4"></i> Giỏ hàng</a>
      </div>
    </div>
  </header>

  <!-- Banner -->
  <div class="banner container">
    <div id="slide" class="slide">
      <img src="images/slide.png" alt="Slide 1">
    </div>
    <button id="prev" class="prev"><i class="bi bi-chevron-left"></i></button>
    <button id="next" class="next"><i class="bi bi-chevron-right"></i></button>
  </div>

  <!-- Danh mục -->
  <section class="container">
    <h2 class="section-title">Danh mục</h2>
    <div class="categories">
      <div class="category"><i class="bi bi-grid"></i> <a href="/user" style="text-decoration: none;">Tất cả</a></div>
      <div class="category"><i class="bi bi-phone"></i> <a href="/user?category=1" style="text-decoration: none;">Điện thoại</a></div>
      <div class="category"><i class="bi bi-laptop"></i> <a href="/user?category=2" style="text-decoration: none;">Laptop</a></div>
      <div class="category"><i class="bi bi-earbuds"></i> <a href="/user?category=3" style="text-decoration: none;">Phụ kiện</a></div>
      <div class="category"><i class="bi bi-tv"></i> <a href="/user?category=4" style="text-decoration: none;">Gia dụng</a></div>

    </div>

  </section>

  <!-- Sản phẩm nổi bật -->
  <section class="container">
    <h2 class="section-title">sản phẩm hiện có</h2>
    <?php
    if ($products) {
      echo '<div class="products">';
      foreach ($products as $product) {
        echo '<div class="product">';
        echo '  <img src="' . htmlspecialchars($product['image_url']) . '" alt="">';
        echo '  <div class="product-info">';
        echo '    <h3><a href="/detail?id=' . $product['id'] . '">'
          . htmlspecialchars($product['name']) . '</a></h3>';
        echo '    <p>' . number_format($product['sale_price']) . '</p>';
        echo '<a onclick="return confirm(\'Bạn có muốn thêm vào giỏ hàng?\')" href="/insertToCart?id=' . $product['id'] . '" class="btn-buy">Mua ngay</a>';
        echo '  </div>';
        echo '</div>';
      }
      echo '</div>';
    }

    ?>
  </section>

  <!-- Footer -->
  <footer>
    <p>© 2025 Shop Công Nghệ. All rights reserved.</p>
    <p>
      <a href="https://www.facebook.com/Hyeu2005/">Facebook</a> |
      <a href="#">Instagram</a> |
      <a href="#">YouTube</a>
    </p>
  </footer>

</body>

</html>