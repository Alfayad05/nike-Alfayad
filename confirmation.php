<?php
session_start();
require_once 'includes/functions.php';

// Il faut être passé par le récapitulatif
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['commande'])) {
    header('Location: index.php');
    exit();
}

$commande = $_SESSION['commande'];

// La commande est validée : on vide le panier
unset($_SESSION['panier'], $_SESSION['commande']);

$titre = 'Commande validée';
$etape = 4;
include 'includes/header.php';
?>

<div class="conteneur page page-etroite">
    <?php include 'includes/etapes_commande.php'; ?>
    <div class="etat-vide">
        <div class="coche">✓</div>
        <h1 class="titre-page">Merci <?= htmlspecialchars($commande['nom']) ?> !</h1>
        <p>Votre commande a été validée. Elle sera livrée à l'adresse suivante :</p>
        <p><strong><?= nl2br(htmlspecialchars($commande['adresse'])) ?></strong></p>
        <a href="index.php" class="btn btn-noir">Retour à l'accueil</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
