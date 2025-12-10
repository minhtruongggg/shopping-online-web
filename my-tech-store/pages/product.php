<div class="productscontainer">
    <?php
        include dirname(__DIR__) . '/config/db.php'; // Đảm bảo đường dẫn đúng
        $category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
        $stm = $conn->prepare("SELECT * FROM products WHERE category_id = ? ORDER BY id");
        $stm->execute([$category_id]);
        $pd = $stm->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <section class="productscontainer__listhot">
        <?php foreach ($pd as $product_dm): ?>
            <div class="product-card" onclick="goToProductDetail(<?php echo $product_dm['id']; ?>)">
                <?php if ($product_dm['discount'] > 0): ?>
                    <div class="label-discount">Giảm <?php echo (int)$product_dm['discount']; ?>%</div>
                <?php endif; ?>
                <img src="Uploads/products/<?php echo htmlspecialchars($product_dm['image']); ?>" alt="<?php echo htmlspecialchars($product_dm['name']); ?>">
                <h3 class="product-name"><?php echo htmlspecialchars($product_dm['name']); ?></h3>
                <p class="price">
                    <span class="new-price">
                        <?php
                        $price = $product_dm['base_price'] * (1 - $product_dm['discount']/100);
                        echo number_format($price, 0, ',', '.') . 'đ';
                        ?>
                    </span>
                    <?php if ($product_dm['discount'] > 0): ?>
                        <span class="old-price"><?php echo number_format($product_dm['base_price'], 0, ',', '.'); ?>đ</span>
                    <?php endif; ?>
                </p>
                <div class="installment">Trả góp 0%</div>
                <div class="desc">Không phí chuyển đổi khi trả góp 0% qua thẻ tín dụng</div>
                <div class="rating">
                    ⭐⭐⭐⭐⭐
                    <span class="wishlist">🤍</span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</div>
<div class="productscontainer">
    <?php
        $sql = "SELECT * FROM products WHERE category_id='1' ORDER BY id DESC LIMIT 12";
        $stmt = $conn->query($sql);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <h3 class="productscontainer__namelist"> Điện thoại</h3>
    <section class="productscontainer__listhot">
        <?php foreach ($products as $product): ?>
            <div class="product-card" onclick="goToProductDetail(<?php echo $product['id']; ?>)">
                <?php if ($product['discount'] > 0): ?>
                    <div class="label-discount">Giảm <?php echo (int)$product['discount']; ?>%</div>
                <?php endif; ?>
                <img src="Uploads/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                <p class="price">
                    <span class="new-price">
                        <?php
                        $price = $product['base_price'] * (1 - $product['discount']/100);
                        echo number_format($price, 0, ',', '.') . 'đ';
                        ?>
                    </span>
                    <?php if ($product['discount'] > 0): ?>
                        <span class="old-price"><?php echo number_format($product['base_price'], 0, ',', '.'); ?>đ</span>
                    <?php endif; ?>
                </p>
                <div class="installment">Trả góp 0%</div>
                <div class="desc">Không phí chuyển đổi khi trả góp 0% qua thẻ tín dụng</div>
                <div class="rating">
                    ⭐⭐⭐⭐⭐
                    <span class="wishlist">🤍</span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</div>
<div class="productscontainer">
    <?php
        $sqll = "SELECT * FROM products WHERE category_id='2' ORDER BY id DESC LIMIT 12";
        $stmtt = $conn->query($sqll);
        $productss = $stmtt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <h3 class="productscontainer__namelist"> Laptop</h3>
    <section class="productscontainer__listhot">
        <?php foreach ($productss as $product_lt): ?>
            <div class="product-card" onclick="goToProductDetail(<?php echo $product_lt['id']; ?>)">
                <?php if ($product_lt['discount'] > 0): ?>
                    <div class="label-discount">Giảm <?php echo (int)$product_lt['discount']; ?>%</div>
                <?php endif; ?>
                <img src="Uploads/products/<?php echo htmlspecialchars($product_lt['image']); ?>" alt="<?php echo htmlspecialchars($product_lt['name']); ?>">
                <h3 class="product-name"><?php echo htmlspecialchars($product_lt['name']); ?></h3>
                <p class="price">
                    <span class="new-price">
                        <?php
                        $price = $product_lt['base_price'] * (1 - $product_lt['discount']/100);
                        echo number_format($price, 0, ',', '.') . 'đ';
                        ?>
                    </span>
                    <?php if ($product_lt['discount'] > 0): ?>
                        <span class="old-price"><?php echo number_format($product_lt['base_price'], 0, ',', '.'); ?>đ</span>
                    <?php endif; ?>
                </p>
                <div class="installment">Trả góp 0%</div>
                <div class="desc">Không phí chuyển đổi khi trả góp 0% qua thẻ tín dụng</div>
                <div class="rating">
                    ⭐⭐⭐⭐⭐
                    <span class="wishlist">🤍</span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</div>
<div class="productscontainer">
    <?php
        $sqlll = "SELECT * FROM products WHERE category_id='3' ORDER BY id DESC LIMIT 12";
        $stmttt = $conn->query($sqlll);
        $productsss = $stmttt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <h3 class="productscontainer__namelist"> Phụ Kiện</h3>
    <section class="productscontainer__listhot">
        <?php foreach ($productsss as $product_pk): ?>
            <div class="product-card" onclick="goToProductDetail(<?php echo $product_pk['id']; ?>)">
                <?php if ($product_pk['discount'] > 0): ?>
                    <div class="label-discount">Giảm <?php echo (int)$product_pk['discount']; ?>%</div>
                <?php endif; ?>
                <img src="Uploads/products/<?php echo htmlspecialchars($product_pk['image']); ?>" alt="<?php echo htmlspecialchars($product_pk['name']); ?>">
                <h3 class="product-name"><?php echo htmlspecialchars($product_pk['name']); ?></h3>
                <p class="price">
                    <span class="new-price">
                        <?php
                        $price = $product_pk['base_price'] * (1 - $product_pk['discount']/100);
                        echo number_format($price, 0, ',', '.') . 'đ';
                        ?>
                    </span>
                    <?php if ($product_pk['discount'] > 0): ?>
                        <span class="old-price"><?php echo number_format($product_pk['base_price'], 0, ',', '.'); ?>đ</span>
                    <?php endif; ?>
                </p>
                <div class="installment">Trả góp 0%</div>
                <div class="desc">Không phí chuyển đổi khi trả góp 0% qua thẻ tín dụng</div>
                <div class="rating">
                    ⭐⭐⭐⭐⭐
                    <span class="wishlist">🤍</span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</div>
<script>
    function goToProductDetail(productId) {
        window.location.href = 'index.php?page=product_detail&id=' + productId;
    }
</script>