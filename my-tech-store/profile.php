<?php
session_start();
include 'config/db.php'; // File cấu hình kết nối cơ sở dữ liệu

// Kiểm tra xem người dùng đã đăng nhập và có vai trò là customer chưa
if (!isset($_SESSION['user_id'])) {
    header('Location: log_reg.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Lấy thông tin người dùng từ cơ sở dữ liệu
$stmt = $conn->prepare("SELECT u.id, u.name, u.email, u.phone, u.address, u.role, u.created_at,
                               d.gender, d.birthday, d.profile_image, d.updated_at
                        FROM users u
                        LEFT JOIN user_details d ON u.id = d.user_id
                        WHERE u.id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "<p>Không tìm thấy thông tin người dùng.</p>";
    exit;
}

// Xử lý cập nhật thông tin khi submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? $user['name'];
    $phone = $_POST['phone'] ?? $user['phone'];
    $address = $_POST['address'] ?? $user['address'];
    $gender = $_POST['gender'] ?? null;
    $birthday = $_POST['birthday'] ?? null;

    // Xử lý tải lên avatar
    $profile_image = $user['profile_image'];
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $target_dir = 'uploads/avatars/';
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
        $new_filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
        $target_file = $target_dir . $new_filename;
        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target_file)) {
            $profile_image = $new_filename;
        }
    }

    // Cập nhật bảng users
    $stmt1 = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
    $stmt1->execute([$name, $phone, $address, $user_id]);

    // Kiểm tra và cập nhật/insert bảng user_details
    $check = $conn->prepare("SELECT id FROM user_details WHERE user_id = ?");
    $check->execute([$user_id]);
    if ($check->rowCount() > 0) {
        $stmt2 = $conn->prepare("UPDATE user_details SET gender = ?, birthday = ?, profile_image = ? WHERE user_id = ?");
        $stmt2->execute([$gender, $birthday, $profile_image, $user_id]);
    } else {
        $stmt2 = $conn->prepare("INSERT INTO user_details (user_id, gender, birthday, profile_image) VALUES (?, ?, ?, ?)");
        $stmt2->execute([$user_id, $gender, $birthday, $profile_image]);
    }

    // Thông báo thành công và làm mới trang
    echo "<script>alert('Cập nhật thông tin thành công!'); window.location.href='profile.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hồ sơ khách hàng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: #f2f2f2;
            font-family: "Segoe UI", sans-serif;
        }
        .profile-container {
            max-width: 700px;
            background: #fff;
            margin: 50px auto;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            position: relative;
        }
        .profile-image {
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-image img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #007bff;
        }
        .profile-info p {
            margin: 10px 0;
        }
        .profile-info label {
            font-weight: bold;
            width: 150px;
            display: inline-block;
        }
        .profile-info input, .profile-info select {
            border: none;
            background: transparent;
            outline: none;
            width: calc(100% - 160px);
            padding: 6px 0;
            border-bottom: 1px dashed #ccc;
        }
        .profile-info input.readonly, .profile-info select.readonly {
            border-bottom: none;
            background: transparent;
            color: #333;
        }
        .buttons {
            text-align: center;
            margin-top: 20px;
        }
        .buttons button {
            padding: 10px 20px;
            margin: 0 10px;
            border: none;
            border-radius: 6px;
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
        }
        .buttons .cancel {
            background-color: #6c757d;
        }
    </style>
    <script>
        function enableEdit() {
            const inputs = document.querySelectorAll('input, select');
            inputs.forEach(input => {
                if (!input.disabled && input.name !== '') {
                    input.classList.remove('readonly');
                    input.removeAttribute('readonly');
                    input.style.borderBottom = '1px solid #ccc';
                }
            });
            document.querySelector('select[name="gender"]').removeAttribute('disabled');
            document.querySelector('input[name="avatar"]').style.display = 'block';
            document.getElementById('update-btn').style.display = 'inline-block';
            document.getElementById('edit-btn').style.display = 'none';
        }
    </script>
</head>
<body>
<div class="profile-container">
    <form method="POST" enctype="multipart/form-data">
        <div class="profile-image">
            <img src="<?= isset($user['profile_image']) ? 'uploads/avatars/' . htmlspecialchars($user['profile_image']) : '../assets/images/default-avatar.png' ?>" alt="Avatar">
            <input type="file" name="avatar" accept="image/*" style="display:none; margin-top:10px">
        </div>
        <div class="profile-info">
            <p><label>Họ tên:</label><input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" class="readonly" readonly></p>
            <p><label>Email:</label><input type="text" value="<?= htmlspecialchars($user['email']) ?>" readonly disabled></p>
            <p><label>SĐT:</label><input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" class="readonly" readonly></p>
            <p><label>Địa chỉ:</label><input type="text" name="address" value="<?= htmlspecialchars($user['address']) ?>" class="readonly" readonly></p>
            <p><label>Giới tính:</label>
                <select name="gender" class="readonly" disabled>
                    <option value="" <?= !$user['gender'] ? 'selected' : '' ?>>-- Chọn --</option>
                    <option value="male" <?= $user['gender'] === 'male' ? 'selected' : '' ?>>Nam</option>
                    <option value="female" <?= $user['gender'] === 'female' ? 'selected' : '' ?>>Nữ</option>
                    <option value="other" <?= $user['gender'] === 'other' ? 'selected' : '' ?>>Khác</option>
                </select>
            </p>
            <p><label>Ngày sinh:</label><input type="date" name="birthday" value="<?= htmlspecialchars($user['birthday']) ?>" class="readonly" readonly></p>
            <p><label>Vai trò:</label><input type="text" value="<?= htmlspecialchars($user['role']) ?>" readonly disabled></p>
            <p><label>Ngày tạo:</label><input type="text" value="<?= htmlspecialchars($user['created_at']) ?>" readonly disabled></p>
        </div>
        <div class="buttons">
            <button type="button" onclick="window.location.href='index.php'" class="cancel"><i class="fas fa-arrow-left"></i> Quay về</button>
            <button type="button" onclick="enableEdit()" id="edit-btn"><i class="fas fa-edit"></i> Sửa</button>
            <button type="submit" id="update-btn" style="display:none"><i class="fas fa-save"></i> Cập nhật</button>
        </div>
    </form>
</div>
</body>
</html>