<?php
echo '<div class="main_content">';

if (isset($_GET['page'])) {
    $page = $_GET['page'];

    // whitelist các file được phép include để tránh lỗi bảo mật
    $allowed_pages = [
        'add_new_products' => 'products/add_new_products.php',
        'info_products' => 'products/info_products.php',
        'orders' => 'orders/orders.php',
        'view_order' => 'orders/view_order.php',
        'inventory_management' => 'inventory/inventory_management.php',
        'inventory_logs' => 'inventory/inventory_logs.php',
        'orders_pending' => 'orders/orders_pending.php',
        'orders_confirmed' => 'orders/orders_confirmed.php',
        'orders_completed' => 'orders/orders_completed.php',
        'orders_installment' => 'orders/orders_installment.php',
        'customers_list' => 'users/customers_list.php',
        'assistants_list' => 'users/assistants_list.php',
        'create_assistant' => 'users/create_assistant.php',
        'dashboard' => 'dashboard.php',
    ];

    if (array_key_exists($page, $allowed_pages)) {
        include $allowed_pages[$page];
    } else {
        echo "Trang không tồn tại!";
    }
} else {
    // Mặc định load trang index hoặc dashboard
    include 'dashboard.php';
}

echo '</div>';