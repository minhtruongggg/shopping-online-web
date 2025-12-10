<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .cart-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        .cart-header {
            position: sticky;
            top: 0;
            background-color: #fff;
            z-index: 10;
            padding: 0.5rem 0;
        }
        .cart-items-container {
            max-height: calc(100vh - 250px);
            overflow-y: auto;
            margin-bottom: 2rem;
        }
        .cart-item {
            display: flex;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }
        .cart-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
        }
        .cart-total {
            text-align: right;
            position: sticky;
            bottom: 60px;
            background-color: #fff;
            padding: 0.5rem 0;
            z-index: 10;
        }
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            position: sticky;
            bottom: 0;
            background-color: #fff;
            padding: 0.5rem 0;
            z-index: 10;
        }
    </style>
</head>
<body>
    <?php
    session_start();
    include dirname(__DIR__) . '/config/db.php';

    if (!isset($_SESSION['user_id'])) {
        echo "<div class='text-center text-red-500 p-4'>Vui lòng <a href='log_reg.php' class='text-blue-600'>đăng nhập</a> để xem giỏ hàng!</div>";
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT c.*, pv.price, pv.image, pv.rom, pv.color, p.name, p.discount 
                            FROM cart c 
                            JOIN product_variants pv ON c.variant_id = pv.id 
                            JOIN products p ON pv.product_id = p.id 
                            JOIN inventory i ON c.variant_id = i.variant_id 
                            WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    $cart = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total = 0;
    ?>

    <div class="cart-container">
        <div class="cart-header">
            <h2 class="text-2xl font-bold text-gray-800">Giỏ Hàng</h2>
            <?php if (!empty($cart)): ?>
                <div class="flex items-center mt-2">
                    <input type="checkbox" id="select-all" class="mr-2" checked>
                    <label for="select-all" class="text-gray-600">Chọn tất cả</label>
                </div>
            <?php endif; ?>
        </div>
        <form id="cart-form" action="index.php?page=checkout" method="POST">
            <div class="cart-items-container">
                <?php if (empty($cart)): ?>
                    <p class="text-gray-600 mt-4">Giỏ hàng của bạn đang trống.</p>
                <?php else: ?>
                    <?php foreach ($cart as $index => $item): ?>
                        <?php 
                        $subtotal = $item['price'] * $item['quantity'] * (1 - $item['discount'] / 100); 
                        $total += $subtotal; 
                        ?>
                        <div class="cart-item" data-id="<?php echo $item['id']; ?>">
                            <input type="checkbox" name="selected_items[]" value="<?php echo $item['id']; ?>" class="mr-2" checked data-subtotal="<?php echo $subtotal; ?>">
                            <img src="Uploads/products/<?php echo htmlspecialchars($item['image'] ?? $item['name']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold"><?php echo htmlspecialchars($item['name']); ?></h3>
                                <p class="text-gray-600">Dung lượng: <?php echo htmlspecialchars($item['rom']); ?></p>
                                <p class="text-gray-600">Màu sắc: <?php echo htmlspecialchars($item['color']); ?></p>
                                <p class="text-red-600 font-bold"><span class="subtotal" data-id="<?php echo $item['id']; ?>"><?php echo number_format($subtotal, 0, ',', '.') . 'đ'; ?></span></p>
                                <div class="flex items-center gap-2 mt-2">
                                    <button type="button" class="update-quantity bg-gray-200 px-2" data-id="<?php echo $item['id']; ?>" data-action="decrease">-</button>
                                    <input type="number" class="quantity w-16 text-center" value="<?php echo $item['quantity']; ?>" data-id="<?php echo $item['id']; ?>" min="1">
                                    <button type="button" class="update-quantity bg-gray-200 px-2" data-id="<?php echo $item['id']; ?>" data-action="increase">+</button>
                                    <button type="button" class="remove-item text-red-600" data-id="<?php echo $item['id']; ?>">Xóa</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php if (!empty($cart)): ?>
                <div class="cart-total">
                    <p class="text-xl font-bold">Tổng cộng: <span id="total-price"><?php echo number_format($total, 0, ',', '.') . 'đ'; ?></span></p>
                </div>
                <div class="action-buttons">
                    <a href="index.php" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Tiếp tục mua sắm</a>
                    <button type="submit" form="cart-form" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Thanh toán</button>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <script>
        // Hàm cập nhật tổng tiền
        function updateTotal() {
            const totalPriceElement = document.getElementById('total-price');
            if (!totalPriceElement) return; // Thoát nếu không có total-price (giỏ hàng rỗng)

            let total = 0;
            document.querySelectorAll('input[name="selected_items[]"]:checked').forEach(checkbox => {
                const subtotal = parseFloat(checkbox.dataset.subtotal) || 0;
                total += subtotal;
            });
            totalPriceElement.textContent = total.toLocaleString('vi-VN') + 'đ';
        }

        // Cập nhật số lượng
        const updateButtons = document.querySelectorAll('.update-quantity');
        updateButtons.forEach(button => {
            button.addEventListener('click', async () => {
                const id = button.dataset.id;
                const action = button.dataset.action;
                const quantityInput = document.querySelector(`.quantity[data-id="${id}"]`);
                if (!quantityInput) return;

                let quantity = parseInt(quantityInput.value) || 1;
                if (action === 'increase') quantity++;
                else if (action === 'decrease' && quantity > 1) quantity--;

                try {
                    const response = await fetch('pages/update_cart.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `id=${id}&quantity=${quantity}`
                    });
                    const data = await response.json();

                    if (data.success) {
                        quantityInput.value = quantity;
                        const subtotal = data.subtotal;
                        document.querySelector(`.subtotal[data-id="${id}"]`).textContent = Number(subtotal).toLocaleString('vi-VN') + 'đ';
                        document.querySelector(`input[name="selected_items[]"][value="${id}"]`).dataset.subtotal = subtotal;
                        updateTotal();
                    } else {
                        alert(data.message || 'Có lỗi xảy ra, vui lòng thử lại');
                        quantityInput.value = data.current_quantity || quantity;
                    }
                } catch (error) {
                    console.error('Lỗi AJAX:', error);
                    alert('Có lỗi xảy ra, vui lòng thử lại');
                }
            });
        });

        // Cập nhật số lượng trực tiếp
        const quantityInputs = document.querySelectorAll('.quantity');
        quantityInputs.forEach(input => {
            input.addEventListener('change', async () => {
                const id = input.dataset.id;
                let quantity = parseInt(input.value) || 1;
                if (quantity < 1) {
                    quantity = 1;
                    input.value = 1;
                }

                try {
                    const response = await fetch('pages/update_cart.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `id=${id}&quantity=${quantity}`
                    });
                    const data = await response.json();

                    if (data.success) {
                        input.value = quantity;
                        const subtotal = data.subtotal;
                        document.querySelector(`.subtotal[data-id="${id}"]`).textContent = Number(subtotal).toLocaleString('vi-VN') + 'đ';
                        document.querySelector(`input[name="selected_items[]"][value="${id}"]`).dataset.subtotal = subtotal;
                        updateTotal();
                    } else {
                        alert(data.message || 'Có lỗi xảy ra, vui lòng thử lại');
                        input.value = data.current_quantity || 1;
                    }
                } catch (error) {
                    console.error('Lỗi AJAX:', error);
                    alert('Có lỗi xảy ra, vui lòng thử lại');
                    input.value = data.current_quantity || 1;
                }
            });
        });

        // Xóa sản phẩm
        const removeButtons = document.querySelectorAll('.remove-item');
        removeButtons.forEach(button => {
            button.addEventListener('click', async () => {
                const id = button.dataset.id;
                const cartItem = button.closest('.cart-item');

                if (!confirm('Bạn có chắc muốn xóa sản phẩm này?')) return;

                try {
                    const response = await fetch('pages/update_cart.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `id=${id}&action=remove`
                    });
                    const data = await response.json();

                    if (data.success) {
                        cartItem.remove();
                        updateTotal();
                        if (!document.querySelectorAll('.cart-item').length) {
                            document.querySelector('.cart-items-container').innerHTML = '<p class="text-gray-600 mt-4">Giỏ hàng của bạn đang trống.</p>';
                            const cartTotal = document.querySelector('.cart-total');
                            const actionButtons = document.querySelector('.action-buttons');
                            if (cartTotal) cartTotal.style.display = 'none';
                            if (actionButtons) actionButtons.style.display = 'none';
                        }
                    } else {
                        alert(data.message || 'Có lỗi xảy ra, vui lòng thử lại');
                    }
                } catch (error) {
                    console.error('Lỗi AJAX:', error);
                    alert('Có lỗi xảy ra, vui lòng thử lại');
                }
            });
        });

        // Xử lý chọn tất cả checkbox
        const selectAll = document.getElementById('select-all');
        if (selectAll) {
            selectAll.addEventListener('change', function () {
                const checkboxes = document.querySelectorAll('input[name="selected_items[]"]');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateTotal();
            });
        }

        // Cập nhật tổng tiền khi thay đổi checkbox
        document.querySelectorAll('input[name="selected_items[]"]').forEach(checkbox => {
            checkbox.addEventListener('change', updateTotal);
        });
    </script>
</body>
</html>