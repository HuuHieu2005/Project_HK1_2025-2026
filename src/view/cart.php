<?php

echo '<!DOCTYPE html>';
echo '<html lang="vi">';
echo '<head>';
echo '<meta charset="UTF-8">';
echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
echo '<title>Giỏ hàng & Đơn hàng</title>';

echo '<style>
body { font-family: Arial, sans-serif; background: #f7f7f7; margin:0; padding:20px; }
.cart-container, .order-box { max-width: 900px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); margin-bottom:30px; }
h2, h3 { text-align:center; margin-bottom:20px; color:rgb(83,161,255); }
table { width:100%; border-collapse:collapse; margin-bottom:10px; }
th, td { padding:12px; text-align:center; border-bottom:1px solid #ddd; }
th { background:rgb(83,161,255); color:white; }
td img { width:70px; height:70px; object-fit:cover; border-radius:8px; }
.quantity-input { width:60px; padding:5px; text-align:center; border:1px solid #ccc; border-radius:5px; }
.btn-remove, .btn-cancel { background:#e74c3c; color:white; border:none; padding:8px 12px; border-radius:5px; cursor:pointer; transition:0.2s; }
.btn-remove:hover, .btn-cancel:hover { background:#c0392b; }
.btn-update, .checkout-btn { background:rgb(83,161,255); color:white; border:none; padding:6px 10px; border-radius:5px; cursor:pointer; transition:0.2s; text-decoration:none; display:inline-block; }
.btn-update:hover, .checkout-btn:hover { background:rgb(63,140,230); }
.cart-summary { margin-top:20px; text-align:right; font-size:18px; }
.select-all { text-align:left; margin-bottom:10px; font-size:14px; }
</style>';

echo '</head>';
echo '<body>';


// ==========================
// GIỎ HÀNG
// ==========================

echo '<div class="cart-container">';
echo '<h2>Giỏ hàng của bạn</h2>';
// THÔNG BÁO SESSION
if (!empty($_SESSION["success"])) {
    echo '<p style="color:green;">' . $_SESSION["success"] . '</p>';
    unset($_SESSION["success"]);
}
if (!empty($_SESSION["error_message"])) {
    echo '<p style="color:red;">' . $_SESSION["error_message"] . '</p>';
    unset($_SESSION["error"]);
}

echo '<form id="checkoutForm" action="/history" method="GET"></form>';

echo '<div class="select-all">
        <input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)">
        <label for="selectAll">Chọn tất cả sản phẩm</label>
      </div>';

echo '<table>';
echo '<thead>
        <tr>
            <th>Chọn</th>
            <th>Ảnh</th>
            <th>Tên</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Tổng</th>
            <th>Hành động</th>
        </tr>
      </thead>';
echo '<tbody>';

$totalCart = 0;

if (!empty($products)) {

    foreach ($products as $p) {

        $price = $p["current_price"] ?? 0;
        $qty   = $p["quantity"] ?? 1;
        $lineTotal = $price * $qty;
        $totalCart += $lineTotal;

        echo '<tr>';

        echo '<td><input form="checkoutForm" type="checkbox" name="selected_products[]" value="' . $p["product_id"] . '"></td>';

        echo '<td><img src="' . htmlspecialchars($p["image_url"]) . '"></td>';

        echo '<td><a style="text-decoration: none;" href="/detail?id=' . $p["product_id"] . '">' . htmlspecialchars($p["name"]) . '</a></td>';

        echo '<td>' . number_format($price) . 'đ</td>';

        echo '<td>
                <form action="/updatecart" method="get" style="display:inline;">
                    <input type="hidden" name="product_id" value="' . $p["product_id"] . '">
                    <input type="number" name="quantity" class="quantity-input" value="' . $qty . '" min="1">
                    <button class="btn-update">Cập nhật</button>
                </form>
              </td>';

        echo '<td>' . number_format($lineTotal) . 'đ</td>';

        echo '<td>
                <form action="/deletecart" method="get">
                    <input type="hidden" name="product_id" value="' . $p["product_id"] . '">
                    <button class="btn-remove">Xóa</button>
                </form>
              </td>';

        echo '</tr>';
    }

} else {
    echo '<tr><td colspan="7">Giỏ hàng trống</td></tr>';
}

echo '</tbody>';
echo '</table>';

echo '<div class="cart-summary">
        <p><strong>Tổng cộng: ' . number_format($totalCart) . 'đ</strong></p>
        <button type="submit" form="checkoutForm" class="checkout-btn">Đặt hàng các sản phẩm đã chọn</button>
        <hr>
        <a href="/" class="checkout-btn">Về trang chủ</a>
        <a href="/orderdetail" class="checkout-btn">Lịch sử mua hàng</a>
      </div>';

echo '</div>';


// ==========================
// ĐƠN HÀNG
// ==========================

if (!empty($pendingOrders)) {

    $currentOrder = null;

    foreach ($pendingOrders as $item) {

        if ($currentOrder !== $item["order_id"]) {

            if ($currentOrder !== null) {
                echo '</tbody></table></div>';
            }

            $currentOrder = $item["order_id"];

            echo '<div class="order-box">';
            echo '<h3>Đơn hàng #' . $item["order_id"] . '</h3>';
            echo '<p><strong>Ngày tạo:</strong> ' . $item["created_at"] . '</p>';
            echo '<p><strong>Trạng thái:</strong> ' . $item["status"] . '</p>';
            echo '<p><strong>Tổng tiền:</strong> ' . number_format($item["total_amount"]) . 'đ</p>';

            if ($item["status"] === "đang chờ xử lý") {
                echo '<form action="/cancelcart" method="post" style="margin-bottom:10px;">
                        <input type="hidden" name="order_id" value="' . $item["order_id"] . '">
                        <button type="submit" class="btn-cancel">Hủy đơn</button>
                      </form>';
            }

            echo '<table border="1" cellpadding="8" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Hình</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá tại thời điểm đặt</th>
                            <th>Số lượng</th>
                            <th>Tổng</th>
                        </tr>
                    </thead>
                    <tbody>';
        }

        echo '<tr>
                <td><img src="/' . htmlspecialchars($item["product_image"]) . '" width="80"></td>
                <td><a style="text-decoration: none;" href="/detail?id='.$item["product_id"].'">'.htmlspecialchars($item["product_name"]) . '</a> </td>
                <td>' . number_format($item["price_at_order"]) . 'đ</td>
                <td>' . $item["quantity"] . '</td>
                <td>' . number_format($item["price_at_order"] * $item["quantity"]) . 'đ</td>
              </tr>';
    }

    echo '</tbody></table></div>';
}

echo '<script>
function toggleSelectAll(source) {
    let boxes = document.getElementsByName("selected_products[]");
    for (let b of boxes) b.checked = source.checked;
}
</script>';

echo '</body>';
echo '</html>';
