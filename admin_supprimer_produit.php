<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';
exiger_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];

    // DELETE : suppression du produit (ses favoris partent avec, grâce à ON DELETE CASCADE)
    $requete = $pdo->prepare("DELETE FROM produits WHERE id = :id");
    $requete->execute(['id' => $id]);

    message_flash('Le produit a été supprimé.');
}

header('Location: admin_produits.php');
exit();
