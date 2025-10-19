<?php
try {
    $pdo = new PDO('pgsql:host=localhost;dbname=NienLuanCS', 'postgres', '1111');
    // Hiển thị lỗi rõ ràng khi có vấn đề với PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Kết nối thất bại: " . $e->getMessage();
}
