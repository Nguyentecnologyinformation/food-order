
<link rel="stylesheet" href="public/css/admin.css">

<h2>Danh sách sản phẩm</h2>
<a href="index.php?controller=admin&action=add" class="btn-add">➕ Thêm sản phẩm</a>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Giá</th>
            <th>Hình ảnh</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $product): ?>
        <tr>
            <td><?= $product['id']; ?></td>
            <td><?= htmlspecialchars($product['name']); ?></td>
            <td><?= number_format($product['price'], 0, ',', '.'); ?>đ</td>
            <td><img src="public/images/<?= $product['image']; ?>" width="80"></td>
            <td>
                <a href="index.php?controller=admin&action=edit&id=<?= $product['id']; ?>">✏️ Sửa</a> | 
                <a href="index.php?controller=admin&action=delete&id=<?= $product['id']; ?>" onclick="return confirm('Bạn có chắc muốn xoá?');">🗑️ Xoá</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
