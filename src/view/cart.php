<?php
echo '<!DOCTYPE html>';
echo '<html lang="vi">';
echo '<head>';
echo '  <meta charset="UTF-8">';
echo '  <meta name="viewport" content="width=device-width, initial-scale=1.0">';
echo '  <title>Giỏ hàng</title>';
echo '  <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; margin:0; padding:20px; }
        .cart-container { max-width: 900px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); margin-bottom:30px; }
        h2 { text-align:center; margin-bottom:20px; color:rgb(83,161,255); }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:12px; text-align:center; border-bottom:1px solid #ddd; }
        th { background:rgb(83,161,255); color:white; }
        td img { width:70px; height:70px; object-fit:cover; border-radius:8px; }
        .quantity-input { width:60px; padding:5px; text-align:center; border:1px solid #ccc; border-radius:5px; }
        .btn-remove { background:#e74c3c; color:white; border:none; padding:8px 12px; border-radius:5px; cursor:pointer; transition:0.2s; }
        .btn-remove:hover { background:#c0392b; }
        .btn-update { background:rgb(83,161,255); color:white; border:none; padding:6px 10px; border-radius:5px; cursor:pointer; transition:0.2s; }
        .btn-update:hover { background:rgb(63,140,230); }
        .cart-summary { margin-top:20px; text-align:right; font-size:18px; }
        .checkout-btn { display:inline-block; background:rgb(83,161,255); color:white; padding:12px 20px; border-radius:6px; text-decoration:none; font-weight:bold; margin-top:15px; transition:0.2s; }
        .checkout-btn:hover { background:rgb(63,140,230); }
        .select-all { text-align:left; margin-bottom:10px; font-size:14px; }
      </style>';
echo '</head>';
echo '<body>';

// ======= GIỎ HÀNG =======
echo '<div class="cart-container">';
echo '<h2>Giỏ hàng của bạn</h2>';

if(isset($_SESSION['HH'])){
    echo '<p style="color:red;">'.$_SESSION['HH'].'</p>';
    unset($_SESSION['HH']);
}
// Hiển thị thông báo (nếu có)
echo '<div style="max-width:900px;margin:auto;">';
if (!empty($_SESSION['success'])) {
  echo '<p style="color:green;">' . htmlspecialchars($_SESSION['success']) . '</p>';
  unset($_SESSION['success']);
}
if (!empty($_SESSION['error'])) {
  echo '<p style="color:red;">' . htmlspecialchars($_SESSION['error']) . '</p>';
  unset($_SESSION['error']);
}
echo '</div>';

// Form checkout riêng (chứa checkbox chọn sản phẩm)
echo '<form id="checkoutForm" action="/history" method="GET"></form>';
echo '<div class="select-all">';
echo '<input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)"> <label for="selectAll">Chọn tất cả sản phẩm</label>';
echo '</div>';

echo '<table>';
echo '<thead><tr>';
echo '<th>Chọn</th><th>Ảnh</th><th>Tên</th><th>Giá</th><th>Số lượng</th><th>Tổng</th><th>Hành động</th>';
echo '</tr></thead><tbody>';

$totalCart = 0;

if (!empty($products)) {
    foreach ($products as $p) {
  $price = isset($p['price']) && is_numeric($p['price']) ? $p['price'] : 0;
  $qty = isset($p['quantity']) && is_numeric($p['quantity']) ? (int)$p['quantity'] : 0;
        $lineTotal = $price * $qty;
        $totalCart += $lineTotal;

        echo '<tr>';
  // Checkbox thuộc form checkout (form attribute) để tránh nested forms
  echo '<td><input form="checkoutForm" type="checkbox" name="selected_products[]" value="' . $p['product_id'] . '"></td>';
        echo '<td><img src="' . htmlspecialchars($p['image_url'] ?? '') . '"></td>';
          echo '<td>' . htmlspecialchars($p['name'] ?? 'Không rõ') . '</td>';
          echo '<td>' . number_format($price ?: 0) . ' vnđ</td>';

  // Mỗi hàng là 1 form riêng cho update/delete (scalar quantity)
  echo '<td>';
  echo '<form action="/updatecart" method="get" style="display:inline">';
  echo '<input type="hidden" name="product_id" value="' . $p['product_id'] . '">';
  echo '<input type="number" name="quantity" class="quantity-input" value="' . ($qty ?: 1) . '" min="1">';
  echo '<button type="submit" class="btn-update">Cập nhật</button>';
  echo '</form>';
  echo '</td>';

  echo '<td>' . number_format($lineTotal ?: 0) . ' vnđ</td>';

  // Form xóa riêng
  echo '<td>';
  echo '<form action="/deletecart" method="get" style="display:inline">';
  echo '<input type="hidden" name="product_id" value="' . $p['product_id'] . '">';
  echo '<button type="submit" class="btn-remove">Xóa</button>';
  echo '</form>';
  echo '</td>';

        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="7">Giỏ hàng của bạn đang trống</td></tr>';
}

echo '</tbody></table>';

echo '<div class="cart-summary">';
echo '<p><strong>Tổng cộng: ' . number_format($totalCart) . ' vnđ</strong></p>';
// Nút này gửi form có id="checkoutForm"
echo '<button type="submit" form="checkoutForm" class="checkout-btn">Đặt hàng các sản phẩm đã chọn</button>';
echo '<hr>';
echo '<a href="/" class="checkout-btn">Về trang chủ</a> | ';
echo '<a href="/orderdetail" class="checkout-btn">Xem lịch sử mua hàng</a>';
echo '</div>';
echo '</div>';

// ======= SCRIPT JS =======
echo "<script>
function toggleSelectAll(source) {
  checkboxes = document.getElementsByName('selected_products[]');
  for(var i=0; i<checkboxes.length; i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>";
// ======= ĐƠN HÀNG ĐANG XỬ LÝ =======
echo '<div class="cart-container">';
echo '<h2>Đơn hàng đang xử lý</h2>';

if (!empty($pendingOrders)) {
    echo '<table>';
    echo '<thead><tr>';
    echo '<th>Mã đơn</th><th>Ngày đặt</th><th>Trạng thái</th><th>Sản phẩm</th><th>Hình ảnh</th><th>Tổng tiền</th><th>Hành động</th>';
    echo '</tr></thead><tbody>';

    foreach ($pendingOrders as $order) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($order['order_id']) . '</td>';
        echo '<td>' . htmlspecialchars($order['created_at']) . '</td>';
        echo '<td>' . htmlspecialchars($order['status']) . '</td>';
        echo '<td>' . htmlspecialchars($order['product_name']) . '</td>';

        echo '<td><img src="' . htmlspecialchars($order['product_image']) . '" alt="' . htmlspecialchars($order['product_name']) . '" style="width:80px; height:auto; border-radius:8px;"></td>';

        echo '<td>' . number_format($order['total_amount']) . ' vnđ</td>';

        // Nút hủy đơn
        echo '<td>';
        echo '<form action="/cancelcart" method="post" style="display:inline">';
        echo '<input type="hidden" name="order_id" value="' . htmlspecialchars($order['order_id']) . '">';
        echo '<button type="submit" class="btn-remove">Hủy đơn</button>';
        echo '</form>';
        echo '</td>';

        echo '</tr>';
    }

    echo '</tbody></table>';
} else {
    echo '<p>Bạn hiện không có đơn hàng nào đang xử lý.</p>';
}

echo '</div>';

// ======= ĐƠN HÀNG ĐANG Vận chuyển =======
echo '<div class="cart-container">';
echo '<h2>Đơn hàng đang vận chuyển</h2>';

if (!empty($ShipOrders)) {
    echo '<table>';
    echo '<thead><tr>';
    echo '<th>Mã đơn</th><th>Ngày đặt</th><th>Trạng thái</th><th>Sản phẩm</th><th>Hình ảnh</th><th>Tổng tiền</th><th>Hành động</th>';
    echo '</tr></thead><tbody>';

    foreach ($ShipOrders as $order) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($order['order_id']) . '</td>';
        echo '<td>' . htmlspecialchars($order['created_at']) . '</td>';
        echo '<td>' . htmlspecialchars($order['status']) . '</td>';
        echo '<td>' . htmlspecialchars($order['product_name']) . '</td>';

        echo '<td><img src="' . htmlspecialchars($order['product_image']) . '" alt="' . htmlspecialchars($order['product_name']) . '" style="width:80px; height:auto; border-radius:8px;"></td>';

        echo '<td>' . number_format($order['total_amount']) . ' vnđ</td>';

 
        echo '</tr>';
    }

    echo '</tbody></table>';
} else {
    echo '<p>Bạn hiện không có đơn hàng nào vận chuyển.</p>';
}

echo '</div>';

echo '</body></html>';
