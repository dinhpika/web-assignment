<?php
class UserModel {
    private $db;

    public function __construct($pdo_connection) {
        $this->db = $pdo_connection;
    }

    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateUserInfo($id, $fullname, $email, $avatar = null, $password = null) {
        $sql = "UPDATE users SET fullname = :fullname, email = :email";
        $params = [':fullname' => $fullname, ':email' => $email, ':id' => $id];

        if ($avatar) {
            $sql .= ", avatar = :avatar";
            $params[':avatar'] = $avatar;
        }

        if (!empty($password)) {
            $sql .= ", password = :password";
            $params[':password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $sql .= " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}