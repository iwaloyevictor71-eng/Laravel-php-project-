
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

    // Create a new project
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

    // Get all projects belonging to a user
    public function getAll(int $userId): array
    {
        $sql = "SELECT * FROM projects
                WHERE user_id = :user_id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Delete a project
    public function delete(int $projectId, int $userId): bool
    {
        $sql = "DELETE FROM projects
                WHERE id = :id AND user_id = :user_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $projectId,
            ':user_id' => $userId
        ]);
    
public function update(
    int $projectId,
    string $name,
    string $description,
    int $userId
): bool {
    $sql = "UPDATE projects
            SET name = :name,
                description = :description
            WHERE id = :id AND user_id = :user_id";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        ':name' => $name,
        ':description' => $description,
        ':id' => $projectId,
        ':user_id' => $userId
    ]);
}



