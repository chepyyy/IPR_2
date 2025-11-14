<?php
namespace Config;

use PDO;

class Auth {
    private $conn;
    private $table_name = "api_keys";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function authenticate(): bool {
        $headers = getallheaders();
        $apiKeyFromClient = $headers['X-API-Key'] ?? null;

        if (empty($apiKeyFromClient)) {
            http_response_code(401); 
            echo json_encode(["message" => "API Key is missing."]);
            return false;
        }

        
        $query = "SELECT api_key FROM " . $this->table_name . " WHERE is_active = TRUE";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $isAuthenticated = false;
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if (password_verify($apiKeyFromClient, $row['api_key'])) {
                $isAuthenticated = true;
                break; 
            }
        }

        if ($isAuthenticated) {
            return true;
        }

        http_response_code(401); 
        echo json_encode(["message" => "Invalid or inactive API Key."]);
        return false;
    }

    
    public static function hashApiKey(string $plainApiKey): string {
        return password_hash($plainApiKey, PASSWORD_BCRYPT);
    }
}
?>