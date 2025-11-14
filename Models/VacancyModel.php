<?php
namespace Models;

use PDO;

class VacancyModel {
    private $conn;
    private $table_name = "vacancies";

    public $id;
    public $title;
    public $description;
    public $requirements;
    public $salary_range;
    public $created_at;
    public $updated_at;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function read(): array {
        $query = "SELECT id, title, description, requirements, salary_range, created_at, updated_at FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readOne(): bool {
        $query = "SELECT id, title, description, requirements, salary_range, created_at, updated_at FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT); 
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->title = $row['title'];
            $this->description = $row['description'];
            $this->requirements = $row['requirements'];
            $this->salary_range = $row['salary_range'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }
        return false;
    }

    public function create(): bool {
        $query = "INSERT INTO " . $this->table_name . " (title, description, requirements, salary_range) VALUES (:title, :description, :requirements, :salary_range)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":title", htmlspecialchars(strip_tags($this->title)));
        $stmt->bindParam(":description", htmlspecialchars(strip_tags($this->description)));
        $stmt->bindParam(":requirements", htmlspecialchars(strip_tags($this->requirements)));
        $stmt->bindParam(":salary_range", htmlspecialchars(strip_tags($this->salary_range)));

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }


    public function update(): bool {
        $query = "UPDATE " . $this->table_name . " SET title = :title, description = :description, requirements = :requirements, salary_range = :salary_range WHERE id = :id";
        $stmt = $this->conn->prepare($query);

    
        $stmt->bindParam(":title", htmlspecialchars(strip_tags($this->title)));
        $stmt->bindParam(":description", htmlspecialchars(strip_tags($this->description)));
        $stmt->bindParam(":requirements", htmlspecialchars(strip_tags($this->requirements)));
        $stmt->bindParam(":salary_range", htmlspecialchars(strip_tags($this->salary_range)));
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT); 

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete vacancy
    public function delete(): bool {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

      
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT); 

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>