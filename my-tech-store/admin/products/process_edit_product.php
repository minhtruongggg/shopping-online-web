<?php
session_start();
require_once '../../config/db.php'; // Kết nối DB

// Kiểm tra CSRF token
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('CSRF token không hợp lệ.');
}

// Lấy dữ liệu từ form
$id = $_POST['id'];
$name = $_POST['name'];
$description = $_POST['description'];
$base_price = $_POST['base_price'];
$discount = $_POST['discount'];
$category_id = $_POST['category_id'];
$brand_id = $_POST['brand_id'];

// Xử lý ảnh sản phẩm chính
$image_name = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $image_name = uploadFile($_FILES['image'], '../../Uploads/products/');
    if (!$image_name) {
        die('Tải ảnh sản phẩm thất bại.');
    }
}

// Cập nhật sản phẩm
$sql = "UPDATE products SET 
            name = ?, 
            description = ?, 
            base_price = ?, 
            discount = ?, 
            category_id = ?, 
            brand_id = ?" . ($image_name ? ", image = ?" : "") . "
        WHERE id = ?";
$stmt = $conn->prepare($sql);

$params = [$name, $description, $base_price, $discount, $category_id, $brand_id];
if ($image_name) $params[] = $image_name;
$params[] = $id;

$stmt->execute($params);

// Lấy danh sách ID biến thể hiện có trong CSDL
$sql_variants = "SELECT id FROM product_variants WHERE product_id = ?";
$stmt_variants = $conn->prepare($sql_variants);
$stmt_variants->execute([$id]);
$existing_variant_ids = $stmt_variants->fetchAll(PDO::FETCH_COLUMN);

// Lấy danh sách ID biến thể được gửi từ form
$submitted_variant_ids = $_POST['variant_ids'] ?? [];

// Tìm các biến thể cần xóa (có trong CSDL nhưng không có trong form)
$variants_to_delete = array_diff($existing_variant_ids, $submitted_variant_ids);

// Xóa các biến thể không còn trong form
if (!empty($variants_to_delete)) {
    $sql_delete = "DELETE FROM product_variants WHERE id IN (" . implode(',', array_fill(0, count($variants_to_delete), '?')) . ") AND product_id = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $delete_params = array_merge($variants_to_delete, [$id]);
    $stmt_delete->execute($delete_params);
}

// Xử lý biến thể
$variant_ids = $_POST['variant_ids'] ?? [];
$variant_colors = $_POST['variant_colors'] ?? [];
$variant_rams = $_POST['variant_rams'] ?? [];
$variant_roms = $_POST['variant_roms'] ?? [];
$variant_prices = $_POST['variant_prices'] ?? [$base_price];
$variant_images = $_FILES['variant_images'] ?? [];

for ($i = 0; $i < count($variant_colors); $i++) {
    $vid = $variant_ids[$i] ?? null;
    $color = $variant_colors[$i];
    $ram = $variant_rams[$i];
    $rom = $variant_roms[$i];
    $price = $variant_prices[$i];
    // Nếu giá biến thể rỗng hoặc không hợp lệ, dùng giá gốc sản phẩm
    if ($price === '' || !is_numeric($price)) {
        $price = $base_price;
    }

    $image = null;
    if (isset($variant_images['name'][$i]) && $variant_images['error'][$i] === UPLOAD_ERR_OK) {
        $image = uploadFileFromArray($variant_images, $i, '../../Uploads/products/');
    }

    if ($vid) {
        // Cập nhật biến thể
        $sql_variant = "UPDATE product_variants SET color = ?, ram = ?, rom = ?, price = ?"
                     . ($image ? ", image = ?" : "")
                     . " WHERE id = ? AND product_id = ?";
        $params = [$color, $ram, $rom, $price];
        if ($image) $params[] = $image;
        $params[] = $vid;
        $params[] = $id;

        $stmt_variant = $conn->prepare($sql_variant);
        $stmt_variant->execute($params);
    } else {
        // Thêm biến thể mới
        $sql_insert = "INSERT INTO product_variants (product_id, color, ram, rom, price, image) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->execute([$id, $color, $ram, $rom, $price, $image]);
    }
}

// Chuyển hướng hoặc thông báo thành công
header('Location: ../index.php?p=' . $page . '&page=info_products');
exit();

// HÀM HỖ TRỢ UPLOAD FILE
function uploadFile($file, $targetDir) {
    $filename = basename($file['name']);
    $targetPath = $targetDir . $filename;
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $filename;
    }
    return false;
}

function uploadFileFromArray($fileArray, $index, $targetDir) {
    $filename = basename($fileArray['name'][$index]);
    $targetPath = $targetDir . $filename;
    if (move_uploaded_file($fileArray['tmp_name'][$index], $targetPath)) {
        return $filename;
    }
    return null;
}
?>