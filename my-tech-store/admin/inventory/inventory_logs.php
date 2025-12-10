<?php
include '../config/db.php'; // Kết nối PDO

// Nhận các filter
$date = $_GET['date'] ?? date('Y-m-d');
$change_type = $_GET['change_type'] ?? '';
$brand_id = $_GET['brand_id'] ?? '';
$product_name = $_GET['product_name'] ?? '';

// Lấy danh sách hãng
$brands = $conn->query("SELECT id, name FROM brands")->fetchAll(PDO::FETCH_ASSOC);

// SQL có điều kiện động
$sql = "
    SELECT il.*, 
           pv.color, pv.ram, pv.rom, 
           p.name AS product_name, 
           b.name AS brand_name,
           u.name AS user_name
    FROM inventory_logs il
    JOIN product_variants pv ON il.variant_id = pv.id
    JOIN products p ON pv.product_id = p.id
    JOIN brands b ON p.brand_id = b.id
    LEFT JOIN users u ON il.user_id = u.id
    WHERE DATE(il.created_at) = :selected_date
";

$params = ['selected_date' => $date];

if ($change_type) {
    $sql .= " AND il.change_type = :change_type";
    $params['change_type'] = $change_type;
}
if ($brand_id) {
    $sql .= " AND p.brand_id = :brand_id";
    $params['brand_id'] = $brand_id;
}
if ($product_name) {
    $sql .= " AND p.name LIKE :product_name";
    $params['product_name'] = '%' . $product_name . '%';
}

$sql .= " ORDER BY il.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử tồn kho</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 20px;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #222;
            margin-bottom: 30px;
        }

        form {
            margin-bottom: 20px;
            background-color: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        form > * {
            margin: 5px;
        }

        input[type="date"], select, input[type="text"] {
            padding: 6px 10px;
            font-size: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            padding: 6px 14px;
            font-size: 15px;
            border: none;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 10px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .import { color: green; font-weight: bold; }
        .export { color: red; font-weight: bold; }
        .note-cell { text-align: left; }
        .empty-message {
            text-align: center;
            font-style: italic;
            color: #888;
        }
    </style>
</head>
<body>
    <h2>Lịch sử nhập / xuất kho</h2>

    <form method="get">
        <input type="text" name="page" value="inventory_logs" hidden>
        <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">

        <select name="change_type">
            <option value="">-- Loại thay đổi --</option>
            <option value="import" <?= $change_type === 'import' ? 'selected' : '' ?>>Nhập kho</option>
            <option value="export" <?= $change_type === 'export' ? 'selected' : '' ?>>Xuất kho</option>
        </select>

        <select name="brand_id">
            <option value="">-- Hãng --</option>
            <?php foreach ($brands as $brand): ?>
                <option value="<?= $brand['id'] ?>" <?= $brand_id == $brand['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($brand['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="text" name="product_name" placeholder="Tên sản phẩm" value="<?= htmlspecialchars($product_name) ?>">

        <button type="submit">Lọc</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Thời gian</th>
                <th>Sản phẩm</th>
                <th>Biến thể</th>
                <th>Loại thay đổi</th>
                <th>Số lượng</th>
                <th>Người thao tác</th>
                <th>Ghi chú</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($logs) === 0): ?>
                <tr><td colspan="7" class="empty-message">Không có dữ liệu phù hợp</td></tr>
            <?php else: ?>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= $log['created_at'] ?></td>
                        <td><?= htmlspecialchars($log['product_name']) ?></td>
                        <td><?= "{$log['color']} - {$log['ram']} - {$log['rom']}" ?></td>
                        <td class="<?= $log['change_type'] ?>">
                            <?= $log['change_type'] === 'import' ? 'Nhập kho' : 'Xuất kho' ?>
                        </td>
                        <td><?= $log['quantity'] ?></td>
                        <td><?= $log['user_name'] ?? 'N/A' ?></td>
                        <td class="note-cell"><?= htmlspecialchars($log['note']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
