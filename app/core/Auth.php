<?php
// app/core/Auth.php
class Auth {
    public static function isLoggedIn() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return isset($_SESSION['user_id']);
    }

    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: /login');
            exit;
        }
    }

    public static function requireAdmin() {
        self::requireLogin();
        if ($_SESSION['role'] != 1) {
            // Nếu là Member nhưng cố vào trang Admin -> Đá về trang chủ hoặc trang 403
            header('Location: /home'); 
            exit;
        }
    }
}
?>