<!DOCTYPE html>
<html>
<head>
    <title>Danh sách Sản phẩm</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #4CAF50;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        .product-image {
            height: 200px;
            background: linear-gradient(45deg, #4CAF50, #2196F3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-name {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        
        .product-price {
            color: #e53935;
            font-size: 20px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .product-category {
            display: inline-block;
            background: #e8f5e9;
            color: #2e7d32;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .product-description {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .product-id {
            color: #999;
            font-size: 12px;
            text-align: right;
        }
        
        .empty-message {
            text-align: center;
            padding: 50px;
            color: #666;
            font-size: 18px;
        }
        
        .stats {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 16px;
            color: #495057;
        }
        
        .stats strong {
            color: #4CAF50;
        }
        
        .header-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .mvc-info {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            font-size: 14px;
            color: #1565c0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📦 Danh sách Sản phẩm</h1>
        
        <div class="header-info">
            <div class="stats">
                Tổng số sản phẩm: <strong><?php echo count($products); ?></strong>
            </div>
            
            <div class="mvc-info">
                🏗️ MVC Flow: Controller → Model → View → Database
            </div>
        </div>
        
        <?php if (!empty($products)): ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php 
                            // Hiển thị icon theo danh mục
                            $icons = [
                                'Laptop' => '💻',
                                'Phone' => '📱',
                                'TV' => '📺',
                                'Tablet' => '📟',
                                'default' => '🛒'
                            ];
                            $icon = $icons[$product['category']] ?? $icons['default'];
                            echo $icon;
                        ?>
                    </div>
                    
                    <div class="product-info">
                        <div class="product-name">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </div>
                        
                        <div class="product-price">
                            <?php echo number_format($product['price'], 0, ',', '.'); ?> ₫
                        </div>
                        
                        <div class="product-category">
                            <?php echo htmlspecialchars($product['category']); ?>
                        </div>
                        
                        <div class="product-description">
                            <?php 
                                $description = htmlspecialchars($product['description']);
                                if (strlen($description) > 100) {
                                    echo substr($description, 0, 100) . '...';
                                } else {
                                    echo $description;
                                }
                            ?>
                        </div>
                        
                        <div class="product-id">
                            Mã SP: #<?php echo str_pad($product['id'], 3, '0', STR_PAD_LEFT); ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-message">
                <div style="font-size: 64px; margin-bottom: 20px;">📭</div>
                <h3>Không có sản phẩm nào</h3>
                <p>Hiện tại chưa có sản phẩm nào trong hệ thống.</p>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 40px; padding: 20px; background: #f5f5f5; border-radius: 8px;">
            <h3>🎯 Thông tin về dữ liệu:</h3>
            <ul>
                <li>✅ Dữ liệu được lấy từ Database bằng Model Product</li>
                <li>✅ Controller ProductController xử lý logic</li>
                <li>✅ View này hiển thị dữ liệu theo dạng Grid đẹp mắt</li>
                <li>✅ Sử dụng CSS Grid để responsive</li>
                <li>✅ Hiệu ứng hover cho thẻ sản phẩm</li>
                <li>✅ Định dạng giá tiền VNĐ</li>
                <li>✅ Hiển thị icon theo danh mục sản phẩm</li>
            </ul>
        </div>
    </div>
</body>
</html>