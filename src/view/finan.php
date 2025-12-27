<?php

echo '
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê doanh thu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h2 class="text-center mb-4">Thống kê doanh thu</h2>

    <!-- FORM CHỌN THỜI GIAN -->
    <form method="GET" action="/doanhthu" class="card shadow-sm p-3 mb-4">
        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label">Từ ngày:</label>
                <input type="date" name="date_start" class="form-control"
                    value="' . htmlspecialchars($_GET["date_start"] ?? "") . '">
            </div>

            <div class="col-md-4">
                <label class="form-label">Đến ngày:</label>
                <input type="date" name="date_end" class="form-control"
                    value="' . htmlspecialchars($_GET["date_end"] ?? "") . '">
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-primary w-100">Lọc doanh thu</button>
            </div>

        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Hình</th>
                        <th>Sản phẩm</th>
                        <th>Giá (đ)</th>
                        <th>Số lượng</th>
                        <th>Thành tiền (đ)</th>
                    </tr>
                </thead>

                <tbody>
';
$s=0;
if (!empty($orders)) {
    foreach ($orders as $item) {
        echo '
        <tr>
            <td><img src="/' . htmlspecialchars($item["product_image"]) . '" width="80" style="border-radius:6px;"></td>
            <td class="fw-bold">' . htmlspecialchars($item["product_name"]) . '</td>
            <td>' . number_format($item["price_at_order"]) . '</td>
            <td>' . $item["quantity"] . '</td>
            <td class="fw-bold text-danger">' . number_format($item["total_price"]) . '</td>
        </tr>
        ';
        $s += $item["total_price"]*$item["quantity"];
    }
} else {
    echo '
        <tr>
            <td colspan="5" class="text-muted">Không có dữ liệu</td>
        </tr>
    ';
}

echo '
                </tbody>

            </table>

        </div>
    </div>

</div>
<div class="container mt-4">
    <div class="alert alert-info text-center">
        <h4>Tổng doanh thu: <span class="text-danger">' . number_format($s) . ' đ</span></h4>
    </div>
</body>
</html>
';

?>
