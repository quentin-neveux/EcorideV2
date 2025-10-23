<?php
class HomeController
{
    public function index(): void
    {
        $title = "Accueil | EcoRide";
        require __DIR__ . '/../views/contact.php';
    }
}
