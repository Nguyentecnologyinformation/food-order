<h2>Thêm sản phẩm mới</h2>
<form action="index.php?controller=product&action=add" method="post" enctype="multipart/form-data">
    <label for="name">Tên sản phẩm:</label><br>
    <input type="text" id="name" name="name" required><br><br>

    <label for="price">Giá:</label><br>
    <input type="number" id="price" name="price" required><br><br>

    <label for="description">Mô tả:</label><br>
    <textarea id="description" name="description" required></textarea><br><br>

    <label for="image">Ảnh sản phẩm:</label><br>
    <input type="file" id="image" name="image" accept="image/*" required><br><br>

    <button type="submit">Thêm sản phẩm</button>
</form>
