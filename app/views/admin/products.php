<h2>Danh sách sản phẩm</h2>

<a href="index.php?controller=admin&action=add">Thêm sản phẩm</a>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Ảnh</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($products)) : ?>
            <?php foreach ($products as $product) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['id']); ?></td>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo number_format($product['price']); ?> đ</td>
                    <td>
                        <?php if ($product['image']): ?>
                            <img src="public/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" width="100" />
                        <?php else: ?>
                            Không có ảnh
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="index.php?controller=admin&action=edit&id=<?php echo $product['id']; ?>">Sửa</a> | 
                        <a href="index.php?controller=admin&action=delete&id=<?php echo $product['id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa?');">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr><td colspan="5">Chưa có sản phẩm nào</td></tr>
        <?php endif; ?>
    </tbody>
</table>
