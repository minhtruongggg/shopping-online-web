<?php
include '../config/db.php';

// Xử lý cập nhật quyền
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['user_id'];
    $new_role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->execute([$new_role, $id]);

    echo "<script>alert('Đã cập nhật quyền thành công!');</script>";
}

// Lấy danh sách trợ lý và admin
$assistants = $conn->query("SELECT * FROM users WHERE role IN ('assistant', 'admin')")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách trợ lý và quản trị</title>
    <link rel="stylesheet" href="users/admin_users.css">
</head>
<body>
    <h2>Danh sách trợ lý và quản trị</h2>

    <table>
        <thead>
            <tr>
                <th>Tên</th>
                <th>Email</th>
                <th>Điện thoại</th>
                <th>Địa chỉ</th>
                <th>Phân quyền</th>
                <th>Ngày tạo</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($assistants as $as): ?>
            <tr>
                <td><?= htmlspecialchars($as['name']) ?></td>
                <td><?= htmlspecialchars($as['email']) ?></td>
                <td><?= htmlspecialchars($as['phone']) ?></td>
                <td><?= htmlspecialchars($as['address']) ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="user_id" value="<?= $as['id'] ?>">
                        <select name="role" onchange="this.form.submit()">
                            <option value="assistant" <?= $as['role'] === 'assistant' ? 'selected' : '' ?>>Trợ lý</option>
                            <option value="admin" <?= $as['role'] === 'admin' ? 'selected' : '' ?>>Quản trị</option>
                        </select>
                    </form>
                </td>
                <td><?= $as['created_at'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
