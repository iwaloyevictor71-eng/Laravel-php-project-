
<?php

use App\Controllers\AuthController;
use App\Controllers\ProjectController;
use App\Controllers\TaskController;
use App\Controllers\CategoryController;

// Authentication routes
$routes = [
    'register' => [AuthController::class, 'register'],
    'projects' => [ProjectController::class, 'getAll'],
    'tasks' => [TaskController::class, 'getAll'],
    'categories' => [CategoryController::class, 'getAll']
'logout' => [\App\Controllers\LogoutController::class, 'logout'],
];




