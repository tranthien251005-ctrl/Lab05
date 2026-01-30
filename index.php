<?php
require 'vendor/autoload.php';

// Thử kết nối database trước để kiểm tra
try {
    $testPdo = new PDO(
        'mysql:host=localhost;dbname=buoi2_php;charset=utf8mb4',
        'root',
        ''
    );
    
    // Kiểm tra bảng products có tồn tại không
    $stmt = $testPdo->query("SHOW TABLES LIKE 'products'");
    $tableExists = $stmt->fetch();
    
    if (!$tableExists) {
        die("Lỗi: Bảng 'products' không tồn tại trong database 'buoi2_php'.");
    }
    
    echo "Kết nối database thành công!<br>";
    
} catch (PDOException $e) {
    die("Lỗi kết nối database: " . $e->getMessage());
}

// Nếu thành công, chạy controller
use App\Controllers\ProductController;
$controller = new ProductController();
$controller->index();