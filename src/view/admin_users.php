<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý tài khoản</title>
<style>
body { font-family: "Segoe UI", Arial, sans-serif; background: #f4f6f9; padding: 40px; color: #333; }
.container { max-width: 1000px; margin: auto; background: white; padding: 20px 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
h1 { text-align: center; color: #007bff; margin-bottom: 25px; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 12px 16px; text-align: center; border-bottom: 1px solid #ddd; }
th { background: #007bff; color: white; text-transform: uppercase; }
tr:hover { background: #f1f1f1; }
button { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; }
.delete-btn { background: #dc3545; color: white; }
.delete-btn:hover { background: #c82333; }
.role-btn { background: #28a745; color: white; margin:2px; }
.role-btn:hover { background: #218838; }
</style>
</head>
<body>
<div class="container">
<h1>👤 Quản lý tài khoản</h1>

<table>
<tr>
    <th>ID</th>
    <th>Họ tên</th>
    <th>Email</th>
    <th>Quyền</th>
    <th>Ngày tạo</th>
    <th>Hành động</th>
</tr>

<?php if (!empty($users)): ?>
    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= htmlspecialchars($user['id']) ?></td>
        <td><?= htmlspecialchars($user['full_name']) ?></td>
        <td><?= htmlspecialchars($user['email']) ?></td>
        <td><?= htmlspecialchars($user['role']) ?></td>
        <td><?= htmlspecialchars($user['created_at']) ?></td>
        <td>
            <!-- Form cập nhật quyền -->
            <form method="POST" action="/updateUser" style="display:inline;">
                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                <button type="submit" name="role" value="admin" class="role-btn">Admin</button>
                <button type="submit" name="role" value="shipper" class="role-btn">Shipper</button>
                <button type="submit" name="role" value="customer" class="role-btn">User</button>
            </form>
            <!-- Form xóa -->
            <form method="POST" action="/deleteUser" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn xóa tài khoản #<?= $user['id'] ?> không?')">
                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                <button type="submit" class="delete-btn">Xóa</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr><td colspan="6">Không có tài khoản nào.</td></tr>
<?php endif; ?>
</table>
</div>
</body>
</html>
