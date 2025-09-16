<?php
class News {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli('localhost', 'root', '', 'food_order'); // Liên kết DB tên food_order
        $this->conn->set_charset("utf8");
        if ($this->conn->connect_error) {
            die('Kết nối thất bại: ' . $this->conn->connect_error);
        }
    }

    public function getAll() {
        $sql = "SELECT * FROM news ORDER BY created_at DESC";
        $result = $this->conn->query($sql);
        $newsList = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $newsList[] = $row;
            }
        }

        return $newsList;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM news WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }
}
