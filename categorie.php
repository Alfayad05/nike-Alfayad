<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';

// Marque choisie (vide = toutes les marques)
$marque = $_GET['marque'] ?? '';
if ($marque !== '' && !in_array($marque, MARQUES)) {
    header('Location: categorie.php');
    exit();
}

// Tri choisi : seules ces valeurs sont acceptées
$tris = [
    'nouveautes' => 'id DESC',
    'prix_croissant' => 'prix ASC',
    'prix_decroissant' => 'prix DESC',
    'nom' => 'nom ASC'
];
$tri = $_GET['tri'] ?? 'nouveautes';
if (!isset($tris[$tri])) {
    $tri = 'nouveautes';
}

// READ : produits de la marque (ou tous les produits)
if ($marque === '') {
    $produits = $pdo->query("SELECT * FROM produits ORDER BY " . $tris[$tri])->fetchAll();
} else {
    $requete = $pdo->prepare("SELECT * FROM produits WHERE marque = :marque ORDER BY " . $tris[$tri]);
    $requete->execute(['marque' => $marque]);
    $produits = $requete->fetchAll();
}

$titre = $marque === '' ? 'Toutes les chaussures' : $marque;
include 'includes/header.php';
?>

<div class="conteneur page">
    <nav class="fil-ariane">
        <a href="index.php">Accueil</a> / <span><?= htmlspecialchars($titre) ?></span>
    </nav>

    <div class="catalogue-entete">
        <div>
            <h1 class="titre-page"><?= htmlspecialchars($titre) ?></h1>
            <p class="texte-gris"><?= count($produits) ?> modèle<?= count($produits) > 1 ? 's' : '' ?></p>
        </div>
        <form method="get" class="tri">
            <?php if ($marque !== ''): ?>
                <input type="hidden" name="marque" value="<?= htmlspecialchars($marque) ?>">
            <?php endif; ?>
            <label for="tri">Trier par</label>
            <select id="tri" name="tri" onchange="this.form.submit()">
                <option value="nouveautes" <?= $tri === 'nouveautes' ? 'selected' : '' ?>>Nouveautés</option>
                <option value="prix_croissant" <?= $tri === 'prix_croissant' ? 'selected' : '' ?>>Prix croissant</option>
                <option value="prix_decroissant" <?= $tri === 'prix_decroissant' ? 'selected' : '' ?>>Prix décroissant</option>
                <option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>Nom (A à Z)</option>
            </select>
        </form>
    </div>

    <div class="filtres">
        <a href="categorie.php" class="filtre <?= $marque === '' ? 'actif' : '' ?>">Toutes</a>
        <?php foreach (MARQUES as $une_marque): ?>
            <a href="categorie.php?marque=<?= urlencode($une_marque) ?>"
               class="filtre <?= $marque === $une_marque ? 'actif' : '' ?>"><?= $une_marque ?></a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($produits)): ?>
        <div class="etat-vide">
            <h2>Aucun produit pour le moment</h2>
            <p>Revenez bientôt, de nouveaux modèles arrivent.</p>
        </div>
    <?php else: ?>
        <div class="grille-produits">
            <?php foreach ($produits as $produit): ?>
                <?php include 'includes/carte_produit.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
