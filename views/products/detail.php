<!DOCTYPE html>
<html>
<head>
    <title>Chi tiết Sản phẩm</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .product-detail { 
            max-width: 600px; 
            margin: 0 auto; 
            background: #f9f9f9; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .product-header { 
            border-bottom: 2px solid #4CAF50; 
            padding-bottom: 15px; 
            margin-bottom: 20px; 
        }
        .product-info { margin: 15px 0; }
        .label { font-weight: bold; color: #333; }
        .value { color: #666; margin-left: 10px; }
        .price { color: #e53935; font-size: 24px; font-weight: bold; }
        .btn-back { 
            display: inline-block; 
            margin-top: 20px; 
            padding: 10px 20px; 
            background: #6c757d; 
            color: white; 
            text-decoration: none; 
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="product-detail">
        <div class="product-header">
            <h1>📦 <?php echo htmlspecialchars($product['name']); ?></h1>
            <p>Mã sản phẩm: #<?php echo $product['id']; ?></p>
        </div>
        
        <div class="product-info">
            <div>
                <span class="label">💰 Giá:</span>
                <span class="price"><?php echo number_format($product['price'], 0, ',', '.'); ?> ₫</span>
            </div>
            
            <div>
                <span class="label">🏷️ Danh mục:</span>
                <span class="value"><?php echo htmlspecialchars($product['category']); ?></span>
            </div>
            
            <div>
                <span class="label">🖼️ Hình ảnh:</span>
                <span class="value"><?php echo htmlspecialchars($product['image']); ?></span>
            </div>
            
            <div>
                <span class="label">📝 Mô tả:</span>
                <p style="margin-top: 10px;"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
            
            <div>
                <span class="label">📅 Ngày tạo:</span>
                <span class="value"><?php echo $product['created_at']; ?></span>
            </div>
        </div>
        
        <a href="index.php?controller=product&action=index" class="btn-back">
            ← Quay lại danh sách
        </a>
    </div>
</body>
</html>