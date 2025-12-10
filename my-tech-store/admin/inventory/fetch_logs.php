<?php
include '../../config/db.php';

$variant_id = isset($_GET['variant_id']) ? (int)$_GET['variant_id'] : 0;
$date_filter = $_GET['date'] ?? date('Y-m-d');
// Kiểm tra mã biến thể
if ($variant_id <= 0) {
    echo "<div class='alert alert-danger'>Thiếu mã biến thể sản phẩm.</div>";
    exit;
}

$stmt_info = $conn->prepare("
    SELECT pv.id, p.name AS product_name, pv.color, pv.ram, pv.rom
    FROM product_variants pv
    JOIN products p ON pv.product_id = p.id
    WHERE pv.id = ?
");
$stmt_info->execute([$variant_id]);
$product = $stmt_info->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<div class='alert alert-danger'>Không tìm thấy sản phẩm.</div>";
    exit;
}

$stmt_logs = $conn->prepare("
    SELECT il.*, u.name AS user_name
    FROM inventory_logs il
    LEFT JOIN users u ON il.user_id = u.id
    WHERE il.variant_id = ? AND DATE(il.created_at) = ?
    ORDER BY il.created_at DESC
");
$stmt_logs->execute([$variant_id, $date_filter]);
$logs = $stmt_logs->fetchAll(PDO::FETCH_ASSOC);
?>

<h5 class="mb-2">📜 Lịch sử nhập/xuất kho</h5>
<p><strong>Sản phẩm:</strong> <?= htmlspecialchars($product['product_name']) ?> |
   <strong>Màu:</strong> <?= htmlspecialchars($product['color']) ?> |
   <strong>RAM/ROM:</strong> <?= htmlspecialchars($product['ram']) ?> / <?= htmlspecialchars($product['rom']) ?>
</p>

<table class="table table-bordered table-hover bg-white">
    <thead class="table-secondary">
        <tr>
            <th>Thời gian</th>
            <th>Loại</th>
            <th>Số lượng</th>
            <th>Ghi chú</th>
            <th>Người thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($logs as $log): ?>
            <tr>
                <td><?= date('d/m/Y H:i', strtotime($log['created_at'])) ?></td>
                <td><?= $log['change_type'] === 'import' ? '<span class="text-success">Nhập</span>' : '<span class="text-danger">Xuất</span>' ?></td>
                <td><?= $log['quantity'] ?></td>
                <td><?= nl2br(htmlspecialchars($log['note'])) ?></td>
                <td><?= htmlspecialchars($log['user_name'] ?? 'Không xác định') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>