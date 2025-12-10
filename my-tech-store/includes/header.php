<?php
session_start();

include 'config/db.php';
// Lấy thông tin người dùng nếu đã đăng nhập
$user_name = '';
$user_avatar = 'assets/images/default_avatar.jpg'; // Hình ảnh mặc định nếu không có avatar
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

if ($user_id) {
    $sql = "SELECT u.name, ud.profile_image FROM users u 
            LEFT JOIN user_details ud ON u.id = ud.user_id 
            WHERE u.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]); // Truyền trực tiếp tham số vào execute()
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $user_name = htmlspecialchars($user['name']);
        if ($user['profile_image']) {
            $user_avatar = 'uploads/avatars/' . htmlspecialchars($user['profile_image']);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>My Tech Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .navbar__icons--user {
            position: relative;
            display: flex;
            align-items: center;
            cursor: pointer;
        }
        .navbar__icons--user img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin-right: 8px;
        }
        .dropdown {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 4px;
            min-width: 150px;
            z-index: 1000;
        }
        .navbar__icons--user:hover .dropdown {
            display: block;
        }
        .dropdown a {
            display: block;
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
            font-size: 14px;
        }
        .dropdown a:hover {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="navbar__logo">
                <h3 class="navbar__logo--bold">BMT</h3><h3 class="navbar__logo--light"> Litf</h3>
            </div>
            <div class="navbar__doanhmuc" id="btn-doanh-muc">
                <i class="fa-solid fa-table-list"></i>
                <span>Doanh Mục</span>
            </div>
            <div class="search-container">
                <div class="navbar__search-bar">
                    <input type="text" name="search_name" id="search-input" placeholder="Tìm kiếm..." value="<?= isset($_GET['search_name']) ? htmlspecialchars($_GET['search_name']) : '' ?>">
                    <i class="fas fa-search" id="search-icon"></i>
                </div>
            </div>
            <div class="navbar__icons">
                <div class="navbar__icons Wendell
                    <i id="cart-icon" class="fas fa-shopping-cart"></i>
                    <span>Giỏ Hàng</span>
                </div>
                <div class="navbar__icons--user">
                    <?php if ($user_id): ?>
                        <img src="<?= $user_avatar ?>" alt="Avatar">
                        <span><?= $user_name ?></span>
                        <div class="dropdown">
                            <a href="profile.php">Hồ Sơ</a>
                            <a href="logout.php">Đăng Xuất</a>
                        </div>
                    <?php else: ?>
                        <i class="fas fa-user"></i>
                        <span>Đăng Nhập</span>
                    <?php endif; ?>
                </div>              
            </div>
        </nav>
    </header>

    <script>
        // Xử lý sự kiện nhấp vào biểu tượng giỏ hàng
        document.querySelector('.navbar__icons--cart').addEventListener('click', () => {
            window.location.href = 'index.php?page=cart';
        });
        // Xử lý sự kiện nhấp vào biểu tượng logo
        document.querySelector('.navbar__logo').addEventListener('click', () => {
            window.location.href = 'index.php';
        });
        // Xử lý sự kiện nhấp vào đăng nhập (khi chưa đăng nhập)
        <?php if (!$user_id): ?>
        document.querySelector('.navbar__icons--user').addEventListener('click', () => {
            window.location.href = 'log_reg.php';
        });
        <?php endif; ?>
    </script>
</body>
</html>