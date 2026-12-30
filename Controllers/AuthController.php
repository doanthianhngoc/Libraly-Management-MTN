<?php

require_once ROOT_PATH . 'Models/User.php';

class AuthController
{
    private $userModel;

    public function __construct($conn)
    {
        $this->userModel = new User($conn);
    }

    // HIỂN THỊ ĐĂNG KÝ
    public function showRegister()
    {
        require ROOT_PATH . 'Views/auth/register.php';
    }

    // XỬ LÝ ĐĂNG KÝ
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('register');
        }

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $email === '' || $password === '') {
            $_SESSION['register_error'] = "Vui lòng nhập đầy đủ thông tin.";
        }
        elseif (strlen($username) < 3 || strlen($username) > 50) {
            $_SESSION['register_error'] = "Username phải từ 3 đến 50 ký tự.";
        }
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['register_error'] = "Email không hợp lệ.";
        }
        elseif (strlen($password) < 6 || strlen($password) > 72) {
            $_SESSION['register_error'] = "Mật khẩu phải từ 6 đến 72 ký tự.";
        }
        elseif ($this->userModel->usernameExists($username)) {
            $_SESSION['register_error'] = "Username đã tồn tại.";
        }
        elseif ($this->userModel->emailExists($email)) {
            $_SESSION['register_error'] = "Email đã tồn tại.";
        }
        elseif ($this->userModel->registerMember($username, $email, $password)) {
            $_SESSION['register_success'] = "Đăng ký thành công! Hãy đăng nhập.";
        }
        else {
            $_SESSION['register_error'] = "Đăng ký thất bại. Vui lòng thử lại.";
        }

        $this->redirect('register');
    }

    // HIỂN THỊ ĐĂNG NHẬP
    public function showLogin()
    {
        require ROOT_PATH . 'Views/auth/login.php';
    }

    // XỬ LÝ ĐĂNG NHẬP
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('login');
        }

        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($login === '' || $password === '') {
            $_SESSION['login_error'] = "Vui lòng nhập đầy đủ thông tin.";
            $this->redirect('login');
        }

        // Tìm tài khoản bằng username hoặc email
        $user = $this->userModel->findByLogin($login);

        // So sánh mật khẩu trực tiếp (không băm)
        if (!$user || $password !== $user['password']) {
            $_SESSION['login_error'] = "Tên đăng nhập hoặc mật khẩu không chính xác.";
            $this->redirect('login');
        }

        if ($user['account_status'] !== 'ACTIVE') {
            $_SESSION['login_error'] = "Tài khoản của bạn hiện đang bị khóa.";
            $this->redirect('login');
        }

        if (!in_array($user['role'], ['STAFF', 'MEMBER'], true)) {
            $_SESSION['login_error'] = "Quyền tài khoản không hợp lệ.";
            $this->redirect('login');
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'user_id'   => $user['user_id'],
            'username'  => $user['username'],
            'full_name' => $user['full_name'],
            'email'     => $user['email'],
            'role'      => $user['role']
        ];

        $this->redirect($user['role'] === 'STAFF' ? 'staff-dashboard' : 'member-home');
    }

    // ĐĂNG XUẤT
    public function logout()
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        $this->redirect('login');
    }

    // Chuyển trang
    private function redirect($page)
    {
        header("Location: " . BASE_URL . "index.php?page=" . $page);
        exit;
    }
}