<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';

// READ : le produit demandé
$id = (int) ($_GET['id'] ?? 0);
$requete = $pdo->prepare("SELECT * FROM produits WHERE id = :id");
$requete->execute(['id' => $id]);
$produit = $requete->fetch();

if (!$produit) {
    message_flash('Ce produit n\'existe pas ou n\'est plus disponible.', 'erreur');
    header('Location: categorie.php');
    exit();
}

// Le produit est-il dans les favoris de l'utilisateur connecté ?
$est_favori = false;
if (est_connecte()) {
    $requete = $pdo->prepare("SELECT id FROM favoris WHERE utilisateur_id = :utilisateur_id AND produit_id = :produit_id");
    $requete->execute(['utilisateur_id' => $_SESSION['utilisateur_id'], 'produit_id' => $id]);
    $est_favori = $requete->fetch() !== false;
}

$dans_le_panier = in_array($produit['id'], $_SESSION['panier'] ?? []);

// Autres modèles de la même marque
$requete = $pdo->prepare("SELECT * FROM produits WHERE marque = :marque AND id != :id ORDER BY RAND() LIMIT 4");
$requete->execute(['marque' => $produit['marque'], 'id' => $id]);
$similaires = $requete->fetchAll();

$titre = $produit['nom'];
include 'includes/header.php';
?>

<div class="conteneur page">
    <nav class="fil-ariane">
        <a href="index.php">Accueil</a> /
        <a href="categorie.php?marque=<?= urlencode($produit['marque']) ?>"><?= htmlspecialchars($produit['marque']) ?></a> /
        <span><?= htmlspecialchars($produit['nom']) ?></span>
    </nav>

    <section class="fiche-produit">
        <div class="fiche-image">
            <img src="<?= image_produit($produit['image']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
        </div>

        <div class="fiche-infos">
            <p class="carte-marque"><?= htmlspecialchars($produit['marque']) ?></p>
            <h1><?= htmlspecialchars($produit['nom']) ?></h1>
            <p class="fiche-prix"><?= prix($produit['prix']) ?></p>
            <p class="fiche-description"><?= htmlspecialchars($produit['description']) ?></p>

            <div class="fiche-boutons">
                <?php if ($dans_le_panier): ?>
                    <a href="panier.php" class="btn btn-noir btn-large btn-plein-largeur">Déjà dans le panier · Voir le panier</a>
                <?php else: ?>
                    <form action="panier.php" method="post">
                        <input type="hidden" name="action" value="ajouter">
                        <input type="hidden" name="id" value="<?= $produit['id'] ?>">
                        <button type="submit" class="btn btn-noir btn-large btn-plein-largeur">Ajouter au panier</button>
                    </form>
                <?php endif; ?>

                <?php if (!est_connecte()): ?>
                    <a href="connexion.php" class="btn btn-contour btn-large btn-plein-largeur">♡ Connectez-vous pour l'ajouter aux favoris</a>
                <?php elseif ($est_favori): ?>
                    <form action="retirer_favori.php" method="post">
                        <input type="hidden" name="produit_id" value="<?= $produit['id'] ?>">
                        <input type="hidden" name="retour" value="produit">
                        <button type="submit" class="btn btn-contour btn-large btn-plein-largeur">♥ Retirer des favoris</button>
                    </form>
                <?php else: ?>
                    <form action="ajouter_favori.php" method="post">
                        <input type="hidden" name="produit_id" value="<?= $produit['id'] ?>">
                        <button type="submit" class="btn btn-contour btn-large btn-plein-largeur">♡ Ajouter aux favoris</button>
                    </form>
                <?php endif; ?>
            </div>

            <ul class="fiche-avantages">
                <li><strong>Livraison offerte</strong> sur toutes les commandes</li>
                <li><strong>Retours gratuits</strong> sous 30 jours</li>
                <li><strong>Paiement sécurisé</strong></li>
            </ul>

            <?php if (est_admin()): ?>
                <a href="admin_modifier_produit.php?id=<?= $produit['id'] ?>" class="lien-souligne">Modifier ce produit (admin)</a>
            <?php endif; ?>
        </div>
    </section>

    <?php if (!empty($similaires)): ?>
        <section class="section">
            <div class="section-entete">
                <h2 class="titre-section">Vous aimerez aussi</h2>
                <a href="categorie.php?marque=<?= urlencode($produit['marque']) ?>" class="lien-souligne">Tout <?= htmlspecialchars($produit['marque']) ?></a>
            </div>
            <div class="grille-produits">
                <?php foreach ($similaires as $produit): ?>
                    <?php include 'includes/carte_produit.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
