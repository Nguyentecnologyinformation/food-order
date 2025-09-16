<?php
include __DIR__ . '/../layout/head.php';
include __DIR__ . '/../layout/header.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách tin tức món ăn</title>
    <link rel="stylesheet" href="/food-order/public/css/news.css">
</head>
<body>
    <h1>Danh sách tin tức món ăn</h1>

    <?php if (!empty($newsList)): ?>
        <ul>
            <?php foreach ($newsList as $news): ?>
             <li style="display: flex; gap: 20px; margin-bottom: 30px; align-items: flex-start;">
    <!-- Ảnh -->
             <img src="/food-order/public/images/<?php echo htmlspecialchars($news['thumbnail']); ?>"
            alt="<?php echo htmlspecialchars($news['title']); ?>"
           style="width: 250px; height: auto; border-radius: 6px;">

            <!-- Nội dung bên phải -->
         <div>
        <h2 style="margin-top: 0;"><?php echo htmlspecialchars($news['title']); ?></h2>
        <p><?php echo htmlspecialchars($news['description']); ?></p>
        <a href="index.php?controller=news&action=detail&id=<?php echo $news['id']; ?>">Xem chi tiết</a>
            </div>
            </li>

            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Chưa có tin tức nào.</p>
    <?php endif; ?>
</body>
</html>

<?php include __DIR__ . '/../layout/footer.php'; ?>

