<?php
session_start();
header("Cache-Control: no-cache, must-revalidate");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Lấy thông tin avatar và tên nếu cần
include '../config/db.php';
$admin_id = $_SESSION['admin_id'];

$stmt = $conn->prepare("
    SELECT u.name, d.profile_image 
    FROM users u
    LEFT JOIN user_details d ON u.id = d.user_id
    WHERE u.id = ?
");
$stmt->execute([$admin_id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

$username = $data['name'] ?? 'Admin';
$avatar = isset($data['profile_image']) && $data['profile_image'] != ''
    ? '../uploads/avatars/' . $data['profile_image']
    : '../assets/images/default-avatar.png';

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản trị website</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/stylead.css">
    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar) {
                sidebar.classList.toggle('active');
            }
        }
    </script>
</head>
<body>
    <div class="admin-header">
        <i class="fas fa-bars menu-toggle" onclick="toggleSidebar()"></i>

        <div class="admin-header__logo">
            <h3 class="admin-header__logo--bold">BMT</h3><h3 class="admin-header__logo--light"> Litf</h3>
        </div>

        <div class="user-info">
            <img src="<?= $avatar ?>" alt="Avatar" class="avatar">
            <span><?= htmlspecialchars($username) ?></span>
            <i class="fas fa-caret-down"></i>
            <div class="dropdown">
                <a href="profile.php"><i class="fas fa-user"></i> Hồ sơ</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
            </div>
        </div>
    </div>
