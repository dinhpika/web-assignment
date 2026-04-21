<?php
session_start();
require_once 'app/core/Database.php';
require_once 'app/core/Auth.php';
require_once 'app/models/UserModel.php';
require_once 'app/controllers/AuthController.php';
require_once 'app/controllers/UserController.php';

$db = (new Database())->getConnection();
$userModel = new UserModel($db);
$authController = new AuthController($userModel);
$userController = new UserController($db);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = '/BTL%20WEB'; // Cập nhật base path nếu ứng dụng không nằm ở root
if (strpos($path, $basePath) === 0) { $path = substr($path, strlen($basePath)); }
if ($path === '' || $path === '/index.php') { $path = '/'; }

switch ($path) {
    case '/':
    case '/home':
        require_once 'views/client/home.php';
        break;
    case '/login':
        $authController->login();
        break;
    case '/register':
        $authController->register();
        break;
    case '/profile':
        $userController->profile();
        break;
    case '/update-profile':
        $userController->updateProfile();
        break;
    case '/logout':
        $authController->logout();
        break;
    default:
        http_response_code(404);
        echo "404 - Not Found";
        break;
}