<?php

namespace App\Controllers;

use App\Models\Product;
use Exception;

class ProductController
{

    // Hàm index() lấy danh sách sản phẩm
    public function index()
    {
        $model = new Product();
        $products = $model->all();
        $total = $model->count();  // Lấy tổng số sản phẩm

        $message = '';
        $newProductId = $_GET['id'] ?? 0;
        if (isset($_GET['message'])) {
            switch ($_GET['message']) {
                case 'added':
                    $message = '✅ Đã thêm sản phẩm thành công!';
                    if ($newProductId) {
                        $message .= ' (Mã SP: #' . $newProductId . ')';
                    }
                    break;
                case 'deleted':
                    $message = '🗑️ Đã xóa sản phẩm thành công!';
                    break;
            }
        }
        // Truyền dữ liệu sang View
        require_once 'views/product_list.php';
    }

    // Hàm show() hiển thị chi tiết sản phẩm
    public function show($id)
    {
        $model = new Product();
        $product = $model->find($id);

        if (!$product) {
            die("Sản phẩm không tồn tại");
        }

        $data = ['product' => $product];
        require_once 'views/products/show.php';
    }

    // 2. CHI TIẾT SẢN PHẨM (Yêu cầu 2.2)
    public function detail()
    {
        // Lấy ID từ URL
        $id = $_GET['id'] ?? 0;

        if (!$id) {
            die("ID sản phẩm không hợp lệ");
        }

        $model = new Product();
        $product = $model->find($id);

        if (!$product) {
            die("Không tìm thấy sản phẩm");
        }

        require_once 'views/products/detail.php';
    }

    // 3. XÓA SẢN PHẨM (Yêu cầu 2.1)
    public function delete()
    {
        // Lấy ID từ URL
        $id = $_GET['id'] ?? 0;

        if (!$id) {
            die("ID sản phẩm không hợp lệ");
        }

        $model = new Product();
        $deleted = $model->delete($id);

        if ($deleted) {
            // CHUYỂN HƯỚNG VỀ DANH SÁCH SAU KHI XÓA
            header("Location: index.php?controller=product&action=index");
            exit();
        } else {
            die("Xóa sản phẩm thất bại");
        }
    }

    // Hàm create() hiển thị form thêm mới
    public function create()
    {
        $errors = [];
        require_once 'views/products/add.php';
    }

    private function validate($data)
    {
        $errors = [];

        // Validate tên sản phẩm
        if (empty(trim($data['name']))) {
            $errors['name'] = "Tên sản phẩm không được để trống";
        } elseif (strlen(trim($data['name'])) < 3) {
            $errors['name'] = "Tên sản phẩm phải có ít nhất 3 ký tự";
        }

        // Validate giá
        if (empty($data['price'])) {
            $errors['price'] = "Giá sản phẩm không được để trống";
        } elseif (!is_numeric($data['price'])) {
            $errors['price'] = "Giá sản phẩm phải là số";
        } elseif ($data['price'] <= 0) {
            $errors['price'] = "Giá sản phẩm phải lớn hơn 0";
        }

        // Validate danh mục
        if (empty($data['category'])) {
            $errors['category'] = "Vui lòng chọn danh mục";
        }

        return $errors;
    }

    // Hàm store() xử lý thêm mới
    public function store()
    {
        // Chỉ xử lý khi là POST request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=product&action=create');
            exit();
        }

        // Bước 1: Validate dữ liệu
        $errors = $this->validate($_POST);

        // Bước 2: Nếu có lỗi, hiển thị lại form
        if (!empty($errors)) {
            require_once 'views/products/add.php';
            return;
        }

        // Bước 3: Chuẩn bị dữ liệu cho Model
        $productData = [
            'name' => trim($_POST['name']),
            'price' => floatval($_POST['price']),
            'category' => $_POST['category'],
            'image' => !empty($_POST['image']) ? trim($_POST['image']) : 'default.jpg',
            'description' => !empty($_POST['description']) ? trim($_POST['description']) : ''
        ];

        // Bước 4: Gọi Model để lưu vào Database
        try {
            $model = new Product();
            $newProductId = $model->insert($productData); // Sử dụng hàm insert()

            // Bước 5: Chuyển hướng về danh sách với thông báo
            header('Location: index.php?controller=product&action=index&message=added&id=' . $newProductId);
            exit();
        } catch (Exception $e) {
            // Bước 6: Xử lý lỗi database
            $errors['database'] = "Lỗi khi lưu vào database: " . $e->getMessage();
            require_once 'views/products/add.php';
            return;
        }
    }

    // Hàm edit() hiển thị form sửa
    public function edit($id)
    {
         $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            die("ID sản phẩm không hợp lệ");
        }
        
        $model = new Product();
        $product = $model->find($id);
        
        if (!$product) {
            die("Không tìm thấy sản phẩm");
        }
        
        $errors = [];
        require_once 'views/products/edit.php';
    }

    // Hàm update() xử lý cập nhật
    public function update($id)
    {
        $id = $_POST['id'] ?? 0;
        
        if (!$id) {
            die("ID sản phẩm không hợp lệ");
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=product&action=edit&id=' . $id);
            exit();
        }
        
        $errors = $this->validate($_POST);
        
        if (!empty($errors)) {
            // Lấy lại thông tin sản phẩm để hiển thị form
            $model = new Product();
            $product = $model->find($id);
            require_once 'views/products/edit.php';
            return;
        }
        
        $productData = [
            'name' => trim($_POST['name']),
            'price' => floatval($_POST['price']),
            'category' => $_POST['category'],
            'image' => !empty($_POST['image']) ? trim($_POST['image']) : 'default.jpg',
            'description' => !empty($_POST['description']) ? trim($_POST['description']) : ''
        ];
        
        try {
            $model = new Product();
            $updated = $model->update($id, $productData);
            
            if ($updated) {
                header('Location: index.php?controller=product&action=index&message=updated');
                exit();
            } else {
                die("Cập nhật sản phẩm thất bại");
            }
            
        } catch (Exception $e) {
            $errors['database'] = "Lỗi database: " . $e->getMessage();
            $model = new Product();
            $product = $model->find($id);
            require_once 'views/products/edit.php';
        }
    }

    // Hàm destroy() xóa sản phẩm
    public function destroy($id)
    {
        $model = new Product();
        $model->delete($id);

        header('Location: index.php?controller=product&action=index');
    }
}
