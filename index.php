<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';

// Les 8 derniers produits ajoutés
$nouveautes = $pdo->query("SELECT * FROM produits ORDER BY id DESC LIMIT 8")->fetchAll();

// Nombre de modèles par marque
$nb_par_marque = [];
foreach ($pdo->query("SELECT marque, COUNT(*) AS nb FROM produits GROUP BY marque") as $ligne) {
    $nb_par_marque[$ligne['marque']] = $ligne['nb'];
}

// Image de fond de chaque marque
$logos = [
    'Nike' => 'logonike.jpg',
    'Adidas' => 'adidaslogo.jpg',
    'New Balance' => 'nblogo.jpg',
    'Asics' => 'AsicsLogo.jpg'
];

$titre = 'Accueil';
include 'includes/header.php';
?>

<section class="hero">
    <div class="conteneur hero-contenu">
        <p class="surtitre">Nouvelle saison</p>
        <h1>Trouvez votre<br>prochaine paire</h1>
        <p>Nike, Adidas, New Balance, Asics : les modèles iconiques et les dernières sorties, au même endroit.</p>
        <div class="hero-boutons">
            <a href="categorie.php" class="btn btn-blanc btn-large">Acheter</a>
            <a href="#nouveautes" class="btn btn-contour-blanc btn-large">Nouveautés</a>
        </div>
    </div>
</section>

<section class="conteneur section">
    <div class="section-entete">
        <h2 class="titre-section">Acheter par marque</h2>
        <a href="categorie.php" class="lien-souligne">Tout voir</a>
    </div>
    <div class="grille-marques">
        <?php foreach (MARQUES as $marque): ?>
            <a href="categorie.php?marque=<?= urlencode($marque) ?>" class="tuile-marque"
               style="background-image: url('<?= IMG_PATH . $logos[$marque] ?>');">
                <span class="tuile-texte">
                    <strong><?= $marque ?></strong>
                    <small><?= $nb_par_marque[$marque] ?? 0 ?> modèles &nbsp;→</small>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="conteneur section" id="nouveautes">
    <div class="section-entete">
        <h2 class="titre-section">Nouveautés</h2>
        <a href="categorie.php" class="lien-souligne">Voir tout le catalogue</a>
    </div>
    <div class="grille-produits">
        <?php foreach ($nouveautes as $produit): ?>
            <?php include 'includes/carte_produit.php'; ?>
        <?php endforeach; ?>
    </div>
</section>

<section class="conteneur section">
    <div class="grille-engagements">
        <div class="engagement">
            <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/></svg>
            <h3>Livraison offerte</h3>
            <p>Sur toutes les commandes, sans minimum d'achat.</p>
        </div>
        <div class="engagement">
            <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 12a8 8 0 1 0 2.3-5.6"/><path d="M4 4v4h4"/></svg>
            <h3>Retours gratuits</h3>
            <p>Vous avez 30 jours pour changer d'avis.</p>
        </div>
        <div class="engagement">
            <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
            <h3>Paiement sécurisé</h3>
            <p>Vos informations restent protégées.</p>
        </div>
    </div>
</section>

<?php if (!est_connecte()): ?>
    <section class="bandeau-membre">
        <div class="conteneur bandeau-membre-contenu">
            <div>
                <p class="surtitre">Rejoignez-nous</p>
                <h2>Devenez membre</h2>
                <p>Enregistrez vos chaussures préférées et commandez plus vite.</p>
            </div>
            <div class="hero-boutons">
                <a href="inscription.php" class="btn btn-blanc btn-large">Créer un compte</a>
                <a href="connexion.php" class="btn btn-contour-blanc btn-large">Se connecter</a>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
