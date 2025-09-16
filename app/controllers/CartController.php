<?php
class CartController {
    public function index() {
        include __DIR__ . '/../views/cart/index.php';
        echo "Đây là trang giỏ hàng";
    }
}
