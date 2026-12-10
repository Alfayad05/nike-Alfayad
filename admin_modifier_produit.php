<?php
session_start();
require_once 'db.php';
require_once 'includes/functions.php';
exiger_admin();

// Récupère le produit à modifier
$id = (int) ($_GET['id'] ?? 0);
$requete = $pdo->prepare("SELECT * FROM produits WHERE id = :id");
$requete->execute(['id' => $id]);
$produit = $requete->fetch();

if (!$produit) {
    message_flash('Produit introuvable.', 'erreur');
    header('Location: admin_produits.php');
    exit();
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produit['nom'] = trim($_POST['nom']);
    $produit['marque'] = $_POST['marque'] ?? '';
    $produit['prix'] = str_replace(',', '.', $_POST['prix']);
    $produit['description'] = trim($_POST['description']);

    if ($produit['nom'] === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!in_array($produit['marque'], MARQUES)) {
        $erreurs[] = 'Choisissez une marque.';
    }
    if (!is_numeric($produit['prix']) || $produit['prix'] <= 0) {
        $erreurs[] = 'Le prix doit être un nombre supérieur à 0.';
    }
    if ($produit['description'] === '') {
        $erreurs[] = 'La description est obligatoire.';
    }

    // Nouvelle image seulement si un fichier a été choisi
    if (empty($erreurs) && isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $nouvelle_image = enregistrer_image($_FILES['image']);
        if ($nouvelle_image === null) {
            $erreurs[] = "L'image doit être un fichier jpg, png ou webp de 2 Mo maximum.";
        } else {
            $produit['image'] = $nouvelle_image;
        }
    }

    if (empty($erreurs)) {
        // UPDATE : modification du produit dans la base
        $requete = $pdo->prepare("UPDATE produits SET nom = :nom, description = :description, prix = :prix, image = :image, marque = :marque WHERE id = :id");
        $requete->execute([
            'nom' => $produit['nom'],
            'description' => $produit['description'],
            'prix' => $produit['prix'],
            'image' => $produit['image'],
            'marque' => $produit['marque'],
            'id' => $id
        ]);

        message_flash('Le produit « ' . $produit['nom'] . ' » a été modifié.');
        header('Location: admin_produits.php');
        exit();
    }
}

$titre = 'Modifier un produit';
$bouton = 'Enregistrer les modifications';
include 'includes/header.php';
?>

<div class="conteneur page page-etroite">
    <a href="admin_produits.php" class="lien-retour">← Retour à la liste</a>
    <h1 class="titre-page">Modifier un produit</h1>
    <?php include 'includes/formulaire_produit.php'; ?>
</div>

<?php include 'includes/footer.php'; ?>
