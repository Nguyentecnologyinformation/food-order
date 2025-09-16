<?php include __DIR__ . '/../layout/head.php'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<?php if ($news): ?>
    <h1><?php echo htmlspecialchars($news['title']); ?></h1>

    <img src="/food-order/public/images/<?php echo htmlspecialchars($news['thumbnail']); ?>" 
         alt="<?php echo htmlspecialchars($news['title']); ?>" 
         style="max-width: 400px; height: auto; margin-bottom: 20px;" />

    <p><em>Ngày đăng: <?php echo htmlspecialchars($news['created_at']); ?></em></p>

    <p><?php echo nl2br(htmlspecialchars($news['content'] ?? 'Nội dung chi tiết bài viết hiện chưa có.')); ?></p>

    <a href="index.php?controller=news&action=index">← Quay lại danh sách</a>

<?php else: ?>
    <p>Bài viết không tồn tại.</p>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
