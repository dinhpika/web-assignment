<?php
class UserController {
    private $model;

    public function __construct($db) {
        $this->model = new UserModel($db);
    }

    public function profile() {
        if (!isset($_SESSION['user_id'])) { header('Location: /login'); exit; }
        $user = $this->model->getUserById($_SESSION['user_id']);
        require_once 'views/client/profile.php';
    }

    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) { exit("Access Denied"); }

        $id = $_SESSION['user_id'];
        $fullname = trim($_POST['full_name']);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $new_password = $_POST['new_password'] ?? null;
        $avatarName = null;

        // 1. Kiểm tra Email hợp lệ
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("Email không hợp lệ!");
        }

        // 2. Xử lý bảo mật Upload Avatar
        if (!empty($_FILES['avatar']['name'])) {
            $allowed = ['jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed) && $_FILES['avatar']['size'] < 1000000) { // Giới hạn 1MB
                $avatarName = time() . "_" . bin2hex(random_bytes(5)) . "." . $ext;
                $uploadDir = 'public/uploads/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $avatarName);
            }
        }

        // 3. Gọi Model cập nhật
        if ($this->model->updateUserInfo($id, $fullname, $email, $avatarName, $new_password)) {
            $_SESSION['fullname'] = $fullname; // Cập nhật lại tên hiển thị trên header
            header('Location: /profile?status=success');
        } else {
            die("Lỗi cập nhật cơ sở dữ liệu");
        }
    }
}