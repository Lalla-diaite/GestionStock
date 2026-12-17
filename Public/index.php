<?php
require_once __DIR__ . "/../Config/config.php";

use App\Controllers\AuthController;
use App\Controllers\CategorieController;
use App\Controllers\ProduitController;

$requestUri = $_SERVER['REQUEST_URI'];
$scriptname = dirname($_SERVER['SCRIPT_NAME']);
$requestMethod = $_SERVER['REQUEST_METHOD'];
$url = str_replace($scriptname, "", $requestUri);
$url = trim($url, "/");
$url = strtok($url, '?');
$auth = new AuthController();
$cat = new CategorieController();
$prod = new ProduitController();
switch ($url) {
    case '':
    case 'home':
        require_once __DIR__ . "/../Views/index.php";
        break;
    case 'register':

        if ($requestMethod === "POST") {
            $auth->register();
        }
        if ($requestMethod === "GET") {
            $auth->showRegisterForm();
        }
        break;
    case 'login':

        if ($requestMethod === "POST") {
            $auth->login();
        }
        $auth->showLoginForm();
        break;
    case 'formcat':
        // var_dump($cat);
        // die("ici");
        if ($requestMethod === "POST") {
            $cat->create();
        }
        if ($requestMethod === "GET") {
            $cat->showCategorieform();
        }
        break;
    case 'listcat':
        if ($requestMethod === "GET") {
            $cat->findAllCat();
        }
        break;
    case 'edit':
        if ($requestMethod === "POST") {
            $cat->update();
        }
        if ($requestMethod === "GET") {
            $cat->editCategorieform();
        }
        break;
    case 'delete':

        if ($requestMethod === "POST") {
            $cat->delete();
        }
        break;
    case 'formprod':
        if ($requestMethod === "POST") {
            $prod->create();
        }
        if ($requestMethod === "GET") {
            $prod->showRegisterform();
        }
        break;
    case 'listprod':
        if ($requestMethod === "GET") {
            $prod->findAll();
        }
        break;
    case 'editprod':
        if ($requestMethod === "POST") {
            $prod->Update();
        }
        if ($requestMethod === "GET") {
            $prod->showEditform();
        }
        break;
    case 'deleteprod':
        if ($requestMethod === "POST") {
            $prod->delete();
        }
        break;
    case 'propos':
        if ($requestMethod === "GET") {
            $auth->showProposForm();
        }
        break;
    default:
        http_response_code(404);
        echo "page note found";
        break;
}
