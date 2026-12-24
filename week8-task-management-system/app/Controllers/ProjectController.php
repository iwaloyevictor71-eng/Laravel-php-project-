
<?php

namespace App\Controllers;

use App\Config\Database;
use PDO;

class ProjectController
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function create(
        string $name,
        string $description,
        int $userId
    ): bool {
        $sql = "INSERT INTO projects
                (name, description, user_id)
                VALUES (:name, :description, :user_id)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':user_id' => $userId
        ]);
    }

    public function getAll(int $userId): array
    {
        $sql = "SELECT * FROM projects WHERE user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

