<?php
session_start();
include dirname(__DIR__) . '/config/db.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #e53e3e;
            box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.1);
        }
        .payment-options {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        .payment-option {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-bottom: 0.5rem;
        }
        .payment-option:hover {
            background-color: #f7fafc;
        }
        .payment-option input[type="radio"] {
            width: 1.25rem;
            height: 1.25rem;
            accent-color: #e53e3e;
            cursor: pointer;
        }
        .payment-option span {
            font-size: 1rem;
            color: #2d3748;
            flex-grow: 1;
        }
        .payment-option input[type="radio"]:checked + span {
            font-weight: 600;
            color: #e53e3e;
        }
        .payment-option input[type="radio"]:checked + span::before {
            content: '\2713';
            display: inline-block;
            width: 1.25rem;
            height: 1.25rem;
            line-height: 1.25rem;
            text-align: center;
            background-color: #e53e3e;
            color: #ffffff;
            border-radius: 50%;
            margin-right: 0.5rem;
            font-size: 0.9rem;
        }
        .order-summary {
            background-color: #f7fafc;
            padding: 1.5rem;
            border-radius: 8px;
            max-height: 500px;
            overflow-y: auto;
            position: relative;
        }
        .order-items {
            padding-bottom: 4rem;
        }
        .order-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .order-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
        }
        .order-total {
            position: sticky;
            bottom: 0;
            background-color: #f7fafc;
            padding: 1rem;
            border-top: 1px solid #e2e8f0;
            text-align: right;
        }
        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<?php
if (!isset($_SESSION['user_id'])) {
    echo "<div class='text-center text-red-500 p-4'>Vui lòng <a href='log_reg.php' class='text-blue-600'>đăng nhập</a> để thanh toán!</div>";
    exit;
}

$user_id = $_SESSION['user_id'];
$selected_items = isset($_POST['selected_items']) ? $_POST['selected_items'] : [];

if (empty($selected_items)) {
    echo "<div class='text-center text-red-500 p-4'>Vui lòng chọn ít nhất một sản phẩm để thanh toán!</div>";
    exit;
}

