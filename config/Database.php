<?php
namespace Config;

use PDO;
use PDOException;

class Database {
 
    private $host = 'localhost';
    private $db_name = 'api_db';
    private $username = 'root'; 
    private $password = '';     
    public $conn;

    public function getConnection(): ?PDO {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8mb4");
        } catch (PDOException $exception) {
           
            echo json_encode(["message" => "Connection error: " . $exception->getMessage()]);
            http_response_code(500); 
            exit();
        }
        return $this->conn;
    }
}
?>