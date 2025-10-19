<h2>Thông tin tài khoản</h2>

<style>
form {
    max-width: 500px;
    margin: 20px auto;
    padding: 20px;
    background: #f9f9f9;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
}
form label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
}
form input[type="text"],
form input[type="email"] {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
form button {
    margin-top: 15px;
    padding: 10px;
    width: 100%;
    background: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
form button:hover {
    background: #45a049;
}
.action-buttons {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 15px;
}
.action-buttons a {
    display: inline-block;
    padding: 8px 15px;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}
.btn-home {
    background: #2196F3;
}
.btn-home:hover {
    background: #1976D2;
}
.btn-logout {
    background: #f44336;
}
.btn-logout:hover {
    background: #d32f2f;
}
</style>

<form action="/infor" method="post">
    <input type="hidden" name="user_id" value="<?= $profile['user']['id'] ?>">

    <label>Họ và tên:</label>
    <input type="text" name="full_name" value="<?= htmlspecialchars($profile['user']['full_name']) ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($profile['user']['email']) ?>" required>

    <label>Số điện thoại:</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($profile['user']['phone'] ?? '') ?>">

    <h3>Địa chỉ</h3>
    <input type="hidden" name="address_id" value="<?= $profile['address']['id'] ?? '' ?>">

    <label>Đường / Số nhà:</label>
    <input type="text" name="street" value="<?= htmlspecialchars($profile['address']['street'] ?? '') ?>">

    <label>Thành phố:</label>
    <input type="text" name="city" value="<?= htmlspecialchars($profile['address']['city'] ?? '') ?>">

    <label>Quốc gia:</label>
    <input type="text" name="country" value="<?= htmlspecialchars($profile['address']['country'] ?? '') ?>">

    <label>Mã bưu điện:</label>
    <input type="text" name="postal_code" value="<?= htmlspecialchars($profile['address']['postal_code'] ?? '') ?>">

    <button type="submit" onclick="return confirm('Bạn có chắc cập nhật thông tin?')">Cập nhật thông tin</button>
</form>

<!-- Nút điều hướng -->
<div class="action-buttons">
    <a href="/" class="btn-home">← Quay về trang chủ</a>
    <a href="/dangxuat" class="btn-logout" onclick="return confirm('Bạn có chắc muốn đăng xuất không?')">Đăng xuất</a>
</div>
