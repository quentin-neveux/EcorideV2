<?php
require_once 'config/database.php'; // adapte le chemin si besoin
session_start();

// --- Connexion à la base ---
$pdo = Database::getInstance()->getConnection();

// --- Sécurisation des données reçues ---
$trajet_id = (int)($_POST['trajet_id'] ?? 0);
$nom       = trim($_POST['nom'] ?? '');
$message   = trim($_POST['message'] ?? '');
$user_id   = $_SESSION['user_id'] ?? null;

if ($trajet_id <= 0 || empty($nom) || !$user_id) {
    die("Erreur : données invalides.");
}

// --- Insertion dans la table réservations ---
$stmt = $pdo->prepare("
    INSERT INTO reservations (trajet_id, user_id, nom_passager, message, date_reservation)
    VALUES (:trajet_id, :user_id, :nom, :message, NOW())
");

$stmt->execute([
    ':trajet_id' => $trajet_id,
    ':user_id'   => $user_id,
    ':nom'       => $nom,
    ':message'   => $message
]);

// --- Redirection vers une page de confirmation ---
header("Location: ../index.php?page=reservation-success");
exit;
