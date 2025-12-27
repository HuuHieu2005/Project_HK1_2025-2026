<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý tài khoản</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f8f9fa;
      padding: 40px;
      color: #333;
    }
    .container {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      padding: 30px;
    }
    h1 {
      text-align: center;
      color: #007bff;
      margin-bottom: 30px;
      font-weight: 600;
    }
    .table thead {
      background-color: #007bff;
      color: white;
      text-transform: uppercase;
    }
    .btn-role {
      margin: 2px;
      border-radius: 6px;
      font-size: 14px;
      padding: 5px 10px;
    }
    .btn-role:hover {
      opacity: 0.9;
    }
    .btn-delete {
      border-radius: 6px;
    }
    a.back-link {
      display: inline-block;
      margin-bottom: 20px;
      background-color: #007bff;
      color: white;
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      transition: 0.2s;
    }
    a.back-link:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>👤 Quản lý tài khoản</h1>
  <a href="/admin" class="back-link">← Trang chủ</a>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Họ tên</th>
          <th>Email</th>
          <th>Quyền</th>
          <th>Ngày tạo</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($users)): ?>
          <?php foreach ($users as $user): ?>
            <tr>
              <td><?= htmlspecialchars($user['id']) ?></td>
              <td><?= htmlspecialchars($user['full_name']) ?></td>
              <td><?= htmlspecialchars($user['email']) ?></td>
              <td>
                <?php 
                  $role = $user['role'];
                  $badgeClass = [
                    'admin' => 'bg-danger',
                    'shipper' => 'bg-warning text-dark',
                    'customer' => 'bg-secondary'
                  ][$role] ?? 'bg-light';
                ?>
                <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($role) ?></span>
              </td>
              <td><?= htmlspecialchars($user['created_at']) ?></td>
              <td>
                <form method="POST" action="/updateUser" class="d-inline">
                  <input type="hidden" name="id" value="<?= $user['id'] ?>">
                  <button type="submit" name="role" value="admin" class="btn btn-danger btn-sm btn-role">Admin</button>
                  <button type="submit" name="role" value="customer" class="btn btn-secondary btn-sm btn-role">User</button>
                </form>
                <form method="POST" action="/deleteUser" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa tài khoản #<?= $user['id'] ?> không?')">
                  <input type="hidden" name="id" value="<?= $user['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm btn-delete">Xóa</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center text-muted py-4">Không có tài khoản nào.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
