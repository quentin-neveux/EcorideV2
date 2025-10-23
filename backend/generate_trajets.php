<?php
require_once 'config/database.php'; // adapte le chemin si nécessaire

echo "=== Génération de la base EcoRide ===\n\n";

$db = Database::getInstance()->getConnection();

// --- CONFIGURATION ---
$nbUtilisateurs = 300;
$nbVehicules    = 300;
$nbTrajets      = 10000;

// --- LISTES DE BASE ---
$prenoms = ["Alice", "Karim", "Sophie", "Julien", "Laura", "Nicolas", "Emma", "Lucas", "Chloé", "Thomas", "Léa", "Hugo", "Manon", "Gabriel", "Camille", "Sarah", "Antoine", "Marie", "Nathan", "Elisa"];
$noms = ["Dupont", "Martin", "Bernard", "Robert", "Durand", "Moreau", "Simon", "Laurent", "Lefebvre", "Girard", "Andre", "Lemoine", "Marchand", "Blanc", "Guillaume", "Faure", "Chevalier", "Lopez", "Barbier", "Renard"];

$villes = ["Paris","Lyon","Marseille","Toulouse","Bordeaux","Lille","Nantes","Strasbourg","Montpellier","Nice",
           "Grenoble","Rouen","Reims","Tours","Amiens","Clermont-Ferrand","Annecy","Dijon","Metz","Avignon",
           "Limoges","Brest","Poitiers","Orléans","Nancy","Caen","La Rochelle","Angers","Bayonne","Pau",
           "Troyes","Chambéry","Colmar","Perpignan","Le Havre","Besançon","Saint-Étienne","Ajaccio","Calais","Blois",
           "Valence","Vannes","Tarbes","Nîmes","Mulhouse","Brive","Arles","Albi","Cannes","Lorient",
           "Gap","Cognac","Narbonne","Dieppe","Evreux","Mâcon","Nevers","Saint-Malo","Biarritz","Périgueux",
           "Belfort","Mende","Toulon","Bayonne","Bourg-en-Bresse","Épinal","Chalon-sur-Saône","Dax","Draguignan","Le Mans",
           "Beauvais","Châteauroux","Sète","Pontarlier","Charleville-Mézières","Aix-en-Provence","Cahors","Laval","Niort","Montluçon"];

$vehicules = [
    ["Peugeot", "208"], ["Renault", "Clio"], ["Tesla", "Model 3"], ["Volkswagen", "Golf"], ["Citroën", "C3"],
    ["Toyota", "Yaris"], ["Dacia", "Sandero"], ["Ford", "Focus"], ["BMW", "i3"], ["Fiat", "500"],
    ["Kia", "Niro"], ["Hyundai", "Ioniq"], ["Seat", "Ibiza"], ["Audi", "A3"], ["Mercedes", "Classe A"],
    ["Nissan", "Leaf"], ["Opel", "Corsa"], ["Skoda", "Octavia"], ["Mini", "Cooper"], ["Suzuki", "Swift"]
];

$descriptions = [
    "Départ matinal, ambiance tranquille.",
    "Voiture électrique, silencieuse et propre.",
    "Pause café prévue sur le trajet.",
    "Petit chien à bord, sympa et calme.",
    "Climatisation et musique douce.",
    "Covoiturage régulier du lundi au vendredi.",
    "Voiture spacieuse, bagages bienvenus.",
    "Trajet rapide, pas de détour.",
    "Conducteur expérimenté, bonne humeur garantie.",
    "Siège enfant disponible sur demande."
];

// --- FONCTIONS UTILES ---
function randomDate($start, $end) {
    return date('Y-m-d H:i:s', mt_rand(strtotime($start), strtotime($end)));
}

// --- INSERT UTILISATEURS ---
echo "Insertion des utilisateurs...\n";
$stmt = $db->prepare("INSERT INTO utilisateurs (prenom, nom, email, telephone, mot_de_passe) VALUES (?, ?, ?, ?, ?)");
for ($i = 1; $i <= $nbUtilisateurs; $i++) {
    $prenom = $prenoms[array_rand($prenoms)];
    $nom = $noms[array_rand($noms)];
    $email = strtolower($prenom . "." . $nom . $i . "@ecoride.com");
    $tel = "+33" . rand(600000000, 799999999);
    $pass = password_hash("password" . $i, PASSWORD_DEFAULT);
    $stmt->execute([$prenom, $nom, $email, $tel, $pass]);
}
echo "→ $nbUtilisateurs utilisateurs insérés.\n\n";

// --- INSERT VEHICULES ---
echo "Insertion des véhicules...\n";
$stmt = $db->prepare("INSERT INTO vehicules (utilisateur_id, marque, modele, annee, couleur, immatriculation, places_disponibles)
                      VALUES (?, ?, ?, ?, ?, ?, ?)");
for ($i = 1; $i <= $nbVehicules; $i++) {
    [$marque, $modele] = $vehicules[array_rand($vehicules)];
    $annee = rand(2015, 2025);
    $couleur = ["bleu", "gris", "noir", "blanc", "rouge", "vert"][array_rand(["bleu", "gris", "noir", "blanc", "rouge", "vert"])];
    $immat = strtoupper(substr($marque, 0, 2)) . rand(100, 999) . strtoupper(substr($modele, 0, 2)) . rand(10, 99);
    $places = rand(1, 5);
    $user_id = rand(1, $nbUtilisateurs);
    $stmt->execute([$user_id, $marque, $modele, $annee, $couleur, $immat, $places]);
}
echo "→ $nbVehicules véhicules insérés.\n\n";

// --- INSERT TRAJETS ---
echo "Insertion des trajets...\n";
$stmt = $db->prepare("INSERT INTO trajets (conducteur_id, vehicule_id, ville_depart, ville_arrivee, date_depart, prix, places_disponibles, description)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

for ($i = 1; $i <= $nbTrajets; $i++) {
    $villeDepart = $villes[array_rand($villes)];
    do {
        $villeArrivee = $villes[array_rand($villes)];
    } while ($villeArrivee === $villeDepart);

    $conducteur_id = rand(1, $nbUtilisateurs);
    $vehicule_id = rand(1, $nbVehicules);
    $date = randomDate("2025-10-01", "2026-03-31");
    $prix = rand(5, 60) + (rand(0, 99) / 100);
    $places = rand(1, 4);
    $desc = $descriptions[array_rand($descriptions)];

    $stmt->execute([$conducteur_id, $vehicule_id, $villeDepart, $villeArrivee, $date, $prix, $places, $desc]);

    if ($i % 500 === 0) {
        echo "→ $i trajets générés...\n";
    }
}
echo "\n✅ Génération terminée : $nbTrajets trajets créés.\n";
