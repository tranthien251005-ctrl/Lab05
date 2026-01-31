<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách Sản phẩm</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }
        .action-buttons .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .price-column {
            font-weight: bold;
            color: #dc3545;
        }
        .status-badge {
            font-size: 0.75rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-0">
                            <i class="fas fa-boxes me-2"></i>Quản lý Sản phẩm
                        </h1>
                        <p class="text-muted mb-0">Tổng số sản phẩm: <?php echo $total; ?></p>
                    </div>
                    <a href="index.php?controller=product&action=create" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Thêm sản phẩm
                    </a>
                </div>

                <!-- Table -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>Danh sách sản phẩm
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="80" class="text-center">ID</th>
                                        <th>Tên sản phẩm</th>
                                        <th width="150" class="text-center">Giá (VNĐ)</th>
                                        <th width="120" class="text-center">Hình ảnh</th>
                                        <th width="120" class="text-center">Danh mục</th>
                                        <th width="180" class="text-center">Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($products)): ?>
                                        <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td class="text-center align-middle">
                                                <span class="badge bg-secondary">#<?php echo $product['id']; ?></span>
                                            </td>
                                            <td class="align-middle">
                                                <div class="fw-semibold"><?php echo htmlspecialchars($product['name']); ?></div>
                                                <small class="text-muted">
                                                    <?php 
                                                        if (strlen($product['description']) > 80) {
                                                            echo htmlspecialchars(substr($product['description'], 0, 80)) . '...';
                                                        } else {
                                                            echo htmlspecialchars($product['description']);
                                                        }
                                                    ?>
                                                </small>
                                            </td>
                                            <td class="text-center align-middle price-column">
                                                <?php echo number_format($product['price'], 0, ',', '.'); ?>
                                            </td>
                                            <td class="text-center align-middle">
                                                <span class="badge bg-info text-dark"><?php echo htmlspecialchars($product['category']); ?></span>
                                            </td>
                                            <td class="text-center align-middle action-buttons">
                                                <a href="index.php?controller=product&action=edit&id=<?php echo $product['id']; ?>" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="Sửa">
                                                    <i class="fas fa-edit"></i> Sửa
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#deleteModal<?php echo $product['id']; ?>"
                                                        title="Xóa">
                                                    <i class="fas fa-trash"></i> Xóa
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="deleteModal<?php echo $product['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Xác nhận xóa</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Bạn có chắc chắn muốn xóa sản phẩm 
                                                        <strong>"<?php echo htmlspecialchars($product['name']); ?>"</strong>?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                                        <a href="index.php?controller=product&action=destroy&id=<?php echo $product['id']; ?>" 
                                                           class="btn btn-danger">Xóa</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="fas fa-box-open fa-3x mb-3"></i>
                                                    <h5>Không có sản phẩm nào</h5>
                                                    <p class="mb-0">Hãy thêm sản phẩm đầu tiên!</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white py-3">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    Hiển thị <?php echo count($products); ?> trên tổng số <?php echo $total; ?> sản phẩm
                                </small>
                            </div>
                            <div class="col-md-6 text-end">
                                <nav aria-label="Page navigation">
                                    <ul class="pagination pagination-sm justify-content-end mb-0">
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#" tabindex="-1">Trước</a>
                                        </li>
                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item">
                                            <a class="page-link" href="#">Tiếp</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MVC Info -->
                <div class="alert alert-info mt-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle fa-2x me-3"></i>
                        <div>
                            <h5 class="alert-heading mb-2">Thông tin MVC</h5>
                            <p class="mb-0">
                                <strong>Model (Product.php):</strong> Kế thừa BaseModel, thực thi SQL<br>
                                <strong>Controller (ProductController.php):</strong> Xử lý logic, gọi Model và View<br>
                                <strong>View (index.php):</strong> Hiển thị Bootstrap table với CRUD actions
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JavaScript cho xác nhận xóa
        document.addEventListener('DOMContentLoaded', function() {
            var deleteButtons = document.querySelectorAll('[data-bs-toggle="modal"]');
            deleteButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    var productId = this.getAttribute('data-bs-target').replace('#deleteModal', '');
                    console.log('Xóa sản phẩm ID:', productId);
                });
            });
        });
    </script>
</body>
</html>

