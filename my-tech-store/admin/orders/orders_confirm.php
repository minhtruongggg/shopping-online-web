<?php
session_start();
include '../../config/db.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../log_reg.php');
    exit;
}

$order_id = (int)$_GET['id'];

// Kiểm tra đơn hàng
$stmt = $conn->prepare("SELECT payment_method FROM orders WHERE id = ? AND status = 'pending'");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: ../index.php?page=orders_pending&error=Đơn hàng không tồn tại hoặc đã được xử lý');
    exit;
}

// Bắt đầu giao dịch
$conn->beginTransaction();

try {
    // Lấy chi tiết đơn hàng
    $stmt = $conn->prepare("SELECT od.variant_id, od.quantity, i.quantity_in_stock 
                            FROM order_details od 
                            JOIN inventory i ON od.variant_id = i.variant_id 
                            WHERE od.order_id = ?");
    $stmt->execute([$order_id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Kiểm tra tồn kho
    foreach ($items as $item) {
        if ($item['quantity'] > $item['quantity_in_stock']) {
            throw new Exception("Sản phẩm không đủ tồn kho!");
        }
    }

    // Trừ kho
    foreach ($items as $item) {
        $update = $conn->prepare("UPDATE inventory SET quantity_in_stock = quantity_in_stock - ? WHERE variant_id = ?");
        $update->execute([$item['quantity'], $item['variant_id']]);

        // Ghi log tồn kho
        $stmt = $conn->prepare("INSERT INTO inventory_logs (variant_id, change_type, quantity, note, user_id, created_at) 
                                VALUES (?, 'export', ?, ?, ?, NOW())");
        $stmt->execute([$item['variant_id'], $item['quantity'], "Xuất kho cho đơn hàng #$order_id", $_SESSION['admin_id']]);
    }

    // Cập nhật trạng thái đơn hàng
    $updateOrder = $conn->prepare("UPDATE orders SET status = 'confirmed', confirmed_at = NOW() WHERE id = ?");
    $updateOrder->execute([$order_id]);

    // Cam kết giao dịch
    $conn->commit();

    // Chuyển hướng theo phương thức thanh toán
    //$redirect_page = $order['payment_method'] === 'cod' ? 'orders_confirmed' : 'orders_installment';
    //header("Location: ../index.php?page=$redirect_page&success=Đơn hàng đã được duyệt");
    header("Location: ../index.php?page=orders_pending");
    exit;

} catch (Exception $e) {
    $conn->rollBack();
    header("Location: ../index.php?page=orders_pending&error=" . urlencode($e->getMessage()));
    exit;
}