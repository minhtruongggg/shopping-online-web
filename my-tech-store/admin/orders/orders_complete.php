<?php
session_start();
include '../../config/db.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../log_reg.php');
    exit;
}

$order_id = (int)$_GET['id'];
$stmt = $conn->prepare("UPDATE orders SET status = 'completed' WHERE id = ?");
$stmt->execute([$order_id]);

header("Location: ../index.php?page=orders_confirmed&completed=1");
