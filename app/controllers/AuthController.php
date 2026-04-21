<?php
// app/controllers/AuthController.php
class AuthController {
    private $userModel;

    public function __construct($userModel) {
        $this->userModel = $userModel;
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
            $password = trim($_POST['password']);

            // Server-side validation
            if (empty($email) || empty($password)) {
                // Return error to view
                return; 
            }

            $user = $this->userModel->findByEmail($email);

            // Kiểm tra mật khẩu
            if ($user && password_verify($password, $user['password'])) {
                // Khởi tạo Session
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role']; // 0 or 1
                $_SESSION['fullname'] = $user['fullname'];

                // Điều hướng dựa trên Role
                if ($user['role'] == 1) {
                    header('Location: /admin/dashboard'); // Vào views/admin
                } else {
                    header('Location: /home'); // Vào views/client
                }
                exit;
            } else {
                // Báo lỗi sai tài khoản / mật khẩu
            }
        }
        // Load view login: require_once 'views/client/login.php';
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        header('Location: /login');
        exit;
    }

    // Thêm vào app/controllers/AuthController.php
public function register() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $fullname = trim($_POST['fullname']);
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $password = trim($_POST['password']);
        $confirm_password = trim($_POST['confirm_password']);

        // Server-side validation
        if (empty($fullname) || empty($email) || empty($password)) {
            // Xử lý báo lỗi: Vui lòng nhập đủ thông tin
            return;
        }

        if ($password !== $confirm_password) {
            // Xử lý báo lỗi: Mật khẩu không khớp
            return;
        }

        // Kiểm tra email đã tồn tại chưa
        if ($this->userModel->findByEmail($email)) {
            // Xử lý báo lỗi: Email đã được sử dụng
            return;
        }

        // Mặc định role = 0 (Thành viên)
        if ($this->userModel->createUser($fullname, $email, $password, 0)) {
            // Đăng ký thành công, chuyển hướng về trang đăng nhập
            header('Location: /login');
            exit;
        } else {
            // Báo lỗi hệ thống
        }
    }
    // Load view đăng ký: require_once 'views/client/register.php';
}
}
?>