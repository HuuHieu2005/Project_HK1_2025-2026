<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng đang vận chuyển</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #333;
            padding: 40px 0;
        }

        .container {
            max-width: 1100px;
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #007bff;
            font-weight: 600;
            margin-bottom: 35px;
        }

        table {
            width: 100%;
        }

        thead {
            background: #007bff;
            color: #fff;
            text-transform: uppercase;
        }

        th, td {
            text-align: center;
            padding: 12px 15px;
            vertical-align: middle;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .btn-home {
            display: inline-block;
            background-color: #007bff;
            color: white;
            border-radius: 8px;
            padding: 8px 16px;
            text-decoration: none;
            transition: 0.3s;
            margin-left: 40px;
            margin-bottom: 10px;
        }

        .btn-home:hover {
            background-color: #0056b3;
        }

        .btn-complete {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-complete:hover {
            background-color: #218838;
        }

        .status {
            font-weight: 600;
            color: #17a2b8;
        }

        .no-orders {
            text-align: center;
            color: #777;
            font-size: 16px;
            margin-top: 25px;
        }

        footer {
            text-align: center;
            color: #aaa;
            font-size: 13px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <a href="/admin" class="btn-home">🏠 Trang chủ</a>

    <div class="container">
        <h1>🚚 Danh sách đơn hàng đang vận chuyển</h1>

        <?php if (!empty($shippingOrders)): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Sản phẩm</th>
                        <th>Địa chỉ giao hàng</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($shippingOrders as $order): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($order['order_id']) ?></strong></td>
                        <td><?= htmlspecialchars($order['user_name']) ?></td>
                        <td class="text-start">
                            <?php foreach ($order['products'] as $prod): ?>
                                • <?= htmlspecialchars($prod['name']) ?> (x<?= htmlspecialchars($prod['quantity']) ?>)<br>
                            <?php endforeach; ?>
                        </td>
                        <td class="text-start"><?= htmlspecialchars($order['street'] . ', ' . $order['city'] . ', ' . $order['country']) ?></td>
                        <td><strong><?= number_format($order['total_amount'], 0, ",", ".") ?>₫</strong></td>
                        <td class="status"><?= htmlspecialchars($order['status']) ?></td>
                        <td>
                            <form method="POST" action="/hoanthanh" onsubmit="return confirm('Xác nhận hoàn thành đơn hàng #<?= htmlspecialchars($order['order_id']) ?> ?');">
                                <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['order_id']) ?>">
                                <button type="submit" class="btn-complete">✅ Hoàn thành</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="no-orders">Không có đơn hàng nào đang vận chuyển.</div>
        <?php endif; ?>
    </div>

    <footer>© 2025 Quản trị viên | Trang quản lý giao hàng</footer>
</body>
</html>
