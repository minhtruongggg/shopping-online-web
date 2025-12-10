<?php
session_start();
include dirname(__DIR__) . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Vui lòng đăng nhập để thanh toán!';
    header('Location: log_reg.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
$phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
$address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
$payment_method = filter_input(INPUT_POST, 'payment_method', FILTER_SANITIZE_STRING);
$installment_plan_id = filter_input(INPUT_POST, 'installment_plan', FILTER_SANITIZE_NUMBER_INT);
$selected_items = isset($_POST['selected_items']) ? array_map('intval', $_POST['selected_items']) : [];

if (empty($selected_items) || empty($name) || empty($phone) || empty($address) || empty($payment_method)) {
    $_SESSION['error'] = 'Thông tin không đầy đủ hoặc không có sản phẩm được chọn!';
    header('Location: checkout.php');
    exit;
}

if ($payment_method === 'installment' && empty($installment_plan_id)) {
    $_SESSION['error'] = 'Vui lòng chọn gói trả góp!';
    header('Location: checkout.php');
    exit;
}

// Bắt đầu giao dịch
$conn->beginTransaction();

try {
    // Lấy thông tin giỏ hàng với các sản phẩm được chọn
    $placeholders = implode(',', array_fill(0, count($selected_items), '?'));
    $stmt = $conn->prepare("SELECT c.*, pv.price, pv.product_id, p.discount, p.name, pv.color, pv.ram, pv.rom, i.quantity_in_stock 
                            FROM cart c 
                            JOIN product_variants pv ON c.variant_id = pv.id 
                            JOIN products p ON pv.product_id = p.id 
                            JOIN inventory i ON c.variant_id = i.variant_id 
                            WHERE c.user_id = ? AND c.id IN ($placeholders)");
    $params = array_merge([$user_id], $selected_items);
    $stmt->execute($params);
    $cart = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($cart)) {
        throw new Exception('Giỏ hàng trống hoặc không tìm thấy sản phẩm được chọn!');
    }

    // Kiểm tra tồn kho
    foreach ($cart as $item) {
        if ($item['quantity'] > $item['quantity_in_stock']) {
            throw new Exception("Sản phẩm {$item['name']} ({$item['rom']}, {$item['color']}) không đủ hàng!");
        }
    }

    // Tính tổng giá
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'] * (1 - $item['discount'] / 100);
    }

    // Lưu đơn hàng
    $stmt = $conn->prepare("INSERT INTO orders (user_id, status, total_amount, shipping_address, payment_method) 
                            VALUES (?, 'pending', ?, ?, ?)");
    $stmt->execute([$user_id, $total, $address, $payment_method]);
    $order_id = $conn->lastInsertId();

    // Lưu chi tiết đơn hàng và cập nhật tồn kho
    foreach ($cart as $item) {
        $price = $item['price'] * (1 - $item['discount'] / 100);
        // Lưu chi tiết đơn hàng
        $stmt = $conn->prepare("INSERT INTO order_details (order_id, variant_id, quantity, price) 
                                VALUES (?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['variant_id'], $item['quantity'], $price]);

        // Cập nhật tồn kho
        $stmt = $conn->prepare("UPDATE inventory SET quantity_in_stock = quantity_in_stock - ?, last_updated = NOW() 
                                WHERE variant_id = ?");
        $stmt->execute([$item['quantity'], $item['variant_id']]);

        // Ghi log tồn kho
        $stmt = $conn->prepare("INSERT INTO inventory_logs (variant_id, change_type, quantity, note, user_id, created_at) 
                                VALUES (?, 'export', ?, ?, ?, NOW())");
        $stmt->execute([$item['variant_id'], $item['quantity'], "Xuất kho cho đơn hàng #$order_id", $user_id]);
    }

    // Xử lý trả góp
    $installment_info = null;
    if ($payment_method === 'installment') {
        // Lấy thông tin gói trả góp
        $stmt = $conn->prepare("SELECT * FROM installment_plans WHERE id = ? AND active = 1");
        $stmt->execute([$installment_plan_id]);
        $plan = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$plan) {
            throw new Exception('Gói trả góp không hợp lệ!');
        }

        // Tính toán trả góp
        $down_payment_percent = $plan['down_payment_percent'];
        $months = $plan['months'];
        $interest_rate = $plan['interest_rate'];

        $down_payment_amount = $total * $down_payment_percent / 100;
        $remaining_amount = $total - $down_payment_amount;
        $interest = $remaining_amount * $interest_rate * $months / 100;
        $monthly_payment = ($remaining_amount + $interest) / $months;

        // Lưu thông tin trả góp
        $stmt = $conn->prepare("INSERT INTO installment_orders (order_id, plan_id, down_payment_amount, monthly_payment, months, interest_rate) 
                                VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$order_id, $plan['id'], $down_payment_amount, $monthly_payment, $months, $interest_rate]);

        // Lưu thông tin gói trả góp để hiển thị
        $installment_info = [
            'plan_name' => $plan['name'],
            'down_payment_amount' => $down_payment_amount,
            'monthly_payment' => $monthly_payment,
            'months' => $months,
            'interest_rate' => $interest_rate
        ];
    }

    // Xóa các mục đã chọn khỏi giỏ hàng
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND id IN ($placeholders)");
    $stmt->execute($params);

    // Cam kết giao dịch
    $conn->commit();

} catch (Exception $e) {
    // Hoàn tác giao dịch
    $conn->rollBack();
    $_SESSION['error'] = 'Lỗi khi đặt hàng: ' . $e->getMessage();
    header('Location: checkout.php');
    exit;
}

// Lấy chi tiết đơn hàng để hiển thị
$stmt = $conn->prepare("SELECT od.*, p.name, pv.color, pv.ram, pv.rom, pv.image 
                        FROM order_details od 
                        JOIN product_variants pv ON od.variant_id = pv.id 
                        JOIN products p ON pv.product_id = p.id 
                        WHERE od.order_id = ?");
$stmt->execute([$order_id]);
$order_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Hàng Thành Công</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .container { max-width: 800px; margin: 0 auto; padding: 2rem; }
        .order-details table { width: 100%; border-collapse: collapse; }
        .order-details th, .order-details td { padding: 0.75rem; border: 1px solid #e2e8f0; }
        .order-details th { background-color: #f7fafc; font-weight: 600; }
        .order-details img { width: 50px; height: 50px; object-fit: cover; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-2xl font-bold text-green-600 mb-4 text-center">Đặt Hàng Thành Công!</h2>
        <p class="text-center text-gray-600 mb-6">Cảm ơn bạn đã mua sắm. Đơn hàng của bạn (#<?php echo htmlspecialchars($order_id); ?>) đã được ghi nhận.</p>

        <!-- Thông tin khách hàng -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Thông tin đơn hàng</h3>
            <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($name); ?></p>
            <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($phone); ?></p>
            <p><strong>Địa chỉ giao hàng:</strong> <?php echo htmlspecialchars($address); ?></p>
            <p><strong>Phương thức thanh toán:</strong> <?php echo $payment_method === 'cod' ? 'Thanh toán khi nhận hàng' : 'Trả góp'; ?></p>
        </div>

        <!-- Thông tin trả góp (nếu có) -->
        <?php if ($installment_info): ?>
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Thông tin trả góp</h3>
                <p><strong>Gói trả góp:</strong> <?php echo htmlspecialchars($installment_info['plan_name']); ?></p>
                <p><strong>Trả trước:</strong> <?php echo number_format($installment_info['down_payment_amount'], 0, ',', '.') . 'đ'; ?></p>
                <p><strong>Trả hàng tháng:</strong> <?php echo number_format($installment_info['monthly_payment'], 0, ',', '.') . 'đ'; ?> x <?php echo $installment_info['months']; ?> tháng</p>
                <p><strong>Lãi suất:</strong> <?php echo $installment_info['interest_rate']; ?>%</p>
            </div>
        <?php endif; ?>

        <!-- Chi tiết đơn hàng -->
        <div class="order-details mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Chi tiết đơn hàng</h3>
            <table>
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Biến thể</th>
                        <th>Số lượng</th>
                        <th>Giá</th>
                        <th>Tổng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_details as $detail): ?>
                        <tr>
                            <td class="flex items-center">
                                <img src="../Uploads/products/<?php echo htmlspecialchars($detail['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($detail['name']); ?>">
                                <span class="ml-2"><?php echo htmlspecialchars($detail['name']); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($detail['color'] . ', ' . $detail['ram'] . ', ' . $detail['rom']); ?></td>
                            <td><?php echo $detail['quantity']; ?></td>
                            <td><?php echo number_format($detail['price'], 0, ',', '.') . 'đ'; ?></td>
                            <td><?php echo number_format($detail['price'] * $detail['quantity'], 0, ',', '.') . 'đ'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Tổng tiền -->
        <div class="text-right mb-6">
            <p class="text-lg font-semibold">Tổng tiền: <?php echo number_format($total, 0, ',', '.') . 'đ'; ?></p>
        </div>

        <!-- Nút quay lại -->
        <div class="text-center">
            <a href="../index.php" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">Quay lại trang chủ</a>
        </div>
    </div>
</body>
</html>