<?php
require __DIR__ . "/../vendor/autoload.php";
use Dotenv\Dotenv;
$dotenv= Dotenv::createImmutable(__DIR__. "/../");
$dotenv->load();
define("APP_ENV", $_ENV['APP_ENV'] ?? "development");
define('APP_NAME', $_ENV['APP_NAME'] ?? "gestion_stock");
define('APP_URL', $_ENV['APP_URL'] ?? "http://GestionStock/src.test/public");
define('ROOT_PATH', dirname(__DIR__));
define('VIEWS_PATH', ROOT_PATH . '/views');
define('DB_PORT', $_ENV['DB_PORT'] ?? "3306");


define('DB_HOST', $_ENV['DB_HOST'] ?? "localhost");
define('DB_NAME', $_ENV['DB_NAME'] ?? "gestionstock");
define('DB_USER', $_ENV['DB_USER'] ?? "postgres");
define('DB_PASSWORD', $_ENV['DB_PASSWORD'] ?? "Dia123@");
