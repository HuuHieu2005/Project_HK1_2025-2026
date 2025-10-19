<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f8f9fa;
            padding: 40px;
            color: #333;
        }
        h1 { text-align: center; color: #007bff; margin-bottom: 30px; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px 16px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            vertical-align: middle;
        }
        th { background: #007bff; color: #fff; text-transform: uppercase; }
        tr:hover { background: #f1f1f1; }
        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover { background: #218838; }
        .no-orders {
            text-align: center;
            color: #777;
            margin-top: 20px;
            font-size: 16px;
        }
        .container { max-width: 1100px; margin: 0 auto; }
        .status { font-weight: bold; color: #ffc107; }
        .products { text-align: left; font-size: 14px; color: #555; }
        .products ul { padding-left: 20px; margin: 5px 0; }
        .products li { list-style: disc; margin-bottom: 4px; }
        a { color: white; text-decoration: none; }
        .address { font-size: 13px; color: #555; text-align: left; }
    </style>
</head>
<body>
<div class="container">
    <h1>🛍️ Danh sách đơn hàng chờ xử lý</h1>

    <table>
        <tr>
            <th>Mã đơn</th>
            <th>Khách hàng</th>
            <th>Sản phẩm</th>
            <th>Địa chỉ giao hàng</th>
            <th>Ngày tạo</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>

        <?php if (!empty($pendingOrders)) {
            foreach ($pendingOrders as $order) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($order['order_id']) . '</td>';
                echo '<td>' . htmlspecialchars($order['full_name']) . '</td>';

                // Danh sách sản phẩm
                echo '<td class="products"><ul>';
                foreach ($order['products'] as $p) {
                    echo '<li>' . htmlspecialchars($p['product_name']) . ' — SL: ' . htmlspecialchars($p['quantity']) . '</li>';
                }
                echo '</ul></td>';

                // Địa chỉ giao hàng
                echo '<td class="address">'
                    . htmlspecialchars($order['street']) . ', '
                    . htmlspecialchars($order['city']) . ', '
                    . htmlspecialchars($order['country'])
                    . '</td>';

                echo '<td>' . htmlspecialchars($order['created_at']) . '</td>';
                echo '<td>' . number_format($order['total_amount'], 0, ",", ".") . '₫</td>';
                echo '<td class="status">' . htmlspecialchars($order['status']) . '</td>';
                // Use a button with data-order-id and JS handler to show a confirmation before navigating
                echo '<td><button class="ship-btn" data-order-id="' . htmlspecialchars($order['order_id']) . '">🚚 Vận chuyển</button></td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="8" class="no-orders">Không có đơn hàng nào đang chờ xử lý.</td></tr>';
        } ?>
    </table>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.ship-btn').forEach(function(btn) {
            btn.addEventListener('click', function (e) {
                var orderId = this.getAttribute('data-order-id');
                var confirmed = confirm('Xác nhận vận chuyển cho đơn hàng #' + orderId + ' ?');
                if (confirmed) {
                    // Redirect to the same URL used previously
                    window.location.href = '/vanchuyen?order_id=' + encodeURIComponent(orderId);
                }
            });
        });
    });
</script>
</body>
</html>
