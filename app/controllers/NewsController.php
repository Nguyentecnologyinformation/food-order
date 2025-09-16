<?php
class NewsController {

    // Trang danh sách tin tức (tạm thời dùng dữ liệu mẫu)
    public function index() {
    include __DIR__ . '/../models/News.php';
    $newsModel = new News();
    $newsList = $newsModel->getAll(); // ← Gọi dữ liệu từ DB

    require_once __DIR__ . '/../views/news/index.php';

    //     $newsList = [
    //         [
    //             'id' => 1,
    //             'title' => 'Món Phở Bò Hà Nội - Hương vị truyền thống',
    //             'thumbnail' => 'phohanoi.jpg',
    //             'description' => 'Phở bò Hà Nội là món ăn truyền thống nổi tiếng...'
    //         ],
    //         [
    //             'id' => 2,
    //             'title' => 'Bánh mì Sài Gòn - Ăn một lần nhớ mãi',
    //             'thumbnail' => 'banhmisaigon.jpg',
    //             'description' => 'Bánh mì Sài Gòn được chế biến với nhân phong phú và nước sốt đặc biệt, mang đến hương vị khó quên...'
    //         ],
    //         [
    //             'id' => 3,
    //             'title' => 'Gỏi cuốn - Món ăn thanh mát cho ngày hè',
    //             'thumbnail' => 'goicuon.png',
    //             'description' => 'Gỏi cuốn là món ăn nhẹ nhàng, tươi ngon với rau sống, tôm thịt và bánh tráng dai giòn...'
    //         ]
    //     ];

    // require_once __DIR__ . '/../views/news/index.php';

}

    // Trang chi tiết tin tức (lấy từ database)
    public function detail(): void {
        $id = $_GET['id'] ?? 0;

        include __DIR__ . '/../models/News.php';
        $newsModel = new News();
        $news = $newsModel->getById($id);

        if (!$news) {
            echo "Không tìm thấy bài viết!";
            return;
        }

        include __DIR__ . '/../views/news/detail.php';
    }
}

