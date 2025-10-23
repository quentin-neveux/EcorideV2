<?php
class ProfilController
{
    public function index(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /connexion');
            exit;
        }

        $title = "Mon profil | EcoRide";
        require __DIR__ . '/../views/profil.php';
    }
}
