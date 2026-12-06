<?php

require_once __DIR__ . '/../models/ProductDAO.php';

class HomeController
{
    public function index(): void
    {
        $featuredProducts = (new ProductDAO())->getThreeRandomActiveProducts(3, 0);
        $includeBootstrap = true;
        $includeHomeStyles = true;
        $view = __DIR__ . '/../views/home/Home.php';
        require __DIR__ . '/../views/Main.php';
    }
}
