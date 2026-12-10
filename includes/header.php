<?php
// Page actuelle, pour souligner le bon lien du menu
$page_actuelle = basename($_SERVER['PHP_SELF']);
$marque_actuelle = $_GET['marque'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre) ?> | <?= NOM_BOUTIQUE ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<div class="bandeau-promo">
    Livraison et retours offerts &nbsp;·&nbsp; Paiement sécurisé &nbsp;·&nbsp; Les plus grandes marques au même endroit
</div>

<header class="site-header">
    <div class="conteneur header-interieur">
        <a href="index.php" class="logo"><?= NOM_BOUTIQUE ?><span>.</span></a>

        <nav class="nav-principale">
            <a href="categorie.php" class="<?= $page_actuelle === 'categorie.php' && $marque_actuelle === '' ? 'actif' : '' ?>">Tout voir</a>
            <?php foreach (MARQUES as $lien_marque): ?>
                <a href="categorie.php?marque=<?= urlencode($lien_marque) ?>"
                   class="<?= $marque_actuelle === $lien_marque ? 'actif' : '' ?>"><?= $lien_marque ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="nav-icones">
            <?php if (est_admin()): ?>
                <a href="admin_produits.php" class="lien-admin">Admin</a>
            <?php endif; ?>

            <a href="favoris.php" class="icone" title="Mes favoris" aria-label="Mes favoris">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 20.5s-7.5-4.6-9.3-9.2C1.4 7.9 3.6 4.5 7.1 4.5c2 0 3.4 1.1 4.9 2.9 1.5-1.8 2.9-2.9 4.9-2.9 3.5 0 5.7 3.4 4.4 6.8-1.8 4.6-9.3 9.2-9.3 9.2z"/></svg>
            </a>

            <a href="panier.php" class="icone" title="Mon panier" aria-label="Mon panier">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 8h14l-1.2 12H6.2L5 8z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/></svg>
                <?php if (nb_articles_panier() > 0): ?>
                    <span class="pastille"><?= nb_articles_panier() ?></span>
                <?php endif; ?>
            </a>

            <?php if (est_connecte()): ?>
                <a href="profil.php" class="icone compte" title="Mon compte">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 20.5c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>
                    <span class="compte-prenom"><?= htmlspecialchars($_SESSION['utilisateur_prenom']) ?></span>
                </a>
            <?php else: ?>
                <a href="connexion.php" class="icone compte" title="Se connecter">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 20.5c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>
                    <span class="compte-prenom">Connexion</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php if (isset($_SESSION['flash'])): ?>
    <div class="conteneur">
        <p class="flash flash-<?= $_SESSION['flash']['type'] ?>"><?= htmlspecialchars($_SESSION['flash']['texte']) ?></p>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<main>
