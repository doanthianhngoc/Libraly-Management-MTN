
<?php

require_once __DIR__ . '/../../../configs/config.php';

// Khởi tạo Session nếu chưa được khởi tạo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Lấy thông tin Member đang đăng nhập
$user = $_SESSION['user'] ?? [];

$userName = $user['full_name'] ?? 'Member';
$userRole = 'Member';

// Lấy chữ cái đầu tiên của tên
$initials = strtoupper(mb_substr(trim($userName), 0, 1, 'UTF-8'));

// Tiêu đề trang
$pageTitle = $pageTitle ?? 'Home';

// Danh sách điều hướng Member
$navItems = [
    [
        'name' => 'Home',
        'icon' => '⌂',
        'url' => BASE_URL . 'index.php?route=member/home'
    ],
    [
        'name' => 'Browse Books',
        'icon' => '▤',
        'url' => BASE_URL . 'index.php?route=member/books'
    ],
    [
        'name' => 'My Borrow Requests',
        'icon' => '▣',
        'url' => BASE_URL . 'index.php?route=member/borrow-requests'
    ],
    [
        'name' => 'Currently Borrowed',
        'icon' => '▤',
        'url' => BASE_URL . 'index.php?route=member/currently-borrowed'
    ],
    [
        'name' => 'Borrowing History',
        'icon' => '◷',
        'url' => BASE_URL . 'index.php?route=member/borrowing-history'
    ],
    [
        'name' => 'My Account',
        'icon' => '♙',
        'url' => BASE_URL . 'index.php?route=member/profile'
    ]
];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle) ?> | LumiLibrary
    </title>

    <!-- Member layout CSS -->
    <link rel="stylesheet"
          href="<?= ASSET_URL ?>css/member-layout.css">

</head>

<body>

<div class="member-app">

    <!-- ================= TOPBAR ================= -->

    <header class="member-topbar">

        <!-- Logo -->

        <a href="<?= BASE_URL ?>index.php?route=member/home"
           class="member-brand">

            <div class="member-brand-logo">
                ▤
            </div>

            <span class="member-brand-name">
                Lumi<span>Library</span>
            </span>

        </a>


        <!-- Topbar right -->

        <div class="member-topbar-right">

            <!-- Search -->

            <div class="member-search">

                <span class="search-icon">⌕</span>

                <input type="text"
                       placeholder="Search anything...">

            </div>


            <!-- Notification -->

            <button type="button"
                    class="member-notification"
                    aria-label="Notifications">

                ♧

                <span class="notification-dot"></span>

            </button>


            <!-- Member profile -->

            <div class="member-profile">

                <div class="member-avatar">
                    <?= htmlspecialchars($initials) ?>
                </div>

                <div class="member-user-info">

                    <strong>
                        <?= htmlspecialchars($userName) ?>
                    </strong>

                    <span>
                        <?= htmlspecialchars($userRole) ?>
                    </span>

                </div>

                <span class="profile-arrow">⌄</span>

            </div>

        </div>

    </header>


    <!-- ================= SIDEBAR ================= -->

    <aside class="member-sidebar">

        <div class="member-sidebar-heading">
            MEMBER PORTAL
        </div>


        <!-- Navigation -->

        <nav class="member-navigation">

            <?php foreach ($navItems as $item): ?>

                <a href="<?= htmlspecialchars($item['url']) ?>"
                   class="member-nav-item">

                    <span class="member-nav-icon">
                        <?= $item['icon'] ?>
                    </span>

                    <span class="member-nav-text">
                        <?= htmlspecialchars($item['name']) ?>
                    </span>

                </a>

            <?php endforeach; ?>

        </nav>


        <!-- Bottom sidebar -->

        <div class="member-sidebar-bottom">

            <!-- Logout -->

            <a href="<?= BASE_URL ?>index.php?route=auth/logout"
               class="member-logout">

                <span class="member-nav-icon">⇥</span>

                <span>Log out</span>

            </a>


            <!-- Member information -->

            <div class="member-sidebar-user">

                <div class="member-avatar">
                    <?= htmlspecialchars($initials) ?>
                </div>

                <div class="member-user-info">

                    <strong>
                        <?= htmlspecialchars($userName) ?>
                    </strong>

                    <span>
                        <?= htmlspecialchars($userRole) ?>
                    </span>

                </div>

            </div>

        </div>

    </aside>


    <!-- ================= MAIN CONTENT ================= -->

    <main class="member-main-content">

        <div class="member-page-container">

            <?= $pageContent ?? '' ?>

        </div>

    </main>

</div>

</body>
</html>
