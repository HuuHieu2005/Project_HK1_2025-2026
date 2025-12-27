<?php
// ================= PHÂN LOẠI ĐƠN HÀNG =================
$completedOrders = [];
$cancelledOrders = [];

foreach ($orders as $order) {
    if ($order['status'] === 'giao hàng thành công') {
        $completedOrders[] = $order;
    } elseif ($order['status'] === 'đã hủy') {
        $cancelledOrders[] = $order;
    }
}

// ================= BỘ LỌC =================
$filter = $_GET['filter'] ?? 'all';

echo '<!DOCTYPE html>';
echo '<html lang="vi">';
echo '<head>';
echo '<meta charset="UTF-8">';
echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
echo '<title>Quản lý đơn hàng</title>';
echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">';

echo '<style>
body { background:#eef2f7; padding:40px 0; font-family:Segoe UI, Arial; }
h1 { text-align:center; color:#0d6efd; font-weight:700; margin-bottom:30px; }
.order-card { background:#fff; border-radius:15px; box-shadow:0 4px 12px rgba(0,0,0,.08); margin-bottom:30px; }
.order-header { background:linear-gradient(90deg,#0d6efd,#007bff); color:#fff; padding:18px 24px; display:flex; justify-content:space-between; align-items:center; border-radius:15px 15px 0 0; }
.status-success { background:#d4edda; color:#155724; padding:6px 14px; border-radius:20px; }
.status-cancel { background:#f8d7da; color:#721c24; padding:6px 14px; border-radius:20px; }
.order-body { padding:25px; }
.product { display:flex; gap:20px; padding:12px 0; border-bottom:1px solid #e9ecef; }
.product:last-child { border-bottom:none; }
.product img { width:80px; height:80px; object-fit:cover; border-radius:10px; }
</style>';

echo '</head>';
echo '<body>';

echo '<div class="container">';

echo '<h1>📦 Quản lý đơn hàng</h1>';

// ================= THANH ĐIỀU HƯỚNG + BỘ LỌC =================
echo '<div class="d-flex justify-content-between align-items-center mb-4">';
echo '<a href="/admin" class="btn btn-primary">🏠 Trang chủ</a>';

echo '<form method="GET">';
echo '<select name="filter" class="form-select" onchange="this.form.submit()">';
echo '<option value="all"' . ($filter === 'all' ? ' selected' : '') . '>Tất cả đơn hàng</option>';
echo '<option value="completed"' . ($filter === 'completed' ? ' selected' : '') . '>Đã giao thành công</option>';
echo '<option value="cancelled"' . ($filter === 'cancelled' ? ' selected' : '') . '>Đã hủy</option>';
echo '</select>';
echo '</form>';
echo '</div>';

// ================= HIỂN THỊ ĐƠN HÀNG =================
function renderOrders($orders, $statusClass) {
    foreach ($orders as $order) {
        echo '<div class="order-card">';
        echo '<div class="order-header">';
        echo '<h5>Đơn hàng #' . htmlspecialchars($order['id']) . '</h5>';
        echo '<span class="' . $statusClass . '">' . htmlspecialchars($order['status']) . '</span>';
        echo '</div>';

        echo '<div class="order-body">';
        echo '<p><strong>Tổng tiền:</strong> ' . number_format($order['total_amount'], 0, ',', '.') . '₫</p>';
        echo '<p><strong>Ngày tạo:</strong> ' . htmlspecialchars($order['created_at']) . '</p>';

        foreach ($order['items'] as $item) {
            echo '<div class="product">';
            if (!empty($item['image'])) {
                echo '<img src="' . htmlspecialchars($item['image']) . '" alt="Ảnh sản phẩm">';
            }
            echo '<div>';
            echo '<a href="/detail?id=' . $item['product']['id'] . '" class="text-decoration-none">';
            echo '<strong>' . htmlspecialchars($item['product']['name']) . '</strong>';
            echo '</a><br>';
            echo 'Giá: ' . number_format($item['product']['price'], 0, ',', '.') . '₫<br>';
            echo 'Số lượng: ' . htmlspecialchars($item['quantity']);
            echo '</div>';
            echo '</div>';
        }

        echo '</div>';
        echo '</div>';
    }
}

// ================= ĐƠN ĐÃ GIAO =================
if ($filter === 'all' || $filter === 'completed') {
    echo '<h3 class="mb-3">✅ Đơn hàng đã giao thành công</h3>';
    if (empty($completedOrders)) {
        echo '<div class="alert alert-info">Không có đơn hàng.</div>';
    } else {
        renderOrders($completedOrders, 'status-success');
    }
}

// ================= ĐƠN ĐÃ HỦY =================
if ($filter === 'all' || $filter === 'cancelled') {
    echo '<h3 class="mb-3 mt-5">❌ Đơn hàng đã hủy</h3>';
    if (empty($cancelledOrders)) {
        echo '<div class="alert alert-info">Không có đơn hàng.</div>';
    } else {
        renderOrders($cancelledOrders, 'status-cancel');
    }
}

echo '<footer class="text-center mt-5 text-muted">© ' . date('Y') . ' Hệ thống quản lý đơn hàng</footer>';
echo '</div>';

echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>';
echo '</body>';
echo '</html>';
?>
