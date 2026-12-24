
<?php

namespace App\Models;

class Task
{
    private int $id;
    private string $title;
    private string $description;
    private string $status;
    private int $projectId;
    private int $categoryId;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $status,
        int $projectId,
        int $categoryId
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->status = $status;
        $this->projectId = $projectId;
        $this->categoryId = $categoryId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }
}

