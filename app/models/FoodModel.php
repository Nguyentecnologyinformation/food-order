<?php
class FoodModel {
    private $conn;

    public function __construct() {
        // Kết nối database, thay đổi theo cấu hình của bạn
        $this->conn = new mysqli('localhost', 'root', '', 'food_order');
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        // Thiết lập charset nếu cần
        $this->conn->set_charset("utf8");
    }

    // Lấy tất cả sản phẩm
    public function getAll(): array {
        $result = $this->conn->query("SELECT * FROM foods ORDER BY created_at DESC");
        $products = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }
        return $products;
    }

    // Lấy sản phẩm theo ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM foods WHERE id = ?");
        if (!$stmt) {
            echo "Prepare failed: " . $this->conn->error;
            return null;
        }
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) {
            echo "Execute failed: " . $stmt->error;
            return null;
        }
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Hàm insert dữ liệu sản phẩm mới
    public function insert($name, $price, $description, $image): bool {
        $stmt = $this->conn->prepare("INSERT INTO foods (name, price, description, image, created_at) VALUES (?, ?, ?, ?, NOW())");
        if (!$stmt) {
            echo "Prepare failed: " . $this->conn->error;
            return false;
        }
        $stmt->bind_param("sdss", $name, $price, $description, $image);

        if (!$stmt->execute()) {
            echo "Execute failed: " . $stmt->error;
            return false;
        }
        return true;
    }
}
?>
