<!DOCTYPE html>
<html>
<head>
    <title>Thêm sản phẩm mới</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .container { max-width: 600px; margin: 0 auto; }
        h1 { color: #333; border-bottom: 2px solid #4CAF50; padding-bottom: 10px; }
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
            background: #28a745; 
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
    </style>
</head>
<body>
    <div class="container">
        <h1>➕ Thêm sản phẩm mới</h1>
        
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
        
        <form method="POST" action="index.php?controller=product&action=store">
            <div class="form-group">
                <label>Tên sản phẩm *</label>
                <input type="text" name="name" 
                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                       placeholder="Ví dụ: Laptop Dell XPS 13">
                <?php if (isset($errors['name'])): ?>
                    <div class="error"><?php echo htmlspecialchars($errors['name']); ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Giá (VNĐ) *</label>
                <input type="number" name="price" 
                       value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>"
                       placeholder="Ví dụ: 25000000" min="0">
                <?php if (isset($errors['price'])): ?>
                    <div class="error"><?php echo htmlspecialchars($errors['price']); ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Danh mục *</label>
                <select name="category">
                    <option value="">-- Chọn danh mục --</option>
                    <option value="Laptop" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Laptop') ? 'selected' : ''; ?>>Laptop</option>
                    <option value="Phone" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Phone') ? 'selected' : ''; ?>>Điện thoại</option>
                    <option value="Tablet" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Tablet') ? 'selected' : ''; ?>>Máy tính bảng</option>
                    <option value="Accessory" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Accessory') ? 'selected' : ''; ?>>Phụ kiện</option>
                    <option value="Other" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Other') ? 'selected' : ''; ?>>Khác</option>
                </select>
                <?php if (isset($errors['category'])): ?>
                    <div class="error"><?php echo htmlspecialchars($errors['category']); ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Hình ảnh</label>
                <input type="text" name="image" 
                       value="<?php echo isset($_POST['image']) ? htmlspecialchars($_POST['image']) : ''; ?>"
                       placeholder="product.jpg (tên file)">
                <small style="color: #666;">Để trống nếu chưa có ảnh</small>
            </div>
            
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" rows="4" 
                          placeholder="Mô tả chi tiết sản phẩm..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>
            
            <div>
                <button type="submit" class="btn">💾 Lưu vào Database</button>
                <a href="index.php?controller=product&action=index" class="btn btn-secondary">↩️ Hủy bỏ</a>
            </div>
        </form>
        
        <div style="margin-top: 30px; padding: 15px; background: #e8f4fc; border-radius: 5px;">
            <h3>📊 Luồng xử lý dữ liệu:</h3>
            <ol>
                <li>Form → Controller (Validate)</li>
                <li>Controller → Model (Prepared Statement)</li>
                <li>Model → Database (Lưu thực)</li>
                <li>Redirect → Danh sách (Hiển thị mới)</li>
            </ol>
            <p><strong>✅ Bảo mật:</strong> Sử dụng Prepared Statement để chống SQL Injection</p>
        </div>
    </div>
</body>
</html>