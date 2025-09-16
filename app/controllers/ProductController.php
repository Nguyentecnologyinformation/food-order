<?php
require_once __DIR__ . '/../models/FoodModel.php';

class ProductController {
    public function index(): void {
        $model = new FoodModel();
        $productList = $model->getAll(); // Lấy danh sách sản phẩm từ DB

        include __DIR__ . '/../views/product/index.php';
    }

    public function detail($id = null): void {
        $model = new FoodModel();
        $product = null;
    if ($id !== null) {
        echo "<pre>ID nhận được: $id</pre>"; 
        $product = $model->getById($id);
        echo "<pre>"; print_r($product); echo "</pre>"; 
    }
        include __DIR__ . '/../views/product/detail.php';
    }

    // Thêm hàm add để xử lý form thêm sản phẩm
    public function add(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $price = $_POST['price'] ?? 0;
            $description = $_POST['description'] ?? '';

            // Xử lý upload ảnh
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../public/images/';
                // Tạo thư mục nếu chưa tồn tại
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $tmpName = $_FILES['image']['tmp_name'];
                $fileName = basename($_FILES['image']['name']);
                $targetFilePath = $uploadDir . $fileName;

                // Di chuyển file lên thư mục images
                if (move_uploaded_file($tmpName, $targetFilePath)) {
                    $model = new FoodModel();
                    // Lưu dữ liệu vào DB
                    $model->insert($name, $price, $description, $fileName);

                    // Redirect về trang danh sách sản phẩm sau khi thêm
                    header("Location: index.php?controller=product&action=index");
                    exit;
                } else {
                    echo "Lỗi khi upload ảnh.";
                }
            } else {
                echo "Vui lòng chọn ảnh để upload.";
            }
        } else {
            // Hiển thị form thêm sản phẩm
            include __DIR__ . '/../views/product/add.php';
        }
    }
}
