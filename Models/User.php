
<?php

class User
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Kiểm tra username đã tồn tại chưa
    public function usernameExists($username)
    {
        $sql = "SELECT user_id FROM users WHERE username = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;

        $stmt->close();

        return $exists;
    }

    // Kiểm tra email đã tồn tại chưa
    public function emailExists($email)
    {
        $sql = "SELECT user_id FROM users WHERE email = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;

        $stmt->close();

        return $exists;
    }

    // Đăng ký tài khoản Member
    public function registerMember($username, $email, $password)
    {
        $sql = "INSERT INTO users
                (username, email, password, role, account_status)
                VALUES (?, ?, ?, 'MEMBER', 'ACTIVE')";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("sss", $username, $email, $password);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }
}
