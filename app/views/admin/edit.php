<link rel="stylesheet" href="public/css/admin.css">

<h2>Sửa sản phẩm</h2>
<form method="post" enctype="multipart/form-data">
    <label>Tên sản phẩm:</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']); ?>" required><br><br>

    <label>Giá:</label><br>
    <input type="number" name="price" value="<?= $product['price']; ?>" required><br><br>

    <label>Hình ảnh hiện tại:</label><br>
    <img src="public/images/<?= $product['image']; ?>" width="120"><br><br>

    <label>Thay ảnh mới (nếu có):</label><br>
    <input type="file" name="image"><br><br>

    <button type="submit">Cập nhật</button>
</form>
<a href="index.php?controller=admin&action=index">⬅ Quay lại</a>