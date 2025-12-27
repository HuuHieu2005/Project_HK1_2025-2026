<?php
echo '<!DOCTYPE html>';
echo '<html lang="vi">';
echo '<head>';
echo '  <meta charset="UTF-8">';
echo '  <title>Chi tiết sản phẩm</title>';
echo '  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">';
echo '  <style>
          body { background: #f8f9fa; }
          .product-detail { max-width: 900px; margin: 40px auto; padding: 25px; background: #fff;
                            border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);}
          .product-img { max-width: 100%; border-radius: 12px; margin-bottom: 20px; }
          .product-title { font-size: 1.8rem; font-weight: bold; }
          .product-price { font-size: 1.4rem; color: #d63384; font-weight: bold; }
          .rating { color: #ffc107; font-size: 1.2rem; }
          .review-box { border-top: 1px solid #ddd; padding-top: 20px; margin-top: 30px; }
          .review { border-bottom: 1px solid #eee; padding: 15px 0; }
          .review:last-child { border-bottom: none; }
          .review .username { font-weight: bold; }
          .review .date { color: gray; font-size: 0.9rem; }
        </style>';
echo '</head>';
echo '<body>';

echo '<div class="container">';
echo '<div class="product-detail">';
echo '<div class="row">';

// Ảnh
echo '<div class="col-md-5 text-center">';
echo '<img src="' . htmlspecialchars($product['image_url']) . '" alt="Ảnh sản phẩm" class="product-img">';
echo '</div>';

// Thông tin
echo '<div class="col-md-7">';
echo '<h2 class="product-title">' . htmlspecialchars($product['product_name']) . '</h2>';
echo '<p><strong>Loại sản phẩm:</strong> ' . htmlspecialchars($product['category_name']) . '</p>';
echo '<p class="product-price">' . number_format($product['sale_price'], 0, ",", ".") . ' VNĐ</p>';
echo '<p><strong>Số lượng còn lại:</strong> ' . $product['stock_quantity'] . '</p>';
echo '<p><strong>Tình trạng:</strong> ' . $product['status'] . '</p>';
echo '<p><strong>Mô tả:</strong><br>' . nl2br(htmlspecialchars($product['description'] ?? "Không có mô tả")) . '</p>';

// Đánh giá trung bình
echo '<p><strong>Đánh giá trung bình:</strong> <span class="rating">';
$avg = $product['avg_rating'] ?? 0;
for ($i = 1; $i <= 5; $i++) {
    echo ($i <= $avg) ? "★" : "☆";
}
echo '</span> (' . ($product['avg_rating'] ?? 0) . '/5)</p>';

echo '<div class="d-flex gap-2">';
echo '<a class="btn btn-success" onclick="return confirm(\'Bạn có muốn thêm vào giỏ hàng?\')" href="/insertToCart?id=' . $product['id'] . '">Thêm vào giỏ hàng</a>';

echo '<a href="/" class="btn btn-secondary">Quay về trang chủ</a>';
echo '</div>';

echo '</div>'; // end col-md-7
echo '</div>'; // end row

// Phần đánh giá & bình luận
echo '<div class="review-box">';
echo '<h4>Đánh giá & Bình luận</h4>';
  if(isset($_SESSION['error1'])){
        echo '<div class="alert alert-danger" role="alert">' . htmlspecialchars($_SESSION['error1']) . '</div>';
        unset($_SESSION['error1']);
    }
if (!empty($product['reviews'])) {
  
    foreach ($product['reviews'] as $rev) {
        echo '<div class="review">';
        echo '<div class="d-flex justify-content-between">';
        echo '<span class="username">' . htmlspecialchars($rev['full_name']) . '</span>';
        echo '<span class="date">' . date("d/m/Y", strtotime($rev['created_at'])) . '</span>';
        echo '</div>';

        // Hiển thị sao
        echo '<div class="rating">';
        for ($i = 1; $i <= 5; $i++) {
            echo ($i <= $rev['rating']) ? "★" : "☆";
        }
        echo '</div>';

        // Nội dung bình luận
        echo '<p>' . nl2br(htmlspecialchars($rev['comment'])) . '</p>';

        // Form xóa
        if (isset($_SESSION['id']) && $_SESSION['id'] == $rev['user_id']) {
            echo '<form action="/DeleteReview" method="POST" style="margin-top: 5px;">';
            echo '<input type="hidden" name="review_id" value="' . $rev['id'] . '">';
            echo '<input type="hidden" name="product_id" value="' . $product['id'] . '">';
            echo '<button type="submit" class="btn btn-danger btn-sm">Xóa</button>';
            echo '</form>';

            echo '</div>';
        }
    }
} else {
    echo '<p>Chưa có đánh giá nào.</p>';
}

// Form nhập bình luận
echo '<div class="mt-4">';
echo '<h5>Viết đánh giá của bạn</h5>';
echo '<form method="POST" action="/InsertReview">';
echo '<input type="hidden" name="product_id" value="' . $product['id'] . '">';
echo '<div class="mb-3">';
echo '<label class="form-label">Chọn số sao</label>';
echo '<select name="rating" class="form-select" required>';
echo '<option value="5">★★★★★ - Rất tốt</option>';
echo '<option value="4">★★★★☆ - Tốt</option>';
echo '<option value="3">★★★☆☆ - Trung bình</option>';
echo '<option value="2">★★☆☆☆ - Kém</option>';
echo '<option value="1">★☆☆☆☆ - Rất kém</option>';
echo '</select>';
echo '</div>';
echo '<div class="mb-3">';
echo '<label class="form-label">Bình luận</label>';
echo '<textarea name="comment" class="form-control" rows="3" placeholder="Hãy chia sẻ cảm nhận của bạn..." required></textarea>';
echo '</div>';
echo '<button type="submit" class="btn btn-primary">Gửi đánh giá</button>';
echo '</form>';
echo '</div>'; // end form nhập bình luận

echo '</div>'; // end review-box
echo '</div>'; // end product-detail
echo '</div>'; // end container
echo '</body>';
echo '</html>';
