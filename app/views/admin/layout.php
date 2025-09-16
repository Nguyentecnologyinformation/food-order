<?php
include __DIR__ . '/../layout/head.php';
include __DIR__ . '/../layout/header.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Admin</title>
    <link rel="stylesheet" href="public/css/admin.css">
</head>
<body>
    <div class="container">
        <h1>Quản lý Admin</h1>
        <nav>
            <a href="index.php?controller=admin&action=index">Danh sách</a> |
            <a href="index.php?controller=admin&action=add">Thêm sản phẩm</a>
        </nav>
        <hr>

        <!-- Nội dung trang con -->
        <?php include $content; ?>
        <?php include __DIR__ . '/../layout/footer.php'; ?>


    </div>
</body>
</html>
