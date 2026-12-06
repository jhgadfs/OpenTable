<?php

require_once __DIR__ . '/../models/OfferDAO.php';

class OfferController
{
    public function index(): void
    {
        $offers = (new OfferDAO())->getActiveDiscountOffers();
        $view = __DIR__ . '/../views/offers/index.php';
        require __DIR__ . '/../views/Main.php';
    }
}
