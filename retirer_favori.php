<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';
exiger_connexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: favoris.php');
    exit();
}

$produit_id = (int) $_POST['produit_id'];

// DELETE : retire le produit des favoris de l'utilisateur connecté
$requete = $pdo->prepare("DELETE FROM favoris WHERE utilisateur_id = :utilisateur_id AND produit_id = :produit_id");
$requete->execute(['utilisateur_id' => $_SESSION['utilisateur_id'], 'produit_id' => $produit_id]);

message_flash('Produit retiré de vos favoris.');

// Retour sur la page d'où vient la demande
if (($_POST['retour'] ?? '') === 'produit') {
    header('Location: produit.php?id=' . $produit_id);
} else {
    header('Location: favoris.php');
}
exit();
