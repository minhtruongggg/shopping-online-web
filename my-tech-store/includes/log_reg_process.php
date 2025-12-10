<?php
session_start();
require_once '../config/db.php'; // File chứa thông tin kết nối cơ sở dữ liệu

// Hàm làm sạch dữ liệu đầu vào
function sanitize($data, $conn) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Xử lý dữ liệu từ form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'login') {
        $email = sanitize($_POST['username'], $conn); // Sử dụng email làm tên đăng nhập
        $password = $_POST['password'];

        // Kiểm tra xem người dùng có tồn tại không
        try {
            $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Xác minh mật khẩu
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_role'] = $user['role'];
                    header("Location: ../index.php"); // Chuyển hướng đến trang chủ
                    exit();
                } else {
                    $_SESSION['message'] = "Mật khẩu không đúng.";
                }
            } else {
                $_SESSION['message'] = "Không tìm thấy người dùng với email này.";
            }
        } catch (PDOException $e) {
            $_SESSION['message'] = "Lỗi: " . $e->getMessage();
        }
        header("Location: ../log_reg.php"); // Chuyển hướng về trang đăng nhập
        exit();
    }

    if ($action === 'register') {
        $name = sanitize($_POST['name'], $conn);
        $email = sanitize($_POST['email'], $conn);
        $phone = sanitize($_POST['phone'], $conn);
        $address = sanitize($_POST['address'], $conn);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        // Kiểm tra dữ liệu đầu vào
        if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($password) || empty($confirm_password)) {
            $_SESSION['message'] = "Vui lòng điền đầy đủ tất cả các trường.";
            header("Location: ../log_reg.php");
            exit();
        }

        if ($password !== $confirm_password) {
            $_SESSION['message'] = "Mật khẩu xác nhận không khớp.";
            header("Location: ../log_reg.php");
            exit();
        }

        // Kiểm tra xem email đã tồn tại chưa
        try {
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $_SESSION['message'] = "Email đã được đăng ký.";
                header("Location: ../log_reg.php");
                exit();
            }

            // Mã hóa mật khẩu
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Thêm người dùng mới
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, address, role, created_at) 
                                    VALUES (:name, :email, :password, :phone, :address, 'customer', NOW())");
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':address', $address);

            if ($stmt->execute()) {
                $_SESSION['message'] = "Đăng ký thành công! Vui lòng đăng nhập.";
                header("Location: ../log_reg.php");
                exit();
            } else {
                $_SESSION['message'] = "Lỗi khi đăng ký.";
                header("Location: ../log_reg.php");
                exit();
            }
        } catch (PDOException $e) {
            $_SESSION['message'] = "Lỗi: " . $e->getMessage();
            header("Location: ../log_reg.php");
            exit();
        }
    }
}

$conn = null; // Đóng kết nối PDO
?>