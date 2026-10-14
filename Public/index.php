<?php
require_once __DIR__ . "/../Config/config.php";
use App\Controllers\AuthController;

$requestUri = $_SERVER['REQUEST_URI'];
$scriptname = dirname($_SERVER['SCRIPT_NAME']);
$requestMethod = $_SERVER['REQUEST_METHOD'];
$url=str_replace($scriptname,"",$requestUri);
$url = trim($url, "/");
$url = strtok($url, '?');
switch ($url) {
    case '':
    case 'home':
        require_once __DIR__ . "/../Views/index.php";
        break;
    case 'register':
        $auth = new AuthController();
        if ($requestMethod === "POST") {
            $auth->register();
        }
        if ($requestMethod==="GET"){
            $auth->showRegisterForm();
        }
        break;
    case 'login':
        $auth = new AuthController();
        if ($requestMethod === "POST") {
            $auth->login();
        }
        $auth->showLoginForm();
        break;
    default:
        http_response_code(404);
        echo "page note found";
        break;
}
