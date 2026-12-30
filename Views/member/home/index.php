
<?php

$pageTitle = 'Home';

ob_start();

?>

<!-- Nội dung riêng của Browse Books -->

<div class="member-page-header">

    <div>
        <h1 class="member-page-title">
            Home
        </h1>

        <p class="member-page-description">
            Welcome to your library management home.
        </p>
    </div>

</div>

<!-- Phần tìm kiếm và danh sách sách sẽ viết ở đây -->


<?php

$pageContent = ob_get_clean();

require __DIR__ . '/../layouts/member-layout.php';

?>
