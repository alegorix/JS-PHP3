<?php
// Connexion à la base de données
try {
    $pdo = new PDO('mysql:host=localhost;dbname=js;charset=utf8', 'root', 'root');
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

// Récupération du terme de recherche
$query = isset($_GET['q']) ? $_GET['q'] : '';

if (!empty($query)) {
    // Requête préparée pour éviter les injections SQL
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE nom LIKE ? LIMIT 10");
    $stmt->execute(["%$query%"]);
    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $resultats = [];
}

// On renvoie les données proprement en JSON
header('Content-Type: application/json');
echo json_encode($resultats);