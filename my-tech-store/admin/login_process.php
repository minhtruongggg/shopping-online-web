<?php
session_start();
header("Cache-Control: no-cache, must-revalidate");
include('../config/db.php');

// Lấy dữ liệu từ form
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['error'] = "Vui lòng điền đầy đủ thông tin.";
    header("Location: admin/login.php");
    exit();
}

// Kiểm tra email và mật khẩu
$stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = :email AND role IN ('admin', 'assistant')");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    // Lưu thông tin vào session
    $_SESSION['admin_id'] = $user['id'];
    $_SESSION['admin_name'] = $user['name'];
    $_SESSION['admin_email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    header("Location: index.php");
    exit();
} else {
    $_SESSION['error'] = "Email, mật khẩu không hợp lệ hoặc không phải admin.";
    header("Location: login.php");
    exit();
}
?>