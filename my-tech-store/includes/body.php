<?php
if (isset($_GET['page'])) {
    $page = $_GET['page'];

    // whitelist các file được phép include để tránh lỗi bảo mật
    $allowed_pages = [
        'product_detail' => 'pages/product_detail.php',
        'cart' => 'pages/cart.php',
        'checkout' => 'pages/checkout.php',
    ];

    if (array_key_exists($page, $allowed_pages)) {
        include $allowed_pages[$page];
    } else {
        echo "Trang không tồn tại!";
    }
} else {
    include 'pages/category_banner.php';
    include 'pages/product.php';
}
