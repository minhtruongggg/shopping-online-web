<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, address, role) VALUES (?, ?, ?, ?, ?, 'assistant')");
    $stmt->execute([$name, $email, $pass, $phone, $address]);

    echo "<script>alert('Tạo tài khoản trợ lý thành công!');</script>";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách trợ lý và quản trị</title>
    <link rel="stylesheet" href="users/admin_users.css">
</head>
<body>
    <h2>Tạo tài khoản trợ lý</h2>
    <form method="POST">
        <label>Họ tên:</label><input type="text" name="name" required><br>
        <label>Email:</label><input type="email" name="email" required><br>
        <label>Mật khẩu:</label><input type="password" name="password" required><br>
        <label>SĐT:</label><input type="text" name="phone"><br>
        <label>Địa chỉ:</label><input type="text" name="address"><br>
        <button type="submit">Tạo tài khoản</button>
    </form>
</body>
</html>
