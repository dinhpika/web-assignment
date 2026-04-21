<?php
// Bắt đầu session để quản lý đăng nhập
session_start();

// 1. Import các thành phần cốt lõi (Core)
require_once 'app/core/Database.php';
require_once 'app/core/Auth.php';

// 2. Import Models và Controllers liên quan đến Auth
require_once 'app/models/UserModel.php';
require_once 'app/controllers/AuthController.php';

// 3. Khởi tạo kết nối Database (dùng PDO để bảo mật) 
$dbInstance = new Database();
$db = $dbInstance->getConnection();

// 4. Khởi tạo Controller
$userModel = new UserModel($db);
$authController = new AuthController($userModel);

// 5. Xử lý Routing cơ bản dựa trên URL
// Lấy path từ URL (ví dụ: /login, /register)
$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);

// Tùy vào cấu trúc server (Apache/XAMPP), bạn có thể cần loại bỏ thư mục gốc khỏi path
// Ở đây giả định chạy từ root:
switch ($path) {
    case '/':
    case '/home':
        // Trang chủ (Client) [cite: 29]
        require_once 'views/client/home.php'; 
        break;

    case '/login':
        $authController->login();
        break;

    case '/register':
        $authController->register();
        break;

    case '/logout':
        $authController->logout();
        break;

    case '/admin/dashboard':
        // Kiểm tra quyền Admin trước khi cho phép vào [cite: 53, 73]
        Auth::requireAdmin(); 
        require_once 'views/admin/dashboard.php';
        break;

    default:
        // Trang lỗi 404
        http_response_code(404);
        echo "404 - Trang không tồn tại";
        break;
}