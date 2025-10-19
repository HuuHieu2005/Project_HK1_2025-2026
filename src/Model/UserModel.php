<?php
require_once __DIR__ . '/bootstrap.php';

function checkEmailExists($pdo, $email) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch() !== false;
}

function createUser($pdo, $fullname, $email, $password) {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
    return $stmt->execute([$fullname, $email, $passwordHash]);
}
function getUserByEmail($pdo, $email) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    return $stmt->fetch();
}

function getAllUsers($pdo) {
    $sql = "SELECT id, full_name, email, phone, role, created_at 
            FROM users 
            ORDER BY created_at DESC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function deleteUserById($pdo, $userId) {
    $sql = "DELETE FROM users WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $userId]);
    return $stmt->rowCount() > 0; // Trả về true nếu xóa thành công
}
function updateUserRole($pdo, $id, $role) {
    $allowedRoles = ['customer', 'admin', 'shipper'];
    if (!in_array($role, $allowedRoles)) return false;

    $stmt = $pdo->prepare("UPDATE users SET role = :role WHERE id = :id");
    return $stmt->execute([
        'role' => $role,
        'id' => $id
    ]);
}
