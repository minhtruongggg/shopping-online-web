<?php
include '../config/db.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../log_reg.php');
    exit;
}

$stmt = $conn->prepare("
    SELECT o.*, u.name AS customer_name 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.status = 'confirmed' AND o.payment_method = 'installment'
    ORDER BY o.order_date DESC
");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đơn hàng trả góp đã duyệt</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
            color: #2c3e50;
            padding: 40px;
        }
        h2 {
            font-size: 26px;
            margin-bottom: 25px;
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
        }
        table thead {
            background-color: #2c3e50;
            color: #fff;
        }
        table th, table td {
            padding: 14px 18px;
            text-align: left;
            font-size: 15px;
            border-bottom: 1px solid #eee;
        }
        table tbody tr:hover {
            background-color: #f0f4f8;
        }
        a.view {
            display: inline-block;
            padding: 6px 12px;
            background-color: #3498db;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            margin-right: 5px;
            transition: background-color 0.3s;
        }
        a.view:hover {
            background-color: #2980b9;
        }
        a.complete {
            display: inline-block;
            padding: 6px 12px;
            background-color: #2ecc71;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        a.complete:hover {
            background-color: #27ae60;
        }
        p {
            font-size: 16px;
            color: #777;
            margin-top: 20px;
        }
        #orderModal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            justify-content: center;
            align-items: center;
        }
        #orderModalContent {
            background: #fff;
            padding: 20px;
            width: 80%;
            max-height: 90%;
            overflow: auto;
            border-radius: 10px;
            position: relative;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        #orderModalContent span {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 22px;
            font-weight: bold;
            cursor: pointer;
            color: #555;
        }
        #orderModalContent span:hover {
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <h2>Đơn hàng trả góp đã duyệt</h2>

    <?php if (count($orders) === 0): ?>
        <p>Không có đơn hàng trả góp nào đã duyệt.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Phương thức</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= htmlspecialchars($order['customer_name']) ?></td>
                    <td><?= $order['order_date'] ?></td>
                    <td><?= number_format($order['total_amount'], 0, ',', '.') ?>₫</td>
                    <td>Trả góp</td>
                    <td>
                        <a href="#" class="view" onclick="showOrderDetails(<?= $order['id'] ?>); return false;">Chi tiết</a>
                        <a href="orders/orders_complete.php?id=<?= $order['id'] ?>" class="complete">✅ Hoàn thành</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- Modal -->
    <div id="orderModal">
        <div id="orderModalContent">
            <span onclick="closeModal()">&times;</span>
            <div id="orderDetailBody">Đang tải...</div>
        </div>
    </div>

    <script>
    function showOrderDetails(orderId) {
        const modal = document.getElementById("orderModal");
        const content = document.getElementById("orderDetailBody");

        modal.style.display = "flex";
        content.innerHTML = "Đang tải...";

        const xhr = new XMLHttpRequest();
        xhr.open("GET", "orders/order_details.php?id=" + orderId, true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                content.innerHTML = xhr.responseText;
            } else {
                content.innerHTML = "Không thể tải chi tiết đơn hàng.";
            }
        };
        xhr.send();
    }

    function closeModal() {
        document.getElementById("orderModal").style.display = "none";
    }
    </script>
</body>
</html>