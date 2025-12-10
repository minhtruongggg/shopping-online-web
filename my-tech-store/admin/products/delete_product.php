<?php
session_start();
require_once '../../config/db.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Kiểm tra tham số id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../index.php?page=info_products&msg=invalid_id");
    exit();
}

$id = (int)$_GET['id'];

// Xóa các biến thể trước
try {
    $stmt = $conn->prepare("DELETE FROM product_variants WHERE product_id = ?");
    $stmt->execute([$id]);
} catch (PDOException $e) {
    header("Location: ../index.php?page=info_products&msg=variant_delete_error");
    exit();
}

// Xóa sản phẩm
try {
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: ../index.php?page=info_products&msg=deleted");
    exit();
} catch (PDOException $e) {
    header("Location: ../index.php?page=info_products&msg=product_delete_error");
    exit();
}
?>