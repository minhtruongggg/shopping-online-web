<?php
include '../config/db.php';
$customers = $conn->query("SELECT * FROM users WHERE role = 'customer'")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách trợ lý và quản trị</title>
    <link rel="stylesheet" href="users/admin_users.css">
</head>
<body>
    <h2>Danh sách khách hàng</h2>
    <table border="1">
        <tr>
            <th>Tên</th><th>Email</th><th>Điện thoại</th><th>Địa chỉ</th><th>Ngày tạo</th>
        </tr>
        <?php foreach ($customers as $cus): ?>
        <tr>
            <td><?= htmlspecialchars($cus['name']) ?></td>
            <td><?= htmlspecialchars($cus['email']) ?></td>
            <td><?= htmlspecialchars($cus['phone']) ?></td>
            <td><?= htmlspecialchars($cus['address']) ?></td>
            <td><?= $cus['created_at'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>

