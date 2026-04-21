<?php
// app/models/UserModel.php
class UserModel {
    private $db;

    public function __construct($pdo_connection) {
        $this->db = $pdo_connection; // Biến $pdo_connection được khởi tạo từ app/core/Database.php
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createUser($fullname, $email, $password, $role = 0) {
        // Hash password trước khi lưu vào DB (Server-side constraint)
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        $stmt = $this->db->prepare("INSERT INTO users (fullname, email, password, role) VALUES (:fullname, :email, :password, :role)");
        return $stmt->execute([
            'fullname' => $fullname,
            'email' => $email,
            'password' => $hashed_password,
            'role' => $role
        ]);
    }
}
?>