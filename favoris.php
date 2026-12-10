<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';
exiger_connexion();

// READ : favoris de l'utilisateur connecté
$requete = $pdo->prepare("
    SELECT p.*
    FROM favoris f
    JOIN produits p ON f.produit_id = p.id
    WHERE f.utilisateur_id = :utilisateur_id
    ORDER BY f.id DESC
");
$requete->execute(['utilisateur_id' => $_SESSION['utilisateur_id']]);
$favoris = $requete->fetchAll();

$titre = 'Mes favoris';
include 'includes/header.php';
?>

<div class="conteneur page">
    <h1 class="titre-page">Mes favoris</h1>
    <p class="texte-gris"><?= count($favoris) ?> article<?= count($favoris) > 1 ? 's' : '' ?></p>

    <?php if (empty($favoris)): ?>
        <div class="etat-vide">
            <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 20.5s-7.5-4.6-9.3-9.2C1.4 7.9 3.6 4.5 7.1 4.5c2 0 3.4 1.1 4.9 2.9 1.5-1.8 2.9-2.9 4.9-2.9 3.5 0 5.7 3.4 4.4 6.8-1.8 4.6-9.3 9.2-9.3 9.2z"/></svg>
            <h2>Aucun favori pour le moment</h2>
            <p>Ajoutez des chaussures à vos favoris depuis leur fiche produit pour les retrouver ici.</p>
            <a href="categorie.php" class="btn btn-noir">Découvrir les chaussures</a>
        </div>
    <?php else: ?>
        <div class="grille-produits">
            <?php foreach ($favoris as $produit): ?>
                <div class="favori">
                    <?php include 'includes/carte_produit.php'; ?>
                    <form action="retirer_favori.php" method="post">
                        <input type="hidden" name="produit_id" value="<?= $produit['id'] ?>">
                        <button type="submit" class="btn btn-petit btn-contour btn-plein-largeur">Retirer des favoris</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
