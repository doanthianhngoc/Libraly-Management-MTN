<?php

class User
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Tìm tài khoản bằng username hoặc email
    public function findByLogin($login)
    {
        $sql = "SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $login, $login);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $user;
    }

    // Kiểm tra username đã tồn tại
    public function usernameExists($username)
    {
        $sql = "SELECT user_id FROM users WHERE username = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    // Kiểm tra email đã tồn tại
    public function emailExists($email)
    {
        $sql = "SELECT user_id FROM users WHERE email = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    // Đăng ký tài khoản MEMBER (lưu mật khẩu không băm)
    public function registerMember($username, $email, $password)
    {
        $role = 'MEMBER';
        $status = 'ACTIVE';

        $sql = "INSERT INTO users
                (username, email, password, role, account_status)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("sssss", $username, $email, $password, $role, $status);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }
}