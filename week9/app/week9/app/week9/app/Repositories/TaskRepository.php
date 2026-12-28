<?php

require_once __DIR__ . '/../Contracts/TaskRepositoryInterface.php';

class TaskRepository implements TaskRepositoryInterface
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findById(int $id)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM tasks WHERE id = ?"
        );
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM tasks");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO tasks (title, description, status)
             VALUES (?, ?, ?)"
        );

        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['status']
        ]);
    }

    public function update(int $id, array $data)
    {
        $stmt = $this->db->prepare(
            "UPDATE tasks SET title = ?, description = ?, status = ?
             WHERE id = ?"
        );

        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['status'],
            $id
        ]);
    }

    public function delete(int $id)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM tasks WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}
