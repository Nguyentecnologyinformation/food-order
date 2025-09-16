<?php include __DIR__ . '/../layout/head.php'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>
<link rel="stylesheet" href="/food-order/public/css/product.css">


<main class="product-list-container">
   <h2>Danh sách sản phẩm</h2>

<div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
    <?php foreach ($productList as $product): ?>
        <div style="border: 1px solid #ddd; border-radius: 8px; padding: 10px; width: 220px; box-shadow: 1px 1px 5px rgba(0,0,0,0.1);">
            <img src="public/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 140px; object-fit: cover; border-radius: 8px;">
            <h3 style="text-align: center; margin-top: 10px;"><?php echo htmlspecialchars($product['name']); ?></h3>
            <p style="color: #f33; font-weight: bold; text-align: center;"><?php echo number_format($product['price'], 0, ',', '.') . "₫"; ?></p>
            <p style="font-size: 14px; height: 40px; overflow: hidden;"><?php echo htmlspecialchars($product['description']); ?></p>
            <div style="text-align: center; margin-top: 10px;">
                <a href="index.php?controller=product&action=detail&id=<?php echo $product['id']; ?>" style="text-decoration: none; background-color: #3498db; color: white; padding: 6px 12px; border-radius: 5px;">Xem chi tiết</a>
                <a href="#" style="text-decoration: none; background-color: #27ae60; color: white; padding: 6px 12px; border-radius: 5px; margin-left: 8px;">Mua ngay</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

</main>
<?php
    include __DIR__ . '/../layout/footer.php';
?>