$placeholders = implode(',', array_fill(0, count($selected_items), '?'));
$stmt = $conn->prepare("SELECT c.*, pv.price, pv.image, pv.rom, pv.color, p.name, p.discount 
                        FROM cart c 
                        JOIN product_variants pv ON c.variant_id = pv.id 
                        JOIN products p ON pv.product_id = p.id 
                        WHERE c.user_id = ? AND c.id IN ($placeholders)");
$params = array_merge([$user_id], $selected_items);
$stmt->execute($params);
$cart = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = 0;

if (empty($cart)) {
    echo "<div class='text-center text-red-500 p-4'>Giỏ hàng trống hoặc không tìm thấy sản phẩm được chọn!</div>";
    exit;
}

$stmt = $conn->prepare("SELECT name, phone, address FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$installmentStmt = $conn->query("SELECT * FROM installment_plans WHERE active = 1");
$installmentPlans = $installmentStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="checkout-container">
    <div class="checkout-form">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Thông Tin Thanh Toán</h2>
        <form action="pages/process_order.php" method="POST">
            <?php foreach ($selected_items as $item_id): ?>
                <input type="hidden" name="selected_items[]" value="<?php echo htmlspecialchars($item_id); ?>">
            <?php endforeach; ?>
            <div class="form-group">
                <label for="name">Họ và Tên</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Số Điện Thoại</label>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
            </div>
            <div class="form-group">
                <label for="address">Địa Chỉ Giao Hàng</label>
                <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($user['address']); ?>" required>
            </div>

            <div class="form-group">
                <label class="block font-bold mb-2 text-gray-800">Chọn hình thức thanh toán</label>
                <div class="payment-options">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="cod" checked>
                        <span>Thanh toán khi nhận hàng</span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="installment">
                        <span>Trả góp</span>
                    </label>
                </div>
            </div>

            <div class="form-group hidden" id="installment-options">
                <label for="installment_plan" class="block font-bold mb-2 text-gray-800">Chọn gói trả góp</label>
                <select id="installment_plan" name="installment_plan" class="w-full">
                    <?php foreach ($installmentPlans as $plan): ?>
                        <option value="<?= $plan['id'] ?>" 
                                data-down-payment="<?= $plan['down_payment_percent'] ?>" 
                                data-months="<?= $plan['months'] ?>" 
                                data-interest-rate="<?= $plan['interest_rate'] ?>" 
                                data-plan-name="<?= htmlspecialchars($plan['name']) ?>">
                            <?= htmlspecialchars($plan['name']) ?> - Trả trước <?= $plan['down_payment_percent'] ?>%, <?= $plan['months'] ?> tháng, lãi <?= $plan['interest_rate'] ?>%
                        </option>
                    <?php endforeach; ?>
                </select>
                <div id="installment-details" class="mt-4 text-gray-700 bg-gray-50 p-4 rounded-lg"></div>
            </div>

            <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-colors w-full font-semibold">Xác Nhận Đơn Hàng</button>
        </form>
    </div>
    <div class="order-summary">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Tóm Tắt Đơn Hàng</h3>
        <div class="order-items">
            <?php foreach ($cart as $item): ?>
                <?php 
                $subtotal = $item['price'] * $item['quantity'] * (1 - $item['discount'] / 100); 
                $total += $subtotal; 
                ?>
                <div class="order-item">
                    <img src="Uploads/products/<?php echo htmlspecialchars($item['image'] ?? $item['name']); ?>" 
                         alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <div>
                        <h4 class="font-semibold"><?php echo htmlspecialchars($item['name']); ?></h4>
                        <p class="text-gray-600">Dung lượng: <?php echo htmlspecialchars($item['rom']); ?></p>
                        <p class="text-gray-600">Màu sắc: <?php echo htmlspecialchars($item['color']); ?></p>
                        <p class="text-gray-600">Số lượng: <?php echo $item['quantity']; ?></p>
                        <p class="text-red-600 font-bold"><?php echo number_format($subtotal, 0, ',', '.') . 'đ'; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="order-total">
            <p class="text-xl font-bold">Tổng cộng: <?php echo number_format($total, 0, ',', '.') . 'đ'; ?></p>
        </div>
    </div>
</div>

<script>
    // Hàm định dạng số tiền
    const formatCurrency = (amount) => {
        return amount.toLocaleString('vi-VN', { style: 'currency', currency: 'VND' }).replace('₫', 'đ');
    };

    // Hàm cập nhật chi tiết trả góp
    const updateInstallmentDetails = () => {
        const select = document.getElementById('installment_plan');
        const selectedOption = select.options[select.selectedIndex];
        const downPaymentPercent = parseFloat(selectedOption.dataset.downPayment);
        const months = parseInt(selectedOption.dataset.months);
        const interestRate = parseFloat(selectedOption.dataset.interestRate);
        const planName = selectedOption.dataset.planName;
        const total = <?php echo $total; ?>; // Tổng tiền từ PHP

        const downPayment = total * downPaymentPercent / 100;
        const remainingAmount = total - downPayment;
        const interest = remainingAmount * interestRate * months / 100;
        const monthlyPayment = (remainingAmount + interest) / months;

        document.getElementById('installment-details').innerHTML = `
            <p><strong>Gói trả góp:</strong> ${planName}</p>
            <p><strong>Trả trước:</strong> ${formatCurrency(downPayment)}</p>
            <p><strong>Trả hàng tháng:</strong> ${formatCurrency(monthlyPayment)} x ${months} tháng</p>
            <p><strong>Lãi suất:</strong> ${interestRate}%</p>
        `;
    };

    // Sự kiện thay đổi phương thức thanh toán
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', () => {
            const showInstallment = document.querySelector('input[name="payment_method"]:checked').value === 'installment';
            document.getElementById('installment-options').classList.toggle('hidden', !showInstallment);
            if (showInstallment) {
                updateInstallmentDetails();
            } else {
                document.getElementById('installment-details').innerHTML = '';
            }
        });
    });

    // Sự kiện thay đổi gói trả góp
    document.getElementById('installment_plan').addEventListener('change', updateInstallmentDetails);

    // Gọi hàm khi tải trang nếu trả góp được chọn
    document.addEventListener('DOMContentLoaded', () => {
        if (document.querySelector('input[name="payment_method"]:checked').value === 'installment') {
            document.getElementById('installment-options').classList.remove('hidden');
            updateInstallmentDetails();
        }
    });
</script>

</body>
</html>