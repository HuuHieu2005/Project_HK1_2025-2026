<?php
echo '<!DOCTYPE html>';
echo '<html lang="vi">';
echo '<head>';
echo '    <meta charset="UTF-8">';
echo '    <meta name="viewport" content="width=device-width, initial-scale=1.0">';
echo '    <title>Đơn hàng của tôi</title>';
echo '    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">';
echo '</head>';
echo '<body class="bg-light">';
echo '<div class="container mt-5">';
echo '    <h2 class="mb-4 text-center">🛍️ Đơn hàng của tôi</h2>';

if (empty($orders)) {
    echo '<div class="alert alert-info text-center">';
    echo 'Bạn chưa có đơn hàng nào.';
    echo '</div>';
} else {
    foreach ($orders as $order) {
        echo '<div class="card mb-4 shadow-sm">';
        echo '  <div class="card-header bg-primary text-white">';
        echo '      <strong>Mã đơn:</strong> #' . htmlspecialchars($order['order_id']) . ' | ';
        echo '      <strong>Ngày đặt:</strong> ' . htmlspecialchars($order['created_at']) . ' | ';
        echo '      <strong>Trạng thái:</strong> ' . htmlspecialchars($order['status']);
        echo '  </div>';
        echo '  <div class="card-body">';

        foreach ($order['items'] as $item) {
            echo '      <div class="row align-items-center border-bottom pb-2 mb-2">';
            echo '          <div class="col-md-2">';
            echo '              <img src="' . htmlspecialchars($item['image_url']) . '" alt="' . htmlspecialchars($item['product_name']) . '" class="img-fluid rounded">';
            echo '          </div>';
            echo '          <div class="col-md-6">';
         echo '<a href="/detail?id=' . $item['product_id'] . '" class="text-decoration-none">
        <h6 class="mb-1">' . htmlspecialchars($item['product_name']) . '</h6>
      </a>';

            echo '              <p class="text-muted small mb-1">' . htmlspecialchars($item['description']) . '</p>';
            echo '              <small>Số lượng: ' . htmlspecialchars($item['quantity']) . '</small>';
            echo '          </div>';
            echo '          <div class="col-md-4 text-end">';
            echo '              <strong>' . number_format($item['order_price'], 0, ",", ".") . '₫</strong>';
            echo '          </div>';
            echo '      </div>';
        }

        echo '      <div class="text-end mt-3">';
        echo '          <strong>Tổng cộng: ' . number_format($order['total_amount'], 0, ",", ".") . '₫</strong>';
        echo '      </div>';
        echo '  </div>';
        echo '</div>';
    }
}
echo '</div>';
echo '</body>';
echo '</html>';
?>
