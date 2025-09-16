<?php
class AuthController {

    // Hiển thị form đăng nhập
    public function login(): void {
        include __DIR__ . '/../views/auth/login.php';
    }

    // Hiển thị form đăng ký
    public function register(): void {
        include __DIR__ . '/../views/auth/register.php';
    }

    // Xử lý đăng nhập
    public function handleLogin(): void {
        session_start(); // Bắt đầu session để lưu user đăng nhập

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        include __DIR__ . '/../models/User.php';
        $userModel = new User();

        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header('Location: index.php');
        } else {
            echo "Sai email hoặc mật khẩu!";
        }
    }

    // Xử lý đăng ký
    public function handleRegister(): void {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        include __DIR__ . '/../models/User.php';
        $userModel = new User();

        if ($userModel->findByEmail($email)) {
            echo "Email đã được sử dụng.";
            return;
        }

        $hashPassword = password_hash($password, PASSWORD_DEFAULT);
        $userModel->create($name, $email, $hashPassword);

        echo "Đăng ký thành công. <a href='index.php?controller=auth&action=login'>Đăng nhập</a>";
    }
}
