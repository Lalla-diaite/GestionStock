<?php

namespace App\Database;
use PDO;
use PDOException;
$hostname = "localhost";
$userName = "root";
$dbname = "gestion_stock";
$password = "";

class Database 
{

    private static ?Database $instance = null;
    private PDO $connexion;
    private string $host;
    private string $dbname;
    private string $port;
    private string $username;
    private string $password;


    public function __construct()
    {

        $this->host = DB_HOST;
        $this->dbname = DB_NAME;
        $this->username = DB_USER;
        $this->password = DB_PASSWORD;
        $this->port = DB_PORT;
    }
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    public function getConnexion(): PDO
    {
        try {
            $dsn = "mysql:dbname={$this->dbname};host={$this->host};port={$this->port} charset=utf8";
            $pdo = new PDO($dsn, $this->username, $this->password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("connexion echoue a la base de donnees" . $e->getMessage());
        }
        return $pdo;
    }
}
