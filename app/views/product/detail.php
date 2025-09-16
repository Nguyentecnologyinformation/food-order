<div class="container">
    <?php if ($product !== null): ?>
        <h2><?= htmlspecialchars($product['name']) ?></h2>
        <img src="public/images/<?= htmlspecialchars($product['image']) ?>" 
             alt="<?= htmlspecialchars($product['name']) ?>" 
             width="300" height="auto">
        <p><strong>Giá:</strong> <?= number_format($product['price'], 0, ',', '.') ?> đ</p>
        <p><strong>Mô tả:</strong><br><?= nl2br(htmlspecialchars($product['description'] ?? 'Chưa có mô tả')) ?></p>
        <a href="index.php?controller=product&action=index" class="btn btn-secondary">← Quay lại</a>
    <?php else: ?>
        <p>Sản phẩm không tồn tại hoặc đã bị xóa.</p>
        <a href="index.php?controller=product&action=index" class="btn btn-secondary">← Quay lại</a>
    <?php endif; ?>
</div>
