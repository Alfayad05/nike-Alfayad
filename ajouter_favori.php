<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';
exiger_connexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$utilisateur_id = $_SESSION['utilisateur_id'];
$produit_id = (int) $_POST['produit_id'];

// Vérifie si le produit est déjà dans les favoris
$requete = $pdo->prepare("SELECT id FROM favoris WHERE utilisateur_id = :utilisateur_id AND produit_id = :produit_id");
$requete->execute(['utilisateur_id' => $utilisateur_id, 'produit_id' => $produit_id]);

if ($requete->fetch() === false) {
    // CREATE : ajoute le produit aux favoris
    $ajout = $pdo->prepare("INSERT INTO favoris (utilisateur_id, produit_id) VALUES (:utilisateur_id, :produit_id)");
    $ajout->execute(['utilisateur_id' => $utilisateur_id, 'produit_id' => $produit_id]);
    message_flash('Produit ajouté à vos favoris.');
} else {
    message_flash('Ce produit est déjà dans vos favoris.', 'info');
}

header('Location: produit.php?id=' . $produit_id);
exit();
