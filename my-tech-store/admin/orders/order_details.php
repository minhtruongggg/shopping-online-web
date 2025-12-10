<?php
session_start();
include '../../config/db.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<p style='color: #e74c3c;'>Bạn không có quyền truy cập.</p>";
    exit;
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("
    SELECT o.*, u.name AS customer_name, u.phone, u.email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<p style='color: #e74c3c;'>Không tìm thấy đơn hàng.</p>";
    exit;
}

$detailsStmt = $conn->prepare("
    SELECT od.*, pv.color, pv.ram, pv.rom, pv.image, p.name AS product_name
    FROM order_details od
    JOIN product_variants pv ON od.variant_id = pv.id
    JOIN products p ON pv.product_id = p.id
    WHERE od.order_id = ?
");
$detailsStmt->execute([$order_id]);
$items = $detailsStmt->fetchAll(PDO::FETCH_ASSOC);

// Kiểm tra thông tin trả góp
$installmentStmt = $conn->prepare("
    SELECT io.*, ip.name AS plan_name
    FROM installment_orders io
    JOIN installment_plans ip ON io.plan_id = ip.id
    WHERE io.order_id = ?
");
$installmentStmt->execute([$order_id]);
$installment = $installmentStmt->fetch(PDO::FETCH_ASSOC);

echo "<h3>Đơn hàng #{$order['id']}</h3>";
echo "<p><strong>Khách hàng:</strong> " . htmlspecialchars($order['customer_name']) . "</p>";
echo "<p><strong>Số điện thoại:</strong> " . htmlspecialchars($order['phone']) . "</p>";
echo "<p><strong>Email:</strong> " . htmlspecialchars($order['email']) . "</p>";
echo "<p><strong>Ngày đặt:</strong> {$order['order_date']}</p>";
echo "<p><strong>Địa chỉ giao hàng:</strong> " . htmlspecialchars($order['shipping_address']) . "</p>";
echo "<p><strong>Phương thức thanh toán:</strong> " . ($order['payment_method'] === 'cod' ? 'COD' : 'Trả góp') . "</p>";
echo "<p><strong>Trạng thái:</strong> " . ucfirst($order['status']) . "</p>";

if ($installment) {
    echo "<div style='margin-top: 15px; padding: 10px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 5px;'>";
    echo "<h4 style='font-size: 16px; margin-bottom: 10px;'>Thông tin trả góp</h4>";
    echo "<p><strong>Gói trả góp:</strong> " . htmlspecialchars($installment['plan_name']) . "</p>";
    echo "<p><strong>Trả trước:</strong> " . number_format($installment['down_payment_amount'], 0, ',', '.') . "₫</p>";
    echo "<p><strong>Trả hàng tháng:</strong> " . number_format($installment['monthly_payment'], 0, ',', '.') . "₫ x {$installment['months']} tháng</p>";
    echo "<p><strong>Lãi suất:</strong> {$installment['interest_rate']}%</p>";
    echo "</div>";
}

echo "<table style='width:100%; margin-top:15px; border-collapse:collapse;'>";
echo "<tr style='background:#eee;'>";
echo "<th style='padding:8px;'>Sản phẩm</th>";
echo "<th>Màu</th>";
echo "<th>RAM</th>";
echo "<th>ROM</th>";
echo "<th>Giá</th>";
echo "<th>Số lượng</th>";
echo "<th>Thành tiền</th>";
echo "</tr>";

$total = 0;
foreach ($items as $item) {
    $line_total = $item['price'] * $item['quantity'];
    $total += $line_total;

    echo "<tr>";
    echo "<td style='padding:6px;'><img src='../uploads/products/{$item['image']}' style='width:50px; height:50px; object-fit:cover; margin-right:10px; vertical-align:middle;'> " . htmlspecialchars($item['product_name']) . "</td>";
    echo "<td style='padding:6px;'>" . htmlspecialchars($item['color']) . "</td>";
    echo "<td style='padding:6px;'>" . htmlspecialchars($item['ram']) . "</td>";
    echo "<td style='padding:6px;'>" . htmlspecialchars($item['rom']) . "</td>";
    echo "<td style='padding:6px;'>" . number_format($item['price'], 0, ',', '.') . "₫</td>";
    echo "<td style='padding:6px;'>{$item['quantity']}</td>";
    echo "<td style='padding:6px;'>" . number_format($line_total, 0, ',', '.') . "₫</td>";
    echo "</tr>";
}
echo "</table>";

echo "<p style='text-align:right; margin-top:15px; font-weight:bold;'>Tổng tiền: " . number_format($total, 0, ',', '.') . "₫</p>";
?>