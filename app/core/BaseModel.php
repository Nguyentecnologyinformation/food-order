<?php

class BaseModel {
    protected $conn;
    protected $table;

    public function __construct() {
        $this->conn = new mysqli('localhost', 'root', '', 'food_order');

        if ($this->conn->connect_error) {
            die("Kết nối CSDL thất bại: " . $this->conn->connect_error);
        }

        // Đặt charset UTF-8
        $this->conn->set_charset("utf8");
    }

    // Trả về tất cả bản ghi
    public function queryAll($sql, $params = []) {
        $stmt = $this->prepareAndBind($sql, $params);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Trả về 1 bản ghi
    public function queryOne($sql, $params = []) {
        $stmt = $this->prepareAndBind($sql, $params);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Thực thi câu lệnh INSERT, UPDATE, DELETE
    public function execute($sql, $params = []) {
        $stmt = $this->prepareAndBind($sql, $params);
        $stmt->execute();
        return $stmt;
    }

    // Chuẩn bị và bind dữ liệu vào câu SQL
    public function prepareAndBind($sql, $params) {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Lỗi prepare: " . $this->conn->error);
        }

        if (!empty($params)) {
            // Xác định kiểu dữ liệu (giả định là string)
            $types = str_repeat('s', count($params));
            
            // Tạo mảng biến tham chiếu
            $refs = [];
            foreach ($params as $key => $value) {
                $refs[$key] = &$params[$key];
            }

            // Gắn loại dữ liệu vào đầu mảng tham chiếu
            array_unshift($refs, $types);

            // Gọi bind_param với tham chiếu
            call_user_func_array([$stmt, 'bind_param'], $refs);
        }

        return $stmt;
    }
}
