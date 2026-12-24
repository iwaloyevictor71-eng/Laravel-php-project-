
<?php

namespace App\Controllers;

use App\Config\Database;
use PDO;

class CategoryController
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function create(string $name): bool
    {
        $sql = "INSERT INTO categories (name) VALUES (:name)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name' => $name
        ]);
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM categories";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

public function delete(int $categoryId): bool
{
    $sql = "DELETE FROM categories WHERE id = :id";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        ':id' => $categoryId
    ]);
}


