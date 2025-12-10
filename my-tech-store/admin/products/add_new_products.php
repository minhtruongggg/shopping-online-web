<?php
// Kết nối cơ sở dữ liệu
include('../config/db.php');
// Lấy danh sách danh mục và thương hiệu để hiển thị trong dropdown
$categories = $conn->query("SELECT id, name FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$brands = $conn->query("SELECT id, name FROM brands")->fetchAll(PDO::FETCH_ASSOC);

// Xử lý form khi submit
$errors = [];
$success = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $category_id = (int)$_POST['category_id'];
    $brand_id = (int)$_POST['brand_id'];
    $base_price = (float)$_POST['base_price'];
    $discount = isset($_POST['discount']) ? (float)$_POST['discount'] : 0;
    $image = $_FILES['image']['name'];

    // Kiểm tra dữ liệu đầu vào
    if (empty($name)) $errors[] = "Tên sản phẩm không được để trống.";
    if ($category_id <= 0) $errors[] = "Vui lòng chọn danh mục.";
    if ($brand_id <= 0) $errors[] = "Vui lòng chọn thương hiệu.";
    if ($base_price <= 0) $errors[] = "Giá gốc phải lớn hơn 0.";
    if (!empty($image)) {
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_types)) {
            $errors[] = "Hình ảnh phải là JPG, PNG, GIF hoặc WEBP.";
        }
    }

    // Xử lý upload hình ảnh
    if (empty($errors) && !empty($image)) {
        $target_dir = "../uploads/products/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $target_file = $target_dir . basename($image);
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $errors[] = "Tải hình ảnh thất bại.";
        }
    }

    // Lưu sản phẩm vào cơ sở dữ liệu
    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("INSERT INTO products (name, description, category_id, brand_id, base_price, discount, image) 
                                    VALUES (:name, :description, :category_id, :brand_id, :base_price, :discount, :image)");
            $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':category_id' => $category_id,
                ':brand_id' => $brand_id,
                ':base_price' => $base_price,
                ':discount' => $discount,
                ':image' => $image ? $image : null
            ]);
            $product_id = $conn->lastInsertId();

            // Xử lý biến thể sản phẩm (nếu có)
            if (!empty($_POST['variants'])) {
                $stmt_variant = $conn->prepare("INSERT INTO product_variants (product_id, color, ram, rom, price, image) 
                                                VALUES (:product_id, :color, :ram, :rom, :price, :image)");
                foreach ($_POST['variants'] as $variant) {
                    $variant_image = $_FILES['variant_image']['name'][$variant['index']] ?? null;
                    if ($variant_image) {
                        $variant_target_file = $target_dir . basename($variant_image);
                        move_uploaded_file($_FILES['variant_image']['tmp_name'][$variant['index']], $variant_target_file);
                    }
                    $stmt_variant->execute([
                        ':product_id' => $product_id,
                        ':color' => $variant['color'] ?? null,
                        ':ram' => $variant['ram'] ?? null,
                        ':rom' => $variant['rom'] ?? null,
                        ':price' => isset($variant['price']) && is_numeric($variant['price']) && (float)$variant['price'] > 0 ? (float)$variant['price'] : $base_price,
                        ':image' => $variant_image ? $variant_image : null
                    ]);
                }
            }

            $success = "Thêm sản phẩm thành công!";
            header("Location: index.php?page=add_new_products&success=1");
            exit();
        } catch(PDOException $e) {
            $errors[] = "Lỗi khi thêm sản phẩm: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Sản Phẩm</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 8px;
        }

        .variant-group {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
        }

        button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <h2>Thêm Sản Phẩm Mới</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <div class="success">Thêm sản phẩm thành công!</div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Tên sản phẩm:</label>
            <input type="text" name="name" id="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="description">Mô tả:</label>
            <textarea name="description" id="description"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
        </div>
        <div class="form-group">
            <label for="category_id">Danh mục:</label>
            <select name="category_id" id="category_id">
                <option value="0">Chọn danh mục</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>" <?php echo isset($_POST['category_id']) && $_POST['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="brand_id">Thương hiệu:</label>
            <select name="brand_id" id="brand_id">
                <option value="0">Chọn thương hiệu</option>
                <?php foreach ($brands as $brand): ?>
                    <option value="<?php echo $brand['id']; ?>" <?php echo isset($_POST['brand_id']) && $_POST['brand_id'] == $brand['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($brand['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="base_price">Giá gốc (VNĐ):</label>
            <input type="number" step="1" name="base_price" id="base_price" value="<?php echo isset($_POST['base_price']) ? htmlspecialchars($_POST['base_price']) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="discount">Giảm giá (%):</label>
            <input type="number" step="1" name="discount" id="discount" value="<?php echo isset($_POST['discount']) ? htmlspecialchars($_POST['discount']) : '0'; ?>">
        </div>
        <div class="form-group">
            <label for="image">Hình ảnh sản phẩm:</label>
            <input type="file" name="image" id="image" accept="image/*">
        </div>

        <h3>Biến thể sản phẩm (tùy chọn)</h3>
        <div id="variants">
            <!-- JavaScript sẽ thêm động các biến thể -->
        </div>
        <button type="button" onclick="addVariant()">Thêm biến thể</button>

        <div class="form-group">
            <button type="submit">Lưu sản phẩm</button>
        </div>
    </form>

    <script>
        let variantIndex = 0;
        function addVariant() {
            const variantDiv = document.createElement('div');
            variantDiv.className = 'variant-group';
            variantDiv.innerHTML = `
                <h4>Biến thể ${variantIndex + 1}</h4>
                <div class="form-group">
                    <label>Màu sắc:</label>
                    <input type="text" name="variants[${variantIndex}][color]">
                </div>
                <div class="form-group">
                    <label>RAM:</label>
                    <input type="text" name="variants[${variantIndex}][ram]">
                </div>
                <div class="form-group">
                    <label>Bộ nhớ trong:</label>
                    <input type="text" name="variants[${variantIndex}][rom]">
                </div>
                <div class="form-group">
                    <label>Giá (VNĐ):</label>
                    <input type="number" step="1" name="variants[${variantIndex}][price]">
                </div>
                <div class="form-group">
                    <label>Hình ảnh biến thể:</label>
                    <input type="file" name="variant_image[${variantIndex}]" accept="image/*">
                    <input type="hidden" name="variants[${variantIndex}][index]" value="${variantIndex}">
                </div>
                <button type="button" onclick="this.parentElement.remove()">Xóa biến thể</button>
            `;
            document.getElementById('variants').appendChild(variantDiv);
            variantIndex++;
        }
    </script>
</body>
</html>