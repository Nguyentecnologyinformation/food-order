<?php

require_once __DIR__ . '/../core/BaseModel.php';

class ProductModel extends BaseModel
{
    protected $table = 'products'; // Tên bảng trong database

    public function getAll()
    {
        $sql = "SELECT * FROM $this->table";
        return $this->queryAll($sql);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM $this->table WHERE id = ?";
        return $this->queryOne($sql, [$id]);
    }

    public function addProduct($name, $price, $image)
    {
        $sql = "INSERT INTO $this->table (name, price, image) VALUES (?, ?, ?)";
        return $this->execute($sql, [$name, $price, $image]);
    }

    public function updateProduct($id, $name, $price, $image)
    {
        $sql = "UPDATE $this->table SET name = ?, price = ?, image = ? WHERE id = ?";
        return $this->execute($sql, [$name, $price, $image, $id]);
    }

    public function deleteProduct($id)
    {
        $sql = "DELETE FROM $this->table WHERE id = ?";
        return $this->execute($sql, [$id]);
    }
}
