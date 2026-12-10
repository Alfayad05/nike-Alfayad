<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';

// Le panier est une liste d'identifiants de produits gardée dans la session
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'ajouter';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'ajouter') {
        if (!in_array($id, $_SESSION['panier'])) {
            $_SESSION['panier'][] = $id;
        }
        message_flash('Article ajouté au panier.');
    } elseif ($action === 'retirer') {
        $_SESSION['panier'] = array_values(array_diff($_SESSION['panier'], [$id]));
        message_flash('Article retiré du panier.');
    } elseif ($action === 'vider') {
        $_SESSION['panier'] = [];
        message_flash('Votre panier a été vidé.');
    }

    header('Location: panier.php');
    exit();
}

// Récupération des produits du panier
$produits = [];
if (!empty($_SESSION['panier'])) {
    $ids = implode(',', array_map('intval', $_SESSION['panier']));
    $produits = $pdo->query("SELECT * FROM produits WHERE id IN ($ids)")->fetchAll();
    // Retire du panier les produits qui n'existent plus
    $_SESSION['panier'] = array_column($produits, 'id');
}
$total = array_sum(array_column($produits, 'prix'));

$titre = 'Mon panier';
$etape = 1;
include 'includes/header.php';
?>

<div class="conteneur page">
    <?php include 'includes/etapes_commande.php'; ?>
    <h1 class="titre-page">Mon panier</h1>

    <?php if (empty($produits)): ?>
        <div class="etat-vide">
            <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 8h14l-1.2 12H6.2L5 8z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/></svg>
            <h2>Votre panier est vide</h2>
            <p>Les articles que vous ajoutez au panier apparaîtront ici.</p>
            <a href="categorie.php" class="btn btn-noir">Découvrir les chaussures</a>
        </div>
    <?php else: ?>
        <div class="panier-grille">
            <section class="panier-articles">
                <?php foreach ($produits as $produit): ?>
                    <article class="ligne-panier">
                        <a href="produit.php?id=<?= $produit['id'] ?>" class="ligne-panier-image">
                            <img src="<?= image_produit($produit['image']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
                        </a>
                        <div class="ligne-panier-infos">
                            <p class="carte-marque"><?= htmlspecialchars($produit['marque']) ?></p>
                            <h3><a href="produit.php?id=<?= $produit['id'] ?>"><?= htmlspecialchars($produit['nom']) ?></a></h3>
                            <p class="texte-gris">Quantité : 1</p>
                            <form action="panier.php" method="post">
                                <input type="hidden" name="action" value="retirer">
                                <input type="hidden" name="id" value="<?= $produit['id'] ?>">
                                <button type="submit" class="lien-souligne">Retirer</button>
                            </form>
                        </div>
                        <p class="ligne-panier-prix"><?= prix($produit['prix']) ?></p>
                    </article>
                <?php endforeach; ?>

                <form action="panier.php" method="post" onsubmit="return confirm('Vider tout le panier ?');">
                    <input type="hidden" name="action" value="vider">
                    <button type="submit" class="lien-souligne texte-gris">Vider le panier</button>
                </form>
            </section>

            <aside class="recap-box">
                <h2>Récapitulatif</h2>
                <div class="recap-ligne"><span>Sous-total</span><span><?= prix($total) ?></span></div>
                <div class="recap-ligne"><span>Livraison</span><span>Offerte</span></div>
                <div class="recap-ligne recap-total"><span>Total</span><span><?= prix($total) ?></span></div>
                <a href="validation.php" class="btn btn-noir btn-large btn-plein-largeur">Passer la commande</a>
                <a href="categorie.php" class="btn btn-contour btn-large btn-plein-largeur">Continuer mes achats</a>
            </aside>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
