
<?php

namespace App\Config;

use PDO;
use PDOException;

class Database
{
    private string $host = "localhost";
    private string $dbname = "task_management";
    private string $username = "root";
    private string $password = "";

    public function connect(): ?PDO
    {
        try {
            $conn = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $conn;

        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
}

