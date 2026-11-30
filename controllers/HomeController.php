<?php

class HomeController
{
    public function index(): void
    {
        $view = __DIR__ . '/../views/home/Home.php';
        require __DIR__ . '/../views/Main.php';
    }
}
