<?php
class HomeController {
    public function index() {
        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/home/index.php'; // nội dung trang chính
        include __DIR__ . '/../views/layout/footer.php';
    }
}

