<?php
// session_start();
require_once __DIR__ . '/../models/ProductModel.php';
// if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
//     header("Location: index.php");
//     exit;
// }

class AdminController
{
    public function index()
    {
        $productModel = new ProductModel();
        $products = $productModel ->getAll();

        $content = __DIR__ . '/../views/admin/products.php'; // nội dung riêng
        include __DIR__ . '/../views/admin/layout.php'; // load layout chung
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $price = $_POST['price'];
            $image = $_FILES['image']['name'];

            $target = "public/images/" . basename($image);
            move_uploaded_file($_FILES['image']['tmp_name'], $target);

            $model = new ProductModel();
            $model->addProduct($name, $price, $image);

            header("Location: index.php?controller=admin&action=index");
            exit;
        }

        $content = __DIR__ . '/../views/admin/add.php';
        include __DIR__ . '/../views/admin/layout.php';
    }

    public function edit()
    {
        $id = $_GET['id'];
        $model = new ProductModel();
        $product = $model->getById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $price = $_POST['price'];
            $image = $_FILES['image']['name'];

            if ($image) {
                $target = "public/images/" . basename($image);
                move_uploaded_file($_FILES['image']['tmp_name'], $target);
            } else {
                $image = $product['image']; // giữ ảnh cũ
            }

            $model->updateProduct($id, $name, $price, $image);

            header("Location: index.php?controller=admin&action=index");
            exit;
        }

        $content = __DIR__ . '/../views/admin/edit.php';
        include __DIR__ . '/../views/admin/layout.php';
    }

    public function delete()
    {
        $id = $_GET['id'];
        $model = new ProductModel();
        $model->deleteProduct($id);
        header("Location: index.php?controller=admin&action=index");
        exit;
    }
}
