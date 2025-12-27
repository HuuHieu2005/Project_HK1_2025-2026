<?php
require_once __DIR__ . "/../Model/UserModel.php";
function register($pdo) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fullname = trim($_POST['fullName'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$fullname || !$email || !$password) {
            $_SESSION['err1'] = "Vui lòng điền đầy đủ thông tin!";
            header("Location: /public/register.php");
            exit;
        }

        if (checkEmailExists($pdo, $email)) {
            $_SESSION['err0'] = "Đã tồn tại tài khoản có email này";
            header("Location: /public/register.php");
            exit;
        }

        if (createUser($pdo, $fullname, $email, $password)) {
            $_SESSION['message'] = "Đăng ký thành công!";
            header("Location: /");
            exit;
        } else {
            $_SESSION['err2'] = "Đăng ký thất bại";
            header("Location: /public/register.php");
            exit;
        }
    }
}

function login($pdo) {
    session_start();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Lấy user theo email
        $user = getUserByEmail($pdo, $email);

        // Nếu có user và mật khẩu đúng
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['message'] = "Đăng nhập thành công!";
            $_SESSION['role'] = $user['role'];
              $_SESSION['id'] = $user['id'];
            // Chuyển hướng theo role
            if (isset($_SESSION['role']) &&  $_SESSION['role']=== 'admin') {
                header("Location: /admin");
            } else if (isset($_SESSION['role']) &&  $_SESSION['role']=== 'shipper') {
                header("Location: /vanchuyen"); 
            } 
            else {
                header("Location: /user");
            }
            exit;
        } else {
            // Sai tài khoản hoặc mật khẩu
            $_SESSION['err3'] = "Sai email hoặc mật khẩu!";
            header("Location: /dangnhap");
            exit;
        }
    }
}
function logout() {
    session_start();
    
    // Xoá toàn bộ session
    session_unset();
    session_destroy();

    // Chuyển hướng về trang đăng nhập
    header("Location: /");
    exit();
}

function quanLyTaiKhoan($pdo) {
    session_start();
    if ($_SESSION['role']!= 'admin') {
        echo "Bạn không có quyền truy cập trang này!";
        exit(); 
    }
    $users = getAllUsers($pdo);
    require_once __DIR__ . '/../view/admin_users.php';
}
function deleteUserController($pdo, $userId) {
    deleteUserById($pdo, $userId);
    header("Location: /manageTK");
}
function updateUserRoleController($pdo) {
    session_start();
    if (!empty($_POST['id']) && !empty($_POST['role'])) {
        $_SESSION['role'] =$_POST['role'];
        updateUserRole($pdo, (int)$_POST['id'], $_POST['role']);
    }
    header("Location: /manageTK");
    exit;
}