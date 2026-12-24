
<?php

namespace App\Controllers;

use App\Config\Database;
use PDO;

class TaskController
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    // Create a new task
    public function create(
        string $title,
        string $description,
        int $projectId,
        int $categoryId
    ): bool {
        $sql = "INSERT INTO tasks
                (title, description, project_id, category_id, status)
                VALUES (:title, :description, :project_id, :category_id, :status)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':project_id' => $projectId,
            ':category_id' => $categoryId,
            ':status' => 'Pending'
        ]);
    }

    // Get all tasks in a project
    public function getAll(int $projectId): array
    {
        $sql = "SELECT * FROM tasks
                WHERE project_id = :project_id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':project_id' => $projectId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update task status
    public function updateStatus(
        int $taskId,
        string $status
    ): bool {
        $allowedStatuses = [
            'Pending',
            'In Progress',
            'Completed'
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            return false;
        }

        $sql = "UPDATE tasks
                SET status = :status
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':id' => $taskId
        ]);
    }

    // Delete a task
    public function delete(int $taskId): bool
    {
        $sql = "DELETE FROM tasks WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $taskId
        ]);
    }
public function update(
    int $taskId,
    string $title,
    string $description,
    string $status
): bool {
    $allowedStatuses = [
        'Pending',
        'In Progress',
        'Completed'
    ];

    if (!in_array($status, $allowedStatuses, true)) {
        return false;
    }

    $sql = "UPDATE tasks
            SET title = :title,
                description = :description,
                status = :status
            WHERE id = :id";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        ':title' => $title,
        ':description' => $description,
        ':status' => $status,
        ':id' => $taskId
    ]);
}

}

