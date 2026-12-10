<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';
exiger_admin();

// READ : liste de tous les produits
$produits = $pdo->query("SELECT * FROM produits ORDER BY marque, nom")->fetchAll();

$titre = 'Gestion des produits';
include 'includes/header.php';
?>

<div class="conteneur page">
    <div class="admin-entete">
        <div>
            <p class="surtitre">Administration</p>
            <h1 class="titre-page">Gestion des produits</h1>
            <p class="texte-gris"><?= count($produits) ?> produits en ligne</p>
        </div>
        <a href="admin_ajouter_produit.php" class="btn btn-noir">+ Ajouter un produit</a>
    </div>

    <div class="tableau-conteneur">
        <table class="tableau-admin">
            <thead>
            <tr>
                <th>Produit</th>
                <th>Marque</th>
                <th>Prix</th>
                <th class="a-droite">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($produits as $produit): ?>
                <tr>
                    <td>
                        <div class="admin-produit">
                            <img src="<?= image_produit($produit['image']) ?>" alt="">
                            <div>
                                <strong><?= htmlspecialchars($produit['nom']) ?></strong>
                                <span>Réf. <?= $produit['id'] ?></span>
                            </div>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($produit['marque']) ?></td>
                    <td><?= prix($produit['prix']) ?></td>
                    <td class="a-droite">
                        <div class="actions">
                            <a href="produit.php?id=<?= $produit['id'] ?>" class="lien-souligne">Voir</a>
                            <a href="admin_modifier_produit.php?id=<?= $produit['id'] ?>" class="btn btn-petit btn-contour">Modifier</a>
                            <form action="admin_supprimer_produit.php" method="post" onsubmit="return confirm('Supprimer ce produit ? Cette action est irréversible.');">
                                <input type="hidden" name="id" value="<?= $produit['id'] ?>">
                                <button type="submit" class="btn btn-petit btn-danger">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
