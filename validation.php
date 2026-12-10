<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';

if (empty($_SESSION['panier'])) {
    header('Location: panier.php');
    exit();
}

// Pré-remplit le formulaire si l'utilisateur est connecté
$nom = '';
$email = '';
if (est_connecte()) {
    $requete = $pdo->prepare("SELECT nom, prenom, email FROM utilisateurs WHERE id = :id");
    $requete->execute(['id' => $_SESSION['utilisateur_id']]);
    $utilisateur = $requete->fetch();
    $nom = $utilisateur['prenom'] . ' ' . $utilisateur['nom'];
    $email = $utilisateur['email'];
}

$titre = 'Livraison';
$etape = 2;
include 'includes/header.php';
?>

<div class="conteneur page page-etroite">
    <?php include 'includes/etapes_commande.php'; ?>
    <h1 class="titre-page">Livraison</h1>
    <p class="texte-gris">Où devons-nous livrer votre commande ?</p>

    <form action="recapitulatif.php" method="post" class="formulaire carte-formulaire">
        <div class="champ">
            <label for="nom">Nom complet</label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
        </div>
        <div class="champ">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </div>
        <div class="champ">
            <label for="adresse">Adresse de livraison</label>
            <textarea id="adresse" name="adresse" rows="3" placeholder="N° et rue, code postal, ville" required></textarea>
        </div>
        <button type="submit" class="btn btn-noir btn-large btn-plein-largeur">Continuer vers le récapitulatif</button>
    </form>
    <a href="panier.php" class="lien-retour">← Retour au panier</a>
</div>

<?php include 'includes/footer.php'; ?>
