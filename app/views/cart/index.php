<?php
$title = "Giỏ hàng";
$cssFiles = ["cart.css"];
include __DIR__ . '/../layout/head.php';
include __DIR__ . '/../layout/header.php';
?>
   <link rel="stylesheet" href="/food-order/public/css/cart.css">

<div class="cart-container">
    <h2>Giỏ hàng</h2>
    <div class="cart-content">
        <div class="cart-left">
            <label><input type="checkbox" checked> Chọn tất cả (1 sản phẩm)</label>
            <div class="cart-item">
                <input type="checkbox" checked>
                <img src="public/images/xoai.jpg" alt="Xoài Sấy">
                <div class="item-info">
                    <p class="item-name">Xoài Sấy Chanh Dây</p>
                    <p class="item-weight">Khối lượng: 500gr</p>
                </div>
                <div class="item-price">150.000 ₫</div>
                <div class="item-quantity">
                    <button>-</button>
                    <input type="text" value="1">
                    <button>+</button>
                </div>
                <div class="item-total">150.000 ₫</div>
                <button class="remove-btn">X</button>
            </div>
        </div>
        <div class="cart-right">
            <h3>Giao tới</h3>
            <button>Thêm Địa Chỉ</button>

            <h3>Khuyến mãi</h3>
            <input type="text" placeholder="Nhập mã khuyến mãi">
            <button>Áp dụng</button>

            <div class="cart-summary">
                <p>Tạm tính: <span>150.000 ₫</span></p>
                <p>Giảm giá: <span>0 ₫</span></p>
                <p>Phí vận chuyển: <span>0 ₫</span></p>
                <hr>
                <p><strong>Tổng tiền: <span>150.000 ₫</span></strong></p>
            </div>
            <button class="buy-btn">Mua Hàng (1)</button>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>

