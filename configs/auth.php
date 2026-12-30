
<?php

// Kiểm tra người dùng đã đăng nhập
function requireLogin()
{
    if (!isset($_SESSION['user'])) {

        header("Location: " . BASE_URL . "index.php?page=login");
        exit;
    }
}


// Kiểm tra quyền truy cập
function requireRole($allowedRole)
{
    requireLogin();

    $currentRole = $_SESSION['user']['role'];

    // Nếu không đúng quyền
    if ($currentRole !== $allowedRole) {

        if ($currentRole === 'STAFF') {

            header("Location: " . BASE_URL . "index.php?page=staff-dashboard");

        } elseif ($currentRole === 'MEMBER') {

            header("Location: " . BASE_URL . "index.php?page=member-home");

        } else {

            header("Location: " . BASE_URL . "index.php?page=login");

        }

        exit;
    }
}

?>
