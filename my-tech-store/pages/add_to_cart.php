<?php
session_start();
include dirname(__DIR__) . '/config/db.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $response['message'] = 'Phương thức không hợp lệ';
        echo json_encode($response);
        exit;
    }

    if (!isset($_SESSION['user_id'])) {
        $response['message'] = 'Vui lòng đăng nhập để thêm vào giỏ hàng';
        echo json_encode($response);
        exit;
    }

    $variant_id = isset($_POST['variant_id']) ? (int)$_POST['variant_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $user_id = $_SESSION['user_id'];

    if ($variant_id <= 0 || $quantity <= 0) {
        $response['message'] = 'Dữ liệu không hợp lệ';
        echo json_encode($response);
        exit;
    }

    // Kiểm tra biến thể và tồn kho
    $stmt = $conn->prepare("
    SELECT pv.*, p.name, p.discount, i.quantity_in_stock 
    FROM product_variants pv 
    JOIN products p ON pv.product_id = p.id 
    LEFT JOIN inventory i ON pv.id = i.variant_id 
    WHERE pv.id = ?
");
    $stmt->execute([$variant_id]);
    $variant = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$variant) {
        $response['message'] = 'Không tìm thấy biến thể sản phẩm';
        echo json_encode($response);
        exit;
    }

    if ($variant['quantity_in_stock'] < $quantity) {
        $response['message'] = 'Sản phẩm không đủ số lượng trong kho';
        echo json_encode($response);
        exit;
    }

    // Kiểm tra xem sản phẩm đã có trong giỏ hàng chưa
    $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND variant_id = ?");
    $stmt->execute([$user_id, $variant_id]);
    $cart_item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cart_item) {
        // Cập nhật số lượng
        $new_quantity = $cart_item['quantity'] + $quantity;
        if ($new_quantity > $variant['quantity_in_stock']) {
            $response['message'] = 'Số lượng vượt quá tồn kho';
            echo json_encode($response);
            exit;
        }
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $stmt->execute([$new_quantity, $cart_item['id']]);
    } else {
        // Thêm mới vào giỏ hàng
        $stmt = $conn->prepare("INSERT INTO cart (user_id, variant_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $variant_id, $quantity]);
    }

    $response['success'] = true;
    $response['message'] = 'Đã thêm vào giỏ hàng';
    echo json_encode($response);
    exit;

} catch (Exception $e) {
    error_log("Lỗi trong add_to_cart.php: " . $e->getMessage());
    $response['message'] = 'Lỗi server: ' . $e->getMessage();
    http_response_code(500);
    echo json_encode($response);
    exit;
}
?>