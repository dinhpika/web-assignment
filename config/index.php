<?php
// 1. Khởi tạo session để quản lý đăng nhập (Thành viên, Admin) [cite: 48, 53]
session_start();

// 2. Định nghĩa các hằng số đường dẫn cơ bản
define('PATH_ROOT', dirname(__DIR__));
define('PATH_APP', PATH_ROOT . '/app');
define('PATH_VIEW', PATH_ROOT . '/views');

// 3. Tự động nạp (Autoload) các Class từ thư mục app/ [cite: 70]
spl_autoload_register(function ($className) {
    // Chuyển đổi Namespace hoặc ClassName thành đường dẫn file thực tế
    $file = PATH_APP . '/' . str_replace('\\', '/', $className) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

/**
 * 4. Simple Router (Điều hướng thủ công)
 * Giả sử URL có dạng: index.php?url=controller/method/params
 */
$url = isset($_GET['url']) ? explode('/', filter_var(trim($_GET['url'], '/'), FILTER_SANITIZE_URL)) : ['home'];

// Xác định Controller (Mặc định là HomeController)
$controllerName = ucfirst($url[0]) . 'Controller';
$controllerFile = PATH_APP . '/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    // Xác định Method (Action) trong Controller (Mặc định là index)
    $method = isset($url[1]) ? $url[1] : 'index';

    if (method_exists($controller, $method)) {
        // Cắt bỏ phần controller và method để lấy tham số còn lại
        unset($url[0], $url[1]);
        $params = $url ? array_values($url) : [];

        // Gọi method với các tham số tương ứng
        call_user_func_array([$controller, $method], $params);
    } else {
        die("Phương thức $method không tồn tại trong $controllerName.");
    }
} else {
    // Trang 404 nếu không tìm thấy Controller
    http_response_code(404);
    echo "Trang không tồn tại (404 Not Found).";
}