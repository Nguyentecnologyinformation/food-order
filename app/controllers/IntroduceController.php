<?php
class IntroduceController {
    public function index() {
        // Gọi view giới thiệu
         include __DIR__ . '/../views/introduce/index.php';

         echo "Đây là trang Giới Thiệu";
    }
}

