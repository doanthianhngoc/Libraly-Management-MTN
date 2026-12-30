
<?php

session_start();

require_once __DIR__ . '/configs/config.php';
require_once __DIR__ . '/configs/database.php';
require_once ROOT_PATH . 'Controllers/AuthController.php';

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
        require ROOT_PATH . 'Views/auth/login.php';
        break;

    default:
        echo 'Page not found!';
        break;
}

?>
