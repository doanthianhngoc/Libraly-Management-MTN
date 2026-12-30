
<?php

require_once ROOT_PATH . 'Models/User.php';

class AuthController
{
    private $userModel;

    public function __construct($conn)
    {
        $this->userModel = new User($conn);
    }

    // Hiển thị trang đăng ký
    public function showRegister()
    {
        require ROOT_PATH . 'Views/auth/register.php';
    }

    // Xử lý đăng ký
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?page=register");
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        // Kiểm tra dữ liệu trống
        if ($username === '' || $email === '' || $password === '') {
            $_SESSION['register_error'] = "Vui lòng nhập đầy đủ thông tin.";
            header("Location: " . BASE_URL . "index.php?page=register");
            exit;
        }

        // Kiểm tra độ dài username
        if (strlen($username) < 3 || strlen($username) > 50) {
            $_SESSION['register_error'] = "Tên đăng nhập phải từ 3 đến 50 ký tự.";
            header("Location: " . BASE_URL . "index.php?page=register");
            exit;
        }

        // Kiểm tra email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['register_error'] = "Email không hợp lệ.";
            header("Location: " . BASE_URL . "index.php?page=register");
            exit;
        }

        // Kiểm tra độ dài mật khẩu
        if (strlen($password) < 6 || strlen($password) > 255) {
            $_SESSION['register_error'] = "Mật khẩu phải từ 6 đến 255 ký tự.";
            header("Location: " . BASE_URL . "index.php?page=register");
            exit;
        }

        // Kiểm tra username đã tồn tại
        if ($this->userModel->usernameExists($username)) {
            $_SESSION['register_error'] = "Tên đăng nhập đã được sử dụng.";
            header("Location: " . BASE_URL . "index.php?page=register");
            exit;
        }

        // Kiểm tra email đã tồn tại
        if ($this->userModel->emailExists($email)) {
            $_SESSION['register_error'] = "Email đã được sử dụng.";
            header("Location: " . BASE_URL . "index.php?page=register");
            exit;
        }

        // Lưu tài khoản vào database
        if ($this->userModel->registerMember($username, $email, $password)) {

            $_SESSION['register_success'] =
                "Đăng ký tài khoản thành công! Bạn có thể đăng nhập ngay.";

        } else {

            $_SESSION['register_error'] =
                "Đăng ký thất bại. Vui lòng thử lại.";
        }

        // Quay lại trang đăng ký để hiển thị thông báo
        header("Location: " . BASE_URL . "index.php?page=register");
        exit;
    }
}
