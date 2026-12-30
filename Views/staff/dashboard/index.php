
<?php

$pageTitle = 'Dashboard';

// Bắt đầu lấy nội dung riêng của trang
ob_start();

?>

<!-- Nội dung riêng của trang Books -->

<div class="page-header">

    <div>
        <h1 class="page-title">Dashboard</h1>

        <p class="page-description">
            Welcome to your library management dashboard.
        </p>
    </div>

</div>

<!-- Các thành phần riêng của Books sẽ viết ở đây -->


<?php

// Lấy nội dung trang
$pageContent = ob_get_clean();

// Gọi giao diện dùng chung
require __DIR__ . '/../layouts/staff-layout.php';

?>
