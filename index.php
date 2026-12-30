<?php

session_start();

// Kết nối cấu hình và database
require_once __DIR__ . '/configs/config.php';
require_once __DIR__ . '/configs/database.php';

// Nạp Controller và file phân quyền
require_once ROOT_PATH . 'Controllers/AuthController.php';
require_once ROOT_PATH . 'configs/auth.php';

$authController = new AuthController($conn);

$page = $_GET['page'] ?? 'register';

switch ($page) {

    case 'register':
        $authController->showRegister();
        break;

    case 'register-submit':
        $authController->register();
        break;

    case 'login':
        $authController->showLogin();
        break;

    case 'login-submit':
        $authController->login();
        break;

    case 'logout':
        $authController->logout();
        break;

    case 'staff-dashboard':
        requireRole('STAFF');
        require ROOT_PATH . 'Views/staff/dashboard/index.php';
        break;

    case 'staff-books':
    case 'staff-book-copies':
    case 'staff-members':
    case 'staff-borrow-requests':
    case 'staff-borrow-transactions':
    case 'staff-statistics':
    case 'staff-accounts':
        requireRole('STAFF');
        $folder = substr($page, strlen('staff-'));
        require ROOT_PATH . "Views/staff/$folder/index.php";
        break;

    case 'member-home':
        requireRole('MEMBER');
        require ROOT_PATH . 'Views/member/home/index.php';
        break;

    default:
        echo 'Page not found!';
        break;
}