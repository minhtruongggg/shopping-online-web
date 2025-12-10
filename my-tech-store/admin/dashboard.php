<?php
include '../config/db.php';
// Truy vấn thống kê
$totalUsers = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$totalOrders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalRevenue = $conn->query("SELECT SUM(total_amount) FROM orders WHERE status IN ('completed', 'shipped')")->fetchColumn();
$pendingOrders = $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$lowStock = $conn->query("SELECT COUNT(*) FROM inventory WHERE quantity_in_stock <= 5")->fetchColumn();

// Đơn hàng gần đây
$recentOrders = $conn->query("SELECT o.id, u.name, o.total_amount, o.status, o.order_date FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

// Top sản phẩm bán chạy
$topProducts = $conn->query("SELECT p.name, SUM(od.quantity) AS total_sold FROM order_details od JOIN product_variants pv ON od.variant_id = pv.id JOIN products p ON pv.product_id = p.id GROUP BY p.id ORDER BY total_sold DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<div class="main_content py-4" style="margin-top: 45px;">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-users"></i> Khách hàng</h5>
                    <p class="card-text fs-4"><?= $totalUsers ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-box"></i> Sản phẩm</h5>
                    <p class="card-text fs-4"><?= $totalProducts ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-receipt"></i> Đơn hàng</h5>
                    <p class="card-text fs-4"><?= $totalOrders ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-money-bill"></i> Doanh thu</h5>
                    <p class="card-text fs-4"><?= number_format($totalRevenue) ?>đ</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-clock"></i> Đơn chờ xử lý</h5>
                    <p class="card-text fs-4"><?= $pendingOrders ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-white bg-secondary">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-exclamation-triangle"></i> Sản phẩm sắp hết</h5>
                    <p class="card-text fs-4"><?= $lowStock ?></p>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-4">

    <div class="row">
        <div class="col-md-6">
            <h5>Đơn hàng gần đây</h5>
            <table class="table table-hover table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Khách hàng</th>
                        <th>Trạng thái</th>
                        <th>Tổng tiền</th>
                        <th>Ngày đặt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td><?= $order['id'] ?></td>
                            <td><?= htmlspecialchars($order['name']) ?></td>
                            <td><?= ucfirst($order['status']) ?></td>
                            <td><?= number_format($order['total_amount']) ?>đ</td>
                            <td><?= $order['order_date'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="col-md-6">
            <h5>Sản phẩm bán chạy</h5>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Số lượng bán</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($topProducts as $product): ?>
                        <tr>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= $product['total_sold'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

