<?php
$role = $_SESSION['role'] ?? 'customer';
$date_filter = $_GET['date'] ?? date('Y-m-d');
?>

<div class="sidebar">
    <ul>
        <li><a href="index.php?page=dashboard"><i class="fas fa-home"></i> Trang chủ</a></li>

        <li class="has-submenu">
            <a href="index.php?page=info_products" onclick="event.preventDefault();">
                <i class="fas fa-box"></i> Sản phẩm
                <i class="fas fa-chevron-right submenu-toggle"></i>
            </a>
            <ul class="submenu">
                <li><a href="index.php?page=info_products">Thông tin sản phẩm</a></li>
                <?php if ($role === 'admin'): ?>
                    <li><a href="index.php?page=add_new_products">Thêm sản phẩm</a></li>
                <?php endif; ?>
            </ul>
        </li>

        <li class="has-submenu">
            <a href="#" onclick="event.preventDefault();">
                <i class="fas fa-receipt"></i> Đơn hàng
                <i class="fas fa-chevron-right submenu-toggle"></i>
            </a>
            <ul class="submenu">
                <li><a href="index.php?page=orders_pending">Đơn hàng chờ</a></li>
                <li><a href="index.php?page=orders_confirmed">Đơn đã xử lý(COD)</a></li>
                <li><a href="index.php?page=orders_installment">Đơn đã xử lý(TG)</a></li>
                <li><a href="index.php?page=orders_completed">Đơn đã hoàn tất</a></li>
            </ul>
        </li>

        <li class="has-submenu">
            <a href="#" onclick="event.preventDefault();">
                <i class="fas fa-receipt"></i> Tồn kho
                <i class="fas fa-chevron-right submenu-toggle"></i>
            </a>
            <ul class="submenu">
                <li><a href="index.php?page=inventory_management&date=<?= $date_filter ?>">Báo cáo tồn kho</a></li>
                <?php if ($role === 'admin'): ?>
                    <li><a href="index.php?page=inventory_logs&date=<?= $date_filter ?>">Lịch sử tồn kho</a></li>
                <?php endif; ?>
            </ul>
        </li>

        <?php if ($role === 'admin'): ?>
        <li class="has-submenu">
            <a href="#" onclick="event.preventDefault();">
                <i class="fas fa-users"></i> Người dùng
                <i class="fas fa-chevron-right submenu-toggle"></i>
            </a>
            <ul class="submenu">
                <li><a href="index.php?page=customers_list">Danh sách khách hàng</a></li>
                <li><a href="index.php?page=assistants_list">Danh sách trợ lý</a></li>
                <li><a href="index.php?page=create_assistant">Thêm trợ lý mới</a></li>
            </ul>
        </li>
        <?php endif; ?>
    </ul>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const submenuParents = document.querySelectorAll('.has-submenu');

        submenuParents.forEach(item => {
            item.querySelector('a').addEventListener('click', function (e) {
                e.preventDefault();
                item.classList.toggle('open');
            });
        });
    });
</script>
