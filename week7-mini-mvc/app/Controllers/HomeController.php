<?php

namespace App\Controllers;

use Core\Controller;

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home', [
            'title' => 'Welcome to My Mini MVC Framework',
            'message' => 'My Week 7 PHP Project is working!'
        ]);
    }
}
