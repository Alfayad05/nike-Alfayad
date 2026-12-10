<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';

// Il faut venir du formulaire de livraison, avec un panier rempli
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['panier'])) {
    header('Location: panier.php');
    exit();
}

// Garde les informations de livraison pour la page de confirmation
$_SESSION['commande'] = [
    'nom' => trim($_POST['nom']),
    'email' => trim($_POST['email']),
    'adresse' => trim($_POST['adresse'])
];

// Récupération des produits du panier
$ids = implode(',', array_map('intval', $_SESSION['panier']));
$produits = $pdo->query("SELECT * FROM produits WHERE id IN ($ids)")->fetchAll();
$total = array_sum(array_column($produits, 'prix'));

$titre = 'Récapitulatif';
$etape = 3;
include 'includes/header.php';
?>

<div class="conteneur page">
    <?php include 'includes/etapes_commande.php'; ?>
    <h1 class="titre-page">Récapitulatif</h1>

    <div class="panier-grille">
        <section>
            <div class="carte-formulaire">
                <h2>Livraison</h2>
                <p><strong><?= htmlspecialchars($_SESSION['commande']['nom']) ?></strong></p>
                <p class="texte-gris"><?= htmlspecialchars($_SESSION['commande']['email']) ?></p>
                <p><?= nl2br(htmlspecialchars($_SESSION['commande']['adresse'])) ?></p>
                <a href="validation.php" class="lien-souligne">Modifier</a>
            </div>

            <div class="panier-articles">
                <?php foreach ($produits as $produit): ?>
                    <article class="ligne-panier">
                        <div class="ligne-panier-image">
                            <img src="<?= image_produit($produit['image']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
                        </div>
                        <div class="ligne-panier-infos">
                            <p class="carte-marque"><?= htmlspecialchars($produit['marque']) ?></p>
                            <h3><?= htmlspecialchars($produit['nom']) ?></h3>
                            <p class="texte-gris">Quantité : 1</p>
                        </div>
                        <p class="ligne-panier-prix"><?= prix($produit['prix']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <aside class="recap-box">
            <h2>Total de la commande</h2>
            <div class="recap-ligne"><span>Sous-total</span><span><?= prix($total) ?></span></div>
            <div class="recap-ligne"><span>Livraison</span><span>Offerte</span></div>
            <div class="recap-ligne recap-total"><span>Total</span><span><?= prix($total) ?></span></div>
            <form action="confirmation.php" method="post">
                <button type="submit" class="btn btn-noir btn-large btn-plein-largeur">Confirmer la commande</button>
            </form>
        </aside>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
