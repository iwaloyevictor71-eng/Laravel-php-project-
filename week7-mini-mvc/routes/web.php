<?php

use Core\Router;
use App\Controllers\HomeController;

$router = new Router();

$homeController = new HomeController();

$router->get('/', [$homeController, 'index']);
