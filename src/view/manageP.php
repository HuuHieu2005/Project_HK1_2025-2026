<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-4">

    <h2 class="text-center text-primary fw-bold mb-4">Đơn hàng của bạn</h2>

    <!-- ====================== 1. ĐƠN HÀNG ĐANG CHỜ XỬ LÝ ====================== -->
    <h4 class="text-warning mb-3">⏳ Đang chờ xử lý</h4>

    <?php if (empty($pendingOrders)): ?>
        <div class="alert alert-info">Không có đơn hàng đang chờ xử lý.</div>
    <?php else: ?>
        <?php foreach ($pendingOrders as $order): ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-warning text-dark fw-bold">
                Đơn hàng #<?= htmlspecialchars($order['order_id']) ?>
                <span class="float-end"><?= htmlspecialchars($order['created_at']) ?></span>
            </div>

            <div class="card-body">
                <p><strong>Địa chỉ giao:</strong>
                    <?= htmlspecialchars($order['street']) ?>, 
                    <?= htmlspecialchars($order['city']) ?>, 
                    <?= htmlspecialchars($order['country']) ?>
                </p>

                <h5>Sản phẩm</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Tên</th>
                            <th>Giá đặt</th>
                            <th>Số lượng</th>
                            <th>Tổng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['products'] as $p): ?>
                        <tr>
                      <td>
    <a href="/detail?id=<?= $p['product_id'] ?>" class="text-decoration-none">
        <?= htmlspecialchars($p['product_name']) ?>
    </a>
</td>                            <td><?= number_format($p['price']) ?>đ</td>
                            <td><?= $p['quantity'] ?></td>
                            <td><?= number_format($p['quantity'] * $p['price']) ?>đ</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <p class="fw-bold">Tổng thanh toán: <?= number_format($order['total_amount']) ?>đ</p>

                <div class="d-flex justify-content-between">
                    <form action="/huydonhang" method="post">
                        <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['order_id']) ?>">
                        <button class="btn btn-danger">Hủy đơn</button>
                    </form>

                    <form action="/vanchuyen" method="post">
                        <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['order_id']) ?>">
                        <button class="btn btn-primary">Xác nhận vận chuyển</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <hr class="my-5">

    <!-- ====================== 2. ĐƠN HÀNG ĐANG VẬN CHUYỂN ====================== -->
    <h4 class="text-info mb-3">🚚 Đang vận chuyển</h4>

    <?php if (empty($shippingOrders)): ?>
        <div class="alert alert-secondary">Không có đơn hàng đang vận chuyển.</div>
    <?php else: ?>
        <?php foreach ($shippingOrders as $order): ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-info text-white fw-bold">
                Đơn hàng #<?= htmlspecialchars($order['order_id']) ?>
                <span class="float-end"><?= htmlspecialchars($order['created_at']) ?></span>
            </div>

            <div class="card-body">
                <p><strong>Địa chỉ giao:</strong>
                    <?= htmlspecialchars($order['street']) ?>, 
                    <?= htmlspecialchars($order['city']) ?>, 
                    <?= htmlspecialchars($order['country']) ?>
                </p>

                <h5>Sản phẩm</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Tên</th>
                            <th>Giá đặt</th>
                            <th>Số lượng</th>
                            <th>Tổng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['products'] as $p): ?>
                        <tr>
                          <td>
    <a href="/detail?id=<?= $p['product_id'] ?>" class="text-decoration-none">
        <?= htmlspecialchars($p['product_name']) ?>
    </a>
</td>

                            <td><?= number_format($p['price']) ?>đ</td>
                            <td><?= $p['quantity'] ?></td>
                            <td><?= number_format($p['quantity'] * $p['price']) ?>đ</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <p class="fw-bold">Tổng thanh toán: <?= number_format($order['total_amount']) ?>đ</p>

                <div class="text-end">
                    <form action="/hoanthanh" method="post">
                        <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['order_id']) ?>">
                        <button class="btn btn-success">Đã giao thành công</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

</body>
</html>
