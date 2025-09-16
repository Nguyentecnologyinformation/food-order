<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Food Order</title>

    <link rel="stylesheet" href="/food-order/public/css/style.css">
    <link rel="stylesheet" href="/food-order/public/css/home.css">
    <script src="public/JS/cart.js" defer></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="..." crossorigin="anonymous">

</head>
<body>
    <header>
        <div class="logo">
            <h1>🍔Food Store </h1>
        </div>
        <div class="form">
            <p>WELCOME TO FOODSTORE</p>
        </div> 
         <nav class="menu">
        <a href="/food-order/index.php?controller=home&action=index">Trang chủ</a>
        <a href="/food-order/index.php?controller=product&action=index">Sản phẩm</a>
        <a href="/food-order/index.php?controller=cart&action=index">Giỏ hàng</a>
        <a href="index.php?controller=introduce&action=index">Giới Thiệu</a>
        <a href="index.php?controller=news&action=index">Tin tức</a>
        <a href="/food-order/index.php?controller=auth&action=login">Đăng nhập</a>
        <a href="index.php?controller=admin&action=index">Admin</a>
        <nav>

    <div class="search-cart-group">
     <div class="search-container">
      <input type="text" placeholder="Nhập từ khóa sản phẩm" class="search-input" />
      <button class="search-button">
        <i class="fas fa-search"></i>
      </button>
    </div>

    </div>
    <div class="user-info">
    <?php
    session_start();

    if (isset($_SESSION['user'])) {
        echo "Xin chào, " . htmlspecialchars($_SESSION['user']['name']);
    } else {
        echo "<a href='index.php?controller=auth&action=login'>Đăng nhập</a>";
    }
    ?>
</div>


    </header>
    <main class="main-content">


