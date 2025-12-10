<?php
// Kết nối CSDL bằng PDO
include('../config/db.php');

// Kiểm tra quyền admin
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Tạo CSRF token nếu chưa có
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Thiết lập phân trang
$limit = 10;
$page = isset($_GET['p']) && is_numeric($_GET['p']) && $_GET['p'] > 0 ? (int)$_GET['p'] : 1;
$offset = ($page - 1) * $limit;
if ($offset < 0) {
    $offset = 0; // Đảm bảo offset không âm
}

// Lọc theo danh mục hoặc thương hiệu
$category_id = isset($_GET['category_id']) && is_numeric($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$brand_id = isset($_GET['brand_id']) && is_numeric($_GET['brand_id']) ? (int)$_GET['brand_id'] : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$where = [];
$params = [];
$sql = "
    SELECT 
        p.id,
        p.name AS product_name,
        p.description,
        p.base_price,
        p.discount,
        p.image AS product_image,
        p.category_id,
        p.brand_id,
        c.name AS category_name,
        b.name AS brand_name,
        (SELECT AVG(r.rating) FROM ratings r WHERE r.product_id = p.id) AS avg_rating,
        (SELECT COUNT(r.id) FROM ratings r WHERE r.product_id = p.id) AS rating_count
    FROM 
        products p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN brands b ON p.brand_id = b.id
";

if ($category_id > 0) {
    $where[] = "p.category_id = :category_id";
    $params[':category_id'] = $category_id;
}
if ($brand_id > 0) {
    $where[] = "p.brand_id = :brand_id";
    $params[':brand_id'] = $brand_id;
}
if (!empty($search)) {
    $where[] = "p.name LIKE :search";
    $params[':search'] = "%$search%";
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";
try {
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Lấy thông tin biến thể cho từng sản phẩm
    $product_variants = [];
    foreach ($products as $product) {
        $variant_sql = "SELECT id, color, ram, rom, price, image 
                       FROM product_variants 
                       WHERE product_id = :product_id";
        $variant_stmt = $conn->prepare($variant_sql);
        $variant_stmt->bindValue(':product_id', $product['id'], PDO::PARAM_INT);
        $variant_stmt->execute();
        $product_variants[$product['id']] = $variant_stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    die("Lỗi truy vấn: " . $e->getMessage());
}

// Đếm tổng số sản phẩm để phân trang
$count_sql = "SELECT COUNT(*) AS total FROM products p";
if (!empty($where)) {
    $count_sql .= " WHERE " . implode(" AND ", $where);
}
try {
    $stmt = $conn->prepare($count_sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    $total_products = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    $total_pages = ceil($total_products / $limit);
} catch (PDOException $e) {
    die("Lỗi đếm sản phẩm: " . $e->getMessage());
}

// Lấy danh sách danh mục và thương hiệu cho bộ lọc
try {
    $categories = $conn->query("SELECT id, name FROM categories")->fetchAll(PDO::FETCH_ASSOC);
    $brands = $conn->query("SELECT id, name FROM brands")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi lấy danh mục/thương hiệu: " . $e->getMessage());
}

// Đóng kết nối
$conn = null;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-image {
            max-width: 50px;
            height: auto;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .action-buttons a, .action-buttons button {
            margin-right: 5px;
        }
        .variants-table {
            margin-top: 10px;
            background-color: #f8f9fa;
        }
        .variant-row {
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h1 class="mb-4">Quản lý sản phẩm</h1>
        
        <!-- Nút thêm sản phẩm -->
        <a href="index.php?page=add_new_products" class="btn btn-primary mb-3">Thêm sản phẩm</a>

        <!-- Form lọc và tìm kiếm -->
        <form method="GET" class="mb-3">
            <input type="hidden" name="page" value="info_products">
            <div class="row">
                <div class="col-md-3">
                    <select name="category_id" class="form-select">
                        <option value="0">Tất cả danh mục</option>
                        <?php foreach ($categories as $category) { ?>
                            <option value="<?php echo $category['id']; ?>" <?php echo $category_id == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="brand_id" class="form-select">
                        <option value="0">Tất cả thương hiệu</option>
                        <?php foreach ($brands as $brand) { ?>
                            <option value="<?php echo $brand['id']; ?>" <?php echo $brand_id == $brand['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($brand['name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Tìm kiếm sản phẩm..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-secondary">Lọc</button>
                </div>
            </div>
        </form>

        <!-- Bảng sản phẩm -->
        <?php if (!empty($products)) { ?>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Thương hiệu</th>
                        <th>Giá (VNĐ)</th>
                        <th>Giảm giá (%)</th>
                        <th>Hình ảnh</th>
                        <th>Đánh giá</th>
                        <th>Biến thể</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product) { ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                            <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                            <td><?php echo htmlspecialchars($product['brand_name']); ?></td>
                            <td><?php echo number_format($product['base_price'], 0, ',', '.'); ?></td>
                            <td><?php echo $product['discount']; ?></td>
                            <td>
                                <img src="../Uploads/products/<?php echo htmlspecialchars($product['product_image']); ?>" alt="Hình ảnh" class="product-image">
                            </td>
                            <td>
                                <?php echo $product['avg_rating'] ? number_format($product['avg_rating'], 1) . ' sao (' . $product['rating_count'] . ')' : 'Chưa có'; ?>
                            </td>
                            <td>
                                <?php if (!empty($product_variants[$product['id']])) { ?>
                                    <button class="btn btn-sm btn-info" type="button" data-bs-toggle="collapse" data-bs-target="#variants-<?php echo $product['id']; ?>" aria-expanded="false" aria-controls="variants-<?php echo $product['id']; ?>">
                                        Xem biến thể
                                    </button>
                                    <div class="collapse variants-table" id="variants-<?php echo $product['id']; ?>">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Màu</th>
                                                    <th>RAM</th>
                                                    <th>ROM</th>
                                                    <th>Giá (VNĐ)</th>
                                                    <th>Hình ảnh</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($product_variants[$product['id']] as $variant) { ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($variant['color'] ?? 'N/A'); ?></td>
                                                        <td><?php echo htmlspecialchars($variant['ram'] ?? 'N/A'); ?></td>
                                                        <td><?php echo htmlspecialchars($variant['rom'] ?? 'N/A'); ?></td>
                                                        <td><?php echo number_format($variant['price'], 0, ',', '.'); ?></td>
                                                        <td>
                                                            <?php if ($variant['image']) { ?>
                                                                <img src="../Uploads/products/<?php echo htmlspecialchars($variant['image']); ?>" alt="Hình ảnh biến thể" class="product-image">
                                                            <?php } else { ?>
                                                                N/A
                                                            <?php } ?>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php } else { ?>
                                    Chưa có biến thể
                                <?php } ?>
                            </td>
                            <td class="action-buttons">
                                <button class="btn btn-sm btn-warning edit-product-btn" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editProductModal"
                                        data-id="<?php echo $product['id']; ?>"
                                        data-name="<?php echo htmlspecialchars($product['product_name']); ?>"
                                        data-description="<?php echo htmlspecialchars($product['description'] ?? ''); ?>"
                                        data-base_price="<?php echo $product['base_price']; ?>"
                                        data-discount="<?php echo $product['discount']; ?>"
                                        data-category_id="<?php echo $product['category_id']; ?>"
                                        data-brand_id="<?php echo $product['brand_id']; ?>"
                                        data-image="<?php echo htmlspecialchars($product['product_image']); ?>"
                                        data-variants='<?php echo json_encode($product_variants[$product['id']]); ?>'>
                                    Sửa
                                </button>
                                <a href="products/delete_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">Xóa</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <!-- Phân trang -->
            <nav>
                <ul class="pagination">
                    <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                        <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                            <a class="page-link" href="?p=<?php echo $i; ?>&page=info_products&category_id=<?php echo $category_id; ?>&brand_id=<?php echo $brand_id; ?>&search=<?php echo urlencode($search); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </nav>
        <?php } else { ?>
            <p>Không có sản phẩm nào.</p>
        <?php } ?>

        <!-- Modal chỉnh sửa sản phẩm -->
        <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editProductModalLabel">Chỉnh sửa sản phẩm</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        <form id="editProductForm" action="products/process_edit_product.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                            <input type="hidden" name="id" id="edit_product_id">
                            <div class="mb-3">
                                <label for="edit_product_name" class="form-label">Tên sản phẩm</label>
                                <input type="text" class="form-control" id="edit_product_name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_description" class="form-label">Mô tả</label>
                                <textarea class="form-control" id="edit_description" name="description" rows="4"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="edit_base_price" class="form-label">Giá (VNĐ)</label>
                                <input type="number" class="form-control" id="edit_base_price" name="base_price" min="0" step="0.01" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_discount" class="form-label">Giảm giá (%)</label>
                                <input type="number" class="form-control" id="edit_discount" name="discount" min="0" max="100" step="0.01" value="0">
                            </div>
                            <div class="mb-3">
                                <label for="edit_category_id" class="form-label">Danh mục</label>
                                <select class="form-select" id="edit_category_id" name="category_id" required>
                                    <option value="">Chọn danh mục</option>
                                    <?php foreach ($categories as $category) { ?>
                                        <option value="<?php echo $category['id']; ?>">
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_brand_id" class="form-label">Thương hiệu</label>
                                <select class="form-select" id="edit_brand_id" name="brand_id" required>
                                    <option value="">Chọn thương hiệu</option>
                                    <?php foreach ($brands as $brand) { ?>
                                        <option value="<?php echo $brand['id']; ?>">
                                            <?php echo htmlspecialchars($brand['name']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_image" class="form-label">Hình ảnh sản phẩm</label>
                                <input type="file" class="form-control" id="edit_image" name="image" accept="image/*">
                                <img id="current_image" src="" alt="Hình ảnh hiện tại" class="product-image mt-2" style="display: none;">
                            </div>
                            <!-- Phần chỉnh sửa biến thể -->
                            <div class="mb-3">
                                <label class="form-label">Biến thể</label>
                                <div id="variants-container">
                                    <!-- Các biến thể sẽ được thêm động bằng JavaScript -->
                                </div>
                                <button type="button" class="btn btn-sm btn-success mt-2" onclick="addVariant()">Thêm biến thể</button>
                            </div>
                            <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JavaScript để điền dữ liệu vào modal khi nhấn nút Sửa
        document.addEventListener('DOMContentLoaded', function () {
            const editButtons = document.querySelectorAll('.edit-product-btn');
            editButtons.forEach(button => {
                button.addEventListener('click', function () {
                    // Lấy dữ liệu từ data attributes
                    const id = this.getAttribute('data-id');
                    const name = this.getAttribute('data-name');
                    const description = this.getAttribute('data-description');
                    const base_price = this.getAttribute('data-base_price');
                    const discount = this.getAttribute('data-discount');
                    const category_id = this.getAttribute('data-category_id');
                    const brand_id = this.getAttribute('data-brand_id');
                    const image = this.getAttribute('data-image');
                    const variants = JSON.parse(this.getAttribute('data-variants') || '[]');

                    // Điền dữ liệu vào form trong modal
                    document.getElementById('edit_product_id').value = id;
                    document.getElementById('edit_product_name').value = name;
                    document.getElementById('edit_description').value = description || '';
                    document.getElementById('edit_base_price').value = parseFloat(base_price).toFixed(2);
                    document.getElementById('edit_discount').value = parseFloat(discount).toFixed(2);
                    document.getElementById('edit_category_id').value = category_id;
                    document.getElementById('edit_brand_id').value = brand_id;

                    // Hiển thị hình ảnh hiện tại
                    const currentImage = document.getElementById('current_image');
                    if (image) {
                        currentImage.src = '../Uploads/products/' + image;
                        currentImage.style.display = 'block';
                    } else {
                        currentImage.style.display = 'none';
                    }

                    // Hiển thị các biến thể
                    const variantsContainer = document.getElementById('variants-container');
                    variantsContainer.innerHTML = '';
                    variants.forEach(variant => {
                        addVariant(variant);
                    });
                });
            });

            // Xử lý submit form
            document.getElementById('editProductForm').addEventListener('submit', function (e) {
                const variants = document.querySelectorAll('.variant-row');
                let hasValidVariant = false;
                variants.forEach(variant => {
                    const color = variant.querySelector('input[name="variant_colors[]"]').value;
                    const ram = variant.querySelector('input[name="variant_rams[]"]').value;
                    const rom = variant.querySelector('input[name="variant_roms[]"]').value;
                    if (color || ram || rom) {
                        hasValidVariant = true;
                    }
                });
                if (variants.length > 0 && !hasValidVariant) {
                    alert('Vui lòng nhập ít nhất một trường (màu, RAM, ROM) cho mỗi biến thể hoặc xóa biến thể không cần thiết.');
                    e.preventDefault();
                }
            });

            // Xử lý preview ảnh cho sản phẩm chính
            const editImageInput = document.getElementById('edit_image');
            const currentImage = document.getElementById('current_image');
            editImageInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        currentImage.src = e.target.result;
                        currentImage.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                } else {
                    currentImage.src = currentImage.src || ''; // Giữ ảnh hiện tại nếu có
                    currentImage.style.display = currentImage.src ? 'block' : 'none';
                    if (file) {
                        alert('Vui lòng chọn một file ảnh hợp lệ.');
                        this.value = ''; // Xóa input file nếu file không hợp lệ
                    }
                }
            });
        });

        // Hàm thêm biến thể mới vào form
        function addVariant(variant = {}) {
            const container = document.getElementById('variants-container');
            const variantDiv = document.createElement('div');
            variantDiv.className = 'variant-row';
            variantDiv.innerHTML = `
                <input type="hidden" name="variant_ids[]" value="${variant.id || ''}">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Màu</label>
                        <input type="text" class="form-control" name="variant_colors[]" value="${variant.color || ''}">
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label">RAM</label>
                        <input type="text" class="form-control" name="variant_rams[]" value="${variant.ram || ''}">
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label">ROM</label>
                        <input type="text" class="form-control" name="variant_roms[]" value="${variant.rom || ''}">
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label">Giá (VNĐ)</label>
                        <input type="number" class="form-control" name="variant_prices[]" value="${variant.price ? parseFloat(variant.price).toFixed(2) : ''}" min="0" step="1">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Hình ảnh</label>
                        <input type="file" class="form-control variant-image-input" name="variant_images[]" accept="image/*">
                        <img class="product-image mt-2 variant-image-preview" src="${variant.image ? '../Uploads/products/' + variant.image : ''}" style="display: ${variant.image ? 'block' : 'none'};">
                        <button type="button" class="btn btn-sm btn-danger mt-2" onclick="confirmRemoveVariant(this)">Xóa</button>
                    </div>
                </div>
            `;
            container.appendChild(variantDiv);

            // Thêm sự kiện change cho input file để hiển thị preview
            const fileInput = variantDiv.querySelector('.variant-image-input');
            const previewImg = variantDiv.querySelector('.variant-image-preview');
            fileInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImg.src = e.target.result;
                        previewImg.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewImg.src = variant.image ? '../Uploads/products/' + variant.image : '';
                    previewImg.style.display = variant.image ? 'block' : 'none';
                    if (file) {
                        alert('Vui lòng chọn một file ảnh hợp lệ.');
                        this.value = ''; // Xóa input file nếu file không hợp lệ
                    }
                }
            });
        }

        function confirmRemoveVariant(button) {
            if (confirm('Bạn có chắc muốn xóa biến thể này?')) {
                button.parentElement.parentElement.parentElement.remove();
            }
        }
    </script>
</body>
</html>