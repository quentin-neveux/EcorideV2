<?php
// app/models/Trajet.php

require_once __DIR__ . '/../../backend/config/database.php';

class Trajet
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllTrajets(): array
    {
        $sql = "SELECT * FROM trajets ORDER BY date_depart ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTrajetById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM trajets WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    
    public function searchTrajets(?string $villeDepart, ?string $villeArrivee, ?string $dateDepart): array
{
    $sql = "
    SELECT 
        t.*,
        u.prenom AS conducteur_prenom,
        u.nom AS conducteur_nom,
        v.marque AS vehicule_marque,
        v.modele AS vehicule_modele,
        v.places_disponibles AS vehicule_places
    FROM trajets t
    JOIN utilisateurs u ON t.conducteur_id = u.id
    LEFT JOIN vehicules v ON t.vehicule_id = v.id
    WHERE 1=1
";


    $params = [];

    if (!empty($villeDepart)) {
        $sql .= " AND t.ville_depart LIKE :ville_depart";
        $params[':ville_depart'] = "%$villeDepart%";
    }

    if (!empty($villeArrivee)) {
        $sql .= " AND t.ville_arrivee LIKE :ville_arrivee";
        $params[':ville_arrivee'] = "%$villeArrivee%";
    }

    if (!empty($dateDepart)) {
        $sql .= " AND DATE(t.date_depart) = :date_depart";
        $params[':date_depart'] = $dateDepart;
    }

    $sql .= " ORDER BY t.date_depart ASC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}

