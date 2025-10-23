<?php
require_once __DIR__ . '/../models/Trajet.php';

class RechercheController
{
    public function index()
    {
        $trajetModel = new Trajet();
        $trajets = [];

        if (!empty($_GET['ville_depart']) || !empty($_GET['ville_arrivee']) || !empty($_GET['date_depart'])) {
            $villeDepart = $_GET['ville_depart'] ?? null;
            $villeArrivee = $_GET['ville_arrivee'] ?? null;
            $dateDepart = $_GET['date_depart'] ?? null;

            $trajets = $trajetModel->searchTrajets($villeDepart, $villeArrivee, $dateDepart);
        }
            // Si aucune recherche n’a été faite, on redirige vers la page d’accueil
        if (empty($_GET['ville_depart']) && empty($_GET['ville_arrivee']) && empty($_GET['date_depart'])) {
        header("Location: index.php?page=covoiturer");
        exit;
    }
        require __DIR__ . '/../views/recherche.php';
    }
}
