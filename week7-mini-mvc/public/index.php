<?php

require_once __DIR__ . '/../core/Request.php';
require_once __DIR__ . '/../core/Response.php';
require_once __DIR__ . '/../core/View.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Router.php';

require_once __DIR__ . '/../app/Controllers/HomeController.php';

use Core\Request;

$request = new Request();

require_once __DIR__ . '/../routes/web.php';

$router->dispatch($request);
