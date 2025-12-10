<?php
session_start();
header("Cache-Control: no-cache, must-revalidate");
include('../config/db.php');

// Kiểm tra xem admin đã đăng nhập chưa
// if (!isset($_SESSION['admin_id'])) {
//     header("Location: login.php");
//     exit();
// }

// Lấy dữ liệu từ form
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';

if (empty($name) || empty($email) || empty($password) || empty($phone) || empty($address)) {
    $_SESSION['error'] = "Vui lòng điền đầy đủ thông tin.";
    header("Location: register.php");
    exit();
}

// Kiểm tra email đã tồn tại chưa
$stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
$stmt->execute(['email' => $email]);
if ($stmt->fetch()) {
    $_SESSION['error'] = "Email đã tồn tại.";
    header("Location: register.php");
    exit();
}

// Băm mật khẩu
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Thêm admin mới vào cơ sở dữ liệu
try {
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, address, role, created_at) VALUES (:name, :email, :password, :phone, :address, 'admin', NOW())");
    $stmt->execute([
        'name' => $name,
        'email' => $email,
        'password' => $hashed_password,
        'phone' => $phone,
        'address' => $address
    ]);
    $_SESSION['success'] = "Đăng ký admin thành công.";
    header("Location: register.php");
    exit();
} catch(PDOException $e) {
    $_SESSION['error'] = "Đăng ký thất bại: " . $e->getMessage();
    header("Location: register.php");
    exit();
}
?>