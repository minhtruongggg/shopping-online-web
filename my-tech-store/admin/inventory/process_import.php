<?php
// Kết nối CSDL
include '../../config/db.php';
session_start(); // để lấy user_id nếu có

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $variant_id = (int)$_POST['variant_id'];
    $quantity = (int)$_POST['quantity'];
    $note = trim($_POST['note']);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null; // lấy ID admin đang đăng nhập

    if ($variant_id <= 0 || $quantity <= 0) {
        die("Dữ liệu không hợp lệ.");
    }

    try {
        $conn->beginTransaction();

        // 1. Ghi vào bảng inventory_logs
        $sql_log = "INSERT INTO inventory_logs (variant_id, change_type, quantity, note, user_id)
                    VALUES (:variant_id, 'import', :quantity, :note, :user_id)";
        $stmt_log = $conn->prepare($sql_log);
        $stmt_log->execute([
            ':variant_id' => $variant_id,
            ':quantity' => $quantity,
            ':note' => $note,
            ':user_id' => $user_id,
        ]);

        // 2. Kiểm tra xem đã tồn tại dòng trong inventory chưa
        $sql_check = "SELECT quantity_in_stock FROM inventory WHERE variant_id = :variant_id";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->execute([':variant_id' => $variant_id]);

        if ($stmt_check->rowCount() > 0) {
            // Đã có -> cập nhật số lượng
            $sql_update = "UPDATE inventory
                           SET quantity_in_stock = quantity_in_stock + :quantity
                           WHERE variant_id = :variant_id";
        } else {
            // Chưa có -> thêm mới
            $sql_update = "INSERT INTO inventory (variant_id, quantity_in_stock)
                           VALUES (:variant_id, :quantity)";
        }

        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->execute([
            ':variant_id' => $variant_id,
            ':quantity' => $quantity
        ]);

        $conn->commit();

        header("Location: ../index.php?page=inventory_management&success=1");
        exit();
    } catch (PDOException $e) {
        $conn->rollBack();
        echo "Lỗi khi cập nhật kho: " . $e->getMessage();
    }
}
?>
