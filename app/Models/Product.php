<?php

namespace App\Models;

use PDO;

class Product extends BaseModel
{
    protected $table = 'products';

    // Hàm all() lấy tất cả sản phẩm
    public function all()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->getAll();
    }

    // Hàm find() tìm sản phẩm theo ID
    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->query($sql, [':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Hàm create() thêm sản phẩm mới
    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (name, price, image, description, category) 
                VALUES (:name, :price, :image, :description, :category)";

        return $this->query($sql, [
            ':name' => $data['name'],
            ':price' => $data['price'],
            ':description' => $data['description'],
            ':category' => $data['category']
        ]);
        return $this->pdo->lastInsertId();
        return $this->insert($data);
    }

    public function insert($data)
    {
        // Chuẩn bị câu SQL với Prepared Statement
        $sql = "INSERT INTO products (name, price, category, image, description) 
                VALUES (:name, :price, :category, :image, :description)";

        // Thực thi với tham số để chống SQL Injection
        $stmt = $this->query($sql, [
            ':name' => $data['name'],
            ':price' => $data['price'],
            ':category' => $data['category'],
            ':image' => $data['image'],
            ':description' => $data['description']
        ]);

        // Trả về ID của bản ghi vừa thêm
        return $this->pdo->lastInsertId();
    }

    // Hàm update() cập nhật sản phẩm
    public function update($id, $data)
    {
       $sql = "UPDATE products 
                SET name = :name, price = :price, category = :category, 
                    image = :image, description = :description 
                WHERE id = :id";
        
        $params = [
            ':name' => $data['name'],
            ':price' => $data['price'],
            ':category' => $data['category'],
            ':image' => $data['image'],
            ':description' => $data['description'],
            ':id' => $id
        ];
        
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount(); // Số dòng được cập nhật
    }

    // Hàm delete() xóa sản phẩm
    public function delete($id)
    {
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $this->query($sql, [':id' => $id]);
        return $stmt->rowCount(); // Trả về số dòng bị xóa
    }

    // Hàm count() đếm tổng số sản phẩm
    public function count()
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}
