<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng đang vận chuyển</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 40px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #007bff;
            margin-bottom: 40px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: #fff;
            border-radius: 10px;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #007bff;
            color: #fff;
            text-transform: uppercase;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .address {
            font-size: 13px;
            color: #555;
            text-align: left;
        }

        .product-list {
            font-size: 13px;
            color: #444;
            text-align: left;
        }

        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #218838;
        }

        a {
            text-decoration: none;
            color: white;
        }

        .status {
            font-weight: bold;
            color: #17a2b8;
        }

        .no-orders {
            text-align: center;
            color: #777;
            font-size: 16px;
            margin-top: 30px;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            font-size: 13px;
            color: #aaa;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚚 Danh sách đơn hàng đang vận chuyển</h1>

        <?php if (!empty($shippingOrders)): ?>
        <table>
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Sản phẩm</th>
                <th>Địa chỉ giao hàng</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>

            <?php foreach ($shippingOrders as $order): ?>
<tr>
    <td><?= htmlspecialchars($order['order_id']) ?></td>
    <td><?= htmlspecialchars($order['user_name']) ?></td>
    <td>
        <?php foreach ($order['products'] as $prod): ?>
            <?= htmlspecialchars($prod['name']) ?> (x<?= htmlspecialchars($prod['quantity']) ?>)<br>
        <?php endforeach; ?>
    </td>
    <td><?= htmlspecialchars($order['street'] . ', ' . $order['city'] . ', ' . $order['country']) ?></td>
    <td><?= number_format($order['total_amount'], 0, ",", ".") ?>₫</td>
    <td><?= htmlspecialchars($order['status']) ?></td>
    <td><button><a href="/hoanthanh?order_id=<?= $order['order_id'] ?>">✅ Hoàn thành</a></button></td>
</tr>
<?php endforeach; ?>

        </table>
        <?php else: ?>
            <div class="no-orders">Không có đơn hàng nào đang vận chuyển.</div>
        <?php endif; ?>
    </div>

    <!-- <footer>© 2025 Quản trị viên | Trang quản lý giao hàng</footer> -->
</body>
</html>
