<?php
require_once __DIR__ . "/../../config/db.php";

class Product {
    public static function all() {
        global $conn;
        $stmt = $conn->query("SELECT * FROM products");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
