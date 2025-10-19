<?php
require_once __DIR__ . '/../../src/Controller/ProductController.php';
require_once __DIR__ . '/../Model/bootstrap.php';

// Lấy category từ URL, nếu không có thì null
$categoryId = $_GET['category'] ?? null;
session_start();
if(isset($_SESSION['id']))
{
    header('Location: /user');

}
// Gọi controller hiển thị
showPage($pdo, $categoryId);
