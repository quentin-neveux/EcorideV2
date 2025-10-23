<?php
// backend/api/trajets-search.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../../app/models/Trajet.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $villeDepart = $_GET['ville_depart'] ?? null;
    $villeArrivee = $_GET['ville_arrivee'] ?? null;
    $dateDepart = $_GET['date_depart'] ?? null;
    $nbPassagers = $_GET['passagers'] ?? null;

    $trajetModel = new Trajet();
    $trajets = $trajetModel->searchTrajets($villeDepart, $villeArrivee, $dateDepart);

    // Filtre passagers côté serveur si tu veux :
    if ($nbPassagers) {
        $trajets = array_filter($trajets, fn($t) => $t['places_disponibles'] >= $nbPassagers);
    }

    echo json_encode(array_values($trajets));
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
