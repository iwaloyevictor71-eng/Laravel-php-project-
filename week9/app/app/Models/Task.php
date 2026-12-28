<?php

class Task
{
    public function __construct(
        public string $title,
        public string $description,
        public string $status = 'pending'
    ) {
    }
}
