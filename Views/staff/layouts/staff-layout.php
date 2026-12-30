
<?php
require_once __DIR__ . '/../../../configs/config.php';

// Khởi tạo Session nếu chưa được khởi tạo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Lấy thông tin tài khoản đang đăng nhập
$user = $_SESSION['user'] ?? [];

$userName = $user['full_name'] ?? 'Staff Member';
$userRole = $user['role'] ?? 'Staff';

// Lấy chữ cái đầu tiên của tên người dùng
$initials = strtoupper(mb_substr(trim($userName), 0, 1, 'UTF-8'));

// Danh sách chức năng điều hướng
$navItems = [
    [
        'name' => 'Dashboard',
        'icon' => '▦',
        'url' => BASE_URL . 'index.php?route=staff/dashboard'
    ],
    [
        'name' => 'Books',
        'icon' => '▤',
        'url' => BASE_URL . 'index.php?route=staff/books'
    ],
    [
        'name' => 'Book Copies',
        'icon' => '▱',
        'url' => BASE_URL . 'index.php?route=staff/book-copies'
    ],
    [
        'name' => 'Members',
        'icon' => '♙',
        'url' => BASE_URL . 'index.php?route=staff/members'
    ],
    [
        'name' => 'Borrow Requests',
        'icon' => '▣',
        'url' => BASE_URL . 'index.php?route=staff/borrow-requests'
    ],
    [
        'name' => 'Borrow Transactions',
        'icon' => '⇄',
        'url' => BASE_URL . 'index.php?route=staff/borrow-transactions'
    ],
    [
        'name' => 'Statistics',
        'icon' => '▥',
        'url' => BASE_URL . 'index.php?route=staff/statistics'
    ],
    [
        'name' => 'Staff Accounts',
        'icon' => '♙',
        'url' => BASE_URL . 'index.php?route=staff/accounts'
    ]
];

$pageTitle = $pageTitle ?? 'Dashboard';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?> | LumiLibrary</title>

    <!-- CSS dùng chung cho toàn bộ Staff -->
    <link rel="stylesheet" href="<?= ASSET_URL ?>css/staff-layout.css">
</head>

<body>

<div class="app-container">

    <!-- ================= TOPBAR ================= -->
    <header class="topbar">

        <a href="<?= BASE_URL ?>index.php?route=staff/dashboard"
           class="brand">

            <div class="brand-logo">
                <span>▤</span>
            </div>

            <span class="brand-name">
                Lumi<span>Library</span>
            </span>

        </a>

        <div class="topbar-right">

            <!-- Search -->
            <div class="search-box">
                <span class="search-icon">⌕</span>

                <input type="text"
                       placeholder="Search anything...">
            </div>

            <!-- Notification -->
            <button class="notification-btn"
                    type="button"
                    aria-label="Notifications">

                <span>♧</span>
                <span class="notification-dot"></span>

            </button>

            <!-- User information -->
            <div class="user-profile">

                <div class="user-avatar">
                    <?= htmlspecialchars($initials) ?>
                </div>

                <div class="user-info">
                    <strong>
                        <?= htmlspecialchars($userName) ?>
                    </strong>

                    <span>
                        <?= htmlspecialchars($userRole) ?>
                    </span>
                </div>

            </div>

        </div>

    </header>


    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar">

        <div class="sidebar-heading">
            WORKSPACE
        </div>

        <nav class="sidebar-menu">

            <?php foreach ($navItems as $item): ?>

                <a href="<?= htmlspecialchars($item['url']) ?>"
                   class="nav-item">

                    <span class="nav-icon">
                        <?= $item['icon'] ?>
                    </span>

                    <span class="nav-text">
                        <?= htmlspecialchars($item['name']) ?>
                    </span>

                </a>

            <?php endforeach; ?>

        </nav>


        <!-- Sidebar bottom -->
        <div class="sidebar-bottom">

            <a href="<?= BASE_URL ?>index.php?route=auth/logout"
               class="logout-link">

                <span class="nav-icon">⇥</span>
                <span>Log out</span>

            </a>

            <div class="sidebar-user">

                <div class="user-avatar">
                    <?= htmlspecialchars($initials) ?>
                </div>

                <div class="user-info">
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
    <main class="main-content">

        <div class="page-container">

            <?= $pageContent ?? '' ?>

        </div>

    </main>

</div>

</body>
</html>
