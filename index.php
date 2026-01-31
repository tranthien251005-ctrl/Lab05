<?php
require 'vendor/autoload.php';

// Lấy controller và action từ URL
$controller = $_GET['controller'] ?? 'product';
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// Tên class controller
$controllerClass = 'App\\Controllers\\' . ucfirst($controller) . 'Controller';

if (class_exists($controllerClass)) {
    $controllerInstance = new $controllerClass();
    
    if (method_exists($controllerInstance, $action)) {
        if ($id !== null) {
            $controllerInstance->$action($id);
        } else {
            $controllerInstance->$action();
        }
    } else {
        die("Action '$action' không tồn tại trong controller '$controllerClass'");
    }
} else {
    die("Controller '$controllerClass' không tồn tại");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Danh sách Sản phẩm</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .btn { 
            padding: 5px 10px; 
            text-decoration: none; 
            border-radius: 3px; 
            font-size: 14px;
        }
        .btn-view { background: #2196F3; color: white; }
        .btn-delete { background: #f44336; color: white; }
        .btn-add { background: #4CAF50; color: white; padding: 10px 15px; }
        .message { 
            background: #d4edda; 
            color: #155724; 
            padding: 10px; 
            margin: 10px 0; 
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <h1>📦 Danh sách Sản phẩm</h1>
    
    <!-- Nút thêm sản phẩm -->
    <a href="index.php?controller=product&action=create" class="btn btn-add">
        ➕ Thêm sản phẩm mới
    </a>
    
    <!-- Thông báo nếu có -->
    <?php if (isset($_GET['message'])): ?>
        <div class="message">
            ✅ <?php echo $_GET['message'] == 'added' ? 'Đã thêm sản phẩm thành công!' : ''; ?>
            ✅ <?php echo $_GET['message'] == 'deleted' ? 'Đã xóa sản phẩm thành công!' : ''; ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($products)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá (VNĐ)</th>
                    <th>Danh mục</th>
                    <!-- THÊM CỘT HÀNH ĐỘNG -->
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo $product['id']; ?></td>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo number_format($product['price'], 0, ',', '.'); ?> ₫</td>
                    <td><?php echo htmlspecialchars($product['category']); ?></td>
                    <td>
                        <!-- NÚT XEM CHI TIẾT -->
                        <a href="index.php?controller=product&action=detail&id=<?php echo $product['id']; ?>" 
                           class="btn btn-view">
                            👁️ Xem
                        </a>
                        
                        <!-- NÚT XÓA (có xác nhận) -->
                        <a href="index.php?controller=product&action=delete&id=<?php echo $product['id']; ?>" 
                           class="btn btn-delete"
                           onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                            🗑️ Xóa
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p>Tổng số sản phẩm: <?php echo count($products); ?></p>
    <?php else: ?>
        <p>Không có sản phẩm nào. Hãy thêm sản phẩm đầu tiên!</p>
    <?php endif; ?>
</body>
</html>