<!DOCTYPE html>
<html>
<head>
    <title>Sửa sản phẩm</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .container { max-width: 600px; margin: 0 auto; }
        h1 { color: #333; border-bottom: 2px solid #ff9800; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea, select { 
            width: 100%; 
            padding: 8px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
        }
        .error { color: #dc3545; font-size: 14px; margin-top: 5px; }
        .btn { 
            background: #ff9800; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            text-decoration: none;
        }
        .btn-secondary { background: #6c757d; margin-left: 10px; }
        .alert-error { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 10px; 
            margin-bottom: 15px; 
            border-radius: 4px;
        }
        .info-box { 
            background: #e8f4fc; 
            padding: 10px; 
            margin: 10px 0; 
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Sửa sản phẩm: <?php echo htmlspecialchars($product['name']); ?></h1>
        
        <div class="info-box">
            <strong>Mã sản phẩm:</strong> #<?php echo $product['id']; ?> | 
            <strong>Ngày tạo:</strong> <?php echo $product['created_at']; ?>
        </div>
        
        <?php if (isset($errors['database'])): ?>
            <div class="alert-error">
                <strong>⚠️ Lỗi Database:</strong> <?php echo htmlspecialchars($errors['database']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="alert-error">
                <strong>⚠️ Vui lòng kiểm tra lại thông tin:</strong>
                <ul>
                    <?php foreach ($errors as $key => $error): ?>
                        <?php if ($key !== 'database'): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="index.php?controller=product&action=update">
            <!-- Hidden field để truyền ID -->
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
            
            <div class="form-group">
                <label>Tên sản phẩm *</label>
                <input type="text" name="name" 
                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : htmlspecialchars($product['name']); ?>"
                       placeholder="Nhập tên sản phẩm">
                <?php if (isset($errors['name'])): ?>
                    <div class="error"><?php echo htmlspecialchars($errors['name']); ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Giá (VNĐ) *</label>
                <input type="number" name="price" 
                       value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : $product['price']; ?>"
                       placeholder="Nhập giá sản phẩm" min="0">
                <?php if (isset($errors['price'])): ?>
                    <div class="error"><?php echo htmlspecialchars($errors['price']); ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Danh mục *</label>
                <select name="category">
                    <option value="">-- Chọn danh mục --</option>
                    <option value="Laptop" <?php echo (isset($_POST['category']) ? $_POST['category'] : $product['category']) == 'Laptop' ? 'selected' : ''; ?>>Laptop</option>
                    <option value="Phone" <?php echo (isset($_POST['category']) ? $_POST['category'] : $product['category']) == 'Phone' ? 'selected' : ''; ?>>Điện thoại</option>
                    <option value="Tablet" <?php echo (isset($_POST['category']) ? $_POST['category'] : $product['category']) == 'Tablet' ? 'selected' : ''; ?>>Máy tính bảng</option>
                    <option value="Accessory" <?php echo (isset($_POST['category']) ? $_POST['category'] : $product['category']) == 'Accessory' ? 'selected' : ''; ?>>Phụ kiện</option>
                    <option value="Other" <?php echo (isset($_POST['category']) ? $_POST['category'] : $product['category']) == 'Other' ? 'selected' : ''; ?>>Khác</option>
                </select>
                <?php if (isset($errors['category'])): ?>
                    <div class="error"><?php echo htmlspecialchars($errors['category']); ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" rows="4" 
                          placeholder="Mô tả chi tiết sản phẩm..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : htmlspecialchars($product['description']); ?></textarea>
            </div>
            
            <div>
                <button type="submit" class="btn">💾 Cập nhật sản phẩm</button>
                <a href="index.php?controller=product&action=detail&id=<?php echo $product['id']; ?>" 
                   class="btn btn-secondary">👁️ Xem chi tiết</a>
                <a href="index.php?controller=product&action=index" class="btn btn-secondary">↩️ Quay lại</a>
            </div>
        </form>
        
        <div style="margin-top: 30px; padding: 15px; background: #fff3cd; border-radius: 5px;">
            <h3>📝 Lưu ý khi chỉnh sửa:</h3>
            <ul>
                <li>Dữ liệu cũ đã được tự động điền vào form</li>
                <li>Chỉ sửa những thông tin cần thay đổi</li>
                <li>Nhấn "Cập nhật" để lưu thay đổi vào database</li>
                <li>Hệ thống sẽ sử dụng Prepared Statement để bảo mật</li>
            </ul>
        </div>
    </div>
</body>
</html>