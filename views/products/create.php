<!DOCTYPE html>
<html>
<head>
    <title>Thêm sản phẩm mới</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        form { max-width: 500px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input, textarea, select { 
            width: 100%; 
            padding: 8px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
        }
        button { 
            background: #28a745; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
        }
        .back-link { display: block; margin-top: 15px; }
    </style>
</head>
<body>
    <h1>➕ Thêm sản phẩm mới</h1>
    
    <form action="index.php?controller=product&action=store" method="POST">
        <div class="form-group">
            <label>Tên sản phẩm:</label>
            <input type="text" name="name" required>
        </div>
        
        <div class="form-group">
            <label>Giá (VNĐ):</label>
            <input type="number" name="price" required>
        </div>
        
        <div class="form-group">
            <label>Danh mục:</label>
            <select name="category">
                <option value="Laptop">Laptop</option>
                <option value="Phone">Điện thoại</option>
                <option value="TV">TV</option>
                <option value="Accessory">Phụ kiện</option>
                <option value="Other">Khác</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Tên file hình ảnh:</label>
            <input type="text" name="image" placeholder="product.jpg">
        </div>
        
        <div class="form-group">
            <label>Mô tả:</label>
            <textarea name="description" rows="4"></textarea>
        </div>
        
        <button type="submit">Thêm sản phẩm</button>
    </form>
    
    <a href="index.php?controller=product&action=index" class="back-link">← Quay lại danh sách</a>
</body>
</html>