<?php
include '../config/db.php'; // kết nối PDO

// Lấy danh sách categories và brands để tạo select
$categories = $conn->query("SELECT id, name FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$brands = $conn->query("SELECT id, name FROM brands")->fetchAll(PDO::FETCH_ASSOC);

// Nhận filter từ GET
$filter_date = $_GET['date'] ?? date('Y-m-d');
$filter_category = $_GET['category'] ?? '';
$filter_brand = $_GET['brand'] ?? '';
$filter_name = $_GET['name'] ?? '';

// Hàm thống kê nhập/xuất trong ngày
function getStat($conn, $variant_id, $type, $date) {
    $sql = "SELECT SUM(quantity) AS total FROM inventory_logs 
            WHERE variant_id = :variant_id AND change_type = :type AND DATE(created_at) = :date";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':variant_id' => $variant_id,
        ':type' => $type,
        ':date' => $date
    ]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return (int)($row['total'] ?? 0);
}

// Hàm lấy xuất kho lý thuyết từ đơn hàng
function getOrderExportOnDate($conn, $variant_id, $date) {
    $sql = "SELECT SUM(od.quantity) AS total
            FROM order_details od
            JOIN orders o ON od.order_id = o.id
            WHERE od.variant_id = :variant_id
              AND DATE(o.confirmed_at) = :date
              AND o.status IN ('confirmed', 'shipped', 'completed')";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':variant_id' => $variant_id, ':date' => $date]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return (int)($row['total'] ?? 0);
}
// Lấy danh sách tồn kho
$sql = "SELECT pv.id, p.name AS product_name, pv.color, pv.ram, pv.rom, 
               COALESCE(i.quantity_in_stock, 0) AS quantity_in_stock
        FROM product_variants pv
        JOIN products p ON pv.product_id = p.id
        LEFT JOIN inventory i ON pv.id = i.variant_id
        WHERE 1";

$params = [];

if (!empty($filter_category)) {
    $sql .= " AND p.category_id = :category_id";
    $params[':category_id'] = $filter_category;
}
if (!empty($filter_brand)) {
    $sql .= " AND p.brand_id = :brand_id";
    $params[':brand_id'] = $filter_brand;
}
if (!empty($filter_name)) {
    $sql .= " AND p.name LIKE :product_name";
    $params[':product_name'] = '%' . $filter_name . '%';
}

$sql .= " ORDER BY p.name ASC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý tồn kho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">📦 Quản lý tồn kho</h2>

    <form method="get" class="row g-3 mb-4">
        <input type="hidden" name="page" value="inventory_management">
        <div class="col-md-2">
            <label class="form-label">Ngày</label>
            <input type="date" name="date" value="<?= htmlspecialchars($filter_date) ?>" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Loại sản phẩm</label>
            <select name="category" class="form-select">
                <option value="">Tất cả</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $filter_category == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Hãng</label>
            <select name="brand" class="form-select">
                <option value="">Tất cả</option>
                <?php foreach ($brands as $b): ?>
                    <option value="<?= $b['id'] ?>" <?= $filter_brand == $b['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($b['name']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($filter_name) ?>" placeholder="Nhập tên sản phẩm...">
        </div>
        <div class="col-md-2 d-grid align-items-end">
            <button class="btn btn-primary">🔍 Lọc</button>
        </div>
    </form>

    <table class="table table-bordered table-hover bg-white align-middle">
        <thead class="table-secondary text-center">
        <tr>
            <th>Sản phẩm</th>
            <th>Biến thể</th>
            <th>Tồn kho</th>
            <th>Nhập hôm nay</th>
            <th>Tồn đầu ngày</th>
            <th>Tồn cuối</th>
            <th>Xuất hôm nay<br>(lý thuyết)</th>
            <th>Nhập tháng</th>
            <th>Xuất tháng</th>
            <th>Hành động</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $row):
            $id = $row['id'];
            $ton_kho = (int)$row['quantity_in_stock'];
            $nhap_hn = getStat($conn, $id, 'import', $filter_date);
            $xuat_hn_ly_thuyet = getOrderExportOnDate($conn, $id, $filter_date);
            $nhap_thang = getStat($conn, $id, 'import', date('Y-m-d'));
            $xuat_thang = getStat($conn, $id, 'export', date('Y-m-d'));

            $ton_dau_ngay = $ton_kho - $nhap_hn + $xuat_hn_ly_thuyet;
            $ton_cuoi = $ton_dau_ngay + $nhap_hn - $xuat_hn_ly_thuyet;
        ?>
            <tr class="text-center">
                <td class="text-start"><?= htmlspecialchars($row['product_name']) ?></td>
                <td><?= "{$row['color']} - {$row['rom']}" ?></td>
                <td><strong><?= $ton_kho ?></strong></td>
                <td class="text-success">+<?= $nhap_hn ?></td>
                <td><?= $ton_dau_ngay ?></td>
                <td class="fw-bold"><?= $ton_cuoi ?></td>
                <td class="text-warning">-<?= $xuat_hn_ly_thuyet ?></td>
                <td class="text-success">+<?= $nhap_thang ?></td>
                <td class="text-danger">-<?= $xuat_thang ?></td>
                <td>
                    <button class="btn btn-sm btn-success" onclick="openImportModal(<?= $id ?>)">➕ Nhập hàng</button>
                    <button class="btn btn-sm btn-info" onclick="viewLogs(<?= $id ?>)">📜 Lịch sử</button>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>

<!-- Modal nhập hàng -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="inventory/process_import.php" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">➕ Nhập hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="variant_id" id="modal_variant_id">
                <div class="mb-3">
                    <label class="form-label">Số lượng nhập</label>
                    <input type="number" name="quantity" class="form-control" required min="1">
                </div>
                <div class="mb-3">
                    <label class="form-label">Ghi chú (nếu có)</label>
                    <textarea name="note" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button class="btn btn-primary" type="submit">Xác nhận</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal xem lịch sử -->
<div class="modal fade" id="historyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">📜 Lịch sử nhập/xuất</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="historyContent">
                Đang tải dữ liệu...
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openImportModal(variantId) {
    document.getElementById("modal_variant_id").value = variantId;
    new bootstrap.Modal(document.getElementById("importModal")).show();
}

function viewLogs(variantId) {
    const date = document.querySelector('input[name="date"]').value;
    fetch(`inventory/fetch_logs.php?variant_id=${variantId}&date=${date}`)
        .then(res => res.text())
        .then(html => {
            document.getElementById("historyContent").innerHTML = html;
            const modal = new bootstrap.Modal(document.getElementById("historyModal"));
            modal.show();
        });
}


</script>
</body>
</html>
