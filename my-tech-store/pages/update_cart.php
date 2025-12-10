<?php
session_start();
include dirname(__DIR__) . '/config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
    exit;
}

$user_id = $_SESSION['user_id'];
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID không hợp lệ']);
    exit;
}

try {
    // Kiểm tra mục trong giỏ hàng
    $stmt = $conn->prepare("SELECT c.*, i.quantity_in_stock, pv.price, p.discount 
                            FROM cart c 
                            JOIN product_variants pv ON c.variant_id = pv.id 
                            JOIN products p ON pv.product_id = p.id 
                            JOIN inventory i ON c.variant_id = i.variant_id 
                            WHERE c.id = ? AND c.user_id = ?");
    $stmt->execute([$id, $user_id]);
    $cart_item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$cart_item) {
        echo json_encode(['success' => false, 'message' => 'Mục không tồn tại']);
        exit;
    }

    if ($action === 'remove') {
        $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        if (!$stmt->execute([$id, $user_id])) {
            echo json_encode(['success' => false, 'message' => 'Lỗi khi xóa sản phẩm']);
            exit;
        }
        $subtotal = 0;
    } else {
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        if ($quantity < 1) {
            echo json_encode(['success' => false, 'message' => 'Số lượng phải lớn hơn 0', 'current_quantity' => $cart_item['quantity']]);
            exit;
        }
        if ($quantity > $cart_item['quantity_in_stock']) {
            echo json_encode(['success' => false, 'message' => 'Số lượng vượt quá tồn kho: ' . $cart_item['quantity_in_stock'], 'current_quantity' => $cart_item['quantity']]);
            exit;
        }
        $stmt = $conn->prepare("UPDATE cart SET quantity = ?, added_at = NOW() WHERE id = ? AND user_id = ?");
        if (!$stmt->execute([$quantity, $id, $user_id])) {
            echo json_encode(['success' => false, 'message' => 'Lỗi khi cập nhật số lượng', 'current_quantity' => $cart_item['quantity']]);
            exit;
        }
        $subtotal = $cart_item['price'] * $quantity * (1 - $cart_item['discount'] / 100);
    }

    // Tính tổng giá
    $stmt = $conn->prepare("SELECT c.quantity, pv.price, p.discount 
                            FROM cart c 
                            JOIN product_variants pv ON c.variant_id = pv.id 
                            JOIN products p ON pv.product_id = p.id 
                            WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    $cart = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'] * (1 - $item['discount'] / 100);
    }

    echo json_encode([
        'success' => true,
        'subtotal' => $subtotal,
        'total' => $total,
        'item_id' => $id,
        'current_quantity' => $action === 'remove' ? 0 : $quantity
    ]);
} catch (PDOException $e) {
    file_put_contents('debug.log', date('Y-m-d H:i:s') . ' - PDO Error: ' . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống, vui lòng thử lại']);
}
?>