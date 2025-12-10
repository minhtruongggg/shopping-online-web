<?php
session_start();
include dirname(__DIR__) . '/config/db.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo "<div class='text-center text-red-500 p-4'>Vui lòng <a href='log_reg.php' class='text-blue-600'>đăng nhập</a> để thêm sản phẩm vào giỏ hàng!</div>";
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Lấy thông tin sản phẩm chính
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<div class='text-center text-red-500 p-4'>Không tìm thấy sản phẩm!</div>";
    exit;
}

// Lấy các biến thể của sản phẩm
$variantStmt = $conn->prepare("SELECT * FROM product_variants WHERE product_id = ?");
$variantStmt->execute([$id]);
$variants = $variantStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi Tiết Sản Phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* CSS giữ nguyên từ mã gốc */
        body {
            font-family: 'Inter', sans-serif;
        }
        .product-detail-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        .product-detail-image img {
            width: 100%;
            height: auto;
            object-fit: contain;
        }
        .thumbnail-gallery {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            justify-content: center;
        }
        .thumbnail-gallery img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border: 2px solid transparent;
            border-radius: 4px;
            cursor: pointer;
        }
        .thumbnail-gallery img:hover {
            border-color: #e53e3e;
        }
        .product-detail-info {
            padding: 1.5rem;
        }
        .storage-option, .color-option {
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 0.5rem;
            cursor: pointer;
            text-align: center;
            position: relative;
        }
        .storage-option:hover, .color-option:hover {
            border-color: #e53e3e;
        }
        .color-option img {
            width: 30px;
            height: 30px;
            margin-right: 0.5rem;
        }
        .price-box {
            background-color: #f7fafc;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
        }
        .new-price {
            color: #e53e3e;
            font-size: 1.5rem;
            font-weight: bold;
        }
        .old-price {
            color: #a0aec0;
            text-decoration: line-through;
            font-size: 1.2rem;
            margin-left: 0.5rem;
        }
        .installment {
            background-color: #e53e3e;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            margin-top: 1rem;
            font-weight: bold;
        }
        .installment-details {
            color: #4a5568;
            margin-top: 0.5rem;
            font-size: 0.9rem;
        }
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        .action-buttons button {
            flex: 1;
            padding: 0.75rem;
            border-radius: 4px;
            font-weight: bold;
        }
        .selected {
            border-color: #e53e3e;
        }
        @media (min-width: 768px) {
            .product-detail-container {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="product-detail-container">
        <div class="product-detail-image">
            <img id="main-image" src="Uploads/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            <div class="thumbnail-gallery">
                <?php if ($variants): ?>
                    <?php foreach ($variants as $variant): ?>
                        <img src="Uploads/products/<?php echo htmlspecialchars($variant['image'] ?? $product['image']); ?>" 
                             alt="Thumbnail <?php echo htmlspecialchars($variant['color']); ?>" 
                             data-variant-id="<?php echo $variant['id']; ?>">
                    <?php endforeach; ?>
                <?php else: ?>
                    <img src="Uploads/products/<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="Thumbnail Default" 
                         data-variant-id="0">
                <?php endif; ?>
            </div>
            <div class="mt-2 text-sm text-gray-600">Thông tin sản phẩm | Hỗ trợ</div>
        </div>
        <div class="product-detail-info">
            <h2 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($product['name']); ?></h2>

            <!-- Storage Options (dựa trên ROM) -->
            <div class="mt-4">
                <h3 class="text-sm font-semibold text-gray-700">Chọn dung lượng</h3>
                <div class="flex gap-2 mt-2">
                    <?php if ($variants): ?>
                        <?php
                        $unique_roms = array_unique(array_column($variants, 'rom'));
                        foreach ($unique_roms as $rom): ?>
                            <?php
                            $variant = array_filter($variants, fn($v) => $v['rom'] === $rom);
                            $variant = array_values($variant)[0];
                            $price = $variant['price'] * (1 - $product['discount'] / 100);
                            ?>
                            <div class="storage-option" data-rom="<?php echo htmlspecialchars($rom); ?>" 
                                 data-price="<?php echo $price; ?>" 
                                 data-variant-id="<?php echo $variant['id']; ?>">
                                <?php echo htmlspecialchars($rom); ?>
                                <div class="text-sm text-gray-600">
                                    <?php echo number_format($price, 0, ',', '.') . 'đ'; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="storage-option" data-rom="default" 
                             data-price="<?php echo $product['base_price'] * (1 - $product['discount'] / 100); ?>" 
                             data-variant-id="0">
                            Mặc định
                            <div class="text-sm text-gray-600">
                                <?php echo number_format($product['base_price'] * (1 - $product['discount'] / 100), 0, ',', '.') . 'đ'; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Color Options -->
            <div class="mt-4">
                <h3 class="text-sm font-semibold text-gray-700">Chọn màu để xem giá kho</h3>
                <div class="flex gap-2 mt-2">
                    <?php if ($variants): ?>
                        <?php
                        $unique_colors = array_unique(array_column($variants, 'color'));
                        foreach ($unique_colors as $color): ?>
                            <?php
                            $variant = array_filter($variants, fn($v) => $v['color'] === $color);
                            $variant = array_values($variant)[0];
                            ?>
                            <div class="color-option flex items-center" data-color="<?php echo htmlspecialchars($color); ?>" 
                                 data-variant-id="<?php echo $variant['id']; ?>">
                                <img src="Uploads/products/<?php echo htmlspecialchars($variant['image'] ?? $product['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($color); ?>">
                                <span><?php echo htmlspecialchars($color); ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="color-option flex items-center" data-color="default" 
                             data-variant-id="0">
                            <img src="Uploads/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                 alt="Default">
                            <span>Mặc định</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Price -->
            <div class="price-box">
                <p class="new-price" id="display-price">
                    <?php
                    $price = $product['base_price'] * (1 - $product['discount'] / 100);
                    echo number_format($price, 0, ',', '.') . 'đ';
                    ?>
                </p>
                <?php if ($product['discount'] > 0): ?>
                    <p class="old-price"><?php echo number_format($product['base_price'], 0, ',', '.') . 'đ'; ?></p>
                <?php endif; ?>
            </div>

            <!-- Installment Info -->
            <div class="installment">CHỌN TRẢ GÓP 0% - TRẢ TRƯỚC 0 ĐỒNG</div>
            <div class="installment-details">Khuyến mãi: Hoặc 0 đồng lãi suất, trả trước 0 đồng qua 12 tháng, trả trước 0% qua CTT</div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <button id="buy-now-btn" class="bg-red-600 text-white hover:bg-red-700">MUA NGAY</button>
                <button id="add-to-cart-btn" class="bg-blue-600 text-white hover:bg-blue-700" 
                        data-product-id="<?php echo $product['id']; ?>">THÊM VÀO GIỎ HÀNG</button>
            </div>
        </div>
    </div>

    <script>
        let selectedVariantId = null;
        let selectedRom = null;
        let selectedColor = null;

        // Chọn biến thể mặc định khi trang tải
        document.addEventListener('DOMContentLoaded', () => {
            const firstStorageOption = document.querySelector('.storage-option');
            const firstColorOption = document.querySelector('.color-option');

            if (firstStorageOption) {
                firstStorageOption.classList.add('selected');
                selectedRom = firstStorageOption.dataset.rom;
                selectedVariantId = firstStorageOption.dataset.variantId;
            }

            if (firstColorOption) {
                firstColorOption.classList.add('selected');
                selectedColor = firstColorOption.dataset.color;
                if (!selectedVariantId) {
                    selectedVariantId = firstColorOption.dataset.variantId;
                }
            }

            updatePrice();
            updateVariant();

            // Xử lý chọn dung lượng
            document.querySelectorAll('.storage-option').forEach(option => {
                option.addEventListener('click', () => {
                    document.querySelectorAll('.storage-option').forEach(opt => opt.classList.remove('selected'));
                    option.classList.add('selected');
                    selectedRom = option.dataset.rom;
                    selectedVariantId = option.dataset.variantId;
                    updatePrice();
                    updateVariant();
                });
            });

            // Xử lý chọn màu sắc
            document.querySelectorAll('.color-option').forEach(option => {
                option.addEventListener('click', () => {
                    document.querySelectorAll('.color-option').forEach(opt => opt.classList.remove('selected'));
                    option.classList.add('selected');
                    selectedColor = option.dataset.color;
                    selectedVariantId = option.dataset.variantId;
                    updateVariant();
                });
            });

            // Xử lý chọn ảnh thumbnail
            document.querySelectorAll('.thumbnail-gallery img').forEach(img => {
                img.addEventListener('click', () => {
                    document.getElementById('main-image').src = img.src;
                    selectedVariantId = img.dataset.variantId;
                    updateVariant();
                });
            });

            // Xử lý thêm vào giỏ hàng
            const addToCartBtn = document.getElementById('add-to-cart-btn');
            if (addToCartBtn) {
                addToCartBtn.addEventListener('click', () => {
                    if (!selectedVariantId || !selectedRom || !selectedColor) {
                        alert('Vui lòng chọn dung lượng và màu sắc!');
                        return;
                    }
                    fetch('/php/my-tech-store/pages/add_to_cart.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `variant_id=${selectedVariantId}&quantity=1`
                    })
                    .then(res => res.json())
                    .then(data => {
                        alert(data.message);
                        if (data.success) {
                            // Cập nhật số lượng giỏ hàng nếu có giao diện
                        }
                    })
                    .catch(err => {
                        console.error('Lỗi khi thêm vào giỏ hàng:', err);
                        alert('Có lỗi xảy ra, vui lòng thử lại!');
                    });
                });
            }

            // Xử lý mua ngay
            const buyNowBtn = document.getElementById('buy-now-btn');
            if (buyNowBtn) {
                buyNowBtn.addEventListener('click', () => {
                    if (!selectedVariantId || !selectedRom || !selectedColor) {
                        alert('Vui lòng chọn dung lượng và màu sắc!');
                        return;
                    }
                    fetch('/php/my-tech-store/pages/add_to_cart.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `variant_id=${selectedVariantId}&quantity=1`
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            window.location.href = '/php/my-tech-store/index.php?page=cart';
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(err => {
                        console.error('Lỗi khi mua ngay:', err);
                        alert('Có lỗi xảy ra, vui lòng thử lại!');
                    });
                });
            }
        });

        // Cập nhật giá hiển thị
        function updatePrice() {
            const selectedOption = document.querySelector('.storage-option.selected');
            if (selectedOption) {
                const price = selectedOption.dataset.price;
                document.getElementById('display-price').textContent = Number(price).toLocaleString('vi-VN') + 'đ';
            }
        }

        // Cập nhật biến thể
        function updateVariant() {
            if (selectedRom && selectedColor) {
                const variant = <?php echo json_encode($variants); ?>.find(v => 
                    v.rom === selectedRom && v.color === selectedColor
                );
                if (variant) {
                    selectedVariantId = variant.id;
                    document.getElementById('main-image').src = 'Uploads/products/' + (variant.image || '<?php echo htmlspecialchars($product['image']); ?>');
                    document.getElementById('display-price').textContent = 
                        (variant.price * (1 - <?php echo $product['discount'] / 100; ?>)).toLocaleString('vi-VN') + 'đ';
                } else {
                    // Nếu không tìm thấy biến thể, giữ nguyên giá và hình ảnh mặc định
                    selectedVariantId = null;
                    document.getElementById('main-image').src = 'Uploads/products/<?php echo htmlspecialchars($product['image']); ?>';
                    document.getElementById('display-price').textContent = 
                        (<?php echo $product['base_price']; ?> * (1 - <?php echo $product['discount'] / 100; ?>)).toLocaleString('vi-VN') + 'đ';
                }
            }
        }
    </script>
</body>
</html>