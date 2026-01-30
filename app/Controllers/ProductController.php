<?php
namespace App\Controllers;

use App\Models\Product;

class ProductController {
    
    public function index() {
        $model = new Product();
        $products = $model->getAllProducts();
        
        include 'views/product_list.php';
    }
}